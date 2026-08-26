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

	public function blocksqlinjection() {
		// Basic SQL keywords and injection patterns
		$channelsCheck ='';
		$otherchannelsCheck  ='';
		$agerangeCheck ='';

		$allowed = ['28 HOME & GARDEN TV/HGTV','40 CRIME & INVESTIGATION'];

		if($this->input->post('genre_channels')!='')       $channelsCheck = implode(', ', $this->input->post('genre_channels')); 
		if($this->input->post('other_genres_watched')!='') $otherchannelsCheck  = implode(', ', $this->input->post('other_genres_watched')); 
		if($this->input->post('viewer_age_range')!='')     $agerangeCheck = implode(', ', $this->input->post('viewer_age_range')); 

		$str  = $this->input->post('account_no');
		$str1 = $this->input->post('fullname');
		$str2 = $this->input->post('fav_genre');
		$str3 = $this->input->post('program_recommendations');
		$str4 = $channelsCheck;
		$str5 = $otherchannelsCheck; 
		$str6 = $agerangeCheck;


		// $pattern = '/\b(select|delete|insert|update|drop|alter|truncate|union|--|#|\/\*|\*\/|;|exec|concat|sleep|benchmark)\b|(\bor\b.+\=)|(\band\b.+\=)|(\b1\s*=\s*1\b)/i';
		// $pattern = '/\b(select|delete|insert|update|drop|alter|truncate|union|--|#|\/\*|\*\/|;|cname|XOR|curl|nslookup|exec|concat|sleep|benchmark|echo|system|passthru|shell_exec)\b|(&|\||\$\(|\`)|(\bor\b.+\=)|(\band\b.+\=)|(\b1\s*=\s*1\b)/i';
		// $pattern = '/\b(select|delete|insert|update|drop|alter|truncate|union|cname|xor|exec|concat|sleep|benchmark|system|passthru|shell_exec|waitfor)\b|--|#|\/\*|\*\/|;|curl|nslookup|echo|\b1\s*=\s*1\b|\bor\b\s+\d+\s*=\s*\d+|\band\b\s+\d+\s*=\s*\d+|\$\(|\`|\&|\|/ix';
		$pattern = '/\b(select|delete|insert|update|drop|alter|truncate|union|cname|xor|exec|concat|sleep|benchmark|system|passthru|shell_exec|waitfor|curl|nslookup|echo)\b|(--|#|\/\*|\*\/|;)|(\b1\s*=\s*1\b)|(\bor\b\s+[\'"]?\d+[\'"]?\s*=\s*[\'"]?\d+[\'"]?)|(\band\b\s+[\'"]?\d+[\'"]?\s*=\s*[\'"]?\d+[\'"]?)|(\$\()|(`)/i';

		foreach ($allowed as $safe_word) {
			if (strpos($str4, $safe_word) !== false) {
				return TRUE;
			}
		}

		if (preg_match($pattern, $str)) {
			return FALSE;
		}
		if (preg_match($pattern, $str1)) {
			return FALSE;
		}
		if (preg_match($pattern, $str2)) {
			return FALSE;
		}
		if (preg_match($pattern, $str3)) {
			return FALSE;
		}
		if (preg_match($pattern, $str4) && $str4 != '') {
			return FALSE;
		}
		if (preg_match($pattern, $str5) && $str5 != '') {
			return FALSE;
		}
		if (preg_match($pattern, $str6) && $str6 != '') {
			return FALSE;
		}
		return TRUE;
	}

	function IsNumeric(){
		$account_no = $this->input->post('account_no');

		if(!is_numeric($account_no)){	
			return FALSE;
		}
		return TRUE;
	}

	function accDigLength($str){
		if(strlen($str) !== 9) return FALSE;
		return TRUE;
	}

	function survey(){
		if( $this->input->post()){
			$this->load->library('form_validation');


			$input=array(
				array(
					'field' => 'fullname',
					'label' => 'Name',
					'rules' => 'trim|callback_blocksqlinjection'	
				),
				array(
					'field' => 'account_no',
					'label' => 'Account No.',
					'rules' => 'trim|callback_blocksqlinjection|callback_IsNumeric|callback_accDigLength'	
				),
				array(
					'field' => 'fav_genre',
					'label' => '',
					'rules' => 'trim|callback_blocksqlinjection'	
				),
				array(
					'field' => 'program_recommendations',
					'label' => '',
					'rules' => 'trim|callback_blocksqlinjection'	
				),
				array(
					'field' => 'viewing_hours_per_day',
					'label' => '',
					'rules' => 'trim|callback_blocksqlinjection'	
				),
				array(
					'field' => 'genre_channels',
					'label' => '',
					'rules' => 'callback_blocksqlinjection'	
				),
				array(
					'field' => 'other_genres_watched',
					'label' => '',
					'rules' => 'callback_blocksqlinjection'	
				),
				array(
					'field' => 'channel_variety_satisfaction',
					'label' => '',
					'rules' => 'callback_blocksqlinjection'	
				),
				array(
					'field' => 'has_watched_new_channels',
					'label' => '',
					'rules' => 'callback_blocksqlinjection'	
				),
				array(
					'field' => 'recommended_to_others',
					'label' => '',
					'rules' => 'callback_blocksqlinjection'	
				),
				array(
					'field' => 'viewer_age_range',
					'label' => '',
					'rules' => 'callback_blocksqlinjection'	
				)
			);

			
			$this->load->library('form_validation');
			$this->form_validation->set_rules($input);
			$this->form_validation->set_error_delimiters('','');
			$this->form_validation->set_message('required','%s  is required');
			$this->form_validation->set_message('blocksqlinjection', '');
			$this->form_validation->set_message('IsNumeric', '');
			$this->form_validation->set_message('accDigLength', '');
			$form_error=array();

			if( $this->form_validation->run()==false){ 
				foreach($input as $inputs){
					$form_error[$inputs['field']]=form_error($inputs['field']);
				}
				echo json_encode($form_error);
			}else{
			$channels ='';  
			$watched  ='';  
			$agerange ='';  

			$has_watched_new_channels ='';
			$Studio_Universal  ='';
			$TVN_Movies_Pinoy ='';
			$TVN_Premier ='';

			$viewing_hours_per_day  ='';
			$channel_variety_satisfaction  ='';
			$recommended_to_others  ='';
			$program_recommendations ='';
			
			if($this->input->post('genre_channels')!='')       			$channels = implode(', ', $this->input->post('genre_channels')); 
			if($this->input->post('other_genres_watched')!='') 			$watched  = implode(', ', $this->input->post('other_genres_watched')); 
			if($this->input->post('viewer_age_range')!='')     			$agerange = implode(', ', $this->input->post('viewer_age_range')); 
						
			if($this->input->post('has_watched_new_channels')!='')      $has_watched_new_channels = implode(', ', $this->input->post('has_watched_new_channels')); 
			if($this->input->post('Studio_Universal')!='')     			$Studio_Universal = $this->input->post('Studio_Universal');
			if($this->input->post('TVN_Movies_Pinoy')!='')     			$TVN_Movies_Pinoy = $this->input->post('TVN_Movies_Pinoy');
			if($this->input->post('TVN_Premier'     )!='')     			$TVN_Premier 	 = $this->input->post('TVN_Premier');

			if($this->input->post('viewing_hours_per_day')!='')    		$viewing_hours_per_day = $this->input->post('viewing_hours_per_day');
			if($this->input->post('channel_variety_satisfaction')!='')  $channel_variety_satisfaction = $this->input->post('channel_variety_satisfaction');
			if($this->input->post('recommended_to_others')!='')     	$recommended_to_others 	 = $this->input->post('recommended_to_others');
			if($this->input->post('program_recommendations')!='')     	$program_recommendations 	 = $this->input->post('program_recommendations');
				
			$datatosave = array(
				'account_no'              		 => $this->input->post('account_no'),
				'fullname'                		 => $this->input->post('fullname'),
				'fav_genre'               		 => $this->input->post('fav_genre'),
				'genre_channels'          		 => $channels,
				'other_genres_watched'    		 => $watched,
				'viewer_age_range'        		 => $agerange,
				'program_recommendations' 		 => $this->input->post('program_recommendations'),
				'viewing_hours_per_day'          => $viewing_hours_per_day,
				'channel_variety_satisfaction'   => $channel_variety_satisfaction,
				'recommended_to_others'          => $recommended_to_others,
				'has_watched_new_channels'       => $has_watched_new_channels,
				'Studio_Universal' 				 => $Studio_Universal,
				'TVN_Movies_Pinoy' 				 => $TVN_Movies_Pinoy,
				'TVN_Premier'      				 => $TVN_Premier,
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
		}
		}
	}
}