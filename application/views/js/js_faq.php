<script type="text/javascript" src="<?php echo base_url()?>assets/bootstrap-filestyle/src/bootstrap-filestyle.js"></script>
<script>
	$(function(){
		$('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
		
		$('.form-control').on('input',function(){
			$(this).closest('.form-group').removeClass('has-error').removeClass('has-feedback');
			$(this).attr('data-content',null);
			$(this).popover('hide');
		});
		//trigger the offices field when position changes
		$('#position').on('change',function(){
			var offices=$('#offices');
			offices.closest('.form-group').removeClass('has-error').removeClass('has-feedback');
			offices.attr('data-content',null);
			offices.popover('hide');
		});
		//when upload button is change remove error msg and classes
		$('input[name=resume]').on('change',function(){
			$(this).closest('.form-group').removeClass('has-error').removeClass('has-feedback');
			$(this).next('.bootstrap-filestyle').next('span.helper').text('');
			$(this).next('.bootstrap-filestyle').find('label.btn').removeClass('btn-danger');
		});
		//filestyle settings
		$(":file").filestyle({iconName: "icon-folder-open"});
		$(":file").filestyle('buttonText', 'Choose file...');
		
		$('#position').on('change',function(){
			var location=$(this).children('option:selected').data('location');
			$('#offices').val(location);
		});
		
		
		<?php if( !isset($_GET['career'])):?>
			appendHtml('Faq/load_featured',null,null,'.centered',false);
			// switchTitle('featured');
			
		<?php elseif($_GET['career']):?>
			var jobTitle='<?php echo $_GET['career']?>';
			appendHtml('careers/load_career','?career='+jobTitle,{career:jobTitle},'.featured-container',false);
			// switchTitle(jobTitle);
		<?php endif?>
		
		//to view each career
		// $(document).on('click','.view-career',function(event){
		// 	event.preventDefault();
		// 	var jobTitle=$(this).data('jobtitle');
		// 	appendHtml('careers/load_career','?career='+jobTitle,{career:jobTitle},'.featured-container',true);
		// 	switchTitle(jobTitle);
		// });

		// $(document).on('click','.faq-question',function(event){
		// 	event.preventDefault();
		// 	var jobTitle=$(this).data('jobtitle');
		// 	// var clickedId = $(this).attr('id');  
		// 	appendHtml('faq/load_ans','?ID='+jobTitle,{ID:jobTitle},'.test'+jobTitle,true);
		// 	// switchTitle(jobTitle);
		// });

		$(document).on('click', '.faq-question', function(e) {
    	e.preventDefault();

    	let container = $(this).closest('.faq-container');   // current parent
    	let answerBox = container.find('.faq-answer');
		let answerTxt =	answerBox.find('p');
    	// Toggle only inside this faq-container
    	answerBox.slideToggle(250);
		$(this).toggleClass('active');
		answerTxt.toggleClass('active');

		let sign = $(this).find('.plus-sign');
    	if ($(this).hasClass('active')) {
    	    // sign.text('-');
			sign.html('&#8722;');
    	} else {
    	    // sign.text('+');
			sign.html('&#43;');
    	}
		// answerBox.toggle();

    	// Close other faq-answer-containers (siblings only)
    	// container.siblings('.faq-container').find('.faq-answer').slideUp(250);
		// ontainer.siblings('.faq-container').find('.faq-answer-container').hide();
		});


		//btn-back
		$(document).on('click','.btn-back',function(event){
			event.preventDefault();
			appendHtml('careers/load_featured','<?php echo base_url().'careers'?>',null,'.featured-container',true);
			switchTitle('featured');
		});
		
		// Revert to a previously saved state
		window.addEventListener('popstate', function(e) {
			var jobTitle=getQueryParam('career');
			if(jobTitle==false){
				appendHtml('careers/load_featured','<?php echo base_url().'careers'?>',null,'.featured-container',false);
				switchTitle('featured');
			}else{
				appendHtml('careers/load_career','?career='+jobTitle,{career:decodeURI(jobTitle)},'.featured-container',false);
				switchTitle(decodeURI(jobTitle));
			}
		});
		
		
		
		
		$("form#career-form").submit(function(event){
			event.preventDefault();

			var formData = new FormData($(this)[0]);
		
			$.ajax({
				url: '<?php echo base_url().'careers/upload_file' ?>',
				type: 'POST',
				data: formData,
				beforeSend: function(){
					disableBtn('btn-career','Submitting...');
				},
				mimeType: "multipart/form-data",
				async: true,
				cache: false,
				contentType: false,
				processData: false,
				success: function (html) {
					var obj = $.parseJSON(html);
					//console.log(json_data[0]);
					$.each(obj, function(key,value){
						var elem=$("[name='"+ key +"']");//get every elem using their name
						if(!value){//if error returns no value
							elem.closest('.form-group').removeClass('has-error has-feedback');//find the closest parent/elem and remove these classes
							elem.attr('data-toggle','popover').attr('data-content',null);
							//for upload button
							elem.next('.bootstrap-filestyle').find('label.btn').removeClass('btn-danger');
							elem.next('.bootstrap-filestyle').next('span.helper').text('');
						}else{
							elem.closest('.form-group').addClass('has-error has-feedback');//find the closest parent/elem and add these classes
							elem.attr('data-toggle','popover').attr('data-content',value);
							//for upload button
							elem.next('.bootstrap-filestyle').find('label.btn').addClass('btn-danger');
							elem.next('.bootstrap-filestyle').next('span.helper').text(value);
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
					resetBtn('btn-career','Submit');
				}
				
			});
			return false;
			
		});
		
	});
	
	function appendHtml(url,href,formData,appendTo,addEntry){
		$.ajax({
			  url: url,
			  type: 'GET',
			  data: formData,
			  beforeSend: function(){
				  var spinner=$('<span>',{class:'icon-spinner icon-spin'})
				  var div=$('<div>',{class:'loading-container'}).append(spinner);
				  $(appendTo).html(div);
			  },
			  success: function(html){
				  $(appendTo).html(html);
				  
				  if(addEntry == true) {
					  // Add History Entry using pushState
					  history.pushState(null, null, href);
				  }
			  }
		});
	}
	
	// function switchTitle(type){
	// 	var featured='Featured Careers'
	// 	var subFeatured='Thanks for checking out our featured careers. See something that interests you? Apply here.';
	// 	var backBtn='<a class="btn btn-blue btn-back hvr-icon-back" href="<?php echo base_url().'careers' ?>" style="padding-left:30px">Back</a>';
	// 	if(type=='featured'){
	// 		$('.title').text(featured);
	// 		$('.sub-title').text(subFeatured);
	// 		$('.back-container').html('');
	// 	}else{
	// 		$('.title').text(type);
	// 		$('.sub-title').text('');
	// 		$('.back-container').html(backBtn);
	// 	}
	// }

  const tabs = document.querySelectorAll('.tab-card');
  const contents = document.querySelectorAll('.content');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      // Remove active states
      tabs.forEach(t => t.classList.remove('active'));
      contents.forEach(c => c.classList.remove('active'));

      // Activate selected
      tab.classList.add('active');
      document.getElementById(tab.dataset.tab).classList.add('active');
    });
  });

  window.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.tab-card');

    tabs.forEach((tab, index) => {
        setTimeout(() => {
            tab.classList.add('slide-in');
        }, index * 200); // 200ms delay for each tab
    });
});


</script>