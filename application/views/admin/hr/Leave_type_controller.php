<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Leave_type_controller extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session', 'form_validation']);
    }

    /**
     * Main action page: Loads staff, duty hours, and leave history
     */
    public function leave_type_action() {
        $data['title'] = 'Staff Duty Hours & Leave Management';

        // Fetch staff dropdown list
        $data['staff_list'] = $this->get_staff_list();

        // Query leave history with staff details
        $this->db->select("staff_leave_type.*, staff.employee_id, COALESCE(NULLIF(CONCAT_WS(' ', staff.name, staff.surname), ''), staff.employee_id) AS staff_name", FALSE);
        $this->db->from('staff_leave_type');
        $this->db->join('staff', 'staff.id = staff_leave_type.staff_id', 'left');
        $this->db->order_by('staff_leave_type.id', 'DESC');
        $data['leave_records'] = $this->db->get()->result_array();

        // Query ONLY staff with assigned duty hours
        $this->db->select("staff_duty_hour.id as duty_id, staff_duty_hour.staff_id, staff_duty_hour.duty_hour_per_working_day AS duty_hours, staff.employee_id, COALESCE(NULLIF(CONCAT_WS(' ', staff.name, staff.surname), ''), staff.employee_id) AS staff_name", FALSE);
        $this->db->from('staff_duty_hour');
        $this->db->join('staff', 'staff.id = staff_duty_hour.staff_id', 'inner');
        if ($this->db->field_exists('is_active', 'staff')) {
            $this->db->where('staff.is_active', 1);
        }
        $this->db->order_by('staff.name', 'ASC');
        $data['duty_records'] = $this->db->get()->result_array();

        // Render Views
        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/staff_leave_type', $data);
        $this->load->view('layout/footer');
    }

    /* ==========================================
       DUTY HOUR ACTIONS (SAVE, UPDATE, DELETE)
    ========================================== */

    public function save_duty_hour() {
        $this->form_validation->set_rules('staff_id', 'Staff', 'required|numeric');
        $this->form_validation->set_rules('duty_hours', 'Duty Hours', 'required|numeric|greater_than[0]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
        } else {
            $duty_id    = $this->input->post('duty_id');
            $staff_id   = $this->input->post('staff_id');
            $duty_hours = $this->input->post('duty_hours');
            $user_id    = $this->session->userdata('user_id') ?? 1;

            if (!empty($duty_id)) {
                // Update existing record
                $this->db->where('id', $duty_id);
                $this->db->update('staff_duty_hour', [
                    'staff_id'                  => $staff_id,
                    'duty_hour_per_working_day' => $duty_hours,
                    'created_by'                => $user_id
                ]);
                $this->session->set_flashdata('success', 'Duty hours updated successfully.');
            } else {
                // Check duplicate insertion for same staff
                $existing = $this->db->get_where('staff_duty_hour', ['staff_id' => $staff_id])->row();
                if ($existing) {
                    $this->db->where('staff_id', $staff_id);
                    $this->db->update('staff_duty_hour', [
                        'duty_hour_per_working_day' => $duty_hours,
                        'created_by'                => $user_id
                    ]);
                    $this->session->set_flashdata('success', 'Duty hours updated for existing staff.');
                } else {
                    $this->db->insert('staff_duty_hour', [
                        'staff_id'                  => $staff_id,
                        'duty_hour_per_working_day' => $duty_hours,
                        'created_at'                => date('Y-m-d H:i:s'),
                        'created_by'                => $user_id
                    ]);
                    $this->session->set_flashdata('success', 'Duty hours set successfully.');
                }
            }
        }
        redirect('admin/Leave_type_controller/leave_type_action');
    }

    public function delete_duty_hour($id) {
        if ($id) {
            $this->db->where('id', $id)->delete('staff_duty_hour');
            $this->session->set_flashdata('success', 'Duty hour record deleted successfully.');
        }
        redirect('admin/Leave_type_controller/leave_type_action');
    }

    /* ==========================================
       LEAVE RECORD ACTIONS (SAVE, UPDATE, DELETE)
    ========================================== */

    public function save_leave_type() {
        $this->form_validation->set_rules('staff_id', 'Staff', 'required|numeric');
        $this->form_validation->set_rules('leave_type', 'Leave Type', 'required|in_list[Paid,Non Paid]');
        $this->form_validation->set_rules('leave_date', 'Leave Date', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
        } else {
            $leave_id = $this->input->post('leave_id');
            $data = [
                'staff_id'   => $this->input->post('staff_id'),
                'leave_type' => $this->input->post('leave_type'),
                'leave_date' => $this->input->post('leave_date'),
                'created_by' => $this->session->userdata('user_id') ?? 1
            ];

            if (!empty($leave_id)) {
                $this->db->where('id', $leave_id)->update('staff_leave_type', $data);
                $this->session->set_flashdata('success', 'Leave record updated successfully.');
            } else {
                $data['created_at'] = date('Y-m-d H:i:s');
                $this->db->insert('staff_leave_type', $data);
                $this->session->set_flashdata('success', 'Leave record saved successfully.');
            }
        }
        redirect('admin/Leave_type_controller/leave_type_action');
    }

    public function delete_leave_type($id) {
        if ($id) {
            $this->db->where('id', $id)->delete('staff_leave_type');
            $this->session->set_flashdata('success', 'Leave record deleted successfully.');
        }
        redirect('admin/Leave_type_controller/leave_type_action');
    }

    /* ==========================================
       HELPER METHODS
    ========================================== */

    private function get_staff_list() {
        $this->db->select("id, employee_id, COALESCE(NULLIF(CONCAT_WS(' ', name, surname), ''), employee_id) AS staff_name", FALSE);
        $this->db->from('staff');
        if ($this->db->field_exists('is_active', 'staff')) {
            $this->db->where('is_active', 1);
        }
        $this->db->order_by('name', 'ASC');
        return $this->db->get()->result_array();
    }
}