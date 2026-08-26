<?php
class Tvc_model extends CI_model{

function __construct()
	{	
		parent::__construct();
		$this->load->helper('file');
	}

	function get_tvc_data(){
		$selected = $this->input->get('selected');
		// $this->db->order_by('display_order','ASC');
		$this->db->where('display >=',0);
		$this->db->where('display',$selected);
		$this->db->select()->from('tvc')->limit(100,0);
		$query=$this->db->get();
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return false;
		}
	}

	function delete_tvc_data(){
		//$this->load->helper('file');
		$id = $this->input->get('id');
		// $display = $this->input->get('display'); // uncomment this for deleting permanently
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
		// if($display==1){ // uncomment if,else for deleting permanently 
			$this->db->where('id', $id);
			$this->db->update('tvc',array('display' => 0));

			//------------ audit trail-----------------
			// $user = $this->input->cookie('user', TRUE);  //get the current cookie user.

			// $this->db->where('id', $id);
			// $this->db->where('display', 0);
			// $this->db->select()->from('tvc')->limit(1,0); 
			// $removed=$this->db->get()->row('Path'); // get data from db that is being edited.
				
			// $trail=array(  // edit page name to fit in the current page.
			// 	'user' 		=> $user, 
			// 	'page_name' => 'TVC Page',
			// 	'action'    => 'Removed TVC content : [ '.$removed.' ] '
			// );

			// $this->db->insert('audit_trail',$trail);  // put fetched data to audit trail db.
			// $this->db->insert_id();
			//------------ audit trail-----------------

			return true;			
		// }else{
		// 	$this->db->where('ID',$id);
		// 	$this->db->select('Path')->from('tvc');
		// 	$query1=$this->db->get()->row('Path');
		// 	if($query1 != ''){
		// 		unlink(FCPATH . 'assets/img/tvc/'.$query1);
		// 		$this->db->where('id', $id);
		// 		$this->db->delete('tvc');
		// 	}
		// 	return true;
		// }
	}

	function record_tvc($data,$id){
		if(!$id['id']){
			$this->db->insert('tvc',$data);
			$this->db->insert_id();

			//------------ audit trail-----------------
				// $user = $this->input->cookie('user', TRUE);
				// $trail=array(
				// 	'user' 		=> $user,
				// 	'page_name' => 'TVC Page',
				// 	'action'    => 'Add TVC content : [ '.$data['Path'].' ]'
				//  );
				// $this->db->insert('audit_trail',$trail);
				// $this->db->insert_id();
			//------------ audit trail-----------------


			return true;
		}else{
				//----------------------delete file---------------------
				//$this->load->helper('file');
				if($id['file1'] !== '' && $id['file2'] === ''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_name_bg')->from('tvc');
					$query=$this->db->get()->row('img_name_bg');
					if($query != ''){
						unlink('assets/img/carousel/'.$query);
					}
							
				}elseif($id['file2'] !== '' && $id['file1'] ===''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_name_sm')->from('tvc');
					$query=$this->db->get()->row('img_name_sm');
					if($query != ''){
						unlink('assets/img/carousel/'.$query);
					}
				}elseif($id['file1'] !=='' && $id['file2'] !==''){
					$this->db->where('ID',$id['id']);
					$this->db->select('img_name_bg')->from('tvc');
					$query1=$this->db->get()->row('img_name_bg');
					if($query1 != ''){
						unlink('assets/img/carousel/'.$query1);
					}
					
					$this->db->where('ID',$id['id']);
					$this->db->select('img_name_sm')->from('tvc');
					$query2=$this->db->get()->row('img_name_sm');
					if($query2 != ''){
						unlink('assets/img/carousel/'.$query2);
					}			
				}
				//----------------------delete file---------------------
				//------------ audit trail-----------------
				// $this->db->where('ID',$id['id']);
				// $this->db->from('tvc');
				// $oldData=$this->db->get()->row_array();

				// $updateData = '';
				// foreach ($data as $key => $value) {	
				// 	if ($oldData[$key] != $value) {
				// 		if($updateData!='')$updateData.=', ';
				// 		$updateData.=$key.' =  Old : '.$oldData[$key].' => New : '.$value.' ';
				// 	}
				// }

				// $user = $this->input->cookie('user', TRUE);
				// $trail=array(
				// 	'user' 		=> $user,
				// 	'page_name' => 'TVC Page',
				// 	'action'    => 'Update '.$oldData['Path'].' : [ '.$updateData.' ]'
				//  );

				// $this->db->insert('audit_trail',$trail);
				// $this->db->insert_id();
				//------------ audit trail-----------------
				$this->db->where('ID', $id['id']);
				$this->db->update('tvc', $data);
			return false;
		}	
	}
	
} 