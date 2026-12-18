<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Subcategory_modal extends CI_Model
{

    public function get_all_subcategories()
    {
        $this->db->select('s.*, c.category_name');
        $this->db->from('subcategory_details s');
        $this->db->join('category_details c', 'c.category_id = s.category_id', 'left');
        $this->db->where('s.subcategory_deleted', 'Not_Deleted');
        $this->db->order_by('s.subcategory_id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_subcategories_by_site_code($site_code)
    {
        $this->db->select('s.*, c.category_name');
        $this->db->from('subcategory_details s');
        $this->db->join('category_details c', 'c.category_id = s.category_id', 'left');
        $this->db->where('s.site_code', $site_code);
        $this->db->where('s.subcategory_deleted', 'Not_Deleted');
        $this->db->order_by('s.subcategory_id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_subcategory_by_id($id)
    {
        $this->db->select('s.*, c.category_name');
        $this->db->from('subcategory_details s');
        $this->db->join('category_details c', 'c.category_id = s.category_id', 'left');
        $this->db->where('s.subcategory_id', $id);
        $this->db->where('s.subcategory_deleted', 'Not_Deleted');
        return $this->db->get()->row();
    }

    public function get_subcategory_by_id_any($id)
    {
        $this->db->where('subcategory_id', $id);
        return $this->db->get('subcategory_details')->row();
    }

    public function get_subcategory_count()
    {
        $this->db->where('subcategory_deleted', 'Not_Deleted');
        return $this->db->count_all_results('subcategory_details');
    }

    public function get_active_categories()
    {
        $this->db->where('category_deleted', 'Not_Deleted');
        $this->db->order_by('category_name', 'ASC');
        return $this->db->get('category_details')->result();
    }

    public function get_active_categories_by_site($site_code)
    {
        $this->db->where('site_code', $site_code);
        $this->db->where('category_deleted', 'Not_Deleted');
        $this->db->order_by('category_name', 'ASC');
        return $this->db->get('category_details')->result();
    }

    public function get_active_category_by_id($category_id)
    {
        $this->db->where('category_id', (int) $category_id);
        $this->db->where('category_deleted', 'Not_Deleted');
        return $this->db->get('category_details')->row();
    }

    public function get_active_category_ids($category_ids = array())
    {
        if (empty($category_ids))
            return array();
        $this->db->select('category_id');
        $this->db->where_in('category_id', $category_ids);
        $this->db->where('category_deleted', 'Not_Deleted');
        $rows = $this->db->get('category_details')->result();
        $valid = array();
        foreach ($rows as $r) {
            $valid[] = (int) $r->category_id;
        }
        return $valid;
    }

    public function add_subcategory($data)
    {
        return $this->db->insert('subcategory_details', $data);
    }

    public function add_subcategories_batch($rows)
    {
        if (empty($rows))
            return false;
        return $this->db->insert_batch('subcategory_details', $rows);
    }

    public function update_subcategory($id, $data)
    {
        $this->db->where('subcategory_id', $id);
        return $this->db->update('subcategory_details', $data);
    }

    public function find_duplicate_name_for_site($site_code, $category_id, $subcategory_name, $exclude_id = null)
    {
        $this->db->select('s.*, c.category_name');
        $this->db->from('subcategory_details s');
        $this->db->join('category_details c', 'c.category_id = s.category_id', 'left');
        $this->db->where('s.site_code', $site_code);
        $this->db->where('s.category_id', (int) $category_id);
        $this->db->where('s.subcategory_name', $subcategory_name);
        $this->db->where('s.subcategory_deleted', 'Not_Deleted');
        if ($exclude_id !== null) {
            $this->db->where('s.subcategory_id !=', (int) $exclude_id);
        }
        return $this->db->get()->row();
    }

    public function find_duplicate_name_global($category_id, $subcategory_name, $exclude_id = null)
    {
        $this->db->select('s.*, c.category_name');
        $this->db->from('subcategory_details s');
        $this->db->join('category_details c', 'c.category_id = s.category_id', 'left');
        $this->db->where('s.category_id', (int) $category_id);
        $this->db->where('s.subcategory_name', $subcategory_name);
        $this->db->where('s.subcategory_deleted', 'Not_Deleted');
        if ($exclude_id !== null) {
            $this->db->where('s.subcategory_id !=', (int) $exclude_id);
        }
        return $this->db->get()->row();
    }

    public function find_duplicate_name($category_id, $subcategory_name, $exclude_id = null)
    {
        return $this->find_duplicate_name_global($category_id, $subcategory_name, $exclude_id);
    }

    public function find_existing_pairs_for_site($site_code, $pairs = array())
    {
        if (empty($pairs))
            return array();
        $this->db->select('s.category_id, s.subcategory_name, c.category_name');
        $this->db->from('subcategory_details s');
        $this->db->join('category_details c', 'c.category_id = s.category_id', 'left');
        $this->db->where('s.site_code', $site_code);
        $this->db->where('s.subcategory_deleted', 'Not_Deleted');
        $this->db->group_start();
        foreach ($pairs as $p) {
            $this->db->or_group_start();
            $this->db->where('s.category_id', (int) $p['category_id']);
            $this->db->where('s.subcategory_name', $p['subcategory_name']);
            $this->db->group_end();
        }
        $this->db->group_end();
        return $this->db->get()->result();
    }

    public function find_existing_pairs_global($pairs = array())
    {
        if (empty($pairs))
            return array();
        $this->db->select('s.category_id, s.subcategory_name, c.category_name');
        $this->db->from('subcategory_details s');
        $this->db->join('category_details c', 'c.category_id = s.category_id', 'left');
        $this->db->where('s.subcategory_deleted', 'Not_Deleted');
        $this->db->group_start();
        foreach ($pairs as $p) {
            $this->db->or_group_start();
            $this->db->where('s.category_id', (int) $p['category_id']);
            $this->db->where('s.subcategory_name', $p['subcategory_name']);
            $this->db->group_end();
        }
        $this->db->group_end();
        return $this->db->get()->result();
    }

    public function find_existing_pairs($pairs = array())
    {
        return $this->find_existing_pairs_global($pairs);
    }
}