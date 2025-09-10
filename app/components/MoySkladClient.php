<?php
namespace common\components;

use Yii;
use common\models\Product;
use yii\httpclient\Client;
use yii\helpers\ArrayHelper;

class MoySkladService
{
    private Client $client;

    public function __construct()
    {
        $this->client = Yii::$app->moysklad;
    }

    /** Забираем ВСЕ товары страницами (limit<=1000) */
    public function fetchAllProducts(): \Generator
    {
        $url = 'entity/product?limit=1000&expand=images,salePrices';
        while ($url) {
            $response = $this->client->get($url)->send();
            if (!$response->isOk) {
                throw new \RuntimeException('MS products error: ' . $response->statusCode . ' ' . $response->content);
            }
            $data = $response->data;
            foreach ($data['rows'] ?? [] as $row) {
                yield $row;
            }
            $url = ArrayHelper::getValue($data, 'meta.nextHref');
            if ($url) {
                // nextHref может быть полным URL -> обрезаем базу
                $url = str_replace('https://api.moysklad.ru/api/remap/1.3/', '', $url);
            }
        }
    }

    /** Краткий отчет по остаткам (все в одном ответе, быстро) */
    public function fetchStocksShort(): array
    {
        $response = $this->client->get('report/stock/all/current', [
            'stockType' => 'stock',       // 'stock' | 'freeStock' | 'quantity' и т.д.
            'include'   => 'zeroLines',   // чтобы пришли нулевые остатки
        ])->send();

        if (!$response->isOk) {
            throw new \RuntimeException('MS stock error: ' . $response->statusCode . ' ' . $response->content);
        }
        // ответ — массив объектов {assortmentId, stock|quantity|...}
        $rows = $response->data;
        $map = [];
        foreach ($rows as $r) {
            if (!empty($r['assortmentId'])) {
                $map[$r['assortmentId']] = (float)($r['stock'] ?? $r['quantity'] ?? 0);
            }
        }
        return $map;
    }

    /** Синхронизируем товары + остатки */
    public function syncProducts(): int
    {
        $stocks = $this->fetchStocksShort(); // быстро
        $saved = 0;

        foreach ($this->fetchAllProducts() as $p) {
            $model = Product::findOne(['ms_id' => $p['id']]) ?? new Product(['ms_id' => $p['id']]);
            $model->name     = $p['name'] ?? '';
            $model->code     = $p['code'] ?? null;
            $model->article  = $p['article'] ?? null;
            $model->archived = (bool)($p['archived'] ?? false);
            $model->updated_at = !empty($p['updated']) ? date('Y-m-d H:i:s', strtotime($p['updated'])) : null;

            // цена: берем первую розничную как пример (в MS — цена *в копейках*)
            $salePrices = $p['salePrices'] ?? [];
            if (!empty($salePrices)) {
                $first = $salePrices[0];
                $model->price    = isset($first['value']) ? ((float)$first['value']) / 100 : 0;
                $model->currency = $first['currency']['meta']['href'] ?? 'RUB';
            }

            // картинка: пробуем взять первую (через expand=images есть rows)
            $imageUrl = null;
            if (!empty($p['images']['rows'][0]['meta']['downloadHref'])) {
                // downloadHref — рабочая ссылка на картинку от MS; сейчас есть ещё «постоянные публичные» ссылки к изображениям,
                // их тоже можно использовать в витрине (см. заметку в доке API). 
                $imageUrl = $p['images']['rows'][0]['meta']['downloadHref'];
            }
            $model->image_url = $imageUrl;

            // остаток:
            $model->stock = $stocks[$p['id']] ?? 0;

            if (!$model->save()) {
                Yii::error(['productSaveError' => $model->errors, 'ms_id' => $p['id']], __METHOD__);
            } else {
                $saved++;
            }
        }

        // пометим как "архивные/0 остатка" те, кто уже не приезжает из MS (опционально — по вашему ТЗ)
        return $saved;
    }
}
