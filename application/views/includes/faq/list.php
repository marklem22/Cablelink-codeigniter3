<?php foreach($featured_career as $careers):?>
	<!-- <div class="col-sm-6 col-md-4 job-container">
		<a class="view-career" href="javascript:;" data-jobtitle="<?php echo $careers['job_title'] ?>">
			<div class="job-title-container text-center" >
				<p class="hvr-grow"><?php echo $careers['job_title'] ?></p>
			</div>
		</a>
		<p class="job-location" title="<?php echo $careers['location'] ?>">
			<img class="" src="<?php echo base_url().'assets/img/careers/map-marker.png' ?>" />
			<?php echo $careers['location'] ?>
		</p>
		<p class="job-department" title="<?php echo $careers['department'] ?>">
			<img class="" src="<?php echo base_url().'assets/img/careers/department.png' ?>" />
			<?php echo $careers['department'] ?>
		</p>
	</div> -->
	<div class="faq-container">
        <a id="<?php echo $careers['id']?>" class="faq-question"  data-jobtitle="<?php echo $careers['id'] ?>"><!--href="javascript:;"-->
               <?php echo $careers['question'] ?><span class="plus-sign">+<span>
        </a>
		<div class="faq-answer" style="display: none;">
		<?php foreach($careers['answers'] as $ans):?>
		<!-- <div class="test<?php echo $careers['id']?>"> -->
				<?php  $test = explode('/|+|',$ans)?>
				<!-- <p><?php  echo $ans?></p> -->
				 	
					<p style="padding-top:30px;"><?php  echo $test[0];?></p>
				  	<p style="margin-left: 50px; font-weight:normal !important; padding-top:8px;"><?php echo $test[1]; ?></p>
		<?php endforeach?>
		</div>
        <!-- <div class="faq-answer">
            <p>test</p>
        </div> -->
    </div>
<?php endforeach?>