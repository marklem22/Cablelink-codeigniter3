<?php 
class Careers extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Careers_model','Careers');
		$this->load->helper(array('form', 'url'));
		$this->data = array(
			'css'=>array('new_careers'),
			// 'content'=>'view_careers', //-orig
			'content'=>'view_careers',
			'javascript'=>'js/js_careers'
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;
		//load featured
		$data['featured_career']=$this->Careers->get_featured_career();
		$this->load->view('includes/template',$data);
	}
	
	
	function success(){
		
		$data=$this->data;
		$data['css']=array('careers_success');
		$data['content']='includes/careers/success';
		$data['javascript']='js/js_common';
		$this->load->view('includes/template',$data);
		
	}
	
	function load_career()
	{
		//get id from url
		$career=$this->input->get('career', TRUE);
		//get single career
		$data['career']=$this->Careers->get_single_career($career);
		//get career detail
		$data['details']=$this->Careers->get_career_desc($data['career']['ID']);
		
		//$this->load->view('includes/promo/view_promo',$data);;
		
		$this->load->view('includes/careers/view_career',$data);
	}
	
	function load_featured(){
		$data=$this->data;
		$data['featured_career']=$this->Careers->get_featured_career();
		
		// $this->load->view('includes/careers/list',$data); //-orig
		$this->load->view('includes/careers/new_list',$data);
	}
	
	function upload_file()
	{
		if( $this->input->post() ){
			$this->load->library('form_validation');
			$inputs=array(
				array(
					'field'		=>'position',
					'label'		=>'Position',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'offices',
					'label'		=>'Offices',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'name',
					'label'		=>'Name',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'address',
					'label'		=>'Address',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'email',
					'label'		=>'Email Address',
					'rules'		=>'trim|sanitize|required|valid_email'
				),
				array(
					'field'		=>'contactno',
					'label'		=>'Contact No',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'dprivacy',
					'label'		=>'Test',
					'rules'		=>'trim|required|sanitize'
				)

			);
			$this->load->library('form_validation');
			$this->form_validation->set_rules($inputs);
			$this->form_validation->set_error_delimiters('','');
			$this->form_validation->set_message('required', '%s is required');
			
			$form_error=array();
			/*************** for file checking *****************/
			//$filename = $_FILES['resume']['name'];
			//$filesize = $_FILES["resume"]["size"];
			//$ext = pathinfo($filename, PATHINFO_EXTENSION);
			//$allowed = array('jpg', 'png', 'pdf', 'doc', 'docx', 'zip');
			//if ($filename=='') {
			//	$form_error['resume']='No file chosen';
			//}elseif( ! in_array( $ext, $allowed ) ){
			//	$form_error['resume']='File is invalid';
			//}elseif( $filesize > 5000000 ){
			//	$form_error['resume']='File is larger than 5 MB';
			//}else{
			//	$form_error['resume']='';
			//}
			/*************************************************/
			
			if( $this->form_validation->run()==FALSE ){ //|| $form_error['resume']!='' 
				foreach($inputs as $input){
					$form_error[$input['field']]=form_error($input['field']);
				}
				echo json_encode( $form_error );
			}else{
				/*************** for file uploading *****************/
				
		//$config['upload_path']          = '../cablelinkwebsite/uploads/';
                //$config['allowed_types']        = 'jpg|png|pdf|doc|docx|zip';
                //$config['max_size']             = 5000;
                //$config['max_width']            = 1024;
                //$config['max_height']           = 1024;
		//$config['file_name']            = date('Ymd').time();

                //$this->load->library('upload', $config);
				//$upload_file=$this->upload->do_upload('resume');
				
				/****************************************************/
				
				/*************** for db saving *********************/
				
				$info=array(
					'position'		=>$this->input->post('position', TRUE),
					'offices'		=>$this->input->post('offices', TRUE),
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'contactno'		=>$this->input->post('contactno', TRUE),

				); //	'filename'		=>$config['file_name'].'.'.$ext 
				$submit_file=$this->Careers->submit_application($info);
				
				/*************** for email sending *********************/
				
				$emailsmg=$this->send_email($info);
				
				/****************************************************/
				// $upload_file && $submit_file && 
				if($emailsmg) 
				{
					$form_redirect=array(
						'refresh_form'=>'career-form',
						'reload_page'=>base_url().'careers/success'
					);
					
					echo json_encode($form_redirect);
				}
				else
				{
					$form_redirect=array(
						'refresh_form'=>'career-form',
						'reload_page'=>base_url().'unavailable'
					);
					
					echo json_encode($form_redirect);
				}
			}
		}
    		
	}
	
	function send_email($ContactData)
	{
		
		$this->load->library('email');
		$config = Array(
				'protocol' 	=> 'smtp',
				'smtp_host' => '103.5.63.75',//mail.cablelink.com.ph
				'smtp_port' => 25,  
				'mailtype'  => 'html',
				'charset'   => 'utf-8',
				'priority'	=> 1,
				'wordwrap'	=> TRUE,
				'newline'	=> "\r\n",
				'crlf'		=> "\r\n"
		);
		$this->email->initialize($config);
		
		$sendData='<ul style="list-style:none">';
		foreach($ContactData as $key=>$input){
			if($key=="position"){
				$convert_position=$this->Careers->get_career_using_id($input);
				$input=$convert_position['job_title'];
				$key="Selected job position";
			}
			if($key=="offices"){
				$key="Designation";
			}
			if($key=="contactno"){
				$key="Contact Number";
			}
			
			$key=str_replace("_"," ",$key);
			$sendData.='<li>
							<strong><span style="min-width:100px">'.ucfirst($key).'</span></strong> : '.$input.'
						</li>';
		}
		$sendData.='</ul>';
		
		$this->email->from('webmaster@cablelink.com.ph','CABLELINK WEBSITE');
		//$this->email->reply_to('webmaster@cablelink.com.ph','Adrian Causaren,Ronel Deita, Joann Moreno');
		$this->email->to('hrd@cablelink.com.ph');
                //$this->email->to('jmvillamartin@cablelink.com.ph');
		//$this->email->cc('clpampilo@cablelink.com.ph');
		$position=$this->Careers->get_career_using_id($ContactData['position']);
		$this->email->subject($ContactData['name'].'('.$position['job_title'].')');
		//$this->email->attach('../cablelinkwebsite/uploads/'.$ContactData['filename']);
		$this->email->message($sendData);
		$send=$this->email->send();
		if($send){
			return TRUE;
		}
	}
		
}