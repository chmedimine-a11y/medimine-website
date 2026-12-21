<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Corporate_expense_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function getCategoryOptions()
    {
        $this->db->where('status', 1);
        $categories = $this->db->get('corporate_expense_category')->result_array();
        
        $options = array();
        foreach ($categories as $cat) {
            $options[$cat['id']] = $cat['category_name'];
        }
        return $options;
    }

    public function getAllExpenses($filters = array(), $limit = null, $offset = null)
    {
        $this->db->select('corporate_expense.*, 
                          corporate_expense_category.category_name,
                          CONCAT(staff.name, " ", staff.surname) as staff_name,
                          staff.employee_id as staff_employee_id,
                          staff.email as staff_email,
                          staff.role as staff_role');
        $this->db->from('corporate_expense');
        $this->db->join('corporate_expense_category', 'corporate_expense_category.id = corporate_expense.corporate_category_id', 'left');
        $this->db->join('staff', 'staff.id = corporate_expense.created_by', 'left');
        $this->db->where('corporate_expense.is_delete', 0);
        
        if (!empty($filters['from_date'])) {
            $this->db->where('corporate_expense.expense_date >=', date('Y-m-d', strtotime($filters['from_date'])));
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('corporate_expense.expense_date <=', date('Y-m-d', strtotime($filters['to_date'])));
        }
        if (!empty($filters['category_filter'])) {
            $this->db->where('corporate_expense.corporate_category_id', $filters['category_filter']);
        }
        if (!empty($filters['search'])) {
            $this->db->like('corporate_expense.title', $filters['search']);
        }
        
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        
        $this->db->order_by('corporate_expense.expense_date', 'DESC');
        $this->db->order_by('corporate_expense.created_at', 'DESC');
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    public function getExpenseById($id)
    {
        $this->db->select('corporate_expense.*, 
                          corporate_expense_category.category_name,
                          CONCAT(staff.name, " ", staff.surname) as staff_name,
                          staff.employee_id as staff_employee_id,
                          staff.role as staff_role');
        $this->db->from('corporate_expense');
        $this->db->join('corporate_expense_category', 'corporate_expense_category.id = corporate_expense.corporate_category_id', 'left');
        $this->db->join('staff', 'staff.id = corporate_expense.created_by', 'left');
        $this->db->where('corporate_expense.id', $id);
        $this->db->where('corporate_expense.is_delete', 0);
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->row_array();
        }
        return null;
    }

    public function getExpenseDetails($id)
    {
        $this->db->select('corporate_expense.*, 
                          corporate_expense_category.category_name,
                          CONCAT(staff.name, " ", staff.surname) as staff_name,
                          staff.employee_id as staff_employee_id,
                          staff.role as staff_role,
                          staff.email as staff_email');
        $this->db->from('corporate_expense');
        $this->db->join('corporate_expense_category', 'corporate_expense_category.id = corporate_expense.corporate_category_id', 'left');
        $this->db->join('staff', 'staff.id = corporate_expense.created_by', 'left');
        $this->db->where('corporate_expense.id', $id);
        $this->db->where('corporate_expense.is_delete', 0);
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            $result = $query->row_array();
            
            // If category_name is null, set it to 'No Category'
            if (empty($result['category_name'])) {
                $result['category_name'] = 'No Category';
            }
            
            return $result;
        }
        return null;
    }

    public function getAdditionalExpenses($corporate_expense_id)
    {
        $this->db->where('corporate_expense_id', $corporate_expense_id);
        $this->db->order_by('created_at', 'ASC');
        $query = $this->db->get('additional_corporate_expense');
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    public function getSubTotal($corporate_expense_id)
    {
        $this->db->select('SUM(expense_amount) as total');
        $this->db->where('corporate_expense_id', $corporate_expense_id);
        $query = $this->db->get('additional_corporate_expense');
        $result = $query->row_array();
        return $result['total'] ?? 0;
    }

    public function addExpense($data)
    {
        $this->db->insert('corporate_expense', $data);
        return $this->db->insert_id();
    }

    public function updateExpense($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('corporate_expense', $data);
    }

    public function deleteExpense($id)
    {
        $data = array('is_delete' => 1);
        $this->db->where('id', $id);
        return $this->db->update('corporate_expense', $data);
    }

    public function addAdditionalExpense($data)
    {
        $this->db->insert('additional_corporate_expense', $data);
        return $this->db->insert_id();
    }

    public function updateAdditionalExpense($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('additional_corporate_expense', $data);
    }

    public function deleteAdditionalExpense($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('additional_corporate_expense');
    }

    public function deleteAdditionalExpensesByParent($corporate_expense_id)
    {
        $this->db->where('corporate_expense_id', $corporate_expense_id);
        return $this->db->delete('additional_corporate_expense');
    }

    /**
     * Get total expenses - ONLY APPROVED
     */
    public function getTotalExpenses($filters = array())
    {
        $this->db->select('SUM(corporate_expense.expense_amount) as total, 
                           SUM(additional_corporate_expense.expense_amount) as sub_total');
        $this->db->from('corporate_expense');
        $this->db->join('additional_corporate_expense', 'additional_corporate_expense.corporate_expense_id = corporate_expense.id', 'left');
        $this->db->where('corporate_expense.is_delete', 0);
        $this->db->where('corporate_expense.status', 'approved'); // ONLY APPROVED
        
        if (!empty($filters['from_date'])) {
            $this->db->where('corporate_expense.expense_date >=', date('Y-m-d', strtotime($filters['from_date'])));
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('corporate_expense.expense_date <=', date('Y-m-d', strtotime($filters['to_date'])));
        }
        if (!empty($filters['category_filter'])) {
            $this->db->where('corporate_expense.corporate_category_id', $filters['category_filter']);
        }
        
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            $result = $query->row();
            $total = floatval($result->total ?? 0) + floatval($result->sub_total ?? 0);
            return $total;
        }
        return 0;
    }

    /**
     * Get total records count - ALL STATUSES
     */
    public function getTotalRecords($filters = array())
    {
        $this->db->from('corporate_expense');
        $this->db->where('is_delete', 0);
        // No status filter - counts all
        
        if (!empty($filters['from_date'])) {
            $this->db->where('expense_date >=', date('Y-m-d', strtotime($filters['from_date'])));
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('expense_date <=', date('Y-m-d', strtotime($filters['to_date'])));
        }
        if (!empty($filters['category_filter'])) {
            $this->db->where('corporate_category_id', $filters['category_filter']);
        }
        
        return $this->db->count_all_results();
    }

    /**
     * Get this month's expenses - ONLY APPROVED
     */
    public function getThisMonthExpenses()
    {
        $this->db->select('SUM(corporate_expense.expense_amount) as total, 
                           SUM(additional_corporate_expense.expense_amount) as sub_total');
        $this->db->from('corporate_expense');
        $this->db->join('additional_corporate_expense', 'additional_corporate_expense.corporate_expense_id = corporate_expense.id', 'left');
        $this->db->where('corporate_expense.is_delete', 0);
        $this->db->where('corporate_expense.status', 'approved'); // ONLY APPROVED
        $this->db->where('MONTH(corporate_expense.expense_date)', date('m'));
        $this->db->where('YEAR(corporate_expense.expense_date)', date('Y'));
        
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            $result = $query->row();
            $total = floatval($result->total ?? 0) + floatval($result->sub_total ?? 0);
            return $total;
        }
        return 0;
    }

    /**
     * Count expenses by status
     */
    public function countByStatus($status, $filters = array())
    {
        $this->db->from('corporate_expense');
        $this->db->where('is_delete', 0);
        $this->db->where('status', $status);
        
        if (!empty($filters['from_date'])) {
            $this->db->where('expense_date >=', date('Y-m-d', strtotime($filters['from_date'])));
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('expense_date <=', date('Y-m-d', strtotime($filters['to_date'])));
        }
        if (!empty($filters['category_filter'])) {
            $this->db->where('corporate_category_id', $filters['category_filter']);
        }
        
        return $this->db->count_all_results();
    }

    public function getActivities($expense_id)
    {
        if (!$this->db->table_exists('corporate_activity_logs')) {
            return array();
        }
        
        $this->db->select('corporate_activity_logs.*, 
                          CONCAT(staff.name, " ", staff.surname) as staff_full_name,
                          staff.employee_id as staff_employee_id,
                          staff.role as staff_role');
        $this->db->from('corporate_activity_logs');
        $this->db->join('staff', 'staff.id = corporate_activity_logs.performed_by', 'left');
        $this->db->where('corporate_activity_logs.module', 'corporate_expense');
        $this->db->where('corporate_activity_logs.module_id', $expense_id);
        $this->db->order_by('corporate_activity_logs.performed_at', 'DESC');
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    public function getAllActivities()
    {
        if (!$this->db->table_exists('corporate_activity_logs')) {
            return array();
        }
        
        $this->db->select('corporate_activity_logs.*, 
                          CONCAT(staff.name, " ", staff.surname) as staff_full_name,
                          staff.employee_id as staff_employee_id,
                          staff.role as staff_role');
        $this->db->from('corporate_activity_logs');
        $this->db->join('staff', 'staff.id = corporate_activity_logs.performed_by', 'left');
        $this->db->where('corporate_activity_logs.module', 'corporate_expense');
        $this->db->order_by('corporate_activity_logs.performed_at', 'DESC');
        $this->db->limit(100);
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    public function logActivity($data)
    {
        if (!$this->db->table_exists('corporate_activity_logs')) {
            // Table doesn't exist, skip logging
            return false;
        }
        $this->db->insert('corporate_activity_logs', $data);
        return $this->db->insert_id();
    }

    public function getExpensesWithPagination($filters = array(), $page = 1, $per_page = 10)
    {
        $offset = ($page - 1) * $per_page;
        
        $this->db->select('corporate_expense.*, 
                          corporate_expense_category.category_name,
                          CONCAT(staff.name, " ", staff.surname) as staff_name,
                          staff.employee_id as staff_employee_id,
                          staff.email as staff_email,
                          staff.role as staff_role');
        $this->db->from('corporate_expense');
        $this->db->join('corporate_expense_category', 'corporate_expense_category.id = corporate_expense.corporate_category_id', 'left');
        $this->db->join('staff', 'staff.id = corporate_expense.created_by', 'left');
        $this->db->where('corporate_expense.is_delete', 0);
        // No status filter - shows all statuses in the list
        
        if (!empty($filters['from_date'])) {
            $this->db->where('corporate_expense.expense_date >=', date('Y-m-d', strtotime($filters['from_date'])));
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('corporate_expense.expense_date <=', date('Y-m-d', strtotime($filters['to_date'])));
        }
        if (!empty($filters['category_filter'])) {
            $this->db->where('corporate_expense.corporate_category_id', $filters['category_filter']);
        }
        
        // Get total count
        $total = $this->db->count_all_results('', FALSE);
        
        $this->db->order_by('corporate_expense.expense_date', 'DESC');
        $this->db->order_by('corporate_expense.created_at', 'DESC');
        $this->db->limit($per_page, $offset);
        
        $query = $this->db->get();
        
        return array(
            'data' => ($query && $query->num_rows() > 0) ? $query->result_array() : array(),
            'total' => $total
        );
    }

    public function checkTableExists()
    {
        return $this->db->table_exists('corporate_expense');
    }

    /**
     * Verify if category exists
     */
    public function verifyCategory($category_id)
    {
        if (empty($category_id)) {
            return false;
        }
        
        $this->db->where('id', $category_id);
        $this->db->where('status', 1);
        $query = $this->db->get('corporate_expense_category');
        
        return $query->num_rows() > 0;
    }

    /**
     * Get category name by ID
     */
    public function getCategoryName($category_id)
    {
        if (empty($category_id)) {
            return 'No Category';
        }
        
        $this->db->where('id', $category_id);
        $query = $this->db->get('corporate_expense_category');
        $result = $query->row_array();
        
        return $result['category_name'] ?? 'No Category';
    }

    /**
     * Get total expense amount including sub-items
     */
    public function getTotalExpenseWithSubItems($expense_id)
    {
        $main_expense = $this->getExpenseById($expense_id);
        $sub_total = $this->getSubTotal($expense_id);
        
        $total = 0;
        if ($main_expense) {
            $total += floatval($main_expense['expense_amount'] ?? 0);
        }
        $total += floatval($sub_total);
        
        return $total;
    }

    /**
     * Get expenses by category
     */
    public function getExpensesByCategory($category_id, $limit = null, $offset = null)
    {
        $this->db->where('corporate_category_id', $category_id);
        $this->db->where('is_delete', 0);
        
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        
        $this->db->order_by('expense_date', 'DESC');
        $query = $this->db->get('corporate_expense');
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Get expense count by category
     */
    public function getExpenseCountByCategory($category_id)
    {
        $this->db->where('corporate_category_id', $category_id);
        $this->db->where('is_delete', 0);
        return $this->db->count_all_results('corporate_expense');
    }

    /**
     * Get expense count by status
     */
    public function getExpenseCountByStatus($status, $filters = array())
    {
        $this->db->from('corporate_expense');
        $this->db->where('is_delete', 0);
        $this->db->where('status', $status);
        
        if (!empty($filters['from_date'])) {
            $this->db->where('expense_date >=', date('Y-m-d', strtotime($filters['from_date'])));
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('expense_date <=', date('Y-m-d', strtotime($filters['to_date'])));
        }
        if (!empty($filters['category_filter'])) {
            $this->db->where('corporate_category_id', $filters['category_filter']);
        }
        
        return $this->db->count_all_results();
    }
}