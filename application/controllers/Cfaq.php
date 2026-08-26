<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Cfaq extends CI_Controller 
{
function __construct()
	{	
		parent::__construct();
		$this->load->Model('cadmin/Faq_model','channel_category');
		//$this->load->Model('Index_model');
		//$this->load->helper('cookie');
		$this->load->helper('url');
		//$this->load->helper('file');
		//$this->load->library('user_agent');
	}
	public function Index($page='view_faq'){
			$content['css']='index.css';
			$content['javascript']='faq_js';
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
		function get_channel_category_data(){
			$result=$this->channel_category->get_channel_category_data();
			echo json_encode($result);
		}
		function delete_channel_category_data(){
			$del_succ = $this->channel_category->delete_channel_category_data();
			echo json_encode($del_succ);
		}
		function save_category(){
			if( $this->input->post()){
				$this->load->library('form_validation');
				$input=array(
					array(
						'field' => 'category',
						'label' => 'Main Category',
						'rules' => 'trim|required'
					),
					array(
						'field' => 'FAQ',
						'label' => 'Category/Questions',
						'rules' => 'trim|required'
					)
				);
				$this->load->library('form_validation');
				$this->form_validation->set_rules($input);
				$this->form_validation->set_error_delimiters('','');
				$this->form_validation->set_message('required','%s  is required');
//---------------------checking before save--------------------------\\				
				if( $this->form_validation->run()==false){
					foreach($input as $inputs){
						$form_error[$inputs['field']]=form_error($inputs['field']);
					}
					echo json_encode($form_error);
				}else{
					/*************************saving records***************************/

					$datatosave=array(
						'category' 				=>$this->input->post('category'),
						'user_type'		=>$this->input->post('package'),
						'FAQ'		=>$this->input->post('FAQ'),
						'display'		    =>$this->input->post('showhide'),
						'date_updated'		    =>date('Y-m-d H:i:s')
					);

					//$hidid=$this->input->post('hid');
					$hidid=array(
						'id'	=>$this->input->post('hid')
						//'file1'	=>$filename1,
						//'file2'	=>$filename2,
					);	
						$SA_UP = $this->channel_category->record_channel_category($datatosave,$hidid);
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