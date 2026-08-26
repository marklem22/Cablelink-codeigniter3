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
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,600;0,700;0,800;0,900;1,200&display=swap" rel="stylesheet">
<?php endforeach ?>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-2P7L6NK3TX">
</script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-2P7L6NK3TX');
</script>
</head>
<body>
<!-- Messenger Chat Plugin Code -->
    <div id="fb-root"></div>

    <!-- Your Chat Plugin code -->
    <div id="fb-customer-chat" class="fb-customerchat">
    </div>

    <script>
      var chatbox = document.getElementById('fb-customer-chat');
      chatbox.setAttribute("page_id", "138412572893535");
      chatbox.setAttribute("attribution", "biz_inbox");

      window.fbAsyncInit = function() {
        FB.init({
          xfbml            : true,
          version          : 'v12.0'
        });
      };

      (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));
    </script>

<div id="container">
    <div id="header">
        <?php
            $data['user_info']=$this->User->get_user_data($this->session->userdata('user_id'));
            $this->load->view('includes/navigation_menu',$data);
        ?>
    </div>

    
    <div id="body"><?php $this->load->view($content); ?>
	<div class="col-md-12" style="padding:0px">
    		<?php $this->load->view('includes/consent'); ?>
        </div>
    </div>

    <div id="footer"><?php $this->load->view('includes/navigation_footer'); ?></div>
</div>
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
<script>
/* testing */
	const cookieBox = document.querySelector(".wrapper"),
    	acceptBtn = cookieBox.querySelector("button");
    	acceptBtn.onclick = ()=>{
            	document.cookie = "CookieBy=Cablelink; max-age="+60*60*24*30;
      		if(document.cookie){         	
			cookieBox.classList.add("hide"); 
		}else{   
      			alert("Cookie can't be set! Please unblock this site from the cookie setting of your browser.");
      		}
    	}
    	let checkCookie = document.cookie.indexOf("CookieBy=Cablelink"); 
    	checkCookie != -1 ? cookieBox.classList.add("hide") : cookieBox.classList.remove("hide");
/* testing */
</script>
</body>
</html>