<?php
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;
?>
<div class="product-quickview single-product-content img_action_zoom" data-featured-product-se="" data-id="_qv" id="productqv-6953422094522">
	<div class="row product-image-summary">
		<div class="col-lg-7 col-md-6 col-12 product-images pr oh">
			<span class="tc nt_labels pa pe_none cw"></span>
			<div class="images">
				<div class="product-images-slider tc equal_nt nt_contain ratio_imgtrue position_8" data-flickityt4s-js="{&quot;initialIndex&quot;: &quot;.img_id_30277623840954&quot;,&quot;fade&quot;:true,&quot;cellSelector&quot;: &quot;.q-item:not(.is_varhide)&quot;,&quot;cellAlign&quot;: &quot;center&quot;,&quot;wrapAround&quot;: true,&quot;autoPlay&quot;: false,&quot;prevNextButtons&quot;:true,&quot;adaptiveHeight&quot;: true,&quot;imagesLoaded&quot;: false, &quot;lazyload&quot;: 0,&quot;dragThreshold&quot; : 0,&quot;pageDots&quot;: true,&quot;rightToLeft&quot;: false }">
					<div data-grname="not4" data-grpvl="ntt4" class="img_id_22641872502970 js-sl-item q-item sp-pr-gallery__img w__100" data-mdid="22641872502970" data-mdtype="image">
						<span class="nt_bg_lz lazyloadt4sed" data-ratio="0.7496251874062968" >
		                   	<img src="<?=Image::thumb($item['image'], 1000)?>" />
						</span>
					</div>
				</div>
		    </div>
		</div>
	
	    <div class="col-lg-5 col-md-6 col-12 summary entry-summary pr">
			<div class="summary-inner gecko-scroll-quick">
				<div class="gecko-scroll-content-quick">
					<div id="shopify-section-pr_summary" class="shopify-section summary entry-summary mt__30 sp-tabs">
						<h1 class="product_title entry-title" style="font-size: 25px"><a href="/looks/<?=$item['id']?>"><?=$item['name']?></a></h1>
						<div class="flex wrap fl_between al_center price-review">
							<p class="price_range" id="price_qv" data-txtsale="0" data-product-price=""><?=number_format($item['price'], 0, " ", " ")?> ₽</p>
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
													<img alt="<?=$i['name']?>" src="<?=Image::thumb($i['image'], 100)?>">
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
		   					<div class="nt_pr_js op__0" data-rendert4s="/products/образ-0001-от-екатерины-почер/?view=js_qv"></div>
		   				</div>
		   				<div class="extra-link mt__35 fwsb">
			   			</div>
				   		<div class="social-share tdf">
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
        				<a href="/looks/<?=$item['id']?>" class="btn fwsb detail_link">Перейти на страницу образа <i class="facl facl-right"></i></a>
        			</div>
        		</div>
        	</div>
        </div>
	</div>
</div>