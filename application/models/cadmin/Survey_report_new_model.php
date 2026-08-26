<?php
//tbl_satisfaction_survey
class Survey_report_new_model extends CI_model{
	
	function get_viewer_age_range()
	{	
		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');

		if($dateto != '' && $datefrom !=''){
			$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
			$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
		}
		$this->db->select('viewer_age_range')->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('viewer_age_range !=','')->limit(1000,0);
		$query=$this->db->get();

		$result = $query->result_array();
		
		$ageCounts = [];

		$genOrder = ["Generation Alpha", "Gen Z", "Millennials", "Generation X", "Baby Boomers"]; // Predefined order

		foreach ($genOrder as $name) {
			$ageCounts[$name] = 0;
		}


		foreach ($result as $res) {
			if (!isset($res['viewer_age_range']) || $res['viewer_age_range'] === null) {
				continue; // Skip null values
			}
			$viewer = explode(", ", $res['viewer_age_range']); // Split by ", "
			
			foreach ($viewer as $age) {
				// $ageCounts[$age] = isset($ageCounts[$age]) ? $ageCounts[$age] + 1 : 1;

				if(isset($ageCounts[$age])){
					$ageCounts[$age] += 1;
				}else{
					$ageCounts[$age] = 1;
				}
			}	
		}

		$ageCountsArray = [];
		foreach ($genOrder as $name) {
		    $ageCountsArray[] = ["name" => $name, "count" => $ageCounts[$name]];
		}

		return $ageCountsArray;
	}


	function get_survey_participants()
	{	
		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');

		if($dateto != '' && $datefrom !=''){
			$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
			$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
		}
		$this->db->select('ID,fullname,account_no')->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->limit(1000,0);
		$query=$this->db->get();

		return $query->result_array();
		
	}

	function get_survey_participants_detailed_info()
	{	
		$id = $this->input->get('id');
		$this->db->select()->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('ID',$id);
		$query=$this->db->get();

		return $query->result_array();
		
	}



	function get_program_recommendations()
	{	
		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');
		if($dateto != '' && $datefrom !=''){
			$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
			$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
			}
		$this->db->select('program_recommendations')->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('program_recommendations !=','')->limit(1000,0);
		$query=$this->db->get();

		return $query->result_array();
		
	}

	
	function get_total_survey()
	{	
		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');

		if($dateto != '' && $datefrom !=''){
			$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
			$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
		}
		$this->db->select()->from('tbl_satisfaction_survey_1')->where('status !=','Removed'); 
		$query = $this->db->get();
		$rowCount = $query->num_rows();

		return $rowCount;
	}

	function get_others_genres_watched()
	{	
		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');

		if($dateto != '' && $datefrom !=''){
			$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
			$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
		}
		$this->db->select('other_genres_watched')->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('other_genres_watched !=','')->limit(1000,0);
		$query=$this->db->get();
		$result = $query->result_array();
		
		$genreCounts = [];
		foreach ($result as $res) {
			$others = explode(", ", $res['other_genres_watched']);
			
			foreach ($others as $genre) {
				// $genreCounts[$genre] = isset($genreCounts[$genre]) ? $genreCounts[$genre] + 1 : 1;
				if(isset($genreCounts[$genre])){
					$genreCounts[$genre] += 1;
				}else{
					$genreCounts[$genre] = 1;
				}
			}	
		}

		arsort($genreCounts);

		$indexedArray = [];
		foreach ($genreCounts as $genre => $count) {
			$indexedArray[] = ["other_genres" => $genre, "count" => $count];
		}
	
		return $indexedArray;
	}


	function get_new_channels_watched()
	{	
		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');

		if($dateto != '' && $datefrom !=''){
			$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
			$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
		}
		$this->db->select('has_watched_new_channels')->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('has_watched_new_channels !=','')->limit(1000,0);
		$query=$this->db->get();
		$result = $query->result_array();
		
		$genreCounts = [];
		foreach ($result as $res) {
			$others = explode(", ", $res['has_watched_new_channels']);
			
			foreach ($others as $genre) {
				// $genreCounts[$genre] = isset($genreCounts[$genre]) ? $genreCounts[$genre] + 1 : 1;
				if(isset($genreCounts[$genre])){
					$genreCounts[$genre] += 1;
				}else{
					$genreCounts[$genre] = 1;
				}
			}	
		}

		arsort($genreCounts);

		$indexedArray = [];
		foreach ($genreCounts as $genre => $count) {
			$indexedArray[] = ["other_genres" => $genre, "count" => $count];
		}
	
		return $indexedArray;
	}



	function get_survey_data()
	{
		$data = array();
		$i = 0;
		$colorSet = array(
			"#FF6384", // pinkish red
			"#36A2EB", // blue
			"#FFCE56", // yellow
			"#4BC0C0", // teal
			"#9966FF", // light purple
			"#FF9F40", // orange
			"#E74C3C", // strong red
			"#2ECC71", // bright green
			"#F39C12", // orange-yellow
			"#1ABC9C", // turquoise
			"#9B59B6"  // rich purple
		);

		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');

		if($dateto != '' && $datefrom !=''){
			$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
			$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
		}
		$this->db->distinct();
		$this->db->select('fav_genre')->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('fav_genre !=','')->limit(1000,0);
		$query=$this->db->get();
		$result = $query->result_array();


		foreach($result as $res){ 
			if($dateto != '' && $datefrom !=''){
				$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
				$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
			}
			$this->db->select()->from('tbl_satisfaction_survey_1')->where('fav_genre',$res['fav_genre']); 
			$query = $this->db->get();
			$rowCount = $query->num_rows();

			$data[$i]['fav_genre'] = $res['fav_genre'];
            $data[$i]['count'] = $rowCount;
            $data[$i]['color'] = $colorSet[$i];


			$i++;
		}

		$labels = array();
        $counts = array();
        $colors = array();
		
		foreach ($data as $item) {
            $labels[] = $item['fav_genre'];
            $counts[] = $item['count'];
            $colors[] = $item['color'];
        }

		$response = array(
			'labels' => $labels,
			'counts' => $counts,
			'colors' => $colors
		);

		return $response;
	}

	function get_popular_channel_data()
	{
		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');
		$Genre = $this->input->get('genre');
		if($Genre !=''){
			if($dateto != '' && $datefrom !=''){
				$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
				$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
			}
			$this->db->select('genre_channels, fav_genre')->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('fav_genre !=','')->where('fav_genre',$Genre)->limit(1000,0);
		}else{
			if($dateto != '' && $datefrom !=''){
				$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
				$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
			}
			$this->db->select('genre_channels, fav_genre')->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('fav_genre !=','')->limit(1000,0);
		}
		$query=$this->db->get();
		$result = $query->result_array();

		$channelCounts = [];
		$genre = [];
		foreach ($result as $res) {
			$channels = explode(", ", $res['genre_channels']); // Split by ", "
			foreach ($channels as $channel) {
				// $channelCounts[$channel] = isset($channelCounts[$channel]) ? $channelCounts[$channel] + 1 : 1;
				if(isset($channelCounts[$channel])){
					$channelCounts[$channel] += 1;
				}else{
					$channelCounts[$channel] = 1;
				}	
				if(!isset($genre[$channel])){
					$genre[$channel] = $res['fav_genre'];
				}
			}	
		}
		
		// Sort channels by count (highest to lowest)
		arsort($channelCounts);
		$indexedArray = [];
		foreach ($channelCounts as $channel => $count) {
			$indexedArray[] = ["genre" => $genre[$channel], "channel" => $channel, "count" => $count];
		}
	
		return $indexedArray;

		// return  $channelCounts;
		// $result = $Genre;
	}

	function get_top_channel_data()
	{
		$Genre = $this->input->get('genre');

		$this->db->select('genre_channels, fav_genre')->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('fav_genre !=','')->where('fav_genre',$Genre)->limit(1000,0);
		
		$query=$this->db->get();
		$result = $query->result_array();

		$channelCounts = [];
		$genre = [];
		foreach ($result as $res) {
			$channels = explode(", ", $res['genre_channels']); // Split by ", "
			foreach ($channels as $channel) {
				// $channelCounts[$channel] = isset($channelCounts[$channel]) ? $channelCounts[$channel] + 1 : 1;
				if(isset($channelCounts[$channel])){
					$channelCounts[$channel] += 1;
				}else{
					$channelCounts[$channel] = 1;
				}	
				if(!isset($genre[$channel])){
					$genre[$channel] = $res['fav_genre'];
				}
			}	
		}
		
		// Sort channels by count (highest to lowest)
		arsort($channelCounts);
		$indexedArray = [];
		foreach ($channelCounts as $channel => $count) {
			$indexedArray[] = ["genre" => $genre[$channel], "channel" => $channel, "count" => $count];
		}
	
		return $indexedArray;

		// return  $channelCounts;
		// $result = $Genre;
	}


	function get_top_channels_byAge()
	{
		$age = $this->input->get('age');
		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');

		if($dateto != '' && $datefrom !=''){
			$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
			$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
		}
		$this->db->like('viewer_age_range',$age);
		$this->db->select()->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('fav_genre !=','')->limit(1000,0);
		
		$query=$this->db->get();
		$result = $query->result_array();	


		$channelCounts = [];
		$genre = [];
		foreach ($result as $res) {
			$channels = explode(", ", $res['genre_channels']); // Split by ", "
			foreach ($channels as $channel) {
				// $channelCounts[$channel] = isset($channelCounts[$channel]) ? $channelCounts[$channel] + 1 : 1;
				if(isset($channelCounts[$channel])){
					$channelCounts[$channel] += 1;
				}else{
					$channelCounts[$channel] = 1;
				}	
				if(!isset($genre[$channel])){
					$genre[$channel] = $res['fav_genre'];
				}
			}	
		}

		// Sort channels by count (highest to lowest)
		arsort($channelCounts);
		$indexedArray = [];
		foreach ($channelCounts as $channel => $count) {
			$indexedArray[] = ["genre" => $genre[$channel], "channel" => $channel, "count" => $count];
		}

		return $indexedArray;
	}

	



	function get_viewer_HWPD()
	{	
		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');

		if($dateto != '' && $datefrom !=''){
			$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
			$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
		}
		$this->db->select('viewing_hours_per_day')->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('viewing_hours_per_day !=','')->limit(1000,0);
		$query=$this->db->get();

		$result = $query->result_array();
		
		$ageCounts = [];

		$genOrder = ["Less than 1 hour", "1–2 hours", "3–4 hours", "5–6 hours", "More than 6 hours"]; // Predefined order

		foreach ($genOrder as $name) {
			$ageCounts[$name] = 0;
		}


		foreach ($result as $res) {
			if (!isset($res['viewing_hours_per_day']) || $res['viewing_hours_per_day'] === null) {
				continue; // Skip null values
			}
			// $viewer = explode(", ", $res['viewing_hours_per_day']); // Split by ", "
			$viewer = $res['viewing_hours_per_day']; // Split by ", "
			
			// foreach ($viewer as $age) {
				// $ageCounts[$viewer] = isset($ageCounts[$viewer]) ? $ageCounts[$viewer] + 1 : 1;

				if(isset($ageCounts[$viewer])){
					$ageCounts[$viewer] += 1;
				}else{
					$ageCounts[$viewer] = 1;
				}
			// }	
		}

		$ageCountsArray = [];
		foreach ($genOrder as $name) {
		    $ageCountsArray[] = ["name" => $name, "count" => $ageCounts[$name]];
		}

		return $ageCountsArray;
	}



	function get_viewer_SWVC()
	{	
		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');

		if($dateto != '' && $datefrom !=''){
			$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
			$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
		}
		$this->db->select('channel_variety_satisfaction')->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('channel_variety_satisfaction !=','')->limit(1000,0);
		$query=$this->db->get();

		$result = $query->result_array();
		
		$ageCounts = [];

		$genOrder = ["Very satisfied", "Satisfied", "Neutral", "Unsatisfied", "Very unsatisfied"]; // Predefined order

		foreach ($genOrder as $name) {
			$ageCounts[$name] = 0;
		}


		foreach ($result as $res) {
			if (!isset($res['channel_variety_satisfaction']) || $res['channel_variety_satisfaction'] === null) {
				continue; // Skip null values
			}
			// $viewer = explode(", ", $res['viewing_hours_per_day']); // Split by ", "
			$viewer = $res['channel_variety_satisfaction']; // Split by ", "
			
			// foreach ($viewer as $age) {
				// $ageCounts[$viewer] = isset($ageCounts[$viewer]) ? $ageCounts[$viewer] + 1 : 1;

				if(isset($ageCounts[$viewer])){
					$ageCounts[$viewer] += 1;
				}else{
					$ageCounts[$viewer] = 1;
				}
			// }	
		}

		$ageCountsArray = [];
		foreach ($genOrder as $name) {
		    $ageCountsArray[] = ["name" => $name, "count" => $ageCounts[$name]];
		}

		return $ageCountsArray;
	}



	function get_viewer_recommendation()
	{	
		// $dateto   = $this->input->get('dateto');
		// $datefrom = $this->input->get('datefrom');

		// if($dateto != '' && $datefrom !=''){
		// 	$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
		// 	$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
		// }
		// $this->db->select('recommended_to_others')->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('recommended_to_others !=','')->limit(1000,0);
		// $query=$this->db->get();

		// $result = $query->result_array();
		
		// $ageCounts = [];

		// $genOrder = ["Yes", "No"]; // Predefined order

		// foreach ($genOrder as $name) {
		// 	$ageCounts[$name] = 0;
		// }


		// foreach ($result as $res) {
		// 	if (!isset($res['recommended_to_others']) || $res['recommended_to_others'] === null) {
		// 		continue; // Skip null values
		// 	}
		// 	// $viewer = explode(", ", $res['viewing_hours_per_day']); // Split by ", "
		// 	$viewer = $res['recommended_to_others']; // Split by ", "
			
		// 	// foreach ($viewer as $age) {
		// 		// $ageCounts[$viewer] = isset($ageCounts[$viewer]) ? $ageCounts[$viewer] + 1 : 1;

		// 		if(isset($ageCounts[$viewer])){
		// 			$ageCounts[$viewer] += 1;
		// 		}else{
		// 			$ageCounts[$viewer] = 1;
		// 		}
		// 	// }	
		// }

		// $ageCountsArray = [];
		// foreach ($genOrder as $name) {
		//     $ageCountsArray[] = ["name" => $name, "count" => $ageCounts[$name]];
		// }

		// return $ageCountsArray;










		/////////////////////////////////////
		$data = array();
		$i = 0;
		$colorSet = array(
			"#FF6384", // pinkish red
			"#36A2EB", // blue
			"#FFCE56", // yellow
			"#4BC0C0", // teal
			"#9966FF", // light purple
			"#FF9F40", // orange
			"#E74C3C", // strong red
			"#2ECC71", // bright green
			"#F39C12", // orange-yellow
			"#1ABC9C", // turquoise
			"#9B59B6"  // rich purple
		);

		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');

		if($dateto != '' && $datefrom !=''){
			$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
			$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
		}
		$this->db->distinct();
		$this->db->select('recommended_to_others')->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('recommended_to_others !=','')->limit(1000,0);
		$query=$this->db->get();
		$result = $query->result_array();


		foreach($result as $res){ 
			if($dateto != '' && $datefrom !=''){
				$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
				$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
			}
			$this->db->select('')->from('tbl_satisfaction_survey_1')->where('recommended_to_others',$res['recommended_to_others']); 
			$query = $this->db->get();
			$rowCount = $query->num_rows();

			$data[$i]['recommended_to_others'] = $res['recommended_to_others'];
            $data[$i]['count'] = $rowCount;
            $data[$i]['color'] = $colorSet[$i];


			$i++;
		}

		$labels = array();
        $counts = array();
        $colors = array();
		
		foreach ($data as $item) {
            $labels[] = $item['recommended_to_others'];
            $counts[] = $item['count'];
            $colors[] = $item['color'];
        }

		$response = array(
			'labels' => $labels,
			'counts' => $counts,
			'colors' => $colors
		);

		return $response;
	}




	function get_survey_satisfactionScale_info()
	{	
		$view = $this->input->get('id');
		$id = str_replace(" ","_",$view);
		// $this->db->select()->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where('ID',$id);
		// $query=$this->db->get();

		// return $query->result_array();

		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');

		if($dateto != '' && $datefrom !=''){
			$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
			$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
		}
		$this->db->select($id)->from('tbl_satisfaction_survey_1')->where('status !=','Removed')->where(''.$id.' !=','')->limit(1000,0);
		$query=$this->db->get();

		$result = $query->result_array();
		
		$ageCounts = [];

		$genOrder = ["1", "2", "3", "4", "5"]; // Predefined order

		foreach ($genOrder as $name) {
			$ageCounts[$name] = 0;
		}


		foreach ($result as $res) {
			if (!isset($res[$id]) || $res[$id] === null) {
				continue; // Skip null values
			}
			// $viewer = explode(", ", $res['viewing_hours_per_day']); // Split by ", "
			$viewer = $res[$id]; // Split by ", "
			
			// foreach ($viewer as $age) {
				// $ageCounts[$viewer] = isset($ageCounts[$viewer]) ? $ageCounts[$viewer] + 1 : 1;

				if(isset($ageCounts[$viewer])){
					$ageCounts[$viewer] += 1;
				}else{
					$ageCounts[$viewer] = 1;
				}
			// }	
		}

		$ageCountsArray = [];
		foreach ($genOrder as $name) {
		    $ageCountsArray[] = ["name" => $name, "count" => $ageCounts[$name]];
		}

		return $ageCountsArray;
		
	}


}