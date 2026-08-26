<?php
class Cabletv_basic_plus extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Catv_model','Catv');
		$this->data = array(
			'css'=>array('cabletv_basic-plus'),
			'content'=>'view_cabletv_basic-plus',
			'javascript'=>'js/js_cabletv_basic-plus'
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


		$data['merge']=$this->Catv->merge();

		//cabletv-flyer
		$data['basic_plus_flyer']=$this->Catv->get_basic_plus_flyer();


		$this->load->view('includes/template',$data);
	}

/*--------------dom update---------------------*/

/*--------------dom update---------------------*/
}