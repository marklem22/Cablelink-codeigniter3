<?php 
class Channelguide extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->data = array(
			'css'=>array('troubleshoot'),
			'content'=>'view_channelguide',
			'javascript'=>'js/js_channelguide',
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;
		$this->load->view('includes/template',$data);
	}
}