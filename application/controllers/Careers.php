<?php 
class Careers extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Careers_model','Careers');
		$this->load->helper(array('form', 'url'));
		$this->data = array(
			'css'=>array('new_careers'),
			// 'content'=>'view_careers', //-orig
			'content'=>'view_careers',
			'javascript'=>'js/js_careers'
		);
	}
	
	function index()
	{	
		//load components to the template
		$data=$this->data;
		//load featured
		$data['featured_career']=$this->Careers->get_featured_career();
		$this->load->view('includes/template',$data);
	}
	
	
	function success(){
		
		$data=$this->data;
		$data['css']=array('careers_success');
		$data['content']='includes/careers/success';
		$data['javascript']='js/js_common';
		$this->load->view('includes/template',$data);
		
	}
	
	function load_career()
	{
		//get id from url
		$career=$this->input->get('career', TRUE);
		//get single career
		$data['career']=$this->Careers->get_single_career($career);
		//get career detail
		$data['details']=$this->Careers->get_career_desc($data['career']['ID']);
		
		//$this->load->view('includes/promo/view_promo',$data);;
		
		$this->load->view('includes/careers/view_career',$data);
	}
	
	function load_featured(){
		$data=$this->data;
		$data['featured_career']=$this->Careers->get_featured_career();
		
		// $this->load->view('includes/careers/list',$data); //-orig
		$this->load->view('includes/careers/new_list',$data);
	}
	
	function upload_file()
	{
		$this->output->set_content_type('application/json');
		if (!$this->input->post()) {
			$this->output->set_status_header(405);
			echo json_encode(array('ok' => FALSE, 'message' => 'This form only accepts submissions.'));
			return;
		}
		$this->load->library('form_validation');
		$inputs = array(
			array('field'=>'position','label'=>'Job position','rules'=>'trim|required|integer'),
			array('field'=>'offices','label'=>'Office or area','rules'=>'trim|required'),
			array('field'=>'name','label'=>'Full name','rules'=>'trim|required|max_length[100]'),
			array('field'=>'address','label'=>'Address','rules'=>'trim|required'),
			array('field'=>'email','label'=>'Email address','rules'=>'trim|required|valid_email|max_length[100]'),
			array('field'=>'contactno','label'=>'Contact number','rules'=>'trim|required|max_length[20]'),
			array('field'=>'dprivacy','label'=>'Privacy consent','rules'=>'trim|required')
		);
		$this->form_validation->set_rules($inputs);
		$this->form_validation->set_error_delimiters('', '');
		if ($this->form_validation->run() === FALSE) {
			$errors = array();
			foreach ($inputs as $input) $errors[$input['field']] = form_error($input['field']);
			echo json_encode($errors);
			return;
		}
		$career = $this->Careers->get_career_using_id((int)$this->input->post('position', TRUE));
		if (!$career) {
			$this->output->set_status_header(422);
			echo json_encode(array('position' => 'Select a valid job position.'));
			return;
		}
		$info = array(
			'position' => (string)$career['ID'],
			'offices' => substr((string)$career['location'], 0, 100),
			'name' => trim((string)$this->input->post('name', TRUE)),
			'address' => trim((string)$this->input->post('address', TRUE)),
			'email' => trim((string)$this->input->post('email', TRUE)),
			'contactno' => trim((string)$this->input->post('contactno', TRUE)),
			'filename' => ''
		);
		$application_id = $this->Careers->submit_application($info);
		if (!$application_id) {
			$this->output->set_status_header(500);
			echo json_encode(array('ok'=>FALSE, 'message'=>'We could not save your application inquiry. Please try again.'));
			return;
		}
		$email_sent = $this->send_modern_email($info, $career);
		echo json_encode(array(
			'refresh_form' => 'career-inquiry-form',
			'email_sent' => (bool)$email_sent,
			'message' => $email_sent ? 'Your application inquiry has been sent to Cablelink.' : 'Your application inquiry was saved. Email delivery is temporarily unavailable, but our HR team can access your inquiry.'
		));
		return;

		if( $this->input->post() ){
			$this->load->library('form_validation');
			$inputs=array(
				array(
					'field'		=>'position',
					'label'		=>'Position',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'offices',
					'label'		=>'Offices',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'name',
					'label'		=>'Name',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'address',
					'label'		=>'Address',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'email',
					'label'		=>'Email Address',
					'rules'		=>'trim|sanitize|required|valid_email'
				),
				array(
					'field'		=>'contactno',
					'label'		=>'Contact No',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'dprivacy',
					'label'		=>'Test',
					'rules'		=>'trim|required|sanitize'
				)

			);
			$this->load->library('form_validation');
			$this->form_validation->set_rules($inputs);
			$this->form_validation->set_error_delimiters('','');
			$this->form_validation->set_message('required', '%s is required');
			
			$form_error=array();
			/*************** for file checking *****************/
			//$filename = $_FILES['resume']['name'];
			//$filesize = $_FILES["resume"]["size"];
			//$ext = pathinfo($filename, PATHINFO_EXTENSION);
			//$allowed = array('jpg', 'png', 'pdf', 'doc', 'docx', 'zip');
			//if ($filename=='') {
			//	$form_error['resume']='No file chosen';
			//}elseif( ! in_array( $ext, $allowed ) ){
			//	$form_error['resume']='File is invalid';
			//}elseif( $filesize > 5000000 ){
			//	$form_error['resume']='File is larger than 5 MB';
			//}else{
			//	$form_error['resume']='';
			//}
			/*************************************************/
			
			if( $this->form_validation->run()==FALSE ){ //|| $form_error['resume']!='' 
				foreach($inputs as $input){
					$form_error[$input['field']]=form_error($input['field']);
				}
				echo json_encode( $form_error );
			}else{
				/*************** for file uploading *****************/
				
		//$config['upload_path']          = '../cablelinkwebsite/uploads/';
                //$config['allowed_types']        = 'jpg|png|pdf|doc|docx|zip';
                //$config['max_size']             = 5000;
                //$config['max_width']            = 1024;
                //$config['max_height']           = 1024;
		//$config['file_name']            = date('Ymd').time();

                //$this->load->library('upload', $config);
				//$upload_file=$this->upload->do_upload('resume');
				
				/****************************************************/
				
				/*************** for db saving *********************/
				
				$info=array(
					'position'		=>$this->input->post('position', TRUE),
					'offices'		=>$this->input->post('offices', TRUE),
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'contactno'		=>$this->input->post('contactno', TRUE),

				); //	'filename'		=>$config['file_name'].'.'.$ext 
				$submit_file=$this->Careers->submit_application($info);
				
				/*************** for email sending *********************/
				
				$emailsmg=$this->send_email($info);
				
				/****************************************************/
				// $upload_file && $submit_file && 
				if($emailsmg) 
				{
					$form_redirect=array(
						'refresh_form'=>'career-form',
						'reload_page'=>base_url().'careers/success'
					);
					
					echo json_encode($form_redirect);
				}
				else
				{
					$form_redirect=array(
						'refresh_form'=>'career-form',
						'reload_page'=>base_url().'unavailable'
					);
					
					echo json_encode($form_redirect);
				}
			}
		}
    		
	}
	
	private function send_modern_email($contact_data, $career)
	{
		$this->load->library('email');
		$is_local = $this->is_local_request();
		if ($is_local) {
			$local_mail = $this->get_local_gmail_config();
			if ($local_mail === FALSE) return FALSE;
			$config = array('protocol'=>'smtp','smtp_host'=>'smtp.gmail.com','smtp_port'=>587,'smtp_crypto'=>'tls','smtp_user'=>$local_mail['smtp_user'],'smtp_pass'=>$local_mail['smtp_pass'],'smtp_timeout'=>15,'mailtype'=>'html','charset'=>'utf-8','newline'=>"\r\n",'crlf'=>"\r\n");
			$recipient = 'lemuelmark649@gmail.com';
			$from_address = $local_mail['smtp_user'];
			$from_name = 'Cablelink Website Test';
		} else {
			$config = array('protocol'=>'smtp','smtp_host'=>'103.5.63.75','smtp_port'=>25,'smtp_timeout'=>10,'mailtype'=>'html','charset'=>'utf-8','newline'=>"\r\n",'crlf'=>"\r\n");
			$recipient = 'hrd@cablelink.com.ph';
			$from_address = 'webmaster@cablelink.com.ph';
			$from_name = 'Cablelink Website';
		}
		$rows = array(
			'Position' => isset($career['job_title']) ? $career['job_title'] : '',
			'Office or area' => isset($career['location']) ? $career['location'] : '',
			'Applicant name' => $contact_data['name'],
			'Email address' => $contact_data['email'],
			'Contact number' => $contact_data['contactno'],
			'Address' => $contact_data['address']
		);
		$details = '';
		foreach ($rows as $label => $value) {
			$value = nl2br(html_escape($value));
			if ($label === 'Email address') {
				$email = html_escape($contact_data['email']);
				$value = '<a href="mailto:' . $email . '" style="color:#0878ef;text-decoration:none;font-weight:700;">' . $email . '</a>';
			}
			$details .= '<tr><td style="padding:11px 0;border-bottom:1px solid #e5edf6;color:#657791;font:600 12px Arial,sans-serif;vertical-align:top;width:38%;">' . html_escape($label) . '</td><td style="padding:11px 0;border-bottom:1px solid #e5edf6;color:#12284a;font:400 14px Arial,sans-serif;line-height:1.5;">' . $value . '</td></tr>';
		}
		$html = '<!doctype html><html><body style="margin:0;padding:0;background:#eef4fa;"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#eef4fa;"><tr><td align="center" style="padding:32px 16px;"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:640px;background:#fff;border:1px solid #dce7f3;border-radius:16px;overflow:hidden;"><tr><td style="padding:28px 32px;background:#0d3570;color:#fff;"><div style="font:700 12px Arial,sans-serif;letter-spacing:1.4px;text-transform:uppercase;color:#8fcbff;">Cablelink Careers</div><h1 style="margin:8px 0 0;font:700 27px Arial,sans-serif;color:#fff;">New application inquiry</h1><p style="margin:9px 0 0;font:400 14px Arial,sans-serif;line-height:1.5;color:#d9ebff;">A candidate submitted an inquiry through the Cablelink Careers page.</p></td></tr><tr><td style="padding:28px 32px 32px;"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">' . $details . '</table><p style="margin:20px 0 0;color:#6b7f98;font:400 12px Arial,sans-serif;line-height:1.5;">Reply directly to this email to contact the candidate.</p></td></tr></table></td></tr></table></body></html>';
		$this->email->initialize($config);
		$this->email->clear(TRUE);
		$this->email->from($from_address, $from_name);
		$this->email->to($recipient);
		$this->email->reply_to($contact_data['email'], $contact_data['name']);
		$this->email->subject(($is_local ? '[TEST] ' : '') . $contact_data['name'] . ' — ' . (isset($career['job_title']) ? $career['job_title'] : 'Career inquiry'));
		$this->email->message($html);
		return (bool)$this->email->send(FALSE);
	}

	private function get_local_gmail_config()
	{
		$config_path = trim((string)getenv('CABLELINK_LOCAL_EMAIL_CONFIG'));
		if ($config_path === '') $config_path = dirname(dirname(FCPATH)) . DIRECTORY_SEPARATOR . 'cablelink_local_email.php';
		if (!is_file($config_path)) return FALSE;
		$settings = include $config_path;
		if (!is_array($settings)) return FALSE;
		$user = trim((string)(isset($settings['smtp_user']) ? $settings['smtp_user'] : ''));
		$pass = preg_replace('/\s+/', '', (string)(isset($settings['smtp_pass']) ? $settings['smtp_pass'] : ''));
		if ($user === '' || $pass === '' || !filter_var($user, FILTER_VALIDATE_EMAIL)) return FALSE;
		return array('smtp_user'=>$user, 'smtp_pass'=>$pass);
	}

	private function is_local_request()
	{
		$host = strtolower(trim((string)$this->input->server('HTTP_HOST', TRUE)));
		$host = preg_replace('/:\d+$/', '', $host);
		return $host === 'localhost' || $host === '127.0.0.1' || $host === '::1'
			|| preg_match('/^192\.168\./', $host) || preg_match('/^10\./', $host)
			|| preg_match('/^172\.(1[6-9]|2[0-9]|3[01])\./', $host);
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
			if($key=="position"){
				$convert_position=$this->Careers->get_career_using_id($input);
				$input=$convert_position['job_title'];
				$key="Selected job position";
			}
			if($key=="offices"){
				$key="Designation";
			}
			if($key=="contactno"){
				$key="Contact Number";
			}
			
			$key=str_replace("_"," ",$key);
			$sendData.='<li>
							<strong><span style="min-width:100px">'.ucfirst($key).'</span></strong> : '.$input.'
						</li>';
		}
		$sendData.='</ul>';
		
		$this->email->from('webmaster@cablelink.com.ph','CABLELINK WEBSITE');
		//$this->email->reply_to('webmaster@cablelink.com.ph','Adrian Causaren,Ronel Deita, Joann Moreno');
		$this->email->to('hrd@cablelink.com.ph');
                //$this->email->to('jmvillamartin@cablelink.com.ph');
		//$this->email->cc('clpampilo@cablelink.com.ph');
		$position=$this->Careers->get_career_using_id($ContactData['position']);
		$this->email->subject($ContactData['name'].'('.$position['job_title'].')');
		//$this->email->attach('../cablelinkwebsite/uploads/'.$ContactData['filename']);
		$this->email->message($sendData);
		$send=$this->email->send();
		if($send){
			return TRUE;
		}
	}
		
}
