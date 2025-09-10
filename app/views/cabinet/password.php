<section class="section section--rose section--head">
    <div class="container">
        <div class="helps_head">
            <h1>Пароль</h1>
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
	                                    <label class="input_text__label" for="form_order_name"><span>Новый пароль</span></label>
	                                    <input type="text" name="User[password]" id="form_order_name" placeholder="" required="required" autocomplete="off" />
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                <? if ($error):?>
                    	<? if($error == "key"): ?>
                            <div class="form_error"><?=Yii::t('common', 'Пользователь с таким email не зарегистрирован')?></div>
                        <? endif; ?>
                    <? endif;?>
	                    <div class="form_auth__action">
	                        <button class="btn btn--fill btn--black" type="submit"><span class="btn__label">Изменить пароль</span></button>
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