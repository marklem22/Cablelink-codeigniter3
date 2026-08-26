<?php
class Advisory_details_model extends CI_model{

function __construct()
	{	
		parent::__construct();
		$this->load->helper('file');
	}
	function get_advisory_details_data(){
		$this->db->where('display',1);
		$this->db->select()->from('advisory')->order_by('title','ASC')->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	function get_advisory_details_data_table(){
		$selected = $this->input->get('selected');
		$this->db->order_by('ID','ASC');
		//$this->db->where('display >=',0);
		$this->db->where('advisory_id',$selected);
		$this->db->select()->from('advisory_text')->limit(200,0);
		$query=$this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}
	function record_advisory_details($data,$id){
		if(!$id['id']){
			$this->db->insert('advisory_text',$data);
			$this->db->insert_id();
			return true;
		}else{
				$this->db->where('ID', $id['id']);
				$this->db->update('advisory_text', $data);
			return false;
		}		
	}
	function delete_advisory_details_data(){
		//$this->load->helper('file');
		$id = $this->input->get('id');
		$this->db->where('id', $id);
		$this->db->delete('advisory_text');
		return true;				
	}
}