<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Mediminer_registration_model extends CI_Model
{
    public static function positions()
    {
        return array('Doctor','Nurse','Manager','Medical Officer','Pharmacist','Pathologist','Radiologist','Receptionist','Accountant','Technician','Administrative staff','Support staff','Other staff');
    }
    public function create_request($data)
    {
        if (!Patient_registration_model::valid_name($data['full_name']) || !$data['email'] || !Patient_registration_model::valid_email($data['email']) || !Patient_registration_model::normalize_phone($data['mobile']) || !in_array($data['position'],self::positions(),true)) { return false; }
        if ($data['department']!=='' && !Patient_registration_model::valid_name($data['department'])) { return false; }
        $data['reference']='MDR-'.strtoupper(bin2hex(random_bytes(8)));
        $data['created_at']=gmdate('Y-m-d H:i:s'); $data['status']='Pending';
        if (!$this->db->insert('mediminer_registration_requests',$data)) { return false; }
        return array('id'=>$this->db->insert_id(),'reference'=>$data['reference']);
    }
}
