<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Patient_registration extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->db->db_debug=false;
        $this->load->library('session');
        $this->load->helper(array('url','form'));
        $this->load->model('Patient_registration_model','registration');
        $this->output->set_header('Cache-Control: no-store, private');
    }

    private function value($key)
    {
        $value=$this->input->post($key,false);
        return is_string($value) ? $value : '';
    }

    private function render($errors=array(),$values=array())
    {
        $token=$this->session->userdata('patient_registration_token');
        if (!$token) {
            $token=bin2hex(random_bytes(32));
            $this->session->set_userdata(array('patient_registration_token'=>$token,'patient_registration_started'=>time()));
        }
        $this->load->view('patient_portal/register',array(
            'errors'=>$errors,'values'=>$values,'registration_token'=>$token,
            'registration_success'=>null
        ));
    }

    public function index()
    {
        if ($this->input->method()==='post') {
            return $this->submit();
        }
        $this->render();
    }

    public function submit()
    {
        if ($this->input->method()!=='post') {
            redirect('patient-register');
            return;
        }
        $token=$this->session->userdata('patient_registration_token');
        if (!is_string($token) || !hash_equals($token,$this->value('registration_token'))) {
            $this->output->set_status_header(400);
            $this->render(array('Please refresh this page and submit the form again.'));
            return;
        }
        if (!$this->registration->consume_limit('registration',$this->input->ip_address(),10,60)) {
            $this->output->set_status_header(429);
            $this->render(array('Too many registration attempts. Please try again later.'));
            return;
        }
        $values=array();
        foreach (array('patient_name','mobileno','email','dob','gender') as $field) {
            $values[$field]=trim($this->value($field));
        }
        $errors=array();
        if ($this->value('company_website')!=='' || time()-(int)$this->session->userdata('patient_registration_started')<2) {
            $errors[]='Please review the form and try again.';
        }
        if (!Patient_registration_model::valid_name($values['patient_name'])) {
            $errors[]='Enter a valid full name using 2–100 characters, without HTML or special symbols.';
        }
        $phone=Patient_registration_model::normalize_phone($values['mobileno']);
        if (!$phone) {
            $errors[]='Enter a valid Bangladesh mobile number, such as 01XXXXXXXXX.';
        }
        if (!Patient_registration_model::valid_email($values['email'])) {
            $errors[]='Enter a valid email address or leave email blank.';
        }
        $today=new DateTimeImmutable('today',new DateTimeZone('Asia/Dhaka'));
        $birth=DateTimeImmutable::createFromFormat('!Y-m-d',$values['dob'],new DateTimeZone('Asia/Dhaka'));
        if (!$birth || $birth->format('Y-m-d')!==$values['dob'] || $birth>$today || $birth<$today->modify('-125 years')) {
            $errors[]='Enter a valid date of birth.';
        }
        if (!in_array($values['gender'],array('Male','Female','Other'),true)) {
            $errors[]='Select your gender.';
        }
        $password=$this->value('password');
        if (mb_strlen($password)<15 || mb_strlen($password)>128) {
            $errors[]='Choose a password with 15–128 characters.';
        } elseif (!hash_equals($password,$this->value('password_confirm'))) {
            $errors[]='The passwords do not match.';
        }
        if ($errors) {
            $this->output->set_status_header(422);
            $this->render($errors,$values);
            return;
        }
        $values['mobileno']=$phone;
        $result=$this->registration->create_account($values,$password);
        if (!$result) {
            $this->output->set_status_header(422);
            $this->render(array('Registration could not be completed. If you already have a Medimine ID, sign in or contact Medimine for help.'),$values);
            return;
        }
        $this->session->unset_userdata(array('patient_registration_token','patient_registration_started'));
        $this->session->sess_regenerate(true);
        $this->session->set_flashdata('patient_registration_success',$result);
        redirect('patient-register/success');
    }

    public function success()
    {
        $success=$this->session->flashdata('patient_registration_success');
        if (!$success) {
            redirect('patient-register');
            return;
        }
        $this->load->view('patient_portal/register',array(
            'registration_success'=>$success,'errors'=>array(),'values'=>array(),'registration_token'=>''
        ));
    }
}
