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
			Submit('<?php echo base_url().'Subscribe/apply'; ?>',$(this).serializeArray(),'btn-application','SUBMITTING...','SUBMIT');
		})
		
		//load the cabletv first
		var package = '<?php echo (!isset($_GET['package']) || $_GET['package']=='basic495' ) ? 'basic495': $_GET['package'] ?>';
		<?php if( (!isset($_GET['cat']) || ($_GET['cat']!='bundle' && $_GET['cat']!='internet') ) || $_GET['cat']=='cabletv'):?>
			appendHtml('Subscribe/cabletv','?cat=cabletv','.form-content',package,false);
			selectSelect('cabletv');
		//load the other
		<?php else:?>
			appendHtml('Subscribe/<?php echo $_GET['cat']?>','?plan=<?php echo $_GET['cat'];?>&cat=<?php echo $_GET['cat']?>','.form-content','<?php echo strtoupper($_GET['internet'])?>'+'-'+package,false);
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


	const psgc = <?php echo json_encode($psgc); ?>;

	const provinceSelect = document.getElementById('province');
	const citySelect = document.getElementById('city');
	const brgySelect = document.getElementById('barangay');
	
	provinceSelect.addEventListener('change', function() {
	    const selectedProvince = this.value;
	
	    // Reset dropdowns
	    citySelect.innerHTML = '<option value="">Select City</option>';
	    brgySelect.innerHTML = '<option value="">Select Barangay</option>';
	
	    if (!selectedProvince) return;
	
	    // Find the province/HUC in JSON
	    let provinceData = null;
	    for (const regionName in psgc) {
	        const region = psgc[regionName];
	        if (region[selectedProvince]) {
	            provinceData = region[selectedProvince];
	            break;
	        }
	    }
	
	    if (!provinceData) return;
		
		const cityDiv = document.querySelector('.city'); // selects the div with class "city"
	    // Determine if this is a HUC (no nested cities)
	    const cityKeys = Object.keys(provinceData).filter(k => !['population','class','cityClass'].includes(k));
	
	    if (provinceData.class === 'City' && provinceData.cityClass === 'Highly Urbanized City') {
	        // HUC: populate barangays directly
			cityDiv.style.display = 'none'; 
	        // citySelect.style.display = 'none'; // hide city dropdown
	        for (const brgyName of cityKeys) {
	            const option = document.createElement('option');
	            option.value = brgyName;
	            option.textContent = brgyName;
	            brgySelect.appendChild(option);
	        }
	    } else {
	        // Normal province: populate cities
			cityDiv.style.display = 'inline'; 
	        // citySelect.style.display = 'inline'; // show city dropdown
	        for (const cityName of cityKeys) {
	            const option = document.createElement('option');
	            option.value = cityName;
	            option.textContent = cityName;
	            citySelect.appendChild(option);
	        }
	    }
	});
	
	// Populate barangays when a city is selected (for normal provinces)
	citySelect.addEventListener('change', function() {

	    const selectedProvince = provinceSelect.value;
	    const selectedCity = this.value;
	
	    brgySelect.innerHTML = '<option value="">Select Barangay</option>';
	    if (!selectedCity) return;
	
	    let provinceData = null;
	    for (const regionName in psgc) {
	        const region = psgc[regionName];
	        if (region[selectedProvince]) {
	            provinceData = region[selectedProvince];
	            break;
	        }
	    }
	
	    if (!provinceData) return;
	
	    const cityData = provinceData[selectedCity];
	    if (!cityData) return;
	

	    for (const brgyName in cityData) {
							// console.log(cityData);
	        if (['population','class','cityClass'].includes(brgyName)) continue;
	        const option = document.createElement('option');
	        option.value = brgyName;
	        option.textContent = brgyName;
	        brgySelect.appendChild(option);
	    }
	});



let agreed = false;
let privacyClicked = false;


$('#dprivacy').on('ifChanged', function(event){
    if ($(this).is(':checked')) {
		agreed= true;
    } else {
		agreed= false;
    }
	checkSubmitState();
});

$('#dataprivacy').on('click', function () {
    // if (agreed) {
        privacyClicked = true;
        checkSubmitState();
    // }
});


function checkSubmitState() {
    if (agreed && privacyClicked) {
        $('#submit_btn')
            .removeClass('blockedButton')
            .prop('disabled', false);
    } else {
        $('#submit_btn')
            .addClass('blockedButton')
            .prop('disabled', true);
    }
}

$(document).ready(function () {
//contact options  
	document.getElementById('preferred_contact').addEventListener('change', function() {
    const selected = this.value;

    // Hide all inputs first
    document.querySelectorAll('.contact-input').forEach(div => {
        div.style.display = 'none';
        // Remove required attribute from all inputs
        div.querySelector('input').required = false;
    });

    // Show the selected input and make it required
    if(selected) {
        const inputDiv = document.getElementById(selected + '_input');
        inputDiv.style.display = 'block';
        inputDiv.querySelector('input').required = true;
    }
});


let agreed = false;
let privacyClicked = false;


$('#dprivacy').on('ifChanged', function(event){
    if ($(this).is(':checked')) {
		agreed= true;
    } else {
		agreed= false;
    }
	checkSubmitState();
});

$('#dataprivacy').on('click', function () {
    // if (agreed) {
        privacyClicked = true;
        checkSubmitState();
    // }
});


function checkSubmitState() {
    if (agreed && privacyClicked) {
        $('#submit_btn')
            .removeClass('blockedButton')
            .prop('disabled', false);
    } else {
        $('#submit_btn')
            .addClass('blockedButton')
            .prop('disabled', true);
    }
}

});



document.getElementById('Phone').addEventListener('input', function () {
    let v = this.value.replace(/\D/g, ''); // digits only

    // must start with 09
    if (v.length > 0 && v[0] !== '0') v = '';
    if (v.length > 1 && v.substring(0,2) !== '09') v = '09';

    // limit to 11 digits (PH mobile)
    v = v.slice(0, 11);

    // format: 09XX-XXX-XXXX
    if (v.length > 4 && v.length <= 7) {
        v = v.slice(0,4) + '-' + v.slice(4);
    } else if (v.length > 7) {
        v = v.slice(0,4) + '-' + v.slice(4,7) + '-' + v.slice(7);
    }

    this.value = v;
});


document.getElementById('landline').addEventListener('input', function () {
    let v = this.value.replace(/\D/g, '');

    // must start with 0
    if (v.length && v[0] !== '0') v = '';

    // limit max digits: 10 (02) or 11 (provincial)
    v = v.slice(0, 11);

    // Metro Manila (02)
    if (v.startsWith('02')) {
        if (v.length > 2) {
            v = '(02) ' + v.slice(2, 6) +
                (v.length > 6 ? '-' + v.slice(6) : '');
        }
    }
    // Provincial (03X–09X except 09 mobiles)
    else if (v.length >= 3) {
        v = '(' + v.slice(0,3) + ') ' +
            v.slice(3, 6) +
            (v.length > 6 ? '-' + v.slice(6) : '');
    }

    this.value = v;
});



</script>