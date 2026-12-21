<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Product_modal extends CI_Model
{
    public function get_all_products()
    {
        return $this->_base_select()->order_by('p.product_id', 'DESC')->get()->result();
    }
    public function get_products_by_site_code($site_code)
    {
        return $this->_base_select()->where('p.site_code', $site_code)->order_by('p.product_id', 'DESC')->get()->result();
    }
    public function get_product_by_id($id)
    {
        return $this->_base_select()->where('p.product_id', $id)->where('p.product_deleted', 'Not_Deleted')->get()->row();
    }
    public function get_product_by_id_any($id)
    {
        return $this->db->where('product_id', $id)->get('product_details')->row();
    }
    public function get_product_count()
    {
        return $this->db->where('product_deleted', 'Not_Deleted')->count_all_results('product_details');
    }

    private function _base_select()
    {
        $this->db->select('p.*, c.category_name, s.subcategory_name, col.colour_name, u.unit_name, g.gst');
        $this->db->from('product_details p');
        $this->db->join('category_details c', 'c.category_id = p.category_id', 'left');
        $this->db->join('subcategory_details s', 's.subcategory_id = p.subcategory_id', 'left');
        $this->db->join('colour_details col', 'col.colour_id = p.colour_id', 'left');
        $this->db->join('unit_details u', 'u.unit_id = p.unit_id', 'left');
        $this->db->join('gst_details g', 'g.gst_id = p.gst_id', 'left');
        $this->db->where('p.product_deleted', 'Not_Deleted');
        return $this->db;
    }

    public function add_product($data)
    {
        return $this->db->insert('product_details', $data);
    }
    public function add_products_batch($rows)
    {
        return empty($rows) ? false : $this->db->insert_batch('product_details', $rows);
    }
    public function update_product($id, $data)
    {
        return $this->db->where('product_id', $id)->update('product_details', $data);
    }

    public function get_active_categories()
    {
        return $this->db->where('category_deleted', 'Not_Deleted')->order_by('category_name', 'ASC')->get('category_details')->result();
    }
    public function get_active_categories_by_site($site_code)
    {
        return $this->db->where('site_code', $site_code)->where('category_deleted', 'Not_Deleted')->order_by('category_name', 'ASC')->get('category_details')->result();
    }
    public function get_active_subcategories()
    {
        return $this->db->select('s.*, c.category_name')->from('subcategory_details s')
            ->join('category_details c', 'c.category_id = s.category_id', 'left')
            ->where('s.subcategory_deleted', 'Not_Deleted')->order_by('s.subcategory_name', 'ASC')->get()->result();
    }
    public function get_active_subcategories_by_site($site_code)
    {
        return $this->db->select('s.*, c.category_name')->from('subcategory_details s')
            ->join('category_details c', 'c.category_id = s.category_id', 'left')
            ->where('s.site_code', $site_code)->where('s.subcategory_deleted', 'Not_Deleted')
            ->order_by('s.subcategory_name', 'ASC')->get()->result();
    }
    public function get_active_colours()
    {
        return $this->db->where('colour_deleted', 'Not_Deleted')->where('colour_availabltity', 'Available')->order_by('colour_name', 'ASC')->get('colour_details')->result();
    }
    public function get_active_units()
    {
        return $this->db->where('unit_deleted', 'Not_Deleted')->where('unit_availabltity', 'Available')->order_by('unit_name', 'ASC')->get('unit_details')->result();
    }
    public function get_active_gsts()
    {
        return $this->db->where('gst_deleted', 'Not_Deleted')->where('gst_available', 'Available')->order_by('gst', 'ASC')->get('gst_details')->result();
    }
    public function get_active_category_by_id($id)
    {
        return $this->db->where('category_id', (int) $id)->where('category_deleted', 'Not_Deleted')->get('category_details')->row();
    }
    public function get_active_subcategory_by_id($id)
    {
        return $this->db->where('subcategory_id', (int) $id)->where('subcategory_deleted', 'Not_Deleted')->get('subcategory_details')->row();
    }
    public function get_active_colour_by_id($id)
    {
        return $this->db->where('colour_id', (int) $id)->where('colour_deleted', 'Not_Deleted')->get('colour_details')->row();
    }
    public function get_active_unit_by_id($id)
    {
        return $this->db->where('unit_id', (int) $id)->where('unit_deleted', 'Not_Deleted')->get('unit_details')->row();
    }
    public function get_active_gst_by_id($id)
    {
        return $this->db->where('gst_id', (int) $id)->where('gst_deleted', 'Not_Deleted')->get('gst_details')->row();
    }
    public function find_duplicate_name_for_site($site_code, $product_name, $exclude_id = null)
    {
        $this->db->where('site_code', $site_code)->where('product_name', $product_name)->where('product_deleted', 'Not_Deleted');
        if ($exclude_id !== null)
            $this->db->where('product_id !=', (int) $exclude_id);
        return $this->db->get('product_details')->row();
    }
    public function find_existing_names_for_site($site_code, $names = array())
    {
        if (empty($names))
            return array();
        $rows = $this->db->select('product_name')
            ->where('site_code', $site_code)->where_in('product_name', $names)
            ->where('product_deleted', 'Not_Deleted')->get('product_details')->result();
        return array_column($rows, 'product_name');
    }
}