<script>
//-----------------------------------login controls--------------------------------//
	$(document).ready(function(){
    		$("form#login-form").submit(function(e){
        		e.preventDefault();
        		var datafromform =$(this).serializeArray();
        		//var datafromform = new FormData($(this)[0]);
			        $.ajax({
		                type: 'POST',
		                url: '<?php echo  base_url() ?>cindex/login',
		                data: datafromform,
		                success: function(html){
		                	console.log(html);
		                	var obj = $.parseJSON(html);
		                	$.each(obj, function(key,value){
			                	if(!value){
			                	}else{
		                        $('#'+key).addClass('has-error has-feedback');//add these classes
		                        $('#'+key).attr('data-content',value);
			                	}

			                	if(key==='message' && value===true){
			                	 	//alert('login success');
			                	 	window.location.replace('<?php echo  base_url() ?>admin');
			                	}
			                	if(key==='message' && value===false){
			                	 	alert('Invalid Username or Password');
			                	}
			                });
		                }
			        });	
			$('#passwords').val('');
			//window.location.replace('<?php echo  base_url() ?>admin');
        	});
//-----------------------------------form/input controls--------------------------------//
    $('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
	   $(document).on('input','[data-content]', function(){
	        $(this).removeClass('has-error').removeClass('has-feedback');
	        $(this).attr('data-content',null);
	        $(this).popover('hide');
	   });
	  $('[type="file"]').change(function(){
	        $(this).siblings().removeClass('has-error').removeClass('has-feedback');
	        $(this).siblings().attr('data-content',null);
	        $(this).siblings().popover('hide');
	   });
//-----------------------for uploading file-------------------------
    });
</script> 