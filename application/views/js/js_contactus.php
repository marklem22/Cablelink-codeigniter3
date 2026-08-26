<script>
	$(document).ready(function() {
		$('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
		$('[data-toggle="popover down"]').popover({placement: 'bottom'});
		$('.form-control').on('input',function(){
			$(this).closest('.form-group').removeClass('has-error').removeClass('has-feedback');
			$(this).attr('data-content',null);
			$(this).popover('hide');
		});
		$('#contactus-form').on('submit',function(event){//when form submitted
			event.preventDefault();
			SubmitContact('<?php echo base_url().'contactus/leave_message'; ?>',$(this).serializeArray(),'btn-contactus','SUBMITTING...','SUBMIT');
		});
    });
	
	function SubmitContact(formAction,formData,btn,btnTextBefore,btnTextAfter){
		$.ajax({
				url: formAction,
				type: 'POST',
				data: formData,
				beforeSend: function(){
					disableBtn(btn,btnTextBefore);
				},
				success: function(html){
					var obj = $.parseJSON(html);
					$.each(obj, function(key,value){
						var elem=$("[name='"+ key +"']");//get every elem using their name
						var helpElem=$("[id='"+ key +"']");//get every elem using their id
						var captchaElem=$("[id='captcha-help']");//get every elem using their id
						if(!value){//if error returns no value
							if(key==='recaptcha_response_field'){
								captchaElem.parent('div.help-container').removeClass('alert alert-danger');
								captchaElem.text('');
							}else{
								elem.closest('.form-group').removeClass('has-error has-feedback');//find the closest parent/elem and remove these classes
								elem.attr('data-toggle','popover').attr('data-content',null);
							}
						}else{
							if(key==='recaptcha_response_field'){
								captchaElem.parent('div.help-container').addClass('alert alert-danger');
								captchaElem.text(value);
							}else{
								elem.closest('.form-group').addClass('has-error has-feedback');//find the closest parent/elem and add these classes
								elem.attr('data-toggle','popover').attr('data-content',value);
							}
						}
						if(key==='refresh_form'){
							$('#'+value)[0].reset();   
						}
						if(key==='reload_page' && value===true){
							 window.location.reload(true);
						}
						if(key==='reload_page' && value!=true){
							 window.location.href = value;
						}
					});
					//alert(html);
				},
				complete: function() {
					resetBtn(btn,btnTextAfter);
				}
		});
	}
	
</script>
<script>
	console.log("<?php echo $this->session->userdata('captcha') ?>");
</script>