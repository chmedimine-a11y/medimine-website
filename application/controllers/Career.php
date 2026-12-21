<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Career extends Front_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('captchalib');
    }

    public function index()
    {
        $this->data['active_menu'] = 'career';
        $this->data['pageTitle'] = 'Careers at Medimine Healthcare Ltd';
        $this->data['partnershipPage'] = TRUE;
        $this->data['page'] = array(
            'title' => 'Careers | Medimine Healthcare Ltd',
            'meta_title' => 'Careers | Medimine Healthcare Ltd',
            'meta_keyword' => 'Medimine careers, healthcare jobs, nursing, sales executive',
            'meta_description' => 'Explore Medimine Healthcare career circulars in business development and patient outreach, review role details, and contact our recruitment team.'
        );
        $this->load_theme('@medimine_career');
    }
}
