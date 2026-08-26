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
	<?php $result = preg_replace('/\s*\(.*?\)/', '', $careers['job_title']);
		if($result=="Sales Driver") $result = "Driver";
		preg_match('/\((.*?)\)/', $careers['job_title'], $matches);
	?>
	
    <div class="col-sm-6 col-md-4 job-container-2">
	  	<a class="view-career" href="javascript:;" data-jobtitle="<?php echo $careers['job_title'] ?>">
	  		<div class="job-title-container-2 text-center" >
                  <div >
                      <!-- <p class="image-size" style="background: linear-gradient(#FF6A00, #E04700 70%, transparent 30%);"><img class="" src="<?php echo base_url().'assets/img/careers/'.$result.'.png' ?>" style="width:50px; height:50px; border-radius:50%;  background:white; box-shadow:0 2px 5px rgba(0,0,0,0.2);"/></p> -->
                      <p class="image-size"><img class="" src="<?php echo base_url().'assets/img/careers/'.$result.'.png' ?>" style="width:50px; height:50px;"/></p>
	  			      <p class="job-title"><?php echo $result;//echo $careers['job_title'] ?></p>
                      <p class="job-location-2" title="<?php echo $careers['location'] ?>"><?php echo $careers['location'] ?></p>
                      <!-- <p class="job-department-2" title="<?php echo $careers['department'] ?>"><?php echo $careers['department'] ?></p> -->
					  <p class="job-available" title=""><?php echo $matches[1];?> Jobs Available</p>
                      <p class="view-button" title="<?php echo $careers['department'] ?>">Learn more</p>
                  </div>
	  		</div>
	  	</a>
	</div>
<?php endforeach?>