<div class="container-fluid">
    <div class="row">
        <div class="channel-header">
            <h3>CHANNELS AVAILABLE</h3>
        </div>
        <div class="col-sm-6 col-md-4 channel-cat">
            <?php foreach($pick_one_cat as $cat): ?>
                <?php if($cat['Column_no'] == 1): ?>
                    <h4><?php echo $cat['name'] ?></h4>
                        <?php foreach($basic_cat_sub as $catsub): ?>
                            <?php if($catsub['category'] ==  $cat['ID']): ?>   
                                    <div class="row">
                                         <div class="col-xs-10 channel-title" style="text-align:left">
                                            <span class="channel-num">

                                                <?php if($catsub['NA_someArea'] ==  1):?>
                                                    <span class="text-cablelink">*&nbsp;</span>
                                                <?php else:?>
                                                    <span style="color:#FFF">*&nbsp;</span>
                                                <?php endif; ?> 

                                            <?php echo $catsub['channel_no'] ?>
                                            </span> &nbsp;<?php echo $catsub['name'] ?>
                                         </div>
                                         <div class="col-xs-2 channel-price"><?php echo $catsub['price'] ?></div>
                                    </div> 
                            <?php endif; ?>
                        <?php endforeach; ?> 
                <?php endif; ?>     
            <?php endforeach; ?>  
        </div>
        <div class="col-sm-6 col-md-4 channel-cat">
            <?php foreach($pick_one_cat as $cat): ?>
                <?php if($cat['Column_no'] == 2): ?>
                    <h4><?php echo $cat['name'] ?></h4>
                        <?php foreach($basic_cat_sub as $catsub): ?>
                            <?php if($catsub['category'] ==  $cat['ID']): ?>   
                                    <div class="row">
                                         <div class="col-xs-10 channel-title" style="text-align:left">
                                            <span class="channel-num">
                                                <?php if($catsub['NA_someArea'] ==  1):?>
                                                    <span class="text-cablelink">*&nbsp;</span>
                                                <?php else:?>
                                                    <span style="color:#FFF">*&nbsp;</span>
                                                <?php endif; ?> 
                                            <?php echo $catsub['channel_no'] ?>
                                            </span> &nbsp;<?php echo $catsub['name'] ?>
                                         </div>
                                         <div class="col-xs-2 channel-price"><?php echo $catsub['price'] ?></div>
                                    </div> 
                            <?php endif; ?>
                        <?php endforeach; ?> 
                <?php endif; ?>     
            <?php endforeach; ?>  
        </div>
        <!-- Optional: clear the XS cols if their content doesn't match in height -->
  		<div class="clearfix visible-sm-block"></div>
        <div class="col-sm-6 col-md-4 channel-cat">
            <?php foreach($pick_one_cat as $cat): ?>
                <?php if($cat['Column_no'] == 3): ?>
                    <h4><?php echo $cat['name'] ?></h4>
                        <?php foreach($basic_cat_sub as $catsub): ?>
                            <?php if($catsub['category'] ==  $cat['ID']): ?>   
                                    <div class="row">
                                         <div class="col-xs-10 channel-title" style="text-align:left">
                                            <span class="channel-num">
                                                <?php if($catsub['NA_someArea'] ==  1):?>
                                                    <span class="text-cablelink">*&nbsp;</span>
                                                <?php else:?>
                                                    <span style="color:#FFF">*&nbsp;</span>
                                                <?php endif; ?> 
                                            <?php echo $catsub['channel_no'] ?>
                                            </span> &nbsp;<?php echo $catsub['name'] ?>
                                         </div>
                                         <div class="col-xs-2 channel-price"><?php echo $catsub['price'] ?></div>
                                    </div> 
                            <?php endif; ?>
                        <?php endforeach; ?> 
                <?php endif; ?>     
            <?php endforeach; ?>  
        </div>
        <div class="col-sm-12" style="padding-top:25px;">
            <div class="row">
                <div class="col-sm-6">
                    <p>
                        <span class="text-cablelink" style="font-size:30px; vertical-align:middle">*</span> 
                        Not available in Rizal, Cavite & Laguna 
                    </p>
                </div>
                <div class="col-sm-6">
                    <p>Note: Channels are available when you have a set-top box </p>
                </div>
                <div class="col-sm-12" style="font-size:12px; padding:10px;">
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