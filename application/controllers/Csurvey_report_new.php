<?php 
class Csurvey_report_new extends CI_Controller{
	// private $data;
	function __construct()
	{
		parent::__construct();
		$this->load->Model('cadmin/Survey_report_new_model','report');
		$this->load->library('excel');
		// $this->data = array(
		// 	'css'=>array('survey_report'),
		// 	'content'=>'view_survey_report',
		// 	'javascript'=>'js/survey_report_js',
		// );
	}
	
	public function index($page='view_survey_report_new')
	{	
		//load components to the template
		// $data=$this->data;
		$content['css']='index.css';
		$content['javascript']='survey_report_new_js';
		if(!file_exists(APPPATH. 'views/cadmin/Pages/'.$page.'.php'))
		{show_404();}

		// $this->load->view('includes/template',$data);
		$this->load->view('cadmin/Templates/header',$content);
		$this->load->view('cadmin/Pages/'.$page);
		$this->load->view('cadmin/Templates/footer',$content);
	}


	public function download_excel() {
		$fileName = FCPATH . '/cassets/SurveyReport/Templates1.xlsx';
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

		$NewChannelsWatched 	= $this->input->post('NewChannelsWatched');
		$SWCH             		= $this->input->post('SWCH');
		$HWPD       			= $this->input->post('HWPD');
		$ViewerRecommendation   = $this->input->post('ViewerRecommendation');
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

		$totalSWCH = 0;
		foreach($SWCH as $satisfaction){
			$totalSWCH+=$satisfaction['count'];
		}

		
		$totalHWPD = 0;
		foreach($HWPD as $hours){
			$totalHWPD+=$hours['count'];
		}

		$totalNewChannelsWatched = 0;
		foreach($NewChannelsWatched as $NewChannels){
			$totalNewChannelsWatched+=$NewChannels['count'];
		}

		// $totalViewerRecommendation = 0;
		// foreach($ViewerRecommendation as $recommended){
		// 	$totalViewerRecommendation+=$recommended['counts'];
		// }

		$totalViewersAge = 0;
		foreach($ViewersAge as $gen){
			$totalViewersAge+=$gen['count'];
		}


		$count = $MostWatchedGenre['counts'];
		$totalMostGenreWatched = 0;
		foreach($count as $gen){
			$totalMostGenreWatched+=$gen;
		}

		$RecoCount = $ViewerRecommendation['counts'];
		$totalrecommended = 0;
		foreach($RecoCount as $rec){
			$totalrecommended+=$rec;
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

		// $x4 = 6; 
		// foreach($ViewerRecommendation as $recommended){
		// 	$percentage = $recommended['counts'] / $totalViewerRecommendation * 100; 
		// 	$PHPExcel->Write($recommended['labels'],$x4,'6');
		// 	$PHPExcel->Write($recommended['counts'],$x4,'7');
		// 	$PHPExcel->Write(number_format($percentage,2).'%',$x4,'8');
		// 	$x4++;
		// }


		$x4 = 6;
		$x5 = 0;
		$labelsYesNo = $ViewerRecommendation['labels'];
		$PHPExcel->setActiveSheetIndex(0);
		foreach($labelsYesNo as $Recommended){
			$percentage = $RecoCount[$x5] / $totalrecommended * 100; 
			$PHPExcel->Write($Recommended,$x4,'5');
			$PHPExcel->Write($ViewerRecommendation['counts'][$x5],$x4,'6');
			$PHPExcel->Write(number_format($percentage,2),$x4,'7'); // removed this (.'%') so it will read as number
			$x4++; $x5++;
		}


		$i = 6; //20
		$countrows = 0;
		$PHPExcel->setActiveSheetIndex(1);
		foreach($PopularChannels as $channels){ 
			$PHPExcel->getActiveSheet()->getStyle("C{$i}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
			$PHPExcel->getActiveSheet()->getStyle("D{$i}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

			$percentage = $channels['count'] / $totalPopChannels * 100; 
			$PHPExcel->Write($channels['genre'],$i,'1','1');
			$PHPExcel->Write($channels['channel'],$i,'2','1');
			$PHPExcel->Write($channels['count'],$i,'3','1');
			$PHPExcel->Write(number_format($percentage,2),$i,'4','1');
			$i++; $countrows++;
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

		$l = 43; 
		$PHPExcel->setActiveSheetIndex(0);
		foreach($NewChannelsWatched as $newChannels){
			$percentage = $newChannels['count'] / $totalNewChannelsWatched * 100; 
			$PHPExcel->Write($newChannels['other_genres'],$l,'1');
			$PHPExcel->Write($newChannels['count'],$l,'2');
			$PHPExcel->Write(number_format($percentage,2).'%',$l,'3');
			$l++; 
		}

		$x3 = 49; 
		$PHPExcel->setActiveSheetIndex(0);
		foreach($HWPD as $hours){
			$percentage = $hours['count'] / $totalHWPD * 100; 
			$PHPExcel->Write($hours['name'],$x3,'1');
			$PHPExcel->Write($hours['count'],$x3,'2');
			$PHPExcel->Write(number_format($percentage,2).'%',$x3,'3');
			$x3++; 
		}

		$x2 = 58; 
		$PHPExcel->setActiveSheetIndex(0);
		foreach($SWCH as $satisfaction){
			$percentage = $satisfaction['count'] / $totalSWCH * 100; 
			$PHPExcel->Write($satisfaction['name'],$x2,'1');
			$PHPExcel->Write($satisfaction['count'],$x2,'2');
			$PHPExcel->Write(number_format($percentage,2).'%',$x2,'3');
			$x2++; 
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
			$PHPExcel->Write(number_format($percentage,2),$m,'2'); // removed this (.'%') so it will read as number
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

		// // Define your data series values //Pie Chart
		$dataSeriesLabels = [
		    new PHPExcel_Chart_DataSeriesValues('String', "'Survey Summary'!\$A\$13", NULL, 1), // label
		];
		$xAxisTickValues = [
		    new PHPExcel_Chart_DataSeriesValues('String', "'Survey Summary'!\$A\$15:\$A\$25", NULL, 12), // x-axis
		];
		$dataSeriesValues = [
		    new PHPExcel_Chart_DataSeriesValues('Number', "'Survey Summary'!\$B\$15:\$B\$25", NULL, 12), // y-axis
		];

		// Build the dataseries
		$series = new PHPExcel_Chart_DataSeries(
		    PHPExcel_Chart_DataSeries::TYPE_PIECHART,       // chart type
		    PHPExcel_Chart_DataSeries::GROUPING_CLUSTERED,  // grouping
		    range(0, count($dataSeriesValues)-1),            // plot order
		    $dataSeriesLabels,
		    $xAxisTickValues,
		    $dataSeriesValues
		);

		// Set up the plot area
		$plotArea = new PHPExcel_Chart_PlotArea(NULL, [$series]);

		// Set up the chart legend
		$legend = new PHPExcel_Chart_Legend(PHPExcel_Chart_Legend::POSITION_RIGHT, NULL, false);

		// Set the chart title
		$title = new PHPExcel_Chart_Title('Most Watched Genre');

		// Create the chart
		$chart = new PHPExcel_Chart(
		    'chart1',       // name
		    $title,         // title
		    $legend,        // legend
		    $plotArea,      // plotArea
		    true,           // plotVisibleOnly
		    0              // displayBlanksAs
		);

		// Set the position where the chart should appear in the worksheet
		$chart->setTopLeftPosition('E12');
		$chart->setBottomRightPosition('H29');

		// Add the chart to the worksheet
		$PHPExcel->getActiveSheet()->addChart($chart);
		//End of Pie Chart


		$PHPExcel->setActiveSheetIndex(1);

		// for Bar Chart
		$dataSeriesLabels = [
		    new PHPExcel_Chart_DataSeriesValues('String', "'Channels Preferences'!\$A\$4", NULL, 1), // label
		];
		$xAxisTickValues = [
		    new PHPExcel_Chart_DataSeriesValues('String', "'Channels Preferences'!\$B\$6:\$C\$$i", NULL, $countrows), // x-axis
		];
		$dataSeriesValues = [
		    new PHPExcel_Chart_DataSeriesValues('Number', "'Channels Preferences'!\$D\$6:\$D\$$i", NULL, $countrows), // y-axis
		];

		// Build the dataseries
		$series = new PHPExcel_Chart_DataSeries(
		    PHPExcel_Chart_DataSeries::TYPE_BARCHART,       // chart type
		    PHPExcel_Chart_DataSeries::GROUPING_CLUSTERED,  // grouping
		    range(0, count($dataSeriesValues)-1),            // plot order
		    $dataSeriesLabels,
		    $xAxisTickValues,
		    $dataSeriesValues
		);

		// // $series->setPlotDirection(PHPExcel_Chart_DataSeries::DIRECTION_COL); 
		// // Set up the plot area
		// $plotArea = new PHPExcel_Chart_PlotArea(NULL, [$series]);

		//setting the bar graph vertically
		$series->setPlotDirection(PHPExcel_Chart_DataSeries::DIRECTION_BAR);
		$layout = new PHPExcel_Chart_Layout();
		$layout->setShowVal(true);

		$plotArea = new PHPExcel_Chart_PlotArea($layout, array($series));
		//setting the bar graph vertically

		// Set up the chart legend
		$legend = new PHPExcel_Chart_Legend(PHPExcel_Chart_Legend::POSITION_RIGHT, NULL, false);

		// Set the chart title
		$title = new PHPExcel_Chart_Title('Channel Preferences');

		// Create the chart
		$chart = new PHPExcel_Chart(
		    'chart2',       // name
		    $title,         // title
		    $legend,        // legend
		    $plotArea,      // plotArea
		    true,           // plotVisibleOnly
		    0               // displayBlanksAs
		);

		// Set the position where the chart should appear in the worksheet
		$chart->setTopLeftPosition('F3');
		$barBoxPos = $countrows + 5;
		$chart->setBottomRightPosition("Z{$barBoxPos}");

		// Add the chart to the worksheet
		$PHPExcel->getActiveSheet()->addChart($chart);

		$PHPExcel->setActiveSheetIndex(0);
		//End of Bar Chart

		//writing data-

		// Saving //
		$objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, $outputFileType);
		//$objWriter->setIncludeCharts(true);
		// $filename='ExcelReport/SMSReport-'.$_POST['company'].'( '.$date.' )-'.$_COOKIE['userId'].'.xls';
		$filename = FCPATH . '/cassets/SurveyReport/NewSurveyReport.xlsx';
		// $filename= '../ExcelReport/Excel1.xls';
		$objWriter->save($filename);
		// $script.='window.open("'.$filename.'","_blank");';
		// $filename = base_url('/cassets/Templates/Excel1.xls');
		echo $filename;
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

	function get_top_channel_data(){
		$result = $this->report->get_top_channel_data();
		echo json_encode($result);
	}

	function get_top_channels_byAge(){
		$result = $this->report->get_top_channels_byAge();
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

	function get_viewer_HWPD(){
		$result = $this->report->get_viewer_HWPD();
		echo json_encode($result);
	}

	function get_viewer_SWVC(){
		$result = $this->report->get_viewer_SWVC();
		echo json_encode($result);
	}

	function get_viewer_recommendation(){
		$result = $this->report->get_viewer_recommendation();
		echo json_encode($result);
	}

	function get_new_channels_watched(){
		$result = $this->report->get_new_channels_watched();
		echo json_encode($result);
	}

	function get_survey_satisfactionScale_info(){
		$result = $this->report->get_survey_satisfactionScale_info();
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