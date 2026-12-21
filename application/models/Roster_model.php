<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Roster_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Update duty status for a staff member on a specific date
     * @param int $staff_id
     * @param string $duty_date (Y-m-d)
     * @param string $duty_status (on_duty/off_day)
     * @param string $table_type (regular/shift)
     * @param int|null $record_id (optional)
     * @return bool
     */
    public function update_duty_status($staff_id, $duty_date, $duty_status, $table_type, $record_id = null)
    {
        // Determine which table to update
        $table_name = ($table_type == 'regular') ? 'regular_duty_table' : 'shift_duty_table';
        $date_field = ($table_type == 'regular') ? 'regular_duty_date' : 'shift_duty_date';

        // Prepare update data
        $update_data = [
            'duty_status' => $duty_status,
            'off_day' => ($duty_status == 'off_day') ? $duty_date : null
        ];

        // If record_id is provided, update existing record
        if (!empty($record_id)) {
            $this->db->where('id', $record_id);
            $result = $this->db->update($table_name, $update_data);
            return $result;
        }

        // Check if record already exists for this staff and date
        $this->db->where('staff_id', $staff_id);
        $this->db->where($date_field, $duty_date);
        $query = $this->db->get($table_name);

        if ($query->num_rows() > 0) {
            // Update existing record
            $existing = $query->row_array();
            $this->db->where('id', $existing['id']);
            $result = $this->db->update($table_name, $update_data);
            return $result;
        } else {
            // Insert new record
            $insert_data = [
                'staff_id' => $staff_id,
                $date_field => $duty_date,
                'duty_status' => $duty_status,
                'off_day' => ($duty_status == 'off_day') ? $duty_date : null,
                'entry_time' => null,
                'exit_time' => null
            ];

            if ($table_type == 'shift') {
                $insert_data['shift_entry_time'] = null;
                $insert_data['shift_exit_time'] = null;
            }

            $result = $this->db->insert($table_name, $insert_data);
            return $result;
        }
    }

    /**
     * Get duty record for a specific staff member on a specific date
     * @param int $staff_id
     * @param string $duty_date (Y-m-d)
     * @param string $table_type (regular/shift)
     * @return array|null
     */
    public function get_duty_record($staff_id, $duty_date, $table_type)
    {
        $table_name = ($table_type == 'regular') ? 'regular_duty_table' : 'shift_duty_table';
        $date_field = ($table_type == 'regular') ? 'regular_duty_date' : 'shift_duty_date';

        $this->db->where('staff_id', $staff_id);
        $this->db->where($date_field, $duty_date);
        $query = $this->db->get($table_name);

        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        return null;
    }

    /**
     * Get all staff duties for a specific month
     * @param string $year_month (Y-m)
     * @param string $table_type (regular/shift)
     * @return array
     */
    public function get_monthly_duties($year_month, $table_type = null)
    {
        $tables = [];
        
        if ($table_type === null || $table_type === 'regular') {
            $tables[] = 'regular_duty_table';
        }
        if ($table_type === null || $table_type === 'shift') {
            $tables[] = 'shift_duty_table';
        }

        $results = [];
        foreach ($tables as $table) {
            $date_field = ($table == 'regular_duty_table') ? 'regular_duty_date' : 'shift_duty_date';
            
            $this->db->select('*');
            $this->db->from($table);
            $this->db->like($date_field, $year_month, 'after');
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                $results[] = $query->result_array();
            }
        }

        // Merge results
        $all_results = [];
        foreach ($results as $result) {
            $all_results = array_merge($all_results, $result);
        }

        return $all_results;
    }

    /**
     * Toggle duty status (on_duty <-> off_day)
     * @param int $staff_id
     * @param string $duty_date (Y-m-d)
     * @param string $table_type (regular/shift)
     * @return array ['success' => bool, 'message' => string]
     */
    public function toggle_duty_status($staff_id, $duty_date, $table_type)
    {
        $record = $this->get_duty_record($staff_id, $duty_date, $table_type);
        
        if ($record) {
            $new_status = ($record['duty_status'] == 'on_duty') ? 'off_day' : 'on_duty';
            $result = $this->update_duty_status(
                $staff_id, 
                $duty_date, 
                $new_status, 
                $table_type, 
                $record['id']
            );
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Status toggled to ' . $new_status,
                    'new_status' => $new_status
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to update status'
                ];
            }
        } else {
            // Create new record with off_day status
            $result = $this->update_duty_status(
                $staff_id, 
                $duty_date, 
                'off_day', 
                $table_type,
                null
            );
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Off day added successfully',
                    'new_status' => 'off_day'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to add off day'
                ];
            }
        }
    }

    /**
     * Check if a staff member has a duty on a specific date
     * @param int $staff_id
     * @param string $duty_date (Y-m-d)
     * @return array ['regular' => bool, 'shift' => bool]
     */
    public function has_duty_on_date($staff_id, $duty_date)
    {
        $result = [
            'regular' => false,
            'shift' => false
        ];

        // Check regular duty
        $this->db->where('staff_id', $staff_id);
        $this->db->where('regular_duty_date', $duty_date);
        $query = $this->db->get('regular_duty_table');
        if ($query->num_rows() > 0) {
            $result['regular'] = true;
        }

        // Check shift duty
        $this->db->where('staff_id', $staff_id);
        $this->db->where('shift_duty_date', $duty_date);
        $query = $this->db->get('shift_duty_table');
        if ($query->num_rows() > 0) {
            $result['shift'] = true;
        }

        return $result;
    }
}