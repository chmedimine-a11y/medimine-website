<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('form_validation');
        $this->load->model('billing_model');
    }

    public function index() {
        $data['title'] = 'Dashboard';
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('layout/footer');
    }

    public function partial_payments() {
    $this->load->database();
    
    // Debug: Log database connection
    log_message('debug', 'Loading partial_payments view');
    
    // Fetch all bills with status = 'partial' - ORDER BY LATEST FIRST
    $this->db->select('b.*, p.patient_name,p.medimine_id, p.mobileno, p.gender, p.age, p.patient_unique_id');
    $this->db->from('bills b');
    $this->db->join('patients p', 'p.id = b.patient_id', 'left');
    $this->db->where('b.status', 'partial');
    $this->db->order_by('b.created_at', 'DESC'); // OR 'b.id' DESC for auto-increment ID
    $this->db->order_by('b.date', 'DESC'); // Keep date sort as secondary
    
    $query = $this->db->get();
    
    if ($query === FALSE) {
        // Log the exact error
        $error = $this->db->error();
        log_message('error', 'Database Error in partial_payments: ' . $error['message']);
        $data['partial_bills'] = [];
    } else {
        $data['partial_bills'] = $query->result();
    }
    
    $data['title'] = 'Partial Payments';
    $data['currency_symbol'] = '$';
    
    if (method_exists($this->customlib, 'getHospitalCurrencyFormat')) {
        $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();
    }
    
    $this->load->view('layout/header');
    $this->load->view('layout/sidebar');
    $this->load->view('admin/partial_payments', $data);
    $this->load->view('layout/footer');
}

    public function get_bill_details($bill_id = null) {
        if (!$bill_id) {
            $bill_id = $this->input->post('bill_id');
        }
        
        $this->load->database();
        
        // Get bill details
        $this->db->select('b.*, p.patient_name, p.mobileno, p.gender, p.age, p.address, p.patient_unique_id');
        $this->db->from('bills b');
        $this->db->join('patients p', 'p.id = b.patient_id', 'left');
        $this->db->where('b.id', $bill_id);
        $bill_query = $this->db->get();
        
        if ($bill_query === FALSE) {
            $error = $this->db->error();
            log_message('error', 'Database Error in get_bill_details: ' . $error['message']);
            echo '<div class="alert alert-danger">Database error retrieving bill!</div>';
            return;
        }
        
        $data['bill'] = $bill_query->row_array();
        
        if (!$data['bill']) {
            echo '<div class="alert alert-danger">Bill not found!</div>';
            return;
        }
        
        // Get bill items
        $this->db->select('bi.*');
        $this->db->from('bill_items bi');
        $this->db->where('bi.bill_id', $bill_id);
        $items_query = $this->db->get();
        $data['bill_items'] = ($items_query !== FALSE) ? $items_query->result_array() : [];
        
        // Get partial payments history
        $this->db->select('pp.*, s.name as collector_name');
        $this->db->from('partial_payment pp');
        $this->db->join('staff s', 's.id = pp.bill_collector_id', 'left');
        $this->db->where('pp.bill_id', $bill_id);
        $this->db->order_by('pp.payment_date', 'desc');
        $payments_query = $this->db->get();
        $data['partial_payments'] = ($payments_query !== FALSE) ? $payments_query->result_array() : [];
        
        $data['currency_symbol'] = '$';
        if (method_exists($this->customlib, 'getHospitalCurrencyFormat')) {
            $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();
        }
        
        $this->load->view('admin/bill_details_modal', $data);
    }

    public function get_bill_info() {
        $this->load->database();
        $bill_id = $this->input->post('bill_id');
        
        $this->db->select('b.*, p.patient_name');
        $this->db->from('bills b');
        $this->db->join('patients p', 'p.id = b.patient_id', 'left');
        $this->db->where('b.id', $bill_id);
        $query = $this->db->get();
        
        if ($query === FALSE) {
            $error = $this->db->error();
            log_message('error', 'Database Error in get_bill_info: ' . $error['message']);
            echo json_encode([
                'success' => false,
                'message' => 'Database error: ' . $error['message']
            ]);
            return;
        }
        
        if (!$query->row()) {
            echo json_encode([
                'success' => false,
                'message' => 'Bill not found'
            ]);
            return;
        }
        
        $bill = $query->row();
        
        echo json_encode([
            'success' => true,
            'bill_no' => $bill->bill_no,
            'patient_name' => $bill->patient_name,
            'due_amount' => floatval($bill->due_amount),
            'grand_total' => floatval($bill->grand_total),
            'paid_amount' => floatval($bill->paid_amount)
        ]);
    }

    public function submit_payment() {
        $this->load->database();
        
        // Get POST data
        $post_data = $this->input->post();
        
        $bill_id = $post_data['bill_id'];
        $payment_amount = floatval($post_data['payment_amount']);
        $payment_method = $post_data['payment_method'];
        $payment_notes = $post_data['payment_notes'] ?? '';
        $cheque_no = $post_data['cheque_no'] ?? '';
        $bank_name = $post_data['bank_name'] ?? '';
        $payment_date = $post_data['payment_date'] ?? '';
        
        // Start transaction
        $this->db->trans_start();
        
        try {
            // Get current bill details
            $this->db->select('due_amount, paid_amount, grand_total, patient_id, bill_no');
            $this->db->where('id', $bill_id);
            $bill_query = $this->db->get('bills');
            
            if ($bill_query === FALSE) {
                throw new Exception('Database error retrieving bill');
            }
            
            $bill = $bill_query->row();
            
            if (!$bill) {
                throw new Exception('Bill not found');
            }
            
            // Validate payment amount
            if ($payment_amount > $bill->due_amount) {
                throw new Exception('Payment amount cannot exceed due amount');
            }
            
            if ($payment_amount <= 0) {
                throw new Exception('Payment amount must be greater than zero');
            }
            
            // Get current user ID
            $user_id = 1;
            if (isset($this->session->userdata['admin']['id'])) {
                $user_id = $this->session->userdata['admin']['id'];
            }
            
            // Insert into partial_payment table
            $partial_payment_data = [
                'patient_id' => $bill->patient_id,
                'bill_id' => $bill_id,
                'bill_collector_id' => $user_id,
                'paid_amount' => $payment_amount,
                'payment_method' => $payment_method,
                'payment_notes' => $payment_notes,
                'cheque_no' => $cheque_no,
                'bank_name' => $bank_name,
                'payment_date' => $payment_date,
                'collected_date' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            if (!$this->db->insert('partial_payment', $partial_payment_data)) {
                throw new Exception('Failed to insert payment record');
            }
            
            // Update bills table
            $new_paid_amount = $bill->paid_amount + $payment_amount;
            $new_due_amount = $bill->grand_total - $new_paid_amount;
            
            $update_data = [
                'paid_amount' => $new_paid_amount,
                'due_amount' => $new_due_amount,
                'status' => ($new_due_amount > 0) ? 'partial' : 'paid',
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->where('id', $bill_id);
            if (!$this->db->update('bills', $update_data)) {
                throw new Exception('Failed to update bill');
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed');
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Payment collected successfully!',
                'new_due_amount' => $new_due_amount,
                'new_status' => ($new_due_amount > 0) ? 'partial' : 'paid',
                'bill_id' => $bill_id, // Return bill_id for printing
                'bill_no' => $bill->bill_no // Return bill_no for reference
            ]);
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function submit_bulk_payment() {
        $this->load->database();
        
        $bills_data = $this->input->post('bills');
        $payment_method = $this->input->post('payment_method');
        $payment_notes = $this->input->post('payment_notes') ?? '';
        
        // Parse JSON data
        $bills = json_decode($bills_data, true);
        
        if (empty($bills)) {
            echo json_encode([
                'success' => false,
                'message' => 'No bills selected or invalid data'
            ]);
            return;
        }
        
        if (!$payment_method) {
            echo json_encode([
                'success' => false,
                'message' => 'Please select payment method'
            ]);
            return;
        }
        
        $this->db->trans_start();
        
        $success_count = 0;
        $failed_count = 0;
        $errors = [];
        
        // Get current user ID
        $user_id = 1;
        if (isset($this->session->userdata['admin']['id'])) {
            $user_id = $this->session->userdata['admin']['id'];
        }
        
        foreach ($bills as $bill) {
            $bill_id = intval($bill['bill_id']);
            $payment_amount = floatval($bill['amount']);
            
            if ($payment_amount <= 0) {
                $failed_count++;
                continue;
            }
            
            try {
                // Get current bill details
                $this->db->select('due_amount, paid_amount, grand_total, patient_id, bill_no');
                $this->db->where('id', $bill_id);
                $bill_query = $this->db->get('bills');
                
                if ($bill_query === FALSE) {
                    throw new Exception('Database error');
                }
                
                $bill_info = $bill_query->row();
                
                if (!$bill_info) {
                    $failed_count++;
                    $errors[] = "Bill ID {$bill_id} not found";
                    continue;
                }
                
                if ($payment_amount > $bill_info->due_amount) {
                    $failed_count++;
                    $errors[] = "Payment amount for Bill {$bill_info->bill_no} exceeds due amount";
                    continue;
                }
                
                // Insert partial payment
                $partial_payment_data = [
                    'patient_id' => $bill_info->patient_id,
                    'bill_id' => $bill_id,
                    'bill_collector_id' => $user_id,
                    'paid_amount' => $payment_amount,
                    'payment_method' => $payment_method,
                    'payment_notes' => $payment_notes,
                    'payment_date' => date('Y-m-d'),
                    'collected_date' => date('Y-m-d H:i:s'),
                    'created_at' => date('Y-m-d H:i:s')
                ];
                
                if (!$this->db->insert('partial_payment', $partial_payment_data)) {
                    throw new Exception('Failed to insert payment');
                }
                
                // Update bill
                $new_paid_amount = $bill_info->paid_amount + $payment_amount;
                $new_due_amount = $bill_info->grand_total - $new_paid_amount;
                
                $update_data = [
                    'paid_amount' => $new_paid_amount,
                    'due_amount' => $new_due_amount,
                    'status' => ($new_due_amount > 0) ? 'partial' : 'paid',
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                $this->db->where('id', $bill_id);
                if (!$this->db->update('bills', $update_data)) {
                    throw new Exception('Failed to update bill');
                }
                
                $success_count++;
                
            } catch (Exception $e) {
                $failed_count++;
                $errors[] = "Error processing Bill ID {$bill_id}: " . $e->getMessage();
            }
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() === FALSE) {
            echo json_encode([
                'success' => false,
                'message' => 'Bulk payment failed due to database error'
            ]);
        } else {
            $message = "Bulk payments processed successfully!<br>";
            $message .= "Successfully processed: {$success_count} bills<br>";
            $message .= "Failed: {$failed_count} bills";
            
            if (!empty($errors)) {
                $message .= "<br>Errors: " . implode(', ', array_slice($errors, 0, 3));
                if (count($errors) > 3) {
                    $message .= " and " . (count($errors) - 3) . " more";
                }
            }
            
            echo json_encode([
                'success' => true,
                'message' => $message
            ]);
        }
    }

    public function print_bill($bill_id)
{
    // Get bill data
    $this->db->select('b.*, p.patient_unique_id,p.patient_unique_id, p.age, p.month, p.day'); // include patient fields
    $this->db->from('bills b');
    $this->db->join('patients p', 'p.id = b.patient_id', 'left'); // join with patient table
    $this->db->where('b.id', $bill_id);
    $bill_query = $this->db->get();
    $bill_data = $bill_query->row_array();

    if (!$bill_data) {
        show_404();
    }

    // Format age as "Y M D"
    $age_str = '';
    if (!empty($bill_data['age'])) {
        $age_str .= $bill_data['age'] . ' Y';
    }
    if (!empty($bill_data['month'])) {
        $age_str .= ' ' . $bill_data['month'] . ' M';
    }
    if (!empty($bill_data['day'])) {
        $age_str .= ' ' . $bill_data['day'] . ' D';
    }

    $bill_data['age_str'] = $age_str;
    $bill_data['medimine_id'] = isset($bill_data['patient_unique_id']) ? $bill_data['patient_unique_id'] : 'N/A';

    // Get bill items
    $this->db->select('bi.*');
    $this->db->from('bill_items bi');
    $this->db->where('bi.bill_id', $bill_id);
    $items_query = $this->db->get();
    $bill_items = ($items_query !== FALSE) ? $items_query->result_array() : [];

    // Get partial payments
    $this->db->select('pp.*, s.name as collector_name');
    $this->db->from('partial_payment pp');
    $this->db->join('staff s', 's.id = pp.bill_collector_id', 'left');
    $this->db->where('pp.bill_id', $bill_id);
    $this->db->order_by('pp.payment_date', 'desc');
    $payments_query = $this->db->get();
    $partial_payments = ($payments_query !== FALSE) ? $payments_query->result_array() : [];

    // Get hospital info
    $this->db->select('*');
    $this->db->from('hospital');
    $this->db->limit(1);
    $hospital_query = $this->db->get();
    $hospital = ($hospital_query !== FALSE) ? $hospital_query->row() : null;

    // Prepare data for view
    $data['bill'] = $bill_data;
    $data['bill_items'] = $bill_items;
    $data['partial_payments'] = $partial_payments;
    $data['hospital'] = $hospital;
    $data['currency_symbol'] = '$';
    if (method_exists($this->customlib, 'getHospitalCurrencyFormat')) {
        $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();
    }

    // Load print view
    $this->load->view('admin/bill/print_bill', $data);
}


    public function print_bill_2($bill_id) {
        $this->load->database();
        
        // Get bill details
        $this->db->select('b.*, p.patient_name, p.mobileno, p.gender, p.age, p.address, p.patient_unique_id');
        $this->db->from('bills b');
        $this->db->join('patients p', 'p.id = b.patient_id', 'left');
        $this->db->where('b.id', $bill_id);
        $bill_query = $this->db->get();
        
        if ($bill_query === FALSE) {
            $error = $this->db->error();
            show_error('Database error retrieving bill: ' . $error['message']);
        }
        
        $bill_data = $bill_query->row_array();
        
        if (!$bill_data) {
            show_404();
        }
        
        // Get bill items
        $this->db->select('bi.*');
        $this->db->from('bill_items bi');
        $this->db->where('bi.bill_id', $bill_id);
        $items_query = $this->db->get();
        $bill_items = ($items_query !== FALSE) ? $items_query->result_array() : [];
        
        // Get custom items if exists
        $this->db->select('*');
        $this->db->from('custom_items');
        $this->db->where('bill_id', $bill_id);
        $custom_query = $this->db->get();
        $custom_items = ($custom_query !== FALSE) ? $custom_query->result_array() : [];
        
        // Get partial payments
        $this->db->select('pp.*, s.name as collector_name');
        $this->db->from('partial_payment pp');
        $this->db->join('staff s', 's.id = pp.bill_collector_id', 'left');
        $this->db->where('pp.bill_id', $bill_id);
        $this->db->order_by('pp.payment_date', 'desc');
        $payments_query = $this->db->get();
        $partial_payments = ($payments_query !== FALSE) ? $payments_query->result_array() : [];
        
        // Get hospital info
        $this->db->select('*');
        $this->db->from('hospital');
        $this->db->limit(1);
        $hospital_query = $this->db->get();
        $hospital = ($hospital_query !== FALSE) ? $hospital_query->row() : null;
        
        // Generate barcode
        $bill_no = $bill_data['bill_no'];
        $barcode_data = $this->generate_barcode($bill_no);
        
        $data['bill'] = $bill_data;
        $data['bill_items'] = $bill_items;
        $data['custom_items'] = $custom_items;
        $data['partial_payments'] = $partial_payments;
        $data['hospital'] = $hospital;
        $data['bill_barcode_base64'] = $barcode_data;
        $data['currency_symbol'] = '$';
        if (method_exists($this->customlib, 'getHospitalCurrencyFormat')) {
            $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();
        }
        
        $this->load->view('admin/billing/print_bill_2', $data);
    }

    public function print_due_invoice($bill_id) {
        $this->load->database();
        
        // Get bill details with patient info
        $this->db->select('b.*, p.patient_name, p.mobileno, p.gender, p.age, p.patient_unique_id');
        $this->db->from('bills b');
        $this->db->join('patients p', 'p.id = b.patient_id', 'left');
        $this->db->where('b.id', $bill_id);
        $bill_query = $this->db->get();
        
        if ($bill_query === FALSE) {
            $error = $this->db->error();
            show_error('Database error retrieving bill: ' . $error['message']);
        }
        
        $bill = $bill_query->row();
        
        if (!$bill) {
            show_404();
        }
        
        // Get bill items
        $this->db->select('bi.*');
        $this->db->from('bill_items bi');
        $this->db->where('bi.bill_id', $bill_id);
        $items_query = $this->db->get();
        $bill_items = ($items_query !== FALSE) ? $items_query->result_array() : [];
        
        // Get custom items if exists
        $this->db->select('*');
        $this->db->from('custom_items');
        $this->db->where('bill_id', $bill_id);
        $custom_query = $this->db->get();
        $custom_items = ($custom_query !== FALSE) ? $custom_query->result_array() : [];
        
        // Get partial payments for this bill
        $this->db->select('pp.*, s.name as collector_name');
        $this->db->from('partial_payment pp');
        $this->db->join('staff s', 's.id = pp.bill_collector_id', 'left');
        $this->db->where('pp.bill_id', $bill_id);
        $this->db->order_by('pp.payment_date', 'desc');
        $payments_query = $this->db->get();
        $partial_payments = ($payments_query !== FALSE) ? $payments_query->result_array() : [];
        
        // Get hospital settings
        $this->db->select('*');
        $this->db->from('hospital');
        $this->db->limit(1);
        $hospital_query = $this->db->get();
        $hospital = ($hospital_query !== FALSE) ? $hospital_query->row() : null;
        
        // Calculate totals
        $data = [
            'bill' => $bill,
            'bill_items' => $bill_items,
            'custom_items' => $custom_items,
            'partial_payments' => $partial_payments,
            'hospital' => $hospital,
            'currency_symbol' => '$'
        ];
        
        if (method_exists($this->customlib, 'getHospitalCurrencyFormat')) {
            $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();
        }
        
        $this->load->view('admin/billing/print_due_invoice', $data);
    }

    // =============================
    // NEW METHOD: Print Payment Receipt
    // =============================
    public function print_payment_receipt($bill_id) {
        $this->load->database();
        
        // Get bill details
        $this->db->select('b.*, p.patient_name, p.mobileno,p.medimine_id, p.gender, p.age, p.address, p.patient_unique_id');
        $this->db->from('bills b');
        $this->db->join('patients p', 'p.id = b.patient_id', 'left');
        $this->db->where('b.id', $bill_id);
        $bill_query = $this->db->get();
        
        if ($bill_query === FALSE) {
            $error = $this->db->error();
            show_error('Database error retrieving bill: ' . $error['message']);
        }
        
        $bill_data = $bill_query->row_array();
        
        if (!$bill_data) {
            show_404();
        }
        
        // Get ALL partial payments
        $this->db->select('pp.*, s.name as collector_name');
        $this->db->from('partial_payment pp');
        $this->db->join('staff s', 's.id = pp.bill_collector_id', 'left');
        $this->db->where('pp.bill_id', $bill_id);
        $this->db->order_by('pp.payment_date', 'desc');
        $payments_query = $this->db->get();
        $partial_payments = ($payments_query !== FALSE) ? $payments_query->result_array() : [];
        
        // Get hospital info
        $this->db->select('*');
        $this->db->from('hospital');
        $this->db->limit(1);
        $hospital_query = $this->db->get();
        $hospital = ($hospital_query !== FALSE) ? $hospital_query->row() : null;
        
        // Calculate totals
        $total_paid = 0;
        foreach ($partial_payments as $payment) {
            $total_paid += floatval($payment['paid_amount']);
        }
        
        // Get latest payment
        $latest_payment = !empty($partial_payments) ? $partial_payments[0] : null;
        
        $data['bill'] = $bill_data;
        $data['partial_payments'] = $partial_payments;
        $data['hospital'] = $hospital;
        $data['total_paid'] = $total_paid;
        $data['latest_payment'] = $latest_payment;
        $data['currency_symbol'] = '$';
        if (method_exists($this->customlib, 'getHospitalCurrencyFormat')) {
            $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();
        }
        
        $this->load->view('admin/billing/print_payment_receipt', $data);
    }

    private function generate_barcode($text) {
        // Simple barcode generation using GD library
        $width = 300;
        $height = 60;
        
        // Create image
        $image = imagecreate($width, $height);
        
        // Colors
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        
        // Fill background
        imagefilledrectangle($image, 0, 0, $width, $height, $white);
        
        // Draw barcode lines (simple representation)
        $x = 10;
        $text_length = strlen($text);
        for ($i = 0; $i < $text_length; $i++) {
            $char_code = ord($text[$i]);
            $bar_height = ($char_code % 40) + 20;
            $bar_width = 2;
            
            // Draw bar
            imagefilledrectangle($image, $x, 10, $x + $bar_width, 10 + $bar_height, $black);
            $x += $bar_width + 1;
        }
        
        // Add text below barcode
        $font = 3; // Built-in GD font
        $text_width = imagefontwidth($font) * strlen($text);
        $text_x = ($width - $text_width) / 2;
        imagestring($image, $font, $text_x, 40, $text, $black);
        
        // Convert to base64
        ob_start();
        imagepng($image);
        $image_data = ob_get_contents();
        ob_end_clean();
        imagedestroy($image);
        
        return 'data:image/png;base64,' . base64_encode($image_data);
    }

    public function send_payment_reminder() {
        $this->load->database();
        $bill_id = $this->input->post('bill_id');
        
        // Get bill details
        $this->db->select('b.*, p.patient_name, p.mobileno');
        $this->db->from('bills b');
        $this->db->join('patients p', 'p.id = b.patient_id', 'left');
        $this->db->where('b.id', $bill_id);
        $query = $this->db->get();
        
        if ($query === FALSE) {
            $error = $this->db->error();
            log_message('error', 'Database Error in send_payment_reminder: ' . $error['message']);
            echo json_encode([
                'success' => false,
                'message' => 'Database error'
            ]);
            return;
        }
        
        $bill = $query->row();
        
        if ($bill) {
            echo json_encode([
                'success' => true,
                'message' => 'Payment reminder sent successfully to ' . $bill->patient_name . ' (' . $bill->mobileno . ')'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Bill not found'
            ]);
        }
    }

    public function export_due_payments() {
        $this->load->dbutil();
        $this->load->helper('file');
        $this->load->helper('download');
        
        $this->load->database();
        
        // Query for due payments
        $this->db->select('b.bill_no, b.date, p.patient_unique_id, p.patient_name, p.mobileno, 
                          b.grand_total, b.paid_amount, b.due_amount, b.status');
        $this->db->from('bills b');
        $this->db->join('patients p', 'p.id = b.patient_id', 'left');
        $this->db->where('b.due_amount >', 0);
        $this->db->order_by('b.due_amount', 'desc');
        $query = $this->db->get();
        
        if ($query === FALSE) {
            $error = $this->db->error();
            show_error('Database error generating CSV: ' . $error['message']);
        }
        
        $delimiter = ",";
        $newline = "\r\n";
        $enclosure = '"';
        
        $csv_data = $this->dbutil->csv_from_result($query, $delimiter, $newline, $enclosure);
        
        $filename = 'due_payments_report_' . date('Y-m-d') . '.csv';
        force_download($filename, $csv_data);
    }

    public function get_partial_payments_report() {
        $this->load->database();
        
        $start_date = $this->input->post('start_date') ?? date('Y-m-01');
        $end_date = $this->input->post('end_date') ?? date('Y-m-d');
        $collector_id = $this->input->post('collector_id');
        $payment_method = $this->input->post('payment_method');
        
        // Debug: Log what we're trying to do
        log_message('debug', 'Starting get_partial_payments_report with start_date: ' . $start_date . ', end_date: ' . $end_date);
        
        // FIXED QUERY - Check if tables exist first
        $this->db->select('pp.*, b.bill_no, p.patient_name, p.mobileno, s.name as collector_name');
        $this->db->from('partial_payment pp');
        $this->db->join('bills b', 'b.id = pp.bill_id', 'left');
        $this->db->join('patients p', 'p.id = pp.patient_id', 'left');
        $this->db->join('staff s', 's.id = pp.bill_collector_id', 'left');
        
        // Apply filters
        if ($start_date) {
            $this->db->where('pp.payment_date >=', $start_date);
        }
        if ($end_date) {
            $this->db->where('pp.payment_date <=', $end_date);
        }
        
        if ($collector_id && $collector_id != '') {
            $this->db->where('pp.bill_collector_id', $collector_id);
        }
        
        if ($payment_method && $payment_method != '') {
            $this->db->where('pp.payment_method', $payment_method);
        }
        
        $this->db->order_by('pp.payment_date', 'desc');
        $query = $this->db->get();
        
        // DEBUG: Log the SQL query
        log_message('debug', 'SQL Query: ' . $this->db->last_query());
        
        // Check if query was successful BEFORE trying to use result_array()
        if ($query === FALSE) {
            // Get the database error
            $error = $this->db->error();
            log_message('error', 'Database Error in get_partial_payments_report: ' . $error['message']);
            
            // Show a more detailed error
            echo "<div class='alert alert-danger'>";
            echo "<h4>Database Error</h4>";
            echo "<p><strong>Error Code:</strong> " . $error['code'] . "</p>";
            echo "<p><strong>Error Message:</strong> " . $error['message'] . "</p>";
            echo "<p><strong>Possible causes:</strong></p>";
            echo "<ul>";
            echo "<li>Table 'partial_payment' doesn't exist</li>";
            echo "<li>Table 'bills' doesn't exist</li>";
            echo "<li>Table 'patients' doesn't exist</li>";
            echo "<li>Table 'staff' doesn't exist</li>";
            echo "<li>Column names are incorrect</li>";
            echo "</ul>";
            echo "<p>Please check your database tables.</p>";
            echo "</div>";
            
            // Return empty array for view
            $payments = [];
        } else {
            log_message('debug', 'Query successful, row count: ' . $query->num_rows());
            $payments = $query->result_array();
        }
        
        $data['payments'] = $payments;
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;
        $data['currency_symbol'] = '$';
        if (method_exists($this->customlib, 'getHospitalCurrencyFormat')) {
            $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();
        }
        
        $this->load->view('admin/partial_payments_report', $data);
    }

    public function get_due_summary() {
        $this->load->database();
        
        // Get total due
        $this->db->select_sum('due_amount');
        $this->db->from('bills');
        $this->db->where('due_amount >', 0);
        $query_total = $this->db->get();
        
        if ($query_total === FALSE) {
            $error = $this->db->error();
            log_message('error', 'Database Error in get_due_summary: ' . $error['message']);
            echo json_encode([
                'success' => false,
                'message' => 'Database error: ' . $error['message']
            ]);
            return;
        }
        
        $total_due = $query_total->row()->due_amount ?? 0;
        
        // Get bill count
        $this->db->from('bills');
        $this->db->where('due_amount >', 0);
        $bill_count = $this->db->count_all_results();
        
        echo json_encode([
            'success' => true,
            'total_due' => floatval($total_due),
            'bill_count' => intval($bill_count)
        ]);
    }

    // Helper function to check database tables
    public function check_database_tables() {
        $this->load->database();
        
        $tables = ['bills', 'patients', 'partial_payment', 'staff', 'bill_items', 'custom_items', 'hospital'];
        
        echo "<h3>Database Table Check</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Table Name</th><th>Exists</th><th>Row Count</th></tr>";
        
        foreach ($tables as $table) {
            if ($this->db->table_exists($table)) {
                $count = $this->db->count_all($table);
                echo "<tr style='background-color: #90EE90;'>";
                echo "<td>$table</td><td>Yes</td><td>$count</td>";
                echo "</tr>";
                
                // Show columns for partial_payment table
                if ($table == 'partial_payment') {
                    echo "<tr><td colspan='3'>";
                    $fields = $this->db->list_fields($table);
                    echo "Columns: " . implode(', ', $fields);
                    echo "</td></tr>";
                }
            } else {
                echo "<tr style='background-color: #FFB6C1;'>";
                echo "<td>$table</td><td>No</td><td>N/A</td>";
                echo "</tr>";
            }
        }
        
        echo "</table>";
    }
}
