
<nav class="navbar navbar-default navbar-fixed-top" style="margin-bottom:0">
    <!-- <div class="nav navbar-social hidden-xs navbar-margin">
        <ul style="margin-left:35px">
            <a class="p-3" href="https://www.facebook.com/cablelinktv" target="_blank">
                <img src="<?php echo base_url().'assets/img/icons/facebook_2024.png'?>" >
            </a>
            <a class="" href="https://www.instagram.com/cablelinktv/" target="_blank">
            <img src="<?php echo base_url().'assets/img/icons/instagram_2024.png'?>" >
            </a>
            <a class="" href="https://x.com/CablelinkTV" target="_blank">
            <img src="<?php echo base_url().'assets/img/icons/twitter_2024.png'?>">
            </a>
            <a class="" href="https://www.tiktok.com/@cablelinkofficial" target="_blank">
            <img src="<?php echo base_url().'assets/img/icons/tiktok_2024.png'?>">
            </a>
            <a class="" href="https://www.youtube.com/@CablelinkOfficial" target="_blank">
            <img src="<?php echo base_url().'assets/img/icons/youtube_2024.png'?>">
            </a> -->
            <!--* Settings | login -->
            <!-- <ul class="nav navbar-nav navbar-right">
                <?php if($this->session->userdata('user_id')): ?>
                <li class="mylink-nav main-tab hidden-xs  dropdown"> -->
                    <!--* <a class="dropdown-toggle" data-toggle="dropdown" href="#"><span class="icon-user"></span> My Link</a>-->
                    <!-- <a class="dropdown-toggle" data-toggle="dropdown" href="<?php echo base_url().'unavailable' ?>"><span class="icon-user"></span>Login</a>
                    <ul class="dropdown-menu dropdown-user hidden-xs" style="right:auto;">
                        <li>
                            <a href="<?php echo base_url()?>account">
                                <span style="color:#3E3E3E;"><?php echo $user_info->account_name?></span>
                            </a>
                        </li>
                        <hr style="margin:0 0 0 0">
                        <li>
                            <a style="" href="<?php echo base_url()?>account">View Profile</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url()?>account/logout">Sign Out</a>
                        </li>
                    </ul>
                </li>
                <?php else:?>
                <li class="mylink-nav hidden-xs" style=""> -->
                    <!--* <a href="<?php echo base_url()?>mylink" style="outline:none"><span class="icon-user"></span> My Link</a>-->
                    <!--* <a href="<?php echo base_url().'unavailable' ?>" style="outline:none;padding: 2px 10px;margin: 0 5px"><span class="icon-user"></span> <span class="hidden-xs">Login</span></a> -->
                <!-- </li>
                <?php endif;?>
                <li class="search hidden-xs" style="margin-bottom:0px">
                    <?php echo form_open(base_url().'unavailable',array('role'=>'location','class'=>'search-form'));?>
                        <div class="left-inner-addon">
                            <span class="search-container"><span class="icon-search"></span> Search</span>
                        <?php 
                            $search_prop=array('type'=>'search','name'=>'search','class'=>'form-control input-sm search-input searcher');
                            echo form_input($search_prop);
                        ?>
                        </div>
                    <?php echo form_close()?>
                </li> -->
                <!--* <li class="visible-sm">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;" style="padding-top:5px; padding-bottom: 5px">&nbsp;<span class="icon-search"></span>&nbsp;</a>
                    <ul class="dropdown-menu dropdown-full">
                        <li style="padding:5px 0 10px 0">
                            <a hidden="javascript:;">
                                <input type="search" class="form-control search-mid" />
                            </a>
                        </li>
                    </ul>
                </li> -->
        <!-- </ul>
    </div>  -->
    <!-- end of upper nav bar -->
	<div class="container-fluid navbar-margin">
		<div class="navbar-header">
            
            <a href="<?php echo base_url()?>" class="navbar-brand" style="outline:none">
                <span><img src="<?php echo base_url().'assets/img/cablelink_Logo.png'?>" class="navbar-emblem" /></span>
                <span class="navbar-title">CABLELINK</span>
            </a>
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#siteNavbar">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <span class="visible-xs">
            <a class="dropdown-toggle search-sm" data-toggle="dropdown" href="javascript:;"><span class="icon-search"></span></a>
            	<ul class="dropdown-menu dropdown-full">
                    <li style="padding:5px 0 10px 0">
                        <a hidden="javascript:;">
                            <input id="searchBar" type="search" class="form-control" />
                            <div id="suggestions" class="suggestions-container"></div>
                        </a>
                    </li>
                </ul>
            </span>
            <span class="visible-xs">
            <?php if($this->session->userdata('user_id')): ?>
            <a class="dropdown-toggle mylink-sm" data-toggle="dropdown" href="javascript:;"><span class="icon-user"></span></a>
                <ul class="dropdown-menu dropdown-user">
                    <li><a href="<?php echo base_url()?>account">
                    	<span style="color:#3E3E3E;"><?php echo $user_info->account_name?></span></a>
                    </li>
                    <hr style="margin:0 0 0 0">
                    <li><a href="<?php echo base_url()?>account"></span> View Profile</a></li>
                    <li><a href="<?php echo base_url()?>account/logout">Sign Out</a></li>
                </ul>
            <?php else:?>
           	<a class="mylink-sm" href="<?php echo base_url().'mylink'; ?>"><span class="icon-user"></span></a>
               <!-- <a class="mylink-sm" href="<?php echo base_url().'unavailable'; ?>"><span class="icon-user"></span></a> -->
            <?php endif;?>
            </span>
            
		</div>
		<div class="navbar-collapse collapse" id="siteNavbar">
        <!-- ========= Menu ========= -->
			<ul class="nav navbar-nav navbar-left px-4 pr-4">
            <!-- ========= Small Screen ========= -->
                <li id="data-xs">
              		<a href="<?php echo base_url() ?>" style="outline:none;">Home</a>
              	</li>
            	<!-- <li id="product-xs" class="dropdown">
                	<a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;" style="padding-right:5px"> Products <span class="caret"></span></a>
                    <ul class="dropdown-menu" style="background-color:#FFF">
                        <li style="margin-left: 10px;"><strong>Cable TV</strong></li>
                            <ul class="" style="background-color:#FFF">
                                <li><a href="<?php echo base_url().'cabletv_basic' ?>"><strong>Basic 495</strong></a></li>
                                <li><a href="<?php echo base_url().'cabletv_basic_plus' ?>"><strong>Basic Plus</strong></a></li>
                                <li><a href="<?php echo base_url().'cabletv_basic_lite' ?>"><strong>Basic Lite</strong></a></li>
                            </ul>
                        <li style="margin-left: 10px;"><strong>Internet-Iblaze</strong></li>
                            <ul class="" style="background-color:#FFF">
                                <li><a href="<?php echo base_url().'iblaze_home' ?>"><strong>I-Blaze@Home</strong></a></li>
                                <li><a href="<?php echo base_url().'iblaze_enterprise' ?>"><strong>I-Blaze Enterprise</strong></a></li>
                            </ul>
                        <li style="margin-left: 10px;"><strong>Internet-Fiberlink</strong></li>
                            <ul class="" style="background-color:#FFF">
                                <li><a href="<?php echo base_url().'fiberlink_home' ?>"><strong>Fiberlink@Home</strong></a></li>
                                <li><a href="<?php echo base_url().'fiberlink_enterprise' ?>"><strong>Fiberlink Enterprise</strong></a></li>
                                <li><a href="<?php echo base_url().'fiberlink_premium' ?>"><strong>Fiberlink PremiumBiz</strong></a></li>
                            </ul>
                        <li style="margin-left: 10px;"><strong>Add-Ons</strong></li>
                            <ul class="" style="background-color:#FFF">
                                <li><a href="<?php echo base_url().'pickone' ?>"><strong>Pick One</strong></a></li>
                                <li><a href="<?php echo base_url().'ichoose_packages' ?>"><strong>IChoose Packages</strong></a></li>
                                <!--<li><a href="<?php echo base_url().'ichoose_streaming' ?>"><strong>IChoose Streaming</strong></a></li>
                            </ul>	
                       <!-- <li><a href="<?php echo base_url().'corporate' ?>"><span class="fa fa-line-chart"></span> Corporate</a></li>
                    </ul>
                </li> -->

                <!--revert it back to this -->
                <li id="data-xs">
              		<a href="<?php echo base_url().'products' ?>" style="outline:none;">Products</a>
              	</li>
                <!-- <li class="dropdown main-tab hidden-xs">
              		<a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;"> Products</a>
                    <ul class="dropdown-menu dropdown-full hidden-xs">
                        <div class="product-container row" style="font-size:95%">
                        	<div class="col-sm-1 col-md-2">
                            </div>
                            <div class="col-sm-10 col-md-9" style="padding:0px">
                            	<div class="row">
                                	<div class="col-sm-3 col-md-3" style="border-right:1px solid #DADADA;">
                                      	<p class="text-center"><strong><a href="" style="pointer-events: none; cursor: default; color: #000;">Cable TV</a></strong></p>
                                        <!--<div class="row">
                                            <div class="col-sm-3" style="padding:0 5px 0 3px"> --
                                                <p class="text-center"><a href="<?php echo base_url().'cabletv_basic' ?>"><strong>Basic 495</strong></a></p>
                                                <p class="text-center"><a href="<?php echo base_url().'cabletv_basic_plus' ?>"><strong>Basic Plus</strong></a></p>
						                        <p class="text-center"><a href="<?php echo base_url().'cabletv_basic_lite' ?>"><strong>Basic Lite</strong></a></p>
                                             <!--</div>
                                           <div class="col-sm-4" style="padding:0 5px 0 3px;display: none;">
                                            	<p><strong>Add ons</strong></p>
                                                <p><a href="<?php echo base_url().'cabletv/?pkg=pick-one' ?>">Pick One</a></p>
                                                <p><a href="<?php echo base_url().'cabletv/?pkg=i-choose-plans' ?>">I Choose Plans</a></p>
                                            </div>
                                            <div class="col-sm-5" style="padding:0 5px 0 3px;display: none;">
                                            	<p><a href="<?php echo base_url().'cabletv/?pkg=hindi-pack' ?>">Hindi Pack</a></p>
                                                <p><a href="<?php echo base_url().'cabletv/?pkg=fox-sports' ?>">Fox Sports Pack</a></p>
                                                <p><a href="<?php echo base_url().'cabletv/?pkg=nba-premium-tv' ?>">NBA Premium TV</a></p>
                                            </div>
                                        </div>--
                                    </div>
                                    <div class="col-sm-3 col-md-3" style="border-right:1px solid #DADADA;">
					<p class=""><strong><a href="" style="pointer-events: none; cursor: default; color: #000;">Internet</a></strong></p>
					<li><p><a href="" style="pointer-events: none; cursor: default; color: #000;"><strong>Supercharge</strong></span></a></p>
						<!-- <ul><p><a href="<?php echo base_url().'iblaze_home' ?>"><strong>I-Blaze@Home</strong></a></p></ul> --
                         <ul><p><a href="<?php echo base_url().'iblaze_home1' ?>"><strong>I-Blaze@Home</strong></a></p></ul>
                         <ul><p><a href="<?php echo base_url().'fiberlink_home1' ?>"><strong>Fiberlink@Home</strong></a></p></ul>
						<!-- <ul><p><a href="<?php echo base_url().'iblaze_enterprise' ?>"><strong>I-Blaze@Home</strong></a></p></ul> --
					</li>
					<li><p><a href="" style="pointer-events: none; cursor: default; color: #000;"><strong>Turbocharged</strong></span></a></p>
						<!-- <ul><p><a href="<?php echo base_url().'fiberlink_home' ?>"><strong>Fiberlink@Home</strong></a></p></ul> --
						<!-- <ul><p><a href="<?php echo base_url().'fiberlink_premium' ?>"><strong>Fiberlink PremiumBiz</strong></a></p></ul> --
                         <ul><p><a href="<?php echo base_url().'Turbocharged_Iblaze_home' ?>"><strong>I-Blaze@Home</strong></a></p></ul>
                         <ul><p><a href="<?php echo base_url().'Turbocharged_Fiberlink_home' ?>"><strong>Fiberlink@Home</strong></a></p></ul>
					</li>
					<p>&nbsp;</p>
                    </div>
                    <div class="col-sm-3 col-md-3" style="/*!border-right:1px solid #DADADA;!*/">
					    <p class=""><strong><a href="<?php echo base_url().'corporate1'?>" style="/*!pointer-events: none; cursor: default; color: #000;!*/">Corporate</a></strong></p>
					    <!-- <p class=""><strong><a href="<?php echo base_url().'corporate1'?>" style="/*!pointer-events: none; cursor: default; color: #000;!*/">Updates</a></strong></p> --
					    <!-- <p class=""><strong><a href="<?php echo base_url().'channel_survey'?>" style="/*!pointer-events: none; cursor: default; color: #000;!*/">We'd love to hear from you</a></strong></p> --
                    </div>
                                    <!-- <div class="col-sm-3 col-md-3">
                                        <p class=""><strong><a href="" style="pointer-events: none; cursor: default; color: #000;">Add-Ons</a></strong></p>
                                        <p class=""><a href="<?php echo base_url().'pickone' ?>"><strong>Pick One</strong></a></p>
                                        <!--<p class=""><a href="#"><strong>IChoose Plans</strong></a></p>
					                    <p class=""><a href="<?php echo base_url().'ichoose_packages' ?>"><strong>IChoose Packages</strong></a></p>
                                        <!--<p class=""><a href="<?php echo base_url().'ichoose_streaming' ?>"><strong>IChoose Streaming</strong></a></p>
                                    </div> --
                                </div>
                            </div>
                            <div class="col-sm-1 col-md-2">
                            </div>
                        </div>
                    </ul>
              	</li> -->

                <!--update menu -->
                <!-- <li id="product-xs" class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;" style="padding-right:5px"> Products <span class="caret"></span></a>
                    <ul class="dropdown-menu" id="mainMenu" style="background-color:#FFF">
                        <li><a href="javascript:void(0)" data-submenu="menu1">Residential</a></li>
                        <li><a href="<?php echo base_url().'corporate1'?>">Corporate</a></li>
                        <li><a href="<?php echo base_url().'channel_survey' ?>">We'd love to hear from you</a></li>

                    </ul>

                    submenu
                    <ul class="dropdown-menu dropdown-full" id="menu1" style="display:none; background-color:#FFF; height:260px;">
                      <li>
                        <div class="hidden-xs hidden-sm hidden-md test" style="display:flex; justify-content:center; height:75px; margin:15px 0 10px 0;  flex-wrap:wrap; padding:0 2vw; width:100%; gap:5vw">
                          <div class="col-lg-8" style="display:flex; justify-content:center; height:75px; margin:15px 0 10px 0;  flex-wrap:wrap; padding:0 2vw; width:100%; gap:5vw">
                                <div class="col-lg-2" style="min-width:350px;max-width:350px; padding-left:0px; padding-right:0px; text-align:center;">
                                    <a class="hvr-float-shadow" href="<?php echo base_url().'Cabletv' ?>">
                                    	<img class="service" data-service="tv" src="<?php echo base_url().'assets/img/icons/tv.png'; ?>" />
                                    </a>
                                    <p class="fontStyle" >CABLE TV</p>
                                </div>
                                <div class="col-lg-2" style="min-width:350px;max-width:350px; padding-left:0px; padding-right:0px; text-align:center;">
                                    <a class="hvr-float-shadow" href="<?php echo base_url().'internet' ?>">
                                    	<img class="service" data-service="internet" src="<?php echo base_url().'assets/img/icons/internet.png';?>" />
                                    </a>
                                    <p class="fontStyle" >INTERNET</p>
                                </div>
                          </div>
                            <div class="font-res">RESIDENTIAL</div>
                        </div>
                    </ul>
                </li> -->

                <li id="data-xs">
              		<a href="<?php echo base_url().'Apply_Now' ?>" style="outline:none;">Apply Now</a>
              	</li>
                <li id="data-xs">
              		<a href="<?php echo base_url().'promo' ?>" style="outline:none;">Promo</a>
              	</li>
                <!--<li id="updates-xs" class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;" style="padding-right:5px"> News <span class="caret"></span></a>
                    <ul class="dropdown-menu" style="background-color:#FFF">
                        <li><a href="<?php echo base_url().'advisory' ?>">Advisory</a></li>
                        -- <li><a href="javascript:;">Events</a></li> --
                        -- <li><a href="<?php echo base_url().'kiddos' ?>">Kiddos Club</a></li> --
                    </ul>
                </li>-->
                <li id="data-xs">
              		<a href="<?php echo base_url().'advisory' ?>" style="outline:none;">Advisory</a>
              	</li>
                <!-- <li id="support-xs" class="dropdown">
              		<a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;" style="padding-right:5px"> Support <span class="caret"></span></a>
                    <ul class="dropdown-menu" style="background-color:#FFF"> -->
                        <!-- <li><a href="javascript:;">FAQS</a></li> -->
                        <!-- <li><a href="<?php echo base_url().'faq' ?>">FAQS</a></li>
                        <li><a href="<?php echo base_url().'cabletv_basic_plus' ?>">Channel Guide</a></li>
                        <li><a href="<?php echo base_url().'troubleshoot' ?>">Basic Troubleshooting</a></li>
                        <li><a href="<?php echo base_url().'offices' ?>">Offices</a></li>
                        <li><a href="http://iblaze.speedtestcustom.com/" target="_blank">Test my Internet Speed</a></li>

                    </ul>
                </li> -->

                <!--this is for larger screen-->
                <li class="dropdown main-tab hidden-xs">
              		<a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;"> Support <span class="caret"></span></a>
                    <ul class="dropdown-menu dropdown-full hidden-xs">
                    	<!-- <div class="row support-container">
                        	<div class="col-sm-4 col-md-3"></div>
                            <div class="col-sm-4 col-md-4">
                            	<p><strong>FAQS</strong></p>
				                <li><a href="<?php echo base_url().'faq' ?>">FAQS</a></li>
                                <li><a href="<?php echo base_url().'cabletv_basic_plus' ?>">Channel Guide</a></li>
                                <li><a href="<?php echo base_url().'troubleshoot' ?>">Basic Troubleshooting</a></li>
                                <li><a href="<?php echo base_url().'offices' ?>">Offices</a></li>
                                <li><a href="http://iblaze.speedtestcustom.com/" target="_blank">Test my Internet Speed</a></li>
                            </div>
                            <div class="col-sm-4 col-md-5"></div>
                    	</div> -->



                            <div class="product-container row" style="font-size:95%">
                        	    <div class="col-sm-1 col-md-2"></div>
                                    <div class="col-sm-10 col-md-9" style="padding:0px">
                            	        <div class="row">
                                        	<div class="col-sm-3 col-md-3" style="border-right:1px solid #DADADA;">
                                                <!-- <li><a href="<?php echo base_url().'faq' ?>">FAQS</a></li> -->
                                                <li><a href="<?php echo base_url().'cabletv_basic_plus' ?>">Channel Guide</a></li>
                                                <li><a href="<?php echo base_url().'troubleshoot' ?>">Basic Troubleshooting</a></li>
                                                <!-- <li><a href="<?php echo base_url().'offices' ?>">Offices</a></li> -->
                                                <li><a href="http://iblaze.speedtestcustom.com/" target="_blank">Test my Internet Speed</a></li>
                                                <li><a href="<?php echo base_url().'contactus' ?>">Contact Us</a></li>
                                                <li><a href="<?php echo base_url().'kiddos' ?>">Kiddos Club</a></li>
                                            </div>
                                            <div class="col-sm-3 col-md-3" style="/*!border-right:1px solid #DADADA;*/">
					                            <p class=""><strong><a href="" style="pointer-events: none; cursor: default; color: #000;">FAQs</a></strong></p>
                                                    <!-- <p class="text-center"><strong><a href="" style="pointer-events: none; cursor: default; color: #000;">Cable TV</a></strong></p> -->
					                                <li><a href="<?php echo base_url().'faq' ?>">Subscriber</a></li>
                                                    <li><a href="<?php echo base_url().'faq_non_subscribers' ?>">Non-subscriber</a></li>
					                            <p>&nbsp;</p>
                                            </div>
                                        </div>
                                    </div>
                                <div class="col-sm-1 col-md-2"></div>
                            </div>







                    </ul>
              	</li>

                <!--this is for smaller screen-->
                <li id="support-xs" class="dropdown visible-xs">
              		<a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;"> Support</a>
                    <ul class="dropdown-menu" style="background-color:#FFF">
                        <li><a href="javascript:;">FAQS</a></li>
                                    <li><a href="<?php echo base_url().'faq' ?>">Subscriber</a></li>
                                    <li><a href="<?php echo base_url().'faq_non_subscribers' ?>">Non-subscriber</a></li>
                            <!-- <div class="col-sm-3 col-md-3" style="/*!border-right:1px solid #DADADA;*/">
					            <p class=""><strong><a href="" style="pointer-events: none; cursor: default; color: #000;">FAQs</a></strong></p>
					                <li><a href="<?php echo base_url().'faq' ?>">Subscriber</a></li>
                                    <li><a href="<?php echo base_url().'faq_non_subscribers' ?>">Non-subscriber</a></li>
					            <p>&nbsp;</p>
                            </div> -->

			            <li><a href="<?php echo base_url().'cabletv_basic_plus' ?>">Channel Guide</a></li>
                        <li><a href="<?php echo base_url().'troubleshoot' ?>">Basic Troubleshooting</a></li>
                        <li><a href="<?php echo base_url().'Paymentfacilities' ?>">Payment Facilities</a></li>
                        <!-- <li><a href="<?php echo base_url().'offices' ?>">Offices</a></li> -->
			            <li><a hr"http://iblaze.speedtestcustom.com/" target="_blank">Test my Internet Speed</a></li>
                        <li><a href="<?php echo base_url().'contactus' ?>">Contact Us</a></li>
                        <li><a href="<?php echo base_url().'kiddos' ?>">Kiddos Club</a></li>

                    </ul>
                </li>


                <li id="data-xs" class="hidden-xs hidden-sm hidden-md">
                    <a href="<?php echo base_url().'Paymentfacilities' ?>" style="outline:none;">Payment Facilities</a>
              	</li>
                <!-- <li id="support-xs" class="dropdown hidden-xs hidden-md hidden-lg">
              		<a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;"> More <span class="caret"></span></a>
                    <ul class="dropdown-menu" style="background-color:#FFF">
                        <li><a href="<?php echo base_url().'careers' ?>">Careers</a></li>
                        <li><a href="<?php echo base_url().'contactus' ?>">About Us</a></li>
                    </ul>
                </li> -->
                
                
                <li id="data-xs" class="/*!visible-xs hidden-sm hidden-md visible-lg8/ show-1252" onclick="test();">
              		<a href="<?php echo base_url().'careers' ?>" style="outline:none;">Careers</a>
              	</li>
                <li id="data-xs" class="/*!visible-xs hidden-sm hidden-md visible-lg*/ show-1252" onclick="test();">
              		<!-- <a href="<?php echo base_url().'contactus' ?>" style="outline:none;">About Us</a> -->
              		<a href="<?php echo base_url().'aboutus' ?>" style="outline:none;">About Us</a>

              	</li>
                


                <!-- <li id="data-xs" class="visible-xs hidden-sm visible-md visible-lg" onclick="test();">
              		<a href="<?php echo base_url().'channel_survey' ?>" style="outline:none;">Survey</a>
              	</li> -->
                <!-- <li id="data-xs" class="visible-xs hidden-sm visible-md visible-lg" onclick="test();">
              		<a href="<?php echo base_url().'payments' ?>" style="outline:none;">Online Payment</a>
              	</li> -->
                <!-- <li class="visible-xs visible-sm" style="padding-right:10px">
                        
                </li> -->

                <li id="support-xs" class="dropdown /*!hidden-xs hidden-md*/ hidden-lg visible-xs visible-sm visible-md hide-1252">
              		<a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;"> More <span class="caret"></span></a>
                    <ul class="dropdown-menu" style="background-color:#FFF">
                        <li class="visible-xs visible-sm visible-md"><a href="<?php echo base_url().'Paymentfacilities' ?>" style="outline:none;">Payment Facilities</a></li>
                        <li><a href="<?php echo base_url().'careers' ?>">Careers</a></li>
                        <!-- <li><a href="<?php echo base_url().'contactus' ?>">About Us</a></li> -->
                        <li><a href="<?php echo base_url().'aboutus' ?>" style="outline:none;">About Us</a><li>
                        
                        <!-- <li><a href="<?php echo base_url().'payments' ?>" style="outline:none;">Online Payment</a></li> -->
                    </ul>
                </li>
                
                <!-- <li class="visible-xs hidden-sm text-center">
                    <div class="navbar-social-sm">
                        <a href="https://www.facebook.com/cablelinktv" target="_blank">
                            <img src="<?php echo base_url().'assets/img/icons/facebook_2024.png'?>" >
                        </a>
                        <a href="https://www.instagram.com/cablelinktv/" target="_blank">
                            <img src="<?php echo base_url().'assets/img/icons/instagram_2024.png'?>" >
                        </a>
                        <a href="https://x.com/CablelinkTV" target="_blank">
                            <img src="<?php echo base_url().'assets/img/icons/twitter_2024.png'?>">
                        </a>
                        <a href="https://www.tiktok.com/@cablelinkofficial" target="_blank">
                            <img src="<?php echo base_url().'assets/img/icons/tiktok_2024.png'?>">
                        </a>
                        <a href="https://www.youtube.com/@CablelinkOfficial" target="_blank">
                            <img src="<?php echo base_url().'assets/img/icons/youtube_2024.png'?>">
                        </a>
                    </div>
                </li> -->
 		        <!--<li id="data-xs" class="visible-xs">
                    <a href="<?php echo base_url().'survey' ?>">Survey</a>
                </li>-->
                     </ul>
                     <ul class="nav navbar-nav navbar-right px-4 pr-4">
                        <li id="data-xs" class="visible-xs hidden-sm hidden-md visible-lg">
                            <a href="<?php echo base_url()?>unavailable" style="outline:none"><span class="icon-user"></span> My Link</a>
                        </li>
                        <!-- <li class="search hidden-xs hidden-sm hidden-md" style="margin-bottom:0px">
                            <?php echo form_open(base_url().'unavailable',array('role'=>'location','class'=>'search-form'));?>
                                <div class="left-inner-addon">
                                    <span class="search-container"><span class="icon-search"></span> Search</span>
                                <?php 
                                    $search_prop=array('type'=>'search','name'=>'search','class'=>'form-control input-sm search-input searcher');
                                    echo form_input($search_prop);
                                ?>
                                </div>
                            <?php echo form_close()?>
                        </li> -->
                        <li class="visible-sm visible-md visible-lg" style="margin-bottom:0px">
                            <a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;" style="/*!padding-top:5px; padding-bottom: 5px*/">&nbsp;<span class="icon-search"></span>&nbsp;</a>
                            <ul class="dropdown-menu dropdown-full">
                                <li style="padding:5px 0 10px 0">
                                    <a hidden="javascript:;">
                                        <input id="searchBarmd" type="search" class="form-control search-mid" />
                                        <div id="suggestionsmd" class="suggestions-container"></div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>    
		</div>
	</div>
</nav>
<script>
function test(appname){
var base_url = window.location.origin;
let checkCookie = document.cookie.indexOf("CookieBy=Cablelink"); 
checkCookie != -1 ? window.location.href = base_url + '/'+appname : alert("Please accept the terms and condition before proceeding.");

}

// setTimeout(function() {
//    $("#myModal").modal('hide');
//    plainModal('<?php echo base_url().'index/show_popup_survey';?>');
// }, 10000);




document.addEventListener('DOMContentLoaded', function() {
  const mainMenu = document.getElementById('mainMenu');
  const submenus = document.querySelectorAll('.submenu');
  let currentMenu = mainMenu;

  // When clicking a menu item that opens a submenu
  document.querySelectorAll('[data-submenu]').forEach(link => {
    link.addEventListener('click', function() {
      const targetMenu = document.getElementById(this.dataset.submenu);

    //   currentMenu.style.display = 'none';
      targetMenu.style.display = 'block';
    //   currentMenu.classList.remove('open');
    //   targetMenu.classList.add('open');

      currentMenu = targetMenu;
    });
  });

  // When clicking "Back"
  document.querySelectorAll('.go-back').forEach(back => {
    back.addEventListener('click', function() {
      currentMenu.style.display = 'none';
    //   mainMenu.style.display = 'block';
    //   mainMenu.classList.add('open');

      const dropdown = document.querySelector('#product-xs');
      dropdown.classList.toggle('open');

      console.log(dropdown);
      currentMenu = mainMenu;
    });
  });
});


// $(document).ready(function() {
//   // when a submenu link is clicked
//   $('[data-submenu]').on('click', function() {
//     var submenuId = $(this).data('submenu');
//     $('#mainMenu').hide();
//     $('#' + submenuId).show();
//   });


//   $('.go-back').on('click', function() {
//     $(this).closest('.dropdown-menu').hide();
//     $('#mainMenu').show();
//   });
// });



//search 
document.addEventListener('DOMContentLoaded', function() {

    const searchData = [
        {name: 'Home',                                              url: '/'},
        {name: 'promo',                                             url: '/promo'},
        {name: 'news | promo',                                      url: '/promo'},
        {name: 'updates | promo',                                   url: '/promo'},
        {name: 'advisory',                                          url: '/advisory'},
        {name: 'news | advisory',                                   url: '/advisory'},
        {name: 'updates | advisory',                                url: '/advisory'},
        {name: 'frequently asked questions | subscribers',          url: '/faq'},
        {name: 'frequently asked questions | non-subscribers',      url: '/faq_non_subscribers'},
        {name: 'Payments',                                          url: '/Paymentfacilities'},
        {name: 'careers',                                           url: '/careers'},
        {name: 'About us',                                          url: '/aboutus'},
        {name: 'offices',                                           url: '/offices'},
        {name: 'branch',                                            url: '/offices'},
        {name: 'survey',                                            url: '/channel_survey'},
        {name: 'products',                                          url: '/products'},
        {name: 'Troubleshoot',                                      url: '/troubleshoot'},
        {name: 'channels',                                          url: '/cabletv_basic'},
        {name: 'corporate',                                         url: '/corporate1'},
        {name: 'careers',                                           url: '/careers'},
        {name: 'contact us',                                        url: '/contactus'},
    ];

    // Initialize search for large screen
    const searchBarLg = document.getElementById('searchBar');
    const suggestionsLg = document.getElementById('suggestions');
    if(searchBarLg && suggestionsLg) initSearch(searchBarLg, suggestionsLg);

    // Initialize search for small screen
    const searchBarSm = document.getElementById('searchBarmd');
    const suggestionsSm = document.getElementById('suggestionsmd');
    if(searchBarSm && suggestionsSm) initSearch(searchBarSm, suggestionsSm);

    // Reusable search function
    function initSearch(searchBar, suggestions) {

        searchBar.addEventListener('input', function() {
            const query = this.value.trim().toLowerCase();
            suggestions.innerHTML = '';

            if(query === '') {
                suggestions.style.display = 'none';
                return;
            }

            const filtered = searchData.filter(item => item.name.toLowerCase().includes(query));

            if(filtered.length === 0) {
                // Show "No results" if nothing matches
                const div = document.createElement('div');
                div.textContent = 'No results found';
                div.classList.add('no-result');
                div.style.padding = '8px';
                div.style.color = '#999';
                div.style.cursor = 'default';
                suggestions.appendChild(div);
                suggestions.style.display = 'block';
                return;
            }

            filtered.forEach(item => {
                const div = document.createElement('div');
                div.textContent = item.name;
                div.style.padding = '8px 8px 8px 50px';
                div.style.cursor = 'pointer';
                div.addEventListener('click', () => {
                    window.location.href = item.url;
                });
                div.addEventListener('mouseenter', () => div.style.background = '#f0f0f0');
                div.addEventListener('mouseleave', () => div.style.background = '#fff');
                suggestions.appendChild(div);
            });

            suggestions.style.display = filtered.length ? 'block' : 'none';
        });

        // Hide suggestions if clicking outside
        document.addEventListener('click', function(e) {
            if(!searchBar.contains(e.target) && !suggestions.contains(e.target)) {
                suggestions.style.display = 'none';
            }
        });
    }
});
</script>



<!-- Hidden submenus -->
<!-- <ul class="menu submenu" id="menu1"> -->
  <!-- <div class="col-sm-4 col-md-3 menu submenu" id="menu1"></div>
  <p><a href="javascript:void(0)" class="back">◂ Back</a></p>
  <p><a href="#">ggg</a></p>
  <p><a href="#">ssss</a></p>
  </div> -->
<!-- </ul> -->

<!-- <ul class="menu submenu" id="menu2">
  <li><a href="javascript:void(0)" class="back">◂ Back</a></li>
  <li><a href="#">aaaa</a></li>
  <li><a href="#">bbbb</a></li>
</ul> -->