<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Branch_expense_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function getExpenseCategories()
    {
        $this->db->where('status', 1);
        $this->db->order_by('category_name', 'ASC');
        $query = $this->db->get('expense_categories');
        return $query->result();
    }

    public function getAllExpenses()
    {
        $this->db->select('be.*, ec.category_name, CONCAT(s.name, " ", s.surname) as created_by_name');
        $this->db->from('branch_expense be');
        $this->db->join('expense_categories ec', 'be.expense_categories_id = ec.id', 'left');
        $this->db->join('staff s', 'be.created_by = s.id', 'left');
        $this->db->where('be.is_delete', 0);
        $this->db->order_by('be.expense_date', 'DESC');
        $this->db->order_by('be.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function getExpenseById($id)
    {
        $this->db->select('be.*, ec.category_name, CONCAT(s.name, " ", s.surname) as created_by_name');
        $this->db->from('branch_expense be');
        $this->db->join('expense_categories ec', 'be.expense_categories_id = ec.id', 'left');
        $this->db->join('staff s', 'be.created_by = s.id', 'left');
        $this->db->where('be.id', $id);
        $this->db->where('be.is_delete', 0);
        $query = $this->db->get();
        return $query->row();
    }

    public function getAdditionalExpenses($branch_expense_id)
    {
        $this->db->where('branch_expense_id', $branch_expense_id);
        $this->db->order_by('created_at', 'ASC');
        $query = $this->db->get('additional_branch_expense');
        return $query->result();
    }

    public function getExpenseDocuments($branch_expense_id)
    {
        $this->db->where('branch_expense_id', $branch_expense_id);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('branch_expense_documents');
        return $query->result();
    }

    public function addExpense($data)
    {
        $this->db->insert('branch_expense', $data);
        return $this->db->insert_id();
    }

    public function updateExpense($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('branch_expense', $data);
    }

    public function deleteExpense($id)
    {
        // Soft delete
        $data = array('is_delete' => 1);
        $this->db->where('id', $id);
        return $this->db->update('branch_expense', $data);
    }

    public function addAdditionalExpense($data)
    {
        $this->db->insert('additional_branch_expense', $data);
        return $this->db->insert_id();
    }

    public function deleteAdditionalExpense($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('additional_branch_expense');
    }

    public function addDocument($data)
    {
        $this->db->insert('branch_expense_documents', $data);
        return $this->db->insert_id();
    }

    public function getDocumentById($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('branch_expense_documents');
        return $query->row();
    }

    public function deleteDocument($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('branch_expense_documents');
    }

    public function getActivities($expense_id)
    {
        // You need to create the activities table
        $this->db->where('module_id', $expense_id);
        $this->db->where('module', 'branch_expense');
        $this->db->order_by('performed_at', 'DESC');
        $query = $this->db->get('activity_logs');
        return $query->result();
    }

    public function logActivity($data)
    {
        $this->db->insert('activity_logs', $data);
        return $this->db->insert_id();
    }
}