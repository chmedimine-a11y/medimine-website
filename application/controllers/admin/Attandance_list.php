<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Attandance_list extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('file');
        $this->config->load("mailsms");
        $this->config->load("payroll");
        $this->load->library('mailsmsconf');
        $this->config_attendance = $this->config->item('attendence');
        $this->staff_attendance   = $this->config->item('staffattendance');        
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
        $this->session->set_userdata('sub_menu', 'admin/attandance_list');
        
        $data['title']      = 'Staff List';
        $data['staff_list'] = $this->getAllStaff();
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/staffattendance/staffattendancelist', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getAllStaff()
    {
        $this->db->select('DISTINCT(s.id), s.*, d.department_name, r.name as role_name', false);
        $this->db->from('staff s');
        $this->db->join('department d', 'd.id = s.department_id', 'left');
        $this->db->join('staff_roles sr', 'sr.staff_id = s.id', 'left');
        $this->db->join('roles r', 'r.id = sr.role_id', 'left');

        // Join with shift_duty_table and regular_duty_table
        $this->db->join('shift_duty_table sdt', 'sdt.staff_id = s.id', 'left');
        $this->db->join('regular_duty_table rdt', 'rdt.staff_id = s.id', 'left');

        // Filter active staff who exist in either duty table
        $this->db->where('s.is_active', 1);
        $this->db->group_start();
            $this->db->where('sdt.staff_id IS NOT NULL');
            $this->db->or_where('rdt.staff_id IS NOT NULL');
        $this->db->group_end();

        $this->db->order_by('s.name', 'asc');
        $query = $this->db->get();
        
        return ($query && $query->num_rows() > 0) ? $query->result_array() : array();
    }

    public function view_staff_attendance($staff_id = null)
    {
        if (!($this->rbac->hasPrivilege('staff_attendance', 'can_view'))) {
            access_denied();
        }
        
        if (empty($staff_id)) {
            show_404();
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/attandance_list');
        
        $data['title']    = 'Staff Attendance Details';
        $data['staff_id'] = $staff_id;
        
        $this->db->where('id', $staff_id);
        $this->db->where('is_active', 1);
        $query = $this->db->get('staff');
        
        $data['staff'] = ($query && $query->num_rows() > 0) ? $query->row_array() : array();
        
        if (empty($data['staff'])) {
            show_404();
        }
        
        // Capture filter selections
        $filter_type    = $this->input->post('filter_type') ? $this->input->post('filter_type') : 'month_year';
        $selected_month = $this->input->post('month') ? sprintf('%02d', $this->input->post('month')) : date('m');
        $selected_year  = $this->input->post('year') ? $this->input->post('year') : date('Y');
        $from_date      = $this->input->post('from_date');
        $to_date        = $this->input->post('to_date');

        if ($filter_type === 'date_range' && !empty($from_date) && !empty($to_date)) {
            $start_date = date('Y-m-d', strtotime($from_date));
            $end_date   = date('Y-m-d', strtotime($to_date));
            
            $month = date('m', strtotime($start_date));
            $year  = date('Y', strtotime($start_date));
        } else {
            $filter_type = 'month_year';
            $month       = $selected_month;
            $year        = $selected_year;

            // 26th of previous month to 25th of selected month logic
            $selected_time = strtotime($year . '-' . $month . '-01');
            $start_date    = date('Y-m-26', strtotime('-1 month', $selected_time));
            $end_date      = date('Y-m-25', $selected_time);
        }
        
        $data['filter_type'] = $filter_type;
        $data['from_date']   = $start_date;
        $data['to_date']     = $end_date;
        $data['month']       = $month;
        $data['year']        = $year;
        $data['monthlist']   = $this->getMonthList();
        $data['yearlist']    = $this->getYearList();
        
        $data['attendance_data']    = $this->getStaffAttendanceData($staff_id, $start_date, $end_date);
        $data['attendance_summary'] = $this->getAttendanceSummary($data['attendance_data']);
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/staffattendance/view_staff_attendance', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Maps staff_id using hr_fingerprint_user_map to pull biometric logs between date range
     * Now with full support for Work From Home status
     */
    public function getStaffAttendanceData($staff_id, $start_date, $end_date)
    {
        // 1. Fetch mapped fingerprint_user_id
        $this->db->select('fingerprint_user_id');
        $this->db->where('staff_id', $staff_id);
        $map_query = $this->db->get('hr_fingerprint_user_map');

        $uid = null;
        if ($map_query && $map_query->num_rows() > 0) {
            $map_row = $map_query->row_array();
            $uid = $map_row['fingerprint_user_id'];
        }

        // 2. Query fingerprint punches between $start_date and $end_date
        $punch_data = array();
        if (!empty($uid)) {
            $this->db->select('date, MIN(time) as entry_time, MAX(time) as exit_time, COUNT(id) as total_punches');
            $this->db->from('hr_fingerprint_attendance_punches');
            $this->db->where('uid', $uid);
            $this->db->where('date >=', $start_date);
            $this->db->where('date <=', $end_date);
            $this->db->group_by('date');
            $this->db->order_by('date', 'asc');
            $punch_query = $this->db->get();

            if ($punch_query && $punch_query->num_rows() > 0) {
                foreach ($punch_query->result_array() as $row) {
                    $punch_data[$row['date']] = $row;
                }
            }
        }

        // 3. Fetch scheduled shifts from shift_duty_table between $start_date and $end_date
        $this->db->where('staff_id', $staff_id);
        $this->db->where('shift_duty_date >=', $start_date);
        $this->db->where('shift_duty_date <=', $end_date);
        $shift_query = $this->db->get('shift_duty_table');
        
        $shift_map = array();
        if ($shift_query && $shift_query->num_rows() > 0) {
            foreach ($shift_query->result_array() as $s_row) {
                $shift_map[$s_row['shift_duty_date']] = $s_row;
            }
        }

        // 4. Fetch regular duty schedule fallback from regular_duty_table between $start_date and $end_date
        $this->db->where('staff_id', $staff_id);
        $this->db->where('regular_duty_date >=', $start_date);
        $this->db->where('regular_duty_date <=', $end_date);
        $regular_query = $this->db->get('regular_duty_table');
        
        $regular_map = array();
        if ($regular_query && $regular_query->num_rows() > 0) {
            foreach ($regular_query->result_array() as $r_row) {
                $regular_map[$r_row['regular_duty_date']] = $r_row;
            }
        }

        // 5. Construct date loop from $start_date to $end_date
        $result = array();
        $current_ts = strtotime($start_date);
        $end_ts     = strtotime($end_date);

        while ($current_ts <= $end_ts) {
            $date = date('Y-m-d', $current_ts);
            
            // Determine duty status from shift or regular table
            if (isset($shift_map[$date])) {
                $shift_entry = $shift_map[$date]['shift_entry_time'];
                $shift_exit  = $shift_map[$date]['shift_exit_time'];
                $duty_status = $shift_map[$date]['duty_status'];
                $source      = 'shift';
            } elseif (isset($regular_map[$date])) {
                $shift_entry = !empty($regular_map[$date]['entry_time']) ? date('h:i A', strtotime($regular_map[$date]['entry_time'])) : '09:00 AM';
                $shift_exit  = !empty($regular_map[$date]['exit_time']) ? date('h:i A', strtotime($regular_map[$date]['exit_time'])) : '05:00 PM';
                $duty_status = $regular_map[$date]['duty_status'];
                $source      = 'regular';
            } else {
                $shift_entry = '09:00 AM';
                $shift_exit  = '05:00 PM';
                $duty_status = 'on_duty';
                $source      = 'none';
            }

            $normalized_status = strtolower(trim(preg_replace('/\s+/', ' ', (string) $duty_status)));

            // Work From Home is paid and excluded from attendance timing checks.
            if ($normalized_status === 'work from home') {
                $entry = isset($punch_data[$date]) ? $punch_data[$date]['entry_time'] : null;
                $exit = isset($punch_data[$date]) && $punch_data[$date]['total_punches'] > 1
                    ? $punch_data[$date]['exit_time']
                    : null;

                $result[$date] = array(
                    'date'             => $date,
                    'entry_time'       => $entry ? date('h:i A', strtotime($entry)) : null,
                    'exit_time'        => $exit ? date('h:i A', strtotime($exit)) : null,
                    'duty_status'      => 'Work From Home',
                    'off_day'          => null,
                    'shift_entry_time' => $shift_entry,
                    'shift_exit_time'  => $shift_exit,
                    'source'           => $source,
                    'is_late'          => false,
                    'early_exit'       => false
                );
            // Check if there are biometric punches for this date
            } elseif (isset($punch_data[$date])) {
                $entry = $punch_data[$date]['entry_time'];
                $exit  = ($punch_data[$date]['total_punches'] > 1) ? $punch_data[$date]['exit_time'] : null;

                $result[$date] = array(
                    'date'             => $date,
                    'entry_time'       => $entry ? date('h:i A', strtotime($entry)) : null,
                    'exit_time'        => $exit ? date('h:i A', strtotime($exit)) : null,
                    'duty_status'      => 'present',
                    'off_day'          => null,
                    'shift_entry_time' => $shift_entry,
                    'shift_exit_time'  => $shift_exit,
                    'source'           => $source,
                    'is_late'          => $this->checkLateEntry($entry, $shift_entry),
                    'early_exit'       => $this->checkEarlyExit($exit, $shift_exit)
                );
            } else {
                // No biometric punch - use duty status from schedule.
                $result[$date] = array(
                    'date'             => $date,
                    'entry_time'       => null,
                    'exit_time'        => null,
                    'duty_status'      => ($duty_status == 'off_day') ? 'off_day' : (($duty_status == 'on_leave') ? 'on_leave' : 'absent'),
                    'off_day'          => null,
                    'shift_entry_time' => $shift_entry,
                    'shift_exit_time'  => $shift_exit,
                    'source'           => $source,
                    'is_late'          => false,
                    'early_exit'       => false
                );
            }

            $current_ts = strtotime('+1 day', $current_ts);
        }

        return $result;
    }

    private function checkLateEntry($actual_entry, $scheduled_entry)
    {
        if (empty($actual_entry) || empty($scheduled_entry) || $scheduled_entry == 'N/A') {
            return false;
        }
        
        $actual    = strtotime($actual_entry);
        $scheduled = strtotime($scheduled_entry);
        
        return ($actual - $scheduled) >= 60; // Count lateness from 60 seconds
    }

    private function checkEarlyExit($actual_exit, $scheduled_exit)
    {
        if (empty($actual_exit) || empty($scheduled_exit) || $scheduled_exit == 'N/A') {
            return false;
        }
        
        $actual    = strtotime($actual_exit);
        $scheduled = strtotime($scheduled_exit);
        
        return ($scheduled - $actual) > 900; // 15-minute grace period
    }

    public function getAttendanceSummary($attendance_data)
    {
        $summary = array(
            'present'         => 0,
            'absent'          => 0,
            'late'            => 0,
            'early_exit'      => 0,
            'missed_punch'    => 0,
            'off_day'         => 0,
            'on_leave'        => 0,
            'work_from_home'  => 0,  // Added Work From Home counter
            'total_days'      => 0
        );
        
        $today = date('Y-m-d');
        
        if (!empty($attendance_data)) {
            foreach ($attendance_data as $date => $data) {
                $summary['total_days']++;
                
                // Check for Work From Home status first
                if ($data['duty_status'] == 'Work From Home') {
                    $summary['work_from_home']++;
                } elseif ($data['duty_status'] == 'off_day') {
                    $summary['off_day']++;
                } elseif ($data['duty_status'] == 'on_leave') {
                    $summary['on_leave']++;
                } elseif (!empty($data['entry_time']) && !empty($data['exit_time'])) {
                    $summary['present']++;
                    
                    if (!empty($data['is_late'])) {
                        $summary['late']++;
                    }
                    if (!empty($data['early_exit'])) {
                        $summary['early_exit']++;
                    }
                } elseif (!empty($data['entry_time']) || !empty($data['exit_time'])) {
                    $summary['missed_punch']++;
                } else {
                    // Count as absent only if the date is not in the future
                    if (strtotime($date) <= strtotime($today)) {
                        $summary['absent']++;
                    }
                }
            }
        }
        
        return $summary;
    }

    public function getMonthList()
    {
        return array(
            '01' => 'January',   '02' => 'February', '03' => 'March',
            '04' => 'April',     '05' => 'May',      '06' => 'June',
            '07' => 'July',      '08' => 'August',   '09' => 'September',
            '10' => 'October',   '11' => 'November', '12' => 'December'
        );
    }

    public function getYearList()
    {
        $current_year = date('Y');
        $years        = array();
        for ($i = $current_year - 5; $i <= $current_year + 1; $i++) {
            $years[$i] = $i;
        }
        return $years;
    }

    /**
     * Handle updating duty status and entry/exit times
     * Now supports Work From Home status
     */
    public function update_duty_status()
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $staff_id        = (int) $this->input->post('staff_id');
            $attendance_date = $this->input->post('attendance_date');
            $duty_status     = $this->input->post('duty_status');
            $entry_time      = $this->input->post('entry_time');
            $exit_time       = $this->input->post('exit_time');

            if (empty($staff_id) || empty($attendance_date)) {
                $this->session->set_flashdata('msg', '<div class="alert alert-danger">Invalid staff ID or date provided.</div>');
                redirect($_SERVER['HTTP_REFERER'] ?? 'admin/attandance_list');
                return;
            }

            // Determine which table to update based on source
            $table_type = $this->input->post('source');
            
            // If source not provided, check both tables
            if (empty($table_type)) {
                // Check regular_duty_table first
                $this->db->where('staff_id', $staff_id);
                $this->db->where('regular_duty_date', $attendance_date);
                $regular_exists = $this->db->get('regular_duty_table')->num_rows() > 0;
                
                if ($regular_exists) {
                    $table_type = 'regular';
                } else {
                    // Check shift_duty_table
                    $this->db->where('staff_id', $staff_id);
                    $this->db->where('shift_duty_date', $attendance_date);
                    $shift_exists = $this->db->get('shift_duty_table')->num_rows() > 0;
                    
                    if ($shift_exists) {
                        $table_type = 'shift';
                    } else {
                        // Default to regular
                        $table_type = 'regular';
                    }
                }
            }

            // Determine table name and date field
            if ($table_type == 'shift') {
                $table_name = 'shift_duty_table';
                $date_field = 'shift_duty_date';
            } else {
                $table_name = 'regular_duty_table';
                $date_field = 'regular_duty_date';
            }

            // Standardize time formatting based on selected status
            $allowed_time_statuses = array('on_duty', 'present', 'Work From Home');
            
            $formatted_entry = (!empty($entry_time) && in_array($duty_status, $allowed_time_statuses)) 
                                ? date('H:i:s', strtotime($entry_time)) 
                                : NULL;
            
            $formatted_exit  = (!empty($exit_time) && in_array($duty_status, $allowed_time_statuses)) 
                                ? date('H:i:s', strtotime($exit_time)) 
                                : NULL;

            // Prepare data based on table type
            if ($table_type == 'shift') {
                $save_data = array(
                    'staff_id'         => $staff_id,
                    'shift_entry_time' => $formatted_entry,
                    'shift_exit_time'  => $formatted_exit,
                    'shift_duty_date'  => $attendance_date,
                    'duty_status'      => $duty_status,
                    'off_day'          => ($duty_status == 'off_day') ? $attendance_date : NULL,
                    'updated_at'       => date('Y-m-d H:i:s')
                );
            } else {
                $save_data = array(
                    'staff_id'    => $staff_id,
                    'entry_time'  => $formatted_entry,
                    'exit_time'   => $formatted_exit,
                    'regular_duty_date' => $attendance_date,
                    'duty_status' => $duty_status,
                    'off_day'     => ($duty_status == 'off_day') ? $attendance_date : NULL,
                    'updated_at'  => date('Y-m-d H:i:s')
                );
            }

            // Check if record exists
            $this->db->where('staff_id', $staff_id);
            $this->db->where($date_field, $attendance_date);
            $query = $this->db->get($table_name);

            if ($query->num_rows() > 0) {
                // Record exists -> Update
                $this->db->where('staff_id', $staff_id);
                $this->db->where($date_field, $attendance_date);
                $success = $this->db->update($table_name, $save_data);
            } else {
                // Record does not exist -> Insert
                // Remove updated_at for insert
                unset($save_data['updated_at']);
                $save_data['created_at'] = date('Y-m-d H:i:s');
                $success = $this->db->insert($table_name, $save_data);
            }

            if ($success) {
                $this->session->set_flashdata('msg', '<div class="alert alert-success">Duty status updated successfully.</div>');
            } else {
                $this->session->set_flashdata('msg', '<div class="alert alert-danger">Failed to update database record.</div>');
            }

            redirect($_SERVER['HTTP_REFERER'] ?? 'admin/attandance_list');
        } else {
            show_404();
        }
    }

    public function ajax_get_attendance()
    {
        if (!($this->rbac->hasPrivilege('staff_attendance', 'can_view'))) {
            echo json_encode(['status' => 'error', 'message' => 'Permission denied']);
            return;
        }

        $staff_id    = $this->input->post('staff_id');
        $filter_type = $this->input->post('filter_type') ? $this->input->post('filter_type') : 'month_year';
        
        if (empty($staff_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing staff ID']);
            return;
        }

        if ($filter_type === 'date_range') {
            $start_date = $this->input->post('from_date');
            $end_date   = $this->input->post('to_date');
        } else {
            $month = $this->input->post('month') ? sprintf('%02d', $this->input->post('month')) : date('m');
            $year  = $this->input->post('year') ? $this->input->post('year') : date('Y');

            $selected_time = strtotime($year . '-' . $month . '-01');
            $start_date    = date('Y-m-26', strtotime('-1 month', $selected_time));
            $end_date      = date('Y-m-25', $selected_time);
        }

        if (empty($start_date) || empty($end_date)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid date range']);
            return;
        }
        
        $data    = $this->getStaffAttendanceData($staff_id, $start_date, $end_date);
        $summary = $this->getAttendanceSummary($data);
        
        echo json_encode([
            'status'  => 'success',
            'data'    => $data,
            'summary' => $summary,
            'range'   => [
                'from' => $start_date,
                'to'   => $end_date
            ]
        ]);
    }
}