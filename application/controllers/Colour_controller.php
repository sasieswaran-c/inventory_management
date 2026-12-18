<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Colour_controller extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        date_default_timezone_set('Asia/Kolkata');

        $this->load->model('Colour_modal');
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
                        'message' => 'Access denied. Colour Management is restricted to Superadmin.'
                    )));
                exit;
            }
            $this->session->set_flashdata('error_msg', 'Access denied. Colour Management is restricted to Superadmin.');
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
        $data['colours']   = $this->Colour_modal->get_all_colours();
        $data['title']     = 'Colour Management';
        $data['user_role'] = $this->current_role();

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('colour_view', $data);
        $this->load->view('layout/footer', $data);
    }

    /* =========================================================
       ADD — supports single and multiple (batch) insert.
       Colour Name is auto-converted to UPPERCASE server-side.
       ========================================================= */
    public function add()
    {
        $this->form_validation->set_rules(
            'colour_name[]',
            'Colour Name',
            'required|max_length[50]'
        );
        $this->form_validation->set_rules(
            'colour_availability[]',
            'Colour Availability',
            'required|in_list[Available,Not Available]'
        );

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $names  = $this->input->post('colour_name');
            $avails = $this->input->post('colour_availability');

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
                    $errors[] = 'Row ' . ($i + 1) . ': Colour Name is required.';
                    continue;
                }
                if (strlen($n) > 50) {
                    $errors[] = 'Row ' . ($i + 1) . ': Colour Name exceeds 50 characters.';
                    continue;
                }
                if ($a === '') {
                    $errors[] = 'Row ' . ($i + 1) . ': Colour Availability is required.';
                    continue;
                }
                if (!in_array($a, array('Available', 'Not Available'), true)) {
                    $errors[] = 'Row ' . ($i + 1) . ': Colour Availability must be Available or Not Available.';
                    continue;
                }
                if (isset($seen_names[strtolower($n)])) {
                    $errors[] = 'Row ' . ($i + 1) . ': Duplicate name "' . $n . '" in the submitted form.';
                    continue;
                }
                $seen_names[strtolower($n)] = true;

                $clean[] = array(
                    'colour_name'           => $n,
                    'colour_availabltity'   => $a,
                    'colour_created'        => "Inserted $current_date",
                    'colour_deleted'        => 'Not_Deleted'
                );
            }

            if (!empty($errors)) {
                $response = array('status' => 'error', 'message' => implode('<br>', $errors));
            } elseif (empty($clean)) {
                $response = array('status' => 'error', 'message' => 'Please provide at least one colour to insert.');
            } else {
                $names_to_check = array();
                foreach ($clean as $row) {
                    $names_to_check[] = $row['colour_name'];
                }
                $existing = $this->Colour_modal->find_existing_names($names_to_check);

                if (!empty($existing)) {
                    $response = array(
                        'status' => 'error',
                        'message' => 'Colour Name already exists: ' . htmlspecialchars(implode(', ', $existing))
                    );
                } else {
                    if (count($clean) === 1) {
                        $result = $this->Colour_modal->add_colour($clean[0]);
                    } else {
                        $result = $this->Colour_modal->add_colours_batch($clean);
                    }

                    $response = $result
                        ? array('status' => 'success', 'message' => count($clean) . ' colour(s) added successfully.')
                        : array('status' => 'error', 'message' => 'Failed to add colour.');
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
            redirect('colour');
        }
    }

    /* =========================================================
       EDIT — single colour update.
       Colour Name is auto-converted to UPPERCASE server-side.
       ========================================================= */
    public function edit($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid colour ID.')));
        }

        $this->form_validation->set_rules('colour_name', 'Colour Name', 'required|max_length[50]');
        $this->form_validation->set_rules(
            'colour_availability',
            'Colour Availability',
            'required|in_list[Available,Not Available]'
        );

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            // AUTO-UPPERCASE (server-side enforcement)
            $colour_name       = strtoupper(trim($this->input->post('colour_name')));
            $colour_availability = trim($this->input->post('colour_availability'));
            $current_date      = date('d-m-Y h:i:s');

            $current = $this->Colour_modal->get_colour_by_id_any($id);
            if (!$current) {
                $response = array('status' => 'error', 'message' => 'Colour not found.');
            } else {
                $dup = $this->Colour_modal->find_duplicate_name($colour_name, $id);
                if ($dup) {
                    $response = array('status' => 'error', 'message' => 'Colour Name already exists.');
                } else {
                    $data = array(
                        'colour_name'         => $colour_name,
                        'colour_availabltity' => $colour_availability,
                        'colour_created'      => "Updated $current_date"
                    );
                    $result = $this->Colour_modal->update_colour($id, $data);
                    $response = $result
                        ? array('status' => 'success', 'message' => 'Colour updated successfully.')
                        : array('status' => 'error', 'message' => 'Failed to update colour.');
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
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid colour ID.')));
        }

        $existing = $this->Colour_modal->get_colour_by_id($id);
        if (!$existing) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Colour not found or already deleted.')));
        }

        $data = array('colour_deleted' => 'Deleted');
        $result = $this->Colour_modal->update_colour($id, $data);

        $verify = $this->Colour_modal->get_colour_by_id_any($id);
        $done = ($result && $verify && $verify->colour_deleted === 'Deleted');

        $response = $done
            ? array('status' => 'success', 'message' => 'Colour deleted successfully.')
            : array('status' => 'error', 'message' => 'Failed to delete colour.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    /* =========================================================
       VIEW — single colour (JSON)
       ========================================================= */
    public function view($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid colour ID.')));
        }

        $colour = $this->Colour_modal->get_colour_by_id($id);
        $response = $colour
            ? array('status' => 'success', 'data' => $colour)
            : array('status' => 'error', 'message' => 'Colour not found.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }
}
