<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Roster_controller extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'html', 'form']);
        $this->load->library(['session', 'form_validation']);
        $this->load->model('Roster_model'); // Create this model
    }

    public function view_staff_roster()
    {
        // Selected month or default to current YYYY-MM
        $selected_month = $this->input->get('month') ? $this->input->get('month') : date('Y-m');
        $default_start  = $selected_month . '-01';
        $month_end_date = date('Y-m-t', strtotime($default_start));

        // 1. Fetch Regular Duties for selected month
        $this->db->select('*');
        $this->db->from('regular_duty_table');
        $this->db->where('regular_duty_date >=', $default_start);
        $this->db->where('regular_duty_date <=', $month_end_date);
        $regular_query = $this->db->get();

        // 2. Fetch Shift Duties for selected month
        $this->db->select('*');
        $this->db->from('shift_duty_table');
        $this->db->where('shift_duty_date >=', $default_start);
        $this->db->where('shift_duty_date <=', $month_end_date);
        $shift_query = $this->db->get();

        $duties_by_staff = [];
        $staff_ids_with_duties = [];
        $earliest_duty_date = $month_end_date;

        // Process Regular Duties
        if ($regular_query && $regular_query->num_rows() > 0) {
            foreach ($regular_query->result_array() as $row) {
                $s_id   = $row['staff_id'];
                $d_date = date('Y-m-d', strtotime($row['regular_duty_date']));

                $duties_by_staff[$s_id][$d_date] = [
                    'type'        => 'regular',
                    'entry_time'  => isset($row['entry_time']) ? $row['entry_time'] : null,
                    'exit_time'   => isset($row['exit_time']) ? $row['exit_time'] : null,
                    'duty_status' => isset($row['duty_status']) ? $row['duty_status'] : 'on_duty',
                    'off_day'     => isset($row['off_day']) ? $row['off_day'] : null,
                    'id'          => isset($row['id']) ? $row['id'] : null,
                    'table'       => 'regular',
                    'note'        => isset($row['note']) ? $row['note'] : null
                ];

                $staff_ids_with_duties[$s_id] = $s_id;

                if ($d_date < $earliest_duty_date) {
                    $earliest_duty_date = $d_date;
                }
            }
        }

        // Process Shift Duties
        if ($shift_query && $shift_query->num_rows() > 0) {
            foreach ($shift_query->result_array() as $row) {
                $s_id   = $row['staff_id'];
                $d_date = date('Y-m-d', strtotime($row['shift_duty_date']));

                $duties_by_staff[$s_id][$d_date] = [
                    'type'             => 'shift',
                    'entry_time'       => isset($row['entry_time']) ? $row['entry_time'] : null,
                    'exit_time'        => isset($row['exit_time']) ? $row['exit_time'] : null,
                    'shift_entry_time' => isset($row['shift_entry_time']) ? $row['shift_entry_time'] : null,
                    'shift_exit_time'  => isset($row['shift_exit_time']) ? $row['shift_exit_time'] : null,
                    'duty_status'      => isset($row['duty_status']) ? $row['duty_status'] : 'on_duty',
                    'off_day'          => isset($row['off_day']) ? $row['off_day'] : null,
                    'id'               => isset($row['id']) ? $row['id'] : null,
                    'table'            => 'shift',
                    'note'             => isset($row['note']) ? $row['note'] : null
                ];

                $staff_ids_with_duties[$s_id] = $s_id;

                if ($d_date < $earliest_duty_date) {
                    $earliest_duty_date = $d_date;
                }
            }
        }

        // 3. Fetch ONLY staff members who have recorded duties this month
        $roster_data = [];
        if (!empty($staff_ids_with_duties)) {
            $staff_query = $this->db->select('id, employee_id, name, surname, role')
                                    ->from('staff')
                                    ->where_in('id', array_values($staff_ids_with_duties))
                                    ->where('is_active', 1)
                                    ->get();

            if ($staff_query && $staff_query->num_rows() > 0) {
                foreach ($staff_query->result_array() as $staff) {
                    $s_id = $staff['id'];
                    $roster_data[$s_id] = [
                        'staff'  => $staff,
                        'duties' => isset($duties_by_staff[$s_id]) ? $duties_by_staff[$s_id] : []
                    ];
                }
            }
        }

        // 4. Generate sequential dates starting from the earliest recorded duty date
        $start_date = (!empty($duties_by_staff)) ? $earliest_duty_date : $default_start;
        $dates = [];
        $current_ts = strtotime($start_date);
        $end_ts     = strtotime($month_end_date);

        while ($current_ts <= $end_ts) {
            $dates[] = [
                'date_key' => date('Y-m-d', $current_ts),
                'day_num'  => date('d', $current_ts),
                'day_name' => date('D', $current_ts)
            ];
            $current_ts = strtotime('+1 day', $current_ts);
        }

        $data = [
            'roster_data'   => $roster_data,
            'dates'         => $dates,
            'current_month' => $selected_month,
            'month_year'    => date('F Y', strtotime($default_start)),
            'total_staff'   => count($roster_data)
        ];

        // Correct layout loading order
        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr_management/view_staff_roster', $data);
        $this->load->view('layout/footer', $data);
    }

    public function update_duty_status()
    {
        $this->form_validation->set_rules('staff_id', 'Staff ID', 'required|numeric');
        $this->form_validation->set_rules('duty_date', 'Duty Date', 'required');
        $this->form_validation->set_rules('duty_status', 'Duty Status', 'required|in_list[on_duty,off_day,on_leave,Work From Home]');
        $this->form_validation->set_rules('table_type', 'Table Type', 'required|in_list[regular,shift]');

        if ($this->form_validation->run() == FALSE) {
            $response = [
                'success' => false,
                'message' => validation_errors()
            ];
            echo json_encode($response);
            return;
        }

        $staff_id = $this->input->post('staff_id');
        $duty_date = $this->input->post('duty_date');
        $duty_status = $this->input->post('duty_status');
        $table_type = $this->input->post('table_type');
        $record_id = $this->input->post('record_id');
        $entry_time = $this->input->post('entry_time');
        $exit_time = $this->input->post('exit_time');
        $note = $this->input->post('note');

        // Determine which table to update
        $table_name = ($table_type == 'regular') ? 'regular_duty_table' : 'shift_duty_table';
        $date_field = ($table_type == 'regular') ? 'regular_duty_date' : 'shift_duty_date';

        // Prepare update data
        $update_data = [
            'duty_status' => $duty_status,
            'off_day' => ($duty_status == 'off_day') ? $duty_date : null
        ];

        // Add note if provided
        if (!empty($note)) {
            $update_data['note'] = $note;
        }

        // Handle time fields based on status
        if ($duty_status == 'on_duty' || $duty_status == 'Work From Home') {
            // Only set time if provided (keep existing if empty)
            if (!empty($entry_time)) {
                $update_data['entry_time'] = date('H:i:s', strtotime($entry_time));
            }
            if (!empty($exit_time)) {
                $update_data['exit_time'] = date('H:i:s', strtotime($exit_time));
            }
            
            // For shift table, also update shift_entry_time and shift_exit_time
            if ($table_type == 'shift') {
                if (!empty($entry_time)) {
                    $update_data['shift_entry_time'] = date('H:i:s', strtotime($entry_time));
                }
                if (!empty($exit_time)) {
                    $update_data['shift_exit_time'] = date('H:i:s', strtotime($exit_time));
                }
            }
        } elseif ($duty_status == 'off_day' || $duty_status == 'on_leave') {
            // Clear time fields for off_day and on_leave
            $update_data['entry_time'] = null;
            $update_data['exit_time'] = null;
            if ($table_type == 'shift') {
                $update_data['shift_entry_time'] = null;
                $update_data['shift_exit_time'] = null;
            }
        }

        // If record_id is provided, update existing record
        if (!empty($record_id)) {
            $this->db->where('id', $record_id);
            $result = $this->db->update($table_name, $update_data);
        } else {
            // Create new record if doesn't exist
            $insert_data = [
                'staff_id' => $staff_id,
                $date_field => $duty_date,
                'duty_status' => $duty_status,
                'off_day' => ($duty_status == 'off_day') ? $duty_date : null,
                'entry_time' => ($duty_status == 'on_duty' || $duty_status == 'Work From Home') ? 
                    (!empty($entry_time) ? date('H:i:s', strtotime($entry_time)) : null) : null,
                'exit_time' => ($duty_status == 'on_duty' || $duty_status == 'Work From Home') ? 
                    (!empty($exit_time) ? date('H:i:s', strtotime($exit_time)) : null) : null,
                'note' => !empty($note) ? $note : null
            ];

            if ($table_type == 'shift') {
                $insert_data['shift_entry_time'] = ($duty_status == 'on_duty' || $duty_status == 'Work From Home') ? 
                    (!empty($entry_time) ? date('H:i:s', strtotime($entry_time)) : null) : null;
                $insert_data['shift_exit_time'] = ($duty_status == 'on_duty' || $duty_status == 'Work From Home') ? 
                    (!empty($exit_time) ? date('H:i:s', strtotime($exit_time)) : null) : null;
            }

            $result = $this->db->insert($table_name, $insert_data);
        }

        if ($result) {
            $response = [
                'success' => true,
                'message' => 'Duty status updated successfully'
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Failed to update duty status'
            ];
        }

        echo json_encode($response);
    }

    /**
     * AJAX endpoint to get staff duty data for a specific date
     */
    public function ajax_get_staff_duty()
    {
        $staff_id = $this->input->post('staff_id');
        $duty_date = $this->input->post('duty_date');
        $table_type = $this->input->post('table_type');

        if (empty($staff_id) || empty($duty_date) || empty($table_type)) {
            echo json_encode(['success' => false, 'message' => 'Missing parameters']);
            return;
        }

        $table_name = ($table_type == 'regular') ? 'regular_duty_table' : 'shift_duty_table';
        $date_field = ($table_type == 'regular') ? 'regular_duty_date' : 'shift_duty_date';

        $this->db->where('staff_id', $staff_id);
        $this->db->where($date_field, $duty_date);
        $query = $this->db->get($table_name);

        if ($query && $query->num_rows() > 0) {
            echo json_encode(['success' => true, 'data' => $query->row_array()]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No record found']);
        }
    }
}