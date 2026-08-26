<?php

class Index_model extends CI_model{
	
	function get_carousel_data()
	{	
		$this->db->where('display',1);
		$this->db->select()->from('carousel')->order_by('display_order')->limit(15,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function get_promo_data()
	{
		$this->db->where('display',1);
		$this->db->order_by('ID','desc');
		$this->db->select()->from('promo')->limit(10,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function get_highlight_data()
	{
		$this->db->select()->from('highlight')->limit(10,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function get_featured_data()
	{
		$this->db->order_by('ID','desc');
		$this->db->select()->from('featuredvideos')->limit(10,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function get_featured_data1()
	{
		$this->db->where('display',1);
		$this->db->order_by('ID','desc');
		$this->db->select()->from('tvc')->limit(10,0);
		$query=$this->db->get();
		return $query->result_array();
	}

	
	function visit($data)
    {
       $this->db->insert('logs',$data);
    }
}