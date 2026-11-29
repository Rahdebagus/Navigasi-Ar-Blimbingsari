<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Loader $load
 */
class Welcome extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->library('session');
		$this->load->helper('language');
		
		// Initialize language from session
		if (!$this->session->userdata('language')) {
			$this->session->set_userdata('language', 'indonesian');
		}
	}

	/**
	 * Index Page for this controller.
	 */
	public function index() {
		$data['language'] = $this->session->userdata('language');
		$this->load->view('welcome_message', $data);
	}
}
