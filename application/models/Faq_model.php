<?php

class Faq_model extends CI_model{
	
	function get_featured_career()
	{
		// $this->db->where('featured',1);
		// $this->db->select()->from('careers')->order_by('job_title','ASC')->limit(15,0);
		// $query=$this->db->get();
		// return $query->result_array();

		// $this->db->where('display',1);
		// $this->db->select()->from('faq')->order_by('ID','ASC');
		// $query=$this->db->get();

		// return $query->result_array();

		$this->db->where('faq.display',1);
		$this->db->where('faq.category','Sales related concerns');
		$this->db->select('faq.ID, faq.FAQ, faq_answers.question, faq_answers.answer', 'faq_answers.category', 'faq.category');
    	$this->db->from('faq');
    	$this->db->join('faq_answers', 'faq_answers.category = faq.ID', 'left');
    	$query = $this->db->get();
    	return $query->result_array();
	}

	function get_category(){
		$this->db->where('faq.display',1);
		$this->db->where('faq.category','Billing related concerns');
		$this->db->select('faq.ID, faq.FAQ, faq_answers.question, faq_answers.answer', 'faq_answers.category', 'faq.category');
    	$this->db->from('faq');
    	$this->db->join('faq_answers', 'faq_answers.category = faq.ID', 'left');
    	$query = $this->db->get();
    	return $query->result_array();
	}

	function get_service_faq(){
		$this->db->where('faq.display',1);
		$this->db->where('faq.category','Service related concerns');
		$this->db->select('faq.ID, faq.FAQ, faq_answers.question, faq_answers.answer', 'faq_answers.category', 'faq.category');
    	$this->db->from('faq');
    	$this->db->join('faq_answers', 'faq_answers.category = faq.ID', 'left');
    	$query = $this->db->get();
    	return $query->result_array();
	}



	// function get_faq_asnwers($ID){
	// 	// $this->db->where('display',1);
	// 	$this->db->where('category',$ID);
	// 	$this->db->select()->from('faq_answers')->order_by('ID','ASC');
	// 	$query=$this->db->get();
	// 	return $query->result_array();
	// }
	
	// function get_single_career($job_title)
	// {
	// 	$this->db->select()->from('careers')->where('job_title',$job_title)->limit(1,0);
	// 	$query=$this->db->get();
	// 	return $query->row_array();
	// }
	
	// function get_career_using_id($id)
	// {
	// 	$this->db->select()->from('careers')->where('ID',$id)->limit(1,0);
	// 	$query=$this->db->get();
	// 	return $query->row_array();
	// }
	
	// function get_career_desc($id)
	// {
	// 	$this->db->select()->from('jobdescription')->where('career_id',$id)->limit(100,0);
	// 	$query=$this->db->get();
	// 	return $query->result_array();
	// }
	
	// function submit_application($data)
    // {
    //    $this->db->insert('applicant',$data);
	// 	return $this->db->insert_id();
    // }
}