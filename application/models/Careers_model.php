<?php

class Careers_model extends CI_model{
	
	function get_featured_career()
	{
		$this->db->where('featured',1);
		$this->db->select()->from('careers')->order_by('job_title','ASC')->limit(15,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function get_single_career($job_title)
	{
		$this->db->select()->from('careers')->where('job_title',$job_title)->limit(1,0);
		$query=$this->db->get();
		return $query->row_array();
	}
	
	function get_career_using_id($id)
	{
		$this->db->select()->from('careers')->where('ID',$id)->limit(1,0);
		$query=$this->db->get();
		return $query->row_array();
	}
	
	function get_career_desc($id)
	{
		$this->db->select()->from('jobdescription')->where('career_id',$id)->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function submit_application($data)
    {
       $this->db->insert('applicant',$data);
		return $this->db->insert_id();
    }
}