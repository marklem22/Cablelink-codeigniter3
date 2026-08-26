<!-- requied for daterangepicker -->
<script type="text/javascript" src="<?php echo base_url().'assets/icheck/icheck.js' ?>"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/datepicker/moment.js' ?>"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/datepicker/daterangepicker.js' ?>"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/chosen/chosen.jquery.js' ?>"></script>
<script>
	// $(document).ready(function() {
	// 	//ichoose radio buttions
	// 	$('.ichoose-checkbox').iCheck({
	// 		checkboxClass: 'icheckbox_square-grey'
	// 	}).on('ifChanged',function(){
	// 		if ($(this).is(':checked')) {
	// 			$('.ichoose-checkbox').not(this).parent('div').removeClass('checked');
	// 			$('.ichoose-checkbox').not(this).prop('checked', false); 
	// 		}else{
	// 			$('.ichoose-checkbox').parent('div').removeClass('checked');
	// 			$('.ichoose-checkbox').prop('checked', false); 
	// 		}
	// 	});
	// 	/*
	// 	 *pickone
	// 	 */
	// 	$(".pickone-channels").chosen({
	// 			width: "100%"
	// 	}).change(function(){
	// 			$('input[name=pickone_channels]').val($(this).val());
	// 	});
	// 	/*
	// 	 *ichooseplans
	// 	 */
	// 	$(".ichooseplans-channels").chosen({
	// 		width:"100%"
	// 	}).change(function(){
	// 		$('input[name=ichooseplans_channels]').val($(this).val());
	// 	});
	// 	/*
	// 	 *dynamically disable and enable the options
	// 	 *reference:http://stackoverflow.com/questions/9182008/jquery-chosen-how-to-select-1-option-value-and-remove-the-same-one-in-another-s
	// 	*/
	// 	var selects=$('select.addons');
	// 	selects.chosen().change(function() {
	// 		var selected = [];
	// 		// add all selected options to the array in the first loop
	// 		selects.find("option").each(function() {
	// 			if (this.selected) {
	// 				selected[this.value] = this;
	// 			}
	// 		})
	// 		// then either disabled or enable them in the second loop:
	// 		.each(function() {
	// 			// if the current option is already selected in another select disable it.
	// 			// otherwise, enable it.
	// 			this.disabled = selected[this.value] && selected[this.value] !== this;
	// 		});
		
	// 		// trigger the change in the "chosen" selects
	// 		selects.trigger("chosen:updated");
	// 	});
	// 	/*
	// 	 *otherpackage
	// 	 */
	// 	$('input.other_packages').iCheck({
	// 		checkboxClass: 'icheckbox_square-grey'
	// 	}).on('ifChanged',function(){
	// 		var allVals = [];
	// 		$('input.other_packages:checked').each(function() { 
	// 			allVals.push($(this).val());
    // 		});
	// 		$('input[name=other_packages]').val(allVals);
	// 	});
	// 	//datepicker
	// 	$('input[name="birth_date"]').daterangepicker({
	// 		locale: {
	// 			format: 'YYYY-MM-DD'
	// 		},
	// 		showDropdowns: false,
	// 		singleDatePicker: true,
	// 		//startDate: moment(),
	// 		showWeekNumbers:false
	// 	});
		
	// 	//popover for error
	// 	$('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
	// 	$('.form-control').on('input',function(){
	// 		$(this).closest('.form-group').removeClass('has-error').removeClass('has-feedback');
	// 		$(this).attr('data-content',null);
	// 		$(this).popover('hide');
	// 	});
		
	// 	//when form submit
	// 	$('#subscribe-form').on('submit',function(event){//when form submitted
	// 		event.preventDefault();
	// 		SubmitSubscribe('<?php echo base_url().'Apply_Now/apply'; ?>',$(this).serializeArray(),'btn-application','SUBMITTING...','SUBMIT');
	// 	})
		
	// 	//load the cabletv first
	// 	var package = '<?php echo (!isset($_GET['package']) || $_GET['package']=='basic495' ) ? 'basic495': $_GET['package'] ?>';
	// 	<?php if( (!isset($_GET['cat']) || ($_GET['cat']!='bundle' && $_GET['cat']!='internet') ) || $_GET['cat']=='cabletv'):?>
	// 		appendHtml('Apply_Now/cabletv','?cat=cabletv','.form-content',package,false);
	// 		selectSelect('cabletv');
	// 	//load the other
	// 	<?php else:?>
	// 		appendHtml('Apply_Now/<?php echo $_GET['cat']?>','?cat=<?php echo $_GET['cat']?>','.form-content',package,false);
	// 		selectSelect('<?php echo $_GET['cat']?>');
			
	// 	<?php endif?>
		
	// 	//When changing the service type
	// 	$('.prod-cat').on('change',function(e){
	// 		//e.preventDefault();
	// 		var url = $(this).data('url')+this.value;
	// 		var href = '?cat='+this.value;
			
	// 		//form manipulation
	// 		appendHtml(url,href,'.form-content',null,true);

    //     });
	// 	// Revert to a previously saved state
	// 	window.addEventListener('popstate', function(e) {
	// 		var cat=getQueryParam('cat');
	// 		if(cat===false){
	// 			cat='cabletv';
	// 		}
	// 		appendHtml('Apply_Now/'+ cat,'?cat'+ cat,'.form-content',null,false);
	// 		selectSelect(cat);
	// 	});
    // });
	
	// function selectSelect(val){
	// 	$('.prod-cat option[value='+ val +']').prop('selected', true) 
	// }
	
	// function appendHtml(url,href,appendTo,package,addEntry){
	// 	$.ajax({
	// 		url: url,
	// 		type: 'GET',
	// 		dataType: 'HTML',
	// 		beforeSend: function(){
	// 			var spinner=$('<span>',{class:'icon-spinner icon-spin'})
	// 			var div=$('<div>',{class:'loading-container'}).append(spinner);
	// 			$(appendTo).html(div);
	// 		},
	// 		success: function(html){
	// 			$(appendTo).html(html);
	// 			$('#'+package).prop( "checked", true );
				
	// 			if(addEntry == true) {
	// 				// Add History Entry using pushState
	// 				history.pushState(null, null, href);
	// 			}
	// 		},
	// 		complete: function(){
	// 			//popover
	// 			$('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
	// 			$('.form-control').on('input',function(){
	// 				$(this).closest('.form-group').removeClass('has-error').removeClass('has-feedback');
	// 				$(this).attr('data-content',null);
	// 				$(this).popover('hide');
	// 			});
	// 			//icheck
	// 			$('.product-radio').iCheck({
	// 				radioClass: 'iradio_square-grey'
	// 			  });
	// 		}
	// 	});
	// }
	
	// function SubmitSubscribe(formAction,formData,btn,btnTextBefore,btnTextAfter){
	// 	$.ajax({
	// 			url: formAction,
	// 			type: 'POST',
	// 			data: formData,
	// 			beforeSend: function(){
	// 				disableBtn(btn,btnTextBefore);
	// 			},
	// 			success: function(html){
	// 				var obj = $.parseJSON(html);
	// 				$.each(obj, function(key,value){
	// 					var elem=$("[name='"+ key +"']");//get every elem using their name
	// 					var helpElem=$("[id='"+ key +"']");//get every elem using their id
	// 					if(!value){//if error returns no value
	// 						elem.closest('.form-group').removeClass('has-error has-feedback');//find the closest parent/elem and remove these classes
	// 						elem.attr('data-toggle','popover').attr('data-content',null);
	// 						helpElem.parent('div.help-container').removeClass('alert alert-danger');
	// 						helpElem.text('');
	// 					}else{
	// 						elem.closest('.form-group').addClass('has-error has-feedback');//find the closest parent/elem and add these classes
	// 						elem.attr('data-toggle','popover').attr('data-content',value);
	// 						helpElem.parent('div.help-container').addClass('alert alert-danger');
	// 						helpElem.text(value);
	// 					}
	// 					if(key==='refresh_form'){
	// 						$('#'+value)[0].reset();   
	// 					}
	// 					if(key==='reload_page' && value===true){
	// 						 window.location.reload(true);
	// 					}
	// 					if(key==='reload_page' && value!=true){
	// 						 window.location.href = value;
	// 					}
	// 				});
	// 				//alert(html);
	// 			},
	// 			complete: function() {
	// 				resetBtn(btn,btnTextAfter);
	// 			}
	// 	});
	// }
</script>






<!-- requied for daterangepicker -->
<!-- <script type="text/javascript" src="<?php echo base_url().'assets/icheck/icheck.js' ?>"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/datepicker/moment.js' ?>"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/datepicker/daterangepicker.js' ?>"></script> -->
<script>
	$(document).ready(function() {
		//datepicker
		$('input[name="birth_date"]').daterangepicker({
			locale: {
				format: 'YYYY-MM-DD'
			},
			showDropdowns: false,
			singleDatePicker: true,
			//startDate: moment(),
			showWeekNumbers:false
		});
		
		//popover for error
		$('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
		$('.form-control').on('input',function(){
			$(this).closest('.form-group').removeClass('has-error').removeClass('has-feedback');
			$(this).attr('data-content',null);
			$(this).popover('hide');
		});
		
		//when form submit
		$('#subscribe-form').on('submit',function(event){//when form submitted
			event.preventDefault();
			Submit('<?php echo base_url().'Apply_Now/apply'; ?>',$(this).serializeArray(),'btn-application','SUBMITTING...','SUBMIT');
		})
		
		//load the cabletv first
		var package = '<?php echo (!isset($_GET['package']) || $_GET['package']=='basic495' ) ? 'basic495': $_GET['package'] ?>';
		<?php if( (!isset($_GET['cat']) || ($_GET['cat']!='bundle' && $_GET['cat']!='internet') ) || $_GET['cat']=='cabletv'):?>
			appendHtml('Apply_Now/cabletv','?cat=cabletv','.form-content',package,false);
			selectSelect('cabletv');
		//load the other
		<?php else:?>
			appendHtml('Apply_Now/<?php echo $_GET['cat']?>','?cat=<?php echo $_GET['cat']?>','.form-content','<?php echo strtoupper($_GET['internet'])?>'+'-'+package,false);
			selectSelect('<?php echo $_GET['cat']?>');
			
		<?php endif?>
		
		//When changing the service type
		$('.prod-cat').on('change',function(e){
			//e.preventDefault();
			var url = $(this).data('url')+this.value;
			var href = '?cat='+this.value;
			
			//form manipulation
			appendHtml(url,href,'.form-content',null,true);

        });
		// Revert to a previously saved state
		window.addEventListener('popstate', function(e) {
			var cat=getQueryParam('cat');
			if(cat===false){
				cat='cabletv';
			}
			appendHtml('subscribe/'+ cat,'?cat'+ cat,'.form-content',null,false);
			selectSelect(cat);
		});
    });
	
	function selectSelect(val){
		$('.prod-cat option[value='+ val +']').prop('selected', true) 
	}
	
	function appendHtml(url,href,appendTo,package,addEntry){
		$.ajax({
			url: url,
			type: 'GET',
			dataType: 'HTML',
			beforeSend: function(){
				var spinner=$('<span>',{class:'icon-spinner icon-spin'})
				var div=$('<div>',{class:'loading-container'}).append(spinner);
				$(appendTo).html(div);
			},
			success: function(html){
				$(appendTo).html(html);
				$('#'+package).prop( "checked", true );
				
				if(addEntry == true) {
					// Add History Entry using pushState
					history.pushState(null, null, href);
				}
				$("label[name=packagee]").text(package);
			},
			complete: function(){
				//popover
				$('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
				$('.form-control').on('input',function(){
					$(this).closest('.form-group').removeClass('has-error').removeClass('has-feedback');
					$(this).attr('data-content',null);
					$(this).popover('hide');
				});
				
				//icheck
				$('input').iCheck({
					checkboxClass: 'icheckbox_flat-blue',
					radioClass: 'iradio_square-blue',
					increaseArea: '20%' // optional
				  });
			}
		});
	}
</script>