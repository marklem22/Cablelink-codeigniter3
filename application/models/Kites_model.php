<?php 
class Kites_model extends CI_model{
	
	function register($data)
	{
		$this->db->insert('kites',$data);
		return $this->db->insert_id();
	}
}
