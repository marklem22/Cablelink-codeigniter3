<?php
class Highlight_model extends CI_model{

function __construct()
	{	
		parent::__construct();
		$this->load->helper('file');
	}

	function get_highlight_data(){
		$this->db->order_by('name','ASC');
		$this->db->select()->from('highlight')->limit(100,0);
		$query=$this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}

	function delete_highlight_data(){
		//$this->load->helper('file');
		$id = $this->input->get('id');
		//-------------------file remove----------------
					$this->db->where('ID',$id);
					$this->db->select('img_sm')->from('highlight');
					$query1=$this->db->get()->row('img_home');
					unlink('assets/img/highlight/'.$query1);
					
					$this->db->where('ID',$id);
					$this->db->select('img_sm')->from('highlight');
					$query2=$this->db->get()->row('img_sm');
					unlink('assets/img/highlight/'.$query2);	
		//-------------------file remove----------------
		$this->db->where('id', $id);
		$this->db->delete('highlight');
		return true;				
	}

	function record_highlight($data,$id){
		if(!$id['id']){
			$this->db->insert('highlight',$data);
			$this->db->insert_id();
			return true;
		}else{
				//----------------------delete file---------------------
				//$this->load->helper('file');
				if($id['file1'] !== '' && $id['file2'] === ''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_home')->from('highlight');
					$query=$this->db->get()->row('img_home');
					unlink('assets/img/highlight/'.$query);
							
				}elseif($id['file2'] !== '' && $id['file1'] ===''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_sm')->from('highlight');
					$query=$this->db->get()->row('img_sm');
					unlink('assets/img/highlight/'.$query);
				}elseif($id['file1'] !=='' && $id['file2'] !==''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_home')->from('highlight');
					$query1=$this->db->get()->row('img_home');
					unlink('assets/img/highlight/'.$query1);
					
					$this->db->where('ID',$id['id']);
					$this->db->select('img_sm')->from('highlight');
					$query2=$this->db->get()->row('img_sm');
					unlink('assets/img/highlight/'.$query2);			
				}
				//----------------------delete file---------------------
				$this->db->where('ID', $id['id']);
				$this->db->update('highlight', $data);
			return false;
		}	
	}
	
} 