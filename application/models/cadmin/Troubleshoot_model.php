<?php
class Troubleshoot_model extends CI_model{

function __construct()
	{	
		parent::__construct();
		$this->load->helper('file');
	}

	function get_cabletv_data(){
		$selected = $this->input->get('selected');
		$type = $this->input->get('type');
		// $this->db->order_by('display_order','ASC');
		$this->db->where('display >=',0);
		$this->db->where('category',$type);
		$this->db->where('display',$selected);
		$this->db->select()->from('troubleshoot')->limit(100,0);
		$query=$this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}

	function delete_cabletv_data(){
		//$this->load->helper('file');
		$id = $this->input->get('id');
		//-------------------file remove----------------
			// $this->db->where('ID',$id);
			// $this->db->select('img_name_bg')->from('carousel');
			// $query1=$this->db->get()->row('img_name_bg');
			// unlink('assets/img/carousel/'.$query1);
			
			// $this->db->where('ID',$id);
			// $this->db->select('img_name_sm')->from('carousel');
			// $query2=$this->db->get()->row('img_name_sm');
			// unlink('assets/img/carousel/'.$query2);	
		//-------------------file remove----------------
		$this->db->where('id', $id);
		$this->db->update('cabletv',array('display' => 0));
		return true;				
	}

	function record_cabletv($data,$id){
		if(!$id['id']){
			$this->db->insert('troubleshoot',$data);
			$this->db->insert_id();
			return true;
		}else{
				//----------------------delete file---------------------
				//$this->load->helper('file');
				if($id['file1'] !== '' && $id['file2'] === ''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_name_bg')->from('troubleshoot');
					$query=$this->db->get()->row('img_name_bg');
					if($query != ''){
						unlink('assets/img/carousel/'.$query);
					}
							
				}elseif($id['file2'] !== '' && $id['file1'] ===''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_name_sm')->from('troubleshoot');
					$query=$this->db->get()->row('img_name_sm');
					if($query != ''){
						unlink('assets/img/carousel/'.$query);
					}
				}elseif($id['file1'] !=='' && $id['file2'] !==''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_name_bg')->from('troubleshoot');
					$query1=$this->db->get()->row('img_name_bg');
					if($query1 != ''){
						unlink('assets/img/carousel/'.$query1);
					}
					
					$this->db->where('ID',$id['id']);
					$this->db->select('img_name_sm')->from('troubleshoot');
					$query2=$this->db->get()->row('img_name_sm');
					if($query2 != ''){
						unlink('assets/img/carousel/'.$query2);
					}			
				}
				//----------------------delete file---------------------
				$this->db->where('ID', $id['id']);
				$this->db->update('troubleshoot', $data);
			return false;
		}	
	}
	
} 