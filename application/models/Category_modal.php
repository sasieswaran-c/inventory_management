<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Category_modal extends CI_Model
{

    /* =========================================================
       READ — role-scoped.
       ========================================================= */

    public function get_all_categories()
    {
        $this->db->where('category_deleted', 'Not_Deleted');
        $this->db->order_by('category_id', 'DESC');
        return $this->db->get('category_details')->result();
    }

    public function get_categories_by_site_code($site_code)
    {
        $this->db->where('site_code', $site_code);
        $this->db->where('category_deleted', 'Not_Deleted');
        $this->db->order_by('category_id', 'DESC');
        return $this->db->get('category_details')->result();
    }

    public function get_category_by_id($id)
    {
        $this->db->where('category_id', $id);
        $this->db->where('category_deleted', 'Not_Deleted');
        return $this->db->get('category_details')->row();
    }

    public function get_category_by_id_any($id)
    {
        $this->db->where('category_id', $id);
        return $this->db->get('category_details')->row();
    }

    public function get_category_count()
    {
        $this->db->where('category_deleted', 'Not_Deleted');
        return $this->db->count_all_results('category_details');
    }

    /* =========================================================
       CREATE / UPDATE
       ========================================================= */

    public function add_category($data)
    {
        return $this->db->insert('category_details', $data);
    }

    public function add_categories_batch($rows)
    {
        if (empty($rows)) {
            return false;
        }
        return $this->db->insert_batch('category_details', $rows);
    }

    public function update_category($id, $data)
    {
        $this->db->where('category_id', $id);
        return $this->db->update('category_details', $data);
    }

    /* =========================================================
       DUPLICATE CHECKS — per site
       ========================================================= */

    public function find_duplicate_name_for_site($site_code, $category_name, $exclude_id = null)
    {
        $this->db->where('site_code', $site_code);
        $this->db->where('category_name', $category_name);
        $this->db->where('category_deleted', 'Not_Deleted');
        if ($exclude_id !== null) {
            $this->db->where('category_id !=', (int) $exclude_id);
        }
        return $this->db->get('category_details')->row();
    }

    public function find_existing_names_for_site($site_code, $names = array())
    {
        if (empty($names)) {
            return array();
        }
        $this->db->select('category_name');
        $this->db->where('site_code', $site_code);
        $this->db->where_in('category_name', $names);
        $this->db->where('category_deleted', 'Not_Deleted');
        $rows = $this->db->get('category_details')->result();

        $existing = array();
        foreach ($rows as $r) {
            $existing[] = $r->category_name;
        }
        return $existing;
    }

    /* Backward-compatible aliases */
    public function find_duplicate_name_global($category_name, $exclude_id = null)
    {
        $this->db->where('category_name', $category_name);
        $this->db->where('category_deleted', 'Not_Deleted');
        if ($exclude_id !== null) {
            $this->db->where('category_id !=', (int) $exclude_id);
        }
        return $this->db->get('category_details')->row();
    }

    public function find_existing_names_global($names = array())
    {
        if (empty($names)) {
            return array();
        }
        $this->db->select('category_name');
        $this->db->where_in('category_name', $names);
        $this->db->where('category_deleted', 'Not_Deleted');
        $rows = $this->db->get('category_details')->result();
        $existing = array();
        foreach ($rows as $r) {
            $existing[] = $r->category_name;
        }
        return $existing;
    }

    public function find_existing_names($names = array())
    {
        return $this->find_existing_names_global($names);
    }
}