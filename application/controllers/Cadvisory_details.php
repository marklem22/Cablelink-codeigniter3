<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Cadvisory_details extends CI_Controller 
{
function __construct()
	{	
		parent::__construct();
		$this->load->Model('cadmin/Advisory_details_model','advisory_details');
		//$this->load->Model('Index_model');
		//$this->load->helper('cookie');
		$this->load->helper('url');
		//$this->load->helper('file');
		//$this->load->library('user_agent');
	}
	public function Index($page='view_advisory_details'){
			$content['css']='index.css';
			$content['javascript']='advisory_details_js';
			//$content['javascript']='/pages/js/index_js.php';
			if(!file_exists(APPPATH. 'views/cadmin/Pages/'.$page.'.php'))
				{show_404();}
			//$data['title']=ucfirst($page);
			//$data['post'] = $this->postmodel->getpost('home');
			//$this->output->enable_profiler(TRUE);
			// $data=$this->data;
			$data['title']=$this->advisory_details->get_advisory_details_data();
			//var_dump($result);
			$this->load->view('cadmin/Templates/header',$content);
			$this->load->view('cadmin/Pages/'.$page,$data);
			$this->load->view('cadmin/Templates/footer',$content);

	}
		function get_advisory_details_data_table(){
			$result=$this->advisory_details->get_advisory_details_data_table();
			echo json_encode($result);
		}
		function delete_advisory_details_data(){
			$del_succ = $this->advisory_details->delete_advisory_details_data();
			echo json_encode($del_succ);
		}
		function save_advisory_details(){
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
						'advisory_id' 	    =>$this->input->post('title'),
						'detail'		    =>$this->input->post('details'),
					);

					//$hidid=$this->input->post('hid');
					$hidid=array(
						'id'	=>$this->input->post('hid')
						//'file1'	=>$filename1,
						//'file2'	=>$filename2,
					);	
						$SA_UP = $this->advisory_details->record_advisory_details($datatosave,$hidid);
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