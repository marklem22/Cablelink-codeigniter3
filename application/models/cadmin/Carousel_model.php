<?php
class Carousel_model extends CI_model{

function __construct()
	{	
		parent::__construct();
		$this->load->helper('file');
	}

	function get_carousel_data(){
		$selected = $this->input->get('selected');
		$this->db->order_by('display_order','ASC');
		$this->db->where('display >=',0);
		$this->db->where('display',$selected);
		$this->db->select()->from('carousel')->limit(100,0);
		$query=$this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}

	function delete_carousel_data(){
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
		$this->db->update('carousel',array('display' => 0));
		return true;				
	}

	function record_carousel($data,$id){
		if(!$id['id']){
			$this->db->insert('carousel',$data);
			$this->db->insert_id();
			return true;
		}else{
				//----------------------delete file---------------------
				//$this->load->helper('file');
				if($id['file1'] !== '' && $id['file2'] === ''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_name_bg')->from('carousel');
					$query=$this->db->get()->row('img_name_bg');
					if($query != ''){
						unlink('assets/img/carousel/'.$query);
					}
							
				}elseif($id['file2'] !== '' && $id['file1'] ===''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_name_sm')->from('carousel');
					$query=$this->db->get()->row('img_name_sm');
					if($query != ''){
						unlink('assets/img/carousel/'.$query);
					}
				}elseif($id['file1'] !=='' && $id['file2'] !==''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_name_bg')->from('carousel');
					$query1=$this->db->get()->row('img_name_bg');
					if($query1 != ''){
						unlink('assets/img/carousel/'.$query1);
					}
					
					$this->db->where('ID',$id['id']);
					$this->db->select('img_name_sm')->from('carousel');
					$query2=$this->db->get()->row('img_name_sm');
					if($query2 != ''){
						unlink('assets/img/carousel/'.$query2);
					}			
				}
				//----------------------delete file---------------------
				$this->db->where('ID', $id['id']);
				$this->db->update('carousel', $data);
			return false;
		}	
	}
	
} 