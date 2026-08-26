<?php

class Troubleshoot_model extends CI_model{
	
	function get_promo_data()
	{
		$this->db->order_by('ID','desc');
		$this->db->where('display',1);
		$this->db->select()->from('promo')->limit(15,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function get_single_promo($id)
	{
		$this->db->select()->from('promo')->where('ID',$id)->limit(1,0);
		$query=$this->db->get();
		return $query->row_array();
	}
	
	function get_promo_mechanics($id)
	{
		$this->db->select()->from('promomechanics')->where('promo_id',$id)->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
	}

	function apply($data)
	{
		
		$this->db->insert('viu_promo',$data);
		return $this->db->insert_id();
	}


	function get_cabletv()
	{
		$this->db->select()->from('troubleshoot')->where('Category','CABLE TV')->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
	}

	
	function get_internet()
	{
		$this->db->select()->from('troubleshoot')->where('Category','INTERNET')->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
	}

	
}