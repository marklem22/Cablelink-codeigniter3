<?php 
class Payments extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Payments_model','payment');
		$this->data = array(
			'css'=>array('payments'),
			'content'=>'view_payments',
			'javascript'=>'js/js_payments',
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;
		$this->load->view('includes/template',$data);

	}


	function success(){
		
		$data=$this->data;
		$data['css']=array('survey_success');
		$data['content']='includes/payments/success';
		$data['javascript']='js/js_survey';
		$this->load->view('includes/template',$data);

	}

	function failed(){
		
		$data=$this->data;
		$data['css']=array('survey_success');
		$data['content']='includes/payments/failed';
		$data['javascript']='js/js_survey';
		$this->load->view('includes/template',$data);

	}

	function cancel(){
		
		$data=$this->data;
		$data['css']=array('survey_success');
		$data['content']='includes/payments/cancel';
		$data['javascript']='js/js_survey';
		$this->load->view('includes/template',$data);
	}



	//data feed handling
	function status(){

		// $src = $this->input->get('src');
		// $prc = $this->input->get('prc');
		// $cur = $this->input->get('Cur');
		// $payerAuth = $this->input->get('payerAuth');

		$success = $this->input->post('successcode');
		$payref  = $this->input->post('PayRef');
		$ref     = $this->input->post('Ref');
		$holder  = $this->input->post('Holder');
		$amount  = $this->input->post('Amt');
		$payMethod  = $this->input->post('payMethod');

		echo "OK";

		$status = "";
		if($success == 0) $status = "Success";
		if($success == 1) $status = "Failed";
		if($success == 2) $status = "Pending";
		if($success >  2) $status = "Error";

		if($success!='' && $success == 0 || $success == 1 || $success == 2){
			$compareMerRef = $this->payment->merchantref($ref); //fetch result from model
			
			// if($compareMerRef == 'true' && $compareMerRef !=''){
			if($compareMerRef == $ref){				
	
				$datatosave = array(    
						'Status'         => $status,
						'PayRef'         => $payref,
						'PayMethod'      => $payMethod
				);

				$reftoUpdt = array(
					    'MerchRef'    => $ref, 
				);	
				$this->payment->statusupdate($datatosave, $reftoUpdt); //savedata
				// $result = $this->payment->statusupdate($datatosave, $reftoUpdt); //savedata

				// if($result === false){
				// 	$url = 'https://www.pesopay.com/b2c2/eng/merchant/api/orderApi.jsp';
				// 	$postData = [
				// 	    'merchantId' => '18161784',
				// 	    'loginId' => 'aPcABLELINK6726'
				// 		'password' => 'mmK69tGHQd5CFMbT',
				// 	    'payRef' => $payref,
				// 		'actionType' => 'Void',
				// 	    'amount' => $amount
				// 	];

				// 	$ch = curl_init($url);
				// 	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				// 	curl_setopt($ch, CURLOPT_POST, true);
				// 	curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

				// 	$result = curl_exec($ch);
				// 	curl_close($ch);

				// $datatosave = array(    
				// 	     'Status'     => $this->input->post('orderStatus');
				// );

				// $reftoUpdt = array(
				// 		'MerchRef'    => $ref, 
				// );	
				// 	$this->payment->statusupdate($datatosave, $reftoUpdt);

				// }
			}
		}
		// else{ // incase of error in the system
		// 	if($compareMerRef == 'true' && $compareMerRef !=''){
		// 		$datatosave = array(    
		// 				'Status'    => "Void",
		// 				'PayRef'    => ""
		// 		);
		// 		$this->payment->status($datatosave); //savedata
		// 	}
		// }
	}



	// function verifyStep1(){
	// 	$saveupdate = true;
	// 	echo json_encode($saveupdate);
	// }

	function alpha_nonly_space($str){
		if (!preg_match('/^[a-zA-Z\s]+$/', $str)){
			return FALSE;
		} 
		return TRUE;
	}


	function ExactContanctNumLength($str){
		if(strlen($str) !== 13){	
			return FALSE;
		}
		return TRUE;
	}

	//added june 20
	function ExactMerchIdLength($str){
		if(strlen($str) !== 8){	
			return FALSE;
		}
		return TRUE;
	}

	function ExactOrderRefLength($str){
		if(strlen($str) !== 23){	
			return FALSE;
		}
		return TRUE;
	}

	function ExactCodeLength($str){
		if(strlen($str) !== 3){	
			return FALSE;
		}
		return TRUE;
	}

	function ExactSettingLength($str){
		if(strlen($str) !== 1){	
			return FALSE;
		}
		return TRUE;
	} //end of add

	public function blocksqlinjection($str) {
			// Basic SQL keywords and injection patterns
			// $str = $this->input->post('customer_firstName'); 
			// $str1 = $this->input->post('customer_lastName'); 
			$pattern = '/\b(select|delete|insert|update|drop|alter|truncate|union|--|#|\/\*|\*\/|;|cname|XOR|curl|nslookup|exec|concat|sleep|benchmark|echo|system|passthru|shell_exec)\b|(&|\||\$\(|\`)|(\bor\b.+\=)|(\band\b.+\=)|(\b1\s*=\s*1\b)/i';

			if (preg_match($pattern, $str)) {
				return FALSE;
			}
			// if (preg_match($pattern, $str1)) {
			// 	return FALSE;
			// }
			return TRUE;
	}

	function validateAccountNo($str){
		$result = $this->payment->getAccount($str);
		if($result != '' && $result == $str && $result !='Null'){
			return TRUE;
		}
		if($result == 'Null'){
			return FALSE;
		}
		// echo $result;
	}

	function IsNumeric($str){
		if(!is_numeric($str)){	
			return FALSE;
		}
		return TRUE;
	}

	function ExactLength($str){
		if(strlen($str) !== 9){	
			return FALSE;
		}
		return TRUE;
	}



//--------------------------------------------OTP----------------------------------------------//
//----------------------------------- OTP validation functions --------------------------------//
	//|-------------------------------- Check OTP if Existing --------------------------------|//  
	function OTPExists(){
        // Check if OTP exists
		// $stored_otp = $this->session->userdata('otp');
		$input_otp  = $this->input->post('otp');
		$ref        = $this->input->post('ref');
		$stored_otp = $this->payment->checkMatchedOTP($ref,$input_otp);
        if (!$stored_otp) {
            // echo json_encode(['status' => 'error', 'message' => 'No OTP found. Please request a new one.']);
            return FALSE;
        }
		return TRUE;
	}
	//|---------------------------------------------------------------------------------------|//
	//|--------------------------------- Check if time exceeded ------------------------------|//
	function checkExpired(){
        	// Check expiry (60 seconds)
			$ref        = $this->input->post('ref');
			// $stored_otp = $this->session->userdata('otp');
			$input_otp  = $this->input->post('otp');
			$stored_otp = $this->payment->checkMatchedOTP($ref,$input_otp);
        	$otp_time   = $this->session->userdata('otp_time');
        	if (time() - $otp_time > 60) {
        	    // echo json_encode(['status' => 'error', 'message' => 'OTP expired. Please request again.']);
				$update = array(
					'OTPCODE'   	 => $stored_otp,
					'MerchantRef'    => $ref,
					'Verification'   => "Expired",
				);
				$success = array (
					'status' => 'expired'
				);
				$result = $this->payment->updateVerification($update,$success);
				$this->session->unset_userdata('otp');
        	    return FALSE;
        	}
			return TRUE;
	}
	//|---------------------------------------------------------------------------------------|//
	//|--------------------------------- Check if OTP matched --------------------------------|//
	function validateOTP(){
		$input_otp  = $this->input->post('otp');
        // $stored_otp = $this->session->userdata('otp');
		$ref        = $this->input->post('ref');

		// $result = $this->payment->checkMatchedOTP($ref,$input_otp);
		$result = $this->payment->checkMatchedOTP($ref,$input_otp);

        // if ($input_otp == $stored_otp && $result == $input_otp) {
		// if ($result == $input_otp) {
		if ($result) {
            return TRUE;
        } 
		return FALSE;
	}
	//|---------------------------------------------------------------------------------------|//
	//|--------------------------------- Check if OTP is 6digits -----------------------------|//
	function ExactLengthOTP($str){
		if(strlen($str) !== 6){	
			return FALSE;
		}
		return TRUE;
	}
	//|---------------------------------------------------------------------------------------|//
//----------------------------------- OTP validation functions --------------------------------// 
//----------------------------------- OTP modal event handlers --------------------------------//
	//|---------------------------------- Auto Expiration ------------------------------------|//
		function ExpiredOTP(){
			$otp       = $this->input->post('code');
			$reference = $this->input->post('ref');
			$update = array(
				'OTPCODE'   	=> $otp,
				'MerchantRef'  	=> $reference
			);
			$result = $this->payment->AutoupdateOTP($update);
			// $this->session->unset_userdata('otp');
			// echo $result;
		}
	//|---------------------------------------------------------------------------------------|//
	//|------------------------------------ Resend Button ------------------------------------|//
		function resendOTP(){
			do{
				$bytes  = openssl_random_pseudo_bytes(4);
				$number = unpack("L", $bytes)[1]; // "L" = unsigned long (machine dependent)
				$number = $number & 0x7FFFFFFF; // mask sign bit
				// $number = abs($number);  
				$otp    = str_pad($number % 1000000, 6, '0', STR_PAD_LEFT);
				//$otp = mt_rand(100000, 999999); // Generate 6-digit OTP
    	    	// $this->session->set_userdata('otp', $otp); 
    	    	$this->session->set_userdata('otp_time', time()); // Store generation time

				// $hashed = password_hash($otp, PASSWORD_BCRYPT);
				
				$checkduplicates = $this->payment->CheckOTPDuplicates($otp);

			}while($checkduplicates == true);

    	    // For testing locally, show OTP on screen
    	    // echo json_encode(['otp' => $otp, 'message' => 'OTP Resend (testing only)']); //comment this if you uncomment sendSMS

    		$reference = $this->input->post('ordRef');
			$update = array(
				'OTPCODE'   	=> $otp,
				// 'OTPCODE'   	=> $hashed,
				'MerchantRef'   => $reference,
				'Verification'  => 'Ongoing'
			);

			$result = $this->payment->resendOTP($update);

			$phone = $this->input->post('contact');

			$this->sendSMS($reference,$phone,$otp); //uncomment if sms integration will be on this site
		}
	//|---------------------------------------------------------------------------------------|//
	//|------------------------------------ Generates OTP ------------------------------------|//
	function OTP(){
		do{
			$bytes  = openssl_random_pseudo_bytes(4);
			$number = unpack("L", $bytes)[1];   // "L" = unsigned long (machine dependent)
			$number = $number & 0x7FFFFFFF; 	// mask sign bit
			// $number = abs($number);  
			$otp    = str_pad($number % 1000000, 6, '0', STR_PAD_LEFT);
			//$otp = mt_rand(100000, 999999); // Generate 6-digit OTP

        	// $this->session->set_userdata('otp', $otp); 
        	$this->session->set_userdata('otp_time', time()); // Store generation time

			// $hashed = password_hash($otp, PASSWORD_BCRYPT);

			$checkduplicates = $this->payment->CheckOTPDuplicates($otp);

		}while($checkduplicates == true);

        // For testing locally, show OTP on screen
        // echo json_encode(['otp' => $otp, 'message' => 'OTP generated (testing only)', 'testver' => phpversion() ]); //comment this if you uncomment sendSMS
		// $this->verification();

    	$reference = $this->input->post('ordRef');
		$update = array(
			'OTPCODE'   	=> $otp,
			// 'OTPCODE'   	=> $hashed,
			'MerchantRef'   => $reference,
		);

		$result = $this->payment->updateOTP($update);
		$phone  = $this->input->post('contact');
		$this->sendSMS($reference,$phone,$otp); 	}
	//|---------------------------------------------------------------------------------------|//
	//|-------------------------------------- OTP Sender -------------------------------------|//
	private function sendSMS($reference,$contact,$code){
		$this->load->config('integration');
		$bearer = $this->config->item('API_8X8_BEARER');

		$contact = str_replace("-", "", $contact);
		if (substr($contact, 0, 2) === "09") {
		    $formatted = "63" . substr($contact, 1);
		}

		$url = 'https://sms.8x8.com/api/v1/subaccounts/Cablelink/messages';   
    	$data = array(
    	  'source'      => 'CABLELINK',
    	  'destination' => "+".$formatted,
    	  'text'        => 'OTP CODE: '.$code,
    	  'encoding'    => "AUTO"
    	);    
    	$content = json_encode($data);    
    	$curl = curl_init($url);
    	curl_setopt($curl, CURLOPT_HEADER, false);
    	curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    	curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    	curl_setopt($curl, CURLOPT_HTTPHEADER,
    	        array(
    	          'Content-type: application/json',
    	          'Authorization:'.$bearer.''));
    	curl_setopt($curl, CURLOPT_POST, true);
    	curl_setopt($curl, CURLOPT_POSTFIELDS, $content);
		//---------------bypass for testing only-----------------//
		// curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
		// curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
		//---------------bypass for testing only-----------------//		

    	$json_response = curl_exec($curl);
    	$status        = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    	$err           = http_response_code($status);


		if($err == 200 && curl_error($curl) == '' && curl_errno($curl) == 0){
			$this->payment->sent($reference,$code);
			echo json_encode(true);
		}
		//|- error checker -|//
		// echo json_encode(['status' => $err, 'response' => $json_response, 'contact' => $formatted, 'err' => curl_error($curl), 'err1' => curl_errno($curl)]);
	}
	//|---------------------------------------------------------------------------------------|//
//----------------------------------- OTP modal event handlers --------------------------------//
//----------------------------------- OTP modal submit handler --------------------------------//
 	public function verify() {
        $input_otp  = $this->input->post('otp');
		$ref        = $this->input->post('ref');
        // $stored_otp = $this->session->userdata('otp');
        $otp_time   = $this->session->userdata('otp_time');
        //---------------------------------------------------------------------------------------------------------//
		$this->load->library('form_validation');
		$input=array(
			array(
				'field' => 'otp',
				'label' => 'OTP',
				'rules' => 'trim|required|callback_checkExpired|callback_IsNumeric|callback_ExactLengthOTP|callback_blocksqlinjection|callback_validateOTP|callback_OTPExists'	
			),
		);
		$this->load->library('form_validation');
		$this->form_validation->set_rules($input);
		$this->form_validation->set_error_delimiters('','');
		$this->form_validation->set_message('required','%s  is required');
		$this->form_validation->set_message('IsNumeric', 'Please enter a valid %s');
		$this->form_validation->set_message('ExactLengthOTP', '%s must be exactly 6-digits.');
		$this->form_validation->set_message('blocksqlinjection', 'Invalid OTP. Please try again.');
		$this->form_validation->set_message('validateOTP', 'The OTP you entered is incorrect.');
		$this->form_validation->set_message('OTPExists', 'The OTP you entered is incorrect.');
		// $this->form_validation->set_message('verifySMSsent', 'OTP expired. Please request again.');
		$this->form_validation->set_message('checkExpired', 'OTP expired. Please request again.');
		$form_error=array();
		//---------------------------------------------------------------------------------------------------------//
		if( $this->form_validation->run()==false){ 
				foreach($input as $inputs){
					$form_error[$inputs['field']]=form_error($inputs['field']);
				}
				echo json_encode($form_error);
		}else{
			$update = array(
				// 'OTPCODE'   	 => $stored_otp,
				'MerchantRef'    => $ref,
				'Verification'   => "Success",
			);
			$success = array (
				'status' => 'ok'
			);
			$result = $this->payment->updateVerification($update,$success);
			if($result == true){
				// $this->session->unset_userdata('otp');
				$this->session->unset_userdata('otp_time');
				echo json_encode(['status' => 'success']);
			}
		}
    }
//----------------------------------- OTP modal submit handler --------------------------------//

//--------------------------------------------OTP----------------------------------------------//

	function securedata(){
	    	$_POST['amount'] = str_replace(',', '', $this->input->post('amount'));
			$_POST['customer_firstName'] = strtoupper($this->input->post('customer_firstName'));
			$_POST['customer_lastName'] = strtoupper($this->input->post('customer_lastName'));

			$this->load->library('form_validation');
			$input=array(
				array(
					'field' => 'customer_account_id',
					'label' => 'Account No.',
					'rules' => 'trim|required|callback_IsNumeric|callback_ExactLength|callback_validateAccountNo'	
				),
				array(
					'field' => 'amount',
					'label' => 'Amount',
					'rules' => 'trim|required|callback_IsNumeric|greater_than[0]'	
				),
				array(
					'field' => 'customer_firstName',
					'label' => 'First Name',
					'rules' => 'trim|required|callback_blocksqlinjection|callback_alpha_nonly_space'	
				),
				array(
					'field' => 'customer_lastName',
					'label' => 'Last Name',
					'rules' => 'trim|required|callback_blocksqlinjection|callback_alpha_nonly_space'	
				),
				array(
					'field' => 'customer_phone',
					'label' => 'Contact Number',
					// 'rules' => 'trim|required|callback_IsNumeric|callback_ExactContanctNumLength'	
					'rules' => 'trim|required|callback_blocksqlinjection|callback_ExactContanctNumLength'
				),
				// array(
				// 	'field' => 'clpolicy',
				// 	'label' => '',
				// 	'rules' => 'trim|required|callback_IsNumeric|greater_than[0]'	
				// )
				//-=================================- Hidden Fields -=================================-//
				//added june 20
				array(
					'field' => 'merchantId',
					'label' => '',
					'rules' => 'trim|callback_blocksqlinjection|callback_IsNumeric|callback_ExactMerchIdLength'	
				),
				array(
					'field' => 'orderRef',
					'label' => '',
					'rules' => 'trim|callback_blocksqlinjection|callback_ExactOrderRefLength'	
				),
				array(
					'field' => 'currCode',
					'label' => '',
					'rules' => 'trim|callback_blocksqlinjection|callback_IsNumeric|callback_ExactCodeLength'	
				),
				array(
					'field' => 'mpsMode',
					'label' => '',
					'rules' => 'trim|callback_blocksqlinjection|callback_ExactCodeLength'	
				),
				array(
					'field' => 'payType',
					'label' => '',
					'rules' => 'trim|callback_blocksqlinjection|ExactSettingLength'	
				),
				array(
					'field' => 'lang',
					'label' => '',
					'rules' => 'trim|callback_blocksqlinjection|ExactSettingLength'	
				),
				array(
					'field' => 'payMethod',
					'label' => '',
					'rules' => 'trim|callback_blocksqlinjection|ExactCodeLength'	
				),
				array(
					'field' => 'secureHash',
					'label' => '',
					'rules' => 'callback_blocksqlinjection'	
				),

				//-=================================- URLs -=================================-//
				array(
					'field' => 'successUrl',
					'label' => '',
					'rules' => 'trim|callback_blocksqlinjection'	
				),
				array(
					'field' => 'failUrl',
					'label' => '',
					'rules' => 'trim|callback_blocksqlinjection'	
				),
				array(
					'field' => 'cancelUrl',
					'label' => '',
					'rules' => 'trim|callback_blocksqlinjection'	
				),
				//end of add //required
			);
			
			$this->load->library('form_validation');
			$this->form_validation->set_rules($input);
			$this->form_validation->set_error_delimiters('','');
			$this->form_validation->set_message('required','%s  is required');
			$this->form_validation->set_message('IsNumeric', 'Please enter a valid %s');
			$this->form_validation->set_message('ExactLength', '%s must be exactly 9-digits.');
			$this->form_validation->set_message('blocksqlinjection', 'Please enter a valid %s');
			$this->form_validation->set_message('ExactContanctNumLength', 'Must be exactly 11-digits.');
			$this->form_validation->set_message('alpha_nonly_space', 'Letters and spaces only.');
			$this->form_validation->set_message('greater_than', 'Invalid amount.');
			$this->form_validation->set_message('validateAccountNo', 'Account does not exist');
			$form_error=array();

			if( $this->form_validation->run()==false){ 
				foreach($input as $inputs){
					$form_error[$inputs['field']]=form_error($inputs['field']);
				}
				echo json_encode($form_error);
			}else{
				$this->load->config('integration');
				$code = $this->config->item('SECRET');
				//added for testing
				// $cusId      = $this->input->post('customer_account_id'); 
				// $merchId    = $this->input->post('merchantId'); 
				// $currCode   = $this->input->post('currCode'); 
				// $amount     = $this->input->post('amount'); 
				// $payType    = $this->input->post('payType'); 
				// $fName      = $this->input->post('customer_firstName'); 
				// $lName      = $this->input->post('customer_lastName'); 
				// $pNum       = $this->input->post('customer_phone');
				
				//added june 20
				$cusId      = $this->input->post('customer_account_id'); 
				$merchId    = '18161784'; 
				$currCode   = '608'; 
				$amount     = $this->input->post('amount'); 
				$payType    = 'N'; 
				$fName      = $this->input->post('customer_firstName'); 
				$lName      = $this->input->post('customer_lastName'); 
				$pNum       = $this->input->post('customer_phone'); 
				//end of add

				//date('YmdHis');
				$orderRef = $cusId.date('Ymdhis');
				
				//final
				$secret = $merchId."|".$orderRef."|".$currCode."|".$amount."|".$payType;
				//added for testing

				// $test = $this->input->post('test');
				$combination = $secret.$code;
				$hashed = sha1($combination);
				//-------------save data----------------------//
				$datatosave = array(
					'Account_no'   => $cusId,
					'Amount'       => $amount,
					'PayMethod'    => $this->input->post('payMethod'),
					'MerchantRef'  => $orderRef,
					'FirstName'    => $fName,
					'LastName'     => $lName,
					'ContactNumber'=> $pNum,
					// 'Agreed_to_cancellation_policy' => $this->input->post('clpolicy')
				);

				$result = $this->payment->payments($datatosave);
				//-------------save data----------------------//
				$saveupdate=array(
					'secureHash' => $hashed,
					'merchantId' => $merchId,
					'currCode' => $currCode,
					'mpsMode' => 'NIL',
					'payType' => $payType,
					'lang' => 'E',
					'payMethod' => 'ALL',
					'successUrl' => base_url().'payments/success',
					'failUrl'    => base_url().'payments/failed',
					'cancelUrl'  => base_url().'payments/cancel',
					'orderRef'   => $orderRef
				);
				//secret //Ref
				echo json_encode($saveupdate);
			}

	}	

}