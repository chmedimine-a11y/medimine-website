<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Patient_appointment extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('pagination');
        $this->load->helper(array('url', 'form'));
        $this->load->model('patient_model');
        $this->load->model('staff_model');
        $this->load->model('Appointment_report_model');
        if (!$this->rbac->hasPrivilege('appointment', 'can_view')) { access_denied(); }
        if (!$this->session->userdata('appointment_csrf')) {
            $this->session->set_userdata('appointment_csrf', bin2hex(random_bytes(32)));
        }
    }

    public function index() {
      
        $tab         = $this->input->get('tab') ? $this->input->get('tab') : 'all';
        $date_filter = $this->input->get('date_filter');
        $method_filter = trim((string) $this->input->get('method_filter', true));
        $search      = trim($this->input->get('search'));
        $doctor_id   = $this->input->get('doctor_id');
        $export      = $this->input->get('export');

        $data['doctors'] = $this->staff_model->getStaffbyrole(3);
        $data['doctor_filter'] = $doctor_id;
        $data['method_filter'] = in_array($method_filter, array('Online', 'Phone Call', 'Branch Visit'), true) ? $method_filter : '';

        if ($tab === 'consulted') {
            $tab = 'Consulted';
        }

        $data['returning_report'] = $this->Appointment_report_model->summary();
        // Dashboard Summary Counts
        $data['count_all']       = $this->db->count_all_results('patient_appointment');
        $data['count_pending']   = $this->db->where('status', 'pending')->count_all_results('patient_appointment');
        $data['count_approved']  = $this->db->where('status', 'approved')->count_all_results('patient_appointment');
        $data['count_consulted'] = $this->db->where('status', 'Consulted')->count_all_results('patient_appointment');
        $data['count_denied']    = $this->db->where('status', 'denied')->count_all_results('patient_appointment');

        // Count with a fresh builder, then rebuild the data query below.
        $this->db->from('patient_appointment');
        $this->applyAppointmentFilters($tab, $date_filter, $search, $doctor_id, $method_filter);
        $total_rows = $this->db->count_all_results();

        $this->db->select('patient_appointment.*, patients.medimine_id, CONCAT_WS(" ", staff.name, staff.surname) AS doctor_name, department.department_name, CONCAT_WS(" ", creator.name, creator.surname) AS created_by_name, CONCAT_WS(" ", updater.name, updater.surname) AS updated_by_name');
        $this->db->from('patient_appointment');
        $this->db->join('patients', 'patients.id = patient_appointment.patient_id', 'left');
        $this->db->join('staff', 'staff.id = patient_appointment.doctor_id', 'left');
        $this->db->join('department', 'department.id = patient_appointment.department_id', 'left');
        $this->db->join('staff AS creator', 'creator.id = patient_appointment.created_by', 'left');
        $this->db->join('staff AS updater', 'updater.id = patient_appointment.updated_by', 'left');
        $this->applyAppointmentFilters($tab, $date_filter, $search, $doctor_id, $method_filter);

        if ($export === 'xls') {
            $rows = $this->db->order_by('patient_appointment.date_appointment', 'ASC')->get()->result_array();
            $this->export_to_excel($rows, $tab, $date_filter, $search, $method_filter);
            return;
        }

        // Pagination
        $config['base_url']             = site_url('admin/patient_appointment/index');
        $config['total_rows']            = $total_rows;
        $config['per_page']              = 30;
        $config['page_query_string']     = TRUE;
        $config['query_string_segment'] = 'per_page';
        $config['reuse_query_string']   = TRUE;

        $config['full_tag_open']   = '<ul class="pagination pagination-sm m-0 pull-right">';
        $config['full_tag_close']  = '</ul>';
        $config['num_tag_open']    = '<li>';
        $config['num_tag_close']   = '</li>';
        $config['cur_tag_open']    = '<li class="active"><a href="#">';
        $config['cur_tag_close']   = '</a></li>';
        $config['page_link_attr']  = 'class="page-link"';

        $this->pagination->initialize($config);
        $page = $this->input->get('per_page') ? (int)$this->input->get('per_page') : 0;

        $data['appointments'] = $this->db->order_by('patient_appointment.date_appointment', 'ASC')
                                         ->limit($config['per_page'], $page)
                                         ->get()
                                         ->result_array();

        $data['pagination'] = $this->pagination->create_links();
        $data['active_tab'] = $tab;

        // Header, Main Index View, Footer
        $this->load->view('layout/header', $data);
        $this->load->view('admin/patient_appointment/index', $data);
        $this->load->view('layout/footer', $data);
    }

    public function change_status() {
        if ($this->input->method() !== 'post') { show_error('Method not allowed', 405); }
        if (!hash_equals((string) $this->session->userdata('appointment_csrf'), (string) $this->input->post('appointment_csrf'))) { show_error('Invalid form token. Reload the page and try again.', 403); }
        if (!$this->rbac->hasPrivilege('appointment', 'can_edit')) { access_denied(); }
        $id     = (int) $this->input->post('id');
        $status = $this->input->post('status');

        $allowed_statuses = array('pending', 'approved', 'denied', 'Consulted');

        if ($id > 0 && in_array($status, $allowed_statuses, true)) {
            $this->db->where('id', $id);
            $updated = $this->db->update('patient_appointment', array(
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => (int) $this->customlib->getStaffID(),
            ));

            if ($updated) {
                $this->session->set_flashdata('success', 'Status updated successfully.');
                $this->output->set_content_type('application/json');
                echo json_encode(array('status' => 'success', 'message' => 'Status updated successfully!'));
                return;
            }
        }

        $this->output->set_content_type('application/json');
        echo json_encode(array('status' => 'error', 'message' => 'Failed to update status.'));
    }

    public function save_appointment() {
        if ($this->input->method() !== 'post') { show_error('Method not allowed', 405); }
        if (!hash_equals((string) $this->session->userdata('appointment_csrf'), (string) $this->input->post('appointment_csrf'))) { show_error('Invalid form token. Reload the page and try again.', 403); }
        $id = (int) $this->input->post('appointment_id');
        if (!$this->rbac->hasPrivilege('appointment', $id ? 'can_edit' : 'can_add')) { access_denied(); }
        if ($id && !$this->db->where('id', $id)->get('patient_appointment')->row_array()) { show_404(); }
        $this->load->library('form_validation');
        $this->form_validation->set_rules('service_type', 'Service type', 'required|in_list[Telemedicine,Live Consultation]');
        $this->form_validation->set_rules('age_year', 'Years', 'integer|greater_than_equal_to[0]|less_than_equal_to[120]');
        $this->form_validation->set_rules('age_month', 'Months', 'integer|greater_than_equal_to[0]|less_than_equal_to[12]');
        $this->form_validation->set_rules('age_day', 'Days', 'integer|greater_than_equal_to[0]|less_than_equal_to[31]');

        $this->form_validation->set_rules('doctor_id', 'Doctor', 'required|integer');
        $this->form_validation->set_rules('patient_name', 'Patient name', 'required|trim');
        $this->form_validation->set_rules('phone', 'Phone', 'required|trim');
        $this->form_validation->set_rules('date_appointment', 'Appointment date', 'required');
        $this->form_validation->set_rules('method_appointment', 'Appointment method', 'required|in_list[Online,Phone Call,Branch Visit]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/patient_appointment/index');
        }

        $doctor_id = (int) $this->input->post('doctor_id');
        $doctor = $this->staff_model->get($doctor_id);

        if (empty($doctor) || empty($doctor['role_id']) || (int) $doctor['role_id'] !== 3) {
            $this->session->set_flashdata('error', 'Please select a valid doctor.');
            redirect('admin/patient_appointment/index');
        }

        $patient_id = (int) $this->input->post('patient_id');
        $patient = $patient_id ? $this->db->where('id', $patient_id)->get('patients')->row_array() : null;
        $date = DateTime::createFromFormat('!Y-m-d\TH:i', (string) $this->input->post('date_appointment'));
        if (($patient_id && !$patient) || !$date || $date->format('Y-m-d\TH:i') !== $this->input->post('date_appointment')) {
            $this->session->set_flashdata('error', 'Please select a valid patient and appointment date.');
            redirect('admin/patient_appointment/index');
        }
        $year = (int) $this->input->post('age_year', true);
        $month = (int) $this->input->post('age_month', true);
        $day = (int) $this->input->post('age_day', true);
        $gender = strtolower(trim((string) $this->input->post('gender', true)));
        if (!in_array($gender, array('male', 'female', 'others'), true)) {
            $gender = 'male';
        }
        $age_value = $year > 0 ? $year : 0;
        $method_appointment = trim((string) $this->input->post('method_appointment', true));
        $staff_id = (int) $this->customlib->getStaffID();

        $appointment_data = array(
            'patient_id' => $patient_id ?: null,
            'service_type' => $this->input->post('service_type', true),
            'doctor_id' => $doctor_id,
            'department_id' => !empty($doctor['department_id']) ? (int) $doctor['department_id'] : 0,
            'patient_name' => trim($this->input->post('patient_name', true)),
            'age' => $age_value,
            'year' => $year,
            'month' => $month,
            'day' => $day,
            'gender' => $gender,
            'phone' => trim($this->input->post('phone', true)),
            'email' => trim($this->input->post('email', true)),
            'description' => trim($this->input->post('description', true)),
            'date_appointment' => date('Y-m-d H:i:s', strtotime($this->input->post('date_appointment', true))),
            'status' => 'pending',
            'method_appointment' => $method_appointment,
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $staff_id,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $staff_id,
        );

        if ($patient) {
            $appointment_data['patient_name'] = $patient['patient_name'];
        }
        if ($id) {
            unset($appointment_data['status'], $appointment_data['created_at'], $appointment_data['created_by']);
            $saved = $this->db->where('id', $id)->update('patient_appointment', $appointment_data);
        } else {
            $saved = $this->db->insert('patient_appointment', $appointment_data);
        }
        if (!$saved) { show_error('Unable to save appointment.', 500); }

        $this->session->set_flashdata('success', 'Appointment saved successfully.');
        redirect('admin/patient_appointment/index');
    }

    public function search_patients() {
        $q = trim((string) $this->input->get('q', true));
        $rows = array();
        if (strlen($q) >= 3) {
            $rows = $this->db->select('id, medimine_id, patient_name, mobileno, email, age, month, day, gender')
                ->group_start()->like('medimine_id', $q)->or_like('mobileno', $q)->group_end()
                ->limit(20)->get('patients')->result_array();
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($rows));
    }

    public function delete_appointment() {
        if ($this->input->method() !== 'post') { show_error('Method not allowed', 405); }
        if (!hash_equals((string) $this->session->userdata('appointment_csrf'), (string) $this->input->post('appointment_csrf'))) { show_error('Invalid form token. Reload the page and try again.', 403); }
        if (!$this->rbac->hasPrivilege('appointment', 'can_delete')) { access_denied(); }
        $id = (int) $this->input->post('id');
        if (!$id || !$this->db->where('id', $id)->get('patient_appointment')->row_array()) { show_404(); }
        if (!$this->db->where('id', $id)->delete('patient_appointment')) { show_error('Unable to delete appointment.', 500); }
        $this->session->set_flashdata('success', 'Appointment deleted successfully.');
        redirect('admin/patient_appointment/index');
    }

    private function applyAppointmentFilters($tab, $date_filter, $search, $doctor_id = null, $method_filter = '') {
        $this->Appointment_report_model->apply_range();
        if ($this->input->get('patient_type') === 'existing') { $this->db->where('patient_appointment.patient_id IS NOT NULL', null, false); }
        if ($tab !== 'all') {
            $this->db->where('patient_appointment.status', $tab);
        }

        if (!empty($doctor_id)) {
            $this->db->where('patient_appointment.doctor_id', (int) $doctor_id);
        }

        if (in_array($method_filter, array('Online', 'Phone Call', 'Branch Visit'), true)) {
            $this->db->where('patient_appointment.method_appointment', $method_filter);
        }

        if ($date_filter === 'today') {
            $this->db->where('DATE(patient_appointment.date_appointment)', date('Y-m-d'));
        } elseif ($date_filter === 'tomorrow') {
            $this->db->where('DATE(patient_appointment.date_appointment)', date('Y-m-d', strtotime('+1 day')));
        } elseif (!empty($date_filter) && $date_filter !== 'all') {
            $this->db->where('DATE(patient_appointment.date_appointment)', $date_filter);
        }

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('patient_appointment.patient_name', $search);
            $this->db->or_like('patient_appointment.phone', $search);
            $this->db->or_where('patient_appointment.patient_id IN (SELECT id FROM patients WHERE medimine_id = ' . $this->db->escape($search) . ')', null, false);
            $this->db->group_end();
        }
    }

    private function format_age_value($year, $month, $day) {
        $parts = array();
        if (!empty($year)) {
            $parts[] = $year . ' year' . (($year > 1) ? 's' : '');
        }
        if (!empty($month)) {
            $parts[] = $month . ' month' . (($month > 1) ? 's' : '');
        }
        if (!empty($day)) {
            $parts[] = $day . ' day' . (($day > 1) ? 's' : '');
        }
        return !empty($parts) ? implode(' ', $parts) : 'N/A';
    }

    private function export_to_excel($rows, $tab, $date_filter, $search, $method_filter = '') {
        $filename = 'patient_appointments_' . date('Y-m-d_H-i-s') . '.xls';
        $headers = array('ID', 'Patient Name', 'Age', 'Gender', 'Phone', 'Email', 'Doctor', 'Department', 'Appointment Date', 'Appointment Method', 'Description', 'Created By', 'Created At', 'Status', 'Patient ID', 'Medimine ID', 'Patient Type', 'Service Type');
        $xml_escape = function ($value) {
            return htmlspecialchars((string) $value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
        };

        $xml = '<?xml version="1.0"?>';
        $xml .= '<?mso-application progid="Excel.Sheet"?>';
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"';
        $xml .= ' xmlns:o="urn:schemas-microsoft-com:office:office"';
        $xml .= ' xmlns:x="urn:schemas-microsoft-com:office:excel"';
        $xml .= ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
        $xml .= '<Styles>';
        $xml .= '<Style ss:ID="Default" ss:Name="Normal"><Alignment ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="11"/></Style>';
        $xml .= '<Style ss:ID="Title"><Font ss:FontName="Calibri" ss:Size="16" ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#1F4E78" ss:Pattern="Solid"/><Alignment ss:Vertical="Center"/></Style>';
        $xml .= '<Style ss:ID="Meta"><Font ss:FontName="Calibri" ss:Size="10" ss:Color="#666666"/><Alignment ss:Vertical="Center"/></Style>';
        $xml .= '<Style ss:ID="Header"><Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#2F75B5" ss:Pattern="Solid"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#1F4E78"/></Borders></Style>';
        $xml .= '<Style ss:ID="Cell"><Alignment ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D9E2F3"/></Borders></Style>';
        $xml .= '<Style ss:ID="AltCell"><Interior ss:Color="#F2F6FA" ss:Pattern="Solid"/><Alignment ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D9E2F3"/></Borders></Style>';
        $xml .= '</Styles><Worksheet ss:Name="Appointments"><Table>';

        $widths = array(55, 150, 55, 75, 110, 180, 160, 140, 145, 110, 240, 140, 145, 90, 80, 110, 110, 140);
        foreach ($widths as $width) {
            $xml .= '<Column ss:Width="' . $width . '"/>';
        }

        $xml .= '<Row ss:Height="28"><Cell ss:MergeAcross="17" ss:StyleID="Title"><Data ss:Type="String">Patient Appointments</Data></Cell></Row>';
        $xml .= '<Row ss:Height="20"><Cell ss:MergeAcross="17" ss:StyleID="Meta"><Data ss:Type="String">Exported: ' . $xml_escape(date('d M Y, h:i A')) . ' | Status: ' . $xml_escape(ucfirst($tab)) . ($date_filter ? ' | Date: ' . $xml_escape($date_filter) : '') . ($method_filter ? ' | Method: ' . $xml_escape($method_filter) : '') . ($search ? ' | Search: ' . $xml_escape($search) : '') . '</Data></Cell></Row>';
        $xml .= '<Row ss:Height="24">';
        foreach ($headers as $header) {
            $xml .= '<Cell ss:StyleID="Header"><Data ss:Type="String">' . $xml_escape($header) . '</Data></Cell>';
        }
        $xml .= '</Row>';

        foreach ($rows as $index => $row) {
            $style = ($index % 2 === 0) ? 'Cell' : 'AltCell';
            $age_value = $this->format_age_value($row['year'] ?? 0, $row['month'] ?? 0, $row['day'] ?? 0);
            $created_by = $row['created_by_name'] ?: ((int) ($row['created_by'] ?? 0) === 0 ? 'System / Online' : 'User #' . (int) $row['created_by']);
            $created_at = !empty($row['created_at']) ? date('d-M-Y h:i A', strtotime($row['created_at'])) : 'N/A';
            $values = array($row['id'], $row['patient_name'], $age_value, $row['gender'], $row['phone'], $row['email'], $row['doctor_name'], $row['department_name'], $row['date_appointment'], $row['method_appointment'], $row['description'], $created_by, $created_at, $row['status'], $row['patient_id'], $row['medimine_id'], !empty($row['patient_id']) ? 'Existing' : 'New / unlinked', $row['service_type']);
            $xml .= '<Row>';
            foreach ($values as $value) {
                $xml .= '<Cell ss:StyleID="' . $style . '"><Data ss:Type="String">' . $xml_escape($value) . '</Data></Cell>';
            }
            $xml .= '</Row>';
        }

        $xml .= '</Table><WorksheetOptions xmlns="urn:schemas-microsoft-com:office:excel"><FreezePanes/><FrozenNoSplit/><SplitHorizontal>3</SplitHorizontal><TopRowBottomPane>3</TopRowBottomPane><ActivePane>2</ActivePane><ProtectContents>False</ProtectContents></WorksheetOptions></Worksheet></Workbook>';

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        echo $xml;
        exit;
    }
}