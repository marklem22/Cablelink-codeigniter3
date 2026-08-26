<?php 
class Advisory extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Advisory_model','Advisory');
		$this->data = array(
			'css'=>array('advisory'),
			'content'=>'view_advisory',
			'javascript'=>'js/js_promo',
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;
		//load datas
		$data['advisory1']=$this->Advisory->get_data1();
		$data['advisory2']=$this->Advisory->get_data2();
		$data['advisory3']=$this->Advisory->getAll();
		$data['advisory4']=$this->Advisory->get_data4();
		$this->load->view('includes/template',$data);
	}


	function view_advisory(){
		//get single advisory
		$adv=$this->uri->segment(3);
		$data['advisory_s1']=$this->Advisory->get_single_advisory($adv);
		$data['advisory_s2']=$this->Advisory->get_data3($adv);

		
		$data['css']=array('advisory');
		$data['content']='includes/advisory/view_advisory';
		$data['javascript']='js/js_promo';
		$this->load->view('includes/template',$data);
	}

	









}