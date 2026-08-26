<?php 
class Resendemail extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->data = array(
			'css'=>array('resendemail'),
			'content'=>'view_resendemail',
			'javascript'=>'js/js_resendemail',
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
	
	function security()
	{
		if($this->input->post()){
			$this->load->library('form_validation');
			$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
			$this->form_validation->set_error_delimiters('','');
			$this->form_validation->run();
			if($this->form_validation->run()==FALSE){
				$form_error=array(
					'email'=>form_error('email')
				);
				echo json_encode($form_error);
				
			}else{
				$check_email=$this->User->check_email($this->input->post('email', TRUE));
				if(!$check_email){
					$form_error=array(
						'email'=>'This email is not yet registered. Please check your email'
					);
					echo json_encode($form_error);
				}else{
					if($check_email->user_type!='unverified'){
						$form_error=array(
							'email'=>'This email is already verified. You may now login'
						);
						echo json_encode($form_error);
					}else{
						$resend=$this->resend_email($check_email->email,$check_email->reg_code);
						if($resend){
							$form_redirect=array(
								'refresh_form'=>'resend-form',
								'reload_page'=>base_url().'mylink/success_email_resend'
							);
							echo json_encode($form_redirect);
						}else{
							show_404();
						}
					}
				}
				
			}
		}
	}
	
	function resend_email($email,$code){
		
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
			$this->email->subject('Welcome to Cablelink! Your Link to World Class Entertainment');
			$this->email->message($this->load->view('includes/email/signup_success',$emailData,true));
			$send=$this->email->send();
			if($send){
				return TRUE;
			}
		}
	}
}