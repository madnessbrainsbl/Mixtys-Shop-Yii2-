<h1>✅ Заказ №<?= $order->id ?> оформлен</h1>
<p>Сумма: <strong><?= number_format($order->total_price, 0, '', ' ') ?> ₽</strong></p>

<!-- Кнопка "Перейти к оплате" -->
<a href="<?= \yii\helpers\Url::to(['/order/pay', 'id' => $order->id]) ?>" 
   class="btn btn-success btn-lg btn-pay">
    Перейти к оплате
</a>

<p class="text-muted mt-3">После оплаты вы получите подтверждение на email.</p>