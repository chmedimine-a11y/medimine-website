<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Account_access extends CI_Controller
{
    public function patient_password_help()
    {
        $this->load->helper('url');
        $this->load->view('patient_portal/password_help');
    }

    public function index($category = '')
    {
        $this->load->helper('url');
        if ($category === 'patient') { redirect('page/patient-portal'); return; }
        $options = array(
            'mediminer' => array(
                'title'=>'Mediminer', 'intro'=>'One team. Better care.',
                'description'=>'For Medimine doctors, nurses, managers, and all staff members.',
                'signin_note'=>'Use your existing Medimine staff account to continue to your workspace.',
                'register_note'=>'New to the team? Submit your details to request your staff account.',
                'register_url'=>site_url('mediminer-register'),
                'help'=>'Staff accounts are provided by Medimine after your team membership is confirmed.'
            ),
            'partner' => array(
                'title'=>'Partner', 'intro'=>'Build a healthier tomorrow.',
                'description'=>'For Medimine partners and investors.',
                'signin_note'=>'Use your existing Medimine partner account to access your workspace.',
                'register_note'=>'Interested in partnering with Medimine? Complete the partnership application.',
                'register_url'=>site_url('apply_for_partnership'),
                'help'=>'Partnership applications continue through the existing Medimine application process.'
            )
        );
        if (!isset($options[$category])) { show_404(); return; }
        $data=$options[$category]; $data['category']=$category;
        $data['signin_url']=site_url('site/login');
        $this->load->view('account_access', $data);
    }
}
