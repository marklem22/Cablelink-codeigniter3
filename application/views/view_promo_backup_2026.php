<div class="container promos">
<p class="title">Latest Promo</p>
<?php $test = 1?>
<?php foreach($promos as $promo):?>
	<div class="col-md-6" style="padding:25px;">
    	<div class="img-container">
        	<a href="<?php echo base_url().'promo/view_promo/'.$promo['ID'].'/'.$promo['name'] ?>"><img style="width:100%" src="<?php echo base_url().'assets/img/promo/'.$promo['img_home']  ?>" /></a>
        </div>
        <div class="promo-title bordered">
    		<?php  echo $promo['title']?>
        </div>
        <div class="promo-detail bordered">
        	<p><?php  echo $promo['detail']?></p>
            <div style="text-align:right; margin-top:30px">
            	<span class="learn-more">
            		<a href="<?php echo base_url().'promo/view_promo/'.$promo['ID'] ?>" class="btn btn-xs btn-orange hvr-icon-forward">Learn more</a>
                </span>
            </div>
        </div>
    </div>
    <?php if($test % 2 == 0):?>
      <div class="col-md-12 row-divider"></div> 
    <?php endif; ?>
    <?php $test++; ?>
<?php endforeach ?>
</div>