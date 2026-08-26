<?php

class Areas_model extends CI_model{
	
	function get_all_areas()
	{
		$this->db->select()->from('areas')->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function get_areas($rate_type)
	{
		$this->db->select()->from('areas')->where('type_of_new_rate',$rate_type)->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function get_single_area($id)
	{
		$this->db->select()->from('areas')->where('ID',$id)->limit(1,0);
		$query=$this->db->get();
		return $query->first_row('array');
	}
	
	function get_newrateareas($id)
	{
		$this->db->order_by('name');
		$this->db->select()->from('newratesareas')->where('area_id',$id)->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
		
	}
	
}