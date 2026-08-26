<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Newhome extends CI_Controller {
    public function index()
    {
        $data = array('title' => 'Test Homepage');
        $this->load->view('newhome', $data);
    }
}
