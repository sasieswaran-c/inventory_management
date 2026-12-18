<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Category_controller extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        date_default_timezone_set('Asia/Kolkata');

        $this->load->model('Category_modal');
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

        $role = $this->session->userdata('site_code_roll');
        if ($role !== 'Superadmin' && $role !== 'Admin') {
            if ($this->input->is_ajax_request()) {
                $this->output->set_content_type('application/json')
                    ->set_output(json_encode(array(
                        'status' => 'error',
                        'message' => 'Access denied. Category Management is restricted to Superadmin and Admin.'
                    )));
                exit;
            }
            $this->session->set_flashdata('error_msg', 'Access denied. Category Management is restricted to Superadmin and Admin.');
            redirect('dashboard');
        }
    }

    private function current_role()
    {
        $role = $this->session->userdata('site_code_roll');
        return ($role === 'Superadmin') ? 'Superadmin' : 'Admin';
    }

    /**
     * Resolve the site_code to store for a submission.
     * - Superadmin: must pick from dropdown (validated against assignable list).
     * - Admin: forced to their own session site_code.
     */
    private function resolve_site_code_for_write($role)
    {
        if ($role === 'Superadmin') {
            $posted = trim((string) $this->input->post('site_code'));
            if ($posted === '') {
                return null;
            }
            $allowed = $this->Site_code_modal->get_assignable_site_codes();
            foreach ($allowed as $sc) {
                $val = is_array($sc) ? ($sc['site_code'] ?? '') : ($sc->site_code ?? '');
                if ($val === $posted) {
                    return $posted;
                }
            }
            return null;
        }
        return $this->session->userdata('site_code');
    }

    /* =========================================================
       INDEX
       ========================================================= */
    public function index()
    {
        $user_role = $this->session->userdata('site_code_roll');
        $user_site_code = $this->session->userdata('site_code');

        if ($user_role === 'Superadmin') {
            $data['categories'] = $this->Category_modal->get_all_categories();
        } else {
            $data['categories'] = $this->Category_modal->get_categories_by_site_code($user_site_code);
        }

        $data['title'] = 'Category Management';
        $data['user_role'] = $this->current_role();
        $data['user_site_code'] = $user_site_code;
        $data['site_codes_for_dropdown'] = $this->Site_code_modal->get_assignable_site_codes();

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('category_view', $data);
        $this->load->view('layout/footer', $data);
    }

    /* =========================================================
       ADD — single + batch insert
       ========================================================= */
    public function add()
    {
        $this->form_validation->set_rules('category_name[]', 'Category Name', 'required|max_length[50]');
        $this->form_validation->set_rules(
            'category_availability[]',
            'Category Availability',
            'required|in_list[Available,Not Available]'
        );

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $names = $this->input->post('category_name');
            $avails = $this->input->post('category_availability');

            if (!is_array($names)) {
                $names = array($names);
            }
            if (!is_array($avails)) {
                $avails = array($avails);
            }

            $current_date = date('d-m-Y h:i:s');
            $role = $this->current_role();
            $site_code = $this->resolve_site_code_for_write($role);

            if (empty($site_code)) {
                $response = array(
                    'status' => 'error',
                    'message' => 'Please select a valid Site Code (Admin site codes only).'
                );
                if ($this->input->is_ajax_request()) {
                    $this->output->set_content_type('application/json')->set_output(json_encode($response));
                    return;
                }
                $this->session->set_flashdata('error_msg', $response['message']);
                redirect('category');
            }

            $clean = array();
            $errors = array();
            $seen_names = array();

            $count = max(count($names), count($avails));
            for ($i = 0; $i < $count; $i++) {
                $n = isset($names[$i]) ? trim($names[$i]) : '';
                $a = isset($avails[$i]) ? trim($avails[$i]) : '';

                if ($n === '' && $a === '') {
                    continue;
                }
                if ($n === '') {
                    $errors[] = 'Row ' . ($i + 1) . ': Category Name is required.';
                    continue;
                }
                if (strlen($n) > 50) {
                    $errors[] = 'Row ' . ($i + 1) . ': Category Name exceeds 50 characters.';
                    continue;
                }
                if ($a === '') {
                    $errors[] = 'Row ' . ($i + 1) . ': Category Availability is required.';
                    continue;
                }
                if (!in_array($a, array('Available', 'Not Available'), true)) {
                    $errors[] = 'Row ' . ($i + 1) . ': Category Availability must be Available or Not Available.';
                    continue;
                }
                if (isset($seen_names[strtolower($n)])) {
                    $errors[] = 'Row ' . ($i + 1) . ': Duplicate name "' . $n . '" in the submitted form.';
                    continue;
                }
                $seen_names[strtolower($n)] = true;

                $clean[] = array(
                    'category_name' => $n,
                    'category_availabltity' => $a,
                    'site_code' => $site_code,
                    'category_created' => "Inserted $current_date",
                    'category_deleted' => 'Not_Deleted'
                );
            }

            if (!empty($errors)) {
                $response = array('status' => 'error', 'message' => implode('<br>', $errors));
            } elseif (empty($clean)) {
                $response = array('status' => 'error', 'message' => 'Please provide at least one category to insert.');
            } else {
                $names_to_check = array();
                foreach ($clean as $row) {
                    $names_to_check[] = $row['category_name'];
                }
                $existing = $this->Category_modal->find_existing_names_for_site($site_code, $names_to_check);

                if (!empty($existing)) {
                    $response = array(
                        'status' => 'error',
                        'message' => 'Category Name already exists for site "' . htmlspecialchars($site_code) . '": '
                            . htmlspecialchars(implode(', ', $existing))
                    );
                } else {
                    if (count($clean) === 1) {
                        $result = $this->Category_modal->add_category($clean[0]);
                    } else {
                        $result = $this->Category_modal->add_categories_batch($clean);
                    }
                    $response = $result
                        ? array('status' => 'success', 'message' => count($clean) . ' category(s) added successfully.')
                        : array('status' => 'error', 'message' => 'Failed to add category.');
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
            redirect('category');
        }
    }

    /* =========================================================
       EDIT
       ========================================================= */
    public function edit($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid category ID.')));
        }

        $this->form_validation->set_rules('category_name', 'Category Name', 'required|max_length[50]');
        $this->form_validation->set_rules(
            'category_availability',
            'Category Availability',
            'required|in_list[Available,Not Available]'
        );

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $category_name = trim($this->input->post('category_name'));
            $category_availability = trim($this->input->post('category_availability'));
            $role = $this->current_role();
            $session_site = $this->session->userdata('site_code');
            $current_date = date('d-m-Y h:i:s');

            $current = $this->Category_modal->get_category_by_id_any($id);
            if (!$current) {
                $response = array('status' => 'error', 'message' => 'Category not found.');
            } elseif ($role !== 'Superadmin' && $current->site_code !== $session_site) {
                $response = array('status' => 'error', 'message' => 'You can only edit categories belonging to your site.');
            } else {
                if ($role === 'Superadmin') {
                    $target_site = $this->resolve_site_code_for_write($role);
                    if (empty($target_site) && !empty($current->site_code)) {
                        $allowed = $this->Site_code_modal->get_assignable_site_codes();
                        foreach ($allowed as $sc) {
                            $val = is_array($sc) ? ($sc['site_code'] ?? '') : ($sc->site_code ?? '');
                            if ($val === $current->site_code) {
                                $target_site = $current->site_code;
                                break;
                            }
                        }
                    }
                    if (empty($target_site)) {
                        $response = array(
                            'status' => 'error',
                            'message' => 'Please select a valid Site Code (Admin site codes only).'
                        );
                        $this->output->set_content_type('application/json')->set_output(json_encode($response));
                        return;
                    }
                } else {
                    $target_site = $current->site_code;
                }

                $dup = $this->Category_modal->find_duplicate_name_for_site($target_site, $category_name, $id);
                if ($dup) {
                    $response = array(
                        'status' => 'error',
                        'message' => 'Category Name already exists for site "' . htmlspecialchars($target_site) . '".'
                    );
                } else {
                    $data = array(
                        'category_name' => $category_name,
                        'category_availabltity' => $category_availability,
                        'site_code' => $target_site,
                        'category_created' => "Updated $current_date"
                    );
                    $result = $this->Category_modal->update_category($id, $data);
                    $response = $result
                        ? array('status' => 'success', 'message' => 'Category updated successfully.')
                        : array('status' => 'error', 'message' => 'Failed to update category.');
                }
            }
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    /* =========================================================
       DELETE
       ========================================================= */
    public function delete($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid category ID.')));
        }

        $existing = $this->Category_modal->get_category_by_id($id);
        if (!$existing) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Category not found or already deleted.')));
        }

        $role = $this->current_role();
        if ($role !== 'Superadmin' && $existing->site_code !== $this->session->userdata('site_code')) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'You can only delete categories belonging to your site.')));
        }

        $data = array('category_deleted' => 'Deleted');
        $result = $this->Category_modal->update_category($id, $data);

        $verify = $this->Category_modal->get_category_by_id_any($id);
        $done = ($result && $verify && $verify->category_deleted === 'Deleted');

        $response = $done
            ? array('status' => 'success', 'message' => 'Category deleted successfully.')
            : array('status' => 'error', 'message' => 'Failed to delete category.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    /* =========================================================
       VIEW
       ========================================================= */
    public function view($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid category ID.')));
        }

        $category = $this->Category_modal->get_category_by_id($id);
        $response = $category
            ? array('status' => 'success', 'data' => $category)
            : array('status' => 'error', 'message' => 'Category not found.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }
}