<?php
class Ada extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Ada_model','ada');
		// $this->data = array(
		// 	'css'=>array('pickone'),
		// 	'content'=>'view_pickone',
		// 	'javascript'=>'js/js_pickone'
		// );
	}
	
	// function index()
	// {	
		
	// 	// //load components to the template
	// 	// $data=$this->data;
	// 	// //basic-cat
	// 	// $data['basic_cat']=$this->Catv->get_basic_data();
	// 	// //basic-plus-cat
	// 	// $data['basic_plus_cat']=$this->Catv->get_basic_plus_data();
	// 	// //pick-one-cat
	// 	// $data['pick_one_cat']=$this->Catv->get_pick_one_data();
	// 	// //basic-cat-sub
	// 	// $data['basic_cat_sub']=$this->Catv->get_basic_sub_data();


	// 	// //cabletv-flyer
	// 	// $data['pickone_flyer']=$this->Catv->get_pickone_flyer();


	// 	// $this->load->view('includes/template',$data);
	// }

	function success(){
		
		$data=$this->data;
		$data['css']=array('subscribe_success');
		$data['content']='includes/ada/success';
		// $data['javascript']='js/js_subscribe';
		//$data['javascript']='js/js_subscribe';
		$data['javascript']='js/js_survey';


		$this->load->view('includes/template',$data);
		
	}

	function validateAccountNo($str){
		$result = $this->ada->getAccount($str);
		if($result != '' && $result == $str && $result !='Null'){
			return TRUE;
		}
		if($result == 'Null'){
			return FALSE;
		}
		// echo $result;
	}

	

	function adasubmission(){
			// $_POST['amount'] = str_replace(',', '', $this->input->post('amount'));
			// $_POST['customer_firstName'] = strtoupper($this->input->post('customer_firstName'));
			// $_POST['customer_lastName'] = strtoupper($this->input->post('customer_lastName'));

			$this->load->library('form_validation');
			$input=array(
				array(
					'field' => 'account_number',
					'label' => 'Account Number.',
					// 'rules' => 'trim|required|callback_IsNumeric|callback_ExactLength|callback_validateAccountNo'	
					'rules' => 'trim|required|callback_validateAccountNo'	

				),
				array(
					'field' => 'account_name',
					'label' => 'Account Name',
					// 'rules' => 'trim|required|callback_IsNumeric|greater_than[0]'	
					'rules' => 'trim|required'	
				),
				array(
					'field' => 'card_number',
					'label' => 'Card Number',
					// 'rules' => 'trim|required|callback_blocksqlinjection|callback_alpha_nonly_space'	
					'rules' => 'trim|required'	

				),
				array(
					'field' => 'card_expiry',
					'label' => 'Card Expiry',
					// 'rules' => 'trim|required|callback_blocksqlinjection|callback_alpha_nonly_space'	
					'rules' => 'trim|required'	

				),
				// array(
				// 	'field' => 'customer_phone',
				// 	'label' => 'Contact Number',
				// 	// 'rules' => 'trim|required|callback_IsNumeric|callback_ExactContanctNumLength'	
				// 	'rules' => 'trim|required|callback_blocksqlinjection|callback_ExactContanctNumLength'	
				// ),
	
			);
			
			$this->load->library('form_validation');
			$this->form_validation->set_rules($input);
			$this->form_validation->set_error_delimiters('','');
			$this->form_validation->set_message('required','%s  is required');
			// $this->form_validation->set_message('IsNumeric', 'Please enter a valid %s');
			// $this->form_validation->set_message('ExactLength', '%s must be exactly 9-digits.');
			// $this->form_validation->set_message('blocksqlinjection', 'Please enter a valid %s');
			// $this->form_validation->set_message('ExactContanctNumLength', 'Must be exactly 11-digits.');
			// $this->form_validation->set_message('alpha_nonly_space', 'Letters and spaces only.');
			// $this->form_validation->set_message('greater_than', 'Invalid amount.');
			$this->form_validation->set_message('validateAccountNo', 'Account does not exist');
			$form_error=array();

			if( $this->form_validation->run()==false){ 
				foreach($input as $inputs){
					$form_error[$inputs['field']]=form_error($inputs['field']);
				}
				echo json_encode($form_error);
			}else{
				// $this->load->config('integration');
				// $code = $this->config->item('SECRET');
				// //added for testing
				// // $cusId      = $this->input->post('customer_account_id'); 
				// // $merchId    = $this->input->post('merchantId'); 
				// // $currCode   = $this->input->post('currCode'); 
				// // $amount     = $this->input->post('amount'); 
				// // $payType    = $this->input->post('payType'); 
				// // $fName      = $this->input->post('customer_firstName'); 
				// // $lName      = $this->input->post('customer_lastName'); 
				// // $pNum       = $this->input->post('customer_phone'); 

				// $cusId      = $this->input->post('customer_account_id'); 
				// $merchId    = '18161784'; 
				// $currCode   = '608'; 
				// $amount     = $this->input->post('amount'); 
				// $payType    = 'N'; 
				// $fName      = $this->input->post('customer_firstName'); 
				// $lName      = $this->input->post('customer_lastName'); 
				// $pNum       = $this->input->post('customer_phone'); 

				// //date('YmdHis');
				// $orderRef = $cusId.date('Ymdhis');
				
				// //final
				// $secret = $merchId."|".$orderRef."|".$currCode."|".$amount."|".$payType;
				// //added for testing

				// // $test = $this->input->post('test');
				// $combination = $secret.$code;
				// $hashed = sha1($combination);
				// //-------------save data----------------------//

				$accNumber = $this->input->post('account_number'); 
				// Keep only digits
				$digitsOnly = preg_replace('/\D/', '', $accNumber);

				// Validate length (optional)
				if(strlen($digitsOnly) < 4) {
				    // invalid, handle error
				}

				// Get last 4 digits
				$acc_num_last4 = substr($digitsOnly, -4);


				$card_number = $this->input->post('account_number'); 
				// Keep only digits
				$digitsOnly = preg_replace('/\D/', '', $card_number);

				// Validate length (optional)
				if(strlen($digitsOnly) < 4) {
				    // invalid, handle error
				}

				// Get last 4 digits
				$card_number_last4 = substr($digitsOnly, -4);


				$datatosave = array(
					'account_number'   => $accNumber,
					'account_name'       =>  $this->input->post('account_name'),
					'card_number'    =>  $card_number_last4,
					'card_expiry'  =>  $this->input->post('card_expiry'),
					// 'Agreed_to_cancellation_policy' => $this->input->post('clpolicy')
				);



				$datatosend = array(
					'account_number'   =>  $this->input->post('account_number'),
					'account_name'       =>  $this->input->post('account_name'),
					'card_number'    =>  $this->input->post('card_number'),
					'card_expiry'  =>  $this->input->post('card_expiry'),
					// 'Agreed_to_cancellation_policy' => $this->input->post('clpolicy')
				);

				// $result = $this->ada->ada($datatosave);


				$result=$this->ada->ada($datatosave);
				$emailsmg=$this->send_email($datatosend);
				if($result && $emailsmg){
					$form_redirect=array(
						'refresh_form'=>'validate-form',
						'reload_page'=>base_url().'Ada/success'
					);
					echo json_encode($form_redirect);
				}
				// //-------------save data----------------------//
				// $saveupdate=array(
				// 	'secureHash' => $hashed,
				// 	'merchantId' => $merchId,
				// 	'currCode' => $currCode,
				// 	'mpsMode' => 'NIL',
				// 	'payType' => $payType,
				// 	'lang' => 'E',
				// 	'payMethod' => 'ALL',
				// 	'orderRef'   => $orderRef,
				// );
				//secret //Ref
				// if($result) echo json_encode($result);
			}

	}	




	function send_email($ContactData)
	{
		
		$this->load->library('email');
		$config = Array(
				'protocol' 	=> 'smtp',
				'smtp_host' => '103.5.63.75',//mail.cablelink.com.ph
				'smtp_port' => 25,   
				'mailtype'  => 'html',
				'charset'   => 'utf-8',
				'priority'	=> 1,
				'wordwrap'	=> TRUE,
				'newline'	=> "\r\n",
				'crlf'		=> "\r\n"
		);
		$this->email->initialize($config);
		
		$sendData='<ul style="list-style:none">';
		foreach($ContactData as $key=>$input){
			// if($key=="package_id"){
			// 	$convert_pkg=$this->Subscribe->get_single_package($input);
			// 	$input=$convert_pkg['package_name'];
			// }
			// $key=str_replace("_"," ",$key);
			$sendData.='<li>
							<strong><span style="min-width:100px">'.ucfirst($key).'</span></strong> : '.$input.'
						</li>';
		}
		$sendData.='</ul>';
		
		$this->email->from('webmaster@cablelink.com.ph','cablelink.com.ph');
		//$this->email->reply_to('webmaster@cablelink.com.ph','Adrian Causaren,Ronel Deita, Joann Moreno');
		//$this->email->to('customerservice@cablelink.com.ph');
		//$this->email->to('mis@cablelink.com.ph, jpmoreno@cablelink.com.ph');
		// $this->email->to('jpvaldez@cablelink.com.ph');
		// $this->email->bcc('mis@cablelink.com.ph, rsbielza@cablelink.com.ph, customerservice@cablelink.com.ph');
		$this->email->to('billing_collection@cablelink.com.ph');
		//$this->email->to('jmvillamartin@cablelink.com.ph');
		$this->email->subject('Message from Auto Debit Arrangement Form');
		$this->email->message($sendData);
		$send=$this->email->send();
		if($send){
			return TRUE;
		}
	}



















	}

	
	
	
/*--------------dom update---------------------*/

/*--------------dom update---------------------*/
// }