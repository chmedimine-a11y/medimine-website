<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Insert_data_model extends CI_Model {

    /**
     * Commit health record to database
     * @return bool
     */
    public function insert_ship_data($data) {
        // Perform the insert
        $query = $this->db->insert('ship_data', $data);
        
        // Return true/false based on query success
        return ($query) ? true : false;
    }

    public function get_recent_records($limit = 5) {
        return $this->db->select('s.*, p.patient_name')
                        ->from('ship_data s')
                        ->join('patients p', 'p.medimine_id = s.medimine_id', 'left')
                        ->order_by('s.create_at', 'DESC')
                        ->limit($limit)
                        ->get()
                        ->result_array();
    }
}