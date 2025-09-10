<?php
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;

$bonus = false;
if ($user) {
	$curl = curl_init();
	
	$header = array();
	$header[] = 'Content-Type: application/json';
	$header[] = 'Authorization: ApiKey '.base64_encode('6CC1A891-159C-4F88-A88A-5630A41E5E45');
	
	curl_setopt($curl, CURLOPT_URL, 'https://bonusplus.pro/api/customer?phone='.$user['phone']);
	curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
	// curl_setopt($curl, CURLOPT_POST, true);
	// curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
	$result = curl_exec($curl);
	
	$bonus = json_decode($result, true);
	
	if(!$result){die("Connection Failure");}
	curl_close($curl);
}
?>
<div class="mb__60">
	<div class="page-head tc pr oh page_head_template--15249916788922__heading">
		<div class="container pr z_100">
			<div class="row al_center fl_center title_10 ">
	            <div class="col-auto col-md" style="text-align: left;">
	                <h3 class="dib tc section-title fs__24">Оформление заказа</h3>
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

	<form method="post" action="">
		<input type="hidden" name="postal" id="postal" required autocomplete="off" />
		<input type="hidden" name="country" id="country" required autocomplete="off" />
		<input type="hidden" name="city" id="city" required autocomplete="off" />
		<input type="hidden" name="region" id="region" required autocomplete="off" />
		<input type="hidden" name="street" id="street" required autocomplete="off" />
		<input type="hidden" name="house" id="house" required autocomplete="off" />
		<input type="hidden" name="block" id="block" required autocomplete="off" />
		<input type="hidden" name="flat" id="flat" required autocomplete="off" />
		<input type="hidden" name="kladr" id="kladr" required autocomplete="off" />
		<input type="hidden" name="cdek" id="cdek" required autocomplete="off" />
		
		<!--cart section-->
		<div class="kalles-section cart_page_section container mt__60">
	    	<div class="frm_cart_page check-out_calculator">
	        	<div class="row">
	            	<div class="col-12 col-md-6 col-lg-7">
	                	<div class="checkout-section">
	                    	<h3 class="checkout-section__title">Личная информация</h3>
	                    	<div class="row">
	                        	<p class="checkout-section__field col-lg-6 col-12">
	                            	<label for="f-name">Имя</label>
	                            	<input type="text" id="name" name="name" value="<?=($user)?$user->name:''?>" required>
	                        	</p>
	                        	<p class="checkout-section__field col-lg-6 col-12">
	                            	<label for="l-name">Фамилия</label>
	                            	<input type="text" id="surname" name="surname" value="<?=($user)?$user->surname:''?>" required>
	                        	</p>
	                        	<p class="checkout-section__field col-lg-6 col-12">
	                            	<label for="address_phone">Телефон</label>
	                            	<input type="text" id="phone" name="phone" value="<?=($user)?$user->phone:''?>" required/>
	                        	</p>
	                        	<p class="checkout-section__field col-lg-6 col-12">
	                            	<label for="address_amail">E-mail</label>
	                            	<input type="email" id="email" name="email" value="<?=($user)?$user->username:''?>" required/>
	                        	</p>
	                    	</div>
	                    	<h3 class="checkout-section__title">Доставка</h3>
	                    	<div class="row">
	                        	<p class="checkout-section__field col-12">
	                            	<label for="address_01">Адрес *</label>
	                            	<input type="text" id="address" value="" required class="mb__20" placeholder="Улица, номер дома, квартира">
	                        	</p>	                        
	                    	</div>
	                	</div>
	                	<div class="checkout-section">
	                    	<div class="row">
	                        	<p class="checkout-section__field col-12">
	                            	<label for="order_comments" class="">Коментарий к заказу</label>
	                            	<textarea id="order_comments" name="comment" placeholder="" rows="2" cols="5"></textarea>
	                        	</p>
	                    	</div>
	                	</div>
                        <div class="checkout-section">
                            <h3 class="checkout-section__title">Бонусная программа</h3>
                            <?php if ($user): ?>
                                <p>Ваш баланс бонусной программы: <b><?= isset($bonus['availableBonuses']) ? (int)$bonus['availableBonuses'] : 0 ?></b></p>
                                <div class="row">
                                    <p class="checkout-section__field col-12">
                                        <label for="address_amail">Использовать бонусы:</label>
                                        <input type="text" id="bonus" name="bonus" value="0" required/>
                                    </p>
                                </div>
                                <script type="text/javascript">
                                    document.querySelector('#bonus').onchange = function (e) {
                                        const availableBonuses = <?= isset($bonus['availableBonuses']) ? (int)$bonus['availableBonuses'] : 0 ?>;
                                        if (e.target.value > availableBonuses) {
                                            e.target.value = availableBonuses;
                                        }
                                    };
                                </script>
                            <?php else: ?>
                                <p><a href="/signin">Авторизуйтесь</a>, чтобы использовать бонусы</p>
                            <?php endif; ?>
                        </div>
	            	</div>
	            	<div class="col-12 col-md-6 col-lg-5 mt__50 mb__80 mt-md-0 mb-md-0">
	                	<div class="order-review__wrapper">
	                    	<h3 class="order-review__title">Ваш заказ</h3>
	                    	<div class="checkout-order-review">
	                        	<table class="checkout-review-order-table">
	                            	<thead>
	                            	<tr>
	                                	<th class="product-name">Товар</th>
	                                	<th class="product-total">Сумма</th>
	                            	</tr>
	                            	</thead>
	                            	<tbody>
		                        	<? foreach ($cart['items'] as $i): ?>
		                            	<tr class="cart_item">
		                                	<td class="product-name"><?=$i['name']?><br/><?=$i['brand']?>, <?=$i['color']?>, <?=$i['size']?><strong class="product-quantity">× <?=$i['quantity']?></strong>
		                                	</td>
		                                	<td class="product-total"><span class="cart_price"><?=$i['price']?> ₽</span></td>
		                            	</tr>
	                            	<? endforeach; ?>
	                            	</tbody>
	                            	<tfoot>
	                            	<tr class="cart-subtotal cart_item">
	                                	<th>Стоимость</th>
	                                	<td><span class="cart_price"><?=$cart['total']?> ₽</span></td>
	                            	</tr>
	                            	<tr class="cart_item">
	                                	<th>Доставка</th>
	                                	<td><span class="cart_price"><?=$delivery?> ₽</span></td>
	                            	</tr>
	                            	<tr class="order-total cart_item">
	                                	<th>Всего</th>
	                                	<td><strong><span class="cart_price amount"><?=number_format($cart['totalInt'] + $delivery, 0, ' ', ' ')?> ₽</span></strong></td>
	                            	</tr>
	                            	</tfoot>
	                        	</table>
	                        	<div class="checkout-payment">
	                            	<p class="checkout-payment__policy-text">Ваши персональные данные будут использоваться для обработки вашего заказа, поддержки вашего использования на этом веб-сайте и для других целей, описанных в нашей <a href="#">политике конфиденциальности</a>.
	                            	</p>
	                            	<label class="checkout-payment__confirm-terms-and-conditions">
	                                	<input type="checkbox" required name="terms" id="terms">
	                                	<span>Я прочитал и согласен с <a href="/terms" class="terms-and-conditions-link">условиями и положениями веб-сайта</a></span>&nbsp;<span class="required">*</span>
	                            	</label>
	                            	<br/><br/>
	                            	<button type="submit" class="button button_primary btn checkout-payment__btn-place-order">Перейти к оплате</button>
	                        	</div>
	                    	</div>
	                	</div>
	            	</div>
	        	</div>
	    	</div>
		</div>
	</form>
</div>
<link rel="stylesheet" href="/app/media/css/autocomplete.css">
<script src="https://cdn.jsdelivr.net/npm/@tarekraafat/autocomplete.js@10.2.6/dist/autoComplete.min.js"></script>
<script type="text/javascript">
	if (document.querySelector('#address')) {
		const autoCompleteJS = new autoComplete({
			selector: '#address',
			placeHolder: 'Адрес доставки',
			data: {
				src: async (query) => {
					try {
						const source = await fetch('/ajax/address?q=' + query);
						const data = await source.json();
						return data;
					} catch (error) {
						return error;
					} 
				},
				keys: ['name'],
			},
			searchEngine: (query, record) => {
				return record;
			},
			resultsList: {
				element: (list, data) => {

				},
				noResults: true,
			},
			resultItem: {
				element: (item, data) => {

				}
			},
			events: {
				input: {
					focus: () => {
						if (autoCompleteJS.input.value.length) {
							autoCompleteJS.start();
						}
					}
				}
			}
		});
		
		autoCompleteJS.input.addEventListener('navigate', function (event) {
			var data = event.detail;
			var value = data.selection.value.name;
			autoCompleteJS.input.value = value;
		});
		
		autoCompleteJS.input.addEventListener('selection', function (event) {
			var data = event.detail;
			autoCompleteJS.input.blur();
			var value = data.selection.value.name;
			autoCompleteJS.input.value = value;
			
			var lat = data.selection.value.geo_lat;
			var lon = data.selection.value.geo_lon;
			
			var postal = data.selection.value.postal;
			var country = data.selection.value.country;
			var region = data.selection.value.region;
			var city = data.selection.value.city;
			var street = data.selection.value.street;
			var house = data.selection.value.house;
			var block = data.selection.value.block;
			var flat = data.selection.value.flat;
			var kladr = data.selection.value.kladr;
			
			document.querySelector('input[name=postal]').value = postal;
			document.querySelector('input[name=country]').value = country;
			document.querySelector('input[name=region]').value = region;
			document.querySelector('input[name=city]').value = city;
			document.querySelector('input[name=street]').value = street;
			document.querySelector('input[name=house]').value = house;
			document.querySelector('input[name=block]').value = block;
			document.querySelector('input[name=street]').value = street;
			document.querySelector('input[name=flat]').value = flat;
			document.querySelector('input[name=kladr]').value = kladr;

			if (document.querySelector('input[name=shipping]:checked').value == 4) {
				document.querySelector('.pickpoint').style.display = 'block';
			}
			
			fetch('/ajax/postal?q=' + kladr)
			.then((response) => {
				return response.json();
			})
			.then((data) => {
				if (data.cdek) {
					document.querySelector('input[name=cdek]').value = data.cdek;
					window.cart.list();
				}
			});

				fetch('/ajax/pickpoints?lat=' + lat + '&lon=' + lon)
					.then((response) => {
						return response.json();
					})
					.then((data) => {
						if (data) {
							myMap.setCenter([lat, lon]);
							myMap.geoObjects.removeAll();

							data.forEach(function (item) {	
								var point = new ymaps.Placemark(
									[item.geo_lat, item.geo_lon], {}, 
									{
										preset: 'islands#icon',
										iconColor: '#000'
									}
								);
								point.events.add(['click'], function (e) {
									document.querySelector('.pickpoint_address').style.display = 'block';
									document.querySelector('.delivery__address').innerHTML = item.address;
									document.querySelector('.delivery__text').innerHTML = item.description;
									document.querySelector('textarea[name=pickpoint]').value = item.name + ' ' + item.address;
									document.querySelector('input[name=city_id]').value = item.city_id;
									document.querySelector('input[name=pickpoint_id]').value = item.id;
									document.querySelector('input[name=delivery_id]').value = item.delivery_id;
									
									myMap.geoObjects.each(function (geoObject) {
										geoObject.options.set('iconColor', '#000');
									});
									
									e.get('target').options.set('iconColor', '#f00');
								});
								myMap.geoObjects.add(point);
							});
						}
					});
// 					}
		});
	}
</script>