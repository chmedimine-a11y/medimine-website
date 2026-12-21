<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Dashboard Statistics
    public function get_dashboard_stats() {
        $stats = [];
        
        // Total Active Purchases
        $stats['total_purchases'] = $this->db
            ->where('is_delate', '0')
            ->count_all_results('purchase');

        // Completed Amount
        $completed = $this->db
            ->select_sum('total_amount')
            ->where('is_delate', '0')
            ->where('status', 'Completed')
            ->get('purchase')
            ->row();
        $stats['total_completed_amount'] = $completed->total_amount ? $completed->total_amount : 0.00;

        // Pending Count
        $stats['total_pending'] = $this->db
            ->where('is_delate', '0')
            ->where('status', 'pending')
            ->count_all_results('purchase');

        // Pending Amount
        $pending = $this->db
            ->select_sum('total_amount')
            ->where('is_delate', '0')
            ->where('status', 'pending')
            ->get('purchase')
            ->row();
        $stats['total_pending_amount'] = $pending->total_amount ? $pending->total_amount : 0.00;

        return $stats;
    }

    

    // Get Active Staff Members
    public function get_staff_list() {
        return $this->db->select('id, name, surname, employee_id')
                        ->from('staff')
                        ->where('is_active', 1)
                        ->get()
                        ->result_array();
    }

    // Get Departments
    public function get_departments() {
        return $this->db->get_where('department', ['is_active' => 'yes'])->result_array();
    }

    // Get Filtered Purchases with Pagination
    public function get_purchases($limit, $start, $filters = []) {
        $this->db->select('p.*, d.department_name, CONCAT(s.name, " ", s.surname) as staff_name, CONCAT(cb.name, " ", cb.surname) as created_by_name');
        $this->db->from('purchase p');
        $this->db->join('department d', 'd.id = p.department_id', 'left');
        $this->db->join('staff s', 's.id = p.purchased_by_staff_id', 'left');
        $this->db->join('staff cb', 'cb.id = p.created_by', 'left');
        $this->db->where('p.is_delate', '0');

        if (!empty($filters['department_id'])) {
            $this->db->where('p.department_id', $filters['department_id']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('p.status', $filters['status']);
        }
        if (!empty($filters['from_date'])) {
            $this->db->where('DATE(p.created_at) >=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('DATE(p.created_at) <=', $filters['to_date']);
        }

        $this->db->order_by('p.id', 'DESC');
        $this->db->limit($limit, $start);

        return $this->db->get()->result_array();
    }

    // Count Total Purchases for Pagination
    public function get_purchases_count($filters = []) {
        $this->db->where('is_delate', '0');

        if (!empty($filters['department_id'])) {
            $this->db->where('department_id', $filters['department_id']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('status', $filters['status']);
        }
        if (!empty($filters['from_date'])) {
            $this->db->where('DATE(created_at) >=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('DATE(created_at) <=', $filters['to_date']);
        }

        return $this->db->count_all_results('purchase');
    }

    // Get Single Purchase
    public function get_purchase_by_id($id) {
        $this->db->select('p.*, d.department_name, CONCAT(s.name, " ", s.surname) as staff_name, s.employee_id as staff_code, CONCAT(cb.name, " ", cb.surname) as created_by_name');
        $this->db->from('purchase p');
        $this->db->join('department d', 'd.id = p.department_id', 'left');
        $this->db->join('staff s', 's.id = p.purchased_by_staff_id', 'left');
        $this->db->join('staff cb', 'cb.id = p.created_by', 'left');
        $this->db->where('p.id', $id);
        $this->db->where('p.is_delate', '0');
        return $this->db->get()->row_array();
    }

    // Get Purchase Items
    public function get_purchase_items($purchase_id) {
        return $this->db->get_where('purchase_item', ['purchase_id' => $purchase_id])->result_array();
    }

    // Get Purchase Invoices/Documents
    public function get_purchase_invoices($purchase_id) {
        return $this->db->get_where('purchase_invoice', ['purchase_table_id' => $purchase_id])->result_array();
    }

    // Get Purchase Activities
    public function get_purchase_activities($purchase_id) {
        $this->db->select('pa.*, CONCAT(s.name, " ", s.surname) as staff_name');
        $this->db->from('purchase_activities pa');
        $this->db->join('staff s', 's.id = pa.action_by_id', 'left');
        $this->db->where('pa.purchase_id', $purchase_id);
        $this->db->order_by('pa.id', 'DESC');
        return $this->db->get()->result_array();
    }

    // Get Purchase Messages
    public function get_purchase_messages($purchase_id) {
        $this->db->select('pm.*, CONCAT(s.name, " ", s.surname) as sender_name');
        $this->db->from('purchase_message pm');
        $this->db->join('staff s', 's.id = pm.sender_id', 'left');
        $this->db->where('pm.purchase_table_id', $purchase_id);
        $this->db->order_by('pm.id', 'ASC');
        return $this->db->get()->result_array();
    }

    // Log Activity
    public function log_activity($purchase_id, $action, $details, $staff_id) {
        $data = [
            'purchase_id'  => $purchase_id,
            'action'       => $action,
            'details'      => $details,
            'created_at'   => date('Y-m-d H:i:s'),
            'action_by_id' => $staff_id
        ];
        $this->db->insert('purchase_activities', $data);
 

    }

// Add to Purchase_model.php
public function get_purchase_items_count($filters = []) {
    $this->db->select('COUNT(*) as total');
    $this->db->from('purchase_item pi');
    $this->db->join('purchase p', 'p.id = pi.purchase_id', 'left');
    $this->db->join('department d', 'd.id = p.department_id', 'left');
    $this->db->join('staff s', 's.id = p.purchased_by_staff_id', 'left');
    $this->db->where('p.is_delate', '0');

    if (!empty($filters['department_id'])) {
        $this->db->where('p.department_id', $filters['department_id']);
    }
    if (!empty($filters['status'])) {
        $this->db->where('p.status', $filters['status']);
    }
    if (!empty($filters['payment_method'])) {
        $this->db->where('p.payment_method', $filters['payment_method']);
    }
    if (!empty($filters['from_date'])) {
        $this->db->where('DATE(p.created_at) >=', $filters['from_date']);
    }
    if (!empty($filters['to_date'])) {
        $this->db->where('DATE(p.created_at) <=', $filters['to_date']);
    }

    $query = $this->db->get();
    return $query->row()->total;
}

public function get_purchase_items_list($limit, $offset, $filters = []) {
    $this->db->select('
        pi.id as item_id,
        pi.purchase_id,
        pi.item_name,
        pi.quanity,
        pi.unit,
        pi.total_price,
        pi.amount,
        p.department_id,
        p.purchased_by_staff_id,
        p.created_at,
        p.total_amount as purchase_total,
        p.status,
        p.payment_method,
        d.department_name,
        s.name as staff_name
    ');
    $this->db->from('purchase_item pi');
    $this->db->join('purchase p', 'p.id = pi.purchase_id', 'left');
    $this->db->join('department d', 'd.id = p.department_id', 'left');
    $this->db->join('staff s', 's.id = p.purchased_by_staff_id', 'left');
    $this->db->where('p.is_delate', '0');
    $this->db->order_by('p.created_at', 'DESC');
    $this->db->limit($limit, $offset);

    if (!empty($filters['department_id'])) {
        $this->db->where('p.department_id', $filters['department_id']);
    }
    if (!empty($filters['status'])) {
        $this->db->where('p.status', $filters['status']);
    }
    if (!empty($filters['payment_method'])) {
        $this->db->where('p.payment_method', $filters['payment_method']);
    }
    if (!empty($filters['from_date'])) {
        $this->db->where('DATE(p.created_at) >=', $filters['from_date']);
    }
    if (!empty($filters['to_date'])) {
        $this->db->where('DATE(p.created_at) <=', $filters['to_date']);
    }

    $query = $this->db->get();
    return $query->result_array();
}
    
}