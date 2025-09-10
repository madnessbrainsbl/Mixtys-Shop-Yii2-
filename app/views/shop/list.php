<?php
use yii\bolt\helpers\Image;
use app\models\Wishlist;

/** @var \app\models\Products[] $items */
/** @var int $count */
/** @var array $filters */
/** @var array $colors */
/** @var array $brands */
/** @var array $sizes */

$url = explode("?", $_SERVER['REQUEST_URI']);
$action = $url[0];

$wishlist = Wishlist::list(true);
?>

<form method="get" action="<?=$action?>" id="filter">
    <?php foreach ($filters as $x => $f): ?>
        <input type="hidden" name="<?=$f['field']?>" value="<?=$f['value']?>" id="filter<?=$x?>" />
    <?php endforeach; ?>
</form>

<div class="container container_cat pop_default cat_default mb__20">

    <!-- Панель управления -->
    <div class="cat_toolbar row fl_center al_center mt__30">
        <div class="col tr">
            <div class="result_clear mt__30 mb__20">
                <div class="sp_result_html dib cb clear_filter">
                    Товаров найдено: <span class="cp"><?=$count?></span>
                </div>
                <?php if (!empty($filters)): ?>
                    <?php foreach ($filters as $x => $f): ?>
                        <a href="#" class="clear_filter remove_filter dib bf_icons"
                           data-value="<?=$f['value']?>" data-field="<?=$f['field']?>" data-id="<?=$x?>">
                            <?=$f['name']?>
                        </a>
                    <?php endforeach; ?>
                    <a class="clear_filter clear_filter_all dib" href="#">Очистить</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- / Панель управления -->

    <!-- Контейнер товаров -->
    <div class="row">
        <div class="col-12">
            <?php if (empty($items)): ?>
                <div class="shopify-info cat_emty_noprs">
                    <i class="facl facl-attention"></i> Товаров не найдено.
                </div>
            <?php else: ?>
                <div class="products nt_products_holder row">
                    <?php foreach ($items as $p): ?>
                        <div class="col-lg-3 col-md-4 col-6 mt__30 pr_grid_item product">
                            <div class="product-inner pr">

                                <!-- Изображение -->
                                <div class="product-image pr oh">
                                    <a class="d-block" href="/shop/<?=$p->id?>">
                                        <?php $img = $p->getImageUrl(); ?>
<div class="pr_lazy_img main-img nt_img_ratio nt_bg_lz lazyload" data-bgset="<?=$img?>"></div>
                                    </a>
                                </div>

                                <!-- Информация -->
                                <div class="product-info mt__15">
                                    <?php if ($p->brand): ?>
                                        <div class="product-brand">
                                            <a class="cg chp" href="/brands/<?=$p->brand->slug?>">
                                                <?=$p->brand->name?>
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <h3 class="product-title fs__14 mg__0 fwm">
                                        <a class="cd chp" href="/shop/<?=$p->id?>">
                                            <?=$p->name?>
                                        </a>
                                    </h3>

                                    <span class="price dib mb__5">
                                        <?=number_format($p->price, 0, " ", " ")?> ₽
                                    </span>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- / Контейнер товаров -->

</div>
