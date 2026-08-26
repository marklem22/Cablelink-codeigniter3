<?php
if(!$this->input->cookie('user', TRUE)){
	redirect(base_url('cindex')); //redirect to login page.
}
?>
<html>
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Your Link to World-class Entertainment">
<!--meta name="keywords" content="cablelink,mylink,iblaze,basic495,basic-plus,cabletv"-->
		<link rel="icon" type="image/ico" href="<?php echo base_url('cassets/img/logo/tools.ico'); ?>"> 
		<title>Cablelink web admin</title>
  		<!--link rel="stylesheet" type="text/css" href="<?php //echo base_url().'cassets/bootstrapaddon/bootstrap.min.css'; ?>"-->
  		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  		<script src="<?php echo base_url().'cassets/jquery/jquery.js'; ?>"></script>
  		<script src="<?php echo base_url().'cassets/jquery/jquery.min.js'; ?>"></script>
  		<script src="<?php echo base_url().'cassets/CKEditor/ckeditor.js'; ?>"></script>
		<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>


		<!--file type addon-->
		<link rel="stylesheet" type="text/css" href="<?php echo base_url().'cassets/css/ceruleanbootstrap.css'; ?>">
		<link rel="stylesheet" href="<?php echo base_url("cassets/css/header.css"); ?>"/>
		<link rel="stylesheet" href="<?php echo base_url("cassets/css/mediaquery.css"); ?>"/>
		<link rel="stylesheet" href="<?php echo base_url("cassets/css/survey_report.css"); ?>"/>
		<!--file type addon-->
	</head>
	<!--div class="col-md-12" style="background-color:#1a1aff; text-align: center;height: 50; vertical-align: middle;">Cablelink.com.ph WEB Admin</div-->
	<body>
	<nav class="navbar navbar-expand-lg navbar-dark bg-primary" style="padding: 0; margin: 0">
		
			<div class="navbar-header icon-bar" style="top:100%;">
				<a class="navbar-brand" href="<?php echo base_url(); ?>"><img style="height: 200%;" src="<?php echo base_url('cassets/img/logo/logo.png'); ?>"></a>
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarColor01" aria-controls="navbarColor01" aria-expanded="false" aria-label="Toggle navigation">
   					  <span class="navbar-toggler-icon"></span>
   				</button>
			</div>
			<div class="collapse navbar-collapse" id="navbarColor01" style="border-radius: 0;">
				<ul class="navbar-nav mr-auto">
					<!--li><a href="<?php //echo base_url(); ?>">Home</a></li-->
					<li class="nav-item"><a class="nav-link" href="<?php echo base_url('ccarousel/index'); ?>">Carousel</a></li>
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Latest Promo</a>
					    <div class="dropdown-menu">
					      <a class="dropdown-item" href="<?php echo base_url('clatest_promo/index'); ?>">Promo</a>
					      <a class="dropdown-item" href="<?php echo base_url('cpromo_mechanics/index'); ?>">Mechanics</a>
					      <!--a class="dropdown-item" href="#">Something else here</a>
					      <div class="dropdown-divider"></div>
					      <a class="dropdown-item" href="#">Separated link</a-->
					    </div>
					</li>
					<li class="nav-item"><a class="nav-link" href="<?php echo base_url('ctvc/index'); ?>">TVC</a></li>
					<!-- <li class="nav-item"><a class="nav-link" href="<?php echo base_url('chighlight/index'); ?>">Program Highlights</a></li> -->
					<!-- <li class="nav-item"><a class="nav-link" href="<?php echo base_url('#'); ?>">Careers</a></li> -->
					<!-- <li class="nav-item"><a class="nav-link" href="<?php echo base_url('cemail_upload/index'); ?>">Upload Email Image</a></li> -->
					<!-- <li class="nav-item"><a class="nav-link" href="<?php echo base_url('cchannelguide_upload/index'); ?>">Channel Guide</a></li> -->
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Channel Settings</a>
					    <div class="dropdown-menu">
					      <a class="dropdown-item" href="<?php echo base_url('cchannel_category/index'); ?>">Channel Categories</a>
					      <a class="dropdown-item" href="<?php echo base_url('cchannel/index'); ?>">Channels</a>
						  <a class="dropdown-item" href="<?php echo base_url('ccabletv/index'); ?>">Flyers</a>
					      <!--a class="dropdown-item" href="#">Something else here</a>
					      <div class="dropdown-divider"></div>
					      <a class="dropdown-item" href="#">Separated link</a-->
					    </div>
					</li>
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Latest Advisory</a>
					    <div class="dropdown-menu">
					      <a class="dropdown-item" href="<?php echo base_url('cadvisory/index'); ?>">Advisory</a>
					      <a class="dropdown-item" href="<?php echo base_url('cadvisory_details/index'); ?>">Details</a>
					      <!--a class="dropdown-item" href="#">Something else here</a>
					      <div class="dropdown-divider"></div>
					      <a class="dropdown-item" href="#">Separated link</a-->
					    </div>
					</li>

					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Survey Reports</a>
					    <div class="dropdown-menu">
					      <a class="dropdown-item" href="<?php echo base_url('csurvey_report/index'); ?>">Old Survey Report</a>
					      <a class="dropdown-item" href="<?php echo base_url('csurvey_report_new/index'); ?>">New Survey Report</a>
					      <!--a class="dropdown-item" href="#">Something else here</a>
					      <div class="dropdown-divider"></div>
					      <a class="dropdown-item" href="#">Separated link</a-->
					    </div>
					</li>

					<!--<li class="nav-item"><a class="nav-link" href="<?php echo base_url('csurvey_report/index'); ?>">Survey Report</a></li>-->
				</ul>
			</div>
	</nav>
<div class="container-fluid" style="margin: 0;" >
<div>