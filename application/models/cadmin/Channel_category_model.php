<?php
class Channel_category_model extends CI_model{

function __construct()
	{	
		parent::__construct();
		$this->load->helper('file');
	}
	function get_channel_category_data(){
		$selected = $this->input->get('selected');
		$this->db->order_by('ID','ASC');
		//$this->db->where('display >=',0);
		$this->db->where('Product_type',$selected);
		$this->db->select()->from('channelcategory')->limit(100,0);
		$query=$this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}
	function record_channel_category($data,$id){
		if(!$id['id']){
			$this->db->insert('channelcategory',$data);
			$this->db->insert_id();
			return true;
		}else{
				$this->db->where('ID', $id['id']);
				$this->db->update('channelcategory', $data);
			return false;
		}		
	}
	function delete_channel_category_data(){
		//$this->load->helper('file');
		$id = $this->input->get('id');
		$this->db->where('id', $id);
		$this->db->delete('channelcategory');
		return true;				
	}
}