<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Abill_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Persist bill payload (create or update)
     *
     * @param null|int $bill_id
     * @param array    $bill_data
     * @param array    $bill_items
     * @param array    $custom_items
     * @param array    $payments
     * @return array
     */
    public function save_bill($bill_id, $bill_data, $bill_items = array(), $custom_items = array(), $payments = array())
    {
        $this->db->trans_start();
        $this->db->trans_strict(false);

        if ($bill_id) {
            $bill_data['updated_at'] = date('Y-m-d H:i:s');
            $this->db->where('id', $bill_id)->update('bills', $bill_data);
            
            // Delete existing items
            $this->db->where('bill_id', $bill_id)->delete('bill_items');
            $this->db->where('bill_id', $bill_id)->delete('bill_custom_items');
            $this->db->where('bill_id', $bill_id)->delete('bill_payments');
        } else {
            $bill_data['created_at'] = date('Y-m-d H:i:s');
            $bill_data['updated_at'] = date('Y-m-d H:i:s');
            $this->db->insert('bills', $bill_data);
            $bill_id = $this->db->insert_id();
        }

        // Insert regular bill items
        if (!empty($bill_items)) {
            foreach ($bill_items as &$item) {
                $item['bill_id']   = $bill_id;
                $item['created_at'] = date('Y-m-d H:i:s');
            }
            $this->db->insert_batch('bill_items', $bill_items);
        }

        // Insert custom items into bill_custom_items table
        if (!empty($custom_items)) {
            foreach ($custom_items as &$item) {
                $item['bill_id']    = $bill_id;
                $item['created_at'] = date('Y-m-d H:i:s');
            }
            $this->db->insert_batch('bill_custom_items', $custom_items);
        }

        // Insert payments
        if (!empty($payments)) {
            foreach ($payments as &$payment) {
                $payment['bill_id']     = $bill_id;
                if (!isset($payment['payment_date']) || empty($payment['payment_date'])) {
                    $payment['payment_date'] = date('Y-m-d');
                }
                $payment['created_at'] = date('Y-m-d H:i:s');
            }
            $this->db->insert_batch('bill_payments', $payments);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('status' => false);
        }

        $this->db->trans_commit();
        return array('status' => true, 'bill_id' => $bill_id);
    }

    /**
     * Delete bill and related data
     */
    public function delete_bill($bill_id)
    {
        $this->db->trans_start();
        $this->db->trans_strict(false);

        $this->db->where('bill_id', $bill_id)->delete('bill_items');
        $this->db->where('bill_id', $bill_id)->delete('bill_custom_items');
        $this->db->where('bill_id', $bill_id)->delete('bill_payments');
        $this->db->where('id', $bill_id)->delete('bills');

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

    /**
     * Retrieve bill with relations
     */
    public function get_bill_with_details($bill_id)
    {
        // Fetch main bill information with patient details
        $this->db->select('bills.*, 
            patients.patient_name, 
            patients.patient_unique_id, 
            patients.mobileno, 
            patients.email, 
            patients.gender, 
            patients.age, 
            patients.month,
            patients.day,
            patients.medimine_id,
            patients.address,
            patients.blood_group');
        
        $this->db->from('bills');
        $this->db->join('patients', 'patients.id = bills.patient_id', 'left');
        $this->db->where('bills.id', $bill_id);
        
        $query = $this->db->get();
        
        if (!$query || $query->num_rows() === 0) {
            return null;
        }
        
        $bill = $query->row_array();
        
        // Format age from years, months, days
        if (isset($bill['age']) || isset($bill['month']) || isset($bill['day'])) {
            $years = isset($bill['age']) ? (int)$bill['age'] : 0;
            $months = isset($bill['month']) ? (int)$bill['month'] : 0;
            $days = isset($bill['day']) ? (int)$bill['day'] : 0;
            
            $age_parts = [];
            if ($years > 0) {
                $age_parts[] = $years . ' Year' . ($years > 1 ? 's' : '');
            }
            if ($months > 0) {
                $age_parts[] = $months . ' Month' . ($months > 1 ? 's' : '');
            }
            if ($days > 0) {
                $age_parts[] = $days . ' Day' . ($days > 1 ? 's' : '');
            }
            
            $bill['formatted_age'] = !empty($age_parts) ? implode(' ', $age_parts) : 'N/A';
        } else {
            $bill['formatted_age'] = 'N/A';
        }

        // Get regular bill items
        $this->db->select('bill_items.*, 
            charges.name as charge_name, 
            charge_categories.name as charge_category_name,
            charges.source as charge_source');
        $this->db->from('bill_items');
        $this->db->join('charges', 'charges.id = bill_items.charge_id', 'left');
        $this->db->join('charge_categories', 'charge_categories.id = bill_items.charge_category_id', 'left');
        $this->db->where('bill_items.bill_id', $bill_id);
        $this->db->order_by('bill_items.id', 'asc');
        $items_query = $this->db->get();
        
        $bill['bill_items'] = $items_query->result_array();

        // Get custom items
        $this->db->select('*');
        $this->db->from('bill_custom_items');
        $this->db->where('bill_id', $bill_id);
        $this->db->order_by('id', 'asc');
        $custom_query = $this->db->get();
        
        $bill['custom_items'] = $custom_query->result_array();

        // Get payments
        $this->db->select('*');
        $this->db->from('bill_payments');
        $this->db->where('bill_id', $bill_id);
        $this->db->order_by('id', 'asc');
        $payments_query = $this->db->get();
        
        $bill['payments'] = $payments_query->result_array();

        return $bill;
    }

    /**
     * Provide aggregated summary values
     */
    public function get_summary($filters = array())
{
    // -------------------------
    // Bills Summary
    // -------------------------
    $this->db->select('
        COUNT(bills.id) as total_bills,
        COALESCE(SUM(bills.grand_total),0) as total_amount
    ');
    $this->db->from('bills');
    $this->db->join('patients', 'patients.id = bills.patient_id', 'left');

    $this->apply_filters($this->db, $filters);

    $bill_result = $this->db->get()->row_array();


    // -------------------------
    // Paid from bill_payments
    // -------------------------
    $this->db->select('COALESCE(SUM(amount),0) as payment_paid');
    $this->db->from('bill_payments');

    if (!empty($filters['date_from'])) {
        $this->db->where('payment_date >=', $filters['date_from']);
    }

    if (!empty($filters['date_to'])) {
        $this->db->where('payment_date <=', $filters['date_to']);
    }

    $payment_paid = $this->db->get()->row()->payment_paid;


    // -------------------------
    // Paid from partial_payment
    // -------------------------
    $this->db->select('COALESCE(SUM(paid_amount),0) as partial_paid');
    $this->db->from('partial_payment');

    if (!empty($filters['date_from'])) {
        $this->db->where('collected_date >=', $filters['date_from']);
    }

    if (!empty($filters['date_to'])) {
        $this->db->where('collected_date <=', $filters['date_to']);
    }

    $partial_paid = $this->db->get()->row()->partial_paid;


    // -------------------------
    // Total Paid
    // -------------------------
    $total_paid = (float)$payment_paid + (float)$partial_paid;


    // -------------------------
    // Total Due
    // -------------------------
    $total_due = (float)$bill_result['total_amount'] - $total_paid;


    return array(
        'total_bills'  => $bill_result['total_bills'],
        'total_amount' => $bill_result['total_amount'],
        'total_paid'   => $total_paid,
        'total_due'    => $total_due
    );
}

    /**
     * Datatable response for bills list
     */
  public function get_bills_datatable($filters = array())
{
    $this->load->library('datatables');

    $this->datatables->select("
        bills.id,
        bills.bill_no,
        bills.case_reference_id,
        bills.date,
        bills.created_at,
        bills.status,
        bills.grand_total,
        bills.generated_by,

        patients.patient_name,
        patients.mobileno,
        patients.medimine_id,

        IFNULL(bp.total_payment,0) + IFNULL(pp.total_partial,0) AS paid_amount,

        bills.grand_total - (IFNULL(bp.total_payment,0) + IFNULL(pp.total_partial,0)) AS due_amount
    ", false);

    $this->datatables->from('bills');

    // Patient Join
    $this->datatables->join('patients', 'patients.id = bills.patient_id', 'left');

    // bill_payments sum
    $this->datatables->join("
        (SELECT bill_id, SUM(amount) as total_payment
         FROM bill_payments
         GROUP BY bill_id) bp
    ", "bp.bill_id = bills.id", "left");

    // partial_payment sum
    $this->datatables->join("
        (SELECT bill_id, SUM(paid_amount) as total_partial
         FROM partial_payment
         GROUP BY bill_id) pp
    ", "pp.bill_id = bills.id", "left");

    /*
    ------------------------------------------------
    DATE FILTER
    ------------------------------------------------
    */
    if (!empty($filters['date_from']) && !empty($filters['date_to'])) {

        $date_from = $filters['date_from'] . ' 00:00:00';
        $date_to   = $filters['date_to'] . ' 23:59:59';

        $this->datatables->where("
            (
                bills.created_at BETWEEN '$date_from' AND '$date_to'
                OR bills.id IN (
                    SELECT bill_id FROM partial_payment
                    WHERE created_at BETWEEN '$date_from' AND '$date_to'
                )
                OR bills.id IN (
                    SELECT bill_id FROM bill_payments
                    WHERE created_at BETWEEN '$date_from' AND '$date_to'
                )
            )
        ");
    }

    /*
    ------------------------------------------------
    OTHER FILTERS
    ------------------------------------------------
    */

    if (!empty($filters['bill_no'])) {
        $this->datatables->like('bills.bill_no', $filters['bill_no']);
    }

    if (!empty($filters['case_reference_id'])) {
        $this->datatables->like('bills.case_reference_id', $filters['case_reference_id']);
    }

    if (!empty($filters['patient_query'])) {
        $this->datatables->group_start();
        $this->datatables->like('patients.patient_name', $filters['patient_query']);
        $this->datatables->or_like('patients.mobileno', $filters['patient_query']);
        $this->datatables->or_like('patients.medimine_id', $filters['patient_query']);
        $this->datatables->group_end();
    }

    if (!empty($filters['status']) && $filters['status'] != 'all') {
        $this->datatables->where('bills.status', $filters['status']);
    }

    /*
    ------------------------------------------------
    DATATABLE SETTINGS
    ------------------------------------------------
    */

    $this->datatables->searchable('
        bills.bill_no,
        bills.case_reference_id,
        patients.patient_name,
        patients.mobileno,
        patients.medimine_id,
        bills.status
    ');

   $this->datatables->orderable('
    bills.bill_no,
    bills.date,
    patients.patient_name,
    patients.mobileno,
    bills.grand_total,
    paid_amount,
    due_amount,
    bills.status
');

    $this->datatables->sort('bills.created_at', 'desc');

    /*
    ------------------------------------------------
    ACTION BUTTONS
    ------------------------------------------------
    */

    $actions = '<div class="btn-group">'
        .'<a href="javascript:void(0)" class="btn btn-default btn-xs js-bill-preview" data-id="$1" data-bill="$2"><i class="fa fa-eye"></i></a>'
        .'<a href="' . site_url('admin/ABill/print/') . '$1" target="_blank" class="btn btn-default btn-xs"><i class="fa fa-print"></i></a>'
        .'<a href="' . site_url('admin/ABill/edit/') . '$1" class="btn btn-default btn-xs"><i class="fa fa-pencil"></i></a>'
        .'<button type="button" class="btn btn-danger btn-xs js-bill-delete" data-id="$1" data-bill="$2"><i class="fa fa-trash"></i></button>'
        .'</div>';

    $this->datatables->add_column('actions', $actions, 'id,bill_no');

    return $this->datatables->generate('json');
}

    /**
     * Export bills data
     */
    public function get_bills_for_export($filters = array())
    {
        $this->db->select('bills.*, 
            patients.patient_name, 
            patients.mobileno,
            patients.medimine_id,
            patients.patient_unique_id');
        $this->db->from('bills');
        $this->db->join('patients', 'patients.id = bills.patient_id', 'left');

        $this->apply_filters($this->db, $filters);

        $this->db->order_by('bills.id', 'desc');
        $query = $this->db->get();
        
        return $query->result_array();
    }

    /**
     * Get bills for a specific patient
     */
    public function get_patient_bills($patient_id, $limit = null, $offset = null)
    {
        $this->db->select('bills.*');
        $this->db->from('bills');
        $this->db->where('patient_id', $patient_id);
        $this->db->order_by('bills.date', 'desc');
        
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get bill statistics for dashboard
     */
    public function get_dashboard_stats()
    {
        $today = date('Y-m-d');
        $month_start = date('Y-m-01');
        $year_start = date('Y-01-01');
        
        $stats = array();
        
        // Today's stats
        $this->db->select('COUNT(id) as count, 
            COALESCE(SUM(grand_total),0) as total_amount,
            COALESCE(SUM(paid_amount),0) as total_paid');
        $this->db->from('bills');
        $this->db->where('DATE(date)', $today);
        $today_query = $this->db->get();
        $stats['today'] = $today_query->row_array();
        
        // This month's stats
        $this->db->select('COUNT(id) as count, 
            COALESCE(SUM(grand_total),0) as total_amount,
            COALESCE(SUM(paid_amount),0) as total_paid');
        $this->db->from('bills');
        $this->db->where('DATE(date) >=', $month_start);
        $this->db->where('DATE(date) <=', date('Y-m-d'));
        $month_query = $this->db->get();
        $stats['month'] = $month_query->row_array();
        
        // This year's stats
        $this->db->select('COUNT(id) as count, 
            COALESCE(SUM(grand_total),0) as total_amount,
            COALESCE(SUM(paid_amount),0) as total_paid');
        $this->db->from('bills');
        $this->db->where('DATE(date) >=', $year_start);
        $this->db->where('DATE(date) <=', date('Y-m-d'));
        $year_query = $this->db->get();
        $stats['year'] = $year_query->row_array();
        
        // Total due amount
        $this->db->select('COALESCE(SUM(due_amount),0) as total_due');
        $this->db->from('bills');
        $this->db->where('due_amount >', 0);
        $due_query = $this->db->get();
        $stats['total_due'] = $due_query->row()->total_due;
        
        return $stats;
    }

    /**
     * Apply shared filters to builder/datatable
     */
    private function apply_filters($builder, $filters)
    {
        if (!empty($filters['bill_no'])) {
            if (is_object($builder) && get_class($builder) === 'CI_DB_query_builder') {
                $builder->where('bills.bill_no', $filters['bill_no']);
            } else {
                $builder->where('bills.bill_no', $filters['bill_no']);
            }
        }

        if (!empty($filters['case_reference_id'])) {
            if (is_object($builder) && get_class($builder) === 'CI_DB_query_builder') {
                $builder->where('bills.case_reference_id', $filters['case_reference_id']);
            } else {
                $builder->where('bills.case_reference_id', $filters['case_reference_id']);
            }
        }

        if (!empty($filters['patient_query'])) {
            $query = $filters['patient_query'];
            if (is_object($builder) && get_class($builder) === 'CI_DB_query_builder') {
                $builder->group_start()
                    ->like('patients.patient_name', $query)
                    ->or_like('patients.mobileno', $query)
                    ->or_like('patients.patient_unique_id', $query)
                    ->or_like('patients.medimine_id', $query)
                ->group_end();
            } else {
                $builder->group_start()
                    ->like('patients.patient_name', $query)
                    ->or_like('patients.mobileno', $query)
                    ->or_like('patients.patient_unique_id', $query)
                    ->or_like('patients.medimine_id', $query)
                ->group_end();
            }
        }

        if (!empty($filters['mobile'])) {
            if (is_object($builder) && get_class($builder) === 'CI_DB_query_builder') {
                $builder->like('patients.mobileno', $filters['mobile']);
            } else {
                $builder->like('patients.mobileno', $filters['mobile']);
            }
        }

        if (!empty($filters['status']) && strtolower($filters['status']) !== 'all') {
            if (is_object($builder) && get_class($builder) === 'CI_DB_query_builder') {
                $builder->where('bills.status', $filters['status']);
            } else {
                $builder->where('bills.status', $filters['status']);
            }
        }

        if (!empty($filters['date_from'])) {
            if (is_object($builder) && get_class($builder) === 'CI_DB_query_builder') {
                $builder->where('DATE(bills.date) >=', $filters['date_from']);
            } else {
                $builder->where('DATE(bills.date) >=', $filters['date_from']);
            }
        }

        if (!empty($filters['date_to'])) {
            if (is_object($builder) && get_class($builder) === 'CI_DB_query_builder') {
                $builder->where('DATE(bills.date) <=', $filters['date_to']);
            } else {
                $builder->where('DATE(bills.date) <=', $filters['date_to']);
            }
        }
    }

    /**
     * Get bill by bill number
     */
    public function get_bill_by_bill_no($bill_no)
    {
        $this->db->select('bills.*, 
            patients.patient_name, 
            patients.patient_unique_id, 
            patients.mobileno, 
            patients.email, 
            patients.gender, 
            patients.age, 
            patients.month,
            patients.day,
            patients.medimine_id,
            patients.address');
        $this->db->from('bills');
        $this->db->join('patients', 'patients.id = bills.patient_id', 'left');
        $this->db->where('bills.bill_no', $bill_no);
        
        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * Update payment status
     */
    public function update_payment_status($bill_id, $paid_amount, $due_amount, $status)
    {
        $data = array(
            'paid_amount' => $paid_amount,
            'due_amount' => $due_amount,
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $bill_id);
        return $this->db->update('bills', $data);
    }

    /**
     * Add new payment to bill
     */
    public function add_payment($bill_id, $payment_data)
    {
        $payment_data['bill_id'] = $bill_id;
        $payment_data['created_at'] = date('Y-m-d H:i:s');
        
        $this->db->insert('bill_payments', $payment_data);
        return $this->db->insert_id();
    }

    /**
     * Get total due amount for a patient
     */
    public function get_patient_total_due($patient_id)
    {
        $this->db->select('COALESCE(SUM(due_amount),0) as total_due');
        $this->db->from('bills');
        $this->db->where('patient_id', $patient_id);
        $this->db->where('due_amount >', 0);
        
        $query = $this->db->get();
        $result = $query->row();
        return $result ? $result->total_due : 0;
    }
}