<div class="container promos" style="padding-bottom: 90px">
	<div class="text-center">
    		<p class="noteTest2" style="font-size: 25px"><?php echo $advisory_s1['title'] ?></p>
   	</div>

    	<div class="col-md-12" style="padding-top:25px; padding-left: 15%; padding-right: 15%;">
		<div class="row1" id="wrapper1">
			<div class="title advisory-detail-image">
				<img class="advisory-detail-image__media" title="<?php echo $advisory_s1['title'] ?>" src="<?php echo base_url().'assets/img/advisory/'.$advisory_s1['img_name_bg'] ?>" />
			</div>
			<div class="boost" style="padding-bottom: 25px;">
				<?php if (!empty($advisory_s2)): ?>
					<?php foreach($advisory_s2 as $adv_2): ?>
					<p style="padding: 25px 20px 0px 20px; text-align: left;"><?php echo html_entity_decode($adv_2['detail'], ENT_QUOTES, 'UTF-8'); ?></p>
				<?php endforeach;?>
				<?php elseif (!empty($advisory_s1['under_title'])): ?>
					<p style="padding: 25px 20px 0px 20px; text-align: left;"><?php echo nl2br(htmlspecialchars($advisory_s1['under_title'], ENT_QUOTES, 'UTF-8')); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<div class="boost" style="text-align: right; padding-top: 10px;">
			<a href="<?php echo base_url().'advisory' ?>" class="btn btn-xs btn-orange hvr-icon-forward" style="height: 30px; font-size: 20px">Go back</a>
		</div>
    	</div>

</div>
