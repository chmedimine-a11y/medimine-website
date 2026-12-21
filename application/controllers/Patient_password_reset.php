<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Patient_password_reset extends CI_Controller
{
    public function __construct()
    {
        parent::__construct(); $this->load->database(); $this->db->db_debug=false; $this->load->library('session'); $this->load->helper(array('url','form'));
        $this->load->model('Patient_registration_model','guard'); $this->load->model('Patient_password_reset_model','recovery'); $this->load->library('patient_reset_mailer');
        $this->output->set_header('Cache-Control: no-store, private')->set_header('Referrer-Policy: no-referrer')->set_header('X-Robots-Tag: noindex, nofollow')->set_header('X-Frame-Options: DENY');
    }
    private function value($key) { $v=$this->input->post($key,false); return is_string($v)?$v:''; }
    private function csrf()
    {
        $token=$this->session->userdata('patient_recovery_csrf');
        if (!$token) { $token=bin2hex(random_bytes(32)); $this->session->set_userdata('patient_recovery_csrf',$token); }
        return $token;
    }
    private function valid_post()
    {
        $token=$this->session->userdata('patient_recovery_csrf'); return $this->input->method()==='post' && is_string($token) && hash_equals($token,$this->value('recovery_csrf'));
    }
    private function render($mode,$errors=array(),$message='')
    {
        $this->load->view('patient_portal/email_recovery',array('mode'=>$mode,'errors'=>$errors,'message'=>$message,'csrf'=>$this->csrf(),'delivery_ready'=>$this->patient_reset_mailer->ready()));
    }
    public function index() { $this->render('request'); }
    public function request_link()
    {
        if (!$this->valid_post()) { $this->output->set_status_header(400); $this->render('request',array('Please refresh this page and try again.')); return; }
        if (!$this->guard->consume_limit('reset-ip',$this->input->ip_address(),5,60)) { $this->output->set_status_header(429); $this->render('request',array('Too many requests. Please try again later.')); return; }
        $id=trim($this->value('medimine_id')); $email=strtolower(trim($this->value('email')));
        if (!$id || strlen($id)>40 || !$email || !Patient_registration_model::valid_email($email)) { $this->output->set_status_header(422); $this->render('request',array('Enter your Medimine ID and a valid registered email address.')); return; }
        if (!$this->patient_reset_mailer->ready()) { $this->output->set_status_header(503); $this->render('request',array('Email recovery is temporarily unavailable. Please contact Medimine.')); return; }
        $account_limited=$this->guard->consume_limit('reset-account',$id,3,60);
        if ($account_limited && $this->value('company_website')==='') {
            $issued=$this->recovery->issue($id,$email);
            if ($issued) {
                $url='https://medimine.com.bd/patient-reset-password#token='.$issued['token'];
                if (!$this->patient_reset_mailer->send_reset($issued['email'],$url)) { $this->recovery->invalidate($issued['token']); }
            }
        }
        $this->session->unset_userdata('patient_recovery_csrf');
        $this->render('request',array(),'If the details match an eligible online patient account, a reset link will be sent to the registered email. Check your inbox and spam folder.');
    }
    public function open_link()
    {
        if ($this->input->method()!=='post') { $this->render('open'); return; }
        if (!$this->valid_post()) { $this->output->set_status_header(400); $this->render('request',array('Please open your email link again.')); return; }
        if (!$this->guard->consume_limit('reset-open',$this->input->ip_address(),30,15)) { $this->output->set_status_header(429); $this->render('request',array('Too many attempts. Please try again later.')); return; }
        $token=$this->value('reset_token');
        if (!$this->recovery->valid($token)) { $this->output->set_status_header(400); $this->render('request',array('This reset link is invalid or has expired. Request a new link.')); return; }
        $this->session->set_userdata('patient_reset_pending',$token); $this->session->unset_userdata('patient_recovery_csrf'); $this->session->sess_regenerate(true);
        $this->render('reset');
    }
    public function save_password()
    {
        if (!$this->valid_post()) { $this->output->set_status_header(400); $this->render('request',array('Please open your email link again.')); return; }
        if (!$this->guard->consume_limit('reset-save',$this->input->ip_address(),10,15)) { $this->output->set_status_header(429); $this->render('request',array('Too many attempts. Please try again later.')); return; }
        $token=$this->session->userdata('patient_reset_pending'); $password=$this->value('password');
        if (!$this->recovery->valid($token)) { $this->output->set_status_header(400); $this->render('request',array('This reset link is invalid or has expired. Request a new link.')); return; }
        if (!Patient_registration_model::valid_password($password) || !hash_equals($password,$this->value('password_confirm'))) { $this->output->set_status_header(422); $this->render('reset',array('Use 15–128 characters and enter the same password twice.')); return; }
        if (!$this->recovery->reset($token,$password)) { $this->output->set_status_header(400); $this->render('request',array('This link can no longer be used. Request a new link.')); return; }
        $this->session->unset_userdata(array('patient_reset_pending','patient_recovery_csrf','patient_portal')); $this->session->sess_regenerate(true); $this->render('success');
    }
}
