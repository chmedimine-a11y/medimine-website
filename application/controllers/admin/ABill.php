<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ABill extends Admin_Controller
{
    public $marital_status;
    public $payment_mode;
    public $yesno_condition;
    public $blood_group;
    public $opd_prefix;
    public $appointment_status;

    public function __construct()
    {
        parent::__construct();
        $this->config->load("payroll");
        $this->config->load("image_valid");
        $this->load->library('Customlib');
        $this->load->helper('url');
        $this->marital_status     = $this->config->item('marital_status');
        $this->payment_mode       = $this->config->item('payment_mode');
        $this->yesno_condition    = $this->config->item('yesno_condition');
        $this->blood_group        = $this->config->item('bloodgroup');
        $this->notificationurl    = $this->config->item('notification_url');
        $this->opd_prefix         = $this->customlib->getSessionPrefixByType('opd_no');
        $this->appointment_status = $this->config->item('appointment_status');
        $this->load->model(array('charge_model', 'patient_model', 'appoint_priority_model', 'onlineappointment_model', 'transaction_model', 'conference_model', 'transaction_model', 'casereference_model', 'Abill_model', 'setting_model'));

        $this->load->library('datatables');
        $this->payment_mode = $this->config->item('payment_mode');
        $this->load->model("transaction_model");
        $this->load->helper('customfield_helper');
        $this->time_format = $this->customlib->getHospitalTimeFormat();
        $this->load->library('system_notification');
        $this->load->library('mailsmsconf');
        
        // Set timezone to Bangladesh
        date_default_timezone_set('Asia/Dhaka');
    }

    private function getFormDependencies()
    {
        // Initialize empty arrays
        $charges = array();
        $charge_categories = array();
        $charge_types = array();
        $staffs = array();
        $patients = array();

        try {
            // Get charges with is_discount field - handle NULL and empty values
            $charges_query = $this->db
                ->select('id, name, standard_charge, charge_category_id, is_discount, source, test_duration')
                ->from('charges')
                ->where('status', 'active') // Only active charges
                ->order_by('name', 'asc')
                ->get();
            
            if ($charges_query) {
                $charges = $charges_query->result_array();
                
                // Ensure is_discount has proper value (default to 0 if NULL or empty)
                foreach ($charges as &$charge) {
                    if (!isset($charge['is_discount']) || $charge['is_discount'] === '' || $charge['is_discount'] === NULL) {
                        $charge['is_discount'] = '0';
                    }
                }
            }

            // Get charge categories
            $charge_categories_query = $this->db
                ->select('id, name')
                ->from('charge_categories')
                ->where('status', 'active')
                ->order_by('name', 'asc')
                ->get();
            
            if ($charge_categories_query) {
                $charge_categories = $charge_categories_query->result_array();
            }

            // Try to get charge types if table exists
            $charge_types = array(); // Default empty
            
            // Get staffs
            $staffs_query = $this->db
                ->select('id, name, employee_id')
                ->from('staff')
                ->where('is_active', 'yes')
                ->order_by('name', 'asc')
                ->get();
            
            if ($staffs_query) {
                $staffs = $staffs_query->result_array();
            }

            // Get patients with medimine_id, age, month, day
            $patients_query = $this->db
                ->select('id, patient_name, mobileno, patient_unique_id, medimine_id, age, month, day, gender, blood_group, address, email')
                ->from('patients')
                ->where('is_active', 'yes')
                ->order_by('patient_name', 'asc')
                ->get();
            
            if ($patients_query) {
                $patients = $patients_query->result_array();
            }

        } catch (Exception $e) {
            // Log error and continue with empty arrays
            log_message('error', 'Error in getFormDependencies: ' . $e->getMessage());
        }

        return array(
            'charges' => $charges,
            'charge_categories' => $charge_categories,
            'charge_types' => $charge_types,
            'staffs' => $staffs,
            'patient_users' => $patients,
            'currency_symbol' => $this->customlib->getHospitalCurrencyFormat(),
        );
    }

    private function collectFilters()
    {
        return array(
            'bill_no' => $this->input->post('bill_no'),
            'case_reference_id' => $this->input->post('case_reference_id'),
            'patient_query' => $this->input->post('patient_query'),
            'mobile' => $this->input->post('mobile'),
            'status' => $this->input->post('status'),
            'date_from' => $this->input->post('date_from'),
            'date_to' => $this->input->post('date_to'),
        );
    }

    private function getBillPayload()
    {
        $data = json_decode($this->input->raw_input_stream, true);
        if (empty($data)) {
            $data = $this->input->post();
        }

        if (empty($data['patient_id'])) {
            return array('status' => false, 'message' => 'Patient ID is required');
        }

        // Check if there are any items (either regular or custom)
        $hasRegularItems = !empty($data['bill_items']) && count($data['bill_items']) > 0 && !empty($data['bill_items'][0]['charge_id']);
        $hasCustomItems = !empty($data['custom_items']) && count($data['custom_items']) > 0 && !empty($data['custom_items'][0]['item_name']);
        
        if (!$hasRegularItems && !$hasCustomItems) {
            return array('status' => false, 'message' => 'At least one bill item or custom item is required');
        }

        $subtotal = isset($data['subtotal']) ? (float) $data['subtotal'] : 0;
        $discount_amount = isset($data['discount_amount']) ? (float) $data['discount_amount'] : 0;
        $additional_discount = isset($data['additional_discount']) ? (float) $data['additional_discount'] : 0;
        $total_tax = isset($data['total_tax']) ? (float) $data['total_tax'] : 0;
        $round_off = isset($data['round_off']) ? (float) $data['round_off'] : 0;
        
        // Get coupon discount if applied
        $coupon_discount = isset($data['coupon_discount']) ? (float) $data['coupon_discount'] : 0;
        $coupon_code = isset($data['coupon_code']) ? trim($data['coupon_code']) : '';
        $coupon_token_id = isset($data['coupon_token_id']) ? (int) $data['coupon_token_id'] : 0;

        $grand_total = isset($data['grand_total']) ? (float) $data['grand_total'] : $subtotal - $discount_amount - $additional_discount - $coupon_discount + $total_tax + $round_off;

        // Get primary payment mode from form data
        $payment_mode = isset($data['payment_mode']) ? $data['payment_mode'] : 'Cash';
        
        $payments = array();
        if (!empty($data['payments'])) {
            foreach ($data['payments'] as $payment) {
                $amount = isset($payment['amount']) ? (float) $payment['amount'] : 0;
                if ($amount <= 0) {
                    continue;
                }

                $payments[] = array(
                    'payment_mode' => isset($payment['mode']) ? $payment['mode'] : $payment_mode,
                    'amount' => $amount,
                    'payment_date' => isset($payment['payment_date']) ? $payment['payment_date'] : date('Y-m-d'),
                );
            }
        }

        $total_paid = !empty($payments) ? array_sum(array_column($payments, 'amount')) : (isset($data['total_paid']) ? (float) $data['total_paid'] : 0);
        $due_amount = max(0, $grand_total - $total_paid);

        $posted_bill_no = isset($data['bill_no']) ? trim($data['bill_no']) : '';
        $bill_no = $this->is_valid_bill_no($posted_bill_no) ? $posted_bill_no : $this->generate_new_bill_no();

        $posted_case_reference_id = isset($data['case_reference_id']) ? trim($data['case_reference_id']) : '';
        $case_reference_id = $this->is_valid_case_reference_id($posted_case_reference_id)
            ? $posted_case_reference_id
            : $this->generate_case_reference_id($bill_no);

        // Align with your database schema - Added coupon fields
        $bill_data = array(
            'patient_id' => $data['patient_id'],
            'bill_no' => $bill_no,
            'case_reference_id' => $case_reference_id,
            'date' => isset($data['date']) ? $data['date'] : date('Y-m-d'),
            'prescription_no' => isset($data['prescription_no']) ? $data['prescription_no'] : '',
            'is_tpa' => !empty($data['is_tpa']) ? 1 : 0,
            'consultant_doctor' => isset($data['consultant_doctor']) ? $data['consultant_doctor'] : null,
            'referal_from' => isset($data['referal_from']) ? $data['referal_from'] : '',
            'referral_doctor' => isset($data['referral_doctor']) ? $data['referral_doctor'] : '',
            'doctor_name' => isset($data['doctor_name']) ? $data['doctor_name'] : '',
            'note' => isset($data['note']) ? $data['note'] : '',
            'subtotal' => $subtotal,
            'discount_type' => isset($data['discount_type']) ? $data['discount_type'] : 'fixed',
            'discount_value' => isset($data['discount_value']) ? (float) $data['discount_value'] : 0,
            'discount_amount' => $discount_amount,
            'additional_discount' => $additional_discount,
            'additional_discount_type' => isset($data['additional_discount_type']) ? $data['additional_discount_type'] : 'fixed',
            'tax' => $total_tax,
            'round_off' => $round_off,
            'grand_total' => $grand_total,
            'paid_amount' => $total_paid,
            'due_amount' => $due_amount,
            'status' => $due_amount > 0 ? 'Partial' : 'Paid',
            
            // Add the primary payment mode
            'payment_mode' => $payment_mode,
            'generated_by'=> $this->customlib->getAdminSessionUserName(),
            
            // Coupon fields
            'coupon_discount' => $coupon_discount,
            'coupon_code' => $coupon_code,
            'coupon_token_id' => $coupon_token_id,
            
            'created_at' => date('Y-m-d H:i:s')
        );

        // Process regular bill items
        $bill_items = array();
        if (!empty($data['bill_items'])) {
            foreach ($data['bill_items'] as $item) {
                if (empty($item['charge_id'])) {
                    continue; // Skip empty items
                }

                $bill_items[] = array(
                    'charge_type_id' => isset($item['charge_type_id']) ? $item['charge_type_id'] : null,
                    'charge_category_id' => isset($item['charge_category_id']) ? $item['charge_category_id'] : null,
                    'charge_id' => $item['charge_id'],
                    'qty' => isset($item['qty']) ? (float) $item['qty'] : 1,
                    'unit_price' => isset($item['unit_price']) ? (float) $item['unit_price'] : 0,
                    'tax' => isset($item['tax']) ? (float) $item['tax'] : 0,
                    'discount_fixed' => isset($item['discount_fixed']) ? (float) $item['discount_fixed'] : 0,
                    'discount_percentage' => isset($item['discount_percentage']) ? (float) $item['discount_percentage'] : 0,
                    'amount' => isset($item['amount']) ? (float) $item['amount'] : 0,
                    'created_at' => date('Y-m-d H:i:s')
                );
            }
        }

        // Process custom items for bill_custom_items table
        $custom_items = array();
        if (!empty($data['custom_items'])) {
            foreach ($data['custom_items'] as $item) {
                if (empty($item['item_name'])) {
                    continue; // Skip empty custom items
                }

                $custom_items[] = array(
                    'item_name' => $item['item_name'],
                    'description' => isset($item['description']) ? $item['description'] : '',
                    'qty' => isset($item['qty']) ? (float) $item['qty'] : 1,
                    'unit_price' => isset($item['unit_price']) ? (float) $item['unit_price'] : 0,
                    'tax' => isset($item['tax']) ? (float) $item['tax'] : 0,
                    'discount_fixed' => isset($item['discount_fixed']) ? (float) $item['discount_fixed'] : 0,
                    'discount_percentage' => isset($item['discount_percentage']) ? (float) $item['discount_percentage'] : 0,
                    'amount' => isset($item['amount']) ? (float) $item['amount'] : 0,
                    'created_at' => date('Y-m-d H:i:s')
                );
            }
        }

        return array(
            'status' => true,
            'bill_data' => $bill_data,
            'bill_items' => $bill_items,
            'custom_items' => $custom_items,
            'payments' => $payments,
            'coupon_discount' => $coupon_discount,
            'coupon_code' => $coupon_code,
            'coupon_token_id' => $coupon_token_id
        );
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('generate_bill', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'general_bill');
        $this->session->set_userdata('sub_menu', 'general_bill/index');

        $data['payment_statuses'] = array('all' => 'All', 'Paid' => 'Paid', 'Partial' => 'Partial');

        $this->load->view('layout/header');
        $this->load->view('admin/abill/index', $data);
        $this->load->view('layout/footer');
    }

    public function create()
    {
        if (!$this->rbac->hasPrivilege('generate_bill', 'can_add')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'general_bill');
        $this->session->set_userdata('sub_menu', 'general_bill/create');

        $data = $this->getFormDependencies();
        $data['bill'] = null;
        $data['page_mode'] = 'create';

        $this->load->view('layout/header');
        $this->load->view('admin/abill/gen_bill', $data);
        $this->load->view('layout/footer');
    }

    public function edit($id)
    {
        if (!$this->rbac->hasPrivilege('generate_bill', 'can_edit')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'general_bill');
        $this->session->set_userdata('sub_menu', 'general_bill/index');

        $bill = $this->Abill_model->get_bill_with_details($id);

        if (empty($bill)) {
            show_404();
        }

        $data = $this->getFormDependencies();
        $data['bill'] = $bill;
        $data['page_mode'] = 'edit';

        $this->load->view('layout/header');
        $this->load->view('admin/abill/gen_bill', $data);
        $this->load->view('layout/footer');
    }

    public function get_bill_summary() {
        $filters = $this->input->post();
        $this->db->select('COUNT(bills.id) as count, COALESCE(SUM(bills.grand_total), 0) as total, COALESCE(SUM(bills.paid_amount), 0) as paid');
        $this->db->from('bills');
        $this->db->join('patients', 'patients.id = bills.patient_id', 'inner');

        if (!empty($filters['date_from'])) {
            $this->db->where('bills.created_at >=', $filters['date_from'] . ' 00:00:00');
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('bills.created_at <=', $filters['date_to'] . ' 23:59:59');
        }
        if (!empty($filters['bill_date_from'])) {
            $this->db->where('bills.date >=', $filters['bill_date_from']);
        }
        if (!empty($filters['bill_date_to'])) {
            $this->db->where('bills.date <=', $filters['bill_date_to']);
        }
        if (!empty($filters['bill_no'])) {
            $this->db->like('bills.bill_no', $filters['bill_no']);
        }
        if (!empty($filters['patient_query'])) {
            $this->db->group_start();
            $this->db->like('patients.patient_name', $filters['patient_query']);
            $this->db->or_like('patients.mobileno', $filters['patient_query']);
            $this->db->group_end();
        }

        $bill_summary = $this->db->get()->row();
        $total_amount = (float) ($bill_summary->total ?? 0);
        $total_paid = (float) ($bill_summary->paid ?? 0);

        echo json_encode([
            'status' => 'success',
            'summary' => [
                'total_bills'  => $bill_summary->count ?? 0,
                'total_amount' => $total_amount,
                'total_paid'   => $total_paid,
                'total_due'    => max(0, $total_amount - $total_paid)
            ]
        ]);
    }

    public function paid_amount() {
        // Set the top menu for highlighting in the view
        $this->session->set_userdata('top_menu', 'Reports');

        // Currency symbol for the view
        $currency_symbol = $this->customlib->getHospitalCurrencyFormat();

        // Default dates for the view (no query yet)
        $date_from = date('Y-m-01'); // First day of current month
        $date_to   = date('Y-m-d');   // Today

        // Prepare data array for the view
        $data = [
            'currency_symbol' => $currency_symbol,
            'date_from'       => $date_from,
            'date_to'         => $date_to,
            'payments'        => [],   // Empty initially
            'total_rows'      => 0     // No total yet
        ];

        // Load the view only
        $this->load->view('layout/header');
        $this->load->view('admin/abill/paid_amount', $data);
        
    }
    
    public function getBillsDatatable()
    {
        if (!$this->rbac->hasPrivilege('generate_bill', 'can_view')) {
            access_denied();
        }

        $filters = $this->collectFilters();
        echo $this->Abill_model->get_bills_datatable($filters);
    }

    public function get_bill_preview($id)
    {
        if (!$this->rbac->hasPrivilege('generate_bill', 'can_view')) {
            access_denied();
        }

        $bill = $this->Abill_model->get_bill_with_details($id);
        if (empty($bill)) {
            echo json_encode(array('status' => 'error', 'message' => 'Bill not found'));
            return;
        }

        $data['bill'] = $bill;
        $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();
        $html = $this->load->view('admin/abill/_bill_preview', $data, true);

        echo json_encode(array('status' => 'success', 'html' => $html));
    }

    /**
     * Print bill - renamed from print to print_bill to match Vue.js call
     */
    public function print_bill($id)
    {
        if (!$this->rbac->hasPrivilege('generate_bill', 'can_view')) {
            access_denied();
        }

        // Get bill with all details
        $bill = $this->Abill_model->get_bill_with_details($id);
        if (empty($bill)) {
            show_404();
        }

        // Get hospital details
        $hospital = $this->setting_model->getHospitalDetail();
        
        // Prepare data for view
        $data['bill'] = $bill;
        $data['hospital'] = $hospital;
        $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();

        // Generate barcode if Zend is available
        if (class_exists('Zend_Barcode')) {
            try {
                $this->load->library('zend');
                $this->zend->load('Zend/Barcode');
                $barcode_resource = Zend_Barcode::factory('code128', 'image', array('text' => $bill['bill_no'], 'barHeight' => 35, 'drawText' => false))->draw();
                ob_start();
                imagepng($barcode_resource);
                $barcode_binary = ob_get_contents();
                ob_end_clean();
                imagedestroy($barcode_resource);
                $data['bill_barcode_base64'] = 'data:image/png;base64,' . base64_encode($barcode_binary);
            } catch (Exception $e) {
                $data['bill_barcode_base64'] = null;
            }
        } else {
            $data['bill_barcode_base64'] = null;
        }

        // Load the print view
        $this->load->view('admin/abill/print_bill', $data);
    }

    /**
     * Print bill - keep original method for compatibility
     */
    public function print($id)
    {
        $this->print_bill($id);
    }

    public function update_bill($id)
    {
        if (!$this->rbac->hasPrivilege('generate_bill', 'can_edit')) {
            access_denied();
        }

        $payload = $this->getBillPayload();
        if ($payload['status'] === false) {
            echo json_encode(array('status' => 'error', 'message' => $payload['message']));
            return;
        }

        // Add bill ID to bill data
        $payload['bill_data']['id'] = $id;
        $payload['bill_data']['updated_at'] = date('Y-m-d H:i:s');

        // Use the save_bill method from model
        $result = $this->Abill_model->save_bill(
            $id, 
            $payload['bill_data'], 
            $payload['bill_items'], 
            $payload['custom_items'], 
            $payload['payments']
        );

        if ($result['status']) {
            echo json_encode(array(
                'status' => 'success',
                'message' => 'Bill updated successfully',
                'bill_id' => $result['bill_id'],
                'print_url' => base_url('admin/ABill/print_bill/' . $result['bill_id'])
            ));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Unable to update bill'));
        }
    }

    public function delete_bill($id)
    {
        if (!$this->rbac->hasPrivilege('generate_bill', 'can_delete')) {
            access_denied();
        }

        $deleted = $this->Abill_model->delete_bill($id);
        if ($deleted) {
            echo json_encode(array('status' => 'success', 'message' => 'Bill deleted successfully'));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Unable to delete bill'));
        }
    }

    /**
     * Generate new bill number in format: BLYYMM + (latest ID + 1)
     * Example: BL2604001 (where 001 is ID 1)
     *          BL2604005 (where 005 is ID 5)
     */
    private function generate_new_bill_no()
    {
        // 1. Get current YYMM
        $year  = date('y');  // 26 for 2026
        $month = date('m');  // 04 for April
        
        $prefix = 'BL' . $year . $month; // BL2604
        
        // 2. Get the latest ID from bills table
        $this->db->select_max('id');
        $query = $this->db->get('bills');
        $result = $query->row();
        
        if ($result && $result->id > 0) {
            // Get the latest ID and add 1
            $new_id = $result->id + 1;
        } else {
            // First record (no bills exist yet)
            $new_id = 1;
        }
        
        // 3. Final bill number with 3-digit padding
        $bill_no = $prefix . str_pad($new_id, 3, '0', STR_PAD_LEFT);
        
        return $bill_no;
    }

    private function is_valid_bill_no($bill_no)
    {
        return is_string($bill_no) && preg_match('/^BL\d{7,}$/', $bill_no);
    }

    private function is_valid_case_reference_id($case_reference_id)
    {
        return is_string($case_reference_id) && preg_match('/^CASE-\d{8}-\d+$/', $case_reference_id);
    }

    /**
     * Generate case reference ID based on bill number
     */
    private function generate_case_reference_id($bill_no)
    {
        // Extract sequence from bill number (last 2 digits)
        $sequence = substr($bill_no, -2);
        
        // Generate case reference ID: CASE-YYYYMMDD-XX
        return 'CASE-' . date('Ymd') . '-' . $sequence;
    }

    /**
     * Generate next bill number for AJAX call
     */
    public function generate_bill_no()
    {
        header('Content-Type: application/json');
        
        $new_bill_no = $this->generate_new_bill_no();
        $case_reference_id = $this->generate_case_reference_id($new_bill_no);
        
        // Return the bill number
        echo json_encode([
            'status' => 'success',
            'bill_no' => $new_bill_no,
            'case_reference_id' => $case_reference_id
        ]);
    }

    /**
     * Get the next Medimine ID (latest + 1)
     * Format: 5-digit number (e.g., 10001, 10002, etc.)
     */
    public function getNextMedimineId() {
        $this->load->model('Patient_mhid_model');
        $id=$this->Patient_mhid_model->preview($this->input->post('mobileno',true));
        $this->output->set_content_type('application/json')->set_output(json_encode(array('success'=>true,'status'=>'success','next_id'=>$id,'next_medimine_id'=>$id)));
    }

    /**
     * Add new patient via AJAX
     */
    public function add_patient()
    {
        // Set JSON header
        header('Content-Type: application/json');
        
        // Get POST data
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data)) {
            $data = $this->input->post();
        }
        
        // Validate required fields
        if (empty($data['patient_name']) || empty($data['mobileno'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Patient name and mobile number are required'
            ]);
            return;
        }
        
        // Generate unique patient ID
        $patient_id = 'PAT' . time();
        
        // Prepare patient data
        $patient_data = [
            'patient_unique_id' => $patient_id,
            'patient_name' => $data['patient_name'],
            'mobileno' => $data['mobileno'],
            'email' => isset($data['email']) ? $data['email'] : '',
            'age' => isset($data['age']) ? $data['age'] : '',
            'month' => isset($data['month']) ? $data['month'] : '',
            'day' => isset($data['day']) ? $data['day'] : '',
            'gender' => isset($data['gender']) ? $data['gender'] : '',
            'blood_group' => isset($data['blood_group']) ? $data['blood_group'] : '',
            'address' => isset($data['address']) ? $data['address'] : '',
            'medimine_id' => isset($data['medimine_id']) ? $data['medimine_id'] : '',
            'is_active' => 'yes',
            'guardian_name' => isset($data['guardian_name']) ? $data['guardian_name'] : '',
            'marital_status' => isset($data['marital_status']) ? $data['marital_status'] : '',
            'note' => isset($data['note']) ? $data['note'] : '',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Insert into patients table
        $this->db->insert('patients', $patient_data);
        $new_patient_id = $this->db->insert_id();
        if ($new_patient_id) $patient_data['medimine_id']=$this->db->select('medimine_id')->get_where('patients',array('id'=>$new_patient_id))->row()->medimine_id;
        
        if ($new_patient_id) {
            // Create user account for patient
            $username = 'pat' . $new_patient_id;
            $password = substr(md5(uniqid(rand(), true)), 0, 8); // Generate random password
            
            $user_data = [
                'user_id' => $new_patient_id,
                'username' => $username,
                'password' => $password,
                'role' => 'patient',
                'is_active' => 'yes',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->insert('users', $user_data);
            
            // Get the inserted patient data
            $patient_data['id'] = $new_patient_id;
            
            echo json_encode([
                'status' => 'success',
                'message' => 'Patient added successfully',
                'patient' => $patient_data,
                'credentials' => [
                    'username' => $username,
                    'password' => $password
                ]
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to add patient'
            ]);
        }
    }

    /**
     * Process bill and save to database
     */
    public function process_bill()
    {
        if (!$this->rbac->hasPrivilege('generate_bill', 'can_add')) {
            access_denied();
        }

        // Set JSON header
        header('Content-Type: application/json');
        
        // Get POST data
        $raw_input = file_get_contents('php://input');
        $data = json_decode($raw_input, true);
        
        if (empty($data)) {
            $data = $this->input->post();
        }
        
        // Log the received data (trim to avoid huge logs)
        log_message('info', 'Bill processing started');
        
        // Enable debugging
        $this->db->db_debug = false;
        
        try {
            $payload = $this->getBillPayload();
            if ($payload['status'] === false) {
                echo json_encode(array('status' => 'error', 'message' => $payload['message']));
                return;
            }
            
            log_message('info', 'Payload prepared successfully');
            
            // Check if required tables exist
            $required_tables = ['bills', 'bill_items', 'bill_custom_items'];
            foreach ($required_tables as $table) {
                if (!$this->db->table_exists($table)) {
                    throw new Exception("Database table '$table' does not exist");
                }
            }
            
            // Start transaction
            $this->db->trans_begin();
            
            log_message('info', 'Starting database transaction');
            
            // Insert bill
            $insert_result = $this->db->insert('bills', $payload['bill_data']);
            
            if (!$insert_result) {
                $error = $this->db->error();
                throw new Exception("Failed to insert bill: " . $error['message']);
            }
            
            $bill_id = $this->db->insert_id();
            log_message('info', 'Bill inserted with ID: ' . $bill_id);
            
            // Insert regular bill items
            if (!empty($payload['bill_items'])) {
                $items_to_insert = array();
                foreach ($payload['bill_items'] as &$item) {
                    // Remove any 'id' field if present
                    unset($item['id']);
                    $item['bill_id'] = $bill_id;
                    // Ensure all required fields are set
                    if (!isset($item['created_at'])) {
                        $item['created_at'] = date('Y-m-d H:i:s');
                    }
                    $items_to_insert[] = $item;
                }
                
                if (!empty($items_to_insert)) {
                    $insert_items = $this->db->insert_batch('bill_items', $items_to_insert);
                    if (!$insert_items) {
                        $error = $this->db->error();
                        throw new Exception("Failed to insert bill items: " . $error['message']);
                    }
                    log_message('info', 'Inserted ' . count($items_to_insert) . ' regular bill items');
                }
            }
            
            // Insert custom items
            if (!empty($payload['custom_items'])) {
                $custom_items_to_insert = array();
                foreach ($payload['custom_items'] as &$custom_item) {
                    // Remove any 'id' field if present
                    unset($custom_item['id']);
                    $custom_item['bill_id'] = $bill_id;
                    // Ensure all required fields are set
                    if (!isset($custom_item['created_at'])) {
                        $custom_item['created_at'] = date('Y-m-d H:i:s');
                    }
                    $custom_items_to_insert[] = $custom_item;
                }
                
                if (!empty($custom_items_to_insert)) {
                    $insert_custom = $this->db->insert_batch('bill_custom_items', $custom_items_to_insert);
                    if (!$insert_custom) {
                        $error = $this->db->error();
                        throw new Exception("Failed to insert custom items: " . $error['message']);
                    }
                    log_message('info', 'Inserted ' . count($custom_items_to_insert) . ' custom items');
                }
            }
            
            // Insert payments
            if (!empty($payload['payments'])) {
                $payments_to_insert = array();
                foreach ($payload['payments'] as &$payment) {
                    // Remove any 'id' field if present
                    unset($payment['id']);
                    $payment['bill_id'] = $bill_id;
                    if (!isset($payment['payment_date'])) {
                        $payment['payment_date'] = date('Y-m-d');
                    }
                    if (!isset($payment['created_at'])) {
                        $payment['created_at'] = date('Y-m-d H:i:s');
                    }
                    $payments_to_insert[] = $payment;
                }
                
                // Check if bill_payments table exists
                if ($this->db->table_exists('bill_payments') && !empty($payments_to_insert)) {
                    $insert_payments = $this->db->insert_batch('bill_payments', $payments_to_insert);
                    if (!$insert_payments) {
                        $error = $this->db->error();
                        throw new Exception("Failed to insert payments: " . $error['message']);
                    }
                    log_message('info', 'Inserted ' . count($payments_to_insert) . ' payments');
                } else {
                    log_message('info', 'bill_payments table does not exist, skipping payment insertion');
                }
            }
            
            // Mark coupon token as used if applied
            if (!empty($payload['coupon_token_id']) && !empty($payload['coupon_code'])) {
                try {
                    $current_datetime = date('Y-m-d H:i:s');
                    $current_date = date('Y-m-d');
                    $patient_id = $payload['bill_data']['patient_id'];
                    $generated_by = $this->customlib->getAdminSessionUserName();
                    
                    // Update token_code table
                    $this->db->where('id', $payload['coupon_token_id']);
                    $this->db->update('token_code', [
                        'used' => 1,
                        'used_at' => $current_datetime,
                        'used_on_bill_id' => $bill_id,
                        'availability' => 'used'
                    ]);
                    
                    // Insert into used_token table
                    $used_token_data = [
                        'patient_id' => $patient_id,
                        'survey_id' => 0,
                        'token_id' => $payload['coupon_token_id'],
                        'customer_id' => 0,
                        'created_at' => $current_date,
                        'created_by' => $generated_by,
                        'is_active' => 1,
                        'status' => 'used',
                        'bill_id' => $bill_id
                    ];
                    
                    $this->db->insert('used_token', $used_token_data);
                    log_message('info', 'Coupon token marked as used in both tables: ' . $payload['coupon_code'] . ' with bill ID: ' . $bill_id);
                    
                } catch (Exception $e) {
                    log_message('error', 'Failed to mark coupon token as used: ' . $e->getMessage());
                    // Continue - bill is already saved
                }
            }
            
            // Commit transaction
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                $error = $this->db->error();
                throw new Exception("Transaction failed: " . $error['message']);
            } else {
                $this->db->trans_commit();
                log_message('info', 'Transaction committed successfully');
                
                echo json_encode(array(
                    'status' => 'success',
                    'message' => 'Bill processed successfully',
                    'bill_id' => $bill_id,
                    'bill_no' => $payload['bill_data']['bill_no'],
                    'print_url' => base_url('admin/ABill/print_bill/' . $bill_id),
                ));
            }
            
        } catch (Exception $e) {
            // Rollback transaction on error
            $this->db->trans_rollback();
            
            // Log detailed error
            log_message('error', 'Error in process_bill: ' . $e->getMessage());
            log_message('error', 'Backtrace: ' . $e->getTraceAsString());
            
            // Return error response
            echo json_encode(array(
                'status' => 'error', 
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    /**
     * Validate coupon/token code and return discount amount
     * Checks both token_code and used_token tables
     */
    public function validate_coupon()
    {
        $this->output->set_content_type('application/json');
        
        $token_number = $this->input->post('token_number');
        $current_date = date('Y-m-d');
        $current_datetime = date('Y-m-d H:i:s');
        
        if (empty($token_number)) {
            $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => 'Please enter a token number'
            ]));
            return;
        }
        
        // Check if token exists in token_code table
        $this->db->where('token_number', $token_number);
        $query = $this->db->get('token_code');
        
        if ($query->num_rows() == 0) {
            $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => 'Invalid token number'
            ]));
            return;
        }
        
        $token = $query->row();
        
        // Check if token is already used in token_code table
        if (isset($token->used) && $token->used == 1) {
            $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => 'This token has already been used'
            ]));
            return;
        }
        
        // Check if token is already used in used_token table
        $this->db->where('token_id', $token->id);
        $this->db->where('status', 'used');
        $used_query = $this->db->get('used_token');
        
        if ($used_query->num_rows() > 0) {
            // Mark token as used in token_code table if not already marked
            if (!isset($token->used) || $token->used != 1) {
                $this->db->where('id', $token->id);
                $this->db->update('token_code', [
                    'used' => 1,
                    'used_at' => $current_datetime,
                    'availability' => 'used'
                ]);
            }
            
            $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => 'This token has already been used'
            ]));
            return;
        }
        
        // Check token availability status
        if (isset($token->availability) && $token->availability == 'used') {
            $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => 'This token is no longer available'
            ]));
            return;
        }
        
        if (isset($token->availability) && $token->availability == 'expired') {
            $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => 'This token has expired'
            ]));
            return;
        }
        
        // Check if token has expired based on validity
        if (!empty($token->validity)) {
            $validity_date = strtotime($token->validity);
            $current_date_ts = strtotime($current_date);
            
            if ($current_date_ts > $validity_date) {
                // Update token status to expired
                $this->db->where('id', $token->id);
                $this->db->update('token_code', [
                    'availability' => 'expired'
                ]);
                
                $this->output->set_output(json_encode([
                    'status' => 'error',
                    'message' => 'This token has expired'
                ]));
                return;
            }
        }
        
        // Check if token has expired based on date_issued (7 days validity if no validity date set)
        if (empty($token->validity) && !empty($token->date_issued)) {
            $issued_date = strtotime($token->date_issued);
            $current_date_ts = strtotime($current_date);
            $days_diff = floor(($current_date_ts - $issued_date) / (60 * 60 * 24));
            
            if ($days_diff > 7) {
                $this->output->set_output(json_encode([
                    'status' => 'error',
                    'message' => 'This token has expired'
                ]));
                return;
            }
        }
        
        // Check max_use limit
        $used_count = 0;
        if (isset($token->max_use) && $token->max_use > 0) {
            $this->db->where('token_id', $token->id);
            $used_count = $this->db->count_all_results('used_token');
            
            if ($used_count >= $token->max_use) {
                // Mark token as used in token_code
                $this->db->where('id', $token->id);
                $this->db->update('token_code', [
                    'used' => 1,
                    'used_at' => $current_datetime,
                    'availability' => 'used'
                ]);
                
                $this->output->set_output(json_encode([
                    'status' => 'error',
                    'message' => 'This token has reached its maximum usage limit'
                ]));
                return;
            }
        }
        
        // Token is valid
        // Get the discount amount
        $discount_amount = isset($token->less_amount) ? (float)$token->less_amount : 0;
        
        // If token is valid but not marked as used, we will mark it during bill creation
        $this->output->set_output(json_encode([
            'status' => 'success',
            'message' => 'Token applied successfully',
            'discount_amount' => $discount_amount,
            'token_id' => $token->id,
            'token_number' => $token->token_number,
            'used_count' => $used_count,
            'max_use' => isset($token->max_use) ? (int)$token->max_use : 1
        ]));
    }

    /**
     * Mark token as used after bill is created
     * Inserts into both token_code and used_token tables
     */
    public function mark_token_used($token_id)
    {
        $this->output->set_content_type('application/json');
        
        if (empty($token_id)) {
            $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => 'Invalid token ID'
            ]));
            return;
        }
        
        // Check if token exists
        $this->db->where('id', $token_id);
        $query = $this->db->get('token_code');
        
        if ($query->num_rows() == 0) {
            $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => 'Token not found'
            ]));
            return;
        }
        
        $token = $query->row();
        $current_datetime = date('Y-m-d H:i:s');
        $current_date = date('Y-m-d');
        
        // Get bill_id from the payload or session
        $bill_id = $this->input->post('bill_id') ? $this->input->post('bill_id') : 0;
        
        // Get patient_id from the payload or session
        $patient_id = $this->input->post('patient_id') ? $this->input->post('patient_id') : 0;
        
        // Get generated_by from session
        $generated_by = $this->customlib->getAdminSessionUserName();
        
        // Start transaction
        $this->db->trans_begin();
        
        try {
            // 1. Insert into used_token table
            $used_token_data = [
                'patient_id' => $patient_id,
                'survey_id' => 0,
                'token_id' => $token_id,
                'customer_id' => 0,
                'created_at' => $current_date,
                'created_by' => $generated_by,
                'is_active' => 1,
                'status' => 'used',
                'bill_id' => $bill_id
            ];
            
            $this->db->insert('used_token', $used_token_data);
            $used_token_id = $this->db->insert_id();
            
            // 2. Update token_code table
            $this->db->where('id', $token_id);
            $this->db->update('token_code', [
                'used' => 1,
                'used_at' => $current_datetime,
                'used_on_bill_id' => $bill_id,
                'availability' => 'used'
            ]);
            
            // Commit transaction
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                $this->output->set_output(json_encode([
                    'status' => 'error',
                    'message' => 'Failed to mark token as used'
                ]));
                return;
            } else {
                $this->db->trans_commit();
                $this->output->set_output(json_encode([
                    'status' => 'success',
                    'message' => 'Token marked as used',
                    'used_token_id' => $used_token_id
                ]));
            }
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error marking token as used: ' . $e->getMessage());
            $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => 'Failed to mark token as used: ' . $e->getMessage()
            ]));
        }
    }

    /**
     * Get token usage history
     */
    public function get_token_usage($token_id)
    {
        $this->output->set_content_type('application/json');
        
        if (empty($token_id)) {
            $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => 'Invalid token ID'
            ]));
            return;
        }
        
        // Get token details
        $this->db->where('id', $token_id);
        $token_query = $this->db->get('token_code');
        $token = $token_query->row();
        
        if (!$token) {
            $this->output->set_output(json_encode([
                'status' => 'error',
                'message' => 'Token not found'
            ]));
            return;
        }
        
        // Get usage history
        $this->db->select('ut.*, p.patient_name, p.mobileno, b.bill_no');
        $this->db->from('used_token ut');
        $this->db->join('patients p', 'p.id = ut.patient_id', 'left');
        $this->db->join('bills b', 'b.id = ut.bill_id', 'left');
        $this->db->where('ut.token_id', $token_id);
        $this->db->order_by('ut.id', 'DESC');
        $usage_query = $this->db->get();
        $usage_history = $usage_query->result_array();
        
        $this->output->set_output(json_encode([
            'status' => 'success',
            'token' => $token,
            'usage_history' => $usage_history,
            'total_used' => count($usage_history)
        ]));
    }

    /**
     * Helper function to format age from years, months, days
     */
    private function format_age($years, $months, $days)
    {
        $age_parts = [];
        
        if (!empty($years) && $years > 0) {
            $age_parts[] = $years . ' Year' . ($years > 1 ? 's' : '');
        }
        
        if (!empty($months) && $months > 0) {
            $age_parts[] = $months . ' Month' . ($months > 1 ? 's' : '');
        }
        
        if (!empty($days) && $days > 0) {
            $age_parts[] = $days . ' Day' . ($days > 1 ? 's' : '');
        }
        
        if (empty($age_parts)) {
            return 'N/A';
        }
        
        return implode(' ', $age_parts);
    }

    /**
     * Get patient details by ID
     */
    public function get_patient_details($patient_id)
    {
        header('Content-Type: application/json');
        
        $query = $this->db
            ->select('*')
            ->from('patients')
            ->where('id', $patient_id)
            ->get();
        
        if ($query && $query->num_rows() > 0) {
            $patient = $query->row_array();
            
            // Format age if available
            if (isset($patient['age']) || isset($patient['month']) || isset($patient['day'])) {
                $years = isset($patient['age']) ? (int)$patient['age'] : 0;
                $months = isset($patient['month']) ? (int)$patient['month'] : 0;
                $days = isset($patient['day']) ? (int)$patient['day'] : 0;
                $patient['formatted_age'] = $this->format_age($years, $months, $days);
            }
            
            echo json_encode([
                'status' => 'success',
                'patient' => $patient
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Patient not found'
            ]);
        }
    }
    
    public function get_payment_history($bill_id)
    {
        // 1. Fetch bill + patient info
        $this->db->select('bills.bill_no, patients.patient_name');
        $this->db->from('bills');
        $this->db->join('patients', 'patients.id = bills.patient_id');
        $this->db->where('bills.id', $bill_id);
        $bill = $this->db->get()->row();

        if (!$bill) {
            echo json_encode(['status' => 'error', 'html' => '<div class="alert alert-danger">Bill not found.</div>']);
            return;
        }

        // 2. Fetch Partial Payments
        $this->db->select("pp.collected_date AS p_date,
                           pp.paid_amount AS amount,
                           pp.payment_method AS mode,
                           pp.payment_notes AS note,
                           COALESCE(CONCAT(s.name,' ',s.surname),'Unknown Staff') AS collector_display,
                           'Partial Payment' AS source", false);
        $this->db->from('partial_payment pp');
        $this->db->join('staff s', 's.id = pp.bill_collector_id', 'left');
        $this->db->where('pp.bill_id', $bill_id);
        $partial = $this->db->get()->result();

        // 3. Fetch Full Bill Payments
        $this->db->select("bp.payment_date AS p_date,
                           bp.amount AS amount,
                           bp.payment_mode AS mode,
                           bp.note AS note,
                           COALESCE((SELECT CONCAT(name,' ',surname) FROM staff WHERE id=b.generated_by), b.generated_by, 'System Agent') AS collector_display,
                           'Full Payment' AS source", false);
        $this->db->from('bill_payments bp');
        $this->db->join('bills b', 'b.id = bp.bill_id', 'inner');
        $this->db->where('bp.bill_id', $bill_id);
        $full = $this->db->get()->result();

        // 4. Combine & sort by date descending
        $payments = array_merge($partial, $full);
        usort($payments, function($a, $b) {
            return strtotime($b->p_date) - strtotime($a->p_date);
        });

        // 5. Build HTML
        $html = '<div class="well well-sm" style="border-left:5px solid #3399ff; background:#fcfcfc;">
                    <div class="row">
                        <div class="col-xs-6">
                            <small class="text-muted">PATIENT NAME</small><br>
                            <strong>'.htmlspecialchars($bill->patient_name).'</strong>
                        </div>
                        <div class="col-xs-6 text-right">
                            <small class="text-muted">BILL NO</small><br>
                            <strong>#'.htmlspecialchars($bill->bill_no).'</strong>
                        </div>
                    </div>
                  </div>';

        $html .= '<div class="table-responsive">
                    <table class="table table-bordered table-hover" style="margin-bottom:0;">
                        <thead>
                            <tr >
                                <th style="background-color: #3399ff; color: white;">Date</th>
                                <th style=" background-color: #3399ff; color: white;">Source</th>
                                <th style="background-color: #3399ff; color: white;">Payment Mode</th>
                                <th style="background-color: #3399ff; color: white;">Collected By</th>
                                <th style="background-color: #3399ff; color: white;">Note / Ref</th>
                                <th class="text-right"style="background-color: #3399ff; color: white;">Amount</th>
                            </tr>
                        </thead>
                        <tbody>';

        $total = 0;
        if(!empty($payments)){
            foreach($payments as $p){
                $total += $p->amount;
                $source_class = $p->source == 'Partial Payment' ? 'label-warning' : 'label-success';
                $collector = $p->collector_display ?: 'System Agent';
                $html .= '<tr>
                            <td>'.date('d M Y', strtotime($p->p_date)).'</td>
                            <td><span class="label '.$source_class.'">'.$p->source.'</span></td>
                            <td><span class="label" style="background:#3399ff;">'.$p->mode.'</span></td>
                            <td>'.htmlspecialchars($collector).'</td>
                            <td>'.($p->note ? htmlspecialchars($p->note) : '---').'</td>
                            <td class="text-right">'.number_format($p->amount,2).'</td>
                          </tr>';
            }

            $html .= '<tr style="background:#f9f9f9;">
                        <td colspan="5" class="text-right"><strong>Total Collected:</strong></td>
                        <td class="text-right" style="color:#3399ff;"><strong>'.number_format($total,2).'</strong></td>
                      </tr>';
        } else {
            $html .= '<tr><td colspan="6" class="text-center text-danger">No payments found for this bill.</td></tr>';
        }

        $html .= '</tbody></table></div>';

        echo json_encode(['status'=>'success','html'=>$html]);
    }

    /**
     * Export bills to Excel
     */
    public function export_bills()
    {
        $this->load->library('excel');
        
        $filters = $this->collectFilters();
        $bills = $this->Abill_model->get_bills_for_export($filters);
        
        // Create Excel object
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $sheet = $objPHPExcel->getActiveSheet();
        
        // Set headers
        $sheet->setCellValue('A1', 'Bill No');
        $sheet->setCellValue('B1', 'Date');
        $sheet->setCellValue('C1', 'Patient Name');
        $sheet->setCellValue('D1', 'Mobile');
        $sheet->setCellValue('E1', 'Medimine ID');
        $sheet->setCellValue('F1', 'Subtotal');
        $sheet->setCellValue('G1', 'Discount');
        $sheet->setCellValue('H1', 'Additional Discount');
        $sheet->setCellValue('I1', 'Tax');
        $sheet->setCellValue('J1', 'Grand Total');
        $sheet->setCellValue('K1', 'Paid');
        $sheet->setCellValue('L1', 'Due');
        $sheet->setCellValue('M1', 'Status');
        $sheet->setCellValue('N1', 'Payment Mode');
        $sheet->setCellValue('O1', 'Coupon Code');
        $sheet->setCellValue('P1', 'Coupon Discount');
        
        // Add data
        $row = 2;
        foreach ($bills as $bill) {
            $sheet->setCellValue('A' . $row, $bill['bill_no']);
            $sheet->setCellValue('B' . $row, $bill['date']);
            $sheet->setCellValue('C' . $row, $bill['patient_name']);
            $sheet->setCellValue('D' . $row, $bill['mobileno']);
            $sheet->setCellValue('E' . $row, isset($bill['medimine_id']) ? $bill['medimine_id'] : '');
            $sheet->setCellValue('F' . $row, $bill['subtotal']);
            $sheet->setCellValue('G' . $row, $bill['discount_amount']);
            $sheet->setCellValue('H' . $row, $bill['additional_discount']);
            $sheet->setCellValue('I' . $row, $bill['tax']);
            $sheet->setCellValue('J' . $row, $bill['grand_total']);
            $sheet->setCellValue('K' . $row, $bill['paid_amount']);
            $sheet->setCellValue('L' . $row, $bill['due_amount']);
            $sheet->setCellValue('M' . $row, $bill['status']);
            $sheet->setCellValue('N' . $row, isset($bill['payment_mode']) ? $bill['payment_mode'] : 'Cash');
            $sheet->setCellValue('O' . $row, isset($bill['coupon_code']) ? $bill['coupon_code'] : '');
            $sheet->setCellValue('P' . $row, isset($bill['coupon_discount']) ? $bill['coupon_discount'] : 0);
            $row++;
        }
        
        // Auto size columns
        foreach (range('A', 'P') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        // Set file name and headers
        $filename = 'bills_export_' . date('Ymd_His') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');
        exit;
    }

    /**
     * View bill details
     */
    public function view($id)
    {
        $this->session->set_userdata('top_menu', 'general_bill');
        $this->session->set_userdata('sub_menu', 'general_bill/index');

        $bill = $this->Abill_model->get_bill_with_details($id);

        if (empty($bill)) {
            show_404();
        }

        $data['bill'] = $bill;
        $data['currency_symbol'] = $this->customlib->getHospitalCurrencyFormat();
        $data['hospital'] = $this->setting_model->getHospitalDetail();

        $this->load->view('layout/header');
        $this->load->view('admin/abill/view', $data);
        $this->load->view('layout/footer');
    }

    /**
     * Get charge details by ID
     */
    public function get_charge_details($charge_id)
    {
        header('Content-Type: application/json');
        
        $query = $this->db
            ->select('c.*, cc.name as category_name')
            ->from('charges c')
            ->join('charge_categories cc', 'cc.id = c.charge_category_id', 'left')
            ->where('c.id', $charge_id)
            ->get();
        
        if ($query && $query->num_rows() > 0) {
            $charge = $query->row_array();
            echo json_encode([
                'status' => 'success',
                'charge' => $charge
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Charge not found'
            ]);
        }
    }

    /**
     * Get charges by category
     */
    public function get_charges_by_category($category_id)
    {
        header('Content-Type: application/json');
        
        $query = $this->db
            ->select('id, name, standard_charge, is_discount')
            ->from('charges')
            ->where('charge_category_id', $category_id)
            ->order_by('name', 'asc')
            ->get();
        
        if ($query) {
            $charges = $query->result_array();
            echo json_encode([
                'status' => 'success',
                'charges' => $charges
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Unable to fetch charges'
            ]);
        }
    }

    /**
     * Search patients by name or mobile for autocomplete
     */
    public function search_patients()
    {
        header('Content-Type: application/json');
        
        $search_term = $this->input->get('term');
        
        if (empty($search_term)) {
            echo json_encode([]);
            return;
        }
        
        $this->db->select('id, patient_name, mobileno, medimine_id, age, month, day, gender, patient_unique_id');
        $this->db->from('patients');
        $this->db->where('is_active', 'yes');
        $this->db->group_start();
        $this->db->like('patient_name', $search_term);
        $this->db->or_like('mobileno', $search_term);
        $this->db->or_like('medimine_id', $search_term);
        $this->db->or_like('patient_unique_id', $search_term);
        $this->db->group_end();
        $this->db->order_by('patient_name', 'asc');
        $this->db->limit(20);
        
        $query = $this->db->get();
        $patients = $query->result_array();
        
        // Format age for each patient
        foreach ($patients as &$patient) {
            if (isset($patient['age']) || isset($patient['month']) || isset($patient['day'])) {
                $years = isset($patient['age']) ? (int)$patient['age'] : 0;
                $months = isset($patient['month']) ? (int)$patient['month'] : 0;
                $days = isset($patient['day']) ? (int)$patient['day'] : 0;
                $patient['formatted_age'] = $this->format_age($years, $months, $days);
            }
        }
        
        echo json_encode($patients);
    }

} // End of class