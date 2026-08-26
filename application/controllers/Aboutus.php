<?php 
class Aboutus extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->data = array(
			'css'=>array('aboutus'),
			'content'=>'view_aboutus',
			'javascript'=>'js/js_aboutus'
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;
		$this->load->view('includes/template',$data);
	}
}