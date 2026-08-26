<?php 
class Survey_model extends CI_model{
	
	function apply($data)
	{
		
		$this->db->insert('survey',$data);
		return $this->db->insert_id();
	}

}
