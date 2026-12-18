<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Unit_modal extends CI_Model
{

    /* =========================================================
       READ — only non-deleted units.
       ========================================================= */

    public function get_all_units()
    {
        $this->db->where('unit_deleted', 'Not_Deleted');
        $this->db->order_by('unit_id', 'DESC');
        return $this->db->get('unit_details')->result();
    }

    public function get_unit_by_id($id)
    {
        $this->db->where('unit_id', $id);
        $this->db->where('unit_deleted', 'Not_Deleted');
        return $this->db->get('unit_details')->row();
    }

    public function get_unit_by_id_any($id)
    {
        $this->db->where('unit_id', $id);
        return $this->db->get('unit_details')->row();
    }

    public function get_unit_count()
    {
        $this->db->where('unit_deleted', 'Not_Deleted');
        return $this->db->count_all_results('unit_details');
    }

    /* =========================================================
       CREATE — single + batch insert.
       ========================================================= */

    public function add_unit($data)
    {
        return $this->db->insert('unit_details', $data);
    }

    public function add_units_batch($rows)
    {
        if (empty($rows)) {
            return false;
        }
        return $this->db->insert_batch('unit_details', $rows);
    }

    /* =========================================================
       UPDATE
       ========================================================= */

    public function update_unit($id, $data)
    {
        $this->db->where('unit_id', $id);
        return $this->db->update('unit_details', $data);
    }

    /* =========================================================
       DUPLICATE CHECKS
       Unit names are unique across all non-deleted rows.
       $exclude_id ignores the row being edited.
       ========================================================= */

    public function find_duplicate_name($unit_name, $exclude_id = null)
    {
        $this->db->where('unit_name', $unit_name);
        $this->db->where('unit_deleted', 'Not_Deleted');
        if ($exclude_id !== null) {
            $this->db->where('unit_id !=', (int) $exclude_id);
        }
        return $this->db->get('unit_details')->row();
    }

    /**
     * Batch duplicate check: returns array of names that already
     * exist (non-deleted) so a multiple-insert can be validated
     * before writing anything.
     */
    public function find_existing_names($names = array())
    {
        if (empty($names)) {
            return array();
        }
        $this->db->select('unit_name');
        $this->db->where_in('unit_name', $names);
        $this->db->where('unit_deleted', 'Not_Deleted');
        $rows = $this->db->get('unit_details')->result();

        $existing = array();
        foreach ($rows as $r) {
            $existing[] = $r->unit_name;
        }
        return $existing;
    }
}
