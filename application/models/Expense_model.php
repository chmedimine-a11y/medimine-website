<?php
if (!defined('BASEPATH')) { exit('No direct script access allowed'); }

class Expense_model extends CI_Model {

    public function get_filtered_expenses($f) {
        $this->db->select('*')->from('expenses')->where('is_deleted', 0);
        
        if (!empty($f['status'])) {
            $this->db->where('status', $f['status']);
        }
        if (!empty($f['search'])) {
            $this->db->group_start();
            $this->db->like('name', $f['search']);
            $this->db->or_like('invoice_no', $f['search']);
            $this->db->or_like('handovered_to', $f['search']);
            $this->db->group_end();
        }
        
        // Time-based filtering
        if (!empty($f['date_filter'])) {
            if ($f['date_filter'] == 'today') {
                $this->db->where('DATE(date_expanse)', date('Y-m-d'));
            } elseif ($f['date_filter'] == 'monthly') {
                $this->db->where('MONTH(date_expanse)', date('m'))->where('YEAR(date_expanse)', date('Y'));
            }
        }

        return $this->db->order_by('id', 'DESC')->get()->result_array();
    }

    // Unified save method for Expenses (General & Voucher)
    public function save_expense($data, $id = null) {
        if ($id) {
            $this->db->where('id', $id)->update('expenses', $data);
            return $id;
        } else {
            $this->db->insert('expenses', $data);
            return $this->db->insert_id();
        }
    }

    // NEW Method for Cash Returns
    public function save_return($data) {
        $this->db->insert('additional_return', $data);
        return $this->db->insert_id();
    }

    public function soft_delete($id) {
        $this->db->where('id', $id)->update('expenses', ['is_deleted' => 1]);
    }
}