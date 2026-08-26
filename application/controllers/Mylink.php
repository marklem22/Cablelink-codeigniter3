<?php

class Mylink extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->data = array(
			'css'=>array('mylink'),
			'content'=>'view_mylink',
			'javascript'=>'js/js_mylink',
		);
	}
	
	function index()
	{
		//check if login
		check_login() ? redirect(base_url()) : FALSE;
		//load components to the template
		$data=$this->data;
		$this->load->view('includes/template',$data);
	}
	
	function success()
	{
		//check if login
		check_login() ? redirect(base_url()) : FALSE;
		
		$data=$this->data;
		$data['css']=array('mylink_success');
		$data['content']='includes/mylink/success';
		$data['javascript']='js/js_common';
		$this->load->view('includes/template',$data);
	}
	
	function success_email_resend()
	{
		//check if login
		check_login() ? redirect(base_url()) : FALSE;
		
		$data=$this->data;
		$data['css']=array('mylink_success');
		$data['content']='includes/mylink/success_email_resend';
		$data['javascript']='js/js_common';
		$this->load->view('includes/template',$data);
	}
	
	function verified($email)
	{
		//check if login
		
		$data=$this->data;
		$data['css']=array('mylink_success');
		$data['content']='includes/mylink/verified';
		$data['javascript']='js/js_common';
		$this->load->view('includes/template',$data);
	}
	
	function cleared()
	{
		//check if login
		check_login() ? redirect(base_url()) : FALSE;
		
		$data=$this->data;
		$data['css']=array('mylink');
		$data['content']='includes/mylink/cleared';
		$data['javascript']='js/js_common';
		$this->load->view('includes/template',$data);
	}
	
	function load_register(){
		$this->load->view('includes/mylink/register');
	}
	
	function load_login(){
		$this->load->view('includes/mylink/login');
	}

	
	function login()
	{
		if($this->input->post()){
			$this->load->library('form_validation');
			$this->form_validation->set_rules('log-accountno', 'Account Number or Email Address', 'trim|required|sanitize');
			$this->form_validation->set_rules('log-password', 'Password', 'trim|required|sanitize');
			$this->form_validation->set_error_delimiters('','');
			$this->form_validation->set_message('required', 'Provide your %s');
			$this->form_validation->run();
			if($this->form_validation->run()==FALSE){
				$form_error=array(
					'log-accountno'=>form_error('log-accountno'),
					'log-password'=>form_error('log-password'),
					'help'		  =>NULL
				);
				echo json_encode($form_error);
			}else{
				$accountno=$this->input->post('log-accountno',TRUE);
				$password=$this->input->post('log-password',TRUE);
				$user=$this->User->login($accountno,$password);
				if(!$user){
					$form_error=array(
						'log-accountno'=>NULL,
						'log-password' =>NULL,
						'help'		   =>'Invalid Credendials'
					);
					echo json_encode($form_error);
				}else{
					if($user['Status']=='Inactive'){
						$load_inactive=array(
							'log-accountno'=>NULL,
							'log-password' =>NULL,
							'help'		   =>'This account is currently inactive'
						);
						echo json_encode($load_inactive);
					}elseif($user['user_type']=='unverified'){
						$load_inactive=array(
							'log-accountno'	=>NULL,
							'log-password'	=>NULL,
							'help'		 	=>'This account is still unverified please check your email.'
						);
						echo json_encode($load_inactive);
					}else{
						$this->session->set_userdata('user_id',$user['user_id']);
						$this->session->set_userdata('user_type',$user['user_type']);
						$form_redirect=array(
							'reload_page'=>base_url().'account'
						);
						echo json_encode($form_redirect);
					}
				}
			}
		}
	}
	
	function register()
	{
		if($this->input->post()){
			$this->load->library('form_validation');
			$config=array(
				array(
					'field'		=>'reg-accountname',
					'label'		=>'Account Name',
					'rules'		=>'trim|required|sanitize|min_length[6]'
				),
				array(
					'field'		=>'reg-accountno',
					'label'		=>'Account Number',
					'rules'		=>'trim|required|sanitize|min_length[9]|max_length[9]|numeric'
				),
				array(
					'field'		=>'reg-contactno',
					'label'		=>'Contact Number',
					'rules'		=>'trim|required|sanitize|min_length[6]|alpha_numeric'
				),
				array(
					'field'		=>'reg-email',
					'label'		=>'Email Address',
					'rules'		=>'trim|required|sanitize|is_unique[users.email]|valid_email'
				),
				array(
					'field'		=>'reg-password',
					'label'		=>'Password',
					'rules'		=>'trim|required|sanitize|min_length[6]'
				),
				array(
					'field'		=>'reg-retpassword',
					'label'		=>'Re-type Password',
					'rules'		=>'trim|required|sanitize|min_length[6]|matches[reg-password]'
				),
				array(
					'field'		=>'reg-agreement',
					'label'		=>'Agreement',
					'rules'		=>'trim|required|sanitize'
				)
			);
			$this->load->library('form_validation');
			$this->form_validation->set_rules($config);
			$this->form_validation->set_error_delimiters('','');
			$this->form_validation->set_message('required', '%s is required');
			if($this->form_validation->run()==FALSE){
				$form_error=array();
				foreach($config as $input){
					$form_error[$input['field']]=form_error($input['field']);
				}
				echo json_encode($form_error);
			}else{
				$reg_data=array(
					'account_name'	=>$this->input->post('reg-accountname', TRUE),
					'account_no'	=>$this->input->post('reg-accountno', TRUE),
					'contact_no'	=>$this->input->post('reg-contactno', TRUE),
					'email'			=>$this->input->post('reg-email', TRUE),
					'password'		=>sha1($this->input->post('reg-password', TRUE)),
					'reg_code'		=>sha1($this->input->post('reg-email', TRUE)),
					'user_type'		=>'unverified'
				);
				$userID=$this->User->create_user($reg_data);
				$code=$this->User->get_user_data($userID);
				$sendMail=$this->email_registration($code->email,$code->reg_code);
				if($userID && $sendMail){
					$form_redirect=array(
						'refresh_form'=>'register-form',
						'reload_page'=>base_url().'/mylink/success'
					);
					
					echo json_encode($form_redirect);
					
				}else{
					show_404();
				}
				
			}
			
		}
	}
	
	function view_mail(){
		$email='radeita@cablelink.com.ph';
		$code='912384608671037073';
		$emailData=array(
			'img'=>base_url().'assets/img/email/welcome_to_my_link.jpg',
			'img_promo'=>base_url().'assets/img/email/promo.png',
			'img_account'=>base_url().'assets/img/email/account.png',
			'img_billing'=>base_url().'assets/img/email/billing.png',
			'img_channel'=>base_url().'assets/img/email/channel.png',
			'img_event'=>base_url().'assets/img/email/promo.png',
			'link'=>base_url().'mylink/validate_email/'.str_replace("@", "/",$email).'/'.$code
		);
		
		$data['css']=array('mylink');
		$data['content']=$this->load->view('includes/email/signup_success',$emailData,true);
		$data['javascript']='js/js_mylink';
		$this->load->view('includes/template',$data);
	}
	
	function email_registration($email,$code){
		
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
		
		$emailData=array(
			'img'=>base_url().'assets/img/email/welcome_to_my_link.jpg',
			'img_promo'=>base_url().'assets/img/email/promo.png',
			'img_account'=>base_url().'assets/img/email/account.png',
			'img_billing'=>base_url().'assets/img/email/billing.png',
			'img_channel'=>base_url().'assets/img/email/channel.png',
			'img_event'=>base_url().'assets/img/email/promo.png',
			'link'=>base_url().'mylink/validate_email/'.str_replace("@", "/",$email).'/'.$code
		);
		if($email){
			$this->email->from('webmaster@cablelink.com.ph','cablelink.com.ph');
			$this->email->reply_to('customer.relations@cablelink.com.ph','Linkserv');
			$this->email->to($email);
			$this->email->subject('Welcome to Cablelink! Your Link to World Class Entertainment.');
			$this->email->message($this->load->view('includes/email/signup_success',$emailData,true));
			$send=$this->email->send();
			if($send){
				return TRUE;
			}
		}
	}
	
	function validate_email()
	{
		$data=$this->data;
		$data['email']=$this->uri->segment(3).'@'.$this->uri->segment(4);
		$data['reg_code']=$this->uri->segment(5);
		$check_email=$this->User->check_email($data['email']);
		if($check_email->user_type!='unverified'){
			show_404();
		}else{
			$validate=$this->User->validate_email($data['email'],$data['reg_code']);
			if($validate){
				$user=$this->User->check_email($data['email']);
				$this->session->set_userdata('user_id',$user->user_id);
				$this->session->set_userdata('user_type',$user->user_type);
				
				redirect(base_url().'mylink/verified/'.$this->uri->segment(3).'/'.$this->uri->segment(4));
			}
			else{
				show_404();
			}
		}
	}
}
