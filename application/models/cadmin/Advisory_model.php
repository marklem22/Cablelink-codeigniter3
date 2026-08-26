<?php

class Advisory_model extends CI_model{
	
	function __construct()
	{	
		parent::__construct();
		$this->load->helper('file');
	}


	function get_advisory_table()
	{
		$selected = $this->input->get('selected');
		$this->db->order_by('ID','desc');
		$this->db->where('display',$selected);
		//$this->db->where('column_no',1);
		$this->db->select()->from('advisory');
		$query=$this->db->get();
		return $query->result_array();
	}


	function delete_advisory_data(){
		//$this->load->helper('file');
		$id = $this->input->get('id');
		// //-------------------file remove----------------
		// 			$this->db->where('ID',$id);
		// 			$this->db->select('img_home')->from('promo');
		// 			$query1=$this->db->get()->row('img_home');
		// 			unlink('assets/img/promo/'.$query1);
					
		// 			$this->db->where('ID',$id);
		// 			$this->db->select('img_bg')->from('promo');
		// 			$query2=$this->db->get()->row('img_bg');
		// 			unlink('assets/img/promo/'.$query2);	
		// //-------------------file remove----------------
		// $this->db->where('id', $id);
		// $this->db->delete('promo');
		$data=array(
			'display' => 0
		);
		$this->db->where('id', $id);
		$this->db->update('advisory',$data);
		return true;				
	}

	function record_latest_advisory($data,$id){
		if(!$id['id']){
			$this->db->insert('advisory',$data);
			$this->db->insert_id();
			return true;
		}else{
				//----------------------delete file---------------------
				//$this->load->helper('file');
				if($id['file1'] !== '' && $id['file2'] === ''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_home')->from('advisory');
					$query=$this->db->get()->row('img_home');
					unlink('assets/img/advisory/'.$query);
							
				}elseif($id['file2'] !== '' && $id['file1'] ===''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_bg')->from('advisory');
					$query=$this->db->get()->row('img_bg');
					unlink('assets/img/advisory/'.$query);
				}elseif($id['file1'] !=='' && $id['file2'] !==''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_home')->from('advisory');
					$query1=$this->db->get()->row('img_home');
					unlink('assets/img/advisory/'.$query1);
					
					$this->db->where('ID',$id['id']);
					$this->db->select('img_bg')->from('advisory');
					$query2=$this->db->get()->row('img_bg');
					unlink('assets/img/advisory/'.$query2);			
				}
				//----------------------delete file---------------------
				$this->db->where('ID', $id['id']);
				$this->db->update('advisory', $data);
			return false;
		}	
	}

	

	
}