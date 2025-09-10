<?php
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;
?>
        <div class="container container_cat pop_default cat_default mb__20">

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
            <div class="row">

                <!--main content-->
                <div class="col-lg-12 col-12">
                    <div class="kalles-section tp_se_cdt">

                        <!--products list-->
                        <div class="on_list_view_false products nt_products_holder row fl_center row_pr_1 cdt_des_1 round_cd_false nt_cover ratio_nt position_8 space_30 nt_default">
	                    <? foreach ($items as $p): ?>
                            <div class="col-lg-3 col-md-3 col-6 pr_animated done mt__30 pr_grid_item product nt_pr desgin__1">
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
                        <!--end products list-->

                    </div>
                </div>
                <!--end main content-->

            </div>
            <!--end product container-->

        </div>
