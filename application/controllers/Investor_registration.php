<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Investor_registration extends CI_Controller {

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
        $this->config->load('investor_registration_topics');
        $data['investment_details'] = array();
        $data['selected_investment_type'] = '';
        $requested_plan = $this->input->get('plan');
        foreach ($this->config->item('investor_registration_topics') as $name => $topic) {
            if (!isset($data['investment_plans'][$name])) continue;
            $data['investment_details'][$name] = array('url' => site_url('investor-registration/details/' . $topic['slug']));
            if (is_string($requested_plan) && $requested_plan === $topic['slug']) $data['selected_investment_type'] = $name;
        }

        $data['pageTitle'] = 'Medimine Healthcare Ltd.';
        $data['browserTitle'] = 'Medimine Healthcare Ltd.';
        $data['partnershipPage'] = TRUE;
        $this->config->load('landing');
        $data['landing_links'] = $this->config->item('landing_links');
        $data['selected_branch'] = (string) $this->input->get('hao', TRUE);
        $data['selected_project'] = (string) $this->input->get('project', TRUE);
        // Match catalog punctuation to existing branch names, without changing stored names.
        $normalize = function ($name) { return strtolower(preg_replace('/[^a-z0-9]+/i', '', $name)); };
        if ($data['selected_branch'] === '' && $data['selected_project'] !== '') {
            foreach ($data['branches'] as $branch) {
                if ($normalize($branch['branch_name']) === $normalize($data['selected_project'])) {
                    $data['selected_branch'] = (string) $branch['id'];
                    break;
                }
            }
        }
        $data['title'] = 'Investor registration';
        $data['content_view'] = 'investor_registration';
        $this->load->view('landing/content', $data);
    }

    public function details($slug = '') {
        $this->config->load('investor_registration_topics');
        $this->config->load('landing');
        $plans = $this->investment_plan->options();
        foreach ($this->config->item('investor_registration_topics') as $name => $topic) {
            if ($topic['slug'] !== $slug || !isset($plans[$name])) continue;
            $data = array(
                'title' => $name . ' | Investment details',
                'landing_links' => $this->config->item('landing_links'),
                'plan_name' => $name, 'plan' => $plans[$name], 'topic' => $topic,
                'apply_url' => site_url('investor-registration') . '?plan=' . rawurlencode($slug) . '#investment_type',
                'content_view' => 'investor_registration_topic'
            );
            $this->load->view('landing/content', $data);
            return;
        }
        show_404();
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
            redirect('investor-registration');
            return;
        }

        $this->form_validation->set_rules('password', 'Password', 'required|min_length[4]|max_length[30]');
        $this->form_validation->set_rules('tmc_accepted', 'Terms and Conditions', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('investor-registration');
        } else {
            // Check if email already exists
            $this->db->where('email', $this->input->post('email', TRUE));
            $email_check = $this->db->get('staff')->row();
            
            if ($email_check) {
                $this->session->set_flashdata('error', 'This email is already registered. Please use a different email.');
                redirect('investor-registration');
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
                redirect('investor-registration');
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
                redirect('investor-registration');
            } else {
                // Set success message
                $this->session->set_flashdata('success', 'Application submitted successfully!');
                redirect('investor-registration');
            }
        }
    }
}
?>