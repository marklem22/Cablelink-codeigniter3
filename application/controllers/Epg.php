<?php 
class Epg extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->data = array(
			'css'=>array('epg'),
			'content'=>'view_epg',
			'javascript'=>'js/js_epg'
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;
		$this->load->view('includes/template',$data);
	}
}