<div class="container-fluid" style="padding-top:5px">
  <div class="row">
    <div class="col-md-12" style="padding:0px">
    	<?php $this->load->view('includes/carousel'); ?>
    </div>
    <div class="col-md-12">
        <div class="row" style="height:150px;">
        	<div class="col-md-2">
            </div>
            <div style="display:none; background-color:#06F; height:50px;" id="popup"></div>
            <div class="col-md-8">
            	<div class="row">
                	<div class="col-xs-4 col-sm-4 col-md-4 main-service-container">
                        <a class="hvr-float-shadow" href="<?php echo base_url().'cabletv_basic' ?>">
                        	<img class="service" data-service="tv" src="<?php echo base_url().'assets/img/icons/tv.png'; ?>" />
                        </a>
                        <p>Cable TV</p>
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 main-service-container">
                        <a class="hvr-float-shadow" href="<?php echo base_url().'iblaze_home' ?>">
                        	<img class="service" data-service="internet" src="<?php echo base_url().'assets/img/icons/internet.png';?>" />
                        </a>
                        <p>Cable Internet</p>
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 main-service-container">
                        <a class="hvr-float-shadow" href="<?php echo base_url().'corporate' ?>">
                        	<img class="service" data-service="corporate" src="<?php echo base_url().'assets/img/icons/corporate.png';?>" />
                        </a>
                        <p>Corporate</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
            	<span class="icon-chevron-right-sign"></span>
            </div>
        </div>
    </div>
    <div class="col-md-12" style="background-color:#D8D8D8;">
        <div class="row">
        	<div class="container">
            	<div class="col-md-12 promo-header">
                	<span class="promo-title"><p style="line-height:0"><strong>Latest Promo</strong></p></span>
                    <span class="promo-see-all">
                    	<a href="<?php echo base_url().'promo' ?>" class="btn btn-xs btn-orange hvr-icon-forward">See All</a>
                    </span>
                </div>
                <div class="col-md-12 promo-container">
                    <span id="promo-prev"></span>
                    <span id="promo-next"></span>
                    <div class="promo" data-slide="promo">
                    <?php foreach($promo as $promo_slide): ?>
                      <div class="slide">
                      	<a href="<?php echo base_url().'promo/view_promo/'.$promo_slide['ID'] ?>">
                        	<img title="<?php echo $promo_slide['title'] ?>" src="<?php echo base_url().'assets/img/promo/'.$promo_slide['img_home'] ?>">
                        </a>
                     </div>
                    <?php endforeach;?>
                    </div>
            	</div>
		<div class="hr"></div>
		<div class="col-md-12 featured-header">
                	<span class="featured-title"><p style="line-height:0"><strong>TVC</strong></p></span>
                    <span class="featured-see-all">
                    	<a href="<?php echo base_url().'unavailable' ?>" class="btn btn-xs btn-orange hvr-icon-forward">See All</a>
                    </span>
                </div>
                <div class="col-md-12 tvc-container">
                    <span id="tvc-prev"></span>
                    <span id="tvc-next"></span>
                    <div class="tvc">
                    <?php foreach($tvc as $ft_slide): ?>
                      <div class="slide">
				
				<video class="video_tvc" controls muted autoplay loop playsinline>
					<source src="<?php echo base_url().'assets/img/tvc/'.$ft_slide['Path']?>" type="video/mp4">?>
					
				</video> 
      
	              </div>
                    <?php endforeach;?>
                  </div>
            	</div>
                <div class="hr"></div>
                <!-- <div class="col-md-12 highlights-header">
                	<span class="highlights-title"><p style="line-height:0"><strong>Program Highlights</strong></p></span>
                    <span class="highlights-see-all">
                    	<a href="<?php echo base_url().'unavailable' ?>" class="btn btn-xs btn-orange hvr-icon-forward">See All</a>
                    </span>
                </div>
                <div class="col-md-12 highlights-container">
                    <span id="highlights-prev"></span>
                    <span id="highlights-next"></span>
                    <div class="highlights" style="padding:0">
                    <?php foreach($highlight as $hl_slide): ?>
                      <div class="slide">
                      	<a href="javascript:;">
                        	<img title="<?php echo $hl_slide['title'] ?>" src="<?php echo base_url().'assets/img/highlight/'.$hl_slide['img_home'] ?>">
                        </a>
                     </div>
                    <?php endforeach;?>
                    </div>
            	</div>  
                <div class="hr"></div>-->
                <!-- <div class="col-md-12 featured-header">
                	<span class="featured-title"><p style="line-height:0"><strong>Featured Videos</strong></p></span>
                    <span class="featured-see-all">
                    	<a href="<?php echo base_url().'unavailable' ?>" class="btn btn-xs btn-orange hvr-icon-forward">See All</a>
                    </span>
                </div> 
                <div class="col-md-12 featured-container">
                    <span id="featured-prev"></span>
                    <span id="featured-next"></span>
                    <div class="featured">
                    <?php foreach($featured as $ft_slide): ?>
                      <div class="slide">
                        	 <?php echo $ft_slide['iframe'] ?> 
				<video class="cam_video" src="<?php echo base_url().'assets/img/featuredVideos/'.$ft_slide['iframe']?>" controls>?</video>
                      </div>
                    <?php endforeach;?>
                  </div>
            	</div>
                <br />-->
		

            </div>
            <br />
            <div class="col-md-12 text-center" style="height:auto; margin:5px 0 0 0; padding:0;">
               <div class="hidden-xs"><img id="bigImage" width="100%" src="<?php echo base_url().'assets/img/publish/prepaid_home.jpg' ?>" /></div>
               <div class="visible-xs"><img id="smallImage" width="100%" src="<?php echo base_url().'assets/img/publish/prepaid_home_sm.jpg' ?>" /></div>
            </div>
           <!-- <div class="container">
                <div class="col-md-12 instagram-header">
                	<span class="instagram-title"><p style="line-height:0"><strong><span class="text-cablelink">Cablelink</span> @ Instagram</strong></p></span>
                </div>
            </div>  -->
            <div class="container" style="margin-bottom:50px;" >
            		<div id="instagram" class="row"></div>
            </div> 
        </div>
    </div>
  </div> <!-- /row -->
