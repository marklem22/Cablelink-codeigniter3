<?php

class Ada_model extends CI_model{

	function payments($data){
		$this->db->insert('payments',$data);
		$this->db->insert_id();
		return true;
	}

	function resendOTP($data){
		$this->db->where('MerchantRef', $data['MerchantRef']);
		$this->db->update('payments',['OTPCODE' => $data['OTPCODE'], 'Verification' => $data['Verification']]);
		return true;
	}

	function updateOTP($data){
		$this->db->where('MerchantRef', $data['MerchantRef']);
		$this->db->update('payments',['OTPCODE' => $data['OTPCODE']]);
		return true;
	}

	function sent($data){
		$this->db->where('MerchantRef',$data);
		$this->db->where('Verification','Ongoing');
		$this->db->update('payments',['Verification' => 'Sent']);
	}

	// function verifySent($data){
	// 	$this->db->where('MerchantRef',$data['MerchantRef']);
	// 	$this->db->where('OTPCODE',$data['OTPCODE']);
	// 	$this->db->where('Verification',$data['Verification']);
	// 	$this->db->select()->from('payments')->limit(1,0);
	// 	$query=$this->db->get();
	// 	$result = $query->result_array();
    //     if (empty($result)) {
	// 		return false;
    //     }
 	// 	return true;
	// }

	function AutoupdateOTP($data){
		$this->db->where('OTPCODE', $data['OTPCODE']);
		$this->db->where('MerchantRef', $data['MerchantRef']);
		$this->db->where('Verification !=', 'Success');
		$this->db->update('payments',['Verification' => 'Expired']);
		return true;
	}

	function updateVerification($data, $success){
		if($success['status'] == 'ok') $this->db->where('Verification','Sent');
		$this->db->where('OTPCODE', $data['OTPCODE']);
		$this->db->where('MerchantRef', $data['MerchantRef']);
		$result = $this->db->update('payments',['Verification' => $data['Verification']]);
		if ($result) {
		    return true;
		} else {
		    return false;
		}
	}


	function ada($data){
		$this->db->insert('auto_debit_arrangement',$data);
		$this->db->insert_id();
		return true;
	}



	function getAccount($acc){
      
		// $data = array(
		//   'account_no' => $acc,
		// );
  
  
		// $content = json_encode($data);    
		// $curl = curl_init($url);
		// curl_setopt($curl, CURLOPT_HEADER, false);
		// curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		// curl_setopt($curl, CURLOPT_HTTPHEADER,
		// 		array(
		// 		  'Content-type: application/json;charset=UTF-8'));
		// curl_setopt($curl, CURLOPT_POST, true);
		// curl_setopt($curl, CURLOPT_POSTFIELDS, $content);
				
		// $json_response = curl_exec($curl);
		// $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		// $err = http_response_code($status);
  
		// return $json_response;
		//endline 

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




      
		// $data = array(
		//   'account_no' => $acc,
		// );
  
  
		// $content = json_encode($data);    
		// $curl = curl_init($url);
		// curl_setopt($curl, CURLOPT_HEADER, false);
		// curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		// curl_setopt($curl, CURLOPT_HTTPHEADER,
		// 		array(
		// 		  'Content-type: application/json;charset=UTF-8'));
		// curl_setopt($curl, CURLOPT_POST, true);
		// curl_setopt($curl, CURLOPT_POSTFIELDS, $content);
				
		// $json_response = curl_exec($curl);
		// $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		// $err = http_response_code($status);
  
		// return $json_response;
		//endline 

	}


	// function merchantref($data){
	// 	$this->db->select('MerchantRef')->from('payments')->where('MerchantRef',$data)->limit(1,0);
	// 	$query=$this->db->get();
	// 	$result = $query->result_array();
    //     if (!empty($result)) {
    //         return true;
    //     }

	// }

    // function status($data){
    //     $this->db->where('orderRef', $data['ref']);
	// 	$this->db->update('payments',$data['success']);
    // }
    
	
}