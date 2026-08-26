<?php

class Survey extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Survey_model','Survey');
		$this->data = array(
			'css'=>array('survey'),
			'content'=>'view_survey',
			'javascript'=>'js/js_survey'
		);
	}

	function download(){
		$this->load->helper('download');
		force_download('../cablelinkwebsite/SOA_Survey_01_2018_InfoSheet.pdf',NULL);	
	}


	function success(){
		
		$data=$this->data;
		$data['css']=array('survey_success');
		$data['content']='includes/survey/success';
		$data['javascript']='js/js_survey';
		$this->load->view('includes/template',$data);

	}
		
	
	function index()
	{
		//check if login
		//check_login() ? redirect(base_url()) : FALSE;
		//load components to the template
		$data=$this->data;
		$this->load->view('includes/template',$data);
	}

	function apply()
	{
		if($this->input->post()){
			$this->load->library('form_validation');
			$inputs=array(
				array(
					'field'		=>'account_no',
					'label'		=>'Account No.',
					'rules'		=>'trim|required|sanitize|min_length[9]|max_length[9]|is_unique[survey.account_no]'
				),
				array(
					'field'		=>'email',
					'label'		=>'Email Address',
					'rules'		=>'trim|required|sanitize|valid_email|max_length[50]|is_unique[survey.email]'
				),
				array(
					'field'		=>'account_name',
					'label'		=>'Account Name',
					'rules'		=>'trim|required|sanitize|min_length[3]|max_length[50]'
				),
				array(
					'field'		=>'address',
					'label'		=>'Address',
					'rules'		=>'trim|required|sanitize|min_length[5]|max_length[500]'
				),
				array(
					'field'		=>'contact_number',
					'label'		=>'Contact Number',
					'rules'		=>'trim|required|sanitize|numeric|max_length[11]'
				),
				array(
					'field'		=>'sq1',
					'label'		=>'Service Quality 1'
				),
				array(
					'field'		=>'sq2',
					'label'		=>'Service Quality 2'
				),
				array(
					'field'		=>'sq3',
					'label'		=>'Service Quality 3'
				),
				array(
					'field'		=>'sq4',
					'label'		=>'Service Quality 4'
				),
				array(
					'field'		=>'sq5',
					'label'		=>'Service Quality 5'
				),
				array(
					'field'		=>'sq6',
					'label'		=>'Service Quality 6'
				),
				array(
					'field'		=>'sq7',
					'label'		=>'Service Quality 7'
				),
				array(
					'field'		=>'sq8',
					'label'		=>'Service Quality 8'
				),
				array(
					'field'		=>'sq9',
					'label'		=>'Service Quality 9'
				),
				array(
					'field'		=>'sq10',
					'label'		=>'Service Quality 10'
				),
				array(
					'field'		=>'sq11',
					'label'		=>'Service Quality 11'
				),
				array(
					'field'		=>'sq12',
					'label'		=>'Service Quality 12'
				),
				array(
					'field'		=>'cs1',
					'label'		=>'Customer Service 1'
				),
				array(
					'field'		=>'cs2',
					'label'		=>'Customer Service 2'
				),
				array(
					'field'		=>'cs3',
					'label'		=>'Customer Service 3'
				),
				array(
					'field'		=>'cs4',
					'label'		=>'Customer Service 4'
				),
				array(
					'field'		=>'cs5',
					'label'		=>'Customer Service 5'
				),
				array(
					'field'		=>'cs6',
					'label'		=>'Customer Service 6'
				),
				array(
					'field'		=>'cs7',
					'label'		=>'Customer Service 7'
				),
				array(
					'field'		=>'tech1',
					'label'		=>'Technician 1'
				),
				array(
					'field'		=>'tech2',
					'label'		=>'Technician 2'
				),
				array(
					'field'		=>'tech3',
					'label'		=>'Technician 3'
				),
				array(
					'field'		=>'tech4',
					'label'		=>'Technician 4'
				),
				array(
					'field'		=>'tech5',
					'label'		=>'Technician 5'
				),
				array(
					'field'		=>'tech6',
					'label'		=>'Technician 6'
				),
				array(
					'field'		=>'tech7',
					'label'		=>'Technician 7'
				)
			);
			$this->load->library('form_validation');
			$this->form_validation->set_rules($inputs);
			$this->form_validation->set_error_delimiters('','');
			$this->form_validation->set_message('required', '%s is required');
			$this->form_validation->set_message('is_unique', '%s is already registered.');
			
			if($this->form_validation->run()==FALSE){
				$form_error=array();
				foreach($inputs as $input){
					$form_error[$input['field']]=form_error($input['field']);
				}
				echo json_encode($form_error);
			}else{

				$application=array(
					'account_no'			=>$this->input->post('account_no', TRUE),
					'account_name'			=>$this->input->post('account_name', TRUE),
					'email'				=>$this->input->post('email', TRUE),
					'address'			=>$this->input->post('address', TRUE),
					'contact_number'		=>$this->input->post('contact_number', TRUE),
					'sq1'				=>$this->input->post('sq1', TRUE),
					'sq2'				=>$this->input->post('sq2', TRUE),
					'sq3'				=>$this->input->post('sq3', TRUE),
					'sq4'				=>$this->input->post('sq4', TRUE),
					'sq5'				=>$this->input->post('sq5', TRUE),
					'sq6'				=>$this->input->post('sq6', TRUE),
					'sq7'				=>$this->input->post('sq7', TRUE),
					'sq8'				=>$this->input->post('sq8', TRUE),
					'sq9'				=>$this->input->post('sq9', TRUE),
					'sq10'				=>$this->input->post('sq10', TRUE),
					'sq11'				=>$this->input->post('sq11', TRUE),
					'sq12'				=>$this->input->post('sq12', TRUE),
					'cs1'				=>$this->input->post('cs1', TRUE),
					'cs2'				=>$this->input->post('cs2', TRUE),
					'cs3'				=>$this->input->post('cs3', TRUE),
					'cs4'				=>$this->input->post('cs4', TRUE),
					'cs5'				=>$this->input->post('cs5', TRUE),
					'cs6'				=>$this->input->post('cs6', TRUE),
					'cs7'				=>$this->input->post('cs7', TRUE),
					'tech1'				=>$this->input->post('tech1', TRUE),
					'tech2'				=>$this->input->post('tech2', TRUE),
					'tech3'				=>$this->input->post('tech3', TRUE),
					'tech4'				=>$this->input->post('tech4', TRUE),
					'tech5'				=>$this->input->post('tech5', TRUE),
					'tech6'				=>$this->input->post('tech6', TRUE),
					'tech7'				=>$this->input->post('tech7', TRUE)	
				);
				$badang=array(
					'account_no'			=>$this->input->post('account_no', TRUE),
					'account_name'			=>$this->input->post('account_name', TRUE),
					'email'				=>$this->input->post('email', TRUE),
					'address'			=>$this->input->post('address', TRUE),
					'contact_number'		=>$this->input->post('contact_number', TRUE)	
				);
				$apply=$this->Survey->apply($application);
				$emailsmg=$this->send_email($badang);
				if($apply && $emailsmg){
					$form_redirect=array(
						'refresh_form'=>'survey-form',
						'reload_page'=>base_url().'survey/success'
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
				'smtp_host' => '103.5.63.75',//'203.118.244.163',//mail.cablelink.com.ph
				'smtp_port' => 25,
				//'smtp_user' => 'smtp_mis',
				//'smtp_pass' => '$mtpM!S1',   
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
			
			$key=str_replace("_"," ",$key);
			$sendData.='<li>
							<strong><span style="min-width:100px">'.ucfirst($key).'</span></strong> : '.$input.'
						</li>';
		}
		$sendData.='</ul>';
		
		$this->email->from('webmaster@cablelink.com.ph','CABLELINK WEBSITE');
		//$this->email->reply_to('webmaster@cablelink.com.ph','Adrian Causaren,Ronel Deita, Joann Moreno');
		$this->email->to('jdfeliciano@cablelink.com.ph');
		//$this->email->bcc('mis@cablelink.com.ph, jpmoreno@cablelink.com.ph');
		//$this->email->to('clpampilo@cablelink.com.ph');
		$this->email->subject($ContactData['account_name'].' '.$ContactData['account_no'].'(Survey)');
		$this->email->message($sendData);
		$send=$this->email->send();
		if($send){
			return TRUE;
		}
	}
	
	
}
