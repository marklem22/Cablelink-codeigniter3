<div class="navbar navbar-default navbar-fixed-top">
	<div class="container-fluid">
		<div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <span class="visible-xs">
            <a class="dropdown-toggle search-sm" data-toggle="dropdown" href="javascript:;"><span class="icon-search"></span></a>
            	<ul class="dropdown-menu dropdown-full">
                    <li style="padding:5px 0 10px 0">
                        <a hidden="javascript:;">
                            <input type="search" class="form-control" />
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
           	<!-- <a class="mylink-sm" href="<?php echo base_url().'mylink'; ?>"><span class="icon-user"></span></a> -->
		<a class="mylink-sm" href="<?php echo base_url().'unavailable'; ?>"><span class="icon-user"></span></a>
            <?php endif;?>
            </span>
            <a href="<?php echo base_url()?>" class="navbar-brand" style="outline:none">
                <span><img src="<?php echo base_url().'assets/img/cablelink_Logo.png'?>" class="navbar-emblem" /></span>
                <span class="navbar-title">CABLELINK</span>
            </a>
            
		</div>
		<div class="navbar-collapse collapse" id="myNavbar">
        	<!--Menu -->
			<ul class="nav navbar-nav">
            	<li id="product-xs" class="dropdown visible-xs">
                	<a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;"> Products</a>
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
				<!--<li><a href="<?php echo base_url().'ichoose_streaming' ?>"><strong>IChoose Streaming</strong></a></li>-->
			</ul>	
                       <!-- <li><a href="<?php echo base_url().'corporate' ?>"><span class="fa fa-line-chart"></span> Corporate</a></li>-->
                    </ul>
                </li>
		<li id="data-xs"  class="visible-xs">
              		<a href="<?php echo base_url().'Apply_Now' ?>" style="outline:none;">Apply Now</a>
              	</li>
                <li id="updates-xs" class="dropdown visible-xs">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;"> Updates</a>
                    <ul class="dropdown-menu" style="background-color:#FFF">
                        <li><a href="<?php echo base_url().'advisory' ?>">Advisory</a></li>
                        <li><a href="<?php echo base_url().'promo' ?>">Promos</a></li>
                        <li><a href="javascript:;">Events</a></li>
                        <li><a href="<?php echo base_url().'kiddos' ?>">Kiddos Club</a></li>
                    </ul>
                </li>
                <li id="support-xs" class="dropdown visible-xs">
              		<a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;"> Support</a>
                    <ul class="dropdown-menu" style="background-color:#FFF">
                        <li><a href="javascript:;">FAQS</a></li>
			<li><a href="<?php echo base_url().'cabletv_basic_plus' ?>">Channel Guide</a></li>
                        <li><a href="<?php echo base_url().'troubleshoot' ?>">Basic Troubleshooting</a></li>
                        <li><a href="<?php echo base_url().'Paymentfacilities' ?>">Payment Facilities</a></li>
                        <li><a href="<?php echo base_url().'offices' ?>">Offices</a></li>
			<li><a href="http://iblaze.speedtestcustom.com/" target="_blank">Test my Internet Speed</a></li>

                    </ul>
                </li>
                <li id="data-xs" class="visible-xs" onclick="test();">
              		<a href="<?php echo base_url().'contactus' ?>">Contact Us</a>
              	</li>
                <li id="data-xs" class="visible-xs" onclick="test();">
              		<a href="<?php echo base_url().'careers' ?>">Careers</a>
              	</li>
 		<!--<li id="data-xs" class="visible-xs">
                    <a href="<?php echo base_url().'survey' ?>">Survey</a>
                </li>-->	
		<li id="data-xs" class="visible-xs">
                    <a href="<?php echo base_url().'channel_survey' ?>">Survey</a>		
                </li>
                <li id="data-xs" class="visible-xs">
                    <a href="<?php echo base_url().'payments' ?>">Online Payment</a>		
                </li>
                    <li class="dropdown main-tab hidden-xs">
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
                                            <div class="col-sm-3" style="padding:0 5px 0 3px"> -->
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
                                        </div>-->
                                    </div>
                                    <div class="col-sm-3 col-md-3" style="border-right:1px solid #DADADA;">
					<p class=""><strong><a href="" style="pointer-events: none; cursor: default; color: #000;">Internet</a></strong></p>
					<li><p><a href="" style="pointer-events: none; cursor: default; color: #000;"><strong>I-Blaze</strong></span></a></p>
						<ul><p><a href="<?php echo base_url().'iblaze_home' ?>"><strong>I-Blaze@Home</strong></a></p></ul>
						<ul><p><a href="<?php echo base_url().'iblaze_enterprise' ?>"><strong>I-Blaze Enterprise</strong></a></p></ul>
					</li>
					<li><p><a href="" style="pointer-events: none; cursor: default; color: #000;"><strong>Fiberlink</strong></span></a></p>
						<ul><p><a href="<?php echo base_url().'fiberlink_home' ?>"><strong>Fiberlink@Home</strong></a></p></ul>
						<ul><p><a href="<?php echo base_url().'fiberlink_enterprise' ?>"><strong>Fiberlink Enterprise</strong></a></p></ul>
						<ul><p><a href="<?php echo base_url().'fiberlink_premium' ?>"><strong>Fiberlink PremiumBiz</strong></a></p></ul>
					</li>
					<p>&nbsp;</p>
                                    </div>
                                    <div class="col-sm-3 col-md-3">
                                        <p class=""><strong><a href="" style="pointer-events: none; cursor: default; color: #000;">Add-Ons</a></strong></p>
                                        <p class=""><a href="<?php echo base_url().'pickone' ?>"><strong>Pick One</strong></a></p>
                                        <!--<p class=""><a href="#"><strong>IChoose Plans</strong></a></p>-->
					<p class=""><a href="<?php echo base_url().'ichoose_packages' ?>"><strong>IChoose Packages</strong></a></p>
                                        <!--<p class=""><a href="<?php echo base_url().'ichoose_streaming' ?>"><strong>IChoose Streaming</strong></a></p>-->
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-1 col-md-2">
                            </div>
                        </div>
                    </ul>
              	</li>
		<li id="data-xs"  class="hidden-xs">
              		<a href="<?php echo base_url().'Apply_Now' ?>" style="outline:none;">Apply Now</a>
              	</li>
                <li class="dropdown main-tab hidden-xs ">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;"> Updates</a>
                    <ul class="dropdown-menu dropdown-full hidden-xs">
                    	<div class="row events-container">
                        	<div class="col-sm-4 col-md-3">
                            </div>
                            <div class="col-sm-4 col-md-4">
                            	<p><a href="<?php echo base_url().'advisory' ?>"><strong>Advisory</strong></a></p>
                                <p><a href="<?php echo base_url().'promo' ?>"><strong>Promos</strong></a></p>
                                <p><strong>Events</strong></p>
                                <p onclick="test('kiddos');" style="cursor: pointer;"><a><strong>Kiddos Club</strong></a></p>
                            </div>
                            <div class="col-sm-4 col-md-5">
                            </div>
                        </div>
                    </ul>
              	</li>
          	  	<li class="dropdown main-tab hidden-xs">
              		<a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;"> Support</a>
                    <ul class="dropdown-menu dropdown-full hidden-xs">
                    	<div class="row support-container">
                        	<div class="col-sm-4 col-md-3">
                            </div>
                            <div class="col-sm-4 col-md-4">
                            	<p><strong>FAQS</strong></p>
				<p><a href="<?php echo base_url().'cabletv_basic_plus' ?>"><strong>Channel Guide</strong></a></p>
                                <p><a href="<?php echo base_url().'troubleshoot' ?>"><strong>Basic Troubleshooting</strong></a></p>
                                <p><a href="<?php echo base_url().'Paymentfacilities' ?>"><strong>Payment Facilities</strong></a></p>
                                <p><a href="<?php echo base_url().'offices' ?>"><strong>Offices</strong></a></p>
				<p><a href="http://iblaze.speedtestcustom.com/" target="_blank"><strong>Test my Internet Speed</strong></a></p>

                            </div>
                            <div class="col-sm-4 col-md-5">
                            </div>
                    	</div>
                    </ul>
              	</li>
                <li id="data" class="hidden-xs" onclick="test('contactus');">
			<a  class="" style="outline:none;cursor: pointer;">Contact us</a>			
              	</li>
                <li id="data" class="hidden-xs" onclick="test('careers');">
              		<a class="" style="outline:none;cursor: pointer;">Careers</a>
              	</li>
		<!--<li id="data" class="hidden-xs">
                    <a href="<?php echo base_url().'survey' ?>" class="" style="outline:none">Survey</a>
                </li> -->
                <li id="data" class="hidden-xs">
                    <a href="<?php echo base_url().'channel_survey' ?>" class="" style="outline:none">Survey</a>
                </li>
                <li id="data" class="hidden-xs">
                    <a href="<?php echo base_url().'payments' ?>" class="" style="outline:none">Online Payment</a>
                </li>
         	 </ul>
          	<!-- Settings | login -->
            <ul class="nav navbar-nav navbar-right">
			<?php if($this->session->userdata('user_id')): ?>
                <li class="mylink-nav main-tab hidden-xs dropdown">
                    <!--<a class="dropdown-toggle" data-toggle="dropdown" href="#"><span class="icon-user"></span> My Link</a>-->
		    <a class="dropdown-toggle" data-toggle="dropdown" href="<?php echo base_url().'unavailable' ?>"><span class="icon-user"></span> My Link</a>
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
                <li class="mylink-nav hidden-xs">
                	<!--<a href="<?php echo base_url()?>mylink" style="outline:none"><span class="icon-user"></span> My Link</a>-->
			    <a href="<?php echo base_url().'unavailable' ?>" style="outline:none"><span class="icon-user"></span> My Link</a>

                </li>
            <?php endif;?>
                <li class="search hidden-xs hidden-sm hidden-md">
                    <?php echo form_open(base_url().'unavailable',array('role'=>'location','class'=>'search-form'));?>
                          <div class="left-inner-addon">
                              <span class="search-container"><span class="icon-search"></span> Search</span>
                          <?php 
                              $search_prop=array('type'=>'search','name'=>'search','class'=>'form-control input-sm search-input');
                              echo form_input($search_prop);
                          ?>
                          </div>
                    <?php echo form_close()?>
                </li>
                <li class="visible-sm visible-md">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="javascript:;">&nbsp;<span class="icon-search"></span>&nbsp;</a>
                    <ul class="dropdown-menu dropdown-full">
                        <li style="padding:5px 0 10px 0">
                            <a hidden="javascript:;">
                                <input type="search" class="form-control search-mid" />
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
		</div>
	</div>
</div>
<script>
function test(appname){
var base_url = window.location.origin;
let checkCookie = document.cookie.indexOf("CookieBy=Cablelink"); 
checkCookie != -1 ? window.location.href = base_url + '/'+appname : alert("Please accept the terms and condition before proceeding.");

}
</script>

