<?php 
class Products extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		// $this->load->Model('Promo_model','Promo');
		$this->data = array(
			'css'=>array('products'),
			'content'=>'view_products',
			'javascript'=>'js/js_product',
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;
		//load promos
		// $data['promos']=$this->Promo->get_promo_data();
		$this->load->view('includes/template',$data);
	}
	
	function view_promo(){
		//get single promo
		$promo=$this->uri->segment(3);
		$data['promo']=$this->Promo->get_single_promo($promo);
		//$this->load->view('includes/promo/view_promo',$data);
		//get career detail
		$data['mechanics']=$this->Promo->get_promo_mechanics($data['promo']['ID']);
		
		$data['css']=array('view_promo');
		$data['content']='includes/promo/view_promo';
		$data['javascript']='js/js_viewpromo';
		$this->load->view('includes/template',$data);
	}

	function success(){
		
		$data=$this->data;
		$data['css']=array('survey_success');
		$data['content']='includes/promo/success';
		$data['javascript']='js/js_promo';
		$this->load->view('includes/template',$data);

	}


	function apply()
	{
		if($this->input->post()){
			$this->load->library('form_validation');
			$inputs=array(
				array(
					'field'		=>'account_name',
					'label'		=>'Account Name',
					'rules'		=>'trim|required|sanitize|min_length[3]|max_length[70]'
				),
				array(
					'field'		=>'account_number',
					'label'		=>'Account Number',
					'rules'		=>'trim|sanitize|min_length[9]|max_length[9]|is_unique[viu_promo.account_number]'
				),
				array(
					'field'		=>'contact',
					'label'		=>'Contact Number',
					'rules'		=>'trim|required|sanitize|numeric|max_length[11]'
				),
				array(
					'field'		=>'email',
					'label'		=>'Email Address',
					'rules'		=>'trim|required|sanitize|valid_email|max_length[50]'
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
					'account_name'			=>$this->input->post('account_name', TRUE),
					'account_number'		=>$this->input->post('account_number', TRUE),
					'contact'			=>$this->input->post('contact', TRUE),
					'email'				=>$this->input->post('email', TRUE)
				);
				$apply=$this->Promo->apply($application);
				$emailmsg=$this->send_email($application);
				if($apply && $emailmsg){
					$form_redirect=array(
						'refresh_form'=>'promo-form',
						'reload_page'=>base_url().'promo/success'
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
				'protocol' 	=>'smtp',
				'smtp_host' =>'203.118.244.163',//mail.cablelink.com.ph
				'smtp_port' =>25,
				'smtp_user' =>'smtp_mis',
				'smtp_pass' =>'$mtpM!S1',   
				'mailtype'  =>'html',
				'charset'   =>'utf-8',
				'priority'	=>1,
				'wordwrap'	=>TRUE,
				'newline'	=>"\r\n",
				'crlf'		=>"\r\n"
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
		$this->email->to('mktg.ads@cablelink.com.ph');
		//$this->email->to('clpampilo@cablelink.com.ph');
		$this->email->subject($ContactData['account_name'].'-'.$ContactData['account_number'].' (Viu Promo) ');
		$this->email->message($sendData);
		$send=$this->email->send();
		if($send){
			return TRUE;
		}
	}







}