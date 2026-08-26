<script type="text/javascript">
$(function(){

  $('.panel-title').click( function() {
    $(this).css('color', 'grey');
      if ($(this).hasClass('collapsed')) {
        $('.panel-title').not(this).each(function(){
          $(this).css('color', 'grey');
        });
        $(this).css('color', '#0046b0');
      }
  });

  $('.link').click(function(e){
    e.preventDefault();
    var content = $(this).attr('rel');
    // console.log(content);
    $('.active').removeClass('active');
    $(this).addClass('active');
    $('.content').hide();
    $('#'+content).show();
    $('.hidden').removeClass('hidden');
    $(this).parents('li').addClass('active');
});

  // $('.onlinepayment').on('click',function(){
  // 	$('.onlinepayment').removeClass('hidden');
  //   $('.onlinepayment').addClass('active');
  //   $('.otherpaymentcenter').removeClass('active');
  //   $('.otherpaymentcenter').addClass('hidden');
  //   $('.digitalpartners').addClass('hidden');
  //   $('.digitalpartners').removeClass('active');
  //   $('.overthecounter').addClass('hidden');
  //   $('.overthecounter').removeClass('active');
    
  // });

  // $('.otherpaymentcenter').on('click',function(){
  // 	$('.otherpaymentcenter').removeClass('hidden');
  //   $('.otherpaymentcenter').addClass('active');
  // 	$('.onlinepayment').addClass('hidden');
  //   $('.onlinepayment').removeClass('active');
  //   $('.digitalpartners').addClass('hidden');
  //   $('.digitalpartners').removeClass('active');
  //   $('.overthecounter').addClass('hidden');
  //   $('.overthecounter').removeClass('active');
  // });

  // $('.digitalpartners').on('click',function(){
  // 	$('.otherpaymentcenter').addClass('hidden');
  //   $('.otherpaymentcenter').removeClass('active');
  // 	$('.onlinepayment').addClass('hidden');
  //   $('.onlinepayment').removeClass('active');
  //   $('.digitalpartners').addClass('active');
  //   $('.digitalpartners').removeClass('hidden');
  //   $('.overthecounter').addClass('hidden');
  //   $('.overthecounter').removeClass('active');
    
  // });


  // $('.overthecounter').on('click',function(){
  //   $('.overthecounter').removeClass('hidden');
  //   $('.overthecounter').addClass('active');
  // 	$('.onlinepayment').addClass('hidden');
  //   $('.onlinepayment').removeClass('active');
  //   $('.digitalpartners').addClass('hidden');
  //   $('.digitalpartners').removeClass('active');
  //   $('.otherpaymentcenter').addClass('hidden');
  //   $('.otherpaymentcenter').removeClass('active');
  // });

});


	$("form#payFormCcard").submit(function(e){
    // console.log("testing");
		e.preventDefault();
		var datafromform = new FormData($(this)[0]);
		
		//   document.getElementById("loader").style.display = "block"; // added today 20
		  setTimeout(function(){  // added today 20
		    document.getElementById("loader").style.display = "block"; }, 500);  // added today 20
		// console.log(datafromform);
		// let customer_account_id = document.getElementsByName("customer_account_id")[0].value;
		// let currCode            = document.getElementsByName("currCode")[0].value;
		// let payType             = document.getElementsByName("payType")[0].value;
		// let payMethod           = document.getElementsByName("payMethod")[0].value;
		// let merchantId          = document.getElementsByName("merchantId")[0].value;
		// let amount              = document.getElementsByName("amount")[0].value;

		$.ajax({
                type: 'ajax',
                method: 'post',
                async: false,
                url: '<?php echo  base_url() ?>Payments/securedata',
                // data: {
				// 	   customer_account_id: customer_account_id, 
				// 	   currCode : currCode,
				// 	   payType: payType,
				// 	   payMethod: payMethod, 
				// 	   merchantId : merchantId,
				// 	   amount: amount, 
				// 	//    orderRef: orderRef, 
				// 	//    test: test
				// 	  },
				data: datafromform,
				contentType: false,
	            processData: false,
                // dataType: 'json',
                success: function(output){
					var obj = $.parseJSON(output);
					$.each(obj, function(key,value){
						if(!value && key!=='secureHash' && key!=='orderRef' && key !== 'merchantId' && key !== 'currCode' && key !== 'mpsMode' && key !== 'payType' && key !== 'lang' && key !== 'payMethod' && key !== 'successUrl' && key !== 'failUrl' && key !== 'cancelUrl' ){
							const target = document.getElementById(key);
							// console.log(target);
							removeError(target);
                    	    //alert(html);
                    	}else if(value && key!=='secureHash' && key!=='orderRef' && key !== 'merchantId' && key !== 'currCode' && key !== 'mpsMode' && key !== 'payType' && key !== 'lang' && key !== 'payMethod'  && key !== 'payMethod' && key !== 'successUrl' && key !== 'failUrl' && key !== 'cancelUrl'){
                    	    //alert(key);
                    	    // $('#'+key).addClass('has-error has-feedback');
                    	    // $('#'+key).attr('data-content',value);
							const target = document.getElementById(key);
							showError(target, value, 'main');

							const step1 = document.getElementById("step1");
							const step2 = document.getElementById("step2");
	  						const hasError = step1.querySelector("label.error, div.error");
							const hasError2 = step2.querySelector("label.error, div.error");
							// console.log(hasError2);
	  						// if (hasError) {
	  						//   const stepCircle = document.querySelector("#act1 .circle");
	  						//   stepCircle.classList.add("error-circle");
	  						// }
							// if (hasError2) {
	  						//   const stepCircle = document.querySelector("#act2 .circle");
	  						//   stepCircle.classList.add("error-circle");
	  						// }
                    	}
						else if(key==='secureHash' || key==='orderRef' || key === 'merchantId' || key === 'currCode' || key === 'mpsMode' || key === 'payType' || key === 'lang' || key === 'payMethod'  || key !== 'payMethod' ){ //|| key === 'successUrl' || key === 'failUrl' || key === 'cancelUrl' 
							document.getElementsByName(key)[0].value = value;
							// console.log(key);
							if(key==='orderRef' && value!=''){
								// console.log(key);
                // console.log(value);
								OtpSecure(value,"");

								// HTMLFormElement.prototype.submit.call(document.getElementById("payFormCcard"));
							}
						}
						//document.getElementById("loader").style.display = "none";  // added today 20
					});					
                }
            });
	});

	// $('.otp-box').on('keyup', function(e) {
	// 	console.log("working");
	//   if (this.value.length === 1) {
	//     $(this).next('.otp-box').focus();
	//   } else if (e.key === "Backspace") {
	//     $(this).prev('.otp-box').focus();
	//   }
	// });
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
		  	VerifyButton.classList.add('suButton');
		  	VerifyButton.classList.remove('blockedButton');
  		} else {
  		 	// console.log("Current OTP:", otp);
		 	VerifyButton.classList.add('blockedButton');
		 	VerifyButton.classList.remove('suButton');
  		}
	});

	$('.otp-box').on('keydown', function(e) {
  	if (e.key === "Backspace" && this.value === '') {
  	  $(this).prev('.otp-box').focus();
  	}
	});

	// // Collect OTP on Verify
	// $('#verifyOtpBtn').click(function() {
	//   var otp = '';
	//   $('.otp-box').each(function() {
	//     otp += $(this).val();
	//   });

	//   if (otp.length !== 6 || isNaN(otp)) {
	//     $('#otpMessage').show().text("Please enter a valid 6-digit code.");
	//   } else {
	//     $('#otpMessage').hide();

	//   }
	// });


	function OtpSecure(ref,resend){
		// console.log(ref);
		// '<?php echo  base_url() ?>Payments/OTP'
		contact = document.getElementById('customer_phone').value;
		let cleaned = contact.replace(/-/g, ' ').replace(/^0/, '');

		const VerifyButton = document.getElementById('verify');
		VerifyButton.classList.add('blockedButton');
		VerifyButton.classList.remove('suButton');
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
		// console.log(datatoSend);
		$.ajax({
       		url: urlpath, 
       		type: 'POST',
       		data: { ordRef: datatoSend, contact: contact },
       		success: function(response) {
					let data = JSON.parse(response);
					// console.log(response);
       		    	// if (response === 'Success') {
       		    	    // alert('OTP sent to your email.');
						// window.location.href = 'http://192.168.1.147/payments/verification';
	
						// alert('OTP CODE : '+data.otp);
						const taeget = document.getElementById('otp');
						removeError(taeget);
						$('#ref').val(datatoSend);
						$("#OtpModalVerifaciton").modal("show");


						// $('#countdown').text(contact); 

						// let timeLeft = 60; 
						// let timer = setInterval(function() {
						//   timeLeft--;
						//   $('#countdown').text(timeLeft);
						
						//   if (timeLeft <= 0) {
						//     clearInterval(timer);
						//     $('#otp-timer').text("You can resend now.");
						//     $('#resendBtn').css({ "pointer-events": "auto", "opacity": "1" });
						//   }
						// }, 1000);
						//---------testing
						var TIMER_DURATION = 60;
	
						var timerInterval = setInterval(function() {

		  					TIMER_DURATION--; 
						  	$('#countdown').text(TIMER_DURATION); //countdown updater

						    if ( TIMER_DURATION <= 0 ) {
						        clearInterval(timerInterval);
							 
							
						        // Test: log to console instead of triggering controller
								$('#otp-timer').hide();
								$('#Resend').show();
								$('#countdown').text('60'); 
						        // console.log('Timer finished! OTP would be expired now.');
								update(data.otp, datatoSend);
						    }
						}, 1000);
						//---------testing
       		    	// } else {
       		    	//     alert('Failed to send OTP.');
       		    	// }
       		},
       		error: function() {
       		    alert('Error contacting server.');
       		}
   		});
		// console.log("testOTPfunction");
	}

	function update(code, ref){
		$.ajax({
       		url: '<?php echo  base_url() ?>Payments/ExpiredOTP', 
       		type: 'POST',
       		data: { code: code, ref: ref},
       		success: function(response) {
					// let data = JSON.parse(response);
					// console.log(response);
				},
       		error: function() {
       		    alert('Error contacting server.');
       		}
   		});
	}

	$("form#OTP").submit(function(e){
		// console.log(this.otp.value);
    	e.preventDefault(); // Prevent default page reload
    	// alert('User clicked submit!');
		let refval = this.ref.value;
		let otpValue = this.otp.value;
		// console.log(otpValue);
		$.ajax({
       		url: '<?php echo  base_url() ?>Payments/verify', 
       		type: 'POST',
       		data: { otp: otpValue, ref: refval},
       		success: function(response) {
        			let obj = JSON.parse(response);
					 console.log(obj.status);
        			if(obj.status === 'success'){
            			// console.log("code verified");
						HTMLFormElement.prototype.submit.call(document.getElementById("payFormCcard"));
        			}else{
						$.each(obj, function(key,value){
							const target = document.getElementById(key);
							showError(target, value, "otp");
							// console.log(test.message);
						});
						// let value = test["otp"]; 
						// showError(test["otp"],value)
					}
       		},
       		error: function() {
       		    alert('Error contacting server.');
       		}
   		});
    	// You can now get the value and send via AJAX
    	// let otpValue = this.otp.value;
    	// console.log(otpValue);
	});


  //ada subsmission
  	$("form#ada").submit(function(e){
      // console.log("testing");
  		e.preventDefault();
  		var datafromform = new FormData($(this)[0]);
  		// console.log(datafromform);
  		$.ajax({
          type: 'ajax',
          method: 'post',
          async: false,
          url: '<?php echo  base_url() ?>Ada/adasubmission',
  				data: datafromform,
  				contentType: false,
  	      processData: false,
          // dataType: 'json',
          success: function(output){
            //   alert(output);
              		var obj = $.parseJSON(output);
					    if (obj.reload_page) {
    					    window.location.href = obj.reload_page;         // this works
    					    return;
    					}
					    $.each(obj, function(key,value){

					    		const target = document.getElementById(key);
							if(value){
					    			showError(target, value, 'main');
							}


              
              })}
        });
  	});



	//---------function for showing errors or null
	function showError(input, message, formtype) {
	  removeError(input); 
	  
	  //createElement div for error
		//setting error variable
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
    // console.log(label);
	//   console.log(input);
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

	

		// $.ajax({
        //         type: 'ajax',
        //         method: 'post',
        //         async: false,
        //         url: '<?php echo  base_url() ?>Paymentstest/verifyStep1',
		// 		// data: datafromform,
		// 		data: {
		// 			   Fname: fname, 
		// 			   Lname : lname,
		// 			   Contact: contactnum,
		// 			  },
		// 		contentType: false,
	    //         processData: false,
        //         // dataType: 'json',
        //         success: function(output){
		// 			// console.log(fname);
        //         }
        //     });




    // Optionally: validate Step 1 before proceeding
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

	// document.addEventListener('DOMContentLoaded', function () {
    // var fields = ['customer_firstName', 'customer_lastName', 'customer_phone'];
	// var nextBtn = document.getElementById('next');
	// let deter = document.getElementById("step1");
	// if(window.getComputedStyle(deter).display === 'none'){
	// 	var fields = ['customer_account_id', 'amount'];
	// 	var nextBtn = document.getElementById('sub');
	// }


    // function checkFields() {
    //     let allFilled = fields.every(id => {
    //         const input = document.getElementById(id);
    //         return input && input.value.trim() !== '';
    //     });
	// 	console.log(deter);
    //     nextBtn.disabled = !allFilled;
	// 	if(!allFilled){
	// 	nextBtn.classList.add('blockedButton');
	// 	nextBtn.classList.remove('suButton');
	// 	}else{
	// 	nextBtn.classList.add('suButton');
	// 	nextBtn.classList.remove('blockedButton');
	// 	}
    // }

    // fields.forEach(id => {
    //     const input = document.getElementById(id);
    //     if (input) {
    //         input.addEventListener('input', checkFields);
    //     }
    // });
	// });

	document.getElementById('customer_phone').addEventListener('input', function (e) {
	  let numbers = this.value = this.value.replace(/\D/g, '').slice(0, 13); // keep only digits, max 11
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
	  this.value = this.value.slice(0, 9); // keep only digits, max 9
	});

	document.getElementById('amount').addEventListener('input', function (e) {
	//   this.value = this.value.replace(/\D/g, ''); // keep only digits
	  this.value = this.value.replace(/[^0-9.]/g, '');           // remove anything not digit or dot
	  this.value = this.value.replace(/^(\d*\.\d{0,2}).*$/, '$1'); // limit to 2 decimal places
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
        // document.getElementById('step1').style.display = 'none';
        // document.getElementById('step2').style.display = 'block';
        // Activate step 2 listeners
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




	//for showing errors while user inputs
	//======validation contact phone=============//
	// function validatePhoneNumber(test){
	// 	const accountNo = test.value;
	// 	const testing = document.getElementById("phone");
	// 	// if (!/^\d+$/.test(accountNo)) { // Check if only digits
    // 	//   alert('Account number must contain only digits.');
	// 	if(accountNo.length!=11 || accountNo.slice(0, 2) != 09 && accountNo.length == 11){
	// 	  removeError(test); 
	// 	  const error = document.createElement("div");
	//  	  error.className = "text-danger small";
	//  	  error.innerText = 'Invalid mobile number';
	//  	  error.style.width = "295px";
	//  	  error.style.position = "absolute";
	//  	  error.style.left = "29px";  
	//  	  error.style.letterSpacing = "1.8px";
	//  	  error.style.paddingTop = "5px";
	//  	  test.parentNode.appendChild(error);

	// 	   testing.classList.add("error");
	// 	}else{
	// 	  removeError(test); 
	// 	  testing.classList.add("noerror");
	// 	}
    // 	//   return false;
    // 	// }
	// }

	// document.getElementById('customer_phone').addEventListener('input', function () {
    // 	validatePhoneNumber(this); // Validate account number as the user types
  	// });


		document.getElementById('card_number').addEventListener('input', function (e) {
	  			let numbers = this.value = this.value.replace(/\D/g, '').slice(0, 20); // keep only digits, max 11
	  			let formatted = '';

	  			if (numbers.length > 0) {
	  					formatted += numbers.substring(0, 4); // 09XX
	  			}
	  			if (numbers.length >= 5) {
	  					formatted += ' ' + numbers.substring(4, 8); // -XXX
	  			}
	  			if (numbers.length >= 8) {
	  					formatted += ' ' + numbers.substring(8, 12); // -XXXX
	  			}
				if (numbers.length >= 8) {
	  					formatted += ' ' + numbers.substring(12, 16); // -XXXX
	  			}
			
	  			this.value = formatted;
		});

		document.getElementById('account_number').addEventListener('input', function (e) {
	  			let numbers = this.value = this.value.replace(/\D/g, '').slice(0, 9); // keep only digits, max 11
		});

		document.getElementById('card_expiry').addEventListener('input', function (e) {
				  	// keep digits only
					// console.log("test");
    				let v = this.value.replace(/\D/g, '').slice(0, 4);
				
    				// auto add slash
    				if (v.length >= 3) {
    				    v = v.slice(0, 2) + '/' + v.slice(2);
    				}
				
    				this.value = v;
		});



	  function validate(field){
		
		//conditions
		var  phone = (field.value.length!=13 || field.value.slice(0, 2) != 09 && field.value.length == 13);
		var  acc = (!/^\d+$/.test(field.value) || field.value.length!=9);
		var  amount = (field.value.slice(0, 1) == 0 || field.value.slice(0, 1) == ".");
		var  fname = false;
		var  lname = false;
		var  cardnum = !/^\d{4}( \d{4}){3}$/.test(field.value);
		var  accnumber = (!/^\d+$/.test(field.value) ||  field.value.length!=9 ); //field.value.length!=19 &&
		var  expiry = !/^(0[1-9]|1[0-2])\/\d{2}$/.test(field.value);

		// console.log(field);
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
 		// myBlock ada:{
	  else if(field.id == "card_number"){
			var condition = cardnum;
			var message = "Invalid card number";
			// var cerror = document.getElementById('c2');
    }else if(field.id == "account_name"){
			var condition = fname;
			var message = "Invalid first name";
			// var cerror = document.getElementById('c1');
		}else if(field.id == "card_expiry"){
			var condition = expiry;
			var message = "Invalid expiry date";
			// var cerror = document.getElementById('c2');
		}else if(field.id == "account_number"){
			var condition = accnumber;
			var message = "Invalid account number";
			// var cerror = document.getElementById('c2');
		}
		// else if(test.id == "clpolicy"){
		// 	break myBlock;
		// }
		// else if(test.id == "clpolicy"){
		// 	break myBlock;
		// }

		const desLabel = label;
    // console.log(condition);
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
		  field.classList.add("bordererror");
		  field.classList.add("errorglow");
		//   cerror.classList.add("error-circle");
		}else{
		  removeError(field); 
		  desLabel.classList.add("noerror");
		  field.classList.add("bordernoerror");
		  field.classList.remove("errorglow");
		//   cerror.classList.remove("error-circle");
		}
		}
    	//   return false;
    	// }
	// } // end for myBlock

  // if you want to validate every form use this class
document.querySelectorAll('.validate-form').forEach(form => {
  const inputs = form.querySelectorAll('input');
  inputs.forEach(input => {
     if (input.type === 'checkbox') return;
    input.addEventListener('input', function () {
      checkSubmitState();
      validate(this);
    });
  });
});

//validation only for payment form
	// const form = document.getElementById('payFormCcard');
	// const inputs = form.querySelectorAll('input');
	
	// inputs.forEach(input => {
	//   input.addEventListener('input', function () {
	// 	validate(this); // Call your function for each input
	//   });
	// });

  //uncomment this for auto scroll to payments options
	// window.addEventListener("load", function() {
	//   const pageHeight = document.body.scrollHeight;
	//   const windowHeight = window.innerHeight;
	//   const scrollTo = ((pageHeight - windowHeight) / 2)-210; //210

	//   window.scrollTo({
	//     top: scrollTo,
	//     behavior: "smooth"
	//   });

	// });
	
	//======validation contact phone=============//
	//for showing errors while user inputs
	//---------function for showing errors or nulls

	// $(document).on('click','.glyphico	n-wrench', function(){
	// 	// var test   = $("#amount").val();
	// 	// console.log(test);
	// });

// $(document).ready(function(){
//    //-----------------------------------form/input controls--------------------------------//
//    $('[data-toggle="popover"]').popover({ trigger: 'focus',placement: 'auto', delay: {show: 100, hide: 100}});
//    $(document).on('input','[data-content]', function(){
//         $(this).removeClass('has-error').removeClass('has-feedback');
//         $(this).attr('data-content',null);
//         $(this).popover('hide');
//    });
//    $('[type="file"]').change(function(){
//        // alert('#'+this.id' ~ [type="text"]');
//         $(this).siblings().removeClass('has-error').removeClass('has-feedback');
//         $(this).siblings().attr('data-content',null);
//         $(this).siblings().popover('hide');
//    });
//     //-----------------------------------form/input controls--------------------------------//
// });

//animation
document.addEventListener("DOMContentLoaded", function() {
  const elements = document.querySelectorAll('.fade-in-up');
  // console.log(elements);
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if(entry.isIntersecting) {
        entry.target.classList.add('visible'); // trigger animation
        observer.unobserve(entry.target);      // optional: animate only once
      }
    });
  }, { threshold: 0.1 });

  elements.forEach(el => observer.observe(el));
});




let agreed = false;
let privacyClicked = false;


$('#dprivacy').on('change', function(event){
    if ($(this).is(':checked')) {
		agreed= true;
    // console.log("test");
    } else {
		agreed= false;
    }
	checkSubmitState();
});

$('#dataprivacy').on('click', function () {
    // if (agreed) {
        privacyClicked = true;
        // console.log("test");
        checkSubmitState();
    // }
});


function checkSubmitState() {
    // if () {
    //     $('#submit_btn')
    //         .removeClass('blockedButton')
    //         .prop('disabled', false);
    // } else {
    //     $('#submit_btn')
    //         .addClass('blockedButton')
    //         .prop('disabled', true);
    // }


    let accnum      = document.getElementById("account_number");
    let accname     = document.getElementById("account_name");
    let cardnumber  = document.getElementById("card_number");
    let carexpiry   = document.getElementById("card_expiry");

    const submitBtn = document.getElementById('adasubmit');
    // submitBtn.disabled = !(acc.value.trim() && amount.value.trim());
	  if(!(agreed && privacyClicked && accnum.value && accname.value && cardnumber.value && carexpiry.value)){ // && policy.checked
	  	submitBtn.classList.add('blockedButton');
	  	submitBtn.classList.remove('suButton');
	  }else{
	  	submitBtn.classList.add('suButton');
	  	submitBtn.classList.remove('blockedButton');
	  }


}


//scroll down view more
const btn = document.getElementById('viewMoreBtn');
const extraCards = document.querySelectorAll('.bank-card.extra');

btn.addEventListener('click', () => {
    // Check if at least one extra card is hidden
    const anyHidden = Array.from(extraCards).some(card => window.getComputedStyle(card).display === 'none');

    if (anyHidden) {
        // Show all hidden cards
        extraCards.forEach(card => card.style.display = 'flex');
        btn.textContent = 'View Less';

        // Scroll to the last card smoothly
        setTimeout(() => {
            extraCards[extraCards.length - 1].scrollIntoView({ behavior: 'smooth', block: 'end' });
        }, 50);

    } else {
        // Hide all extra cards
        extraCards.forEach(card => card.style.display = 'none');
        btn.textContent = 'View More';
    }
});


// const btn = document.getElementById('viewMoreBtn');
// const extraCards = document.querySelectorAll('.bank-card.extra');

// btn.addEventListener('click', () => {
//     extraCards.forEach(card => {
//         card.style.display = card.style.display === 'flex' ? 'none' : 'flex';
//     });

//     // toggle button text
//     btn.textContent = btn.textContent === 'View More' ? 'View Less' : 'View More';
// });




	//   function validate(field){
		
	// 	//conditions
	// 	var  phone = (field.value.length!=13 || field.value.slice(0, 2) != 09 && field.value.length == 13);
	// 	var  acc = (!/^\d+$/.test(field.value) || field.value.length!=9);
	// 	var  amount = (field.value.slice(0, 1) == 0 || field.value.slice(0, 1) == ".");
	// 	var  fname = false;
	// 	var  lname = false;


	// 	//label		
	// 	const label = field.nextElementSibling;
		
	// 	// myBlock:{
	// 	if(field.id == "customer_phone"){
	// 		var condition = phone;
	// 		var message = "Invalid mobile number";
	// 		// var cerror = document.getElementById('c1');
	// 	}else if(field.id == "card_expiry"){
	// 		var condition = acc;
	// 		var message = "Invalid account number";
	// 		// var cerror = document.getElementById('c2');
	// 	}else if(field.id == "amount"){
	// 		var condition = amount;
	// 		var message = "Invalid amount";
	// 		// var cerror = document.getElementById('c2');
	// 	}else if(field.id == "customer_firstName"){
	// 		var condition = fname;
	// 		var message = "Invalid first name";
	// 		// var cerror = document.getElementById('c1');
	// 	}else if(field.id == "customer_lastName"){
	// 		var condition = lname;
	// 		var message = "Invalid last name";
	// 		// var cerror = document.getElementById('c1');
	// 	}		else if(field.id == "card_number"){
	// 		var condition = acc;
	// 		var message = "Invalid account number";
	// 		// var cerror = document.getElementById('c2');
	// 	}
	// 	// else if(test.id == "clpolicy"){
	// 	// 	break myBlock;
	// 	// }

	// 	const desLabel = label;

	// 	if(condition){
	// 	  removeError(field); 
	// 	  const error = document.createElement("div");
	//  	  error.className            = "text-danger small";
	// 	  error.style.color          = "#f6685e" /*#f44336*/
	//  	  error.innerText            = message;
	//  	  error.style.width          = "295px";
	//  	  error.style.position       = "absolute";
	//  	  error.style.left           = "29px";  
	//  	  error.style.letterSpacing  = "1.8px";
	//  	  error.style.paddingTop     = "5px";
	//  	  field.parentNode.appendChild(error);

	// 	  desLabel.classList.add("error");
	// 	  field.classList.add("bordererror");
	// 	  field.classList.add("errorglow");
	// 	//   cerror.classList.add("error-circle");
	// 	}else{
	// 	  removeError(field); 
	// 	  desLabel.classList.add("noerror");
	// 	  field.classList.add("bordernoerror");
	// 	  field.classList.remove("errorglow");
	// 	//   cerror.classList.remove("error-circle");
	// 	}

	// 	}
  //   	//   return false;
  //   	// }
	// // } // end for myBlock


	// const form = document.getElementById('ada');
	// const inputs = form.querySelectorAll('input');
	
	// inputs.forEach(input => {
	//   input.addEventListener('input', function () {
	// 	validate(this); // Call your function for each input
	//   });
	// });












</script>