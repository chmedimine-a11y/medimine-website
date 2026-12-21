<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Manage_investment extends Admin_Controller {

    private $current_branch_id;
    private $current_user_id;
    private $account_branch_options;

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
        } else {
            $this->current_user_id   = $admin_session;
            $this->current_branch_id = $this->session->userdata('hospital_branch_id');
        }
    }

    // ------------------------------------------------------------------------
    // DASHBOARD & OVERVIEW
    // ------------------------------------------------------------------------
    public function index() {
    $this->session->set_userdata('top_menu', 'Investment');
    $this->session->set_userdata('sub_menu', 'manage_investment');

    $branch_id = $this->investor_selected_branch();
    $query = $this->input->get('search',TRUE);
    $search_query = is_string($query) ? mb_substr(trim($query),0,150) : '';

    // Pass filter values back to the view for state retention
    entropy: 
    $data['selected_branch'] = $branch_id;
    $data['search_query']    = $search_query;

    // Fetch branches list for the dropdown
    $data['branches'] = $this->investor_branch_options();

    // Summary counts (filtered by branch & search if your helper methods support them)
    $data['total_investors']       = $this->get_total_investors_count($branch_id, $search_query);
    $data['pending_account']       = $this->get_staff_count_by_status('Pending', $branch_id, $search_query);
    $data['approved_account']      = $this->get_staff_count_by_status('Approved', $branch_id, $search_query);
    $data['denied_account']        = $this->get_staff_count_by_status('Denied', $branch_id, $search_query);

    $data['pending_investment']    = $this->get_investment_summary('Pending', $branch_id, $search_query);
    $data['successful_investment'] = $this->get_investment_summary('Approved', $branch_id, $search_query);
    $data['denied_investment']     = $this->get_investment_summary('Denied', $branch_id, $search_query);

    // 1. Recent Pending Investor Applications (Limit 5)
    $this->db->select('staff.id, staff.name, staff.contact_no, hospital_branch.branch_name')
        ->from('staff')
        ->join('staff_roles', 'staff_roles.staff_id = staff.id')
        ->join('hospital_branch', 'hospital_branch.id = staff.hospital_branch_id', 'left')
        ->where('staff_roles.role_id', 27)
        ->where('staff.status', 'Pending')
        ->where('staff.investor_deleted_at', NULL);

    if (!empty($branch_id)) {
        $this->investor_branch_where($branch_id);
    }

    if (!empty($search_query)) {
        $this->db->group_start();
        $this->db->like('staff.name', $search_query);
        $this->db->or_like('staff.contact_no', $search_query);
        $this->db->group_end();
    }

    $data['recent_pending_investors'] = $this->db->order_by('staff.id', 'DESC')
        ->limit(5)
        ->get()->result_array();

    // 2. Recent Investments (Limit 5)
    $this->db->select('entry_investment.*, staff.name as staff_name, hospital_branch.branch_name')
        ->from('entry_investment')
        ->join('staff', 'staff.id = entry_investment.staff_id', 'left')
        ->join('hospital_branch', 'hospital_branch.id = entry_investment.hospital_branch_id', 'left');

    if (!empty($branch_id)) {
        $this->db->where('entry_investment.hospital_branch_id', $branch_id);
    }

    if (!empty($search_query)) {
        $this->db->group_start();
        $this->db->like('staff.name', $search_query);
        $this->db->or_like('staff.contact_no', $search_query);
        $this->db->group_end();
    }

    $data['recent_investments'] = $this->db->order_by('entry_investment.id', 'DESC')
        ->limit(5)
        ->get()->result_array();

    // Check if it's an AJAX request to return only the dynamic portion or full layout
    if ($this->input->is_ajax_request()) {
        $this->load->view('admin/investor/dashboard', $data);
    } else {
        $this->load->view('layout/header');
        $this->load->view('admin/investor/dashboard', $data);
        $this->load->view('layout/footer');
    }
}

    // Certificate actions share the investor's saved PDF history.
    private function certificate_global_access() {
        $role = json_decode($this->customlib->getStaffRole());
        return in_array(strtolower(trim($role->name ?? '')), array('super admin', 'md', 'ceo', 'chairman'), TRUE);
    }

    private function certificate_allowed($generate = FALSE) {
        if ($this->certificate_global_access()) return TRUE;
        if (!$this->rbac->hasPrivilege('investment', 'can_view')) return FALSE;
        $view = $this->rbac->hasPrivilege('investor_accounts', 'can_view') || $this->rbac->hasPrivilege('investment_transactions', 'can_view');
        return $view && (!$generate || $this->rbac->hasPrivilege('add_investment', 'can_add'));
    }

    private function investor_branch_options() {
        if ($this->account_branch_options !== NULL) return $this->account_branch_options;
        $this->db->select('id, branch_name')->from('hospital_branch');
        if (!$this->certificate_global_access() && $this->current_branch_id) $this->db->where('id',(int)$this->current_branch_id);
        return $this->account_branch_options=$this->db->order_by('branch_name','ASC')->get()->result_array();
    }

    private function investor_selected_branch() {
        $requested=$this->input->get('branch_id');
        $id=is_scalar($requested)?max(0,(int)$requested):0;
        if (!$this->certificate_global_access() && $this->current_branch_id) {
            if ($id && $id!==(int)$this->current_branch_id) { show_error('This branch is not available to your account.',403); return -1; }
            return (int)$this->current_branch_id;
        }
        return $id;
    }

    private function investor_branch_where($branch_id,$alias='staff') {
        $id=(int)$branch_id;
        if ($id) $this->db->where('('.$alias.'.hospital_branch_id='.$id.' OR EXISTS (SELECT 1 FROM investor_branches AS membership WHERE membership.staff_id='.$alias.'.id AND membership.hospital_branch_id='.$id.'))',NULL,FALSE);
    }

    private function certificate_scope($alias = 'staff') {
        $this->db->where($alias . '.investor_deleted_at', NULL);
        $this->investor_branch_where($this->investor_selected_branch(),$alias);
    }

    private function certificate_investor($id) {
        if (!is_scalar($id) || !ctype_digit((string) $id) || (int) $id < 1) return array();
        $this->db->select('staff.id, staff.name, staff.surname, staff.email, staff.contact_no, staff.hospital_branch_id')
            ->from('staff')->where('staff.id', (int) $id)
            ->where('EXISTS (SELECT 1 FROM staff_roles WHERE staff_roles.staff_id = staff.id AND staff_roles.role_id = 27)', NULL, FALSE);
        $this->certificate_scope();
        return $this->db->get()->row_array();
    }

    private function certificate_search($search) {
        if ($search !== '') {
            $this->db->group_start()->like('staff.name', $search)->or_like('staff.surname', $search)
                ->or_like("CONCAT_WS(' ', staff.name, staff.surname)", $search)
                ->or_like('staff.contact_no', $search)->or_like('staff.email', $search)->group_end();
        }
    }

    private function certificate_history_query($search, $investor_id) {
        $this->db->from('investor_certificates AS certificate')->join('staff', 'staff.id = certificate.staff_id')
            ->where('EXISTS (SELECT 1 FROM staff_roles WHERE staff_roles.staff_id = staff.id AND staff_roles.role_id = 27)', NULL, FALSE);
        $this->certificate_scope();
        $this->certificate_search($search);
        if ($investor_id) $this->db->where('certificate.staff_id', (int) $investor_id);
    }

    private function certificate_investor_list_query($search, $certificate_status = 'all') {
        $this->db->from('staff')->where('EXISTS (SELECT 1 FROM staff_roles WHERE staff_roles.staff_id = staff.id AND staff_roles.role_id = 27)', NULL, FALSE);
        $exists = 'EXISTS (SELECT 1 FROM investor_certificates AS saved_certificate WHERE saved_certificate.staff_id = staff.id)';
        if ($certificate_status === 'generated') $this->db->where($exists, NULL, FALSE);
        if ($certificate_status === 'not_generated') $this->db->where('NOT ' . $exists, NULL, FALSE);
        $this->certificate_scope();
        $this->certificate_search($search);
    }

    public function certificates() { $this->certificate_page(FALSE); }

    public function generated_certificates() { $this->certificate_page(TRUE); }

    private function certificate_page($history_only) {
        if (!$this->certificate_allowed()) { show_error('You do not have permission to view investment certificates.', 403); return; }
        $this->session->set_userdata('top_menu', 'Investment');
        $this->session->set_userdata('sub_menu', $history_only ? 'admin/manage_investment/generated_certificates' : 'admin/manage_investment/certificates');
        $query = $this->input->get('search', TRUE);
        $search = is_string($query) ? mb_substr(trim($query), 0, 150) : '';
        $requested = $this->input->get('investor_id');
        $investor_id = is_scalar($requested) ? max(0, (int) $requested) : 0;
        $investor = $investor_id ? $this->certificate_investor($investor_id) : array();
        if ($investor_id && !$investor) { show_404(); return; }
        $requested_status = $this->input->get('certificate_status');
        $certificate_status = in_array($requested_status, array('generated', 'not_generated'), TRUE) ? $requested_status : 'all';
        $per_page = 35;
        $investor_page_input = $this->input->get('investor_page');
        $investor_page = is_scalar($investor_page_input) ? max(1, (int) $investor_page_input) : 1;
        $investors = array(); $investor_count = 0;
        if (!$history_only) {
            $this->certificate_investor_list_query($search, $certificate_status);
            $investor_count = $this->db->count_all_results();
            $investor_page = min($investor_page, max(1, (int) ceil($investor_count / $per_page)));
            $this->certificate_investor_list_query($search, $certificate_status);
            $investors = $this->db->select('staff.id, staff.name, staff.surname, staff.contact_no, staff.email')
                ->select('EXISTS (SELECT 1 FROM investor_certificates AS saved_certificate WHERE saved_certificate.staff_id = staff.id) AS certificate_generated', FALSE)
                ->order_by('staff.name', 'ASC')->order_by('staff.id', 'ASC')
                ->limit($per_page, ($investor_page - 1) * $per_page)->get()->result_array();
            // One aggregate query for the visible page, rather than one query per investor.
            $totals = array();
            if ($investors) {
                $amounts = $this->db->select('staff_id, COALESCE(SUM(investment_amount), 0) AS total_amount, COUNT(*) AS investment_count', FALSE)
                    ->where_in('staff_id', array_column($investors, 'id'))->where('status', 'Approved')
                    ->group_by('staff_id')->get('entry_investment')->result_array();
                foreach ($amounts as $amount) $totals[(int) $amount['staff_id']] = $amount;
            }
            foreach ($investors as &$person) {
                $amount = $totals[(int) $person['id']] ?? array('total_amount' => '0.00', 'investment_count' => 0);
                $person['total_amount'] = $amount['total_amount'];
                $person['investment_count'] = $amount['investment_count'];
            }
            unset($person);
        }
        $page_input = $this->input->get('page');
        $page = is_scalar($page_input) ? max(1, (int) $page_input) : 1;
        $versions = array(); $count = 0;
        if ($history_only) {
            $this->certificate_history_query($search, $investor_id);
            $count = $this->db->count_all_results();
            $page = min($page, max(1, (int) ceil($count / $per_page)));
            $this->certificate_history_query($search, $investor_id);
            $versions = $this->db->select('certificate.id, certificate.staff_id, certificate.reference, certificate.version, certificate.investor_name, certificate.total_amount, certificate.generated_at, staff.email, staff.contact_no')
                ->order_by('certificate.id', 'DESC')->limit($per_page, ($page - 1) * $per_page)->get()->result_array();
        }
        $token = $this->session->userdata('admin_investor_certificate_token');
        if (!$token) { $token = bin2hex(random_bytes(32)); $this->session->set_userdata('admin_investor_certificate_token', $token); }
        $data = array('certificate_status' => $certificate_status, 'history_only' => $history_only, 'search' => $search, 'investors' => $investors, 'selected_investor' => $investor,
            'investor_id' => $investor_id, 'certificate_versions' => $versions, 'certificate_count' => $count,
            'investor_count' => $investor_count, 'investor_page' => $investor_page, 'per_page' => $per_page,
            'page' => $page, 'certificate_token' => $token, 'can_generate' => $this->certificate_allowed(TRUE), 'branches'=>$this->investor_branch_options(), 'branch_id'=>$this->investor_selected_branch());
        if ($this->input->get('_ajax') === '1') {
            $data['results_only']=TRUE;
            $this->load->view('admin/investor/certificates',$data);
            return;
        }
        $this->load->view('layout/header');
        $this->load->view('admin/investor/certificates', $data);
        $this->load->view('layout/footer');
    }

    public function generate_certificate() {
        if (!$this->certificate_allowed(TRUE)) { show_error('You do not have permission to generate investment certificates.', 403); return; }
        if ($this->input->method(TRUE) !== 'POST') { show_error('Certificate generation requires POST.', 405); return; }
        $token = $this->input->post('certificate_token');
        $expected = $this->session->userdata('admin_investor_certificate_token');
        if (!is_string($token) || !is_string($expected) || !hash_equals($expected, $token)) { show_error('Please reload the certificate page and try again.', 403); return; }
        $investor = $this->certificate_investor($this->input->post('investor_id'));
        if (!$investor) { show_404(); return; }
        $this->load->library(array('Investor_certificates', 'Investment_acknowledgement_pdf'));
        try {
            $id = $this->investor_certificates->generate($investor['id'], $investor, $this->investment_acknowledgement_pdf);
            log_message('info', 'Investment certificate ' . (int) $id . ' generated by admin ' . (int) $this->current_user_id);

        } catch (Exception $e) {
            log_message('error', 'Admin investment certificate generation failed: ' . $e->getMessage());
            $this->session->set_flashdata('error', 'Unable to generate a certificate. The investor must have an approved investment. Please try again.');
        }
        if (isset($id)) { redirect('admin/manage_investment/certificate_pdf/' . (int) $id); return; }
        $return_query = array('investor_id' => (int) $investor['id']);
        $return_page = $this->input->post('investor_page');
        if (is_scalar($return_page) && (int) $return_page > 0) $return_query['investor_page'] = (int) $return_page;
        $return_search = $this->input->post('return_search');
        if (is_string($return_search) && trim($return_search) !== '') $return_query['search'] = mb_substr(trim($return_search), 0, 150);
        redirect('admin/manage_investment/certificates?' . http_build_query($return_query));
    }

    public function certificate_pdf($id = '') {
        if (!$this->certificate_allowed()) { show_error('You do not have permission to view investment certificates.', 403); return; }
        if (!is_scalar($id) || !ctype_digit((string) $id) || (int) $id < 1) { show_404(); return; }
        // Authorize through the current staff record before loading the PDF bytes.
        $this->db->select('certificate.id, certificate.staff_id')->from('investor_certificates AS certificate')
            ->join('staff', 'staff.id = certificate.staff_id')->where('certificate.id', (int) $id)
            ->where('EXISTS (SELECT 1 FROM staff_roles WHERE staff_roles.staff_id = staff.id AND staff_roles.role_id = 27)', NULL, FALSE);
        $this->certificate_scope();
        $record = $this->db->get()->row_array();
        if (!$record) { show_404(); return; }
        $this->load->library('Investor_certificates');
        $certificate = $this->investor_certificates->download($record['staff_id'], $record['id']);
        if (!$certificate) { show_404(); return; }
        $this->output->set_content_type('application/pdf')
            ->set_header('Content-Disposition: inline; filename="Medimine-' . $certificate['reference'] . '.pdf"')
            ->set_header('Cache-Control: private, no-store, max-age=0')
            ->set_header('X-Content-Type-Options: nosniff')->set_output($certificate['pdf_content']);
    }

    private function get_total_investors_count($branch_id = NULL, $search = '') {
        $this->db->select('staff.id')
            ->from('staff')
            ->join('staff_roles', 'staff_roles.staff_id = staff.id')
            ->where('staff_roles.role_id', 27)
            ->where('staff.investor_deleted_at', NULL);

        $this->investor_branch_where($branch_id === NULL ? $this->investor_selected_branch() : $branch_id);
        $this->certificate_search($search);
        return $this->db->count_all_results();
    }

    private function get_staff_count_by_status($status, $branch_id = NULL, $search = '') {
        $this->db->select('staff.id')
            ->from('staff')
            ->join('staff_roles', 'staff_roles.staff_id = staff.id')
            ->where('staff_roles.role_id', 27)
            ->where('staff.status', $status)
            ->where('staff.investor_deleted_at', NULL);

        $this->investor_branch_where($branch_id === NULL ? $this->investor_selected_branch() : $branch_id);
        $this->certificate_search($search);
        return $this->db->count_all_results();
    }

    private function get_investment_summary($status, $branch_id = NULL, $search = '') {
        $this->db->select('COUNT(entry_investment.id) AS total_count, COALESCE(SUM(entry_investment.investment_amount),0) AS total_amount',FALSE)
            ->from('entry_investment')->where('entry_investment.status',$status);
        $branch=$branch_id===NULL?$this->investor_selected_branch():$branch_id;
        if ($branch) $this->db->where('entry_investment.hospital_branch_id',(int)$branch);
        if ($search!=='') { $this->db->join('staff','staff.id=entry_investment.staff_id');$this->certificate_search($search); }
        $row=$this->db->get()->row();
        return $row?: (object)array('total_count'=>0,'total_amount'=>0);
    }

    // ------------------------------------------------------------------------
    // STAFF / ACCOUNT MANAGEMENT (Pending, Approved, Denied)
    // ------------------------------------------------------------------------
    private function investor_account_allowed($action = 'can_view') {
        if ($this->certificate_global_access()) return TRUE;
        return $this->rbac->hasPrivilege('investment', 'can_view')
            && $this->rbac->hasPrivilege('investor_accounts', 'can_view')
            && ($action === 'can_view' || $this->rbac->hasPrivilege('investor_accounts', $action));
    }

    private function investor_account_token() {
        $token = $this->session->userdata('investor_account_token');
        if (!$token) { $token = bin2hex(random_bytes(32)); $this->session->set_userdata('investor_account_token', $token); }
        return $token;
    }

    private function valid_investor_account_request() {
        $token = $this->input->post('account_token');
        $expected = $this->session->userdata('investor_account_token');
        return $this->input->method(TRUE) === 'POST' && is_string($token) && is_string($expected) && hash_equals($expected, $token);
    }

    private function investor_account_record($id) {
        if (!is_scalar($id) || !ctype_digit((string)$id) || (int)$id < 1) return array();
        $this->db->select('staff.id, staff.name, staff.surname, staff.email, staff.contact_no, staff.gender, staff.marital_status, staff.dob, staff.father_name, staff.mother_name, staff.local_address, staff.permanent_address, staff.account_title, staff.bank_name, staff.bank_account_no, staff.bank_branch, staff.ifsc_code, staff.note, staff.is_active, staff.status, staff.hospital_branch_id, staff.created_at, hospital_branch.branch_name')
            ->from('staff')->join('hospital_branch', 'hospital_branch.id = staff.hospital_branch_id', 'left')
            ->where('staff.id', (int)$id)->where('EXISTS (SELECT 1 FROM staff_roles WHERE staff_roles.staff_id=staff.id AND staff_roles.role_id=27)',NULL,FALSE);
        $this->certificate_scope();
        return $this->db->get()->row_array();
    }

    private function investor_account_page($view, $data, $submenu) {
        $this->session->set_userdata('top_menu', 'Investment');
        $this->session->set_userdata('sub_menu', 'admin/manage_investment/' . $submenu);
        $this->load->view('layout/header');
        $this->load->view('admin/investor/' . $view, $data);
        $this->load->view('layout/footer');
    }

    public function add_investor() {
        if (!$this->investor_account_allowed('can_add')) { show_error('You do not have permission to add investors.',403); return; }
        $this->load->library('Investor_accounts');
        $branches = $this->investor_branch_options();
        $data = array('branches'=>$branches, 'document_types'=>$this->investor_accounts->document_types(),
            'account_token'=>$this->investor_account_token(), 'values'=>array(), 'error'=>'');
        if ($this->input->method(TRUE) === 'POST') {
            if (!$this->valid_investor_account_request()) { show_error('Please reload the form and try again. Uploaded files may exceed the server limit.',403); return; }
            $input = (array)$this->input->post(NULL,FALSE);
            $data['values'] = array_diff_key($input,array('password'=>1,'confirm_password'=>1,'account_token'=>1));
            $validated = $this->investor_accounts->validate($input);
            if (isset($validated['error'])) $data['error']=$validated['error'];
            elseif (array_diff($validated['data']['branch_ids'], array_map('intval',array_column($branches,'id')))) $data['error']='Select an available branch.';
            else {
                try {
                    $files=$this->investor_accounts->prepare_files($_FILES);
                    $id=$this->investor_accounts->create($validated['data'],$files,$this->current_user_id);
                    $this->session->set_flashdata('success','Investor created and active. They can sign in with the email and password you entered.');
                } catch (RuntimeException $exception) {
                    $data['error']=$exception->getMessage();
                }
                if (isset($id)) { redirect('admin/manage_investment/investor_profile/' . (int)$id); return; }
            }
        }
        $this->investor_account_page('add_investor',$data,'add_investor');
    }

    private function investor_directory_query($search,$active) {
        $this->certificate_investor_list_query($search);
        if ($active !== 'all') $this->db->where('staff.is_active',(int)$active);
    }

    public function investor_list() {
        if (!$this->investor_account_allowed()) { show_error('You do not have permission to view investors.',403); return; }
        $per_page=25;
        $query=$this->input->get('search',TRUE);
        $search=is_string($query)?mb_substr(trim($query),0,150):'';
        $requested=$this->input->get('active');
        $active=in_array($requested,array('0','1'),TRUE)?$requested:'all';
        $requested_page=$this->input->get('page');
        $page=is_scalar($requested_page)?max(1,(int)$requested_page):1;
        $this->investor_directory_query($search,$active);
        $total=$this->db->count_all_results();
        $page=min($page,max(1,(int)ceil($total/$per_page)));
        $this->investor_directory_query($search,$active);
        $investors=$this->db->select('staff.id, staff.name, staff.surname, staff.email, staff.contact_no, staff.is_active, staff.status, staff.created_at, hospital_branch.branch_name')
            ->select("(SELECT id FROM investor_profile_documents WHERE staff_id=staff.id AND document_type='profile_photo' ORDER BY id DESC LIMIT 1) AS photo_id",FALSE)
            ->join('hospital_branch','hospital_branch.id=staff.hospital_branch_id','left')->order_by('staff.id','DESC')->limit($per_page,($page-1)*$per_page)->get()->result_array();
        $this->load->library('Investor_accounts');
        $memberships=$this->investor_accounts->branch_names(array_column($investors,'id'));
        foreach ($investors as &$person) $person['branch_name']=implode(', ',array_unique(array_filter(array_merge(array($person['branch_name']),$memberships[$person['id']]??array()))));
        unset($person);
        $data=array('investors'=>$investors,'total'=>$total,'page'=>$page,'per_page'=>$per_page,'search'=>$search,'active'=>$active,'branches'=>$this->investor_branch_options(),'branch_id'=>$this->investor_selected_branch(),
            'can_add'=>$this->investor_account_allowed('can_add'),'can_edit'=>$this->investor_account_allowed('can_edit'),
            'can_delete'=>$this->investor_account_allowed('can_delete'),
            'account_token'=>$this->investor_account_token());
        if ($this->input->is_ajax_request()) {
            $this->output->set_header('Cache-Control: private, no-store, max-age=0');
            $this->load->view('admin/investor/_directory_results',$data);
            return;
        }
        $this->investor_account_page('investor_directory',$data,'investor_list');
    }

    public function investor_profile($id = '') {
        if (!$this->investor_account_allowed()) { show_error('You do not have permission to view investors.',403); return; }
        $investor=$this->investor_account_record($id);
        if (!$investor) { show_404(); return; }
        $this->load->library(array('Investor_accounts','Investor_certificates'));
        $data=array('investor'=>$investor,'documents'=>$this->investor_accounts->documents($id),
            'document_types'=>$this->investor_accounts->document_types(), 'details'=>$this->investor_accounts->details($id),
            'assigned_branches'=>$this->investor_accounts->branches($id), 'summary'=>$this->investor_certificates->summary($id),
            'can_edit'=>$this->investor_account_allowed('can_edit'),'account_token'=>$this->investor_account_token());
        $this->investor_account_page('account_profile',$data,'investor_list');
    }

    public function edit_investor($id = '') {
        if (!$this->investor_account_allowed('can_edit')) { show_error('You do not have permission to edit investors.',403); return; }
        $investor=$this->investor_account_record($id);
        if (!$investor) { show_404(); return; }
        $this->load->library('Investor_accounts');
        $assigned=$this->investor_accounts->branches($id);
        $branches=$this->investor_branch_options();
        $values=array_merge($investor,$this->investor_accounts->details($id)?:array());
        $values['routing_number']=$investor['ifsc_code'];
        $values['branch_ids']=array_column($assigned,'id');
        $values['nominee_status']=(string)($values['nominee_status']??'0');
        $data=array('editing'=>TRUE,'investor_id'=>(int)$id,'values'=>$values,'error'=>'','branches'=>$branches,
            'document_types'=>$this->investor_accounts->document_types(),'account_token'=>$this->investor_account_token());
        if ($this->input->method(TRUE)==='POST') {
            if (!$this->valid_investor_account_request()) { show_error('Please reload the form and try again.',403); return; }
            $input=(array)$this->input->post(NULL,FALSE);
            $data['values']=array_diff_key($input,array('password'=>1,'confirm_password'=>1,'account_token'=>1));
            $validated=$this->investor_accounts->validate($input,TRUE);
            if (isset($validated['error'])) $data['error']=$validated['error'];
            elseif (array_diff($validated['data']['branch_ids'],array_map('intval',array_column($branches,'id')))) $data['error']='Select an available branch.';
            else {
                // Branch-limited admins retain memberships outside their own branch.
                $outside=array_diff(array_map('intval',array_column($assigned,'id')),array_map('intval',array_column($branches,'id')));
                $validated['data']['branch_ids']=array_values(array_unique(array_merge($validated['data']['branch_ids'],$outside)));
                if (in_array((int)$investor['hospital_branch_id'],$validated['data']['branch_ids'],TRUE)) $validated['data']['hospital_branch_id']=(int)$investor['hospital_branch_id'];
                try {
                    $files=$this->investor_accounts->prepare_files($_FILES);
                    $this->investor_accounts->update($id,$validated['data'],$files,$this->current_user_id);
                } catch (RuntimeException $exception) { $data['error']=$exception->getMessage(); }
                if ($data['error']==='') { $this->session->set_flashdata('success','Investor information updated.'); redirect('admin/manage_investment/investor_profile/'.(int)$id); return; }
            }
        }
        $this->investor_account_page('add_investor',$data,'investor_list');
    }

    public function investor_activation($id = '') {
        if (!$this->investor_account_allowed('can_edit')) { show_error('You do not have permission to change investor activation.',403); return; }
        if (!$this->valid_investor_account_request()) { show_error('Please submit the account status form with a valid token.',403); return; }
        $investor=$this->investor_account_record($id);
        if (!$investor) { show_404(); return; }
        $active=$this->input->post('is_active');
        if (!in_array($active,array('0','1'),TRUE) || (int)$id === (int)$this->current_user_id) { show_error('Invalid activation request.',400); return; }
        $changes=array('is_active'=>(int)$active,'updated_at'=>(new DateTimeImmutable('now',new DateTimeZone('Asia/Dhaka')))->format('Y-m-d H:i:s'));
        if ($active === '1') $changes['status']='Approved';
        if (!$this->db->where('id',(int)$id)->update('staff',$changes)) $this->session->set_flashdata('error','Could not update investor activation.');
        else $this->session->set_flashdata('success',$active === '1'?'Investor activated. They can now sign in.':'Investor deactivated. Sign-in and investor portal access are disabled.');
        redirect('admin/manage_investment/investor_profile/' . (int)$id);
    }

    public function investor_delete($id = '') {
        if (!$this->investor_account_allowed('can_delete')) { show_error('You do not have permission to delete investor profiles.',403); return; }
        if (!$this->valid_investor_account_request()) { show_error('Please submit the delete form with a valid token.',403); return; }
        $investor=$this->investor_account_record($id);
        if (!$investor) { show_404(); return; }
        if ((int)$id === (int)$this->current_user_id) { show_error('You cannot delete your own account.',400); return; }
        $this->load->library('Investor_accounts');
        if (!$this->investor_accounts->delete_profile($id,$this->current_user_id)) $this->session->set_flashdata('error','Could not delete the investor profile.');
        else {
            log_message('info','Investor profile '.(int)$id.' deleted by admin '.(int)$this->current_user_id);
            $this->session->set_flashdata('success','Investor profile deleted and sign-in disabled. Investment and certificate records are retained.');
        }
        redirect('admin/manage_investment/investor_list');
    }

    public function investor_document($id = '') {
        if (!$this->investor_account_allowed()) { show_error('You do not have permission to view investor documents.',403); return; }
        if (!is_scalar($id) || !ctype_digit((string)$id) || (int)$id<1) { show_404(); return; }
        $record=$this->db->select('staff_id')->where('id',(int)$id)->get('investor_profile_documents')->row_array();
        if (!$record || !$this->investor_account_record($record['staff_id'])) { show_404(); return; }
        $this->load->library('Investor_accounts');
        $document=$this->investor_accounts->document($record['staff_id'],$id);
        if (!$document) { show_404(); return; }
        $filename=preg_replace('/[^A-Za-z0-9._-]/','_',$document['original_name']);
        $this->output->set_content_type($document['mime_type'])->set_header('Content-Disposition: inline; filename="'.$filename.'"; filename*=UTF-8\'\''.rawurlencode($document['original_name']))
            ->set_header('Cache-Control: private, no-store, max-age=0')->set_header('X-Content-Type-Options: nosniff')
            ->set_header("Content-Security-Policy: default-src 'none'; sandbox")->set_output($document['file_content']);
    }

    public function staff_list($status = 'Pending') {
        $this->session->set_userdata('top_menu', 'Investment');
        $this->session->set_userdata('sub_menu', 'manage_investment');

        $valid_statuses = array('Pending', 'Approved', 'Denied');
        $status = in_array(ucfirst($status), $valid_statuses) ? ucfirst($status) : 'Pending';

        $search = $this->input->get('search', TRUE);
        // Default to logged-in admin's branch_id if no specific query filter is applied
        $branch = $this->investor_selected_branch();

        $this->db_staff_query($status, $search, $branch);
        $total_rows = $this->db->count_all_results();

        $config = $this->init_pagination(site_url("admin/manage_investment/staff_list/{$status}"), $total_rows);
        $page = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;

        $this->db_staff_query($status, $search, $branch);
        $this->db->limit($config['per_page'], $page);
        $data['staff_members'] = $this->db->get()->result_array();

        $data['status']          = $status;
        $data['branches']        = $this->investor_branch_options();
        $data['pagination']      = $this->pagination->create_links();
        $data['search']          = $search;
        $data['selected_branch'] = $branch;

        $this->load->view('layout/header');
        $this->load->view('admin/investor/staff_list', $data);
        $this->load->view('layout/footer');
    }

    private function db_staff_query($status, $search = null, $branch = null) {
        $this->db->select('staff.*, hospital_branch.branch_name, preference.interested_amount AS application_amount, preference.amount_unit, preference.investment_type AS application_type, preference.investment_period AS application_period, preference.deposit_frequency, preference.risk_percent, preference.scheme_name')
            ->from('staff')
            ->join('staff_roles', 'staff_roles.staff_id = staff.id')
            ->join('hospital_branch', 'hospital_branch.id = staff.hospital_branch_id', 'left')
            ->join('(SELECT staff_id, MAX(id) AS preference_id FROM investment_information GROUP BY staff_id) latest_preference', 'latest_preference.staff_id = staff.id', 'left', FALSE)
            ->join('investment_information preference', 'preference.id = latest_preference.preference_id', 'left')
            ->where('staff_roles.role_id', 27)
            ->where('staff.status', $status)
            ->where('staff.investor_deleted_at', NULL);

        if (!empty($search)) {
            $this->db->group_start()
                ->like('staff.name', $search)
                ->or_like('staff.email', $search)
                ->or_like('staff.contact_no', $search)
                ->group_end();
        }
        if (!empty($branch)) {
            $this->investor_branch_where($branch);
        }
        $this->db->order_by('staff.id', 'DESC');
    }

    public function change_staff_status($staff_id, $status) {
        if (!$this->investor_account_allowed('can_edit')) { show_error('You do not have permission to change investor status.',403); return; }
        if (!$this->investor_account_record($staff_id)) { show_404(); return; }
        $valid_statuses = array('Approved', 'Denied', 'Pending');
        if (!in_array($status, $valid_statuses)) {
            $this->session->set_flashdata('error', 'Invalid Status Specified.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $update_data = array('status' => $status);
        if ($status === 'Approved') {
            $update_data['is_active'] = 1;
        } elseif ($status === 'Denied') {
            $update_data['is_active'] = 0;
        }

        $this->db->where('id', $staff_id)->update('staff', $update_data);
        $this->session->set_flashdata('success', "Investor account has been set to {$status}.");
        redirect($_SERVER['HTTP_REFERER']);
    }

    // ------------------------------------------------------------------------
    // INVESTMENT MANAGEMENT (Pending, Approved, Denied)
    // ------------------------------------------------------------------------
    public function investments($status = 'Pending') {
        $this->session->set_userdata('top_menu', 'Investment');
        $this->session->set_userdata('sub_menu', 'manage_investment');

        $valid_statuses = array('Pending', 'Approved', 'Denied');
        $status = in_array(ucfirst($status), $valid_statuses) ? ucfirst($status) : 'Pending';

        $search = $this->input->get('search', TRUE);
        $branch = $this->investor_selected_branch();

        $this->db_investment_query($status, $search, $branch);
        $total_rows = $this->db->count_all_results();

        $config = $this->init_pagination(site_url("admin/manage_investment/investments/{$status}"), $total_rows);
        $page = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;

        $this->db_investment_query($status, $search, $branch);
        $this->db->limit($config['per_page'], $page);
        $data['investments'] = $this->db->get()->result_array();

        $data['status']          = $status;
        $data['branches']        = $this->investor_branch_options();
        $data['pagination']      = $this->pagination->create_links();
        $data['search']          = $search;
        $data['selected_branch'] = $branch;

        $this->load->view('layout/header');
        $this->load->view('admin/investor/investment_list', $data);
        $this->load->view('layout/footer');
    }

    private function db_investment_query($status, $search = null, $branch = null) {
        $this->db->select('
            entry_investment.*, 
            investor_staff.name as staff_name, 
            investor_staff.email as staff_email, 
            investor_staff.contact_no, 
            creator_staff.name as created_by_name, 
            hospital_branch.branch_name
        ')
        ->from('entry_investment')
        ->join('staff as investor_staff', 'investor_staff.id = entry_investment.staff_id', 'left')
        ->join('staff as creator_staff', 'creator_staff.id = entry_investment.created_by', 'left')
        ->join('hospital_branch', 'hospital_branch.id = entry_investment.hospital_branch_id', 'left')
        ->where('entry_investment.status', $status);

        if (!empty($search)) {
            $this->db->group_start()
                ->like('investor_staff.name', $search)
                ->or_like('investor_staff.email', $search)
                ->or_like('entry_investment.id', $search)
                ->group_end();
        }
        if (!empty($branch)) {
            $this->db->where('entry_investment.hospital_branch_id', $branch);
        }
        $this->db->order_by('entry_investment.id', 'DESC');
    }

    public function add_investment() {
        $this->session->set_userdata('top_menu', 'Investment');
        $this->session->set_userdata('sub_menu', 'manage_investment');

        $this->form_validation->set_rules('staff_id', 'Investor', 'required');
        $this->form_validation->set_rules('hospital_branch_id', 'Hospital Branch', 'required');
        $this->form_validation->set_rules('investment_amount', 'Amount', 'required|numeric');
        $this->form_validation->set_rules('payment_method', 'Payment Method', 'required');
        $this->form_validation->set_rules('payment_date', 'Payment Date', 'required');

        if ($this->form_validation->run() === FALSE) {
            // 1. Fetch Approved Investors Dropdown (filtered by active branch)
            $this->db->select('staff.id, staff.name, staff.email, hospital_branch.branch_name')
                ->from('staff')
                ->join('staff_roles', 'staff_roles.staff_id = staff.id')
                ->join('hospital_branch', 'hospital_branch.id = staff.hospital_branch_id', 'left')
                ->where('staff_roles.role_id', 27)
                ->where('staff.status', 'Approved');

            if (!empty($this->current_branch_id)) {
                $this->investor_branch_where($this->current_branch_id);
            }

            $data['investors'] = $this->db->get()->result_array();

            // 2. Fetch Hospital Branches & pass default active branch
            $data['branches']        = $this->investor_branch_options();
            $data['selected_branch'] = $this->current_branch_id;

            // 3. Fetch Recent Investments for the side table
            $this->db->select('entry_investment.*, staff.name as staff_name, hospital_branch.branch_name')
                ->from('entry_investment')
                ->join('staff', 'staff.id = entry_investment.staff_id', 'left')
                ->join('hospital_branch', 'hospital_branch.id = entry_investment.hospital_branch_id', 'left');

            if (!empty($this->current_branch_id)) {
                $this->db->where('entry_investment.hospital_branch_id', $this->current_branch_id);
            }

            $data['recent_investments'] = $this->db->order_by('entry_investment.id', 'DESC')
                ->limit(10)
                ->get()->result_array();

            $this->load->view('layout/header');
            $this->load->view('admin/investor/add_investment', $data);
            $this->load->view('layout/footer');
        } else {
            $staff_id = $this->input->post('staff_id', TRUE);
            $branch_id = $this->input->post('hospital_branch_id', TRUE);

            $info = $this->db->get_where('investment_information', array('staff_id' => $staff_id))->row();
            if ($info) {
                $info_id = $info->id;
            } else {
                $info_data = array(
                    'staff_id'          => $staff_id,
                    'investment_type'   => 'General Investment',
                    'investment_period' => 'N/A',
                    'interested_amount' => $this->input->post('investment_amount', TRUE),
                    'currency'          => 'BDT',
                    'status'            => 'Active',
                    'created_by'        => $this->current_user_id,
                    'created_at'        => date('Y-m-d H:i:s'),
                    'updated_at'        => date('Y-m-d H:i:s')
                );
                $this->db->insert('investment_information', $info_data);
                $info_id = $this->db->insert_id();
            }

            $this->db->trans_start();

            $entry_data = array(
                'investment_information_id' => $info_id,
                'hospital_branch_id'        => $branch_id,
                'staff_id'                  => $staff_id,
                'investment_amount'         => $this->input->post('investment_amount', TRUE),
                'payment_method'            => $this->input->post('payment_method', TRUE),
                'payment_date'              => $this->input->post('payment_date', TRUE),
                'status'                    => 'Pending',
                'created_by'                => $this->current_user_id,
                'action_by'                 => $this->current_user_id,
                'action_at'                 => date('Y-m-d H:i:s'),
                'note'                      => $this->input->post('note', TRUE) ? $this->input->post('note', TRUE) : ''
            );

            $this->db->insert('entry_investment', $entry_data);
            $entry_id = $this->db->insert_id();

            if (!empty($_FILES['document']['name'])) {
                $config['upload_path']   = './uploads/investor_documents/';
                $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
                $config['file_name']     = 'doc_' . $entry_id . '_' . time();

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, TRUE);
                }

                $this->upload->initialize($config);
                if ($this->upload->do_upload('document')) {
                    $upload_data = $this->upload->data();
                    $this->db->insert('investment_document', array(
                        'entry_investment_id' => $entry_id,
                        'document'            => $upload_data['file_name'],
                        'note'                => 'Initial Investment Deposit Voucher',
                        'uploaded_at'         => date('Y-m-d H:i:s')
                    ));
                }
            }

            $this->db->insert('investment_activity_record', array(
                'entry_investment_id'  => $entry_id,
                'created_by'           => $this->current_user_id,
                'processing_by'        => $this->current_user_id,
                'approved_on_hold_by'  => 0,
                'old_status'           => 'None',
                'new_status'           => 'Pending',
                'details'              => 'Investment entry submitted by Admin.'
            ));

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Failed to insert investment record.');
            } else {
                $this->session->set_flashdata('success', 'Investment entry created successfully with Pending status.');
            }
            redirect('admin/manage_investment/investments/pending');
        }
    }

    public function change_investment_status($entry_id, $status) {
        $valid_statuses = array('Approved', 'Denied', 'Pending');
        if (!in_array($status, $valid_statuses)) {
            $this->session->set_flashdata('error', 'Invalid Investment Status.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $entry = $this->db->get_where('entry_investment', array('id' => $entry_id))->row();

        if ($entry) {
            $old_status = $entry->status;

            $this->db->where('id', $entry_id)->update('entry_investment', array(
                'status'    => $status,
                'action_by' => $this->current_user_id,
                'action_at' => date('Y-m-d H:i:s')
            ));

            $this->db->insert('investment_activity_record', array(
                'entry_investment_id'  => $entry_id,
                'created_by'           => $entry->created_by,
                'processing_by'        => $this->current_user_id,
                'approved_on_hold_by'  => ($status === 'Approved') ? $this->current_user_id : 0,
                'old_status'           => $old_status,
                'new_status'           => $status,
                'details'              => "Status changed from {$old_status} to {$status}."
            ));

            $this->session->set_flashdata('success', "Investment updated to {$status}.");
        }

        redirect($_SERVER['HTTP_REFERER']);
    }

    // ------------------------------------------------------------------------
    // COMPANY EXPENSE MANAGEMENT
    // ------------------------------------------------------------------------
    public function company_expense() {
        $this->session->set_userdata('top_menu', 'Expense');
        $this->session->set_userdata('sub_menu', 'admin/manage_investment/company_expense');

        $data['branches'] = $this->db->order_by('branch_name', 'ASC')->get('hospital_branch')->result_array();
        $data['categories'] = $this->company_expense_categories();
        $data['recent_expenses'] = $this->get_company_expenses(NULL, $this->current_branch_id, 8);
        $data['total_amount'] = $this->get_company_expense_total();
        $data['month_amount'] = $this->get_company_expense_total(date('Y-m-01'), date('Y-m-t'));
        $data['expense_count'] = $this->get_company_expense_count();
        $data['month_count'] = $this->get_company_expense_count(date('Y-m-01'), date('Y-m-t'));

        $this->load->view('layout/header');
        $this->load->view('admin/investor/com_expanse_dashabord', $data);
        $this->load->view('layout/footer');
    }

    public function company_expense_list() {
        $this->session->set_userdata('top_menu', 'Expense');
        $this->session->set_userdata('sub_menu', 'admin/manage_investment/company_expense_list');
        $search = trim($this->input->get('search', TRUE));
        $branch = $this->input->get('branch_id', TRUE);
        $branch = $branch !== NULL && $branch !== '' ? $branch : $this->current_branch_id;
        $data['expenses'] = $this->get_company_expenses($search, $branch);
        $data['branches'] = $this->db->order_by('branch_name', 'ASC')->get('hospital_branch')->result_array();
        $data['search'] = $search;
        $data['selected_branch'] = $branch;
        $data['total_amount'] = 0;
        foreach ($data['expenses'] as $expense) {
            $data['total_amount'] += (float) $expense['expense_amount'];
        }

        $this->load->view('layout/header');
        $this->load->view('admin/investor/company_expanse_list', $data);
        $this->load->view('layout/footer');
    }

    private function get_company_expenses($search = NULL, $branch = NULL, $limit = NULL) {
        $this->db->select('ce.*, hb.branch_name, s.name as creator_name')
            ->from('company_expense ce')
            ->join('hospital_branch hb', 'hb.id = ce.branch_id', 'left')
            ->join('staff s', 's.id = ce.created_by', 'left')
            ->where('ce.is_delete', 0);
        if (!empty($branch)) {
            $this->db->where('ce.branch_id', $branch);
        }
        if ($search !== NULL && $search !== '') {
            $this->db->group_start()
                ->like('ce.title', $search)
                ->or_like('ce.expense_category', $search)
                ->or_like('ce.description', $search)
                ->group_end();
        }
        $this->db->order_by('ce.expense_date', 'DESC')->order_by('ce.id', 'DESC');
        if ($limit !== NULL) {
            $this->db->limit($limit);
        }
        return $this->db->get()->result_array();
    }

    private function get_company_expense_total($start_date = NULL, $end_date = NULL) {
        $this->db->select_sum('expense_amount')->where('is_delete', 0);
        if ($start_date) {
            $this->db->where('expense_date >=', $start_date)->where('expense_date <=', $end_date);
        }
        if (!empty($this->current_branch_id)) {
            $this->db->where('branch_id', $this->current_branch_id);
        }
        $row = $this->db->get('company_expense')->row();
        return $row && $row->expense_amount !== NULL ? (float) $row->expense_amount : 0;
    }

    private function get_company_expense_count($start_date = NULL, $end_date = NULL) {
        $this->db->where('is_delete', 0);
        if ($start_date) {
            $this->db->where('expense_date >=', $start_date)->where('expense_date <=', $end_date);
        }
        if (!empty($this->current_branch_id)) {
            $this->db->where('branch_id', $this->current_branch_id);
        }
        return $this->db->count_all_results('company_expense');
    }

    public function add_company_expense() {
        $this->session->set_userdata('top_menu', 'Expense');
        $this->session->set_userdata('sub_menu', 'admin/manage_investment/add_company_expense');
        $data['categories'] = $this->company_expense_categories();
        $data['branches'] = $this->db->order_by('branch_name', 'ASC')->get('hospital_branch')->result_array();
        $data['expense'] = NULL;

        if ($this->input->method(TRUE) !== 'POST') {
            $this->load->view('layout/header');
            $this->load->view('admin/investor/add_com_expense', $data);
            $this->load->view('layout/footer');
            return;
        }

        $this->form_validation->set_rules('expense_category', 'Category', 'required|trim');
        $this->form_validation->set_rules('title', 'Expense title', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('expense_amount', 'Amount', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('expense_date', 'Expense date', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ''));
            redirect('admin/manage_investment/company_expense');
        }

        $branch_id = $this->input->post('branch_id', TRUE);
        if (!empty($this->current_branch_id)) {
            $branch_id = $this->current_branch_id;
        }

        $expense_data = array(
            'expense_category' => $this->input->post('expense_category', TRUE),
            'title'            => $this->input->post('title', TRUE),
            'description'      => $this->input->post('description', TRUE),
            'expense_amount'   => $this->input->post('expense_amount', TRUE),
            'expense_date'     => $this->input->post('expense_date', TRUE),
            'branch_id'        => $branch_id ? $branch_id : NULL,
            'created_by'       => $this->current_user_id
        );

        $document = $this->upload_company_expense_document();
        if ($document !== FALSE) {
            $expense_data['document'] = $document;
        }

        if ($this->db->insert('company_expense', $expense_data)) {
            $this->record_company_expense_activity($this->db->insert_id(), 'created', 'Company expense created.');
            $this->session->set_flashdata('success', 'Company expense added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Unable to save the company expense.');
        }
        redirect('admin/manage_investment/company_expense_list');
    }

    public function edit_company_expense($expense_id) {
        $this->session->set_userdata('top_menu', 'Expense');
        $this->session->set_userdata('sub_menu', 'admin/manage_investment/edit_company_expense');
        $expense = $this->db->get_where('company_expense', array('id' => $expense_id, 'is_delete' => 0))->row_array();
        if (!$expense) {
            show_404();
        }

        if ($this->input->method(TRUE) === 'POST') {
            $this->form_validation->set_rules('expense_category', 'Category', 'required|trim');
            $this->form_validation->set_rules('title', 'Expense title', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('expense_amount', 'Amount', 'required|numeric|greater_than_equal_to[0]');
            $this->form_validation->set_rules('expense_date', 'Expense date', 'required');

            if ($this->form_validation->run() !== FALSE) {
                $update_data = array(
                    'expense_category' => $this->input->post('expense_category', TRUE),
                    'title'            => $this->input->post('title', TRUE),
                    'description'      => $this->input->post('description', TRUE),
                    'expense_amount'   => $this->input->post('expense_amount', TRUE),
                    'expense_date'     => $this->input->post('expense_date', TRUE)
                );
                $document = $this->upload_company_expense_document();
                if ($document !== FALSE) {
                    $update_data['document'] = $document;
                }
                $this->db->where('id', $expense_id)->update('company_expense', $update_data);
                $this->record_company_expense_activity($expense_id, 'updated', 'Company expense details updated.');
                $this->session->set_flashdata('success', 'Company expense updated successfully.');
                redirect('admin/manage_investment/view_company_expense/' . $expense_id);
            }
        }

        $data['expense'] = $expense;
        $data['expenses'] = $this->db->select('ce.*, hb.branch_name, s.name as creator_name')
            ->from('company_expense ce')
            ->join('hospital_branch hb', 'hb.id = ce.branch_id', 'left')
            ->join('staff s', 's.id = ce.created_by', 'left')
            ->where('ce.is_delete', 0)
            ->order_by('ce.expense_date', 'DESC')->order_by('ce.id', 'DESC')
            ->get()->result_array();
        $data['branches'] = $this->db->order_by('branch_name', 'ASC')->get('hospital_branch')->result_array();
        $data['categories'] = $this->company_expense_categories();
        $data['search'] = '';
        $data['selected_branch'] = $this->current_branch_id;
        $data['total_amount'] = 0;
        foreach ($data['expenses'] as $row) {
            $data['total_amount'] += (float) $row['expense_amount'];
        }

        $this->load->view('layout/header');
        $this->load->view('admin/investor/company_expense', $data);
        $this->load->view('layout/footer');
    }

    public function delete_company_expense($expense_id) {
        $this->db->where('id', $expense_id)->update('company_expense', array('is_delete' => 1));
        $this->record_company_expense_activity($expense_id, 'deleted', 'Company expense deleted.');
        $this->session->set_flashdata('success', 'Company expense deleted successfully.');
        redirect('admin/manage_investment/company_expense_list');
    }

    public function view_company_expense($expense_id) {
        $this->session->set_userdata('top_menu', 'Expense');
        $this->session->set_userdata('sub_menu', 'admin/manage_investment/view_company_expense');
        $data['expense'] = $this->db->select('ce.*, hb.branch_name, s.name as creator_name')
            ->from('company_expense ce')
            ->join('hospital_branch hb', 'hb.id = ce.branch_id', 'left')
            ->join('staff s', 's.id = ce.created_by', 'left')
            ->where('ce.id', $expense_id)->where('ce.is_delete', 0)->get()->row_array();
        if (!$data['expense']) {
            show_404();
        }
        $data['activities'] = $this->db->select('cea.*, s.name as actor_name')
            ->from('company_expense_activity cea')->join('staff s', 's.id = cea.created_by', 'left')
            ->where('cea.company_expense_id', $expense_id)->order_by('cea.id', 'DESC')->get()->result_array();
        $this->load->view('layout/header');
        $this->load->view('admin/investor/view_company_expense', $data);
        $this->load->view('layout/footer');
    }

    public function activities($expense_id = NULL) {
        $this->session->set_userdata('top_menu', 'Expense');
        $this->session->set_userdata('sub_menu', 'admin/manage_investment/activities');
        $this->db->select('cea.*, ce.title, ce.expense_amount, s.name as actor_name')
            ->from('company_expense_activity cea')
            ->join('company_expense ce', 'ce.id = cea.company_expense_id', 'left')
            ->join('staff s', 's.id = cea.created_by', 'left');
        if ($expense_id) {
            $this->db->where('cea.company_expense_id', $expense_id);
        }
        $data['activities'] = $this->db->order_by('cea.id', 'DESC')->get()->result_array();
        $data['expense_id'] = $expense_id;
        $this->load->view('layout/header');
        $this->load->view('admin/investor/activities', $data);
        $this->load->view('layout/footer');
    }

    private function record_company_expense_activity($expense_id, $action, $details) {
        $this->db->insert('company_expense_activity', array(
            'company_expense_id' => $expense_id,
            'action' => $action,
            'details' => $details,
            'created_by' => $this->current_user_id
        ));
    }

    private function company_expense_categories() {
        return array('Salary', 'Office Rent', 'Travel', 'Utilities', 'Stationery', 'Repair & Maintenance', 'Meals', 'Tax & VAT', 'Legal', 'Subscriptions', 'Other');
    }

    private function upload_company_expense_document() {
        if (empty($_FILES['document']['name'])) {
            return FALSE;
        }
        $config['upload_path'] = './uploads/company_expense/';
        $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx|xls|xlsx';
        $config['file_name'] = 'expense_' . time() . '_' . mt_rand(100, 999);
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, TRUE);
        }
        $this->upload->initialize($config);
        return $this->upload->do_upload('document') ? $this->upload->data('file_name') : FALSE;
    }

    // ------------------------------------------------------------------------
    // INVOICE & VIEW DETAILS
    // ------------------------------------------------------------------------
    public function view($entry_id = NULL) {
        $this->view_invoice($entry_id);
    }

    public function view_invoice($entry_id = NULL) {
        if (!$entry_id) {
            $this->session->set_flashdata('error', 'Invalid Investment ID.');
            redirect('admin/manage_investment');
        }

        $this->session->set_userdata('top_menu', 'Investment');
        $this->session->set_userdata('sub_menu', 'manage_investment');

        $data['investment'] = $this->db->select('entry_investment.*, staff.name as staff_name, staff.email as staff_email, staff.contact_no, staff.local_address, hospital_branch.branch_name')
            ->from('entry_investment')
            ->join('staff', 'staff.id = entry_investment.staff_id', 'left')
            ->join('hospital_branch', 'hospital_branch.id = entry_investment.hospital_branch_id', 'left')
            ->where('entry_investment.id', $entry_id)
            ->get()->row_array();

        if (!$data['investment']) {
            show_404();
        }

        if ($this->input->get('download') === 'pdf') {
            require_once APPPATH . 'third_party/omnipay/vendor/autoload.php';
            $pdf = new \Mpdf\Mpdf(array(
                'mode' => 'utf-8', 'format' => 'A5', 'default_font' => 'dejavusans',
                'tempDir' => APPPATH . 'cache/investment_invoice_pdf',
                'margin_left' => 10, 'margin_right' => 10, 'margin_top' => 10, 'margin_bottom' => 14, 'margin_footer' => 6
            ));
            $reference = 'INV-' . str_pad($data['investment']['id'], 6, '0', STR_PAD_LEFT);
            $investor_name = trim((string) ($data['investment']['staff_name'] ?? 'Investor'));
            $investor_name = preg_replace('/[^\p{L}\p{M}\p{N} ._-]+/u', '', $investor_name);
            $investor_name = trim(mb_substr($investor_name, 0, 100), ' ._-');
            if ($investor_name === '') {
                $investor_name = 'Investor';
            }
            $filename = $investor_name . '-' . $reference . '.pdf';
            $fallback_filename = preg_replace('/[^A-Za-z0-9 ._-]/', '_', $investor_name) . '-' . $reference . '.pdf';
            $pdf->SetTitle('Investment Receipt ' . $reference);
            $pdf->SetAuthor('Medimine Healthcare Ltd.');
            $pdf->SetHTMLFooter('<div style="text-align:center;color:#000;font-size:7pt;">Medimine Healthcare Ltd. | Page {PAGENO} of {nbpg}</div>');
            $pdf->WriteHTML($this->load->view('admin/investor/invoice_pdf', $data, TRUE));
            $this->output->set_content_type('application/pdf')
                ->set_header('Content-Disposition: attachment; filename="' . $fallback_filename . '"; filename*=UTF-8\'\'' . rawurlencode($filename))
                ->set_header('Cache-Control: private, no-store, max-age=0')
                ->set_output($pdf->Output('', \Mpdf\Output\Destination::STRING_RETURN));
            return;
        }

        $data['documents']  = $this->db->get_where('investment_document', array('entry_investment_id' => $entry_id))->result_array();
        $data['activities'] = $this->db->get_where('investment_activity_record', array('entry_investment_id' => $entry_id))->result_array();

        $this->load->view('layout/header');
        $this->load->view('admin/investor/view_invoice', $data);
        $this->load->view('layout/footer');
    }

    // ------------------------------------------------------------------------
    // PRIVATE HELPER FOR PAGINATION CONFIG
    // ------------------------------------------------------------------------
    private function init_pagination($base_url, $total_rows) {
        $config['base_url']             = $base_url;
        $config['total_rows']           = $total_rows;
        $config['per_page']             = 35;
        $config['page_query_string']    = TRUE;
        $config['query_string_segment'] = 'per_page';
        $config['reuse_query_string']   = TRUE;

        $config['full_tag_open']   = '<ul class="pagination pagination-sm m-0 float-right">';
        $config['full_tag_close']  = '</ul>';
        $config['num_tag_open']    = '<li class="page-item">';
        $config['num_tag_close']   = '</li>';
        $config['cur_tag_open']    = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close']   = '</a></li>';
        $config['next_tag_open']   = '<li class="page-item">';
        $config['next_tag_close']  = '</li>';
        $config['prev_tag_open']   = '<li class="page-item">';
        $config['prev_tag_close']  = '</li>';
        $config['attributes']      = array('class' => 'page-link');

        $this->pagination->initialize($config);
        return $config;
    }
}