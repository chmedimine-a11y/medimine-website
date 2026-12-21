<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Example_model extends CI_Model {

    /* ========= STUDENT LOGIN ========= */
    public function student_login($guardian_mobile, $medimine_id) {
        return $this->db
            ->where('guardian_mobile', $guardian_mobile)
            ->where('medimine_id', $medimine_id)
            ->where('patient_type', 'SHIP')
            ->where('is_active', 'Yes')
            ->get('patients')
            ->row();
    }

    /* ========= PRINCIPAL LOGIN ========= */
    public function principal_login($email, $password) {
        return $this->db
            ->where('email', $email)
            ->where('password', $password)
            ->where('role', 'Principal')
            ->where('status', 'Active')
            ->get('ship_author')
            ->row();
    }
}
