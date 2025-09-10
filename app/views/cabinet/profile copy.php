<?
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;
?>
<section class="section section--rose section--head">
    <div class="container">
        <div class="helps_head" style="text-align: left;">
            <h1>личный кабинет</h1>
        </div>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="row">
	        <div class="col-6">
		        <div class="cabinet_title">Аккаунт</div>
		        
		        <div class="cabinet_block">
			    	<div class="cabinet_block__title">Личная информация</div>
			    	
					<form class="form form_personal_data" method="post" action="">
                        <input type="hidden" name="action" value="profile" />
                        <input type="hidden" name="_csrf" value="<?=\Yii :: $app->getRequest()->getCsrfToken()?>" />
                        <div class="form__col">
                            <div class="form__item">
                                <div class="field">
                                    <div class="field__control">
                                        <div class="input_text input_text--filled">
	                                        <label class="input_text__label" for="form_personal_data_name"><span>Имя</span></label>
                                            <input type="text" value="<?=$user['name']?>" name="name" id="form_personal_data_name" placeholder="Alisa" required="required" autocomplete="off" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form__item">
                                <div class="field">
                                    <div class="field__control">
                                        <div class="input_text input_text--filled">
	                                        <label class="input_text__label" for="form_personal_data_surname"><span>Фамилия</span></label>
                                            <input type="text" value="<?=$user['surname']?>" name="surname" id="form_personal_data_surname" placeholder="Boha" required="required" autocomplete="off" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form__col">
                            <div class="form__item">
                                <div class="field">
                                    <div class="field__control">
                                        <div class="input_text input_text--filled">
	                                        <label class="input_text__label" for="form_personal_data_email"><span>E-mail</span></label>
                                            <input type="text" value="<?=$user['username']?>" name="email" id="form_personal_data_email" placeholder="user@email.com" required="required" autocomplete="off" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form__item">
                                <div class="field">
                                    <div class="field__control">
                                        <div class="input_text input_text--filled">
	                                        <label class="input_text__label" for="form_personal_data_phone"><span>Телефон</span></label>
                                            <input type="text" value="<?=$user['phone']?>" v-mask="['+# ### ###-##-##', '+## ### ###-##-##']" name="phone" id="form_personal_data_phone" placeholder="+7 000 000-00-00" required="required" autocomplete="off" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form__actions">
                            <button class="btn btn--black" type="submit"><span class="btn__label"><?=Yii::t('common', 'Сохранить')?></span></button>
                        </div>
                    </form>
		        </div>
		        <div class="cabinet_block">
			    	<div class="cabinet_block__title">Пароль</div>
			    	<form class="form form_password" method="post" action="">
                        <input type="hidden" name="action" value="password" />
                        <input type="hidden" name="_csrf" value="<?=\Yii :: $app->getRequest()->getCsrfToken()?>" />
                        <div class="form__col">
                            <div class="form__item">
                                <div class="field field--password">
                                    <div class="field__control">
                                        <div class="input_text">
	                                        <label class="input_text__label" for="form_password_passwd"><span>Пароль</span></label>
                                            <input type="password" name="passwd" id="form_password_passwd" placeholder="<?=Yii::t('common', 'Пароль')?>" required="required" autocomplete="off" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form__item">
                                <div class="field field--password">
                                    <div class="field__control">
                                        <div class="input_text">
	                                        <label class="input_text__label" for="form_password_passwd2"><span>Подтвердить пароль</span></label>
                                            <input type="password" name="passwd2" id="form_password_passwd2" placeholder="<?=Yii::t('common', 'Пароль')?>" required="required" autocomplete="off" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form__actions">
                            <button class="btn btn--black" type="submit"><span class="btn__label"><?=Yii::t('common', 'Изменить')?></span></button>
                            <a href="/logout" class="btn btn--half btn--clean" type="submit"><span class="btn__label"><?=Yii::t('common', 'Выйти')?></span></a>
                        </div>
                    </form>
		        </div>
		        
	        </div>
	        <div class="col-6">
		        <div class="cabinet_title">заказы</div>
		        <div class="status">
			    <? if (sizeof($orders) == 0): ?>
			    	<svg viewBox="0 0 512 512"><path d="M429.9,95.6c-40.4-42.1-106-42.1-146.4,0L256,124.1l-27.5-28.6c-40.5-42.1-106-42.1-146.4,0c-45.5,47.3-45.5,124.1,0,171.4   L256,448l173.9-181C475.4,219.7,475.4,142.9,429.9,95.6z" fill="#ddd" /></svg>
			    	<svg viewBox="0 0 512 512"><path d="M429.9,95.6c-40.4-42.1-106-42.1-146.4,0L256,124.1l-27.5-28.6c-40.5-42.1-106-42.1-146.4,0c-45.5,47.3-45.5,124.1,0,171.4   L256,448l173.9-181C475.4,219.7,475.4,142.9,429.9,95.6z" fill="#ddd" /></svg>
			    	<svg viewBox="0 0 512 512"><path d="M429.9,95.6c-40.4-42.1-106-42.1-146.4,0L256,124.1l-27.5-28.6c-40.5-42.1-106-42.1-146.4,0c-45.5,47.3-45.5,124.1,0,171.4   L256,448l173.9-181C475.4,219.7,475.4,142.9,429.9,95.6z" fill="#ddd" /></svg>
			    <? endif; ?>
			    <? if (sizeof($orders) == 1): ?>
			    	<svg viewBox="0 0 512 512"><path d="M429.9,95.6c-40.4-42.1-106-42.1-146.4,0L256,124.1l-27.5-28.6c-40.5-42.1-106-42.1-146.4,0c-45.5,47.3-45.5,124.1,0,171.4   L256,448l173.9-181C475.4,219.7,475.4,142.9,429.9,95.6z" fill="#dd5db2" /></svg>
			    	<svg viewBox="0 0 512 512"><path d="M429.9,95.6c-40.4-42.1-106-42.1-146.4,0L256,124.1l-27.5-28.6c-40.5-42.1-106-42.1-146.4,0c-45.5,47.3-45.5,124.1,0,171.4   L256,448l173.9-181C475.4,219.7,475.4,142.9,429.9,95.6z" fill="#ddd" /></svg>
			    	<svg viewBox="0 0 512 512"><path d="M429.9,95.6c-40.4-42.1-106-42.1-146.4,0L256,124.1l-27.5-28.6c-40.5-42.1-106-42.1-146.4,0c-45.5,47.3-45.5,124.1,0,171.4   L256,448l173.9-181C475.4,219.7,475.4,142.9,429.9,95.6z" fill="#ddd" /></svg>
			    <? endif; ?>
			    <? if (sizeof($orders) == 2): ?>
			    	<svg viewBox="0 0 512 512"><path d="M429.9,95.6c-40.4-42.1-106-42.1-146.4,0L256,124.1l-27.5-28.6c-40.5-42.1-106-42.1-146.4,0c-45.5,47.3-45.5,124.1,0,171.4   L256,448l173.9-181C475.4,219.7,475.4,142.9,429.9,95.6z" fill="#dd5db2" /></svg>
			    	<svg viewBox="0 0 512 512"><path d="M429.9,95.6c-40.4-42.1-106-42.1-146.4,0L256,124.1l-27.5-28.6c-40.5-42.1-106-42.1-146.4,0c-45.5,47.3-45.5,124.1,0,171.4   L256,448l173.9-181C475.4,219.7,475.4,142.9,429.9,95.6z" fill="#dd5db2" /></svg>
			    	<svg viewBox="0 0 512 512"><path d="M429.9,95.6c-40.4-42.1-106-42.1-146.4,0L256,124.1l-27.5-28.6c-40.5-42.1-106-42.1-146.4,0c-45.5,47.3-45.5,124.1,0,171.4   L256,448l173.9-181C475.4,219.7,475.4,142.9,429.9,95.6z" fill="#ddd" /></svg>
			    <? endif; ?>
			    <? if (sizeof($orders) >= 3): ?>
			    	<svg viewBox="0 0 512 512"><path d="M429.9,95.6c-40.4-42.1-106-42.1-146.4,0L256,124.1l-27.5-28.6c-40.5-42.1-106-42.1-146.4,0c-45.5,47.3-45.5,124.1,0,171.4   L256,448l173.9-181C475.4,219.7,475.4,142.9,429.9,95.6z" fill="#dd5db2" /></svg>
			    	<svg viewBox="0 0 512 512"><path d="M429.9,95.6c-40.4-42.1-106-42.1-146.4,0L256,124.1l-27.5-28.6c-40.5-42.1-106-42.1-146.4,0c-45.5,47.3-45.5,124.1,0,171.4   L256,448l173.9-181C475.4,219.7,475.4,142.9,429.9,95.6z" fill="#dd5db2" /></svg>
			    	<svg viewBox="0 0 512 512"><path d="M429.9,95.6c-40.4-42.1-106-42.1-146.4,0L256,124.1l-27.5-28.6c-40.5-42.1-106-42.1-146.4,0c-45.5,47.3-45.5,124.1,0,171.4   L256,448l173.9-181C475.4,219.7,475.4,142.9,429.9,95.6z" fill="#dd5db2" /></svg>
			    <? endif; ?>
		        </div>
		        <p>1 сердечко = 1 заказ</p>
		        <? if (sizeof($orders) > 0 && sizeof($orders) < 3): ?>
		        <p>осталось совсем чуть-чуть и мы будем лучшими друзьями!💖</p>
		        <? endif; ?>
		        <? if (sizeof($orders) >= 3): ?>
		        <p>* при каждом из ваших последующих заказов мы будем вкладывать подарок-сюрприз, который будет подобран специально для вас, учитывая сумму заказа и историю покупок</p>
		        <? endif;?>
		    <? if (sizeof($orders) > 0): ?>
		    <? foreach ($orders as $o): ?>
		    	<div class="order order-payed">
			    	<div class="order__num">#<?=$o['retail_id']?></div>
			    	<div class="order__date"><?=date('d.m.Y', strtotime($o['created_at']))?> на сумму <?=$o['total_sum']?>₽ оплачен</div>
			    	<div class="order__items">
				    <? foreach ($o->items as $i): ?>
				    	<div class="order_item">
					    	<div class="order_item__image">
						    	<img src="<?=Image::thumb($i->product->item->image, 200, 200)?>" />
					    	</div>
					    	<div class="order_item__name">
						    	<?=$i->product->item->name?>
						    	<?=$i->product->item->brand->name?>
						    	<?=$i->product->size?>
					    	</div>
					    	<div class="order_item__cost">
						    	<?=number_format($i['price'], 0, ' ', ' ')?>₽
					    	</div>
				    	</div>
				    <? endforeach; ?>
			    	</div>
		    	</div>
		    <? endforeach; ?>
		    <? foreach ($orders2 as $o): ?>
		    	<div class="order">
			    	<div class="order__num">#<?=$o['retail_id']?></div>
			    	<div class="order__date"><?=date('d.m.Y', strtotime($o['created_at']))?> на сумму <?=$o['total_sum']?>₽ не оплачен</div>
			    	<div class="order__items">
				    <? foreach ($o->items as $i): ?>
				    	<div class="order_item">
					    	<div class="order_item__image">
						    	<img src="<?=Image::thumb($i->product->item->image, 200, 200)?>" />
					    	</div>
					    	<div class="order_item__name">
						    	<?=$i->product->item->name?>
						    	<?=$i->product->item->brand->name?>
						    	<?=$i->product->size?>
					    	</div>
					    	<div class="order_item__cost">
						    	<?=number_format($i['price'], 0, ' ', ' ')?>₽
					    	</div>
				    	</div>
				    <? endforeach; ?>
			    	</div>
		    	</div>
		    <? endforeach; ?>
		    <? else: ?>
		        <div class="cabinet_text">
		        	<p>У вас пока не было заказов</p>
		        </div>
		        <a href="/shop" class="btn btn--black"><span class="btn__label">В каталог</span></a>
		    <? endif; ?>
	        </div>
        </div>
    </div>
</section>

<style>
	.order{border: 1px solid #ddd;padding: 1.5rem;margin-top:1.5rem;}
	.order-payed{border-color: #dd5db2;}
	.order__num{font-size: 2rem;font-weight: bold;}
	.order_item{display: flex;margin-top:1rem;border-top: 1px solid #eee;padding: 1rem 0;align-items: center;justify-content: space-between;}
	.order_item__image{flex: 0 0 8rem;}
	.order_item__image img{width: 6rem;height: 6rem;}
	.order_item__name{flex: 1 1 auto;}
	.order_item__cost{flex: 0 0 10rem;text-align: right;}
	.status svg{width: 3rem;height: 3rem;margin-right: 1rem;margin-bottom: 1rem;display: inline-block;}
	.cabinet_title{font-size: 5rem;text-transform: lowercase;margin-bottom: 2rem;}
	.cabinet_block{margin-bottom: 3rem;}
	.cabinet_block__title{font-size: 3rem;text-transform: lowercase;margin-bottom: 1rem;}
	.cabinet_text{margin-bottom: 2rem;}
	@media screen and (min-width: 768px) {
		.form__actions .btn + .btn{margin-left: 2rem;}
		.form__col{display: flex;justify-content: space-between;}
		.form__item{flex: 0 0 calc(50% - 1rem);margin-bottom: 2rem;}
	}
	@media screen and (max-width: 767px) {
		.helps_head h1{margin-bottom: 0;}
		.cabinet_title{font-size: 3.2rem;margin-bottom: 1rem;}
		.cabinet_block__title{font-size: 2rem;margin-bottom: 1rem;}
		.form__item{margin-top: 4rem;}
		.form__actions{margin-top: 2rem;}
		.form__actions .btn + .btn{margin-top: 2rem;}
	}
</style>