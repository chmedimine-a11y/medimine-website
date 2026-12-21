<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Newhr_model extends MY_model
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
        return $this->db->select('staff.id, staff.employee_id, staff.name, staff.surname, staff.department_id, department.department_name, staff_designation.designation')
            ->join('department', 'department.id = staff.department_id', 'left')
            ->join('staff_designation', 'staff_designation.id = staff.staff_designation_id', 'left')
            ->where('staff.is_active', 1)
            ->order_by('staff.name', 'asc')
            ->get('staff')
            ->result_array();
    }

    /**
     * Get all leave types
     */
    public function getLeaveTypes()
    {
        return $this->db->where('is_active', 'yes')
            ->order_by('type', 'asc')
            ->get('leave_types')
            ->result_array();
    }

    /**
     * Get all leave allocations with staff and submitter details
     */
    public function getAllLeaveAllocations($staff_id = '')
    {
        try {
            $this->db->select('
                staff_leave_details.*, 
                staff.name, 
                staff.surname, 
                staff.employee_id, 
                staff.department_id,
                department.department_name,
                leave_types.type as leave_type_name, 
                staff_submitter.name as submitted_by_name, 
                staff_submitter.surname as submitted_by_surname,
                staff_submitter.employee_id as submitter_employee_id
            ');
            $this->db->from('staff_leave_details');
            $this->db->join('staff', 'staff.id = staff_leave_details.staff_id', 'left');
            $this->db->join('department', 'department.id = staff.department_id', 'left');
            $this->db->join('leave_types', 'leave_types.id = staff_leave_details.leave_type_id', 'left');
            $this->db->join('staff as staff_submitter', 'staff_submitter.id = staff_leave_details.submitted_by', 'left');

            if ($staff_id != '') {
                $this->db->where('staff_leave_details.staff_id', $staff_id);
            }

            $this->db->order_by('staff.name', 'asc');
            $this->db->order_by('leave_types.type', 'asc');

            $query = $this->db->get();

            if ($query && $query->num_rows() > 0) {
                return $query->result_array();
            }
            return array();
        } catch (Exception $e) {
            log_message('error', 'Error in getAllLeaveAllocations: ' . $e->getMessage());
            return array();
        }
    }

    /**
     * Get leave allocations for a specific staff
     */
    public function getStaffLeaveAllocations($staff_id)
    {
        return $this->db->select('staff_leave_details.*, leave_types.type as leave_type_name')
            ->from('staff_leave_details')
            ->join('leave_types', 'leave_types.id = staff_leave_details.leave_type_id')
            ->where('staff_leave_details.staff_id', $staff_id)
            ->order_by('leave_types.type', 'asc')
            ->get()
            ->result_array();
    }

    /**
     * Get single leave allocation
     */
    public function getLeaveAllocation($staff_id, $leave_type_id)
    {
        return $this->db->where('staff_id', $staff_id)
            ->where('leave_type_id', $leave_type_id)
            ->get('staff_leave_details')
            ->row_array();
    }

    /**
     * Save or update leave allocation
     */
    public function saveLeaveAllocation($data)
    {
        $existing = $this->getLeaveAllocation($data['staff_id'], $data['leave_type_id']);

        if (!empty($existing['id'])) {
            $this->db->where('id', $existing['id'])->update('staff_leave_details', $data);
            return $existing['id'];
        } else {
            $this->db->insert('staff_leave_details', $data);
            return $this->db->insert_id();
        }
    }

    /**
     * Delete leave allocation
     */
    public function deleteLeaveAllocation($id)
    {
        $this->db->where('id', $id)->delete('staff_leave_details');
        return $this->db->affected_rows() > 0;
    }

    /**
     * Search staff by name or employee ID
     */
    public function searchStaff($search_term)
    {
        $this->db->select('staff.id, staff.employee_id, staff.name, staff.surname, staff.department_id, department.department_name');
        $this->db->join('department', 'department.id = staff.department_id', 'left');
        $this->db->where('staff.is_active', 1);

        if (!empty($search_term)) {
            $this->db->group_start();
            $this->db->like('staff.name', $search_term);
            $this->db->or_like('staff.surname', $search_term);
            $this->db->or_like('staff.employee_id', $search_term);
            $this->db->or_like('CONCAT(staff.name, " ", staff.surname)', $search_term);
            $this->db->group_end();
        }

        $this->db->limit(20);
        return $this->db->get('staff')->result_array();
    }

    /**
     * Get staff leave summary
     */
    public function getStaffLeaveSummary($staff_id)
    {
        $leave_types = $this->getLeaveTypes();
        $summary = array();

        foreach ($leave_types as $type) {
            $allocation = $this->getLeaveAllocation($staff_id, $type['id']);
            $alloted = isset($allocation['alloted_leave']) ? (float)$allocation['alloted_leave'] : 0;

            // Calculate taken leaves from staff_leave_request
            $taken = $this->db->select_sum('leave_days')
                ->where('staff_id', $staff_id)
                ->where('leave_type_id', $type['id'])
                ->where('status', 'approve')
                ->get('staff_leave_request')
                ->row_array();

            $taken_days = isset($taken['leave_days']) ? (float)$taken['leave_days'] : 0;

            $summary[] = array(
                'leave_type_id' => $type['id'],
                'leave_type_name' => $type['type'],
                'alloted' => $alloted,
                'taken' => $taken_days,
                'balance' => $alloted - $taken_days
            );
        }

        return $summary;
    }

    /**
     * Get staff by ID with details
     */
    public function getStaffById($staff_id)
    {
        return $this->db->select('staff.*, department.department_name, staff_designation.designation')
            ->join('department', 'department.id = staff.department_id', 'left')
            ->join('staff_designation', 'staff_designation.id = staff.staff_designation_id', 'left')
            ->where('staff.id', $staff_id)
            ->get('staff')
            ->row_array();
    }

    /**
     * Get all staff with their leave allocations
     */
    public function getStaffWithLeaveAllocations()
    {
        $staff = $this->getStaffList();
        $result = array();

        foreach ($staff as $member) {
            $member['leave_allocations'] = $this->getStaffLeaveAllocations($member['id']);
            $result[] = $member;
        }

        return $result;
    }

    /**
     * Bulk insert leave allocations
     */
    public function bulkInsertLeaveAllocations($staff_id, $leave_data)
    {
        $submitted_by = $this->customlib->getStaffID();
        $count = 0;

        foreach ($leave_data as $leave) {
            if (isset($leave['leave_type_id']) && isset($leave['alloted_leave'])) {
                $data = array(
                    'staff_id' => $staff_id,
                    'leave_type_id' => $leave['leave_type_id'],
                    'alloted_leave' => $leave['alloted_leave'],
                    'submitted_by' => $submitted_by,
                    'updated_at' => date('Y-m-d H:i:s')
                );

                $this->saveLeaveAllocation($data);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Get staff count
     */
    public function getStaffCount()
    {
        return $this->db->where('is_active', 1)->count_all_results('staff');
    }

    /**
     * Get total leave allocations count
     */
    public function getAllocationsCount()
    {
        return $this->db->count_all_results('staff_leave_details');
    }

    /**
     * Get pending allocations (staff with no allocations)
     */
    public function getPendingAllocationsCount()
    {
        $staff_ids = $this->db->select('id')->where('is_active', 1)->get('staff')->result_array();
        $staff_ids = array_column($staff_ids, 'id');

        $allocated_staff = $this->db->select('staff_id')->group_by('staff_id')->get('staff_leave_details')->result_array();
        $allocated_staff = array_column($allocated_staff, 'staff_id');

        $pending = array_diff($staff_ids, $allocated_staff);
        return count($pending);
    }

    /**
     * Get leave types with count of allocations
     */
    public function getLeaveTypesWithAllocationCount()
    {
        $this->db->select('leave_types.*, COUNT(staff_leave_details.id) as allocation_count');
        $this->db->from('leave_types');
        $this->db->join('staff_leave_details', 'staff_leave_details.leave_type_id = leave_types.id', 'left');
        $this->db->where('leave_types.is_active', 'yes');
        $this->db->group_by('leave_types.id');
        $this->db->order_by('leave_types.type', 'asc');
        return $this->db->get()->result_array();
    }

    /**
     * Get Leave Balances for all staff
     */
    public function getLeaveBalances()
    {
        $staff = $this->getStaffList();
        $leave_types = $this->getLeaveTypes();
        $rows = array();

        foreach ($staff as $member) {
            $row = $member;
            $row['leave'] = array();
            foreach ($leave_types as $type) {
                $allotted = $this->db->select('alloted_leave')
                    ->where('staff_id', $member['id'])
                    ->where('leave_type_id', $type['id'])
                    ->get('staff_leave_details')
                    ->row_array();
                    
                $taken = $this->db->select_sum('leave_days')
                    ->where('staff_id', $member['id'])
                    ->where('leave_type_id', $type['id'])
                    ->where('status', 'approve')
                    ->get('staff_leave_request')
                    ->row_array();
                    
                $entitlement = isset($allotted['alloted_leave']) ? (float) $allotted['alloted_leave'] : 0;
                $used = isset($taken['leave_days']) ? (float) $taken['leave_days'] : 0;
                $row['leave'][] = array(
                    'type'        => $type['type'],
                    'entitlement' => $entitlement,
                    'taken'       => $used,
                    'balance'     => $entitlement - $used,
                );
            }
            $rows[] = $row;
        }

        return array('leave_types' => $leave_types, 'rows' => $rows);
    }
}