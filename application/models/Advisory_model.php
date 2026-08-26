<?php

class Advisory_model extends CI_model{
	
	function get_data1()
	{
		$this->db->order_by('ID','desc');
		$this->db->where('display',1);
		//$this->db->where('column_no',1);
		$this->db->select()->from('advisory');
		$query=$this->db->get();
		return $query->result_array();
	}

	function get_data2()
	{
		//$this->db->order_by('ID','desc');
		$this->db->where('display',1);
		$this->db->where('column_no',2);
		$this->db->select()->from('advisory')->limit(3,0);
		$query=$this->db->get();
		return $query->result_array();
	}

	function get_data4()
	{
		//$this->db->order_by('ID','desc');
		$this->db->where('display',1);
		$this->db->where('column_no',3);
		$this->db->select()->from('advisory')->limit(3,0);
		$query=$this->db->get();
		return $query->result_array();
	}



	function get_single_advisory($id)
	{
		$this->db->select()->from('advisory')->where('ID',$id)->limit(1,0);
		$query=$this->db->get();
		return $query->row_array();
	}

	function get_data3($id)
	{
		$this->db->order_by('ID','asc');
		$this->db->where('advisory_id',$id);
		$this->db->select()->from('advisory_text')->limit(10,0);
		$query=$this->db->get();
		return $query->result_array();
	}

	function getAll()
	{
		
		$this->db->where('display',1);
		$this->db->select()->from('advisory');
		$query=$this->db->get();
		return $query->result_array();
	}


	

	
}