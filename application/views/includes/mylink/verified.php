<div class="container-fluid login-success">
	<div class="thank-container text-center">
    	<div class="text-center"><img src="<?php echo base_url().'assets/img/mylink/resend.png' ?>" style="margin-bottom:20px"/></div>
        <p class="thank">Email Address Verified</p>
        <?php if($this->uri->segment(3)!=NULL && $this->uri->segment(4)!=NULL):?>
        <p class="thank-sub-sm"><?php echo $this->uri->segment(3).'@'.$this->uri->segment(4) ?> has been verified.</p>
        <div class="text-center"><a href="<?php echo base_url().'account' ?>" class="btn btn-blue btn-resend">View Profile <span class="icon-play-sign"></span></a></div>
        <?php else:?>
        	<?php redirect(base_url()) ?>
        <?php endif?>
    </div>
</div>