<?php 
class PaymentFacilities extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->data = array(
			// 'css'=>array('remittance_latest','payments_latest'),
			'css'=>array('remittance_latest','../datepicker/daterangepicker','../icheck/skins/all','../chosen/chosen'),
			'content'=>'view_remittance_latest',
			// 'javascript'=>array('js/js_remittance_latest','js/js_payments'),
			'javascript'=>'js/js_remittance_latest',
		);
	}
	
	function index()
	{
		//load components to the template
		$data=$this->data;
		$this->load->view('includes/template',$data);
	}

	function viewsite()
	{
		//load components to the template
		//$data=$this->data;
		$data['css']=array('payment_site_available_latest');
		$data['content']='view_payment_site_available_latest';
		$data['javascript']='js/js_remittance_latest';

		$this->load->view('includes/template',$data);
	}
}