<?php
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;

use app\models\Products;
?>
<div id="shopify-section-template--15249916592314__cat_heading" class="shopify-section page_section_heading">
	<div class="page-head tc pr oh page_head_template--15249916592314__cat_heading page_head_284773712058">
		<div class="container pr z_100">
			<h1 class="mb__5 cw">Женские образы</h1>
			<div class="mt__5 mg__0 rtet4"></div>
		</div>
	</div>
	<style data-shopify="">
		.page_head_template--15249916592314__cat_heading {padding: 0px 0}
		@media (min-width: 768px){
			.page_head_template--15249916592314__cat_heading {padding: 10px 0} 
		}
		.page_head_template--15249916592314__cat_heading:before {
			background-color: #6c6b6a;opacity: 0.0
		}
		.page_head_template--15249916592314__cat_heading .parallax-inner {
			background-repeat: no-repeat;
			background-size: cover;
			background-attachment: scroll;
			background-position: center center;
		}
  	</style>
</div>
<div id="shopify-section-template--15249916592314__des" class="shopify-section"></div>
<div id="shopify-section-template--15249916592314__sub" class="shopify-section"></div>
<section id="shopify-section-template--15249916592314__main" class="shopify-section tp_se_cdt id_collection_page">
	<div class="container container_cat nt_pop_sidebar cat_default mb__60">
		<div class="cat_toolbar row fl_center al_center mt__30">
			<div class="cat_view col-auto" data-link="/collections/%D0%B6%D0%B5%D0%BD%D1%81%D0%BA%D0%B8%D0%B5-%D0%BE%D0%B1%D1%80%D0%B0%D0%B7%D1%8B/?">
				<div class="dn dev_desktop dev_view_cat">
					<a rel="nofollow" data-no-instant="" href="#" data-mode="grid" data-dev="dk" data-col="6" class="pr mr__10 cat_view_page view_6"></a>
					<a rel="nofollow" data-no-instant="" href="#" data-mode="grid" data-dev="dk" data-col="4" class="pr mr__10 cat_view_page view_4"></a>
					<a rel="nofollow" data-no-instant="" href="#" data-mode="grid" data-dev="dk" data-col="3" class="pr mr__10 cat_view_page view_3"></a>
				</div>
				<div class="dn dev_tablet dev_view_cat">
					<a rel="nofollow" data-no-instant="" href="#" data-dev="tb" data-col="6" class="pr mr__10 cat_view_page view_6"></a>
					<a rel="nofollow" data-no-instant="" href="#" data-dev="tb" data-col="4" class="pr mr__10 cat_view_page view_4"></a>
					<a rel="nofollow" data-no-instant="" href="#" data-dev="tb" data-col="3" class="pr cat_view_page view_3"></a>
				</div>
				<div class="flex dev_mobile dev_view_cat">
					<a rel="nofollow" data-no-instant="" href="#" data-dev="mb" data-col="12" class="pr mr__10 cat_view_page view_12"></a>
					<a rel="nofollow" data-no-instant="" href="#" data-dev="mb" data-col="6" class="pr cat_view_page view_6"></a>
				</div>
			</div>
        </div>
        
		<div class="row">
			<div class="col-12">
				<div class="nt_svg_loader dn"></div>
			<? foreach ($items as $i): ?>
				<div class="on_list_view_false products nt_products_holder row fl_center row_pr_1 cdt_des_1 round_cd_false nt_cover ratio_nt position_8 space_30 nt_default">
					<div data-page="1" class="col-lg-3 col-md-3 col-6 pr_animated done mt__30 pr_grid_item product nt_pr desgin__1">
						<div class="product-inner pr">
							<div class="product-image pr oh lazyloadt4sed">
								<span class="tc nt_labels pa pe_none cw"></span>
								<a class="db" href="/looks/<?=$i['id']?>">
									<div class="pr_lazy_img main-img nt_img_ratio nt_bg_lz lazyloadt4sed" data-parent-fit="width" data-wiis="" data-ratio="0.7496251874062968" style="padding-top: 133.4%; background-image: url(<?=Image::thumb($i['image'], 600)?>);">
									</div>
								</a>
							<div class="nt_add_w ts__03 pa ">    
							    <div class="ssw-faveiticon sswfaveicon6953422094522">
							      <i data-product-id="6953422094522" data-count="0" class="ssw-icon-heart-o ssw-fave-icon ssw-wishlist-element ssw-synchronized" title="Добавить в подборку товаров" data-params="{&quot;product_id&quot;:&quot;6953422094522&quot;,&quot;event&quot;:&quot;fave_button&quot;,&quot;page&quot;:&quot;product_profile&quot;,&quot;title&quot;:&quot;Образ #0001 от Екатерины Почер&quot;,&quot;handle&quot;:&quot;образ-0001-от-екатерины-почер&quot;,&quot;first_variant_id&quot;:41730993488058}" tabindex="0" aria-label="Instagram Gallery" data-variant-id="41730993488058"></i>
							      <span class="faves-count" data-user-faves="{}"></span>
							    </div>
							</div>
							<div class="hover_button op__0 tc pa flex column ts__03 des_btns_pr_1 has_sizelistt4_ has_2btnst4_pr">
								<a class="pr nt_add_qv js_add_qv js__look cd br__40 pl__25 pr__25 bgw tc dib ttip_nt tooltip_top_left" href="/looks/<?=$i['id']?>" data-id="<?=$i['id']?>" rel="nofollow">
									<span class="tt_txt">Просмотреть</span>
									<i class="iccl iccl-eye"></i>
									<span>Просмотреть</span>
								</a>
<!--
								<a href="/looks/<?=$i['id']?>" class="pr pr_atc cd br__40 bgw tc dib js_addtc cb chp ttip_nt tooltip_top_left" data-id="41730993488058" rel="nofollow">
									<span class="tt_txt">В корзину</span>
									<i class="iccl iccl-cart"></i>
									<span>В корзину</span>
								</a>
-->
							</div>
						</div>
						<div class="product-info mt__15">
							<div class="product-brand">
								<a class="cg chp" href="#">Образ стилиста</a>
							</div>
							<h3 class="product-title pr fs__14 mg__0 fwm"><a class="cd chp" href="/looks/<?=$i['id']?>"><?=$i['name']?></a></h3>
							<span class="price dib mb__5"><?=number_format($i['price'], 0, ' ', ' ')?> ₽</span>
						</div>
					</div>
				</div>
			<? endforeach; ?>
			</div>
			<div class="mt__40 mb__60"></div>
			<style>
				.dev_view_cat.dev_desktop a.view_3,.dev_view_cat.dev_tablet a.view_3,.dev_view_cat.dev_mobile a.view_6{color: #222;--active-view-cl: #222}
                .dark_mode_true .dev_view_cat.dev_desktop a.view_3,.dark_mode_true .dev_view_cat.dev_tablet a.view_3,.dark_mode_true .dev_view_cat.dev_mobile a.view_6{color: #fff;--active-view-cl: #fff}
                .clear_filter.clear_filter_all {color: #fff;padding: 0 15px 0 25px;border-radius: 15px;font-size: 15px;}
                .clear_filter.clear_filter_all:after, .clear_filter.clear_filter_all:before {left: 8px;}
            </style>
        </div>
     </div>
	</div>
</section>