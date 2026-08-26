<?php 
class Subscribe_model extends CI_model{
	
	function apply($data)
	{
		$this->db->insert('application',$data);
		return $this->db->insert_id();
	}
	
	function get_single_package($id)
	{
		$this->db->select()->from('packages')->where('ID',$id)->limit(1,0);
		$query=$this->db->get();
		return $query->row_array();
	}
	
	function get_channel_category()
	{
		$this->db->order_by('ID','asc');
		$this->db->select()->from('channelcategory')->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function get_addon_channels($channel_type)
	{
		$this->db->where('channel_type',$channel_type);
		$this->db->select()->from('channels')->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
	}
}
