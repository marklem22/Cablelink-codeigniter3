<script type="text/javascript" src="<?php echo base_url().'assets/datepicker/moment.js' ?>"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/datepicker/daterangepicker.js' ?>"></script>
<script>
	$(document).ready(function() {
		//datepicker
		$('input[name="birthdate"]').daterangepicker({
			locale: {
				format: 'YYYY-MM-DD'
			},
			showDropdowns: false,
			singleDatePicker: true,
			//startDate: moment(),
			showWeekNumbers:false
		});
		
		$('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
		$('.form-control').on('input',function(){
			$(this).closest('.form-group').removeClass('has-error').removeClass('has-feedback');
			$(this).attr('data-content',null);
			$(this).popover('hide');
		});
        $('#kiddos-form').on('submit',function(event){//when form submitted
			event.preventDefault();
			Submit('<?php echo base_url().'kiddos/register'; ?>',$(this).serializeArray(),'btn-register','REGISTERING...','REGISTER');
		})
    });
</script>