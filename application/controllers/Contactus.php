<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Contactus extends CI_Controller{
	private $data;
	
	function __construct()
	{
		parent::__construct();
		$this->load->Model('Contactus_model','Contactus');
		$this->load->helper('url');
		$this->load->helper('string');
		$this->load->helper('captcha');
		$this->data = array(
			'css'=>array('contactus'),
			'content'=>'view_contactus',
			'javascript'=>'js/js_contactus'
		);
	}
	
	function index()
	{
		//load components to the template
		$data=$this->data;
		//call function to create captcha
		$captcha=$this->create_captcha();
		//generates an image html and pass it to the view
		$data['captcha']=$captcha['image'];
		$this->load->view('includes/template',$data);
	}
	
	function create_captcha()
	{
		// setting up captcha config
      	$rand = random_string('alnum', 6);
		$vals = array(
			'word'       => strtoupper($rand),
			'img_path'   => './assets/captcha/',
			'img_url'    => base_url().'assets/captcha/',
			'font_path'  => './assets/fonts/Avant Garde Demi BT.ttf',
			'img_width'  => '160',
			'img_height' => 35,
			'expiration' => 7200,
			'font_size'     => 18,
    	);

		$capt = create_captcha($vals);  // Generates Capthca
		$insertCapt = array(
        	'captcha_time'  => $capt['time'],
        	'ip_address'    => $this->input->ip_address(),
       	 	'word'          => $capt['word'],
		);
		$this->session->set_userdata('captcha_word', $capt['word']);
		
		return $capt;
	}
	
	function success()
	{
		$data=$this->data;
		$data['css']=array('contactus_success');
		$data['content']='includes/contactus/success';
		$data['javascript']='js/js_contactus';
		$this->load->view('includes/template',$data);
	}
	
	function leave_message()
	{
		$this->output->set_content_type('application/json');
		if(!$this->input->post()){
			$this->output->set_status_header(405);
			echo json_encode(array('ok' => FALSE, 'message' => 'This form only accepts submissions.'));
			return;
		}

		if($this->input->post()){
			$this->load->library('form_validation');
			$inputs=array(
				array(
					'field'		=>'name',
					'label'		=>'Name',
					'rules'		=>'trim|required|sanitize|min_length[5]'
				),
				array(
					'field'		=>'address',
					'label'		=>'Address',
					'rules'		=>'trim|required|sanitize|min_length[5]'
				),
				array(
					'field'		=>'account_no',
					'label'		=>'Account No',
					'rules'		=>'trim|required|sanitize|exact_length[9]|numeric'
				),
				array(
					'field'		=>'email',
					'label'		=>'Email Address',
					'rules'		=>'trim|required|sanitize|valid_email'
				),
				array(
					'field'		=>'subject',
					'label'		=>'Subject',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'contact_no',
					'label'		=>'Contact No',
					'rules'		=>'trim|sanitize|required'
				),
				array(
					'field'		=>'message',
					'label'		=>'Mesage',
					'rules'		=>'trim|sanitize|required|min_length[10]|max_length[600]'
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
			if($this->form_validation->run()==FALSE){
				$form_error=array();
				foreach($inputs as $input){
					$form_error[$input['field']]=form_error($input['field']);
				}
				echo json_encode($form_error);
				return;
			}else{
				$message=array(
					'name'			=>$this->input->post('name', TRUE),
					'address'		=>$this->input->post('address', TRUE),
					'account_no'		=>$this->input->post('account_no', TRUE),
					'email'			=>$this->input->post('email', TRUE),
					'subject'		=>$this->input->post('subject', TRUE),
					'contact_no'		=>$this->input->post('contact_no', TRUE),
					'message'		=>$this->input->post('message', TRUE)
				);
				$leavemsg = $this->Contactus->insert_message($message);
				$emailmsg = $leavemsg ? $this->send_email($message) : FALSE;
				if($leavemsg){
					$form_redirect=array(
						'refresh_form'=>'contactus-form',
						'email_sent'=>(bool)$emailmsg,
						'message'=>$emailmsg
							? 'Your message has been sent to Cablelink.'
							: 'Your message was received. Email delivery is temporarily unavailable, but our team can access your saved message.'
					);
					echo json_encode($form_redirect);
				}else{
					$this->output->set_status_header(500);
					echo json_encode(array(
						'ok' => FALSE,
						'message' => 'We could not save your message right now. Please try again later or contact Customer Service directly.'
					));
					return;
				}
			}
		}
	}
	
	function verify_captcha($str)
	{
		$word = $this->session->userdata('captcha_word');
		if(strcmp(strtoupper($str),strtoupper($word)) == 0){
		  return true;
		}
		else{
		  $this->form_validation->set_message('verify_captcha', 'Please enter correct code');
		  return false;
		}
	}
	
	function send_email($ContactData)
	{
		$this->load->library('email');
		$is_local = $this->is_local_request();

		if ($is_local) {
			$local_mail = $this->get_local_gmail_config();
			if ($local_mail === FALSE) return FALSE;
			$config = array(
				'protocol' => 'smtp', 'smtp_host' => 'smtp.gmail.com', 'smtp_port' => 587,
				'smtp_crypto' => 'tls', 'smtp_user' => $local_mail['smtp_user'],
				'smtp_pass' => $local_mail['smtp_pass'], 'smtp_timeout' => 15,
				'mailtype' => 'html', 'charset' => 'utf-8', 'priority' => 1,
				'wordwrap' => TRUE, 'newline' => "\r\n", 'crlf' => "\r\n"
			);
			$recipient = $local_mail['recipient'];
			$from_address = $local_mail['smtp_user'];
			$from_name = 'Cablelink Website Test';
		} else {
			$config = array(
				'protocol' => 'smtp', 'smtp_host' => '103.5.63.75', 'smtp_port' => 25,
				'smtp_timeout' => 10, 'mailtype' => 'html', 'charset' => 'utf-8',
				'priority' => 1, 'wordwrap' => TRUE, 'newline' => "\r\n", 'crlf' => "\r\n"
			);
			$recipient = 'customerservice@cablelink.com.ph';
			$from_address = 'webmaster@cablelink.com.ph';
			$from_name = 'cablelink.com.ph';
		}

		$sendData = '<ul style="list-style:none">';
		foreach ($ContactData as $key => $input) {
			$sendData .= '<li><strong><span style="min-width:100px">'
				. html_escape(ucfirst(str_replace('_', ' ', $key)))
				. '</span></strong> : ' . nl2br(html_escape($input)) . '</li>';
		}
		$sendData .= '</ul>';

		$this->email->initialize($config);
		$this->email->clear(TRUE);
		$this->email->from($from_address, $from_name);
		$this->email->to($recipient);
		if (!$is_local && stripos((string)$ContactData['subject'], '[TEST]') === 0) {
			$this->email->bcc('lemuelmark649@gmail.com');
		}
		$this->email->reply_to($ContactData['email'], $ContactData['name']);
		$this->email->subject(($is_local ? '[TEST] ' : '') . $ContactData['name'] . '(' . $ContactData['subject'] . ')');
		$this->email->message($sendData);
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
		$recipient = trim((string)(isset($settings['recipient']) ? $settings['recipient'] : 'lemuelmark649@gmail.com'));
		if ($user === '' || $pass === '' || !filter_var($user, FILTER_VALIDATE_EMAIL) || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) return FALSE;
		return array('smtp_user' => $user, 'smtp_pass' => $pass, 'recipient' => $recipient);
	}

	private function is_local_request()
	{
		$host = strtolower(trim((string)$this->input->server('HTTP_HOST', TRUE)));
		$host = preg_replace('/:\\d+$/', '', $host);
		return $host === 'localhost' || $host === '127.0.0.1' || $host === '::1'
			|| preg_match('/^192\\.168\\./', $host) || preg_match('/^10\\./', $host)
			|| preg_match('/^172\\.(1[6-9]|2[0-9]|3[01])\\./', $host);
	}
}
