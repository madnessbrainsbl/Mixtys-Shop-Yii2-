<?php
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;
?>
<div class="wrap_qs_pr buy_qs_false kalles-quick-shop product">
    <div class="qs_imgs_i row al_center mb__30">
        <div class="col-auto cl_pr_img">
            <div class="pr oh qs_imgs_wrap">
                <div class="row equal_nt qs_imgs nt_slider nt_carousel_qs p-thumb_qs" data-flickity='{"fade":false,"cellSelector":".qs_img_i","cellAlign":"center","wrapAround":true,"autoPlay":false,"prevNextButtons":false,"adaptiveHeight":true,"imagesLoaded":false,"lazyload":0,"dragThreshold":0,"pageDots":false,"rightToLeft":false}'>
	            <? foreach ($item->images as $i): ?>
                    <div class="col-12 js-sl-item qs_img_i nt_img_ratio lazyload nt_bg_lz" data-bgset="<?=Image::thumb($i['image'], 1000)?>"></div>
                <? endforeach; ?>
                </div>
            </div>
        </div>
        <div class="col cl_pr_title tc">
            <h3 class="product-title pr fs__16 mg__0 fwm">
                <a class="cd chp" href="/shop<?=$item['id']?>"><?=$item['name']?></a>
            </h3>
            <div id="price_qs">
	            <span class="price "><?=number_format($item['price'], 0, ' ', ' ')?> ₽</span>
            </div>
        </div>
    </div>
    <div class="qs_info_i tc">
        <div class="qs_swatch">
            <div id="callBackVariant_qs" class="nt_green nt1_xs nt2_">
                <div id="cart-form_qs" class="nt_cart_form variations_form variations_form_qs">
                    <div class="variations mb__40 style__circle size_medium style_color des_color_1">
                        <div class="swatch is-color kalles_swatch_js color_cart_js">
	                        <h4 class="swatch__title">Цвет:
	                            <span class="nt_name_current user_choose_js">Выберите</span>
	                        </h4>
	                        <ul class="swatches-select swatch__list_pr">
	                        <? foreach ($item->colors as $c): ?>
	                            <li class="ttip_nt tooltip_top_right nt-swatch swatch_pr_item" data-id="<?=$c['id']?>" data-escape="<?=$c->color['name']?>">
	                                <span class="tt_txt"><?=$c->color['name']?></span>
	                                <span class="swatch__value_pr pr lazyload" style="background-color: #<?=$c->color['color']?>"></span>
	                            </li>
	                        <? endforeach; ?>
	                        </ul>
	                    </div>
	                    <div class="swatch is-label kalles_swatch_js size_cart_js">
	                        <h4 class="swatch__title">Размер:
	                            <span class="nt_name_current user_choose_js">Выберите</span>
	                        </h4>
	                        <ul class="swatches-select swatch__list_pr">
	                        <? foreach ($item->sizes as $s): ?>
	                            <li class="nt-swatch swatch_pr_item pr" data-id="<?=$s['id']?>" data-escape="<?=$s['name']?>">
	                                <span class="swatch__value_pr"><?=$s['name']?></span>
	                            </li>
	                        <? endforeach; ?>
	                        </ul>
	                    </div>
                    </div>

                    <div class="variations_button in_flex column w__100">
                        <div class="flex al_center column">
                            <div class="quantity pr mb__15 order-1 qty__" id="sp_qty_qs">
                                <input type="number" class="input-text qty text tc qty_pr_js qty_cart_js" step="1" min="1" max="9999" name="quantity" value="1" inputmode="numeric">
                                <div class="qty tc fs__14">
                                    <button type="button" class="plus db cb pa pd__0 pr__15 tr r__0"><i class="facl facl-plus"></i></button>
                                    <button type="button" class="minus db cb pa pd__0 pl__15 tl l__0"><i class="facl facl-minus"></i></button>
                                </div>
                            </div>

                            <button type="submit" class="single_add_to_cart_button button truncate js_frm_cart w__100 order-4">
                                <span class="txt_add ">Добавить в корзину</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a href="/shop/<?=$item['id']?>" class="btn fwsb detail_link dib mt__15">Перейти на страницу товара <i class="facl facl-right"></i></a>
    </div>
</div>