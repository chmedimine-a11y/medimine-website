<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Mediminer_registration extends CI_Controller
{
    public function __construct()
    {
        parent::__construct(); $this->load->database(); $this->db->db_debug=false;
        $this->load->library('session'); $this->load->helper(array('url','form'));
        $this->load->model('Patient_registration_model','registration_guard');
        $this->load->model('Mediminer_registration_model','staff_requests');
        $this->output->set_header('Cache-Control: no-store, private');
    }
    private function value($key) { $v=$this->input->post($key,false); return is_string($v)?trim($v):''; }
    private function render($errors=array(),$values=array())
    {
        $token=$this->session->userdata('mediminer_request_token');
        if (!$token) { $token=bin2hex(random_bytes(32)); $this->session->set_userdata(array('mediminer_request_token'=>$token,'mediminer_request_started'=>time())); }
        $this->load->view('mediminer_registration',array('errors'=>$errors,'values'=>$values,'request_token'=>$token,'success'=>null,'positions'=>Mediminer_registration_model::positions()));
    }
    public function index() { if ($this->input->method()==='post') { return $this->submit(); } $this->render(); }
    public function submit()
    {
        if ($this->input->method()!=='post') { redirect('mediminer-register'); return; }
        $token=$this->session->userdata('mediminer_request_token');
        if (!is_string($token) || !hash_equals($token,$this->value('request_token'))) { $this->output->set_status_header(400); $this->render(array('Please refresh this page and submit the form again.')); return; }
        if (!$this->registration_guard->consume_limit('staff_registration',$this->input->ip_address(),5,60)) { $this->output->set_status_header(429); $this->render(array('Too many requests. Please try again later.')); return; }
        $values=array(); foreach(array('full_name','mobile','email','position','department') as $key) { $values[$key]=$this->value($key); }
        $values['email']=strtolower($values['email']); $errors=array();
        if ($this->value('company_website')!=='' || time()-(int)$this->session->userdata('mediminer_request_started')<2) { $errors[]='Please review the form and try again.'; }
        if (!Patient_registration_model::valid_name($values['full_name'])) { $errors[]='Enter your full name using 2–100 characters, without HTML or special symbols.'; }
        $mobile=Patient_registration_model::normalize_phone($values['mobile']);
        if (!$mobile) { $errors[]='Enter a valid Bangladesh mobile number.'; }
        if (!$values['email'] || !Patient_registration_model::valid_email($values['email'])) { $errors[]='Enter a valid email address.'; }
        if (!in_array($values['position'],Mediminer_registration_model::positions(),true)) { $errors[]='Select your staff position.'; }
        if ($values['department']!=='' && !Patient_registration_model::valid_name($values['department'])) { $errors[]='Enter a valid department name or leave it blank.'; }
        if ($errors) { $this->output->set_status_header(422); $this->render($errors,$values); return; }
        $values['mobile']=$mobile; $result=$this->staff_requests->create_request($values);
        if (!$result) { $this->output->set_status_header(422); $this->render(array('We could not save a new request. If you have already submitted one, contact Medimine for its status.'),$values); return; }
        $this->session->unset_userdata(array('mediminer_request_token','mediminer_request_started')); $this->session->sess_regenerate(true);
        $this->session->set_flashdata('mediminer_request_success',$result['reference']); redirect('mediminer-register/success');
    }
    public function success()
    {
        $reference=$this->session->flashdata('mediminer_request_success');
        if (!$reference) { redirect('mediminer-register'); return; }
        $this->load->view('mediminer_registration',array('success'=>$reference,'errors'=>array(),'values'=>array(),'request_token'=>'','positions'=>array()));
    }
}
