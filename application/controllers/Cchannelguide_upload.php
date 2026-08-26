<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Cchannelguide_upload extends CI_Controller 
{
	function __construct(){	
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('session');
	}
		public function index($page='view_channelguide_upload'){

			$content['css']='header';
			$content['javascript']='channelguide_upload_js';
			if(!file_exists(APPPATH. 'views/cadmin/Pages/'.$page.'.php'))
				{show_404();}
			$this->load->view('cadmin/Templates/header',$content);
			$this->load->view('cadmin/Pages/'.$page);
			$this->load->view('cadmin/Templates/footer',$content);
		}
		function upload_now(){
			if( $this->input->post()){
				$this->load->library('form_validation');
				$input=array(
					array(
						'field' => 'channelguideuploadimg',
						'label' => 'Email image',
						'rules' => 'trim|required'
					),
				);
				$this->load->library('form_validation');
				$this->form_validation->set_rules($input);
				$this->form_validation->set_error_delimiters('','');
				$this->form_validation->set_message('required','%s  is required');
				$form_error=array();
//---------------------file checking upload--------------------------\\
				//$filename='filebuttonemailupload'
				$filename1 = $_FILES['filebuttonchannelguideupload']['name'];
				$filesize1 = $_FILES['filebuttonchannelguideupload']['size'];
				$fileext1 = pathinfo($filename1, PATHINFO_EXTENSION);
				$allowed = array('jpg', 'png','','gif');
				if($filesize1 > 5000000){
					$form_error['channelguideuploadimg']='Image is larger than 5 MB  for Desktop image';
				}elseif(!in_array($fileext1, $allowed)){
					$form_error['channelguideuploadimg']='Image is invalid';
				}/*elseif(file_exists('assets/pdf/'.$filename1) && $filename1){
					$form_error['channelguideuploadimg']='Image name aleady been used by other';
				}*/else{
					$form_error['channelguideuploadimg']='';
				}
//---------------------file checking upload--------------------------\\				
				if( $this->form_validation->run()==false || $form_error['channelguideuploadimg'] !=''){
					foreach($input as $inputs){
						$form_error[$inputs['field']]=form_error($inputs['field']);
					}
					echo json_encode($form_error);
				}else{
				/*************************upload the file***************************/
						//foreach($filename as $filenames){
							$config['upload_path']		=	FCPATH . 'assets/pdf/';
							$config['allowed_types']	=	'jpg|pdf';
							$config['max_size']			=	5000;
							$config['max_width']		=	10000;
							$config['max_height']		=	10000;
							$config['overwrite'] 		=	TRUE;
							//$config['file_name']		=	$_FILES[$filenames]['name'];
	         				$this->load->library('upload', $config);
							$upload_file=$this->upload->do_upload('filebuttonchannelguideupload');
							//header( 'refresh: 1; url=http://www.phpsuperblog.com' );
							$saveupdate=array(
								'uploaded' => true
							);
							echo json_encode($saveupdate);
						//}	
					/*************************upload the file***************************/	
            	}
            }
		}
}
