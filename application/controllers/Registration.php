<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Registration extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('ship_model');

        // Enable CORS for AJAX requests
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
    }

    public function index() {
        $data = [
            'title' => 'Student Registration | SHIP',
            'active_menu' => 'registration'
        ];

        $this->load->view('ship/header', $data);
        $this->load->view('ship/sidebar', $data);
        $this->load->view('ship/registration', $data);
    }

    /**
     * Get latest Medimine ID for AJAX
     */
    public function get_latest_medimine_id() {
        $this->load->model('Patient_mhid_model');
        $id=$this->Patient_mhid_model->preview($this->input->post('mobileno',true));
        $this->output->set_content_type('application/json')->set_output(json_encode(array('success'=>true,'status'=>'success','next_id'=>$id,'next_medimine_id'=>$id)));
    }

    /**
     * Save student registration via AJAX
     */
    public function save_student() {
        header('Content-Type: application/json');
        $response = ['success' => false, 'message' => '', 'field_errors' => [], 'medimine_id' => ''];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $response['message'] = 'Invalid request method';
            echo json_encode($response);
            return;
        }

        try {
            // Generate Medimine ID if empty
            $medimine_id = trim($this->input->post('medimine_id', TRUE));
            $medimine_id = 'AUTO';

            // Collect form data
            $data = [
                'patient_name' => trim($this->input->post('patient_name', TRUE)),
                'father_name' => trim($this->input->post('father_name', TRUE)),
                'father_mobile' => trim($this->input->post('father_mobile', TRUE)),
                'mother_name' => trim($this->input->post('mother_name', TRUE)),
                'mother_mobile' => trim($this->input->post('mother_mobile', TRUE)),
                'guardian_name' => trim($this->input->post('guardian_name', TRUE)),
                'guardian_mobile' => trim($this->input->post('guardian_mobile', TRUE)),
                'institute_id' => $this->input->post('institute_id', TRUE),
                'institute_name' => trim($this->input->post('institute_name', TRUE)),
                'class' => $this->input->post('class', TRUE),
                'section' => $this->input->post('section', TRUE),
                'group_name' => $this->input->post('group_name', TRUE),
                'roll' => $this->input->post('roll', TRUE),
                'student_id' => trim($this->input->post('student_id', TRUE)),
                'blood_group' => $this->input->post('blood_group', TRUE),
                'dob' => $this->input->post('dob', TRUE),
                'gender' => $this->input->post('gender', TRUE),
                'permanent_address' => trim($this->input->post('permanent_address', TRUE)),
                'present_address' => trim($this->input->post('present_address', TRUE)),
                'medimine_id' => $medimine_id,
                'patient_type' => $this->input->post('patient_type', TRUE) ?: 'SHIP',
                'date_entry' => $this->input->post('date_entry', TRUE) ?: date('Y-m-d'),
                'age' => $this->input->post('age', TRUE) ?: 0,
                'is_active' => 'yes',
                'lang_id' => 1,
                'organisation_id' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'mobileno' => $this->input->post('guardian_mobile', TRUE), // Primary contact
                'address' => trim($this->input->post('present_address', TRUE))
            ];

            // Validation
            $errors = [];

            // Check duplicate Medimine ID
            

            // Check duplicate Student ID
            if (!empty($data['student_id'])) {
                $this->db->where('student_id', $data['student_id']);
                if ($this->db->get('patients')->num_rows() > 0) {
                    $errors['student_id'] = 'এই স্টুডেন্ট আইডি ইতিমধ্যে ব্যবহৃত হয়েছে';
                }
            }

            // Mobile validation (Bangladeshi format)
            $mobile_fields = ['father_mobile', 'mother_mobile', 'guardian_mobile'];
            foreach ($mobile_fields as $field) {
                if (!preg_match('/^01[3-9]\d{8}$/', $data[$field])) {
                    $errors[$field] = 'সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন (উদাহরণ: 01xxxxxxxxx)';
                }
            }

            // Required fields validation
            $required_fields = ['patient_name', 'father_name', 'mother_name', 'guardian_name', 'institute_id', 'class', 'section', 'group_name', 'roll', 'student_id', 'blood_group', 'dob', 'gender', 'permanent_address', 'present_address', 'patient_type'];
            foreach ($required_fields as $field) {
                if (empty($data[$field])) {
                    $errors[$field] = 'এই তথ্যটি আবশ্যক';
                }
            }

            if (!empty($errors)) {
                $response['field_errors'] = $errors;
                $response['message'] = 'দয়া করে তথ্যগুলো সঠিকভাবে পূরণ করুন';
                echo json_encode($response);
                return;
            }

            // Insert into database
            $this->db->trans_start();
            $insert_success = $this->db->insert('patients', $data);
            $insert_id = $this->db->insert_id();
            $this->db->trans_complete();

            if ($insert_success) {
                $response['success'] = true;
                $response['message'] = 'শিক্ষার্থী সফলভাবে রেজিস্ট্রেশন করা হয়েছে!';
                $response['insert_id'] = $insert_id;
                $response['medimine_id'] = $this->db->select('medimine_id')->get_where('patients',array('id'=>$insert_id))->row()->medimine_id;
            } else {
                $db_error = $this->db->error();
                $response['message'] = 'ডাটাবেস সংরক্ষণ ব্যর্থ: ' . $db_error['message'];
            }
        } catch (Exception $e) {
            $response['message'] = 'ত্রুটি: ' . $e->getMessage();
        }

        echo json_encode($response);
    }
}
