<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Cfaq_content extends CI_Controller 
{
function __construct()
	{	
		parent::__construct();
		$this->load->Model('cadmin/Faq_content_model','channel');
		//$this->load->Model('Index_model');
		//$this->load->helper('cookie');
		$this->load->helper('url');
		//$this->load->helper('file');
		//$this->load->library('user_agent');
	}
	public function Index($page='view_faq_content'){
			$content['css']='index.css';
			$content['javascript']='faq_content_js';
			//$content['javascript']='/pages/js/index_js.php';
			if(!file_exists(APPPATH. 'views/cadmin/Pages/'.$page.'.php'))
				{show_404();}
			//$data['title']=ucfirst($page);
			//$data['post'] = $this->postmodel->getpost('home');
			//$this->output->enable_profiler(TRUE);
			$this->load->view('cadmin/Templates/header',$content);
			$this->load->view('cadmin/Pages/'.$page);
			$this->load->view('cadmin/Templates/footer',$content);

	}
		function get_channel_data(){
			$result=$this->channel->get_channel_data();
			echo json_encode($result);
		}

		function get_qa(){
			$category=$this->channel->get_qa();
			echo json_encode($category);
		}

		function get_category_data(){
			$category=$this->channel->get_category_data();
			echo json_encode($category);
		}

		function get_qa_data(){
			$category=$this->channel->get_qa_data();
			echo json_encode($category);
		}

		function delete_channel_data(){
			$del_succ = $this->channel->delete_channel_data();
			echo json_encode($del_succ);
		}
		function save_channel(){
			if( $this->input->post()){
				$this->load->library('form_validation');
				$input=array(
					// array(
					// 	'field' => 'question',
					// 	'label' => 'question',
					// 	'rules' => 'trim|required'
					// ),
					// array(
					// 	'field' => 'answer',
					// 	'label' => 'answer',
					// 	'rules' => 'trim|required'
					// )
					array(
						'field' => 'showhide',
						'label' => 'display',
						'rules' => 'trim|required'
					)
				);
				$this->load->library('form_validation');
				$this->form_validation->set_rules($input);
				$this->form_validation->set_error_delimiters('','');
				$this->form_validation->set_message('required','%s  is required');
				$form_error=array();
//---------------------checking before save--------------------------\\				
				if( $this->form_validation->run()==false){
					foreach($input as $inputs){
						$form_error[$inputs['field']]=form_error($inputs['field']);
					}
					echo json_encode($form_error);
				}else{
					/*************************saving records***************************/
					//$avai=$this->input->post('avail');

					$datatosave=array(
						'category' 			=>$this->input->post('column'),
						'question'		    =>$this->input->post('question'),
						'answer' 			=>$this->input->post('answer'),
						'display'			=>$this->input->post('showhide'),
					);

					//$hidid=$this->input->post('hid');
					$hidid=array(
						'id'	=>$this->input->post('hid'),
						//'file1'	=>$filename1,
						//'file2'	=>$filename2,
					);	
						$SA_UP = $this->channel->record_channel($datatosave,$hidid);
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
				}
			}
		}
}