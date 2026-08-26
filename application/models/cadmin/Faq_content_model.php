<?php
class Faq_content_model extends CI_model{

function __construct()
	{	
		parent::__construct();
		$this->load->helper('file');
	}
	function get_channel_data(){
		$selected = $this->input->get('selected');
		$this->db->order_by('ID','ASC');
		//$this->db->where('display >=',0);
		$this->db->where('category',$selected);
		$this->db->select()->from('channels')->limit(100,0);
		$query=$this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}

	function get_category_data(){
		$selectedcategory = $this->input->get('selectedcategory');
		$this->db->distinct();
		$this->db->select('category');
		$this->db->order_by('ID','ASC');
		//$this->db->where('display >=',0);
		$this->db->where('user_type',$selectedcategory);
		$this->db->from('faq')->limit(100,0);
		$query=$this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}

	function get_qa(){
		$selectedcategory = $this->input->get('selectedcategory');
		$this->db->order_by('ID','ASC');
		//$this->db->where('display >=',0);
		$this->db->where('category',$selectedcategory);
		$this->db->select()->from('faq')->limit(100,0);
		$query=$this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}


	function get_qa_data(){
		$selectedcategory = $this->input->get('selected'); 
		// $selectedFAQ = $this->input->get('selectedFAQ');
		$this->db->order_by('ID','ASC');
		//$this->db->where('display >=',0);
		$this->db->where('category',$selectedcategory);
		// $this->db->where('category',$selectedFAQ);
		$this->db->select()->from('faq_answers')->limit(100,0);
		$query=$this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}

	function record_channel($data,$id){
		if(!$id['id']){
			$this->db->insert('faq_answers',$data);
			//$this->db->insert_id();
			return true;
		}else{
				$this->db->where('ID', $id['id']);
				$this->db->update('faq_answers', $data);
			return false;
		}		
	}
	function delete_channel_data(){
		//$this->load->helper('file');
		$id = $this->input->get('id');
		$this->db->where('id', $id);
		$this->db->delete('channels');
		return true;				
	}
}