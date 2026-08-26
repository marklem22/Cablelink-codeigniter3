<?php
class Account extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->data = array(
			'css'=>array('account'),
			'content'=>'view_account',
			'javascript'=>'js/js_common'
		);
	}
	
	function index()
	{
		//check if login
		check_login() ? false : redirect(base_url());
		//load components to the template
		$data=$this->data;
		$this->load->view('includes/template',$data);
	}
	
	function password_check($CurrPassword,$id)
	{
	   if(!$this->User->check_password($id,$CurrPassword))
	   {
		  $this->form_validation->set_message('password_check', 'Current password did not match');
		  return FALSE;
	   }
	   return TRUE;
	}
	
	function password_verification()
	{
		//check if login
		check_login() ? false : redirect(base_url());
		
		if($this->input->post('task')=='verifyPass'){
			$formData="{
				task: 'changePass',
				pass: $('#current-pass').val(),
				new_pass: $('#new-pass').val(),
				confirm_pass: $('#confirm-new-pass').val(),
				userID: ".$this->session->userdata('userID')."
			}";
			$modal_data=$this->modal_data=array(
				'formAction'=>NULL,
				'formOption'=>array('id'=>'modalForm'),
				'title'=>'Change Password',
				'content'=>$this->load->view('includes/account/change_password',NULL,true),
				'button'=>'Continue',
				'onClick'=>'ModalSubmit(\''.base_url().'account/password_verification'.'\','.$formData.')'
			);
			$this->load->view('includes/modal',$modal_data);
			
		}elseif($this->input->post('task')=='changePass'){
			$config=array(
				array(
					'field'=>'pass',
					'label'=>'Current password',
					'rules'=>'trim|required|callback_password_check['.$this->input->post('userID').']'
				),
				array(
					'field'=>'new_pass',
					'label'=>'New password',
					'rules'=>'trim|required|min_length[6]'
				),
				array(
					'field'=>'confirm_pass',
					'label'=>'Confirm new password',
					'rules'=>'trim|required|matches[new_pass]'
				)
			);
			$this->load->library('form_validation');
			$this->form_validation->set_rules($config);
			if($this->form_validation->run()==FALSE){
				$this->form_validation->set_error_delimiters('','');
				$data = array(
                	'current-pass' 		=> form_error('pass'),
                	'new-pass' 			=> form_error('new_pass'),
                	'confirm-new-pass' 	=> form_error('confirm_pass')
            	);
				echo json_encode($data);
			}else{
				$changePass=$this->User->change_password($this->input->post('userID'),$this->input->post('new_pass'));
				if($changePass){
					$msg=array(
						'msg_type'=>'success',
						'msg_content'=>'<span class="glyphicon glyphicon-ok-sign"></span>
						 Success! You\'ve successfully changed your password.'
					);
					$data=array(
						'success'	=> $this->load->view('includes/message',$msg,true),
						'reload'	=>true
					);
					echo json_encode($data);
				}else{
					$msg=array(
						'msg_type'		=>'success',
						'msg_content'	=>'<span class="glyphicon lyphicon-exclamation-sign"></span>
						 Oops! there was an error changing your password. Please try again.'
					);
					$data=array(
						'failed'	=> $this->load->view('includes/message',$msg,true)
					);
					echo json_encode($data);
				}
				
			}
		}
	}
	
	
	function logout()
	{
		$this->session->sess_destroy();
		redirect(base_url().'mylink');
	}
}