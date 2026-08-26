<?php
class Pickone extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Catv_model','Catv');
		$this->data = array(
			'css'=>array('pickone'),
			'content'=>'view_pickone',
			'javascript'=>'js/js_pickone'
		);
	}
	
	function index()
	{	
		
		//load components to the template
		$data=$this->data;
		//basic-cat
		$data['basic_cat']=$this->Catv->get_basic_data();
		//basic-plus-cat
		$data['basic_plus_cat']=$this->Catv->get_basic_plus_data();
		//pick-one-cat
		$data['pick_one_cat']=$this->Catv->get_pick_one_data();
		//basic-cat-sub
		$data['basic_cat_sub']=$this->Catv->get_basic_sub_data();


		//cabletv-flyer
		$data['pickone_flyer']=$this->Catv->get_pickone_flyer();


		$this->load->view('includes/template',$data);
	}

/*--------------dom update---------------------*/

/*--------------dom update---------------------*/
}