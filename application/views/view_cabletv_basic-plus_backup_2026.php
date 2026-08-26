<div class="cabletv">
<div>
    <?php if($basic_plus_flyer['img_name_bg']!=''):?>
    <img class="hidden-xs" src="<?php echo base_url().'assets/img/cabletv/'.$basic_plus_flyer['img_name_bg'] ?>" class="img-responsive unselect" style="width:100%" />
   <!-- <img class="hidden-xs" src="<?php echo base_url().'assets/img/carousel/basic_plus_desktop.jpg' ?>" class="img-responsive unselect" style="width:100%" />
   <img class="visible-xs" src="<?php echo base_url().'assets/img/carousel/basic_plus_mobile.jpg' ?>" class="img-responsive unselect" style="width:100%" /> -->
   <?php endif; ?>
</div>
<div class="container-fluid">
    <div class="row">
	<div class="cableTag">
        	<h1>Subscribe to Basic Plus CATV Plan</h1>
		<h4>Get access to SD and HD Channels with latest updates on news, music, entertainment and sports</h4>
		<h1 class="title">CHANNELS INCLUDE</h1>
    	</div>

        <div class="col-sm-6 col-md-4 channel-cat">
            <?php foreach($basic_cat as $cat): ?>
                <?php if($cat['Column_no'] == 1): ?>
                    <h4><?php echo $cat['name'] ?></h4>
                        <?php foreach($basic_cat_sub as $catsub): ?>
                            <?php if($catsub['category'] ==  $cat['ID']): ?>
                                <div class="row">
                                     <div class="col-xs-12 channel-title" style="text-align:left">
                                         <span class="channel-num"><?php echo $catsub['channel_no'] ?></span> &nbsp;<?php echo $catsub['name'] ?>
                                     </div>
                                </div>  
                            <?php endif; ?>
                        <?php endforeach; ?> 
                <?php endif; ?>     
            <?php endforeach; ?>  

        </div>
        <div class="col-sm-6 col-md-4 channel-cat">
            <?php foreach($basic_cat as $cat): ?>
                <?php if($cat['Column_no'] == 2): ?>
                    <h4><?php echo $cat['name'] ?></h4>
                        <?php foreach($basic_cat_sub as $catsub): ?>
                            <?php if($catsub['category'] ==  $cat['ID']): ?>
                                <div class="row">
                                     <div class="col-xs-12 channel-title" style="text-align:left">
                                         <span class="channel-num"><?php echo $catsub['channel_no'] ?></span> &nbsp;<?php echo $catsub['name'] ?>
                                     </div>
                                </div>  
                            <?php endif; ?>
                        <?php endforeach; ?> 
                <?php endif; ?>     
            <?php endforeach; ?>  
        </div>
        <!-- Optional: clear the XS cols if their content doesn't match in height -->
  		<div class="clearfix visible-sm-block"></div>
        <div class="col-sm-6 col-md-4 channel-cat">
            <?php foreach($basic_cat as $cat): ?>
                <?php if($cat['Column_no'] == 3): ?>
                    <h4><?php echo $cat['name'] ?></h4>
                        <?php foreach($basic_cat_sub as $catsub): ?>
                            <?php if($catsub['category'] ==  $cat['ID']): ?>
                                <div class="row">
                                     <div class="col-xs-12 channel-title" style="text-align:left">
                                         <span class="channel-num"><?php echo $catsub['channel_no'] ?></span> &nbsp;<?php echo $catsub['name'] ?>
                                     </div>
                                </div>  
                            <?php endif; ?>
                        <?php endforeach; ?> 
                <?php endif; ?>     
            <?php endforeach; ?>  
        </div>
     </div>
     <div class="row">
	<div class="cableTag">
		<h1 class="title">ADDITIONAL CHANNELS</h1>
    	</div>

        <div class="col-sm-6 col-md-4 channel-cat">
            <?php foreach($basic_plus_cat as $cat): ?>
                <?php if($cat['Column_no'] == 1): ?>
                    <h4><?php echo $cat['name'] ?></h4>
                        <?php foreach($basic_cat_sub as $catsub): ?>
                            <?php if($catsub['category'] ==  $cat['ID']): ?>
                                <div class="row">
                                     <div class="col-xs-12 channel-title" style="text-align:left">
                                         <span class="channel-num">
					 <?php 
						$hd = preg_replace("/HD/i", '<b>$0</b>', $catsub['name']);
						echo $catsub['channel_no'] ?></span> &nbsp;<?php echo $hd 
					 ?>
                                     </div>
                                </div>  
                            <?php endif; ?>
                        <?php endforeach; ?> 
                <?php endif; ?>     
            <?php endforeach; ?>  

        </div>
        <div class="col-sm-6 col-md-4 channel-cat">
            <?php foreach($basic_plus_cat as $cat): ?>
                <?php if($cat['Column_no'] == 2): ?>
                    <h4><?php echo $cat['name'] ?></h4>
                        <?php foreach($basic_cat_sub as $catsub): ?>
                            <?php if($catsub['category'] ==  $cat['ID']): ?>
                                <div class="row">
                                     <div class="col-xs-12 channel-title" style="text-align:left">
                                         <span class="channel-num"><?php 
						$hd = preg_replace("/HD/i", '<b>$0</b>', $catsub['name']);
						echo $catsub['channel_no'] ?></span> &nbsp;<?php echo $hd ?>
                                     </div>
                                </div>  
                            <?php endif; ?>
                        <?php endforeach; ?> 
                <?php endif; ?>     
            <?php endforeach; ?>  
        </div>
        <!-- Optional: clear the XS cols if their content doesn't match in height -->
  		<div class="clearfix visible-sm-block"></div>
        <div class="col-sm-6 col-md-4 channel-cat">
            <?php foreach($basic_plus_cat as $cat): ?>
                <?php if($cat['Column_no'] == 3): ?>
                    <h4><?php echo $cat['name'] ?></h4>
                        <?php foreach($basic_cat_sub as $catsub): ?>
                            <?php if($catsub['category'] ==  $cat['ID']): ?>
                                <div class="row">
                                     <div class="col-xs-12 channel-title" style="text-align:left">
                                         <span class="channel-num"><?php 
						$hd = preg_replace("/HD/i", '<b>$0</b>', $catsub['name']);
						echo $catsub['channel_no'] ?></span> &nbsp;<?php echo $hd ?>
                                     </div>
                                </div>  
                            <?php endif; ?>
                        <?php endforeach; ?> 
                <?php endif; ?>     
            <?php endforeach; ?>  
        </div>


	<div class="col-sm-12 text-center" style="font-size:12px;">
		<p class="noteTest">Effective as of February 15, 2024</p>
	</div>


        <div class="col-sm-12 text-center" style="font-size:12px;">
              <p class="note">Channels, package inclusion and pricing are subject to change without prior notice</p>
        </div>
	<div class="col-sm-12 text-center">
    		<p class="noteTest">Terms and Conditions</p>
   	</div>

	<div class="col-sm-12 text-center botNote">
		<div class="row">
			<div class="col-md-6 col-sm-12">
    				<ul>
					<li><p class="noteTest1">18 Months lock-in period</p></li>
					<li><p class="noteTest1">Initial Cash-out ₱1,990</p></li>
					<li><p class="noteTest1">Installtion Fee of ₱1,000 + 1 Month advance and 1 Month deposit</p></li>
				</ul>
   			</div>
			<div class="col-md-6 col-sm-12">
    				<ul>
					<li><p class="noteTest1">Monthly Service Fee for every Digital Extension TV = ₱100</p></li>
					<li><p class="noteTest1"> Pre-Termination Fee of ₱5,000</p></li>
				</ul>
   			</div>
		</div>
		<div class="row">
			<div class="col-md-6 col-sm-12">
    				<ul></ul>
   			</div>
			<div class="col-md-6 col-sm-12">
    				<ul></ul>
   			</div>
		</div>

	</div>
    </div>
</div>
	<!-- <div>
        	<img class="hidden-xs" src="<?php echo base_url().'assets/img/carousel/internet_ichoose_web.jpg' ?>" class="img-responsive unselect" style="width:100%;" />
        	<img class="visible-xs" src="<?php echo base_url().'assets/img/carousel/internet_ichoose_mobile.jpg' ?>" class="img-responsive unselect" style="width:100%" />
    	</div> -->

	<div class="text-center">
    		<p class="noteTest3">Apply now!</p>
	</div>
	<div class="buttonTest">
				<div class="subscribeTest"><strong>SUBSCRIBE</strong></div>
				<div class="upgradeTest"><strong>UPGRADE</strong></div>
	</div>

</div>
