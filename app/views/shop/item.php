<?php
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;

use app\models\Lookbook;
use app\models\LookbookItems;

$lookbook = false;
$lookbook_id = LookbookItems::find()->where(['id_product' => $item['id']])->orderBy('rand()')->one();;
if ($lookbook_id) {
	$lookbook = Lookbook::findOne($lookbook_id['id_item']);
}
?>
<div class="sp-single sp-single-1 des_pr_layout_1 mb__60">

    <!-- breadcrumb -->
    <div class="bgbl pt__20 pb__20 lh__1">
        <div class="container">
            <div class="row al_center">
                <div class="col">
                    <nav class="sp-breadcrumb">
                        <a href="/">Главная</a><i class="facl facl-angle-right"></i>
                        <?=$item['name']?>
                    </nav>
                </div>
                <div class="col-auto flex al_center">
<!--
                    <a href="product-detail-layout-01.html" class="pl__5 pr__5 fs__18 cd chp ttip_nt tooltip_bottom_left"><i class="las la-angle-left"></i><span class="tt_txt">Ridley High Waist</span></a>
                    <a href="product-detail-layout-01.html" class="pl__5 pr__5 fs__20 cd chp ttip_nt tooltip_bottom_left"><i class="fwb iccl iccl-grid fs__15"></i><span class="tt_txt">Back to New Arrival</span></a>
                    <a href="product-detail-layout-01.html" class="pl__5 pr__5 fs__18 cd chp ttip_nt tooltip_bottom_left"><i class="las la-angle-right"></i><span class="tt_txt">Cluse La Boheme Rose Gold</span></a>
-->
                </div>
            </div>
        </div>
    </div>
    <!-- end breadcrumb -->

    <div class="container container_cat cat_default">
        <div class="row product mt__40">
            <div class="col-md-12 col-12 thumb_left">
                <div class="row mb__50 pr_sticky_content">

                    <!-- product thumbnails -->
                    <div class="col-md-6 col-12 pr product-images img_action_zoom pr_sticky_img kalles_product_thumnb_slide">
                        <div class="row theiaStickySidebar">
                            <div class="col-12 col-lg col_thumb">
                                <div class="p-thumb p-thumb_ppr images sp-pr-gallery equal_nt nt_contain ratio_imgtrue position_8 nt_slider pr_carousel" data-flickity='{"initialIndex": ".media_id_001","fade":true,"draggable":">1","cellAlign": "center","wrapAround": true,"autoPlay": false,"prevNextButtons":true,"adaptiveHeight": true,"imagesLoaded": false, "lazyLoad": 0,"dragThreshold" : 6,"pageDots": false,"rightToLeft": false }'>
<?php $photo = $item->getImageUrl(); ?>
<div class="img_ptw p_ptw p-item sp-pr-gallery__img w__100 nt_bg_lz lazyload padding-top__127_66 media_id_001"
     data-mdid="001" data-height="1000" data-width="800" data-ratio="0.78"
     data-mdtype="image"
     data-src="<?= $photo ?>"
     data-bgset="<?= $photo ?>"
     data-cap="<?= $item['name'] ?>"></div>

                                </div>
                                <div class="p_group_btns pa flex">
                                    <button class="br__40 tc flex al_center fl_center show_btn_pr_gallery ttip_nt tooltip_top_left">
                                        <i class="las la-expand-arrows-alt"></i><span class="tt_txt">Увеличить</span>
                                    </button>
                                </div>
                            </div>
                            <div class="col-12 col-lg-auto col_nav nav_medium t4_show">
                                <div class="p-nav ratio_imgtrue row equal_nt nt_cover position_8 nt_slider pr_carousel" data-flickityjs='{"initialIndex": ".media_id_001","cellSelector": ".n-item:not(.is_varhide)","cellAlign": "left","asNavFor": ".p-thumb","wrapAround": true,"draggable": ">1","autoPlay": 0,"prevNextButtons": 0,"percentPosition": 1,"imagesLoaded": 0,"pageDots": 0,"groupCells": 3,"rightToLeft": false,"contain":  1,"freeScroll": 0}'></div>
                                <button type="button" aria-label="Previous" class="btn_pnav_prev pe_none">
                                    <i class="las la-angle-up"></i>
                                </button>
                                <button type="button" aria-label="Next" class="btn_pnav_next pe_none">
                                    <i class="las la-angle-down"></i>
                                </button>
                            </div>
                            <div class="dt_img_zoom pa t__0 r__0 dib"></div>
                        </div>
                    </div>
                    <!-- end product thumbnails -->

                    <!-- product detail -->
                    <div class="col-md-6 col-12 product-infors pr_sticky_su">
                        <div class="theiaStickySidebar">
                            <div class="kalles-section-pr_summary kalles-section summary entry-summary mt__30">
                                <h1 class="product_title entry-title fs__16"><?=$item['name']?></h1>
                                <div class="flex wrap fl_between al_center price-review">
                                    <p class="price_range" id="price_ppr"><?=number_format($item['price'], 0, ' ', ' ')?> ₽</p>
                                </div>
                                <div class="pr_short_des">

                                </div>
                                <div class="btn-atc atc-slide btn_des_1 btn_txt_3">
                                    <div id="callBackVariant_ppr">
                                        <div class="variations mb__40 style__circle size_medium style_color des_color_1">
                                            <div class="swatch is-color kalles_swatch_js color_cart_js">
                                                <h4 class="swatch__title">Цвет:
                                                    <span class="nt_name_current user_choose_js">Выберите</span>
                                                </h4>
                                                <ul class="swatches-select swatch__list_pr d-flex">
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
                                                <ul class="swatches-select swatch__list_pr d-flex">
	                                            <? foreach ($item->sizes as $s): ?>
                                                    <li class="nt-swatch swatch_pr_item pr" data-id="<?=$s['id']?>" data-escape="<?=$s['name']?>">
                                                        <span class="swatch__value_pr"><?=$s['name']?></span>
                                                    </li>
                                                <? endforeach; ?>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="nt_cart_form variations_form variations_form_ppr">
                                            <div class="variations_button in_flex column w__100 buy_qv_false">
                                                <div class="flex wrap">
                                                    <div class="quantity pr mr__10 order-1 qty__true d-inline-block" id="sp_qty_ppr">
                                                        <input type="number" class="input-text qty text tc qty_pr_js qty_cart_js" name="quantity" value="1">
                                                        <div class="qty tc fs__14">
                                                            <button type="button" class="plus db cb pa pd__0 pr__15 tr r__0">
                                                                <i class="facl facl-plus"></i></button>
                                                            <button type="button" class="minus db cb pa pd__0 pl__15 tl l__0">
                                                                <i class="facl facl-minus"></i></button>
                                                        </div>
                                                    </div>
                                                    <div class="nt_add_w ts__03 pa order-3">
                                                        <a href="#" class="wishlistadd cb chp ttip_nt tooltip_top_left" data-id="<?=$item['id']?>">
                                                            <span class="tt_txt">Добавить в подборку</span><i class="facl facl-heart-o"></i>
                                                        </a>
                                                    </div>
                                                    <button type="submit" data-time="6000" data-ani="shake" class="single_add_to_cart_button button truncate w__100 mt__20 order-4 d-inline-block animated">
                                                        <span class="txt_add ">Добавить в корзину</span></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="trust_seal_ppr" class="pr_trust_seal tl_md tc">
                                    <img class="img_tr_s1 lazyload w__100 max-width__330px" src="data:image/svg+xml,%3Csvg%20viewBox%3D%220%200%202244%20285%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3C%2Fsvg%3E" alt="" data-srcset="assets/images/single-product/trust_img2.png"/>
                                </div>
                                <div class="product_text">
                                  <?=$item->materials?>
                                </div>
                                <div class="product_meta">
                                    <span class="sku_wrapper">
                                    	<span class="cb">Бренд:</span> <span class="sku value cg d-inline-block"><?= $item->brand ? $item->brand->name : 'Не указан' ?>
</span>
                                    </span>
                                    <span class="sku_wrapper">
                                    	<span class="cb">Артикул:</span> <span class="sku value cg d-inline-block"><?=$item->article?></span>
                                    </span>
                                    
                                </div>
                                <div class="social-share tc">
                                    <div class="at-share-btn-elements kalles-social-media d-block text-left fs__0 lh__1">
                                        <a href="https://www.facebook.com/" class="at-icon-wrapper at-share-btn at-svc-facebook bg-white kalles-social-media__btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="at-icon at-icon-facebook">
                                                <g>
                                                    <path d="M22 5.16c-.406-.054-1.806-.16-3.43-.16-3.4 0-5.733 1.825-5.733 5.17v2.882H9v3.913h3.837V27h4.604V16.965h3.823l.587-3.913h-4.41v-2.5c0-1.123.347-1.903 2.198-1.903H22V5.16z" fill-rule="evenodd"></path>
                                                </g>
                                            </svg>
                                        </a>
                                        <a href="https://twitter.com/" class="at-icon-wrapper at-share-btn at-svc-twitter bg-white kalles-social-media__btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="at-icon at-icon-twitter">
                                                <g>
                                                    <path d="M27.996 10.116c-.81.36-1.68.602-2.592.71a4.526 4.526 0 0 0 1.984-2.496 9.037 9.037 0 0 1-2.866 1.095 4.513 4.513 0 0 0-7.69 4.116 12.81 12.81 0 0 1-9.3-4.715 4.49 4.49 0 0 0-.612 2.27 4.51 4.51 0 0 0 2.008 3.755 4.495 4.495 0 0 1-2.044-.564v.057a4.515 4.515 0 0 0 3.62 4.425 4.52 4.52 0 0 1-2.04.077 4.517 4.517 0 0 0 4.217 3.134 9.055 9.055 0 0 1-5.604 1.93A9.18 9.18 0 0 1 6 23.85a12.773 12.773 0 0 0 6.918 2.027c8.3 0 12.84-6.876 12.84-12.84 0-.195-.005-.39-.014-.583a9.172 9.172 0 0 0 2.252-2.336" fill-rule="evenodd"></path>
                                                </g>
                                            </svg>
                                        </a>
                                        <a href="https://www.google.com/gmail/about" class="at-icon-wrapper at-share-btn at-svc-email bg-white">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="at-icon at-icon-email kalles-social-media__btn">
                                                <g>
                                                    <g fill-rule="evenodd"></g>
                                                    <path d="M27 22.757c0 1.24-.988 2.243-2.19 2.243H7.19C5.98 25 5 23.994 5 22.757V13.67c0-.556.39-.773.855-.496l8.78 5.238c.782.467 1.95.467 2.73 0l8.78-5.238c.472-.28.855-.063.855.495v9.087z"></path>
                                                    <path d="M27 9.243C27 8.006 26.02 7 24.81 7H7.19C5.988 7 5 8.004 5 9.243v.465c0 .554.385 1.232.857 1.514l9.61 5.733c.267.16.8.16 1.067 0l9.61-5.733c.473-.283.856-.96.856-1.514v-.465z"></path>
                                                </g>
                                            </svg>
                                        </a>
                                        <a href="https://www.pinterest.com/" class="at-icon-wrapper at-share-btn at-svc-pinterest_share bg-white kalles-social-media__btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="at-icon at-icon-pinterest_share">
                                                <g>
                                                    <path d="M7 13.252c0 1.81.772 4.45 2.895 5.045.074.014.178.04.252.04.49 0 .772-1.27.772-1.63 0-.428-1.174-1.34-1.174-3.123 0-3.705 3.028-6.33 6.947-6.33 3.37 0 5.863 1.782 5.863 5.058 0 2.446-1.054 7.035-4.468 7.035-1.232 0-2.286-.83-2.286-2.018 0-1.742 1.307-3.43 1.307-5.225 0-1.092-.67-1.977-1.916-1.977-1.692 0-2.732 1.77-2.732 3.165 0 .774.104 1.63.476 2.336-.683 2.736-2.08 6.814-2.08 9.633 0 .87.135 1.728.224 2.6l.134.137.207-.07c2.494-3.178 2.405-3.8 3.533-7.96.61 1.077 2.182 1.658 3.43 1.658 5.254 0 7.614-4.77 7.614-9.067C26 7.987 21.755 5 17.094 5 12.017 5 7 8.15 7 13.252z" fill-rule="evenodd"></path>
                                                </g>
                                            </svg>
                                        </a>
                                        <a href="https://www.messenger.com" class="at-icon-wrapper at-share-btn at-svc-messenger bg-white kalles-social-media__btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="at-icon at-icon-messenger">
                                                <g>
                                                    <path d="M16 6C9.925 6 5 10.56 5 16.185c0 3.205 1.6 6.065 4.1 7.932V28l3.745-2.056c1 .277 2.058.426 3.155.426 6.075 0 11-4.56 11-10.185C27 10.56 22.075 6 16 6zm1.093 13.716l-2.8-2.988-5.467 2.988 6.013-6.383 2.868 2.988 5.398-2.987-6.013 6.383z" fill-rule="evenodd"></path>
                                                </g>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end product detail -->

                </div>
            </div>
        </div>
    </div>
    
<? if ($lookbook): ?>
<div id="wrap_fbt" class="container"><div class="wrap_title mb__20">
   <h3 class="section-title pr fs__24 title_1">Дополнить образ</h3>
</div>
<div class="kl_fbt_wrap js_wrap_group">
	<form method="post" action="/cart/add" id="fbt_frm_id" accept-charset="UTF-8" class="fbt_frm" enctype="multipart/form-data" novalidate="novalidate">
		<input type="hidden" name="form_type" value="product">
		<input type="hidden" name="utf8" value="✓">
		<div class="row al_center">
			<div class="col-auto">
				<ul class="ul_none flex wrap al_center kl_fbt_ul">
				<? foreach ($lookbook->items as $i): 
					if ($item['id'] == $i['id']):
				?>
					<li class="kl_fbt_img_0" data-id="<?=$i['id']?>">
						<img src="<?=Image::thumb($i['image'], 100)?>" style="object-fit:contain;height:10rem;" />
					</li>
				<? endif; endforeach; ?>
				<? foreach ($lookbook->items as $i): 
					if ($item['id'] != $i['id']):
				?>
					<li class="kl_fbt_img kl_fbt_img_<?=$i['id']?>" data-id="<?=$i['id']?>">
						<a class="btn_fbt_qv js_add_qv cd tc dib ttip_nt tooltip_top ts__03" href="/shop/<?=$i['id']?>" data-id="<?=$i['id']?>" rel="nofollow">
							<span class="tt_txt">Просмотреть</span>
							<i class="iccl iccl-eye"></i>
						</a>
						<a href="/shop/<?=$i['id']?>" class="dib">
							<img src="<?=Image::thumb($i['image'], 100)?>" style="object-fit:contain;height:10rem;" />
						</a>
					</li>
				<? endif; endforeach; ?>
				</ul>
			</div>
			<div class="col-auto js_fpt_clbtn mt__10 mb__10" style="opacity: 1;">
				<div class="kl_fbt_total_price mb__10">
					<span class="mr__5">Итоговая цена:</span>
					<span class="kl_fbt_tt_price" data-cppr="43500" data-pr="43500"><span><?=number_format($lookbook['price'], 0, ' ', ' ')?></span> ₽</span>
				</div>
				<button type="submit" name="add" class="kl_fbt_btn js_add_group2 single_add_to_cart_button button"><span>Добавить выбранное в корзину</span></button>
			</div>
		</div>
		<ul class="ul_none mt__30 mb__15">
		<? foreach ($lookbook->items as $i): 
			if ($item['id'] == $i['id']):
		?>
			<li class="kl_fbt_li js_item_group kl_fbt_li_0 kl_fbt_checked" data-sl=".kl_fbt_img_0">
				<input type="checkbox" checked="checked" class="js_fbt_ck" id="kl_fbt_ck_0">
				<label for="kl_fbt_ck_0" class="pr pe_none">
					<svg class="dn scl_selected"><use xlink:href="#scl_selected"></use></svg>
				</label>
				<span><strong>Этот товар:</strong> <?=$i['name']?></span>
				<select name="items[][id]" class="js_fbt_sl">
				<? $x=0; foreach ($i->colors as $color): ?>
				<? foreach ($color->sizes as $s): ?>
					<option data-qty="16" data-price="<?=$color['price']?>" data-id="<?=$color['id']?>" data-size="<?=$s['id']?>" <?=($x==0)?' selected="selected"':''?>><?=$s['name']?> / <?=$color->color['name']?></option>
				<? $x++; endforeach; ?>
				<? endforeach; ?>
				</select>
				<input value="1" type="number" name="items[][quantity]" class="hide hidden js_grp_qty">
				<span class="kl_fbt_price"><?=number_format($i['price'], 0, ' ', ' ')?> ₽</span>
			</li>
		<? endif; endforeach; ?>
		<? foreach ($lookbook->items as $i): 
			if ($item['id'] != $i['id']):
		?>
			<li class="kl_fbt_li js_item_group kl_fbt_li_0 kl_fbt_checked" data-sl=".kl_fbt_img_<?=$i['id']?>">
				<input type="checkbox" checked="checked" class="js_fbt_ck" id="kl_fbt_ck_<?=$i['id']?>">
				<label for="kl_fbt_ck_<?=$i['id']?>" class="pr">
					<svg class="dn scl_selected"><use xlink:href="#scl_selected"></use></svg>
				</label>
				<span><?=$i['name']?></span>
				<select name="items[][id]" class="js_fbt_sl">
				<? $x=0; foreach ($i->colors as $color): ?>
				<? foreach ($color->sizes as $s): ?>
					<option data-qty="16" data-price="<?=$color['price']?>" data-id="<?=$color['id']?>" data-size="<?=$s['id']?>" <?=($x==0)?' selected="selected"':''?>><?=$s['name']?> / <?=$color->color['name']?></option>
				<? $x++; endforeach; ?>
				<? endforeach; ?>
				</select>
				<input value="1" type="number" name="items[][quantity]" class="hide hidden js_grp_qty">
				<span class="kl_fbt_price"><?=number_format($i['price'], 0, ' ', ' ')?> ₽</span>
			</li>
		<? endif; endforeach; ?>
		</ul>
	</form>
</div>
<style>
.kl_fbt_img:not(.kl_fbt_img_0) {position: relative;}
a.btn_fbt_qv {
    position: absolute;
    top: 50%;
    left: 50%;
    -webkit-transform: translate(-50%,-50%);
    transform: translate(-50%,-50%);
    z-index: 4;
    width: 30px;
    height: 30px;
    background-color: #fff;
    line-height: 33px;
    color: #333;
    box-shadow: 0 0 3px 0 rgb(0 0 0 / 10%);
    border-radius: 50%;
   opacity: 0;
   visibility: hidden;margin-left: 7px;
}
.rtl_true a.btn_fbt_qv {margin-left: -7px}
.rtl_true .kl_fbt_img_0.kl_fbt_img img {margin-left: 10px; margin-right: 0;}
a.btn_fbt_qv i {font-weight: 600;}
.kl_fbt_img:not(.kl_fbt_img_0):hover a{ opacity: 0.4;}.kl_fbt_img:not(.kl_fbt_img_0):hover a.btn_fbt_qv {opacity: 1;visibility: visible;}
.kl_fbt_img:not(.kl_fbt_img_0):before{content:"+";font-size:20px}.kl_fbt_li select{width:auto;border-radius:5px;color:#222;height:36px;line-height:36px;margin-left:5px}.kl_fbt_tt_price{color:#e00;font-size:18px;font-weight: 700}.kl_fbt_price{color:#e00;font-size:15px;margin:0 5px;font-weight: 600}.kl_fbt_wrap del{color:#aaa;font-weight: 400}.kl_fbt_wrap ins{text-decoration:none}.kl_fbt_li:not(:last-child){margin-bottom:10px}.js_fbt_ck,.kl_fbt_li .label{display:none}.kl_fbt_li label:before{position:relative;top:2px;content:'';display:inline-block;margin-right:4px;width:14px;height:14px;min-width:14px;border:1px solid #d4d6d8;background:#fff;box-shadow:none;background-size:0;background-repeat:no-repeat;background-position:50%;transition:all .2s ease-in-out;border-radius:2px;-webkit-appearance:none;transition:border-color .2s ease-in-out,box-shadow .2s ease-in-out,background .2s ease-in-out}.kl_fbt_li svg{display:block;width:10px;height:10px;fill:#fff;position:absolute;top:5px;left:2px;pointer-events:none;transform:scale(0);-webkit-transform:scale(0);-webkit-transition:all .25s ease-in-out;transition:all .25s ease-in-out}.js_fbt_ck:checked+label svg{transform:scale(1);-webkit-transform:scale(1)}.js_fbt_ck:not(:checked)~*{opacity:.2}.js_fbt_ck:not(:checked)+label{opacity:1}.kl_fbt_img img{width:100%;margin:5px 10px;max-width:115px}.kl_fbt_img_0.kl_fbt_img img{margin-left:0}@media (max-width:1024px){.kl_fbt_img img{margin:5px;max-width:70px}.des_style_1.des_mb_2 .kl_fbt_img_0.kl_fbt_img img{margin-left:5px}.kl_fbt_img:not(.kl_fbt_img_0):before{font-size:16px}.kl_fbt_li label:before{width:24px;height:24px}.kl_fbt_li svg{width:16px;height:16px;top:-2px;left:3px}}</style> 
  </div>
<? endif; ?>

    <!--product recommendations section-->
    <div class="kalles-section tp_se_cdt">
        <div class="related product-extra mt__60 lazyload">
            <div class="container">
                <div class="wrap_title des_title_1">
                    <h3 class="section-title tc pr flex fl_center al_center fs__24 title_1">
                        <span class="mr__10 ml__10">Вам также может понравиться</span></h3>
                    <span class="dn tt_divider"><span></span><i class="dn clprfalse title_1 la-gem"></i><span></span></span><span class="section-subtitle db tc sub-title"></span>
                </div>
                <div class="products nt_products_holder nt_slider row row_pr_1 cdt_des_1 round_cd_false nt_cover ratio_nt position_8 space_30 prev_next_0 btn_owl_1 dot_owl_1 dot_color_1 btn_vi_1 is-draggable" data-flickity='{"imagesLoaded": 0,"adaptiveHeight": 0, "contain": 1, "groupCells": "100%", "dragThreshold" : 5, "cellAlign": "left","wrapAround": true,"prevNextButtons": false,"percentPosition": 1,"pageDots": false, "autoPlay" : 0, "pauseAutoPlayOnHover" : true, "rightToLeft": false }'>
	            <? foreach ($products as $p): ?>
                    <div class="col-lg-3 pr_animated col-md-3 col-6 mt__30 pr_grid_item product nt_pr desgin__1 done">
                        <div class="product-inner pr">
		                    <div class="product-image pr oh lazyload">
		                        <a class="d-block" href="/shop/<?=$p['id']?>">
		                            <div class="pr_lazy_img main-img nt_img_ratio nt_bg_lz lazyload padding-top__127_586" data-bgset="<?=Image::thumb($p['image'], 400)?>"></div>
		                        </a>
		                        <div class="hover_img pa pe_none t__0 l__0 r__0 b__0 op__0">
		                            <div class="pr_lazy_img back-img pa nt_bg_lz lazyload padding-top__127_586" data-bgset="<?=Image::thumb($p['image_hover'], 400)?>"></div>
		                        </div>
		                        <div class="nt_add_w ts__03 pa">
		                            <a href="#" class="wishlistadd cb chp ttip_nt tooltip_right" data-id="<?=$p['id']?>">
			                            <span class="tt_txt">Добавить в подборку товаров</span>
			                            <i class="facl facl-heart-o"></i>
			                        </a>
		                        </div>
		                        <div class="hover_button op__0 tc pa flex column ts__03 des_btns_pr_1 has_sizelistt4_false has_2btnst4_pr">
			                        <a class="pr nt_add_qv js_add_qv cd pl__25 pr__25 bgw tc dib ttip_nt tooltip_top_left" href="/shop/<?=$p['id']?>" data-id="<?=$p['id']?>" rel="nofollow">
				                        <i class="iccl iccl-eye"></i>
				                        <span>Просмотреть</span>
				                    </a>
				                    <a href="/shop/<?=$p['id']?>" data-id="<?=$p['id']?>" class="pr pr_atc cd bgw tc dib js__qs cb chp ttip_nt tooltip_top_left" rel="nofollow">
					                    <i class="iccl iccl-cart"></i>
					                    <span>В корзину</span>
					                </a>
					            </div>
		                    </div>
		                    <div class="product-info mt__15">
		                        <div class="product-brand">
		                            <a class="cg chp" href="/brands/<?=$p->brand->slug?>"><?=$p->brand->name?></a>
		                        </div>
		                        <h3 class="product-title pr fs__14 mg__0 fwm">
		                            <a class="cd chp" href="/shop/<?=$p['id']?>"><?=$p['name']?></a>
		                        </h3>
		                        <span class="price dib mb__5"><?=number_format($p['price'], 0, " ", " ")?> ₽</span>
		                        <div class="swatch__list_js swatch__list lh__1 nt_swatches_on_grid">
			                    <? foreach ($p->colors as $c): ?>
		                            <span class="nt_swatch_on_bg swatch__list--item pr ttip_nt tooltip_top_right"><span class="tt_txt"><?=$c->color['name']?></span><span class="swatch__value" style="background:#<?=$c->color['color']?>"></span></span>
		                        <? endforeach; ?>
		                        </div>
		                    </div>
		                </div>
                    </div>
                <? endforeach; ?>                    
                </div>
            </div>
        </div>
    </div>
    <!--end product recommendations section-->

</div>