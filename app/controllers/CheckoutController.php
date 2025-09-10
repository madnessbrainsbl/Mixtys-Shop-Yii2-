<?php

namespace app\controllers;

use yii;
use yii\web\Controller;
use yii\data\Pagination;
use yii\helpers\ArrayHelper;
use yii\bolt\models\Setting;

use YooKassa\Client;

use app\models\Cart;
use app\models\Orders;
use app\models\OrdersItems;
use app\models\User;

use app\helpers\Moysklad;
// use app\extensions\Moysklad;

class CheckoutController extends Controller
{
	public function actions()
	{
		return [
			'error' => [
				'class' => 'yii\web\ErrorAction',
			],
		];
	}

    public function actionIndex($category = '') {
        $cart = Cart::list();
        $delivery = 0;
        $brands = [];

        if (!isset($cart['items']) || !is_array($cart['items'])) {
            $cart['items'] = [];
        }

        foreach ($cart['items'] as $item) {
            if (isset($item['brandId'])) {
                $brands[] = $item['brandId'];
            }
        }

        $brands = array_unique($brands);
        $delivery = Setting::get('delivery_start_sum') + count($brands) * Setting::get('delivery_sum');
        if (isset($cart['totalInt']) && $cart['totalInt'] >= Setting::get('delivery_discount_total')) {
            $delivery -= Setting::get('delivery_discount_total');
        }
        if (isset($cart['totalInt']) && $cart['totalInt'] >= Setting::get('delivery_total_free')) {
            $delivery = 0;
        }
        $delivery = max(0, $delivery);

        $total = $cart['totalInt'] ?? 0;

        $user = Yii::$app->user->identity;
        $isGuest = Yii::$app->user->isGuest;
        $session_id = Yii::$app->getSession()->id;

        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            $request = Yii::$app->request;
            $post = $request->post();
            $order = new Orders();
            $order->session_id = $session_id;

            if ($isGuest) {
                $user = User::find()->where(['username' => $post['email']])->one();
                if (!$user) {
                    $user = new User();
                    $user->username = $post['email'];
                    $user->password = Yii::$app->security->generateRandomString(6);
                    $user->name = $post['name'];
                    $user->surname = $post['surname'];
                    $user->phone = $post['phone'];
                    $user->save();
                }
                $order->user_id = $user->id;
            } else {
                $order->user_id = $user->id;
            }

            
            $order->name = (string)$post['name'];
            $order->email = (string)$post['email'];
            $order->total_sum = $total + $delivery;
            $order->created_at = date('Y-m-d H:i:s');
            $order->status = 'new';
            $order->save();

            // === Шаг 3. Загружаем корзину и собираем позиции ===
$cartList = $isGuest
    ? Cart::find()->where(['session_id' => $session_id])->all()
    : Cart::find()->where(['user_id' => $user->id])->all();

$receiptItems = [];
$computedTotal = 0.0;

foreach ($cartList as $cartItem) {
    if (!isset($cartItem->product) || !isset($cartItem->quantity)) continue;

    // Сохраняем позицию заказа
    $item = new OrdersItems();
    $item->order_id = $order->id;
    $item->product_id = $cartItem->product_id;
    $item->size_id = $cartItem->size_id;
    $item->quantity = $cartItem->quantity;
    $item->price = $cartItem->product->price;
    $item->save();

    // Позиция для чека
    $name = $cartItem->product->name ?? ('Товар #'.$cartItem->product_id);
    $qty  = (float)$cartItem->quantity;
    $price = (float)$cartItem->product->price;

    $receiptItems[] = [
        'description' => mb_substr($name, 0, 128),
        'quantity' => $qty,
        'amount' => [
            'value' => number_format($price, 2, '.', ''),
            'currency' => 'RUB',
        ],
        'vat_code' => 1,
        'payment_subject' => 'commodity',
        'payment_mode' => 'full_payment',
    ];

    $computedTotal += $qty * $price;

    // Чистим корзину
    $cartItem->delete();
}

// Если есть доставка, добавляем её как отдельную позицию
if ($delivery > 0) {
    $receiptItems[] = [
        'description' => 'Доставка',
        'quantity' => 1,
        'amount' => [
            'value' => number_format($delivery, 2, '.', ''),
            'currency' => 'RUB',
        ],
        'vat_code' => 1,
        'payment_subject' => 'service',
        'payment_mode' => 'full_payment',
    ];
    $computedTotal += (float)$delivery;
}

// === Шаг 4. Синхронизируем суммы ===
$order->total_sum = $total + $delivery;
$order->save(false);

$paymentAmount = (float)$order->total_sum;
$diff = round($paymentAmount - $computedTotal, 2);

if (abs($diff) >= 0.01 && !empty($receiptItems)) {
    $lastIndex = count($receiptItems) - 1;
    $lastValue = (float)$receiptItems[$lastIndex]['amount']['value'];
    $newValue = max(0.01, $lastValue + $diff);
    $receiptItems[$lastIndex]['amount']['value'] = number_format($newValue, 2, '.', '');
}

// === Шаг 5. Формируем данные покупателя для чека ===
$customer = [];
if (!empty($order->email)) {
    $customer['email'] = $order->email;
}
if (!empty($order->phone)) {
    $customer['phone'] = preg_replace('/\D+/', '', $order->phone);
}
if (empty($customer)) {
    throw new \yii\web\BadRequestHttpException('Для формирования чека укажите телефон или email.');
}

// === Шаг 6. Создаём платёж и редиректим ===
$client = new \YooKassa\Client();
$client->setAuth('1122628', 'live_pNmcFqhDZzymTBTrh648uy8yl2RL4st8erR3z6Xn71o');

$payload = [
    'amount' => [
        'value' => number_format($paymentAmount, 2, '.', ''),
        'currency' => 'RUB',
    ],
    'confirmation' => [
        'type' => 'redirect',
        'return_url' => 'https://ваш-домен.ru/thankyou?order_id='.$order->id,
    ],
    'capture' => true,
    'description' => 'Заказ №'.$order->id,
    'receipt' => [
        'customer' => $customer,
        'items' => $receiptItems,
        'tax_system_code' => 2, // ← УСН "доходы", для доход-расход — 3
    ],
];

// Логируем payload для проверки
\Yii::info('YooKassa payload: '.json_encode($payload), 'yookassa');

$payment = $client->createPayment($payload, uniqid('', true));

$order->payment_id = $payment->getId();
$order->status = 'pending';
$order->save(false);

return $this->redirect($payment->getConfirmation()->getConfirmationUrl());
        }

        return $this->render('index', ['cart' => $cart, 'delivery' => $delivery, 'user' => $user]);
    }
}
?>