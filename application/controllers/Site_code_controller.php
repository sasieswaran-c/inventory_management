<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Site_code_controller extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        // Set the application timezone to Asia/Kolkata so every date() call
        // below (sitecode_created, etc.) records correct IST local time.
        date_default_timezone_set('Asia/Kolkata');

        $this->load->model('Site_code_modal');
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->database();

        // Protect pages: redirect to login if not logged in
        if (!$this->session->userdata('user_logged_in')) {
            $this->session->set_flashdata('login_error', 'Please log in to access this page.');
            redirect('login');
        }

        // Make sure site_code_roll is always present in the session.
        if (!$this->session->userdata('site_code_roll') && $this->session->userdata('site_code')) {
            $sc = $this->Site_code_modal->get_site_code_by_code($this->session->userdata('site_code'));
            if ($sc) {
                $this->session->set_userdata('site_code_roll', $sc->site_code_roll);
            }
        }

        // This whole module is Superadmin-only.
        if ($this->session->userdata('site_code_roll') !== 'Superadmin') {
            $this->session->set_flashdata('error_msg', 'Access denied. Superadmin privileges required.');
            redirect('dashboard');
        }
    }

    public function index()
    {
        $data['site_codes'] = $this->Site_code_modal->get_all_site_codes();
        $data['title'] = 'Site Code Management';
        $data['user_role'] = $this->session->userdata('site_code_roll');
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('site_code_view', $data);
        $this->load->view('layout/footer', $data);
    }

    public function add()
    {
        // Superadmin-only guard for the action as well
        if ($this->session->userdata('site_code_roll') !== 'Superadmin') {
            $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Access denied.')));
            return;
        }

        $this->form_validation->set_rules('site_code', 'Site Code', 'required|max_length[25]');
        $this->form_validation->set_rules('site_code_roll', 'Site Code Role', 'required');

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $site_code = $this->input->post('site_code');
            $site_code_roll = $this->input->post('site_code_roll');
            $site_code_available = $this->input->post('site_code_available') ?: 'Available';
            // Now uses Asia/Kolkata (IST) time, set in the constructor.
            $current_date = date('d-m-Y h:i:s');

            if ($this->Site_code_modal->get_site_code_by_code($site_code)) {
                $response = array('status' => 'error', 'message' => 'This site code already exists.');
            } elseif ($site_code_roll == 'Superadmin' && $this->Site_code_modal->get_superadmin_count() > 0) {
                $response = array('status' => 'error', 'message' => 'Superadmin already exists. Only one Superadmin is allowed.');
            } else {
                $data = array(
                    'site_code' => $site_code,
                    'site_code_roll' => $site_code_roll,
                    'site_code_available' => $site_code_available,
                    'sitecode_created' => "Inserted $current_date",
                    'site_code_deleted' => 'Not_Deleted'
                );
                $result = $this->Site_code_modal->add_site_code($data);
                $response = $result
                    ? array('status' => 'success', 'message' => 'Site code added successfully.')
                    : array('status' => 'error', 'message' => 'Failed to add site code.');
            }
        }

        if ($this->input->is_ajax_request()) {
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
        } else {
            if ($response['status'] === 'success') {
                $this->session->set_flashdata('success_msg', $response['message']);
            } else {
                $this->session->set_flashdata('error_msg', $response['message']);
            }
            redirect('site_code');
        }
    }

    public function edit($id = null)
    {
        if ($this->session->userdata('site_code_roll') !== 'Superadmin') {
            $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Access denied.')));
            return;
        }

        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid site code ID.')));
        }

        $this->form_validation->set_rules('site_code', 'Site Code', 'required|max_length[25]');
        $this->form_validation->set_rules('site_code_roll', 'Site Code Role', 'required');

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $site_code = $this->input->post('site_code');
            $site_code_roll = $this->input->post('site_code_roll');
            $site_code_available = $this->input->post('site_code_available') ?: 'Available';
            $current_date = date('d-m-Y h:i:s');

            $existing = $this->Site_code_modal->get_site_code_by_code($site_code);
            if ($existing && (int) $existing->site_code_id !== (int) $id) {
                $response = array('status' => 'error', 'message' => 'This site code already exists.');
            } elseif ($site_code_roll == 'Superadmin' && $this->Site_code_modal->get_superadmin_count_excluding($id) > 0) {
                $response = array('status' => 'error', 'message' => 'Superadmin already exists. Only one Superadmin is allowed.');
            } else {
                $data = array(
                    'site_code' => $site_code,
                    'site_code_roll' => $site_code_roll,
                    'site_code_available' => $site_code_available,
                    'sitecode_created' => "Updated $current_date",
                );
                $result = $this->Site_code_modal->update_site_code($id, $data);
                $response = $result
                    ? array('status' => 'success', 'message' => 'Site code updated successfully.')
                    : array('status' => 'error', 'message' => 'Failed to update site code.');
            }
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    public function delete($id = null)
    {
        if ($this->session->userdata('site_code_roll') !== 'Superadmin') {
            $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Access denied.')));
            return;
        }

        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'status' => 'error',
                    'message' => 'Invalid site code ID.'
                )));
        }

        $existing = $this->Site_code_modal->get_site_code_by_id($id);
        if (!$existing) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'status' => 'error',
                    'message' => 'Site code not found or already deleted.'
                )));
        }

        $data = array('site_code_deleted' => 'Deleted');
        $result = $this->Site_code_modal->update_site_code($id, $data);

        $verify = $this->Site_code_modal->get_site_code_by_id_any($id);
        $done = ($result && $verify && $verify->site_code_deleted === 'Deleted');

        $response = $done
            ? array('status' => 'success', 'message' => 'Site code deleted successfully.')
            : array('status' => 'error', 'message' => 'Failed to delete site code.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    public function view($id = null)
    {
        if ($this->session->userdata('site_code_roll') !== 'Superadmin') {
            $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Access denied.')));
            return;
        }

        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid site code ID.')));
        }

        $site_code = $this->Site_code_modal->get_site_code_by_id($id);
        $response = $site_code
            ? array('status' => 'success', 'data' => $site_code)
            : array('status' => 'error', 'message' => 'Site code not found.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    public function check_superadmin_exists()
    {
        $count = $this->Site_code_modal->get_superadmin_count();
        $this->output->set_content_type('application/json')
            ->set_output(json_encode(array('exists' => ($count > 0))));
    }
}