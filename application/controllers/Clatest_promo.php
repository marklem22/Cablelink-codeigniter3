<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Clatest_promo extends CI_Controller 
{
	function __construct(){	
		parent::__construct();
		$this->load->Model('cadmin/Latest_promo_model','latest_promo');
		$this->load->helper('url');
		$this->load->library('session');
	}
		public function index($page='view_latest_promo'){

			$content['css']='header';
			$content['javascript']='latest_promo_js';
			if(!file_exists(APPPATH 
				. 'views/cadmin/Pages/'.$page.'.php'))
				{show_404();}
			$this->load->view('cadmin/Templates/header',$content);
			$this->load->view('cadmin/Pages/'.$page, array('error' => ' ' ));
			$this->load->view('cadmin/Templates/footer',$content);
		}
		function get_latest_promo_data(){
			$result = $this->latest_promo->get_latest_promo_data();
			echo json_encode($result);
		}
		function get_mechanics_data(){
			$result_mechanics = $this->latest_promo->get_mechanics_data();
			echo json_encode($result_mechanics);
		}
		//for deletion files
		function delete_latest_promo_data(){
			$del_succ = $this->latest_promo->delete_latest_promo_data();
			echo json_encode($del_succ);
		}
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
				$filename=array('filebuttonmain','filebuttonbg'); //mycode

				$filename1 = $_FILES['filebuttonmain']['name'];
				$filesize1 = $_FILES['filebuttonmain']['size'];
				$filename2 = $_FILES['filebuttonbg']['name'];
				$filesize2 = $_FILES['filebuttonbg']['size'];

				$fileext1 = pathinfo($filename1, PATHINFO_EXTENSION);
				$fileext2 = pathinfo($filename2, PATHINFO_EXTENSION);

				$filenameinfo1 = pathinfo($filename1, PATHINFO_FILENAME);
				$filenameinfo2 = pathinfo($filename2, PATHINFO_FILENAME);

				//----------------allowed ext and mime-----------------//
				$allowed = array('jpg', 'png','','gif');
				$allowedMimes = ['image/jpeg', 'image/png', 'image/gif'];
				//----------------allowed ext and mime-----------------//


				//-------------------get mime type---------------------//
				if($this->input->post('mainimg')!='' &&  $_FILES['filebuttonmain']['name'] != ''){
					$finfo = finfo_open(FILEINFO_MIME_TYPE);
					$mimemainimg = finfo_file($finfo, $_FILES['filebuttonmain']['tmp_name']);
					finfo_close($finfo);
				}
				if($this->input->post('bgimg')!='' &&  $_FILES['filebuttonbg']['name'] != ''){
					$finfo = finfo_open(FILEINFO_MIME_TYPE);
					$mimebgimg = finfo_file($finfo, $_FILES['filebuttonbg']['tmp_name']);
					finfo_close($finfo);
				}
				//-------------------get mime type---------------------//	

				//---------------get height and width------------------//	
				if($this->input->post('mainimg')!='' && $_FILES['filebuttonmain']['name'] != ''){
					$fileImgWH1 = getimagesize($_FILES['filebuttonmain']['tmp_name']);
				}else{
					$fileImgWH1 = array (0 , 0);
				}

				if($this->input->post('bgimg')!='' && $_FILES['filebuttonbg']['name'] != ''){
					$fileImgWH2 = getimagesize($_FILES['filebuttonbg']['tmp_name']);
				}else{
					$fileImgWH2 = array (0 , 0);
				}
				//---------------get height and width------------------//	


				if($filesize1 > 5000000){
					$form_error['mainimg']='Image is larger than 5 MB  for main image';
				}elseif(!in_array($fileext1, $allowed) && !in_array($mimemainimg, $allowedMimes) || $fileImgWH1==false){
					$form_error['mainimg']='Main image is invalid';
				}elseif(file_exists('assets/img/promo/'.$filename1) && $filename1){
					$form_error['mainimg']='Main Image name aleady been used by other';
				}elseif(strpos($filenameinfo1,".")!==false){
					$form_error['mainimg']='Main image filename is invalid';
				}else{
					$form_error['mainimg']='';
				}
				

				if($filesize2 > 5000000){
					$form_error['bgimg']='Image is larger than 5 MB  for background image';
				}elseif(!in_array($fileext2, $allowed)  && !in_array($mimebgimg, $allowedMimes) || $fileImgWH2==false){
					$form_error['bgimg']='Background image is invalid';
				}elseif(file_exists('assets/img/promo/'.$filename2) && $filename2){
					$form_error['bgimg']='Background Image name aleady been used by other'; 
				}elseif(strpos($filenameinfo2,".")!==false){
					$form_error['bgimg']='Background image filename is invalid';
				}else{
					$form_error['bgimg']='';
				} 
//---------------------file checking upload--------------------------\\				
				if( $this->form_validation->run()==false || $form_error['mainimg'] !='' || $form_error['bgimg'] !=''){
					foreach($input as $inputs){
						$form_error[$inputs['field']]=form_error($inputs['field']);
					}
					echo json_encode($form_error);
				}else{
				/*************************upload the file***************************/
						/*oreach($filename as $filenames){
							$config['upload_path']		=	'../assets/img/promo/';
							$config['allowed_types']	=	'gif|jpg|png';
							$config['max_size']			=	5000;
							$config['max_width']		=	3000;
							$config['max_height']		=	1000;
							//$config['file_name']		=	$_FILES[$filenames]['name'];

	         				$this->load->library('upload', $config);
							$upload_file=$this->upload->do_upload($filenames);
						}	*/
						// $filename=array('filebuttonmain','filebuttonbg');
						// foreach($filename as $filenames){
							$config['upload_path']		=	FCPATH . '/assets/img/promo/'; //FCPATH root folder
							$config['allowed_types']	=	'gif|jpg|png';
							$config['max_size']			=	5000;
							// $config['max_width']		=	3000;
							// $config['max_height']	=	1000;
							//$config['file_name']		=	$_FILES[$filenames]['name'];

	         				$this->load->library('upload', $config);
							$this->upload->do_upload('filebuttonmain');

							/*Destroy hidden scripts in metadata*/
							// $uploadData = $this->upload->data();
							// $uploadedFilePath = $uploadData['full_path'];	

							// $type = $uploadData['image_type'];
							// switch ($type) {
							// 	case 'gif':
							// 		$gif = imagecreatefromgif($uploadedFilePath);
							// 		if ($gif) {
							// 			// Overwrite the uploaded image with a clean one
							// 			imagegif($gif, $uploadedFilePath);
							// 			imagedestroy($gif);
							// 		} else {
							// 			unlink($uploadedFilePath);
							// 		}
							// 	break;
							// 	case 'jpeg':
							// 		$img = imagecreatefromjpeg($uploadedFilePath);
							// 		if ($img) {
							// 			imagejpeg($img, $uploadedFilePath);
							// 			imagedestroy($img);
							// 		} else {
							// 			unlink($uploadedFilePath);
							// 		}
							// 	break;
							// 	case 'png':
							// 		$png = imagecreatefrompng($uploadedFilePath);
							// 		if ($png) {
							// 			imagepng($png, $uploadedFilePath);
							// 			imagedestroy($png);
							// 		} else {
							// 			unlink($uploadedFilePath);
							// 		}
							// 	break;
							// }
							/*Destroy hidden comment in metadata*/
						// }	
					/*************************upload the file***************************/	
					/*************************saving records***************************/
					$img_home = str_replace(" ","_",$this->input->post('mainimg'));
					$img_bg = str_replace(" ","_",$this->input->post('bgimg'));
					$remSpecialChar = preg_replace('/[^a-zA-Z0-9\s\-]/', '', $this->input->post('name')); // removes special character except numbers and -

					$datatosave=array(
						'name' 				=>$remSpecialChar,
						'title'				=>$this->input->post('title'),
						'detail'			=>$this->input->post('detail', false),
						'img_home'			=>$img_home,
						'img_bg'			=>$img_bg,
						'google_form'		=>$this->input->post('google_form'),
						'promo_form'		=>$this->input->post('promo_form'),
						'display'			=>$this->input->post('showhide'),
						'expired'			=>$this->input->post('yesno'),
					);

					$hidid=$this->input->post('hid');
					$hidid=array(
						'id'	=>$this->input->post('hid'),
						'file1'	=>'',
						'file2'	=>'',
					);	
						$SA_UP = $this->latest_promo->record_latest_promo($datatosave,$hidid);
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