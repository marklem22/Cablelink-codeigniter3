//Author: Ronel A. Deita

$(function(){
	/*
	navbar
	*/
	$('.search-input').focus(function(){
		$(this).parent('div').find('.search-container').html('<i class="icon-search search-orange"></i>');
		$('.mylink-nav').hide();
	});
	$('.search-input').focusout(function(){
		$(this).parent('div').find('.search-container').html('<i class="icon-search"></i> Search');
		$('.mylink-nav').fadeIn(1000);
	});
	/*
		onhover main tabs
	*/
	$('.main-tab').mouseenter(function(){ 
  		$($(this).find('.dropdown-toggle'), this).trigger('click'); 
	});
});

function disableBtn(btnClass,btnText){
	if(btnText){
		$('.'+btnClass).text(btnText);
	}
	$('.'+btnClass).addClass('disabled');
	
}
function resetBtn(btnClass,btnText){
	if(btnText){
		$('.'+btnClass).text(btnText);
	}
	$('.'+btnClass).removeClass('disabled');
}
/*
	Modal
*/
function plainModal(formAction,formData){
	var newElem=$('<div></div>').attr('id','modalContainer');
	if(!$('#modalContainer').length){
		$('body').append(newElem);
	}
	$.ajax({
			url: formAction,
			type: 'POST',
			data: formData,
			beforeSend: function(){
				$("#myModal").modal('hide');
			},
			success: function(html){
				console.log(html);
				$('#modalContainer').html(html);
				$("#myModal").modal('show');
			}
	});
	$(document).on('shown.bs.modal','#myModal', function () {
	//$('#modal-id').on('shown.bs.modal', function () {
     // $(".modal-backdrop.in").hide();
   })
	//remove the contents when modal is close
	$(document).on('hide.bs.modal','#myModal', function () {
    	$('#modalContainer').remove();
	});
}
/*
	submit
*/
function Submit(formAction,formData,btn,btnTextBefore,btnTextAfter){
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
					if(!value){//if error returns no value
						elem.closest('.form-group').removeClass('has-error has-feedback');//find the closest parent/elem and remove these classes
						elem.attr('data-toggle','popover').attr('data-content',null);
					}else{
						elem.closest('.form-group').addClass('has-error has-feedback');//find the closest parent/elem and add these classes
						elem.attr('data-toggle','popover').attr('data-content',value);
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
				//console.log(html);
			},
			complete: function() {
				resetBtn(btn,btnTextAfter);
			}
	});
}
/*
	get url value using its parameter
*/
function getQueryParam(param) {
	var result =  window.location.search.match(
		new RegExp("(\\?|&)" + param + "(\\[\\])?=([^&]*)")
	);

	return result ? result[3] : false;
}