<?php

class Apply_Now extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Subscribe_model','Subscribe');
		$this->data = array(
			'css'=>array('subscribe','../datepicker/daterangepicker','../icheck/skins/all','../chosen/chosen'),
			'content'=>'view_apply_now',
			'javascript'=>'js/js_apply_now'
		);
	}
	
	function index()
	{
		//load components to the template
		$data=$this->data;

		// echo $json;
		$json = file_get_contents(APPPATH.'third_party/psgc/tree.json');
		// echo $json;
		$data['psgc'] = json_decode($json, true);

		$data['channel_cat']=$this->Subscribe->get_channel_category();
		$data['channels']=$this->Subscribe->get_addon_channels('addons');
		$data['other_pkg']=$this->Subscribe->get_addon_channels('otherpackage');
		$this->load->view('includes/template',$data);
	}
	
	function success(){
		
		$data=$this->data;
		$data['css']=array('subscribe_success');
		$data['content']='includes/subscribe/success';
		$data['javascript']='js/js_subscribe';
		$data['application_ref_no']=$this->session->flashdata('application_ref_no');
		$this->load->view('includes/template',$data);
		
	}
	
	function apply()
	{
		if (strtoupper($this->input->method(TRUE)) !== 'POST') {
			show_404();
		}

		header('Content-Type: application/json; charset=utf-8');

		// The modern Apply Now flow stores its customer documents on the server and
		// saves only their relative paths in application_2. These columns are added
		// by database/2026-08-26_cms_requirements.sql.
		if (!$this->db->field_exists('application_ref_no', 'application_2') ||
			!$this->db->field_exists('valid_id_file', 'application_2') ||
			!$this->db->field_exists('proof_of_billing_file', 'application_2')) {
			echo json_encode(array('ok'=>FALSE,'message'=>'Application storage is not ready. Run database/2026-08-26_cms_requirements.sql first.'));
			return;
		}

		$service = trim((string)$this->input->post('service_type', TRUE));
		if ($service === '') $service = trim((string)$this->input->post('s_type', TRUE));
		$service_lower = strtolower($service);
		$service = in_array($service_lower, array('tv','cabletv','cable tv'), true) ? 'CableTV' : 'Internet';

		$package = trim((string)$this->input->post('package', TRUE));
		if ($package === '' && $service === 'Internet') {
			$parts = array(
				trim((string)$this->input->post('package-internet', TRUE)),
				trim((string)$this->input->post('package-category', TRUE)),
				trim((string)$this->input->post('mbps', TRUE)),
			);
			$parts = array_values(array_filter($parts, function($v){ return $v !== ''; }));
			$package = implode('-', $parts);
		}

		$first_name = trim((string)$this->input->post('first_name', TRUE));
		if ($first_name === '') $first_name = trim((string)$this->input->post('fname', TRUE));
		$middle_name = trim((string)$this->input->post('middle_name', TRUE));
		if ($middle_name === '') $middle_name = trim((string)$this->input->post('mname', TRUE));
		$last_name = trim((string)$this->input->post('last_name', TRUE));
		if ($last_name === '') $last_name = trim((string)$this->input->post('lname', TRUE));
		$mobile = trim((string)$this->input->post('mobile', TRUE));
		if ($mobile === '') $mobile = trim((string)$this->input->post('Phone', TRUE));
		$email = trim((string)$this->input->post('email', TRUE));
		if ($email === '') $email = trim((string)$this->input->post('email_address', TRUE));
		$province = trim((string)$this->input->post('province', TRUE));
		$city = trim((string)$this->input->post('city', TRUE));
		$barangay = trim((string)$this->input->post('barangay', TRUE));
		$street = trim((string)$this->input->post('street', TRUE));
		$house_number = trim((string)$this->input->post('house_number', TRUE));
		if ($house_number === '') $house_number = trim((string)$this->input->post('bldg', TRUE));
		$village = trim((string)$this->input->post('village', TRUE));
		if ($village === '') $village = trim((string)$this->input->post('address', TRUE));
		$resident_type = trim((string)$this->input->post('resident_type', TRUE));
		$resident_type = strtolower($resident_type) === 'tenant' ? 'Tenant' : (strtolower($resident_type) === 'corporate' ? 'Corporate' : 'Owner');
		$existing_provider = trim((string)$this->input->post('existing_internet_provider', TRUE));
		if ($existing_provider === '') $existing_provider = trim((string)$this->input->post('EInternetProvider', TRUE));
		$preferred_contact = trim((string)$this->input->post('preferred_contact', TRUE));
		if ($preferred_contact === '') $preferred_contact = $email !== '' ? 'Email' : 'Mobile';
		$landline = trim((string)$this->input->post('landline_number', TRUE));
		if ($landline === '') $landline = trim((string)$this->input->post('landline', TRUE));

		$errors = array();
		if ($package === '') $errors['package'] = 'Please select a plan.';
		if ($first_name === '') $errors['first_name'] = 'First Name is required.';
		if ($last_name === '') $errors['last_name'] = 'Last Name is required.';
		if ($mobile === '') $errors['mobile'] = 'Mobile Number is required.';
		if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'A valid Email is required.';
		if ($province === '') $errors['province'] = 'Province is required.';
		if ($city === '') $errors['city'] = 'City / Municipality is required.';
		if ($barangay === '') $errors['barangay'] = 'Barangay is required.';
		if ($street === '') $errors['street'] = 'Street Name is required.';
		if ($house_number === '') $errors['house_number'] = 'House Number is required.';
		if (empty($_FILES['valid_id']['name'])) $errors['valid_id'] = 'Valid ID is required.';
		if (empty($_FILES['proof_billing']['name'])) $errors['proof_billing'] = 'Proof of Billing is required.';
		if ($errors) {
			echo json_encode($errors);
			return;
		}

		// application_2 is a legacy table with several NOT NULL columns that are no
		// longer collected by the current prototype. Supply explicit neutral values
		// rather than relying on permissive MySQL SQL modes. birth_date is made NULL
		// by the CMS migration because the current application form does not request it.
		$package_row = $this->db->select('ID')->from('packages')->where('package_name', $package)->limit(1)->get()->row_array();
		$package_id = !empty($package_row['ID']) ? (int)$package_row['ID'] : 0;
		$application = array(
			'service_type' => strtolower($service) === 'cabletv' ? 'cabletv' : 'internet',
			'package_id' => $package_id,
			'package' => $package,
			'pickone_channels' => '',
			'ichooseplans_type' => '',
			'ichooseplans_channels' => '',
			'other_packages' => '',
			'resident_type' => $resident_type,
			'existing_internet_provider' => $existing_provider,
			'first_name' => $first_name,
			'middle_name' => $middle_name,
			'last_name' => $last_name,
			'contact_no' => $mobile,
			'birth_date' => NULL,
			'company' => '',
			'address' => $village,
			'province' => $province,
			'city' => $city,
			'barangay' => $barangay,
			'bldg' => $house_number,
			'street' => $street,
			'industry_type' => '',
			'otherIndustry' => '',
			'job_position' => '',
			'mobilenumber' => $mobile,
			'preferred_contact' => $preferred_contact,
			'email_address' => $email,
			'landline_number' => $landline,
		);

		$apply = $this->Subscribe->apply($application);
		if (!$apply) {
			echo json_encode(array('ok'=>FALSE,'message'=>'We could not save the application. Please try again.'));
			return;
		}

		$application_id = (int)$apply['id'];
		$application_ref_no = (string)$apply['application_ref_no'];
		$upload_directory = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'applications' . DIRECTORY_SEPARATOR . $application_ref_no . DIRECTORY_SEPARATOR;
		if (!is_dir($upload_directory) && !mkdir($upload_directory, 0755, true)) {
			$this->Subscribe->delete_application($application_id);
			echo json_encode(array('ok'=>FALSE,'message'=>'The document upload directory could not be created.'));
			return;
		}

		$valid_id_file = $this->upload_application_document('valid_id', $upload_directory, 'valid_id');
		if ($valid_id_file === FALSE) {
			$this->Subscribe->delete_application($application_id);
			$this->remove_directory_if_empty($upload_directory);
			return;
		}
		$proof_file = $this->upload_application_document('proof_billing', $upload_directory, 'proof_of_billing');
		if ($proof_file === FALSE) {
			@unlink($upload_directory . $valid_id_file);
			$this->Subscribe->delete_application($application_id);
			$this->remove_directory_if_empty($upload_directory);
			return;
		}

		$valid_relative = 'uploads/applications/' . $application_ref_no . '/' . $valid_id_file;
		$proof_relative = 'uploads/applications/' . $application_ref_no . '/' . $proof_file;
		if (!$this->Subscribe->update_application_files($application_id, $valid_relative, $proof_relative)) {
			@unlink($upload_directory . $valid_id_file);
			@unlink($upload_directory . $proof_file);
			$this->Subscribe->delete_application($application_id);
			$this->remove_directory_if_empty($upload_directory);
			echo json_encode(array('ok'=>FALSE,'message'=>'The application documents could not be linked to the application.'));
			return;
		}

		$address = implode(', ', array_filter(array($house_number . ' ' . $street, $village, $barangay, $city, $province)));
		$tosend = array(
			'Application Reference' => $application_ref_no,
			'Service Type' => $service,
			'Package' => $package,
			'Contact Person' => trim($first_name . ' ' . $middle_name . ' ' . $last_name),
			'Address' => $address,
			'Resident Type' => $resident_type,
			'Existing Internet Provider' => $existing_provider,
			'Mobile Number' => $mobile,
			'Email' => $email,
			'Valid ID File' => $valid_relative,
			'Proof of Billing File' => $proof_relative,
		);
		$this->send_email($tosend); // Best-effort: a mail outage must not discard a saved application.
		$this->session->set_flashdata('application_ref_no', $application_ref_no);

		echo json_encode(array(
			'ok' => TRUE,
			'application_ref_no' => $application_ref_no,
			'refresh_form' => 'subscribe-form',
			'reload_page' => base_url() . 'subscribe/success'
		));
	}

	private function upload_application_document($field, $upload_directory, $prefix)
	{
		$this->load->library('upload');
		$original = basename((string)$_FILES[$field]['name']);
		$ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
		$name = $prefix . '_' . date('YmdHis') . '_' . substr(md5(uniqid('', true)), 0, 8) . ($ext !== '' ? '.' . $ext : '');
		$config = array(
			'upload_path' => $upload_directory,
			'allowed_types' => 'jpg|jpeg|png|pdf',
			'max_size' => 5120,
			'file_name' => $name,
			'overwrite' => FALSE,
			'remove_spaces' => TRUE,
			'detect_mime' => TRUE,
		);
		$this->upload->initialize($config, TRUE);
		if (!$this->upload->do_upload($field)) {
			echo json_encode(array('ok'=>FALSE,'message'=>strip_tags($this->upload->display_errors('', ''))));
			return FALSE;
		}
		$data = $this->upload->data();
		return $data['file_name'];
	}

	private function remove_directory_if_empty($directory)
	{
		$files = @scandir($directory);
		if (is_array($files) && count($files) <= 2) @rmdir($directory);
	}

	function requires_plan()
	{
		$this->form_validation->set_message('requires_plan', '*Please select an I-Choose Plan first.');
		return FALSE;
	}
	
	function check_channel($str,$param)
	{
		$param = explode(',', $param);
		$type_of_plan=$param[0];
		switch($type_of_plan){
			case 'trio':
				if(sizeof($param)<4 || sizeof($param)>4){
					$this->form_validation->set_message('check_channel', '*TRIO Requires exactly three channels.');
					return FALSE;
				}
			break;
			case 'sen':
				if(sizeof($param)<7 || sizeof($param)>7){
					$this->form_validation->set_message('check_channel', '*SEN Requires exactly six channels.');
					return FALSE;
				}
			break;
			case 'novo':
				if(sizeof($param)<10 || sizeof($param)>10){
					$this->form_validation->set_message('check_channel', '*NOVO Requires exactly nine channels.');
					return FALSE;
				}
			break;
			case 'dozen':
				if(sizeof($param)<13 || sizeof($param)>13){
					$this->form_validation->set_message('check_channel', '*DOZEN Requires exactly twelve channels.');
					return FALSE;
				}
			break;
		}
		return TRUE;
	}
	
	function send_email($ContactData)
	{
		
		$this->load->library('email');
		$config = Array(
				'protocol' 	=> 'smtp',
				'smtp_host' => '103.5.63.75',//mail.cablelink.com.ph
				'smtp_port' => 25,   
				'mailtype'  => 'html',
				'charset'   => 'utf-8',
				'priority'	=> 1,
				'wordwrap'	=> TRUE,
				'newline'	=> "\r\n",
				'crlf'		=> "\r\n"
		);
		$this->email->initialize($config);
		
		$sendData='<ul style="list-style:none">';
		foreach($ContactData as $key=>$input){
			if($key=="package_id"){
				$convert_pkg=$this->Subscribe->get_single_package($input);
				$input=$convert_pkg['package_name'];
			}
			$key=str_replace("_"," ",$key);
			$sendData.='<li>
							<strong><span style="min-width:100px">'.ucfirst($key).'</span></strong> : '.$input.'
						</li>';
		}
		$sendData.='</ul>';
		
		$this->email->from('webmaster@cablelink.com.ph','cablelink.com.ph');
		//$this->email->reply_to('webmaster@cablelink.com.ph','Adrian Causaren,Ronel Deita, Joann Moreno');
		//$this->email->to('customerservice@cablelink.com.ph');
		//$this->email->to('mis@cablelink.com.ph, jpmoreno@cablelink.com.ph'); 
		//$this->email->to('jmvillamartin@cablelink.com.ph');
		//$this->email->bcc('rsbielza@cablelink.com.ph');
		$this->email->to('sales@cablelink.com.ph');
		$this->email->bcc('rsbielza@cablelink.com.ph');
		$this->email->subject('Message from Subscription Form');
		$this->email->message($sendData);
		$send=$this->email->send();
		if($send){
			return TRUE;
		}
	}
	
	function cabletv()
	{
		$this->load->view('includes/subscribe/cabletv');
	}
	
	function bundle()
	{
		$this->load->view('includes/subscribe/bundle');
	}
	
	function internet()
	{
		$this->load->view('includes/subscribe/internet');
	}
	
	function addons()
	{
		$this->load->view('includes/subscribe/addons',array('elem_count'=>$_POST['count']+1));
	}
	function load_addon()
	{
		$exept=array('none','fox','hindi','nba');
		if(in_array($_POST['addonType'],$exept)){
			return false;
		}else{
			$this->load->view('includes/subscribe/'.$_POST['addonType']);
		}
	}
}