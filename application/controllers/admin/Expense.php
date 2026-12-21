<?php
if (!defined('BASEPATH')) { exit('No direct script access allowed'); }

class Expense extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('Customlib');
        $this->load->model("expense_model");
        $this->load->database();
        date_default_timezone_set('Asia/Dhaka');
    }

    /**
     * Dashboard & Main Expense List
     */
public function index() {
    // 🔐 Module Check
    if (!$this->module_lib->hasActive('expense')) {
        access_denied();
    }

    $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();

    // =============================
    // 🔎 FILTERS & DEFAULTS
    // =============================
    $search      = $this->input->get('search');
    $type_filter = $this->input->get('type_filter'); 
    $from_date   = $this->input->get('from_date');
    $to_date     = $this->input->get('to_date');
    
    /**
     * STATS LOGIC: 
     * By setting these to NULL if empty, the $get_sum helper will skip 
     * date where clauses on initial page load, showing Lifetime Totals.
     */
    $stat_from = !empty($from_date) ? $from_date : null;
    $stat_to   = !empty($to_date) ? $to_date : null;

    $unified_list = [];

    // =============================
    // 🔥 1. FETCH DATA FOR TABLE
    // =============================
    
    // Fetch Expenses (Advances & Vouchers)
    if (empty($type_filter) || ($type_filter != 'Return')) {
        $this->db->select('expenses.*, staff.name as staff_name');
        $this->db->from('expenses');
        $this->db->join('staff', 'staff.id = expenses.staff_id', 'left');
        $this->db->where('expenses.is_deleted', 0);

        if (!empty($search)) {
            $this->db->group_start()
                     ->like('expenses.name', $search)
                     ->or_like('staff.name', $search)
                     ->or_like('expenses.invoice_no', $search)
                     ->group_end();
        }

        if (!empty($type_filter)) $this->db->where('expenses.expense_type', $type_filter);
        if (!empty($from_date))   $this->db->where('DATE(expenses.date_expanse) >=', $from_date);
        if (!empty($to_date))     $this->db->where('DATE(expenses.date_expanse) <=', $to_date);

        $exp_result = $this->db->order_by('expenses.date_expanse', 'DESC')->get()->result_array();
        foreach ($exp_result as $row) {
            $row['handovered_to'] = $row['staff_name'];
            $unified_list[] = $row;
        }
    }

    // Fetch Returns
    if (empty($type_filter) || $type_filter == 'Return') {
        $this->db->select('additional_return.*, staff.name as staff_name');
        $this->db->from('additional_return');
        $this->db->join('staff', 'staff.id = additional_return.staff_id', 'left');

        if (!empty($search)) {
            $this->db->group_start()
                     ->like('staff.name', $search)
                     ->or_like('additional_return.note', $search)
                     ->group_end();
        }

        if (!empty($from_date)) $this->db->where('DATE(additional_return.date) >=', $from_date);
        if (!empty($to_date))   $this->db->where('DATE(additional_return.date) <=', $to_date);

        $ret_result = $this->db->order_by('additional_return.date', 'DESC')->get()->result_array();
        foreach ($ret_result as $row) {
            $unified_list[] = [
                'id'                     => $row['id'],
                'date_expanse'           => $row['date'], 
                'handovered_to'          => $row['staff_name'],
                'staff_id'               => $row['staff_id'],
                'amount'                 => $row['return_amount'],
                'provide_payment_method' => $row['return_payment_mode'],
                'note'                   => $row['note'],
                'generated_by'           => $row['generated_by'], 
                'expense_type'           => 'Return',
                'ledger_name'            => 'Cash Inflow',
                'invoice_no'             => '-'
            ];
        }
    }

    // Sort the combined list by ID descending (Latest first)
    usort($unified_list, function($a, $b) {
        return $b['id'] - $a['id'];
    });
    $data['expenselist'] = $unified_list;

    // =============================
    // 🔥 2. DYNAMIC & LIFETIME STATS
    // =============================
    
    $get_sum = function($table, $col, $where = [], $date_col = null, $f_date = null, $t_date = null) {
        $this->db->select_sum($col);
        if (!empty($where)) $this->db->where($where);
        
        // Date filters only apply if a date was actually selected in the UI
        if ($date_col && $f_date) $this->db->where("DATE($date_col) >=", $f_date);
        if ($date_col && $t_date) $this->db->where("DATE($date_col) <=", $t_date);
        
        $res = $this->db->get($table)->row_array();
        return isset($res[$col]) ? (float)$res[$col] : 0;
    };

    /** * Box 1: Total Hospital Voucher Expenses
     * Shows LIFETIME by default. Shows PERIOD if date is selected.
     **/
    $data['filtered_total_expense'] = $get_sum('expenses', 'amount', ['expense_type' => 'voucher expense', 'is_deleted' => 0], 'date_expanse', $stat_from, $stat_to);

    /** * Box 2: Period Total Cash Out
     * Sum of all Cash Advances (Default: Lifetime, Filtered: Period)
     */
    $data['period_expense'] = $get_sum('expenses', 'amount', ['expense_type' => 'Cash Advance', 'is_deleted' => 0], 'date_expanse', $stat_from, $stat_to);

    /** Box 3: Total Income (Bills + Staff Returns) in Period **/
    $staff_returns = $get_sum('additional_return', 'return_amount', [], 'date', $stat_from, $stat_to);
    $bill_income   = $get_sum('bills', 'paid_amount', [], 'date', $stat_from, $stat_to);
    $data['period_income'] = $staff_returns + $bill_income;

    /** * Box 4: Staff Cash Hand (ALWAYS LIFETIME BALANCE) 
     * This never uses date filters because it represents actual cash currently with staff.
     */
    $lifetime_adv   = $get_sum('expenses', 'amount', ['expense_type' => 'Cash Advance', 'is_deleted' => 0]);
    $lifetime_spent = $get_sum('expenses', 'amount', ['expense_type' => 'voucher expense', 'is_deleted' => 0]);
    $lifetime_ret   = $get_sum('additional_return', 'return_amount');
    $data['total_cash_advance'] = $lifetime_adv - ($lifetime_spent + $lifetime_ret);

    $data['sub_ledgers'] = $this->db->get('sub_ledgers')->result_array();

    $this->load->view('layout/header');
    $this->load->view('admin/expense/expenseList', $data);
    $this->load->view('layout/footer');
}

    /**
     * List of Staff currently holding cash
     */
   public function expenseData() {
    // 1. Get Currency and Basic Settings
    $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();

    // 2. Get Filter Inputs (for summary calculations)
    $from_date = $this->input->get('from_date');
    $to_date   = $this->input->get('to_date');

    // 3. Fetch Available Ledgers for the Dropdown filter
    $data['available_ledgers'] = $this->db->select('ledger_name, ledger_code')
        ->group_by('ledger_code')
        ->get_where('expenses', array('expense_type' => 'voucher expense', 'is_deleted' => 0))
        ->result_array();

    // 4. Calculate Total Voucher Amount (Respecting Date Filters)
    $this->db->select_sum('amount');
    $this->db->where('expense_type', 'voucher expense');
    $this->db->where('is_deleted', 0);
    if ($from_date) $this->db->where('date_expanse >=', $from_date);
    if ($to_date)   $this->db->where('date_expanse <=', $to_date);
    
    $query = $this->db->get('expenses');
    $data['total_voucher_amount'] = $query->row()->amount ?? 0;

    // 5. Category Summary Logic (Matching Ledgers with Expenses)
    // We include a date check inside the LEFT JOIN so category totals 
    // update when you filter by date.
    $date_condition = "";
    if ($from_date) $date_condition .= " AND e.date_expanse >= " . $this->db->escape($from_date);
    if ($to_date)   $date_condition .= " AND e.date_expanse <= " . $this->db->escape($to_date);

    $sql = "SELECT 
                l.ledger_code, 
                l.ledger_name, 
                SUM(e.amount) AS total_amount, 
                COUNT(e.id) AS total_count
            FROM `ledgers` l
            LEFT JOIN `expenses` e ON l.ledger_code = e.ledger_code 
                AND e.expense_type = 'voucher expense' 
                AND e.is_deleted = 0
                $date_condition
            WHERE l.status = 1 
            GROUP BY l.ledger_code, l.ledger_name
            HAVING total_amount > 0
            ORDER BY total_amount DESC";

    $data['category_totals'] = $this->db->query($sql)->result_array();

    // 6. Load Views
    $this->load->view('layout/header');
    $this->load->view('admin/expense/expenseData', $data);
    $this->load->view('layout/footer');
}

public function expenseDetails($ledger_code = null) {
    if (!$ledger_code) {
        redirect('admin/expense/expenseData');
    }

    $this->load->library('pagination');
    $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();

    // Get Date Filters from URL (if coming from the dashboard)
    $from_date = $this->input->get('from_date');
    $to_date   = $this->input->get('to_date');

    // 1. Fetch Ledger Name for the Title
    $data['ledger'] = $this->db->select('ledger_name, ledger_code')
                               ->where('ledger_code', $ledger_code)
                               ->get('ledgers')->row_array();

    if (empty($data['ledger'])) {
        $data['ledger'] = $this->db->select('ledger_name, ledger_code')
                                   ->where('ledger_code', $ledger_code)
                                   ->get('expenses')->row_array();
    }

    // 2. Count Records (for pagination)
    $this->db->where('ledger_code', $ledger_code);
    $this->db->where('is_deleted', 0);
    if ($from_date) $this->db->where('date_expanse >=', $from_date);
    if ($to_date)   $this->db->where('date_expanse <=', $to_date);
    $total_rows = $this->db->count_all_results('expenses');

    // 3. Pagination Setup
    $config['base_url']             = base_url("admin/expense/expenseDetails/$ledger_code");
    $config['total_rows']           = $total_rows;
    $config['per_page']             = 50;
    $config['uri_segment']          = 5;
    $config['reuse_query_string']   = TRUE;
    $config['full_tag_open']        = '<ul class="pagination pagination-sm no-margin pull-right">';
    $config['full_tag_close']       = '</ul>';
    $config['cur_tag_open']         = '<li class="active"><a href="#">';
    $config['cur_tag_close']        = '</a></li>';
    $config['num_tag_open']         = '<li>';
    $config['num_tag_close']        = '</li>';
    $config['prev_tag_open']        = '<li>';
    $config['next_tag_open']        = '<li>';

    $this->pagination->initialize($config);
    $page = ($this->uri->segment(5)) ? $this->uri->segment(5) : 0;

    // 4. Fetch the Transactions
    $this->db->select('e.*, s.name AS staff_name');
    $this->db->from('expenses e');
    $this->db->join('staff s', 's.id = e.staff_id', 'left');
    $this->db->where('e.ledger_code', $ledger_code);
    $this->db->where('e.is_deleted', 0);
    if ($from_date) $this->db->where('e.date_expanse >=', $from_date);
    if ($to_date)   $this->db->where('e.date_expanse <=', $to_date);
    
    $this->db->limit($config['per_page'], $page);
    $this->db->order_by('e.date_expanse', 'DESC');
    
    $data['expense_list']    = $this->db->get()->result_array();
    $data['links']           = $this->pagination->create_links();
    $data['start_index']     = $page;
    $data['total_rows']      = $total_rows;

    // 5. Calculate Total Amount for this filtered view
    $this->db->select_sum('amount');
    $this->db->where('ledger_code', $ledger_code);
    $this->db->where('is_deleted', 0);
    if ($from_date) $this->db->where('date_expanse >=', $from_date);
    if ($to_date)   $this->db->where('date_expanse <=', $to_date);
    $data['total_voucher_amount'] = $this->db->get('expenses')->row()->amount;

    $this->load->view('layout/header');
    $this->load->view('admin/expense/expenseDetails', $data);
   
}

    /**
     * Chronological ledger for a specific staff member
     */
  public function staff_history($staff_id) {
    if (!$this->module_lib->hasActive('expense')) {
        access_denied();
    }

    $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();
    $data['staff'] = $this->db->get_where('staff', ['id' => $staff_id])->row_array();

    // 🔎 Get Filter Inputs
    $from_date = $this->input->get('from_date');
    $to_date   = $this->input->get('to_date');
    $type      = $this->input->get('type');

    // Prepare dynamic WHERE clauses for the UNION parts
    $where_expenses = " WHERE staff_id = $staff_id AND is_deleted = 0";
    $where_returns  = " WHERE staff_id = $staff_id";

    if (!empty($from_date)) {
        $where_expenses .= " AND DATE(date_expanse) >= " . $this->db->escape($from_date);
        $where_returns  .= " AND DATE(date) >= " . $this->db->escape($from_date);
    }
    if (!empty($to_date)) {
        $where_expenses .= " AND DATE(date_expanse) <= " . $this->db->escape($to_date);
        $where_returns  .= " AND DATE(date) <= " . $this->db->escape($to_date);
    }

    // Initialize queries array
    $queries = [];

    // Part 1: Cash Given (Issue)
    if (empty($type) || $type == 'issue') {
        $queries[] = "SELECT 'issue' as type, id, name as purpose, amount as dr, 0 as cr, date_expanse as date, 
                             generated_by as provider, handovered_to as receiver, provide_payment_method as method,
                             expense_type
                      FROM expenses 
                      $where_expenses AND expense_type = 'Cash Advance'";
    }

    // Part 2: Vouchers
    if (empty($type) || $type == 'voucher') {
        $queries[] = "SELECT 'voucher' as type, id, name as purpose, 0 as dr, amount as cr, date_expanse as date, 
                             generated_by as provider, handovered_to as receiver, provide_payment_method as method,
                             expense_type
                      FROM expenses 
                      $where_expenses AND expense_type = 'voucher expense'";
    }

    // Part 3: Returns
    if (empty($type) || $type == 'return') {
        $queries[] = "SELECT 'return' as type, id, note as purpose, 0 as dr, return_amount as cr, date as date, 
                             generated_by as provider, 'Office' as receiver, return_payment_mode as method,
                             'Return' as expense_type
                      FROM additional_return 
                      $where_returns";
    }

    // Combine all active parts with UNION ALL
    $final_sql = implode(" UNION ALL ", $queries) . " ORDER BY date ASC";
    
    // Execute query
    $data['history'] = $this->db->query($final_sql)->result_array();

    // Load Views
    $this->load->view('layout/header');
    $this->load->view('admin/expense/staff_history', $data);
    $this->load->view('layout/footer');
}

    /**
     * Save Expense & Handle Document Upload
     */
public function save_expense() {

    // =======================
    // 1. Get Inputs
    // =======================

    $staff_id     = $this->input->post('staff_id');
    $expense_type = $this->input->post('expense_type'); 
    $amount       = (float)$this->input->post('amount');

    // Extra cash in hand option
    $create_cash_hand = $this->input->post('create_cash_hand');
    $cash_amount      = (float)$this->input->post('cash_amount');
    $cash_purpose     = $this->input->post('cash_purpose');


    // =======================
    // 2. Validation
    // =======================

    if (empty($staff_id)) {
        $this->_respond('error','Invalid Staff! Please select a staff from list.');
        return;
    }


    // =======================
    // 3. Balance Warning (Voucher Only)
    // =======================

    if ($expense_type == 'voucher expense') {

        $this->db->select_sum('amount');
        $adv = $this->db->get_where('expenses',[
            'staff_id'=>$staff_id,
            'expense_type'=>'Cash Advance',
            'is_deleted'=>0
        ])->row()->amount ?? 0;


        $this->db->select_sum('amount');
        $spent = $this->db->get_where('expenses',[
            'staff_id'=>$staff_id,
            'expense_type'=>'voucher expense',
            'is_deleted'=>0
        ])->row()->amount ?? 0;


        $this->db->select_sum('return_amount');
        $ret = $this->db->get_where('additional_return',[
            'staff_id'=>$staff_id
        ])->row()->return_amount ?? 0;


        $current_staff_balance = $adv - ($spent + $ret);


        if ($amount > $current_staff_balance) {

            log_message(
                'info',
                "Staff balance warning | Staff:$staff_id Balance:$current_staff_balance Request:$amount"
            );

        }
    }


    // =======================
    // 4. Date Time
    // =======================

    $date = $this->input->post('date_expanse') ?: date('Y-m-d');
    $time = $this->input->post('expense_time') ?: date('H:i');

    $expense_datetime = $date.' '.$time.':00';


    // =======================
    // 5. Main Expense Data
    // =======================

    $data = array(

        'expense_type' => $expense_type,

        'sub_ledger_code' => $this->input->post('sub_ledger_code'),
        'ledger_code'     => $this->input->post('ledger_code'),
        'ledger_name'     => $this->input->post('ledger_name'),
        'sub_ledger_name' => $this->input->post('sub_ledger_name'),

        'name' => $this->input->post('name'),

        'staff_id'      => $staff_id,
        'handovered_to' => $this->input->post('handovered_to'),

        'amount' => $amount,

        'detail' => $this->input->post('detail'),

        'expense_time' => $expense_datetime,

        'note'       => $this->input->post('note'),
        'invoice_no' => $this->input->post('invoice_no'),

        'date_expanse' => $date,
        'date_entry'   => date('Y-m-d'),

        'provide_payment_method' => $this->input->post('provide_payment_method'),

        'generated_by' => $this->customlib->getAdminSessionUserName(),

        'is_deleted' => 0,
        'is_active'  => 'yes',

        'exp_head_id' => 0

    );


    // =======================
    // 6. Ledger Name fallback
    // =======================

    if (empty($data['sub_ledger_name']) && !empty($data['sub_ledger_code'])) {

        $sub = $this->db->get_where('sub_ledgers',
            ['sub_ledger_code'=>$data['sub_ledger_code']]
        )->row();

        $data['sub_ledger_name'] = $sub ? $sub->sub_ledger_name : '';
    }


    if (empty($data['ledger_name']) && !empty($data['ledger_code'])) {

        $led = $this->db->get_where('ledgers',
            ['ledger_code'=>$data['ledger_code']]
        )->row();

        $data['ledger_name'] = $led ? $led->ledger_name : '';
    }


    // =======================
    // 7. File Upload
    // =======================

    if(isset($_FILES['documents']) && !empty($_FILES['documents']['name'])){

        $upload_path='./uploads/hospital_expense/';

        if(!is_dir($upload_path)){
            mkdir($upload_path,0777,true);
        }

        $config['upload_path']=$upload_path;
        $config['allowed_types']='jpg|jpeg|png|pdf|doc|docx';
        $config['file_name']='EXP_'.time().'_'.rand(1000,9999);

        $this->load->library('upload',$config);
        $this->upload->initialize($config);

        if($this->upload->do_upload('documents')){

            $file_data=$this->upload->data();

            $data['documents']=$file_data['file_name'];
            $data['file_name']=$_FILES['documents']['name'];

        }
    }


    // =======================
    // 8. Insert Main Expense
    // =======================

    $this->db->insert('expenses',$data);

    $expense_id=$this->db->insert_id();


    // ===================================================
    // 9. OPTIONAL Cash In Hand (If Checkbox Selected)
    // ===================================================

    if(
        $expense_type=='voucher expense'
        && $create_cash_hand==1
        && $cash_amount>0
    ){

        $cash_data=array(

            'expense_type'=>'Cash Advance',

            'staff_id'=>$staff_id,

            'handovered_to'=>$this->input->post('handovered_to'),

            'amount'=>$cash_amount,

            'name'=>$cash_purpose,

            'date_expanse'=>$date,

            'expense_time'=>$expense_datetime,

            'date_entry'=>date('Y-m-d'),

            'provide_payment_method'=>'Cash',

            'generated_by'=>$this->customlib->getAdminSessionUserName(),

            'is_deleted'=>0,
            'is_active'=>'yes'

        );

        $this->db->insert('expenses',$cash_data);
    }


    // =======================
    // 10. Response
    // =======================

    $msg="Expense saved successfully";

    if($create_cash_hand==1 && $cash_amount>0){
        $msg.=" and Cash In Hand created.";
    }

    $this->_respond('success',$msg);

}

/**
 * Helper to handle AJAX and Normal redirects uniformly
 */
private function _respond($status, $message) {
    if ($this->input->is_ajax_request()) {
        echo json_encode(['status' => $status, 'message' => $message]);
    } else {
        $this->session->set_flashdata($status, $message);
        redirect('admin/expense');
    }
}

    /**
     * Save Return Cash & Handle Return Payment Mode
     */
   public function save_return_amount() {
    $staff_id = $this->input->post('staff_id');

    
    if (empty($staff_id)) {
        $this->session->set_flashdata('error', 'Return failed: You must select a staff member from the dropdown.');
        redirect('admin/expense');
        return;
    }

    $date = $this->input->post('date_expanse');
    $time = $this->input->post('expanse_time');

    if(empty($date)) $date = date('Y-m-d');
    if(empty($time)) $time = date('H:i');

    $return_datetime = $date . ' ' . $time . ':00';



    $data = array(
        'staff_id'            => $staff_id,
        'return_amount'       => $this->input->post('return_amount'),
        'return_payment_mode' => $this->input->post('return_payment_mode'),
        'date'                => date('Y-m-d H:i:s'),
        'return_time'           => $return_datetime,
        'note'                => $this->input->post('note'),
         'generated_by'           => $this->customlib->getAdminSessionUserName()
    );

    // Handle File Upload for Returns
    if (isset($_FILES['documents']) && !empty($_FILES['documents']['name'])) {
        $config['upload_path']   = './uploads/hospital_expense/';
        $config['allowed_types'] = 'jpg|jpeg|png|pdf';
        $this->load->library('upload', $config);
        
        if ($this->upload->do_upload('documents')) {
            $u = $this->upload->data();
            $data['documents'] = $u['file_name'];
        }
    }

    $this->db->insert('additional_return', $data);
    $this->session->set_flashdata('success', 'Return amount recorded successfully!');
    redirect('admin/expense');
}


    // --- AJAX Helpers ---

    public function search_staff() {
        $keyword = $this->input->get('keyword');
        $context = $this->input->get('context');
        $this->db->like('name', $keyword);
        $staff = $this->db->get_where('staff', ['is_active' => 1])->result_array();
        
        foreach($staff as $s) {
            $func = ($context == 'return') ? "selectStaffForReturn" : "selectStaff";
            echo "<div class='search-item' onclick=\"$func('".$s['id']."', '".$s['name']."')\">".$s['name']." (".$s['employee_id'].")</div>";
        }
    }

    public function get_staff_balance() {
        $staff_id = $this->input->post('staff_id');
        
        $this->db->select_sum('amount');
        $this->db->where(['staff_id' => $staff_id, 'expense_type' => 'Cash Advance', 'is_deleted' => 0]);
        $adv = $this->db->get('expenses')->row()->amount ?? 0;

        $this->db->select_sum('return_amount');
        $this->db->where('staff_id', $staff_id);
        $ret = $this->db->get('additional_return')->row()->return_amount ?? 0;

        echo json_encode([
            'balance' => ($adv - $ret),
            'total_returned' => number_format($ret, 2)
        ]);
    }

//----- update expense 

    public function update_expense($id) {

    // ==================== Get date & time ====================
    $date = $this->input->post('date_expanse');
    $time = $this->input->post('expanse_time');

    if (empty($date)) $date = date('Y-m-d');
    if (empty($time)) $time = date('H:i');

    $expense_datetime = $date . ' ' . $time . ':00';

    // ==================== Prepare data ====================
    $data = array(
        'expense_type'           => $this->input->post('expense_type'),
        'sub_ledger_code'        => $this->input->post('sub_ledger_code'),
        'ledger_code'            => $this->input->post('ledger_code'),
        'name'                   => $this->input->post('name'),
        'staff_id'               => $this->input->post('staff_id'),
        'handovered_to'          => $this->input->post('handovered_to'),
        'amount'                 => $this->input->post('amount'),
        'detail'                 => $this->input->post('detail'),
        'expense_time'           => $expense_datetime,
        'note'                   => $this->input->post('note'),
        'invoice_no'             => $this->input->post('invoice_no'),
        'date_expanse'           => $date,
        'provide_payment_method' => $this->input->post('provide_payment_method')
    );

    // ==================== Map ledger names ====================
    if (!empty($data['sub_ledger_code'])) {
        $sub = $this->db->get_where('sub_ledgers', [
            'sub_ledger_code' => $data['sub_ledger_code']
        ])->row();
        $data['sub_ledger_name'] = $sub ? $sub->sub_ledger_name : '';
    }

    if (!empty($data['ledger_code'])) {
        $led = $this->db->get_where('ledgers', [
            'ledger_code' => $data['ledger_code']
        ])->row();
        $data['ledger_name'] = $led ? $led->ledger_name : '';
    }

    // ==================== FILE UPLOAD ====================
    if (isset($_FILES['documents']) && !empty($_FILES['documents']['name'])) {

        $upload_path = './uploads/hospital_expense/';
        if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
        $config['file_name']     = 'EXP_' . time() . '_' . rand(1000, 9999);

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ($this->upload->do_upload('documents')) {
            $file_data = $this->upload->data();
            $data['documents'] = $file_data['file_name'];
        }
    }

    // ==================== UPDATE ====================
    $this->db->where('id', $id);
    $this->db->update('expenses', $data);

    // ==================== RESPONSE ====================
    if ($this->input->is_ajax_request()) {
        echo json_encode(['status' => 'updated']);
    } else {
        $this->session->set_flashdata('success', 'Expense updated successfully!');
        redirect('admin/expense');
    }
}

// Keep this version:


//--- update return 



public function staff_list() {
    $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();
    
    // UPDATED SQL: Added subquery for total_voucher
    $sql = "SELECT s.id, s.name, s.employee_id,
            (SELECT IFNULL(SUM(amount), 0) FROM expenses WHERE staff_id = s.id AND expense_type = 'Cash Advance' AND is_deleted = 0) as total_adv,
            (SELECT IFNULL(SUM(amount), 0) FROM expenses WHERE staff_id = s.id AND expense_type = 'voucher expense' AND is_deleted = 0) as total_voucher,
            (SELECT IFNULL(SUM(return_amount), 0) FROM additional_return WHERE staff_id = s.id) as total_ret
            FROM staff s WHERE s.is_active = 1 
            HAVING (total_adv - (total_voucher + total_ret)) != 0";
    
    $data['staff_balances'] = $this->db->query($sql)->result_array();

    $this->load->view('layout/header');
    $this->load->view('admin/expense/staff_list', $data);
    $this->load->view('layout/footer');
}



public function update_return($id) {

    $data = array(
        'staff_id'            => $this->input->post('staff_id'),
        'return_amount'       => $this->input->post('return_amount'),
        'return_payment_mode' => $this->input->post('return_payment_mode'),
        'note'                => $this->input->post('note'),
        
        'date'                => date('Y-m-d H:i:s')
    );

    $this->db->where('id', $id);
    $this->db->update('additional_return', $data);

    redirect('admin/expense');
}

/**
 * Delete Record (Soft Delete)
 */
/**
 * Delete Record (Soft Delete Only)
 */
/**
 * Delete Record (Permanent Removal)
 */
public function delete_record() {
    // Read data from POST
    $id   = $this->input->post('id');
    $type = $this->input->post('type');

    if (!$id) {
        echo json_encode(['status' => 'error', 'message' => 'No ID provided']);
        return;
    }

    if ($type == 'Return') {
        $this->db->where('id', $id);
        $this->db->delete('additional_return');
    } else {
        // Handles 'Cash Advance' and 'voucher expense'
        $this->db->where('id', $id);
        $this->db->delete('expenses');
    }

    echo json_encode(['status' => 'success']);
}


    public function staff_documents($staff_id) {
    $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();

    // Fetch all documents for the staff
    $data['documents'] = $this->db->select('name, amount, date_expanse, documents, invoice_no, note')
                                   ->from('expenses')
                                   ->where('staff_id', $staff_id)
                                   ->where('documents IS NOT NULL')
                                   ->where('documents !=', '')
                                   ->get()
                                   ->result_array();

    // Staff info
    $data['staff'] = $this->db->get_where('staff', ['id' => $staff_id])->row_array();

    $this->load->view('layout/header');
    $this->load->view('admin/expense/staff_documents', $data);
    $this->load->view('layout/footer');
}

    public function get_ledger_by_sub() {
        $sub_code = $this->input->post('sub_ledger_code');
        $this->db->select('ledgers.*');
        $this->db->from('sub_ledgers');
        $this->db->join('ledgers', 'ledgers.ledger_code = sub_ledgers.ledger_code');
        $this->db->where('sub_ledgers.sub_ledger_code', $sub_code);
        $res = $this->db->get()->row();
        echo json_encode($res);
    }

 
}