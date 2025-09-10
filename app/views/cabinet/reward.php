<?

use app\models\Wishlist;
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;
?>
<div id="shopify-section-acc_heading" class="shopify-section page_section_heading">
	<div class="page-head tc pr oh page_head_acc_heading">
		<div class="container pr z_100">
			<h1 class="tu mb__10 cw">Мой аккаунт</h1>
		</div>
	</div>
	<style data-shopify="">.page_head_acc_heading {padding: 13px 0}@media (min-width: 768px){.page_head_acc_heading {padding: 22px 0} }
		.page_head_acc_heading:before {
		background-color: #000000;opacity: 0.0
		}.page_head_acc_heading .parallax-inner {
		background-repeat: no-repeat;
		bac kground-size: cover;
		background-attachment: scroll;
		background-position: center center;
		}
	</style>
</div>
<div class="container mt__60 mb__60">
	<div class="row">
		<div class="col-12 col-md-3 sp-myaccount-sidebar is_sticky_sidebar">
			<nav class="sp-myaccount-nav mb__30 theiaStickySidebar">
                <ul class="ul_none is_sticky_inner">
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard">
                        <a class="js_add_ld" href="/profile">Аккаунт</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard">
                        <a class="js_add_ld" href="/history">История заказов</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard">
                        <a class="js_add_ld" href="/reviews">Отзывы</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard">
                        <a class="js_add_ld" href="/returned-products">Возврат товаров</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--wishlist"><a class="js_link_wis" href="/wishlist">Подборки товаров (<span class="jswcount ssw-counter-fave-menu ssw-hide"><?=(int)sizeof(Wishlist::list())?></span>)</a></li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--rewards is-active pe_none">
                        <a href="/reward">Бонусная программа</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--customer-logout">
                        <a class="js_add_ld" href="/logout" data-no-instant="">Выйти</a>
                    </li>
                </ul>
			</nav>
		</div>
		<div class="col-12 col-md-9 sp-myaccount-content is_sticky_content">
			<div class="theiaStickySidebar">
				<p clas="mt__30"><strong>Бонусная программа</strong></p>
                <p>Ваш баланс бонусной программы: <b><?= isset($bonus['availableBonuses']) ? $bonus['availableBonuses'] : 0 ?></b></p>
				
				<? if (sizeof($orders) > 0): ?>
					<table>
						<tr>
							<th>Номер заказа</th>
							<th>Дата заказа</th>
							<th>Сумма заказа</th>
							<th>Бонусов получено</th>
							<th>Бонусов потрачено</th>
						</tr>
					<?foreach ($orders as $o):?>
						<tr>
							<th>Заказ #<?=$o->id?></th>
							<td><?=$o->created_at?></td>
							<td><?=$o->products_sum?> ₽</td>
							<td><?=$o->bonus_plus_sum?> ₽</td>
							<td><?=$o->bonus_minus_sum?> ₽</td>
						</tr>
					<? endforeach; ?>
					</table>
				<? endif; ?>
			</div>
		</div>
	</div>
</div>