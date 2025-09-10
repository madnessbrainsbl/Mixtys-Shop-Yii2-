<?

use app\models\Wishlist;
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;
use yii\bootstrap\ActiveForm;
use yii\bootstrap\Html;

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
             background-size: cover;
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
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard is-active pe_none">
                        <a class="js_add_ld" href="/history">История заказов</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard">
                        <a class="js_add_ld" href="/reviews">Отзывы</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard">
                        <a class="js_add_ld" href="/returned-products">Возврат товаров</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--wishlist"><a class="js_link_wis" href="/wishlist">Подборки товаров (<span class="jswcount ssw-counter-fave-menu ssw-hide"><?=(int)sizeof(Wishlist::list())?></span>)</a></li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--rewards">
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
                <p><strong>История заказов</strong></p>

                <div class="row">
                    <?php if (!empty($orders2)): ?>
                        <?php foreach ($orders2 as $order): ?>

                            <div class="col-lg-12 mb-4">
                                <div class="card">
                                    <div class="card-body">

                                        <div class="d-flex align-items-center">

                                            <h5 class="card-title d-flex mr-2">Доставлен: </h5>
                                            <p class="card-text m-0 mr-2">
                                                <?php
                                                $formatter = new IntlDateFormatter('ru_RU', IntlDateFormatter::LONG, IntlDateFormatter::NONE);
                                                $date = new DateTime($order->created_at);
                                                echo $formatter->format($date);
                                                ?>
                                            </p>
                                            <a href="<?=\yii\helpers\Url::to('return')?>">
                                                <svg width="8" height="15" viewBox="0 0 8 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1.05371 13.77L6.21538 8.60831C6.82496 7.99873 6.82496 7.00123 6.21538 6.39165L1.05371 1.22998" stroke="#222222" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>


                                        </div>

                                        <div class="row">
                                            <?php if (!empty($orderItemsOther[$order->id])): ?>
                                                <?php foreach ($orderItemsOther[$order->id] as $item): ?>
                                                    <div class="col-lg-3">
                                                        <a href="/shop/<?=$item->product_id?>" class="product_item">
                                                            <img src="<?= htmlspecialchars($item->product->image) ?>" class="card-img-top" alt="Product Image">
                                                        </a>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <div class="col-12">
                                                    <div class="alert alert-info">No items found for this order.</div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="shopify-message">
                            <i class="facl facl-ok"></i> &nbsp;&nbsp;
                            <a class="btn_link fwsb tu mr__10" href="/shop">Сделайте свой первый заказ</a>
                            Вы еще не разместили ни одного заказа.
                        </div>
                    <?php endif; ?>
                </div>

<!--                <div class="row order_history">-->
<!---->
<!--                    <div class="col-lg-12">-->
<!---->
<!--                        <div class="row">-->
<!---->
<!--                            --><?php //if (!empty($orders)): ?>
<!--                                --><?php //foreach ($orders as $order): ?>
<!---->
<!--                                    <div class="col-lg-2">-->
<!---->
<!--                                        <a href="#" class="order_history_item">-->
<!---->
<!--                                            <span class="history_item_img">-->
<!---->
<!--                                                <img src="--><?php //=$order->image?><!--" alt="img">-->
<!---->
<!--                                            </span>-->
<!---->
<!--                                        </a>-->
<!---->
<!--                                    </div>-->
<!---->
<!--                                --><?php //endforeach;?>
<!--                            --><?php //endif;?>
<!---->
<!---->
<!--                        </div>-->
<!---->
<!--                    </div>-->
<!---->
<!--                </div>-->

                <!--				<div class="table-responsive">-->
                <!--					<table>-->
                <!--						<tbody>-->
                <!--							<tr>-->
                <!--								<td class="text-left"><strong>Имя</strong></td>-->
                <!--								<td>--><?php //=$user['name']?><!-- --><?php //=$user['surname']?><!--</td>-->
                <!--							</tr>-->
                <!--							<tr>-->
                <!--								<td class="text-left"><strong>Почта:</strong></td>-->
                <!--								<td>--><?php //=$user['username']?><!--</td>-->
                <!--							</tr>-->
                <!--						</tbody>-->
                <!--					</table>-->
                <!--				</div>-->
            </div>
        </div>
    </div>
</div>
