<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projects extends Front_Controller
{
    private $projects = array(
        'dhaka' => array(
            'region' => 'Dhaka and surrounding communities',
            'services' => array(
                array('title' => 'Advanced diagnostics', 'description' => 'A proposed focus on diagnostic services that support timely clinical decisions.'),
                array('title' => 'Specialist consultations', 'description' => 'A planned destination for specialist consultations and coordinated care.'),
                array('title' => 'Surgery & patient support', 'description' => 'A proposed focus on surgical services and coordinated patient support.'),
            ),
            'city' => 'Dhaka',
            'title' => 'Medimine Healthcare Dhaka',
            'status' => 'Planning and development',
            'progress' => 35,
            'image' => 'https://images.pexels.com/photos/263402/pexels-photo-263402.jpeg?auto=compress&cs=tinysrgb&w=1600',
            'summary' => 'Our Dhaka hospital will be a flagship healthcare destination bringing advanced diagnostics, specialist consultations, surgery, and coordinated patient support together under one roof.',
            'impact' => 'A major urban care centre designed to reduce referral delays and make high-quality specialist care easier to access for families in Dhaka.',
        ),
        'khulna' => array(
            'region' => 'Khulna and southwestern communities',
            'services' => array(
                array('title' => 'Clinical care', 'description' => 'Dependable regional clinical services shaped around local patient needs.'),
                array('title' => 'Diagnostics', 'description' => 'Proposed diagnostic services to support clinical assessment closer to home.'),
                array('title' => 'Referral services', 'description' => 'A vision for coordinated referrals and stronger connections across regional care providers.'),
            ),
            'city' => 'Khulna',
            'title' => 'Medimine Healthcare Khulna',
            'status' => 'Planning and development',
            'progress' => 25,
            'image' => 'https://images.pexels.com/photos/3845625/pexels-photo-3845625.jpeg?auto=compress&cs=tinysrgb&w=1600',
            'summary' => 'The planned Khulna hospital will expand reliable clinical care, diagnostics, and referral services for communities across the southwest of Bangladesh.',
            'impact' => 'A regional hospital built to bring more services closer to home and strengthen the healthcare network serving Khulna and surrounding districts.',
        ),
        'rajshahi' => array(
            'region' => 'Rajshahi and northern communities',
            'services' => array(
                array('title' => 'Specialist care', 'description' => 'A proposed regional destination for experienced clinical teams and specialist consultations.'),
                array('title' => 'Diagnostics', 'description' => 'Planned diagnostic services to support reliable assessment and continuity of care.'),
                array('title' => 'Community programmes', 'description' => 'A focus on community health programmes and ongoing patient support.'),
            ),
            'city' => 'Rajshahi',
            'title' => 'Medimine Healthcare Rajshahi',
            'status' => 'Planning and development',
            'progress' => 20,
            'image' => 'https://images.pexels.com/photos/7089401/pexels-photo-7089401.jpeg?auto=compress&cs=tinysrgb&w=1600',
            'summary' => 'Our Rajshahi hospital is planned as a modern regional centre for dependable specialist care, diagnostics, and community health programmes.',
            'impact' => 'A northern Bangladesh care hub designed to improve access to experienced teams, modern facilities, and continuous patient support.',
        ),
    );

    public function __construct()
    {
        parent::__construct();
        $this->load->library('captchalib');
    }

    public function index()
    {
        $this->data['projects'] = $this->projects;
        $this->data['pageTitle'] = 'Healthcare Investment Projects';
        $this->data['partnershipPage'] = TRUE;
        $this->data['page'] = $this->page_data('Medimine Healthcare Ltd | Khulna & Rajshahi Investment Projects', 'Explore planned Medimine Healthcare branches in Khulna and Rajshahi, review the investor project catalog, and register your investment interest.');
        $this->load_theme('projects');
    }

    public function detail($slug)
    {
        if (!isset($this->projects[$slug])) {
            show_404();
        }

        $this->data['project'] = $this->projects[$slug];
        $this->data['pageTitle'] = $this->projects[$slug]['title'] . ' | Project Overview';
        $this->data['partnershipPage'] = TRUE;
        $this->data['page'] = $this->page_data($this->projects[$slug]['title'], $this->projects[$slug]['summary']);
        $this->load_theme('project_detail');
    }

    private function page_data($title, $description)
    {
        return array(
            'title' => $title,
            'meta_title' => $title,
            'meta_keyword' => 'Medimine, healthcare, hospitals, projects',
            'meta_description' => $description,
        );
    }
}
