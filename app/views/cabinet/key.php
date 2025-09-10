<section class="section section--rose section--head">
    <div class="container">
        <div class="helps_head">
            <h1>Смена пароля</h1>
        </div>
        <div class="form_auth">
	        <form class="form form_signin" method="get" action="">
				<input type="hidden" name="_csrf" value="<?=\Yii :: $app->getRequest()->getCsrfToken()?>" />
	            <div class="row">
	                <div class="col-4"></div>
	                <div class="col-4">
		                <p style="margin-bottom: 4rem;">Вам на почту был отправлен ключ авторизации, введите его в это поле или пройдите по ссылке в письме:</p>
	                    <div class="form_auth__line">
	                        <div class="field">
	                            <div class="field__control">
	                                <div class="input_text">
	                                    <label class="input_text__label" for="form_order_name"><span>Ключ авторизации</span></label>
	                                    <input type="text" name="key" value="" id="form_forget_key" autocomplete="off" />
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                <? if ($error):?>
                    	<? if($error == "key"): ?>
                            <div class="form_error"><?=Yii::t('common', 'Вы ввели неверный ключ авторизации')?></div>
                        <? endif; ?>
                    <? endif;?>
	                    <div class="form_auth__action">
	                        <button class="btn btn--fill btn--black" type="submit"><span class="btn__label">Отправить</span></button>
	                    </div>
	                </div>
	            </div>
	        </form>
        </div>
    </div>
</section>

<style>
.form_error{color: red;margin-top:1rem;}
</style>