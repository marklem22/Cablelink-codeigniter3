<?php 
class Contactus_model extends CI_model{
	
	function insert_message($data)
	{
		$this->db->insert('message',$data);
		return $this->db->insert_id();
	}
	
	function insert_captcha($data)
	{
		$expiration = time() - 7200; // Two hour limit
		$this->db->where('captcha_time < ', $expiration)->delete('captcha');
		$this->db->insert('captcha',$data);
		return $this->db->insert_id();
	}
}
