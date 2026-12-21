<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Patient_password_reset_model extends CI_Model
{
    public function credentials($id)
    {
        return $this->db->select('a.*,COALESCE(r.auth_version,0) AS auth_version',false)->from('patient_portal_accounts a')->join('patient_portal_recovery r','r.patient_id=a.patient_id','left')->where('a.patient_id',(int)$id)->get()->row_array();
    }
    public function version($id)
    {
        $row=$this->db->get_where('patient_portal_recovery',array('patient_id'=>(int)$id))->row_array(); return $row?(int)$row['auth_version']:0;
    }
    public function issue($medimine_id,$email)
    {
        $row=$this->db->select('a.patient_id,a.password_hash,p.email')->from('patient_portal_accounts a')->join('patients p','p.id=a.patient_id')->where('a.medimine_id',$medimine_id)->where('LOWER(p.email)',strtolower($email))->where('p.is_active','yes')->get()->row_array();
        if (!$row || !filter_var($row['email'],FILTER_VALIDATE_EMAIL)) { return false; }
        $token=bin2hex(random_bytes(32)); $hash=hash('sha256',$token);
        $ok=$this->db->query('INSERT INTO patient_portal_recovery (patient_id,token_hash,expires_at,email_stamp,password_stamp,auth_version) VALUES (?,?,DATE_ADD(UTC_TIMESTAMP(),INTERVAL 30 MINUTE),?,?,0) ON DUPLICATE KEY UPDATE token_hash=VALUES(token_hash),expires_at=VALUES(expires_at),email_stamp=VALUES(email_stamp),password_stamp=VALUES(password_stamp)',array((int)$row['patient_id'],$hash,hash('sha256',strtolower($row['email'])),hash('sha256',$row['password_hash'])));
        return $ok?array('token'=>$token,'email'=>$row['email']):false;
    }
    public function invalidate($token)
    {
        $this->db->where('token_hash',hash('sha256',$token))->update('patient_portal_recovery',array('token_hash'=>null,'expires_at'=>null,'email_stamp'=>null,'password_stamp'=>null));
    }
    public function valid($token)
    {
        if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D',$token)) { return false; }
        $row=$this->db->query('SELECT r.patient_id,r.email_stamp,r.password_stamp,a.password_hash,p.email FROM patient_portal_recovery r JOIN patient_portal_accounts a ON a.patient_id=r.patient_id JOIN patients p ON p.id=r.patient_id WHERE r.token_hash=? AND r.expires_at>UTC_TIMESTAMP() AND p.is_active=?',array(hash('sha256',$token),'yes'))->row_array();
        return $row && hash_equals($row['email_stamp'],hash('sha256',strtolower($row['email']))) && hash_equals($row['password_stamp'],hash('sha256',$row['password_hash']));
    }
    public function reset($token,$password)
    {
        if (!Patient_registration_model::valid_password($password) || !is_string($token) || !preg_match('/^[a-f0-9]{64}$/D',$token)) { return false; }
        $hash=password_hash($password,PASSWORD_ARGON2ID,array('memory_cost'=>32768,'time_cost'=>3,'threads'=>1)); if (!$hash) { return false; }
        $this->db->trans_begin();
        $row=$this->db->query('SELECT r.patient_id,r.email_stamp,r.password_stamp,a.password_hash,p.email FROM patient_portal_recovery r JOIN patient_portal_accounts a ON a.patient_id=r.patient_id JOIN patients p ON p.id=r.patient_id WHERE r.token_hash=? AND r.expires_at>UTC_TIMESTAMP() AND p.is_active=? FOR UPDATE',array(hash('sha256',$token),'yes'))->row_array();
        if (!$row || !hash_equals($row['email_stamp'],hash('sha256',strtolower($row['email']))) || !hash_equals($row['password_stamp'],hash('sha256',$row['password_hash']))) { $this->db->trans_rollback(); return false; }
        $ok=$this->db->where('patient_id',(int)$row['patient_id'])->update('patient_portal_accounts',array('password_hash'=>$hash));
        $ok=$ok && $this->db->query('UPDATE patient_portal_recovery SET token_hash=NULL,expires_at=NULL,email_stamp=NULL,password_stamp=NULL,auth_version=auth_version+1 WHERE patient_id=?',array((int)$row['patient_id']));
        if (!$ok || !$this->db->trans_status()) { $this->db->trans_rollback(); return false; }
        $this->db->trans_commit(); return true;
    }
}
