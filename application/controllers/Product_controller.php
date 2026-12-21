<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Product_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
        $this->load->model('Product_modal');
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
            if ($sc)
                $this->session->set_userdata('site_code_roll', $sc->site_code_roll);
        }
        $role = $this->session->userdata('site_code_roll');
        if ($role !== 'Superadmin' && $role !== 'Admin') {
            if ($this->input->is_ajax_request()) {
                $this->output->set_content_type('application/json')
                    ->set_output(json_encode(array('status' => 'error', 'message' => 'Access denied. Product Management is restricted to Superadmin and Admin.')));
                exit;
            }
            $this->session->set_flashdata('error_msg', 'Access denied. Product Management is restricted to Superadmin and Admin.');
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
            $data['products'] = $this->Product_modal->get_all_products();
            $data['categories'] = $this->Product_modal->get_active_categories();
            $data['subcategories'] = $this->Product_modal->get_active_subcategories();
        } else {
            $data['products'] = $this->Product_modal->get_products_by_site_code($user_site_code);
            $data['categories'] = $this->Product_modal->get_active_categories_by_site($user_site_code);
            $data['subcategories'] = $this->Product_modal->get_active_subcategories_by_site($user_site_code);
        }
        $data['colours'] = $this->Product_modal->get_active_colours();
        $data['units'] = $this->Product_modal->get_active_units();
        $data['gsts'] = $this->Product_modal->get_active_gsts();

        $data['title'] = 'Product Stock Management';
        $data['user_role'] = $this->current_role();
        $data['user_site_code'] = $user_site_code;
        $data['site_codes_for_dropdown'] = $this->Site_code_modal->get_assignable_site_codes();

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('product_view', $data);
        $this->load->view('layout/footer', $data);
    }

    public function add()
    {
        $this->form_validation->set_rules('category_id', 'Category', 'required|integer');
        $this->form_validation->set_rules('subcategory_id', 'Subcategory', 'required|integer');

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $category_id = (int) $this->input->post('category_id');
            $subcategory_id = (int) $this->input->post('subcategory_id');

            $toArr = function ($v) {
                return is_array($v) ? $v : array($v); };
            $names = $toArr($this->input->post('product_name'));
            $qtys = $toArr($this->input->post('product_quantity'));
            $cols = $toArr($this->input->post('colour_id'));
            $units = $toArr($this->input->post('unit_id'));
            $gsts = $toArr($this->input->post('gst_id'));
            $costs = $toArr($this->input->post('cost_price'));
            $sellings = $toArr($this->input->post('selling_price'));

            $checkedCost = array();
            foreach ((array) $this->input->post('show_cost_price') as $k => $v) {
                if ((string) $v === '1')
                    $checkedCost[$k] = true;
            }
            $checkedSelling = array();
            foreach ((array) $this->input->post('show_selling_price') as $k => $v) {
                if ((string) $v === '1')
                    $checkedSelling[$k] = true;
            }

            $role = $this->current_role();
            $site_code = $this->resolve_site_code_for_write($role);
            $current_date = date('d-m-Y h:i:s');

            if (empty($site_code)) {
                $response = array('status' => 'error', 'message' => 'Please select a valid Site Code (Admin site codes only).');
                if ($this->input->is_ajax_request()) {
                    $this->output->set_content_type('application/json')->set_output(json_encode($response));
                    return;
                }
                $this->session->set_flashdata('error_msg', $response['message']);
                redirect('product');
            }

            $cat = $this->Product_modal->get_active_category_by_id($category_id);
            $sub = $this->Product_modal->get_active_subcategory_by_id($subcategory_id);

            if (!$cat || !$sub) {
                $response = array('status' => 'error', 'message' => 'Selected Category or Subcategory is invalid or deleted.');
            } elseif ((int) $sub->category_id !== $category_id) {
                $response = array('status' => 'error', 'message' => 'Selected Subcategory does not belong to the selected Category.');
            } else {
                $clean = array();
                $errors = array();
                $seen = array();
                $count = max(count($names), count($qtys), count($cols), count($units), count($gsts), count($costs), count($sellings));

                for ($i = 0; $i < $count; $i++) {
                    $n = isset($names[$i]) ? trim($names[$i]) : '';
                    $q = isset($qtys[$i]) ? trim($qtys[$i]) : '';
                    $c = isset($cols[$i]) ? trim($cols[$i]) : '';
                    $u = isset($units[$i]) ? trim($units[$i]) : '';
                    $g = isset($gsts[$i]) ? trim($gsts[$i]) : '';
                    $cp = isset($costs[$i]) ? trim($costs[$i]) : '';
                    $sp = isset($sellings[$i]) ? trim($sellings[$i]) : '';

                    if ($n === '' && $q === '' && $c === '' && $u === '' && $g === '' && $cp === '' && $sp === '')
                        continue;

                    if ($n === '') {
                        $errors[] = 'Row ' . ($i + 1) . ': Product Name is required.';
                        continue;
                    }
                    if (strlen($n) > 100) {
                        $errors[] = 'Row ' . ($i + 1) . ': Product Name exceeds 100 characters.';
                        continue;
                    }
                    if ($q === '' || !ctype_digit((string) $q) || (int) $q < 0) {
                        $errors[] = 'Row ' . ($i + 1) . ': Stock must be a non-negative integer.';
                        continue;
                    }
                    if ($c === '' || !ctype_digit((string) $c)) {
                        $errors[] = 'Row ' . ($i + 1) . ': Please select a Colour.';
                        continue;
                    }
                    if ($u === '' || !ctype_digit((string) $u)) {
                        $errors[] = 'Row ' . ($i + 1) . ': Please select a Unit.';
                        continue;
                    }
                    if ($cp === '' || !is_numeric($cp) || (float) $cp < 0) {
                        $errors[] = 'Row ' . ($i + 1) . ': Cost Price must be a non-negative number.';
                        continue;
                    }
                    if ($sp === '' || !is_numeric($sp) || (float) $sp < 0) {
                        $errors[] = 'Row ' . ($i + 1) . ': Selling Price must be a non-negative number.';
                        continue;
                    }

                    $sc = isset($checkedCost[$i]) ? 1 : 0;
                    $ss = isset($checkedSelling[$i]) ? 1 : 0;
                    if ($sc === 0 && $ss === 0) {
                        $errors[] = 'Row ' . ($i + 1) . ': Tick at least one of Cost / Selling to show while ordering.';
                        continue;
                    }

                    $key = strtolower($n);
                    if (isset($seen[$key])) {
                        $errors[] = 'Row ' . ($i + 1) . ': Duplicate product name "' . $n . '" in the submitted form.';
                        continue;
                    }
                    $seen[$key] = true;

                    $clean[] = array(
                        'product_name' => $n,
                        'category_id' => $category_id,
                        'subcategory_id' => $subcategory_id,
                        'colour_id' => (int) $c,
                        'unit_id' => (int) $u,
                        'gst_id' => ($g !== '' && ctype_digit((string) $g) && (int) $g > 0) ? (int) $g : null,
                        'product_quantity' => (int) $q,
                        'cost_price' => (float) $cp,
                        'selling_price' => (float) $sp,
                        'show_cost_price' => $sc,
                        'show_selling_price' => $ss,
                        'product_price' => (float) $sp,
                        'site_code' => $site_code,
                        'product_created' => "Inserted $current_date",
                        'product_deleted' => 'Not_Deleted'
                    );
                }

                if (!empty($errors)) {
                    $response = array('status' => 'error', 'message' => implode('<br>', $errors));
                } elseif (empty($clean)) {
                    $response = array('status' => 'error', 'message' => 'Please add at least one product row.');
                } else {
                    $bad_ref = null;
                    foreach ($clean as $r) {
                        if (!$this->Product_modal->get_active_colour_by_id($r['colour_id'])) {
                            $bad_ref = 'Colour #' . $r['colour_id'];
                            break;
                        }
                        if (!$this->Product_modal->get_active_unit_by_id($r['unit_id'])) {
                            $bad_ref = 'Unit #' . $r['unit_id'];
                            break;
                        }
                        if (!empty($r['gst_id']) && !$this->Product_modal->get_active_gst_by_id($r['gst_id'])) {
                            $bad_ref = 'GST #' . $r['gst_id'];
                            break;
                        }
                    }
                    if ($bad_ref !== null) {
                        $response = array('status' => 'error', 'message' => 'Invalid or deleted reference: ' . $bad_ref);
                    } else {
                        $names_to_check = array_column($clean, 'product_name');
                        $existing = $this->Product_modal->find_existing_names_for_site($site_code, $names_to_check);
                        if (!empty($existing)) {
                            $response = array('status' => 'error', 'message' => 'Product Name already exists for site "' . htmlspecialchars($site_code) . '": ' . htmlspecialchars(implode(', ', $existing)));
                        } else {
                            $result = count($clean) === 1
                                ? $this->Product_modal->add_product($clean[0])
                                : $this->Product_modal->add_products_batch($clean);
                            $response = $result
                                ? array('status' => 'success', 'message' => count($clean) . ' product(s) added successfully.')
                                : array('status' => 'error', 'message' => 'Failed to add product(s).');
                        }
                    }
                }
            }
        }

        if ($this->input->is_ajax_request()) {
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
        } else {
            $this->session->set_flashdata($response['status'] === 'success' ? 'success_msg' : 'error_msg', $response['message']);
            redirect('product');
        }
    }

    public function edit($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid product ID.')));
        }

        $this->form_validation->set_rules('product_name', 'Product Name', 'required|max_length[100]');
        $this->form_validation->set_rules('category_id', 'Category', 'required|integer');
        $this->form_validation->set_rules('subcategory_id', 'Subcategory', 'required|integer');
        $this->form_validation->set_rules('colour_id', 'Colour', 'required|integer');
        $this->form_validation->set_rules('unit_id', 'Unit', 'required|integer');
        $this->form_validation->set_rules('product_quantity', 'Stock', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('cost_price', 'Cost Price', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('selling_price', 'Selling Price', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $product_name = trim($this->input->post('product_name'));
            $category_id = (int) $this->input->post('category_id');
            $subcategory_id = (int) $this->input->post('subcategory_id');
            $colour_id = (int) $this->input->post('colour_id');
            $unit_id = (int) $this->input->post('unit_id');
            $gst_id = (int) $this->input->post('gst_id');
            $product_quantity = (int) $this->input->post('product_quantity');
            $cost_price = (float) $this->input->post('cost_price');
            $selling_price = (float) $this->input->post('selling_price');
            $show_cost = $this->input->post('show_cost_price') ? 1 : 0;
            $show_selling = $this->input->post('show_selling_price') ? 1 : 0;

            $role = $this->current_role();
            $session_site = $this->session->userdata('site_code');
            $current_date = date('d-m-Y h:i:s');

            $current = $this->Product_modal->get_product_by_id_any($id);
            if (!$current) {
                $response = array('status' => 'error', 'message' => 'Product not found.');
            } elseif ($role !== 'Superadmin' && $current->site_code !== $session_site) {
                $response = array('status' => 'error', 'message' => 'You can only edit products belonging to your site.');
            } elseif (!$show_cost && !$show_selling) {
                $response = array('status' => 'error', 'message' => 'Tick at least one of Cost / Selling to show while ordering.');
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
                        $response = array('status' => 'error', 'message' => 'Please select a valid Site Code (Admin site codes only).');
                        $this->output->set_content_type('application/json')->set_output(json_encode($response));
                        return;
                    }
                } else {
                    $target_site = $current->site_code;
                }

                $cat = $this->Product_modal->get_active_category_by_id($category_id);
                $sub = $this->Product_modal->get_active_subcategory_by_id($subcategory_id);
                $col = $this->Product_modal->get_active_colour_by_id($colour_id);
                $unt = $this->Product_modal->get_active_unit_by_id($unit_id);
                $gst = ($gst_id > 0) ? $this->Product_modal->get_active_gst_by_id($gst_id) : null;

                if (!$cat || !$sub || !$col || !$unt) {
                    $response = array('status' => 'error', 'message' => 'One or more selected references are invalid or deleted.');
                } elseif ((int) $sub->category_id !== $category_id) {
                    $response = array('status' => 'error', 'message' => 'Selected Subcategory does not belong to the selected Category.');
                } elseif ($gst_id > 0 && !$gst) {
                    $response = array('status' => 'error', 'message' => 'Selected GST is invalid or deleted.');
                } else {
                    $dup = $this->Product_modal->find_duplicate_name_for_site($target_site, $product_name, $id);
                    if ($dup) {
                        $response = array('status' => 'error', 'message' => 'Product Name already exists for site "' . htmlspecialchars($target_site) . '".');
                    } else {
                        $data = array(
                            'product_name' => $product_name,
                            'category_id' => $category_id,
                            'subcategory_id' => $subcategory_id,
                            'colour_id' => $colour_id,
                            'unit_id' => $unit_id,
                            'gst_id' => ($gst_id > 0) ? $gst_id : null,
                            'product_quantity' => $product_quantity,
                            'cost_price' => $cost_price,
                            'selling_price' => $selling_price,
                            'show_cost_price' => $show_cost,
                            'show_selling_price' => $show_selling,
                            'product_price' => $selling_price,
                            'site_code' => $target_site,
                            'product_created' => "Updated $current_date"
                        );
                        $result = $this->Product_modal->update_product($id, $data);
                        $response = $result
                            ? array('status' => 'success', 'message' => 'Product updated successfully.')
                            : array('status' => 'error', 'message' => 'Failed to update product.');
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
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid product ID.')));
        }

        $existing = $this->Product_modal->get_product_by_id($id);
        if (!$existing) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Product not found or already deleted.')));
        }

        $role = $this->current_role();
        if ($role !== 'Superadmin' && $existing->site_code !== $this->session->userdata('site_code')) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'You can only delete products belonging to your site.')));
        }

        $data = array('product_deleted' => 'Deleted');
        $result = $this->Product_modal->update_product($id, $data);
        $verify = $this->Product_modal->get_product_by_id_any($id);
        $done = ($result && $verify && $verify->product_deleted === 'Deleted');

        $response = $done
            ? array('status' => 'success', 'message' => 'Product deleted successfully.')
            : array('status' => 'error', 'message' => 'Failed to delete product.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    public function view($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid product ID.')));
        }

        $product = $this->Product_modal->get_product_by_id($id);
        $response = $product
            ? array('status' => 'success', 'data' => $product)
            : array('status' => 'error', 'message' => 'Product not found.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    public function show_flags($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid product ID.')));
        }
        $p = $this->Product_modal->get_product_by_id($id);
        if (!$p) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Product not found.')));
        }
        $data = array(
            'product_id' => (int) $p->product_id,
            'product_name' => $p->product_name,
            'show_cost_price' => !empty($p->show_cost_price),
            'show_selling_price' => !empty($p->show_selling_price),
            'cost_price' => (float) ($p->cost_price ?? 0),
            'selling_price' => (float) ($p->selling_price ?? $p->product_price ?? 0),
            'gst' => (float) ($p->gst ?? 0),
            'stock' => (int) ($p->product_quantity ?? 0),
            'site_code' => $p->site_code
        );
        $this->output->set_content_type('application/json')
            ->set_output(json_encode(array('status' => 'success', 'data' => $data)));
    }
}