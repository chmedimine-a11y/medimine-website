<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff_salary_controller extends Admin_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->rbac->hasPrivilege('hr_payrole_setting', 'can_view') &&
            !$this->rbac->hasPrivilege('generate_salary', 'can_view')) {
            access_denied();
        }

        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session', 'form_validation', 'pagination']);
    }

    // --- SALARY GENERATION VIEW WITH PENDING & PAID LISTS ---
    public function generate_salary_view() {
        $data['title'] = 'Generate Staff Salary';
        $data['salary_months'] = $this->db->order_by('id', 'DESC')->get('salary_month')->result_array();
        
        $name_concat = $this->get_name_concat_sql();
        $this->db->select("id, employee_id, COALESCE(NULLIF({$name_concat}, ''), employee_id) AS name", FALSE);
        $data['staffs'] = $this->db->get('staff')->result_array();

        // Categorized Generated Salary Records
        $data['generated_salaries'] = $this->get_generated_salaries_list();
        $data['pending_salaries']   = $this->get_generated_salaries_list('Pending');
        $data['paid_salaries']      = $this->get_generated_salaries_list('Paid');

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/generate_staff_salary', $data);
        $this->load->view('layout/footer');
    }

    // --- FETCH SALARIES (FILTER BY STATUS OPTIONALLY) ---
    private function get_generated_salaries_list($status = NULL) {
        $name_concat = $this->get_name_concat_sql();
        $this->db->select("generate_salary.*, staff.employee_id, COALESCE(NULLIF({$name_concat}, ''), staff.employee_id) AS staff_name", FALSE);
        $this->db->from('generate_salary');
        $this->db->join('staff', 'staff.id = generate_salary.staff_id', 'left');
        
        if ($status !== NULL) {
            $this->db->where('generate_salary.status', $status);
        }
        
        $this->db->order_by('generate_salary.id', 'DESC');
        return $this->db->get()->result_array();
    }

    // Print the saved salary snapshot; do not recalculate historical salaries.
    public function print_invoice($id = NULL) {
        if (!$this->rbac->hasPrivilege('hr_payrole_setting', 'can_view') &&
            !$this->rbac->hasPrivilege('generate_salary', 'can_view')) {
            access_denied();
            return;
        }
        if (!is_scalar($id) || !ctype_digit((string) $id) || (int) $id < 1) {
            show_404();
            return;
        }

        $name_concat = $this->get_name_concat_sql();
        $salary = $this->db
            ->select("generate_salary.*, staff.employee_id, COALESCE(NULLIF({$name_concat}, ''), staff.employee_id) AS staff_name, department.department_name, hospital_branch.branch_name", FALSE)
            ->from('generate_salary')
            ->join('staff', 'staff.id = generate_salary.staff_id', 'left')
            ->join('department', 'department.id = staff.department_id', 'left')
            ->join('hospital_branch', 'hospital_branch.id = staff.hospital_branch_id', 'left')
            ->where('generate_salary.id', (int) $id)
            ->get()->row_array();
        if (!$salary) {
            show_404();
            return;
        }

        $settings = $this->setting_model->get();
        $html = $this->load->view('admin/hr/generated_salary_invoice', array(
            'salary' => $salary,
            'setting' => isset($settings[0]) ? $settings[0] : array()
        ), TRUE);
        $this->load->library('salary_invoice_pdf');
        $pdf = $this->salary_invoice_pdf->render($html, 'Salary Invoice SAL-' . $salary['id']);

        $this->output
            ->set_content_type('application/pdf')
            ->set_header('Content-Disposition: inline; filename="salary-invoice-' . (int) $salary['id'] . '.pdf"')
            ->set_header('Cache-Control: private, no-store, max-age=0')
            ->set_header('Pragma: no-cache')
            ->set_header('X-Content-Type-Options: nosniff')
            ->set_output($pdf);
    }

    // --- CHANGE SALARY STATUS (Pending <-> Paid) ---
    public function change_status($id = NULL, $status = 'Pending') {
        if (!$id) {
            $this->session->set_flashdata('error', 'Invalid salary record ID.');
            redirect('admin/staff_salary_controller/generate_salary_view');
        }

        $allowed_status = ['Pending', 'Paid'];
        if (in_array($status, $allowed_status)) {
            $this->db->where('id', $id);
            $this->db->update('generate_salary', ['status' => $status]);
            $this->session->set_flashdata('success', 'Salary status updated to ' . $status . ' successfully.');
        } else {
            $this->session->set_flashdata('error', 'Invalid status provided.');
        }

        redirect('admin/staff_salary_controller/generate_salary_view');
    }

    // --- AJAX: CALCULATE SALARY BY MONTH OR DATE RANGE ---
    public function calculate_salary_ajax() {
        $staff_id        = $this->input->post('staff_id');
        $salary_month_id = $this->input->post('salary_month_id');
        $from_date       = $this->input->post('from_date');
        $to_date         = $this->input->post('to_date');

        if (!$staff_id) {
            echo json_encode(['status' => 'error', 'message' => 'Staff selection is required.']);
            return;
        }

        try {
            $analysis = $this->run_salary_analysis($staff_id, $salary_month_id, $from_date, $to_date);
            echo json_encode(['status' => 'success', 'data' => $analysis]);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    // --- MAIN SALARY CALCULATION LOGIC ---
    private function run_salary_analysis($staff_id, $salary_month_id = NULL, $from_date = NULL, $to_date = NULL) {
        $name_concat = $this->get_name_concat_sql();
        $this->db->select("*, COALESCE(NULLIF({$name_concat}, ''), employee_id) AS staff_name", FALSE);
        $staff = $this->db->get_where('staff', ['id' => $staff_id])->row_array();

        if (!$staff) {
            throw new Exception("Staff record not found.");
        }

        $basic_salary = floatval($staff['basic_salary'] ?? 0);

        // 1. Calculate Allowances
        $this->db->select_sum('amount');
        $this->db->where('staff_id', $staff_id);
        if ($salary_month_id) {
            $this->db->where('salary_month_id', $salary_month_id);
        } elseif ($from_date && $to_date) {
            $this->db->where('date_allowance >=', $from_date)->where('date_allowance <=', $to_date);
        }
        $allowance_row = $this->db->get('duty_on_leave_allowance')->row_array();
        $total_allowance = floatval($allowance_row['amount'] ?? 0);

        // 2. Calculate Penalties
        $this->db->select_sum('amount');
        $this->db->where('staff_id', $staff_id);
        if ($salary_month_id) {
            $this->db->where('salary_month_id', $salary_month_id);
        } elseif ($from_date && $to_date) {
            $this->db->where('date_penalty >=', $from_date)->where('date_penalty <=', $to_date);
        }
        $penalty_row = $this->db->get('penalty_on_duty')->row_array();
        $total_penalty = floatval($penalty_row['amount'] ?? 0);

        // 3. Net Payable Calculation
        $final_salary = $basic_salary + $total_allowance - $total_penalty;
        if ($final_salary < 0) { $final_salary = 0; }

        return [
            'staff_id'        => $staff_id,
            'staff_name'      => $staff['staff_name'],
            'employee_id'     => $staff['employee_id'],
            'basic_salary'    => $basic_salary,
            'total_allowance' => $total_allowance,
            'total_penalty'   => $total_penalty,
            'final_salary'    => $final_salary
        ];
    }

    // --- SAVE GENERATED SALARY ---
    public function save_generated_salary() {
        $staff_id        = $this->input->post('staff_id');
        $salary_month_id = $this->input->post('salary_month_id');

        if (!$staff_id || !$salary_month_id) {
            echo json_encode(['status' => 'error', 'message' => 'Staff and Salary Month are required.']);
            return;
        }

        $month_info = $this->db->get_where('salary_month', ['id' => $salary_month_id])->row_array();
        if (!$month_info) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid salary month.']);
            return;
        }

        // Prevent duplicate generation for same staff & salary month date range
        $existing = $this->db->get_where('generate_salary', [
            'staff_id'  => $staff_id,
            'from_date' => $month_info['from_date'],
            'to_date'   => $month_info['to_date']
        ])->row();

        if ($existing) {
            echo json_encode(['status' => 'error', 'message' => 'Salary record already generated for this period.']);
            return;
        }

        try {
            $analysis = $this->run_salary_analysis($staff_id, $salary_month_id);

            $save_data = [
                'staff_id'            => $staff_id,
                'from_date'           => $month_info['from_date'],
                'to_date'             => $month_info['to_date'],
                'neat_salary'         => $analysis['basic_salary'],
                'total_demerit_point' => $analysis['total_penalty'],
                'total_merit_point'   => $analysis['total_allowance'],
                'total_salary'        => $analysis['final_salary'],
                'type'                => 'Automated',
                'created_at'          => date('Y-m-d H:i:s'),
                'created_by'          => $this->session->userdata('user_id') ?? 1,
                'status'              => 'Pending'
            ];

            $this->db->insert('generate_salary', $save_data);
            echo json_encode(['status' => 'success', 'message' => 'Salary processed successfully!']);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    // --- PENALTY MANAGEMENT PAGE WITH PAGINATION ---
    public function penalty_list($page = 0) {
        $data['title'] = 'Penalty Records';
        $limit = 10;

        $this->db->select_sum('amount');
        $data['total_penalty_amount'] = $this->db->get('penalty_on_duty')->row()->amount ?? 0;

        $config['base_url']   = base_url('admin/staff_salary_controller/penalty_list');
        $config['total_rows'] = $this->db->count_all('penalty_on_duty');
        $config['per_page']   = $limit;
        $config['uri_segment'] = 4;
        $this->pagination->initialize($config);

        $name_concat = $this->get_name_concat_sql();
        $this->db->select("penalty_on_duty.*, salary_month.Month, salary_month.year, staff.employee_id, COALESCE(NULLIF({$name_concat}, ''), staff.employee_id) AS staff_name", FALSE);
        $this->db->from('penalty_on_duty');
        $this->db->join('staff', 'staff.id = penalty_on_duty.staff_id', 'left');
        $this->db->join('salary_month', 'salary_month.id = penalty_on_duty.salary_month_id', 'left');
        $this->db->order_by('penalty_on_duty.id', 'DESC');
        $this->db->limit($limit, $page);

        $data['penalties']     = $this->db->get()->result_array();
        $data['pagination']    = $this->pagination->create_links();
        $data['staffs']        = $this->db->get('staff')->result_array();
        $data['salary_months'] = $this->db->get('salary_month')->result_array();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/penalty_list', $data);
        $this->load->view('layout/footer');
    }

    public function add_penalty() {
        $save_data = [
            'staff_id'        => $this->input->post('staff_id'),
            'salary_month_id' => $this->input->post('salary_month_id'),
            'date_penalty'    => $this->input->post('date_penalty'),
            'amount'          => $this->input->post('amount'),
            'note'            => $this->input->post('note'),
            'created_by'      => $this->session->userdata('user_id') ?? 1
        ];
        $this->db->insert('penalty_on_duty', $save_data);
        redirect('admin/staff_salary_controller/penalty_list');
    }

    // --- ALLOWANCE MANAGEMENT PAGE WITH PAGINATION ---
    public function allowance_list($page = 0) {
        $data['title'] = 'Duty Allowance Records';
        $limit = 10;

        $this->db->select_sum('amount');
        $data['total_allowance_amount'] = $this->db->get('duty_on_leave_allowance')->row()->amount ?? 0;

        $config['base_url']   = base_url('admin/staff_salary_controller/allowance_list');
        $config['total_rows'] = $this->db->count_all('duty_on_leave_allowance');
        $config['per_page']   = $limit;
        $config['uri_segment'] = 4;
        $this->pagination->initialize($config);

        $name_concat = $this->get_name_concat_sql();
        $this->db->select("duty_on_leave_allowance.*, salary_month.Month, salary_month.year, staff.employee_id, COALESCE(NULLIF({$name_concat}, ''), staff.employee_id) AS staff_name", FALSE);
        $this->db->from('duty_on_leave_allowance');
        $this->db->join('staff', 'staff.id = duty_on_leave_allowance.staff_id', 'left');
        $this->db->join('salary_month', 'salary_month.id = duty_on_leave_allowance.salary_month_id', 'left');
        $this->db->order_by('duty_on_leave_allowance.id', 'DESC');
        $this->db->limit($limit, $page);

        $data['allowances']    = $this->db->get()->result_array();
        $data['pagination']    = $this->pagination->create_links();
        $data['staffs']        = $this->db->get('staff')->result_array();
        $data['salary_months'] = $this->db->get('salary_month')->result_array();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/allowance_list', $data);
        $this->load->view('layout/footer');
    }

    public function add_allowance() {
        $save_data = [
            'staff_id'        => $this->input->post('staff_id'),
            'salary_month_id' => $this->input->post('salary_month_id'),
            'date_allowance'  => $this->input->post('date_allowance'),
            'amount'          => $this->input->post('amount'),
            'note'            => $this->input->post('note'),
            'created_by'      => $this->session->userdata('user_id') ?? 1
        ];
        $this->db->insert('duty_on_leave_allowance', $save_data);
        redirect('admin/staff_salary_controller/allowance_list');
    }

    // --- HELPER METHOD: SAFE NAME CONCATENATION ---
    private function get_name_concat_sql() {
        if ($this->db->field_exists('name', 'staff') && $this->db->field_exists('surname', 'staff')) {
            return "CONCAT_WS(' ', staff.name, staff.surname)";
        }
        return "staff.employee_id";
    }

public function generate_all_staff_salary() {
        $data['title'] = 'Bulk Generate Staff Salary';
        $data['salary_months'] = $this->db->order_by('id', 'DESC')->get('salary_month')->result_array();
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/generate_all_staff_salary', $data);
        $this->load->view('layout/footer');
    }

    // --- AJAX: PROCESS BULK SALARY FOR ALL ROSTERED STAFF ---
    public function process_bulk_salary_ajax() {
        $salary_month_id = $this->input->post('salary_month_id');

        if (!$salary_month_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please select a salary month.']);
            return;
        }

        $month_info = $this->db->get_where('salary_month', ['id' => $salary_month_id])->row_array();
        if (!$month_info) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid salary month details.']);
            return;
        }

        $from_date = $month_info['from_date'];
        $to_date   = $month_info['to_date'];

        // Get unique staff IDs active in duty tables during the selected month date range
        $shift_staff = $this->db->select('DISTINCT(staff_id) as staff_id')
                                ->where('shift_duty_date >=', $from_date)
                                ->where('shift_duty_date <=', $to_date)
                                ->get('shift_duty_table')->result_array();

        $regular_staff = $this->db->select('DISTINCT(staff_id) as staff_id')
                                  ->where('regular_duty_date >=', $from_date)
                                  ->where('regular_duty_date <=', $to_date)
                                  ->get('regular_duty_table')->result_array();

        $staff_ids = array_unique(array_merge(
            array_column($shift_staff, 'staff_id'),
            array_column($regular_staff, 'staff_id')
        ));

        if (empty($staff_ids)) {
            echo json_encode(['status' => 'error', 'message' => 'No staff duty rosters found for the selected salary month.']);
            return;
        }

        $generated_count = 0;
        $skipped_count   = 0;

        foreach ($staff_ids as $staff_id) {
            // Check if already generated for this range
            $existing = $this->db->get_where('generate_salary', [
                'staff_id'  => $staff_id,
                'from_date' => $from_date,
                'to_date'   => $to_date
            ])->row();

            if ($existing) {
                $skipped_count++;
                continue;
            }

            try {
                $analysis = $this->run_salary_analysis($staff_id, $salary_month_id);

                $save_data = [
                    'staff_id'            => $staff_id,
                    'from_date'           => $from_date,
                    'to_date'             => $to_date,
                    'neat_salary'         => $analysis['basic_salary'],
                    'total_demerit_point' => $analysis['total_penalty'],
                    'total_merit_point'   => $analysis['total_allowance'],
                    'total_salary'        => $analysis['final_salary'],
                    'type'                => 'Automated Bulk',
                    'created_at'          => date('Y-m-d H:i:s'),
                    'created_by'          => $this->session->userdata('user_id') ?? 1,
                    'status'              => 'Pending'
                ];

                $this->db->insert('generate_salary', $save_data);
                $generated_count++;
            } catch (Exception $e) {
                continue;
            }
        }

        echo json_encode([
            'status'  => 'success',
            'message' => "Bulk salary processing complete. Generated: {$generated_count}, Skipped (Already Existed): {$skipped_count}."
        ]);
    }


    // --- DISPLAY SALARY MONTH SETUP FORM & LIST ---
    public function entry_salary_month() {
        $data['title'] = 'Salary Month Setup';
        $data['salary_months'] = $this->db->order_by('id', 'DESC')->get('salary_month')->result_array();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/entry_salary_month', $data);
        $this->load->view('layout/footer');
    }

    // --- ADD NEW SALARY MONTH ---
    public function add_salary_month() {
        $this->form_validation->set_rules('Month', 'Month', 'required|trim');
        $this->form_validation->set_rules('year', 'Year', 'required|numeric');
        $this->form_validation->set_rules('from_date', 'From Date', 'required');
        $this->form_validation->set_rules('to_date', 'To Date', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/staff_salary_controller/entry_salary_month');
        }

        $month     = $this->input->post('Month');
        $year      = $this->input->post('year');
        $from_date = $this->input->post('from_date');
        $to_date   = $this->input->post('to_date');

        // Check duplicate entry for same month and year
        $existing = $this->db->get_where('salary_month', [
            'Month' => $month,
            'year'  => $year
        ])->row();

        if ($existing) {
            $this->session->set_flashdata('error', 'Salary month record for ' . $month . ' ' . $year . ' already exists.');
            redirect('admin/staff_salary_controller/entry_salary_month');
        }

        $save_data = [
            'Month'      => $month,
            'year'       => $year,
            'from_date'  => $from_date,
            'to_date'    => $to_date,
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $this->session->userdata('user_id') ?? 1
        ];

        if ($this->db->insert('salary_month', $save_data)) {
            $this->session->set_flashdata('success', 'Salary month created successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to save salary month record.');
        }

        redirect('admin/staff_salary_controller/entry_salary_month');
    }

    // --- DELETE SALARY MONTH ---
    public function delete_salary_month($id = NULL) {
        if (!$id) {
            $this->session->set_flashdata('error', 'Invalid salary month record ID.');
            redirect('admin/staff_salary_controller/entry_salary_month');
        }

        // Check if referenced in generated salary table
        $in_use = $this->db->get_where('generate_salary', ['salary_month_id' => $id])->num_rows();
        if ($in_use > 0) {
            $this->session->set_flashdata('error', 'Cannot delete! Salary records have already been generated using this month.');
            redirect('admin/staff_salary_controller/entry_salary_month');
        }

        $this->db->where('id', $id);
        if ($this->db->delete('salary_month')) {
            $this->session->set_flashdata('success', 'Salary month record deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete salary month record.');
        }

        redirect('admin/staff_salary_controller/entry_salary_month');
    }

    // --- EXPORT SALARY SUMMARY TO EXCEL (CSV Format) ---
    // --- EXPORT PROFESSIONAL STYLED EXCEL (.XLS WITHOUT BORDERS ON LAST COL) ---
    public function export_salary_excel($salary_month_id = NULL) {
        if (!$salary_month_id) {
            $this->session->set_flashdata('error', 'Please select a valid salary month.');
            redirect('admin/staff_salary_controller/generate_all_staff_salary');
        }

        $month_info = $this->db->get_where('salary_month', ['id' => $salary_month_id])->row_array();
        if (!$month_info) {
            show_error('Invalid salary month details.');
        }

        $name_concat = $this->get_name_concat_sql();
        $this->db->select("generate_salary.*, staff.employee_id, COALESCE(NULLIF({$name_concat}, ''), staff.employee_id) AS staff_name", FALSE);
        $this->db->from('generate_salary');
        $this->db->join('staff', 'staff.id = generate_salary.staff_id', 'left');
        $this->db->where('generate_salary.from_date', $month_info['from_date']);
        $this->db->where('generate_salary.to_date', $month_info['to_date']);
        $this->db->order_by('generate_salary.id', 'ASC');
        $salaries = $this->db->get()->result_array();

        $month_label = $month_info['Month'] . ' ' . $month_info['year'];
        $filename = 'Salary_Report_' . str_replace(' ', '_', $month_label) . '.xls';

        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Cache-Control: max-age=0");

        $grand_basic = 0;
        $grand_allowance = 0;
        $grand_penalty = 0;
        $grand_net = 0;
        ?>
       <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <!--[if gte mso 9]>
    <xml>
        <x:ExcelWorkbook>
            <x:ExcelWorksheets>
                <x:ExcelWorksheet>
                    <x:Name>Salary Sheet</x:Name>
                    <x:WorksheetOptions>
                        <x:DisplayGridlines/>
                    </x:WorksheetOptions>
                </x:ExcelWorksheet>
            </x:ExcelWorksheets>
        </x:ExcelWorkbook>
    </xml>
    <![endif]-->
    <style>
        .title-header {
            background-color: #1A5276;
            color: #FFFFFF;
            font-size: 20px; /* Increased from 16px */
            font-weight: bold;
            text-align: center;
            height: 50px;
            vertical-align: middle;
        }
        .sub-header {
            background-color: #2471A3;
            color: #FFFFFF;
            font-size: 14px; /* Increased from 11px */
            font-weight: bold;
            text-align: center;
            height: 32px;
            vertical-align: middle;
        }
        .table-header {
            background-color: #2C3E50;
            color: #FFFFFF;
            font-weight: bold;
            font-size: 14px; /* Increased from 12px */
            text-align: center;
            height: 38px;
            vertical-align: middle;
            border: 1px solid #1A252F;
        }
        .data-row td {
            vertical-align: middle;
            border: 1px solid #D5D8DC;
            font-size: 13px; /* Increased from 11px */
            padding: 8px; /* Increased padding */
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .amount-col { 
            font-family: Consolas, monospace; 
            font-size: 14px; /* Larger font for amounts */
        }
        .status-paid {
            background-color: #D4EFDF;
            color: #196F3D;
            font-weight: bold;
            font-size: 13px;
            text-align: center;
        }
        .status-pending {
            background-color: #FCF3CF;
            color: #B7950B;
            font-weight: bold;
            font-size: 13px;
            text-align: center;
        }
        .total-row, .total-row td {
            background-color: #EAECEE;
            font-weight: bold;
            font-size: 15px !important; /* Increased total row font */
            border: none !important;
            outline: none !important;
            height: 40px;
        }
        .no-stroke {
            border: none !important;
            background-color: transparent !important;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="10" class="title-header">
                STAFF MONTHLY SALARY PAYROLL SHEET
            </td>
        </tr>
        <tr>
            <td colspan="10" class="sub-header">
                Salary Period: <?php echo $month_label; ?> (<?php echo $month_info['from_date']; ?> to <?php echo $month_info['to_date']; ?>)
            </td>
        </tr>
        <tr><td colspan="10" class="no-stroke"></td></tr>

        <thead>
            <tr>
                <th class="table-header" style="width: 60px;">SL</th>
                <th class="table-header" style="width: 130px;">Employee ID</th>
                <th class="table-header" style="width: 220px;">Staff Name</th>
                <th class="table-header" style="width: 120px;">From Date</th>
                <th class="table-header" style="width: 120px;">To Date</th>
                <th class="table-header" style="width: 140px;">Basic Salary</th>
                <th class="table-header" style="width: 140px;">Allowances (+)</th>
                <th class="table-header" style="width: 140px;">Penalties (-)</th>
                <th class="table-header" style="width: 150px;">Net Payable</th>
                <th class="table-header" style="width: 120px;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (!empty($salaries)): 
                $sl = 1;
                foreach ($salaries as $row): 
                    $basic      = floatval($row['neat_salary']);
                    $allowance  = floatval($row['total_merit_point']);
                    $penalty    = floatval($row['total_demerit_point']);
                    $net        = floatval($row['total_salary']);

                    $grand_basic     += $basic;
                    $grand_allowance += $allowance;
                    $grand_penalty   += $penalty;
                    $grand_net       += $net;

                    $status_class = (strtolower($row['status']) === 'paid') ? 'status-paid' : 'status-pending';
            ?>
                <tr class="data-row">
                    <td class="text-center"><?php echo $sl++; ?></td>
                    <td class="text-center" style="mso-number-format:'\@';"><?php echo $row['employee_id']; ?></td>
                    <td class="text-left"><?php echo $row['staff_name']; ?></td>
                    <td class="text-center"><?php echo $row['from_date']; ?></td>
                    <td class="text-center"><?php echo $row['to_date']; ?></td>
                    <td class="text-right amount-col"><?php echo number_format($basic, 2); ?></td>
                    <td class="text-right amount-col" style="color: #27AE60;"><?php echo number_format($allowance, 2); ?></td>
                    <td class="text-right amount-col" style="color: #C0392B;"><?php echo number_format($penalty, 2); ?></td>
                    <td class="text-right amount-col" style="font-weight: bold; background-color: #F4F6F7;"><?php echo number_format($net, 2); ?></td>
                    <td class="<?php echo $status_class; ?>"><?php echo strtoupper($row['status']); ?></td>
                </tr>
            <?php 
                endforeach; 
            else: 
            ?>
                <tr class="data-row">
                    <td colspan="10" class="text-center" style="padding: 20px; font-size: 14px;">No salary records generated for this month.</td>
                </tr>
            <?php endif; ?>
        </tbody>

        <?php if (!empty($salaries)): ?>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" class="text-right" style="padding: 10px;">GRAND TOTAL:</td>
                <td class="text-right amount-col"><?php echo number_format($grand_basic, 2); ?></td>
                <td class="text-right amount-col" style="color: #27AE60;"><?php echo number_format($grand_allowance, 2); ?></td>
                <td class="text-right amount-col" style="color: #C0392B;"><?php echo number_format($grand_penalty, 2); ?></td>
                <td class="text-right amount-col" style="color: #1A5276; font-size: 16px;"><?php echo number_format($grand_net, 2); ?></td>
                <td class="no-stroke"></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
</body>
</html>
        <?php
        exit;
    }
}