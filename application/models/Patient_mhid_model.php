<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Patient_mhid_model extends CI_Model {
    // Preview only. The insert trigger reserves the final ID atomically.
    public function preview($phone='') {
        $digits=preg_replace('/[^0-9]/','',(string)$phone);
        $seed=strlen($digits)>=6 ? (int)substr($digits,-6) : random_int(100000,999999);
        for ($attempt=0;$attempt<1000000;$attempt++,$seed=($seed+1)%1000000) {
            $id=str_pad((string)$seed,6,'0',STR_PAD_LEFT);
            if ($this->db->table_exists('patient_mhid_claims') && $this->db->get_where('patient_mhid_claims',array('medimine_id'=>$id))->num_rows()) continue;
            if (!$this->db->query("SELECT 1 FROM patients WHERE TRIM(medimine_id) REGEXP '^[0-9]+$' AND CAST(TRIM(medimine_id) AS DECIMAL(65,0))=? LIMIT 1",array($seed))->num_rows()) return $id;
        }
        throw new RuntimeException('No six-digit patient IDs available');
    }
}
