<?php
namespace app\commands;

use Yii;
use yii\console\Controller;
use app\models\Products; // Ваша модель товаров
use app\models\ProductsImages; // Модель изображений

class SyncProductsController extends Controller
{
    public function actionIndex()
    {
        $accessToken = '2df257421b352f3c0039d0c1d9cd2a0eb346f1c5';

        // Получаем товары из МоегоСклад
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://online.moysklad.ru/api/remap/1.2/entity/product');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);

        if (!isset($data['rows'])) {
            echo "Ошибка получения данных\n";
            return;
        }

        foreach ($data['rows'] as $item) {
            // Проверяем, существует ли товар
            $product = Products::findOne(['ms_id' => $item['id']]);
            if (!$product) {
                $product = new Products();
                $product->ms_id = $item['id'];
            }

            // Заполняем поля
            $product->name = $item['name'];
            $product->description = $item['description'] ?? '';
            $product->price = $item['salePrices'][0]['value'] / 100 ?? 0;
            $product->created_at = date('Y-m-d H:i:s');
            $product->updated_at = date('Y-m-d H:i:s');

            if ($product->save()) {
                echo "Товар {$item['name']} сохранён\n";
                
                // Синхронизация изображений (если есть)
                if (!empty($item['images'])) {
                    foreach ($item['images']['rows'] as $img) {
                        $image = new ProductsImages();
                        $image->product_id = $product->id;
                        $image->url = $img['meta']['downloadHref'];
                        $image->save();
                    }
                }
            } else {
                echo "Ошибка сохранения товара {$item['name']}: " . print_r($product->errors, true) . "\n";
            }
        }

        echo "Синхронизация завершена\n";
    }
}