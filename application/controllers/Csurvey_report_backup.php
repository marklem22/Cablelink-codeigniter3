<?php 
class Csurvey_report extends CI_Controller{
	// private $data;
	function __construct()
	{
		parent::__construct();
		$this->load->Model('cadmin/Survey_report_model','report');
		// $this->data = array(
		// 	'css'=>array('survey_report'),
		// 	'content'=>'view_survey_report',
		// 	'javascript'=>'js/survey_report_js',
		// );
	}
	
	public function index($page='view_survey_report')
	{	
		//load components to the template
		// $data=$this->data;
		$content['css']='index.css';
		$content['javascript']='survey_report_js';
		if(!file_exists(APPPATH. 'views/cadmin/Pages/'.$page.'.php'))
		{show_404();}

		// $this->load->view('includes/template',$data);
		$this->load->view('cadmin/Templates/header',$content);
		$this->load->view('cadmin/Pages/'.$page);
		$this->load->view('cadmin/Templates/footer',$content);
	}

	function get_survey_data(){
		$result = $this->report->get_survey_data();
		echo json_encode($result);
	}

	function get_survey_participants_detailed_info(){
		$result = $this->report->get_survey_participants_detailed_info();
		echo json_encode($result);
	}

	function get_survey_participants(){
		$result = $this->report->get_survey_participants();
		echo json_encode($result);
	}

	function get_popular_channel_data(){
		$result = $this->report->get_popular_channel_data();
		echo json_encode($result);
	}

	function get_others_genres_watched(){
		$result = $this->report->get_others_genres_watched();
		echo json_encode($result);
	}

	function get_total_survey(){
		$result = $this->report->get_total_survey();
		echo json_encode($result);
	}

	function get_program_recommendations(){
		$result = $this->report->get_program_recommendations();
		echo json_encode($result);
	}

	function get_viewer_age_range(){
		$result = $this->report->get_viewer_age_range();
		echo json_encode($result);
	}

	function survey(){
		// if( $this->input->post()){
		// 	$this->load->library('form_validation');


		// 	$input=array(
		// 		// array(
		// 		// 	'field' => 'fullname',
		// 		// 	'label' => 'Name',
		// 		// 	'rules' => 'trim|required'	
		// 		// ),
		// 		// array(
		// 		// 	'field' => 'account_no',
		// 		// 	'label' => 'Account No.',
		// 		// 	'rules' => 'trim|required'	
		// 		// ),
		// 		// array(
		// 		// 	'field' => 'fav_genre',
		// 		// 	'label' => '',
		// 		// 	'rules' => 'trim|required'	
		// 		// ),
		// 		// array(
		// 		// 	'field' => 'program_recommendations',
		// 		// 	'label' => '',
		// 		// 	'rules' => 'trim|required'	
		// 		// )
		// 	);

			
		// 	$this->load->library('form_validation');
		// 	$this->form_validation->set_rules($input);
		// 	$this->form_validation->set_error_delimiters('','');
		// 	$this->form_validation->set_message('required','%s  is required');
		// 	$form_error=array();

		// 	if( $this->form_validation->run()==false){ 
		// 		foreach($input as $inputs){
		// 			$form_error[$inputs['field']]=form_error($inputs['field']);
		// 		}
		// 		echo json_encode($form_error);
		// 	}else{
			$channels ='';
			$watched  ='';
			$agerange ='';
			
			if($this->input->post('genre_channels')!='')       $channels = implode(', ', $this->input->post('genre_channels')); 
			if($this->input->post('other_genres_watched')!='') $watched  = implode(', ', $this->input->post('other_genres_watched')); 
			if($this->input->post('viewer_age_range')!='')     $agerange = implode(', ', $this->input->post('viewer_age_range')); 
				
			$datatosave = array(
				'account_no'              => $this->input->post('account_no'),
				'fullname'                => $this->input->post('fullname'),
				'fav_genre'               => $this->input->post('fav_genre'),
				'genre_channels'          => $channels,
				'other_genres_watched'    => $watched,
				'viewer_age_range'        => $agerange,
				'program_recommendations' => $this->input->post('program_recommendations'),
			);
			
			$test = $this->report->survey($datatosave);
			// return $test;
			if($test == 'true'){
				$saveupdate=array(
					'success' => true
				);
				echo json_encode($saveupdate);
			}else{
				$saveupdate=array(
					'failed' => false
				);
				echo json_encode($saveupdate);
			}
		// }
		// }
	}
}