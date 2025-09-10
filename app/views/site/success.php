<?php
$this->title = 'Спасибо за заказ!';
$this->registerMetaTag(['name' => 'robots', 'content' => 'noindex']);
?>

<div class="container pt__60 pb__60">
    <div class="row">
        <div class="col-lg-8 offset-lg-2 text-center">
            <!-- Иконка успеха -->
            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="#4CAF50" viewBox="0 0 24 24" style="margin: 0 auto 20px;">
                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
            </svg>

            <h1 style="color: #3e3e3e; font-size: 28px; margin-bottom: 15px;">Спасибо за заказ!</h1>
            <p style="font-size: 16px; color: #666;">Ваш заказ успешно оплачен и уже начинает обрабатываться.</p>

            <?php if ($order_id): ?>
                <p><strong>Номер заказа:</strong> <?= htmlspecialchars($order_id) ?></p>
            <?php endif; ?>

            <p>Бесплатная доставка с примеркой по Москве и МО.</p>
            <p>Скоро вы получите письмо с деталями заказа на вашу почту.</p>

            <!-- Кнопка на главную -->
            <a href="/" class="btn btn-primary mt__30" style="background: black; color: white; padding: 12px 30px; border-radius: 0; text-decoration: none;">Продолжить покупки</a>

            <!-- Информация о бонусах -->
            <div class="mt__40" style="border-top: 1px solid #eee; padding-top: 20px; font-size: 14px; color: #666;">
                <p>🎁 Зарегистрированные покупатели получают <strong>5% бонусов</strong> от суммы заказа.</p>
                <p>1 бонус = 1 рубль. Ими можно оплатить до 50% следующего заказа.</p>
            </div>
        </div>
    </div>
</div>

<!-- Пиксели (вставьте свои) -->
<script>
    // Яндекс.Метрика (если есть)
    ym(XXXXXX, 'reachGoal', 'ORDER_SUCCESS');
    
    // Google Analytics / Meta Pixel
    gtag('event', 'conversion', { 'send_to': 'AW-XXXXXXXXX' });
</script>