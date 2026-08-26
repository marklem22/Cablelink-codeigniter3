<?php 
class Unavailable extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->data = array(
			'css'=>array('unavailable'),
			'content'=>'view_unavailable',
			'javascript'=>'js/js_common',
		);
	}
	
	function index()
	{
		//load components to the template	
		$data=$this->data;
		$this->load->view('includes/template',$data);
	}
}