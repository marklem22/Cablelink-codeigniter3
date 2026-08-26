<div class="container-fluid">
    <div class="row">
        <div class="channel-header">
            <h3>ADDITIONAL CHANNELS</h3>
        </div>
        <div class="col-sm-6 col-md-4 channel-cat">
            <?php foreach($basic_plus_cat as $cat): ?>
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
            <?php foreach($basic_plus_cat as $cat): ?>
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
             <?php foreach($basic_plus_cat as $cat): ?>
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
        <div class="col-xs-12 cashout">
            <h2>INITIAL CASH-OUT &nbsp;<span style="font-weight:normal">₱</span> 1,990</h2>
        </div>
        <div class="col-xs-12 installation">
        	<h5>Installation fee of ₱ 1,000 per set-top box + 1 month advance and 1 month deposit</h5>
        </div>
        <div class="col-sm-12" style="padding-top:25px;">
            <div class="row">
                <div class="col-sm-12" style="font-size:12px;">
                    <p>Channels, package inclusion and pricing are subject to change without prior notice</p>
                </div>
            </div>
            <div style="padding:0px 0 20px 0">
                <div class="glossy">
                  <a href="<?php echo base_url().'subscribe?cat=cabletv&package=basicplus'?>">SUBSCRIBE NOW</a>
                </div>
            </div>
        </div>
    </div>
</div>