<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Colour_modal extends CI_Model
{

    /* =========================================================
       READ — only non-deleted colours.
       ========================================================= */

    public function get_all_colours()
    {
        $this->db->where('colour_deleted', 'Not_Deleted');
        $this->db->order_by('colour_id', 'DESC');
        return $this->db->get('colour_details')->result();
    }

    public function get_colour_by_id($id)
    {
        $this->db->where('colour_id', $id);
        $this->db->where('colour_deleted', 'Not_Deleted');
        return $this->db->get('colour_details')->row();
    }

    public function get_colour_by_id_any($id)
    {
        $this->db->where('colour_id', $id);
        return $this->db->get('colour_details')->row();
    }

    public function get_colour_count()
    {
        $this->db->where('colour_deleted', 'Not_Deleted');
        return $this->db->count_all_results('colour_details');
    }

    /* =========================================================
       CREATE — single + batch insert.
       ========================================================= */

    public function add_colour($data)
    {
        return $this->db->insert('colour_details', $data);
    }

    public function add_colours_batch($rows)
    {
        if (empty($rows)) {
            return false;
        }
        return $this->db->insert_batch('colour_details', $rows);
    }

    /* =========================================================
       UPDATE
       ========================================================= */

    public function update_colour($id, $data)
    {
        $this->db->where('colour_id', $id);
        return $this->db->update('colour_details', $data);
    }

    /* =========================================================
       DUPLICATE CHECKS
       Colour names are unique across all non-deleted rows.
       $exclude_id ignores the row being edited.
       ========================================================= */

    public function find_duplicate_name($colour_name, $exclude_id = null)
    {
        $this->db->where('colour_name', $colour_name);
        $this->db->where('colour_deleted', 'Not_Deleted');
        if ($exclude_id !== null) {
            $this->db->where('colour_id !=', (int) $exclude_id);
        }
        return $this->db->get('colour_details')->row();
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
        $this->db->select('colour_name');
        $this->db->where_in('colour_name', $names);
        $this->db->where('colour_deleted', 'Not_Deleted');
        $rows = $this->db->get('colour_details')->result();

        $existing = array();
        foreach ($rows as $r) {
            $existing[] = $r->colour_name;
        }
        return $existing;
    }
}
