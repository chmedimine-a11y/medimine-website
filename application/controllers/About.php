<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About extends Front_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('captchalib');
    }

    public function index()
    {
        $this->data['pageTitle'] = 'About Medimine Healthcare Ltd';
        $this->data['partnershipPage'] = TRUE;
        $this->data['active_menu'] = 'about-us';
        $this->data['page'] = array(
            'title' => 'About Us | Medimine Healthcare Ltd',
            'meta_title' => 'About Us | Medimine Healthcare Ltd',
            'meta_keyword' => 'Medimine Healthcare Ltd, about Medimine, healthcare Bangladesh',
            'meta_description' => 'Learn about Medimine Healthcare Ltd, our purpose, patient care values, medical team, and planned regional healthcare projects in Khulna and Rajshahi.'
        );
        $this->load_theme('@themes/about');
    }
}
