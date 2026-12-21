<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Newhr extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Session validation tracking admin account directly
        if (!$this->session->userdata('hospitaladmin')) {
            redirect('site/login'); 
        }
    }

    /**
     * View render engine mechanism
     */
    public function entry_leave()
    {
        // Fetch data required for initial dropdown loads
        $data['staff_list'] = $this->db->where('is_active', 1)->get('staff')->result_array();
        $data['leave_types'] = $this->db->get('leave_types')->result_array();
        
        $this->load->view('admin/hr/entry_leave', $data);
    }

    /**
     * AJAX Endpoint: Get all leave allocations for the table overview
     */
    public function get_allocations()
    {
        $this->db->select('sld.*, s.name, s.surname, s.employee_id, d.department_name, lt.type as leave_type_name, sub.name as submitted_by_name, sub.surname as submitted_by_surname');
        $this->db->from('staff_leave_details sld');
        $this->db->join('staff s', 'sld.staff_id = s.id', 'left');
        $this->db->join('leave_types lt', 'sld.leave_type_id = lt.id', 'left');
        $this->db->join('staff_attendance sa', 'sa.staff_id = s.id', 'left'); // Adjust if department sits elsewhere
        $this->db->join('department d', 's.department_id = d.id', 'left'); // Example standard join
        $this->db->join('staff sub', 'sld.submitted_by = sub.id', 'left');
        $this->db->order_by('sld.id', 'DESC');
        
        $query = $this->db->get();
        echo json_encode($query->result_array());
    }

    /**
     * AJAX Endpoint: Get specific entitlement limit when selection changes
     */
    public function get_allocation()
    {
        $staff_id = $this->input->post('staff_id');
        $leave_type_id = $this->input->post('leave_type_id');

        $record = $this->db->get_where('staff_leave_details', [
            'staff_id' => $staff_id,
            'leave_type_id' => $leave_type_id
        ])->row_array();

        echo json_encode($record);
    }

    /**
     * AJAX Endpoint: Save or update staff leave allocation settings
     */
    public function save_allocation()
    {
        $staff_id = $this->input->post('staff_id');
        $leave_type_id = $this->input->post('leave_type_id');
        $alloted_leave = $this->input->post('alloted_leave');

        if (empty($staff_id) || empty($leave_type_id) || $alloted_leave === '') {
            echo json_encode(['status' => 'error', 'message' => 'Please fill all required fields.']);
            return;
        }

        $admin_session = $this->session->userdata('hospitaladmin');
        $submitted_by  = isset($admin_session['id']) ? $admin_session['id'] : 0; 

        // Check if an allocation record already exists
        $existing = $this->db->get_where('staff_leave_details', [
            'staff_id' => $staff_id,
            'leave_type_id' => $leave_type_id
        ])->row();

        $data = [
            'alloted_leave' => $alloted_leave,
            'submitted_by'  => $submitted_by,
            'created_at'    => date('Y-m-d H:i:s')
        ];

        if ($existing) {
            // Update action loop
            $this->db->where('id', $existing->id);
            $this->db->update('staff_leave_details', $data);
            echo json_encode(['status' => 'success', 'message' => 'Allocation updated successfully!']);
        } else {
            // Insert fresh action loop
            $data['staff_id'] = $staff_id;
            $data['leave_type_id'] = $leave_type_id;
            $this->db->insert('staff_leave_details', $data);
            echo json_encode(['status' => 'success', 'message' => 'Allocation saved successfully!']);
        }
    }

    /**
     * AJAX Endpoint: Safely delete an allocation row
     */
    public function delete_allocation()
    {
        $id = $this->input->post('id');
        if ($id) {
            $this->db->where('id', $id);
            $this->db->delete('staff_leave_details');
            echo json_encode(['status' => 'success', 'message' => 'Allocation deleted successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid allocation ID payload context']);
        }
    }
}
