<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Ctroubleshoot extends CI_Controller 
{
function __construct()
	{	
		parent::__construct();
		$this->load->Model('cadmin/troubleshoot_model','flyers');
		//$this->load->Model('Index_model');
		$this->load->helper('cookie');
		$this->load->helper('url');
		$this->load->library('session');
		//$this->load->helper('file');
		//$this->load->library('user_agent');
	}	
		public function index($page='view_troubleshoot')
		{
		//promo
		//$data['carouseldata']=$this->carousel->get_carousel_data();
			$content['css']='index.css';
			$content['javascript']='troubleshoot_js';
			//$content['javascript']='/pages/js/index_js.php';
			if(!file_exists(APPPATH. 'views/cadmin/Pages/'.$page.'.php'))
				{show_404();}

			// if(!$this->input->cookie('user', TRUE)){
			// 	redirect(base_url('cindex'));
			// }

			/*session
			// if(!$this->session->has_userdata('testsession')){
			// 	// redirect('/cindex', 'refresh');
			// 	redirect(base_url('cindex'));
			// 	// redirect()->to('/cindex'); 
			// }
			// $data['session'] = $this->session->has_userdata('testsession');
			*/

			//$data['title']=ucfirst($page);
			//$data['post'] = $this->postmodel->getpost('home');
			//$this->output->enable_profiler(TRUE);
			$this->load->view('cadmin/Templates/header',$content);
			$this->load->view('cadmin/Pages/'.$page);
			$this->load->view('cadmin/Templates/footer',$content);
		}
		
		function get_cabletv_data(){
			$result = $this->flyers->get_cabletv_data();
			echo json_encode($result);
		}
		//for deletion files
		function delete_cabletv_data(){
			$del_succ = $this->flyers->delete_cabletv_data();
			echo json_encode($del_succ);
		}
		//for uploading files
		function upload_now(){
			if( $this->input->post()){
				$this->load->library('form_validation');
				$input=array(
					// array(
					// 	'field' => 'name',
					// 	'label' => 'Name',
					// 	'rules' => 'trim|required'
					// ),
					/*array(
						'field' => 'bannerlinktarget',
						'label' => 'Banner Link Target',
						'rules' => 'trim|required'	
					),*/
					// array(
					// 	'field' => 'title',
					// 	'label' => 'Title',
					// 	'rules' => 'trim|required'	
					// ),
					/*array(
						'field' => 'bannerlink',
						'label' => 'Banner Link',
						'rules' => 'trim|required'	
					),*/
					// array(
					// 	'field' => 'displayorder',
					// 	'label' => 'Display Order',
					// 	'rules' => 'trim|required'	
					// )
				);
				$this->load->library('form_validation');
				$this->form_validation->set_rules($input);
				$this->form_validation->set_error_delimiters('','');
				$this->form_validation->set_message('required','%s  is required');

				$form_error=array();
//---------------------file checking upload--------------------------\\
				$filename=array('filebuttondesktop'); //,'filebuttonmobile'
				$filenamepdf=array('filebuttonpdf');

				$filename1 = $_FILES['filebuttondesktop']['name'];
				$filesize1 = $_FILES['filebuttondesktop']['size'];

				// $filename2 = $_FILES['filebuttonmobile']['name'];
				// $filesize2 = $_FILES['filebuttonmobile']['size'];
				
				$fileext1 = pathinfo($filename1, PATHINFO_EXTENSION);
				// $fileext2 = pathinfo($filename2, PATHINFO_EXTENSION);

				$filenameinfo1 = pathinfo($filename1, PATHINFO_FILENAME);
				// $filenameinfo2 = pathinfo($filename2, PATHINFO_FILENAME);

				//----------------allowed ext and mime-----------------//
				$allowed = array('jpg', 'png', '', 'gif', 'pdf');
				$allowedMimes = ['image/jpeg', 'image/png', 'image/gif'];
				//----------------allowed ext and mime-----------------//

				//-------------------get mime type---------------------//
				if($this->input->post('desktopimg')!='' &&  $_FILES['filebuttondesktop']['name'] != ''){
					$finfo = finfo_open(FILEINFO_MIME_TYPE);
					$mimedesktop = finfo_file($finfo, $_FILES['filebuttondesktop']['tmp_name']);
					finfo_close($finfo);
				}
				// if($this->input->post('mobileimg')!='' &&  $_FILES['filebuttonmobile']['name'] != ''){
				// 	$finfo = finfo_open(FILEINFO_MIME_TYPE);
				// 	$mimemobile = finfo_file($finfo, $_FILES['filebuttonmobile']['tmp_name']);
				// 	finfo_close($finfo);
				// }
				//-------------------get mime type---------------------//		

				//---------------get height and width------------------//	
				if($this->input->post('desktopimg')!='' && $_FILES['filebuttondesktop']['name'] != ''){
					$fileImgWH1 = getimagesize($_FILES['filebuttondesktop']['tmp_name']);
				}else{ 
				// if file upload is null or empty, set the array to 0, so it wont show as error. 
				// (getimagesize()->cannot be empty).
					$fileImgWH1 = array (0 , 0); 
				}
				
				// if($this->input->post('mobileimg')!='' && $_FILES['filebuttonmobile']['name'] != ''){
				// 	$fileImgWH2 = getimagesize($_FILES['filebuttonmobile']['tmp_name']);
				// }else{
				// 	$fileImgWH2 = array (0 , 0);
				// }
				//---------------get height and width------------------//	

				if($filesize1 > 5000000){
					$form_error['desktopimg']='Image is larger than 5 MB  for Desktop image';
				}elseif(!in_array($fileext1, $allowed) && !in_array($mimedesktop, $allowedMimes) || $fileImgWH1 == false){
					$form_error['desktopimg']='Desktop image is invalid';
				}elseif(file_exists('assets/img/cabletv/'.$filename1) && $filename1){
					$form_error['desktopimg']='Desktop Image name already been used by other.';
				// }elseif($fileImgWH1[0] > 3000){ //width
				// 	$form_error['desktopimg']='Image width exceeds the allowed 3000 pixels.';
				// }elseif($fileImgWH1[1] > 1000){ //height
				// 	$form_error['desktopimg']='Image height exceeds the allowed 1000 pixels.';
				}elseif(strpos($filenameinfo1,".")!==false){
					$form_error['desktopimg']='Desktop image filename is invalid';
				}else{
					$form_error['desktopimg']='';
				}
				


				// if($filesize2 > 5000000){
				// 	$form_error['mobileimg']='Image is larger than 5 MB  for Mobile image';
				// }elseif(!in_array($fileext2, $allowed) && !in_array($mimemobile, $allowedMimes) || $fileImgWH2 == false){
				// 	$form_error['mobileimg']='Mobile image is invalid';
				// }elseif(file_exists('assets/img/cabletv/'.$filename2) && $filename2){
				// 	$form_error['mobileimg']='Mobile Image name already been used by other';
				// }elseif($fileImgWH2[0] > 3000){ //width
				// 	$form_error['mobileimg']='Image width exceeds the allowed 3000 pixels.';
				// }elseif($fileImgWH2[1] > 1000){ //height
				// 	$form_error['mobileimg']='Image height exceeds the allowed 1000 pixels.';
				// }elseif(strpos($filenameinfo2,".")!==false){
				// 	$form_error['mobileimg']='Mobile image filename is invalid';
				// }else{
				// 	$form_error['mobileimg']='';
				// }
//---------------------file checking upload--------------------------\\				
				if($form_error['desktopimg'] !=''){ // || $form_error['mobileimg'] !='' // $this->form_validation->run()==false || 
					foreach($input as $inputs){
						$form_error[$inputs['field']]=form_error($inputs['field']);
					}
					echo json_encode($form_error);
				}else{
				/*************************upload the file***************************/
						foreach($filename as $filenames){
							$config['upload_path']		=	FCPATH . 'assets/pdf/';
							$config['allowed_types']	=	'gif|jpg|png';
							$config['max_size']			=	5000;
							// $config['max_width']		=	3000;
							// $config['max_height']		=	1000;
							//$config['file_name']		=	$_FILES[$filenames]['name'];

	         				$this->load->library('upload', $config);
							$upload_file=$this->upload->do_upload($filenames);

							/*remove exif metadata*/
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
							/*remove exif metadata*/
						}	

						foreach($filenamepdf as $filenames){
							$config['upload_path']		=	FCPATH . 'assets/pdf/';
							$config['allowed_types']	=	'gif|jpg|png|pdf';
							$config['max_size']			=	5000;
							// $config['max_width']		=	3000;
							// $config['max_height']		=	1000;
							//$config['file_name']		=	$_FILES[$filenames]['name'];

	         				$this->load->library('upload', $config);
							$upload_file=$this->upload->do_upload($filenames);
						}	
					/*************************upload the file***************************/	
					/*************************saving records***************************/
					$img_name_bg = str_replace(" ","_",$this->input->post('desktopimg'));
					$pdfname = str_replace(" ","_",$this->input->post('pdf'));

					$datatosave=array(
						'Category' 		=>$this->input->post('package'),
						// 'name' 				=>$this->input->post('name'),
						'Youtube'				=>$this->input->post('title'),
						'Troubleshoot_img'		=>$img_name_bg,
						'PDF'					=>$pdfname,
						// 'banner_link'		=>$this->input->post('bannerlink'),
						// 'banner_link_target'=>$this->input->post('bannerlinktarget'),
						'display'			=>$this->input->post('showhide'),
						// 'display_order'		=>$this->input->post('displayorder'),
					);

					//$hidid=$this->input->post('hid');
					$hidid=array(
						'id'	=>$this->input->post('hid'),
						// 'file1'	=>$filename1,
						// 'file2'	=>$filename2,
						'file1'	=>'',
						'file2'	=>'',
					);	
						$SA_UP = $this->flyers->record_cabletv($datatosave,$hidid);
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