<?
use yii\bolt\models\Setting;
use yii\bolt\helpers\Image;
	
if (isset($page)) {
	$this->title = $page['name'];
	$asset = \app\assets\AppAsset::register($this);
}
?>
<div id="shopify-section-template--15249916788922__heading" class="shopify-section page_section_heading">
	<div class="page-head tc pr oh page_head_template--15249916788922__heading">
		<div class="container pr z_100">
			<div class="row al_center fl_center title_10 ">
	            <div class="col-auto col-md" style="text-align: left;">
	                <h3 class="dib tc section-title fs__24"><?=$page['name']?></h3>
	            </div>
	        </div>
		</div>
	</div>
	<style data-shopify="">
		.section-title{text-align: left;text-transform: uppercase;}
		.page_head_template--15249916788922__heading {padding: 16px 0}
		@media (min-width: 768px){.page_head_template--15249916788922__heading {padding: 22px 0} }
		.page_head_template--15249916788922__heading:before {
			background-color: #000;opacity: 0.0
		}
		.page_head_template--15249916788922__heading .parallax-inner {background-repeat: no-repeat;background-size: cover;background-attachment: scroll;background-position: center center;}
		.rtet4 a{text-decoration: underline;}
		.rtet4 a:hover{text-decoration: none;}
	</style>
</div>
<?
foreach($blocks as $b):
	$b = array_merge($b, unserialize($b['content']));
?>

<? if($b['type'] == "text"): ?>
<div id="shopify-section-template--15249916887226__main" class="shopify-section">
	<div class="container mb__60 rtet4">
		<?=$b['text']?>
	</div>
</div>
<? endif; ?>

<? endforeach; ?>