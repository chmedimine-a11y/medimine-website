<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ship_project_controler extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Example_model');
        $this->load->library('session');
        $this->load->helper(['url','form']);
    }

    /* ========== LOGIN PAGE ========== */
    public function index() {
        $this->load->view('ship_login');
    }

    /* ========== LOGIN CHECK ========== */
    public function login_check() {

        $login_type = $this->input->post('login_type');

        /* ================= STUDENT LOGIN ================= */
        if ($login_type === 'student') {

            $guardian_mobile = trim($this->input->post('guardian_mobile'));
            $medimine_id     = trim($this->input->post('medimine_id'));

            $student = $this->Example_model->student_login(
                $guardian_mobile,
                $medimine_id
            );

            if ($student) {
                $this->session->set_userdata([
                    'user_id'   => $student->id,
                    'user_type' => 'student',
                    'logged_in' => true
                ]);
                redirect('students/dashboard');
            }
        }

        /* ================= PRINCIPAL LOGIN ================= */
        if ($login_type === 'principal') {

            $email    = trim($this->input->post('email'));
            $password = md5($this->input->post('password'));

            $principal = $this->Example_model->principal_login(
                $email,
                $password
            );

            if ($principal) {
                $this->session->set_userdata([
                    'user_id'   => $principal->id,
                    'user_type' => 'principal',
                    'logged_in' => true
                ]);
                redirect('principal/dashboard');
            }
        }

        $this->session->set_flashdata('error', 'Invalid login credentials');
        redirect('ship-login');
    }

    /* ========== LOGOUT ========== */
    public function logout() {
        $this->session->sess_destroy();
        redirect('ship-login');
    }
}
