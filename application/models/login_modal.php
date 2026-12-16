<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login_modal extends CI_Model
{
    public function get_user_by_username($username)
    {
        $this->db->where('user_name', $username);
        $this->db->where('user_deleted', 'Not_Deleted');
        return $this->db->get('users')->row();
    }

    public function login($username, $password)
    {
        $user = $this->get_user_by_username($username);
        if ($user && password_verify($password, $user->user_Passcoard)) {
            return $user;
        }
        return false;
    }
}