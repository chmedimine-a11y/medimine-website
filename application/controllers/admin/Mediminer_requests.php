<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Mediminer_requests extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->rbac->hasPrivilege('staff','can_add')) { access_denied(); exit; }
        $this->load->database(); $this->db->db_debug=false; $this->load->helper(array('url','form'));
        $this->output->set_header('Cache-Control: no-store, private');
    }
    public function index()
    {
        $page=max(1,(int)$this->input->get('page')); $page=min($page,1000000);
        $token=$this->session->userdata('mediminer_review_token');
        if (!$token) { $token=bin2hex(random_bytes(32)); $this->session->set_userdata('mediminer_review_token',$token); }
        $this->session->set_userdata('top_menu','HR');
        $data=array('title'=>'Mediminer registration requests','review_token'=>$token,'page'=>$page,'total'=>$this->db->count_all('mediminer_registration_requests'));
        $data['requests']=$this->db->order_by('id','DESC')->limit(50,($page-1)*50)->get('mediminer_registration_requests')->result_array();
        $this->load->view('layout/header'); $this->load->view('admin/staff/mediminer_requests',$data); $this->load->view('layout/footer');
    }
    public function review()
    {
        if ($this->input->method()!=='post') { show_404(); return; }
        $token=$this->session->userdata('mediminer_review_token'); $submitted=$this->input->post('review_token',false);
        if (!is_string($token) || !is_string($submitted) || !hash_equals($token,$submitted)) { show_error('Please refresh the requests page and try again.',400); return; }
        $id=(int)$this->input->post('request_id');
        if ($id>0) { $this->db->where('id',$id)->where('status','Pending')->update('mediminer_registration_requests',array('status'=>'Reviewed','reviewed_at'=>gmdate('Y-m-d H:i:s'))); }
        redirect('admin/mediminer_requests');
    }
}
