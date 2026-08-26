<?php

class Catv_model extends CI_model{
	
	function get_basic_data()
	{
		$this->db->where('Product_type',1);
		//$this->db->where('Column_no',1);
		$this->db->select()->from('channelcategory')->limit(1000,0);
		$query=$this->db->get();
		return $query->result_array();


		// $this->db->where_in('Product_type', [1, 2]);
		// $this->db->select()->from('channelcategory')->limit(1000,0);
		// $query=$this->db->get();
		// $test = $query->result_array();

		// $merge = [];

		// foreach ($test as $row) {
		//     $name = $row['name'];    // movie name
		//     $id   = $row['ID'];      // movie ID
		// 	$col  = $row['Column_no'];  // Column_no
		
		//     if (!isset($merge[$name])) {
		//         $merge[$name] = [
		//             'IDs' => [],
		//         ];
		//     }
		
		//     // Add ID if not already there
		//     if (!in_array($id, $merge[$name]['IDs'])) {
		//         $merge[$name]['IDs'][] = $id;
		//     }
		
    	// 	 $merge[$name]['Column_no'] = $col;
    		
		// }
		// return $merge;
	}

	function get_basic_plus_data()
	{
		$this->db->where('Product_type',2);
		//$this->db->where('Column_no',1);
		$this->db->select()->from('channelcategory')->limit(1000,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function get_basic_lite_data()
	{
		$this->db->where('Product_type',4);
		//$this->db->where('Column_no',1);
		$this->db->select()->from('channelcategory')->limit(1000,0);
		$query=$this->db->get();
		return $query->result_array();
	}

	function get_pick_one_data()
	{
		$this->db->where('Product_type',3);
		//$this->db->where('Column_no',1);
		$this->db->select()->from('channelcategory')->limit(1000,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	function get_basic_sub_data()
	{
		//$this->db->where('display',1);
		//$this->db->order_by('category','desc');
		$this->db->order_by('channel_no','asc');
		$this->db->select()->from('channels')->limit(10000,0);
		$query=$this->db->get();
		return $query->result_array();
	}

	function get_basic_plus_flyer()
	{
		$this->db->where('display',1);
		$this->db->order_by('ID','desc');
		$this->db->select()->from('cabletv')->where('Product_type',2)->limit(1,0);
		$query=$this->db->get();
		return $query->row_array();
	}

	function get_basic_lite_flyer()
	{
		$this->db->where('display',1);
		$this->db->order_by('ID','desc');
		$this->db->select()->from('cabletv')->where('Product_type',4)->limit(1,0);
		$query=$this->db->get();
		return $query->row_array();
	}

	function get_basic_flyer()
	{
		$this->db->where('display',1);
		$this->db->order_by('ID','desc');
		$this->db->select()->from('cabletv')->where('Product_type',1)->limit(1,0);
		$query=$this->db->get();
		return $query->row_array();
	}

	function get_pickone_flyer()
	{
		$this->db->where('display',1);
		$this->db->order_by('ID','desc');
		$this->db->select()->from('cabletv')->where('Product_type',3)->limit(1,0);
		$query=$this->db->get();
		return $query->row_array();
	}
	

	function merge()
	{
		$this->db->where_in('Product_type', [1, 2]);
		$this->db->select()->from('channelcategory')->limit(1000,0);
		$query=$this->db->get();
		$test = $query->result_array();

		$merge = [];

		foreach ($test as $row) {
		    $name = $row['name'];    // movie name
		    $id   = $row['ID'];      // movie ID
			$col  = $row['Column_no'];  // Column_no
		
		    if (!isset($merge[$name])) {
		        $merge[$name] = [
		            'IDs' => [],
		        ];
		    }
		
		    // Add ID if not already there
		    if (!in_array($id, $merge[$name]['IDs'])) {
		        $merge[$name]['IDs'][] = $id;
		    }
		
    		 $merge[$name]['Column_no'] = $col;
    		
		}
		return $merge;
	}

}