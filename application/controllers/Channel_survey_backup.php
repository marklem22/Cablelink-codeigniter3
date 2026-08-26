<?php 
class Channel_survey extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Channel_survey_model','survey');
		$this->data = array(
			'css'=>array('channel_survey'),
			'content'=>'view_channel_survey',
			'javascript'=>'js/js_channel_survey',
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;
		
		$this->load->view('includes/template',$data);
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
			
			$test = $this->survey->survey($datatosave);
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