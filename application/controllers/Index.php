<?php

class Index extends CI_Controller{
	private $data;
	
	function __construct(){
		parent::__construct();
		$this->load->Model('Index_model','Index');
		$this->load->helper('cookie');
		$this->load->helper('url');
		$this->load->library('user_agent');
		$this->data=array(
			'css'			=>array('../bxslider-4-master/dist/jquery.bxslider','index','../jQInstaPics/css/jqinstagram'),
			'content'		=>'view_index',
			'javascript'	=>'js/js_index'
		);
	}
	
	function index()
	{
		//load components to the template
		$data=$this->data;
		//carousel
		$data['carousel']=$this->Index->get_carousel_data();
		//promo
		$data['promo']=$this->Index->get_promo_data();
		//promo
		$data['featured']=$this->Index->get_featured_data();
		//highlight
		$data['highlight']=$this->Index->get_highlight_data();
		//tvc
		$data['tvc']=$this->Index->get_featured_data1();

		
		//track the visitors
		$visitor=array(
			'ip'=>$_SERVER['REMOTE_ADDR'],
			'agent'=>$_SERVER['HTTP_USER_AGENT'],
			'browser'=>$this->agent->browser()
		);
		$this->Index->visit($visitor);
		
		$this->load->view('includes/template',$data);
	}
	
	
	function show_popup()
	{
		$modal_data=array(
			'title'=>'<span class="icon-facebook-sign"></span> Like us on Facebook',
			'modal_size'=>'modal-lg',
			'content'=>$this->load->view('includes/index/facebook',NULL,TRUE)
		);
		$this->load->view('includes/plain_modal',$modal_data);
	}

	
	function get_visitor_data(){
        $src = $this->agent->is_referral()?explode('/',$this->agent->referrer()):NULL;

        $device = $this->agent->is_mobile() ? $this->agent->mobile() : "PC";

        $cur_link = uri_string() == NULL ? 'home' : end(explode('/',uri_string()));

        $data = array(
            'ip' => $this->input->ip_address(),
            'src' => $src[2],
            'page_link' => $cur_link,
            'browser' => $this->agent->browser(),
            'browser_ver' => $this->agent->version(),
            'os' => $this->agent->platform(),
            'device' => $device
        );

        return $data;
    }
}