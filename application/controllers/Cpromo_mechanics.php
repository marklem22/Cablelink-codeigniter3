<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Cpromo_mechanics extends CI_Controller 
{
function __construct()
	{	
		parent::__construct();
		$this->load->Model('cadmin/Promo_mechanics_model','promo_mechanics');
		//$this->load->Model('Index_model');
		//$this->load->helper('cookie');
		$this->load->helper('url');
		//$this->load->helper('file');
		//$this->load->library('user_agent');
	}
	public function Index($page='view_promo_mechanics'){
			$content['css']='index.css';
			$content['javascript']='promo_mechanics_js';
			//$content['javascript']='/pages/js/index_js.php';
			if(!file_exists(APPPATH. 'views/cadmin/Pages/'.$page.'.php'))
				{show_404();}
			//$data['title']=ucfirst($page);
			//$data['post'] = $this->postmodel->getpost('home');
			//$this->output->enable_profiler(TRUE);
			// $data=$this->data;
			$data['promo']=$this->promo_mechanics->get_promo_mechanics_data();
			//var_dump($result);
			$this->load->view('cadmin/Templates/header',$content);
			$this->load->view('cadmin/Pages/'.$page,$data);
			$this->load->view('cadmin/Templates/footer',$content);

	}
		function get_promo_mechanics_data_table(){
			$result=$this->promo_mechanics->get_promo_mechanics_data_table();
			echo json_encode($result);
		}
		function delete_promo_mechanics_data(){
			$del_succ = $this->promo_mechanics->delete_promo_mechanics_data();
			echo json_encode($del_succ);
		}
		function save_mechanics(){
			if( $this->input->post()){
				$this->load->library('form_validation');
				$input=array();
				$this->load->library('form_validation');
				$this->form_validation->set_rules($input);
				$this->form_validation->set_error_delimiters('','');
				$this->form_validation->set_message('required','%s  is required');
//---------------------checking before save--------------------------\\				
				//if( $this->form_validation->run()==false){
					//foreach($input as $inputs){
						//$form_error[$inputs['field']]=form_error($inputs['field']);
					//}
					//echo json_encode($form_error);
				//}else{
					/*************************saving records***************************/

					$datatosave=array(
						'promo_id' 			=>$this->input->post('promo'),
						'type'				=>$this->input->post('type'),
						'mechanics'		    =>$this->input->post('mechanics', false),
						'url'		    	=>$this->input->post('url'),
					);

					//$hidid=$this->input->post('hid');
					$hidid=array(
						'id'	=>$this->input->post('hid')
						//'file1'	=>$filename1,
						//'file2'	=>$filename2,
					);	
						$SA_UP = $this->promo_mechanics->record_promo_mechanics($datatosave,$hidid);
						if($SA_UP ===true){
							$saveupdate=array(
								'save_update' => true
							);
							echo json_encode($saveupdate);
						}else{
							$saveupdate=array(
								'save_update' => false
							);	
							echo json_encode($saveupdate);
						}	
				/*************************saving records***************************/	
				//}
			}
		}
}