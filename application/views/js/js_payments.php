<script>
	$("form#payFormCcard").submit(function(e){
		e.preventDefault();
		var datafromform = new FormData($(this)[0]);

		$.ajax({
                type: 'ajax',
                method: 'post',
                async: false,
                url: '<?php echo  base_url() ?>Payments/securedata',
				data: datafromform,
				contentType: false,
	            processData: false,
                // dataType: 'json',
                success: function(output){
					var obj = $.parseJSON(output);
					$.each(obj, function(key,value){
						if(!value && key!=='secureHash' && key!=='orderRef' && key !== 'merchantId' && key !== 'currCode' && key !== 'mpsMode' && key !== 'payType' && key !== 'lang' && key !== 'payMethod' && key !== 'successUrl' && key !== 'failUrl' && key !== 'cancelUrl'){
							const target = document.getElementById(key);
							removeError(target);
                    	}else if(value && key!=='secureHash' && key!=='orderRef' && key !== 'merchantId' && key !== 'currCode' && key !== 'mpsMode' && key !== 'payType' && key !== 'lang' && key !== 'payMethod' && key !== 'successUrl' && key !== 'failUrl' && key !== 'cancelUrl'){
                    	    // $('#'+key).addClass('has-error has-feedback');
                    	    // $('#'+key).attr('data-content',value);
							const target = document.getElementById(key);
							showError(target, value, 'main');

							const step1 = document.getElementById("step1");
							const step2 = document.getElementById("step2");
	  						const hasError = step1.querySelector("label.error, div.error");
							const hasError2 = step2.querySelector("label.error, div.error");
	  						if (hasError) {
	  						  const stepCircle = document.querySelector("#act1 .circle");
	  						  stepCircle.classList.add("error-circle");
	  						}
							if (hasError2) {
	  						  const stepCircle = document.querySelector("#act2 .circle");
	  						  stepCircle.classList.add("error-circle");
	  						}
                    	}
						else if(key==='secureHash' || key==='orderRef' || key === 'merchantId' || key === 'currCode' || key === 'mpsMode' || key === 'payType' || key === 'lang' || key === 'payMethod' || key === 'successUrl' || key === 'failUrl' || key === 'cancelUrl'){
							document.getElementsByName(key)[0].value = value;
							if(key==='orderRef' && value != ''){
								OtpSecure(value,""); 
							}
						}
						// document.getElementById("loader").style.display = "none";
					});					
                }
            });
	});


	

	$('.otp-box').on('input', function(e) {
	  if (this.value.length === 1) {
	    $(this).next('.otp-box').focus();
	  }

		let otp = '';
  		$('.otp-box').each(function() {
  		  otp += $(this).val();
  		});

		const VerifyButton = document.getElementById('verify');
  		if (otp.length === 6) {
  		  	// console.log("OTP complete:", otp);
			$("#otp").val(otp);
		  	// VerifyButton.classList.add('suButton');
		  	// VerifyButton.classList.remove('blockedButton');
  		} else {
  		 	// console.log("Current OTP:", otp);
		 	// VerifyButton.classList.add('blockedButton');
		 	// VerifyButton.classList.remove('suButton');
  		}
	});

	$('.otp-box').on('keydown', function(e) {
  		if (e.key === "Backspace" && this.value === '') {
  		  $(this).prev('.otp-box').focus();
  		}
	});



	function OtpSecure(ref,resend){
		contact = document.getElementById('customer_phone').value;
		let cleaned = contact.replace(/-/g, ' ').replace(/^0/, '');

		const VerifyButton = document.getElementById('verify');
		// VerifyButton.classList.add('blockedButton');
		// VerifyButton.classList.remove('suButton');

		$(".otp-box").val(""); 
		$("#otp").val(""); 
		$('#cont').text(cleaned);
		$('#otp-timer').show();
		$('#Resend').hide();
		if(ref != '') {
			urlpath = '<?php echo  base_url() ?>Payments/OTP';
			datatoSend =  ref;
		}
		if(resend != ''){
			urlpath = '<?php echo  base_url() ?>Payments/resendOTP';
			datatoSend = resend;
		}
		$.ajax({
       		url: urlpath, 
       		type: 'POST',
       		data: { ordRef: datatoSend, contact: contact },
       		success: function(response) {
					let data = JSON.parse(response);
						const taeget = document.getElementById('otp');
						removeError(taeget);
						$('#ref').val(datatoSend);
						$("#OtpModalVerifaciton").modal("show");
						
						var TIMER_DURATION = 60;
	
						var timerInterval = setInterval(function() {

		  					TIMER_DURATION--; 
						  	$('#countdown').text(TIMER_DURATION);

						    if ( TIMER_DURATION <= 0 ) {
						        clearInterval(timerInterval);
					
								$('#otp-timer').hide();
								$('#Resend').show();
								$('#countdown').text('60'); 
								
						    }
						}, 1000);
						
       		},
       		error: function() {
       		    alert('Error contacting server.');
       		}
   		});
	}
	
	
	$("form#OTP").submit(function(e){
    	e.preventDefault(); // Prevent default page reload
		let refval = this.ref.value;
		let otpValue = this.otp.value;
		$.ajax({
       		url: '<?php echo  base_url() ?>Payments/verify', 
       		type: 'POST',
       		data: { otp: otpValue, ref: refval},
       		success: function(response) {
        			let obj = JSON.parse(response);
        			if(obj.status === 'success'){
						HTMLFormElement.prototype.submit.call(document.getElementById("payFormCcard"));
        			}else{
						$.each(obj, function(key,value){
							const target = document.getElementById(key);
							showError(target, value, "otp");
						});
					}
       		},
       		error: function() {
       		    alert('Error contacting server.');
       		}
   		});
	});

	

	//---------function for showing errors or null
	function showError(input, message, formtype) {
	  removeError(input); 
	  
	  const error = document.createElement("div"); 

	  //setting styles and message for error
	  
	  if(formtype == "main") { 
		error.style.position = "absolute";
	 	error.style.left = "29px";  
	  }
	  
	  error.className = "text-danger small";
	   
	  if(formtype == "otp"){
	   	error.classList.add("centered-error");
	  }
	   
	  error.style.color = "#f6685e" /*#f44336*/
	  error.style.width = "295px"; //295px
	  // error.style.position = "absolute";  
	  // error.style.left = "29px";          
	  error.style.letterSpacing = "1.8px";
	  error.style.paddingTop = "5px";
	  // error.style.fontWeight = "bold";
	  error.innerText = message;
	  //setting styles and message for error

	  //appending error
	  input.parentNode.appendChild(error);
	  //createElement div for error

	  // putting error design for label and input
	  const label = input.nextElementSibling;
	  label.className = "error";
	  input.classList.remove('bordernoerror');
	  input.classList.add('bordererror');
	  input.classList.add('errorglow');
	  //end
	  const next = document.getElementById("next");
	  const Sub = document.getElementById("sub");

	  Sub.classList.add('blockedButton');
	  Sub.classList.remove('suButton');

	  next.classList.add('blockedButton');
	  next.classList.remove('suButton');
	}

	function removeError(input) {
	  // removing error design for label and input
	  const label = input.nextElementSibling;
	  label.className = "noerror";
	  input.classList.remove('bordererror');
	  input.classList.add('bordernoerror');
	  //end

	  const next = input.nextElementSibling.nextElementSibling;
	  if (next && next.classList.contains("text-danger")) {
	    next.remove();
	  }
	}


	function showStep2() {

		// // var datafromform = new FormData($(this)[0]);
		let fname = document.getElementById("customer_firstName").value;
		let lname = document.getElementsByName("customer_lastName")[0].value;
		let contactnum = document.getElementsByName("customer_phone")[0].value;

		if(fname != '' && lname != '' && contactnum != ''){
    		document.getElementById('step1').style.display = 'none';
    		document.getElementById('step2').style.display = 'block';
			document.getElementById('step1instruct').style.display = 'none';
			document.getElementById('step2instruct').style.display = 'block';
			document.getElementById('progressBar').style.width = '100%';
			// const act2 = document.getElementById('act2');
			// const line = document.getElementById('line');
			// act2.classList.add('active');
			// line.classList.add('accross');
		}
  	}


	document.getElementById('customer_phone').addEventListener('input', function (e) {
	  let numbers = this.value = this.value.replace(/\D/g, '').slice(0, 13); 
	  let formatted = '';

	  if (numbers.length > 0) {
	  		formatted += numbers.substring(0, 4); // 09XX
	  }
	  if (numbers.length >= 5) {
	  		formatted += '-' + numbers.substring(4, 7); // -XXX
	  }
	  if (numbers.length >= 8) {
	  		formatted += '-' + numbers.substring(7, 11); // -XXXX
	  }
	  
	  this.value = formatted;
	});

	document.getElementById('customer_account_id').addEventListener('input', function (e) {
	  this.value = this.value.slice(0, 9); 
	});

	document.getElementById('amount').addEventListener('input', function (e) {
	//   this.value = this.value.replace(/\D/g, ''); 
	  this.value = this.value.replace(/[^0-9.]/g, '');          
	  this.value = this.value.replace(/^(\d*\.\d{0,2}).*$/, '$1'); 
	  this.value = this.value.replace(/(\..*)\./g, '$1');    
	  this.value = this.value.replace(/,/g, '').replace(/\B(?=(\d{3})+(?=\.\d*|$))/g, ',');
	});

	document.addEventListener('DOMContentLoaded', function () {
    // Step 1 listener
    const firstName = document.getElementById('customer_firstName');
    const lastName = document.getElementById('customer_lastName');
    const phone = document.getElementById('customer_phone');

	const nextBtn = document.getElementById('next');
	// const c1 = document.getElementById('c1');

		function isNumber(value) {
		  return !isNaN(Number(value));
		}

    	function checkStep1Fields() {
    	    nextBtn.disabled = !(firstName.value.trim() && lastName.value.trim() && phone.value.trim());
			
			if(!(firstName.value.trim() && lastName.value.trim() && phone.value.trim() && phone.value.length==13 && phone.value.slice(0,2)==09)){ //&& isNumber(phone.value)
				nextBtn.classList.add('blockedButton');
				nextBtn.classList.remove('suButton');
			}else{
				nextBtn.classList.add('suButton');
				nextBtn.classList.remove('blockedButton');
				// c1.classList.remove('error-circle');
			}
    	}


    firstName.addEventListener('input', checkStep1Fields);
    lastName.addEventListener('input', checkStep1Fields);
	phone.addEventListener('input', checkStep1Fields);

    nextBtn.addEventListener('click', function () {
        attachListenersForStep2();
    });

    // Step 2 setup
    function attachListenersForStep2() {
        const acc = document.getElementById('customer_account_id');
        const amount = document.getElementById('amount');
		const submitBtn = document.getElementById('sub');
		// const policy = document.getElementById('clpolicy');

		function isNumber(value) {
		  return !isNaN(Number(value));
		}

		function checkStep2Fields() {
			// console.log(policy.checked);
            submitBtn.disabled = !(acc.value.trim() && amount.value.trim());
			if(!(acc.value.trim() && isNumber(acc.value) && acc.value.length==9 && amount.value.trim() && amount.value.slice(0, 1) != 0 && amount.value.slice(0,1) != '.')){ // && policy.checked
				submitBtn.classList.add('blockedButton');
				submitBtn.classList.remove('suButton');
			}else{
				submitBtn.classList.add('suButton');
				submitBtn.classList.remove('blockedButton');
			}
        }

        acc.addEventListener('input', checkStep2Fields);
        amount.addEventListener('input', checkStep2Fields);
		// policy.addEventListener('click', checkStep2Fields);
        // Initial check (in case autofill or back navigation)
        checkStep2Fields();

    }

    // Initial check
    checkStep1Fields();
	});


	function goBack(){
		document.getElementById('step1').style.display = 'block';
    	document.getElementById('step2').style.display = 'none';
		document.getElementById('step1instruct').style.display = 'block';
		document.getElementById('step2instruct').style.display = 'none';
		document.getElementById('progressBar').style.width = '50%';
		// const act1 = document.getElementById('act1');
		// const act2 = document.getElementById('act2');
		// const line = document.getElementById('line');
		// act1.classList.add('active');
		// act2.classList.remove('active');
		// line.classList.remove('accross');

		const hasError = document.querySelector('#step1 .error') !== null;
		const nextBtn = document.getElementById('next');
		if (hasError) {
			nextBtn.classList.add('blockedButton');
			nextBtn.classList.remove('suButton');
		}else{
			nextBtn.classList.remove('blockedButton');
			nextBtn.classList.add('suButton');
		}
	}

	  function validate(field){
		
		//conditions
		var  phone = (field.value.length!=13 || field.value.slice(0, 2) != 09 && field.value.length == 13);
		var  acc = (!/^\d+$/.test(field.value) || field.value.length!=9);
		var  amount = (field.value.slice(0, 1) == 0 || field.value.slice(0, 1) == ".");
		var  fname = false;
		var  lname = false;


		//label		
		const label = field.nextElementSibling;
		
		// myBlock:{
		if(field.id == "customer_phone"){
			var condition = phone;
			var message = "Invalid mobile number";
			// var cerror = document.getElementById('c1');
		}else if(field.id == "customer_account_id"){
			var condition = acc;
			var message = "Invalid account number";
			// var cerror = document.getElementById('c2');
		}else if(field.id == "amount"){
			var condition = amount;
			var message = "Invalid amount";
			// var cerror = document.getElementById('c2');
		}else if(field.id == "customer_firstName"){
			var condition = fname;
			var message = "Invalid first name";
			// var cerror = document.getElementById('c1');
		}else if(field.id == "customer_lastName"){
			var condition = lname;
			var message = "Invalid last name";
			// var cerror = document.getElementById('c1');
		}
		// else if(test.id == "clpolicy"){
		// 	break myBlock;
		// }

		const desLabel = label;

		if(condition){
		  removeError(field); 
		  const error = document.createElement("div");
	 	  error.className            = "text-danger small";
		  error.style.color          = "#f6685e" /*#f44336*/
	 	  error.innerText            = message;
	 	  error.style.width          = "295px";
	 	  error.style.position       = "absolute";
	 	  error.style.left           = "29px";  
	 	  error.style.letterSpacing  = "1.8px";
	 	  error.style.paddingTop     = "5px";
	 	  field.parentNode.appendChild(error);

		  desLabel.classList.add("error");
		  //cerror.classList.add("error-circle");
		  field.classList.add("bordererror");
		  field.classList.add("errorglow");
		}else{
		  removeError(field); 
		  desLabel.classList.add("noerror");
		  //cerror.classList.remove("error-circle");
		  field.classList.add("bordernoerror");
		  field.classList.remove("errorglow");
		}
		}
    	//   return false;
    	// }
	// } // end for myBlock


	const form = document.getElementById('payFormCcard');
	const inputs = form.querySelectorAll('input');
	
	inputs.forEach(input => {
	  input.addEventListener('input', function () {
		validate(this); 
	  });
	});


	window.addEventListener("load", function() {
	  const pageHeight = document.body.scrollHeight;
	  const windowHeight = window.innerHeight;
	  const scrollTo = ((pageHeight - windowHeight) / 2)-210;

	  window.scrollTo({
	    top: scrollTo,
	    behavior: "smooth"
	  });
	});
</script>