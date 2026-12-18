<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Subcategory_controller extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
        $this->load->model('Subcategory_modal');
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
                        'message' => 'Access denied. Subcategory Management is restricted to Superadmin and Admin.'
                    )));
                exit;
            }
            $this->session->set_flashdata('error_msg', 'Access denied. Subcategory Management is restricted to Superadmin and Admin.');
            redirect('dashboard');
        }
    }

    private function current_role()
    {
        $role = $this->session->userdata('site_code_roll');
        return ($role === 'Superadmin') ? 'Superadmin' : 'Admin';
    }

    private function resolve_site_code_for_write($role)
    {
        if ($role === 'Superadmin') {
            $posted = trim((string) $this->input->post('site_code'));
            if ($posted === '')
                return null;
            $allowed = $this->Site_code_modal->get_assignable_site_codes();
            foreach ($allowed as $sc) {
                $val = is_array($sc) ? ($sc['site_code'] ?? '') : ($sc->site_code ?? '');
                if ($val === $posted)
                    return $posted;
            }
            return null;
        }
        return $this->session->userdata('site_code');
    }

    public function index()
    {
        $user_role = $this->session->userdata('site_code_roll');
        $user_site_code = $this->session->userdata('site_code');

        if ($user_role === 'Superadmin') {
            $data['subcategories'] = $this->Subcategory_modal->get_all_subcategories();
            $data['categories'] = $this->Subcategory_modal->get_active_categories();
        } else {
            $data['subcategories'] = $this->Subcategory_modal->get_subcategories_by_site_code($user_site_code);
            $data['categories'] = $this->Subcategory_modal->get_active_categories_by_site($user_site_code);
        }

        $data['title'] = 'Subcategory Management';
        $data['user_role'] = $this->current_role();
        $data['user_site_code'] = $user_site_code;
        $data['site_codes_for_dropdown'] = $this->Site_code_modal->get_assignable_site_codes();

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('subcategory_view', $data);
        $this->load->view('layout/footer', $data);
    }

    public function add()
    {
        $this->form_validation->set_rules('category_id[]', 'Category', 'required|integer');
        $this->form_validation->set_rules('subcategory_name[]', 'Subcategory Name', 'required|max_length[50]');
        $this->form_validation->set_rules(
            'subcategory_availability[]',
            'Subcategory Availability',
            'required|in_list[Available,Not Available]'
        );

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $cat_ids = $this->input->post('category_id');
            $names = $this->input->post('subcategory_name');
            $avails = $this->input->post('subcategory_availability');

            if (!is_array($cat_ids))
                $cat_ids = array($cat_ids);
            if (!is_array($names))
                $names = array($names);
            if (!is_array($avails))
                $avails = array($avails);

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
                redirect('subcategory');
            }

            $clean = array();
            $errors = array();
            $seen_pairs = array();
            $cat_ids_to_check = array();
            $count = max(count($cat_ids), count($names), count($avails));
            for ($i = 0; $i < $count; $i++) {
                $cid = isset($cat_ids[$i]) ? trim($cat_ids[$i]) : '';
                $n = isset($names[$i]) ? trim($names[$i]) : '';
                $a = isset($avails[$i]) ? trim($avails[$i]) : '';

                if ($cid === '' && $n === '' && $a === '')
                    continue;
                if ($cid === '' || !ctype_digit((string) $cid)) {
                    $errors[] = 'Row ' . ($i + 1) . ': Please select a valid Category.';
                    continue;
                }
                if ($n === '') {
                    $errors[] = 'Row ' . ($i + 1) . ': Subcategory Name is required.';
                    continue;
                }
                if (strlen($n) > 50) {
                    $errors[] = 'Row ' . ($i + 1) . ': Subcategory Name exceeds 50 characters.';
                    continue;
                }
                if ($a === '') {
                    $errors[] = 'Row ' . ($i + 1) . ': Subcategory Availability is required.';
                    continue;
                }
                if (!in_array($a, array('Available', 'Not Available'), true)) {
                    $errors[] = 'Row ' . ($i + 1) . ': Subcategory Availability must be Available or Not Available.';
                    continue;
                }
                $pair_key = (int) $cid . '|' . strtolower($n);
                if (isset($seen_pairs[$pair_key])) {
                    $errors[] = 'Row ' . ($i + 1) . ': Duplicate subcategory "' . $n . '" for the selected category in the submitted form.';
                    continue;
                }
                $seen_pairs[$pair_key] = true;
                $cat_ids_to_check[] = (int) $cid;

                $clean[] = array(
                    'category_id' => (int) $cid,
                    'subcategory_name' => $n,
                    'subcategory_availabltity' => $a,
                    'site_code' => $site_code,
                    'subcategory_created' => "Inserted $current_date",
                    'subcategory_deleted' => 'Not_Deleted'
                );
            }

            if (!empty($errors)) {
                $response = array('status' => 'error', 'message' => implode('<br>', $errors));
            } elseif (empty($clean)) {
                $response = array('status' => 'error', 'message' => 'Please provide at least one subcategory to insert.');
            } else {
                $valid_cat_ids = $this->Subcategory_modal->get_active_category_ids(array_unique($cat_ids_to_check));
                $invalid = array_diff(array_unique($cat_ids_to_check), $valid_cat_ids);

                if (!empty($invalid)) {
                    $response = array('status' => 'error', 'message' => 'Invalid or deleted Category selected. Please refresh and try again.');
                } else {
                    $pairs = array();
                    foreach ($clean as $row) {
                        $pairs[] = array(
                            'category_id' => $row['category_id'],
                            'subcategory_name' => $row['subcategory_name']
                        );
                    }
                    $existing = $this->Subcategory_modal->find_existing_pairs_for_site($site_code, $pairs);

                    if (!empty($existing)) {
                        $labels = array();
                        foreach ($existing as $row) {
                            $cat_name = !empty($row->category_name) ? $row->category_name : ('Category #' . $row->category_id);
                            $labels[] = $cat_name . ' → ' . $row->subcategory_name;
                        }
                        $response = array(
                            'status' => 'error',
                            'message' => 'Subcategory already exists for site "' . htmlspecialchars($site_code) . '": '
                                . htmlspecialchars(implode(', ', $labels))
                        );
                    } else {
                        if (count($clean) === 1) {
                            $result = $this->Subcategory_modal->add_subcategory($clean[0]);
                        } else {
                            $result = $this->Subcategory_modal->add_subcategories_batch($clean);
                        }
                        $response = $result
                            ? array('status' => 'success', 'message' => count($clean) . ' subcategory(s) added successfully.')
                            : array('status' => 'error', 'message' => 'Failed to add subcategory.');
                    }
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
            redirect('subcategory');
        }
    }

    public function edit($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid subcategory ID.')));
        }

        $this->form_validation->set_rules('category_id', 'Category', 'required|integer');
        $this->form_validation->set_rules('subcategory_name', 'Subcategory Name', 'required|max_length[50]');
        $this->form_validation->set_rules(
            'subcategory_availability',
            'Subcategory Availability',
            'required|in_list[Available,Not Available]'
        );

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $category_id = (int) trim($this->input->post('category_id'));
            $subcategory_name = trim($this->input->post('subcategory_name'));
            $subcategory_availability = trim($this->input->post('subcategory_availability'));
            $role = $this->current_role();
            $session_site = $this->session->userdata('site_code');
            $current_date = date('d-m-Y h:i:s');

            $current = $this->Subcategory_modal->get_subcategory_by_id_any($id);
            if (!$current) {
                $response = array('status' => 'error', 'message' => 'Subcategory not found.');
            } elseif ($role !== 'Superadmin' && $current->site_code !== $session_site) {
                $response = array('status' => 'error', 'message' => 'You can only edit subcategories belonging to your site.');
            } else {
                $cat = $this->Subcategory_modal->get_active_category_by_id($category_id);
                if (!$cat) {
                    $response = array('status' => 'error', 'message' => 'Selected Category is invalid or has been deleted.');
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

                    $dup = $this->Subcategory_modal->find_duplicate_name_for_site($target_site, $category_id, $subcategory_name, $id);
                    if ($dup) {
                        $cat_name = !empty($cat->category_name) ? $cat->category_name : ('Category #' . $category_id);
                        $response = array(
                            'status' => 'error',
                            'message' => 'Subcategory "' . htmlspecialchars($subcategory_name)
                                . '" already exists under category "' . htmlspecialchars($cat_name)
                                . '" for site "' . htmlspecialchars($target_site) . '".'
                        );
                    } else {
                        $data = array(
                            'category_id' => $category_id,
                            'subcategory_name' => $subcategory_name,
                            'subcategory_availabltity' => $subcategory_availability,
                            'site_code' => $target_site,
                            'subcategory_created' => "Updated $current_date"
                        );
                        $result = $this->Subcategory_modal->update_subcategory($id, $data);
                        $response = $result
                            ? array('status' => 'success', 'message' => 'Subcategory updated successfully.')
                            : array('status' => 'error', 'message' => 'Failed to update subcategory.');
                    }
                }
            }
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    public function delete($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid subcategory ID.')));
        }
        $existing = $this->Subcategory_modal->get_subcategory_by_id($id);
        if (!$existing) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Subcategory not found or already deleted.')));
        }
        $role = $this->current_role();
        if ($role !== 'Superadmin' && $existing->site_code !== $this->session->userdata('site_code')) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'You can only delete subcategories belonging to your site.')));
        }
        $data = array('subcategory_deleted' => 'Deleted');
        $result = $this->Subcategory_modal->update_subcategory($id, $data);
        $verify = $this->Subcategory_modal->get_subcategory_by_id_any($id);
        $done = ($result && $verify && $verify->subcategory_deleted === 'Deleted');
        $response = $done
            ? array('status' => 'success', 'message' => 'Subcategory deleted successfully.')
            : array('status' => 'error', 'message' => 'Failed to delete subcategory.');
        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    public function view($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid subcategory ID.')));
        }
        $subcategory = $this->Subcategory_modal->get_subcategory_by_id($id);
        $response = $subcategory
            ? array('status' => 'success', 'data' => $subcategory)
            : array('status' => 'error', 'message' => 'Subcategory not found.');
        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }
}