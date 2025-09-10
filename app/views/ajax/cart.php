<div class="nt_mini_cart nt_js_cart flex column h__100 btns_cart_1">
    <div class="mini_cart_header flex fl_between al_center">
        <div class="h3 fwm tu fs__16 mg__0">Корзина</div>
        <i class="close_pp pegk pe-7s-close ts__03 cd"></i>
    </div>

    <div class="mini_cart_wrap">
        <div class="mini_cart_content fixcl-scroll">
            <div class="fixcl-scroll-content">
                <div class="empty tc mt__40<?=(sizeof($cart['items']) ==0)?'':' dn'?>"><i class="las la-shopping-bag pr mb__10"></i>
                    <p>Ваша корзина пуста.</p>
                    <p class="return-to-shop mb__15">
                        <a class="button button_primary tu js_add_ld" href="/shop">Вернуться к покупкам</a>
                    </p>
                </div>
			<? if (sizeof($cart['items']) > 0): ?>
                <div class="mini_cart_items js_cat_items lazyload">
                <? foreach ($cart['items'] as $i): ?>
                    <div class="mini_cart_item js_cart_item flex al_center pr oh product" data-product="<?=$i['id']?>" data-size="<?=$i['sizeId']?>">
                        <div class="ld_cart_bar"></div>
                        <a href="/shop/<?=$i['id']?>" class="mini_cart_img">
                            <img class="w__100 lazyload" data-src="<?=$i['image']?>" width="120" height="153" alt="" src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMjAiIGhlaWdodD0iMTUzIiB2aWV3Qm94PSIwIDAgMTIwIDE1MyI+PC9zdmc+">
                        </a>
                        <div class="mini_cart_info">
                            <a href="/shop/<?=$i['id']?>" class="mini_cart_title truncate"><?=$i['name']?></a>
                            <div class="mini_cart_meta"><p class="cart_meta_variant"><?=$i['color']?></p>
                                <p class="cart_selling_plan"></p>
                                <div class="cart_meta_price price">
                                    <div class="cart_price"><?=$i['price']?> ₽</div>
                                </div>
                            </div>
                            <div class="mini_cart_actions">
                                <div class="quantity pr mr__10 qty__true">
                                    <input type="number" class="input-text qty text tc qty_cart_js" step="1" min="0" max="9999" value="<?=$i['quantity']?>">
                                    <div class="qty tc fs__14">
                                        <button type="button" class="plus db cb pa pd__0 pr__15 tr r__0">
                                            <i class="facl facl-plus"></i>
                                        </button>
                                        <button type="button" class="minus db cb pa pd__0 pl__15 tl l__0 qty_1">
                                            <i class="facl facl-minus"></i>
                                        </button>
                                    </div>
                                </div>
<!--
                                <a href="#" class="cart_ac_edit js__qs ttip_nt tooltip_top_right"><span class="tt_txt">Edit this item</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </a>
-->
                                <a href="#" class="cart_ac_remove js_cart_rem ttip_nt tooltip_top_right" data-product=<?=$i['id']?> data-size="<?=$i['sizeId']?>"><span class="tt_txt">Убрать из корзины</span>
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
                <? endforeach;  ?>
                </div>
            <? endif; ?>
            </div>
        </div>
    <? if (sizeof($cart['items']) > 0): ?>
        <div class="mini_cart_footer js_cart_footer">
            <div class="js_cat_dics"></div>
            <div class="total row fl_between al_center">
                <div class="col-auto"><strong>Итого:</strong></div>
                <div class="col-auto tr js_cat_ttprice">
                    <div class="cart_tot_price"><span><?=$cart['total']?></span> ₽</div>
                </div>
            </div>
            <p class="txt_tax_ship mb__5 fs__12">Стоимость доставки будет рассчитана во время оформления заказа</p>
            <a href="/cart" class="button btn-cart mt__10 mb__10 js_add_ld d-inline-flex justify-content-center align-items-center cd-imp">Посмотреть корзину</a>
            <a href="/checkout" class="button btn-checkout mt__10 mb__10 js_add_ld d-inline-flex justify-content-center align-items-center text-white">Оформить заказ</a>
        </div>
    <? endif;  ?>
    </div>
</div>