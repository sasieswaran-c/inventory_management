<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Gst_modal extends CI_Model
{

    public function get_all_gsts()
    {
        $this->db->where('gst_deleted', 'Not_Deleted');
        $this->db->order_by('gst_id', 'DESC');
        return $this->db->get('gst_details')->result();
    }

    public function add_gst($data)
    {
        return $this->db->insert('gst_details', $data);
    }

    public function update_gst($id, $data)
    {
        $this->db->where('gst_id', $id);
        return $this->db->update('gst_details', $data);
    }

    public function get_gst_by_id($id)
    {
        $this->db->where('gst_id', $id);
        $this->db->where('gst_deleted', 'Not_Deleted');
        return $this->db->get('gst_details')->row();
    }

    public function get_gst_by_id_any($id)
    {
        $this->db->where('gst_id', $id);
        return $this->db->get('gst_details')->row();
    }

    public function get_gst_by_code($gst)
    {
        $this->db->where('gst', $gst);
        $this->db->where('gst_deleted', 'Not_Deleted');
        return $this->db->get('gst_details')->row();
    }

    public function get_gst_count()
    {
        $this->db->where('gst_deleted', 'Not_Deleted');
        return $this->db->count_all_results('gst_details');
    }

    public function get_available_gsts()
    {
        $this->db->where('gst_available', 'Available');
        $this->db->where('gst_deleted', 'Not_Deleted');
        return $this->db->get('gst_details')->result();
    }
}