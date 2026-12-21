<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Hr_model extends MY_model
{
    public function dashboardSummary($month, $branch = '')
    {
        $start_date = date('Y-m-01', strtotime($month));
        $end_date   = date('Y-m-t', strtotime($month));

        return array(
            'active_staff'    => $this->countActiveStaff($branch),
            'category_counts' => $this->categoryCounts($branch),
            'present_days'    => $this->countAttendance($start_date, $end_date, 'Present', $branch),
            'absent_days'     => $this->countAttendance($start_date, $end_date, 'Absent', $branch),
            'late_entries'    => $this->countAttendance($start_date, $end_date, 'Late', $branch),
            'pending_leaves'  => $this->countPendingLeaves($branch),
            'salary_payable'  => $this->sumSalaryPayable($month, $branch),
            'average_kpi'     => $this->averageKpi($month, $branch),
            'active_warnings' => $this->countActiveWarnings($branch),
        );
    }

    public function getBranches()
    {
        $branches = array();

        $staff_locations = $this->db->select('location as branch_name')
            ->where('location !=', '')
            ->group_by('location')
            ->get('staff')
            ->result_array();

        foreach ($staff_locations as $row) {
            $branches[$row['branch_name']] = $row['branch_name'];
        }

        if ($this->db->table_exists('hr_staff_profiles')) {
            $profile_branches = $this->db->select('branch_name')
                ->where('branch_name !=', '')
                ->group_by('branch_name')
                ->get('hr_staff_profiles')
                ->result_array();

            foreach ($profile_branches as $row) {
                $branches[$row['branch_name']] = $row['branch_name'];
            }
        }

        natcasesort($branches);
        $result = array();
        foreach ($branches as $branch) {
            $result[] = array('branch_name' => $branch);
        }

        return $result;
    }

    public function getStaffOptions()
    {
        return $this->db->select('staff.id, staff.employee_id, staff.name, staff.surname, department.department_name, staff_designation.designation')
            ->join('department', 'department.id = staff.department_id', 'left')
            ->join('staff_designation', 'staff_designation.id = staff.staff_designation_id', 'left')
            ->where('staff.is_active', 1)
            ->order_by('staff.name', 'asc')
            ->get('staff')
            ->result_array();
    }

    public function getEmployeeMaster($staff_id = '')
    {
        $this->db->select('staff.id as staff_id, staff.employee_id, staff.name, staff.surname, staff.email, staff.contact_no, staff.emergency_contact_no, staff.date_of_joining, staff.basic_salary as staff_basic_salary, staff.location, department.department_name, staff_designation.designation, hr_staff_profiles.id as profile_id, hr_staff_profiles.is_hr_employee, hr_staff_profiles.employment_category, hr_staff_profiles.payment_type, hr_staff_profiles.hourly_rate, hr_staff_profiles.doctor_payment_basis, hr_staff_profiles.doctor_share_percent, hr_staff_profiles.branch_name, hr_staff_profiles.grade, hr_staff_profiles.weekly_off, hr_staff_profiles.duty_hours, hr_staff_profiles.reporting_to, hr_staff_profiles.access_role, hr_staff_profiles.employment_status, hr_staff_profiles.gross_salary, hr_staff_profiles.basic_salary, hr_staff_profiles.house_rent, hr_staff_profiles.medical, hr_staff_profiles.transport, hr_staff_profiles.other_allowance, hr_staff_profiles.remarks');
        $this->db->from('staff');
        $this->db->join('department', 'department.id = staff.department_id', 'left');
        $this->db->join('staff_designation', 'staff_designation.id = staff.staff_designation_id', 'left');
        $this->db->join('hr_staff_profiles', 'hr_staff_profiles.staff_id = staff.id', 'left');
        $this->db->where('staff.is_active', 1);
        if ($staff_id != '') {
            $this->db->where('staff.id', $staff_id);
        }
        return $this->db->order_by('staff.name', 'asc')->get()->result_array();
    }

    public function getEmployeeProfile($staff_id)
    {
        return $this->db->where('staff_id', $staff_id)->get('hr_staff_profiles')->row_array();
    }

    public function getPeopleByCategory($category)
    {
        $rows = $this->getEmployeeMaster();
        $result = array();
        foreach ($rows as $row) {
            if ($row['employment_category'] == $category) {
                $result[] = $row;
            }
        }

        return $result;
    }

    public function saveEmployeeProfile($data)
    {
        $existing = $this->getEmployeeProfile($data['staff_id']);
        if (!empty($existing['id'])) {
            $this->db->where('id', $existing['id'])->update('hr_staff_profiles', $data);
            return $existing['id'];
        }

        $this->db->insert('hr_staff_profiles', $data);
        return $this->db->insert_id();
    }

    public function payrollAutomationRows($month, $branch = '', $category = '')
    {
        $month_start = date('Y-m-01', strtotime($month));
        $month_end   = date('Y-m-t', strtotime($month));
        $days_in_month = (int) date('t', strtotime($month_start));
        $staff = $this->getEmployeeMaster();
        $rows = array();

        foreach ($staff as $member) {
            if ((int) $member['is_hr_employee'] !== 1) {
                continue;
            }
            if (in_array($member['employment_category'], array('Chamber Doctor', 'System User'))) {
                continue;
            }
            if ($category != '' && $member['employment_category'] != $category) {
                continue;
            }

            $staff_branch = !empty($member['branch_name']) ? $member['branch_name'] : $member['location'];
            if ($branch != '' && $staff_branch != $branch) {
                continue;
            }

            $gross = $member['payment_type'] == 'Hourly' ? $this->hourlyGrossPay($member['staff_id'], $month_start, $this->moneyValue($member, 'hourly_rate')) : $this->moneyValue($member, 'gross_salary');
            $basic = $this->moneyValue($member, 'basic_salary');
            if ($basic <= 0) {
                $basic = (float) $member['staff_basic_salary'];
            }
            if ($gross <= 0) {
                $gross = $basic + $this->moneyValue($member, 'house_rent') + $this->moneyValue($member, 'medical') + $this->moneyValue($member, 'transport') + $this->moneyValue($member, 'other_allowance');
            }

            $attendance = $this->attendanceSummary($member['staff_id'], $month_start, $month_end);
            $lwp_days = $this->leaveWithoutPayDays($member['staff_id'], $month_start, $month_end);
            $daily_salary = $gross > 0 ? round($gross / $days_in_month, 2) : 0;
            $deduction = $member['payment_type'] == 'Hourly' ? 0 : round($daily_salary * ((int) $attendance['absent_days'] + (float) $lwp_days), 2);
            $bonus = $this->existingPayrollBonus($member['staff_id'], $month_start);
            $net_payable = max(0, round($gross - $deduction + $bonus, 2));

            $rows[] = array(
                'month' => $month_start,
                'staff_id' => $member['staff_id'],
                'employee_id' => $member['employee_id'],
                'employee_name' => trim($member['name'] . ' ' . $member['surname']),
                'branch_name' => $staff_branch,
                'department_name' => $member['department_name'],
                'gross_salary' => $gross,
                'basic_salary' => $basic,
                'house_rent' => $this->moneyValue($member, 'house_rent'),
                'medical' => $this->moneyValue($member, 'medical'),
                'transport' => $this->moneyValue($member, 'transport'),
                'other_allowance' => $this->moneyValue($member, 'other_allowance'),
                'present_days' => (int) $attendance['present_days'],
                'absent_days' => (int) $attendance['absent_days'],
                'lwp_days' => (float) $lwp_days,
                'daily_salary' => $daily_salary,
                'deduction' => $deduction,
                'bonus_incentive' => $bonus,
                'net_payable' => $net_payable,
                'payment_status' => $this->existingPaymentStatus($member['staff_id'], $month_start),
                'remarks' => $member['payment_type'] == 'Hourly' ? 'Hourly rate based draft' : '',
            );
        }

        return $rows;
    }

    public function savePayrollAutomation($month, $branch, $generated_by, $category = '')
    {
        $rows = $this->payrollAutomationRows($month, $branch, $category);
        foreach ($rows as $row) {
            $row['generated_by'] = $generated_by;
            $row['updated_at'] = date('Y-m-d H:i:s');
            $existing = $this->db->select('id')
                ->where('month', $row['month'])
                ->where('staff_id', $row['staff_id'])
                ->get('hr_payroll_automation')
                ->row_array();
            if (!empty($existing['id'])) {
                $this->db->where('id', $existing['id'])->update('hr_payroll_automation', $row);
            } else {
                $row['created_at'] = date('Y-m-d H:i:s');
                $this->db->insert('hr_payroll_automation', $row);
            }
        }

        return count($rows);
    }

    public function getKpiRecords($month = '', $staff_id = '')
    {
        if (!$this->db->table_exists('hr_kpi_evaluations')) {
            return array();
        }

        $this->db->select('hr_kpi_evaluations.*, staff.employee_id, staff.name, staff.surname, department.department_name, staff_designation.designation, evaluator.name as evaluator_name, evaluator.surname as evaluator_surname');
        $this->db->join('staff', 'staff.id = hr_kpi_evaluations.staff_id', 'left');
        $this->db->join('staff as evaluator', 'evaluator.id = hr_kpi_evaluations.evaluator_id', 'left');
        $this->db->join('department', 'department.id = staff.department_id', 'left');
        $this->db->join('staff_designation', 'staff_designation.id = staff.staff_designation_id', 'left');
        if ($month != '') {
            $this->db->where('hr_kpi_evaluations.month', date('Y-m-01', strtotime($month)));
        }
        if ($staff_id != '') {
            $this->db->where('hr_kpi_evaluations.staff_id', $staff_id);
        }
        return $this->db->order_by('hr_kpi_evaluations.month', 'desc')
            ->order_by('hr_kpi_evaluations.id', 'desc')
            ->get('hr_kpi_evaluations')
            ->result_array();
    }

    public function saveKpi($data)
    {
        $data['total_score'] = (float) $data['kpi_1'] + (float) $data['kpi_2'] + (float) $data['kpi_3'] + (float) $data['kpi_4'] + (float) $data['kpi_5'] + (float) $data['kpi_6'] + (float) $data['kpi_7'] + (float) $data['kpi_8'];
        $data['rating']      = $this->resolveKpiRating($data['total_score']);

        if (!empty($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            $this->db->where('id', $id)->update('hr_kpi_evaluations', $data);
            return $id;
        }

        $existing = $this->db->select('id')
            ->where('month', $data['month'])
            ->where('staff_id', $data['staff_id'])
            ->get('hr_kpi_evaluations')
            ->row_array();

        if (!empty($existing['id'])) {
            $this->db->where('id', $existing['id'])->update('hr_kpi_evaluations', $data);
            return $existing['id'];
        }

        $this->db->insert('hr_kpi_evaluations', $data);
        return $this->db->insert_id();
    }

    public function deleteKpi($id)
    {
        $this->db->where('id', $id)->delete('hr_kpi_evaluations');
    }

    public function getDocumentRecords($staff_id = '', $status = '')
    {
        if (!$this->db->table_exists('hr_documents_discipline')) {
            return array();
        }

        $this->db->select('hr_documents_discipline.*, staff.employee_id, staff.name, staff.surname, owner.name as responsible_name, owner.surname as responsible_surname');
        $this->db->join('staff', 'staff.id = hr_documents_discipline.staff_id', 'left');
        $this->db->join('staff as owner', 'owner.id = hr_documents_discipline.responsible_staff_id', 'left');
        if ($staff_id != '') {
            $this->db->where('hr_documents_discipline.staff_id', $staff_id);
        }
        if ($status != '') {
            $this->db->where('hr_documents_discipline.status', $status);
        }
        return $this->db->order_by('hr_documents_discipline.action_date', 'desc')
            ->order_by('hr_documents_discipline.id', 'desc')
            ->get('hr_documents_discipline')
            ->result_array();
    }

    public function saveDocument($data)
    {
        if (!empty($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            $this->db->where('id', $id)->update('hr_documents_discipline', $data);
            return $id;
        }

        $this->db->insert('hr_documents_discipline', $data);
        return $this->db->insert_id();
    }

    public function deleteDocument($id)
    {
        $this->db->where('id', $id)->delete('hr_documents_discipline');
    }

    public function leaveBalances()
    {
        $staff = $this->getStaffOptions();
        $leave_types = $this->db->order_by('type', 'asc')->get('leave_types')->result_array();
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

    private function countActiveStaff($branch)
    {
        $this->db->from('staff')
            ->join('hr_staff_profiles', 'hr_staff_profiles.staff_id = staff.id', 'inner')
            ->where('staff.is_active', 1)
            ->where('hr_staff_profiles.is_hr_employee', 1)
            ->where_in('hr_staff_profiles.employment_category', array('Regular Staff', 'Employee Doctor', 'Authority / Management'));
        if ($branch != '') {
            $this->db->group_start();
            $this->db->where('hr_staff_profiles.branch_name', $branch);
            $this->db->or_where('staff.location', $branch);
            $this->db->group_end();
        }
        return $this->db->count_all_results();
    }

    private function categoryCounts($branch)
    {
        $counts = array(
            'Regular Staff' => 0,
            'Employee Doctor' => 0,
            'Authority / Management' => 0,
            'Chamber Doctor' => 0,
        );

        if (!$this->db->table_exists('hr_staff_profiles')) {
            return $counts;
        }

        $this->db->select('hr_staff_profiles.employment_category, COUNT(*) as total')
            ->from('staff')
            ->join('hr_staff_profiles', 'hr_staff_profiles.staff_id = staff.id', 'inner')
            ->where('staff.is_active', 1)
            ->where_in('hr_staff_profiles.employment_category', array_keys($counts))
            ->group_by('hr_staff_profiles.employment_category');
        if ($branch != '') {
            $this->db->group_start();
            $this->db->where('hr_staff_profiles.branch_name', $branch);
            $this->db->or_where('staff.location', $branch);
            $this->db->group_end();
        }
        $rows = $this->db->get()->result_array();
        foreach ($rows as $row) {
            $counts[$row['employment_category']] = (int) $row['total'];
        }
        return $counts;
    }

    private function attendanceSummary($staff_id, $start_date, $end_date)
    {
        $rows = $this->db->select('staff_attendance_type.type, COUNT(*) as total')
            ->from('staff_attendance')
            ->join('staff_attendance_type', 'staff_attendance_type.id = staff_attendance.staff_attendance_type_id', 'left')
            ->where('staff_attendance.staff_id', $staff_id)
            ->where('staff_attendance.date >=', $start_date)
            ->where('staff_attendance.date <=', $end_date)
            ->group_by('staff_attendance_type.type')
            ->get()
            ->result_array();

        $summary = array('present_days' => 0, 'absent_days' => 0);
        foreach ($rows as $row) {
            $type = strtolower($row['type']);
            if ($type == 'present' || $type == 'late') {
                $summary['present_days'] += (int) $row['total'];
            } elseif ($type == 'absent') {
                $summary['absent_days'] += (int) $row['total'];
            }
        }

        return $summary;
    }
public function getLeaveAllocations($staff_id = '')
{
    $this->db->select('staff_leave_details.*, staff.name, staff.surname, staff.employee_id, leave_types.type as leave_type_name, staff_submitter.name as submitted_by_name, staff_submitter.surname as submitted_by_surname');
    $this->db->from('staff_leave_details');
    $this->db->join('staff', 'staff.id = staff_leave_details.staff_id', 'left');
    $this->db->join('leave_types', 'leave_types.id = staff_leave_details.leave_type_id', 'left');
    $this->db->join('staff as staff_submitter', 'staff_submitter.id = staff_leave_details.submitted_by', 'left');
    
    if ($staff_id != '') {
        $this->db->where('staff_leave_details.staff_id', $staff_id);
    }
    
    $this->db->order_by('staff.name', 'asc');
    $this->db->order_by('leave_types.type', 'asc');
    
    return $this->db->get()->result_array();
}
    private function leaveWithoutPayDays($staff_id, $start_date, $end_date)
    {
        $this->db->select_sum('staff_leave_request.leave_days');
        $this->db->from('staff_leave_request');
        $this->db->join('leave_types', 'leave_types.id = staff_leave_request.leave_type_id', 'left');
        $this->db->where('staff_leave_request.staff_id', $staff_id);
        $this->db->where('staff_leave_request.status', 'approve');
        $this->db->where('staff_leave_request.leave_from <=', $end_date);
        $this->db->where('staff_leave_request.leave_to >=', $start_date);
        $this->db->group_start();
        $this->db->where('LOWER(leave_types.type)', 'lwp');
        $this->db->or_like('LOWER(leave_types.type)', 'without pay');
        $this->db->group_end();
        $row = $this->db->get()->row_array();
        return isset($row['leave_days']) ? (float) $row['leave_days'] : 0;
    }

    private function existingPayrollBonus($staff_id, $month)
    {
        $row = $this->db->select('staff_payslip.net_salary, staff_payslip.basic, staff_payslip.total_allowance, staff_payslip.total_deduction, staff_payslip.leave_deduction, staff_payslip.tax')
            ->where('staff_id', $staff_id)
            ->where('LOWER(month)', strtolower(date('F', strtotime($month))))
            ->where('year', date('Y', strtotime($month)))
            ->get('staff_payslip')
            ->row_array();

        if (empty($row)) {
            return 0;
        }

        $bonus = (float) $row['total_allowance'] - (float) $row['total_deduction'] - (float) $row['leave_deduction'] - (float) $row['tax'];
        return $bonus > 0 ? round($bonus, 2) : 0;
    }

    private function existingPaymentStatus($staff_id, $month)
    {
        $row = $this->db->select('status')
            ->where('staff_id', $staff_id)
            ->where('LOWER(month)', strtolower(date('F', strtotime($month))))
            ->where('year', date('Y', strtotime($month)))
            ->get('staff_payslip')
            ->row_array();

        return !empty($row['status']) ? $row['status'] : 'Draft';
    }

    private function hourlyGrossPay($staff_id, $month, $hourly_rate)
    {
        if ($hourly_rate <= 0) {
            return 0;
        }

        $start_date = date('Y-m-01', strtotime($month));
        $end_date = date('Y-m-t', strtotime($month));
        $rows = $this->db->select('in_time, out_time')
            ->where('staff_id', $staff_id)
            ->where('date >=', $start_date)
            ->where('date <=', $end_date)
            ->where('in_time IS NOT NULL', null, false)
            ->where('out_time IS NOT NULL', null, false)
            ->get('staff_attendance')
            ->result_array();

        $hours = 0;
        foreach ($rows as $row) {
            $in = strtotime('1970-01-01 ' . $row['in_time']);
            $out = strtotime('1970-01-01 ' . $row['out_time']);
            if ($out > $in) {
                $hours += ($out - $in) / 3600;
            }
        }

        return round($hours * $hourly_rate, 2);
    }

    private function moneyValue($row, $key)
    {
        return isset($row[$key]) && $row[$key] !== '' ? (float) $row[$key] : 0;
    }

    private function countAttendance($start_date, $end_date, $type, $branch)
    {
        $this->db->from('staff_attendance');
        $this->db->join('staff_attendance_type', 'staff_attendance_type.id = staff_attendance.staff_attendance_type_id', 'left');
        $this->db->join('staff', 'staff.id = staff_attendance.staff_id', 'left');
        $this->db->where('staff_attendance.date >=', $start_date);
        $this->db->where('staff_attendance.date <=', $end_date);
        $this->db->where('staff_attendance_type.type', $type);
        $this->applyBranchFilter($branch);
        return $this->db->count_all_results();
    }

    private function countPendingLeaves($branch)
    {
        $this->db->from('staff_leave_request');
        $this->db->join('staff', 'staff.id = staff_leave_request.staff_id', 'left');
        $this->db->where('staff_leave_request.status', 'pending');
        $this->applyBranchFilter($branch);
        return $this->db->count_all_results();
    }

    private function sumSalaryPayable($month, $branch)
    {
        $this->db->select_sum('staff_payslip.net_salary');
        $this->db->from('staff_payslip');
        $this->db->join('staff', 'staff.id = staff_payslip.staff_id', 'left');
        $this->db->where('LOWER(staff_payslip.month) = ' . $this->db->escape(strtolower(date('F', strtotime($month)))), null, false);
        $this->db->where('staff_payslip.year', date('Y', strtotime($month)));
        $this->applyBranchFilter($branch);
        $row = $this->db->get()->row_array();
        return isset($row['net_salary']) ? (float) $row['net_salary'] : 0;
    }

    private function averageKpi($month, $branch)
    {
        if (!$this->db->table_exists('hr_kpi_evaluations')) {
            return 0;
        }

        $this->db->select_avg('hr_kpi_evaluations.total_score');
        $this->db->from('hr_kpi_evaluations');
        $this->db->join('staff', 'staff.id = hr_kpi_evaluations.staff_id', 'left');
        $this->db->where('hr_kpi_evaluations.month', date('Y-m-01', strtotime($month)));
        $this->applyBranchFilter($branch);
        $row = $this->db->get()->row_array();
        return isset($row['total_score']) ? round((float) $row['total_score'], 2) : 0;
    }

    private function countActiveWarnings($branch)
    {
        if (!$this->db->table_exists('hr_documents_discipline')) {
            return 0;
        }

        $this->db->from('hr_documents_discipline');
        $this->db->join('staff', 'staff.id = hr_documents_discipline.staff_id', 'left');
        $this->db->where_in('hr_documents_discipline.action_type', array('Warning', 'Show Cause'));
        $this->db->where('hr_documents_discipline.status', 'Open');
        $this->applyBranchFilter($branch);
        return $this->db->count_all_results();
    }

    private function applyBranchFilter($branch)
    {
        if ($branch != '') {
            if ($this->db->table_exists('hr_staff_profiles')) {
                $this->db->join('hr_staff_profiles', 'hr_staff_profiles.staff_id = staff.id', 'left');
                $this->db->group_start();
                $this->db->where('hr_staff_profiles.branch_name', $branch);
                $this->db->or_where('staff.location', $branch);
                $this->db->group_end();
            } else {
                $this->db->where('staff.location', $branch);
            }
        }
    }

    private function resolveKpiRating($score)
    {
        if ($score >= 72) {
            return 'Outstanding';
        } elseif ($score >= 64) {
            return 'Very Good';
        } elseif ($score >= 56) {
            return 'Good';
        } elseif ($score >= 40) {
            return 'Needs Improvement';
        }

        return 'Unsatisfactory';
    }
}
