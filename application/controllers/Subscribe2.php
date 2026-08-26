<?php

class Subscribe2 extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Subscribe_model','Subscribe');
		$this->data = array(
			'css'=>array('subscribe2','../datepicker/daterangepicker','../icheck/skins/all','../chosen/chosen'),
			'content'=>'view_subscribe2',
			'javascript'=>'js/js_subscribe2'
		);
	}
	
	function index()
	{
		//load components to the template
		$data=$this->data;
		$data['channel_cat']=$this->Subscribe->get_channel_category();
		$data['channels']=$this->Subscribe->get_addon_channels('addons');
		$data['other_pkg']=$this->Subscribe->get_addon_channels('otherpackage');
		$this->load->view('includes/template',$data);
	}
	
	function success(){
		
		$data=$this->data;
		$data['css']=array('subscribe_success');
		$data['content']='includes/subscribe/success';
		$data['javascript']='js/js_subscribe';
		$this->load->view('includes/template',$data);
		
	}
	
	function apply()
	{
		if($this->input->post()){
			if(!isset($_POST['ichooseplans_type'])){
				$_POST['ichooseplans_type']='';
			}
			$this->load->library('form_validation');
			$inputs=array(
				array(
					'field'		=>'service_type',
					'label'		=>'Service Type',
					'rules'		=>'trim|required|sanitize'
				),
				array(
					'field'		=>'package',
					'label'		=>'Package',
					'rules'		=>'trim|required|sanitize|numeric'
				),
				array(
					'field'		=>'pickone_channels',
					'label'		=>'Pick One Channels',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'ichooseplans_type',
					'label'		=>'I Choose Plans Type',
					'rules'		=>'trim|sanitize'
				),
				array(
					'field'		=>'ichooseplans_channels',
					'label'		=>'I Choose Plans channels',
					'rules'		=>'trim|sanitize'
				),
				array(
					'field'		=>'other_packages',
					'label'		=>'Other Packages',
					'rules'		=>'trim|sanitize'
				),
				array(
					'field'		=>'first_name',
					'label'		=>'First Name',
					'rules'		=>'trim|required|sanitize|min_length[3]|max_length[30]'
				),
				array(
					'field'		=>'middle_name',
					'label'		=>'Middle Name',
					'rules'		=>'trim|required|sanitize|min_length[3]|max_length[30]'
				),
				array(
					'field'		=>'last_name',
					'label'		=>'Last Name',
					'rules'		=>'trim|required|sanitize|min_length[3]|max_length[30]'
				),
				array(
					'field'		=>'contact_no',
					'label'		=>'Contact No.',
					'rules'		=>'trim|required|sanitize|numeric|max_length[20]'
				),
				array(
					'field'		=>'birth_date',
					'label'		=>'Birth date',
					'rules'		=>'trim|required|sanitize'
				),
				array(
					'field'		=>'address',
					'label'		=>'Address',
					'rules'		=>'trim|required|sanitize|min_length[5]|max_length[500]'
				),
				array(
					'field'		=>'email',
					'label'		=>'Email Address',
					'rules'		=>'trim|required|sanitize|valid_email|max_length[50]'
				),
				array(
					'field'		=>'message',
					'label'		=>'Mesage',
					'rules'		=>'trim|sanitize|max_length[500]'
				)
			);
			$this->load->library('form_validation');
			$this->form_validation->set_rules($inputs);
			$this->form_validation->set_error_delimiters('','');
			$this->form_validation->set_message('required', '%s is required');
			
			if($_POST['ichooseplans_channels']!='' && $_POST['ichooseplans_type']==''){
				$this->form_validation->set_rules('ichooseplans_channels', 'I Choose Plans channels', 'callback_requires_plan');
			}
			
			if($_POST['ichooseplans_type']!=''){
				$type_of_plan=$_POST['ichooseplans_type'];
				$input_channels=$this->input->post('ichooseplans_channels', TRUE);
				$this->form_validation->set_rules('ichooseplans_channels', 'I Choose Plans channels', 'callback_check_channel['.$type_of_plan.','.$input_channels.']');
			}
			
			if($this->form_validation->run()==FALSE){
				$form_error=array();
				foreach($inputs as $input){
					$form_error[$input['field']]=form_error($input['field']);
				}
				echo json_encode($form_error);
			}else{
				$application=array(
					'service_type'			=>$this->input->post('service_type', TRUE),
					'package_id'			=>$this->input->post('package', TRUE),
					'pickone_channels'		=>$this->input->post('pickone_channels', TRUE),
					'ichooseplans_type'		=>$this->input->post('ichooseplans_type', TRUE),
					'ichooseplans_channels'	=>$this->input->post('ichooseplans_channels', TRUE),
					'other_packages'		=>$this->input->post('other_packages', TRUE),
					'first_name'			=>$this->input->post('first_name', TRUE),
					'middle_name'			=>$this->input->post('middle_name', TRUE),
					'last_name'				=>$this->input->post('last_name', TRUE),
					'contact_no'			=>$this->input->post('contact_no', TRUE),
					'birth_date'			=>$this->input->post('birth_date', TRUE),
					'address'				=>$this->input->post('address', TRUE),
					'email'					=>$this->input->post('email', TRUE),
					'message'				=>$this->input->post('message', TRUE)
				);
				$apply=$this->Subscribe->apply($application);
				$emailsmg=$this->send_email($application);
				if($apply && $emailsmg){
					$form_redirect=array(
						'refresh_form'=>'subscribe-form',
						'reload_page'=>base_url().'subscribe/success'
					);
					echo json_encode($form_redirect);
				}
			}
		}
	}
	
	function requires_plan()
	{
		$this->form_validation->set_message('requires_plan', '*Please select an I-Choose Plan first.');
		return FALSE;
	}
	
	function check_channel($str,$param)
	{
		$param = explode(',', $param);
		$type_of_plan=$param[0];
		switch($type_of_plan){
			case 'trio':
				if(sizeof($param)<4 || sizeof($param)>4){
					$this->form_validation->set_message('check_channel', '*TRIO Requires exactly three channels.');
					return FALSE;
				}
			break;
			case 'sen':
				if(sizeof($param)<7 || sizeof($param)>7){
					$this->form_validation->set_message('check_channel', '*SEN Requires exactly six channels.');
					return FALSE;
				}
			break;
			case 'novo':
				if(sizeof($param)<10 || sizeof($param)>10){
					$this->form_validation->set_message('check_channel', '*NOVO Requires exactly nine channels.');
					return FALSE;
				}
			break;
			case 'dozen':
				if(sizeof($param)<13 || sizeof($param)>13){
					$this->form_validation->set_message('check_channel', '*DOZEN Requires exactly twelve channels.');
					return FALSE;
				}
			break;
		}
		return TRUE;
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
			if($key=="package_id"){
				$convert_pkg=$this->Subscribe->get_single_package($input);
				$input=$convert_pkg['package_name'];
			}
			$key=str_replace("_"," ",$key);
			$sendData.='<li>
							<strong><span style="min-width:100px">'.ucfirst($key).'</span></strong> : '.$input.'
						</li>';
		}
		$sendData.='</ul>';
		
		$this->email->from('webmaster@cablelink.com.ph','cablelink.com.ph');
		//$this->email->reply_to('webmaster@cablelink.com.ph','Adrian Causaren,Ronel Deita, Joann Moreno');
		//$this->email->to('customerservice@cablelink.com.ph');
		//$this->email->to('mis@cablelink.com.ph, jpmoreno@cablelink.com.ph');
		//$this->email->to('radeita@cablelink.com.ph');
		$this->email->subject('Message from Subscription Form');
		$this->email->message($sendData);
		$send=$this->email->send();
		if($send){
			return TRUE;
		}
	}
	
	function cabletv()
	{
		$this->load->view('includes/subscribe/cabletv');
	}
	
	function bundle()
	{
		$this->load->view('includes/subscribe/bundle');
	}
	
	function internet()
	{
		$this->load->view('includes/subscribe/internet');
	}
	
	function addons()
	{
		$this->load->view('includes/subscribe/addons',array('elem_count'=>$_POST['count']+1));
	}
	function load_addon()
	{
		$exept=array('none','fox','hindi','nba');
		if(in_array($_POST['addonType'],$exept)){
			return false;
		}else{
			$this->load->view('includes/subscribe/'.$_POST['addonType']);
		}
	}
}