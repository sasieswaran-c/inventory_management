<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('user_modal');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->helper('url');
        $this->load->database();
    }

    public function index()
    {
        // If already logged in, redirect to dashboard
        if ($this->session->userdata('user_logged_in')) {
            redirect('dashboard');
        }

        $this->load->view('login_view');
    }

    public function login()
    {
        $this->form_validation->set_rules('user_name', 'User Name', 'required');
        $this->form_validation->set_rules('user_password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('login_error', validation_errors());
            redirect('login');
        } else {
            $user_name = $this->input->post('user_name');
            $user_password = $this->input->post('user_password');

            $user = $this->user_modal->get_user_by_username($user_name);

            if ($user && password_verify($user_password, $user->user_Passcoard)) {
                $this->session->set_userdata('user_logged_in', TRUE);
                $this->session->set_userdata('user_name', $user->user_name);
                $this->session->set_userdata('site_code', $user->site_code);
                $this->session->set_userdata('site_code_roll', $user->site_code_roll);
                $this->session->set_flashdata('success_msg', 'Login successful.');
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('login_error', 'Invalid user name or password.');
                redirect('login');
            }
        }
    }
}