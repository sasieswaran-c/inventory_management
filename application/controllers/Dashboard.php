<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('user_modal');
        $this->load->model('site_code_modal');
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->database();

        // Protect page: redirect to login if not logged in
        if (!$this->session->userdata('user_logged_in')) {
            $this->session->set_flashdata('login_error', 'Please log in to access this page.');
            redirect('login');
        }
    }

    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['site_code_count'] = $this->site_code_modal->get_site_code_count();
        $data['user_count'] = $this->user_modal->get_user_count();
        $data['user_role'] = $this->session->userdata('site_code_roll');
        $data['current_user_name'] = $this->session->userdata('user_name');
        $data['current_user_site_code'] = $this->session->userdata('site_code');

        // Super Admin can see all users; Admin sees only their own details
        if ($data['user_role'] === 'Superadmin') {
            $data['all_users'] = $this->user_modal->get_all_users();
            $this->load->view('layout/header', $data);
            $this->load->view('layout/sidebar', $data);
            $this->load->view('super_admin_dashboard', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data['current_user'] = $this->user_modal->get_user_by_username($data['current_user_name']);
            $this->load->view('layout/header', $data);
            $this->load->view('layout/sidebar', $data);
            $this->load->view('admin_dashboard', $data);
            $this->load->view('layout/footer', $data);
        }
    }
}