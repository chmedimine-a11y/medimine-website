<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'security'));
        $this->load->database();
        $this->load->model('Landing_model');
    }

    public function page($slug = 'index')
    {
        $data = $this->Landing_model->get_page($slug);
        if ($data === null) {
            show_404();
            return;
        }
        // Public Page Studio design; clinical, portal and workflow routes retain their handlers.
        $studio = FCPATH . 'page-studio/' . $data['slug'] . '.html';
        if (is_file($studio)) {
            $this->output->set_content_type('text/html', 'utf-8')->set_output(file_get_contents($studio));
            return;
        }
        $this->load->view('landing/' . $data['slug'], $data);
    }
    public function workflow_task($slug)
    {
        $tasks = json_decode(file_get_contents(APPPATH . 'config/workflow_tasks.json'), true);
        $task = null;
        foreach ($tasks as $candidate) {
            if ($candidate['id'] === $slug) { $task = $candidate; break; }
        }
        if ($task === null) { show_404(); return; }
        $data = $this->Landing_model->get_page('workflow');
        $data['workflow_task'] = $task;
        $this->load->view('landing/workflow', $data);
    }

    public function content($slug)
    {
        $views = array('about' => 'themes/about', 'career' => 'medimine_career');
        if (!isset($views[$slug])) { show_404(); return; }
        $data = $this->Landing_model->get_page('index');
        $data['title'] = $slug === 'about' ? 'About Us' : 'Career';
        $data['content_view'] = $views[$slug];
        $this->load->view('landing/content', $data);
    }

    public function demo($slug)
    {
        $studio_pages = array(
            'medimine-gp-treatment-based-diagnostic-centre' => 'gp-doctor-treatment-center',
            'medimine-gp-health-point' => 'gp-health-point',
            'medimine-mini-hospital' => 'mini-hospital',
            'medimine-emergency-specialized-hospital' => 'emergency-based-hospital',
            'medimine-health-system-mhs' => 'medimine-health-system',
            'health-asset-ownership-hao' => 'health-asset-ownership',
            'patient-profile-consultancy' => 'patient-profile-consultancy',
            'telemedicine' => 'telemedicine',
            'health-system-development' => 'health-system-development',
            'health-business-consultancy' => 'health-business-consultancy',
            'applied-professional-training-hidp' => 'hidp',
            'advance-health-deposit-program' => 'advance-health-deposit',
            'monthly-dps-program' => 'monthly-dps',
            'social-responsibility-payment-program' => 'social-responsibility-payment',
            'short-term-investment-program' => 'short-term-investment',
            'school-healthcare-incentive-program-ship' => 'ship',
            'six-month-health-check-up-package-management-program' => 'six-month-health-checkup',
            'one-year-health-check-up-package-management-program' => 'one-year-health-checkup'
        );
        if (isset($studio_pages[$slug])) {
            $html = file_get_contents(FCPATH . 'page-studio/' . $studio_pages[$slug] . '.html');
            $this->output->set_content_type('text/html', 'utf-8')->set_output($html);
            return;
        }
        $this->config->load('landing_demo_pages');
        $pages = $this->config->item('landing_demo_pages');
        if (!isset($pages[$slug])) { show_404(); return; }
        $this->load->view('landing/content', array_merge($this->Landing_model->get_page('index'), $pages[$slug]));
    }
}
