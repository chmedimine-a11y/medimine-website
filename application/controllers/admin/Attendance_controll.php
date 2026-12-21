<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Attendance_controll extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'html', 'form']);
        $this->load->library(['session', 'form_validation']);
    }

    public function attendance_report()
    {
        // 1. Retrieve From/To Date via POST or GET
        $from_date = $this->input->post('from_date') ? $this->input->post('from_date') : $this->input->get('from_date');
        $to_date   = $this->input->post('to_date')   ? $this->input->post('to_date')   : $this->input->get('to_date');

        // Default range: 26th of previous month to 25th of current month
        if (!$from_date || !$to_date) {
            $current_day = (int)date('d');
            if ($current_day >= 26) {
                $from_date = date('Y-m-26');
                $to_date   = date('Y-m-25', strtotime('+1 month'));
            } else {
                $from_date = date('Y-m-26', strtotime('-1 month'));
                $to_date   = date('Y-m-25');
            }
        }

        $report_data = $this->_get_attendance_data($from_date, $to_date);

        $data['report_data'] = $report_data;
        $data['from_date']   = $from_date;
        $data['to_date']     = $to_date;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/attendance_report', $data);
        $this->load->view('layout/footer');
    }

    /**
     * EXPORT ALL STAFF ATTENDANCE TO EXCEL (STACKED PER-STAFF TABLES)
     */
    public function export_attendance_excel()
    {
        $from_date = $this->input->get('from_date');
        $to_date   = $this->input->get('to_date');

        if (!$from_date || !$to_date) {
            $from_date = date('Y-m-26', strtotime('-1 month'));
            $to_date   = date('Y-m-25');
        }

        $report_data = $this->_get_attendance_data($from_date, $to_date);

        // Clean output buffer before sending headers
        if (ob_get_length()) {
            ob_end_clean();
        }

        $filename = "Staff_Attendance_Report_" . $from_date . "_to_" . $to_date . ".xls";

        // Set Headers for Excel Download
        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        // Excel HTML Output
        echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
        echo '<head>';
        echo '<meta http-equiv="content-type" content="text/html; charset=utf-8">';
        echo '<style>
            body { font-family: Arial, sans-serif; font-size: 11pt; }
            .title-header { font-size: 16pt; font-weight: bold; color: #1F4E78; text-align: center; }
            .sub-title { font-size: 11pt; color: #595959; text-align: center; margin-bottom: 15px; }
            
            .staff-card-header { background-color: #2F5597; color: #FFFFFF; font-size: 11pt; font-weight: bold; height: 30px; text-align: left; padding-left: 10px; }
            .staff-card-summary { background-color: #2F5597; color: #FFFF00; font-size: 10pt; font-weight: bold; height: 30px; text-align: right; padding-right: 10px; }
            
            th { background-color: #5B9BD5; color: #FFFFFF; font-weight: bold; border: 0.5pt solid #8EA9DB; height: 25px; text-align: center; vertical-align: middle; }
            td { border: 0.5pt solid #D9D9D9; height: 22px; text-align: center; vertical-align: middle; font-size: 10pt; }
            
            .status-ontime { background-color: #E2EFDA; color: #375623; font-weight: bold; }
            .status-late { background-color: #FFF2CC; color: #7F6000; font-weight: bold; }
            .status-early { background-color: #FCE4D6; color: #C65911; font-weight: bold; }
            .status-missed { background-color: #F2F2F2; color: #A6A6A6; font-style: italic; }
            .status-off { background-color: #EDEDED; color: #595959; }
        </style>';
        echo '</head>';
        echo '<body>';

        echo '<table>';
        echo '<tr><td colspan="6" class="title-header">STAFF ATTENDANCE REPORT</td></tr>';
        echo '<tr><td colspan="6" class="sub-title">Period: ' . html_escape($from_date) . ' to ' . html_escape($to_date) . ' | Generated: ' . date('Y-m-d H:i') . '</td></tr>';
        echo '<tr><td colspan="6" style="border:none; height:10px;"></td></tr>';

        if (!empty($report_data)) {
            foreach ($report_data as $row) {
                $staff = $row['staff'];
                $emp_id = !empty($staff['employee_id']) ? $staff['employee_id'] : $staff['id'];
                $staff_fullname = $staff['name'] . ' ' . $staff['surname'];
                $role = !empty($staff['role']) ? $staff['role'] : 'N/A';

                // Header block for individual staff
                echo '<tr>';
                echo '<td colspan="4" class="staff-card-header">Employee ID: ' . html_escape($emp_id) . ' &nbsp;|&nbsp; Name: ' . html_escape($staff_fullname) . ' &nbsp;|&nbsp; Role: ' . html_escape($role) . '</td>';
                echo '<td colspan="2" class="staff-card-summary">Total Duty Hours: ' . $row['total_worked_formatted'] . '</td>';
                echo '</tr>';

                // Table Column Headers
                echo '<tr>';
                echo '<th style="width: 50px;">SL</th>';
                echo '<th style="width: 120px;">Date</th>';
                echo '<th style="width: 110px;">Entry Time</th>';
                echo '<th style="width: 110px;">Exit Time</th>';
                echo '<th style="width: 220px;">Status</th>';
                echo '<th style="width: 110px;">Duty Hours</th>';
                echo '</tr>';

                $sl = 1;
                if (!empty($row['daily_logs'])) {
                    foreach ($row['daily_logs'] as $date => $log) {
                        $entry_disp = $log['first_punch'] ? date('h:i A', strtotime($log['first_punch'])) : '-';
                        $exit_disp  = $log['last_punch'] ? date('h:i A', strtotime($log['last_punch'])) : '-';

                        // Calculate status string & CSS styling
                        $status_parts = [];
                        $cell_class = 'status-ontime';

                        if ($log['entry_status'] === 'Off Day') {
                            $status_str = 'Off Day';
                            $cell_class = 'status-off';
                        } elseif ($log['entry_status'] === 'Missed' && $log['exit_status'] === 'Missed') {
                            $status_str = 'Missed Punch';
                            $cell_class = 'status-missed';
                        } else {
                            // Entry evaluation
                            if ($log['entry_status'] === 'Late') {
                                $status_parts[] = 'Late Entry';
                                $cell_class = 'status-late';
                            } elseif ($log['entry_status'] === 'On Time') {
                                $status_parts[] = 'On Time Entry';
                            }

                            // Exit evaluation
                            if ($log['exit_status'] === 'Early Exit') {
                                $status_parts[] = 'Early Exit';
                                $cell_class = 'status-early';
                            } elseif ($log['exit_status'] === 'On Time') {
                                // Check if punch was significantly after scheduled exit for "Late Exit"
                                $status_parts[] = 'On Time Exit';
                            } elseif ($log['exit_status'] === 'Late Exit') {
                                $status_parts[] = 'Late Exit';
                            }

                            $status_str = implode(' | ', $status_parts);
                            if (empty($status_str)) {
                                $status_str = 'On Time';
                            }
                        }

                        $hrs_worked_disp = ($log['hours_worked'] > 0) ? $log['hours_worked'] . ' hrs' : '-';

                        echo '<tr>';
                        echo '<td>' . $sl++ . '</td>';
                        echo '<td>' . html_escape($date) . ' (' . date('D', strtotime($date)) . ')</td>';
                        echo '<td>' . $entry_disp . '</td>';
                        echo '<td>' . $exit_disp . '</td>';
                        echo '<td class="' . $cell_class . '">' . html_escape($status_str) . '</td>';
                        echo '<td>' . $hrs_worked_disp . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="6" style="color:#777;">No attendance records found for this period.</td></tr>';
                }

                // Space between staff tables
                echo '<tr><td colspan="6" style="border:none; height:18px;"></td></tr>';
            }
        } else {
            echo '<tr><td colspan="6" style="text-align:center;">No staff attendance data found for the selected period.</td></tr>';
        }

        echo '</table>';
        echo '</body>';
        echo '</html>';
        exit;
    }

    /**
     * PRIVATE HELPER TO GET ATTENDANCE DATA FOR BOTH REPORT & EXPORT
     */
    private function _get_attendance_data($from_date, $to_date)
    {
        $regular_staff = $this->db->select('DISTINCT(staff_id) as staff_id')
            ->from('regular_duty_table')
            ->where('regular_duty_date >=', $from_date)
            ->where('regular_duty_date <=', $to_date)
            ->get()->result_array();

        $shift_staff = $this->db->select('DISTINCT(staff_id) as staff_id')
            ->from('shift_duty_table')
            ->where('shift_duty_date >=', $from_date)
            ->where('shift_duty_date <=', $to_date)
            ->get()->result_array();

        $staff_ids = array_unique(array_filter(array_merge(
            array_column($regular_staff, 'staff_id'),
            array_column($shift_staff, 'staff_id')
        )));

        if (empty($staff_ids)) {
            return [];
        }

        $staff_members = $this->db->select('id, employee_id, name, surname, role')
            ->from('staff')
            ->where_in('id', $staff_ids)
            ->get()->result_array();

        $fp_map_rows = $this->db->select('staff_id, fingerprint_user_id')
            ->from('hr_fingerprint_user_map')
            ->where_in('staff_id', $staff_ids)
            ->get()->result_array();

        $fp_to_staff = [];
        foreach ($fp_map_rows as $map) {
            $fp_to_staff[$map['fingerprint_user_id']] = $map['staff_id'];
        }

        $regular_duties = $this->db->from('regular_duty_table')
            ->where_in('staff_id', $staff_ids)
            ->where('regular_duty_date >=', $from_date)
            ->where('regular_duty_date <=', $to_date)
            ->get()->result_array();

        $shift_duties = $this->db->from('shift_duty_table')
            ->where_in('staff_id', $staff_ids)
            ->where('shift_duty_date >=', $from_date)
            ->where('shift_duty_date <=', $to_date)
            ->get()->result_array();

        $duties = [];
        foreach ($regular_duties as $rd) {
            $duties[$rd['staff_id']][$rd['regular_duty_date']] = [
                'duty_type'   => 'regular',
                'duty_status' => $rd['duty_status'],
                'entry_time'  => $rd['entry_time'],
                'exit_time'   => $rd['exit_time']
            ];
        }
        foreach ($shift_duties as $sd) {
            $duties[$sd['staff_id']][$sd['shift_duty_date']] = [
                'duty_type'        => 'shift',
                'duty_status'      => $sd['duty_status'],
                'entry_time'       => $sd['entry_time'],
                'exit_time'        => $sd['exit_time'],
                'shift_entry_time' => $sd['shift_entry_time'],
                'shift_exit_time'  => $sd['shift_exit_time']
            ];
        }

        $fp_ids = array_filter(array_keys($fp_to_staff));
        $punches = [];

        if (!empty($fp_ids)) {
            $raw_punches = $this->db->from('hr_fingerprint_attendance_punches')
                ->where_in('fingerprint_user_id', $fp_ids)
                ->where('punch_date >=', $from_date)
                ->where('punch_date <=', $to_date)
                ->order_by('punch_time', 'ASC')
                ->get()->result_array();

            foreach ($raw_punches as $p) {
                $f_id   = $p['fingerprint_user_id'];
                $s_id   = isset($fp_to_staff[$f_id]) ? $fp_to_staff[$f_id] : null;
                $p_date = $p['punch_date'];

                if (!$s_id) continue;

                if (!isset($punches[$s_id][$p_date])) {
                    $punches[$s_id][$p_date] = [];
                }

                $is_duplicate = false;
                $current_ts = strtotime($p['punch_time']);

                foreach ($punches[$s_id][$p_date] as $valid_punch) {
                    $prev_ts = strtotime($valid_punch['punch_time']);
                    if (abs($current_ts - $prev_ts) < 600) {
                        $is_duplicate = true;
                        break;
                    }
                }

                if (!$is_duplicate) {
                    $punches[$s_id][$p_date][] = $p;
                }
            }
        }

        $report_data = [];

        foreach ($staff_members as $staff) {
            $s_id = $staff['id'];
            $total_seconds_worked = 0;
            $daily_logs = [];

            $period = new DatePeriod(
                new DateTime($from_date),
                new DateInterval('P1D'),
                (new DateTime($to_date))->modify('+1 day')
            );

            foreach ($period as $dt) {
                $date_str = $dt->format('Y-m-d');
                $duty = isset($duties[$s_id][$date_str]) ? $duties[$s_id][$date_str] : null;

                if (!$duty) continue;

                $day_punches = isset($punches[$s_id][$date_str]) ? $punches[$s_id][$date_str] : [];
                $first_punch = !empty($day_punches) ? $day_punches[0]['punch_time'] : null;
                $last_punch  = (count($day_punches) > 1) ? end($day_punches)['punch_time'] : null;

                $entry_status = 'Missed';
                $exit_status  = 'Missed';
                $hours_worked = 0;

                if ($duty['duty_status'] === 'off_day') {
                    $entry_status = 'Off Day';
                    $exit_status  = 'Off Day';
                } else {
                    $sched_entry = ($duty['duty_type'] == 'shift') ? $duty['shift_entry_time'] : $duty['entry_time'];
                    $sched_exit  = ($duty['duty_type'] == 'shift') ? $duty['shift_exit_time']  : $duty['exit_time'];

                    if ($first_punch && $sched_entry) {
                        $p_time = date('H:i:s', strtotime($first_punch));
                        $s_time = date('H:i:s', strtotime($sched_entry));
                        $entry_status = ($p_time <= $s_time) ? 'On Time' : 'Late';
                    }

                    if ($last_punch && $sched_exit) {
                        $p_time = date('H:i:s', strtotime($last_punch));
                        $s_time = date('H:i:s', strtotime($sched_exit));
                        if ($p_time < $s_time) {
                            $exit_status = 'Early Exit';
                        } elseif ($p_time > date('H:i:s', strtotime($sched_exit . ' +15 minutes'))) {
                            $exit_status = 'Late Exit';
                        } else {
                            $exit_status = 'On Time';
                        }
                    }

                    if ($first_punch && $last_punch) {
                        $diff = strtotime($last_punch) - strtotime($first_punch);
                        if ($diff > 0) {
                            $total_seconds_worked += $diff;
                            $hours_worked = round($diff / 3600, 2);
                        }
                    }
                }

                $daily_logs[$date_str] = [
                    'duty_type'    => $duty['duty_type'],
                    'first_punch'  => $first_punch,
                    'last_punch'   => $last_punch,
                    'entry_status' => $entry_status,
                    'exit_status'  => $exit_status,
                    'hours_worked' => $hours_worked
                ];
            }

            $total_hrs  = floor($total_seconds_worked / 3600);
            $total_mins = floor(($total_seconds_worked % 3600) / 60);

            $report_data[] = [
                'staff'                  => $staff,
                'total_worked_formatted' => "{$total_hrs}h {$total_mins}m",
                'total_hours_num'        => round($total_seconds_worked / 3600, 2),
                'daily_logs'             => $daily_logs
            ];
        }

        return $report_data;
    }

    public function staff_attandance_page($staff_id = NULL)
    {
        if (!$staff_id) {
            redirect('admin/attendance_controll/attendance_report');
        }

        $from_date = $this->input->get('from_date');
        $to_date   = $this->input->get('to_date');

        if (!$from_date || !$to_date) {
            $from_date = date('Y-m-26', strtotime('-1 month'));
            $to_date   = date('Y-m-25');
        }

        $staff = $this->db->select('id, employee_id, name, surname, role')
            ->from('staff')
            ->where('id', $staff_id)
            ->get()->row_array();

        if (!$staff) {
            show_404();
        }

        $fp_map = $this->db->select('fingerprint_user_id')
            ->from('hr_fingerprint_user_map')
            ->where('staff_id', $staff_id)
            ->get()->row_array();

        $fp_id = $fp_map ? $fp_map['fingerprint_user_id'] : null;

        $regular_duties = $this->db->from('regular_duty_table')
            ->where('staff_id', $staff_id)
            ->where('regular_duty_date >=', $from_date)
            ->where('regular_duty_date <=', $to_date)
            ->get()->result_array();

        $shift_duties = $this->db->from('shift_duty_table')
            ->where('staff_id', $staff_id)
            ->where('shift_duty_date >=', $from_date)
            ->where('shift_duty_date <=', $to_date)
            ->get()->result_array();

        $duties = [];
        foreach ($regular_duties as $rd) {
            $duties[$rd['regular_duty_date']] = [
                'duty_type'   => 'regular',
                'duty_status' => $rd['duty_status'],
                'entry_time'  => $rd['entry_time'],
                'exit_time'   => $rd['exit_time']
            ];
        }
        foreach ($shift_duties as $sd) {
            $duties[$sd['shift_duty_date']] = [
                'duty_type'        => 'shift',
                'duty_status'      => $sd['duty_status'],
                'entry_time'       => $sd['entry_time'],
                'exit_time'        => $sd['exit_time'],
                'shift_entry_time' => $sd['shift_entry_time'],
                'shift_exit_time'  => $sd['shift_exit_time']
            ];
        }

        $punches = [];
        if ($fp_id) {
            $raw_punches = $this->db->from('hr_fingerprint_attendance_punches')
                ->where('fingerprint_user_id', $fp_id)
                ->where('punch_date >=', $from_date)
                ->where('punch_date <=', $to_date)
                ->order_by('punch_time', 'ASC')
                ->get()->result_array();

            foreach ($raw_punches as $p) {
                $p_date = $p['punch_date'];
                if (!isset($punches[$p_date])) {
                    $punches[$p_date] = [];
                }

                $is_duplicate = false;
                $current_ts = strtotime($p['punch_time']);

                foreach ($punches[$p_date] as $valid_punch) {
                    $prev_ts = strtotime($valid_punch['punch_time']);
                    if (abs($current_ts - $prev_ts) < 600) {
                        $is_duplicate = true;
                        break;
                    }
                }

                if (!$is_duplicate) {
                    $punches[$p_date][] = $p;
                }
            }
        }

        $daily_logs = [];
        $total_seconds_worked = 0;

        $period = new DatePeriod(
            new DateTime($from_date),
            new DateInterval('P1D'),
            (new DateTime($to_date))->modify('+1 day')
        );

        foreach ($period as $dt) {
            $date_str = $dt->format('Y-m-d');
            $duty = isset($duties[$date_str]) ? $duties[$date_str] : null;

            if (!$duty) continue;

            $day_punches = isset($punches[$date_str]) ? $punches[$date_str] : [];
            $first_punch = !empty($day_punches) ? $day_punches[0]['punch_time'] : null;
            $last_punch  = (count($day_punches) > 1) ? end($day_punches)['punch_time'] : null;

            $entry_status = 'Missed';
            $exit_status  = 'Missed';
            $hours_worked = 0;

            if ($duty['duty_status'] === 'off_day') {
                $entry_status = 'Off Day';
                $exit_status  = 'Off Day';
            } else {
                $sched_entry = ($duty['duty_type'] == 'shift') ? $duty['shift_entry_time'] : $duty['entry_time'];
                $sched_exit  = ($duty['duty_type'] == 'shift') ? $duty['shift_exit_time']  : $duty['exit_time'];

                if ($first_punch && $sched_entry) {
                    $p_time = date('H:i:s', strtotime($first_punch));
                    $s_time = date('H:i:s', strtotime($sched_entry));
                    $entry_status = ($p_time <= $s_time) ? 'On Time' : 'Late';
                }

                if ($last_punch && $sched_exit) {
                    $p_time = date('H:i:s', strtotime($last_punch));
                    $s_time = date('H:i:s', strtotime($sched_exit));
                    if ($p_time < $s_time) {
                        $exit_status = 'Early Exit';
                    } elseif ($p_time > date('H:i:s', strtotime($sched_exit . ' +15 minutes'))) {
                        $exit_status = 'Late Exit';
                    } else {
                        $exit_status = 'On Time';
                    }
                }

                if ($first_punch && $last_punch) {
                    $diff = strtotime($last_punch) - strtotime($first_punch);
                    if ($diff > 0) {
                        $total_seconds_worked += $diff;
                        $hours_worked = round($diff / 3600, 2);
                    }
                }
            }

            $daily_logs[$date_str] = [
                'duty_type'    => $duty['duty_type'],
                'first_punch'  => $first_punch,
                'last_punch'   => $last_punch,
                'entry_status' => $entry_status,
                'exit_status'  => $exit_status,
                'hours_worked' => $hours_worked
            ];
        }

        $total_hrs  = floor($total_seconds_worked / 3600);
        $total_mins = floor(($total_seconds_worked % 3600) / 60);

        $data['staff']                  = $staff;
        $data['daily_logs']             = $daily_logs;
        $data['total_worked_formatted'] = "{$total_hrs}h {$total_mins}m";
        $data['from_date']              = $from_date;
        $data['to_date']                = $to_date;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/hr/staff_attandance_page', $data);
        $this->load->view('layout/footer');
    }
}