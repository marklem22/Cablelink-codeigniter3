<?php 
class Kiddos extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Kiddos_model','Kiddos');
		$this->data = array(
			'css'=>array('../datepicker/daterangepicker','kiddos'),
			'content'=>'view_kiddos',
			'javascript'=>'js/js_kiddos',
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
		$data['css']=array('kiddos_success');
		$data['content']='includes/kiddos/success';
		$data['javascript']='js/js_common';
		$this->load->view('includes/template',$data);
		
	}
	
	function register()
	{
		if($this->input->post()){
			$this->load->library('form_validation');
			$inputs=array(
				array(
					'field'		=>'kids_name',
					'label'		=>'Kid\'s Name',
					'rules'		=>'trim|required|sanitize'
				),
				array(
					'field'		=>'birthdate',
					'label'		=>'Birthdate',
					'rules'		=>'trim|required|sanitize'
				),
				array(
					'field'		=>'age',
					'label'		=>'Age',
					'rules'		=>'trim|required|sanitize|numeric'
				),
				array(
					'field'		=>'account_no',
					'label'		=>'Cablelink Account No.',
					'rules'		=>'trim|required|sanitize|exact_length[9]|numeric'
				),
				array(
					'field'		=>'parent_name',
					'label'		=>'Parent\'s Name',
					'rules'		=>'trim|required|sanitize'
				),
				array(
					'field'		=>'account_name',
					'label'		=>'Cablelink Account Name',
					'rules'		=>'trim|required|sanitize'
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
			if($this->form_validation->run()==FALSE){
				$form_error=array();
				foreach($inputs as $input){
					$form_error[$input['field']]=form_error($input['field']);
				}
				echo json_encode($form_error);
			}else{
				$reg=array(
					'kids_name'		=>$this->input->post('kids_name', TRUE),
					'birth_date'		=>$this->input->post('birthdate', TRUE),
					'age'			=>$this->input->post('age', TRUE),
					'account_no'		=>$this->input->post('account_no', TRUE),
					'parent_name'		=>$this->input->post('parent_name', TRUE),
					'account_name'		=>$this->input->post('account_name', TRUE)
				);
				$leavemsg=$this->Kiddos->register($reg);
				$emailsmg=$this->send_email($reg);
				if($leavemsg && $emailsmg){
					$form_redirect=array(
						'refresh_form'=>'kiddos-form',
						'reload_page'=>base_url().'kiddos/success'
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
				'smtp_host' => '192.168.10.7',//mail.cablelink.com.ph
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
		$this->email->to('galim@cablelink.com.ph');
		//$this->email->subject('Message from Subscription Form');
		//$this->email->bcc('mis@cablelink.com.ph, jpmoreno@cablelink.com.ph, customerservice@cablelink.com.ph, masumaway@cablelink.com.ph');

		$this->email->subject($ContactData['kids_name'].'(Kiddos)');
		$this->email->message($sendData);
		$send=$this->email->send();
		if($send){
			return TRUE;
		}
	}
}