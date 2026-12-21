<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ship_settings extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Load necessary libraries
        $this->load->model('ship_setting_model');
        $this->load->library('form_validation');
        
        // Check if rbac library exists and load it
        if (!isset($this->rbac)) {
            // Try to load it if available
            if (file_exists(APPPATH . 'libraries/Rbac.php')) {
                $this->load->library('rbac');
            }
        }
    }
    
    public function index() {
        $this->school_list();
    }
    
    // School List View
    public function school_list() {
        // Pass rbac to view if it exists
        $data['title'] = 'SHIP - School List';
        $data['schools'] = $this->ship_setting_model->get_all_schools();
        $data['active_menu'] = 'school_list';
        
        // If rbac exists, pass it to view
        if (isset($this->rbac)) {
            $data['rbac'] = $this->rbac;
        }
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/ship_settings/sidebar', $data);
        $this->load->view('admin/ship_settings/school_list', $data);
        $this->load->view('layout/footer');
    }
    
    // Add School View
    public function add_school_view() {
        $data['title'] = 'SHIP - Add New School';
        $data['active_menu'] = 'add_school';
        
        // If rbac exists, pass it to view
        if (isset($this->rbac)) {
            $data['rbac'] = $this->rbac;
        }
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/ship_settings/sidebar', $data);
        $this->load->view('admin/ship_settings/add_school', $data);
        $this->load->view('layout/footer');
    }
    
    // Edit School View
    public function edit_school_view($id = null) {
        if (!$id) {
            redirect('admin/ship_settings/school_list');
        }
        
        $data['title'] = 'SHIP - Edit School';
        $data['school'] = $this->ship_setting_model->get_school_by_id($id);
        $data['active_menu'] = 'edit_school';
        
        if (!$data['school']) {
            $this->session->set_flashdata('error', 'School not found');
            redirect('admin/ship_settings/school_list');
        }
        
        // If rbac exists, pass it to view
        if (isset($this->rbac)) {
            $data['rbac'] = $this->rbac;
        }
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/ship_settings/sidebar', $data);
        $this->load->view('admin/ship_settings/edit_school', $data);
        $this->load->view('layout/footer');
    }
    
    // Status Update View
    public function update_status_view() {
        $data['title'] = 'SHIP - Update School Status';
        $data['schools'] = $this->ship_setting_model->get_all_schools();
        $data['active_menu'] = 'update_status';
        
        // If rbac exists, pass it to view
        if (isset($this->rbac)) {
            $data['rbac'] = $this->rbac;
        }
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/ship_settings/sidebar', $data);
        $this->load->view('admin/ship_settings/update_status', $data);
        $this->load->view('layout/footer');
    }
    
    // Remove School View
    public function remove_school_view() {
        $data['title'] = 'SHIP - Remove School';
        $data['schools'] = $this->ship_setting_model->get_all_schools();
        $data['active_menu'] = 'remove_school';
        
        // If rbac exists, pass it to view
        if (isset($this->rbac)) {
            $data['rbac'] = $this->rbac;
        }
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/ship_settings/sidebar', $data);
        $this->load->view('admin/ship_settings/remove_school', $data);
        $this->load->view('layout/footer');
    }
    
    // Save new school (AJAX)
    public function save_school() {
        $this->form_validation->set_rules('institute', 'School Name', 'trim|required');
        $this->form_validation->set_rules('school_code', 'School Code', 'trim|required|callback_check_school_code_unique');
        $this->form_validation->set_rules('address', 'Address', 'trim|required');
        $this->form_validation->set_rules('school_type', 'School Type', 'trim|required');
        
        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'success' => false,
                'message' => validation_errors()
            );
        } else {
            $data = array(
                'institute' => $this->input->post('institute'),
                'school_code' => $this->input->post('school_code'),
                'address' => $this->input->post('address'),
                'school_type' => $this->input->post('school_type'),
                'status' => $this->input->post('status'),
                'date_added' => date('Y-m-d H:i:s')
            );
            
            $result = $this->ship_setting_model->save_school($data);
            
            if ($result) {
                $response = array(
                    'success' => true,
                    'message' => 'School added successfully!'
                );
            } else {
                $response = array(
                    'success' => false,
                    'message' => 'Failed to add school. Please try again.'
                );
            }
        }
        
        echo json_encode($response);
    }
    
    // Update school (AJAX)
    public function update_school() {
        $id = $this->input->post('id');
        
        $this->form_validation->set_rules('institute', 'School Name', 'trim|required');
        $this->form_validation->set_rules('school_code', 'School Code', 'trim|required|callback_check_school_code_unique[' . $id . ']');
        $this->form_validation->set_rules('address', 'Address', 'trim|required');
        $this->form_validation->set_rules('school_type', 'School Type', 'trim|required');
        
        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'success' => false,
                'message' => validation_errors()
            );
        } else {
            $data = array(
                'institute' => $this->input->post('institute'),
                'school_code' => $this->input->post('school_code'),
                'address' => $this->input->post('address'),
                'school_type' => $this->input->post('school_type'),
                'status' => $this->input->post('status')
            );
            
            $result = $this->ship_setting_model->update_school($id, $data);
            
            if ($result) {
                $response = array(
                    'success' => true,
                    'message' => 'School updated successfully!'
                );
            } else {
                $response = array(
                    'success' => false,
                    'message' => 'Failed to update school. Please try again.'
                );
            }
        }
        
        echo json_encode($response);
    }
    
    // Delete school (AJAX)
    public function delete_school() {
        $id = $this->input->post('id');
        
        // Check if school exists
        $school = $this->ship_setting_model->get_school_by_id($id);
        
        if (empty($school)) {
            $response = array(
                'success' => false,
                'message' => 'School not found!'
            );
        } else {
            $result = $this->ship_setting_model->delete_school($id);
            
            if ($result) {
                $response = array(
                    'success' => true,
                    'message' => 'School deleted successfully!'
                );
            } else {
                $response = array(
                    'success' => false,
                    'message' => 'Failed to delete school. Please try again.'
                );
            }
        }
        
        echo json_encode($response);
    }
    
    // Change status (AJAX)
    public function change_status() {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        
        // Check if school exists
        $school = $this->ship_setting_model->get_school_by_id($id);
        
        if (empty($school)) {
            $response = array(
                'success' => false,
                'message' => 'School not found!'
            );
        } else {
            $data = array(
                'status' => $status
            );
            
            $result = $this->ship_setting_model->update_school($id, $data);
            
            if ($result) {
                $response = array(
                    'success' => true,
                    'message' => 'Status changed successfully!'
                );
            } else {
                $response = array(
                    'success' => false,
                    'message' => 'Failed to change status. Please try again.'
                );
            }
        }
        
        echo json_encode($response);
    }
    
    // Get school data for editing (AJAX)
    public function get_school_data() {
        $id = $this->input->post('id');
        $school = $this->ship_setting_model->get_school_by_id($id);
        
        if ($school) {
            $response = array(
                'success' => true,
                'data' => $school
            );
        } else {
            $response = array(
                'success' => false,
                'message' => 'School not found!'
            );
        }
        
        echo json_encode($response);
    }
    
    // Get all schools for dropdown (AJAX)
    public function get_schools_dropdown() {
        $schools = $this->ship_setting_model->get_all_schools();
        
        if ($schools) {
            $response = array(
                'success' => true,
                'data' => $schools
            );
        } else {
            $response = array(
                'success' => false,
                'message' => 'No schools found!'
            );
        }
        
        echo json_encode($response);
    }
    
    // Custom validation: Check if school code is unique
    public function check_school_code_unique($school_code, $id = null) {
        $exists = $this->ship_setting_model->check_school_code($school_code, $id);
        
        if ($exists) {
            $this->form_validation->set_message('check_school_code_unique', 'School code already exists');
            return false;
        }
        return true;
    }
}