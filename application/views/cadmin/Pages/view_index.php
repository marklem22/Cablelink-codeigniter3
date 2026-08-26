<html> 
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Your Link to World-class Entertainment">
<!--meta name="keywords" content="cablelink,mylink,iblaze,basic495,basic-plus,cabletv"-->
		<link rel="icon" type="image/ico" href="<?php echo base_url('cassets/img/logo/tools.ico'); ?>"> 
		<title>Cablelink web admin</title>
  		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  		 
 		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
  		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

  		<link rel="stylesheet" href="https://bootswatch.com/cerulean/bootstrap.min.css">
		<!---->
		<link rel="stylesheet" type="text/css" href="<?php echo base_url().'cassets/css/login.css'; ?>">
		<link rel="stylesheet" type="text/css" href="<?php echo base_url().'cassets/css/header.css'; ?>">
		<!--file type addon-->
		<script src="<?php echo base_url().'assets/bootstrap addon/bootstrap-filestyle/src/bootstrap-filestyle.min.js'; ?>"></script>
		<!--file type addon-->		
	</head>
	<!--div class="col-md-12" style="background-color:#1a1aff; text-align: center;height: 50; vertical-align: middle;">Cablelink.com.ph WEB Admin</div-->
	<body>
	<nav class="navbar navbar-inverse navbar-static-top" style="padding: 0; margin: 0">
		
			<div class="navbar-header icon-bar" style="top:100%;">
				<a class="navbar-brand" href="<?php echo base_url(); ?>"><img style="height: 350%;" src="<?php echo base_url('cassets/img/logo/logo.png'); ?>"></a>
			</div>
			<div id="navbar" style="border-radius: 0;">
				<!--ul class="nav navbar-nav">
					<li><a href="<?php echo base_url('carousel/index'); ?>">Carousel</a></li>
					<li><a href="<?php echo base_url(); ?>about">Latest Promo</a></li>
					<li><a href="<?php echo base_url(); ?>about">Program Highlights</a></li>
					<li><a href="<?php echo base_url(); ?>about">Careers</a></li>
				</ul-->
			</div>
		
	</nav>
<div class="container-fluid" style="margin: 0;" >
<div>
<!--*************************************************************************************************************************************************-->
<div class="container" style="margin: auto; height: 90%;">
	<form role="form" method="POST" id="login-form" data-form="login">
		<div class="centerlog">
				<div class="row eq-row" style="margin: 0 auto;">
					<div class="col-lg-3 vertical-al captiontextarea"><strong>Username:	</strong></div>
					<div class="col-lg-9 vertical-al captiontextarea"><input type="text" name="usernames" id="usernames" data-toggle="popover" class="form-control" placeholder="Username" style="max-width: 100%"></div>
				</div>
				<div class="row eq-row" style="margin: 0 auto; margin-bottom: 10px;">
					<div class="col-lg-3 vertical-al captiontextarea"><strong>Password: </strong></div>
					<div class="col-lg-9 vertical-al captiontextarea"><input type="password" name="passwords" id="passwords" data-toggle="popover" class="form-control" placeholder="Password" style="max-width: 100%"></div>
				</div>
				<div class="row eq-row" style="margin: 0 auto;">
					<div class="col-lg-5 vertical-al captiontextarea"></div>
					<div class="col-lg-7 vertical-al captiontextarea"><button type="submit" class="btn btn-warning btnsize-sud" id="btn_login" name="btn_login" style="width: 100%">Log-in</button></div>
				</div>
		</div>	
	</form>
</div>