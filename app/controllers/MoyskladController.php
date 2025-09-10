<?php
namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use app\models\Products;
use app\models\ProductsImages;

class MoyskladController extends Controller
{
    private $token = 'f07c333a291614c7a721d64b8637abdc3a289590';

    public function actionSync()
    {
        $limit  = 100;
        $offset = 0;
        $total  = 0;

        // папка для картинок
        $uploadDir = Yii::getAlias('@app/../web/uploads/products');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        do {
            $url = "https://api.moysklad.ru/api/remap/1.2/entity/product?limit={$limit}&offset={$offset}";
            echo "FETCH: {$url}\n";

            $response = $this->request($url);
            if (!$response) {
                echo "❌ Ошибка запроса {$url}\n";
                return ExitCode::UNSPECIFIED_ERROR;
            }

            $rows = $response['rows'] ?? [];
            echo "Блок: получено " . count($rows) . " шт.\n";

            foreach ($rows as $item) {
                $externalId = $item['id'] ?? null;
                if (!$externalId) continue;

                $name    = $item['name'] ?? '';
                $price   = isset($item['salePrices'][0]['value']) ? ($item['salePrices'][0]['value'] / 100) : 0;
                $article = $item['article'] ?? ($item['code'] ?? null);

                $product = Products::findOne(['external_id' => $externalId]);
                if (!$product) {
                    $product = new Products();
                    $product->external_id = $externalId;
                }

                $product->name    = $name;
                $product->price   = $price;
                $product->article = $article; // важно для поиска локального файла
                $product->hidden  = 0;
                $product->gender  = 3;

                if (!$product->save(false)) {
                    echo "❌ Ошибка сохранения товара: {$name}\n";
                    continue;
                }

                // --- Загрузка картинок ---
                if (!empty($item['images']['meta']['href'])) {
                    $imagesResponse = $this->request($item['images']['meta']['href']);
                    $images = $imagesResponse['rows'] ?? [];

                    foreach ($images as $img) {
                        $imgUrl = $img['meta']['downloadHref'] ?? null;
                        if (!$imgUrl) { continue; }

                        $ext = pathinfo(parse_url($imgUrl, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
                        // пытаемся назвать файлы по артикулу, чтобы работали и шаблоны
                        $baseName = $article ?: ($product->id . '_' . uniqid());
                        $fileName = $baseName . '.' . $ext;
                        $filePath = $uploadDir . '/' . $fileName;

                        // скачать и сохранить файл
                        $ch = curl_init($imgUrl);
                        curl_setopt_array($ch, [
                            CURLOPT_HTTPHEADER => ["Authorization: Bearer {$this->token}"],
                            CURLOPT_RETURNTRANSFER => true,
                        ]);
                        $imgData = curl_exec($ch);
                        curl_close($ch);

                        if ($imgData) {
                            file_put_contents($filePath, $imgData);

                            // запись в таблицу products_images
                            $publicPath = '/uploads/products/' . $fileName;
                            if (!ProductsImages::find()->where(['product_id' => $product->id, 'image' => $publicPath])->exists()) {
                                $pi = new ProductsImages();
                                $pi->product_id = $product->id;
                                $pi->image = $publicPath;      // храним публичный путь
                                $pi->is_main = 1;
                                $pi->order_num = 0;
                                $pi->save(false);
                            }
                        }
                    }
                }
            }

            $count = count($rows);
            $total += $count;
            $offset += $limit;
        } while ($count === $limit);

        echo "✅ Импортировано/обновлено товаров: {$total}\n";
        return ExitCode::OK;
    }

    private function request($url)
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer {$this->token}",
                "Accept: application/json;charset=utf-8",
                "Accept-Encoding: gzip",
                "User-Agent: Yii2Shop/1.0",
            ],
            CURLOPT_ENCODING => ''
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err      = curl_error($ch);
        curl_close($ch);

        if ($err || $httpCode !== 200) {
            echo "❌ Ошибка CURL/HTTP: {$err} / {$httpCode}\n";
            return null;
        }

        return json_decode($response, true);
    }
}
