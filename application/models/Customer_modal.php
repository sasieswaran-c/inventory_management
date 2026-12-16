<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Customer_modal extends CI_Model
{

    public function get_all_customers()
    {
        $this->db->where('customer_deleted', 'Not_Deleted');
        $this->db->order_by('customer_id', 'DESC');
        return $this->db->get('customer_details')->result();
    }

    public function add_customer($data)
    {
        return $this->db->insert('customer_details', $data);
    }

    public function update_customer($id, $data)
    {
        $this->db->where('customer_id', $id);
        return $this->db->update('customer_details', $data);
    }

    public function get_customers_by_site_code($site_code)
    {
        $this->db->where('site_code', $site_code);
        $this->db->where('customer_deleted', 'Not_Deleted');
        $this->db->order_by('customer_id', 'DESC');
        return $this->db->get('customer_details')->result();
    }

    public function get_customer_by_id($id)
    {
        $this->db->where('customer_id', $id);
        $this->db->where('customer_deleted', 'Not_Deleted');
        return $this->db->get('customer_details')->row();
    }

    public function get_customer_by_id_any($id)
    {
        $this->db->where('customer_id', $id);
        return $this->db->get('customer_details')->row();
    }

    public function get_customer_by_number($number)
    {
        $this->db->where('customer_number', $number);
        $this->db->where('customer_deleted', 'Not_Deleted');
        return $this->db->get('customer_details')->row();
    }

    public function get_customer_count()
    {
        $this->db->where('customer_deleted', 'Not_Deleted');
        return $this->db->count_all_results('customer_details');
    }

    /* =========================================================
       ROLE-SCOPED DUPLICATE CHECKS
       Used by Customer_controller::add() and ::edit().

       Superadmin scope  = every non-deleted customer (all sites).
       Admin scope       = only non-deleted customers whose
                           site_code matches the logged-in Admin's.

       Each lookup returns a matching row (or NULL) and ignores the
       row being edited when $exclude_id is supplied.
       ========================================================= */

    /**
     * Superadmin scope: check across ALL non-deleted customers.
     */
    public function find_duplicate_name_global($customer_name, $exclude_id = null)
    {
        $this->db->where('customer_name', $customer_name);
        $this->db->where('customer_deleted', 'Not_Deleted');
        if ($exclude_id !== null) {
            $this->db->where('customer_id !=', (int) $exclude_id);
        }
        return $this->db->get('customer_details')->row();
    }

    public function find_duplicate_number_global($customer_number, $exclude_id = null)
    {
        $this->db->where('customer_number', $customer_number);
        $this->db->where('customer_deleted', 'Not_Deleted');
        if ($exclude_id !== null) {
            $this->db->where('customer_id !=', (int) $exclude_id);
        }
        return $this->db->get('customer_details')->row();
    }

    /**
     * Admin scope: check only within a single site_code.
     */
    public function find_duplicate_name_for_site($site_code, $customer_name, $exclude_id = null)
    {
        $this->db->where('site_code', $site_code);
        $this->db->where('customer_name', $customer_name);
        $this->db->where('customer_deleted', 'Not_Deleted');
        if ($exclude_id !== null) {
            $this->db->where('customer_id !=', (int) $exclude_id);
        }
        return $this->db->get('customer_details')->row();
    }

    public function find_duplicate_number_for_site($site_code, $customer_number, $exclude_id = null)
    {
        $this->db->where('site_code', $site_code);
        $this->db->where('customer_number', $customer_number);
        $this->db->where('customer_deleted', 'Not_Deleted');
        if ($exclude_id !== null) {
            $this->db->where('customer_id !=', (int) $exclude_id);
        }
        return $this->db->get('customer_details')->row();
    }
}