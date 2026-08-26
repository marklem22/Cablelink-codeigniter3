<div class="troubleshoot">
    <div class="container-fluid">
		<div class="row">
        	<div class="col-md-9">
                <p class="title">Basic Cable TV Troubleshooting</p>
            </div>
            <br><br>
            <?php foreach($cabletv as $troubleshoot):?>
                
                <?php if($troubleshoot['Youtube']!=''):?>
                    <div class="col-md-1" style="position:relative;margin:0 auto">
                    	<p class="download">
                            <a href="<?php echo $troubleshoot['Youtube']; ?>" target="_blank" class="btn btn-orange btn-youtube">
                                <!-- <span class="icon-download-alt"></span> YOUTUBE -->
                                     <span class="glyphicon glyphicon-play-circle"></span> YouTube
                            </a>
                        </p>
                    </div>
                <?php endif;?>
                <?php if($troubleshoot['PDF']!=''):?>
                    <div class="col-md-2" style="position:relative;margin:0 auto">
                    	<p class="download">
                            <a href="<?php echo base_url().'assets/pdf/'.$troubleshoot['PDF'].'' ?>" class="btn btn-orange" download="Basic Cable TV Troubleshooting">
                                <span class="icon-download-alt"></span> DOWNLOAD PDF
                            </a>
                        </p>
                    </div>
                <?php endif;?>

                <div class="text-center">
        	        <img style="width:100%" src="<?php echo base_url().'assets/pdf/'.$troubleshoot['Troubleshoot_img'].'' ?>" />
                </div>

        <br><br>
        <?php endforeach;?>
        </div>
        <div class="row">
        	<div class="col-md-9">
                <p class="title">Basic Internet Troubleshooting</p>
            </div>
            <div class="col-md-3" style="position:relative;margin:0 auto">
            	<p class="download" style="pointer-events: none;">
                  	<a href="<?php echo base_url().'assets/pdf/Basic-Internet-Troubleshooting.pdf' ?>" class="btn btn-orange" download="Basic Internet Troubleshooting">
        				<span class="icon-download-alt"></span> DOWNLOAD PDF
 					</a>
                </p>
            </div>
        </div>
        <div class="text-center">
        	<img style="width:100%" src="<?php echo base_url().'assets/pdf/Basic-Internet-Troubleshooting.jpg' ?>" /><!--undermaintenanceTroubleshoot3.jpg,Basic-Internet-Troubleshooting.jpg-->
        </div>
    </div>
</embed>