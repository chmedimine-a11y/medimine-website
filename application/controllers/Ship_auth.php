<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ship_auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load dependencies
        $this->load->model('Ship_project_modle');
        $this->load->library('session');
        $this->load->helper('url');
    }

    /**
     * Display Login Page or Redirect Logged-in Users
     */
    public function index() {
        if ($this->session->userdata('logged_in') === TRUE) {
            $user_type = $this->session->userdata('user_type');

            if ($user_type === 'principal') {
                redirect('principal/dashboard');
            } elseif ($user_type === 'manager') {
                redirect('ship/dashboard');
            } else {
                redirect('students_profile/dashboard');
            }
            return;
        }
        $this->load->view('ship_login');
    }

    /**
     * Process Login for Students, Principals, and Managers
     */
    public function login_process() {
        // These inputs come from the 'ship_login' view
        $id_email = $this->input->post('id_email');
        $pass_mobile = $this->input->post('pass_mobile');

        // 1. Try Manager Login (Using Email & Password from patients table)
        $manager = $this->Ship_project_modle->login_manager($id_email, $pass_mobile);
        if ($manager) {
            $data = [
                'user_id'   => $manager['id'],
                'name'      => $manager['patient_name'],
                'user_type' => 'manager',
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($data);
            redirect('ship/dashboard');
            return;
        }

        // 2. Try Student Login (Using Medimine ID & Guardian Mobile from patients table)
        $student = $this->Ship_project_modle->login_student($id_email, $pass_mobile);
        if ($student) {
            $data = [
                'user_id'   => $student['id'],
                'name'      => $student['patient_name'],
                'user_type' => 'student',
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($data);
            redirect('students_profile/my_report');
            return;
        }

        // 3. Try Principal Login (Using Email & Password from ship_author table)
        $principal = $this->Ship_project_modle->login_principal($id_email, $pass_mobile);
        if ($principal) {
            $data = [
                'user_id'   => $principal['id'],
                'name'      => $principal['name'],
                'user_type' => 'principal',
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($data);
            redirect('principal/dashboard');
            return;
        }

        // If all checks fail
        $this->session->set_flashdata('error', 'Login Failed! Check your credentials.');
        redirect('ship_auth');
    }

    /**
     * Destroy Session and Logout
     */
    public function logout() {
        $this->session->sess_destroy();
        redirect('ship_auth');
    }
}