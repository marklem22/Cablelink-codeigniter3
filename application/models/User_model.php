<?php

class User_model extends CI_model{
	
	function sanitize_str($str){
		
	}
	
	function login($accountno,$password)
	{
		
		if (!filter_var($accountno, FILTER_VALIDATE_EMAIL) === false) {
			
			$email = filter_var($accountno, FILTER_SANITIZE_EMAIL);
			
			$where=array(
				'email'=>$email,
				'password'=>sha1($password)
			);
			
		}else{
			
			$length = strlen((string)$accountno);
			if($length == 9) {
				$account_no=filter_var($accountno, FILTER_VALIDATE_INT);
				
				$where=array(
					'account_no'=>$account_no,
					'password'=>sha1($password)
				);
			} else {
				$where=array(
					'account_no'=>'weqrwfweff',
					'password'=>sha1($password)
				);
			}
			
		}
		
		
		$this->db->select()->from('users')->where($where);
		$query=$this->db->get();
		return $query->first_row('array');
	}
	
	function create_user($data)
	{
		$this->db->insert('users',$data);
		return $this->db->insert_id();
	}
	
	function get_user_data($id)
	{
		$this->db->select()->from('users')->where('user_id',$id);
		$query=$this->db->get();
		
		return $query->first_row();
	}
	
	function update_user_data($id,$data)
	{
		$this->db->where('user_id',$id);
		$this->db->update('users',$data);
		return $this->db->affected_rows();
	}
	
	function is_user_logged_in()
	{
		return ($this->session->userdata('user_id')!=NULL)? true : false;
	}
	
	function validate_email($email,$reg_code)
	{
		$where=array(
			'email'=>$email,
			'reg_code'=>$reg_code
		);
		$data['user_type']='user';
		$this->db->where($where);
		$query=$this->db->update('users',$data);
		return $this->db->affected_rows();
	}
	
	function check_password($id,$pass)
	{
		$where=array(
			'user_id'=>$id,
			'password'=>sha1($pass)
		);
		$this->db->select()->from('users')->where($where);
		$query=$this->db->get();
		return ($query->num_rows() > 0)? true : 0 ;
	}
	
	function change_password($id,$newPass)
	{
		$this->db->where('user_id',$id);
		$this->db->update('users',array('password'=>sha1($newPass)));
		return $this->db->affected_rows();
	}
	
	function check_email($email)
	{
		$this->db->select()->from('users')->where('email',$email);
		$query=$this->db->get();
		return $query->first_row();
	}
	
}