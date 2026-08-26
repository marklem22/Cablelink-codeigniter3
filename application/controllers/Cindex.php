<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
class Cindex extends CI_Controller 
{
		function __construct(){	
		parent::__construct();
		$this->load->Model('cadmin/Login_model','login');
		$this->load->helper('url');
		$this->load->helper('cookie');
		$this->load->library('session');
		$this->load->library('form_validation');
		
		//$this->load->library('user_agent');
		}
		public function index($page='view_index'){
			if ($this->session->userdata('admin_logged_in')) { redirect('admin'); return; }
		//promo
		//$data['promo']=$this->Index_model->get_promo_data();
			//$data['css']='index.css';
			$content['javascript']='login_js';
			//$content['javascript']='/pages/js/index_js.php';
			if(!file_exists(APPPATH. 'views/cadmin/Pages/'.$page.'.php'))
				{show_404();}
			//$data['post'] = $this->postmodel->getpost('home');
			//$this->load->view('Templates/header',$content);	

			$this->load->view('cadmin/Pages/'.$page);
			$this->load->view('cadmin/Templates/footer',$content);
		}
		public function login(){
			if($this->input->post()){

				$input = array(
					array(
						'field' => 'usernames',
						'label' => 'Username',
						'rules' => 'trim|required'
					),
					array(
						'field' => 'passwords',
						'label' => 'Password',
						'rules' => 'trim|required'
					)
				);
				$this->form_validation->set_rules($input);
				$this->form_validation->set_error_delimiters('','');
				$this->form_validation->set_message('required','%s  is required');

					if( $this->form_validation->run()==false){
						foreach($input as $inputs){
							$form_error[$inputs['field']]=form_error($inputs['field']);
						}
						echo json_encode($form_error);
					}else{
						$datatolog=array(
							'usernames' 			=>$this->input->post('usernames'),
							'passwords'				=>$this->input->post('passwords')
						);
					$log_UP= $this->login->see_login($datatolog);
						if($log_UP== false){
							$logdetails = array(
								'message' => false								
							);
						}else{
							$logdetails = array(
								'message' => true,
							);
						// $this->session->set_userdata($logdetails['message']);
						// $this->session->set_userdata('testsession','test');

						// $this->input->set_cookie($logdetails);
						// set_cookie('testuser',$logdetails['message'],'3600'); 
						// $session_data = array(
						// 	'username'  => $this->input->post('usernames')->username,
						// 	'logged_in' => TRUE
						// );
						// $this->session->set_userdata($session_data);

						// $secure_token = hash('sha256', $this->input->post('usernames') . uniqid());
						
						$this->session->set_userdata(array(
							'admin_logged_in' => TRUE,
							'admin_username' => $this->input->post('usernames')
						));
						set_cookie('user',$this->input->post('usernames'),'1800'); 
						}
					echo json_encode($logdetails);
					}
			}
		}

		public function session_check(){
			echo json_encode(array('logged_in' => (bool) $this->session->userdata('admin_logged_in')));
		}

		public function logout(){
			$this->session->unset_userdata(array('admin_logged_in','admin_username'));
			delete_cookie('user');
			redirect(base_url('cindex'));
		}

}