<?php
class Login_model extends CI_model{

	public function see_login($UA){
		$this->db->select();
		$this->db->from('adminlogin');
		$this->db->where("username like Binary",$UA['usernames']);
		$this->db->where("password like Binary",$UA['passwords']);
		$this->db->limit(1);
		$query = $this->db->get();
			if ($query->num_rows() == 1){
			return true;
			}else{
			return false;
			}
	}
}