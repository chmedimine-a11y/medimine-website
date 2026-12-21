<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Join_Survey extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // ডাটাবেস এবং ইউআরএল হেল্পার লোড করা
        $this->load->database();
        $this->load->helper('url');
        $this->load->library('form_validation');

        // বাংলাদেশের সঠিক সময় সেট করা
        date_default_timezone_set('Asia/Dhaka');
    }

    public function index() {

        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $phone = trim($this->input->post('phone'));
            if (!preg_match('/^01[0-9]{9}$/', $phone)) {
                echo "<script>
                        alert('Please enter a valid 11 digit mobile number starting with 01.');
                        window.history.back();
                      </script>";
                return;
            }

            // ==========================================
            // চেকবক্স হ্যান্ডলিং (অ্যারে থেকে স্ট্রিং-এ রূপান্তর)
            // ==========================================

            // Q1: স্বাস্থ্যসেবার সমস্যা
            $q1_post = $this->input->post('q1');
            $q1_final = is_array($q1_post) ? implode(', ', array_filter($q1_post)) : '';

            // Q2: স্বাস্থ্যসেবা প্রদানকারীর কাছে প্রত্যাশা (এররটি এখানেই ছিল)
            $q2_post = $this->input->post('q2');
            $q2_final = is_array($q2_post) ? implode(', ', array_filter($q2_post)) : '';

            // Q5: গত ৬ মাসের উপসর্গ
            $q5_post = $this->input->post('q5');
            $q5_final = is_array($q5_post) ? implode(', ', array_filter($q5_post)) : '';

            // Q7: বর্তমান রোগসমূহ
            $q7_post = $this->input->post('q7');
            $q7_final = is_array($q7_post) ? implode(', ', array_filter($q7_post)) : '';

            // Q10: আগ্রহের বিষয়
            $q10_post = $this->input->post('q10');
            $q10_final = is_array($q10_post) ? implode(', ', array_filter($q10_post)) : '';

            // ========================
            // ইনসার্ট করার জন্য ডাটা অ্যারে
            // ========================
            $insert_data = array(
                'name'        => $this->input->post('name'),
                'age'         => $this->input->post('age'),
                'phone'       => $phone,
                'address'     => $this->input->post('address'),
                'gender'      => $this->input->post('gender'),
                'profession'  => $this->input->post('profession'),
                'q1'          => $q1_final,
                'q2'          => $q2_final, // এখন এটি স্ট্রিং হিসেবে সেভ হবে
                'q3'          => $this->input->post('q3'),
                'q4'          => $this->input->post('q4'),
                'q5'          => $q5_final,
                'q6'          => $this->input->post('q6'),
                'q7'          => $q7_final,
                'q8'          => $this->input->post('q8'),
                'q9'          => $this->input->post('q9'),
                'q10'         => $q10_final,
                'q11'         => $this->input->post('q11'),
                'q12'         => $this->input->post('q12'),
                'created_at'  => date('Y-m-d H:i:s')
            );

            // ========================
            // ডাটাবেসে সেভ করা
            // ========================
            if ($this->db->insert('survey', $insert_data)) {
                echo "<script>
                        alert('Submitted Successfully!');
                        window.location.href='".base_url('Test')."';
                      </script>";
            } else {
                echo "<h3 style='color:red; text-align:center;'>Database Error! Please try again.</h3>";
            }

        } else {
            // ফর্ম ভিউ লোড করা
            $this->load->view('survey_view');
        }
    }
}
