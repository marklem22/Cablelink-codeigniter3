<!-- requied for daterangepicker -->
<script type="text/javascript" src="<?php echo base_url().'assets/icheck/icheck.js' ?>"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/datepicker/moment.js' ?>"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/datepicker/daterangepicker.js' ?>"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/chosen/chosen.jquery.js' ?>"></script>
<script>
	$(document).ready(function() {

		//popover for error
		$('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
		$('.form-control').on('input',function(){
			$(this).closest('.form-group').removeClass('has-error').removeClass('has-feedback');
			$(this).attr('data-content',null);
			$(this).popover('hide');
		});
		
		//when form submit
		$('#survey-form').on('submit',function(event){//when form submitted
			event.preventDefault();
			SubmitSurvey('<?php echo base_url().'survey/apply'; ?>',$(this).serializeArray(),'btn-register','SUBMITTING...','SUBMIT');
		});
});
	
	function SubmitSurvey(formAction,formData,btn,btnTextBefore,btnTextAfter){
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
						if(!value){//if error returns no value
							elem.closest('.form-group').removeClass('has-error has-feedback');//find the closest parent/elem and remove these classes
							elem.attr('data-toggle','popover').attr('data-content',null);
							helpElem.parent('div.help-container').removeClass('alert alert-danger');
							helpElem.text('');
						}else{
							elem.closest('.form-group').addClass('has-error has-feedback');//find the closest parent/elem and add these classes
							elem.attr('data-toggle','popover').attr('data-content',value);
							helpElem.parent('div.help-container').addClass('alert alert-danger');
							helpElem.text(value);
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