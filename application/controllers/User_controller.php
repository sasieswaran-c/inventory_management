<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_controller extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        // IST local time for user_created etc.
        date_default_timezone_set('Asia/Kolkata');

        $this->load->model('User_modal');
        $this->load->model('Site_code_modal');
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->database();

        // Protect pages: allow login/logout through without auth
        $method = $this->router->fetch_method();
        if (!in_array($method, array('login', 'logout'), true)) {
            if (!$this->session->userdata('user_logged_in')) {
                $this->session->set_flashdata('login_error', 'Please log in to access this page.');
                redirect('login');
            }
        }

        // Make sure site_code_roll is always present in the session.
        if (!$this->session->userdata('site_code_roll') && $this->session->userdata('site_code')) {
            $sc = $this->Site_code_modal->get_site_code_by_code($this->session->userdata('site_code'));
            if ($sc) {
                $this->session->set_userdata('site_code_roll', $sc->site_code_roll);
            }
        }
    }

    /* =========================================================
       INDEX — loads the User Management view
       Superadmin sees all users; Admin sees only their site's users.
       ========================================================= */
    public function index()
    {
        $user_role = $this->session->userdata('site_code_roll');
        $user_site_code = $this->session->userdata('site_code');

        if ($user_role === 'Superadmin') {
            $data['users'] = $this->User_modal->get_all_users();
        } else {
            $data['users'] = $this->User_modal->get_users_by_site_code($user_site_code);
        }

        $data['available_codes'] = $this->User_modal->get_unassigned_site_codes();
        $data['all_site_codes'] = $this->Site_code_modal->get_all_site_codes();
        $data['user_role'] = $user_role;
        $data['user_site_code'] = $user_site_code;
        $data['title'] = 'User Management';

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('user_view', $data);
        $this->load->view('layout/footer', $data);
    }

    /* =========================================================
       LOGIN
       ========================================================= */
    public function login()
    {
        $this->form_validation->set_rules('user_name', 'User Name', 'required');
        $this->form_validation->set_rules('user_password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error_msg', validation_errors());
            redirect('login');
        } else {
            $user_name = $this->input->post('user_name');
            $user_password = $this->input->post('user_password');

            $user = $this->User_modal->get_user_by_username($user_name);

            if ($user && password_verify($user_password, $user->user_Passcoard)) {
                $this->session->set_userdata('user_logged_in', true);
                $this->session->set_userdata('user_id', $user->user_id);
                $this->session->set_userdata('site_code', $user->site_code);
                $this->session->set_userdata('site_code_roll', $user->site_code_roll);
                $this->session->set_flashdata('success_msg', 'Login successful.');
                redirect('user');
            } else {
                $this->session->set_flashdata('error_msg', 'Invalid user name or password.');
                redirect('login');
            }
        }
    }

    /* =========================================================
       LOGOUT
       ========================================================= */
    public function logout()
    {
        $this->session->sess_destroy();
        $this->session->set_flashdata('success_msg', 'You have been logged out.');
        redirect('login');
    }

    /* =========================================================
       ADD USER
       ========================================================= */
    public function add()
    {
        $this->form_validation->set_rules('user_name', 'User Name', 'required|max_length[255]');
        $this->form_validation->set_rules('user_password', 'Password', 'required|max_length[255]');
        $this->form_validation->set_rules('site_code', 'Site Code', 'required');

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $user_name = $this->input->post('user_name');
            $user_password = $this->input->post('user_password');
            $site_code = $this->input->post('site_code');
            $current_date = date('d-m-Y h:i:s');

            $site_code_info = $this->Site_code_modal->get_site_code_by_code($site_code);

            // Duplicate username guard
            if ($this->User_modal->get_user_by_username($user_name)) {
                $response = array('status' => 'error', 'message' => 'This user name already exists.');
            } elseif (!$site_code_info) {
                $response = array('status' => 'error', 'message' => 'Selected site code does not exist.');
            } else {
                $data = array(
                    'user_name' => $user_name,
                    'user_password' => $user_password,
                    'user_Passcoard' => password_hash($user_password, PASSWORD_DEFAULT),
                    'site_code' => $site_code,
                    'site_code_roll' => $site_code_info->site_code_roll,
                    'user_created' => "Inserted $current_date",
                    'user_deleted' => 'Not_Deleted'
                );

                $result = $this->User_modal->add_user($data);

                if ($result) {
                    // Mark the site code as occupied
                    $this->Site_code_modal->update_site_code($site_code_info->site_code_id, array(
                        'site_code_available' => 'Not_Available'
                    ));
                    $response = array('status' => 'success', 'message' => 'User added successfully.');
                } else {
                    $response = array('status' => 'error', 'message' => 'Failed to add user.');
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
            redirect('user');
        }
    }

    /* =========================================================
       EDIT USER
       ========================================================= */
    public function edit($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid user ID.')));
        }

        $this->form_validation->set_rules('user_name', 'User Name', 'required|max_length[255]');
        $this->form_validation->set_rules('site_code', 'Site Code', 'required');

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $user_name = $this->input->post('user_name');
            $user_password = $this->input->post('user_password');
            $site_code = $this->input->post('site_code');
            $current_date = date('d-m-Y h:i:s');

            $existing_user = $this->User_modal->get_user_by_id($id);

            if (!$existing_user) {
                $response = array('status' => 'error', 'message' => 'User not found.');
            } else {
                $dupe = $this->User_modal->get_user_by_username($user_name);
                $site_code_info = $this->Site_code_modal->get_site_code_by_code($site_code);

                if ($dupe && (int) $dupe->user_id !== (int) $id) {
                    $response = array('status' => 'error', 'message' => 'This user name already exists.');
                } elseif (!$site_code_info) {
                    $response = array('status' => 'error', 'message' => 'Selected site code does not exist.');
                } else {
                    $old_site_code = $existing_user->site_code;

                    $data = array(
                        'user_name' => $user_name,
                        'site_code' => $site_code,
                        'site_code_roll' => $site_code_info->site_code_roll,
                        'user_created' => "Updated $current_date",
                    );

                    if (!empty($user_password)) {
                        $data['user_password'] = $user_password;
                        $data['user_Passcoard'] = password_hash($user_password, PASSWORD_DEFAULT);
                    }

                    $result = $this->User_modal->update_user($id, $data);

                    if ($result) {
                        // If site code changed, release the old one and occupy the new one
                        if ($old_site_code && $old_site_code !== $site_code) {
                            $old_info = $this->Site_code_modal->get_site_code_by_code($old_site_code);
                            if ($old_info) {
                                $this->Site_code_modal->update_site_code($old_info->site_code_id, array(
                                    'site_code_available' => 'Available'
                                ));
                            }
                            $this->Site_code_modal->update_site_code($site_code_info->site_code_id, array(
                                'site_code_available' => 'Not_Available'
                            ));
                        }
                        $response = array('status' => 'success', 'message' => 'User updated successfully.');
                    } else {
                        $response = array('status' => 'error', 'message' => 'Failed to update user.');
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
            redirect('user');
        }
    }

    /* =========================================================
       DELETE USER (soft delete)
       ========================================================= */
    public function delete($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid user ID.')));
        }

        $existing = $this->User_modal->get_user_by_id($id);
        if (!$existing) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'User not found or already deleted.')));
        }

        $result = $this->User_modal->update_user($id, array('user_deleted' => 'Deleted'));

        // Release the site code so it can be reused
        if ($result && !empty($existing->site_code)) {
            $info = $this->Site_code_modal->get_site_code_by_code($existing->site_code);
            if ($info) {
                $this->Site_code_modal->update_site_code($info->site_code_id, array(
                    'site_code_available' => 'Available'
                ));
            }
        }

        // Verify the soft-delete actually persisted
        $verify = $this->User_modal->get_user_by_id_any($id);
        $done = ($result && $verify && $verify->user_deleted === 'Deleted');

        $response = $done
            ? array('status' => 'success', 'message' => 'User deleted successfully.')
            : array('status' => 'error', 'message' => 'Failed to delete user.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    /* =========================================================
       VIEW USER (JSON for AJAX modals)
       ========================================================= */
    public function view($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Invalid user ID.')));
        }

        $user = $this->User_modal->get_user_by_id($id);
        $response = $user
            ? array('status' => 'success', 'data' => $user)
            : array('status' => 'error', 'message' => 'User not found.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    /* =========================================================
       GET SITE CODE ROLE (auto-fill helper)
       ========================================================= */
    public function get_site_code_role($site_code = null)
    {
        if ($site_code === null || $site_code === '') {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Site code required.')));
        }

        $info = $this->Site_code_modal->get_site_code_by_code($site_code);
        $response = $info
            ? array('status' => 'success', 'site_code_roll' => $info->site_code_roll)
            : array('status' => 'error', 'message' => 'Site code not found.');

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }
}