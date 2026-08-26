<!DOCTYPE HTML>
<html><head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Your Link to World-class Entertainment">
<meta name="keywords" content="cablelink,mylink,iblaze,basic495,basic-plus,cabletv">
<title>Cablelink</title>
<!-- cablelink tab icon -->
<link rel="shortcut icon" href="<?php echo base_url("assets/img/cablelink_icon.ico"); ?>">
<!-- bootstrap css -->
<link rel="stylesheet" href="<?php echo base_url("assets/css/bootstrap.css"); ?>"/>
<!-- font awesome css -->
<link rel="stylesheet" href="<?php echo base_url("assets/font-awesome/css/font-awesome.css"); ?>"/>
<!-- font awesome css -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
<!-- font hover-master css -->
<link rel="stylesheet" href="<?php echo base_url("assets/hover-master/css/hover.css"); ?>"/>
<!-- customized css -->
<link rel="stylesheet" href="<?php echo base_url("assets/css/style.css"); ?>"/>
<?php foreach($css as $csslink): ?>
<!-- <?php echo $csslink?> css -->
<link rel="stylesheet" href="<?php echo base_url("assets/css/".$csslink.".css"); ?>"/>
<?php endforeach ?>
</head>

<body>
<div id="container">
    <div id="header"><center>
<img src="<?php echo base_url().'assets/img/cablelink_Logo.png'?>" class="navbar-emblem" style="width: 100px; height: 100px" /></center>
            </div>
        
    <div id="body"><center><h1>Website is under maintenance.<br/> Sorry for the inconvenience.</h1></center></div>
    
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
   <![endif]-->
<!-- jquery js -->
<script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery/jquery-1.11.1.min.js"></script>
<!-- bootstrap js -->
<script type="text/javascript" src="<?php echo base_url()?>assets/js/bootstrap.js"></script>
<!-- customized js function  -->
<script type="text/javascript" src="<?php echo base_url()?>assets/js/js.js"></script>
<!--own js  -->
<?php $this->load->view($javascript); ?>
</body>
</html>