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
			<div class="col-12 col-md-6 divLoginForm login-form mb__60">
				<div id="CustomerLoginForm">
					<h2>Восстановление пароля</h2>

					<form method="post" action="/forget" id="customer_login" accept-charset="UTF-8" novalidate="novalidate">
						<input type="hidden" name="_csrf" value="<?=\Yii :: $app->getRequest()->getCsrfToken()?>" />
					<? if ($error):?>
						<div class="form-message form-message--error">
							<h2 class="h3 form-message__title " tabindex="-1" data-form-status="">Пожалуйста, исправьте следующее:</h2>
							<div class="errors">
								<ul>
								<? if($error == "login"): ?>
									<li><?=Yii::t('common', 'Пользователь с таким email не зарегистрирован')?></li>
								<? endif; ?>
								</ul>
							</div>
						</div>
					<? endif;?>
						<p class="form-row">
							<label for="CustomerEmail">Почта <span class="required">*</span></label>
							<input type="email" name="email" id="form_order_name" placeholder="" value="<?=(isset($_POST['LoginForm']))?$_POST['LoginForm']['username']:''?>" required="required" autocomplete="off" />
						</p>
						<p>
							Вспомнили ваш пароль? <a href="/signin" data-no-instant="" rel="nofollow" id="RecoverPassword">Войти</a>
							<br/>
							Новый покупатель? <a href="/signup">Создать аккаунт</a>
						</p>
						<input type="submit" class="btn js_add_ld" value="Восстановить">
					</form>
				</div>
			</div>
			
		</div>
	</div>
</div>