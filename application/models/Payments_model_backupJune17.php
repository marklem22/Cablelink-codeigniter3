<?php

class Payments_model extends CI_model{

	function payments($data){
		$this->db->insert('payments',$data);
		$this->db->insert_id();
		return true;
	}

	// function getAccount(){
		
	// }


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