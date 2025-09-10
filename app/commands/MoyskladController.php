<?php
namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
// Модель можно подключить позже, когда будем сохранять
use app\models\Products;

class MoyskladController extends Controller
{
    private string $token = 'f07c333a291614c7a721d64b8637abdc3a289590';

    private function apiGet(string $url): array
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer {$this->token}",
                "Accept: application/json;charset=utf-8",
                "Accept-Encoding: gzip",
                "User-Agent: MixtysSync/1.0",
            ],
            // строго просим gzip и автоматически разжимаем
            CURLOPT_ENCODING => 'gzip',
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
        ]);

        $body = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($err) {
            throw new \RuntimeException("CURL error: $err");
        }
        if ($http !== 200) {
            throw new \RuntimeException("HTTP $http: $body");
        }

        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException("Не JSON: $body");
        }
        return $data;
    }

    // Запускается командой: php yii moysklad/sync
    public function actionSync(): int
    {
        $base   = 'https://api.moysklad.ru/api/remap/1.2/entity/product';
        $limit  = 100;
        $offset = 0;
        $total  = 0;

        // каталог для картинок
        $uploadDir = Yii::getAlias('@app/../web/uploads/products');
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0775, true);
        }

        do {
            $url = $base . '?limit=' . $limit . '&offset=' . $offset;
            echo "FETCH: $url\n";

            try {
                $data = $this->apiGet($url);
            } catch (\\Throwable $e) {
                echo "❌ " . $e->getMessage() . "\n";
                return ExitCode::UNSPECIFIED_ERROR;
            }

            if (empty($data['rows']) || !is_array($data['rows'])) {
                echo "⚠️ В ответе нет rows:\n" .
                     json_encode($data, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) . "\n";
                return ExitCode::UNSPECIFIED_ERROR;
            }

            foreach ($data['rows'] as $row) {
                $total++;

                // ----- Сохранение товара -----
                try {
                    $schema = Products::getTableSchema();
                } catch (\\Throwable $e) {
                    $schema = null;
                }

                $product = null;
                if ($schema && $schema->getColumn('external_id')) {
                    $product = Products::findOne(['external_id' => $row['id']]) ?? new Products();
                    $product->external_id = $row['id'];
                    $product->name = $row['name'] ?? '';
                    $product->article = $row['article'] ?? ($row['code'] ?? null);
                    if (isset($row['salePrices'][0]['value'])) {
                        $product->price = $row['salePrices'][0]['value'] / 100;
                    }
                    $product->hidden = 0;
                    $product->gender = $product->gender ?? 3;
                    if (!$product->save(false)) {
                        echo "❌ Не сохранили товар '{$product->name}'\n";
                        $product = null; // чтобы не падать ниже
                    }
                }

                // ----- Скачиваем изображения -----
                if ($product && !empty($row['images']['meta']['href'])) {
                    try {
                        $imagesList = $this->apiGet($row['images']['meta']['href']);
                    } catch (\\Throwable $e) {
                        echo "⚠️ Не получили список картинок: {$e->getMessage()}\n";
                        $imagesList = [];
                    }

                    $images = $imagesList['rows'] ?? [];
                    $order = 0;
                    foreach ($images as $img) {
                        $downloadHref = $img['meta']['downloadHref'] ?? null;
                        if (!$downloadHref) { continue; }

                        $ext = pathinfo(parse_url($downloadHref, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
                        $baseName = $product->article ?: ($product->id . '_' . uniqid());
                        $fileName = $order === 0 ? ($baseName . '.' . $ext) : ($baseName . '_' . $order . '.' . $ext);
                        $filePath = $uploadDir . '/' . $fileName;

                        $ch = curl_init($downloadHref);
                        curl_setopt_array($ch, [
                            CURLOPT_HTTPHEADER => ["Authorization: Bearer {$this->token}"],
                            CURLOPT_RETURNTRANSFER => true,
                        ]);
                        $bin = curl_exec($ch);
                        curl_close($ch);
                        if (!$bin) { continue; }

                        file_put_contents($filePath, $bin);

                        // запись в products_images (без дубликатов)
                        $public = '/uploads/products/' . $fileName;
                        if (class_exists(\app\models\ProductsImages::class)) {
                            if (!\app\models\ProductsImages::find()->where(['product_id' => $product->id, 'image' => $public])->exists()) {
                                $pi = new \app\models\ProductsImages();
                                $pi->product_id = $product->id;
                                $pi->image = $public;
                                $pi->is_main = $order === 0 ? 1 : 0;
                                $pi->order_num = $order;
                                @$pi->save(false);
                            }
                        }
                        $order++;
                    }
                }
            }

            $offset += $limit;
        } while (!empty($data['meta']['nextHref']));

        echo "✅ Готово. Получено товаров: $total\n";
        return ExitCode::OK;
    }
}
