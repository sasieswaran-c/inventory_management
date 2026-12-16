<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_modal extends CI_Model
{

    public function get_all_users()
    {
        $this->db->where('user_deleted', 'Not_Deleted');
        $this->db->order_by('user_id', 'DESC');
        return $this->db->get('users')->result();
    }

    /**
     * Users belonging to a specific site code.
     * Used for Admin-role scoping (Admin sees only their own site's users).
     */
    public function get_users_by_site_code($site_code)
    {
        $this->db->where('site_code', $site_code);
        $this->db->where('user_deleted', 'Not_Deleted');
        $this->db->order_by('user_id', 'DESC');
        return $this->db->get('users')->result();
    }

    public function add_user($data)
    {
        return $this->db->insert('users', $data);
    }

    public function update_user($id, $data)
    {
        $this->db->where('user_id', $id);
        return $this->db->update('users', $data);
    }

    public function get_user_by_id($id)
    {
        $this->db->where('user_id', $id);
        $this->db->where('user_deleted', 'Not_Deleted');
        return $this->db->get('users')->row();
    }

    /**
     * Fetch a user regardless of deleted status (used to verify soft-delete).
     */
    public function get_user_by_id_any($id)
    {
        $this->db->where('user_id', $id);
        return $this->db->get('users')->row();
    }

    public function get_user_by_username($username)
    {
        $this->db->where('user_name', $username);
        $this->db->where('user_deleted', 'Not_Deleted');
        return $this->db->get('users')->row();
    }

    public function get_unassigned_site_codes()
    {
        $this->db->select('site_code');
        $this->db->from('site_code_details');
        $this->db->where('site_code_available', 'Available');
        $this->db->where('site_code_deleted', 'Not_Deleted');
        $this->db->where('site_code NOT IN (SELECT site_code FROM users WHERE user_deleted = "Not_Deleted" AND site_code IS NOT NULL AND site_code != "")', NULL, FALSE);
        return $this->db->get()->result();
    }

    public function get_user_count()
    {
        $this->db->where('user_deleted', 'Not_Deleted');
        return $this->db->count_all_results('users');
    }
}