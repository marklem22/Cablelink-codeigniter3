<?php 
class Kiddos_model extends CI_model{
	
	function register($data)
	{
		$this->db->insert('kiddosclub',$data);
		return $this->db->insert_id();
	}
}
