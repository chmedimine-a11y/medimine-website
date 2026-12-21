<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Survey extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // 🔥 Convert checkbox array → string
    private function toString($data) {
        if (is_array($data)) {
            $data = array_filter($data);
            return implode(', ', $data);
        }
        return $data ? $data : '';
    }

    // =========================
    // 🔹 FRONTEND SURVEY SUBMIT
    // =========================
    public function index() {

        if ($this->input->server('REQUEST_METHOD') == 'POST') {

            $insert_data = array(
                'name'    => $this->input->post('name', TRUE),
                'phone'   => $this->input->post('phone', TRUE),
                'gender'  => $this->input->post('gender', TRUE),
                'address' => $this->input->post('address', TRUE),

                // checkbox fields
                'q1'  => $this->toString($this->input->post('q1')),
                'q2'  => $this->toString($this->input->post('q2')),
                'q5'  => $this->toString($this->input->post('q5')),
                'q7'  => $this->toString($this->input->post('q7')),
                'q10' => $this->toString($this->input->post('q10')),

                // normal fields
                'q3'  => $this->input->post('q3', TRUE),
                'q4'  => $this->input->post('q4', TRUE),
                'q6'  => $this->input->post('q6', TRUE),
                'q8'  => $this->input->post('q8', TRUE),
                'q9'  => $this->input->post('q9', TRUE),
                'q11' => $this->input->post('q11', TRUE),
                'q12' => $this->input->post('q12', TRUE),

                'status' => 'available',
                'created_at' => date('Y-m-d H:i:s')
            );

            if ($this->db->insert('survey', $insert_data)) {

                echo "<script>
                    alert('Submitted Successfully');
                    window.location.href='".base_url()."';
                </script>";

            } else {
                echo "<h3 style='color:red;'>Database Error!</h3>";
            }

        } else {
            $this->load->view('survey_view');
        }
    }

    // =========================
    // 🔹 ADMIN DASHBOARD
    // =========================
    public function survey_point() {

        if (!$this->rbac->hasPrivilege('survey_point', 'can_view')) {
            access_denied();
        }

        // Total Survey
        $data['total_survey'] = $this->db->count_all('survey');

        // Total Filled Survey
        $data['total_filled'] = $this->db
            ->where('status', 'applied')
            ->count_all_results('survey');

        // Total Token
        $data['total_token'] = $this->db->count_all('token_code');

        // Used Token
        $data['total_used_token'] = $this->db
            ->where('status', 'used')
            ->count_all_results('used_token');

        // Token used on survey
        $data['survey_token_used'] = $this->db->count_all('used_token');

        $this->load->view('layout/header');
        $this->load->view('admin/survey/survey_point', $data);
        $this->load->view('layout/footer');
    }


    // =========================
    // 🔹 SURVEY LIST
    // =========================
   public function survey_list() {

    if (!$this->rbac->hasPrivilege('survey_point', 'can_view')) {
        access_denied();
    }

    $data['survey_list'] = $this->db
        ->order_by('id', 'DESC')
        ->get('survey')
        ->result_array();

    // ✅ FIX: load tokens
    $data['tokens'] = $this->db
        ->where('is_active', 1)
        ->get('token_code')
        ->result_array();

    $this->load->view('layout/header');
    $this->load->view('admin/survey/survey_list', $data);
    $this->load->view('layout/footer');
}

public function view_survey($id) {

    if (!$this->rbac->hasPrivilege('survey_point', 'can_view')) {
        access_denied();
    }

    $data['survey'] = $this->db->get_where('survey', ['id' => $id])->row_array();
    $data['tokens'] = $this->db->get_where('token_code', ['is_active' => 1])->result_array();

    $this->load->view('layout/header');
    $this->load->view('admin/survey/view_survey', $data);
    $this->load->view('layout/footer');
}

public function apply_token($survey_id, $token_number) {

    // update survey table
    $this->db->where('id', $survey_id);
    $this->db->update('survey', [
        'coupon_code' => $token_number,
        'status' => 'applied'
    ]);

    // optional: mark token used (if you want)
    $this->db->where('token_number', $token_number);
    $this->db->update('token_code', [
        'status' => 'Stopped',
        'is_active' => 0
    ]);

    $this->session->set_flashdata('success', 'Token applied successfully');

    redirect('admin/survey/survey_list');
}

}