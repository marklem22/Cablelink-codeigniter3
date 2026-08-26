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

	//-otp-
		//fetch for duplicates
		function CheckOTPDuplicates($otp){
			$this->db->where('OTPCODE',$otp);
			$this->db->select('OTPCODE')->from('payments')->limit(1,0);
			$query=$this->db->get();

			if ($query->num_rows() > 0) return true;
			return false;
		}

		//fetch otp to compare
		function checkMatchedOTP($ref,$otp){
			$this->db->where('MerchantRef',$ref);
			// if($otp == '') $this->db->where('OTPCODE like Binary',$otp);
			$this->db->where('OTPCODE',$otp);
			$this->db->select('OTPCODE')->from('payments')->limit(1,0);
			$GETOTP = $this->db->get()->row('OTPCODE');
			return $GETOTP;
			// // if($type == ''){
			// 	if(password_verify($otp,$GETOTP))return true;
			// 	return false;
			// // }
			// // if($type == 'expired'){
			// // 	return $GETOTP;
			// // }
		}

		//Resend amd update OTP to database
		function resendOTP($data){
			$this->db->where('MerchantRef', $data['MerchantRef']);
			$this->db->update('payments',['OTPCODE' => $data['OTPCODE'], 'Verification' => $data['Verification']]);
			return true;
		}

		//put OTP to database
		function updateOTP($data){
			$this->db->where('MerchantRef', $data['MerchantRef']);
			$this->db->update('payments',['OTPCODE' => $data['OTPCODE']]);
			return true;
		}

		//sms otp sent
		function sent($data,$code){
			$this->db->where('MerchantRef',$data);
			$this->db->where('OTPCODE',$code);
			$this->db->where('Verification','Ongoing');
			$this->db->update('payments',['Verification' => 'Sent']);
		}

		//auto update to database
		function AutoupdateOTP($data){
			$this->db->where('OTPCODE', $data['OTPCODE']);
			$this->db->where('MerchantRef', $data['MerchantRef']);
			$this->db->where('Verification !=', 'Success');
			$this->db->update('payments',['Verification' => 'Expired']);
			return true;
		}

		//
		function updateVerification($data, $success){
			if($success['status'] == 'ok') $this->db->where('Verification','Sent');
			if($success['status'] != 'ok') $this->db->where('OTPCODE', $data['OTPCODE']);
			$this->db->where('MerchantRef', $data['MerchantRef']);
			$result = $this->db->update('payments',['Verification' => $data['Verification']]);
			if ($result) {
			    return true;
			} else {
			    return false;
			}
		}
	//-otp-
}