<?php

class Apply_Now extends CI_Controller{
	private $data;
	private $last_email_error = '';
	// TEMPORARY SAFETY SWITCH: keep FALSE while production notifications are being tested.
	private $production_email_enabled = FALSE;
	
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
		if ((string)$this->input->post('terms_consent') !== '1') $errors['terms_consent'] = 'You must accept the Terms of Service.';
		if ((string)$this->input->post('privacy_consent') !== '1') $errors['privacy_consent'] = 'You must accept the Privacy Policy.';
		if ($errors) {
			echo json_encode(array(
				'ok' => FALSE,
				'message' => reset($errors),
				'errors' => $errors,
			));
			return;
		}

		// application_2 is a legacy table with several NOT NULL columns that are no
		// longer collected by the current prototype. Supply explicit neutral values
		// rather than relying on permissive MySQL SQL modes. birth_date is made NULL
		// by the CMS migration because the current application form does not request it.
		$package_row = $this->db->select('ID')->from('packages')->where('package_name', $package)->limit(1)->get()->row_array();
		$package_id = !empty($package_row['ID']) ? (int)$package_row['ID'] : NULL;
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
			$db_error = method_exists($this->Subscribe, 'get_last_apply_error') ? $this->Subscribe->get_last_apply_error() : '';
			$message = 'We could not save the application. Please try again.';
			if ($this->is_local_request() && $db_error !== '') {
				$message .= ' Database error: ' . $db_error;
			}
			echo json_encode(array('ok'=>FALSE,'message'=>$message));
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
		$is_local = $this->is_local_request();
		$email_sent = FALSE;
		$notification_mode = 'disabled';

		// Local development may send only to the configured Gmail test recipient.
		// Production email is intentionally disabled until Cablelink confirms the live mail flow.
		if ($is_local || $this->production_email_enabled) {
			$email_sent = $this->send_email($tosend); // Best-effort: a mail outage must not discard a saved application.
			$notification_mode = $is_local ? 'test' : 'production';
		} else {
			log_message('info', 'Production application email intentionally skipped for ' . $application_ref_no . '.');
		}

		$this->session->set_flashdata('application_ref_no', $application_ref_no);

		if ($notification_mode === 'disabled') {
			$message = 'Application submitted successfully. Production email notifications are temporarily disabled.';
		} elseif ($email_sent) {
			$message = 'Application submitted successfully and the notification email was sent.';
		} else {
			$message = 'Application submitted successfully, but the notification email could not be sent from this server.';
		}

		$response = array(
			'ok' => TRUE,
			'application_ref_no' => $application_ref_no,
			'email_sent' => (bool)$email_sent,
			'notification_mode' => $notification_mode,
			'message' => $message,
			'refresh_form' => 'application-form',
			'reload_page' => site_url('apply')
		);
		if ($is_local && !$email_sent && $this->last_email_error !== '') {
			$response['email_error'] = $this->last_email_error;
		}
		echo json_encode($response);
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
		$this->last_email_error = '';
		$this->load->library('email');
		$is_local = $this->is_local_request();

		if ($is_local) {
			$local_mail = $this->get_local_gmail_config();
			if ($local_mail === FALSE) {
				return FALSE;
			}
			$config = array(
				'protocol'     => 'smtp',
				'smtp_host'    => 'smtp.gmail.com',
				'smtp_port'    => 587,
				'smtp_crypto'  => 'tls',
				'smtp_user'    => $local_mail['smtp_user'],
				'smtp_pass'    => $local_mail['smtp_pass'],
				'smtp_timeout' => 15,
				'mailtype'     => 'html',
				'charset'      => 'utf-8',
				'priority'     => 1,
				'wordwrap'     => TRUE,
				'newline'      => "\r\n",
				'crlf'         => "\r\n",
			);
			$recipient = $local_mail['recipient'];
			$from_address = $local_mail['smtp_user'];
			$from_name = 'Cablelink Website Test';
		} else {
			// Preserve the original Cablelink production SMTP behavior.
			$config = array(
				'protocol'     => 'smtp',
				'smtp_host'    => '103.5.63.75', // mail.cablelink.com.ph
				'smtp_port'    => 25,
				'smtp_timeout' => 10,
				'mailtype'     => 'html',
				'charset'      => 'utf-8',
				'priority'     => 1,
				'wordwrap'     => TRUE,
				'newline'      => "\r\n",
				'crlf'         => "\r\n",
			);
			$recipient = 'sales@cablelink.com.ph';
			$from_address = 'webmaster@cablelink.com.ph';
			$from_name = 'Cablelink Website';
		}

		$this->email->initialize($config);
		$this->email->clear(TRUE);
		$document_keys = array('Valid ID File' => 'Valid ID', 'Proof of Billing File' => 'Proof of Billing');
		$document_previews = '';
		foreach ($document_keys as $key => $label) {
			$relative_path = !empty($ContactData[$key]) ? ltrim((string)$ContactData[$key], '/\\') : '';
			$absolute_path = $relative_path !== '' ? FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $relative_path) : '';
			if ($absolute_path === '' || !is_file($absolute_path)) continue;
			$extension = strtolower(pathinfo($absolute_path, PATHINFO_EXTENSION));
			if (in_array($extension, array('jpg', 'jpeg', 'png'), true)) {
				$this->email->attach($absolute_path, 'inline', basename($absolute_path));
				$cid = $this->email->attachment_cid($absolute_path);
				$document_previews .= '<div style="margin:18px 0 0;"><div style="margin:0 0 8px;color:#0d3570;font:700 13px Arial,sans-serif;">' . html_escape($label) . '</div><img src="cid:' . html_escape($cid) . '" alt="' . html_escape($label) . ' preview" style="display:block;max-width:100%;height:auto;border:1px solid #dce7f3;border-radius:10px;background:#f8fbff;"></div>';
			} else {
				$this->email->attach($absolute_path, 'attachment', basename($absolute_path));
				$document_previews .= '<p style="margin:18px 0 0;color:#213752;font:400 14px Arial,sans-serif;line-height:1.5;"><strong>' . html_escape($label) . '</strong> is attached to this email.</p>';
			}
		}
		$details = '';
		foreach ($ContactData as $key => $input) {
			if (isset($document_keys[$key])) continue;
			$label = html_escape((string)$key);
			$value = nl2br(html_escape((string)$input));
			if ($key === 'Email' && filter_var($input, FILTER_VALIDATE_EMAIL)) {
				$email = html_escape((string)$input);
				$value = '<a href="mailto:' . $email . '" style="color:#0878ef;text-decoration:none;font-weight:700;">' . $email . '</a>';
			}
			$details .= '<tr><td style="padding:11px 0;border-bottom:1px solid #e5edf6;color:#657791;font:600 12px Arial,sans-serif;vertical-align:top;width:38%;">' . $label . '</td><td style="padding:11px 0;border-bottom:1px solid #e5edf6;color:#12284a;font:400 14px Arial,sans-serif;line-height:1.5;">' . $value . '</td></tr>';
		}
		$reference = !empty($ContactData['Application Reference']) ? (string)$ContactData['Application Reference'] : 'New application';
		$sendData = '<!doctype html><html><body style="margin:0;padding:0;background:#eef4fa;"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#eef4fa;"><tr><td align="center" style="padding:32px 16px;"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:640px;background:#fff;border:1px solid #dce7f3;border-radius:16px;overflow:hidden;"><tr><td style="padding:28px 32px;background:#0d3570;color:#fff;"><div style="font:700 12px Arial,sans-serif;letter-spacing:1.4px;text-transform:uppercase;color:#8fcbff;">Cablelink Website</div><h1 style="margin:8px 0 0;font:700 27px Arial,sans-serif;color:#fff;">New service application</h1><p style="margin:9px 0 0;font:400 14px Arial,sans-serif;line-height:1.5;color:#d9ebff;">A customer submitted a new connection application.</p></td></tr><tr><td style="padding:28px 32px 32px;"><div style="margin:0 0 18px;padding:13px 15px;border-left:4px solid #ff7b1a;border-radius:4px;background:#fff7ef;color:#6c4a2e;font:700 14px Arial,sans-serif;">' . html_escape($reference) . '</div><table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">' . $details . '</table><div style="margin:24px 0 0;color:#0d3570;font:700 13px Arial,sans-serif;text-transform:uppercase;letter-spacing:.8px;">Supporting documents</div><p style="margin:8px 0 0;color:#6b7f98;font:400 12px Arial,sans-serif;line-height:1.5;">The original files are attached. Image files are previewed below; they remain available in the authenticated Applications page.</p>' . $document_previews . '</td></tr></table></td></tr></table></body></html>';
		$this->email->from($from_address, $from_name);
		$this->email->to($recipient);
		if (!$is_local) {
			$this->email->bcc('rsbielza@cablelink.com.ph');
		}
		if (!empty($ContactData['Email']) && filter_var($ContactData['Email'], FILTER_VALIDATE_EMAIL)) {
			$this->email->reply_to($ContactData['Email']);
		}
		$reference = !empty($ContactData['Application Reference']) ? ' - ' . $ContactData['Application Reference'] : '';
		$this->email->subject(($is_local ? '[TEST] ' : '') . 'New Website Application' . $reference);
		$this->email->message($sendData);

		$sent = $this->email->send(FALSE);
		if (!$sent) {
			$reference_text = !empty($ContactData['Application Reference']) ? $ContactData['Application Reference'] : 'unknown reference';
			$this->last_email_error = $is_local
				? 'Gmail SMTP could not send the test message. Check the Gmail App Password and make sure PHP OpenSSL is enabled.'
				: 'Cablelink SMTP could not send the notification.';
			log_message('error', 'Application notification email failed for ' . $reference_text . '. ' . $this->last_email_error);
		}
		return (bool)$sent;
	}

	private function get_local_gmail_config()
	{
		$user = trim((string)getenv('CABLELINK_TEST_SMTP_USER'));
		$pass = trim((string)getenv('CABLELINK_TEST_SMTP_APP_PASSWORD'));
		$recipient = trim((string)getenv('CABLELINK_TEST_EMAIL_TO'));

		// For XAMPP development, keep the Gmail App Password outside htdocs/repository.
		// Default Windows path for this project: C:\\xampp\\cablelink_local_email.php
		$config_path = trim((string)getenv('CABLELINK_LOCAL_EMAIL_CONFIG'));
		if ($config_path === '') {
			$project_parent = dirname(rtrim(FCPATH, '/\\'));
			$xampp_root = dirname($project_parent);
			$config_path = $xampp_root . DIRECTORY_SEPARATOR . 'cablelink_local_email.php';
		}

		if (($user === '' || $pass === '') && is_file($config_path)) {
			$settings = include $config_path;
			if (is_array($settings)) {
				if ($user === '' && !empty($settings['smtp_user'])) $user = trim((string)$settings['smtp_user']);
				if ($pass === '' && !empty($settings['smtp_pass'])) $pass = preg_replace('/\s+/', '', (string)$settings['smtp_pass']);
				if ($recipient === '' && !empty($settings['recipient'])) $recipient = trim((string)$settings['recipient']);
			}
		}

		if ($recipient === '') $recipient = 'lemuelmark649@gmail.com';
		if ($user === '') $user = 'lemuelmark649@gmail.com';
		if ($pass === '') {
			$this->last_email_error = 'Local Gmail SMTP is not configured. Create C:\\xampp\\cablelink_local_email.php from cablelink_local_email.example.php and add a Google App Password.';
			log_message('error', $this->last_email_error);
			return FALSE;
		}

		if (!filter_var($user, FILTER_VALIDATE_EMAIL) || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
			$this->last_email_error = 'The local Gmail SMTP user or recipient email address is invalid.';
			log_message('error', $this->last_email_error);
			return FALSE;
		}

		return array(
			'smtp_user' => $user,
			'smtp_pass' => $pass,
			'recipient' => $recipient,
		);
	}

	private function is_local_request()
	{
		$host = strtolower(trim((string)$this->input->server('HTTP_HOST', TRUE)));
		$host = preg_replace('/:\\d+$/', '', $host);
		if ($host === 'localhost' || $host === '127.0.0.1' || $host === '::1') return TRUE;
		if (preg_match('/^192\\.168\\./', $host)) return TRUE;
		if (preg_match('/^10\\./', $host)) return TRUE;
		if (preg_match('/^172\\.(1[6-9]|2[0-9]|3[01])\\./', $host)) return TRUE;
		return FALSE;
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
