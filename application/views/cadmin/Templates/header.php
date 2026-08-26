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
					<?php if($this->input->cookie('user')=='Admin'):?>
					<!--<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Access Manager</a>
					    <div class="dropdown-menu">
						  <a class="dropdown-item" href="<?php echo base_url('ccm_users/index'); ?>">Users</a>
					      <a class="dropdown-item" href="<?php echo base_url('caudit_trail/index'); ?>">Audit Trail</a>
					    </div>
					</li>-->
					<!-- <li class="nav-item"><a class="nav-link" href="<?php echo base_url('cfaq/index'); ?>">FAQ</a></li> -->
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">FAQ</a>
					    <div class="dropdown-menu">
					      <a class="dropdown-item" href="<?php echo base_url('cfaq/index'); ?>">FAQ Categories</a>
					      <a class="dropdown-item" href="<?php echo base_url('cfaq_content/index'); ?>">FAQ content</a>
					      <!--a class="dropdown-item" href="#">Something else here</a>
					      <div class="dropdown-divider"></div>
					      <a class="dropdown-item" href="#">Separated link</a-->
					    </div>
					</li>
					<li class="nav-item"><a class="nav-link" href="<?php echo base_url('ctroubleshoot/index'); ?>">Troubleshoot</a></li>

					<li class="nav-item"><a class="nav-link" href="<?php echo base_url('csurvey_report/index'); ?>">Survey Report</a></li>
					<?php endif;?>
				</ul>
				<!-- <ul class="navbar-nav navbar-right" style="padding-right:15px;">
					<li class="nav-item"><a class="nav-link" href="<?php echo base_url('cindex/logout'); ?>">Logout</a></li>
				</ul> -->
				<!--<ul class="navbar-nav navbar-right" style="padding-right:15px;">
				<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Settings</a>
					    <div class="dropdown-menu">
						  -- <a class="dropdown-item" href="<?php echo base_url('cchange_pass/index'); ?>">Change Password</a> --
						  <a class="dropdown-item" href="#" data-toggle="modal" data-target="#myModal" >Change Password</a>
						  <a class="dropdown-item" href="<?php echo base_url('cindex/logout'); ?>">Logout</a>
					    </div>
				</li>
				</ul>-->
			</div>
	</nav>
<div class="container-fluid" style="margin: 0;" >
<div>



<!--MODAL-->
<form role="form" method="post" enctype="multipart/form-data" id="settings-form">
<!-- Button to trigger modal -->
<!-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">
  Open Modal
</button> -->
<!-- Modal Structure -->
<div id="myModal" class="modal fade" data-backdrop="static" role="dialog" style="background: rgba(0, 0, 0, 0.5);">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <!-- Modal content -->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">CHANGE PASSWORD</h4>
		<button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
	  	<div class="row eq-row">
	  		<div class="col-lg-8 vertical-al ">Current Password:</div>
		</div>
		<div class="row eq-row">
			<div class="col-lg-12 vertical-al" style="width:100%;"><input type="password" name="curPassword" id="curPassword" data-toggle="popover" style="width:280px;" autocomplete="off"></div>
		</div>
	  	<div class="row eq-row">
	  		<div class="col-lg-8 vertical-al ">New Password:</div>
		</div>
		<div class="row eq-row">
			<div class="col-lg-12 vertical-al" style="width:100%"><input type="password" name="password" id="newPass" data-toggle="popover" style="width:280px;" autocomplete="off"></div>
		</div>
	  	<div class="row eq-row">
	  		<div class="col-lg-8 vertical-al ">Confirm Password:</div>
		</div>
		<div class="row eq-row">
			<div class="col-lg-12 vertical-al" style="width:100%"><input type="password" name="newretypepassword" id="newretypepassword" data-toggle="popover" style="width:280px;" autocomplete="off"></div>
			<!-- <div class="col-lg-1 vertical-al" style="display:none"><button  type="submit" name="" class="btn btn-warning btnsize-sud" style="float: right; display:none">Submit</button></div> -->
		</div>
      </div>
      <div class="modal-footer">
        <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> -->
		<button  type="submit" name="" class="btn btn-warning btnsize-sud" style="float: right;">Upate password</button>
      </div>
    </div>
  </div>
</div>
<input type="text" name="hid1" id="hid1" hidden>
</form>
<!--MODAL-->

<!--Trigger Modal-->
<script>
var url = "<?php echo base_url('cindex/logout'); ?>";
$("form#settings-form").submit(function(e){
        e.preventDefault();
        //alert('nik');
        var datafromform = new FormData();
        // datafromform.append('hid', $('#hid').val());
		datafromform.append('curPassword', $('#curPassword').val());
        datafromform.append('newPass', $('#newPass').val());
        datafromform.append('newretypepassword', $('#newretypepassword').val());
        $.ajax({
            url: '<?php echo base_url().'cchange_pass/upload_now' ?>',
            type: 'POST',
            data: datafromform,
            mimeType: "multipart/form-data",
            async: true,
            cache: false,
            contentType: false,
            processData: false,
            success: function(html){
                var obj = $.parseJSON(html);
                // alert(html);
                // console.log(datafromform);
                // console.log(html);
                $.each(obj, function(key,value){
                  //alert(key+'-'+value);
                    //alert(key);
                    var elem=$("[name='"+ key +"']");// get every element using name
                    if(!value){
                        //alert(html);
                    }else{
                        //alert(key);
                        $('#'+key).addClass('has-error has-feedback');//add these classes
                        $('#'+key).attr('data-content',value);
                    }

                    if(key==='save_update' && value===true){
                        // alert('Updated successfuly');
						$('#myModal').modal('hide');
						// alert('Please login again.');
						// window.location.href = url;
       					if (confirm("Password changed successfully! Do you want to logout?")) {
       					    window.location.href = "<?php echo base_url('cindex/logout');?>";
       					} else {
       					    alert("You chose to stay on this page.");
       					}
                    }
                    if(key==='save_update' && value===false){
                        alert('Failed to update');
                    }

                });
                //alert(obj);
            }, complete: function(){
                //displaytable($('#sel1').val());
                //var hiddis = $('#sel1').val();
                //alert('hiddis');
                //displaytable(1);
            }
        });
    });



	function checkSession() {
    fetch("<?php echo base_url('cindex/session_check'); ?>") // Call the session_check function
        .then(response => response.json())
        .then(data => {
            if (!data.logged_in) {
                alert("Your session has expired. Please log in again.");
				// console.log(data.logged_in);
                //window.location.href = <?php //echo redirect(base_url('cindex'));?>;
				window.location.href = "<?php echo base_url('cindex');?>";
            }
			// console.log(data.logged_in);
        })
        .catch(error => console.error("Error checking session:", error));
	}
	// Check session every 15 minute
	setInterval(checkSession,60000);
</script>
<!--Trigger Modal-->