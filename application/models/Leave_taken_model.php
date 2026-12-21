<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Leave_taken_model extends MY_model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get all staff members (active)
     */
    public function getStaffList()
    {
        if (!$this->db->table_exists('staff')) {
            return array();
        }
        
        $query = $this->db->select('staff.id, staff.employee_id, staff.name, staff.surname, staff.department_id, department.department_name, staff_designation.designation')
            ->join('department', 'department.id = staff.department_id', 'left')
            ->join('staff_designation', 'staff_designation.id = staff.staff_designation_id', 'left')
            ->where('staff.is_active', 1)
            ->order_by('staff.name', 'asc')
            ->get('staff');
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Get all leave types
     */
    public function getLeaveTypes()
    {
        if (!$this->db->table_exists('leave_types')) {
            return array();
        }
        
        $query = $this->db->where('is_active', 'yes')
            ->order_by('type', 'asc')
            ->get('leave_types');
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Get staff leave details (allotted leave)
     */
    public function getStaffLeaveDetails($staff_id, $leave_type_id)
    {
        if (!$this->db->table_exists('staff_leave_details')) {
            return null;
        }
        
        $this->db->select('*');
        $this->db->from('staff_leave_details');
        $this->db->where('staff_id', $staff_id);
        $this->db->where('leave_type_id', $leave_type_id);
        $this->db->where('status', 'Approved');
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->row_array();
        }
        
        return null;
    }

    /**
     * Get all staff leave details for a staff
     */
    public function getStaffAllLeaveDetails($staff_id)
    {
        if (!$this->db->table_exists('staff_leave_details')) {
            return array();
        }
        
        $query = $this->db->select('staff_leave_details.*, leave_types.type as leave_type_name')
            ->join('leave_types', 'leave_types.id = staff_leave_details.leave_type_id')
            ->where('staff_leave_details.staff_id', $staff_id)
            ->where('staff_leave_details.status', 'Approved')
            ->get('staff_leave_details');
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Get staff leave balance for a specific leave type
     * ONLY counts leaves with status = 'Done'
     */
    public function getLeaveBalance($staff_id, $leave_type_id)
    {
        $alloted = 0;
        
        // Get allotted leave from staff_leave_details
        if ($this->db->table_exists('staff_leave_details')) {
            $this->db->select('alloted_leave');
            $this->db->from('staff_leave_details');
            $this->db->where('staff_id', $staff_id);
            $this->db->where('leave_type_id', $leave_type_id);
            $query = $this->db->get();
            
            if ($query && $query->num_rows() > 0) {
                $row = $query->row_array();
                $alloted = isset($row['alloted_leave']) && $row['alloted_leave'] !== '' ? (float)$row['alloted_leave'] : 0;
            }
        }

        // Get taken leaves from staff_leaves_taken where status = 'Done'
        $taken_days = 0;
        if ($this->db->table_exists('staff_leaves_taken')) {
            $this->db->select_sum('number_of_days');
            $this->db->from('staff_leaves_taken');
            $this->db->where('staff_id', $staff_id);
            $this->db->where('leave_types_id', $leave_type_id);
            $this->db->where('is_delete', 'no');
            $this->db->where('status', 'Done');
            $query = $this->db->get();
            
            if ($query && $query->num_rows() > 0) {
                $row = $query->row_array();
                $taken_days = isset($row['number_of_days']) ? (float)$row['number_of_days'] : 0;
            }
        }

        // Get deductions from staff_leave_deductions for Done leaves only
        $deducted_days = 0;
        if ($this->db->table_exists('staff_leave_deductions')) {
            $this->db->select_sum('sld.leave_quantities');
            $this->db->from('staff_leave_deductions sld');
            $this->db->join('staff_leaves_taken slt', 'slt.id = sld.staff_leaves_taken_id', 'inner');
            $this->db->where('sld.staff_id', $staff_id);
            $this->db->where('sld.leave_type_id', $leave_type_id);
            $this->db->where('slt.status', 'Done');
            $this->db->where('slt.is_delete', 'no');
            $query = $this->db->get();
            
            if ($query && $query->num_rows() > 0) {
                $row = $query->row_array();
                $deducted_days = isset($row['leave_quantities']) ? (float)$row['leave_quantities'] : 0;
            }
        }

        $balance = $alloted - ($taken_days + $deducted_days);

        return array(
            'alloted' => $alloted,
            'taken' => $taken_days,
            'deducted' => $deducted_days,
            'balance' => $balance
        );
    }

    /**
     * Get all leave balances for a staff
     * ONLY counts leaves with status = 'Done'
     */
    public function getStaffAllLeaveBalances($staff_id)
    {
        $leave_types = $this->getLeaveTypes();
        $balances = array();

        foreach ($leave_types as $type) {
            $balance = $this->getLeaveBalance($staff_id, $type['id']);
            $balances[] = array(
                'leave_type_id' => $type['id'],
                'leave_type_name' => $type['type'],
                'alloted' => $balance['alloted'],
                'taken' => $balance['taken'],
                'deducted' => $balance['deducted'],
                'balance' => $balance['balance']
            );
        }

        return $balances;
    }

    /**
     * Get staff by ID
     */
    public function getStaffById($staff_id)
    {
        if (!$this->db->table_exists('staff')) {
            return null;
        }
        
        $query = $this->db->select('staff.*, department.department_name, staff_designation.designation')
            ->join('department', 'department.id = staff.department_id', 'left')
            ->join('staff_designation', 'staff_designation.id = staff.staff_designation_id', 'left')
            ->where('staff.id', $staff_id)
            ->get('staff');
        
        if ($query && $query->num_rows() > 0) {
            return $query->row_array();
        }
        
        return null;
    }

    /**
     * Save leave taken record
     */
    public function saveLeaveTaken($data)
    {
        if (!$this->db->table_exists('staff_leaves_taken')) {
            return false;
        }
        
        // Calculate number of days if not set
        if (!isset($data['number_of_days']) || empty($data['number_of_days'])) {
            $from_date = new DateTime($data['leave_from']);
            $to_date = new DateTime($data['leave_to']);
            $interval = $from_date->diff($to_date);
            $data['number_of_days'] = $interval->days + 1;
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        
        // Set default values for fields that might be missing
        if (!isset($data['staff_leave_details_id'])) {
            $data['staff_leave_details_id'] = 0;
        }
        if (!isset($data['approved_by'])) {
            $data['approved_by'] = 0;
        }
        if (!isset($data['submitted_by']) || empty($data['submitted_by'])) {
            $data['submitted_by'] = $this->customlib->getStaffID() ?: 0;
        }
        if (!isset($data['status'])) {
            $data['status'] = 'Pending';
        }
        if (!isset($data['is_delete'])) {
            $data['is_delete'] = 'no';
        }
        if (!isset($data['deleted_date'])) {
            $data['deleted_date'] = '0000-00-00 00:00:00';
        }
        if (!isset($data['delete_note'])) {
            $data['delete_note'] = '';
        }
        if (!isset($data['updated_by'])) {
            $data['updated_by'] = 0;
        }
        if (!isset($data['updated_date'])) {
            $data['updated_date'] = '0000-00-00 00:00:00';
        }

        $this->db->insert('staff_leaves_taken', $data);
        return $this->db->insert_id();
    }

    /**
     * Update leave taken record
     */
    public function updateLeaveTaken($id, $data)
    {
        if (!$this->db->table_exists('staff_leaves_taken')) {
            return false;
        }
        
        // Recalculate number of days
        if (isset($data['leave_from']) && isset($data['leave_to'])) {
            $from_date = new DateTime($data['leave_from']);
            $to_date = new DateTime($data['leave_to']);
            $interval = $from_date->diff($to_date);
            $data['number_of_days'] = $interval->days + 1;
        }

        $data['updated_date'] = date('Y-m-d H:i:s');
        $data['updated_by'] = $this->customlib->getStaffID() ?: 0;

        $this->db->where('id', $id)->update('staff_leaves_taken', $data);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Delete leave taken (soft delete)
     */
    public function deleteLeaveTaken($id, $delete_note = '')
    {
        if (!$this->db->table_exists('staff_leaves_taken')) {
            return false;
        }
        
        $data = array(
            'is_delete' => 'yes',
            'deleted_date' => date('Y-m-d H:i:s'),
            'delete_note' => $delete_note,
            'updated_by' => $this->customlib->getStaffID() ?: 0,
            'updated_date' => date('Y-m-d H:i:s')
        );

        $this->db->where('id', $id)->update('staff_leaves_taken', $data);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Get leave taken records with pagination
     */
    public function getLeaveTakenRecords($limit = 30, $offset = 0, $search = '')
    {
        if (!$this->db->table_exists('staff_leaves_taken')) {
            return array();
        }
        
        $this->db->select('
            staff_leaves_taken.*,
            staff.name,
            staff.surname,
            staff.employee_id,
            staff.department_id,
            department.department_name,
            leave_types.type as leave_type_name,
            approved.name as approved_by_name,
            approved.surname as approved_by_surname,
            submitted.name as submitted_by_name,
            submitted.surname as submitted_by_surname,
            updated.name as updated_by_name,
            updated.surname as updated_by_surname
        ');
        $this->db->from('staff_leaves_taken');
        $this->db->join('staff', 'staff.id = staff_leaves_taken.staff_id', 'left');
        $this->db->join('department', 'department.id = staff.department_id', 'left');
        $this->db->join('leave_types', 'leave_types.id = staff_leaves_taken.leave_types_id', 'left');
        $this->db->join('staff as approved', 'approved.id = staff_leaves_taken.approved_by', 'left');
        $this->db->join('staff as submitted', 'submitted.id = staff_leaves_taken.submitted_by', 'left');
        $this->db->join('staff as updated', 'updated.id = staff_leaves_taken.updated_by', 'left');
        
        $this->db->where('staff_leaves_taken.is_delete', 'no');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('staff.name', $search);
            $this->db->or_like('staff.surname', $search);
            $this->db->or_like('staff.employee_id', $search);
            $this->db->or_like('staff_leaves_taken.note', $search);
            $this->db->or_like('leave_types.type', $search);
            $this->db->group_end();
        }

        $this->db->order_by('staff_leaves_taken.created_at', 'DESC');
        $this->db->limit($limit, $offset);

        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Get total leave taken records count
     */
    public function getLeaveTakenCount($search = '')
    {
        if (!$this->db->table_exists('staff_leaves_taken')) {
            return 0;
        }
        
        $this->db->from('staff_leaves_taken');
        $this->db->join('staff', 'staff.id = staff_leaves_taken.staff_id', 'left');
        $this->db->join('leave_types', 'leave_types.id = staff_leaves_taken.leave_types_id', 'left');
        $this->db->where('staff_leaves_taken.is_delete', 'no');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('staff.name', $search);
            $this->db->or_like('staff.surname', $search);
            $this->db->or_like('staff.employee_id', $search);
            $this->db->or_like('staff_leaves_taken.note', $search);
            $this->db->or_like('leave_types.type', $search);
            $this->db->group_end();
        }

        return $this->db->count_all_results();
    }

    /**
     * Get single leave taken record
     */
    public function getLeaveTakenById($id)
    {
        if (!$this->db->table_exists('staff_leaves_taken')) {
            return null;
        }
        
        $query = $this->db->select('
            staff_leaves_taken.*,
            staff.name,
            staff.surname,
            staff.employee_id,
            staff.department_id,
            leave_types.type as leave_type_name,
            department.department_name
        ')
        ->join('staff', 'staff.id = staff_leaves_taken.staff_id', 'left')
        ->join('leave_types', 'leave_types.id = staff_leaves_taken.leave_types_id', 'left')
        ->join('department', 'department.id = staff.department_id', 'left')
        ->where('staff_leaves_taken.id', $id)
        ->get('staff_leaves_taken');
        
        if ($query && $query->num_rows() > 0) {
            return $query->row_array();
        }
        
        return null;
    }

    /**
     * Save leave document
     */
    public function saveLeaveDocument($staff_leave_taken_id, $file_path)
    {
        $table_name = 'leave_documents';
        
        if (!$this->db->table_exists($table_name)) {
            $this->createLeaveDocumentsTable();
        }
        
        $data = array(
            'staff_leaves_taken_id' => $staff_leave_taken_id,
            'documents_path' => $file_path,
            'created_at' => date('Y-m-d H:i:s')
        );

        $this->db->insert($table_name, $data);
        return $this->db->insert_id();
    }

    /**
     * Create leave_documents table
     */
    private function createLeaveDocumentsTable()
    {
        $this->load->dbforge();
        
        $fields = array(
            'id' => array(
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => TRUE
            ),
            'staff_leaves_taken_id' => array(
                'type' => 'INT',
                'constraint' => 11
            ),
            'documents_path' => array(
                'type' => 'VARCHAR',
                'constraint' => 255
            ),
            'created_at' => array(
                'type' => 'DATETIME'
            )
        );
        
        $this->dbforge->add_field($fields);
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('leave_documents', TRUE);
    }

    /**
     * Get leave documents
     */
    public function getLeaveDocuments($staff_leave_taken_id)
    {
        if (!$this->db->table_exists('leave_documents')) {
            return array();
        }
        
        $query = $this->db->where('staff_leaves_taken_id', $staff_leave_taken_id)
            ->order_by('created_at', 'DESC')
            ->get('leave_documents');
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Save additional leave
     */
    public function saveAdditionalLeave($data)
    {
        $table_name = 'staff_leave_taken_additional';
        
        if (!$this->db->table_exists($table_name)) {
            $this->createAdditionalLeaveTable();
        }
        
        $from_date = new DateTime($data['leave_from']);
        $to_date = new DateTime($data['leave_to']);
        $interval = $from_date->diff($to_date);
        $days = $interval->days + 1;

        $data['number_of_days'] = $days;
        $data['created_at'] = date('Y-m-d H:i:s');
        
        if (!isset($data['allowed_by']) || empty($data['allowed_by'])) {
            $data['allowed_by'] = $this->customlib->getStaffID() ?: 0;
        }
        if (!isset($data['updated_by']) || empty($data['updated_by'])) {
            $data['updated_by'] = $this->customlib->getStaffID() ?: 0;
        }
        if (!isset($data['updated_at'])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }
        if (!isset($data['is_delete'])) {
            $data['is_delete'] = 0;
        }
        if (!isset($data['deleted_by'])) {
            $data['deleted_by'] = '';
        }
        if (!isset($data['deleted_at'])) {
            $data['deleted_at'] = '0000-00-00 00:00:00';
        }

        $this->db->insert($table_name, $data);
        return $this->db->insert_id();
    }

    /**
     * Create additional leave table
     */
    private function createAdditionalLeaveTable()
    {
        $this->load->dbforge();
        
        $fields = array(
            'id' => array(
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => TRUE
            ),
            'staff_leave_taken_id' => array(
                'type' => 'INT',
                'constraint' => 11
            ),
            'staff_id' => array(
                'type' => 'INT',
                'constraint' => 11
            ),
            'leave_from' => array(
                'type' => 'DATE'
            ),
            'leave_to' => array(
                'type' => 'DATE'
            ),
            'number_of_days' => array(
                'type' => 'DECIMAL',
                'constraint' => '10,2'
            ),
            'note' => array(
                'type' => 'TEXT'
            ),
            'allowed_by' => array(
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0
            ),
            'updated_by' => array(
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0
            ),
            'updated_at' => array(
                'type' => 'DATETIME'
            ),
            'is_delete' => array(
                'type' => 'INT',
                'constraint' => 1,
                'default' => 0
            ),
            'deleted_by' => array(
                'type' => 'VARCHAR',
                'constraint' => 255,
                'default' => ''
            ),
            'deleted_at' => array(
                'type' => 'DATETIME'
            ),
            'created_at' => array(
                'type' => 'DATETIME'
            )
        );
        
        $this->dbforge->add_field($fields);
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('staff_leave_taken_additional', TRUE);
    }

    /**
     * Get additional leaves
     */
    public function getAdditionalLeaves($staff_leave_taken_id)
    {
        if (!$this->db->table_exists('staff_leave_taken_additional')) {
            return array();
        }
        
        $query = $this->db->where('staff_leave_taken_id', $staff_leave_taken_id)
            ->where('is_delete', 0)
            ->order_by('updated_at', 'DESC')
            ->get('staff_leave_taken_additional');
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Update leave status
     */
    public function updateLeaveStatus($id, $status, $approved_by = null)
    {
        if (!$this->db->table_exists('staff_leaves_taken')) {
            return false;
        }
        
        $data = array(
            'status' => $status,
            'updated_date' => date('Y-m-d H:i:s'),
            'updated_by' => $this->customlib->getStaffID() ?: 0
        );

        if ($status == 'Approved' && $approved_by) {
            $data['approved_by'] = $approved_by;
        }

        $this->db->where('id', $id)->update('staff_leaves_taken', $data);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Create staff_leave_status table
     */
    private function createLeaveStatusTable()
    {
        $this->load->dbforge();
        
        $fields = array(
            'id' => array(
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => TRUE
            ),
            'staff_leaves_taken_id' => array(
                'type' => 'INT',
                'constraint' => 11
            ),
            'status' => array(
                'type' => 'ENUM',
                'constraint' => array('Pending', 'Processing', 'Approved', 'Done', 'Cancelled'),
                'default' => 'Pending'
            ),
            'created_by' => array(
                'type' => 'VARCHAR',
                'constraint' => 50
            ),
            'created_at' => array(
                'type' => 'DATE'
            )
        );
        
        $this->dbforge->add_field($fields);
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('staff_leave_status', TRUE);
    }

    /**
     * Save leave status history
     */
    public function saveLeaveStatus($data)
    {
        if (!$this->db->table_exists('staff_leave_status')) {
            $this->createLeaveStatusTable();
        }
        
        $this->db->insert('staff_leave_status', $data);
        return $this->db->insert_id();
    }

    /**
     * Get leave status history with staff details
     */
    public function getLeaveStatusHistory($staff_leaves_taken_id)
    {
        if (!$this->db->table_exists('staff_leave_status')) {
            return array();
        }
        
        $this->db->select('sls.*, s.name, s.surname, s.employee_id');
        $this->db->from('staff_leave_status sls');
        $this->db->join('staff s', 's.id = sls.created_by', 'left');
        $this->db->where('sls.staff_leaves_taken_id', $staff_leaves_taken_id);
        $this->db->order_by('sls.created_at', 'ASC');
        $this->db->order_by('sls.id', 'ASC');
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            $results = $query->result_array();
            $status_history = array();
            $previous_status = null;
            foreach ($results as $row) {
                $status_history[] = array(
                    'id' => $row['id'],
                    'staff_leaves_taken_id' => $row['staff_leaves_taken_id'],
                    'old_status' => $previous_status ? $previous_status : 'Created',
                    'new_status' => $row['status'],
                    'created_by' => $row['created_by'],
                    'created_by_name' => isset($row['name']) ? $row['name'] . ' ' . $row['surname'] : 'System',
                    'created_by_employee_id' => isset($row['employee_id']) ? $row['employee_id'] : '',
                    'created_at' => $row['created_at'],
                    'status' => $row['status']
                );
                $previous_status = $row['status'];
            }
            return $status_history;
        }
        return array();
    }

    /**
     * Create staff_leave_deductions table
     */
    private function createLeaveDeductionsTable()
    {
        $this->load->dbforge();
        
        $fields = array(
            'id' => array(
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => TRUE
            ),
            'staff_id' => array(
                'type' => 'INT',
                'constraint' => 11
            ),
            'staff_leaves_taken_id' => array(
                'type' => 'INT',
                'constraint' => 11
            ),
            'leave_type_id' => array(
                'type' => 'INT',
                'constraint' => 11
            ),
            'leave_quantities' => array(
                'type' => 'INT',
                'constraint' => 11
            ),
            'note' => array(
                'type' => 'TEXT'
            ),
            'created_at' => array(
                'type' => 'DATETIME'
            ),
            'created_by' => array(
                'type' => 'VARCHAR',
                'constraint' => 50
            )
        );
        
        $this->dbforge->add_field($fields);
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('staff_leave_deductions', TRUE);
    }

    /**
     * Save leave deduction
     */
    public function saveLeaveDeduction($data)
    {
        if (!$this->db->table_exists('staff_leave_deductions')) {
            $this->createLeaveDeductionsTable();
        }
        
        $this->db->insert('staff_leave_deductions', $data);
        return $this->db->insert_id();
    }

    /**
     * Get leave deductions for a specific leave taken record
     */
    public function getLeaveDeductions($staff_leaves_taken_id)
    {
        if (!$this->db->table_exists('staff_leave_deductions')) {
            return array();
        }
        
        $this->db->select('sld.*, lt.type as leave_type_name');
        $this->db->from('staff_leave_deductions sld');
        $this->db->join('leave_types lt', 'lt.id = sld.leave_type_id', 'left');
        $this->db->where('sld.staff_leaves_taken_id', $staff_leaves_taken_id);
        $this->db->order_by('sld.created_at', 'ASC');
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Get leave deductions with staff details
     */
    public function getLeaveDeductionsWithDetails($staff_leaves_taken_id)
    {
        if (!$this->db->table_exists('staff_leave_deductions')) {
            return array();
        }
        
        $this->db->select('sld.*, lt.type as leave_type_name, s.name as staff_name, s.surname as staff_surname');
        $this->db->from('staff_leave_deductions sld');
        $this->db->join('leave_types lt', 'lt.id = sld.leave_type_id', 'left');
        $this->db->join('staff s', 's.id = sld.created_by', 'left');
        $this->db->where('sld.staff_leaves_taken_id', $staff_leaves_taken_id);
        $this->db->order_by('sld.created_at', 'ASC');
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Get deduction summary by leave type
     * ONLY counts deductions from leaves with status = 'Done'
     */
    public function getDeductionSummary($staff_leaves_taken_id)
    {
        if (!$this->db->table_exists('staff_leave_deductions')) {
            return array();
        }
        
        $this->db->select('sld.leave_type_id, lt.type as leave_type_name, SUM(sld.leave_quantities) as total_days, COUNT(sld.id) as deduction_count');
        $this->db->from('staff_leave_deductions sld');
        $this->db->join('leave_types lt', 'lt.id = sld.leave_type_id', 'left');
        $this->db->where('sld.staff_leaves_taken_id', $staff_leaves_taken_id);
        $this->db->group_by('sld.leave_type_id');
        $this->db->order_by('lt.type', 'ASC');
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Get all deductions for a staff
     * ONLY counts deductions from leaves with status = 'Done'
     */
    public function getStaffAllDeductions($staff_id)
    {
        if (!$this->db->table_exists('staff_leave_deductions')) {
            return array();
        }
        
        $this->db->select('sld.*, lt.type as leave_type_name, slt.status as leave_status');
        $this->db->from('staff_leave_deductions sld');
        $this->db->join('leave_types lt', 'lt.id = sld.leave_type_id', 'left');
        $this->db->join('staff_leaves_taken slt', 'slt.id = sld.staff_leaves_taken_id', 'inner');
        $this->db->where('sld.staff_id', $staff_id);
        $this->db->where('slt.status', 'Done');
        $this->db->where('slt.is_delete', 'no');
        $this->db->order_by('sld.created_at', 'DESC');
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Check leave availability and get alternative leave types
     */
    public function checkLeaveAvailability($staff_id, $leave_type_id, $days_needed)
    {
        $balance = $this->getLeaveBalance($staff_id, $leave_type_id);
        
        if ($balance['balance'] >= $days_needed) {
            return array(
                'available' => true,
                'leave_type_id' => $leave_type_id,
                'balance' => $balance['balance']
            );
        }

        // Find alternative leave types with sufficient balance
        $all_balances = $this->getStaffAllLeaveBalances($staff_id);
        $alternatives = array();

        foreach ($all_balances as $bal) {
            if ($bal['leave_type_id'] != $leave_type_id && $bal['balance'] >= $days_needed) {
                $alternatives[] = $bal;
            }
        }

        return array(
            'available' => false,
            'current_balance' => $balance['balance'],
            'alternatives' => $alternatives
        );
    }

    /**
     * Get total allocated leave count
     */
    public function getAllocatedLeaveCount()
    {
        if (!$this->db->table_exists('staff_leave_details')) {
            return 0;
        }
        return $this->db->where('status', 'Approved')->count_all_results('staff_leave_details');
    }

    /**
     * Get pending allocations count (staff with no allocations)
     */
    public function getPendingAllocationsCount()
    {
        if (!$this->db->table_exists('staff') || !$this->db->table_exists('staff_leave_details')) {
            return 0;
        }
        
        $staff_ids = $this->db->select('id')->where('is_active', 1)->get('staff')->result_array();
        $staff_ids = array_column($staff_ids, 'id');

        $allocated_staff = $this->db->select('staff_id')
            ->where('status', 'Approved')
            ->group_by('staff_id')
            ->get('staff_leave_details')
            ->result_array();
        $allocated_staff = array_column($allocated_staff, 'staff_id');

        $pending = array_diff($staff_ids, $allocated_staff);
        return count($pending);
    }

    /**
     * Get leave taken record with all details
     */
    public function getLeaveTakenWithDetails($id)
    {
        if (!$this->db->table_exists('staff_leaves_taken')) {
            return null;
        }
        
        $query = $this->db->select('
            staff_leaves_taken.*,
            staff.name,
            staff.surname,
            staff.employee_id,
            staff.email,
            staff.contact_no,
            staff.department_id,
            department.department_name,
            leave_types.type as leave_type_name,
            approved.name as approved_by_name,
            approved.surname as approved_by_surname,
            approved.employee_id as approved_by_employee_id,
            submitted.name as submitted_by_name,
            submitted.surname as submitted_by_surname,
            submitted.employee_id as submitted_by_employee_id,
            updated.name as updated_by_name,
            updated.surname as updated_by_surname,
            updated.employee_id as updated_by_employee_id
        ')
        ->join('staff', 'staff.id = staff_leaves_taken.staff_id', 'left')
        ->join('department', 'department.id = staff.department_id', 'left')
        ->join('leave_types', 'leave_types.id = staff_leaves_taken.leave_types_id', 'left')
        ->join('staff as approved', 'approved.id = staff_leaves_taken.approved_by', 'left')
        ->join('staff as submitted', 'submitted.id = staff_leaves_taken.submitted_by', 'left')
        ->join('staff as updated', 'updated.id = staff_leaves_taken.updated_by', 'left')
        ->where('staff_leaves_taken.id', $id)
        ->get('staff_leaves_taken');
        
        if ($query && $query->num_rows() > 0) {
            return $query->row_array();
        }
        return null;
    }

    /**
     * Get total staff count
     */
    public function getStaffCount()
    {
        if (!$this->db->table_exists('staff')) {
            return 0;
        }
        return $this->db->where('is_active', 1)->count_all_results('staff');
    }

    /**
     * Get leave summary for dashboard
     */
    public function getLeaveSummary($staff_id = null)
    {
        if (!$this->db->table_exists('staff_leaves_taken')) {
            return array();
        }
        
        $this->db->select('
            status,
            COUNT(*) as count,
            SUM(number_of_days) as total_days
        ');
        $this->db->from('staff_leaves_taken');
        $this->db->where('is_delete', 'no');
        
        if ($staff_id) {
            $this->db->where('staff_id', $staff_id);
        }
        
        $this->db->group_by('status');
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Get leave taken by date range
     * ONLY gets leaves with status = 'Done'
     */
    public function getLeaveTakenByDateRange($from_date, $to_date, $staff_id = null)
    {
        if (!$this->db->table_exists('staff_leaves_taken')) {
            return array();
        }
        
        $this->db->select('
            staff_leaves_taken.*,
            staff.name,
            staff.surname,
            staff.employee_id,
            leave_types.type as leave_type_name
        ');
        $this->db->from('staff_leaves_taken');
        $this->db->join('staff', 'staff.id = staff_leaves_taken.staff_id', 'left');
        $this->db->join('leave_types', 'leave_types.id = staff_leaves_taken.leave_types_id', 'left');
        $this->db->where('staff_leaves_taken.is_delete', 'no');
        $this->db->where('staff_leaves_taken.status', 'Done');
        $this->db->where('staff_leaves_taken.leave_from >=', $from_date);
        $this->db->where('staff_leaves_taken.leave_to <=', $to_date);
        
        if ($staff_id) {
            $this->db->where('staff_leaves_taken.staff_id', $staff_id);
        }
        
        $this->db->order_by('staff_leaves_taken.leave_from', 'ASC');
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            return $query->result_array();
        }
        return array();
    }

    /**
     * Get total taken days for a staff by leave type
     * ONLY counts leaves with status = 'Done'
     */
    public function getTotalTakenDays($staff_id, $leave_type_id = null)
    {
        $this->db->select_sum('number_of_days');
        $this->db->from('staff_leaves_taken');
        $this->db->where('staff_id', $staff_id);
        $this->db->where('is_delete', 'no');
        $this->db->where('status', 'Done');
        
        if ($leave_type_id) {
            $this->db->where('leave_types_id', $leave_type_id);
        }
        
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            $row = $query->row_array();
            return isset($row['number_of_days']) ? (float)$row['number_of_days'] : 0;
        }
        return 0;
    }

    /**
     * Get total deducted days for a staff by leave type
     * ONLY counts deductions from leaves with status = 'Done'
     */
    public function getTotalDeductedDays($staff_id, $leave_type_id = null)
    {
        $this->db->select_sum('sld.leave_quantities');
        $this->db->from('staff_leave_deductions sld');
        $this->db->join('staff_leaves_taken slt', 'slt.id = sld.staff_leaves_taken_id', 'inner');
        $this->db->where('sld.staff_id', $staff_id);
        $this->db->where('slt.status', 'Done');
        $this->db->where('slt.is_delete', 'no');
        
        if ($leave_type_id) {
            $this->db->where('sld.leave_type_id', $leave_type_id);
        }
        
        $query = $this->db->get();
        
        if ($query && $query->num_rows() > 0) {
            $row = $query->row_array();
            return isset($row['leave_quantities']) ? (float)$row['leave_quantities'] : 0;
        }
        return 0;
    }
}
?>