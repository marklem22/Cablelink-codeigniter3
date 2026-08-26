<?php
class Latest_promo_model extends CI_model{
function __construct()
	{	
		parent::__construct();
		$this->load->helper('file');
	}

	function get_latest_promo_data(){
		$selected = $this->input->get('selected');
		$this->db->order_by('title','ASC');
		$this->db->where('display >=',0);
		$this->db->where('display',$selected);
		$this->db->select()->from('promo')->limit(200,0);
		$query=$this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}
	function delete_latest_promo_data(){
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
			'expired' => 1,
			'display' => 0
		);
		$this->db->where('id', $id);
		$this->db->update('promo',$data);
		return true;				
	}

	function get_mechanics_data(){
		$rownum = $this->input->get('rownum');
		$this->db->order_by('ID','ASC');
		$this->db->where('promo_id',$rownum);
		$this->db->select()->from('promomechanics')->limit(200,0);
		$query=$this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}

	}
	function record_latest_promo($data,$id){
		if(!$id['id']){
			$this->db->insert('promo',$data);
			$this->db->insert_id();
			return true;
		}else{
				//----------------------delete file---------------------
				//$this->load->helper('file');
				if($id['file1'] !== '' && $id['file2'] === ''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_home')->from('promo');
					$query=$this->db->get()->row('img_home');
					unlink('assets/img/promo/'.$query);
							
				}elseif($id['file2'] !== '' && $id['file1'] ===''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_bg')->from('promo');
					$query=$this->db->get()->row('img_bg');
					unlink('assets/img/promo/'.$query);
				}elseif($id['file1'] !=='' && $id['file2'] !==''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_home')->from('promo');
					$query1=$this->db->get()->row('img_home');
					unlink('assets/img/promo/'.$query1);
					
					$this->db->where('ID',$id['id']);
					$this->db->select('img_bg')->from('promo');
					$query2=$this->db->get()->row('img_bg');
					unlink('assets/img/promo/'.$query2);			
				}
				//----------------------delete file---------------------
				$this->db->where('ID', $id['id']);
				$this->db->update('promo', $data);
			return false;
		}	
	}
}