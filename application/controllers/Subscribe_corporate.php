<?php

class Subscribe_corporate extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Subscribe_model','Subscribe');
		$this->data = array(
			'css'=>array('subscribe3_corp','../datepicker/daterangepicker','../icheck/skins/all','../chosen/chosen'),
			'content'=>'view_subscribe3_corp',
			'javascript'=>'js/js_subscribe3_corp'
		);
	}
	
	function index()
	{
		//load components to the template
		$data=$this->data;

		// echo $json;
		$json = file_get_contents(APPPATH.'third_party/psgc/tree.json');
		// echo $json;
		$data['psgc'] = json_decode($json, true);


		$data['channel_cat']=$this->Subscribe->get_channel_category();
		$data['channels']=$this->Subscribe->get_addon_channels('addons');
		$data['other_pkg']=$this->Subscribe->get_addon_channels('otherpackage');
		$this->load->view('includes/template',$data);
	}
	
	function success(){
		
		$data=$this->data;
		$data['css']=array('corporate_success');
		$data['content']='includes/corporate/success';
		$data['javascript']='js/js_subscribe3_corp';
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
					'field'		=>'company',
					'label'		=>'Company',
					'rules'		=>'trim|required|sanitize'
				),
				array(
					'field'		=>'province',
					'label'		=>'Province',
					'rules'		=>'trim|required|sanitize'
				),
				 array(
				 	'field'		=>'city',
				 	'label'		=>'City',
				 	'rules'		=>'trim|sanitize'
				 ),
				array(
					'field'		=>'barangay',
					'label'		=>'Barangay',
					'rules'		=>'trim|required|sanitize'
				),
				array(
					'field'		=>'street',
					'label'		=>'Street',
					'rules'		=>'trim|required|sanitize'
				),
				array(
				    'field' => 'industry_type',
				    'label' => 'Industry Type',
				    'rules' => 'trim|required|sanitize'
				),
				array(
				    'field' => 'first_name',
				    'label' => 'First Name',
				    'rules' => 'trim|required|sanitize'
				),
					array(
				    'field' => 'last_name',
				    'label' => 'Last Name',
				    'rules' => 'trim|required|sanitize'
				),
					array(
				    'field' => 'job_position',
				    'label' => 'Job Position',
				    'rules' => 'trim|required|sanitize'
				),
				array(
				    'field' => 'mobilenumber',
				    'label' => 'Mobile number',
				    'rules' => 'trim|required|sanitize'
				),
				array(
				    'field' => 'otherIndustry',
				    'label' => '',
				    'rules' => 'trim|sanitize'
				),

				array(
					'field'		=>'email_address',
					'label'		=>'Email',
					'rules'		=>'trim|sanitize'
				),
				array(
					'field'		=>'landline_number',
					'label'		=>'Landline',
					'rules'		=>'trim|sanitize'
				),

			);
			$this->load->library('form_validation');
			$this->form_validation->set_rules($inputs);
			$this->form_validation->set_error_delimiters('','');
			$this->form_validation->set_message('required', '%s is required');
			
			// if($_POST['ichooseplans_channels']!='' && $_POST['ichooseplans_type']==''){
			// 	$this->form_validation->set_rules('ichooseplans_channels', 'I Choose Plans channels', 'callback_requires_plan');
			// }
			
			// if($_POST['ichooseplans_type']!=''){
			// 	$type_of_plan=$_POST['ichooseplans_type'];
			// 	$input_channels=$this->input->post('ichooseplans_channels', TRUE);
			// 	$this->form_validation->set_rules('ichooseplans_channels', 'I Choose Plans channels', 'callback_check_channel['.$type_of_plan.','.$input_channels.']');
			// }
			
			if($this->form_validation->run()==FALSE){
				$form_error=array();
				foreach($inputs as $input){
					$form_error[$input['field']]=form_error($input['field']);
				}
				echo json_encode($form_error);
			}else{
				$application=array(
					// 'service_type'			=>$this->input->post('service_type', TRUE),
					// 'package_id'			=>$this->input->post('package', TRUE),
					// 'pickone_channels'		=>$this->input->post('pickone_channels', TRUE),
					// 'ichooseplans_type'		=>$this->input->post('ichooseplans_type', TRUE),
					// 'ichooseplans_channels'	=>$this->input->post('ichooseplans_channels', TRUE),
					// 'other_packages'		=>$this->input->post('other_packages', TRUE),
					'company'				=>$this->input->post('company', TRUE),
					'industry_type'				=>$this->input->post('industry_type', TRUE),
					'otherIndustry'				=>$this->input->post('otherIndustry', TRUE),


					'province'				=>$this->input->post('province', TRUE),
					'city'					=>$this->input->post('city', TRUE),
					'barangay'				=>$this->input->post('barangay', TRUE),
					'bldg'					=>$this->input->post('bldg', TRUE),
					'street'				=>$this->input->post('street', TRUE),

					'first_name'			=>$this->input->post('first_name', TRUE),
					'middle_name'			=>$this->input->post('middle_name', TRUE),
					'last_name'				=>$this->input->post('last_name', TRUE),

					'job_position'			=>$this->input->post('job_position', TRUE),
					'mobilenumber'			=>$this->input->post('mobilenumber', TRUE),
					// 'birth_date'			=>$this->input->post('birth_date', TRUE),
					'email_address'					=>$this->input->post('email_address', TRUE), 
					'landline_number'			=>$this->input->post('landline_number', TRUE),
					'resident_type'         =>'Corporate',

					'preferred_contact'		=>$this->input->post('preferred_contact', TRUE),
					// 'message'				=>$this->input->post('message', TRUE)
				);

				$industry = $this->input->post('industry_type', TRUE);
				if(empty($this->input->post('industry_type', TRUE))) $industry = $this->input->post('otherIndustry', TRUE);
				
				$address = $this->input->post('province', TRUE).', '.$this->input->post('city', TRUE).', '.$this->input->post('barangay', TRUE).', '.$this->input->post('bldg', TRUE).', '.$this->input->post('street', TRUE);
				$contanct_person = $this->input->post('first_name', TRUE).' '.$this->input->post('middle_name', TRUE).' '.$this->input->post('last_name', TRUE);
				$preffered = 'Email'; 
				$preffered_contact_detail = $this->input->post('email_address', TRUE);
				if(!empty($this->input->post('landline_number', TRUE))){
					$preffered= 'landline_number'; 
					$preffered_contact_detail = $this->input->post('landline_number', TRUE);
				}

				$tosend=array(

					'Company'				=>$this->input->post('company', TRUE), 
					'Industry'				=>$industry,
					'Business Address'	 	=>$address,
					'Contact Person'        =>$contanct_person,
					'Job Position'			=>$this->input->post('job_position', TRUE),
					'Mobile Number'			=>$this->input->post('mobilenumber', TRUE),
					'Preferred Contact'     =>$this->input->post('preferred_contact', TRUE), 
					$preffered      		=> $preffered_contact_detail
				);


				$apply=$this->Subscribe->apply($application);
				$emailsmg=$this->send_email($tosend);
				if($apply && $emailsmg){
					$form_redirect=array(
						'refresh_form'=>'subscribe-form',
						'reload_page'=>base_url().'subscribe_corporate/success'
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
			// if($key=="package_id"){
			// 	$convert_pkg=$this->Subscribe->get_single_package($input);
			// 	$input=$convert_pkg['package_name'];
			// }
			// $key=str_replace("_"," ",$key);
			$sendData.='<li>
							<strong><span style="min-width:100px">'.ucfirst($key).'</span></strong> : '.$input.'
						</li>';
		}
		$sendData.='</ul>';
		
		$this->email->from('webmaster@cablelink.com.ph','cablelink.com.ph');
		//$this->email->reply_to('webmaster@cablelink.com.ph','Adrian Causaren,Ronel Deita, Joann Moreno');
		//$this->email->to('customerservice@cablelink.com.ph');
		//$this->email->to('mis@cablelink.com.ph, jpmoreno@cablelink.com.ph');
		//$this->email->to('jmvillamartin@cablelink.com.ph');
		$this->email->to('sales@cablelink.com.ph');
		$this->email->bcc('rsbielza@cablelink.com.ph');

		$this->email->subject('Message from Corporate Subscription Form');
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