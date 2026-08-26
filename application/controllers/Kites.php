<?php 
class Kites extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Kites_model','kites');
		$this->data = array(
			'css'=>array('kites'),
			'content'=>'view_kites',
			'javascript'=>'js/js_kites',
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;
		$this->load->view('includes/template',$data);
	}
	
	function success(){
		
		$data=$this->data;
		$data['css']=array('kites_success');
		$data['content']='includes/kites/success';
		$data['javascript']='js/js_common';
		$this->load->view('includes/template',$data);
		
	}
	
	function register()
	{
		if($this->input->post()){
			$this->load->library('form_validation');
			$inputs=array(
				array(
					'field'		=>'name',
					'label'		=>'NAME',
					'rules'		=>'trim|required|sanitize'
				),
				array(
					'field'		=>'address',
					'label'		=>'ADDRESS',
					'rules'		=>'trim|required|sanitize|min_length[5]|max_length[500]'
				),
				array(
					'field'		=>'account_no',
					'label'		=>'ACCOUNT NUMBER',
					'rules'		=>'trim|required|sanitize|exact_length[9]|numeric'
				),
				array(
					'field'		=>'contact',
					'label'		=>'CONTACT NO',
					'rules'		=>'trim|required|sanitize'
				),
				array(
					'field'		=>'email',
					'label'		=>'EMAIL',
					'rules'		=>'trim|required|sanitize|valid_email|max_length[50]'
				),
				array(
					'field'		=>'name1',
					'label'		=>'NAME OF ATTENDEES'
				),
				array(
					'field'		=>'name2',
					'label'		=>'NAME OF ATTENDEES'
				),
				array(
					'field'		=>'name3',
					'label'		=>'NAME OF ATTENDEES'
				),
				array(
					'field'		=>'name4',
					'label'		=>'NAME OF ATTENDEES'
				),
				array(
					'field'		=>'name5',
					'label'		=>'NAME OF ATTENDEES'
				),
				array(
					'field'		=>'age1',
					'label'		=>'AGE'
				),
				array(
					'field'		=>'age2',
					'label'		=>'AGE'
				),
				array(
					'field'		=>'age3',
					'label'		=>'AGE'
				),
				array(
					'field'		=>'age4',
					'label'		=>'AGE'
				),
				array(
					'field'		=>'age5',
					'label'		=>'AGE'
				),
				array(
					'field'		=>'question',
					'label'		=>'question'
				)
			);
			$this->load->library('form_validation');
			$this->form_validation->set_rules($inputs);
			$this->form_validation->set_error_delimiters('','');
			$this->form_validation->set_message('required', '%s is required');
			if($this->form_validation->run()==FALSE){
				$form_error=array();
				foreach($inputs as $input){
					$form_error[$input['field']]=form_error($input['field']);
				}
				echo json_encode($form_error);
			}else{
				//start
				if ($this->input->post('account_no')=='000000000'){

				if ($this->input->post('name2') == ''){
				$reg=array(
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'contact'		=>$this->input->post('contact', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'Name'			=>$this->input->post('name1', TRUE),
					'Age'			=>$this->input->post('age1', TRUE)
				);
				}
				else if ($this->input->post('name3') == '') {
					$reg=array(
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'contact'		=>$this->input->post('contact', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'Name of Attendee 1'	=>$this->input->post('name1', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 1'	=>$this->input->post('age1', TRUE),
					'Name of Attendee 2'	=>$this->input->post('name2', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 2'	=>$this->input->post('age2', TRUE)
				);	
				}
				else if ($this->input->post('name4') == '') {
					$reg=array(
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'contact'		=>$this->input->post('contact', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'Name of Attendee 1'	=>$this->input->post('name1', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 1'	=>$this->input->post('age1', TRUE),
					'Name of Attendee 2'	=>$this->input->post('name2', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 2'	=>$this->input->post('age2', TRUE),
					'Name of Attendee 3'	=>$this->input->post('name3', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 3'	=>$this->input->post('age3', TRUE)
				);	
				}
				else if ($this->input->post('name5') == '') {
					$reg=array(
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'contact'		=>$this->input->post('contact', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'Name of Attendee 1'	=>$this->input->post('name1', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 1'	=>$this->input->post('age1', TRUE),
					'Name of Attendee 2'	=>$this->input->post('name2', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 2'	=>$this->input->post('age2', TRUE),
					'Name of Attendee 3'	=>$this->input->post('name3', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 3'	=>$this->input->post('age3', TRUE),
					'Name of Attendee 4'	=>$this->input->post('name4', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 4'	=>$this->input->post('age4', TRUE)

				);	
				}
				else {
					$reg=array(
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'contact'		=>$this->input->post('contact', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'Name of Attendee 1'	=>$this->input->post('name1', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 1'	=>$this->input->post('age1', TRUE),
					'Name of Attendee 2'	=>$this->input->post('name2', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 2'	=>$this->input->post('age2', TRUE),
					'Name of Attendee 3'	=>$this->input->post('name3', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 3'	=>$this->input->post('age3', TRUE),
					'Name of Attendee 4'	=>$this->input->post('name4', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 4'	=>$this->input->post('age4', TRUE),
					'Name of Attendee 5'	=>$this->input->post('name5', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 5'	=>$this->input->post('age5', TRUE)
				);	
				}
				}
				else {
					if ($this->input->post('name2') == ''){
					$reg=array(
					'account_no'		=>$this->input->post('account_no', TRUE),
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'contact'		=>$this->input->post('contact', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'Name'			=>$this->input->post('name1', TRUE),
					'Age'			=>$this->input->post('age1', TRUE)
				);
				}
				else if ($this->input->post('name3') == '') {
					$reg=array(
					'account_no'		=>$this->input->post('account_no', TRUE),
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'contact'		=>$this->input->post('contact', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'Name of Attendee 1'	=>$this->input->post('name1', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 1'	=>$this->input->post('age1', TRUE),
					'Name of Attendee 2'	=>$this->input->post('name2', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 2'	=>$this->input->post('age2', TRUE)
				);	
				}
				else if ($this->input->post('name4') == '') {
					$reg=array(
					'account_no'		=>$this->input->post('account_no', TRUE),
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'contact'		=>$this->input->post('contact', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'Name of Attendee 1'	=>$this->input->post('name1', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 1'	=>$this->input->post('age1', TRUE),
					'Name of Attendee 2'	=>$this->input->post('name2', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 2'	=>$this->input->post('age2', TRUE),
					'Name of Attendee 3'	=>$this->input->post('name3', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 3'	=>$this->input->post('age3', TRUE)
				);	
				}
				else if ($this->input->post('name5') == '') {
					$reg=array(
					'account_no'		=>$this->input->post('account_no', TRUE),
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'contact'		=>$this->input->post('contact', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'Name of Attendee 1'	=>$this->input->post('name1', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 1'	=>$this->input->post('age1', TRUE),
					'Name of Attendee 2'	=>$this->input->post('name2', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 2'	=>$this->input->post('age2', TRUE),
					'Name of Attendee 3'	=>$this->input->post('name3', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 3'	=>$this->input->post('age3', TRUE),
					'Name of Attendee 4'	=>$this->input->post('name4', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 4'	=>$this->input->post('age4', TRUE)

				);	
				}
				else {
					$reg=array(
					'account_no'		=>$this->input->post('account_no', TRUE),
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'contact'		=>$this->input->post('contact', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'Name of Attendee 1'	=>$this->input->post('name1', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 1'	=>$this->input->post('age1', TRUE),
					'Name of Attendee 2'	=>$this->input->post('name2', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 2'	=>$this->input->post('age2', TRUE),
					'Name of Attendee 3'	=>$this->input->post('name3', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 3'	=>$this->input->post('age3', TRUE),
					'Name of Attendee 4'	=>$this->input->post('name4', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 4'	=>$this->input->post('age4', TRUE),
					'Name of Attendee 5'	=>$this->input->post('name5', TRUE),
					'Age &nbsp;&nbsp;&nbsp;of Attendee 5'	=>$this->input->post('age5', TRUE)
				);	
				}
				}//dulo

				$walalang=array(
					'name1'			=>$this->input->post('name1', TRUE),
					'name2'			=>$this->input->post('name2', TRUE),
					'name3'			=>$this->input->post('name3', TRUE),
					'name4'			=>$this->input->post('name4', TRUE),
					'name5'			=>$this->input->post('name5', TRUE),
					'age1'			=>$this->input->post('age1', TRUE),
					'age2'			=>$this->input->post('age2', TRUE),
					'age3'			=>$this->input->post('age3', TRUE),
					'age4'			=>$this->input->post('age4', TRUE),
					'age5'			=>$this->input->post('age5', TRUE),
					'question'		=>$this->input->post('question', TRUE),
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'contact'		=>$this->input->post('contact', TRUE),
					'account_no'		=>$this->input->post('account_no', TRUE),
					'email'			=>$this->input->post('email', TRUE)
				);
				$leavemsg=$this->kites->register($walalang);
				$emailsmg=$this->send_email($reg);
				if($leavemsg && $emailsmg){
					$form_redirect=array(
						'refresh_form'=>'kites-form',
						'reload_page'=>base_url().'kites/success'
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
			$sendData.='<li>
							<strong><span style="min-width:100px">'.ucfirst($key).'</span></strong> : '.$input.'
						</li>';
		}
		$sendData.='</ul>';
		
		$this->email->from('webmaster@cablelink.com.ph','CABLELINK WEBSITE');
		//$this->email->reply_to('webmaster@cablelink.com.ph','Adrian Causaren,Ronel Deita, Joann Moreno');
		//$this->email->to('customerservice@cablelink.com.ph');
		//$this->email->to('jpmoreno@cablelink.com.ph');

		//$this->email->to('clpampilo@cablelink.com.ph');
		//$this->email->to('taraya@cablelink.com.ph');
		//$this->email->subject('Message from Subscription Form');
		//$this->email->bcc('masumaway@cablelink.com.ph','clpampilo@cablelink.com.ph');

		$this->email->subject($ContactData['name'].'(Kites)');
		$this->email->message($sendData);
		$send=$this->email->send();
		if($send){
			return TRUE;
		}
	}
}