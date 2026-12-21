<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ship_documents_model extends CI_Model {

    public function get_patient_by_medimine($medimine_id) {
        return $this->db
            ->where('medimine_id', $medimine_id)
            ->where('patient_type', 'SHIP')
            ->where('is_active', 'yes')
            ->get('patients')
            ->row();
    }

    public function insert_document($data) {
        return $this->db->insert('ship_patient_history', $data);
    }
}
