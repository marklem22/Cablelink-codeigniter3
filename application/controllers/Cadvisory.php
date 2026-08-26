<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Cadvisory extends CI_Controller 
{
	function __construct(){	
		parent::__construct();
		$this->load->Model('cadmin/Advisory_model','advisory');
		$this->load->helper('url');
		$this->load->library('session');
	}
		public function index($page='view_advisory'){

			$content['css']='header';
			$content['javascript']='advisory_js';
			if(!file_exists(APPPATH 
				. 'views/cadmin/Pages/'.$page.'.php'))
				{show_404();}
			$this->load->view('cadmin/Templates/header',$content);
			$this->load->view('cadmin/Pages/'.$page);
			$this->load->view('cadmin/Templates/footer',$content);
		}
		function get_advisory_table(){
			$result   = $this->advisory->get_advisory_table();
			echo json_encode($result);
		}
		//for deletion files
		function delete_advisory_data(){
			$del_succ = $this->advisory->delete_advisory_data();
			echo json_encode($del_succ);
		}
		function upload_now(){
			if( $this->input->post()){
				$this->load->library('form_validation');
				$input=array(
					array(
						'field' => 'title',
						'label' => 'Title',
						'rules' => 'trim|required'
					),
					/*array(
						'field' => 'bannerlinktarget',
						'label' => 'Banner Link Target',
						'rules' => 'trim|required'	
					),*/
					// array(
					// 	'field' => 'subheading',
					// 	'label' => 'Subheading',
					// 	'rules' => 'trim|required'	
					// ),
					array(
						'field' => 'column',
						'label' => 'Column',
						'rules' => 'trim|required'	
					),
					/*array(
						'field' => 'bannerlink',
						'label' => 'Banner Link',
						'rules' => 'trim|required'	
					),
					array(
						'field' => 'displayorder',
						'label' => 'Display Order',
						'rules' => 'trim|required'	
					)*/
				);
				$this->load->library('form_validation');
				$this->form_validation->set_rules($input);
				$this->form_validation->set_error_delimiters('','');
				$this->form_validation->set_message('required','%s  is required');

				$form_error=array();
//---------------------file checking upload--------------------------\\
				/*$filename=array('filebuttondesktop','filebuttonmobile');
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
				}elseif(file_exists('assets/img/carousel/'.$filename1) && $filename1){
					$form_error['desktopimg']='Desktop Image name aleady been used by other';
				}else{
					$form_error['desktopimg']='';
				}
				

				if($filesize2 > 5000000){
					$form_error['mobileimg']='Image is larger than 5 MB  for Mobile image';
				}elseif(!in_array($fileext2, $allowed)){
					$form_error['mobileimg']='Mobile image is invalid';
				}elseif(file_exists('assets/img/promo/'.$filename2) && $filename2){
					$form_error['mobileimg']='Mobile Image name aleady been used by other'; 
				}else{
					$form_error['mobileimg']='';
				} || $form_error['desktopimg'] !='' || $form_error['mobileimg'] !=''*/
//---------------------file checking upload--------------------------\\				
				if( $this->form_validation->run()==false){
					foreach($input as $inputs){
						$form_error[$inputs['field']]=form_error($inputs['field']);
					}
					echo json_encode($form_error);
				}else{
				/*************************upload the file***************************/
						// oreach($filename as $filenames){
							$config['upload_path']		=	FCPATH . '/assets/img/advisory/';
							$config['allowed_types']	=	'gif|jpg|png';
							$config['max_size']			=	5000;
							// $config['max_width']		=	3000;
							// $config['max_height']	=	1000;
							//$config['file_name']		=	$_FILES[$filenames]['name'];

							
	         				$this->load->library('upload', $config);
							$upload_file=$this->upload->do_upload('filebuttonmain');

							/*|-====================--ERROR CHECKER--=======================-|*/
							/*| Comment the two line of code above before using this checker |*/
	         					// $this->load->library('upload', $config);
								// // $this->upload->do_upload('filebuttonmain');
								// if (!is_dir($config['upload_path'])) {
								// 	$error = array('error' => 'Upload directory does not exist! Path: ' . $config['upload_path']);
								// 	echo json_encode($error);
								// } else {
								// 	    if ( ! $this->upload->do_upload('filebuttonmain'))
								// 	    {
								// 	    	$error = array('error' => $this->upload->display_errors());
								// 	    	echo json_encode($error);
								// 	    } else {
								// 	    	$data = array('upload_data' => $this->upload->data());
								// 	    	echo json_encode($data);
								// 	    }
								// }
							/*|-=====================--ERROR CHECKER--======================-|*/
						// }	
					/*************************upload the file***************************/	
					/*************************saving records***************************/
					$img_name_bg = str_replace(" ","_",$this->input->post('mainimg'));

					$datatosave=array(
						'title' 			=>$this->input->post('title'),
						'under_title'		=>$this->input->post('subheading'),
						'column_no'			=>$this->input->post('column'),
						'img_name_bg'		=>$img_name_bg,
						'display'			=>$this->input->post('showhide'),
					);

					$hidid=$this->input->post('hid');
					$hidid=array(
						'id'	=>$this->input->post('hid'),
						'file1'	=>'',
						'file2'	=>'',
					);	
						$SA_UP = $this->advisory->record_latest_advisory($datatosave,$hidid);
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

