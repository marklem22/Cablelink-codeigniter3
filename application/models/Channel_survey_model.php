<?php

class Channel_survey_model extends CI_model{
	
	function get_promo_data()
	{
		$this->db->order_by('ID','desc');
		$this->db->where('display',1);
		$this->db->select()->from('promo')->limit(15,0);
		$query=$this->db->get();
		return $query->result_array();
	}
	
	function get_single_promo($id)
	{
		$this->db->select()->from('promo')->where('ID',$id)->limit(1,0);
		$query=$this->db->get();
		return $query->row_array();
	}
	
	function get_promo_mechanics($id)
	{
		$this->db->select()->from('promomechanics')->where('promo_id',$id)->limit(100,0);
		$query=$this->db->get();
		return $query->result_array();
	}

	function survey($data){

		$allNull = true;
		foreach($data as $key => $value){
			if (!empty($value)) { 
				$allNull = false; // If at least one value is not empty, set to false
			}
		}
		if($allNull == false){
			$this->db->insert('tbl_satisfaction_survey_1',$data);

			// if ($this->db->affected_rows() > 0) {
			// 	return true;
			// } else {
			// 	return false;
			// }
			return true;
		}else{
			return false;
		}
	}
	
}