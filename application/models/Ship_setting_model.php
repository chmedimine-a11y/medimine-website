<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ship_setting_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all schools
    public function get_all_schools() {
        $this->db->order_by('institute', 'ASC');
        return $this->db->get('ship_school')->result_array();
    }

    // Get school by ID
    public function get_school_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('ship_school');
        return $query->row_array();
    }

    // Save new school
    public function save_school($data) {
        return $this->db->insert('ship_school', $data);
    }

    // Update school
    public function update_school($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('ship_school', $data);
    }

    // Delete school
    public function delete_school($id) {
        $this->db->where('id', $id);
        return $this->db->delete('ship_school');
    }

    // Check if school code exists
    public function check_school_code($school_code, $exclude_id = null) {
        $this->db->where('school_code', $school_code);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $query = $this->db->get('ship_school');
        return $query->num_rows() > 0;
    }

    // Get active schools only
    public function get_active_schools() {
        $this->db->where('status', 'active');
        $this->db->order_by('institute', 'ASC');
        return $this->db->get('ship_school')->result_array();
    }

    // Count total schools
    public function count_schools() {
        return $this->db->count_all('ship_school');
    }
}