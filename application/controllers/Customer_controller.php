<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Customer_controller extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        date_default_timezone_set('Asia/Kolkata');

        $this->load->model('Customer_modal');
        $this->load->model('Site_code_modal');
        $this->load->model('User_modal');
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->database();

        if (!$this->session->userdata('user_logged_in')) {
            $this->session->set_flashdata('login_error', 'Please log in to access this page.');
            redirect('login');
        }

        // Ensure site_code_roll is always populated in session.
        // If login() forgot to set it, look it up from the users table once.
        if (!$this->session->userdata('site_code_roll') && $this->session->userdata('site_code')) {
            $sc = $this->Site_code_modal->get_site_code_by_code($this->session->userdata('site_code'));
            if ($sc) {
                $this->session->set_userdata('site_code_roll', $sc->site_code_roll);
            }
        }
    }

    /* Helper: returns the current user's role (defaults to Admin). */
    private function current_role()
    {
        $role = $this->session->userdata('site_code_roll');
        return ($role === 'Superadmin') ? 'Superadmin' : 'Admin';
    }

    public function index()
    {
        $user_role = $this->session->userdata('site_code_roll');
        $user_site_code = $this->session->userdata('site_code');

        // Superadmin sees all customers; Admin sees only their site's customers.
        if ($user_role === 'Superadmin') {
            $data['customers'] = $this->Customer_modal->get_all_customers();
        } else {
            $data['customers'] = $this->Customer_modal->get_customers_by_site_code($user_site_code);
        }

        $data['title'] = 'Customer Management';
        $data['user_role'] = $this->current_role();
        $data['all_site_codes'] = $this->Site_code_modal->get_all_site_codes();
        $data['user_site_code'] = $user_site_code;

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('customer_view', $data);
        $this->load->view('layout/footer', $data);
    }

    /* =========================================================
       ADD CUSTOMER
       Duplicate validation:
         Superadmin -> across ALL non-deleted customers (every site)
         Admin      -> only within the logged-in Admin's own site
       Checks BOTH customer_name and customer_number independently.
       ========================================================= */
    public function add()
    {
        $this->form_validation->set_rules('customer_name', 'Customer Name', 'required|max_length[50]');
        $this->form_validation->set_rules('customer_number', 'Customer Number', 'required|max_length[10]');
        $this->form_validation->set_rules('address', 'Address', 'required|max_length[255]');
        $this->form_validation->set_rules('pincode', 'Pincode', 'required|max_length[8]');
        $this->form_validation->set_rules('availability_type', 'Availability Type', 'required');

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $customer_name = $this->input->post('customer_name');
            $customer_number = $this->input->post('customer_number');
            $address = $this->input->post('address');
            $pincode = $this->input->post('pincode');
            $availability_type = $this->input->post('availability_type');
            $current_date = date('d-m-Y h:i:s');
            $site_code = $this->session->userdata('site_code');
            $role = $this->current_role();

            // ----- Role-scoped duplicate checks (name + number) -----
            if ($role === 'Superadmin') {
                // Superadmin: validate against ALL records (every site).
                $dup_name = $this->Customer_modal->find_duplicate_name_global($customer_name);
                $dup_num = $this->Customer_modal->find_duplicate_number_global($customer_number);
            } else {
                // Admin: validate only within this Admin's own site.
                $dup_name = $this->Customer_modal->find_duplicate_name_for_site($site_code, $customer_name);
                $dup_num = $this->Customer_modal->find_duplicate_number_for_site($site_code, $customer_number);
            }

            if ($dup_name && $dup_num) {
                $response = array(
                    'status' => 'error',
                    'message' => 'Both Customer Name and Customer Number already exist'
                        . ($role === 'Superadmin' ? ' in the system.' : ' for your site.')
                );
            } elseif ($dup_name) {
                $response = array(
                    'status' => 'error',
                    'message' => 'Customer Name already exists'
                        . ($role === 'Superadmin' ? ' in the system.' : ' for your site.')
                );
            } elseif ($dup_num) {
                $response = array(
                    'status' => 'error',
                    'message' => 'Customer Number already exists'
                        . ($role === 'Superadmin' ? ' in the system.' : ' for your site.')
                );
            } else {
                $data = array(
                    'customer_name' => $customer_name,
                    'customer_number' => $customer_number,
                    'address' => $address,
                    'pincode' => $pincode,
                    'availability_type' => $availability_type,
                    'site_code' => $site_code,
                    'customer_created' => "inserted $current_date",
                    'customer_deleted' => 'Not_Deleted'
                );
                $result = $this->Customer_modal->add_customer($data);
                $response = $result
                    ? array('status' => 'success', 'message' => 'Customer added successfully.')
                    : array('status' => 'error', 'message' => 'Failed to add customer.');
            }
        }

        if ($this->input->is_ajax_request()) {
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
        } else {
            $this->session->set_flashdata(
                $response['status'] === 'success' ? 'success_msg' : 'error_msg',
                $response['message']
            );
            redirect('customer');
        }
    }

    /* =========================================================
       EDIT CUSTOMER
       Same role-scoped duplicate validation as add(), but the
       row being edited is excluded from the duplicate search
       (so leaving name/number unchanged does not flag a false
       duplicate).
       ========================================================= */
    public function edit($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid customer ID.')));
        }

        $this->form_validation->set_rules('customer_name', 'Customer Name', 'required|max_length[50]');
        $this->form_validation->set_rules('customer_number', 'Customer Number', 'required|max_length[10]');
        $this->form_validation->set_rules('address', 'Address', 'required|max_length[255]');
        $this->form_validation->set_rules('pincode', 'Pincode', 'required|max_length[8]');
        $this->form_validation->set_rules('availability_type', 'Availability Type', 'required');

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $customer_name = $this->input->post('customer_name');
            $customer_number = $this->input->post('customer_number');
            $address = $this->input->post('address');
            $pincode = $this->input->post('pincode');
            $availability_type = $this->input->post('availability_type');
            $site_code = $this->session->userdata('site_code');
            $role = $this->current_role();
            $current_date = date('d-m-Y h:i:s');

            // The existing record (used to scope Admin checks to the
            // record's own site, and to preserve site_code on update).
            $current = $this->Customer_modal->get_customer_by_id_any($id);
            if (!$current) {
                $response = array('status' => 'error', 'message' => 'Customer not found.');
            } else {
                // Admins may only edit their own site's customers.
                if ($role !== 'Superadmin' && $current->site_code !== $site_code) {
                    $response = array('status' => 'error', 'message' => 'You can only edit customers belonging to your site.');
                } else {
                    // ----- Role-scoped duplicate checks (excluding this row) -----
                    if ($role === 'Superadmin') {
                        $dup_name = $this->Customer_modal->find_duplicate_name_global($customer_name, $id);
                        $dup_num = $this->Customer_modal->find_duplicate_number_global($customer_number, $id);
                    } else {
                        $dup_name = $this->Customer_modal->find_duplicate_name_for_site($site_code, $customer_name, $id);
                        $dup_num = $this->Customer_modal->find_duplicate_number_for_site($site_code, $customer_number, $id);
                    }

                    if ($dup_name && $dup_num) {
                        $response = array(
                            'status' => 'error',
                            'message' => 'Both Customer Name and Customer Number already exist'
                                . ($role === 'Superadmin' ? ' in the system.' : ' for your site.')
                        );
                    } elseif ($dup_name) {
                        $response = array(
                            'status' => 'error',
                            'message' => 'Customer Name already exists'
                                . ($role === 'Superadmin' ? ' in the system.' : ' for your site.')
                        );
                    } elseif ($dup_num) {
                        $response = array(
                            'status' => 'error',
                            'message' => 'Customer Number already exists'
                                . ($role === 'Superadmin' ? ' in the system.' : ' for your site.')
                        );
                    } else {
                        $data = array(
                            'customer_name' => $customer_name,
                            'customer_number' => $customer_number,
                            'address' => $address,
                            'pincode' => $pincode,
                            'availability_type' => $availability_type,
                            // Preserve existing site_code if present.
                            'site_code' => !empty($current->site_code) ? $current->site_code : $site_code,
                            'customer_created' => "Updated $current_date"
                        );
                        $result = $this->Customer_modal->update_customer($id, $data);
                        $response = $result
                            ? array('status' => 'success', 'message' => 'Customer updated successfully.')
                            : array('status' => 'error', 'message' => 'Failed to update customer.');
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
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid customer ID.')));
        }

        $existing = $this->Customer_modal->get_customer_by_id($id);
        if (!$existing) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Customer not found or already deleted.')));
        }

        // Admins may only delete their own site's customers.
        $role = $this->current_role();
        if ($role !== 'Superadmin' && $existing->site_code !== $this->session->userdata('site_code')) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'You can only delete customers belonging to your site.')));
        }

        $data = array('customer_deleted' => 'Deleted');
        $result = $this->Customer_modal->update_customer($id, $data);

        $verify = $this->Customer_modal->get_customer_by_id_any($id);
        $done = ($result && $verify && $verify->customer_deleted === 'Deleted');

        $response = $done
            ? array('status' => 'success', 'message' => 'Customer deleted successfully.')
            : array('status' => 'error', 'message' => 'Failed to delete customer.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    public function view($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid customer ID.')));
        }

        $customer = $this->Customer_modal->get_customer_by_id($id);
        $response = $customer
            ? array('status' => 'success', 'data' => $customer)
            : array('status' => 'error', 'message' => 'Customer not found.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }
}