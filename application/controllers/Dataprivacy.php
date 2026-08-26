<?php 
class Dataprivacy extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->data = array(
			'css'=>array('dataprivacy'),
			'content'=>'view_dataprivacy',
			'javascript'=>'js/js_dataprivacy',
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;
		$this->load->view('includes/template',$data);
	}
}