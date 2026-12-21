<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Apply_for_partnership extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('form_validation');
        $this->load->library('investment_plan');
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function index() {
        $this->db->where_in('status', array('Open', 'Under Construction'));
        $data['branches'] = $this->db->get('hospital_branch')->result_array();
        
        $data['investment_plans'] = $this->investment_plan->options();
        $data['pageTitle'] = 'Medimine Healthcare Ltd.';
        $data['browserTitle'] = 'Medimine Healthcare Ltd.';
        $data['partnershipPage'] = TRUE;
        $this->load->view('themes/sky_blue/header', $data);
        $this->load->view('partnership_application', $data);
        $this->load->view('themes/sky_blue/footer', $data);
    }

    public function submit() {
        // Set basic validation rules
        $this->form_validation->set_rules('hospital_branch_id', 'Branch', 'required');
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('contact_no', 'Phone Number', 'required|trim');
        $this->form_validation->set_rules('gender', 'Gender', 'required');
        $this->form_validation->set_rules('local_address', 'Local Address', 'required|trim');
        $this->form_validation->set_rules('permanent_address', 'Permanent Address', 'required|trim');
        $this->form_validation->set_rules('investment_type', 'Investment Type', 'required');
        
        $this->form_validation->set_rules('investment_period', 'Investment Period', 'required');
        $this->form_validation->set_rules('interested_amount', 'Interested Amount', 'required');
        $preference = $this->investment_plan->validate((array) $this->input->post(NULL, TRUE));
        if (isset($preference['error'])) {
            $this->session->set_flashdata('error', $preference['error']);
            redirect('Apply_for_investment');
            return;
        }

        $this->form_validation->set_rules('password', 'Password', 'required|min_length[15]');
        $this->form_validation->set_rules('tmc_accepted', 'Terms and Conditions', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('Apply_for_investment');
        } else {
            // Check if email already exists
            $this->db->where('email', $this->input->post('email', TRUE));
            $email_check = $this->db->get('staff')->row();
            
            if ($email_check) {
                $this->session->set_flashdata('error', 'This email is already registered. Please use a different email.');
                redirect('Apply_for_investment');
            }

            $this->db->trans_start();

            // 1. Insert into staff table
            $staff_data = array(
                'hospital_branch_id' => $this->input->post('hospital_branch_id', TRUE),
                'name'               => $this->input->post('name', TRUE),
                'email'              => $this->input->post('email', TRUE),
                'contact_no'         => $this->input->post('contact_no', TRUE),
                'gender'             => $this->input->post('gender', TRUE),
                'dob'                => $this->input->post('dob') ? $this->input->post('dob') : NULL,
                'marital_status'     => '',
                'local_address'      => $this->input->post('local_address', TRUE),
                'permanent_address'  => $this->input->post('permanent_address', TRUE),
                'password'           => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'note'               => $this->input->post('note', TRUE) ? $this->input->post('note', TRUE) : '',
                'image'              => '',
                // WhatsApp status: 'Yes' if checked, 'No' if unchecked
                'whatsapp_status'    => $this->input->post('whatsapp_status') ? 'Yes' : 'No',
                'is_active'          => 0
            );

            $this->db->insert('staff', $staff_data);
            $staff_id = $this->db->insert_id();

            if (!$staff_id) {
                // Get the actual error
                $error = $this->db->error();
                error_log('Staff Insert Error: ' . $error['message']);
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', 'Registration failed: ' . $error['message']);
                redirect('Apply_for_investment');
            }

            // 2. Assign Investor Role (id: 27)
            $role_data = array(
                'role_id'  => 27,
                'staff_id' => $staff_id
            );
            
            $this->db->insert('staff_roles', $role_data);
            
            if ($this->db->affected_rows() == 0) {
                error_log('Role assignment failed for staff_id: ' . $staff_id);
            }

            // 3. Insert into investment_information table
            $investment_data = array_merge($preference['data'], array(
                'staff_id'          => $staff_id,
                'status'            => 'Pending',
                'note'              => $this->input->post('note', TRUE) ? $this->input->post('note', TRUE) : '',
                'created_by'        => $staff_id,
                'created_at'        => date('Y-m-d H:i:s'),
                'updated_at'        => date('Y-m-d H:i:s')
            ));

            $this->db->insert('investment_information', $investment_data);

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $error = $this->db->error();
                error_log('Transaction Error: ' . $error['message']);
                $this->session->set_flashdata('error', 'Registration failed: ' . $error['message']);
                redirect('Apply_for_investment');
            } else {
                // Set success message
                $this->session->set_flashdata('success', 'Application submitted successfully!');
                redirect('Apply_for_investment');
            }
        }
    }
}
?>