<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ship_patients_model extends CI_Model {

    private $table = 'patients';

    public function __construct() {
        parent::__construct();
    }

    // Get all patients where patient_type = 'SHIP' and is_active = 'yes'
    public function get_all_ship_patients() {
        $query = $this->db->select('*')
                          ->from($this->table)
                          ->where('patient_type', 'SHIP')
                          ->where('is_active', 'yes')
                          ->order_by('id', 'ASC')
                          ->get();
        return $query->result_array();
    }

    // Get single patient details
    public function get_patient($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }
}
