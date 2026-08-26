<?php
class Turbocharged_Fiberlink_home extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Areas_model','Areas');
		$this->data = array(
			'css'=>array('turbocharged_fiberlink_home'),
			'content'=>'view_turbocharged_fiberlink_home',
			'javascript'=>'js/js_iblaze_enterprise',
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;
		//load selected offices
		$data['selected_offices']=$this->Areas->get_areas('selected');
		//load entire offices
		$data['entire_offices']=$this->Areas->get_areas('entire');
		$this->load->view('includes/template',$data);
	}
	
	function load_areas()
	{
		//get id from url
		$office_id=$this->input->get('office_id', TRUE);
		
		$area=$this->Areas->get_single_area($office_id);
		
		if($area['type_of_new_rate']=='entire'){
			$data['areas']=array(
						array('name'=>'Entire '.$area['name'].' is under the new rate.')
					);
		}else{
			$data['areas']=$this->Areas->get_newrateareas($office_id);
		}
		
		
		$this->load->view('includes/enterprise/areas',$data);
	}
}