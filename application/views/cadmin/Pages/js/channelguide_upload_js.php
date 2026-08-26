<script>
//$.noConflict();
$(document).ready(function(){
//-----------------------for uploading file-------------------------
//alert('nik');
	$("form#upload-channelguide-form").submit(function(e){
		e.preventDefault();
		
		var datafromform = new FormData($(this)[0]);
		$.ajax({
			url: '<?php echo base_url().'cchannelguide_upload/upload_now' ?>',
			type: 'POST',
			data: datafromform,
			mimeType: "multipart/form-data",
			async: true,
			cache: false,
			contentType: false,
			processData: false,
			success: function(html){
				//alert('nik2');
                console.log(html);
				var obj = $.parseJSON(html);
				//alert(html);
				$.each(obj, function(key,value){
				  //alert(key+'-'+value);
					//alert(key);
					var elem=$("[name='"+ key +"']");// get every element using name
					if(!value){

						//alert(html);
					}if(key==='uploaded' && value===true){
						alert('Successfuly added');
						window.location.reload(true);
				 	}else{
						//alert(key);
						$('#'+key).addClass('has-error has-feedback');//add these classes
						$('#'+key).attr('data-content',value);
						//window.location.reload(true);
					} 
					/*if(key==='save_update' && value===true){
						//var tempval = $('#sel1').val();
						displaytable(tempval);
						alert('Successfuly added');
						$('#upload-email-form').trigger("reset");
						//$('#sel1').val(tempval);
					}
					if(key==='save_update' && value===false){
						//var tempval = $('#sel1').val();
						displaytable(tempval);
						alert('Success updated ');
						$('#upload-email-form').trigger("reset");
						//$('#sel1').val(tempval);
					}*/


				});
			}, complete: function(){
				//displaytable($('#sel1').val());
				//var hiddis = $('#sel1').val();
				//alert('hiddis');
				//displaytable(1);
				//window.location.reload(true);
			}
		});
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
//-----------------------for uploading file------------------------
});
</script>