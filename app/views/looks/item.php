<?php
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;
?>
<div class="bgbl pt__20 pb__20 lh__1 breadcrumb_pr_wrap">
	<div class="container">
    	<div class="row al_center">
			<div class="col">
				<nav class="sp-breadcrumb">
					<a href="/" class="dib">Главная</a>
					<i class="facl facl-angle-right"></i>
					<a href="/looks" class="dib">Образы</a>
					<i class="facl facl-angle-right"></i>
					<?=$item['name']?>
				</nav>
			</div>
			<div class="col-auto flex al_center">
				<a href="/looks" class="pl__5 pr__5 fs__20 cd chp ttip_nt tooltip_bottom_left">
					<i class="fwb iccl iccl-grid fs__15"></i>
					<span class="tt_txt">Вернуться к образам</span>
				</a>
			</div>
		</div>
	</div>
</div>
 
<div class="container container_cat cat_default">
    <div class="row product mt__40">
        <div class="col-md-12 col-12 thumb_left">
            <div class="row mb__50 pr_sticky_content">
               <div class="col-md-6 col-12 pr product-images img_action_zoom pr_sticky_img kalles_product_thumnb_slide">
                    <div class="row theiaStickySidebar">
                        <div class="col-12 col-lg col_thumb">
                            <div class="p-thumb p-thumb_ppr images sp-pr-gallery equal_nt nt_contain ratio_imgtrue position_8 nt_slider pr_carousel" data-flickity='{"initialIndex": ".media_id_001","fade":true,"draggable":">1","cellAlign": "center","wrapAround": true,"autoPlay": false,"prevNextButtons":true,"adaptiveHeight": true,"imagesLoaded": false, "lazyLoad": 0,"dragThreshold" : 6,"pageDots": false,"rightToLeft": false }'>
                                <div class="img_ptw p_ptw p-item sp-pr-gallery__img w__100 nt_bg_lz lazyload padding-top__127_66 media_id_001" data-mdid="001" data-height="1000" data-width="800" data-ratio="0.7833333333333333" data-mdtype="image" data-src="<?=Image::thumb($item['image'], 1000)?>" data-bgset="<?=Image::thumb($item['image'], 1000)?>" data-cap="<?=$item['name']?>"></div>
                            </div>
                            <div class="p_group_btns pa flex">
                                <button class="br__40 tc flex al_center fl_center show_btn_pr_gallery ttip_nt tooltip_top_left">
                                    <i class="las la-expand-arrows-alt"></i>
                                    <span class="tt_txt">Увеличить</span>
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
                    
				<div class="col-md-6 col-12 product-infors pr_sticky_su">
					<div class="theiaStickySidebar">
						<div id="shopify-section-pr_summary" class="shopify-section summary entry-summary">
							<h1 class="product_title entry-title" style="font-size: 25px"><?=$item['name']?></h1>
							<div class="flex wrap fl_between al_center price-review">
								<p class="price_range" id="price_ppr" data-txtsale="0" data-product-price=""><?=number_format($item['price'], 0, " ", " ")?> ₽</p>
								<a href="#data-id-review" data-sl="[data-id-reviewt4s]" class="rating_sp_kl dib"></a>
							</div>
							<div class="btn-atc atc-slide btn_full_false PR_no_pick_false btn_des_3 btn_txt_3">
								<style>.group_table td{padding:10px;text-align:center}td.grouped-pr-list-item__thumb img{min-width:50px;max-width:100px}td.grouped-pr-list-item__label{text-align:left}.grouped-pr-list-item__info select,.grouped-pr-list-item__quantity .quantity{border-radius:2px;border-color:#ddd;max-width:200px;display:block;margin-left:auto;margin-right:auto}.grouped-pr-list-item__price ins{text-decoration:none}.fgr_frm .single_add_to_cart_button{min-width:230px!important}.grouped_pr_subtotal{font-size:20px;color:#222;font-weight:500;margin-bottom:10px}@media (max-width:767px){td.grouped-pr-list-item__thumb img{width:65px}.variations_form .quantity{min-width:100px;width:100px}.button.out_stock_groupedr{padding:5px 8px;white-space:nowrap;overflow:hidden;max-width:100px;text-overflow:ellipsis}.fgr_frm .single_add_to_cart_button{width:calc(100% - 50px);width:-webkit-calc(100% - 50px)}}</style>
								<form method="post" action="/cart/add" id="fgr_frm_id" accept-charset="UTF-8" class="variations_form fgr_frm" enctype="multipart/form-data" novalidate="novalidate">
									<input type="hidden" name="form_type" value="product">
									<input type="hidden" name="utf8" value="✓">
									
									<table data-qty-grpjs="0" cellspacing="0" class="grouped-product-list group_table mb__20"> 
										<tbody>
										<? foreach ($item->items as $i): ?>
											<tr id="grouped_pr_6953422356666" class="grouped-pr-list-item js_item_group item_group_true">
												<td class="grouped-pr-list-item__thumb">
													<a href="/shop/<?=$i['id']?>">
														<img alt="<?=$i['name']?>" src="<?=Image::thumb($i['image'], 200)?>">
													</a>
												</td>
												<td class="grouped-pr-list-item__info">
													<a href="/shop/<?=$i['id']?>" class="dib mb__10 fwm"><?=$i['name']?></a>
													<select name="items[][id]" class="js_grp_vid mb__10">
													<? $x=0; foreach ($i->colors as $color): ?>
													<? foreach ($color->sizes as $s): ?>
													
														<option data-qty="16" data-price="<?=$color['price']?>" data-id="<?=$color['id']?>" data-size="<?=$s['id']?>" <?=($x==0)?' selected="selected"':''?>><?=$s['name']?> / <?=$color->color['name']?></option>
													<? $x++; endforeach; ?>
													<? endforeach; ?>
													</select>
													<div class="grouped-pr-list-item__price js_price_group" data-price="9000" data-ogprice="9000"><?=number_format($i['price'], 0, " ", " ")?> ₽</div>
												</td>
												<td class="grouped-pr-list-item__quantity">
													<div class="quantity pr">
														<input type="number" class="input-text multi-qty qty text tc js_grp_qty qty_pr_js" step="1" min="0" max="16" name="items[][quantity]" value="0" size="4" data-min="0" pattern="[0-9]*" inputmode="numeric">
														<div class="qty tc fs__14">
															<button type="button" class="plus db cb pa pd__0 pr__15 tr r__0">
															<i class="facl facl-plus"></i>
															</button>
															<button type="button" class="minus db cb pa pd__0 pl__15 tl l__0">
																<i class="facl facl-minus"></i>
															</button>
														</div>
													</div>
												</td>
											</tr>
										<? endforeach; ?>
										</tbody>
									</table>
									<div class="variations_button">
										<div class="grouped_pr_subtotal">Итог: <span class="grp_subtt_js grouped-pr-list-item__price"><span>0</span> ₽</span></div> 
										<button type="submit" class="single_add_to_cart_button button alt js_add_group" data-time="6000" data-ani="fadeIn" disabled="disabled"><span>В корзину</span></button>

									</div>
								</form>
							</div>
							<div class="extra-link mt__35 fwsb">
							</div>

							<div class="social-share tc">
								<div class="nt-social border_ black_">
									<a data-no-instant="" rel="noopener noreferrer nofollow" href="https://www.facebook.com/sharer/sharer.php?u=https://mixtys.ru/products/%D0%BE%D0%B1%D1%80%D0%B0%D0%B7-0001-%D0%BE%D1%82-%D0%B5%D0%BA%D0%B0%D1%82%D0%B5%D1%80%D0%B8%D0%BD%D1%8B-%D0%BF%D0%BE%D1%87%D0%B5%D1%80" target="_blank" class="facebook cb ttip_nt tooltip_top">
								        <span class="tt_txt">Поделиться на Facebook</span>
								        <i class="facl facl-facebook"></i>
									</a>
									<a data-no-instant="" rel="noopener noreferrer nofollow" href="http://twitter.com/share?text=%D0%9E%D0%B1%D1%80%D0%B0%D0%B7%20%230001%20%D0%BE%D1%82%20%D0%95%D0%BA%D0%B0%D1%82%D0%B5%D1%80%D0%B8%D0%BD%D1%8B%20%D0%9F%D0%BE%D1%87%D0%B5%D1%80&amp;url=https://mixtys.ru/products/%D0%BE%D0%B1%D1%80%D0%B0%D0%B7-0001-%D0%BE%D1%82-%D0%B5%D0%BA%D0%B0%D1%82%D0%B5%D1%80%D0%B8%D0%BD%D1%8B-%D0%BF%D0%BE%D1%87%D0%B5%D1%80" target="_blank" class="twitter cb ttip_nt tooltip_top">
										<span class="tt_txt">Поделиться в Twitter</span>
										<i class="facl facl-twitter"></i>
									</a>
									<a data-no-instant="" rel="noopener noreferrer nofollow" href="mailto:?subject=%D0%9E%D0%B1%D1%80%D0%B0%D0%B7%20%230001%20%D0%BE%D1%82%20%D0%95%D0%BA%D0%B0%D1%82%D0%B5%D1%80%D0%B8%D0%BD%D1%8B%20%D0%9F%D0%BE%D1%87%D0%B5%D1%80&amp;body=https://mixtys.ru/products/%D0%BE%D0%B1%D1%80%D0%B0%D0%B7-0001-%D0%BE%D1%82-%D0%B5%D0%BA%D0%B0%D1%82%D0%B5%D1%80%D0%B8%D0%BD%D1%8B-%D0%BF%D0%BE%D1%87%D0%B5%D1%80" target="_blank" class="email cb ttip_nt tooltip_top">
									<span class="tt_txt">Поделиться по Email</span>
									<i class="facl facl-mail-alt"></i>
								</a>
								<a data-no-instant="" rel="nofollow" target="_blank" class="telegram cb ttip_nt tooltip_top" href="https://telegram.me/share/url?url=https://mixtys.ru/products/%D0%BE%D0%B1%D1%80%D0%B0%D0%B7-0001-%D0%BE%D1%82-%D0%B5%D0%BA%D0%B0%D1%82%D0%B5%D1%80%D0%B8%D0%BD%D1%8B-%D0%BF%D0%BE%D1%87%D0%B5%D1%80"> 
									<span class="tt_txt">Отправить в Telegram</span>
									<i class="facl facl-telegram"></i>
								</a>
								<a data-no-instant="" rel="nofollow" target="_blank" class="whatsapp cb ttip_nt tooltip_top" href="https://wa.me/?text=%D0%9E%D0%B1%D1%80%D0%B0%D0%B7%20%230001%20%D0%BE%D1%82%20%D0%95%D0%BA%D0%B0%D1%82%D0%B5%D1%80%D0%B8%D0%BD%D1%8B%20%D0%9F%D0%BE%D1%87%D0%B5%D1%80 https://mixtys.ru/products/%D0%BE%D0%B1%D1%80%D0%B0%D0%B7-0001-%D0%BE%D1%82-%D0%B5%D0%BA%D0%B0%D1%82%D0%B5%D1%80%D0%B8%D0%BD%D1%8B-%D0%BF%D0%BE%D1%87%D0%B5%D1%80"> 
									<span class="tt_txt">Отправить в WhatsApp</span>
									<i class="facl facl-whatsapp"></i>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
        </div>
	</div>
</div>
</div>