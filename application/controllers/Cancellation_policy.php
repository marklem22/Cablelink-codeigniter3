<?php 
class Cancellation_policy extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->data = array(
			'css'=>array('cancellation_policy'),
			'content'=>'view_cancellation_policy',
			'javascript'=>'js/js_cancellation_policy',
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;
		$this->load->view('includes/template',$data);
	}
}