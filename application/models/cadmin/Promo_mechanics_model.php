<?php
class Promo_mechanics_model extends CI_model{

function __construct()
	{	
		parent::__construct();
		$this->load->helper('file');
	}
	function get_promo_mechanics_data(){
		$this->db->where('expired',0);
		$this->db->select()->from('promo')->order_by('title','ASC')->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	function get_promo_mechanics_data_table(){
		$selected = $this->input->get('selected');
		$this->db->order_by('ID','ASC');
		//$this->db->where('display >=',0);
		$this->db->where('promo_id',$selected);
		$this->db->select()->from('promomechanics')->limit(200,0);
		$query=$this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}
	function record_promo_mechanics($data,$id){
		if(!$id['id']){
			$this->db->insert('promomechanics',$data);
			$this->db->insert_id();
			return true;
		}else{
				$this->db->where('ID', $id['id']);
				$this->db->update('promomechanics', $data);
			return false;
		}		
	}
	function delete_promo_mechanics_data(){
		//$this->load->helper('file');
		$id = $this->input->get('id');
		$this->db->where('id', $id);
		$this->db->delete('promomechanics');
		return true;				
	}
}