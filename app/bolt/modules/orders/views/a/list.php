<?php

use yii\bolt\models\Bills;
use yii\bolt\models\Projects;

?>

<div class="d-flex justify-content-between align-items-center">

    <form action="<?=\yii\helpers\Url::to(['filter'])?>" method="get" style="margin-top:2rem;">
        <table>
            <tr>
                <td style="padding-right: 1rem">
                    <input type="text" value="<?=date("Y.m.d", strtotime($filter['date_from']))?>" style="width:115px;" name="date_from" data-toggle='datepicker' class="form-control" />
                </td>
                <td style="padding-right: 1rem">
                    <input type="text" value="<?=date("Y.m.d", strtotime($filter['date_to']))?>" style="width:115px;" name="date_to" data-toggle='datepicker' class="form-control" />
                </td>
                <td>
                    <button type="submit" class="btn btn-primary">Фильтр</button>
                </td>
            </tr>
        </table>
    </form>

    <form method="get" action="/admin/orders/a/export" style="margin-top:1rem;">
        <input type="hidden" name="date_from" value="<?= Yii::$app->request->get('date_from') ?>">
        <input type="hidden" name="date_to" value="<?= Yii::$app->request->get('date_to') ?>">
        <button type="submit" class="btn btn-success">Экспорт в Excel</button>
    </form>


</div>

<div class="section">
	<div class="panel panel-table">
	    <table class="table table-hover">
	        <thead>
				<tr>	                
		            <th>Id</th>
		            <th>Дата</th>
		            <th>Имя</th>
		            <th>Телефон</th>
		            <th>E-mail</th>
		            <th>Сумма</th>
		            <th>Оплата</th>
		            <th>Доставка</th>
		            <th></th>
	            </tr>
	        </thead>
	        <tbody>
		    <?php foreach($items as $i):?>
		    	<tr>
			    	<td><?=$i['id']?> </td>
			    	<td><?=Yii::$app->formatter->asDatetime(date('Y-m-d H:i:s', strtotime($i->created_at) -(3600*3)), "php:d F Y H:i:s")?></td>
			    	<td><?=$i['name']?></td>
			    	<td><?=$i['phone']?></td>
			    	<td><?=$i['email']?></td>
			    	<td><?=$i['total_sum']?></td>
			    	<td><?=($i['payment']==0)?'Онлайн':''?><?=($i['payment']==1)?'Наличными':''?><?=($i['payment']==2)?'Картой курьеру':''?></td>
			    	<td nowrap="">
				    	<?if($i['delivery']==0){?>В пункт выдачи<?}?><?if($i['delivery']==1){?>Курьером<?}?>
			    	</td>
			    	<td><!-- <a class="btn btn-round btn-primary" href="/admin/orders/a/view/<?=$i['id']?>"> <i class="fa fa-info"></i></a> --></td>
		    	</tr>
		    <?php endforeach;?>
	        </tbody>
	    </table>
	</div>
</div>