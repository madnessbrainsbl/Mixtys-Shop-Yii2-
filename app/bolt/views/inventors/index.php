<?php
use yii\helpers\Url;

$this->title = Yii::t('bolt', 'Изобретатели');
?>

<div class="section">
<?= $this->render('_menu') ?>
<?php if($data->count > 0) : ?>
<div class="panel panel-table">
	<table class="table table-hover">
        <thead>
	        <tr>
	            <th width="30">#</th>
	            <th>E-mail</th>
	            <th>Компания</th>
	            <th>Фамилия Имя</th>
	            <th>Телефон</th>
	            <th width="100"></th>
	        </tr>
        </thead>
        <tbody>
        <?php foreach($data->models as $admin) : ?>
            <tr>
                <td><?= $admin->admin_id ?></td>
                <td><?= $admin->username ?></td>
                <td><?= $admin->company ?></td>
                <td><?= $admin->name ?></td>
                <td><?= $admin->phone ?></td>
                <td class="text-right">
	                <a class="btn btn-round btn-warning" href="<?=Url::to(['/admin/inventors/edit', 'id'=>$admin->admin_id])?>"> <i class="fa fa-pencil-alt"></i></a>
	                <a class="btn btn-round btn-danger confirm-delete" href="<?= Url::to(['/admin/inventors/delete', 'id' => $admin->admin_id]) ?>"> <i class="fa fa-times"></i></a>
	            </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div style="padding-bottom: 20px;">
	    <?= app\components\BootstrapLinkPager::widget([
	        'pagination' => $data->pagination
	    ]) ?>
    </div>
</div>
<?php else : ?>
	<div class="empty">
		<i class="far fa-sticky-note"></i>
	    <p><?= Yii::t('bolt', 'No records found') ?></p>
	</div>
<?php endif; ?>