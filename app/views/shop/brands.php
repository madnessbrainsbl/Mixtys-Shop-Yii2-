<div id="shopify-section-template--15249916788922__heading" class="shopify-section page_section_heading">
	<div class="page-head tc pr oh page_head_template--15249916788922__heading">
		<div class="container pr z_100">
			<div class="row al_center fl_center title_10 ">
	            <div class="col-auto col-md" style="text-align: left;">
	                <h3 class="dib tc section-title fs__24">БРЕНДЫ</h3>
	            </div>
	            <div class="col-auto">
	                <a href="/shop">Смотреть все</a>
	            </div>
	        </div>
		</div>
	</div>
	<style data-shopify="">
		.section-title{text-align: left;}
		.page_head_template--15249916788922__heading {padding: 16px 0}
		@media (min-width: 768px){.page_head_template--15249916788922__heading {padding: 22px 0} }
		.page_head_template--15249916788922__heading:before {
			background-color: #000;opacity: 0.0
		}
		.page_head_template--15249916788922__heading .parallax-inner {
	     background-repeat: no-repeat;
	    background-size: cover;
	    background-attachment: scroll;
	    background-position: center center;
		}
	</style>
</div>
<div id="shopify-section-template--15249916788922__main" class="shopify-section">
	<div class="container mt__35 mb__100">
		<style>
		  button.btn-t4s {
		    position: relative;
		    font-weight: 600;
		    letter-spacing: .1em;
		    text-transform: uppercase;
		    line-height: 100%;
		    margin: 0;
		    padding: 10px 20px;
		    min-height: auto;
		    border: 0;
		    background-color: transparent;
		    color: #878787;border-radius: 0;
		    box-shadow: inset -1px -1px #eee, -1px -1px #eee;
		  }
		  button.btn-t4s:not(.btn-t4s-first):not(.btn-t4s-haschild) {
		    pointer-events: none;
		    text-decoration: line-through;
		  }
		  button.btn-t4s:not(.btn-t4s-first):not(.btn-t4s-haschild) span{
		    opacity: .5;
		  }
		  button.filter-t4s-active {
		    color: #222;
		    background-color: #f5f5f5;
		  }
		  button.btn-t4s:focus, button.btn-t4s:hover {
		    color: #222;
		  }
		  .brands_page_item {
		    box-shadow: inset -1px -1px #eee, -1px -1px #eee;
		  }
		  .brands_page_inner {
		    padding: 15px 5px;
		  }
		  .brands_page_item ul {
		    list-style: square;
		    padding-left: 20px;
		    line-height: 1.6;
		  }
		  .brands_page_item h4 {
		    margin: 0 0 15px;font-size: 16px;
		  }
		  @media (min-width: 768px) {
		    .brands_page_inner {
		      padding: 20px 5px;
		    }
		  }
		  .brands_filter{text-align: left;font-size: 0;}
		</style>
		<div class="nt_filteriso_js brands_filter blg_count_true fwm tc mb__35">
			<button class="cg btn-t4s btn-t4s-haschild filter-t4s-active" data-filter=".filter_allt4s"><span>Показать все</span></button>
		<? $letter = ''; foreach ($brands as $b): 
			if ($letter != mb_substr($b['name'], 0, 1)) {
				$letter = mb_substr($b['name'], 0, 1);
			}
		?> 
			<button class="cg btn-t4s btn-t4s-haschild" data-filter=".filter_a"><span><?=$letter?></span></button>
		<? endforeach; ?>
		</div>
	<div class="brands_page_holder row js_isotope nt_isotope" data-isotope="{ &quot;itemSelector&quot;: &quot;.brands_page_item&quot;, &quot;layoutMode&quot;: &quot;masonry&quot;,&quot;columnWidth&quot;:&quot;.grid-sizer&quot;,&quot;rtl&quot;: false }" style="position: relative; height: 418px;">
		<div class="col-6 col-md-6 col-lg-3 grid-sizer"></div>
	<? $letter = ''; foreach ($brands as $b): 
		if ($letter != mb_substr($b['name'], 0, 1)) {
			$letter = mb_substr($b['name'], 0, 1);
		}
	?> 
        <div class="brands_page_item col-6 col-md-6 col-lg-3 filter_allt4s filter_a" style="position: absolute; left: 0px; top: 0px;">
	         <div class="brands_page_inner">
				<h4><?=$letter?></h4>
				<ul>
				<? foreach ($brands as $b):
					if ($letter == mb_substr($b['name'], 0, 1)):
				?>
					<li><a href="/shop/<?=$b['slug']?>"><?=$b['name']?></a></li>
				<? endif; endforeach; ?>
				</ul>
			</div>
		</div>
	<? endforeach; ?>
    </div>
</div>