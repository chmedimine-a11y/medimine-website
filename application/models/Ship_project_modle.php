<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ship_project_modle extends CI_Model {

    /**
     * Existing Feature: Student Login
     * Uses Medimine ID and Guardian Mobile
     */
    public function login_student($medimine_id, $guardian_mobile) {
        $this->db->where('medimine_id', trim($medimine_id));
        $this->db->where('guardian_mobile', trim($guardian_mobile));
        $this->db->where('patient_type', 'SHIP');
        
        // Handle case-insensitive 'is_active' status
        $this->db->group_start();
            $this->db->where('is_active', 'Yes');
            $this->db->or_where('is_active', 'yes');
            $this->db->or_where('is_active', 'YES');
        $this->db->group_end();
        
        $query = $this->db->get('patients');
        return $query->row_array();
    }

    /**
     * Existing Feature: Principal Login
     * Checks separate 'ship_author' table
     */
    public function login_principal($email, $password) {
        $this->db->where('email', trim($email));
        $this->db->where('password', trim($password)); 
        $this->db->where('role', 'Principal');
        $query = $this->db->get('ship_author');
        return $query->row_array();
    }

    /**
     * NEW Feature: Manager Login
     * Checks 'patients' table for ship_role = 'manager'
     */
    public function login_manager($email, $password) {
        $this->db->where('email', trim($email));
        $this->db->where('password', trim($password));
        $this->db->where('ship_role', 'manager');
        
        // Safety check for active status (optional, based on your student logic)
        $this->db->group_start();
            $this->db->where('is_active', 'Yes');
            $this->db->or_where('is_active', 'yes');
        $this->db->group_end();

        $query = $this->db->get('patients');
        return $query->row_array();
    }
}