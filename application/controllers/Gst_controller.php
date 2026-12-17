<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Gst_controller extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        // Set the application timezone to Asia/Kolkata so every date() call
        // below (gst_created, etc.) records correct IST local time.
        date_default_timezone_set('Asia/Kolkata');

        $this->load->model('Gst_modal');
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
            $this->load->model('Site_code_modal');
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
        $data['gsts'] = $this->Gst_modal->get_all_gsts();
        $data['title'] = 'GST Management';
        $data['user_role'] = $this->session->userdata('site_code_roll');

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('gst_view', $data);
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

        // GST must contain ONLY digits (0-9). maxlength 5 to match gst varchar(5).
        $this->form_validation->set_rules('gst', 'GST Number', 'required|max_length[5]|numeric');
        $this->form_validation->set_rules('gst_available', 'GST Availability', 'required');

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $gst = $this->input->post('gst');
            $gst_available = $this->input->post('gst_available');
            // Format: dd-mm-YYYY hh:mm:ss (IST).
            $current_date = date('d-m-Y h:i:s');

            // Duplicate check (numbers only, against all non-deleted records).
            if ($this->Gst_modal->get_gst_by_code($gst)) {
                $response = array('status' => 'error', 'message' => 'GST number already exists.');
            } else {
                $data = array(
                    'gst' => $gst,
                    'gst_available' => $gst_available,
                    'gst_created' => "Inserted $current_date",
                    'gst_deleted' => 'Not_Deleted'
                );
                $result = $this->Gst_modal->add_gst($data);
                $response = $result
                    ? array('status' => 'success', 'message' => 'GST added successfully.')
                    : array('status' => 'error', 'message' => 'Failed to add GST.');
            }
        }

        if ($this->input->is_ajax_request()) {
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
        } else {
            $this->session->set_flashdata(
                $response['status'] === 'success' ? 'success_msg' : 'error_msg',
                $response['message']
            );
            redirect('gst');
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
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid GST ID.')));
        }

        $this->form_validation->set_rules('gst', 'GST Number', 'required|max_length[5]|numeric');
        $this->form_validation->set_rules('gst_available', 'GST Availability', 'required');

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $gst = $this->input->post('gst');
            $gst_available = $this->input->post('gst_available');
            // On update, gst_created records the update timestamp (per spec).
            $current_date = date('d-m-Y h:i:s');

            $existing = $this->Gst_modal->get_gst_by_code($gst);
            if ($existing && (int) $existing->gst_id !== (int) $id) {
                $response = array('status' => 'error', 'message' => 'GST number already exists.');
            } else {
                $data = array(
                    'gst' => $gst,
                    'gst_available' => $gst_available,
                    'gst_created' => "Updated $current_date"
                );
                $result = $this->Gst_modal->update_gst($id, $data);
                $response = $result
                    ? array('status' => 'success', 'message' => 'GST updated successfully.')
                    : array('status' => 'error', 'message' => 'Failed to update GST.');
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
                    'message' => 'Invalid GST ID.'
                )));
        }

        $existing = $this->Gst_modal->get_gst_by_id($id);
        if (!$existing) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'status' => 'error',
                    'message' => 'GST not found or already deleted.'
                )));
        }

        $data = array('gst_deleted' => 'Deleted');
        $result = $this->Gst_modal->update_gst($id, $data);

        $verify = $this->Gst_modal->get_gst_by_id_any($id);
        $done = ($result && $verify && $verify->gst_deleted === 'Deleted');

        $response = $done
            ? array('status' => 'success', 'message' => 'GST deleted successfully.')
            : array('status' => 'error', 'message' => 'Failed to delete GST.');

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
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid GST ID.')));
        }

        $gst = $this->Gst_modal->get_gst_by_id($id);
        $response = $gst
            ? array('status' => 'success', 'data' => $gst)
            : array('status' => 'error', 'message' => 'GST not found.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }
}