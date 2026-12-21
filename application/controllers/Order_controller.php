<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order_controller extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
        $this->load->model('Order_modal');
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
                        'message' => 'Access denied. Order Management is restricted to Superadmin and Admin.'
                    )));
                exit;
            }
            $this->session->set_flashdata('error_msg', 'Access denied. Order Management is restricted to Superadmin and Admin.');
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

    /* =========================================================
       INDEX
       ========================================================= */
    public function index()
    {
        $user_role = $this->session->userdata('site_code_roll');
        $user_site_code = $this->session->userdata('site_code');

        if ($user_role === 'Superadmin') {
            $data['orders'] = $this->Order_modal->get_all_orders();
            $data['customers'] = $this->Order_modal->get_active_customers();
            $data['products'] = $this->Order_modal->get_active_products();
        } else {
            $data['orders'] = $this->Order_modal->get_orders_by_site_code($user_site_code);
            $data['customers'] = $this->Order_modal->get_active_customers_by_site($user_site_code);
            $data['products'] = $this->Order_modal->get_active_products_by_site($user_site_code);
        }

        // Attach items + product names to each order for the table.
        foreach ($data['orders'] as $o) {
            $o->items = $this->Order_modal->get_items_by_order($o->order_id);
        }

        $data['title'] = 'Order Management';
        $data['user_role'] = $this->current_role();
        $data['user_site_code'] = $user_site_code;
        $data['site_codes_for_dropdown'] = $this->Site_code_modal->get_assignable_site_codes();

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('order_view', $data);
        $this->load->view('layout/footer', $data);
    }

    /* =========================================================
       ADD — accepts multiple line items via arrays
         product_id[], item_quantity[], item_unit_price[]
       ========================================================= */
    public function add()
    {
        $this->form_validation->set_rules('customer_id', 'Customer', 'required|integer');
        $this->form_validation->set_rules('order_status', 'Order Status', 'required|in_list[Pending,Confirmed,Shipped,Delivered,Cancelled]');

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $order_number = trim($this->input->post('order_number'));
            $customer_id = (int) $this->input->post('customer_id');
            $order_status = trim($this->input->post('order_status'));
            $order_notes = trim($this->input->post('order_notes'));

            $product_ids = $this->input->post('product_id');
            $quantities = $this->input->post('item_quantity');
            $prices = $this->input->post('item_unit_price');

            if (!is_array($product_ids))
                $product_ids = array($product_ids);
            if (!is_array($quantities))
                $quantities = array($quantities);
            if (!is_array($prices))
                $prices = array($prices);

            $current_date = date('d-m-Y h:i:s');
            $role = $this->current_role();
            $site_code = $this->resolve_site_code_for_write($role);

            if (empty($site_code)) {
                $response = array('status' => 'error', 'message' => 'Please select a valid Site Code (Admin site codes only).');
                if ($this->input->is_ajax_request()) {
                    $this->output->set_content_type('application/json')->set_output(json_encode($response));
                    return;
                }
                $this->session->set_flashdata('error_msg', $response['message']);
                redirect('order');
            }

            $cust = $this->Order_modal->get_active_customer_by_id($customer_id);
            if (!$cust) {
                $response = array('status' => 'error', 'message' => 'Selected Customer is invalid or deleted.');
            } else {
                $clean = array();
                $errors = array();
                $product_ids_to_check = array();
                $count = max(count($product_ids), count($quantities), count($prices));

                for ($i = 0; $i < $count; $i++) {
                    $pid = isset($product_ids[$i]) ? trim($product_ids[$i]) : '';
                    $qty = isset($quantities[$i]) ? trim($quantities[$i]) : '';
                    $pr = isset($prices[$i]) ? trim($prices[$i]) : '';

                    if ($pid === '' && $qty === '' && $pr === '')
                        continue;

                    if ($pid === '' || !ctype_digit((string) $pid)) {
                        $errors[] = 'Row ' . ($i + 1) . ': Please select a valid Product.';
                        continue;
                    }
                    if ($qty === '' || !ctype_digit((string) $qty) || (int) $qty <= 0) {
                        $errors[] = 'Row ' . ($i + 1) . ': Quantity must be a positive integer.';
                        continue;
                    }
                    if ($pr === '' || !is_numeric($pr) || (float) $pr < 0) {
                        $errors[] = 'Row ' . ($i + 1) . ': Unit Price must be a valid number ≥ 0.';
                        continue;
                    }

                    $clean[] = array(
                        'product_id' => (int) $pid,
                        'item_quantity' => (int) $qty,
                        'item_unit_price' => (float) $pr,
                        'item_total' => (int) $qty * (float) $pr
                    );
                    $product_ids_to_check[] = (int) $pid;
                }

                if (!empty($errors)) {
                    $response = array('status' => 'error', 'message' => implode('<br>', $errors));
                } elseif (empty($clean)) {
                    $response = array('status' => 'error', 'message' => 'Please add at least one product line item.');
                } else {
                    $bad_product = null;
                    foreach (array_unique($product_ids_to_check) as $pid) {
                        if (!$this->Order_modal->get_active_product_by_id($pid)) {
                            $bad_product = $pid;
                            break;
                        }
                    }

                    if ($bad_product !== null) {
                        $response = array('status' => 'error', 'message' => 'Product #' . $bad_product . ' is invalid or deleted.');
                    } else {
                        if ($order_number === '') {
                            $order_number = $this->Order_modal->generate_order_number($site_code);
                        }

                        $dup = $this->Order_modal->find_duplicate_number_for_site($site_code, $order_number);
                        if ($dup) {
                            $response = array(
                                'status' => 'error',
                                'message' => 'Order Number already exists for site "' . htmlspecialchars($site_code) . '".'
                            );
                        } else {
                            $order_total = 0.0;
                            foreach ($clean as $c) {
                                $order_total += $c['item_total'];
                            }

                            $order_data = array(
                                'order_number' => $order_number,
                                'customer_id' => $customer_id,
                                'order_status' => $order_status,
                                'order_total' => $order_total,
                                'order_notes' => ($order_notes !== '') ? $order_notes : null,
                                'site_code' => $site_code,
                                'order_created' => "Inserted $current_date",
                                'order_deleted' => 'Not_Deleted'
                            );
                            $order_id = $this->Order_modal->add_order($order_data);

                            if (!$order_id) {
                                $response = array('status' => 'error', 'message' => 'Failed to add order.');
                            } else {
                                $item_rows = array();
                                foreach ($clean as $c) {
                                    $item_rows[] = array(
                                        'order_id' => $order_id,
                                        'product_id' => $c['product_id'],
                                        'item_quantity' => $c['item_quantity'],
                                        'item_unit_price' => $c['item_unit_price'],
                                        'item_total' => $c['item_total']
                                    );
                                }
                                $this->Order_modal->add_items_batch($item_rows);
                                $response = array('status' => 'success', 'message' => 'Order added successfully with ' . count($item_rows) . ' item(s).');
                            }
                        }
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
            redirect('order');
        }
    }

    /* =========================================================
       EDIT — accepts arrays with optional item_id[] per row.
       Rows with item_id → updated.
       Rows without      → inserted.
       Rows missing from the submitted item_id list → deleted.
       ========================================================= */
    public function edit($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid order ID.')));
        }

        $this->form_validation->set_rules('order_number', 'Order Number', 'required|max_length[50]');
        $this->form_validation->set_rules('customer_id', 'Customer', 'required|integer');
        $this->form_validation->set_rules('order_status', 'Order Status', 'required|in_list[Pending,Confirmed,Shipped,Delivered,Cancelled]');

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
            return;
        }

        $order_number = trim($this->input->post('order_number'));
        $customer_id = (int) $this->input->post('customer_id');
        $order_status = trim($this->input->post('order_status'));
        $order_notes = trim($this->input->post('order_notes'));

        $item_ids = $this->input->post('item_id');          // existing per row (blank = new)
        $product_ids = $this->input->post('product_id');
        $quantities = $this->input->post('item_quantity');
        $prices = $this->input->post('item_unit_price');

        if (!is_array($item_ids))
            $item_ids = array($item_ids);
        if (!is_array($product_ids))
            $product_ids = array($product_ids);
        if (!is_array($quantities))
            $quantities = array($quantities);
        if (!is_array($prices))
            $prices = array($prices);

        $role = $this->current_role();
        $session_site = $this->session->userdata('site_code');
        $current_date = date('d-m-Y h:i:s');

        $current = $this->Order_modal->get_order_by_id_any($id);
        if (!$current) {
            $response = array('status' => 'error', 'message' => 'Order not found.');
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
            return;
        }
        if ($role !== 'Superadmin' && $current->site_code !== $session_site) {
            $response = array('status' => 'error', 'message' => 'You can only edit orders belonging to your site.');
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
            return;
        }

        // Resolve target site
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

        $cust = $this->Order_modal->get_active_customer_by_id($customer_id);
        if (!$cust) {
            $response = array('status' => 'error', 'message' => 'Selected Customer is invalid or deleted.');
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
            return;
        }

        // Clean + validate rows
        $clean = array();
        $errors = array();
        $count = max(count($item_ids), count($product_ids), count($quantities), count($prices));
        for ($i = 0; $i < $count; $i++) {
            $iid = isset($item_ids[$i]) ? trim($item_ids[$i]) : '';
            $pid = isset($product_ids[$i]) ? trim($product_ids[$i]) : '';
            $qty = isset($quantities[$i]) ? trim($quantities[$i]) : '';
            $pr = isset($prices[$i]) ? trim($prices[$i]) : '';

            if ($iid === '' && $pid === '' && $qty === '' && $pr === '')
                continue;

            if ($pid === '' || !ctype_digit((string) $pid)) {
                $errors[] = 'Row ' . ($i + 1) . ': Please select a valid Product.';
                continue;
            }
            if ($qty === '' || !ctype_digit((string) $qty) || (int) $qty <= 0) {
                $errors[] = 'Row ' . ($i + 1) . ': Quantity must be a positive integer.';
                continue;
            }
            if ($pr === '' || !is_numeric($pr) || (float) $pr < 0) {
                $errors[] = 'Row ' . ($i + 1) . ': Unit Price must be a valid number ≥ 0.';
                continue;
            }

            $clean[] = array(
                'item_id' => ($iid !== '' && ctype_digit((string) $iid)) ? (int) $iid : null,
                'product_id' => (int) $pid,
                'item_quantity' => (int) $qty,
                'item_unit_price' => (float) $pr,
                'item_total' => (int) $qty * (float) $pr
            );
        }

        if (!empty($errors)) {
            $response = array('status' => 'error', 'message' => implode('<br>', $errors));
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
            return;
        }
        if (empty($clean)) {
            $response = array('status' => 'error', 'message' => 'Please add at least one product line item.');
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
            return;
        }

        // Validate products
        $bad_product = null;
        foreach (array_unique(array_column($clean, 'product_id')) as $pid) {
            if (!$this->Order_modal->get_active_product_by_id($pid)) {
                $bad_product = $pid;
                break;
            }
        }
        if ($bad_product !== null) {
            $response = array('status' => 'error', 'message' => 'Product #' . $bad_product . ' is invalid or deleted.');
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
            return;
        }

        $dup = $this->Order_modal->find_duplicate_number_for_site($target_site, $order_number, $id);
        if ($dup) {
            $response = array('status' => 'error', 'message' => 'Order Number already exists for site "' . htmlspecialchars($target_site) . '".');
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
            return;
        }

        // Compute total
        $order_total = 0.0;
        foreach ($clean as $c) {
            $order_total += $c['item_total'];
        }

        // Update order header
        $this->Order_modal->update_order($id, array(
            'order_number' => $order_number,
            'customer_id' => $customer_id,
            'order_status' => $order_status,
            'order_total' => $order_total,
            'order_notes' => ($order_notes !== '') ? $order_notes : null,
            'site_code' => $target_site,
            'order_created' => "Updated $current_date"
        ));

        // Upsert items
        $new_rows = array();
        $keep_ids = array();
        foreach ($clean as $c) {
            $row_data = array(
                'order_id' => (int) $id,
                'product_id' => $c['product_id'],
                'item_quantity' => $c['item_quantity'],
                'item_unit_price' => $c['item_unit_price'],
                'item_total' => $c['item_total']
            );
            if (!empty($c['item_id'])) {
                $this->Order_modal->update_item($c['item_id'], $row_data);
                $keep_ids[] = $c['item_id'];
            } else {
                $new_rows[] = $row_data;
            }
        }
        if (!empty($new_rows)) {
            $this->Order_modal->add_items_batch($new_rows);
        }

        // Delete any items that were removed in the Edit modal
        $this->Order_modal->delete_items_not_in($id, $keep_ids);

        $total_after = count($keep_ids) + count($new_rows);
        $response = array('status' => 'success', 'message' => 'Order updated successfully with ' . $total_after . ' item(s).');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    /* =========================================================
       DELETE — soft delete order header, hard delete items
       ========================================================= */
    public function delete($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid order ID.')));
        }

        $existing = $this->Order_modal->get_order_by_id($id);
        if (!$existing) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Order not found or already deleted.')));
        }

        $role = $this->current_role();
        if ($role !== 'Superadmin' && $existing->site_code !== $this->session->userdata('site_code')) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'You can only delete orders belonging to your site.')));
        }

        $result = $this->Order_modal->update_order($id, array('order_deleted' => 'Deleted'));
        $verify = $this->Order_modal->get_order_by_id_any($id);
        $done = ($result && $verify && $verify->order_deleted === 'Deleted');

        $response = $done
            ? array('status' => 'success', 'message' => 'Order deleted successfully.')
            : array('status' => 'error', 'message' => 'Failed to delete order.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    /* =========================================================
       VIEW — single order + items (JSON)
       ========================================================= */
    public function view($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid order ID.')));
        }

        $order = $this->Order_modal->get_order_by_id($id);
        if (!$order) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Order not found.')));
        }

        $order->items = $this->Order_modal->get_items_by_order($id);
        $this->output->set_content_type('application/json')
            ->set_output(json_encode(array('status' => 'success', 'data' => $order)));
    }
}