<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Billing_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    // Get all partial bills
    public function get_partial_bills() {
        try {
            // First, let's debug by checking table structure
            $tables = $this->db->list_tables();
            log_message('debug', 'Available tables: ' . print_r($tables, true));
            
            // Check if bills table exists
            if (!$this->db->table_exists('bills')) {
                log_message('error', 'Bills table does not exist');
                return [];
            }
            
            // Build the query
            $this->db->select('b.*, p.patient_name, p.mobileno, p.gender, p.age, p.patient_unique_id');
            $this->db->from('bills b');
            $this->db->join('patients p', 'p.id = b.patient_id', 'left');
            
            // Check if due_amount column exists
            $columns = $this->db->list_fields('bills');
            if (in_array('due_amount', $columns)) {
                $this->db->where('b.due_amount >', 0);
            } else if (in_array('due', $columns)) {
                $this->db->where('b.due >', 0);
            } else {
                // If no due column, try to calculate it
                $this->db->where('(b.grand_total - COALESCE(b.paid_amount, 0)) >', 0);
            }
            
            // Order by date
            $this->db->order_by('b.date', 'DESC');
            
            $query = $this->db->get();
            
            // Log the query
            log_message('debug', 'Query: ' . $this->db->last_query());
            
            if ($query === FALSE) {
                $error = $this->db->error();
                log_message('error', 'Database error: ' . $error['message']);
                return [];
            }
            
            $result = $query->result();
            log_message('debug', 'Found ' . count($result) . ' partial bills');
            
            // Calculate due amount if not in database
            foreach ($result as $bill) {
                if (!isset($bill->due_amount) || empty($bill->due_amount)) {
                    $grand_total = isset($bill->grand_total) ? $bill->grand_total : 0;
                    $paid_amount = isset($bill->paid_amount) ? $bill->paid_amount : 0;
                    $bill->due_amount = $grand_total - $paid_amount;
                }
            }
            
            return $result;
            
        } catch (Exception $e) {
            log_message('error', 'Model error in get_partial_bills: ' . $e->getMessage());
            return [];
        }
    }
    
    // Get bill by ID
    public function get_bill_by_id($bill_id) {
        try {
            $this->db->select('b.*, p.patient_name, p.mobileno, p.gender, p.age, p.address, p.patient_unique_id');
            $this->db->from('bills b');
            $this->db->join('patients p', 'p.id = b.patient_id', 'left');
            $this->db->where('b.id', $bill_id);
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                $bill = $query->row();
                // Calculate due amount if not present
                if (!isset($bill->due_amount) || empty($bill->due_amount)) {
                    $grand_total = isset($bill->grand_total) ? $bill->grand_total : 0;
                    $paid_amount = isset($bill->paid_amount) ? $bill->paid_amount : 0;
                    $bill->due_amount = $grand_total - $paid_amount;
                }
                return $bill;
            }
            return null;
            
        } catch (Exception $e) {
            log_message('error', 'Model error in get_bill_by_id: ' . $e->getMessage());
            return null;
        }
    }
    
    // Add partial payment - Use controller's table name (partial_payment)
    public function add_partial_payment($data) {
        try {
            // First check if we have the correct table
            if (!$this->db->table_exists('partial_payment')) {
                // Create the table with correct structure
                $this->create_partial_payment_table();
            }
            
            $this->db->insert('partial_payment', $data);
            $insert_id = $this->db->insert_id();
            
            // Update the bill's paid_amount and due_amount
            if (isset($data['bill_id'])) {
                $this->update_bill_after_payment($data['bill_id'], $data['paid_amount']);
            }
            
            return $insert_id;
            
        } catch (Exception $e) {
            log_message('error', 'Model error in add_partial_payment: ' . $e->getMessage());
            return false;
        }
    }
    
    // Update bill after payment
    public function update_bill_after_payment($bill_id, $amount) {
        try {
            // Get current bill
            $bill = $this->get_bill_by_id($bill_id);
            if (!$bill) return false;
            
            // Update paid amount and due amount
            $new_paid = (isset($bill->paid_amount) ? $bill->paid_amount : 0) + $amount;
            $grand_total = isset($bill->grand_total) ? $bill->grand_total : 0;
            $new_due = $grand_total - $new_paid;
            
            $update_data = array(
                'paid_amount' => $new_paid,
                'due_amount' => $new_due,
                'status' => ($new_due > 0) ? 'partial' : 'paid',
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            $this->db->where('id', $bill_id);
            $this->db->update('bills', $update_data);
            
            return true;
            
        } catch (Exception $e) {
            log_message('error', 'Model error in update_bill_after_payment: ' . $e->getMessage());
            return false;
        }
    }
    
    // Create partial_payment table if it doesn't exist (matching controller's table name)
    private function create_partial_payment_table() {
        $sql = "CREATE TABLE IF NOT EXISTS `partial_payment` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `patient_id` INT(11) NOT NULL,
            `bill_id` INT(11) NOT NULL,
            `bill_collector_id` INT(11) DEFAULT NULL,
            `paid_amount` DECIMAL(10,2) NOT NULL,
            `payment_method` VARCHAR(50) NOT NULL,
            `payment_date` DATE NOT NULL,
            `payment_notes` TEXT,
            `cheque_no` VARCHAR(100),
            `bank_name` VARCHAR(255),
            `collected_date` DATETIME DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            INDEX `idx_bill_id` (`bill_id`),
            INDEX `idx_patient_id` (`patient_id`),
            INDEX `idx_payment_date` (`payment_date`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        $this->db->query($sql);
    }
    
    // Get payment history for a bill
    public function get_payment_history($bill_id) {
        try {
            if (!$this->db->table_exists('partial_payment')) {
                return [];
            }
            
            $this->db->select('pp.*, s.name as collector_name');
            $this->db->from('partial_payment pp');
            $this->db->join('staff s', 's.id = pp.bill_collector_id', 'left');
            $this->db->where('pp.bill_id', $bill_id);
            $this->db->order_by('pp.payment_date', 'DESC');
            $query = $this->db->get();
            
            return $query->result();
            
        } catch (Exception $e) {
            log_message('error', 'Model error in get_payment_history: ' . $e->getMessage());
            return [];
        }
    }
    
    // Get all partial payments
    public function get_all_partial_payments() {
        try {
            if (!$this->db->table_exists('partial_payment')) {
                return [];
            }
            
            $this->db->select('pp.*, b.bill_no, p.patient_name');
            $this->db->from('partial_payment pp');
            $this->db->join('bills b', 'b.id = pp.bill_id', 'left');
            $this->db->join('patients p', 'p.id = pp.patient_id', 'left');
            $this->db->order_by('pp.payment_date', 'DESC');
            $query = $this->db->get();
            
            return $query->result();
            
        } catch (Exception $e) {
            log_message('error', 'Model error in get_all_partial_payments: ' . $e->getMessage());
            return [];
        }
    }
}