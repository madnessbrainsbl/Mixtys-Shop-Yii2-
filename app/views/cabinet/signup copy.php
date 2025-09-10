<section class="section section--rose section--head">
    <div class="container">
        <div class="helps_head">
            <h1>регистрация</h1>
        </div>
        <div class="form_auth">
	        <form class="form form_signin" method="post" action="">
				<input type="hidden" name="_csrf" value="<?=\Yii :: $app->getRequest()->getCsrfToken()?>" />
	            <div class="row">
	                <div class="col-4"></div>
	                <div class="col-4">
	                    <div class="form_auth__line">
	                        <div class="field">
	                            <div class="field__control">
	                                <div class="input_text">
	                                    <label class="input_text__label" for="form_order_email"><span>E-mail</span></label>
	                                    <input type="email" name="LoginForm[username]" id="form_order_email" placeholder="" required="required" autocomplete="off" />
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                    <div class="form_auth__line">
	                        <div class="field">
	                            <div class="field__control">
	                                <div class="input_text">
	                                    <label class="input_text__label" for="form_order_name"><span>Имя</span></label>
	                                    <input type="text" name="LoginForm[name]" id="form_order_name" placeholder="" required="required" autocomplete="off" />
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                    <div class="form_auth__line">
	                        <div class="field">
	                            <div class="field__control">
	                                <div class="input_text">
	                                    <label class="input_text__label" for="form_order_surname"><span>Фамилия</span></label>
	                                    <input type="text" name="LoginForm[surname]" id="form_order_surname" placeholder="" required="required" autocomplete="off" />
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                    <div class="form_auth__line">
	                        <div class="field">
	                            <div class="field__control">
	                                <div class="input_text">
	                                    <label class="input_text__label" for="form_order_phone"><span>Телефон</span></label>
	                                    <input type="text" name="LoginForm[phone]" id="form_order_phone" placeholder="" required="required" autocomplete="off" />
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                    <div class="form_auth__line">
	                        <div class="field">
	                            <div class="field__control">
	                                <div class="input_text">
	                                    <label class="input_text__label" for="form_order_name"><span>Пароль</span></label>
	                                    <input type="password" name="LoginForm[password]" id="form_order_name" placeholder="" required="required" autocomplete="off" />
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                <? if ($error):?>
                    	<? if($error == "login"): ?>
                            <div class="form_error"><?=Yii::t('common', 'Пользователь с таким email уже зарегистрирован')?></div>
                        <? endif; ?>
                    <? endif;?>
	                    <div class="form_auth__action">
	                        <button class="btn btn--fill btn--black" type="submit"><span class="btn__label">Войти</span></button>
	                    </div>
	                    <div class="form_auth__link"><a href="/signin">уже есть аккаунт?</a></div>
	                </div>
	            </div>
	        </form>
        </div>
    </div>
</section>

<style>
.form_error{color: red;margin-top:1rem;}
</style>