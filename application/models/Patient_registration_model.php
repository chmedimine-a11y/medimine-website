<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Patient_registration_model extends CI_Model
{
    public function consume_limit($scope, $value, $limit, $minutes)
    {
        $minutes = max(1, (int) $minutes);
        $key = hash('sha256', $scope . ':' . $value);
        $sql = "INSERT INTO patient_portal_limits (scope, subject_hash, window_started, attempts)
                VALUES (?, ?, UTC_TIMESTAMP(), 1)
                ON DUPLICATE KEY UPDATE
                attempts=IF(window_started < DATE_SUB(UTC_TIMESTAMP(), INTERVAL {$minutes} MINUTE),1,attempts+1),
                window_started=IF(window_started < DATE_SUB(UTC_TIMESTAMP(), INTERVAL {$minutes} MINUTE),UTC_TIMESTAMP(),window_started)";
        if (!$this->db->query($sql, array($scope, $key))) {
            return false;
        }
        $row = $this->db->get_where('patient_portal_limits', array('scope'=>$scope, 'subject_hash'=>$key))->row_array();
        return $row && (int) $row['attempts'] <= $limit;
    }

    public function account($patient_id)
    {
        return $this->db->get_where('patient_portal_accounts', array('patient_id'=>(int)$patient_id))->row_array();
    }

    public static function normalize_phone($value)
    {
        $phone = preg_replace('/[\s()+-]+/', '', $value);
        if (preg_match('/^8801[3-9][0-9]{8}$/', $phone)) {
            $phone = '0' . substr($phone, 3);
        }
        return preg_match('/^01[3-9][0-9]{8}$/', $phone) ? $phone : false;
    }

    public static function valid_name($name)
    {
        return mb_strlen($name)>=2 && mb_strlen($name)<=100
            && preg_match('/^[\p{L}\p{M}\p{N}\p{Zs} .\'\x{2019}()-]+$/u',$name)===1;
    }

    public static function valid_email($email)
    {
        return $email==='' || (strlen($email)<=100 && filter_var($email,FILTER_VALIDATE_EMAIL)
            && strpbrk($email,"<>\"'".chr(96))===false
            && !preg_match('/[\x00-\x20\x7f]/',$email));
    }

    public static function valid_password($password)
    {
        return is_string($password) && mb_strlen($password)>=15 && mb_strlen($password)<=128;
    }

    public function create_account($details, $password)
    {
        if (!self::valid_name($details['patient_name']) || !self::valid_email($details['email'])) {
            return false;
        }
        if (!self::valid_password($password)) { return false; }
        $hash = password_hash($password, PASSWORD_ARGON2ID, array('memory_cost'=>32768, 'time_cost'=>3, 'threads'=>1));
        if (!$hash) {
            return false;
        }
        $phone = $details['mobileno'];
        $variants = array($phone, '880'.substr($phone,1), '+880'.substr($phone,1));
        $this->db->trans_begin();
        // Existing clinical records can only be accessed through their existing login.
        if ($this->db->where_in('mobileno',$variants)->limit(1)->get('patients')->num_rows()
            || $this->db->get_where('patient_portal_accounts',array('phone'=>$phone))->num_rows()) {
            $this->db->trans_rollback();
            return false;
        }
        $id = 'MM-' . strtoupper(bin2hex(random_bytes(8)));
        while ($this->db->get_where('patients',array('medimine_id'=>$id))->num_rows()) {
            $id = 'MM-' . strtoupper(bin2hex(random_bytes(8)));
        }
        // Respect the required fields in the installed clinical schema.
        $patient = array();
        foreach ($this->db->query('SHOW COLUMNS FROM patients')->result_array() as $field) {
            if ($field['Null']==='NO' && $field['Default']===null && strpos($field['Extra'],'auto_increment')===false) {
                if (preg_match('/^(tinyint|smallint|mediumint|int|bigint|decimal|float|double)/',$field['Type'])) {
                    $patient[$field['Field']]=0;
                } elseif (preg_match('/^(datetime|timestamp)/',$field['Type'])) {
                    $patient[$field['Field']]=date('Y-m-d H:i:s');
                } elseif (strpos($field['Type'],'date')===0) {
                    $patient[$field['Field']]=date('Y-m-d');
                } else {
                    $patient[$field['Field']]='';
                }
            }
        }
        $today = new DateTimeImmutable('today',new DateTimeZone('Asia/Dhaka'));
        $birth = new DateTimeImmutable($details['dob'],new DateTimeZone('Asia/Dhaka'));
        $age = $birth->diff($today);
        $patient = array_merge($patient,$details,array(
            'medimine_id'=>$id, 'age'=>$age->y, 'month'=>$age->m, 'day'=>$age->d,
            'as_of_date'=>$today->format('Y-m-d'), 'date_entry'=>date('Y-m-d H:i:s'),
            'is_active'=>'yes', 'is_dead'=>'no', 'is_ipd'=>'no',
            'patient_type'=>'', 'ship_role'=>''
        ));
        if (!$this->db->insert('patients',$patient)) {
            $this->db->trans_rollback();
            return false;
        }
        $patient_id=(int)$this->db->insert_id();
        $saved=$this->db->select('medimine_id')->get_where('patients',array('id'=>$patient_id))->row_array();
        if (!$saved || empty($saved['medimine_id'])) { $this->db->trans_rollback(); return false; }
        $id=$saved['medimine_id'];
        if (!$this->db->insert('patient_portal_accounts',array(
            'patient_id'=>$patient_id, 'medimine_id'=>$id, 'phone'=>$phone,
            'password_hash'=>$hash, 'created_at'=>gmdate('Y-m-d H:i:s')
        )) || !$this->db->trans_status()) {
            $this->db->trans_rollback();
            return false;
        }
        // Native clinic selectors join this table. Its legacy login remains disabled.
        if (!$this->db->insert('users', array(
            'user_id'=>$patient_id, 'username'=>'online-'.$id,
            'password'=>bin2hex(random_bytes(20)), 'role'=>'patient',
            'verification_code'=>'', 'is_active'=>'no'
        )) || !$this->db->trans_status()) {
            $this->db->trans_rollback();
            return false;
        }
        $this->db->trans_commit();
        return array('patient_id'=>$patient_id,'medimine_id'=>$id);
    }
}
