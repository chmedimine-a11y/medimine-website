<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Branch_expense extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('branch_expense_model');
        $this->load->library('form_validation');
        $this->load->library('upload');
        $this->load->helper('url');
        $this->load->helper('date');
    }

    /**
     * Get current logged-in staff information
     */
    private function getCurrentStaffInfo()
    {
        $admin_session = $this->session->userdata('admin');
        $staff_id = 0;
        $staff_data = null;
        
        // Try to get staff ID from admin session
        if ($admin_session && isset($admin_session['id'])) {
            $staff_id = $admin_session['id'];
        } else {
            // Fallback: try to get from user session
            $user_session = $this->session->userdata('user');
            if ($user_session && isset($user_session['staff_id'])) {
                $staff_id = $user_session['staff_id'];
            } else {
                // Try from customlib
                $userdata = $this->customlib->getUserData();
                if ($userdata && isset($userdata['id'])) {
                    $staff_id = $userdata['id'];
                }
            }
        }
        
        // If we have a staff ID, fetch the staff data
        if ($staff_id > 0) {
            $this->db->where('id', $staff_id);
            $query = $this->db->get('staff');
            $staff_data = $query->row_array();
        }
        
        // If staff not found, try to find by user_id
        if (!$staff_data && $admin_session && isset($admin_session['user_id'])) {
            $this->db->where('user_id', $admin_session['user_id']);
            $query = $this->db->get('staff');
            $staff_data = $query->row_array();
            if ($staff_data) {
                $staff_id = $staff_data['id'];
            }
        }
        
        // If still no staff data, return default
        if (!$staff_data) {
            return array(
                'id' => 0,
                'name' => 'System',
                'surname' => '',
                'full_name' => 'System User',
                'employee_id' => 'N/A',
                'role' => 'System',
                'email' => 'system@localhost',
                'contact_no' => '',
                'department_id' => null,
                'staff_designation_id' => null,
                'image' => ''
            );
        }
        
        // Build full name
        $full_name = trim(($staff_data['name'] ?? '') . ' ' . ($staff_data['surname'] ?? ''));
        if (empty($full_name)) {
            $full_name = $staff_data['email'] ?? 'Staff';
        }
        
        return array(
            'id' => (int)$staff_id,
            'name' => $staff_data['name'] ?? '',
            'surname' => $staff_data['surname'] ?? '',
            'full_name' => $full_name,
            'employee_id' => $staff_data['employee_id'] ?? 'N/A',
            'role' => $staff_data['role'] ?? 'Staff',
            'email' => $staff_data['email'] ?? '',
            'contact_no' => $staff_data['contact_no'] ?? '',
            'department_id' => $staff_data['department_id'] ?? null,
            'staff_designation_id' => $staff_data['staff_designation_id'] ?? null,
            'image' => $staff_data['image'] ?? ''
        );
    }

    /**
     * Get current staff ID from session
     */
    private function getCurrentStaffId()
    {
        $admin_session = $this->session->userdata('admin');
        $staff_id = 0;
        
        // Try to get staff ID from admin session
        if ($admin_session && isset($admin_session['id'])) {
            $staff_id = $admin_session['id'];
        } else {
            // Fallback: try to get from user session
            $user_session = $this->session->userdata('user');
            if ($user_session && isset($user_session['staff_id'])) {
                $staff_id = $user_session['staff_id'];
            } else {
                // Try from customlib
                $userdata = $this->customlib->getUserData();
                if ($userdata && isset($userdata['id'])) {
                    $staff_id = $userdata['id'];
                }
            }
        }
        
        // If staff_id is 0, try to find staff by user_id
        if ($staff_id == 0 && $admin_session && isset($admin_session['user_id'])) {
            $this->db->where('user_id', $admin_session['user_id']);
            $query = $this->db->get('staff');
            $staff_data = $query->row_array();
            if ($staff_data) {
                $staff_id = $staff_data['id'];
            }
        }
        
        return $staff_id;
    }

    /**
     * Get staff details by ID
     */
    private function getStaffDetails($staff_id)
    {
        if ($staff_id > 0) {
            $this->db->where('id', $staff_id);
            $query = $this->db->get('staff');
            return $query->row_array();
        }
        return null;
    }

    public function index()
    {
        $this->session->set_userdata('top_menu', 'setup');
        $this->session->set_userdata('sub_menu', 'branch_expense/index');

        $data['title'] = 'Branch Expenses';
        
        // Get current staff info
        $staff_info = $this->getCurrentStaffInfo();
        $data['current_staff'] = $staff_info;
        $data['current_staff_id'] = $staff_info['id'];
        
        // Fetch active categories
        $this->db->where('status', 1);
        $data['categories'] = $this->db->get('expense_categories')->result_array();
        
        // Pagination settings
        $per_page = 30;
        $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
        $offset = ($page - 1) * $per_page;
        
        // Get filter parameters
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        $category_filter = $this->input->get('category_filter');
        
        // Build query for expense list
        $this->db->select('branch_expense.*, expense_categories.category_name, 
                          CONCAT(staff.name, " ", staff.surname) as staff_name,
                          staff.employee_id as staff_employee_id,
                          staff.email as staff_email,
                          staff.role as staff_role');
        $this->db->from('branch_expense');
        $this->db->join('expense_categories', 'expense_categories.id = branch_expense.expense_categories_id', 'left');
        $this->db->join('staff', 'staff.id = branch_expense.created_by', 'left');
        $this->db->where('branch_expense.is_delete', 0);
        
        // Apply filters
        if (!empty($from_date)) {
            $this->db->where('branch_expense.expense_date >=', date('Y-m-d', strtotime($from_date)));
        }
        if (!empty($to_date)) {
            $this->db->where('branch_expense.expense_date <=', date('Y-m-d', strtotime($to_date)));
        }
        if (!empty($category_filter)) {
            $this->db->where('branch_expense.expense_categories_id', $category_filter);
        }
        
        // Get total count for pagination
        $total_rows = $this->db->count_all_results('', false);
        
        // Get paginated results - ALWAYS LATEST FIRST
        $this->db->order_by('branch_expense.expense_date', 'DESC');
        $this->db->order_by('branch_expense.created_at', 'DESC');
        $this->db->limit($per_page, $offset);
        $query = $this->db->get();
        $expense_list = $query->result_array();
        
        // For each expense, get unread query count for current staff (both as sender and receiver)
        foreach ($expense_list as &$exp) {
            $exp['unread_query_count'] = $this->getUnreadQueryCountForExpense($exp['id'], $staff_info['id']);
        }
        
        $data['expense_list'] = $expense_list;
        
        // Calculate total expenses (only approved)
        $this->db->select('SUM(branch_expense.expense_amount) as total');
        $this->db->from('branch_expense');
        $this->db->where('branch_expense.is_delete', 0);
        $this->db->where('branch_expense.status', 'approved');
        if (!empty($from_date)) {
            $this->db->where('branch_expense.expense_date >=', date('Y-m-d', strtotime($from_date)));
        }
        if (!empty($to_date)) {
            $this->db->where('branch_expense.expense_date <=', date('Y-m-d', strtotime($to_date)));
        }
        if (!empty($category_filter)) {
            $this->db->where('branch_expense.expense_categories_id', $category_filter);
        }
        $total_query = $this->db->get();
        $total_result = $total_query->row();
        $data['total_expenses'] = $total_result->total ?? 0;
        $data['total_records'] = $total_rows;
        
        // Get this month's expenses (only approved)
        $this->db->select('SUM(branch_expense.expense_amount) as total');
        $this->db->from('branch_expense');
        $this->db->where('branch_expense.is_delete', 0);
        $this->db->where('branch_expense.status', 'approved');
        $this->db->where('MONTH(branch_expense.expense_date)', date('m'));
        $this->db->where('YEAR(branch_expense.expense_date)', date('Y'));
        if (!empty($category_filter)) {
            $this->db->where('branch_expense.expense_categories_id', $category_filter);
        }
        $month_query = $this->db->get();
        $month_result = $month_query->row();
        $data['this_month_expenses'] = $month_result->total ?? 0;
        
        // Build pagination data
        $total_pages = ceil($total_rows / $per_page);
        $base_url = base_url('admin/branch_expense/index');
        $query_string = '';
        if (!empty($from_date)) {
            $query_string .= '&from_date=' . $from_date;
        }
        if (!empty($to_date)) {
            $query_string .= '&to_date=' . $to_date;
        }
        if (!empty($category_filter)) {
            $query_string .= '&category_filter=' . $category_filter;
        }
        
        $data['pagination'] = array(
            'current_page' => $page,
            'per_page' => $per_page,
            'total_rows' => $total_rows,
            'total_pages' => $total_pages,
            'base_url' => $base_url,
            'query_string' => $query_string
        );

        // Fetch recent activities for display
        $data['recent_activities'] = $this->getRecentActivities();
        
        // Get total unread query count for current staff (both as sender and receiver)
        $data['unread_query_count'] = $this->getTotalUnreadQueryCount($staff_info['id']);

        $this->load->view('layout/header', $data);
        $this->load->view('staff/branch_expense', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Get unread query count for a specific expense and staff member (both as sender and receiver)
     */
   private function getUnreadQueryCountForExpense($expense_id, $staff_id)
{
    if (!$staff_id) return 0;
    
    $this->db->select('COUNT(*) as total');
    $this->db->from('query');
    $this->db->where('branch_expense_id', $expense_id);
    $this->db->where('status', 'unseen');
    $this->db->group_start();
    $this->db->where('sender_id', $staff_id);
    $this->db->or_where('receiver_id', $staff_id);
    $this->db->group_end();
    $query = $this->db->get();
    $result = $query->row();
    return $result->total ?? 0;
}

    /**
     * Get total unread query count for current staff (both as sender and receiver)
     */
    private function getTotalUnreadQueryCount($staff_id)
{
    if (!$staff_id) return 0;
    
    $this->db->select('COUNT(*) as total');
    $this->db->from('query');
    $this->db->where('status', 'unseen');
    $this->db->group_start();
    $this->db->where('sender_id', $staff_id);
    $this->db->or_where('receiver_id', $staff_id);
    $this->db->group_end();
    $query = $this->db->get();
    $result = $query->row();
    return $result->total ?? 0;
}

    public function report()
    {
        $this->session->set_userdata('top_menu', 'setup');
        $this->session->set_userdata('sub_menu', 'branch_expense/report');

        $data['title'] = 'Branch Expense Report';
        $data['current_staff'] = $this->getCurrentStaffInfo();
        
        // Fetch active categories
        $this->db->where('status', 1);
        $data['categories'] = $this->db->get('expense_categories')->result_array();
        
        // Pagination settings - 50 per page
        $per_page = 50;
        $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
        $offset = ($page - 1) * $per_page;
        
        // Get filter parameters
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        $category_filter = $this->input->get('category_filter');
        
        // Build query for expense list
        $this->db->select('branch_expense.*, expense_categories.category_name, 
                          CONCAT(staff.name, " ", staff.surname) as staff_name,
                          staff.employee_id as staff_employee_id,
                          staff.email as staff_email,
                          staff.role as staff_role');
        $this->db->from('branch_expense');
        $this->db->join('expense_categories', 'expense_categories.id = branch_expense.expense_categories_id', 'left');
        $this->db->join('staff', 'staff.id = branch_expense.created_by', 'left');
        $this->db->where('branch_expense.is_delete', 0);
        
        // Apply filters
        if (!empty($from_date)) {
            $this->db->where('branch_expense.expense_date >=', date('Y-m-d', strtotime($from_date)));
        }
        if (!empty($to_date)) {
            $this->db->where('branch_expense.expense_date <=', date('Y-m-d', strtotime($to_date)));
        }
        if (!empty($category_filter)) {
            $this->db->where('branch_expense.expense_categories_id', $category_filter);
        }
        
        // Get total count for pagination
        $total_rows = $this->db->count_all_results('', false);
        
        // Get paginated results - 50 per page, latest first
        $this->db->order_by('branch_expense.expense_date', 'DESC');
        $this->db->order_by('branch_expense.created_at', 'DESC');
        $this->db->limit($per_page, $offset);
        $query = $this->db->get();
        $data['expense_list'] = $query->result_array();
        
        // Calculate total expenses (only approved)
        $this->db->select('SUM(branch_expense.expense_amount) as total');
        $this->db->from('branch_expense');
        $this->db->where('branch_expense.is_delete', 0);
        $this->db->where('branch_expense.status', 'approved');
        if (!empty($from_date)) {
            $this->db->where('branch_expense.expense_date >=', date('Y-m-d', strtotime($from_date)));
        }
        if (!empty($to_date)) {
            $this->db->where('branch_expense.expense_date <=', date('Y-m-d', strtotime($to_date)));
        }
        if (!empty($category_filter)) {
            $this->db->where('branch_expense.expense_categories_id', $category_filter);
        }
        $total_query = $this->db->get();
        $total_result = $total_query->row();
        $data['total_expenses'] = $total_result->total ?? 0;
        $data['total_records'] = $total_rows;
        
        // Calculate filtered total with sub-items
        $this->db->select('branch_expense.id, branch_expense.expense_amount');
        $this->db->from('branch_expense');
        $this->db->where('branch_expense.is_delete', 0);
        $this->db->where('branch_expense.status', 'approved');
        if (!empty($from_date)) {
            $this->db->where('branch_expense.expense_date >=', date('Y-m-d', strtotime($from_date)));
        }
        if (!empty($to_date)) {
            $this->db->where('branch_expense.expense_date <=', date('Y-m-d', strtotime($to_date)));
        }
        if (!empty($category_filter)) {
            $this->db->where('branch_expense.expense_categories_id', $category_filter);
        }
        $all_expenses_query = $this->db->get();
        $all_expenses = $all_expenses_query->result_array();

        $filtered_total_with_subitems = 0;
        foreach ($all_expenses as $exp) {
            $parent_amt = floatval($exp['expense_amount'] ?? 0);
            
            $this->db->select('SUM(expense_amount) as sub_total');
            $this->db->where('branch_expense_id', $exp['id']);
            $sub_result = $this->db->get('additional_branch_expense')->row();
            $sub_total = $sub_result->sub_total ?? 0;
            
            $filtered_total_with_subitems += ($parent_amt + $sub_total);
        }
        $data['filtered_total_with_subitems'] = $filtered_total_with_subitems;
        
        // Calculate total with sub-items for all records
        $this->db->select('branch_expense.id, branch_expense.expense_amount');
        $this->db->from('branch_expense');
        $this->db->where('branch_expense.is_delete', 0);
        $this->db->where('branch_expense.status', 'approved');
        $all_expenses_unfiltered = $this->db->get()->result_array();
        
        $total_with_subitems = 0;
        foreach ($all_expenses_unfiltered as $exp) {
            $parent_amt = floatval($exp['expense_amount'] ?? 0);
            
            $this->db->select('SUM(expense_amount) as sub_total');
            $this->db->where('branch_expense_id', $exp['id']);
            $sub_result = $this->db->get('additional_branch_expense')->row();
            $sub_total = $sub_result->sub_total ?? 0;
            
            $total_with_subitems += ($parent_amt + $sub_total);
        }
        $data['total_expenses_with_subitems'] = $total_with_subitems;
        
        // Get this month's expenses (only approved)
        $this->db->select('SUM(branch_expense.expense_amount) as total');
        $this->db->from('branch_expense');
        $this->db->where('branch_expense.is_delete', 0);
        $this->db->where('branch_expense.status', 'approved');
        $this->db->where('MONTH(branch_expense.expense_date)', date('m'));
        $this->db->where('YEAR(branch_expense.expense_date)', date('Y'));
        if (!empty($category_filter)) {
            $this->db->where('branch_expense.expense_categories_id', $category_filter);
        }
        $month_query = $this->db->get();
        $month_result = $month_query->row();
        $data['this_month_expenses'] = $month_result->total ?? 0;
        
        // Build pagination data
        $total_pages = ceil($total_rows / $per_page);
        $base_url = base_url('admin/branch_expense/report');
        $query_string = '';
        if (!empty($from_date)) {
            $query_string .= '&from_date=' . $from_date;
        }
        if (!empty($to_date)) {
            $query_string .= '&to_date=' . $to_date;
        }
        if (!empty($category_filter)) {
            $query_string .= '&category_filter=' . $category_filter;
        }
        
        $data['pagination'] = array(
            'current_page' => $page,
            'per_page' => $per_page,
            'total_rows' => $total_rows,
            'total_pages' => $total_pages,
            'base_url' => $base_url,
            'query_string' => $query_string
        );

        $this->load->view('layout/header', $data);
        $this->load->view('staff/branch_expense_report', $data);
        $this->load->view('layout/footer', $data);
    }

    public function export_excel()
    {
        if (ob_get_length()) ob_clean();

        $from_date       = $this->input->get('from_date');
        $to_date         = $this->input->get('to_date');
        $category_filter = $this->input->get('category_filter');

        $this->db->select('branch_expense.*, expense_categories.category_name, 
                          CONCAT(staff.name, " ", IFNULL(staff.surname, "")) as staff_name,
                          staff.employee_id as staff_employee_id');
        $this->db->from('branch_expense');
        $this->db->join('expense_categories', 'expense_categories.id = branch_expense.expense_categories_id', 'left');
        $this->db->join('staff', 'staff.id = branch_expense.created_by', 'left');
        $this->db->where('branch_expense.is_delete', 0);
        $this->db->where('branch_expense.status', 'approved');

        if (!empty($from_date)) {
            $this->db->where('branch_expense.expense_date >=', date('Y-m-d', strtotime($from_date)));
        }
        if (!empty($to_date)) {
            $this->db->where('branch_expense.expense_date <=', date('Y-m-d', strtotime($to_date)));
        }
        if (!empty($category_filter)) {
            $this->db->where('branch_expense.expense_categories_id', $category_filter);
        }

        $this->db->order_by('branch_expense.expense_date', 'DESC');
        $query = $this->db->get();
        $expenses = $query->result_array();

        if (!empty($from_date) && !empty($to_date)) {
            $filter_date_text = date('d-M-Y', strtotime($from_date)) . ' to ' . date('d-M-Y', strtotime($to_date));
        } elseif (!empty($from_date)) {
            $filter_date_text = 'From ' . date('d-M-Y', strtotime($from_date));
        } elseif (!empty($to_date)) {
            $filter_date_text = 'Until ' . date('d-M-Y', strtotime($to_date));
        } else {
            $filter_date_text = 'All Time';
        }

        $date_range = '';
        if (!empty($from_date) && !empty($to_date)) {
            $date_range = '_' . date('d-M-Y', strtotime($from_date)) . '_to_' . date('d-M-Y', strtotime($to_date));
        } elseif (!empty($from_date)) {
            $date_range = '_from_' . date('d-M-Y', strtotime($from_date));
        } elseif (!empty($to_date)) {
            $date_range = '_until_' . date('d-M-Y', strtotime($to_date));
        }
        $filename = 'Branch_Expense_Report' . $date_range . '.xls';

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
        echo '<head><meta charset="UTF-8"></head>';
        echo '<body>';
        echo '<table border="1">';
        
        echo '<tr><th colspan="6" style="font-size:16px; font-weight:bold; background-color:#1a252f; color:#ffffff; height:35px; align-content:center;">Medimine Diagnostic & Consultation Center (Arshinagar)</th></tr>';
        echo '<tr><td colspan="6" style="font-weight:bold; background-color:#f4f6f7;">Expense Period: <span style="font-weight:normal;">' . $filter_date_text . '</span></td></tr>';
        echo '<tr><td colspan="6" style="font-weight:bold; background-color:#f4f6f7;">Generated On: <span style="font-weight:normal;">' . date('d-M-Y h:i A') . '</span></td></tr>';
        echo '<tr><td colspan="6"></td></tr>';

        echo '<tr style="background-color:#2c3e50; color:#ffffff; font-weight:bold;">';
        echo '<th>SL</th><th>Title / Item Name</th><th>Category</th><th>Amount (BDT)</th><th>Expense Date</th><th>Created By</th>';
        echo '</tr>';

        $grand_total = 0;
        $sl = 1;
        $rows_rendered = 0;

        if (!empty($expenses)) {
            foreach ($expenses as $expense) {
                $sub_items = $this->db->select('id, branch_expense_id, item_name, expense_amount, documents, created_at')
                                      ->get_where('additional_branch_expense', array('branch_expense_id' => $expense['id']))
                                      ->result_array();

                $base_amount = floatval($expense['expense_amount'] ?? 0);

                if ($base_amount > 0) {
                    $grand_total += $base_amount;
                    $rows_rendered++;

                    echo '<tr>';
                    echo '<td style="text-align:center;">' . $sl++ . '</td>';
                    echo '<td>' . htmlspecialchars($expense['title'] ?? 'Untitled') . '</td>';
                    echo '<td>' . htmlspecialchars($expense['category_name'] ?? '') . '</td>';
                    echo '<td style="text-align:right;">' . number_format($base_amount, 2) . '</td>';
                    echo '<td style="text-align:center;">' . date('d-M-Y', strtotime($expense['expense_date'])) . '</td>';
                    echo '<td>' . htmlspecialchars($expense['staff_name'] ?? 'System') . ' (ID: ' . ($expense['created_by'] ?? 'N/A') . ')</td>';
                    echo '</tr>';
                }

                if (!empty($sub_items)) {
                    foreach ($sub_items as $sub) {
                        $sub_amount = floatval($sub['expense_amount'] ?? 0);

                        if ($sub_amount > 0) {
                            $grand_total += $sub_amount;
                            $rows_rendered++;

                            $item_title = !empty($sub['item_name']) ? $sub['item_name'] : 'Custom Item';

                            echo '<tr>';
                            echo '<td style="text-align:center;">' . $sl++ . '</td>';
                            echo '<td>' . htmlspecialchars($item_title) . '</td>';
                            echo '<td></td>';
                            echo '<td style="text-align:right;">' . number_format($sub_amount, 2) . '</td>';
                            echo '<td style="text-align:center;">' . date('d-M-Y', strtotime($expense['expense_date'])) . '</td>';
                            echo '<td>' . htmlspecialchars($expense['staff_name'] ?? 'System') . ' (ID: ' . ($expense['created_by'] ?? 'N/A') . ')</td>';
                            echo '</tr>';
                        }
                    }
                }
            }
        }

        if ($rows_rendered === 0) {
            echo '<tr><td colspan="6" style="text-align:center; color:#e74c3c;">No approved expense records found for the selected filter range.</td></tr>';
        }

        echo '<tr style="font-weight:bold; background-color:#e8f8f5;">';
        echo '<td colspan="3" style="text-align:right;">GRAND TOTAL</td>';
        echo '<td style="text-align:right; color:#27ae60; font-size:13px;">BDT ' . number_format($grand_total, 2) . '</td>';
        echo '<td colspan="2"></td>';
        echo '</tr>';

        echo '</table>';
        echo '</body>';
        echo '</html>';
        exit;
    }

    public function getRecentActivities()
    {
        if (!$this->db->table_exists('activity_logs')) {
            return array();
        }
        
        $this->db->select('activity_logs.*, 
                          CONCAT(staff.name, " ", staff.surname) as staff_full_name,
                          staff.employee_id as staff_employee_id,
                          staff.email as staff_email,
                          staff.role as staff_role,
                          staff.image as staff_image');
        $this->db->from('activity_logs');
        $this->db->join('staff', 'staff.id = activity_logs.performed_by', 'left');
        $this->db->where('activity_logs.module', 'branch_expense');
        $this->db->order_by('activity_logs.performed_at', 'DESC');
        $this->db->limit(10);
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    public function get_expense_details($id)
    {
        if (ob_get_length()) ob_clean();

        header('Content-Type: application/json');
        
        if (!$this->rbac->hasPrivilege('branch_expense', 'can_view')) {
            echo json_encode(array('status' => 'error', 'message' => 'Access denied'));
            return;
        }

        try {
            $this->db->select('
                branch_expense.*, 
                expense_categories.category_name,
                CONCAT(staff.name, " ", IFNULL(staff.surname, "")) as staff_name,
                staff.employee_id as staff_employee_id,
                staff.role as staff_role,
                staff.email as staff_email
            ');
            $this->db->from('branch_expense');
            $this->db->join('expense_categories', 'expense_categories.id = branch_expense.expense_categories_id', 'left');
            $this->db->join('staff', 'staff.id = branch_expense.created_by', 'left');
            $this->db->where('branch_expense.id', $id);
            $this->db->where('branch_expense.is_delete', 0);
            $query = $this->db->get();
            $expense = $query->row_array();
            
            if ($expense) {
                $sub_items = $this->db->get_where('additional_branch_expense', array('branch_expense_id' => $id))->result_array();
                
                $sub_total = 0;
                foreach ($sub_items as $item) {
                    $sub_total += floatval($item['expense_amount']);
                }
                
                echo json_encode(array(
                    'status' => 'success',
                    'expense' => $expense,
                    'sub_items' => $sub_items,
                    'sub_total' => $sub_total
                ));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Record not found'));
            }
        } catch (Exception $e) {
            echo json_encode(array('status' => 'error', 'message' => 'Error: ' . $e->getMessage()));
        }
    }

    public function save()
    {
        try {
            $id = $this->input->post('id');
            $is_edit = !empty($id);

            $this->form_validation->set_rules('title', 'Title', 'trim|max_length[255]');
            $this->form_validation->set_rules('expense_amount', 'Amount', 'trim|numeric');
            $this->form_validation->set_rules('expense_date', 'Date', 'trim');
            $this->form_validation->set_rules('expense_categories_id', 'Category', 'trim|numeric');
            $this->form_validation->set_rules('description', 'Description', 'trim');

            if ($this->form_validation->run() == FALSE) {
                $errors = $this->form_validation->error_array();
                echo json_encode(array('status' => 'fail', 'error' => $errors, 'message' => 'Please fix the validation errors'));
                return;
            }

            $upload_path = './uploads/expense_documents/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, TRUE);
            }

            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx|xlsx|xls|txt|gif';
            $config['max_size'] = 5120;
            $config['encrypt_name'] = TRUE;

            $this->upload->initialize($config);

            $old_data = null;
            if ($is_edit) {
                $old_data = $this->db->get_where('branch_expense', array('id' => $id))->row_array();
                if (!$old_data) {
                    echo json_encode(array('status' => 'fail', 'message' => 'Record not found for editing'));
                    return;
                }
            }

            $parent_document = NULL;
            if (isset($_FILES['parent_document']) && !empty($_FILES['parent_document']['name'])) {
                if ($this->upload->do_upload('parent_document')) {
                    $upload_data = $this->upload->data();
                    $parent_document = $upload_data['file_name'];
                    
                    if ($is_edit && $old_data && !empty($old_data['documents'])) {
                        $old_file_path = $upload_path . $old_data['documents'];
                        if (file_exists($old_file_path)) {
                            unlink($old_file_path);
                        }
                    }
                }
            }

            $staff_id = $this->getCurrentStaffId();
            
            if ($staff_id == 0) {
                $admin_session = $this->session->userdata('admin');
                if ($admin_session && isset($admin_session['id'])) {
                    $staff_id = $admin_session['id'];
                }
            }
            
            $staff_data = $this->getStaffDetails($staff_id);
            
            if (!$staff_data) {
                $staff_data = array(
                    'name' => 'System',
                    'surname' => '',
                    'role' => 'Admin',
                    'employee_id' => 'SYS001'
                );
            }
            
            $username = isset($staff_data['name']) ? $staff_data['name'] . ' ' . ($staff_data['surname'] ?? '') : 'System';
            $user_role = isset($staff_data['role']) ? $staff_data['role'] : 'Admin';
            $employee_id = isset($staff_data['employee_id']) ? $staff_data['employee_id'] : 'N/A';

            $admin_session = $this->session->userdata('admin');
            $branch_id = isset($admin_session['branch_id']) ? $admin_session['branch_id'] : 1;

            $expense_date = $this->input->post('expense_date');
            if (!empty($expense_date)) {
                $expense_date = date('Y-m-d', strtotime($expense_date));
            } else {
                $expense_date = date('Y-m-d');
            }

            $category_id = $this->input->post('expense_categories_id');
            if (empty($category_id)) {
                $category_id = null;
            }

            $parent_data = array(
                'expense_categories_id' => $category_id,
                'title' => $this->input->post('title') ?: null,
                'description' => $this->input->post('description') ?: null,
                'expense_amount' => $this->input->post('expense_amount') ?: 0,
                'expense_date' => $expense_date,
                'payment_method' => $this->input->post('payment_method'),
                'created_by' => $staff_id,
                'branch_id' => $branch_id,
                'is_delete' => 0,
                'status' => 'pending'
            );

            if ($parent_document) {
                $parent_data['documents'] = $parent_document;
            }

            $this->db->trans_begin();

            if ($is_edit) {
                unset($parent_data['created_by']);
                unset($parent_data['branch_id']);
                unset($parent_data['status']);
                
                $this->db->where('id', $id);
                $update_result = $this->db->update('branch_expense', $parent_data);
                if (!$update_result) {
                    $error = $this->db->error();
                    throw new Exception('Failed to update expense record: ' . $error['message']);
                }
                $parent_id = $id;
                $action = 'updated';
                $summary = "Updated Branch Expense: " . ($parent_data['title'] ?? 'Untitled') . " by Staff ID: " . $staff_id;
            } else {
                $insert_result = $this->db->insert('branch_expense', $parent_data);
                if (!$insert_result) {
                    $error = $this->db->error();
                    throw new Exception('Failed to insert expense record: ' . $error['message']);
                }
                $parent_id = $this->db->insert_id();
                $action = 'created';
                $summary = "Created New Branch Expense: " . ($parent_data['title'] ?? 'Untitled') . " by Staff ID: " . $staff_id;
            }

            $item_names = $this->input->post('item_name');
            $item_amounts = $this->input->post('item_amount');
            $existing_item_ids = $this->input->post('item_id');

            if ($is_edit) {
                $old_sub_items = $this->db->select('*')->get_where('additional_branch_expense', array('branch_expense_id' => $id))->result_array();
                foreach ($old_sub_items as $item) {
                    if (!in_array($item['id'], $existing_item_ids ?: [])) {
                        if ($item['documents'] && file_exists($upload_path . $item['documents'])) {
                            unlink($upload_path . $item['documents']);
                        }
                        $this->db->where('id', $item['id'])->delete('additional_branch_expense');
                    }
                }
            }

            if (!empty($item_names) && is_array($item_names)) {
                foreach ($item_names as $index => $item_name) {
                    if (trim($item_name) === '') continue;

                    $sub_doc = NULL;
                    if (isset($_FILES['sub_document']['name'][$index]) && !empty($_FILES['sub_document']['name'][$index])) {
                        $_FILES['temp_file']['name'] = $_FILES['sub_document']['name'][$index];
                        $_FILES['temp_file']['type'] = $_FILES['sub_document']['type'][$index];
                        $_FILES['temp_file']['tmp_name'] = $_FILES['sub_document']['tmp_name'][$index];
                        $_FILES['temp_file']['error'] = $_FILES['sub_document']['error'][$index];
                        $_FILES['temp_file']['size'] = $_FILES['sub_document']['size'][$index];

                        $this->upload->initialize($config);
                        if ($this->upload->do_upload('temp_file')) {
                            $sub_upload_data = $this->upload->data();
                            $sub_doc = $sub_upload_data['file_name'];
                        }
                    }

                    $child_data = array(
                        'branch_expense_id' => $parent_id,
                        'item_name' => $item_name,
                        'expense_amount' => isset($item_amounts[$index]) && !empty($item_amounts[$index]) ? $item_amounts[$index] : 0,
                        'documents' => $sub_doc
                    );

                    if (!empty($existing_item_ids[$index])) {
                        $this->db->where('id', $existing_item_ids[$index]);
                        $this->db->update('additional_branch_expense', $child_data);
                    } else {
                        $this->db->insert('additional_branch_expense', $child_data);
                    }
                }
            }

            $this->logActivity(
                $parent_id,
                $action,
                $staff_id,
                $username,
                $user_role,
                $employee_id,
                $old_data,
                $parent_data,
                array(),
                $summary
            );

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                throw new Exception('Transaction failed');
            } else {
                $this->db->trans_commit();
                echo json_encode(array(
                    'status' => 'success', 
                    'message' => $is_edit ? 'Expense updated successfully' : 'Expense saved successfully',
                    'expense_id' => $parent_id,
                    'created_by' => $staff_id
                ));
            }

        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode(array(
                'status' => 'fail', 
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    private function logActivity($module_id, $action, $staff_id, $username, $role, $employee_id, $old_data, $new_data, $changes, $summary)
    {
        if (!$this->db->table_exists('activity_logs')) {
            $this->createActivityLogsTable();
        }
        
        $log_data = array(
            'module' => 'branch_expense',
            'module_id' => $module_id,
            'action' => $action,
            'performed_by' => $staff_id,
            'performed_by_name' => $username,
            'performed_by_role' => $role,
            'performed_by_employee_id' => $employee_id,
            'performed_at' => date('Y-m-d H:i:s'),
            'ip_address' => $this->input->ip_address(),
            'user_agent' => $this->input->user_agent(),
            'old_data' => $old_data ? json_encode($old_data) : null,
            'new_data' => $new_data ? json_encode($new_data) : null,
            'changes' => json_encode($changes),
            'summary' => $summary
        );
        
        $this->db->insert('activity_logs', $log_data);
        return $this->db->insert_id();
    }

    private function createActivityLogsTable()
    {
        $sql = "CREATE TABLE IF NOT EXISTS `activity_logs` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `module` VARCHAR(50) NOT NULL,
            `module_id` INT NOT NULL,
            `action` VARCHAR(50) NOT NULL,
            `performed_by` INT UNSIGNED NOT NULL,
            `performed_by_name` VARCHAR(255) NULL,
            `performed_by_role` VARCHAR(50) NULL,
            `performed_by_employee_id` VARCHAR(50) NULL,
            `performed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `ip_address` VARCHAR(45) NULL,
            `user_agent` VARCHAR(255) NULL,
            `old_data` TEXT NULL,
            `new_data` TEXT NULL,
            `changes` TEXT NULL,
            `summary` TEXT NULL,
            PRIMARY KEY (`id`),
            INDEX `idx_module` (`module`, `module_id`),
            INDEX `idx_action` (`action`),
            INDEX `idx_performed_by` (`performed_by`),
            INDEX `idx_performed_at` (`performed_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        
        $this->db->query($sql);
    }

    public function get_expense_data($id)
    {
        header('Content-Type: application/json');
        
        if (!$this->rbac->hasPrivilege('branch_expense', 'can_view')) {
            echo json_encode(array('status' => 'error', 'message' => 'Access denied'));
            return;
        }

        $this->db->select('branch_expense.*, 
                          expense_categories.category_name,
                          CONCAT(staff.name, " ", staff.surname) as staff_name,
                          staff.employee_id as staff_employee_id,
                          staff.role as staff_role');
        $this->db->from('branch_expense');
        $this->db->join('expense_categories', 'expense_categories.id = branch_expense.expense_categories_id', 'left');
        $this->db->join('staff', 'staff.id = branch_expense.created_by', 'left');
        $this->db->where('branch_expense.id', $id);
        $this->db->where('branch_expense.is_delete', 0);
        $expense = $this->db->get()->row_array();
        
        if ($expense) {
            $sub_items = $this->db->get_where('additional_branch_expense', array('branch_expense_id' => $id))->result_array();
            echo json_encode(array('status' => 'success', 'expense' => $expense, 'sub_items' => $sub_items));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Record not found'));
        }
    }

    public function get_activities($id)
    {
        header('Content-Type: application/json');
        
        if (!$this->db->table_exists('activity_logs')) {
            echo json_encode(array('status' => 'success', 'activities' => array()));
            return;
        }
        
        try {
            $this->db->select('activity_logs.*, 
                              CONCAT(staff.name, " ", staff.surname) as staff_full_name,
                              staff.employee_id as staff_employee_id,
                              staff.role as staff_role,
                              staff.image as staff_image');
            $this->db->from('activity_logs');
            $this->db->join('staff', 'staff.id = activity_logs.performed_by', 'left');
            $this->db->where('activity_logs.module', 'branch_expense');
            $this->db->where('activity_logs.module_id', $id);
            $this->db->order_by('activity_logs.performed_at', 'DESC');
            $query = $this->db->get();
            
            if ($query && $query->num_rows() > 0) {
                echo json_encode(array('status' => 'success', 'activities' => $query->result_array()));
            } else {
                echo json_encode(array('status' => 'success', 'activities' => array()));
            }
        } catch (Exception $e) {
            echo json_encode(array('status' => 'error', 'message' => $e->getMessage()));
        }
    }

    public function view_activities()
    {
        if (!$this->rbac->hasPrivilege('branch_expense', 'can_view')) {
            access_denied();
        }
        
        $data['title'] = 'Branch Expense Activities';
        $data['current_staff'] = $this->getCurrentStaffInfo();
        
        if ($this->db->table_exists('activity_logs')) {
            $this->db->select('activity_logs.*, 
                              CONCAT(staff.name, " ", staff.surname) as staff_full_name,
                              staff.employee_id as staff_employee_id,
                              staff.role as staff_role,
                              staff.image as staff_image');
            $this->db->from('activity_logs');
            $this->db->join('staff', 'staff.id = activity_logs.performed_by', 'left');
            $this->db->where('activity_logs.module', 'branch_expense');
            $this->db->order_by('activity_logs.performed_at', 'DESC');
            $query = $this->db->get();
            $data['all_activities'] = $query ? $query->result_array() : array();
        } else {
            $data['all_activities'] = array();
        }
        
        $this->load->view('layout/header', $data);
        $this->load->view('staff/branch_expense_activities', $data);
        $this->load->view('layout/footer', $data);
    }

    public function delete($id)
    {
        if (!$this->rbac->hasPrivilege('branch_expense', 'can_delete')) {
            $this->session->set_flashdata('error', 'Access denied');
            redirect('admin/branch_expense');
        }

        $staff_id = $this->getCurrentStaffId();
        
        if ($staff_id == 0) {
            $admin_session = $this->session->userdata('admin');
            if ($admin_session && isset($admin_session['id'])) {
                $staff_id = $admin_session['id'];
            }
        }
        
        $staff_data = $this->getStaffDetails($staff_id);
        
        if (!$staff_data) {
            $staff_data = array(
                'name' => 'System',
                'surname' => '',
                'role' => 'Admin',
                'employee_id' => 'SYS001'
            );
        }
        
        $username = isset($staff_data['name']) ? $staff_data['name'] . ' ' . ($staff_data['surname'] ?? '') : 'System';
        $user_role = isset($staff_data['role']) ? $staff_data['role'] : 'Admin';
        $employee_id = isset($staff_data['employee_id']) ? $staff_data['employee_id'] : 'N/A';

        $this->db->select('branch_expense.*, 
                          expense_categories.category_name,
                          CONCAT(staff.name, " ", staff.surname) as created_by_name,
                          staff.employee_id as created_by_employee_id');
        $this->db->from('branch_expense');
        $this->db->join('expense_categories', 'expense_categories.id = branch_expense.expense_categories_id', 'left');
        $this->db->join('staff', 'staff.id = branch_expense.created_by', 'left');
        $this->db->where('branch_expense.id', $id);
        $expense_data = $this->db->get()->row_array();
        
        if (!$expense_data) {
            $this->session->set_flashdata('error', 'Expense record not found');
            redirect('admin/branch_expense');
        }

        $this->db->where('id', $id)->update('branch_expense', array('is_delete' => 1));

        $summary = "DELETED Branch Expense: " . ($expense_data['title'] ?? 'Untitled') . " (ID: " . $id . ") by Staff ID: " . $staff_id . " (" . $username . ")";
        
        $this->logActivity(
            $id,
            'deleted',
            $staff_id,
            $username,
            $user_role,
            $employee_id,
            $expense_data,
            null,
            array(),
            $summary
        );

        $this->session->set_flashdata('success', 'Expense deleted successfully by ' . $username);
        redirect('admin/branch_expense');
    }

    // ============================================================
    // QUERY AND MESSAGING SYSTEM - UPDATED FOR BOTH SENDER/RECEIVER
    // ============================================================

    /**
     * Update expense status (approve/deny)
     */
    public function update_status()
    {
        if (!$this->rbac->hasPrivilege('branch_expense', 'can_edit')) {
            echo json_encode(['status' => 'error', 'message' => 'Access denied']);
            return;
        }

        $expense_id = $this->input->post('expense_id');
        $status = $this->input->post('status');
        $comment = $this->input->post('comment');

        if (!$expense_id || !$status) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
            return;
        }

        $expense = $this->db->get_where('branch_expense', ['id' => $expense_id])->row_array();
        if (!$expense) {
            echo json_encode(['status' => 'error', 'message' => 'Expense not found']);
            return;
        }

        $staff_id = $this->getCurrentStaffId();
        $staff_data = $this->getStaffDetails($staff_id);

        $this->db->trans_begin();

        try {
            $this->db->where('id', $expense_id);
            $this->db->update('branch_expense', ['status' => $status]);

            $username = $staff_data ? $staff_data['name'] . ' ' . ($staff_data['surname'] ?? '') : 'System';
            $role = $staff_data['role'] ?? 'Admin';
            $employee_id = $staff_data['employee_id'] ?? 'N/A';

            $this->logActivity(
                $expense_id,
                $status == 'approved' ? 'approved' : 'denied',
                $staff_id,
                $username,
                $role,
                $employee_id,
                $expense,
                ['status' => $status],
                ['comment' => $comment],
                ucfirst($status) . " Branch Expense: " . ($expense['title'] ?? 'Untitled') . " by " . $username . ($comment ? " - Comment: " . $comment : "")
            );

            $this->createNotification(
                $expense['created_by'],
                $staff_id,
                'branch_expense',
                $expense_id,
                'Your expense "' . ($expense['title'] ?? 'Untitled') . '" has been ' . $status . ($comment ? ": " . $comment : ""),
                'expense_' . $status
            );

            $this->db->trans_commit();
            echo json_encode(['status' => 'success', 'message' => 'Expense ' . $status . ' successfully']);

        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Send a query about an expense
     */
    public function send_query()
    {
        $expense_id = $this->input->post('expense_id');
        $message = $this->input->post('message');
        $receiver_id = $this->input->post('receiver_id');

        if (!$expense_id || !$message || !$receiver_id) {
            echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
            return;
        }

        $sender_id = $this->getCurrentStaffId();
        if (!$sender_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login to send query']);
            return;
        }

        if ($sender_id == $receiver_id) {
            echo json_encode(['status' => 'error', 'message' => 'You cannot send a message to yourself']);
            return;
        }

        $data = [
            'branch_expense_id' => $expense_id,
            'sender_id' => $sender_id,
            'receiver_id' => $receiver_id,
            'message' => $message,
            'status' => 'unseen',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('query', $data);
        $query_id = $this->db->insert_id();

        if ($query_id) {
            $sender_data = $this->getStaffDetails($sender_id);
            $sender_name = $sender_data ? $sender_data['name'] . ' ' . ($sender_data['surname'] ?? '') : 'Someone';
            
            $this->createNotification(
                $receiver_id,
                $sender_id,
                'query',
                $query_id,
                $sender_name . ' sent a query about an expense: ' . substr($message, 0, 50) . '...',
                'new_query'
            );
            
            echo json_encode(['status' => 'success', 'message' => 'Query sent successfully', 'query_id' => $query_id]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to send query']);
        }
    }

    /**
     * Get queries for an expense - FOR BOTH SENDER AND RECEIVER
     */
    public function get_queries($expense_id)
    {
        header('Content-Type: application/json');
        
        $staff_id = $this->getCurrentStaffId();
        
        if (!$staff_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login']);
            return;
        }
        
        $this->db->select('query.*, 
                           CONCAT(sender.name, " ", sender.surname) as sender_name,
                           CONCAT(receiver.name, " ", receiver.surname) as receiver_name,
                           sender.employee_id as sender_employee_id,
                           receiver.employee_id as receiver_employee_id,
                           sender.image as sender_image,
                           receiver.image as receiver_image');
        $this->db->from('query');
        $this->db->join('staff as sender', 'sender.id = query.sender_id', 'left');
        $this->db->join('staff as receiver', 'receiver.id = query.receiver_id', 'left');
        $this->db->where('query.branch_expense_id', $expense_id);
        $this->db->order_by('query.created_at', 'ASC');
        $queries = $this->db->get()->result_array();

        // Mark queries as seen for this staff (where this staff is the receiver)
        $this->db->where('branch_expense_id', $expense_id);
        $this->db->where('receiver_id', $staff_id);
        $this->db->where('status', 'unseen');
        $this->db->update('query', ['status' => 'seen', 'seen_time' => date('Y-m-d H:i:s')]);

        echo json_encode(['status' => 'success', 'queries' => $queries, 'staff_id' => $staff_id]);
    }

    /**
     * Get unread query count for current staff (both as sender and receiver) - PUBLIC API
     */
   public function get_unread_query_count()
{
    header('Content-Type: application/json');
    
    $staff_id = $this->getCurrentStaffId();
    if (!$staff_id) {
        echo json_encode(['status' => 'error', 'message' => 'Please login']);
        return;
    }
    
    // Count unread messages where staff is either sender or receiver
    $count = $this->getTotalUnreadQueryCount($staff_id);
    
    // Get count by expense
    $this->db->select('branch_expense_id, COUNT(*) as count');
    $this->db->from('query');
    $this->db->where('status', 'unseen');
    $this->db->group_start();
    $this->db->where('sender_id', $staff_id);
    $this->db->or_where('receiver_id', $staff_id);
    $this->db->group_end();
    $this->db->group_by('branch_expense_id');
    $result = $this->db->get()->result_array();
    
    $expense_counts = [];
    foreach ($result as $row) {
        $expense_counts[$row['branch_expense_id']] = $row['count'];
    }
    
    echo json_encode([
        'status' => 'success', 
        'count' => $count,
        'expense_counts' => $expense_counts
    ]);
}

    /**
     * Get all queries for staff (message page)
     */
    public function message()
    {
        $this->session->set_userdata('top_menu', 'setup');
        $this->session->set_userdata('sub_menu', 'branch_expense/message');

        $data['title'] = 'Expense Queries & Messages';
        $staff_info = $this->getCurrentStaffInfo();
        $data['current_staff'] = $staff_info;
        $staff_id = $staff_info['id'];
        $data['current_staff_id'] = $staff_id;

        $this->db->select('query.*, 
                           branch_expense.title as expense_title,
                           branch_expense.expense_amount,
                           branch_expense.expense_date,
                           branch_expense.status as expense_status,
                           CONCAT(sender.name, " ", sender.surname) as sender_name,
                           sender.employee_id as sender_employee_id,
                           sender.image as sender_image,
                           CONCAT(receiver.name, " ", receiver.surname) as receiver_name,
                           receiver.employee_id as receiver_employee_id,
                           receiver.image as receiver_image');
        $this->db->from('query');
        $this->db->join('branch_expense', 'branch_expense.id = query.branch_expense_id', 'left');
        $this->db->join('staff as sender', 'sender.id = query.sender_id', 'left');
        $this->db->join('staff as receiver', 'receiver.id = query.receiver_id', 'left');
        $this->db->where('query.sender_id', $staff_id);
        $this->db->or_where('query.receiver_id', $staff_id);
        $this->db->order_by('query.created_at', 'DESC');
        $queries = $this->db->get()->result_array();

        $grouped = [];
        foreach ($queries as $q) {
            $exp_id = $q['branch_expense_id'];
            if (!isset($grouped[$exp_id])) {
                $grouped[$exp_id] = [
                    'expense_title' => $q['expense_title'] ?? 'Untitled',
                    'expense_amount' => $q['expense_amount'] ?? 0,
                    'expense_date' => $q['expense_date'] ?? '',
                    'expense_status' => $q['expense_status'] ?? 'pending',
                    'queries' => [],
                    'has_unread' => false
                ];
            }
            
            $is_unread = ($q['receiver_id'] == $staff_id && $q['status'] == 'unseen');
            $q['is_unread'] = $is_unread;
            $q['is_from_me'] = ($q['sender_id'] == $staff_id);
            
            $grouped[$exp_id]['queries'][] = $q;
            if ($is_unread) {
                $grouped[$exp_id]['has_unread'] = true;
            }
        }
        $data['grouped_queries'] = $grouped;
        $data['unread_query_count'] = $this->getTotalUnreadQueryCount($staff_id);

        $this->load->view('layout/header', $data);
        $this->load->view('staff/branch_expense_message', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Get messages for a specific query (chat between two staff)
     */
    public function get_query_messages($query_id)
    {
        header('Content-Type: application/json');
        
        $staff_id = $this->getCurrentStaffId();
        
        if (!$staff_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login']);
            return;
        }
        
        $query = $this->db->get_where('query', ['id' => $query_id])->row_array();
        if (!$query) {
            echo json_encode(['status' => 'error', 'message' => 'Query not found']);
            return;
        }

        if ($query['sender_id'] != $staff_id && $query['receiver_id'] != $staff_id) {
            echo json_encode(['status' => 'error', 'message' => 'Access denied']);
            return;
        }

        if ($query['receiver_id'] == $staff_id && $query['status'] == 'unseen') {
            $this->db->where('id', $query_id);
            $this->db->update('query', ['status' => 'seen', 'seen_time' => date('Y-m-d H:i:s')]);
            $query['status'] = 'seen';
        }

        $this->db->select('query_replies.*, 
                           CONCAT(sender.name, " ", sender.surname) as sender_name,
                           sender.employee_id as sender_employee_id,
                           sender.image as sender_image,
                           CONCAT(receiver.name, " ", receiver.surname) as receiver_name,
                           receiver.employee_id as receiver_employee_id,
                           receiver.image as receiver_image');
        $this->db->from('query_replies');
        $this->db->join('staff as sender', 'sender.id = query_replies.sender_id', 'left');
        $this->db->join('staff as receiver', 'receiver.id = query_replies.receiver_id', 'left');
        $this->db->where('query_replies.query_id', $query_id);
        $this->db->order_by('query_replies.created_at', 'ASC');
        $replies = $this->db->get()->result_array();

        $this->db->where('query_id', $query_id);
        $this->db->where('receiver_id', $staff_id);
        $this->db->where('is_read', 0);
        $this->db->update('query_replies', ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')]);

        $has_unread_replies = false;
        foreach ($replies as $reply) {
            if ($reply['sender_id'] != $staff_id && $reply['is_read'] == 0) {
                $has_unread_replies = true;
                break;
            }
        }

        if (!$has_unread_replies) {
            $this->db->where('id', $query_id);
            $this->db->update('query', ['status' => 'seen']);
        }

        echo json_encode([
            'status' => 'success',
            'query' => $query,
            'replies' => $replies,
            'staff_id' => $staff_id
        ]);
    }

    /**
     * Send a reply to a query
     */
    public function send_reply()
    {
        $query_id = $this->input->post('query_id');
        $message = $this->input->post('message');

        if (!$query_id || !$message) {
            echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
            return;
        }

        $sender_id = $this->getCurrentStaffId();
        if (!$sender_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login to send message']);
            return;
        }

        $query = $this->db->get_where('query', ['id' => $query_id])->row_array();
        if (!$query) {
            echo json_encode(['status' => 'error', 'message' => 'Query not found']);
            return;
        }

        $receiver_id = ($sender_id == $query['sender_id']) ? $query['receiver_id'] : $query['sender_id'];

        if ($sender_id == $receiver_id) {
            echo json_encode(['status' => 'error', 'message' => 'You cannot reply to yourself']);
            return;
        }

        $data = [
            'query_id' => $query_id,
            'sender_id' => $sender_id,
            'receiver_id' => $receiver_id,
            'message' => $message,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('query_replies', $data);
        $reply_id = $this->db->insert_id();

        if ($reply_id) {
            $this->db->where('id', $query_id);
            $this->db->update('query', ['status' => 'unseen']);
            
            $sender_data = $this->getStaffDetails($sender_id);
            $sender_name = $sender_data ? $sender_data['name'] . ' ' . ($sender_data['surname'] ?? '') : 'Someone';
            
            $this->createNotification(
                $receiver_id,
                $sender_id,
                'query_reply',
                $reply_id,
                $sender_name . ' replied to your query: ' . substr($message, 0, 50) . '...',
                'query_reply'
            );
            
            echo json_encode(['status' => 'success', 'message' => 'Reply sent successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to send reply']);
        }
    }

    /**
     * Mark all queries for an expense as seen
     */
    public function mark_queries_seen($expense_id)
    {
        header('Content-Type: application/json');
        
        $staff_id = $this->getCurrentStaffId();
        if (!$staff_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login']);
            return;
        }
        
        $this->db->where('branch_expense_id', $expense_id);
        $this->db->where('receiver_id', $staff_id);
        $this->db->where('status', 'unseen');
        $this->db->update('query', ['status' => 'seen', 'seen_time' => date('Y-m-d H:i:s')]);
        
        echo json_encode(['status' => 'success']);
    }

    /**
     * Get the latest query ID for an expense
     */
    public function get_latest_query_id($expense_id)
    {
        header('Content-Type: application/json');
        
        $staff_id = $this->getCurrentStaffId();
        if (!$staff_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login']);
            return;
        }
        
        $this->db->select('id');
        $this->db->from('query');
        $this->db->where('branch_expense_id', $expense_id);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(1);
        $result = $this->db->get()->row_array();
        
        if ($result) {
            echo json_encode(['status' => 'success', 'query_id' => $result['id']]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No query found']);
        }
    }

    /**
     * Create notification for staff
     */
    private function createNotification($user_id, $from_id, $module, $module_id, $message, $type)
    {
        if (!$this->db->table_exists('notifications')) {
            $this->createNotificationsTable();
        }

        $data = [
            'user_id' => $user_id,
            'from_id' => $from_id,
            'module' => $module,
            'module_id' => $module_id,
            'message' => $message,
            'type' => $type,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('notifications', $data);
    }

    private function createNotificationsTable()
    {
        $sql = "CREATE TABLE IF NOT EXISTS `notifications` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) NOT NULL,
            `from_id` int(11) NOT NULL,
            `module` varchar(50) NOT NULL,
            `module_id` int(11) NOT NULL,
            `message` text NOT NULL,
            `type` varchar(50) NOT NULL,
            `is_read` tinyint(1) DEFAULT 0,
            `created_at` datetime NOT NULL,
            PRIMARY KEY (`id`),
            KEY `user_id` (`user_id`),
            KEY `module` (`module`,`module_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
        $this->db->query($sql);
    }

/**
 * Get the last message sender for an expense
 */
/**
 * Get the last message sender for an expense (to determine who to reply to)
 */
public function get_last_message_sender($expense_id)
{
    header('Content-Type: application/json');
    
    $staff_id = $this->getCurrentStaffId();
    if (!$staff_id) {
        echo json_encode(['status' => 'error', 'message' => 'Please login']);
        return;
    }
    
    // Get the last query for this expense
    $this->db->select('query.*, 
                       CONCAT(sender.name, " ", sender.surname) as sender_name,
                       CONCAT(receiver.name, " ", receiver.surname) as receiver_name');
    $this->db->from('query');
    $this->db->join('staff as sender', 'sender.id = query.sender_id', 'left');
    $this->db->join('staff as receiver', 'receiver.id = query.receiver_id', 'left');
    $this->db->where('query.branch_expense_id', $expense_id);
    $this->db->order_by('query.created_at', 'DESC');
    $this->db->limit(1);
    $result = $this->db->get()->row_array();
    
    if ($result) {
        // Determine the other participant (not the current user)
        if ($result['sender_id'] == $staff_id) {
            // Last message was sent by current user, so receiver is the other person
            $other_participant_id = $result['receiver_id'];
            $other_participant_name = $result['receiver_name'];
        } else {
            // Last message was sent by someone else, so receiver is that sender
            $other_participant_id = $result['sender_id'];
            $other_participant_name = $result['sender_name'];
        }
        
        echo json_encode([
            'status' => 'success',
            'receiver_id' => $other_participant_id,
            'receiver_name' => $other_participant_name,
            'last_message' => $result,
            'is_from_me' => ($result['sender_id'] == $staff_id)
        ]);
    } else {
        // No messages yet, fallback to expense submitter
        $this->db->select('branch_expense.*, CONCAT(staff.name, " ", staff.surname) as staff_name');
        $this->db->from('branch_expense');
        $this->db->join('staff', 'staff.id = branch_expense.created_by', 'left');
        $this->db->where('branch_expense.id', $expense_id);
        $expense = $this->db->get()->row_array();
        
        if ($expense && $expense['created_by'] && $expense['created_by'] != $staff_id) {
            echo json_encode([
                'status' => 'success',
                'receiver_id' => $expense['created_by'],
                'receiver_name' => $expense['staff_name'] ?? 'Expense Submitter',
                'last_message' => null,
                'is_from_me' => false
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'No receiver found. You are the only participant.'
            ]);
        }
    }
}

}