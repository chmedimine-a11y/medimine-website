<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Patient_portal extends CI_Controller
{
    private $patient;

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
        $this->load->model('Patient_portal_model', 'portal');
        $session_patient = $this->session->userdata('patient_portal');
        $this->patient = $session_patient ? $this->portal->get_patient($session_patient['patient_id']) : null;
        $this->load->model('Patient_password_reset_model','recovery');
        if ($session_patient && $this->recovery->version($session_patient['patient_id']) !== (int)($session_patient['auth_version'] ?? 0)) {
            $this->session->unset_userdata('patient_portal');
            $this->patient = null;
        }
    }

    public function index()
    {
        if ($this->patient) {
            redirect('patient-portal/dashboard');
        }
        $this->load->view('patient_portal/login', array(
            'pageTitle' => 'Patient Portal',
            'active_notices' => array()
        ));
    }

    public function login()
    {
        if ($this->input->method() !== 'post') {
            redirect('page/patient-portal');
            return;
        }
        $token = $this->session->userdata('patient_portal_login_token');
        $submitted = $this->input->post('portal_login_token', false);
        if (!is_string($token) || !is_string($submitted) || !hash_equals($token, $submitted)) {
            $this->session->set_flashdata('error', 'Please refresh the sign-in page and try again.');
            redirect('page/patient-portal');
            return;
        }
        $id = $this->input->post('medimine_id', false);
        $phone = $this->input->post('phone', false);
        $password = $this->input->post('password', false);
        $id = is_string($id) ? trim($id) : '';
        $phone = is_string($phone) ? trim($phone) : '';
        $password = is_string($password) ? $password : '';
        $this->load->model('Patient_registration_model', 'registration');
        $this->db->db_debug = false;
        if (!$this->registration->consume_limit('signin-ip', $this->input->ip_address(), 20, 15)
            || !$this->registration->consume_limit('signin-id', $id, 10, 15)) {
            $this->session->set_flashdata('error', 'Too many sign-in attempts. Please try again later.');
            redirect('page/patient-portal');
            return;
        }
        $patient = $this->portal->find_patient($id, $phone, $password);
        if (!$patient) {
            $this->session->set_flashdata('error', 'We could not verify those sign-in details. Online registrations also require a password.');
            redirect('page/patient-portal');
            return;
        }
        $this->session->unset_userdata('patient_portal_login_token');
        $this->session->sess_regenerate(true);
        $this->session->set_userdata('patient_portal', array('patient_id' => (int) $patient['id'], 'auth_version' => (int)($patient['_portal_auth_version'] ?? 0)));
        redirect('patient-portal/dashboard');
    }

    public function logout()
    {
        $this->session->unset_userdata('patient_portal');
        redirect('page/patient-portal');
    }

    public function dashboard()
    {
        $this->render_portal_page('overview');
    }

    public function profile()
    {
        $this->render_portal_page('profile');
    }

    public function visits()
    {
        $this->render_portal_page('visits');
    }

    public function prescriptions()
    {
        $this->render_portal_page('prescriptions');
    }

    public function reports()
    {
        $this->render_portal_page('reports');
    }

    public function invoices()
    {
        $this->render_portal_page('invoices');
    }

    public function appointments()
    {
        $this->render_portal_page('appointments');
    }

    public function create_appointment()
    {
        $patient = $this->require_patient();
        $doctor_id = (int) $this->input->post('doctor_id', true);
        $doctor = $this->db->select('staff.id, staff.department_id')
            ->from('staff')->join('staff_roles', 'staff_roles.staff_id = staff.id', 'inner')
            ->where('staff.id', $doctor_id)->where('staff.is_active', 1)
            ->where('staff_roles.role_id', 3)->get()->row_array();
        $date = trim((string) $this->input->post('date_appointment', true));
        if (!$doctor || !$date || strtotime($date) < time()) {
            $this->session->set_flashdata('error', 'Choose an active doctor and a future appointment time.');
            redirect('patient-portal/dashboard#appointments');
        }
        $this->portal->create_appointment($patient, $doctor, $date, $this->input->post('description', true));
        $this->session->set_flashdata('success', 'Your appointment request is pending confirmation.');
        redirect('patient-portal/dashboard#appointments');
    }

    public function report($type, $id)
    {
        $patient = $this->require_patient();
        $report_column = $type === 'pathology' ? 'pathology_bill_id' : ($type === 'radiology' ? 'radiology_bill_id' : '');
        $table = $type === 'pathology' ? 'pathology_report' : ($type === 'radiology' ? 'radiology_report' : '');
        $bill_table = $type === 'pathology' ? 'pathology_billing' : ($type === 'radiology' ? 'radiology_billing' : '');
        if (!$table) {
            show_404();
        }
        $report = $this->db->from($table)
            ->join($bill_table, $bill_table . '.id = ' . $table . '.' . $report_column)
            ->where($table . '.id', (int) $id)
            ->where($bill_table . '.patient_id', $patient['id'])
            ->get()->row_array();
        if (!$report) {
            show_404();
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($report));
    }

    private function require_patient()
    {
        if (!$this->patient) {
            redirect('page/patient-portal');
        }
        return $this->patient;
    }

    private function render_portal_page($page)
    {
        $patient = $this->require_patient();
        $data = array(
            'patient' => $patient,
            'appointments' => $this->portal->get_appointments($patient),
            'visits' => $this->portal->get_visits($patient['id']),
            'bills' => $this->portal->get_bills($patient['id']),
            'prescriptions' => $this->portal->get_prescriptions($patient['id']),
            'reports' => $this->portal->get_reports($patient['id']),
            'doctors' => $this->portal->get_doctors(),
            'active_page' => $page
        );
        $data['departments'] = array();
        foreach ($data['doctors'] as $doctor) {
            if (!empty($doctor['department_id']) && !isset($data['departments'][$doctor['department_id']])) {
                $data['departments'][$doctor['department_id']] = $doctor['department_name'];
            }
        }
        asort($data['departments']);
        $this->load->view('patient_portal/' . $page, $data);
    }
}
