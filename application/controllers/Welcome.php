<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('site_code_modal');
        $this->load->model('user_modal');
        $this->load->database();
    }

    public function index() {
        $data['title'] = 'Dashboard';
        $data['site_code_count'] = $this->site_code_modal->get_all_site_codes() ? count($this->site_code_modal->get_all_site_codes()) : 0;
        $data['user_count'] = $this->user_modal->get_all_users() ? count($this->user_modal->get_all_users()) : 0;
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('dashboard', $data);
        $this->load->view('layout/footer', $data);
    }
}