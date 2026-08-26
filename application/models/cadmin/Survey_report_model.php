<?php

class Survey_report_model extends CI_model{
	
	function get_viewer_age_range()
	{	
		$dateto   = $this->input->get('dateto');
		$datefrom = $this->input->get('datefrom');

		if($dateto != '' && $datefrom !=''){
			$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
			$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
		}
		$this->db->select('viewer_age_range')->from('tbl_satisfaction_survey')->where('status !=','Removed')->where('viewer_age_range !=','')->limit(1000,0);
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
		$this->db->select('ID,fullname,account_no')->from('tbl_satisfaction_survey')->where('status !=','Removed')->limit(1000,0);
		$query=$this->db->get();

		return $query->result_array();
		
	}

	function get_survey_participants_detailed_info()
	{	
		$id = $this->input->get('id');
		$this->db->select()->from('tbl_satisfaction_survey')->where('status !=','Removed')->where('ID',$id);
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
		$this->db->select('program_recommendations')->from('tbl_satisfaction_survey')->where('status !=','Removed')->where('program_recommendations !=','')->limit(1000,0);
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
		$this->db->select()->from('tbl_satisfaction_survey')->where('status !=','Removed'); 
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
		$this->db->select('other_genres_watched')->from('tbl_satisfaction_survey')->where('status !=','Removed')->where('other_genres_watched !=','')->limit(1000,0);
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
		$this->db->select('fav_genre')->from('tbl_satisfaction_survey')->where('status !=','Removed')->where('fav_genre !=','')->limit(1000,0);
		$query=$this->db->get();
		$result = $query->result_array();


		foreach($result as $res){ 
			if($dateto != '' && $datefrom !=''){
				$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
				$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
			}
			$this->db->select()->from('tbl_satisfaction_survey')->where('fav_genre',$res['fav_genre']); 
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
			$this->db->select('genre_channels, fav_genre')->from('tbl_satisfaction_survey')->where('status !=','Removed')->where('fav_genre !=','')->where('fav_genre',$Genre)->limit(1000,0);
		}else{
			if($dateto != '' && $datefrom !=''){
				$this->db->where('DateCreated >=',date("Y-m-d", strtotime($datefrom)).' 00:00:00');
				$this->db->where('DateCreated <=',date("Y-m-d", strtotime($dateto)).' 23:59:59');
			}
			$this->db->select('genre_channels, fav_genre')->from('tbl_satisfaction_survey')->where('status !=','Removed')->where('fav_genre !=','')->limit(1000,0);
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
		$this->db->select()->from('tbl_satisfaction_survey')->where('status !=','Removed')->where('fav_genre !=','')->limit(1000,0);
		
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
	
}