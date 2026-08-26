<script>
	$(function(){
		$('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
		
		$('.form-control').on('input',function(){
			$(this).closest('.form-group').removeClass('has-error').removeClass('has-feedback');
			$(this).attr('data-content',null);
			$(this).popover('hide');
		});
		
		$('#resend-form').on('submit',function(event){
			event.preventDefault();
			
			Submit('<?php echo base_url().'resendemail/security'; ?>',$(this).serializeArray(),'btn-resend','Resending...','Resend');
			
		});
	  
	});
</script>