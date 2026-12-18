<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Unit_controller extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        date_default_timezone_set('Asia/Kolkata');

        $this->load->model('Unit_modal');
        $this->load->model('Site_code_modal');
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->database();

        if (!$this->session->userdata('user_logged_in')) {
            $this->session->set_flashdata('login_error', 'Please log in to access this page.');
            redirect('login');
        }

        if (!$this->session->userdata('site_code_roll') && $this->session->userdata('site_code')) {
            $sc = $this->Site_code_modal->get_site_code_by_code($this->session->userdata('site_code'));
            if ($sc) {
                $this->session->set_userdata('site_code_roll', $sc->site_code_roll);
            }
        }

        /* =========================================================
           ROLE-BASED ACCESS CONTROL — Superadmin ONLY.
           ========================================================= */
        if ($this->session->userdata('site_code_roll') !== 'Superadmin') {
            if ($this->input->is_ajax_request()) {
                $this->output->set_content_type('application/json')
                    ->set_output(json_encode(array(
                        'status' => 'error',
                        'message' => 'Access denied. Unit Management is restricted to Superadmin.'
                    )));
                exit;
            }
            $this->session->set_flashdata('error_msg', 'Access denied. Unit Management is restricted to Superadmin.');
            redirect('dashboard');
        }
    }

    private function current_role()
    {
        $role = $this->session->userdata('site_code_roll');
        return ($role === 'Superadmin') ? 'Superadmin' : 'Admin';
    }

    /* =========================================================
       INDEX
       ========================================================= */
    public function index()
    {
        $data['units']     = $this->Unit_modal->get_all_units();
        $data['title']     = 'Unit Management';
        $data['user_role'] = $this->current_role();

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('unit_view', $data);
        $this->load->view('layout/footer', $data);
    }

    /* =========================================================
       ADD — supports single and multiple (batch) insert.
       Unit Name is auto-converted to UPPERCASE server-side.
       ========================================================= */
    public function add()
    {
        $this->form_validation->set_rules(
            'unit_name[]',
            'Unit Name',
            'required|max_length[50]'
        );
        $this->form_validation->set_rules(
            'unit_availability[]',
            'Unit Availability',
            'required|in_list[Available,Not Available]'
        );

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $names  = $this->input->post('unit_name');
            $avails = $this->input->post('unit_availability');

            if (!is_array($names)) {
                $names  = array($names);
            }
            if (!is_array($avails)) {
                $avails = array($avails);
            }

            $current_date = date('d-m-Y h:i:s');

            $clean      = array();
            $errors     = array();
            $seen_names = array();

            $count = max(count($names), count($avails));
            for ($i = 0; $i < $count; $i++) {
                $n = isset($names[$i])  ? trim($names[$i])  : '';
                $a = isset($avails[$i]) ? trim($avails[$i]) : '';

                if ($n === '' && $a === '') {
                    continue;
                }

                // AUTO-UPPERCASE (server-side enforcement)
                $n = strtoupper($n);

                if ($n === '') {
                    $errors[] = 'Row ' . ($i + 1) . ': Unit Name is required.';
                    continue;
                }
                if (strlen($n) > 50) {
                    $errors[] = 'Row ' . ($i + 1) . ': Unit Name exceeds 50 characters.';
                    continue;
                }
                if ($a === '') {
                    $errors[] = 'Row ' . ($i + 1) . ': Unit Availability is required.';
                    continue;
                }
                if (!in_array($a, array('Available', 'Not Available'), true)) {
                    $errors[] = 'Row ' . ($i + 1) . ': Unit Availability must be Available or Not Available.';
                    continue;
                }
                if (isset($seen_names[strtolower($n)])) {
                    $errors[] = 'Row ' . ($i + 1) . ': Duplicate name "' . $n . '" in the submitted form.';
                    continue;
                }
                $seen_names[strtolower($n)] = true;

                $clean[] = array(
                    'unit_name'           => $n,
                    'unit_availabltity'   => $a,
                    'unit_created'        => "Inserted $current_date",
                    'unit_deleted'        => 'Not_Deleted'
                );
            }

            if (!empty($errors)) {
                $response = array('status' => 'error', 'message' => implode('<br>', $errors));
            } elseif (empty($clean)) {
                $response = array('status' => 'error', 'message' => 'Please provide at least one unit to insert.');
            } else {
                $names_to_check = array();
                foreach ($clean as $row) {
                    $names_to_check[] = $row['unit_name'];
                }
                $existing = $this->Unit_modal->find_existing_names($names_to_check);

                if (!empty($existing)) {
                    $response = array(
                        'status' => 'error',
                        'message' => 'Unit Name already exists: ' . htmlspecialchars(implode(', ', $existing))
                    );
                } else {
                    if (count($clean) === 1) {
                        $result = $this->Unit_modal->add_unit($clean[0]);
                    } else {
                        $result = $this->Unit_modal->add_units_batch($clean);
                    }

                    $response = $result
                        ? array('status' => 'success', 'message' => count($clean) . ' unit(s) added successfully.')
                        : array('status' => 'error', 'message' => 'Failed to add unit.');
                }
            }
        }

        if ($this->input->is_ajax_request()) {
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
        } else {
            $this->session->set_flashdata(
                $response['status'] === 'success' ? 'success_msg' : 'error_msg',
                $response['message']
            );
            redirect('unit');
        }
    }

    /* =========================================================
       EDIT — single unit update.
       Unit Name is auto-converted to UPPERCASE server-side.
       ========================================================= */
    public function edit($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid unit ID.')));
        }

        $this->form_validation->set_rules('unit_name', 'Unit Name', 'required|max_length[50]');
        $this->form_validation->set_rules(
            'unit_availability',
            'Unit Availability',
            'required|in_list[Available,Not Available]'
        );

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            // AUTO-UPPERCASE (server-side enforcement)
            $unit_name         = strtoupper(trim($this->input->post('unit_name')));
            $unit_availability = trim($this->input->post('unit_availability'));
            $current_date      = date('d-m-Y h:i:s');

            $current = $this->Unit_modal->get_unit_by_id_any($id);
            if (!$current) {
                $response = array('status' => 'error', 'message' => 'Unit not found.');
            } else {
                $dup = $this->Unit_modal->find_duplicate_name($unit_name, $id);
                if ($dup) {
                    $response = array('status' => 'error', 'message' => 'Unit Name already exists.');
                } else {
                    $data = array(
                        'unit_name'         => $unit_name,
                        'unit_availabltity' => $unit_availability,
                        'unit_created'      => "Updated $current_date"
                    );
                    $result = $this->Unit_modal->update_unit($id, $data);
                    $response = $result
                        ? array('status' => 'success', 'message' => 'Unit updated successfully.')
                        : array('status' => 'error', 'message' => 'Failed to update unit.');
                }
            }
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    /* =========================================================
       DELETE — soft delete
       ========================================================= */
    public function delete($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid unit ID.')));
        }

        $existing = $this->Unit_modal->get_unit_by_id($id);
        if (!$existing) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Unit not found or already deleted.')));
        }

        $data = array('unit_deleted' => 'Deleted');
        $result = $this->Unit_modal->update_unit($id, $data);

        $verify = $this->Unit_modal->get_unit_by_id_any($id);
        $done = ($result && $verify && $verify->unit_deleted === 'Deleted');

        $response = $done
            ? array('status' => 'success', 'message' => 'Unit deleted successfully.')
            : array('status' => 'error', 'message' => 'Failed to delete unit.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    /* =========================================================
       VIEW — single unit (JSON)
       ========================================================= */
    public function view($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid unit ID.')));
        }

        $unit = $this->Unit_modal->get_unit_by_id($id);
        $response = $unit
            ? array('status' => 'success', 'data' => $unit)
            : array('status' => 'error', 'message' => 'Unit not found.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }
}
