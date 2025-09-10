<?php
use yii\helpers\Html;
use yii\helpers\Url;

use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;

use app\models\Cart;
use app\models\Categories;
use app\models\Wishlist;

$asset = \app\assets\AppAsset::register($this);

$user = \Yii::$app->user->identity;
$isGuest = Yii::$app->user->isGuest;
$session_id = Yii::$app->getSession()->id;

$menu = [];
$categories = Categories::find()->where(['hidden' => 0])->orderBy('order_num')->all();

$cart = Cart::getCartCounts();
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html class="no-js" lang="ru">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="apple-mobile-web-app-title" content="MIXTYS">
    
    <!-- Заголовок -->
    <? if (isset($this->params['title']) && $this->params['title'] != ''){ ?>
        <title><?=$this->params['title']?></title>
    <? } else { ?>
        <title><?= Html::encode($this->title) ?> - MIXTYS</title>
    <? } ?>

    <!-- Favicon - ОБЯЗАТЕЛЬНЫЕ ТЕГИ -->
    <!-- 1. ICO в корне — БРАУЗЕРЫ ИЩУТ ЕГО ПЕРВЫМ -->
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
    <link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png">

    <!-- 2. Современные форматы -->
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="/android-chrome-512x512.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <!-- 3. Манифест (для PWA и умных телефонов) -->
    <link rel="manifest" href="/site.webmanifest">

    <!-- 4. Дополнительные мета-теги -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=no">
    <meta content="telephone=no" name="format-detection" />
    <meta name="HandheldFriendly" content="true" />

    <!-- Прочие ссылки (оставьте как есть) -->
    <link rel="prefetch" as="document" href="http://51.250.110.214">
    <link rel="dns-prefetch" href="https://cdn.shopify.com" crossorigin>
    <link rel="preconnect" href="https://cdn.shopify.com" crossorigin>
    <link rel="preconnect" href="https://monorail-edge.shopifysvc.com">
    <link rel="dns-prefetch" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <?php $this->head() ?>
    <?= Html::csrfMetaTags(); ?>

    <!-- Ваши стили -->
    <style>
        /* ваш CSS остаётся без изменений */
    </style>
</head>
	<body class="lazy_icons btnt4_style_2 zoom_tp_2 css_scrollbar template-index cart_pos_side kalles_toolbar_true hover_img2 swatch_style_rounded swatch_list_size_small label_style_rounded wrapper_full_width header_full_true header_sticky_true des_header_7 h_banner_true top_bar_true prs_bordered_grid_1 search_pos_full lazyload">
		<?php $this->beginBody() ?>
		<div id="nt_wrapper">

		    <div id="kalles-section-header_top" class="kalles-section">
		        <div class="h__top bgbl pt__10 pb__10 fs__12 flex fl_center al_center"><div class="container">
   <div class="row al_center"><div class="col-lg-6 col-12 tc tl_lg col-md-12 dn_false_1024"><div class="header-text"><i class="pegk pe-7s-call ml__15"></i><a href="tel:84993913141">+7 (499) 391 31 41</a>  <i class="pegk pe-7s-call ml__15"> </i><a href="tel:+79256313151">+7 (925) 631 31 51</a> <i class="pegk pe-7s-mail ml__15"></i> <a class="cg" href="mailto:info@mixtys.ru">info@mixtys.ru</a></div></div><div class="col-lg-4 col-12 tc col-md-12 dn_false_1024"><div class="header-text">Дарим до <span class="cr">10000 бонусов</span>! <a href="/shop">Покупайте сейчас!</a></div></div><div class="col-lg-4 col-12 tc col-md-12 tr_lg dn_true_1024"></div></div>
</div></div>
		    </div>
		    <header id="ntheader" class="ntheader header_7 h_icon_iccl">
		        <div class="ntheader_wrapper pr z_200">
		            <div id="kalles-section-header_7" class="kalles-section sp_header_mid">
		                <div class="header__mid pl__15 pr__15">
		                    <div class="row al_center">
		                        <div class="col-lg-12 col-3 dn_lg">
		                            <a href="#" data-id="#nt_menu_canvas" class="push_side push-menu-btn lh__1 flex al_center">
		                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="16" viewBox="0 0 30 16">
		                                    <rect width="30" height="1.5"></rect>
		                                    <rect y="7" width="20" height="1.5"></rect>
		                                    <rect y="14" width="30" height="1.5"></rect>
		                                </svg>
		                            </a>
		                        </div>
		                        <div class="col-lg-12 col-6 tc">
		                            <div class="branding ts__05 lh__1">
		                                <a class="dib" href="/">
			                                <img class="w__100 logo_normal dn db_lg" src="/app/media/img/1_155x.png" srcset="/app/media/img/1_155x.png 1x,/app/media/img/1_155x@2x.png 2x" alt="Mixtys" style="width: 115px">
			                                <img class="w__100 logo_sticky dn" src="/app/media/img/1_155x.png" srcset="/app/media/img/1_155x.png 1x,/app/media/img/1_155x@2x.png 2x" alt="Mixtys" style="width: 115px">
			                                <img class="w__100 logo_mobile dn_lg" src="/app/media/img/1_155x.png" srcset="/app/media/img/1_155x.png 1x,/app/media/img/1_155x@2x.png 2x" alt="Mixtys" style="width: 115px;">
			                            </a>
		                            </div>
		                        </div>
		                        <div class="col-lg-12 col-3 cl_h7_btns tr">
		                            <div class="nt_action in_flex al_center cart_des_1">
		                                <a class="icon_search push_side cb chp" data-id="#nt_search_canvas" href="#">
			                                <i class="iccl iccl-search"></i>
			                            </a>
		                                <div class="my-account ts__05 pr dn db_md">
			                            <? if ($isGuest): ?>
		                                    <a class="cb chp db push_side" href="#" data-id="#nt_login_canvas">
			                                    <i class="iccl iccl-user"></i>
			                                </a>
			                            <? else: ?>
			                            	<a class="cb chp db" href="/profile">
			                                    <i class="iccl iccl-user"></i>
			                                </a>
			                            <? endif; ?>
		                                </div>
		                                <a class="icon_like cb chp pr dn db_md js_link_wis" href="/wishlist">
		                                    <i class="iccl iccl-heart pr">
		                                    	<span class="op__0 ts_op pa tcount bgb br__50 cw tc"><?=(int)sizeof(Wishlist::list())?></span>
		                                    </i>
		                                </a>
		                                <div class="icon_cart pr push_side in_flex al_center" data-id="#nt_cart_canvas">
			                                <a class="pr cb chp dib" href="/cart">
				                                <i class="iccl iccl-cart">
				                                	<span class="op__0 ts_op pa tcount jsccount bgb br__50 cw tc"><?=$cart['quantity']?></span>
				                                </i>
				                            </a>
				                            <span class="js_cat_ttprice ch_tt_price dn dib_lg ml__15 fwm cd"><span><?=(int)$cart['total']?></span> ₽</span>
										</div>
		                            </div>
		                        </div>
		                        
		                        <div class="col-lg-12 tc cl_h7_group mt__20 dn db_lg">
			                        
		                        </div>
		                        <div class="col-12 dn db_lg mt__10 mb__30 tc">
		                            <nav id="nav_header7" class="nav_header7 nt_navigation center-xs">
                                    <ul class="nt_mb_menu">
                                        <li id="item_header_7-0" class="menu-item item-level-0">
                                            <a href="/" target="_self">ГЛАВНАЯ</a>
                                        </li>
                                        <? foreach ($categories as $c): ?>
                                            <? if ($c['parent_1_id'] == 0): ?>
                                                <li class="menu-item item-level-0 menu-item-has-children only_icon_false">
                                                    <a href="/shop/<?=$c['slug']?>">
                                                        <span class="nav_link_txt flex al_center"><?=mb_strtoupper($c['name'])?></span>
                                                        <span class="nav_link_icon ml__5"></span>
                                                    </a>
                                                    <ul class="sub-menu">
                                                        <li class="menu-item item-level-1 current_item">
                                                            <a href="/shop/<?=$c['slug']?>">Показать все</a>
                                                        </li>
                                                        <? foreach ($categories as $c2): ?>
                                                            <? if ($c2['parent_1_id'] == $c['id'] && $c2['parent_2_id'] == 0): ?>
                                                                <li class="menu-item item-level-1 menu-item-has-children only_icon_false">
                                                                    <a href="/shop/<?=$c['slug']?>/<?=$c2['slug']?>">
                                                                        <span class="nav_link_txt flex al_center"><?=$c2['name']?></span>
                                                                        <span class="nav_link_icon ml__5"></span>
                                                                    </a>
                                                                    <ul class="sub-sub-menu">
                                                                        <li class="menu-item item-level-2">
                                                                            <a href="/shop/<?=$c['slug']?>/<?=$c2['slug']?>">Показать все</a>
                                                                        </li>
                                                                        <? foreach ($categories as $c3): ?>
                                                                            <? if ($c3['parent_2_id'] == $c2['id'] && $c3['parent_3_id'] == 0): ?>
                                                                                <li class="menu-item item-level-2 menu-item-has-children only_icon_false">
                                                                                    <a href="/shop/<?=$c['slug']?>/<?=$c2['slug']?>/<?=$c3['slug']?>">
                                                                                        <span class="nav_link_txt flex al_center"><?=$c3['name']?></span>
                                                                                        <span class="nav_link_icon ml__5"></span>
                                                                                    </a>
                                                                                    <ul class="sub-sub-sub-menu">
                                                                                        <li class="menu-item item-level-3">
                                                                                            <a href="/shop/<?=$c['slug']?>/<?=$c2['slug']?>/<?=$c3['slug']?>">Показать все</a>
                                                                                        </li>
                                                                                        <? foreach ($categories as $c4): ?>
                                                                                            <? if ($c4['parent_3_id'] == $c3['id']): ?>
                                                                                                <li class="menu-item item-level-3">
                                                                                                    <a href="/shop/<?=$c['slug']?>/<?=$c2['slug']?>/<?=$c3['slug']?>/<?=$c4['slug']?>"><?=$c4['name']?></a>
                                                                                                </li>
                                                                                            <? endif; ?>
                                                                                        <? endforeach; ?>
                                                                                    </ul>
                                                                                </li>
                                                                            <? endif; ?>
                                                                        <? endforeach; ?>
                                                                    </ul>
                                                                </li>
                                                            <? endif; ?>
                                                        <? endforeach; ?>
                                                    </ul>
                                                </li>
                                            <? endif; ?>
                                        <? endforeach; ?>

                                        <li id="item_9ee81c01-5cf6-4ca4-801f-7aa375653993" class="menu-item item-level-0 menu-item-has-children only_icon_false">
                                            <a href="/looks">
                                                <span class="nav_link_txt flex al_center">ОБРАЗЫ</span>
                                                <span class="nav_link_icon ml__5"></span>
                                            </a>
                                            <ul class="sub-menu">
	                                            <li class="menu-item item-level-1">
		                                            <a href="/looks">Показать все</a>
		                                        </li>
                                                <li class="menu-item item-level-1 only_icon_false">
                                                    <a href="/looks/women">Женские</a>
                                                    
                                                </li>
                                                <li class="menu-item item-level-1 only_icon_false">
                                                    <a href="/looks/men">Мужские</a>
                                                </li>
                                                <li class="menu-item item-level-1 only_icon_false">
                                                    <a href="/looks/kids">Детские</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li id="item_2f47078b-0d15-4b28-b055-7b611360c77a" class="menu-item item-level-0">
                                            <a href="/stylists" target="_self">СТИЛИСТЫ</a>
                                        </li>
                                        <li id="item_1fa894e7-0190-470f-b87d-9e0a8a313975" class="menu-item item-level-0">
                                            <a href="/brands" target="_self">БРЕНДЫ</a>
                                        </li>
                                        <li id="item_881ef988-94a3-4978-a7a7-8153805729c5" class="menu-item item-level-0">
                                            <a href="/delivery">ДОСТАВКА</a>
                                        </li>
                                        <li id="item_ea90e19a-ff8f-4941-b96b-d338883bcd66" class="menu-item item-level-0">
                                            <a href="/partnership">СОТРУДНИЧЕСТВО</a>
                                        </li>
                                        <li id="item_9b971cdb-1cc0-44d7-a243-3e46722fedbb" class="menu-item item-level-0 menu-item-has-children only_icon_false">
                                            <a href="/blogs" target="_self">
                                                <span class="nav_link_txt flex al_center">БЛОГ</span>
                                                <span class="nav_link_icon ml__5"></span>
                                            </a>
                                            <ul class="sub-menu">
                                                <li class="menu-item item-level-1">
                                                    <a href="/blogs/%D0%BD%D0%BE%D0%B2%D0%BE%D1%81%D1%82%D0%B8-mixtys">Новости Mixtys</a>
                                                </li>
                                                <li class="menu-item item-level-1">
                                                    <a href="/pages/%D0%B1%D0%BB%D0%BE%D0%B3%D0%B8-%D0%BE%D1%82-%D0%B1%D1%80%D0%B5%D0%BD%D0%B4%D0%BE%D0%B2">Блоги от Брендов</a>
                                                </li>
                                                <li class="menu-item item-level-1">
                                                    <a href="/pages/%D1%81%D1%82%D0%B8%D0%BB%D0%B8%D1%81%D1%82%D1%8B">Блоги от Стилистов</a>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </nav>
		                        </div>
		                        <div class="col-12 dn db_lg tc">
		                            <div class="nt-social">
		                                <a href="https://www.facebook.com" class="facebook cb ttip_nt tooltip_top"><span class="tt_txt">Follow on Facebook</span><i class="facl facl-facebook"></i></a>
		                                <a href="https://twitter.com" class="twitter cb ttip_nt tooltip_top"><span class="tt_txt">Follow on Twitter</span><i class="facl facl-twitter"></i></a>
		                                <a href="https://www.instagram.com" class="instagram cb ttip_nt tooltip_top"><span class="tt_txt">Follow on Instagram</span><i class="facl facl-instagram"></i></a>
		                                <a href="https://www.linkedin.com" class="linkedin cb ttip_nt tooltip_top"><span class="tt_txt">Follow on Linkedin</span><i class="facl facl-linkedin"></i></a>
		                                <a href="https://www.pinterest.com" class="pinterest cb ttip_nt tooltip_top"><span class="tt_txt">Follow on Pinterest</span><i class="facl facl-pinterest"></i></a>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		            </div>
		        </div>
		    </header>
		    <!-- end header -->
			<div id="nt_content">			
			<?=$content?>    
			</div>
		
		    <!-- footer -->
		    <footer id="nt_footer" class="bgbl footer-1">
		        <div id="kalles-section-footer_top" class="kalles-section footer__top type_instagram">
			        <div class="footer__top_wrap footer_sticky_false footer_collapse_true nt_bg_overlay pr oh pb__30 pt__80">
						<div class="container pr z_100">
							<div class="row">
								<div class="col-lg-15 col-md-6 col-12 mb__50 order-lg-1 order-1">
									<aside id="block_1581507819652" class="widget widget_text widget_logo">
										<h3 class="widget-title fwsb flex al_center fl_between fs__16 mg__0 mb__30"><span class="txt_title">Контакты</span><span class="nav_link_icon ml__5"></span></h3>
										<div class="textwidget widget_footer tl_md tl">
											<div class="footer-contact">
												<p><i class="pegk pe-7s-mail"></i><span> <a href="mailto:info@mixtys.ru">info@mixtys.ru</a></span></p>
												<p><i class="pegk pe-7s-call "></i> <a href="tel:+74993913141"><span>+7 (499) 391 31 41</span></a></p>
												<p><i class="pegk pe-7s-call "></i> <a href="tel:+79256313151"><span>+7 925 817 18 18</span></a></p>
												<p><i class="facl facl-whatsapp "></i> <a href="https://wa.me/79256313151"><span>Whats App</span></a></p>
												
											</div>
										</div>
									</aside>
								</div>
								<div class="col-lg-15 col-md-6 col-12 mb__50 order-lg-2 order-1">
									<aside id="block_1581507828337" class="widget widget_nav_menu">
										<h3 class="widget-title fwsb flex al_center fl_between fs__16 mg__0 mb__30"><span class="txt_title">Покупателям</span><span class="nav_link_icon ml__5"></span></h3>
										<div class="menu_footer widget_footer">
											<ul class="menu">
												<li class="menu-item"><a href="/delivery">Доставка</a></li>
												<li class="menu-item"><a href="/return">Возврат товара</a></li>
												<li class="menu-item"><a href="/terms">Условия пользования</a></li>
												<li class="menu-item"><a href="/privacy">Политика конфиденциальности</a></li>
											</ul>
										</div>
		            				</aside>
								</div>
								<div class="col-lg-15 col-md-6 col-12 mb__50 order-lg-3 order-1">
									<aside id="block_1581507840818" class="widget widget_nav_menu">
										<h3 class="widget-title fwsb flex al_center fl_between fs__16 mg__0 mb__30"><span class="txt_title">Mixtys</span><span class="nav_link_icon ml__5"></span></h3>
										<div class="menu_footer widget_footer">
											<ul class="menu">
												<li class="menu-item"><a href="/about">О проекте</a></li>
												<li class="menu-item"><a href="/loyalty">Бонусная программа</a></li>
												<li class="menu-item"><a href="/referral">Реферальная программа</a></li>
												<li class="menu-item"><a href="/vacancies">Вакансии</a></li>
											</ul>
										</div>
		            				</aside>
								</div>
								<div class="col-lg-4 col-md-6 col-12 mb__50 order-lg-4 order-1">
									<aside id="block_1581507835369" class="widget widget_text">
										<h3 class="widget-title fwsb flex al_center fl_between fs__16 mg__0 mb__30"><span class="txt_title">Подписаться на коллекции</span><span class="nav_link_icon ml__5"></span></h3>
										<div class="textwidget widget_footer newl_des_3">
											<p>Подпишитесь на рассылку, чтобы получать информацию о новых поступлениях</p>
											<form id="mc4wp-form-footer_top" role="form" action="" class="js_mail_agree pr z_100 mc4wp-form mc4wp-form-footer_top" method="post">
        										<div class="mc4wp-form-fields">
													<div class="signup-newsletter-form row no-gutters pr oh ">
														<div class="col-md col-12 col_email"><input type="email" name="EMAIL" placeholder="Почта" value="" class="tc tl_md class_ip input-text" required="required"></div>
														<div class="col-md-auto col-12"><button type="submit" class="css_add_ld btn_new_icon_false w__100 submit-btn truncate"><span>Подписаться</span></button></div>
													</div>
												</div>
												<div class="mc4wp-response">
													<div class="shopify-message success_message dn"><i class="las la-check"></i>Спасибо за подписку</div>
													<div class="shopify-warning dn"><i class="las la-exclamation-triangle"></i><span class="error_message"></span></div>
												</div>
											</form>
											<style>.payment_footer_svg img {padding: 2.5px;height: 30px;}</style>
					            			<p class="mt__20 payment_footer_svg">
						            			<img class=" ls-is-cached lazyloadt4sed" src="/app/media/img/visa.svg" alt="visa">
						            			<img class=" ls-is-cached lazyloadt4sed" src="/app/media/img/mastercard.svg" alt="master">
											</p>
										</div>
		            				</aside>
								</div>
							</div>
						</div>
					</div>
		        </div>
		        <div id="kalles-section-footer_bot" class="kalles-section footer__bot">
		            <div class="footer__bot_wrap pt__20 pb__20">
		                <div class="container pr tc">
		                    <div class="row">
		                        <div class="col-lg-12 col-md-12 col-12 col_1 f_bot_bt_copy">© <?=date('Y')?> <span class="cp">mixtys</span> - Все права защищены. Контент является собственностью mixtys.</div>
		                    </div>
		                </div>
		            </div>
		        </div>
		    </footer>
		</div>
		
		<div id="shopify-section-toolbar_mobile" class="shopify-section">
			<div class="kalles_toolbar kalles_toolbar_label_true ntpf r__0 l__0 b__0 flex fl_between al_center"><div class="type_toolbar_home kalles_toolbar_item">
				<a href="/">
					<span class="toolbar_icon"></span><span class="kalles_toolbar_label">Главная</span>
				</a>
			</div>
			<div class="type_toolbar_link type_toolbar_551a8707-40b2-4896-8891-17c6e7c5c484 kalles_toolbar_item">
				<a href="/looks">
					<img class=" ls-is-cached lazyloadt4sed" src="https://cdn.shopify.com/s/files/1/0586/8394/9242/files/1_bb4d7249-b7f9-48f9-a056-81976465fca4_x40.png?v=1643721113" data-src="https://cdn.shopify.com/s/files/1/0586/8394/9242/files/1_bb4d7249-b7f9-48f9-a056-81976465fca4_x40.png?v=1643721113" alt="">
					<span class="kalles_toolbar_label">Образы</span>
				</a>
			</div>
			<div class="type_toolbar_shop kalles_toolbar_item">
				<a href="/shop">
					<span class="toolbar_icon"></span><span class="kalles_toolbar_label">Магазин</span>
				</a>
			</div>
			<div class="type_toolbar_wish kalles_toolbar_item">
				<a rel="nofollow" class="ssw-link-fave-menu ssw-link-fave-menu-hide-count" href="/wishlist">
					<span class="toolbar_icon">
						<span class="jswcount ssw-counter-fave-menu toolbar_count ssw-hide"><?=(int)sizeof(Wishlist::list())?></span>
					</span>
					<span class="kalles_toolbar_label">Подборки</span>
				</a>
			</div>
			<div class="type_toolbar_account kalles_toolbar_item">
		    <? if ($isGuest): ?>
	        	<a href="/profile" class="push_side" data-id="#nt_login_canvas">
					<span class="toolbar_icon"></span>
					<span class="kalles_toolbar_label">Аккаунт</span>
				</a>
			<? else: ?>
				<a href="/profile">
					<span class="toolbar_icon"></span>
					<span class="kalles_toolbar_label">Аккаунт</span>
				</a>
			<? endif; ?>
			</div>
		</div>
		
	</div>

		<div id="quick-view-tpl" class="dn"></div>
		<div id="quick-shop-tpl" class="dn"></div>
		<div id="nt_cart_canvas" class="nt_fk_canvas dn">
		<?
			echo $this->context->renderPartial('/ajax/cart.php', [
				'cart' => Cart::list()
			]);
		?>
		</div>
		<div id="nt_search_canvas" class="nt_fk_canvas dn lazyloadt4sed" data-rendert4s="/search?q=&amp;view=pp" data-currentrendert4s=""><div class="nt_mini_cart flex column h__100">
			<div class="mini_cart_header flex fl_between al_center"><h3 class="widget-title tu fs__16 mg__0">Поиск по сайту</h3><i class="close_pp pegk pe-7s-close ts__03 cd"></i></div>
			<div class="mini_cart_wrap">
				<form action="/search" method="get" class="search_header mini_search_frm pr js_frm_search" role="search">
					<input type="hidden" name="type" value="product">
					<input type="hidden" name="options[unavailable_products]" value="last">
					<input type="hidden" name="options[prefix]" value="last">
					<div class="frm_search_cat mb__20">
			            <select name="type">
							<option value="*">Категории</option>
							<option value="1">Женское</option>
							<option value="2">Мужское</option>
						</select>
					</div>
					<div class="frm_search_input pr oh">
						<input class="search_header__input js_iput_search" autocomplete="off" type="text" name="q" placeholder="Искать товары">
						<button class="search_header__submit js_btn_search pe_none" type="submit"><i class="iccl iccl-search"></i></button>
					</div>
					<div class="ld_bar_search"></div>
				</form>
			</div>
		</div>
		</div>
	<? if ($isGuest): ?>
		<div id="nt_login_canvas" class="nt_fk_canvas dn lazyloadt4sed" data-rendert4s="/cart/?view=login" data-currentrendert4s="">
			<form method="post" action="/signin" id="customer_login" accept-charset="UTF-8" novalidate="novalidate" class="nt_mini_cart flex column h__100 is_selected">
				<input type="hidden" name="_csrf" value="<?=\Yii :: $app->getRequest()->getCsrfToken()?>" />
				<div class="mini_cart_header flex fl_between al_center">
					<div class="h3 widget-title tu fs__16 mg__0">Вход</div>
					<i class="close_pp pegk pe-7s-close ts__03 cd"></i>
				</div>
				<div class="mini_cart_wrap">
					<div class="mini_cart_content fixcl-scroll">
						<div class="fixcl-scroll-content">
							<p class="form-row">
								<label for="CustomerEmail">Почта <span class="required">*</span></label>
								<input type="email" name="LoginForm[username]" id="CustomerEmail" autocomplete="email" autocorrect="off" autocapitalize="off">
							</p>
							<p class="form-row">
								<label for="CustomerPassword">Пароль <span class="required">*</span></label>
								<input type="password" value="" name="LoginForm[password]" id="CustomerPassword">
							</p>
							<input type="submit" class="button button_primary w__100 tu js_add_ld" value="Войти">
							<br>
							<p class="mb__10 mt__20">Новый покупатель? <a data-no-instant="" rel="nofollow" href="/signup" class="link_acc_old">Создать аккаунт</a></p>
							<p>Забыли пароль? <a data-no-instant="" rel="nofollow" href="/forget"  class="link_acc_old">Восстановить пароль</a></p>
						</div>
					</div>
				</div>
			</form>
		</div>
	<? endif; ?>
		
		<div class="mask-overlay ntpf t__0 r__0 l__0 b__0 op__0 pe_none"></div>
		
		<div id="nt_menu_canvas" class="nt_fk_canvas nt_sleft dn lazyloadt4sed" data-rendert4s="/search/?view=mn" data-currentrendert4s="">
			<div class="mb_nav_tabs flex al_center mb_cat_true first_cat_true">
				<div class="mb_nav_title pr flex al_center fl_center active" data-id="#shopify-section-mb_cat_js"><span class="db truncate">Каталог</span></div>
				<div class="mb_nav_title pr mb_nav_ul flex al_center fl_center" data-id="#shopify-section-mb_nav_js"><span class="db truncate">Меню</span></div>
			</div>
			<div id="shopify-section-mb_cat_js" class="mb_nav_tab active">
				<div id="shopify-section-mb_cat" class="shopify-section">
					<ul id="menu_mb_cat" class="nt_mb_menu">
					<? foreach ($categories as $c): ?>
                    <? if ($c['parent_1_id'] == 0): ?>
                        <li id="item_bf7caccb-12bf-4cca-adef-21ae34406918" class="menu-item item-level-0 menu-item-has-children only_icon_false">
                            <a href="/shop/<?=$c['slug']?>">
                                <span class="nav_link_txt flex al_center"><?=($c['name'])?></span>
                                <span class="nav_link_icon ml__5"></span>
                            </a>
                            <ul class="sub-menu">
                                <li class="menu-item item-level-1 current_item">
                                    <a href="/shop/<?=$c['slug']?>">Показать все</a>
                                </li>
                            <? foreach ($categories as $c2): ?>
                            <? if ($c2['parent_1_id'] == $c['id'] && $c2['parent_2_id'] == 0): ?>
                                <li class="menu-item item-level-1 menu-item-has-children only_icon_false">
                                    <a href="/shop/<?=$c2['slug']?>">
                                        <span class="nav_link_txt flex al_center"><?=$c2['name']?></span>
                                        <span class="nav_link_icon ml__5"></span>
                                    </a>
                                    <ul class="sub-sub-menu">
                                        <li class="menu-item item-level-2">
                                            <a href="/shop/<?=$c2['slug']?>">Показать все</a>
                                        </li>
                                    <? foreach ($categories as $c3): ?>
									<? if ($c3['parent_2_id'] == $c2['id'] && $c2['parent_3_id'] == 0): ?>
                                        <li id="item_bf7caccb-12bf-4cca-adef-21ae34406918" class="menu-item item-level-2 menu-item-has-children only_icon_false">
                                            <a href="#">
                                                <span class="nav_link_txt flex al_center"><?=$c3['name']?></span>
                                                <span class="nav_link_icon ml__5"></span>
                                            </a>
                                            <ul class="sub-sub-sub-menu">
                                            <? foreach ($categories as $c4): ?>
											<? if ($c4['parent_3_id'] == $c3['id']): ?>
                                                <li class="menu-item item-level-3">
                                                    <a href="/shop/<?=$c3['slug']?>">Показать все</a>
                                                </li>
                                            <? endif; ?>
											<? endforeach; ?>
                                            </ul>
                                        </li>
                                    <? endif; ?>
                                    <? endforeach; ?>
                                    </ul>
                                </li>
                            <? endif; ?>
                            <? endforeach; ?>
                            </ul>
                        </li>
                    <? endif; ?>
                    <? endforeach; ?>
						<li id="item_ffe47d9e-29c9-45de-93b4-cdc710aceaa1" class="menu-item item-level-0 menu-item-has-children only_icon_false">
							<a href=""><span class="nav_link_txt flex al_center">Образы</span><span class="nav_link_icon ml__5"></span></a>
							<ul class="sub-menu">
								<li class="menu-item item-level-1"><a href="/looks">Показать все</a></li>
								<li class="menu-item item-level-1"><a href="/looks/women">Женские</a></li>
								<li class="menu-item item-level-1"><a href="/looks/men">Мужские</a></li>
							</ul>
						</li>
						<li id="item_ba4e7161-6975-4be7-9029-a69f6450645d" class="menu-item item-level-0"><a href="/stylists">Стилисты</a></li>
						<li id="item_c1e86ac7-9401-4dcf-9900-2a8cae33382f" class="menu-item item-level-0"><a href="/brands">Бренды</a></li>
					</ul>
				</div>
			</div>
			<div id="shopify-section-mb_nav_js" class="mb_nav_tab">
				<div id="shopify-section-mb_nav" class="shopify-section">
					<ul id="menu_mb_ul" class="nt_mb_menu">
					<? if ($isGuest): ?>
						<li id="item_mb_acc" class="menu-item item-level-0 menu-item-btns menu-item-acount"><a href="/account/login" class="push_side" data-id="#nt_login_canvas"><span class="iconbtns">Вход / Регистрация</span></a></li>
					<? else: ?>
						<li id="item_mb_acc" class="menu-item item-level-0 menu-item-btns menu-item-acount menu-item-has-children only_icon_false nt_opended">
							<a href="/profile">
								<span class="iconbtns">Личный кабинет</span>
								<span class="nav_link_icon ml__5"></span>
							</a>
							<ul class="sub-menu" style="display: block;">
                            	<li><a href="/profile">Профиль</a></li>
								<li><a href="/wishlist">Подборки товаров</a></li>
								<li><a href="/logout" data-no-instant="">Выйти</a></li>
							</ul>
						</li>
					<? endif; ?>
						<li id="item_mb_wis" class="menu-item item-level-0 menu-item-btns menu-item-wishlist"><a class="js_link_wis" href="/wishlist"><span class="iconbtns">Подборки</span></a></li>
						<li id="item_mb_nav-1" class="menu-item item-level-0"><a href="/cart" target="_self"><i class="las la-shopping-cart mr__10 fs__20"></i>Корзина</a></li>
						<li id="item_mb_sea" class="menu-item item-level-0 menu-item-btns menu-item-sea push_side" data-id="#nt_search_canvas"><a href="/search"><span class="iconbtns">Поиск</span></a></li>
						<li id="item_054632b2-b9f5-4444-ad53-d3376bc92aef" class="menu-item item-level-0 menu-item-has-children only_icon_false">
							<a href="" target="_self"><span class="nav_link_txt flex al_center">Блог</span><span class="nav_link_icon ml__5"></span></a>
							<ul class="sub-menu">
								<li class="menu-item item-level-1"><a href="/blogs/%D0%BD%D0%BE%D0%B2%D0%BE%D1%81%D1%82%D0%B8-mixtys">Новости Mixtys</a></li>
								<li class="menu-item item-level-1"><a href="/pages/%D0%B1%D0%BB%D0%BE%D0%B3%D0%B8-%D0%BE%D1%82-%D0%B1%D1%80%D0%B5%D0%BD%D0%B4%D0%BE%D0%B2">Блоги от Брендов</a></li>
								<li class="menu-item item-level-1"><a href="/pages/%D1%81%D1%82%D0%B8%D0%BB%D0%B8%D1%81%D1%82%D1%8B">Блоги от Стилистов</a></li>
							</ul>
						</li>
						<li id="item_aec021a6-eadb-4282-89bd-d49730b48b1d" class="menu-item item-level-0 menu-item-has-children only_icon_false">
							<a href="" target="_self"><span class="nav_link_txt flex al_center">Помощь</span><span class="nav_link_icon ml__5"></span></a>
							<ul class="sub-menu">
								<li class="menu-item item-level-1"><a href="/pages/%D0%B4%D0%BE%D1%81%D1%82%D0%B0%D0%B2%D0%BA%D0%B0-1">Доставка</a></li>
								<li class="menu-item item-level-1"><a href="#">Сотрудничество</a></li>
								<li class="menu-item item-level-1"><a href="/pages/%D0%B2%D0%BE%D0%B7%D0%B2%D1%80%D0%B0%D1%82-%D1%82%D0%BE%D0%B2%D0%B0%D1%80%D0%B0-1">Возврат товара</a></li>
								<li class="menu-item item-level-1"><a href="#">Бонусная программа</a></li>
								<li class="menu-item item-level-1"><a href="#">Партнёрская программа</a></li>
							</ul>
						</li>
						<li id="item_mb_help" class="menu-item item-level-0 menu-item-infos">
							<p class="menu_infos_title">Есть вопросы?</p>
							<div class="menu_infos_text">
								<i class="pegk pe-7s-call fwb mr__10"></i><a href="tel:+74993913141">+7 (499) 391 31 41</a><br><i class="pegk pe-7s-call fwb mr__10"></i><a href="tel:+79256313151">+7 (925) 631 31 51</a><br><i class="pegk pe-7s-mail fwb mr__10"></i><a class="cg" href="mailto:info@mixtys.ru">info@mixtys.ru</a>
								<br><br>
								<div class="nt-social border_ black_">
									<a data-no-instant="" rel="noopener noreferrer nofollow" href="https://wa.me/79256313151" target="_blank" class="whatsapp cb ttip_nt tooltip_top"><span class="tt_txt">Написать WhatsApp</span><i class="facl facl-whatsapp"></i></a>
								</div>
							</div>
						</li>
					</ul>
				</div>
			</div>
		</div>
		<i class="close_pp pegk pe-7s-close ts__03 cd close_mn_t4 ntpf op__0 pe_none"></i>
		<?php $this->endBody() ?>

		<?=@$this->params['script']?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
       document.querySelectorAll('form').forEach(form => {
    const payButton = form.querySelector('button[type="submit"], input[type="submit"]');
    if (payButton && payButton.textContent.includes('Оформить заказ')) {
        return; // не блокируем
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        // ... отправка в AmoCRM
        form.submit(); // разрешаем отправку
    });
});
</script>
	</body>
</html>
<?php $this->endPage() ?>