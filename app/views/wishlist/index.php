<?
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;

$wishlist = app\models\Wishlist::list(true);
?>
<div class="container mt__60 mb__60">
	<? if (sizeof($items) > 0): ?>
	<? if ($isGuest): ?>
		<div class="shopify-message">
			<i class="facl facl-ok"></i> &nbsp;&nbsp;
			<p>Чтобы сохранить избранное <a href="/signup" class="link">зарегистрируйтесь</a> или <a href="/signin" class="link">войдите</a> в свой личный кабинет.</p>
		</div>
	<? endif; ?>
		
		<div id="shopify-section-acc_heading" class="shopify-section page_section_heading">
			<div class="page-head tc pr oh page_head_acc_heading">
				<div class="container pr z_100">
					<h1 class="tu mb__10 cw">Подборки товаров</h1>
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
		
        <div class="container container_cat pop_default al_center cat_default mb__20">
            <!--grid control-->
            <div class="cat_toolbar row fl_center al_center mt__30">
                <div class="cat_view col-auto on_list_view_false">
                    <div class="dn dev_desktop">
                        <a href="#" data-mode="grid" data-dev="dk" data-col="6" class="pr mr__10 cat_view_page view_6"></a>
                        <a href="#" data-mode="grid" data-dev="dk" data-col="4" class="pr mr__10 cat_view_page view_4"></a>
                        <a href="#" data-mode="grid" data-dev="dk" data-col="3" class="pr mr__10 cat_view_page view_3 active"></a>
                    </div>
                    <div class="dn dev_tablet dev_view_cat">
                        <a href="#" data-dev="tb" data-col="6" class="pr mr__10 cat_view_page view_6"></a>
                        <a href="#" data-dev="tb" data-col="4" class="pr mr__10 cat_view_page view_4"></a>
                        <a href="#" data-dev="tb" data-col="3" class="pr cat_view_page view_3"></a>
                    </div>
                    <div class="flex dev_mobile dev_view_cat">
                        <a href="#" data-dev="mb" data-col="12" class="pr mr__10 cat_view_page view_12"></a>
                        <a href="#" data-dev="mb" data-col="6" class="pr cat_view_page view_6"></a>
                    </div>
                </div>
            </div>
            <!--end grid control-->

            

            <!--product container-->
            <div class="row wishlist--list">
                <!--main content-->
                <div class="col-lg-12 col-12">
                    <div class="kalles-section tp_se_cdt">

                        <!--products list-->
                        <div class="on_list_view_false products nt_products_holder row fl_center row_pr_1 cdt_des_1 round_cd_false nt_cover ratio_nt position_8 space_30 nt_default">
	                    <? foreach ($items as $i):
		                	$p = $i->product;
		                ?>
                            <div class="col-lg-3 col-md-3 col-6 pr_animated done mt__30 pr_grid_item product nt_pr desgin__1">
                                <div class="product-inner pr">
				                    <div class="product-image pr oh lazyload">
				                        <a class="d-block" href="/shop/<?=$p['id']?>">
				                            <div class="pr_lazy_img main-img nt_img_ratio nt_bg_lz lazyload padding-top__127_586" data-bgset="<?=Image::thumb($p['image'], 400)?>"></div>
				                        </a>
				                        <div class="hover_img pa pe_none t__0 l__0 r__0 b__0 op__0">
				                            <div class="pr_lazy_img back-img pa nt_bg_lz lazyload padding-top__127_586" data-bgset="<?=Image::thumb($p['image_hover'], 400)?>"></div>
				                        </div>
				                        <div class="nt_add_w ts__03 pa<?=in_array($p['id'], $wishlist)?' wis_added':''?>">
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
                        <!--end products list-->

                    </div>
                </div>
                <!--end main content-->

            </div>
            <!--end product container-->

        </div>
    <? else: ?>
    	<div class="empty_cart_page tc">
			<i class="las la-shopping-bag pr mb__30 fs__90"></i>
			<h4 class="cart_page_heading mg__0 mb__20 tu fs__30">Ваше избранное пусто</h4>
			<div class="mt__30"></div>
			<p class="mb__15"><a class="button button_primary tu js_add_ld" href="/shop">Вернуться в магазин</a></p>
		</div>
    <? endif; ?>
</div>
