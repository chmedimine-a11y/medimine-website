<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Staffattendance extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('file');
        $this->config->load("mailsms");
        $this->config->load("payroll");
        $this->load->library('mailsmsconf');
        $this->config_attendance = $this->config->item('attendence');
        $this->staff_attendance  = $this->config->item('staffattendance');        
        $this->load->model("staffattendancemodel");
        $this->load->model('staffAttendaceSetting_model');
        $this->load->model('attendencetype_model');
        $this->load->model("staff_model");
        $this->load->model("payroll_model");
        $this->load->model("hr_model");
        $this->sch_setting_detail = $this->setting_model->getSetting();
    }

    public function index()
    {
        if (!($this->rbac->hasPrivilege('staff_attendance', 'can_view'))) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/staffattendance');
        $data['title']        = 'Staff Attendance List';
        $data['title_list']   = 'Staff Attendance List';
        $user_type            = $this->staff_model->getStaffRole();
        $data['classlist']    = $user_type;
        $data['class_id']     = "";
        $data['section_id']   = "";
        $data['date']         = "";
        $user_type_id         = $this->input->post('user_id');
        $data["user_type_id"] = $user_type_id;
        $data['sch_setting'] = $this->setting_model->getHospitalDetail();

        $staff_settings = $this->staffAttendaceSetting_model->getRoleWiseAttendanceSetting($user_type_id);
        $data['staff_settings']   = $staff_settings;       
        
        if (!(isset($user_type_id))) {
            $data['user_type_id'] = 'select';
            $data['date']         = date($this->customlib->getHospitalDateFormat());
            $attendencetypes             = $this->staffattendancemodel->getStaffAttendanceType();
            $data['attendencetypeslist'] = $attendencetypes;
            $data['resultlist']          = $this->staffattendancemodel->searchAttendenceUserType('select', date('Y-m-d'));
            $this->load->view('layout/header', $data);
            $this->load->view('admin/staffattendance/staffattendancelist', $data);
            $this->load->view('layout/footer', $data);

        } else {
            $user_type            = $this->input->post('user_id');
            $date                 = $this->input->post('date');
            $data['user_type_id'] = $user_type_id;
            $data['section_id']   = "";
            $data['date']         = $date;
            $search               = $this->input->post('search');
            $holiday              = $this->input->post('holiday');

            $this->session->set_flashdata('msg', '');
            if ($search == "saveattendence") {              

                $user_type_ary = $this->input->post('patient_session');
                $absent_list   = array();

                foreach ($user_type_ary as $key => $value) {

                    $in_time    =   $this->input->post("in_time_" . $value);
                    $out_time   =   $this->input->post("out_time_" . $value);

                    if(!isset($in_time) || $in_time=="" && !isset($out_time) || $out_time=="" ){
                        $in_time="";
                        $out_time="";
                    }else{
                        $in_time=date('H:i:s', strtotime($this->input->post("in_time_" . $value)));
                        $out_time=date('H:i:s', strtotime($this->input->post("out_time_" . $value)));
                    }

                    $checkForUpdate = $this->input->post('attendendence_id' . $value);
                    if ($checkForUpdate != 0) {
                        if (isset($holiday)) {
                            $arr = array(
                                'id'                       => $checkForUpdate,
                                'staff_id'                 => $value,
                                'staff_attendance_type_id' => 5,
                                'remark'                   => $this->input->post("remark" . $value),
                                'in_time'                  => $in_time,
                                'out_time'                 => $out_time, 
                                'date'                     => $this->customlib->dateFormatToYYYYMMDD($date),
                                'updated_at'               => $this->customlib->dateFormatToYYYYMMDD($date, true),
                            );
                        } else {
                            $arr = array(
                                'id'                       => $checkForUpdate,
                                'staff_id'                 => $value,
                                'staff_attendance_type_id' => $this->input->post('attendencetype' . $value),
                                'remark'                   => $this->input->post("remark" . $value),
                                 'in_time'                  => $in_time,
                                'out_time'                 => $out_time,
                                'date'                     => $this->customlib->dateFormatToYYYYMMDD($date),
                                'updated_at'               => $this->customlib->dateFormatToYYYYMMDD($date, true),
                            );
                        }

                        $insert_id = $this->staffattendancemodel->add($arr);
                    } else {
                        if (isset($holiday)) {
                            $arr = array(
                                'staff_id'                 => $value,
                                'staff_attendance_type_id' => 5,
                                'date'                     => $this->customlib->dateFormatToYYYYMMDD($date),
                                'remark'                   => '',
                                'created_at'               => $this->customlib->dateFormatToYYYYMMDD($date, true),
                            );
                        } else {

                            $arr = array(
                                'staff_id'                 => $value,
                                'staff_attendance_type_id' => $this->input->post('attendencetype' . $value),
                                'date'                     => $this->customlib->dateFormatToYYYYMMDD($date),
                                'remark'                   => $this->input->post("remark" . $value),
                                'in_time'                  => $in_time,
                                'out_time'                 => $out_time,
                                'created_at'               => $this->customlib->dateFormatToYYYYMMDD($date, true),
                            );
                        }

                        $insert_id     = $this->staffattendancemodel->add($arr);
                        $absent_config = $this->config_attendance['absent'];
                        if ($arr['staff_attendance_type_id'] == $absent_config) {
                            $absent_list[] = $value;
                        }
                    }
                }

                $absent_config = $this->config_attendance['absent'];
                if (!empty($absent_list)) {
                    $this->mailsmsconf->mailsms('absent_attendence', $absent_list, $date);
                }

                $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">Success</div>');
                redirect('admin/staffattendance/index');
            }

            $attendencetypes             = $this->staffattendancemodel->getStaffAttendanceType();
            $data['attendencetypeslist'] = $attendencetypes;
            $resultlist                  = $this->staffattendancemodel->searchAttendenceUserType($user_type, $this->customlib->dateFormatToYYYYMMDD($date)); 
            $data['resultlist'] = $resultlist;         

            $this->load->view('layout/header', $data);
            $this->load->view('admin/staffattendance/staffattendancelist', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    public function attendancereport()
    {
        if (!$this->rbac->hasPrivilege('staff_attendance_report', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'reports/human_resource');
        $this->session->set_userdata('subsub_menu', 'reports/human_resource/attendancereport');

        $attendencetypes             = $this->staffattendancemodel->getStaffAttendanceType();
        $data['attendencetypeslist'] = $attendencetypes;
        $staffRole                   = $this->staff_model->getStaffRole();
        $data["role"]                = $staffRole;
        $data['title']               = 'Attendance Report';
        $data['title_list']          = 'Attendance';
        $data['monthlist']           = $this->customlib->geLangMonthList();
        $data['yearlist']            = $this->staffattendancemodel->attendanceYearCount();
        $data['date']                = "";
        $data['month_selected']      = "";
        $data["role_selected"]       = "";
        $role                        = $this->input->post("role");
        $this->form_validation->set_rules('month', 'Month', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/staffattendance/attendancereport', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $resultlist             = array();
            $month                  = $this->input->post('month');
            $searchyear             = $this->input->post('year');
            $data['month_selected'] = $month;
            $data["role_selected"]  = $role;
            $stafflist              = $this->staff_model->getEmployee($role);
            $startMonth             = $this->setting_model->getStartMonth();
            $month_number           = date("m", strtotime($month));
            $year                   = date('Y');
            $num_of_days            = cal_days_in_month(CAL_GREGORIAN, $month_number, $year);
            $attr_result            = array();
            $attendence_array       = array();
            $staff_array         = array();
            $data['no_of_days']     = $num_of_days;
            $date_result            = array();
            $monthAttendance        = array();
            for ($i = 1; $i <= $num_of_days; $i++) {
                $att_date           = $searchyear . "-" . $month_number . "-" . sprintf("%02d", $i);
                $attendence_array[] = $att_date;
                $res                = $this->staffattendancemodel->searchAttendanceReport($role, $att_date);
                $staff_array     = $res;
                $s                  = array();
                foreach ($res as $result_k => $result_v) {
                    $date               = $searchyear . "-" . $month;
                    $newdate            = date('Y-m-d', strtotime($date));
                    $s[$result_v['id']] = $result_v;
                }

                $date_result[$att_date] = $s;
            }

            foreach ($res as $result_k => $result_v) {
                $date              = $searchyear . "-" . $month;
                $newdate           = date('Y-m-d', strtotime($date));
                $monthAttendance[] = $this->monthAttendance($newdate, 1, $result_v['id']);
            }
            $data['monthAttendance'] = $monthAttendance;
            $data['resultlist']      = $date_result;
            if (!empty($searchyear)) {
                $data['attendence_array'] = $attendence_array;
                $data['staff_array']    = $staff_array;
            } else {
                $data['attendence_array'] = array();
                $data['staff_array']    = array();
            }

            $this->load->view('layout/header', $data);
            $this->load->view('admin/staffattendance/attendancereport', $data);
            $this->load->view('layout/footer', $data);
        }
    }

    /**
     * Import page - Main page with Import first then Mapping
     */
    public function import()
    {
        if (!($this->rbac->hasPrivilege('staff_attendance', 'can_add') || $this->rbac->hasPrivilege('staff_attendance', 'can_edit'))) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/staffattendance/import');

        $data['title'] = 'Bulk Attendance Import';
        $data['date'] = date($this->customlib->getHospitalDateFormat());
        
        // Get ALL staff with fingerprint mappings for the mapping section
        $data['staff_list'] = $this->getStaffWithMappings();
        $data['mappings'] = $this->getAllMappings();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/staffattendance/import', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Get all staff with fingerprint mappings - ALL staff members (no HR filter)
     */
    public function getStaffWithMappings()
    {
        $this->db->select('s.*, hfu.fingerprint_user_id, d.department_name');
        $this->db->from('staff s');
        $this->db->join('department d', 'd.id = s.department_id', 'left');
        $this->db->join('hr_fingerprint_user_map hfu', 'hfu.staff_id = s.id', 'left');
        $this->db->where('s.is_active', 1);
        $this->db->order_by('s.name', 'asc');
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Get all mappings
     */
    public function getAllMappings()
    {
        $query = $this->db->select('hfu.*, s.name, s.surname, s.employee_id')
            ->from('hr_fingerprint_user_map hfu')
            ->join('staff s', 's.id = hfu.staff_id', 'inner')
            ->order_by('s.name', 'asc')
            ->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * AJAX: Get staff by search - Search ALL staff members
     */
    public function ajax_search_staff()
    {
        $search = $this->input->post('search');
        
        $this->db->select('s.id, s.name, s.surname, s.employee_id, d.department_name, hfu.fingerprint_user_id');
        $this->db->from('staff s');
        $this->db->join('department d', 'd.id = s.department_id', 'left');
        $this->db->join('hr_fingerprint_user_map hfu', 'hfu.staff_id = s.id', 'left');
        $this->db->where('s.is_active', 1);
        
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('s.name', $search);
            $this->db->or_like('s.surname', $search);
            $this->db->or_like('s.employee_id', $search);
            $this->db->group_end();
        }
        
        $this->db->limit(20);
        $this->db->order_by('s.name', 'asc');
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            echo json_encode(['status' => 'success', 'data' => $query->result_array()]);
        } else {
            echo json_encode(['status' => 'success', 'data' => []]);
        }
    }

    /**
     * AJAX: Save single fingerprint mapping
     */
    public function ajax_save_mapping()
    {
        if (!($this->rbac->hasPrivilege('staff_attendance', 'can_add') || $this->rbac->hasPrivilege('staff_attendance', 'can_edit'))) {
            echo json_encode(['status' => 'error', 'message' => 'Permission denied']);
            return;
        }

        $staff_id = $this->input->post('staff_id');
        $fingerprint_user_id = trim($this->input->post('fingerprint_user_id'));
        
        if (empty($staff_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Staff ID is required']);
            return;
        }
        
        if (empty($fingerprint_user_id)) {
            $this->db->where('staff_id', $staff_id);
            $this->db->delete('hr_fingerprint_user_map');
            echo json_encode(['status' => 'success', 'message' => 'Mapping deleted successfully']);
            return;
        }
        
        // Check if fingerprint_user_id is already mapped to another staff
        $this->db->where('fingerprint_user_id', $fingerprint_user_id);
        if (!empty($staff_id)) {
            $this->db->where('staff_id !=', $staff_id);
        }
        $query = $this->db->get('hr_fingerprint_user_map');
        
        if ($query->num_rows() > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Fingerprint ID is already mapped to another staff member']);
            return;
        }
        
        $this->db->where('staff_id', $staff_id);
        $existing = $this->db->get('hr_fingerprint_user_map')->row_array();
        
        if (!empty($existing)) {
            $this->db->where('staff_id', $staff_id);
            $this->db->update('hr_fingerprint_user_map', array(
                'fingerprint_user_id' => $fingerprint_user_id,
                'updated_at' => date('Y-m-d H:i:s')
            ));
        } else {
            $this->db->insert('hr_fingerprint_user_map', array(
                'staff_id' => $staff_id,
                'fingerprint_user_id' => $fingerprint_user_id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ));
        }
        
        echo json_encode(['status' => 'success', 'message' => 'Mapping saved successfully']);
    }

    /**
     * AJAX: Delete mapping
     */
    public function ajax_delete_mapping()
    {
        if (!($this->rbac->hasPrivilege('staff_attendance', 'can_add') || $this->rbac->hasPrivilege('staff_attendance', 'can_edit'))) {
            echo json_encode(['status' => 'error', 'message' => 'Permission denied']);
            return;
        }

        $staff_id = $this->input->post('staff_id');
        
        if (empty($staff_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Staff ID is required']);
            return;
        }
        
        $this->db->where('staff_id', $staff_id);
        $this->db->delete('hr_fingerprint_user_map');
        
        echo json_encode(['status' => 'success', 'message' => 'Mapping deleted successfully']);
    }

    /**
     * Step 1: Upload CSV and calculate lines
     */
    public function init_import()
    {
        if (!isset($_FILES['attendance_file']) || $_FILES['attendance_file']['error'] != UPLOAD_ERR_OK) {
            $error_msg = isset($_FILES['attendance_file']) ? $this->getUploadErrorMessage($_FILES['attendance_file']['error']) : 'No file uploaded.';
            echo json_encode(['status' => 'error', 'message' => 'File upload failed: ' . $error_msg]);
            return;
        }

        $file_ext = strtolower(pathinfo($_FILES['attendance_file']['name'], PATHINFO_EXTENSION));
        if (!in_array($file_ext, ['csv', 'xls', 'xlsx'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Only CSV, XLS and XLSX files are allowed.'
            ]);
            return;
        }

        $temp_dir = FCPATH . 'uploads/temp_imports/';
        if (!is_dir($temp_dir)) {
            if (!mkdir($temp_dir, 0777, true)) {
                echo json_encode(['status' => 'error', 'message' => 'Unable to create temporary directory.']);
                return;
            }
        }

        $admin_id = $this->session->userdata('admin') ? $this->session->userdata('admin')['id'] : '0';
        $temp_filename = 'import_' . $admin_id . '_' . time() . '.csv';
        $target_path = $temp_dir . $temp_filename;

        if (!move_uploaded_file($_FILES['attendance_file']['tmp_name'], $target_path)) {
            echo json_encode(['status' => 'error', 'message' => 'Failed to save uploaded file.']);
            return;
        }

        $line_count = 0;
        $handle = fopen($target_path, "r");
        if ($handle) {
            while (fgetcsv($handle) !== false) {
                $line_count++;
            }
            fclose($handle);
        }

        if ($line_count <= 1) {
            @unlink($target_path);
            echo json_encode(['status' => 'error', 'message' => 'CSV file is empty or contains only headers.']);
            return;
        }

        echo json_encode([
            'status' => 'success',
            'temp_file' => $temp_filename,
            'total_rows' => $line_count - 1
        ]);
    }

    private function getUploadErrorMessage($error_code)
    {
        $upload_errors = array(
            UPLOAD_ERR_INI_SIZE   => 'The uploaded file exceeds the upload_max_filesize directive in php.ini.',
            UPLOAD_ERR_FORM_SIZE  => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form.',
            UPLOAD_ERR_PARTIAL    => 'The uploaded file was only partially uploaded.',
            UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
            UPLOAD_ERR_EXTENSION  => 'A PHP extension stopped the file upload.',
        );
        return isset($upload_errors[$error_code]) ? $upload_errors[$error_code] : 'Unknown upload error.';
    }

    /**
     * Step 2: Process import batch
     */
    public function process_import_batch()
    {
        $temp_file = $this->input->post('temp_file');
        $start_row = (int)$this->input->post('start_row'); 
        $batch_size = (int)$this->input->post('batch_size');
        $default_date = $this->input->post('date') ? $this->customlib->dateFormatToYYYYMMDD($this->input->post('date')) : date('Y-m-d');

        $file_path = FCPATH . 'uploads/temp_imports/' . basename($temp_file);
        if (!file_exists($file_path)) {
            echo json_encode(['status' => 'error', 'message' => 'Temporary file not found.']);
            return;
        }

        $handle = fopen($file_path, 'r');
        $header = fgetcsv($handle);
        
        $map = array();
        foreach ($header as $index => $name) {
            $key = strtolower(trim($name));
            $key = str_replace(array(' ', '-', '/'), '_', $key);
            $map[$key] = $index;
        }

        $current_row = 1;
        while ($current_row < $start_row && fgetcsv($handle) !== false) {
            $current_row++;
        }

        $imported = 0;
        $skipped = 0;
        $errors = array();
        $processed_in_batch = 0;

        while ($processed_in_batch < $batch_size && ($line = fgetcsv($handle)) !== false) {
            $processed_in_batch++;
            $current_row++;
            
            $uid = $this->csvValue($line, $map, array('uid', 'user_id', 'userid', 'finger_user_id', 'fingerprint_user_id', 'pin', 'code'));
            if ($uid == '') {
                $skipped++;
                $errors[] = 'Row ' . $current_row . ': Missing UID.';
                continue;
            }

            $timestamp = $this->csvValue($line, $map, array('timestamp', 'datetime', 'date_time'));
            $row_date = $this->csvValue($line, $map, array('date', 'attendance_date'));
            $row_time = $this->csvValue($line, $map, array('time', 'punch_time'));
            
            if ($timestamp == '') {
                if ($row_date != '' && $row_time != '') {
                    $timestamp = $row_date . ' ' . $row_time;
                } elseif ($row_date != '') {
                    $timestamp = $row_date . ' 00:00:00';
                } elseif ($row_time != '') {
                    $timestamp = $default_date . ' ' . $row_time;
                } else {
                    $timestamp = $default_date . ' 00:00:00';
                }
            }

            $parsed_timestamp = strtotime($timestamp);
            if ($parsed_timestamp === false) {
                $skipped++;
                $errors[] = 'Row ' . $current_row . ': Invalid timestamp format: ' . $timestamp;
                continue;
            }

            $attendance_date = date('Y-m-d', $parsed_timestamp);
            $attendance_time = date('H:i:s', $parsed_timestamp);
            
            $status = $this->csvValue($line, $map, array('status'));
            $punch = $this->csvValue($line, $map, array('punch'));

            // Check for duplicate
            $this->db->where('uid', $uid);
            $this->db->where('date', $attendance_date);
            $this->db->where('time', $attendance_time);
            $query = $this->db->get('hr_fingerprint_attendance_punches');
            
            if ($query->num_rows() > 0) {
                $skipped++;
                continue;
            }

            $punch_data = array(
                'uid' => $uid,
                'timestamp' => date('Y-m-d H:i:s', $parsed_timestamp),
                'date' => $attendance_date,
                'time' => $attendance_time,
                'status' => $status,
                'punch' => $punch
            );

            if ($this->db->insert('hr_fingerprint_attendance_punches', $punch_data)) {
                $imported++;
            } else {
                $skipped++;
                $errors[] = 'Row ' . $current_row . ': Failed to insert punch record.';
            }
        }
        fclose($handle);

        echo json_encode([
            'status' => 'success',
            'imported' => $imported,
            'skipped' => $skipped,
            'errors' => array_slice($errors, 0, 20)
        ]);
    }

    /**
     * Step 3: Clean up temp file
     */
    public function finalize_import()
    {
        $temp_file = $this->input->post('temp_file');
        $file_path = FCPATH . 'uploads/temp_imports/' . basename($temp_file);
        
        if (file_exists($file_path)) {
            @unlink($file_path);
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Import completed successfully.'
        ]);
    }

    private function csvValue($line, $map, $keys)
    {
        foreach ($keys as $key) {
            if (isset($map[$key]) && isset($line[$map[$key]])) {
                return trim($line[$map[$key]]);
            }
        }
        return '';
    }

    public function monthAttendance($st_month, $no_of_months, $emp)
    {
        $record = array();
        $r      = array();
        $month  = date('m', strtotime($st_month));
        $year   = date('Y', strtotime($st_month));
        foreach ($this->staff_attendance as $att_key => $att_value) {
            $s           = $this->payroll_model->count_attendance_obj($month, $year, $emp, $att_value);
            $r[$att_key] = $s;
        }

        $record[$emp] = $r;
        return $record;
    }

    public function profileattendance()
    {
        $monthlist             = $this->customlib->getMonthDropdown();
        $startMonth            = $this->setting_model->getStartMonth();
        $data["monthlist"]     = $monthlist;
        $data['yearlist']      = $this->staffattendancemodel->attendanceYearCount();
        $staffRole             = $this->staff_model->getStaffRole();
        $data["role"]          = $staffRole;
        $data["role_selected"] = "";
        $j                     = 0;
        for ($i = 1; $i <= 31; $i++) {
            $att_date           = sprintf("%02d", $i);
            $attendence_array[] = $att_date;
            foreach ($monthlist as $key => $value) {
                $datemonth       = date("m", strtotime($value));
                $att_dates       = date("Y") . "-" . $datemonth . "-" . sprintf("%02d", $i);
                $date_array[]    = $att_dates;
                $res[$att_dates] = $this->staffattendancemodel->searchStaffattendance($att_dates, $staff_id = 8);
            }

            $j++;
        }

        $data["resultlist"]       = $res;
        $data["attendence_array"] = $attendence_array;
        $data["date_array"]       = $date_array;
        $this->load->view("layout/header");
        $this->load->view("admin/staff/staffattendance", $data);
        $this->load->view("layout/footer");
    }
    
    public function staffdaywiseattendancereport()
    {
        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'reports/human_resource');
        $this->session->set_userdata('subsub_menu', 'reports/human_resource/staffdaywiseattendancereport');
        
        $data['sch_setting'] = $this->sch_setting_detail;
        $attendencetypes             = $this->staffattendancemodel->getStaffAttendanceType();
        $data['attendencetypeslist'] = $attendencetypes;
        $staffRole                   = $this->staff_model->getStaffRole();
        $data["role"]                = $staffRole;
        $data["role_selected"]       = "";
        $this->form_validation->set_rules('date', 'Date', 'trim|required|xss_clean');
        
        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header', $data);
            $this->load->view('admin/staffattendance/staffdaywiseattendancereport', $data);
            $this->load->view('layout/footer', $data);
        } else {            
            $resultlist             = array();
            $role                  = $this->input->post('role');
            $date                  = $this->input->post('date');
            $attendance_mode                  = $this->input->post('attendance_mode');
            $data['role_selected']       = $role;
            $data['date_selected'] = $date;
            $resultlist                  = $this->staffattendancemodel->searchAttendenceUserTypeWithMode($role, date('Y-m-d', $this->customlib->datetostrtotime($date)),$attendance_mode);
            $data['resultlist']          = $resultlist;

            $this->load->view('layout/header', $data);
            $this->load->view('admin/staffattendance/staffdaywiseattendancereport', $data);
            $this->load->view('layout/footer', $data);
        }
    }
}
?>