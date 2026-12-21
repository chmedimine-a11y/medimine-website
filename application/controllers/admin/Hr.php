<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Hr extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('hr_model');
        $this->load->model('staff_model');
        $this->load->model('leaverequest_model');
        $this->load->library('form_validation');
    }

    public function dashboard()
    {
        if (!$this->canManageHrPeople()) {
            redirect('admin/hr/my_profile');
        }

        if (!$this->canAccessAnyHrArea()) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/hr/dashboard');

        $month  = $this->input->get('month') ? $this->input->get('month') : date('Y-m-01');
        $branch = $this->input->get('branch') ? $this->input->get('branch') : '';

        $data['month']    = date('Y-m-01', strtotime($month));
        $data['branch']   = $branch;
        $data['branches'] = $this->hr_model->getBranches();
        $data['summary']  = $this->hr_model->dashboardSummary($data['month'], $branch);
        $data['kpis']     = $this->hr_model->getKpiRecords($data['month']);
        $data['documents'] = $this->hr_model->getDocumentRecords('', 'Open');

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/dashboard', $data);
        $this->load->view('layout/footer', $data);
    }

    public function kpi()
    {
        if (!$this->canManageHrPeople()) {
            redirect('admin/hr/my_profile');
        }

        if (!$this->rbac->hasPrivilege('hr_kpi_evaluation', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/hr/kpi');

        $month = $this->input->get('month') ? $this->input->get('month') : date('Y-m-01');
        $staff_id = $this->input->get('staff_id') ? $this->input->get('staff_id') : '';

        $data['month'] = date('Y-m-01', strtotime($month));
        $data['staff_id'] = $staff_id;
        $data['staff'] = $this->hr_model->getStaffOptions();
        $data['records'] = $this->hr_model->getKpiRecords($data['month'], $staff_id);

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/kpi', $data);
        $this->load->view('layout/footer', $data);
    }

    public function employee_master()
    {
        if (!$this->canManageHrPeople()) {
            redirect('admin/hr/my_profile');
        }

        if (!$this->rbac->hasPrivilege('hr_employee_master', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/hr/employee_master');

        if ($this->input->get('edit_staff_id')) {
            redirect('admin/staff/edit/' . $this->input->get('edit_staff_id'));
        }

        $data['staff_id'] = $this->input->get('staff_id') ? $this->input->get('staff_id') : '';
        $data['edit_staff_id'] = '';
        $data['show_form'] = false;
        $data['staff'] = $this->hr_model->getStaffOptions();
        $data['records'] = $this->hr_model->getEmployeeMaster($data['staff_id']);
        $data['edit_profile'] = $data['edit_staff_id'] ? $this->hr_model->getEmployeeMaster($data['edit_staff_id']) : array();
        $data['edit_profile'] = !empty($data['edit_profile'][0]) ? $data['edit_profile'][0] : array();
        $data['segments'] = array(
            'Regular Staff' => $this->hr_model->getPeopleByCategory('Regular Staff'),
            'Employee Doctor' => $this->hr_model->getPeopleByCategory('Employee Doctor'),
            'Chamber Doctor' => $this->hr_model->getPeopleByCategory('Chamber Doctor'),
            'Authority / Management' => $this->hr_model->getPeopleByCategory('Authority / Management'),
        );

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/employee_master', $data);
        $this->load->view('layout/footer', $data);
    }

    public function save_employee_profile()
    {
        if (!$this->canManageHrPeople()) {
            access_denied();
        }

        if (!$this->rbac->hasPrivilege('hr_employee_master', 'can_add') && !$this->rbac->hasPrivilege('hr_employee_master', 'can_edit')) {
            access_denied();
        }

        $this->form_validation->set_rules('staff_id', 'Employee', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">' . validation_errors() . '</div>');
            redirect('admin/hr/employee_master');
        }

        $data = array(
            'staff_id'           => $this->input->post('staff_id'),
            'is_hr_employee'     => $this->input->post('is_hr_employee') ? 1 : 0,
            'employment_category'=> $this->input->post('employment_category', true),
            'payment_type'       => $this->input->post('payment_type', true),
            'hourly_rate'        => (float) $this->input->post('hourly_rate'),
            'doctor_payment_basis'=> $this->input->post('doctor_payment_basis', true),
            'doctor_share_percent'=> (float) $this->input->post('doctor_share_percent'),
            'branch_name'        => $this->input->post('branch_name', true),
            'grade'              => $this->input->post('grade', true),
            'weekly_off'         => $this->input->post('weekly_off', true),
            'duty_hours'         => (float) $this->input->post('duty_hours'),
            'reporting_to'       => $this->input->post('reporting_to') ? $this->input->post('reporting_to') : null,
            'access_role'        => $this->input->post('access_role', true),
            'employment_status'  => $this->input->post('employment_status', true),
            'gross_salary'       => (float) $this->input->post('gross_salary'),
            'basic_salary'       => (float) $this->input->post('basic_salary'),
            'house_rent'         => (float) $this->input->post('house_rent'),
            'medical'            => (float) $this->input->post('medical'),
            'transport'          => (float) $this->input->post('transport'),
            'other_allowance'    => (float) $this->input->post('other_allowance'),
            'remarks'            => $this->input->post('remarks', true),
        );

        $this->hr_model->saveEmployeeProfile($data);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">Employee master profile saved successfully.</div>');
        redirect('admin/hr/employee_master?staff_id=' . urlencode($data['staff_id']));
    }

    public function payroll_automation()
    {
        if (!$this->canManageHrPeople()) {
            redirect('admin/hr/my_profile');
        }

        if (!$this->rbac->hasPrivilege('hr_payroll_automation', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/hr/payroll_automation');

        $month = $this->input->get('month') ? $this->input->get('month') : date('Y-m-01');
        $branch = $this->input->get('branch') ? $this->input->get('branch') : '';
        $category = $this->input->get('category') ? $this->input->get('category') : '';
        $data['month'] = date('Y-m-01', strtotime($month));
        $data['branch'] = $branch;
        $data['category'] = $category;
        $data['branches'] = $this->hr_model->getBranches();
        $data['payroll_categories'] = array('Regular Staff', 'Employee Doctor', 'Authority / Management');
        $data['records'] = $this->hr_model->payrollAutomationRows($data['month'], $branch, $category);

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/payroll_automation', $data);
        $this->load->view('layout/footer', $data);
    }

    public function chamber_doctors()
    {
        if (!$this->canManageHrPeople()) {
            redirect('admin/hr/my_profile');
        }

        if (!$this->rbac->hasPrivilege('hr_chamber_doctors', 'can_view') && !$this->rbac->hasPrivilege('hr_employee_master', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/hr/chamber_doctors');

        $data['staff'] = $this->hr_model->getStaffOptions();
        $data['records'] = $this->hr_model->getPeopleByCategory('Chamber Doctor');

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/chamber_doctors', $data);
        $this->load->view('layout/footer', $data);
    }

    public function save_chamber_doctor()
    {
        if (!$this->canManageHrPeople()) {
            access_denied();
        }

        if (!$this->rbac->hasPrivilege('hr_chamber_doctors', 'can_add') && !$this->rbac->hasPrivilege('hr_employee_master', 'can_edit')) {
            access_denied();
        }

        $this->form_validation->set_rules('staff_id', 'Doctor', 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">' . validation_errors() . '</div>');
            redirect('admin/hr/chamber_doctors');
        }

        $existing = $this->hr_model->getEmployeeProfile($this->input->post('staff_id'));
        $data = is_array($existing) ? $existing : array();
        unset($data['id'], $data['created_at'], $data['updated_at']);
        $data['staff_id'] = $this->input->post('staff_id');
        $data['is_hr_employee'] = 0;
        $data['employment_category'] = 'Chamber Doctor';
        $data['payment_type'] = 'Consultation Percentage';
        $data['hourly_rate'] = 0;
        $data['branch_name'] = $this->input->post('branch_name', true);
        $data['doctor_payment_basis'] = $this->input->post('doctor_payment_basis', true);
        $data['doctor_share_percent'] = (float) $this->input->post('doctor_share_percent');
        $data['remarks'] = $this->input->post('remarks', true);

        $this->hr_model->saveEmployeeProfile($data);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">Chamber doctor profile saved successfully.</div>');
        redirect('admin/hr/chamber_doctors');
    }

    public function generate_payroll_automation()
    {
        if (!$this->canManageHrPeople()) {
            access_denied();
        }

        if (!$this->rbac->hasPrivilege('hr_payroll_automation', 'can_add') && !$this->rbac->hasPrivilege('hr_payroll_automation', 'can_edit')) {
            access_denied();
        }

        $month = $this->input->post('month') ? $this->input->post('month') : date('Y-m-01');
        $branch = $this->input->post('branch') ? $this->input->post('branch') : '';
        $category = $this->input->post('category') ? $this->input->post('category') : '';
        $count = $this->hr_model->savePayrollAutomation($month, $branch, $this->customlib->getStaffID(), $category);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $count . ' payroll automation rows generated successfully.</div>');
        redirect('admin/hr/payroll_automation?month=' . urlencode($month) . '&branch=' . urlencode($branch) . '&category=' . urlencode($category));
    }

    public function my_profile()
    {
        $staff_id = $this->customlib->getStaffID();
        if (!$staff_id) {
            access_denied();
        }
        if ($this->canManageHrPeople()) {
            redirect('admin/hr/dashboard');
        }
        if (!$this->canUseSelfHrProfile()) {
            access_denied();
        }

        redirect('admin/staff/profile/' . $staff_id);
    }

    public function profile($staff_id)
    {
        if (!$this->canManageHrPeople()) {
            access_denied();
        }

        if (!$this->rbac->hasPrivilege('hr_employee_master', 'can_view') && !$this->rbac->hasPrivilege('can_see_other_users_profile', 'can_view')) {
            access_denied();
        }

        redirect('admin/staff/profile/' . $staff_id);
    }

    private function hrProfilePage($staff_id, $is_self_profile = false)
    {
        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', $is_self_profile ? 'admin/hr/my_profile' : 'admin/hr/profile');

        $month = $this->input->get('month') ? $this->input->get('month') : date('Y-m-01');
        $data['month'] = date('Y-m-01', strtotime($month));
        $data['staff'] = $this->staff_model->getProfile($staff_id);
        if (empty($data['staff'])) {
            show_404();
        }
        $profile = $this->hr_model->getEmployeeMaster($staff_id);
        $data['profile'] = !empty($profile[0]) ? $profile[0] : array();
        $data['attendance'] = $this->myAttendanceRows($staff_id, $data['month']);
        $data['leaves'] = $this->leaverequest_model->staff_leave_request($staff_id);
        $data['payroll'] = $this->staff_model->getStaffPayroll($staff_id);
        $data['kpis'] = $this->hr_model->getKpiRecords('', $staff_id);
        $data['is_self_profile'] = $is_self_profile;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/my_profile', $data);
        $this->load->view('layout/footer', $data);
    }

    public function employee_master_export()
    {
        if (!$this->canManageHrPeople() || !$this->rbac->hasPrivilege('hr_employee_master', 'can_view')) {
            access_denied();
        }

        $headers = $this->employeeMasterCsvHeaders();
        $filename = 'employee_master_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, $headers);
        foreach ($this->hr_model->getEmployeeMaster() as $row) {
            $staff = $this->db->where('id', $row['staff_id'])->get('staff')->row_array();
            $record = array(
                'department' => !empty($row['department_name']) ? $row['department_name'] : (!empty($row['department']) ? $row['department'] : ''),
                'designation' => !empty($row['designation']) ? $row['designation'] : '',
                'is_hr_employee' => (int) $row['is_hr_employee'],
                'employment_category' => $row['employment_category'],
                'employment_status' => $row['employment_status'],
                'branch_name' => $row['branch_name'],
                'grade' => $row['grade'],
                'weekly_off' => $row['weekly_off'],
                'duty_hours' => $row['duty_hours'],
                'payment_type' => $row['payment_type'],
                'hourly_rate' => $row['hourly_rate'],
                'gross_salary' => $row['gross_salary'],
                'hr_basic_salary' => $row['basic_salary'],
                'house_rent' => $row['house_rent'],
                'medical' => $row['medical'],
                'transport' => $row['transport'],
                'other_allowance' => $row['other_allowance'],
                'doctor_payment_basis' => $row['doctor_payment_basis'],
                'doctor_share_percent' => $row['doctor_share_percent'],
                'hr_remarks' => $row['remarks'],
            );
            if (!empty($staff)) {
                foreach ($this->employeeMasterStaffColumns() as $csv_key => $db_key) {
                    $record[$csv_key] = isset($staff[$db_key]) ? $staff[$db_key] : '';
                }
                $record['specialist'] = $this->specialistNamesByIds(isset($staff['specialist']) ? $staff['specialist'] : '');
            }
            fputcsv($output, $this->csvExportRow($headers, $record));
        }
        fclose($output);
        exit;
    }

    public function employee_master_import()
    {
        if (!$this->canManageHrPeople() || !$this->rbac->hasPrivilege('hr_employee_master', 'can_edit')) {
            access_denied();
        }

        if (empty($_FILES['employee_master_file']['tmp_name'])) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Please choose an exported Employee Master CSV file.</div>');
            redirect('admin/hr/employee_master');
        }

        $handle = fopen($_FILES['employee_master_file']['tmp_name'], 'r');
        if (!$handle) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Unable to read uploaded CSV file.</div>');
            redirect('admin/hr/employee_master');
        }

        $headers = fgetcsv($handle);
        $headers = is_array($headers) ? array_map('trim', $headers) : array();
        $updated = 0;
        while (($line = fgetcsv($handle)) !== false) {
            $row = array();
            foreach ($headers as $index => $header) {
                $row[$header] = isset($line[$index]) ? trim($line[$index]) : '';
            }

            $staff_id = $this->staffIdByEmployeeId($this->csvValue($row, 'employee_id'));
            if (!$staff_id) {
                continue;
            }

            $this->updateStaffFromEmployeeMasterCsv($staff_id, $row);

            $this->hr_model->saveEmployeeProfile(array(
                'staff_id' => $staff_id,
                'is_hr_employee' => !empty($row['is_hr_employee']) ? 1 : 0,
                'employment_category' => $this->csvValue($row, 'employment_category', 'Regular Staff'),
                'employment_status' => $this->csvValue($row, 'employment_status', 'Active'),
                'branch_name' => $this->csvValue($row, 'branch_name'),
                'grade' => $this->csvValue($row, 'grade'),
                'weekly_off' => $this->csvValue($row, 'weekly_off'),
                'duty_hours' => (float) $this->csvValue($row, 'duty_hours', 8),
                'payment_type' => $this->csvValue($row, 'payment_type', 'Normal'),
                'hourly_rate' => (float) $this->csvValue($row, 'hourly_rate', 0),
                'gross_salary' => (float) $this->csvValue($row, 'gross_salary', 0),
                'basic_salary' => (float) $this->csvValue($row, 'hr_basic_salary', $this->csvValue($row, 'basic_salary', 0)),
                'house_rent' => (float) $this->csvValue($row, 'house_rent', 0),
                'medical' => (float) $this->csvValue($row, 'medical', 0),
                'transport' => (float) $this->csvValue($row, 'transport', 0),
                'other_allowance' => (float) $this->csvValue($row, 'other_allowance', 0),
                'doctor_payment_basis' => $this->csvValue($row, 'doctor_payment_basis'),
                'doctor_share_percent' => (float) $this->csvValue($row, 'doctor_share_percent', 0),
                'remarks' => $this->csvValue($row, 'hr_remarks', $this->csvValue($row, 'remarks')),
            ));
            $updated++;
        }
        fclose($handle);

        $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $updated . ' employee master profiles imported successfully.</div>');
        redirect('admin/hr/employee_master');
    }

    public function save_kpi()
    {
        if (!$this->canManageHrPeople()) {
            access_denied();
        }

        if (!$this->rbac->hasPrivilege('hr_kpi_evaluation', 'can_add') && !$this->rbac->hasPrivilege('hr_kpi_evaluation', 'can_edit')) {
            access_denied();
        }

        $this->form_validation->set_rules('month', 'Month', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staff_id', 'Employee', 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">' . validation_errors() . '</div>');
            redirect('admin/hr/kpi');
        }

        $data = array(
            'id'             => $this->input->post('id'),
            'month'          => date('Y-m-01', strtotime($this->input->post('month'))),
            'staff_id'       => $this->input->post('staff_id'),
            'kpi_1'          => (float) $this->input->post('kpi_1'),
            'kpi_2'          => (float) $this->input->post('kpi_2'),
            'kpi_3'          => (float) $this->input->post('kpi_3'),
            'kpi_4'          => (float) $this->input->post('kpi_4'),
            'kpi_5'          => (float) $this->input->post('kpi_5'),
            'kpi_6'          => (float) $this->input->post('kpi_6'),
            'kpi_7'          => (float) $this->input->post('kpi_7'),
            'kpi_8'          => (float) $this->input->post('kpi_8'),
            'recommendation' => $this->input->post('recommendation', true),
            'remarks'        => $this->input->post('remarks', true),
            'evaluator_id'   => $this->customlib->getStaffID(),
        );

        $this->hr_model->saveKpi($data);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">KPI evaluation saved successfully.</div>');
        redirect('admin/hr/kpi?month=' . urlencode($data['month']));
    }

    public function delete_kpi($id)
    {
        if (!$this->canManageHrPeople()) {
            access_denied();
        }

        if (!$this->rbac->hasPrivilege('hr_kpi_evaluation', 'can_delete')) {
            access_denied();
        }

        $this->hr_model->deleteKpi($id);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">KPI evaluation deleted successfully.</div>');
        redirect('admin/hr/kpi');
    }

    public function documents()
    {
        if (!$this->canManageHrPeople()) {
            redirect('admin/hr/my_profile');
        }

        if (!$this->rbac->hasPrivilege('hr_documents_discipline', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/hr/documents');

        $data['staff_id'] = $this->input->get('staff_id') ? $this->input->get('staff_id') : '';
        $data['status'] = $this->input->get('status') ? $this->input->get('status') : '';
        $data['staff'] = $this->hr_model->getStaffOptions();
        $data['records'] = $this->hr_model->getDocumentRecords($data['staff_id'], $data['status']);

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/documents', $data);
        $this->load->view('layout/footer', $data);
    }

    public function save_document()
    {
        if (!$this->canManageHrPeople()) {
            access_denied();
        }

        if (!$this->rbac->hasPrivilege('hr_documents_discipline', 'can_add') && !$this->rbac->hasPrivilege('hr_documents_discipline', 'can_edit')) {
            access_denied();
        }

        $this->form_validation->set_rules('action_date', 'Date', 'trim|required|xss_clean');
        $this->form_validation->set_rules('staff_id', 'Employee', 'trim|required|xss_clean');
        $this->form_validation->set_rules('action_type', 'Action Type', 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">' . validation_errors() . '</div>');
            redirect('admin/hr/documents');
        }

        $data = array(
            'id'                   => $this->input->post('id'),
            'action_date'          => date('Y-m-d', strtotime($this->input->post('action_date'))),
            'staff_id'             => $this->input->post('staff_id'),
            'action_type'          => $this->input->post('action_type', true),
            'status'               => $this->input->post('status', true),
            'due_date'             => $this->input->post('due_date') ? date('Y-m-d', strtotime($this->input->post('due_date'))) : null,
            'responsible_staff_id' => $this->input->post('responsible_staff_id') ? $this->input->post('responsible_staff_id') : null,
            'confidentiality'      => $this->input->post('confidentiality', true),
            'file_location'        => $this->input->post('file_location', true),
            'remarks'              => $this->input->post('remarks', true),
            'created_by'           => $this->customlib->getStaffID(),
        );

        $this->hr_model->saveDocument($data);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">HR document/discipline record saved successfully.</div>');
        redirect('admin/hr/documents');
    }

 public function entry_leave()
{
    // Check permission
    if (!$this->canManageHrPeople()) {
        redirect('admin/hr/my_profile');
    }

    if (!$this->rbac->hasPrivilege('hr_employee_master', 'can_view')) {
        access_denied();
    }

    $this->session->set_userdata('top_menu', 'HR');
    $this->session->set_userdata('sub_menu', 'admin/hr/entry_leave');

    // Get all staff members
    $data['staff_list'] = $this->hr_model->getStaffOptions();
    
    // Get all leave types
    $data['leave_types'] = $this->db->order_by('type', 'asc')->get('leave_types')->result_array();
    
    // Get existing leave allocations
    $data['leave_allocations'] = $this->hr_model->getLeaveAllocations();
    
    $data['title'] = 'Leave Entry';
    
    $this->load->view('layout/header', $data);
    $this->load->view('admin/hr/entry_leave', $data);
    $this->load->view('layout/footer', $data);
}

public function save_leave_allocation()
{
    $this->form_validation->set_rules('staff_id', 'Staff', 'required|numeric');
    $this->form_validation->set_rules('leave_type_id', 'Leave Type', 'required|numeric');
    $this->form_validation->set_rules('alloted_leave', 'Alloted Leave', 'required|numeric|greater_than_equal_to[0]');
    
    if ($this->form_validation->run() == FALSE) {
        $response = array(
            'status' => 'error',
            'message' => validation_errors()
        );
    } else {
        $data = array(
            'staff_id' => $this->input->post('staff_id'),
            'leave_type_id' => $this->input->post('leave_type_id'),
            'alloted_leave' => $this->input->post('alloted_leave'),
            'submitted_by' => $this->session->userdata('staff_id'),
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        // Check if record exists
        $existing = $this->db->select('id')
            ->where('staff_id', $data['staff_id'])
            ->where('leave_type_id', $data['leave_type_id'])
            ->get('staff_leave_details')
            ->row_array();
        
        if (!empty($existing['id'])) {
            $this->db->where('id', $existing['id'])->update('staff_leave_details', $data);
            $message = 'Leave allocation updated successfully';
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert('staff_leave_details', $data);
            $message = 'Leave allocation added successfully';
        }
        
        $response = array(
            'status' => 'success',
            'message' => $message
        );
    }
    
    echo json_encode($response);
}

public function get_leave_allocation()
{
    $staff_id = $this->input->post('staff_id');
    $leave_type_id = $this->input->post('leave_type_id');
    
    $this->db->select('*');
    $this->db->from('staff_leave_details');
    $this->db->where('staff_id', $staff_id);
    $this->db->where('leave_type_id', $leave_type_id);
    $query = $this->db->get();
    
    echo json_encode($query->row_array());
}

public function get_staff_leave_allocations()
{
    $staff_id = $this->input->post('staff_id');
    
    $this->db->select('staff_leave_details.*, leave_types.type as leave_type_name');
    $this->db->from('staff_leave_details');
    $this->db->join('leave_types', 'leave_types.id = staff_leave_details.leave_type_id');
    $this->db->where('staff_leave_details.staff_id', $staff_id);
    $query = $this->db->get();
    
    echo json_encode($query->result_array());
}

    public function delete_document($id)
    {
        if (!$this->canManageHrPeople()) {
            access_denied();
        }

        if (!$this->rbac->hasPrivilege('hr_documents_discipline', 'can_delete')) {
            access_denied();
        }

        $this->hr_model->deleteDocument($id);
        $this->session->set_flashdata('msg', '<div class="alert alert-success">HR document/discipline record deleted successfully.</div>');
        redirect('admin/hr/documents');
    }

    public function leave_balance()
{
    if (!$this->canManageHrPeople()) {
        redirect('admin/hr/my_profile');
    }

    if (!$this->rbac->hasPrivilege('hr_leave_balance', 'can_view')) {
        access_denied();
    }

    $this->session->set_userdata('top_menu', 'HR');
    $this->session->set_userdata('sub_menu', 'admin/hr/leave_balance');

    // 1. Fetch employee leave balances
    $data['balances'] = $this->hr_model->leaveBalances();
    
    // 2. Fetch all designations from staff_designation table
    $data['designations'] = $this->db->select('id, designation')
                                    ->from('staff_designation')
                                    ->get()
                                    ->result_array();
    $data['total_active_staff'] = $this->db->where('is_active', 1)
                                           ->from('staff')
                                           ->count_all_results();

    // 3. Load structural layout and views
    $this->load->view('layout/header', $data);
    $this->load->view('admin/hr/leave_balance', $data);
    $this->load->view('layout/footer', $data);
}

    private function canAccessAnyHrArea()
    {
        return $this->rbac->hasPrivilege('hr_dashboard', 'can_view') ||
            $this->rbac->hasPrivilege('staff', 'can_view') ||
            $this->rbac->hasPrivilege('staff_attendance', 'can_view') ||
            $this->rbac->hasPrivilege('staff_payroll', 'can_view') ||
            $this->rbac->hasPrivilege('hr_employee_master', 'can_view') ||
            $this->rbac->hasPrivilege('hr_payroll_automation', 'can_view');
    }

    private function canManageHrPeople()
    {
        $management_roles = array(
            'super admin',
            'admin',
            'hr',
            'hr manager',
            'human resource',
            'site admin',
            'authority',
            'authority / management',
            'ceo/admin',
            'md',
            'ceo',
            'cco',
            'cto',
            'cfo',
        );

        $staff_id = $this->customlib->getStaffID();
        if ($staff_id) {
            $roles = $this->db->select('roles.name')
                ->from('staff_roles')
                ->join('roles', 'roles.id = staff_roles.role_id', 'left')
                ->where('staff_roles.staff_id', $staff_id)
                ->get()
                ->result_array();

            foreach ($roles as $role) {
                if (in_array(strtolower(trim($role['name'])), $management_roles)) {
                    return true;
                }
            }

            return false;
        }

        $role_json = $this->customlib->getStaffRole();
        $role = !empty($role_json) ? json_decode($role_json) : null;
        $role_name = !empty($role->name) ? strtolower(trim($role->name)) : '';
        return in_array($role_name, $management_roles);
    }

    private function canUseSelfHrProfile()
    {
        $profile = $this->hr_model->getEmployeeProfile($this->customlib->getStaffID());
        return empty($profile['employment_category']) || $profile['employment_category'] != 'System User';
    }

    private function employeeMasterCsvHeaders()
    {
        return array(
            'employee_id',
            'name',
            'surname',
            'email',
            'contact_no',
            'emergency_contact_no',
            'gender',
            'dob',
            'marital_status',
            'blood_group',
            'father_name',
            'mother_name',
            'date_of_joining',
            'date_of_leaving',
            'department',
            'designation',
            'specialist',
            'local_address',
            'permanent_address',
            'qualification',
            'work_exp',
            'specialization',
            'note',
            'pan_number',
            'identification_number',
            'local_identification_number',
            'epf_no',
            'basic_salary',
            'contract_type',
            'shift',
            'location',
            'account_title',
            'bank_name',
            'bank_branch',
            'bank_account_no',
            'ifsc_code',
            'facebook',
            'twitter',
            'linkedin',
            'instagram',
            'is_hr_employee',
            'employment_category',
            'employment_status',
            'branch_name',
            'grade',
            'weekly_off',
            'duty_hours',
            'payment_type',
            'hourly_rate',
            'gross_salary',
            'hr_basic_salary',
            'house_rent',
            'medical',
            'transport',
            'other_allowance',
            'doctor_payment_basis',
            'doctor_share_percent',
            'hr_remarks'
        );
    }

    private function employeeMasterStaffColumns()
    {
        return array(
            'employee_id' => 'employee_id',
            'name' => 'name',
            'surname' => 'surname',
            'email' => 'email',
            'contact_no' => 'contact_no',
            'emergency_contact_no' => 'emergency_contact_no',
            'gender' => 'gender',
            'dob' => 'dob',
            'marital_status' => 'marital_status',
            'blood_group' => 'blood_group',
            'father_name' => 'father_name',
            'mother_name' => 'mother_name',
            'date_of_joining' => 'date_of_joining',
            'date_of_leaving' => 'date_of_leaving',
            'local_address' => 'local_address',
            'permanent_address' => 'permanent_address',
            'qualification' => 'qualification',
            'work_exp' => 'work_exp',
            'specialization' => 'specialization',
            'note' => 'note',
            'pan_number' => 'pan_number',
            'identification_number' => 'identification_number',
            'local_identification_number' => 'local_identification_number',
            'epf_no' => 'epf_no',
            'basic_salary' => 'basic_salary',
            'contract_type' => 'contract_type',
            'shift' => 'shift',
            'location' => 'location',
            'account_title' => 'account_title',
            'bank_name' => 'bank_name',
            'bank_branch' => 'bank_branch',
            'bank_account_no' => 'bank_account_no',
            'ifsc_code' => 'ifsc_code',
            'facebook' => 'facebook',
            'twitter' => 'twitter',
            'linkedin' => 'linkedin',
            'instagram' => 'instagram'
        );
    }

    private function csvExportRow($headers, $record)
    {
        $row = array();
        foreach ($headers as $header) {
            $row[] = isset($record[$header]) ? $record[$header] : '';
        }
        return $row;
    }

    private function updateStaffFromEmployeeMasterCsv($staff_id, $row)
    {
        $staff_columns = $this->db->list_fields('staff');
        $update = array();
        foreach ($this->employeeMasterStaffColumns() as $csv_key => $db_key) {
            if (array_key_exists($csv_key, $row) && in_array($db_key, $staff_columns)) {
                $update[$db_key] = in_array($db_key, array('dob', 'date_of_joining', 'date_of_leaving')) ? $this->csvDateValue($row[$csv_key]) : $row[$csv_key];
            }
        }
        if (array_key_exists('department', $row) && $row['department'] !== '' && in_array('department_id', $staff_columns)) {
            $department_id = $this->departmentIdByName($row['department']);
            if ($department_id) {
                $update['department_id'] = $department_id;
            }
        }
        if (array_key_exists('designation', $row) && $row['designation'] !== '' && in_array('staff_designation_id', $staff_columns)) {
            $designation_id = $this->designationIdByName($row['designation']);
            if ($designation_id) {
                $update['staff_designation_id'] = $designation_id;
            }
        }
        if (array_key_exists('specialist', $row) && in_array('specialist', $staff_columns)) {
            $update['specialist'] = $this->specialistIdsByNames($row['specialist']);
        }
        if (!empty($update)) {
            $this->db->where('id', $staff_id)->update('staff', $update);
        }
    }

    private function departmentIdByName($name)
    {
        $row = $this->db->select('id')->where('LOWER(department_name)', strtolower(trim($name)))->get('department')->row_array();
        return !empty($row['id']) ? $row['id'] : '';
    }

    private function designationIdByName($name)
    {
        $row = $this->db->select('id')->where('LOWER(designation)', strtolower(trim($name)))->get('staff_designation')->row_array();
        return !empty($row['id']) ? $row['id'] : '';
    }

    private function specialistNamesByIds($ids)
    {
        $ids = array_filter(array_map('trim', explode(',', $ids)));
        if (empty($ids)) {
            return '';
        }
        $rows = $this->db->select('specialist_name')->where_in('id', $ids)->get('specialist')->result_array();
        return implode(', ', array_column($rows, 'specialist_name'));
    }

    private function specialistIdsByNames($names)
    {
        $names = array_filter(array_map('trim', explode(',', $names)));
        if (empty($names)) {
            return '';
        }
        $ids = array();
        foreach ($names as $name) {
            $row = $this->db->select('id')->where('LOWER(specialist_name)', strtolower($name))->get('specialist')->row_array();
            if (!empty($row['id'])) {
                $ids[] = $row['id'];
            }
        }
        return implode(',', $ids);
    }

    private function staffIdByEmployeeId($employee_id)
    {
        if ($employee_id == '') {
            return '';
        }
        $row = $this->db->select('id')->where('employee_id', $employee_id)->get('staff')->row_array();
        return !empty($row['id']) ? $row['id'] : '';
    }

    private function csvValue($row, $key, $default = '')
    {
        return isset($row[$key]) && $row[$key] !== '' ? $row[$key] : $default;
    }

    private function csvDateValue($value)
    {
        if ($value === '') {
            return '';
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value;
        }
        $timestamp = strtotime(str_replace('/', '-', $value));
        return $timestamp ? date('Y-m-d', $timestamp) : $value;
    }

    private function myAttendanceRows($staff_id, $month)
    {
        $start = date('Y-m-01', strtotime($month));
        $end = date('Y-m-t', strtotime($month));

        return $this->db->select('staff_attendance.date, staff_attendance.in_time, staff_attendance.out_time, staff_attendance.remark, staff_attendance_type.type')
            ->from('staff_attendance')
            ->join('staff_attendance_type', 'staff_attendance_type.id = staff_attendance.staff_attendance_type_id', 'left')
            ->where('staff_attendance.staff_id', $staff_id)
            ->where('staff_attendance.date >=', $start)
            ->where('staff_attendance.date <=', $end)
            ->order_by('staff_attendance.date', 'desc')
            ->get()
            ->result_array();
    }
}
