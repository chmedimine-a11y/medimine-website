<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ship_model extends CI_Model {

    /**
     * Save student/patient data
     */
    public function save_student($data)
    {
        // Default values
        $data['is_active']  = 'yes'; // string 'yes'
        $data['lang_id']    = isset($data['lang_id']) ? $data['lang_id'] : 1;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        $this->db->insert('patients', $data);

        return $this->db->affected_rows() > 0;
    }

    /**
     * Get last insert ID
     */
    public function get_insert_id()
    {
        return $this->db->insert_id();
    }

    /**
     * Generate unique 6 digit Medimine ID
     */
    public function generate_medimine_id()
    {
        do {
            $medimine_id = mt_rand(100000, 999999);

            $this->db->where('medimine_id', $medimine_id);
            $query = $this->db->get('patients');

        } while ($query->num_rows() > 0);

        return $medimine_id;
    }
}
