<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Chighlight extends CI_Controller 
{
function __construct()
	{	
		parent::__construct();
		$this->load->Model('cadmin/Highlight_model','highlight');
		//$this->load->Model('Index_model');
		//$this->load->helper('cookie');
		$this->load->helper('url');
		//$this->load->helper('file');
		//$this->load->library('user_agent');
	}
		public function index($page='view_highlight')
		{
		//promo
		//$data['carouseldata']=$this->carousel->get_carousel_data();
			$content['css']='index.css';
			$content['javascript']='highlight_js';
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
		
		function get_highlight_data(){
			$result = $this->highlight->get_highlight_data();
			echo json_encode($result);
		}
		//for deletion files
		function delete_highlight_data(){
			$del_succ = $this->highlight->delete_highlight_data();
			echo json_encode($del_succ);
		}
		//for uploading files
		function upload_now(){
			if( $this->input->post()){
				$this->load->library('form_validation');
				$input=array(
					array(
						'field' => 'name',
						'label' => 'Name',
						'rules' => 'trim|required'
					),
					/*array(
						'field' => 'bannerlinktarget',
						'label' => 'Banner Link Target',
						'rules' => 'trim|required'	
					),*/
					array(
						'field' => 'title',
						'label' => 'Title',
						'rules' => 'trim|required'	
					),
					/*array(
						'field' => 'bannerlink',
						'label' => 'Banner Link',
						'rules' => 'trim|required'	
					),*/
					array(
						'field' => 'body',
						'label' => 'Body details',
						'rules' => 'trim|required'	
					)
				);
				$this->load->library('form_validation');
				$this->form_validation->set_rules($input);
				$this->form_validation->set_error_delimiters('','');
				$this->form_validation->set_message('required','%s  is required');

				$form_error=array();
//---------------------file checking upload--------------------------\\
				$filename=array('filebuttondesktop','filebuttonmobile');

				$filename1 = $_FILES['filebuttondesktop']['name'];
				$filesize1 = $_FILES['filebuttondesktop']['size'];

				$filename2 = $_FILES['filebuttonmobile']['name'];
				$filesize2 = $_FILES['filebuttonmobile']['size'];

				$fileext1 = pathinfo($filename1, PATHINFO_EXTENSION);
				$fileext2 = pathinfo($filename2, PATHINFO_EXTENSION);
				

				$allowed = array('jpg', 'png','','gif');



				if($filesize1 > 5000000){
					$form_error['desktopimg']='Image is larger than 5 MB  for Desktop image';
				}elseif(!in_array($fileext1, $allowed)){
					$form_error['desktopimg']='Desktop image is invalid';
				}elseif(file_exists('assets/img/highlight/'.$filename1) && $filename1){
					$form_error['desktopimg']='Desktop Image name aleady been used by other';
				}else{
					$form_error['desktopimg']='';
				}
				

				if($filesize2 > 5000000){
					$form_error['mobileimg']='Image is larger than 5 MB  for Mobile image';
				}elseif(!in_array($fileext2, $allowed)){
					$form_error['mobileimg']='Mobile image is invalid';
				}elseif(file_exists('assets/img/highlight/'.$filename2) && $filename2){
					$form_error['mobileimg']='Mobile Image name aleady been used by other';
				}else{
					$form_error['mobileimg']='';
				}
//---------------------file checking upload--------------------------\\				
				if( $this->form_validation->run()==false || $form_error['desktopimg'] !='' || $form_error['mobileimg'] !=''){
					foreach($input as $inputs){
						$form_error[$inputs['field']]=form_error($inputs['field']);
					}
					echo json_encode($form_error);
				}else{
				/*************************upload the file***************************/
						foreach($filename as $filenames){
							$config['upload_path']		=	FCPATH . 'assets/img/highlight/';
							$config['allowed_types']	=	'gif|jpg|png';
							$config['max_size']			=	5000;
							$config['max_width']		=	3000;
							$config['max_height']		=	1000;
							//$config['file_name']		=	$_FILES[$filenames]['name'];

	         				$this->load->library('upload', $config);
							$upload_file=$this->upload->do_upload($filenames);
						}	
					/*************************upload the file***************************/	
					/*************************saving records***************************/

					$datatosave=array(
						'name' 				=>$this->input->post('name'),
						'title'				=>$this->input->post('title'),
						'body'				=>$this->input->post('body'),
						'img_home'			=>$this->input->post('desktopimg'),
						'img_sm'			=>$this->input->post('mobileimg'),
						'highlight_link'	=>$this->input->post('linktarget'),
					);

					//$hidid=$this->input->post('hid');
					$hidid=array(
						'id'	=>$this->input->post('hid'),
						'file1'	=>$filename1,
						'file2'	=>$filename2,
					);	
						$SA_UP = $this->highlight->record_highlight($datatosave,$hidid);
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