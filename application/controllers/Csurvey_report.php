<?php 
class Csurvey_report extends CI_Controller{
	// private $data;
	function __construct()
	{
		parent::__construct();
		$this->load->Model('cadmin/Survey_report_model','report');
		$this->load->library('excel');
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

	public function download_excel() {
		$fileName = FCPATH . '/cassets/SurveyReport/Template.xls';
		$cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
		$cacheSettings = array( ' memoryCacheSize ' => '8MB');
		PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);
		$outputFileType = PHPExcel_IOFactory::identify($fileName);
		$objReader = PHPExcel_IOFactory::createReader($outputFileType);
		//$objReader->setReadDataOnly(false); // follow template's format //
		$PHPExcel = $objReader->load($fileName); 

		//$ctr=2; // start of line writing
		$PHPExcel->setActiveSheetIndex(0);
		$PHPExcel->getActiveSheet()->getStyle("A1:U1")->getFont()->setBold(true);

		//static data
		$age = array("Ages 0-12","Ages 13-28","Ages 29-44","Ages 45-60","Ages 61-70");
		//static data

		//fetch data-
		$TotalSurvery           = $this->input->post('TotalSurvey');
		$datefrom               = $this->input->post('datefrom');
		$dateto                 = $this->input->post('dateto');
		$PopularChannels        = $this->input->post('PopularChannels');
		$OtherGenresWatched     = $this->input->post('OtherGenresWatched');
		$ProgramRecommendations = $this->input->post('ProgramRecommendations');
		$ViewersAge             = $this->input->post('ViewersAge');
		$MostWatchedGenre       = $this->input->post('MostWatchedGenre');
		$Participants           = $this->input->post('Participants');
		//fetch data-

		//mold data-
		//Selected Date
		if($datefrom == $dateto && $datefrom !='' && $dateto != ''){
			$daterange = date('F d, Y', strtotime($datefrom));
		}
		elseif($datefrom =='' && $dateto == ''){
			$daterange = date('F d, Y');
		}else{
			$daterange = date('F d', strtotime($datefrom)).' - '.date('F d, Y',strtotime($dateto));
		}
		//Selected Date

		// get total for percentage calculations
		$totalPopChannels = 0;
		foreach($PopularChannels as $channels){
			$totalPopChannels+=$channels['count'];
		}

		$totalotherChannels = 0;
		foreach($OtherGenresWatched as $otherChannels){
			$totalotherChannels+=$otherChannels['count'];
		}

		$totalViewersAge = 0;
		foreach($ViewersAge as $gen){
			$totalViewersAge+=$gen['count'];
		}


		$count = $MostWatchedGenre['counts'];
		$totalMostGenreWatched = 0;
		foreach($count as $gen){
			$totalMostGenreWatched+=$gen;
		}
		// get total for percentage calculations

		//mold data-

		// require APPPATH .'third_party/PHPExcel/PHPExcelWriter/Excel2007.php';


		//writing data-
		$v=0;
		for($v; $v<4; $v++){
			$PHPExcel->Write($daterange,'1','2',$v);
			$PHPExcel->Write($TotalSurvery,'2','2',$v); //5,1
		}

		$n = 6; $ctr = 0;
		foreach($ViewersAge as $gen){
			$percentage = $gen['count'] / $totalViewersAge * 100; 
			$PHPExcel->Write($age[$ctr].' ('.$gen['name'].')',$n,'1');
			$PHPExcel->Write($gen['count'],$n,'2');
			$PHPExcel->Write(number_format($percentage,2).'%',$n,'3');
			$n++; $ctr++;
		}

		$i = 6; //20
		$PHPExcel->setActiveSheetIndex(1);
		foreach($PopularChannels as $channels){ 
			$PHPExcel->getActiveSheet()->getStyle("C{$i}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
			$PHPExcel->getActiveSheet()->getStyle("D{$i}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

			$percentage = $channels['count'] / $totalPopChannels * 100; 
			$PHPExcel->Write($channels['genre'],$i,'1','1');
			$PHPExcel->Write($channels['channel'],$i,'2','1');
			$PHPExcel->Write($channels['count'],$i,'3','1');
			$PHPExcel->Write(number_format($percentage,2).'%',$i,'4','1');
			$i++;
		}

		$x = 31; 
		$PHPExcel->setActiveSheetIndex(0);
		foreach($OtherGenresWatched as $otherChannels){
			$percentage = $otherChannels['count'] / $totalotherChannels * 100; 
			$PHPExcel->Write($otherChannels['other_genres'],$x,'1');
			$PHPExcel->Write($otherChannels['count'],$x,'2');
			$PHPExcel->Write(number_format($percentage,2).'%',$x,'3');
			$x++; 
		}

		$j = 6;
		$PHPExcel->setActiveSheetIndex(2);
		foreach($ProgramRecommendations as $recommendations){
			$range = "A{$j}:D{$j}";//F and I
			$PHPExcel->getActiveSheet()->mergeCells($range);
			// Optional: Center it
			// $PHPExcel->getActiveSheet()->getStyle("F{$j}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
			$PHPExcel->Write($recommendations['program_recommendations'],$j,'1','2'); //6
			$j++;
		}

		$m = 15;
		$p = 0;
		$labels = $MostWatchedGenre['labels'];
		$PHPExcel->setActiveSheetIndex(0);
		foreach($labels as $genre){
			$percentage = $count[$p] / $totalMostGenreWatched * 100; 
			$PHPExcel->Write($genre,$m,'1');
			$PHPExcel->Write(number_format($percentage,2).'%',$m,'2');
			$m++; $p++;
		}

		$o = 6;
		$PHPExcel->setActiveSheetIndex(3);
		foreach($Participants as $surveyor){
			$range = "A{$o}:B{$o}";//K and L
			$PHPExcel->getActiveSheet()->mergeCells($range);
			$PHPExcel->getActiveSheet()->getStyle("C{$o}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			$PHPExcel->Write($surveyor['fullname'],$o,'1','3');//11
			$PHPExcel->Write($surveyor['account_no'],$o,'3','3');//13
			$o++;
		}
		
		$PHPExcel->setActiveSheetIndex(0);
		//writing data-

		// Saving //
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, $outputFileType);
		// $objWriter->setIncludeCharts(true);
		// $filename='ExcelReport/SMSReport-'.$_POST['company'].'( '.$date.' )-'.$_COOKIE['userId'].'.xls';
		$filename = FCPATH . '/cassets/SurveyReport/SurveyReport.xls';
		// $filename= '../ExcelReport/Excel1.xls';
		$objWriter->save($filename);
		// $script.='window.open("'.$filename.'","_blank");';
		// $filename = base_url('/cassets/Templates/Excel1.xls');
		echo $filename;
    }

	function get_top_channels_byAge(){
		$result = $this->report->get_top_channels_byAge();
		echo json_encode($result);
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