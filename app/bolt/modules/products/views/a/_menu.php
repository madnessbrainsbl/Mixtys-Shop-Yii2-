<?php

$action = $this->context->action->id;
$module = $this->context->module->id;
?>
<?if ($module =="products" && in_array($action, ['index', 'new', 'sort'])):?>
<ul class="nav nav-pills">
	<li class="nav-item">
        <a href="/admin/products" class="nav-link<?=($action==='index')?' active':''?>"><i class="fa fa-list"></i> Товары</a>
    </li>
    <li class="nav-item">
        <a href="/admin/products/a/sort" class="nav-link<?=($action==='sort')?' active':''?>"><i class="fa fa-list"></i> Сортировка</a>
    </li>
    <li class="nav-item">
        <a href="/admin/products/a/new" class="nav-link<?=($action==='new')?' active':''?>"><i class="fa fa-list"></i> Новые товары</a>
    </li>
</ul>
<br/>
<?endif;?>
