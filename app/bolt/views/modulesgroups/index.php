<?php
use yii\helpers\Url;

$this->title = Yii::t('bolt', 'Modules Groups');
?>
<div class="section">
<?= $this->render('_menu') ?>

<?php if($data->count > 0) : ?>
<div class="panel panel-table">
	<table class="table table-hover">
        <thead>
	        <tr>
	            <th width="30">#</th>
	            <th><?= Yii::t('bolt', 'Name') ?></th>
	            <th><?= Yii::t('bolt', 'Icon') ?></th>
	            <th width="100"></th>
	        </tr>
        </thead>
        <tbody>
        <?php foreach($data->models as $admin) : ?>
            <tr>
                <td><?= $admin->id ?></td>
                <td><?= $admin->name ?></td>
                <td class="text-center"><i class="fa fa-<?= $admin->icon ?>"></td>
                <td class="text-right">
	                <a class="btn btn-round btn-warning" href="<?=Url::to(['/admin/modulesgroups/edit', 'id'=>$admin->id])?>"> <i class="fa fa-pencil-alt"></i></a>
	                <a class="btn btn-round btn-danger confirm-delete" href="<?= Url::to(['/admin/modulesgroups/delete', 'id' => $admin->id]) ?>"> <i class="fa fa-times"></i></a>
	            </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <?= yii\widgets\LinkPager::widget([
            'pagination' => $data->pagination
        ]) ?>
    </table>
</div>
<?php else : ?>
	<div class="empty">
		<i class="far fa-sticky-note"></i>
	    <p><?= Yii::t('bolt', 'No records found') ?></p>
	</div>
<?php endif; ?>