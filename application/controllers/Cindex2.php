<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Cindex extends CI_Controller 
{
function __construct()
	{	
		parent::__construct();
		$this->load->Model('cadmin/Login_model','login');
		$this->load->library('form_validation');
		$this->load->helper('url');
		$this->load->library('session');
		//$this->load->library('user_agent');
	}
		public function index($page='view_index'){
		//promo
		//$data['promo']=$this->Index_model->get_promo_data();
			$data['css']='index.css';
			$content['javascript']='login_js';
			//$content['javascript']='/pages/js/index_js.php';
			if(!file_exists(APPPATH. 'views/cadmin/Pages/'.$page.'.php'))
				{show_404();}
			//$data['post'] = $this->postmodel->getpost('home');
			//$this->load->view('Templates/header',$content);
			$this->load->view('cadmin/Pages/'.$page,$data);
			$this->load->view('cadmin/Templates/footer',$content);
		}
		public function login(){
			if( $this->input->post()){
				$input = array(
					array(
						'field' => 'username',
						'label' => 'Username',
						'rules' => 'trim|required|xss_clean'
					),
					array(
						'field' => 'password',
						'label' => 'Password',
						'rules' => 'trim|required|xss_clean'
					),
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
							'username' 				=>$this->input->post('username'),
							'password'				=>$this->input->post('password')
						);
					$log_UP= $this->login->see_login($datatolog);

					}
			}
		}

}