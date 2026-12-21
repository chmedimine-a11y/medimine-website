<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Investor extends Admin_Controller {

    private $current_staff_id;
    private $current_branch_id;
    private $current_user_id;
    private $selected_branch_id = 0;
    private $investment_metrics;
    private $investor_branch_ids;

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library(array('session', 'pagination', 'form_validation', 'upload'));
        $this->load->helper(array('url', 'form', 'file'));

        // Basic session/auth check
        $admin_session = $this->session->userdata('hospitaladmin');
        if (!$admin_session) {
            redirect('site/login');
        }

        // Extract session user ID & logged-in branch ID
        if (is_array($admin_session)) {
            $this->current_user_id   = isset($admin_session['id']) ? $admin_session['id'] : 0;
            $this->current_branch_id = isset($admin_session['hospital_branch_id']) ? $admin_session['hospital_branch_id'] : NULL;
            $this->current_staff_id  = isset($admin_session['staff_id']) ? $admin_session['staff_id'] : 0;
            
            // The login session ID is the staff record ID.
            if (!$this->current_staff_id) {
                $this->current_staff_id = $this->current_user_id;
            }
        } else {
            $this->current_user_id   = $admin_session;
            $this->current_branch_id = $this->session->userdata('hospital_branch_id');
            $this->current_staff_id  = 0;
        }
        
        // Verify investor role (role_id 27)
        $this->verify_investor_role();
        $this->set_selected_branch();
    }

    private function set_selected_branch() {
        $requested_branch_id = (int) $this->input->get('branch_id', TRUE);
        if ($requested_branch_id > 0 && in_array($requested_branch_id, $this->get_investor_branch_ids(), TRUE)) {
            $this->selected_branch_id = $requested_branch_id;
        }
    }

    private function get_investor_branch_ids() {
        if ($this->investor_branch_ids !== NULL) return $this->investor_branch_ids;
        $investment_branches = $this->db
            ->select('hospital_branch_id')
            ->where('staff_id', $this->current_staff_id)
            ->get('entry_investment')
            ->result_array();
        $profit_branches = $this->db
            ->select('hospital_branch_id')
            ->where('staff_id', $this->current_staff_id)
            ->get('investor_profit')
            ->result_array();

        $assigned=$this->db->select('hospital_branch_id')->where('staff_id',$this->current_staff_id)->get('investor_branches')->result_array();
        $home=$this->db->select('hospital_branch_id')->where('id',$this->current_staff_id)->get('staff')->result_array();
        return $this->investor_branch_ids = array_values(array_unique(array_map('intval', array_merge(
            array_column($investment_branches, 'hospital_branch_id'),
            array_column($profit_branches, 'hospital_branch_id'),
            array_column($assigned, 'hospital_branch_id'),array_column($home, 'hospital_branch_id')
        ))));
    }

    private function apply_branch_filter($column) {
        if ($this->selected_branch_id > 0) {
            $this->db->where($column, $this->selected_branch_id);
        }
    }
    
    private function verify_investor_role() {
        if (!$this->current_staff_id) { redirect('site/login'); exit; }
        if ($this->current_staff_id) {
            $role_check = $this->db
                ->select('staff_roles.*, staff.is_active')
                ->from('staff_roles')
                ->join('staff','staff.id=staff_roles.staff_id')
                ->where('staff_roles.staff_id', $this->current_staff_id)
                ->where('staff_roles.role_id', 27)
                ->get()
                ->row();
                
            if ($role_check && !(int)$role_check->is_active) {
                $this->session->unset_userdata('hospitaladmin');
                redirect('site/login');
                return;
            }
            if (!$role_check) {
                // Not an investor - redirect to appropriate dashboard
                redirect('admin/dashboard');
            }
        }
    }

    // ------------------------------------------------------------------------
    // MAIN DASHBOARD - SINGLE PAGE FOR ALL SECTIONS
    // ------------------------------------------------------------------------
    public function index() {
        $this->session->set_userdata('top_menu', 'Investment');
        $this->session->set_userdata('sub_menu', 'investor_dashboard');

        // Get all data needed for the dashboard
        $data['investor'] = $this->get_investor_profile();
        $data['investment_summary'] = $this->get_investment_summary();
        $data['total_investments'] = $this->get_total_investments();
        $data['pending_investments'] = $this->get_investments_by_status('Pending');
        $data['approved_investments'] = $this->get_investments_by_status('Approved');
        $data['total_profits'] = $this->get_total_profits();
        $data['pending_count'] = $this->get_pending_count();
        $data['approved_count'] = $this->get_approved_count();
        $data['denied_count'] = $this->get_denied_count();
        $branch_ids = $this->get_investor_branch_ids();
        $data['branches'] = !empty($branch_ids)
            ? $this->db->where_in('id', $branch_ids)->order_by('branch_name', 'ASC')->get('hospital_branch')->result_array()
            : array();
        $data['branch_filter_id'] = $this->selected_branch_id;
        $active_section = $this->input->get('section', TRUE);
        $data['active_section'] = in_array($active_section, array('dashboard', 'projects', 'investment', 'portfolio', 'transactions', 'documents', 'certificates', 'profile', 'settings'), TRUE)
            ? $active_section
            : 'dashboard';
        if ($data['active_section'] === 'certificates') $data = array_merge($data, $this->certificate_data());
        if ($data['active_section'] === 'investment') $data['investment_branches'] = $this->db->select('id, branch_name')->order_by('branch_name','ASC')->get('hospital_branch')->result_array();
        $data['statement_view'] = $this->input->get('statement', TRUE) === '1' && $data['active_section'] === 'transactions';
        $data['show_add_investment'] = $this->input->get('form', TRUE) === 'investment';
        
        // Pass the staff_id to view
        $data['current_staff_id'] = $this->current_staff_id;

        // Load the single dashboard view
        $this->load->view('admin/investor_profile/dashboard', $data);
    }

    private function certificate_data() {
        $this->load->library('Investor_certificates');
        $page = max(1, (int) $this->input->get('certificate_page'));
        $token = $this->session->userdata('investor_certificate_token');
        if (!$token) { $token = bin2hex(random_bytes(32)); $this->session->set_userdata('investor_certificate_token', $token); }
        return array(
            'certificate_token' => $token,
            'certificate_summary' => $this->investor_certificates->summary($this->current_staff_id),
            'certificate_versions' => $this->investor_certificates->history($this->current_staff_id, $page),
            'certificate_count' => $this->investor_certificates->count($this->current_staff_id),
            'certificate_page' => $page
        );
    }

    public function generate_certificate() {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Use the Generate Certificate button to create a certificate.', 405);
            return;
        }
        if (!$this->current_staff_id) { show_404(); return; }
        $token = $this->input->post('certificate_token');
        $expected = $this->session->userdata('investor_certificate_token');
        if (!is_string($token) || !is_string($expected) || !hash_equals($expected, $token)) { show_error('Please reload the certificate page and try again.', 403); return; }
        $this->load->library(array('Investor_certificates', 'Investment_acknowledgement_pdf'));
        try {
            $id = $this->investor_certificates->generate($this->current_staff_id, $this->get_investor_profile(), $this->investment_acknowledgement_pdf);
            $this->session->set_flashdata('success', 'Your certificate is ready. The saved version is available below.');
        } catch (Exception $exception) {
            log_message('error', 'Investor certificate generation failed: ' . $exception->getMessage());
            $this->session->set_flashdata('error', 'Unable to generate a certificate. Ensure you have an approved investment and try again.');
        }
        redirect('admin/investor?section=certificates');
    }

    public function acknowledgement($certificate_id = '') {
        if (!$this->current_staff_id || !is_scalar($certificate_id) || !ctype_digit((string) $certificate_id) || (int) $certificate_id < 1) {
            show_404(); return;
        }
        $this->load->library('Investor_certificates');
        $certificate = $this->investor_certificates->download($this->current_staff_id, $certificate_id);
        if (!$certificate) { show_404(); return; }
        $this->output->set_content_type('application/pdf')
            ->set_header('Content-Disposition: inline; filename="Medimine-' . $certificate['reference'] . '.pdf"')
            ->set_header('Cache-Control: private, no-store, max-age=0')
            ->set_header('X-Content-Type-Options: nosniff')
            ->set_output($certificate['pdf_content']);
    }

    public function account_document($id = '') {
        if (!$this->current_staff_id || !is_scalar($id) || !ctype_digit((string)$id) || (int)$id<1) { show_404(); return; }
        $this->load->library('Investor_accounts');
        $document=$this->investor_accounts->document($this->current_staff_id,$id);
        if (!$document) { show_404(); return; }
        $filename=preg_replace('/[^A-Za-z0-9._-]/','_',$document['original_name']);
        $this->output->set_content_type($document['mime_type'])->set_header('Content-Disposition: inline; filename="'.$filename.'"')
            ->set_header('Cache-Control: private, no-store, max-age=0')->set_header('X-Content-Type-Options: nosniff')
            ->set_header("Content-Security-Policy: default-src 'none'; sandbox")->set_output($document['file_content']);
    }

    public function export_transactions() {
        $this->db->select('"Investment" as type, investment_amount as amount, payment_method as reference, payment_date as transaction_date, status')
            ->where('staff_id', $this->current_staff_id);
        $this->apply_branch_filter('hospital_branch_id');
        $investments = $this->db->order_by('payment_date', 'DESC')->get('entry_investment')->result_array();

        $this->db->select('"Profit" as type, amount, payment_method as reference, created_at as transaction_date, status')
            ->where('staff_id', $this->current_staff_id);
        $this->apply_branch_filter('hospital_branch_id');
        $profits = $this->db->order_by('created_at', 'DESC')->get('investor_profit')->result_array();

        $transactions = array_merge($investments, $profits);
        usort($transactions, function ($first, $second) {
            return strtotime($second['transaction_date']) - strtotime($first['transaction_date']);
        });

        $filename = 'investor_statement_' . date('Ymd_His') . '.xls';
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo '<table border="1"><tr><th>SL No.</th><th>Type</th><th>Reference</th><th>Date</th><th>Amount (BDT)</th><th>Status</th></tr>';
        foreach ($transactions as $serial_number => $transaction) {
            echo '<tr><td>' . ($serial_number + 1) . '</td><td>' . html_escape($transaction['type']) . '</td><td>' . html_escape($transaction['reference']) . '</td><td>' . html_escape($transaction['transaction_date']) . '</td><td>' . html_escape($transaction['amount']) . '</td><td>' . html_escape($transaction['status']) . '</td></tr>';
        }
        echo '</table>';
        exit;
    }

    // ------------------------------------------------------------------------
    // PROFILE - Handles profile updates
    // ------------------------------------------------------------------------
    public function profile() {
        $this->session->set_userdata('top_menu', 'Investment');
        $this->session->set_userdata('sub_menu', 'investor_profile');

        if ($this->input->post()) {
            if ($this->input->post('form_action') === 'change_password') {
                $this->form_validation->set_rules('current_password', 'Current Password', 'required');
                $this->form_validation->set_rules('new_password', 'New Password', 'required|matches[confirm_password]');
                $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required');

                $staff = $this->db->get_where('staff', array('id' => $this->current_staff_id))->row_array();
                if ($this->form_validation->run() && $staff && $this->enc_lib->passHashDyc($this->input->post('current_password'), $staff['password'])) {
                    $this->db->where('id', $this->current_staff_id)->update('staff', array(
                        'password' => password_hash($this->input->post('new_password',FALSE),PASSWORD_ARGON2ID),
                        'updated_at' => date('Y-m-d H:i:s')
                    ));
                    $this->session->set_flashdata('success', 'Password changed successfully.');
                } else {
                    $this->session->set_flashdata('error', 'Current password is incorrect or the new passwords do not match.');
                }
                redirect('admin/investor?section=settings');
            }

            $this->form_validation->set_rules('name', 'Full Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('contact_no', 'Contact Number', 'required');
            $this->form_validation->set_rules('local_address', 'Address', 'required');

            if ($this->form_validation->run() === TRUE) {
                $update_data = array(
                    'name' => $this->input->post('name', TRUE),
                    'surname' => $this->input->post('surname', TRUE),
                    'father_name' => $this->input->post('father_name', TRUE),
                    'mother_name' => $this->input->post('mother_name', TRUE),
                    'email' => $this->input->post('email', TRUE),
                    'contact_no' => $this->input->post('contact_no', TRUE),
                    'emergency_contact_no' => $this->input->post('emergency_contact_no', TRUE),
                    'marital_status' => $this->input->post('marital_status', TRUE),
                    'local_address' => $this->input->post('local_address', TRUE),
                    'permanent_address' => $this->input->post('permanent_address', TRUE),
                    'note' => $this->input->post('note', TRUE),
                    'bank_account_no' => $this->input->post('bank_account_no', TRUE),
                    'bank_name' => $this->input->post('bank_name', TRUE),
                    'ifsc_code' => $this->input->post('ifsc_code', TRUE),
                    'bank_branch' => $this->input->post('bank_branch', TRUE),
                    'facebook' => $this->input->post('facebook', TRUE),
                    'twitter' => $this->input->post('twitter', TRUE),
                    'linkedin' => $this->input->post('linkedin', TRUE),
                    'instagram' => $this->input->post('instagram', TRUE),
                    'whatsapp_status' => $this->input->post('whatsapp_status', TRUE),
                    'updated_at' => date('Y-m-d H:i:s')
                );
                
                $this->db->where('id', $this->current_staff_id)->update('staff', $update_data);
                $this->session->set_flashdata('success', 'Profile updated successfully.');
                redirect('admin/investor');
            }
        }

        // Redirect back to dashboard with profile section active
        redirect('admin/investor');
    }

    // ------------------------------------------------------------------------
    // INVESTMENT MANAGEMENT
    // ------------------------------------------------------------------------
    public function add_investment() {
        $this->session->set_userdata('top_menu', 'Investment');
        $this->session->set_userdata('sub_menu', 'investor_investments');

        if ($this->input->post()) {
            $branch=$this->input->post('hospital_branch_id');
            if (!is_scalar($branch) || !ctype_digit((string)$branch) || (int)$branch < 1 || !$this->db->where('id',(int)$branch)->count_all_results('hospital_branch')) {
                $this->session->set_flashdata('error','Select a valid hospital branch.');
                redirect('admin/investor?section=investment');return;
            }
            $this->form_validation->set_rules('hospital_branch_id', 'Hospital Branch', 'required');
            $this->form_validation->set_rules('investment_amount', 'Amount', 'required|numeric|greater_than[0]');
            $this->form_validation->set_rules('payment_method', 'Payment Method', 'required');
            $this->form_validation->set_rules('payment_date', 'Payment Date', 'required');

            if ($this->form_validation->run() === TRUE) {
                $this->db->trans_start();

                // Check if investment_information exists
                $info = $this->db->get_where('investment_information', array('staff_id' => $this->current_staff_id))->row();
                if ($info) {
                    $info_id = $info->id;
                } else {
                    $info_data = array(
                        'staff_id' => $this->current_staff_id,
                        'investment_type' => $this->input->post('investment_type', TRUE) ?: 'General Investment',
                        'investment_period' => 'N/A',
                        'interested_amount' => $this->input->post('investment_amount', TRUE),
                        'currency' => 'BDT',
                        'status' => 'Active',
                        'created_by' => $this->current_user_id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    );
                    $this->db->insert('investment_information', $info_data);
                    $info_id = $this->db->insert_id();
                }

                // Insert investment entry
                $entry_data = array(
                    'investment_information_id' => $info_id,
                    'hospital_branch_id' => $this->input->post('hospital_branch_id', TRUE),
                    'staff_id' => $this->current_staff_id,
                    'investment_amount' => $this->input->post('investment_amount', TRUE),
                    'payment_method' => $this->input->post('payment_method', TRUE),
                    'payment_date' => $this->input->post('payment_date', TRUE),
                    'status' => 'Pending',
                    'created_by' => $this->current_user_id,
                    'action_by' => $this->current_user_id,
                    'action_at' => date('Y-m-d H:i:s'),
                    'note' => $this->input->post('note', TRUE) ? $this->input->post('note', TRUE) : ''
                );

                $this->db->insert('entry_investment', $entry_data);
                $entry_id = $this->db->insert_id();

                // Handle multiple investment documents.
                if (!empty($_FILES['document']['name'])) {
                    $config['upload_path'] = './uploads/investor_documents/';
                    $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';

                    if (!is_dir($config['upload_path'])) {
                        mkdir($config['upload_path'], 0777, TRUE);
                    }

                    $documents = $_FILES['document'];
                    $document_count = is_array($documents['name']) ? count($documents['name']) : 1;
                    for ($document_index = 0; $document_index < $document_count; $document_index++) {
                        $_FILES['document']['name'] = is_array($documents['name']) ? $documents['name'][$document_index] : $documents['name'];
                        $_FILES['document']['type'] = is_array($documents['type']) ? $documents['type'][$document_index] : $documents['type'];
                        $_FILES['document']['tmp_name'] = is_array($documents['tmp_name']) ? $documents['tmp_name'][$document_index] : $documents['tmp_name'];
                        $_FILES['document']['error'] = is_array($documents['error']) ? $documents['error'][$document_index] : $documents['error'];
                        $_FILES['document']['size'] = is_array($documents['size']) ? $documents['size'][$document_index] : $documents['size'];

                        $config['file_name'] = 'doc_' . $entry_id . '_' . time() . '_' . ($document_index + 1);
                        $this->upload->initialize($config);
                        if ($this->upload->do_upload('document')) {
                            $upload_data = $this->upload->data();
                            $this->db->insert('investment_document', array(
                                'entry_investment_id' => $entry_id,
                                'document' => $upload_data['file_name'],
                                'note' => 'Investment Deposit Voucher',
                                'uploaded_at' => date('Y-m-d H:i:s')
                            ));
                        }
                    }
                }

                // Log activity
                $this->db->insert('investment_activity_record', array(
                    'entry_investment_id' => $entry_id,
                    'created_by' => $this->current_user_id,
                    'processing_by' => $this->current_user_id,
                    'approved_on_hold_by' => 0,
                    'old_status' => 'None',
                    'new_status' => 'Pending',
                    'details' => 'Investment entry submitted by investor.'
                ));

                $this->db->trans_complete();

                if ($this->db->trans_status() === FALSE) {
                    $this->session->set_flashdata('error', 'Failed to submit investment. Please try again.');
                } else {
                    $this->session->set_flashdata('success', 'Investment submitted successfully. Awaiting approval.');
                }
                redirect('admin/investor?section=investment');
            }
        }

        // Get data for the dashboard
        $data['investor'] = $this->get_investor_profile();
        $data['investment_summary'] = $this->get_investment_summary();
        $data['total_investments'] = $this->get_total_investments();
        $data['pending_investments'] = $this->get_investments_by_status('Pending');
        $data['approved_investments'] = $this->get_investments_by_status('Approved');
        $data['total_profits'] = $this->get_total_profits();
        $data['pending_count'] = $this->get_pending_count();
        $data['approved_count'] = $this->get_approved_count();
        $data['denied_count'] = $this->get_denied_count();
        $ids=$this->get_investor_branch_ids();
        $data['branches'] = $ids ? $this->db->where_in('id',$ids)->get('hospital_branch')->result_array() : array();
        $data['investment_branches'] = $this->db->select('id, branch_name')->order_by('branch_name','ASC')->get('hospital_branch')->result_array();
        $data['active_section'] = 'investment';
        $data['show_add_investment'] = true;
        $data['current_staff_id'] = $this->current_staff_id;

        $this->load->view('admin/investor_profile/dashboard', $data);
    }

    // ------------------------------------------------------------------------
    // VIEW INVESTMENT DETAILS
    // ------------------------------------------------------------------------
    public function view_investment($entry_id) {
        $this->session->set_userdata('top_menu', 'Investment');
        $this->session->set_userdata('sub_menu', 'investor_investments');

        $data['investment'] = $this->db->select('entry_investment.*, hospital_branch.branch_name')
            ->from('entry_investment')
            ->join('hospital_branch', 'hospital_branch.id = entry_investment.hospital_branch_id', 'left')
            ->where('entry_investment.id', $entry_id)
            ->where('entry_investment.staff_id', $this->current_staff_id)
            ->get()->row_array();

        if (!$data['investment']) {
            show_404();
        }

        $data['documents'] = $this->db->get_where('investment_document', array('entry_investment_id' => $entry_id))->result_array();
        $data['activities'] = $this->db->get_where('investment_activity_record', array('entry_investment_id' => $entry_id))->result_array();

        // Get other data for the dashboard
        $data['investor'] = $this->get_investor_profile();
        $data['investment_summary'] = $this->get_investment_summary();
        $data['total_investments'] = $this->get_total_investments();
        $data['pending_investments'] = $this->get_investments_by_status('Pending');
        $data['approved_investments'] = $this->get_investments_by_status('Approved');
        $data['total_profits'] = $this->get_total_profits();
        $data['pending_count'] = $this->get_pending_count();
        $data['approved_count'] = $this->get_approved_count();
        $data['denied_count'] = $this->get_denied_count();
        $data['show_view_investment'] = true;
        $data['current_staff_id'] = $this->current_staff_id;

        $this->load->view('admin/investor_profile/dashboard', $data);
    }

    // ------------------------------------------------------------------------
    // VIEW PROFIT DETAILS
    // ------------------------------------------------------------------------
    public function view_profit($profit_id) {
        $this->session->set_userdata('top_menu', 'Investment');
        $this->session->set_userdata('sub_menu', 'investor_profits');

        $data['profit'] = $this->db
            ->select('investor_profit.*, hospital_branch.branch_name')
            ->from('investor_profit')
            ->join('hospital_branch', 'hospital_branch.id = investor_profit.hospital_branch_id', 'left')
            ->where('investor_profit.id', $profit_id)
            ->where('investor_profit.staff_id', $this->current_staff_id)
            ->get()->row_array();

        if (!$data['profit']) {
            show_404();
        }

        $data['documents'] = $this->db->get_where('investor_profit_documents', array('investor_profit_id' => $profit_id))->result_array();

        // Get other data for the dashboard
        $data['investor'] = $this->get_investor_profile();
        $data['investment_summary'] = $this->get_investment_summary();
        $data['total_investments'] = $this->get_total_investments();
        $data['pending_investments'] = $this->get_investments_by_status('Pending');
        $data['approved_investments'] = $this->get_investments_by_status('Approved');
        $data['total_profits'] = $this->get_total_profits();
        $data['pending_count'] = $this->get_pending_count();
        $data['approved_count'] = $this->get_approved_count();
        $data['denied_count'] = $this->get_denied_count();
        $data['show_view_profit'] = true;
        $data['current_staff_id'] = $this->current_staff_id;

        $this->load->view('admin/investor_profile/dashboard', $data);
    }

    // ------------------------------------------------------------------------
    // UPLOAD DOCUMENT
    // ------------------------------------------------------------------------
    public function upload_document() {
        $this->session->set_userdata('top_menu', 'Investment');
        $this->session->set_userdata('sub_menu', 'investor_documents');

        if ($this->input->post()) {
            $this->form_validation->set_rules('document_type', 'Document Type', 'required');
            $this->form_validation->set_rules('reference_id', 'Reference ID', 'required');
            $this->form_validation->set_rules('note', 'Note', 'trim');

            if ($this->form_validation->run() === TRUE) {
                $document_type = $this->input->post('document_type', TRUE);
                $reference_id = $this->input->post('reference_id', TRUE);

                // Verify reference belongs to this investor
                if ($document_type === 'investment') {
                    $check = $this->db
                        ->where('id', $reference_id)
                        ->where('staff_id', $this->current_staff_id)
                        ->get('entry_investment')
                        ->row();
                        
                    if (!$check) {
                        $this->session->set_flashdata('error', 'Invalid investment reference.');
                        redirect('admin/investor');
                    }
                } elseif ($document_type === 'profit') {
                    $check = $this->db
                        ->where('id', $reference_id)
                        ->where('staff_id', $this->current_staff_id)
                        ->get('investor_profit')
                        ->row();
                        
                    if (!$check) {
                        $this->session->set_flashdata('error', 'Invalid profit reference.');
                        redirect('admin/investor');
                    }
                }

                if (!empty($_FILES['document']['name'])) {
                    $config['upload_path'] = './uploads/investor_documents/';
                    $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
                    $config['file_name'] = 'doc_' . time() . '_' . uniqid();

                    if (!is_dir($config['upload_path'])) {
                        mkdir($config['upload_path'], 0777, TRUE);
                    }

                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('document')) {
                        $upload_data = $this->upload->data();
                        
                        if ($document_type === 'investment') {
                            $this->db->insert('investment_document', array(
                                'entry_investment_id' => $reference_id,
                                'document' => $upload_data['file_name'],
                                'note' => $this->input->post('note', TRUE),
                                'uploaded_at' => date('Y-m-d H:i:s')
                            ));
                        } elseif ($document_type === 'profit') {
                            $this->db->insert('investor_profit_documents', array(
                                'investor_profit_id' => $reference_id,
                                'documents' => $upload_data['file_name'],
                                'uplaoded_at' => date('Y-m-d H:i:s')
                            ));
                        }
                        
                        $this->session->set_flashdata('success', 'Document uploaded successfully.');
                    } else {
                        $this->session->set_flashdata('error', 'Failed to upload document: ' . $this->upload->display_errors());
                    }
                } else {
                    $this->session->set_flashdata('error', 'Please select a file to upload.');
                }
            } else {
                $this->session->set_flashdata('error', 'Please fill all required fields.');
            }
            redirect('admin/investor');
        }

        // Get data for the dashboard
        $data['investor'] = $this->get_investor_profile();
        $data['investment_summary'] = $this->get_investment_summary();
        $data['total_investments'] = $this->get_total_investments();
        $data['pending_investments'] = $this->get_investments_by_status('Pending');
        $data['approved_investments'] = $this->get_investments_by_status('Approved');
        $data['total_profits'] = $this->get_total_profits();
        $data['pending_count'] = $this->get_pending_count();
        $data['approved_count'] = $this->get_approved_count();
        $data['denied_count'] = $this->get_denied_count();
        $data['current_staff_id'] = $this->current_staff_id;
        
        // Get investments and profits for dropdown
        $data['investments'] = $this->db
            ->select('id, investment_amount, status')
            ->where('staff_id', $this->current_staff_id)
            ->where('status', 'Approved')
            ->get('entry_investment')
            ->result_array();
            
        $data['profits'] = $this->db
            ->select('id, amount, status')
            ->where('staff_id', $this->current_staff_id)
            ->where('status', 'Paid')
            ->get('investor_profit')
            ->result_array();

        $data['show_upload_document'] = true;

        $this->load->view('admin/investor_profile/dashboard', $data);
    }

    // ------------------------------------------------------------------------
    // SIDEBAR HELPER METHODS (for badges)
    // ------------------------------------------------------------------------
    private function metrics() {
        if ($this->investment_metrics === NULL) {
            $this->db->select("COUNT(*) AS total_count, COALESCE(SUM(CASE WHEN status = 'Approved' THEN investment_amount ELSE 0 END), 0) AS total_invested, COALESCE(SUM(CASE WHEN status = 'Pending' THEN investment_amount ELSE 0 END), 0) AS pending_amount, COALESCE(SUM(status = 'Approved'), 0) AS approved_count, COALESCE(SUM(status = 'Pending'), 0) AS pending_count, COALESCE(SUM(status = 'Denied'), 0) AS denied_count", false)
                ->where('staff_id', $this->current_staff_id);
            $this->apply_branch_filter('hospital_branch_id');
            $this->investment_metrics = $this->db->get('entry_investment')->row_array();
        }
        return $this->investment_metrics;
    }
    private function get_pending_count() { return (int) $this->metrics()['pending_count']; }
    private function get_approved_count() { return (int) $this->metrics()['approved_count']; }
    private function get_denied_count() { return (int) $this->metrics()['denied_count']; }

    // ------------------------------------------------------------------------
    // PRIVATE HELPER METHODS
    // ------------------------------------------------------------------------
    
    private function get_investor_profile() {
        return $this->db
            ->select('staff.*, hospital_branch.branch_name, roles.name as role_name, CONCAT_WS(" ", staff.name, staff.surname) as display_name')
            ->select("(SELECT id FROM investor_profile_documents WHERE staff_id=staff.id AND document_type='profile_photo' ORDER BY id DESC LIMIT 1) AS profile_image_id", FALSE)
            ->from('staff')
            ->join('hospital_branch', 'hospital_branch.id = staff.hospital_branch_id', 'left')
            ->join('staff_roles', 'staff_roles.staff_id = staff.id', 'left')
            ->join('roles', 'roles.id = staff_roles.role_id', 'left')
            ->where('staff.id', $this->current_staff_id)
            ->get()
            ->row_array();
    }

    private function get_investment_summary() {
        $metrics = $this->metrics();
        return (object) array('total_invested' => $metrics['total_invested'], 'pending_amount' => $metrics['pending_amount']);
    }
    private function get_total_investments() { return (int) $this->metrics()['total_count']; }
    private function get_investments_by_status($status) {
        $key = strtolower($status) . '_count';
        $metrics = $this->metrics();
        return isset($metrics[$key]) ? (int) $metrics[$key] : 0;
    }

    private function get_total_profits() {
        $this->db
            ->select_sum('amount')
            ->where('staff_id', $this->current_staff_id)
            ->where('status', 'Paid');
        $this->apply_branch_filter('hospital_branch_id');
        $profit_row = $this->db->get('investor_profit')->row();
        return $profit_row->amount ?? 0;
    }
}