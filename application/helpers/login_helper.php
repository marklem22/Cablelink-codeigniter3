<?php 

function check_login(){
	// Get current CodeIgniter instance
    $CI =& get_instance();
	// We need to use $CI->session instead of $this->session
    $user = $CI->session->userdata('user_id');
	return ($user!=NULL)? true : false;
	//ref: http://stackoverflow.com/questions/3678798/codeigniter-check-for-user-session-in-every-controller
}