<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Loader $load
 * @property CI_Input $input
 */
class Language extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
    }

    /**
     * Switch language and redirect to referrer
     * Usage: language/switch/indonesian or language/switch/english
     */
    public function switch($lang = 'indonesian') {
        // Validate language
        $allowed_langs = ['indonesian', 'english'];
        $lang = in_array($lang, $allowed_langs) ? $lang : 'indonesian';

        // Set session
        $this->session->set_userdata('language', $lang);

        // Redirect back to previous page
        redirect($_SERVER['HTTP_REFERER'] ?? base_url());
    }

    /**
     * Alias for switch() — used by views that reference language/set/{lang}
     */
    public function set($lang = 'indonesian') {
        $this->switch($lang);
    }

    /**
     * Get current language
     */
    public function get_current() {
        $current = $this->session->userdata('language') ?? 'indonesian';
        echo json_encode(['language' => $current]);
    }
}
