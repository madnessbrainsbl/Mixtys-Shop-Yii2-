<?php
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;

use app\models\Cart;

$cart = Cart::list();
?>

<div class="mb__60">
	<div class="page-head tc pr oh page_head_template--15249916788922__heading">
		<div class="container pr z_100">
			<div class="row al_center fl_center title_10 ">
	            <div class="col-auto col-md" style="text-align: left;">
	                <h3 class="dib tc section-title fs__24">Корзина</h3>
	            </div>
	        </div>
		</div>
	</div>
	<style data-shopify="">
		.section-title{text-align: left;text-transform: uppercase;}
		.page_head_template--15249916788922__heading {padding: 16px 0}
		@media (min-width: 768px){.page_head_template--15249916788922__heading {padding: 22px 0} }
		.page_head_template--15249916788922__heading:before {
			background-color: #000;opacity: 0.0
		}
		.page_head_template--15249916788922__heading .parallax-inner {
	     background-repeat: no-repeat;
	    background-size: cover;
	    background-attachment: scroll;
	    background-position: center center;
		}
	</style>
	<div id="shopify-section-template--15249916559546__main" class="shopify-section cart_page_section container mt__60 id_main_cart">
	<? if (sizeof($cart['items']) == 0): ?>
		<div class="empty_cart_page tc">
			<i class="las la-shopping-bag pr mb__30 fs__90"></i>
			<h4 class="cart_page_heading mg__0 mb__20 tu fs__30">Ваша корзина пуста.</h4>
			<div class="cart_page_txt">Прежде чем перейти к оформлению заказа, вы должны добавить несколько товаров в корзину. <br> Вы найдете много всего в каталоге нашего магазина.</div>
			<div class="mt__30"></div>
			<p class="mb__15"><a class="button button_primary tu js_add_ld" href="/shop">Вернуться в магазин</a></p>
		</div>
	<? else: ?>
		<div class="kalles-section cart_page_section container mt__60">
            <form action="#" method="post" class="frm_cart_ajax_true frm_cart_page nt_js_cart pr oh ">
<!--
                <div class="cart_header">
                    <div class="row al_center">
                        <div class="col-5">Товар</div>
                        <div class="col-3 tc">Стоимость</div>
                        <div class="col-2 tc">Количество</div>
                        <div class="col-2 tc tr_md">Цена</div>
                    </div>
                </div>
-->
                <div class="cart_items js_cat_items">
                <? foreach ($cart['items'] as $i): ?>
                    <div class="cart_item mini_cart_item js_cart_item product" data-product="<?=$i['id']?>" data-size="<?=$i['sizeId']?>">
                        <div class="ld_cart_bar"></div>
                        <div class="row al_center">
                            <div class="col-12 col-md-12 col-lg-5">
                                <div class="page_cart_info flex al_center">
                                    <a href="/shop/<?=$i['id']?>">
                                        <img class="lazyload w__100 lz_op_ef" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%201128%201439%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" data-src="<?=$i['image']?>" alt="">
                                    </a>
                                    <div class="mini_cart_body ml__15">
                                        <h5 class="mini_cart_title mg__0 mb__5"><a href="/shop/<?=$i['id']?>"><?=$i['name']?></a><br/><?=$i['color']?>, <?=$i['size']?></h5>
                                        <div class="mini_cart_meta"><p class="cart_selling_plan"></p></div>
                                        <div class="mini_cart_tool mt__10">
                                            <a href="#" class="cart_ac_remove js_cart_rem ttip_nt tooltip_top_right" data-product="<?=$i['id']?>" data-size="<?=$i['sizeId']?>"><span class="tt_txt">Удалить</span>
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 col-lg-3 tc__ tc_lg">

                            </div>
                            <div class="col-12 col-md-4 col-lg-2 tc mini_cart_actions">
                                <div class="quantity pr mr__10 qty__true">
                                    <input type="number" class="input-text qty text tc qty_cart_js" step="1" min="0" max="9999" value="<?=$i['quantity']?>">
                                    <div class="qty tc fs__14">
                                        <button type="button" class="plus db cb pa pd__0 pr__15 tr r__0">
                                            <i class="facl facl-plus"></i></button>
                                        <button type="button" class="minus db cb pa pd__0 pl__15 tl l__0 qty_1">
                                            <i class="facl facl-minus"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 col-lg-2 tc__ tr_lg">
                                <span class="cart-item-price fwm cd js_tt_price_it"><?=$i['price']?> ₽</span>
                            </div>
                        </div>
                    </div>
                <? endforeach; ?>
                </div>
                <div class="cart__footer mt__60">
                    <div class="row">
                        <div class="col-12 col-md-6 cart_actions tl_md tc order-md-2 order-2 mb__50">
                            
                        </div>
                        <div class="col-12 tr_md tc order-md-4 order-4 col-md-6">
                            <div class="total row in_flex fl_between al_center cd fs__18 tu">
                                <div class="col-auto"><strong>Итого:</strong></div>
                                <div class="col-auto tr js_cat_ttprice fs__20 fwm">
                                    <div class="cart_tot_price"><span><?=$cart['total']?></span> ₽</div>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <p class="db txt_tax_ship mb__5">Стоимость доставки будет рассчитана во время оформления заказа</p>
                            <a href="/checkout" class="button btn-checkout button_primary mt__10 mb__10 js_add_ld d-inline-flex justify-content-center align-items-center text-white">Оформить заказ</a>
                        </div>
                    </div>
                </div>
            </form>
		</div>
	<? endif; ?>
		
		<style>.t4s_agree_wrap {display: inline}.t4s_agree_wrap .css_agree_ck~svg, .t4s_agree_wrap .js_agree_ck~svg {top: 2px;}.empty_cart_page a.button.button_primary {display: -ms-inline-flexbox;display: inline-flex; -ms-flex-align: center;align-items: center;-ms-flex-pack: center;justify-content: center;}@media (max-width:1024px){.cart_page_section .cat_img_trust img{width:100%!important}}.template-cart .cart_threshold{padding:8px 20px;box-shadow:none;border:0;font-size:14px;color:#222;line-height:normal}.template-cart .mini_cart_actions{margin-top:0}.template-cart .mini_cart_actions .quantity{margin:0 auto}.template-cart .cart_item{padding-top:1.875rem;padding-bottom:1.875rem;border-top:1px solid #ddd;position:relative;overflow:hidden}.template-cart .cart_item:last-child{border-bottom:1px solid #ddd}.template-cart .mini_cart_meta{font-size:13px}.template-cart .cart_header{font-size:14px;color:#222;text-transform:uppercase;font-weight:600;padding:20px 0 6px}.template-cart .page_cart_info img{min-width:120px;max-width:120px;display:block}.frm_cart_page .mini_cart_title{font-size:14px;line-height:20px;color:#222;display:block}.frm_cart_page .cart_ac_edit svg,.frm_cart_page .cart_ac_remove svg{width:20px;height:20px;stroke-width:1.5}.frm_cart_page .mini_cart_actions .quantity{min-width:120px;width:120px;height:40px;border:1px solid #222;text-align:center;border-radius:40px;display:block}.frm_cart_page input#couponcode{width:auto;display:inline-block;min-width:290px}.template-cart .shipping_calculator{position:relative;border:1px solid #e3e3e3;padding:50px 30px}#response_calcship .shippingcalc_mess{margin-top: 30px;}.template-cart .shipping_calculator h3{position:absolute;top:0;left:50%;margin:0;padding:0 14px 0 18px;-webkit-transform:translate(-50%,-50%);transform:translate(-50%,-50%);background:#fff;white-space:nowrap;display:inline-block;font-size:24px;font-weight:600}.template-cart .shipping_calculator input[type=text],.template-cart .shipping_calculator select{border-radius:30px}.template-cart .shipping_calculator input.get_rates{background-color:#56cfe1;cursor:pointer;border:2px solid #56cfe1;padding:6px 35px;color:#fff;border-radius:40px;font-size:14px;font-weight:600;min-height:40px;width:100%;text-transform:uppercase;transition:all .2s ease-in-out}.gift_wrap_info svg{top:4px}.shipping_calc_page.loading p{opacity:0}.frm_cart_page .gift_item_true .mini_cart_title{pointer-events:none}.shipping_calc_page .nt_svg_loader{top: 50%;left: 50%;-webkit-transform: translate(-50%,-50%);transform: translate(-50%,-50%);}.shipping_calc_page.loading .nt_svg_loader{display:block}.frm_cart_ajax_true .btn_update,.frm_cart_page .gift_item_true .mini_cart_actions .quantity{display:none}.frm_cart_ajax_true .btn_btn2t4,.frm_cart_ajax_true .btn_checkout{min-width:280px}.frm_cart_page input[type=checkbox].js_agree_ck{display:none}.frm_cart_page #CartSpecialInstructions{min-height:100px}@media (max-width:1024px){.template-cart .cart_header{display:none}.template-cart .cart_item{padding-top:0;padding-bottom:15px;border:1px solid #ddd}.template-cart .cart_item .row>:first-child{border-bottom:1px solid #ddd;margin-bottom:15px}.template-cart .cart_item:not(:first-child){margin-top:1.25rem}.template-cart .mini_cart_body{padding:10px 5px 10px 0}}@media (max-width:767px){.template-cart .shipping_calculator{padding: 50px 20px}.template-cart .cart_item .cart_meta_prices,.template-cart .cart_item .mini_cart_actions{border-bottom:1px solid #ddd;margin-bottom:8px;padding-bottom:8px}.frm_cart_page .gift_item_true .cart_meta_prices,.frm_cart_page .gift_item_true .mini_cart_actions{display:none}.template-cart .cart_item,.template-cart .cart_item:last-child{border:0;border-bottom:1px solid rgba(129,129,129,.2);padding-bottom:20px}.template-cart .cart_item>.row{padding-top:5px;padding-left:140px;position:relative;min-height:136px}.template-cart .mini_cart_body{margin-left:0;padding:0}.template-cart .cart_item .cart_meta_prices,.template-cart .cart_item .mini_cart_actions{border-bottom:1px dashed rgba(129,129,129,.2)}.template-cart .cart_item .row>:first-child{position:static;border:0;padding-bottom:8px;margin-bottom:8px;border-bottom:1px dashed rgba(129,129,129,.2)}.template-cart .page_cart_info>a{position:absolute;left:5px;top:0}.template-cart .frm_cart_page .mini_cart_actions .quantity{margin:0}.template-cart .cart_item:not(:first-child){margin-top:0;padding-top:25px}}@media (min-width:768px){.frm_cart_page [type=submit]{width:auto}.frm_cart_page .button.btn_update{margin-right:15px}.frm_cart_page .btn_checkout{margin-top:20px}}</style>
</div>

