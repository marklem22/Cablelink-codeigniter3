<div class="container-container success">
	<div class="thank-container text-center">
    	<div class="text-center"><img src="<?php echo base_url().'assets/img/subscribe/cablelink_logo.png' ?>" style="margin-bottom:20px"/></div>
    	<p class="thank">Thank you for choosing cablelink!</p>
        <p class="thank-sub-sm">Your filled E-subscription form has been sent.</p>
<?php
$ref_no = isset($application_ref_no) ? $application_ref_no : $this->session->flashdata('application_ref_no');
if (!empty($ref_no)):
?>
        <div style="margin:20px auto;padding:16px 20px;max-width:430px;border:1px solid #ddd;border-radius:8px;background:#fafafa;">
            <div style="font-size:13px;margin-bottom:6px;">Application Reference No.</div>
            <strong style="font-size:22px;letter-spacing:1px;"><?php echo html_escape($ref_no); ?></strong>
            <div style="font-size:12px;margin-top:8px;">Please keep this number for follow-up and reference.</div>
        </div>
<?php endif; ?>
        <p class="thank-sub-sm">Kindly expect a call from our customer service representative to confirm your application.</p>
        <br />
        <div class="glossy">
        	<a href="<?php echo base_url() ?>">Back to Home <span class="icon-play-sign"></span></a>
        </div>
    </div>
</div>