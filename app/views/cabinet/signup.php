<div id="nt_content">
	<div id="shopify-section-acc_heading" class="shopify-section page_section_heading">
		<div class="page-head tc pr oh page_head_acc_heading">
			<div class="container pr z_100">
				<h1 class="tu mb__10 cw">Мой аккаунт</h1>
			</div>
		</div>
		<style data-shopify="">
			.page_head_acc_heading {padding: 13px 0}
			@media (min-width: 768px){
				.page_head_acc_heading {padding: 22px 0} 
			}
			.page_head_acc_heading:before {
				background-color: #000000;opacity: 0.0
			}
			.page_head_acc_heading .parallax-inner {
				background-repeat: no-repeat;
				background-size: cover;
				background-attachment: scroll;
				background-position: center center;
			}
		</style>
	</div>
	<style>
		.ssw-socialconnect {
		text-align: left;
		}
	</style>
	<div class="container mt__60">
		<div class="row">
			<div class="col-12 mb__60 hide" id="ResetSuccess">
				<div class="shopify-message"><i class="facl facl-ok"></i>Мы отправили вам электронное письмо со ссылкой для обновления вашего пароля.</div>
				<p class="text_content_success mt__10 mg__0">Электронное письмо для сброса пароля было отправлено на адрес электронной почты, указанный в файле для вашей учетной записи, но оно может появиться в вашем почтовом ящике через несколько минут. Подождите не менее 10 минут перед повторной попыткой сброса.</p>
			</div>
			<div class="col-12 col-md-6 divLoginForm login-form mb__60">
				<div id="CustomerLoginForm">
					<h2>Регистрация</h2>

					<form method="post" action="/signup" id="customer_login" accept-charset="UTF-8" novalidate="novalidate">
						<input type="hidden" name="_csrf" value="<?=\Yii :: $app->getRequest()->getCsrfToken()?>" />
					<? if ($error):?>
						<div class="form-message form-message--error">
							<h2 class="h3 form-message__title " tabindex="-1" data-form-status="">Пожалуйста, исправьте следующее:</h2>
							<div class="errors">
								<ul>
								<? if($error == "login"): ?>
									<li><?=Yii::t('common', 'Пользователь с таким email уже зарегистрирован')?></li>
								<? endif; ?>>
								</ul>
							</div>
						</div>
					<? endif;?>
						<p class="form-row">
							<label for="CustomerName">Имя <span class="required">*</span></label>
							<input type="text" name="LoginForm[name]" id="form_order_name" placeholder="" required="required" autocomplete="off" />
						</p>
						<p class="form-row">
							<label for="CustomerSurname">Фамилия <span class="required">*</span></label>
							<input type="text" name="LoginForm[surname]" id="form_order_surname" placeholder="" required="required" autocomplete="off" />
						</p>
						<p class="form-row">
							<label for="CustomerEmail">Почта <span class="required">*</span></label>
							<input type="email" name="LoginForm[username]" id="CustomerEmail" autocomplete="email" autocorrect="off" autocapitalize="off" aria-invalid="true">
						</p>
						<p class="form-row">
							<label for="CustomerPhone">Телефон <span class="required">*</span></label>
							<input type="text" name="LoginForm[phone]" id="form_order_phone" placeholder="" required="required" autocomplete="off" />
						</p>
						<p class="form-row">
							<label for="CustomerPassword">Пароль <span class="required">*</span></label>
							<input type="password" value="" name="LoginForm[password]" id="CustomerPassword" aria-invalid="true">
						</p>
						<p>
							Уже есть аккаунт? <a href="/signin">Войти на сайт</a>
						</p>
						<input type="submit" class="btn js_add_ld" value="Регистрация">
					</form>
				</div>
			</div>
			
		</div>
	</div>
</div>