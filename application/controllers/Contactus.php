<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Contactus extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Contactus_model','Contactus');
		$this->load->helper('url');
		$this->load->helper('string');
		$this->load->helper('captcha');
		$this->data = array(
			'css'=>array('contactus'),
			'content'=>'view_contactus',
			'javascript'=>'js/js_contactus'
		);
	}
	
	function index()
	{
		//load components to the template
		$data=$this->data;
		//call function to create captcha
		$captcha=$this->create_captcha();
		//generates an image html and pass it to the view
		$data['captcha']=$captcha['image'];
		$this->load->view('includes/template',$data);
	}
	
	function create_captcha()
	{
		// setting up captcha config
      	$rand = random_string('alnum', 6);
		$vals = array(
			'word'       => strtoupper($rand),
			'img_path'   => './assets/captcha/',
			'img_url'    => base_url().'assets/captcha/',
			'font_path'  => './assets/fonts/Avant Garde Demi BT.ttf',
			'img_width'  => '160',
			'img_height' => 35,
			'expiration' => 7200,
			'font_size'     => 18,
    	);

		$capt = create_captcha($vals);  // Generates Capthca
		$insertCapt = array(
        	'captcha_time'  => $capt['time'],
        	'ip_address'    => $this->input->ip_address(),
       	 	'word'          => $capt['word'],
		);
		$this->session->set_userdata('captcha_word', $capt['word']);
		
		return $capt;
	}
	
	function success()
	{
		$data=$this->data;
		$data['css']=array('contactus_success');
		$data['content']='includes/contactus/success';
		$data['javascript']='js/js_contactus';
		$this->load->view('includes/template',$data);
	}
	
	function leave_message()
	{
		if($this->input->post()){
			$this->load->library('form_validation');
			$inputs=array(
				array(
					'field'		=>'name',
					'label'		=>'Name',
					'rules'		=>'trim|required|sanitize|min_length[5]'
				),
				array(
					'field'		=>'address',
					'label'		=>'Address',
					'rules'		=>'trim|required|sanitize|min_length[5]'
				),
				array(
					'field'		=>'account_no',
					'label'		=>'Account No',
					'rules'		=>'trim|required|sanitize|exact_length[9]|numeric'
				),
				array(
					'field'		=>'email',
					'label'		=>'Email Address',
					'rules'		=>'trim|required|sanitize|valid_email'
				),
				array(
					'field'		=>'subject',
					'label'		=>'Subject',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'contact_no',
					'label'		=>'Contact No',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'message',
					'label'		=>'Mesage',
					'rules'		=>'trim|sanitize|required|min_length[10]|max_length[600]'
				),
				array(
					'field'		=>'dprivacy',
					'label'		=>'Test',
					'rules'		=>'trim|required|sanitize'
				)
			);
			$this->load->library('form_validation');
			$this->form_validation->set_rules($inputs);
			$this->form_validation->set_error_delimiters('','');
			$this->form_validation->set_message('required', '%s is required');
			if($this->form_validation->run()==FALSE){
				$form_error=array();
				foreach($inputs as $input){
					$form_error[$input['field']]=form_error($input['field']);
				}
				echo json_encode($form_error);
			}else{
				$message=array(
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'account_no'		=>$this->input->post('account_no', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'subject'		=>$this->input->post('subject', TRUE),
					'contact_no'		=>$this->input->post('contact_no', TRUE),
					'message'		=>$this->input->post('message', TRUE)
				);
				$leavemsg=$this->Contactus->insert_message($message);
				$emailmsg=$this->send_email($message);
				if($leavemsg && $emailmsg){
					$form_redirect=array(
						'refresh_form'=>'contactus-form',
						'reload_page'=>base_url().'contactus/success'
					);
					echo json_encode($form_redirect);
				}else{
					show_404();
				}
			}
		}
	}
	
	function verify_captcha($str)
	{
		$word = $this->session->userdata('captcha_word');
		if(strcmp(strtoupper($str),strtoupper($word)) == 0){
		  return true;
		}
		else{
		  $this->form_validation->set_message('verify_captcha', 'Please enter correct code');
		  return false;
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
			$key=str_replace("_"," ",$key);
			$sendData.='<li>
							<strong><span style="min-width:100px">'.ucfirst($key).'</span></strong> : '.$input.'
						</li>';
		}
		$sendData.='</ul>';
		
		$this->email->from('webmaster@cablelink.com.ph','cablelink.com.ph');
		//$this->email->reply_to('webmaster@cablelink.com.ph','Adrian Causaren,Ronel Deita, Joann Moreno');
		//$this->email->to('customerservice@cablelink.com.ph');

		$this->email->to('customerservice@cablelink.com.ph');
		//$this->email->subject('Message from Subscription Form');
		//$this->email->bcc('mis@cablelink.com.ph, jpmoreno@cablelink.com.ph','masumaway@cablelink.com.ph');
		//$this->email->to('jdfeliciano@cablelink.com.ph');

		$this->email->subject($ContactData['name'].'('.$ContactData['subject'].')');
		$this->email->message($sendData);
		$send=$this->email->send();
		if($send){
			return TRUE;
		}
	}
}