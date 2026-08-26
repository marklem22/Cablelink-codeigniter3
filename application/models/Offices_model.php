<?php

class Offices_model extends CI_model{
	
	function get_offices_data()
	{
		$this->db->select()->from('offices')->limit(15,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function get_single_office($id)
	{
		$this->db->select()->from('offices')->where('ID',$id)->limit(1,0);
		$query=$this->db->get();
		return $query->row_array();
	}
	
	function get_newrateareas($id)
	{
		$this->db->order_by('name');
		$this->db->select()->from('newratesareas')->where('office_id',$id)->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
		
	}
	
}