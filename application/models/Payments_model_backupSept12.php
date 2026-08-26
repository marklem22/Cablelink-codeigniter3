<?php

class Payments_model extends CI_model{

	function payments($data){
		$this->db->insert('payments',$data);
		$this->db->insert_id();
		return true;
	}

	function getAccount($acc){
		$this->db->select('account_no')->from('tbl_cablelink_accs')->where('account_no',$acc)->limit(1,0);
		$query=$this->db->get();
	
		if ($query->num_rows() > 0) { // check for cablelink accounts
			return $query->result_array();
		} else { // check for iblaze accounts 
			$this->db->select('account_no')->from('tbl_iblaze_accs')->where('account_no',$acc)->limit(1,0);
			$query1=$this->db->get();
			if ($query1->num_rows() > 0) {
				return $query1->result_array();
			}else{ // return null if not found
				return "Null";
			}
		}

	}


	function merchantref($data){
		$this->db->where('MerchantRef',$data);
		$this->db->select('MerchantRef')->from('payments')->limit(1,0);
		// $query=$this->db->get();
		// $result = $query->result_array();
        // if (!empty($result)) {
        //     return true;
        // }
		$merRefExist = $this->db->get()->row('MerchantRef');
		return $merRefExist;

	}

    function statusupdate($data, $id){
        $this->db->where('MerchantRef', $id['MerchRef']);
		$this->db->update('payments',$data);

			// $success = $this->db->update('payments',$data);

			// if ($success) {
			//     return true;
			// } else {
			//     return false;
			// }
    }	
}