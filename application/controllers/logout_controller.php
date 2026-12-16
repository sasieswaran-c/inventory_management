<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Logout_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}