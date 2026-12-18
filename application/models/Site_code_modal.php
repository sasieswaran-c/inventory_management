<?php
defined('BASEPATH') or exit('No direct script access allowed');
// Model is unchanged from the user's submission — it already has every method
// the controller needs (get_all_site_codes, get_site_code_by_id/_any, by_code,
// superadmin counts, available list, count). Kept here for a complete bundle.
class Site_code_modal extends CI_Model
{

    public function get_all_site_codes()
    {
        $this->db->where('site_code_deleted', 'Not_Deleted');
        $this->db->order_by('site_code_id', 'DESC');
        return $this->db->get('site_code_details')->result();
    }

    public function add_site_code($data)
    {
        return $this->db->insert('site_code_details', $data);
    }

    public function update_site_code($id, $data)
    {
        $this->db->where('site_code_id', $id);
        return $this->db->update('site_code_details', $data);
    }

    public function get_site_code_by_id($id)
    {
        $this->db->where('site_code_id', $id);
        $this->db->where('site_code_deleted', 'Not_Deleted');
        return $this->db->get('site_code_details')->row();
    }

    public function get_site_code_by_id_any($id)
    {
        $this->db->where('site_code_id', $id);
        return $this->db->get('site_code_details')->row();
    }

    public function get_superadmin_count()
    {
        $this->db->where('site_code_roll', 'Superadmin');
        $this->db->where('site_code_deleted', 'Not_Deleted');
        return $this->db->get('site_code_details')->num_rows();
    }

    public function get_superadmin_count_excluding($id)
    {
        $this->db->where('site_code_roll', 'Superadmin');
        $this->db->where('site_code_deleted', 'Not_Deleted');
        $this->db->where('site_code_id !=', $id);
        return $this->db->get('site_code_details')->num_rows();
    }

    public function get_site_code_by_code($site_code)
    {
        $this->db->where('site_code', $site_code);
        $this->db->where('site_code_deleted', 'Not_Deleted');
        return $this->db->get('site_code_details')->row();
    }

    public function get_available_site_codes()
    {
        $this->db->where('site_code_available', 'Available');
        $this->db->where('site_code_deleted', 'Not_Deleted');
        return $this->db->get('site_code_details')->result();
    }

    public function get_site_code_count()
    {
        $this->db->where('site_code_deleted', 'Not_Deleted');
        return $this->db->count_all_results('site_code_details');
    }

    /**
     * Returns all site codes EXCEPT the Superadmin's own site code
     * (i.e. rows whose site_code_roll = 'Superadmin').
     * Used by Category / Subcategory site-code dropdowns.
     */
    public function get_assignable_site_codes()
    {
        $this->db->where('site_code_roll !=', 'Superadmin');
        $this->db->order_by('site_code', 'ASC');
        return $this->db->get('site_code_details')->result();
    }
}