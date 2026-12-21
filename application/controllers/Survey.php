<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Survey extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        // Ensure session is loaded for flashdata messages
        $this->load->library('session');
        $this->ensureTokenSchema();
    }

    private function ensureTokenSchema() {
        if ($this->db->table_exists('token_code') && !$this->db->field_exists('validity_type', 'token_code')) {
            $this->db->query("ALTER TABLE `token_code` ADD COLUMN `validity_type` enum('fixed_date','after_given_1_month') NOT NULL DEFAULT 'fixed_date' AFTER `validity`");
        }
    }

    private function setTokenMenu() {
        $this->session->set_userdata('top_menu', 'token');
        $this->session->set_userdata('sub_menu', 'survey/manage_token');
    }

    private function setSurveyMenu() {
        $this->session->set_userdata('top_menu', 'survey_point');
        $this->session->set_userdata('sub_menu', 'Survey/survey_point');
    }

    private function getTokenValidity($validity_type, $fixed_validity = '', $date_issued = '') {
        if ($validity_type == 'after_given_1_month') {
            if (!empty($date_issued)) {
                return date('Y-m-d', strtotime($date_issued . ' +1 month'));
            }
            return null;
        }

        if (!empty($fixed_validity)) {
            return date('Y-m-d', strtotime($fixed_validity));
        }

        return null;
    }

    private function hasUsedToken($token_id) {
        return $this->db->where('token_id', $token_id)->count_all_results('used_token') > 0;
    }

    private function canViewToken() {
        return $this->rbac->hasPrivilege('token', 'can_view');
    }

    private function normalizeTokenImportDate($value) {
        $value = trim((string)$value);
        if ($value === '') {
            return date('Y-m-d');
        }

        if (is_numeric($value)) {
            return date('Y-m-d', strtotime('1899-12-30 +' . (int)$value . ' days'));
        }

        if (preg_match('/^(\d{1,2})[-\/](\d{1,2})[-\/](\d{2,4})$/', $value, $matches)) {
            $year = (int)$matches[3];
            if ($year < 100) {
                $year += 2000;
            }
            return sprintf('%04d-%02d-%02d', $year, $matches[2], $matches[1]);
        }

        $time = strtotime($value);
        return $time ? date('Y-m-d', $time) : date('Y-m-d');
    }

    private function isValidTokenNumber($token_number) {
        return (bool)preg_match('/^[A-Za-z0-9][A-Za-z0-9_\-\/. ]{1,99}$/', $token_number);
    }

    private function getXlsxCellValue($cell, $shared_strings) {
        $attributes = $cell->attributes();
        $type = isset($attributes['t']) ? (string)$attributes['t'] : '';

        if ($type === 's') {
            $index = isset($cell->v) ? (int)$cell->v : -1;
            return isset($shared_strings[$index]) ? $shared_strings[$index] : '';
        }

        if ($type === 'inlineStr' && isset($cell->is->t)) {
            return (string)$cell->is->t;
        }

        return isset($cell->v) ? (string)$cell->v : '';
    }

    private function readXlsxRows($file) {
        if (!class_exists('ZipArchive')) {
            return false;
        }

        $zip = new ZipArchive();
        if ($zip->open($file) !== TRUE) {
            return false;
        }

        $shared_strings = array();
        $shared_xml = $zip->getFromName('xl/sharedStrings.xml');
        if ($shared_xml !== false) {
            $shared = simplexml_load_string($shared_xml);
            if ($shared) {
                foreach ($shared->si as $item) {
                    $text = '';
                    if (isset($item->t)) {
                        $text = (string)$item->t;
                    } elseif (isset($item->r)) {
                        foreach ($item->r as $run) {
                            $text .= (string)$run->t;
                        }
                    }
                    $shared_strings[] = $text;
                }
            }
        }

        $sheet_xml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($sheet_xml === false) {
            return false;
        }

        $sheet = simplexml_load_string($sheet_xml);
        if (!$sheet) {
            return false;
        }

        $rows = array();
        foreach ($sheet->sheetData->row as $row) {
            $row_data = array();
            foreach ($row->c as $cell) {
                $cell_ref = (string)$cell['r'];
                preg_match('/([A-Z]+)/', $cell_ref, $matches);
                $column = isset($matches[1]) ? $matches[1] : 'A';
                $index = 0;
                for ($i = 0; $i < strlen($column); $i++) {
                    $index = $index * 26 + (ord($column[$i]) - 64);
                }
                $row_data[$index - 1] = $this->getXlsxCellValue($cell, $shared_strings);
            }
            if (!empty($row_data)) {
                ksort($row_data);
                $rows[] = $row_data;
            }
        }

        return $rows;
    }

    private function readTokenImportRows($file, $original_name) {
        $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        if ($extension === 'xlsx') {
            return $this->readXlsxRows($file);
        }

        if ($extension === 'csv') {
            $rows = array();
            if (($handle = fopen($file, 'r')) !== FALSE) {
                while (($column = fgetcsv($handle, 10000, ',')) !== FALSE) {
                    $rows[] = $column;
                }
                fclose($handle);
            }
            return $rows;
        }

        return false;
    }

    /**
     * Helper to convert array data to string for storage/display
     */
    private function toString($data) {
        if (is_array($data)) {
            $data = array_filter($data);
            return implode(', ', $data);
        }
        return $data ? $data : '';
    }

    // ==========================================
    // 🔹 ADMIN DASHBOARD (Stats View)
    // ==========================================
    public function survey_point() {
        if (!$this->rbac->hasPrivilege('survey_point', 'can_view')) {
            access_denied();
        }
        $this->setSurveyMenu();

        // Total Surveys
        $data['total_survey'] = $this->db->count_all('survey');

        // Total Surveys where a token has been applied
        $data['total_filled'] = $this->db
            ->where('status', 'applied')
            ->count_all_results('survey');

        // Total Tokens in the system
        $data['total_token'] = $this->db->count_all('token_code');

        // Used/Given Tokens count (Based on the new Enum availability)
        $data['total_used_token'] = $this->db
            ->where_in('availability', ['used', 'given'])
            ->count_all_results('token_code');

        // Specifically count tokens used in the survey context
        $data['survey_token_used'] = $this->db->count_all('used_token');
        $data['survey_list'] = $this->db
            ->order_by('id', 'DESC')
            ->get('survey')
            ->result_array();
        $data['tokens'] = $this->db
            ->where('availability', 'available')
            ->get('token_code')
            ->result_array();

        $this->load->view('layout/header');
        $this->load->view('admin/survey/survey_point', $data);
        $this->load->view('layout/footer');
    }

    // ==========================================
    // 🔹 SURVEY LIST (Main Table)
    // ==========================================
   // ==========================================
// 🔹 SURVEY LIST (Main Table)
// ==========================================
public function survey_list() {
    if (!$this->canViewToken()) {
        access_denied();
    }
    $this->setSurveyMenu();

    // Fetch Surveys
    $data['survey_list'] = $this->db
        ->order_by('id', 'DESC')
        ->get('survey')
        ->result_array();

    // Fetch ONLY tokens that are 'available' for the modal selection
    $data['tokens'] = $this->db
        ->where('availability', 'available')
        ->get('token_code')
        ->result_array();

    $this->load->view('layout/header');
    $this->load->view('admin/survey/survey_list', $data);
    $this->load->view('layout/footer');
}

    public function manage_token($offset = 0) {
    if (!$this->canViewToken()) {
        access_denied();
    }
    $this->setTokenMenu();

    $this->load->library('pagination');

    // Get Filter Inputs
    $search_token = $this->input->get('search_token');
    $search_status = $this->input->get('search_status');

    // Build Query
    if (!empty($search_token)) {
        $this->db->like('token_number', $search_token);
    }
    if (!empty($search_status)) {
        $this->db->where('availability', $search_status);
    }

    // Clone query for count
    $count_db = clone $this->db;
    $config['total_rows'] = $count_db->count_all_results('token_code');

    // Pagination Config
    $config['base_url'] = base_url('survey/manage_token');
    $config['reuse_query_string'] = TRUE; // Crucial for filters to work with pagination
    $config['per_page'] = 20;
    $config['uri_segment'] = 3;

    // Styling
    $config['full_tag_open'] = '<ul class="pagination pagination-sm no-margin pull-right">';
    $config['full_tag_close'] = '</ul>';
    $config['num_tag_open'] = '<li>';
    $config['num_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="active"><a>';
    $config['cur_tag_close'] = '</a></li>';
    $config['next_tag_open'] = '<li>';
    $config['next_tag_close'] = '</li>';
    $config['prev_tag_open'] = '<li>';
    $config['prev_tag_close'] = '</li>';

    $this->pagination->initialize($config);

    // Fetch Data
    if (!empty($search_token)) {
        $this->db->like('token_number', $search_token);
    }
    if (!empty($search_status)) {
        $this->db->where('availability', $search_status);
    }

    $data['tokens'] = $this->db->limit($config['per_page'], $offset)
                               ->order_by('id', 'DESC')
                               ->get('token_code')
                               ->result_array();

    $data['links'] = $this->pagination->create_links();
    $data['search_token'] = $search_token;
    $data['search_status'] = $search_status;

    $this->load->view('layout/header');
    $this->load->view('admin/survey/manage_token', $data);
    $this->load->view('layout/footer');
}

public function save_token() {
    $id = (int)$this->input->post('id');
    if (($id > 0 && !$this->rbac->hasPrivilege('token', 'can_edit')) || ($id <= 0 && !$this->rbac->hasPrivilege('token', 'can_add'))) {
        access_denied();
    }

    $token_number = trim($this->input->post('token_number', TRUE));
    $validity_type = $this->input->post('validity_type', TRUE) == 'after_given_1_month' ? 'after_given_1_month' : 'fixed_date';
    $availability = $this->input->post('availability', TRUE);
    $allowed_statuses = array('available', 'given', 'used', 'expired');

    if ($token_number == '') {
        $this->session->set_flashdata('error', 'Gift Slip code is required.');
        redirect('survey/manage_token');
    }

    $duplicate = $this->db->where('token_number', $token_number)->get('token_code')->row_array();
    if (!empty($duplicate) && (int)$duplicate['id'] !== $id) {
        $this->session->set_flashdata('error', 'This Gift Slip code already exists.');
        redirect('survey/manage_token');
    }

    $date_issued = $this->input->post('date_issued', TRUE);
    if ($availability == 'given' && empty($date_issued)) {
        $date_issued = date('Y-m-d');
    }

    $data = array(
        'token_number'  => $token_number,
        'less_amount'   => (float)$this->input->post('less_amount'),
        'max_use'       => max(1, (int)$this->input->post('max_use')),
        'date_issued'   => !empty($date_issued) ? date('Y-m-d', strtotime($date_issued)) : null,
        'validity_type' => $validity_type,
        'validity'      => $this->getTokenValidity($validity_type, $this->input->post('validity', TRUE), $date_issued),
        'description'   => $this->input->post('description', TRUE),
        'availability'  => in_array($availability, $allowed_statuses) ? $availability : 'available'
    );

    if ($id > 0) {
        unset($data['token_number']);
        $this->db->where('id', $id)->update('token_code', $data);
        $this->session->set_flashdata('success', 'Gift Slip updated successfully.');
    } else {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('token_code', $data);
        $this->session->set_flashdata('success', 'Gift Slip created successfully.');
    }

    redirect('survey/manage_token');
}

public function delete_token($id) {
    if (!$this->rbac->hasPrivilege('token', 'can_delete')) {
        access_denied();
    }

    $id = (int)$id;
    $token = $this->db->where('id', $id)->get('token_code')->row_array();
    if (empty($token)) {
        $this->session->set_flashdata('error', 'Gift Slip not found.');
        redirect('survey/manage_token');
    }

    if ((int)$token['used_time'] > 0 || $this->hasUsedToken($id)) {
        $this->session->set_flashdata('error', 'This Gift Slip already has usage history, so it cannot be deleted.');
        redirect('survey/manage_token');
    }

    $this->db->where('id', $id)->delete('token_code');
    $this->session->set_flashdata('success', 'Gift Slip deleted successfully.');
    redirect('survey/manage_token');
}

public function import_excel() {
    if (!$this->rbac->hasPrivilege('token', 'can_add')) {
        access_denied();
    }

    if (!empty($_FILES['excel_file']['name'])) {
        $file = $_FILES['excel_file']['tmp_name'];
        $rows = $this->readTokenImportRows($file, $_FILES['excel_file']['name']);

        if ($rows !== false) {
            $import_data = array();
            $skipped = 0;

            foreach ($rows as $index => $column) {
                if ($index == 0) {
                    continue;
                }

                $token_num = isset($column[0]) ? trim((string)$column[0]) : '';
                if (!$this->isValidTokenNumber($token_num)) {
                    $skipped++;
                    continue;
                }

                $exists = $this->db->where('token_number', $token_num)->count_all_results('token_code');
                if ($exists > 0) {
                    $skipped++;
                    continue;
                }

                $amount = isset($column[1]) && is_numeric($column[1]) ? (float)$column[1] : 0;
                $max_use = isset($column[2]) && is_numeric($column[2]) ? (int)$column[2] : 1;
                $max_use = max(1, $max_use);
                $validity = isset($column[3]) ? $this->normalizeTokenImportDate($column[3]) : date('Y-m-d');
                $validity_type = isset($column[4]) && trim((string)$column[4]) == 'after_given_1_month' ? 'after_given_1_month' : 'fixed_date';

                $import_data[] = array(
                    'token_number' => $token_num,
                    'less_amount'  => $amount,
                    'max_use'      => $max_use,
                    'validity'     => $validity_type == 'fixed_date' ? $validity : null,
                    'validity_type'=> $validity_type,
                    'availability' => 'available',
                    'created_at'   => date('Y-m-d H:i:s')
                );
            }

            if (!empty($import_data)) {
                $this->db->insert_batch('token_code', $import_data);
                $message = count($import_data) . ' Gift Slip imported successfully.';
                if ($skipped > 0) {
                    $message .= ' ' . $skipped . ' invalid or duplicate row skipped.';
                }
                $this->session->set_flashdata('success', $message);
            } else {
                $this->session->set_flashdata('error', 'No valid Gift Slip found. Please upload CSV/XLSX with Gift Slip, Amount, Max Use, Validity Date, Validity Type.');
            }
        } else {
            $this->session->set_flashdata('error', 'Unsupported or unreadable file. Please upload .xlsx or .csv only.');
        }
    } else {
        $this->session->set_flashdata('error', 'Please select a file to upload.');
    }

    redirect('survey/manage_token');
}

    // ==========================================
    // 🔹 VIEW SINGLE SURVEY
    // ==========================================
    public function view_survey($id) {
        if (!$this->rbac->hasPrivilege('survey_point', 'can_view')) {
            access_denied();
        }

        $data['survey'] = $this->db->get_where('survey', ['id' => $id])->row_array();

        // Load available tokens in case user wants to apply one from the view page
        $data['tokens'] = $this->db
            ->where('availability', 'available')
            ->get('token_code')
            ->result_array();

        $this->load->view('layout/header');
        $this->load->view('admin/survey/view_survey', $data);
        $this->load->view('layout/footer');
    }

    public function update_survey() {
        if (!$this->rbac->hasPrivilege('survey_point', 'can_edit')) {
            access_denied();
        }

        $id = (int)$this->input->post('id');
        if ($id <= 0) {
            $this->session->set_flashdata('error', 'Test record not found.');
            redirect('Survey/survey_point');
        }

        $data = array(
            'name'       => $this->input->post('name', TRUE),
            'phone'      => $this->input->post('phone', TRUE),
            'gender'     => $this->input->post('gender', TRUE),
            'address'    => $this->input->post('address', TRUE),
            'profession' => $this->input->post('profession', TRUE),
        );

        $this->db->where('id', $id)->update('survey', $data);
        $this->session->set_flashdata('success', 'Test updated successfully.');
        redirect('Survey/survey_point');
    }

    public function delete_survey($id) {
        if (!$this->rbac->hasPrivilege('survey_point', 'can_delete')) {
            access_denied();
        }

        $id = (int)$id;
        $survey = $this->db->where('id', $id)->get('survey')->row_array();
        if (empty($survey)) {
            $this->session->set_flashdata('error', 'Test record not found.');
            redirect('Survey/survey_point');
        }

        $this->db->trans_start();
        $used_tokens = $this->db->where('survey_id', $id)->get('used_token')->result_array();
        foreach ($used_tokens as $used_token) {
            if (!empty($used_token['token_id'])) {
                $this->db->where('id', $used_token['token_id'])->update('token_code', array(
                    'availability' => 'available',
                    'date_issued'  => null,
                    'validity'      => null,
                ));
            }
        }
        $this->db->where('survey_id', $id)->delete('used_token');
        $this->db->where('id', $id)->delete('survey');
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Test could not be deleted.');
        } else {
            $this->session->set_flashdata('success', 'Test deleted successfully.');
        }

        redirect('Survey/survey_point');
    }

    // ==========================================
    // 🔹 APPLY TOKEN LOGIC (Core Logic)
    // ==========================================
public function apply_token() {
    if (!$this->rbac->hasPrivilege('survey_point', 'can_add') && !$this->rbac->hasPrivilege('survey_point', 'can_edit')) {
        access_denied();
    }

    $survey_id = $this->input->post('survey_id');
    $token_number = $this->input->post('token_number');

    if (empty($survey_id) || empty($token_number)) {
        $this->session->set_flashdata('error', 'Required data missing.');
        redirect('Survey/survey_point');
    }

    $survey = $this->db->get_where('survey', ['id' => $survey_id])->row_array();
    if (empty($survey)) {
        $this->session->set_flashdata('error', 'Test record not found.');
        redirect('Survey/survey_point');
    }

    if (!empty($survey['coupon_code']) && !$this->rbac->hasPrivilege('survey_point', 'can_edit')) {
        access_denied();
    }

    if (!empty($survey['coupon_code']) && $survey['coupon_code'] === $token_number) {
        $this->session->set_flashdata('success', 'Gift Slip is already assigned to this test.');
        redirect('Survey/survey_point');
    }

    $token = $this->db->get_where('token_code', ['token_number' => $token_number])->row_array();

    if (!$token || $token['availability'] !== 'available') {
        $current_status = $token ? $token['availability'] : 'not found';
        $this->session->set_flashdata('error', "Gift Slip code is $current_status.");
        redirect('Survey/survey_point');
        return;
    }

    $this->db->trans_start();

    if (!empty($survey['coupon_code'])) {
        $old_token = $this->db->get_where('token_code', ['token_number' => $survey['coupon_code']])->row_array();
        if (!empty($old_token) && $old_token['availability'] === 'given') {
            $this->db->where('id', $old_token['id'])->update('token_code', [
                'availability' => 'available',
                'date_issued'  => null,
                'validity'      => null
            ]);
        }
        $this->db->where('survey_id', $survey_id)->where('status', 'given')->delete('used_token');
    }

    $this->db->where('id', $survey_id)->update('survey', [
        'coupon_code' => $token_number,
        'status'      => 'applied'
    ]);

    $this->db->where('token_number', $token_number)->update('token_code', [
        'availability' => 'given',
        'date_issued'  => date('Y-m-d'),
        'validity'     => $this->getTokenValidity(isset($token['validity_type']) ? $token['validity_type'] : 'fixed_date', $token['validity'], date('Y-m-d'))
    ]);

    $log_data = [
        'survey_id'  => $survey_id,
        'token_id'   => $token['id'],
        'created_at' => date('Y-m-d H:i:s'),
        'created_by' => $this->session->userdata('admin_id') ? $this->session->userdata('admin_id') : 1, // Fallback to 1 for testing
        'status'     => 'given',
        'is_active'  => 1
    ];
    $this->db->insert('used_token', $log_data);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        // THIS WILL PRINT THE ACTUAL DATABASE ERROR
        $db_error = $this->db->error();
        $this->session->set_flashdata('error', 'DB Error: ' . $db_error['message']);
    } else {
        $this->session->set_flashdata('success', 'Gift Slip assigned successfully.');
    }

    redirect('Survey/survey_point');
}
}
