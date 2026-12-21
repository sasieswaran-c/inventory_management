<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order_modal extends CI_Model
{

    /* =========================================================
       READ
       ========================================================= */

    public function get_all_orders()
    {
        $this->db->select('o.*, c.customer_name, c.customer_number');
        $this->db->from('order_details o');
        $this->db->join('customer_details c', 'c.customer_id = o.customer_id', 'left');
        $this->db->where('o.order_deleted', 'Not_Deleted');
        $this->db->order_by('o.order_id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_orders_by_site_code($site_code)
    {
        $this->db->select('o.*, c.customer_name, c.customer_number');
        $this->db->from('order_details o');
        $this->db->join('customer_details c', 'c.customer_id = o.customer_id', 'left');
        $this->db->where('o.site_code', $site_code);
        $this->db->where('o.order_deleted', 'Not_Deleted');
        $this->db->order_by('o.order_id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_order_by_id($id)
    {
        $this->db->select('o.*, c.customer_name, c.customer_number');
        $this->db->from('order_details o');
        $this->db->join('customer_details c', 'c.customer_id = o.customer_id', 'left');
        $this->db->where('o.order_id', $id);
        $this->db->where('o.order_deleted', 'Not_Deleted');
        return $this->db->get()->row();
    }

    public function get_order_by_id_any($id)
    {
        $this->db->where('order_id', $id);
        return $this->db->get('order_details')->row();
    }

    public function get_order_count()
    {
        $this->db->where('order_deleted', 'Not_Deleted');
        return $this->db->count_all_results('order_details');
    }

    /* =========================================================
       ITEMS
       ========================================================= */

    public function get_items_by_order($order_id)
    {
        $this->db->select('i.*, p.product_name');
        $this->db->from('order_items i');
        $this->db->join('product_details p', 'p.product_id = i.product_id', 'left');
        $this->db->where('i.order_id', (int) $order_id);
        $this->db->order_by('i.item_id', 'ASC');
        return $this->db->get()->result();
    }

    public function add_item($data)
    {
        return $this->db->insert('order_items', $data);
    }

    public function add_items_batch($rows)
    {
        if (empty($rows))
            return false;
        return $this->db->insert_batch('order_items', $rows);
    }

    public function update_item($id, $data)
    {
        $this->db->where('item_id', $id);
        return $this->db->update('order_items', $data);
    }

    public function delete_item($id)
    {
        $this->db->where('item_id', (int) $id);
        return $this->db->delete('order_items');
    }

    public function delete_items_by_order($order_id)
    {
        $this->db->where('order_id', (int) $order_id);
        return $this->db->delete('order_items');
    }

    /**
     * Removes items of an order that are not in $keep_ids.
     */
    public function delete_items_not_in($order_id, $keep_ids = array())
    {
        $this->db->where('order_id', (int) $order_id);
        if (!empty($keep_ids)) {
            $this->db->where_not_in('item_id', array_map('intval', $keep_ids));
        }
        return $this->db->delete('order_items');
    }

    /* =========================================================
       CREATE / UPDATE order header
       ========================================================= */

    public function add_order($data)
    {
        $this->db->insert('order_details', $data);
        return $this->db->insert_id();
    }

    public function update_order($id, $data)
    {
        $this->db->where('order_id', $id);
        return $this->db->update('order_details', $data);
    }

    /* =========================================================
       DROPDOWN SOURCES
       ========================================================= */

    public function get_active_customers()
    {
        $this->db->where('customer_deleted', 'Not_Deleted');
        $this->db->order_by('customer_name', 'ASC');
        return $this->db->get('customer_details')->result();
    }

    public function get_active_customers_by_site($site_code)
    {
        $this->db->where('site_code', $site_code);
        $this->db->where('customer_deleted', 'Not_Deleted');
        $this->db->order_by('customer_name', 'ASC');
        return $this->db->get('customer_details')->result();
    }

    public function get_active_products()
    {
        $this->db->where('product_deleted', 'Not_Deleted');
        $this->db->order_by('product_name', 'ASC');
        return $this->db->get('product_details')->result();
    }

    public function get_active_products_by_site($site_code)
    {
        $this->db->where('site_code', $site_code);
        $this->db->where('product_deleted', 'Not_Deleted');
        $this->db->order_by('product_name', 'ASC');
        return $this->db->get('product_details')->result();
    }

    /* =========================================================
       VALIDATION HELPERS
       ========================================================= */

    public function get_active_customer_by_id($id)
    {
        $this->db->where('customer_id', (int) $id);
        $this->db->where('customer_deleted', 'Not_Deleted');
        return $this->db->get('customer_details')->row();
    }

    public function get_active_product_by_id($id)
    {
        $this->db->where('product_id', (int) $id);
        $this->db->where('product_deleted', 'Not_Deleted');
        return $this->db->get('product_details')->row();
    }

    /* =========================================================
       DUPLICATE CHECKS
       ========================================================= */

    public function find_duplicate_number_for_site($site_code, $order_number, $exclude_id = null)
    {
        $this->db->where('site_code', $site_code);
        $this->db->where('order_number', $order_number);
        $this->db->where('order_deleted', 'Not_Deleted');
        if ($exclude_id !== null) {
            $this->db->where('order_id !=', (int) $exclude_id);
        }
        return $this->db->get('order_details')->row();
    }

    /* =========================================================
       Order number generator (per site).
       ========================================================= */

    public function generate_order_number($site_code)
    {
        $prefix = 'ORD-' . date('Ymd') . '-';
        $this->db->like('order_number', $prefix, 'after');
        $this->db->where('site_code', $site_code);
        $this->db->order_by('order_id', 'DESC');
        $this->db->limit(1);
        $row = $this->db->get('order_details')->row();

        $next = 1;
        if ($row && !empty($row->order_number)) {
            $parts = explode('-', $row->order_number);
            $last = (int) end($parts);
            $next = $last + 1;
        }
        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
}