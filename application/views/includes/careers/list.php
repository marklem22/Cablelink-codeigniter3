<?php foreach($featured_career as $careers):?>
	<div class="col-sm-6 col-md-4 job-container">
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
	</div>
<?php endforeach?>