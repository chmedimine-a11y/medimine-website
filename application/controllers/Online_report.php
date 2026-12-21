<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Online_report extends Front_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('form', 'url'));
        $this->load->library('captchalib');
    }

    public function index()
    {
        $data = array(
            'reports' => array(),
            'searched' => false,
            'error' => ''
        );

        if ($this->input->method(true) === 'POST') {
            $case_id = trim((string) $this->input->post('case_id', true));
            $phone = trim((string) $this->input->post('phone', true));
            $data['searched'] = true;

            if (!ctype_digit($case_id) || $phone === '') {
                $data['error'] = 'Enter a valid case ID and the phone number registered with the patient record.';
            } else {
                $data['reports'] = $this->find_reports((int) $case_id, $phone);
                if (!$data['reports']) {
                    $data['error'] = 'No reports matched that case ID and registered phone number.';
                }
            }
        }

        $this->data = array_merge($this->data, $data);
        $this->data['pageTitle'] = 'Online Report';
        $this->data['page'] = array(
            'title' => 'Online Report | Medimine',
            'meta_title' => 'Online Report | Medimine',
            'meta_keyword' => 'Medimine online patient report',
            'meta_description' => 'Find your patient report using the case ID and registered phone number.',
            'sidebar' => false
        );
        $this->data['page_side_bar'] = false;
        $this->data['active_menu'] = 'online-report';
        $this->load_theme('@online_report/content');
    }

    public function download()
    {
        if ($this->input->method(true) !== 'POST') {
            show_404();
        }

        $case_id = trim((string) $this->input->post('case_id', true));
        $phone = trim((string) $this->input->post('phone', true));
        $report_id = (int) $this->input->post('report_id', true);
        if (!ctype_digit($case_id) || $phone === '' || $report_id < 1) {
            show_404();
        }

        $report = $this->db->select('patient_report.report_name, patient_report.document, patient_report.status')
            ->from('patient_report')
            ->join('patients', 'patients.medimine_id = patient_report.medimine_id', 'inner')
            ->where('patient_report.id', $report_id)
            ->where('patient_report.case_id', (int) $case_id)
            ->where('patients.mobileno', $phone)
            ->where_in('patient_report.status', array('ready for delivery', 'delivered'))
            ->get()->row_array();

        if (!$report || $report['document'] === '') {
            show_404();
        }

        $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : false;
        $mime_type = $finfo ? finfo_buffer($finfo, $report['document']) : 'application/octet-stream';
        if ($finfo) {
            finfo_close($finfo);
        }
        $filename = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($report['report_name']));
        if ($filename === '' || $filename === '.' || $filename === '..') {
            $filename = 'patient-report-' . $report_id;
        }
        if (pathinfo($filename, PATHINFO_EXTENSION) === '') {
            $extensions = array(
                'application/pdf' => 'pdf',
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'application/msword' => 'doc',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx'
            );
            $filename .= '.' . (isset($extensions[$mime_type]) ? $extensions[$mime_type] : 'bin');
        }

        $this->output->set_content_type($mime_type)
            ->set_header('Content-Disposition: attachment; filename="' . $filename . '"')
            ->set_header('Content-Length: ' . strlen($report['document']))
            ->set_header('X-Content-Type-Options: nosniff')
            ->set_output($report['document']);
    }

    private function find_reports($case_id, $phone)
    {
        return $this->db->select('patient_report.id, patient_report.report_name, patient_report.created_at, patient_report.status')
            ->from('patient_report')
            ->join('patients', 'patients.medimine_id = patient_report.medimine_id', 'inner')
            ->where('patient_report.case_id', $case_id)
            ->where('patients.mobileno', $phone)
            ->order_by('patient_report.created_at', 'desc')
            ->get()->result_array();
    }
}