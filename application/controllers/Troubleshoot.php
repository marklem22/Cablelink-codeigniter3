<?php 
class Troubleshoot extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
	 	$this->load->Model('Troubleshoot_model','Troubleshoot');
		$this->data = array(
			'css'=>array('troubleshoot'),
			'content'=>'view_troubleshoot',
			'javascript'=>'js/js_troubleshoot',
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;

		$data['cabletv']=$this->Troubleshoot->get_cabletv();

		$data['internet']=$this->Troubleshoot->get_internet();

		$this->load->view('includes/template',$data);
	}
}