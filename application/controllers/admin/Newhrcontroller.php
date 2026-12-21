<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Newhrcontroller extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->library('upload');
        $this->load->helper('url');
        $this->load->helper('date');
        $this->load->helper('form');
        
        // Check if tables exist, if not create them
        $this->checkTables();
    }

    /**
     * Check and create tables if they don't exist
     */
    private function checkTables()
    {
        // Check regular_duty_table
        if (!$this->db->table_exists('regular_duty_table')) {
            $this->createRegularDutyTable();
        }
        
        // Check shift_duty_table
        if (!$this->db->table_exists('shift_duty_table')) {
            $this->createShiftDutyTable();
        }
        
        // Check activities_log_hr
        if (!$this->db->table_exists('activities_log_hr')) {
            $this->createActivitiesLogTable();
        }
    }

    /**
     * Create Regular Duty Table with VARCHAR for time
     */
    private function createRegularDutyTable()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS `regular_duty_table` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `staff_id` INT(11) NOT NULL,
            `entry_time` VARCHAR(20) NULL,
            `exit_time` VARCHAR(20) NULL,
            `regular_duty_date` DATE NOT NULL,
            `duty_status` ENUM('on_duty', 'off_day') NOT NULL DEFAULT 'on_duty',
            `off_day` DATE NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");
    }

    /**
     * Create Shift Duty Table with VARCHAR for time
     */
    private function createShiftDutyTable()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS `shift_duty_table` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `staff_id` INT(11) NOT NULL,
            `entry_time` VARCHAR(20) NULL,
            `exit_time` VARCHAR(20) NULL,
            `shift_entry_time` VARCHAR(20) NULL,
            `shift_exit_time` VARCHAR(20) NULL,
            `duty_status` ENUM('on_duty', 'off_day') NOT NULL DEFAULT 'on_duty',
            `off_day` DATE NULL,
            `shift_duty_date` DATE NOT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");
    }

    /**
     * Create Activities Log Table
     */
    private function createActivitiesLogTable()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS `activities_log_hr` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `action` TEXT NOT NULL,
            `created_by` INT(11) DEFAULT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");
    }

    /**
     * Duty Roster Main View Page
     */
    public function duty_roster()
    {
        $this->session->set_userdata('top_menu', 'hr_management');
        $this->session->set_userdata('sub_menu', 'hr_management/duty_roster');

        $data['title'] = 'Duty Roster Management';

        // Fetch active staff members safely for dropdowns
        $staff_query = $this->db->select('id, name, surname, employee_id, role, department, email')
                                ->from('staff')
                                ->where('is_active', 1)
                                ->order_by('name', 'ASC')
                                ->get();
        $data['staff_list'] = ($staff_query && $staff_query->num_rows() > 0) ? $staff_query->result_array() : [];

        // Get total counts for stats
        $data['regular_total'] = $this->db->count_all('regular_duty_table');
        $data['shift_total'] = $this->db->count_all('shift_duty_table');
        $data['log_count'] = $this->db->count_all('activities_log_hr');

        // Fetch Recent Activity Logs (only 5 for dashboard)
        $activity_query = $this->db->order_by('id', 'DESC')->limit(5)->get('activities_log_hr');
        $data['recent_activities'] = ($activity_query && $activity_query->num_rows() > 0) ? $activity_query->result_array() : [];

        // Get submitted data for display
        $data['submitted_data'] = $this->session->flashdata('submitted_data') ?: [];

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr_management/duty_roster', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * View All Duties (Regular + Shift Combined) with Pagination
     */
    public function view_duties()
    {
        $this->session->set_userdata('top_menu', 'hr_management');
        $this->session->set_userdata('sub_menu', 'hr_management/view_duties');

        $data['title'] = 'All Duty Records';

        // Filter Inputs
        $staff_id       = $this->input->get('staff_id');
        $duty_type      = $this->input->get('duty_type');
        $duty_date_from = $this->input->get('duty_date_from');
        $duty_date_to   = $this->input->get('duty_date_to');

        // Pagination
        $per_page = 50;
        $page     = $this->input->get('page') ? max(1, (int)$this->input->get('page')) : 1;
        $offset   = ($page - 1) * $per_page;

        // Fetch Combined Data
        $duties_data = $this->getCombinedDuties($staff_id, $duty_type, $duty_date_from, $duty_date_to, $per_page, $offset);
        $data['duties']        = $duties_data['data'];
        $data['total']         = $duties_data['total'];
        $data['page']          = $page;
        $data['per_page']      = $per_page;
        $data['total_pages']   = ($data['total'] > 0) ? ceil($data['total'] / $per_page) : 1;
        
        // Also pass staff list for filter dropdown
        $staff_query = $this->db->select('id, name, surname, employee_id, role')
                                ->from('staff')
                                ->where('is_active', 1)
                                ->order_by('name', 'ASC')
                                ->get();
        $data['staff_list'] = ($staff_query && $staff_query->num_rows() > 0) ? $staff_query->result_array() : [];

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr_management/view_duties', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Helper: Fetch Combined Duties (Regular + Shift) with Pagination
     */
    private function getCombinedDuties($staff_id, $duty_type, $from, $to, $limit, $offset)
    {
        try {
            $regular_data = [];
            $shift_data = [];
            $total = 0;

            // Fetch Regular Duties
            if (empty($duty_type) || $duty_type == 'regular') {
                if ($this->db->table_exists('regular_duty_table')) {
                    $this->db->select('regular_duty_table.*, 
                                       CONCAT(IFNULL(staff.name, ""), " ", IFNULL(staff.surname, "")) as staff_name, 
                                       staff.employee_id, 
                                       staff.role,
                                       "regular" as duty_type');
                    $this->db->from('regular_duty_table');
                    $this->db->join('staff', 'staff.id = regular_duty_table.staff_id', 'left');

                    if (!empty($staff_id)) {
                        $this->db->where('regular_duty_table.staff_id', $staff_id);
                    }
                    if (!empty($from)) {
                        $this->db->where('regular_duty_table.regular_duty_date >=', $from);
                    }
                    if (!empty($to)) {
                        $this->db->where('regular_duty_table.regular_duty_date <=', $to);
                    }

                    $regular_query = $this->db->get();
                    $regular_data = ($regular_query && $regular_query->num_rows() > 0) ? $regular_query->result_array() : [];
                }
            }

            // Fetch Shift Duties
            if (empty($duty_type) || $duty_type == 'shift') {
                if ($this->db->table_exists('shift_duty_table')) {
                    $this->db->select('shift_duty_table.*, 
                                       CONCAT(IFNULL(staff.name, ""), " ", IFNULL(staff.surname, "")) as staff_name, 
                                       staff.employee_id, 
                                       staff.role,
                                       "shift" as duty_type');
                    $this->db->from('shift_duty_table');
                    $this->db->join('staff', 'staff.id = shift_duty_table.staff_id', 'left');

                    if (!empty($staff_id)) {
                        $this->db->where('shift_duty_table.staff_id', $staff_id);
                    }
                    if (!empty($from)) {
                        $this->db->where('shift_duty_table.shift_duty_date >=', $from);
                    }
                    if (!empty($to)) {
                        $this->db->where('shift_duty_table.shift_duty_date <=', $to);
                    }

                    $shift_query = $this->db->get();
                    $shift_data = ($shift_query && $shift_query->num_rows() > 0) ? $shift_query->result_array() : [];
                }
            }

            // Combine and sort by date
            $combined = array_merge($regular_data, $shift_data);
            
            // Sort by date descending
            usort($combined, function($a, $b) {
                $date_a = isset($a['regular_duty_date']) ? $a['regular_duty_date'] : $a['shift_duty_date'];
                $date_b = isset($b['regular_duty_date']) ? $b['regular_duty_date'] : $b['shift_duty_date'];
                return strtotime($date_b) - strtotime($date_a);
            });

            $total = count($combined);
            
            // Apply pagination
            $data = array_slice($combined, $offset, $limit);

            return ['data' => $data, 'total' => $total];
        } catch (Exception $e) {
            log_message('error', 'Error in getCombinedDuties: ' . $e->getMessage());
            return ['data' => [], 'total' => 0];
        }
    }

    /**
     * View Regular Duties with Pagination
     */
    public function view_regular_duties()
    {
        $this->session->set_userdata('top_menu', 'hr_management');
        $this->session->set_userdata('sub_menu', 'hr_management/view_regular_duties');

        $data['title'] = 'Regular Duty List';

        // Filter Inputs
        $staff_id       = $this->input->get('staff_id');
        $duty_date_from = $this->input->get('duty_date_from');
        $duty_date_to   = $this->input->get('duty_date_to');

        // Pagination
        $per_page = 50;
        $page     = $this->input->get('page') ? max(1, (int)$this->input->get('page')) : 1;
        $offset   = ($page - 1) * $per_page;

        // Fetch Data
        $regular_data = $this->getRegularDuties($staff_id, $duty_date_from, $duty_date_to, $per_page, $offset);
        $data['regular_duties'] = $regular_data['data'];
        $data['total']          = $regular_data['total'];
        $data['page']           = $page;
        $data['per_page']       = $per_page;
        $data['total_pages']    = ($data['total'] > 0) ? ceil($data['total'] / $per_page) : 1;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr_management/view_regular_duties', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * View Shift Duties with Pagination
     */
    public function view_shift_duties()
    {
        $this->session->set_userdata('top_menu', 'hr_management');
        $this->session->set_userdata('sub_menu', 'hr_management/view_shift_duties');

        $data['title'] = 'Shift Duty List';

        // Filter Inputs
        $staff_id       = $this->input->get('staff_id');
        $duty_date_from = $this->input->get('duty_date_from');
        $duty_date_to   = $this->input->get('duty_date_to');

        // Pagination
        $per_page = 50;
        $page     = $this->input->get('page') ? max(1, (int)$this->input->get('page')) : 1;
        $offset   = ($page - 1) * $per_page;

        // Fetch Data
        $shift_data = $this->getShiftDuties($staff_id, $duty_date_from, $duty_date_to, $per_page, $offset);
        $data['shift_duties'] = $shift_data['data'];
        $data['total']        = $shift_data['total'];
        $data['page']         = $page;
        $data['per_page']     = $per_page;
        $data['total_pages']  = ($data['total'] > 0) ? ceil($data['total'] / $per_page) : 1;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr_management/view_shift_duties', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * View All Activities with Pagination
     */
    public function view_activities()
    {
        $this->session->set_userdata('top_menu', 'hr_management');
        $this->session->set_userdata('sub_menu', 'hr_management/view_activities');

        $data['title'] = 'Activity Logs';

        // Filter Inputs
        $from_date = $this->input->get('from_date');
        $to_date   = $this->input->get('to_date');

        // Pagination
        $per_page = 50;
        $page     = $this->input->get('page') ? max(1, (int)$this->input->get('page')) : 1;
        $offset   = ($page - 1) * $per_page;

        try {
            // Get total count
            $this->db->from('activities_log_hr');
            if (!empty($from_date)) {
                $this->db->where('DATE(created_at) >=', $from_date);
            }
            if (!empty($to_date)) {
                $this->db->where('DATE(created_at) <=', $to_date);
            }
            $total = $this->db->count_all_results();

            // Get data
            $this->db->select('*');
            $this->db->from('activities_log_hr');
            if (!empty($from_date)) {
                $this->db->where('DATE(created_at) >=', $from_date);
            }
            if (!empty($to_date)) {
                $this->db->where('DATE(created_at) <=', $to_date);
            }
            $this->db->order_by('id', 'DESC');
            $this->db->limit($per_page, $offset);
            $query = $this->db->get();
            $data['activities'] = ($query && $query->num_rows() > 0) ? $query->result_array() : [];
            $data['total'] = $total;
        } catch (Exception $e) {
            log_message('error', 'Error in view_activities: ' . $e->getMessage());
            $data['activities'] = [];
            $data['total'] = 0;
        }

        $data['page']        = $page;
        $data['per_page']    = $per_page;
        $data['total_pages'] = ($data['total'] > 0) ? ceil($data['total'] / $per_page) : 1;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr_management/view_activities', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Helper: Fetch Regular Duties Safely with Pagination
     */
    private function getRegularDuties($staff_id, $from, $to, $limit, $offset)
    {
        try {
            // Check if table exists
            if (!$this->db->table_exists('regular_duty_table')) {
                return ['data' => [], 'total' => 0];
            }

            // Get total count
            $this->db->from('regular_duty_table');
            if (!empty($staff_id)) {
                $this->db->where('staff_id', $staff_id);
            }
            if (!empty($from)) {
                $this->db->where('regular_duty_date >=', $from);
            }
            if (!empty($to)) {
                $this->db->where('regular_duty_date <=', $to);
            }
            $total = $this->db->count_all_results();

            // Get data with pagination
            $this->db->select('regular_duty_table.*, CONCAT(IFNULL(staff.name, ""), " ", IFNULL(staff.surname, "")) as staff_name, staff.employee_id, staff.role');
            $this->db->from('regular_duty_table');
            $this->db->join('staff', 'staff.id = regular_duty_table.staff_id', 'left');

            if (!empty($staff_id)) {
                $this->db->where('regular_duty_table.staff_id', $staff_id);
            }
            if (!empty($from)) {
                $this->db->where('regular_duty_table.regular_duty_date >=', $from);
            }
            if (!empty($to)) {
                $this->db->where('regular_duty_table.regular_duty_date <=', $to);
            }

            $this->db->order_by('regular_duty_table.regular_duty_date', 'DESC');
            $this->db->limit($limit, $offset);

            $query = $this->db->get();
            $data = ($query && $query->num_rows() > 0) ? $query->result_array() : [];
            
            return ['data' => $data, 'total' => $total];
        } catch (Exception $e) {
            log_message('error', 'Error in getRegularDuties: ' . $e->getMessage());
            return ['data' => [], 'total' => 0];
        }
    }

    /**
     * Helper: Fetch Shift Duties Safely with Pagination
     */
    private function getShiftDuties($staff_id, $from, $to, $limit, $offset)
    {
        try {
            // Check if table exists
            if (!$this->db->table_exists('shift_duty_table')) {
                return ['data' => [], 'total' => 0];
            }

            // Get total count
            $this->db->from('shift_duty_table');
            if (!empty($staff_id)) {
                $this->db->where('staff_id', $staff_id);
            }
            if (!empty($from)) {
                $this->db->where('shift_duty_date >=', $from);
            }
            if (!empty($to)) {
                $this->db->where('shift_duty_date <=', $to);
            }
            $total = $this->db->count_all_results();

            // Get data with pagination
            $this->db->select('shift_duty_table.*, CONCAT(IFNULL(staff.name, ""), " ", IFNULL(staff.surname, "")) as staff_name, staff.employee_id, staff.role');
            $this->db->from('shift_duty_table');
            $this->db->join('staff', 'staff.id = shift_duty_table.staff_id', 'left');

            if (!empty($staff_id)) {
                $this->db->where('shift_duty_table.staff_id', $staff_id);
            }
            if (!empty($from)) {
                $this->db->where('shift_duty_table.shift_duty_date >=', $from);
            }
            if (!empty($to)) {
                $this->db->where('shift_duty_table.shift_duty_date <=', $to);
            }

            $this->db->order_by('shift_duty_table.shift_duty_date', 'DESC');
            $this->db->limit($limit, $offset);

            $query = $this->db->get();
            $data = ($query && $query->num_rows() > 0) ? $query->result_array() : [];
            
            return ['data' => $data, 'total' => $total];
        } catch (Exception $e) {
            log_message('error', 'Error in getShiftDuties: ' . $e->getMessage());
            return ['data' => [], 'total' => 0];
        }
    }

    /**
     * Save Regular Duty Entry (Multiple Staff & Multiple Dates)
     */
    public function save_regular_duty()
    {
        $staff_ids = $this->input->post('staff_ids');
        $date_range = $this->input->post('date_range');
        $entry_time = $this->input->post('entry_time');
        $exit_time = $this->input->post('exit_time');
        $duty_status = $this->input->post('duty_status') ?: 'on_duty';
        $off_day_date = $this->input->post('off_day_date');

        if (empty($staff_ids) || empty($date_range)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Please select staff and date range.</div>');
            redirect('admin/newhrcontroller/duty_roster');
            return;
        }

        // If on_duty, require entry and exit times
        if ($duty_status == 'on_duty') {
            if (empty($entry_time) || empty($exit_time)) {
                $this->session->set_flashdata('msg', '<div class="alert alert-danger">Please select entry time and exit time for On Duty.</div>');
                redirect('admin/newhrcontroller/duty_roster');
                return;
            }
        }

        // Parse date range
        $dates = explode(' to ', $date_range);
        if (count($dates) != 2) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Invalid date range format.</div>');
            redirect('admin/newhrcontroller/duty_roster');
            return;
        }

        $start_date = date('Y-m-d', strtotime(trim($dates[0])));
        $end_date = date('Y-m-d', strtotime(trim($dates[1])));

        if ($start_date > $end_date) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Start date cannot be after end date.</div>');
            redirect('admin/newhrcontroller/duty_roster');
            return;
        }

        $date_range_array = $this->getDateRange($start_date, $end_date);
        
        if (empty($date_range_array)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Invalid date range.</div>');
            redirect('admin/newhrcontroller/duty_roster');
            return;
        }

        $success_count = 0;
        $failed_count = 0;
        $skipped_count = 0;
        $submitted_records = [];

        // Convert time to 12-hour format for storage (VARCHAR)
        $entry_time_formatted = $this->formatTimeForDisplay($entry_time);
        $exit_time_formatted = $this->formatTimeForDisplay($exit_time);

        foreach ($staff_ids as $staff_id) {
            foreach ($date_range_array as $duty_date) {
                // Check if duty already exists
                $this->db->where('staff_id', $staff_id);
                $this->db->where('regular_duty_date', $duty_date);
                $exists = $this->db->get('regular_duty_table')->num_rows();

                if ($exists > 0) {
                    $skipped_count++;
                    continue;
                }

                $data = [
                    'staff_id'          => $staff_id,
                    'regular_duty_date' => $duty_date,
                    'duty_status'       => $duty_status
                ];

                if ($duty_status == 'on_duty') {
                    $data['entry_time'] = $entry_time_formatted;
                    $data['exit_time'] = $exit_time_formatted;
                    $data['off_day'] = NULL;
                } else {
                    $data['entry_time'] = NULL;
                    $data['exit_time'] = NULL;
                    $data['off_day'] = !empty($off_day_date) ? date('Y-m-d', strtotime($off_day_date)) : $duty_date;
                }

                $insert = $this->db->insert('regular_duty_table', $data);
                
                if ($insert) {
                    $success_count++;
                    $staff_name = $this->getStaffName($staff_id);
                    $submitted_records[] = [
                        'staff_name' => $staff_name,
                        'staff_id' => $staff_id,
                        'date' => $duty_date,
                        'entry_time' => ($duty_status == 'on_duty') ? $entry_time_formatted : '-',
                        'exit_time' => ($duty_status == 'on_duty') ? $exit_time_formatted : '-',
                        'off_day' => ($duty_status == 'off_day') ? date('d M Y', strtotime($data['off_day'])) : '-',
                        'status' => $duty_status
                    ];
                } else {
                    $failed_count++;
                }
            }
        }

        if ($success_count > 0) {
            $this->log_activity("Added {$success_count} Regular Duty records for " . count($staff_ids) . " staff members from {$start_date} to {$end_date}");
            
            $this->session->set_flashdata('submitted_data', [
                'type' => 'regular',
                'records' => $submitted_records,
                'total' => $success_count,
                'date_range' => $date_range,
                'entry_time' => ($duty_status == 'on_duty') ? $entry_time_formatted : '-',
                'exit_time' => ($duty_status == 'on_duty') ? $exit_time_formatted : '-'
            ]);
        }

        $message = "Regular duty assignment completed. Success: {$success_count}, ";
        if ($skipped_count > 0) $message .= "Skipped: {$skipped_count}, ";
        if ($failed_count > 0) $message .= "Failed: {$failed_count}.";
        
        if ($success_count > 0) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $message . '</div>');
        } else if ($skipped_count > 0 && $success_count == 0) {
            $this->session->set_flashdata('msg', '<div class="alert alert-warning">All duties already exist for the selected staff and dates.</div>');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Failed to assign duties. Please try again.</div>');
        }

        redirect('admin/newhrcontroller/duty_roster');
    }

    /**
     * Save Shift Duty Entry (Multiple Staff & Multiple Dates)
     */
    public function save_shift_duty()
    {
        $staff_ids = $this->input->post('staff_ids');
        $date_range = $this->input->post('date_range');
        $entry_time = $this->input->post('entry_time');
        $exit_time = $this->input->post('exit_time');
        $shift_entry_time = $this->input->post('shift_entry_time');
        $shift_exit_time = $this->input->post('shift_exit_time');
        $duty_status = $this->input->post('duty_status') ?: 'on_duty';
        $off_day_date = $this->input->post('off_day_date');

        if (empty($staff_ids) || empty($date_range)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Please select staff and date range.</div>');
            redirect('admin/newhrcontroller/duty_roster');
            return;
        }

        if ($duty_status == 'on_duty') {
            if (empty($entry_time) || empty($exit_time) || empty($shift_entry_time) || empty($shift_exit_time)) {
                $this->session->set_flashdata('msg', '<div class="alert alert-danger">Please fill all time fields for On Duty.</div>');
                redirect('admin/newhrcontroller/duty_roster');
                return;
            }
        }

        $dates = explode(' to ', $date_range);
        if (count($dates) != 2) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Invalid date range format.</div>');
            redirect('admin/newhrcontroller/duty_roster');
            return;
        }

        $start_date = date('Y-m-d', strtotime(trim($dates[0])));
        $end_date = date('Y-m-d', strtotime(trim($dates[1])));

        if ($start_date > $end_date) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Start date cannot be after end date.</div>');
            redirect('admin/newhrcontroller/duty_roster');
            return;
        }

        $date_range_array = $this->getDateRange($start_date, $end_date);
        
        if (empty($date_range_array)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Invalid date range.</div>');
            redirect('admin/newhrcontroller/duty_roster');
            return;
        }

        $success_count = 0;
        $failed_count = 0;
        $skipped_count = 0;
        $submitted_records = [];

        // Format all times for display (VARCHAR storage)
        $entry_time_formatted = $this->formatTimeForDisplay($entry_time);
        $exit_time_formatted = $this->formatTimeForDisplay($exit_time);
        $shift_entry_time_formatted = $this->formatTimeForDisplay($shift_entry_time);
        $shift_exit_time_formatted = $this->formatTimeForDisplay($shift_exit_time);

        foreach ($staff_ids as $staff_id) {
            foreach ($date_range_array as $duty_date) {
                $this->db->where('staff_id', $staff_id);
                $this->db->where('shift_duty_date', $duty_date);
                $exists = $this->db->get('shift_duty_table')->num_rows();

                if ($exists > 0) {
                    $skipped_count++;
                    continue;
                }

                $data = [
                    'staff_id'         => $staff_id,
                    'shift_duty_date'  => $duty_date,
                    'duty_status'      => $duty_status
                ];

                if ($duty_status == 'on_duty') {
                    $data['entry_time'] = $entry_time_formatted;
                    $data['exit_time'] = $exit_time_formatted;
                    $data['shift_entry_time'] = $shift_entry_time_formatted;
                    $data['shift_exit_time'] = $shift_exit_time_formatted;
                    $data['off_day'] = NULL;
                } else {
                    $data['entry_time'] = NULL;
                    $data['exit_time'] = NULL;
                    $data['shift_entry_time'] = NULL;
                    $data['shift_exit_time'] = NULL;
                    $data['off_day'] = !empty($off_day_date) ? date('Y-m-d', strtotime($off_day_date)) : $duty_date;
                }

                $insert = $this->db->insert('shift_duty_table', $data);
                
                if ($insert) {
                    $success_count++;
                    $staff_name = $this->getStaffName($staff_id);
                    $submitted_records[] = [
                        'staff_name' => $staff_name,
                        'staff_id' => $staff_id,
                        'date' => $duty_date,
                        'entry_time' => ($duty_status == 'on_duty') ? $entry_time_formatted : '-',
                        'exit_time' => ($duty_status == 'on_duty') ? $exit_time_formatted : '-',
                        'shift_entry_time' => ($duty_status == 'on_duty') ? $shift_entry_time_formatted : '-',
                        'shift_exit_time' => ($duty_status == 'on_duty') ? $shift_exit_time_formatted : '-',
                        'off_day' => ($duty_status == 'off_day') ? date('d M Y', strtotime($data['off_day'])) : '-',
                        'status' => $duty_status
                    ];
                } else {
                    $failed_count++;
                }
            }
        }

        if ($success_count > 0) {
            $this->log_activity("Added {$success_count} Shift Duty records for " . count($staff_ids) . " staff members from {$start_date} to {$end_date}");
            
            $this->session->set_flashdata('submitted_data', [
                'type' => 'shift',
                'records' => $submitted_records,
                'total' => $success_count,
                'date_range' => $date_range
            ]);
        }

        $message = "Shift duty assignment completed. Success: {$success_count}, ";
        if ($skipped_count > 0) $message .= "Skipped: {$skipped_count}, ";
        if ($failed_count > 0) $message .= "Failed: {$failed_count}.";
        
        if ($success_count > 0) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $message . '</div>');
        } else if ($skipped_count > 0 && $success_count == 0) {
            $this->session->set_flashdata('msg', '<div class="alert alert-warning">All shift duties already exist for the selected staff and dates.</div>');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Failed to assign shift duties. Please try again.</div>');
        }

        redirect('admin/newhrcontroller/duty_roster');
    }

    /**
     * Edit Regular Duty
     */
    public function edit_regular_duty()
    {
        $id = $this->input->post('id');
        $staff_id = $this->input->post('staff_id');
        $duty_date = $this->input->post('duty_date');
        $entry_time = $this->input->post('entry_time');
        $exit_time = $this->input->post('exit_time');
        $duty_status = $this->input->post('duty_status');
        $off_day_date = $this->input->post('off_day_date');

        if (empty($id) || empty($staff_id) || empty($duty_date)) {
            echo json_encode(['status' => false, 'message' => 'Invalid data']);
            return;
        }

        $data = [
            'staff_id' => $staff_id,
            'regular_duty_date' => $duty_date,
            'duty_status' => $duty_status
        ];

        if ($duty_status == 'on_duty') {
            if (empty($entry_time) || empty($exit_time)) {
                echo json_encode(['status' => false, 'message' => 'Entry and Exit times are required for On Duty']);
                return;
            }
            $data['entry_time'] = $this->formatTimeForDisplay($entry_time);
            $data['exit_time'] = $this->formatTimeForDisplay($exit_time);
            $data['off_day'] = NULL;
        } else {
            $data['entry_time'] = NULL;
            $data['exit_time'] = NULL;
            $data['off_day'] = !empty($off_day_date) ? date('Y-m-d', strtotime($off_day_date)) : $duty_date;
        }

        $this->db->where('id', $id);
        $update = $this->db->update('regular_duty_table', $data);

        if ($update) {
            $staff_name = $this->getStaffName($staff_id);
            $this->log_activity("Updated regular duty for staff: {$staff_name} on {$duty_date}");
            echo json_encode(['status' => true, 'message' => 'Regular duty updated successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to update duty']);
        }
    }

    /**
     * Edit Shift Duty
     */
    public function edit_shift_duty()
    {
        $id = $this->input->post('id');
        $staff_id = $this->input->post('staff_id');
        $duty_date = $this->input->post('duty_date');
        $entry_time = $this->input->post('entry_time');
        $exit_time = $this->input->post('exit_time');
        $shift_entry_time = $this->input->post('shift_entry_time');
        $shift_exit_time = $this->input->post('shift_exit_time');
        $duty_status = $this->input->post('duty_status');
        $off_day_date = $this->input->post('off_day_date');

        if (empty($id) || empty($staff_id) || empty($duty_date)) {
            echo json_encode(['status' => false, 'message' => 'Invalid data']);
            return;
        }

        $data = [
            'staff_id' => $staff_id,
            'shift_duty_date' => $duty_date,
            'duty_status' => $duty_status
        ];

        if ($duty_status == 'on_duty') {
            if (empty($entry_time) || empty($exit_time) || empty($shift_entry_time) || empty($shift_exit_time)) {
                echo json_encode(['status' => false, 'message' => 'All time fields are required for On Duty']);
                return;
            }
            $data['entry_time'] = $this->formatTimeForDisplay($entry_time);
            $data['exit_time'] = $this->formatTimeForDisplay($exit_time);
            $data['shift_entry_time'] = $this->formatTimeForDisplay($shift_entry_time);
            $data['shift_exit_time'] = $this->formatTimeForDisplay($shift_exit_time);
            $data['off_day'] = NULL;
        } else {
            $data['entry_time'] = NULL;
            $data['exit_time'] = NULL;
            $data['shift_entry_time'] = NULL;
            $data['shift_exit_time'] = NULL;
            $data['off_day'] = !empty($off_day_date) ? date('Y-m-d', strtotime($off_day_date)) : $duty_date;
        }

        $this->db->where('id', $id);
        $update = $this->db->update('shift_duty_table', $data);

        if ($update) {
            $staff_name = $this->getStaffName($staff_id);
            $this->log_activity("Updated shift duty for staff: {$staff_name} on {$duty_date}");
            echo json_encode(['status' => true, 'message' => 'Shift duty updated successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to update duty']);
        }
    }

    /**
     * Delete Duty
     */
    public function delete_duty()
    {
        $id = $this->input->post('id');
        $type = $this->input->post('type');

        if (empty($id) || empty($type)) {
            echo json_encode(['status' => false, 'message' => 'Invalid data']);
            return;
        }

        $table = ($type == 'regular') ? 'regular_duty_table' : 'shift_duty_table';
        
        $this->db->where('id', $id);
        $duty = $this->db->get($table)->row_array();

        if ($duty) {
            $this->db->where('id', $id);
            $delete = $this->db->delete($table);

            if ($delete) {
                $staff_name = $this->getStaffName($duty['staff_id']);
                $date_field = ($type == 'regular') ? 'regular_duty_date' : 'shift_duty_date';
                $this->log_activity("Deleted {$type} duty for staff: {$staff_name} on {$duty[$date_field]}");
                echo json_encode(['status' => true, 'message' => 'Duty deleted successfully']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to delete duty']);
            }
        } else {
            echo json_encode(['status' => false, 'message' => 'Duty not found']);
        }
    }

    /**
     * Get Duty Details for Edit
     */
    public function get_duty_details()
    {
        $id = $this->input->post('id');
        $type = $this->input->post('type');

        if (empty($id) || empty($type)) {
            echo json_encode(['status' => false, 'message' => 'Invalid data']);
            return;
        }

        $table = ($type == 'regular') ? 'regular_duty_table' : 'shift_duty_table';
        $date_field = ($type == 'regular') ? 'regular_duty_date' : 'shift_duty_date';
        
        // Get duty details with staff name
        $this->db->select("{$table}.*, 
                           staff.id as staff_id, 
                           staff.name, 
                           staff.surname, 
                           staff.employee_id,
                           CONCAT(IFNULL(staff.name, ''), ' ', IFNULL(staff.surname, '')) as staff_name");
        $this->db->from($table);
        $this->db->join('staff', 'staff.id = ' . $table . '.staff_id', 'left');
        $this->db->where($table . '.id', $id);
        $query = $this->db->get();

        if ($query && $query->num_rows() > 0) {
            $duty = $query->row_array();
            $duty['type'] = $type;
            $duty['duty_date'] = $duty[$date_field];
            
            // Ensure staff_name is set
            if (empty($duty['staff_name'])) {
                $duty['staff_name'] = $duty['name'] . ' ' . $duty['surname'];
            }
            
            echo json_encode(['status' => true, 'data' => $duty]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Duty not found']);
        }
    }

    /**
     * Get Date Range Array
     */
    private function getDateRange($start_date, $end_date)
    {
        $dates = [];
        $current = strtotime($start_date);
        $end = strtotime($end_date);

        while ($current <= $end) {
            $dates[] = date('Y-m-d', $current);
            $current = strtotime('+1 day', $current);
        }

        return $dates;
    }

    /**
     * Format time for display (12-hour format with AM/PM)
     * This handles various input formats and returns a consistent format
     */
    private function formatTimeForDisplay($time)
    {
        if (empty($time)) {
            return NULL;
        }
        
        // Clean the time string
        $time = trim($time);
        
        // If it's already in 12-hour format with AM/PM, return as is
        if (preg_match('/\d{1,2}:\d{2}\s?(AM|PM)/i', $time)) {
            return $time;
        }
        
        // Try to parse with DateTime
        try {
            $dateTime = new DateTime($time);
            return $dateTime->format('h:i A');
        } catch (Exception $e) {
            // If DateTime fails, try strtotime
            $timestamp = strtotime($time);
            if ($timestamp !== false) {
                return date('h:i A', $timestamp);
            }
            
            // If all fails, return the original
            return $time;
        }
    }

    /**
     * Save Adjustment - Only Performance (Merit/Demerit)
     */
    public function save_adjustment()
    {
        $type       = $this->input->post('type');
        $staff_id   = $this->input->post('staff_id');
        $created_by = $this->session->userdata('admin_id') ?: 1;

        if (empty($staff_id) || empty($type)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Invalid staff or adjustment action.</div>');
            redirect('admin/newhrcontroller/duty_roster');
            return;
        }

        try {
            if ($type == 'performance') {
                $doc_name = null;

                // Handle File Upload
                if (!empty($_FILES['documents']['name'])) {
                    $config['upload_path']   = './uploads/performance/';
                    $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
                    $config['max_size']      = 2048; // 2MB
                    $config['encrypt_name']  = TRUE; // Avoid filename collisions

                    if (!is_dir($config['upload_path'])) {
                        mkdir($config['upload_path'], 0777, true);
                    }

                    // Load CodeIgniter upload library
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('documents')) {
                        $doc_name = $this->upload->data('file_name');
                    } else {
                        $upload_error = $this->upload->display_errors('', '');
                        log_message('error', 'File Upload Error: ' . $upload_error);
                    }
                }

                $earned_point = (float) $this->input->post('earned_point');
                $action_type = $this->input->post('action_type');

                // Ensure demerit points are negative
                if ($action_type == 'demerit') {
                    $earned_point = -abs($earned_point);
                } else {
                    $earned_point = abs($earned_point);
                }

                // Insert into performance_point table
                $insert_data = [
                    'staff_id'     => $staff_id,
                    'action_date'  => $this->input->post('action_date') ?: date('Y-m-d'),
                    'earned_point' => $earned_point,
                    'action_type'  => $action_type,
                    'documents'    => $doc_name,
                    'note'         => $this->input->post('note'),
                    'created_by'   => $created_by
                ];

                $this->db->insert('performance_point', $insert_data);

                if ($this->db->affected_rows() > 0) {
                    $staff_name = $this->getStaffName($staff_id);
                    $this->log_activity("Added Performance Point ({$action_type}) for staff: {$staff_name}");
                    $this->session->set_flashdata('msg', '<div class="alert alert-success">Performance record saved successfully.</div>');
                } else {
                    $db_error = $this->db->error();
                    log_message('error', 'DB Insert Error in performance_point: ' . $db_error['message']);
                    $this->session->set_flashdata('msg', '<div class="alert alert-danger">Database insert failed: ' . $db_error['message'] . '</div>');
                }
            }

        } catch (Exception $e) {
            log_message('error', 'Error in save_adjustment: ' . $e->getMessage());
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Error saving adjustment: ' . $e->getMessage() . '</div>');
        }

        redirect('admin/newhrcontroller/duty_roster');
    }

    /**
     * Get Staff Name
     */
    private function getStaffName($staff_id)
    {
        $this->db->select('CONCAT(IFNULL(name, ""), " ", IFNULL(surname, "")) as full_name');
        $this->db->where('id', $staff_id);
        $query = $this->db->get('staff');
        if ($query && $query->num_rows() > 0) {
            $result = $query->row_array();
            return $result['full_name'] ?: 'Staff ID: ' . $staff_id;
        }
        return 'Staff ID: ' . $staff_id;
    }

    /**
     * Log Activity
     */
    private function log_activity($action)
    {
        try {
            $this->db->insert('activities_log_hr', [
                'action'     => $action,
                'created_by' => $this->session->userdata('admin_id') ?: 1,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        } catch (Exception $e) {
            log_message('error', 'Error logging activity: ' . $e->getMessage());
        }
    }

    /**
     * Get All Staff for Select2 (Initial Load)
     */
    public function get_all_staff()
    {
        try {
            $this->db->select('id, CONCAT(name, " ", surname) as text, employee_id, role, email');
            $this->db->where('is_active', 1);
            $this->db->order_by('name', 'ASC');
            $query = $this->db->get('staff');
            
            $results = [];
            if ($query && $query->num_rows() > 0) {
                foreach ($query->result_array() as $row) {
                    $results[] = [
                        'id' => $row['id'],
                        'text' => $row['text'] . ' (' . $row['employee_id'] . ') - ' . $row['role']
                    ];
                }
            }
            
            echo json_encode(['results' => $results]);
        } catch (Exception $e) {
            log_message('error', 'Error in get_all_staff: ' . $e->getMessage());
            echo json_encode(['results' => []]);
        }
    }

    /**
     * AJAX Staff Search for Select2 - Search by name, surname, email, employee_id
     */
    public function ajax_search_staff()
    {
        $search_term = $this->input->get('q');
        
        if (empty($search_term)) {
            return $this->get_all_staff();
        }

        try {
            // Subqueries for total merit and demerit points
            $merit_sub   = "(SELECT COALESCE(SUM(earned_point), 0) FROM performance_point WHERE staff_id = staff.id AND action_type = 'merit')";
            $demerit_sub = "(SELECT COALESCE(ABS(SUM(earned_point)), 0) FROM performance_point WHERE staff_id = staff.id AND action_type = 'demerit')";

            $this->db->select("
                id, 
                CONCAT(name, ' ', IFNULL(surname, '')) as text, 
                employee_id, 
                role, 
                email,
                $merit_sub AS total_merit,
                $demerit_sub AS total_demerit
            ", FALSE);

            $this->db->where('is_active', 1);
            
            // Search Filter Group
            $this->db->group_start();
            $this->db->like('name', $search_term);
            $this->db->or_like('surname', $search_term);
            $this->db->or_like('email', $search_term);
            $this->db->or_like('employee_id', $search_term);
            $this->db->or_like("CONCAT(name, ' ', IFNULL(surname, ''))", $search_term);
            $this->db->group_end();
            
            $this->db->limit(20);
            $query = $this->db->get('staff');
            
            $results = [];
            if ($query && $query->num_rows() > 0) {
                foreach ($query->result_array() as $row) {
                    $results[] = [
                        'id'           => $row['id'],
                        'text'         => $row['text'] . ' (' . $row['employee_id'] . ')' . (!empty($row['role']) ? ' - ' . $row['role'] : ''),
                        'total_merit'   => (float)$row['total_merit'],
                        'total_demerit' => (float)$row['total_demerit']
                    ];
                }
            }
            
            // Output JSON for Select2
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode(['results' => $results]));

        } catch (Exception $e) {
            log_message('error', 'Error in ajax_search_staff: ' . $e->getMessage());
            
            $this->output
                 ->set_content_type('application/json')
                 ->set_output(json_encode(['results' => []]));
        }
    }

    /**
     * View Performance Management Page
     */
    public function view_performance()
    {
        $this->session->set_userdata('top_menu', 'hr_management');
        $this->session->set_userdata('sub_menu', 'hr_management/view_performance');

        $data['title'] = 'Performance Management';

        // Filter Inputs
        $staff_id    = $this->input->get('staff_id', TRUE);
        $action_type = $this->input->get('action_type', TRUE);
        $from_date   = $this->input->get('from_date', TRUE);
        $to_date     = $this->input->get('to_date', TRUE);

        // Pass filter parameters back to the view (Fixes pagination links & keeps inputs selected)
        $data['staff_id']    = $staff_id;
        $data['action_type'] = $action_type;
        $data['from_date']   = $from_date;
        $data['to_date']     = $to_date;

        // Pagination Settings
        $per_page = 50;
        $page     = max(1, (int)$this->input->get('page'));
        $offset   = ($page - 1) * $per_page;

        // Fetch Performance Data with Database-level Pagination
        $performance_data = $this->getPerformanceData($staff_id, $action_type, $from_date, $to_date, $per_page, $offset);
        
        $data['performance_records'] = $performance_data['data'];
        $data['total']               = $performance_data['total'];
        $data['page']                = $page;
        $data['per_page']            = $per_page;
        $data['total_pages']         = ($data['total'] > 0) ? ceil($data['total'] / $per_page) : 1;
        
        // Subqueries to fetch accumulated metrics per staff member
        $merit_sub        = "(SELECT COALESCE(SUM(earned_point), 0) FROM performance_point WHERE staff_id = staff.id AND action_type = 'merit')";
        $demerit_sub      = "(SELECT COALESCE(ABS(SUM(earned_point)), 0) FROM performance_point WHERE staff_id = staff.id AND action_type = 'demerit')";
        $duty_leave_sub   = "(SELECT COALESCE(SUM(duty_hour), 0) FROM duty_on_leave_allowance WHERE staff_id = staff.id)";
        $penalty_duty_sub = "(SELECT COALESCE(SUM(duty_hour), 0) FROM penalty_on_duty WHERE staff_id = staff.id)";

        // Get staff list with total accumulated metrics for filter dropdowns
        $staff_query = $this->db->select("
                                    id, 
                                    name, 
                                    surname, 
                                    employee_id, 
                                    role,
                                    $merit_sub AS total_merit,
                                    $demerit_sub AS total_demerit,
                                    $duty_leave_sub AS total_duty_leave_hours,
                                    $penalty_duty_sub AS total_penalty_hours
                                 ", FALSE)
                                 ->from('staff')
                                 ->where('is_active', 1)
                                 ->order_by('name', 'ASC')
                                 ->get();
                                 
        $data['staff_list'] = ($staff_query && $staff_query->num_rows() > 0) ? $staff_query->result_array() : [];

        // Get summary statistics
        $data['summary'] = $this->getPerformanceSummary();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr_management/view_performance', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Get Performance Data using Database UNION ALL & Pagination
     */
    private function getPerformanceData($staff_id, $action_type, $from_date, $to_date, $limit, $offset)
    {
        try {
            $subqueries = [];
            $bindings   = [];

            // 1. Performance Points Query
            if (empty($action_type) || $action_type === 'merit' || $action_type === 'demerit') {
                $where = ["1=1"];
                if (!empty($staff_id))   { $where[] = "pp.staff_id = ?"; $bindings[] = $staff_id; }
                if (!empty($from_date))  { $where[] = "pp.action_date >= ?"; $bindings[] = $from_date; }
                if (!empty($to_date))    { $where[] = "pp.action_date <= ?"; $bindings[] = $to_date; }
                
                // STRICT ENUM FILTERING (Ignores earned_point positive/negative sign)
                if ($action_type === 'merit')   { $where[] = "LOWER(TRIM(pp.action_type)) = 'merit'"; }
                if ($action_type === 'demerit') { $where[] = "LOWER(TRIM(pp.action_type)) = 'demerit'"; }

                $where_str = implode(' AND ', $where);
                $subqueries[] = "
                    SELECT 
                        pp.id, 
                        pp.staff_id, 
                        'performance' AS record_type,
                        LOWER(TRIM(pp.action_type)) AS action_type,
                        CASE 
                            WHEN LOWER(TRIM(pp.action_type)) = 'demerit' THEN 'Demerit Point'
                            WHEN LOWER(TRIM(pp.action_type)) = 'merit' THEN 'Merit Point'
                            ELSE 'Performance'
                        END AS action_label,
                        ABS(pp.earned_point) AS earned_point, 
                        NULL AS delay_allowance_minute, 
                        NULL AS duty_hour,
                        pp.action_date AS record_date, 
                        pp.created_at,
                        pp.documents AS file_name, 
                        pp.note,
                        CONCAT(IFNULL(s.name, ''), ' ', IFNULL(s.surname, '')) AS staff_name,
                        s.employee_id, 
                        s.role
                    FROM performance_point pp
                    LEFT JOIN staff s ON s.id = pp.staff_id
                    WHERE {$where_str}
                ";
            }

            // 2. Delay Allowance Query (Keep for backward compatibility)
            if (empty($action_type) || $action_type === 'allowance') {
                $where = ["1=1"];
                if (!empty($staff_id))  { $where[] = "da.staff_id = ?"; $bindings[] = $staff_id; }
                if (!empty($from_date)) { $where[] = "DATE(da.created_at) >= ?"; $bindings[] = $from_date; }
                if (!empty($to_date))   { $where[] = "DATE(da.created_at) <= ?"; $bindings[] = $to_date; }

                $where_str = implode(' AND ', $where);
                $subqueries[] = "
                    SELECT 
                        da.id, 
                        da.staff_id, 
                        'delay_allowance' AS record_type,
                        'allowance' AS action_type,
                        'Allowance Hour' AS action_label,
                        NULL AS earned_point, 
                        da.delay_allowance_minute, 
                        NULL AS duty_hour,
                        da.created_at AS record_date, 
                        da.created_at,
                        NULL AS file_name, 
                        NULL AS note,
                        CONCAT(IFNULL(s.name, ''), ' ', IFNULL(s.surname, '')) AS staff_name,
                        s.employee_id, 
                        s.role
                    FROM delay_allowance da
                    LEFT JOIN staff s ON s.id = da.staff_id
                    WHERE {$where_str}
                ";
            }

            // 3. Duty on Leave Allowance Query (Keep for backward compatibility)
            if (empty($action_type) || $action_type === 'allowance') {
                $where = ["1=1"];
                if (!empty($staff_id))  { $where[] = "dla.staff_id = ?"; $bindings[] = $staff_id; }
                if (!empty($from_date)) { $where[] = "DATE(dla.created_at) >= ?"; $bindings[] = $from_date; }
                if (!empty($to_date))   { $where[] = "DATE(dla.created_at) <= ?"; $bindings[] = $to_date; }

                $where_str = implode(' AND ', $where);
                $subqueries[] = "
                    SELECT 
                        dla.id, 
                        dla.staff_id, 
                        'duty_leave_allowance' AS record_type,
                        'allowance' AS action_type,
                        'Leave Allowance' AS action_label,
                        NULL AS earned_point, 
                        NULL AS delay_allowance_minute, 
                        dla.duty_hour,
                        dla.created_at AS record_date, 
                        dla.created_at,
                        NULL AS file_name, 
                        NULL AS note,
                        CONCAT(IFNULL(s.name, ''), ' ', IFNULL(s.surname, '')) AS staff_name,
                        s.employee_id, 
                        s.role
                    FROM duty_on_leave_allowance dla
                    LEFT JOIN staff s ON s.id = dla.staff_id
                    WHERE {$where_str}
                ";
            }

            // 4. Penalty Query (Keep for backward compatibility)
            if (empty($action_type) || $action_type === 'penalty') {
                $where = ["1=1"];
                if (!empty($staff_id))  { $where[] = "pod.staff_id = ?"; $bindings[] = $staff_id; }
                if (!empty($from_date)) { $where[] = "DATE(pod.created_at) >= ?"; $bindings[] = $from_date; }
                if (!empty($to_date))   { $where[] = "DATE(pod.created_at) <= ?"; $bindings[] = $to_date; }

                $where_str = implode(' AND ', $where);
                $subqueries[] = "
                    SELECT 
                        pod.id, 
                        pod.staff_id, 
                        'penalty' AS record_type,
                        'penalty' AS action_type,
                        'Penalty Hour' AS action_label,
                        NULL AS earned_point, 
                        NULL AS delay_allowance_minute, 
                        pod.duty_hour,
                        pod.created_at AS record_date, 
                        pod.created_at,
                        NULL AS file_name, 
                        NULL AS note,
                        CONCAT(IFNULL(s.name, ''), ' ', IFNULL(s.surname, '')) AS staff_name,
                        s.employee_id, 
                        s.role
                    FROM penalty_on_duty pod
                    LEFT JOIN staff s ON s.id = pod.staff_id
                    WHERE {$where_str}
                ";
            }

            if (empty($subqueries)) {
                return ['data' => [], 'total' => 0];
            }

            $union_sql = implode(' UNION ALL ', $subqueries);

            // Get total count
            $count_sql = "SELECT COUNT(*) as total FROM ({$union_sql}) as combined_records";
            $total_query = $this->db->query($count_sql, $bindings);
            $total = $total_query ? (int)$total_query->row()->total : 0;

            // Fetch Paginated Data
            $data_sql = "{$union_sql} ORDER BY record_date DESC LIMIT ? OFFSET ?";
            $data_bindings = array_merge($bindings, [(int)$limit, (int)$offset]);
            $data_query = $this->db->query($data_sql, $data_bindings);
            $data = $data_query ? $data_query->result_array() : [];

            return ['data' => $data, 'total' => $total];

        } catch (Exception $e) {
            log_message('error', 'Error in getPerformanceData: ' . $e->getMessage());
            return ['data' => [], 'total' => 0];
        }
    }

    /**
     * Get Performance Summary Statistics
     */
    private function getPerformanceSummary()
    {
        $summary = [
            'total_merit'     => 0,
            'total_demerit'   => 0,
            'total_allowance' => 0,
            'total_penalty'   => 0,
            'staff_count'     => 0
        ];

        try {
            // Merit & Demerit Points
            if ($this->db->table_exists('performance_point')) {
                $merit = $this->db->select_sum('earned_point')
                                  ->where('earned_point >', 0)
                                  ->get('performance_point')->row();
                $summary['total_merit'] = $merit ? (int)$merit->earned_point : 0;

                $demerit = $this->db->select_sum('earned_point')
                                    ->where('earned_point <', 0)
                                    ->get('performance_point')->row();
                $summary['total_demerit'] = $demerit ? abs((int)$demerit->earned_point) : 0;
                
                // Unique staff count
                $summary['staff_count'] = $this->db->distinct()
                                                   ->select('staff_id')
                                                   ->get('performance_point')
                                                   ->num_rows();
            }

            // Total Allowance Records
            if ($this->db->table_exists('delay_allowance')) {
                $summary['total_allowance'] += $this->db->count_all('delay_allowance');
            }
            if ($this->db->table_exists('duty_on_leave_allowance')) {
                $summary['total_allowance'] += $this->db->count_all('duty_on_leave_allowance');
            }

            // Total Penalty Records
            if ($this->db->table_exists('penalty_on_duty')) {
                $summary['total_penalty'] = $this->db->count_all('penalty_on_duty');
            }

        } catch (Exception $e) {
            log_message('error', 'Error in getPerformanceSummary: ' . $e->getMessage());
        }

        return $summary;
    }

    /**
     * Fetch individual performance record for modal population (AJAX)
     */
    public function get_performance_by_id($id = null, $record_type = null)
    {
        // Guarantee clean JSON response header
        header('Content-Type: application/json');

        if (empty($id)) {
            echo json_encode(['status' => 'error', 'message' => 'No record ID provided.']);
            return;
        }

        try {
            $data = null;

            switch ($record_type) {
                case 'duty_leave_allowance':
                    $this->db->select('d.id, d.staff_id, d.duty_hour, d.date_allowance AS action_date, CONCAT(IFNULL(s.name, ""), " ", IFNULL(s.surname, "")) as staff_name');
                    $this->db->from('duty_on_leave_allowance d');
                    $this->db->join('staff s', 's.id = d.staff_id', 'left');
                    $this->db->where('d.id', $id);
                    $data = $this->db->get()->row_array();
                    break;

                case 'penalty':
                    $this->db->select('p.id, p.staff_id, p.duty_hour AS penalty_value, p.date_penalty AS action_date, CONCAT(IFNULL(s.name, ""), " ", IFNULL(s.surname, "")) as staff_name');
                    $this->db->from('penalty_on_duty p');
                    $this->db->join('staff s', 's.id = p.staff_id', 'left');
                    $this->db->where('p.id', $id);
                    $data = $this->db->get()->row_array();
                    break;

                case 'delay_allowance':
                    $this->db->select('da.id, da.staff_id, da.delay_allowance_minute, da.date_allowance AS action_date, CONCAT(IFNULL(s.name, ""), " ", IFNULL(s.surname, "")) as staff_name');
                    $this->db->from('delay_allowance da');
                    $this->db->join('staff s', 's.id = da.staff_id', 'left');
                    $this->db->where('da.id', $id);
                    $data = $this->db->get()->row_array();
                    break;

                case 'performance':
                case 'merit':
                case 'demerit':
                default:
                    $this->db->select('pp.id, pp.staff_id, pp.action_date, pp.earned_point, pp.action_type, pp.documents, pp.note, CONCAT(IFNULL(s.name, ""), " ", IFNULL(s.surname, "")) as staff_name');
                    $this->db->from('performance_point pp');
                    $this->db->join('staff s', 's.id = pp.staff_id', 'left');
                    $this->db->where('pp.id', $id);
                    $data = $this->db->get()->row_array();
                    break;
            }

            if (!empty($data)) {
                echo json_encode(['status' => 'success', 'data' => $data]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Record not found.']);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in get_performance_by_id: ' . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Database query failed.']);
        }
    }

    /**
     * Handle updating an existing performance point record
     */
    public function update_performance()
    {
        $id          = $this->input->post('id', TRUE);
        $record_type = trim($this->input->post('record_type', TRUE));
        $created_by  = $this->session->userdata('admin_id') ?: 1;

        if (empty($id) || empty($record_type)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Invalid or missing record parameters.</div>');
            redirect('admin/newhrcontroller/view_performance');
            return;
        }

        try {
            switch ($record_type) {
                case 'duty_leave_allowance':
                    $existing = $this->db->get_where('duty_on_leave_allowance', ['id' => $id])->row_array();
                    if (empty($existing)) {
                        $this->session->set_flashdata('msg', '<div class="alert alert-danger">Duty leave record not found.</div>');
                        redirect('admin/newhrcontroller/view_performance');
                        return;
                    }

                    $update_data = [
                        'duty_hour'      => (float) $this->input->post('duty_hour'),
                        'date_allowance' => $this->input->post('action_date') ?: date('Y-m-d')
                    ];

                    $this->db->where('id', $id)->update('duty_on_leave_allowance', $update_data);
                    break;

                case 'penalty':
                    $existing = $this->db->get_where('penalty_on_duty', ['id' => $id])->row_array();
                    if (empty($existing)) {
                        $this->session->set_flashdata('msg', '<div class="alert alert-danger">Penalty record not found.</div>');
                        redirect('admin/newhrcontroller/view_performance');
                        return;
                    }

                    $update_data = [
                        'duty_hour'    => (float) $this->input->post('penalty_value'),
                        'date_penalty' => $this->input->post('action_date') ?: date('Y-m-d')
                    ];

                    $this->db->where('id', $id)->update('penalty_on_duty', $update_data);
                    break;

                case 'delay_allowance':
                    $existing = $this->db->get_where('delay_allowance', ['id' => $id])->row_array();
                    if (empty($existing)) {
                        $this->session->set_flashdata('msg', '<div class="alert alert-danger">Delay allowance record not found.</div>');
                        redirect('admin/newhrcontroller/view_performance');
                        return;
                    }

                    $update_data = [
                        'delay_allowance_minute' => (int) $this->input->post('delay_allowance_minute'),
                        'date_allowance'         => $this->input->post('action_date') ?: date('Y-m-d')
                    ];

                    $this->db->where('id', $id)->update('delay_allowance', $update_data);
                    break;

                case 'merit':
                case 'demerit':
                default:
                    $existing = $this->db->get_where('performance_point', ['id' => $id])->row_array();
                    if (empty($existing)) {
                        $this->session->set_flashdata('msg', '<div class="alert alert-danger">Performance record not found.</div>');
                        redirect('admin/newhrcontroller/view_performance');
                        return;
                    }

                    $doc_name = isset($existing['documents']) ? $existing['documents'] : null;

                    // Handle document upload if a new file is attached
                    if (!empty($_FILES['documents']['name'])) {
                        $config['upload_path']   = './uploads/performance/';
                        $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
                        $config['max_size']      = 2048;
                        $config['encrypt_name']  = TRUE;

                        if (!is_dir($config['upload_path'])) {
                            mkdir($config['upload_path'], 0777, true);
                        }

                        $this->load->library('upload', $config);
                        $this->upload->initialize($config);

                        if ($this->upload->do_upload('documents')) {
                            if (!empty($doc_name) && file_exists($config['upload_path'] . $doc_name)) {
                                @unlink($config['upload_path'] . $doc_name);
                            }
                            $doc_name = $this->upload->data('file_name');
                        }
                    }

                    $action_type  = $this->input->post('action_type', TRUE) ?: $record_type;
                    $earned_point = (int) $this->input->post('earned_point');

                    // Normalize sign according to action_type ('merit' = positive, 'demerit' = negative)
                    if (strtolower($action_type) === 'demerit') {
                        $earned_point = -abs($earned_point);
                    } else {
                        $earned_point = abs($earned_point);
                    }

                    $update_data = [
                        'action_date'  => $this->input->post('action_date') ?: date('Y-m-d'),
                        'action_type'  => $action_type,
                        'earned_point' => $earned_point,
                        'note'         => $this->input->post('note', TRUE),
                        'documents'    => $doc_name
                    ];

                    $this->db->where('id', $id)->update('performance_point', $update_data);
                    break;
            }

            $this->session->set_flashdata('msg', '<div class="alert alert-success">Record updated successfully.</div>');

        } catch (Exception $e) {
            log_message('error', 'Error in update_performance: ' . $e->getMessage());
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Error updating record: ' . $e->getMessage() . '</div>');
        }

        redirect('admin/newhrcontroller/view_performance');
    }

    /**
     * Delete a performance record or allowance/penalty entry
     * URL: admin/newhrcontroller/delete_performance/{id}/{record_type}
     */
    public function delete_performance($id = NULL, $record_type = NULL)
    {
        // Safety check for missing parameters
        if (empty($id) || empty($record_type)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Invalid delete request parameters.</div>');
            redirect('admin/hr_management/view_performance');
            return;
        }

        $id          = (int)$id;
        $record_type = strtolower(trim($record_type));

        // Map record_type to target table
        $table_map = [
            'performance'          => 'performance_point',
            'delay_allowance'      => 'delay_allowance',
            'duty_leave_allowance' => 'duty_on_leave_allowance',
            'penalty'              => 'penalty_on_duty'
        ];

        if (!array_key_exists($record_type, $table_map)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Invalid record type provided.</div>');
            redirect('admin/hr_management/view_performance');
            return;
        }

        $table_name = $table_map[$record_type];

        // Optional: Delete associated uploaded file if deleting a performance_point
        if ($record_type === 'performance') {
            $record = $this->db->get_where($table_name, ['id' => $id])->row();
            if ($record && !empty($record->documents)) {
                $file_path = FCPATH . 'uploads/performance_documents/' . $record->documents;
                if (file_exists($file_path)) {
                    @unlink($file_path);
                }
            }
        }

        // Execute deletion
        $this->db->where('id', $id);
        $deleted = $this->db->delete($table_name);

        if ($deleted) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success">Record deleted successfully.</div>');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Failed to delete record.</div>');
        }

        // Redirect back to main performance view
        redirect($_SERVER['HTTP_REFERER'] ?? 'admin/hr_management/view_performance');
    }
}