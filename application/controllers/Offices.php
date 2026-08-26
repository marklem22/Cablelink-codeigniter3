<?php 
class Offices extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Offices_model','Offices');
		$this->data = array(
			'css'=>array('offices'),
			'content'=>'view_offices',
			'javascript'=>'js/js_offices',
		);
	}
	
	function index()
	{
		//load components to the template
		$data=$this->data;
		//load all office



	date_default_timezone_set('Asia/Manila');

	$hour = date('H');      // 00–23
	$day  = date('N');      // 1=Mon, 7=Sun

	$isWeekday  = ($day >= 1 && $day <= 5);
	$isOpenTime = ($hour >= 8 && $hour < 17);

	if ($isWeekday && $isOpenTime) {
    		$data['status'] = '<span class="status open">Open now</span>';
	} else {
   		$data['status'] = '<span class="status closed">Open now</span>'; //closed
	}


		$data['offices']=$this->Offices->get_offices_data();
		$this->load->view('includes/template',$data);
	}
	
	function load_map()
	{
		//get id from url
		$map_id=$this->input->get('map_id', TRUE);
		//get single career
		$data=$this->Offices->get_single_office($map_id);
		echo $data['google_map'];
	}
}