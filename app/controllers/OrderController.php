<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Orders;
use app\models\Cart;
use tooyz\moysklad\Moysklad;

class OrderController extends Controller
{
    // === Создание заказа и переход к оплате ===
    public function actionCreate()
    {
        $post = Yii::$app->request->post();

        // Получаем сумму из корзины
        $total = Cart::getTotal();

        // Создаём заказ
        $order->status = 'new'; // или 'pending', или другое начальное значение
        $order->name = $post['name'] ?? '';
        $order->last_name = $post['last_name'] ?? '';
        $order->phone = $post['phone'] ?? '';
        $order->email = $post['email'] ?? '';
        $order->address = $post['address'] ?? '';
        $order->comment = $post['comment'] ?? '';
        $order->total_price = $total;
        $order->status = 'new';
        $order->created_at = date('Y-m-d H:i:s');

        if ($order->save()) {
            // Успешно создан заказ → переходим к оплате
            return $this->redirect(['pay', 'id' => $order->id]);
        }

        // Если не удалось сохранить — вернуться к форме
        return $this->render('checkout', ['order' => $order]);
    }

    // === Оплата через YooKassa ===
    public function actionPay($id)
    {
        $order = Orders::findOne($id);

        if (!$order || $order->status === 'paid') {
            return $this->redirect(['/cart/index']);
        }

        // Параметры YooKassa
        $shopId = '1122628';
        $secretKey = 'live_pNmcFqhDZzymTBTrh648uy8yl2RL4st8erR3z6Xn71o';

        try {
            $client = new \YooKassa\Client();
            $client->setAuth($shopId, $secretKey);

            $payment = $client->createPayment([
                'amount' => [
                    'value' => $order->total_price,
                    'currency' => 'RUB',
                ],
                'confirmation' => [
                    'type' => 'redirect',
                    'return_url' => 'https://mixtys.ru/order/success?id=' . $order->id,
                ],
                'capture' => true,
                'description' => 'Оплата заказа №' . $order->id,
                'metadata' => [
                    'order_id' => $order->id
                ]
            ], uniqid('', true));

            $order->payment_id = $payment->getId();
            $order->save();

            return $this->redirect($payment->getConfirmation()->getConfirmationUrl());

        } catch (\Exception $e) {
            Yii::error("Ошибка оплаты: " . $e->getMessage());
            return $this->redirect(['/cart/index']);
        }
    }

    // === Страница успеха после оплаты ===
   public function actionSuccess()
{
    $order_id = Yii::$app->request->get('order_id');
    $payment_id = Yii::$app->request->get('payment_id');

    return $this->render('success', [
        'order_id' => $order_id,
        'payment_id' => $payment_id,
    ]);
}
    
    // === Интеграция с МоимСклад (tooyz/moysklad) ===
/**
 * Действие для тестирования подключения к МоемуСкладу и получения товаров.
 * URL: /order/test-moysklad
 */
public function actionTestMoysklad()
{
    $apiKey = '94044ddd47dc2436a7fd370306e7b5983941a43c';

    if (empty($apiKey)) {
        return 'Ошибка: Токен МоегоСклад не задан.';
    }

    try {
        $url = 'https://api.moysklad.ru/api/remap/1.2/entity/product?limit=5';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $apiKey,
            'Accept: application/json',
            'Content-Type: application/json',
            'User-Agent: Mixtys/1.0 (info@mixtys.ru)'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $data = json_decode($response, true);
            if (isset($data['rows'])) {
                $products = [];
                foreach ($data['rows'] as $item) {
                    $products[] = [
                        'id' => $item['id'] ?? 'N/A',
                        'name' => $item['name'] ?? 'Без названия',
                        'price' => isset($item['salePrices'][0]['value']) ? $item['salePrices'][0]['value'] / 100 : 0,
                    ];
                }
                echo "<h2>Товары из МоегоСклад</h2>";
                echo "<pre>" . print_r($products, true) . "</pre>";
            }
        } else {
            echo "Ошибка API. Код: " . $httpCode . "\n";
            echo "<pre>" . htmlspecialchars($response) . "</pre>";
        }

    } catch (\Exception $e) {
        \Yii::error("Ошибка при подключении к МоемуСклад: " . $e->getMessage(), 'moysklad');
        return 'Ошибка при подключении к МоемуСклад: ' . $e->getMessage();
    }
}
}