<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Staffattendancemodel extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->current_date = $this->setting_model->getDateYmd();
    }

    public function get($id = null)
    {
        $this->db->select("staff.*,staff_attendance.*,staff_roles.role_id")->join("staff", "staff.id = staff_attendance.staff_id")->join("staff_roles", "staff.id = staff_roles.staff_id")->from('staff_attendance');
        $this->db->where("staff.is_active", 1);
        if ($id != null) {
            $this->db->where('staff_attendance.id', $id);
        } else {
            $this->db->order_by('staff_attendance.id');
        }
        $query = $this->db->get();
        if ($id != null) {
            $result = $query->row_array();
        } else {
            $result = $query->result_array();
            if ($this->session->has_userdata('hospitaladmin')) {
                $superadmin_rest = $this->session->userdata['hospitaladmin']['superadmin_restriction'];
                if ($superadmin_rest == 'enabled') {
                    $search     = in_array(7, array_column($result, 'role_id'));
                    $search_key = array_search(7, array_column($result, 'role_id'));
                    if (!empty($search)) {
                        unset($result[$search_key]);
                    }
                }
            }
        }
        return $result;
    }

    public function getUserType()
    {
        $query = $this->db->query("select distinct user_type from staff where is_active = 1");
        return $query->result_array();
    }

    public function searchAttendenceUserType($user_type, $date)
    {   
        $userdata = $this->customlib->getUserData();
        $role_id = $userdata['role_id'];
        $condition = '';
        if ($this->session->has_userdata('hospitaladmin')) {
            $superadmin_rest = $this->session->userdata['hospitaladmin']['superadmin_restriction'];
            if ($superadmin_rest == 'disabled') {              
                $condition = "and roles.id != 7 ";
            }
        }
        $hr_join = " inner join hr_staff_profiles on hr_staff_profiles.staff_id = staff.id and hr_staff_profiles.is_hr_employee = 1 and hr_staff_profiles.employment_category in ('Regular Staff','Employee Doctor','Authority / Management') ";
        if ($user_type == "select") {
            $query = $this->db->query("select staff_attendance.qrcode_attendance,staff_attendance.out_time,staff_attendance.in_time,staff_attendance.id,staff_attendance.biometric_attendence,staff_attendance.biometric_device_data,staff_attendance.staff_attendance_type_id,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.id as role_id,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date,staff.id as staff_id from staff $hr_join left join staff_roles on staff_roles.staff_id = staff.id left join roles on staff_roles.role_id = roles.id left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " where staff.is_active = 1 $condition");
        } else {
            $query = $this->db->query("select staff_attendance.qrcode_attendance,staff_attendance.out_time,staff_attendance.in_time,staff_attendance.staff_attendance_type_id,staff_attendance.biometric_attendence,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,roles.id as role_id,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id from staff $hr_join left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " where roles.name = " . $this->db->escape($user_type) . " and staff.is_active = 1 $condition");
        }
        $result = $query->result_array();
        if ($this->session->has_userdata('hospitaladmin')) {
            $superadmin_rest = $this->session->userdata['hospitaladmin']['superadmin_restriction'];
            if ($superadmin_rest == 'enabled' && $role_id != 7) {
                $search     = in_array(7, array_column($result, 'role_id'));
                $search_key = array_search(7, array_column($result, 'role_id'));
                if (!empty($search)) {
                    unset($result[$search_key]);
                    $result = array_values($result);
                }
            }
        }
        return $result;
    }

    public function findImportStaff($employee_id)
    {
        return $this->db->select('staff.id, staff.employee_id')
            ->from('staff')
            ->join('hr_staff_profiles', "hr_staff_profiles.staff_id = staff.id and hr_staff_profiles.is_hr_employee = 1 and hr_staff_profiles.employment_category in ('Regular Staff','Employee Doctor','Authority / Management')")
            ->where('staff.employee_id', $employee_id)
            ->where('staff.is_active', 1)
            ->get()
            ->row_array();
    }

    /**
     * Get all fingerprint user mappings with staff details
     * Uses hr_fingerprint_user_map table
     */
    public function getFingerprintMappings()
    {
        $query = $this->db->select('hfu.*, s.id as staff_id, s.name, s.surname, s.employee_id, d.department_name')
            ->from('hr_fingerprint_user_map hfu')
            ->join('staff s', 's.id = hfu.staff_id', 'inner')
            ->join('department d', 'd.id = s.department_id', 'left')
            ->order_by('s.name', 'asc')
            ->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Check if a UID already exists in the punches table
     * Uses hr_fingerprint_attendance_punches table
     */
    public function punchExists($uid)
    {
        $this->db->where('uid', $uid);
        $query = $this->db->get('hr_fingerprint_attendance_punches');
        return $query->num_rows() > 0;
    }

    /**
     * Add a fingerprint punch record
     * Uses hr_fingerprint_attendance_punches table
     */
    public function addFingerprintPunch($data)
    {
        // Check if UID already exists
        if ($this->punchExists($data['uid'])) {
            return false;
        }
        
        $this->db->insert('hr_fingerprint_attendance_punches', $data);
        return $this->db->insert_id();
    }

    /**
     * Find staff by fingerprint user ID
     * Uses hr_fingerprint_user_map table
     */
    public function findStaffByUid($fingerprint_user_id)
    {
        $query = $this->db->select('s.id, s.name, s.surname, s.employee_id')
            ->from('hr_fingerprint_user_map hfu')
            ->join('staff s', 's.id = hfu.staff_id', 'inner')
            ->where('hfu.fingerprint_user_id', $fingerprint_user_id)
            ->where('s.is_active', 1)
            ->limit(1)
            ->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->row_array();
        }
        return array();
    }

    /**
     * Save fingerprint user ID mapping for a staff member
     * Uses hr_fingerprint_user_map table
     */
    public function saveFingerprintMapping($staff_id, $fingerprint_user_id)
    {
        // Check if mapping already exists
        $this->db->where('staff_id', $staff_id);
        $query = $this->db->get('hr_fingerprint_user_map');
        
        if ($query && $query->num_rows() > 0) {
            // Update existing mapping
            $this->db->where('staff_id', $staff_id);
            $this->db->update('hr_fingerprint_user_map', array(
                'fingerprint_user_id' => $fingerprint_user_id,
                'updated_at' => date('Y-m-d H:i:s')
            ));
        } else {
            // Insert new mapping
            $this->db->insert('hr_fingerprint_user_map', array(
                'staff_id' => $staff_id,
                'fingerprint_user_id' => $fingerprint_user_id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ));
        }
        return true;
    }

    /**
     * Create attendance record from fingerprint punches for a staff member on a specific date
     * Uses both tables
     */
    public function createAttendanceFromPunches($staff_id, $date)
    {
        // Get all punches for this staff on this date
        $this->db->select('sfp.*');
        $this->db->from('hr_fingerprint_attendance_punches sfp');
        $this->db->join('hr_fingerprint_user_map hfu', 'hfu.fingerprint_user_id = sfp.uid', 'inner');
        $this->db->where('hfu.staff_id', $staff_id);
        $this->db->where('sfp.date', $date);
        $this->db->order_by('sfp.time', 'asc');
        $query = $this->db->get();
        
        if (!$query || $query->num_rows() == 0) {
            return false;
        }
        
        $punches = $query->result_array();

        // Get first punch (in time) and last punch (out time)
        $first_punch = $punches[0];
        $last_punch = end($punches);
        
        $in_time = $first_punch['time'];
        $out_time = (count($punches) > 1) ? $last_punch['time'] : null;

        // Determine attendance type (Present, Late, Absent, etc.)
        $attendance_type_id = $this->getAttendanceType($in_time);

        // Check if attendance record already exists
        $this->db->where('staff_id', $staff_id);
        $this->db->where('date', $date);
        $existing_query = $this->db->get('staff_attendance');
        $existing = $existing_query ? $existing_query->row_array() : array();

        $attendance_data = array(
            'staff_id' => $staff_id,
            'staff_attendance_type_id' => $attendance_type_id,
            'date' => $date,
            'in_time' => $in_time,
            'out_time' => $out_time,
            'remark' => 'Imported from fingerprint device',
            'biometric_attendence' => 1,
            'biometric_device_data' => json_encode(array(
                'source' => 'fingerprint_import',
                'punch_count' => count($punches),
                'first_punch' => $first_punch['timestamp'],
                'last_punch' => $last_punch['timestamp']
            ))
        );

        if (!empty($existing)) {
            // Update existing record
            $attendance_data['id'] = $existing['id'];
            $attendance_data['updated_at'] = date('Y-m-d H:i:s');
            return $this->add($attendance_data);
        } else {
            // Insert new record
            $attendance_data['created_at'] = date('Y-m-d H:i:s');
            return $this->add($attendance_data);
        }
    }

    /**
     * Get attendance type based on in time
     */
    private function getAttendanceType($in_time)
    {
        // Default to Present (ID 1)
        $present_id = 1;
        
        // Check if in_time is after 9:30 AM (example late threshold)
        $threshold = strtotime('09:30:00');
        $in_time_seconds = strtotime($in_time);
        
        if ($in_time_seconds > $threshold) {
            // Try to get Late type ID
            $query = $this->db->where('LOWER(type)', 'late')->get('staff_attendance_type');
            if ($query && $query->num_rows() > 0) {
                $row = $query->row_array();
                return $row['id'];
            }
        }
        
        return $present_id;
    }

    /**
     * Get all staff with their fingerprint mappings for the import page
     */
    public function getStaffWithMappings()
    {
        $query = $this->db->select('s.*, hfu.fingerprint_user_id, d.department_name')
            ->from('staff s')
            ->join('hr_staff_profiles hsp', 'hsp.staff_id = s.id', 'inner')
            ->join('department d', 'd.id = s.department_id', 'left')
            ->join('hr_fingerprint_user_map hfu', 'hfu.staff_id = s.id', 'left')
            ->where('s.is_active', 1)
            ->where('hsp.is_hr_employee', 1)
            ->where_in('hsp.employment_category', array('Regular Staff', 'Employee Doctor', 'Authority / Management'))
            ->order_by('s.name', 'asc')
            ->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Get all staff for the import page (simplified)
     */
    public function getStaffForImport()
    {
        $query = $this->db->select('s.*, d.department_name')
            ->from('staff s')
            ->join('hr_staff_profiles hsp', 'hsp.staff_id = s.id', 'inner')
            ->join('department d', 'd.id = s.department_id', 'left')
            ->where('s.is_active', 1)
            ->where('hsp.is_hr_employee', 1)
            ->where_in('hsp.employment_category', array('Regular Staff', 'Employee Doctor', 'Authority / Management'))
            ->order_by('s.name', 'asc')
            ->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    public function add($data)
    {   
        $this->db->trans_start();
        $this->db->trans_strict(false);
        
        if (isset($data['id']) && $data['id'] != '') {
            $this->db->where('id', $data['id']);
            $this->db->update('staff_attendance', $data);
            $message = UPDATE_RECORD_CONSTANT . " For Staff Attendance id " . $data['id'];
            $action = "Update";
            $record_id = $data['id'];
            $this->log($message, $record_id, $action);
            
            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                return false;
            } else {
                return $record_id;
            }
        } else {
            $this->db->insert('staff_attendance', $data);
            $insert_id = $this->db->insert_id();
            $message = INSERT_RECORD_CONSTANT . " On Staff Attendance id " . $insert_id;
            $action = "Insert";
            $record_id = $insert_id;
            $this->log($message, $record_id, $action);
            
            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                return false;
            }
            return $insert_id;
        }
    }

    public function getStaffAttendanceType()
    {
        $query = $this->db->select('*')->where("is_active", 'yes')->get("staff_attendance_type");
        return $query->result_array();
    }

    public function searchAttendanceReport($user_type, $date)
    {
        if ($user_type == "select") {
            $query = $this->db->query("select staff_attendance.staff_attendance_type_id,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as attendence_id, staff.id as id from staff left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id left join staff_roles on staff_roles.staff_id = staff.id left join roles on staff_roles.role_id = roles.id where staff.is_active = 1");
        } else {
            $query = $this->db->query("select staff_attendance.staff_attendance_type_id,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as attendence_id, staff.id as id from staff  left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id  where roles.name = '" . $user_type . "' and staff.is_active = 1 ");
        }
        return $query->result_array();
    }

    public function attendanceYearCount()
    {
        $query = $this->db->select("distinct year(date) as year")->get("staff_attendance");
        return $query->result_array();
    }

    public function searchStaffattendance($date, $staff_id = 8)
    {
        $query = $this->db->query("select staff_attendance.staff_attendance_type_id,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance.remark,staff.name,staff.surname,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as attendence_id, staff.id as id from staff left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " left join staff_roles on staff_roles.staff_id = staff.id left join roles on staff_roles.role_id = roles.id left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id  where staff.id = '" . $staff_id . "'  ");
        return $query->row_array();
    }    
    
    public function onlineattendence_old($data) 
    {
        $this->db->where('staff_id', $data['staff_id']);
        $this->db->where('date', $data['date']);
        $q = $this->db->get('staff_attendance');
        if ($q->num_rows() == 0) {
            $this->db->insert('staff_attendance', $data);
            return ($this->db->affected_rows() != 1) ? false : true;
        }
        return false;
    }
    
    public function onlineattendence($data, $role_id)
    {
        $status = false;
        $this->db->where('staff_id', $data['staff_id']);
        $this->db->where('date', $data['date']);
        $q = $this->db->get('staff_attendance');
        $time = date('H:i:s');
        if ($q->num_rows() == 0) {
            $attendance_range = $this->staffAttendaceSetting_model->getAttendanceTypeByRole($role_id, $time);
            if ($attendance_range) {
                $data['staff_attendance_type_id'] = $attendance_range->staff_attendence_type_id;
                $data['in_time'] = $time;

                $this->db->insert('staff_attendance', $data);
                $status = 1;
            } else {
                $status = 2;
            }
        } else {
            $return_result = $q->row();
            if (!IsNullOrEmptyString($return_result->in_time) && !IsNullOrEmptyString($return_result->out_time)) {
                $status = 0;
            } else {
                $updateArr = ['out_time' => $time];
                $return_attendance_type = $this->staff_schedule_hours($return_result->staff_id, $return_result->in_time);
                if ($return_attendance_type) {
                    $updateArr['staff_attendance_type_id'] = $return_attendance_type;
                }

                $this->db->where('id', $return_result->id);
                $this->db->update('staff_attendance', $updateArr);
                $status = 1;
            }
        }
        return $status;
    }

    public function staff_schedule_hours($staff_id, $in_time)
    {
        $date = date('Y-m-d');
        $sql = "SELECT staff_roles.role_id,staff_attendence_schedules.staff_attendence_type_id as staff_attendence_schedule_staff_attendence_type_id,staff_attendence_schedules.entry_time_from,staff_attendence_schedules.entry_time_to,staff_attendence_schedules.total_institute_hour FROM `staff` INNER JOIN staff_roles on staff_roles.staff_id=staff.id INNER join staff_attendence_schedules on staff_attendence_schedules.role_id = staff_roles.role_id WHERE staff.id=" . $this->db->escape($staff_id);     

        $current_time = date('H:i:s');
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            $return_attedance_type = false;
            $time_entry_seconds = strtotime("1970-01-01 $in_time UTC");
            $time_current_seconds = strtotime("1970-01-01 $current_time UTC");
            $total_spend_time = $time_current_seconds - $time_entry_seconds;

            $result = $query->result();
            $find_array = array();           

            foreach ($result as $result_key => $result_value) {
                $entry_time_from_seconds = strtotime("1970-01-01 $result_value->entry_time_from UTC");
                $entry_time_to_seconds = strtotime("1970-01-01 $result_value->entry_time_to UTC");

                if ($entry_time_from_seconds <= $time_entry_seconds && $entry_time_to_seconds >= $time_entry_seconds) {
                    $find_array[] = array(
                        'staff_attendence_type_id' => $result_value->staff_attendence_schedule_staff_attendence_type_id,
                        'time_schedule_seconds' => strtotime("1970-01-01 $result_value->total_institute_hour UTC")
                    );
                }
            }
            if (count($find_array) > 1) {
                if ($total_spend_time < $find_array[0]['time_schedule_seconds'] && $total_spend_time > $find_array[1]['time_schedule_seconds']) {
                    $return_attedance_type = $find_array[1]['staff_attendence_type_id'];
                }
            }

            return $return_attedance_type;
        } else {
            return false;
        }
    }    
    
    public function searchAttendenceUserTypeWithMode($user_type, $date, $mode) 
    {
        $condition = '';

        if ($mode == 1) {
            $condition = " and staff_attendance.biometric_attendence= 0 and staff_attendance.qrcode_attendance=0";
        } elseif ($mode == 2) {
            $condition = " and staff_attendance.biometric_attendence= 0 and staff_attendance.qrcode_attendance=1";
        } elseif ($mode == 3) {
            $condition = " and staff_attendance.biometric_attendence= 1 and staff_attendance.qrcode_attendance=0";
        }

        if ($this->session->has_userdata('admin')) {
            $getStaffRole = $this->customlib->getStaffRole();
            $staffrole = json_decode($getStaffRole);       
            $superadmin_visible = $this->customlib->superadmin_visible(); 
            if ($superadmin_visible == 'disabled' && $staffrole->id != 7) {                 
                $condition = " and roles.id != 7";
            } 
        }
        
        if ($user_type == "select") { 
            $query = $this->db->query("select staff_attendance.id,staff_attendance.created_at as attendence_dt, staff_attendance.staff_attendance_type_id,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date,staff.id as staff_id, staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style  from staff left join staff_roles on staff_roles.staff_id = staff.id left join roles on staff_roles.role_id = roles.id left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where staff.is_active = 1 $condition order by staff_attendance.created_at asc");
        } else {
            $query = $this->db->query("select staff_attendance.staff_attendance_type_id,staff_attendance.created_at as attendence_dt,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id ,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = " . $this->db->escape($date) . " left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where roles.name = " . $this->db->escape($user_type) . " and staff.is_active = 1 $condition order by staff_attendance.created_at asc");
        }
        return $query->result_array();
    }
}
?>