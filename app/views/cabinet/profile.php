<?

use app\models\Wishlist;
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;
use yii\bootstrap\ActiveForm;
use yii\bootstrap\Html;

?>
<div id="shopify-section-acc_heading" class="shopify-section page_section_heading">
	<div class="page-head tc pr oh page_head_acc_heading">
		<div class="container pr z_100">
			<h1 class="tu mb__10 cw">Мой аккаунт</h1>
		</div>
	</div>
	<style data-shopify="">.page_head_acc_heading {padding: 13px 0}@media (min-width: 768px){.page_head_acc_heading {padding: 22px 0} }
		.page_head_acc_heading:before {
		background-color: #000000;opacity: 0.0
		}.page_head_acc_heading .parallax-inner {
		background-repeat: no-repeat;
		background-size: cover;
		background-attachment: scroll;
		background-position: center center;
		}
	</style>
</div>
<div class="container mt__60 mb__60">
	<div class="row">
		<div class="col-12 col-md-3 sp-myaccount-sidebar is_sticky_sidebar">
			<nav class="sp-myaccount-nav mb__30 theiaStickySidebar">
				<ul class="ul_none is_sticky_inner">
					<li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard is-active pe_none">
						<a class="js_add_ld" href="/profile">Аккаунт</a>
					</li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard">
                        <a class="js_add_ld" href="/history">История заказов</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard">
                        <a class="js_add_ld" href="/reviews">Отзывы</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--dashboard">
                        <a class="js_add_ld" href="/returned-products">Возврат товаров</a>
                    </li>
                    <li class="sp-myaccount-nav-link sp-myaccount-nav-link--wishlist"><a class="js_link_wis" href="/wishlist">Подборки товаров (<span class="jswcount ssw-counter-fave-menu ssw-hide"><?=(int)sizeof(Wishlist::list())?></span>)</a></li>
					<li class="sp-myaccount-nav-link sp-myaccount-nav-link--rewards">
						<a href="/reward">Бонусная программа</a>
					</li>
					<li class="sp-myaccount-nav-link sp-myaccount-nav-link--customer-logout">
						<a class="js_add_ld" href="/logout" data-no-instant="">Выйти</a>
					</li>
				</ul>
			</nav>
		</div>
		<div class="col-12 col-md-9 sp-myaccount-content is_sticky_content">
			<div class="theiaStickySidebar">
				<p>Здравствуйте, <strong><?=$user['name']?> <?=$user['surname']?></strong> (<a href="/logout"> Выйти </a>)</p>
				
				<p class="mt__40"><strong>Детали учетной записи:</strong></p>

                <?php if (Yii::$app->session->hasFlash('success')): ?>
                    <div class="shopify-message">
                        <i class="facl facl-ok"></i> &nbsp;&nbsp;
                        <a class="btn_link fwsb tu mr__10">Профиль успешно обновлен.</a>
                    </div>
                <?php endif; ?>

                <?php if (Yii::$app->session->hasFlash('error')): ?>
                    <div class="alert alert-danger">
                        <?= Yii::$app->session->getFlash('error') ?>
                    </div>
                <?php endif; ?>

                <?php $form = ActiveForm::begin(); ?>

                <?= $form->field($user, 'name')->textInput(['value' => $user->name, 'class' => 'profile_input']) ?>
                <?= $form->field($user, 'username')->textInput(['value' => $user->username, 'class' => 'profile_input']) ?>
                <?= $form->field($user, 'phone')->textInput(['value' => $user->phone, 'class' => 'profile_input']) ?>

                <input type="hidden" name="action" value="profile">

                <div class="form-group">
                    <?= Html::submitButton('Изменить', ['class' => 'user_save_btn']) ?>
                </div>

                <?php ActiveForm::end(); ?>
                
<!--				<div class="table-responsive">-->
<!--					<table>-->
<!--						<tbody>-->
<!--							<tr>-->
<!--								<td class="text-left"><strong>Имя</strong></td>-->
<!--								<td>--><?php //=$user['name']?><!-- --><?php //=$user['surname']?><!--</td>-->
<!--							</tr>-->
<!--							<tr>-->
<!--								<td class="text-left"><strong>Почта:</strong></td>-->
<!--								<td>--><?php //=$user['username']?><!--</td>-->
<!--							</tr>-->
<!--						</tbody>-->
<!--					</table>-->
<!--				</div>-->
			</div>
		</div>
	</div>
</div>

<style>

.user_save_btn {
    border: 1px #000 solid;
    border-radius: 20px;
}

.profile_input {
    width: 50% !important;
    display: block !important;
}

</style>