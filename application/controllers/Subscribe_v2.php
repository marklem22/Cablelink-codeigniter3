<?php

class Subscribe_v2 extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->data = array(
			'css'=>array('subscribe_v2'),
			'content'=>'view_subscribe_v2',
			'javascript'=>'js/js_subscribe_v2',
		);
	}
	
	function index()
	{
		//load components to the template
		$data=$this->data;
		$this->load->view('includes/template',$data);
	}
	
	function cabletv()
	{
		$this->load->view('includes/subscribe_v2/cabletv');
	}
	
	function bundle()
	{
		$this->load->view('includes/subscribe_v2/bundle');
	}
	
	function internet()
	{
		$this->load->view('includes/subscribe_v2/internet');
	}
	
	function addons()
	{
		$this->load->view('includes/subscribe_v2/addons',array('elem_count'=>$_POST['count']+1));
	}
	function load_addon()
	{
		$exept=array('none','fox','hindi','nba');
		if(in_array($_POST['addonType'],$exept)){
			return false;
		}else{
			$this->load->view('includes/subscribe_v2/'.$_POST['addonType']);
		}
	}
}