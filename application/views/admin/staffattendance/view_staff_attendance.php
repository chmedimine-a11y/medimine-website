<?php 
$status_filter = $_POST['status_filter'] ?? $status_filter ?? 'all'; 
$filter_type   = $_POST['filter_type'] ?? $filter_type ?? 'month_year';
$from_date     = $from_date ?? date('Y-m-26', strtotime('-1 month'));
$to_date       = $to_date ?? date('Y-m-25');

// Dynamic Counter for Summary & Table
$summary = [
    'present'        => 0,
    'absent'         => 0,
    'late'           => 0,
    'early_exit'     => 0,
    'missed_punch'   => 0,
    'off_day'        => 0,
    'on_leave'       => 0,
    'work_from_home' => 0
];

$processed_records = [];

if (!empty($attendance_data)) {
    foreach ($attendance_data as $date => $data) {
        $duty_status = $data['duty_status'] ?? '';
        $entry_time  = $data['entry_time'] ?? '';
        $exit_time   = $data['exit_time'] ?? '';
        $shift_exit  = $data['shift_exit_time'] ?? '';

        $duty_status_clean = strtolower(trim($duty_status));

        // Priority 1: Check Duty Status Overrides
        if ($duty_status_clean === 'off_day') {
            $row_class    = 'info';
            $status_text  = 'Off Day';
            $status_label = 'label label-info';
            $data_status  = 'off_day';
            $summary['off_day']++;
        } elseif ($duty_status_clean === 'on_leave') {
            $row_class    = 'default';
            $status_text  = 'On Leave';
            $status_label = 'label label-default';
            $data_status  = 'on_leave';
            $summary['on_leave']++;
        } elseif (in_array($duty_status_clean, ['work from home', 'work_from_home', 'wfh'])) {
            // Priority given to Work From Home regardless of entry/exit timing
            $row_class    = 'info';
            $status_text  = 'Work From Home';
            $status_label = 'label label-primary';
            $data_status  = 'wfh';
            $summary['work_from_home']++;
        } 
        // Priority 2: Check Entry & Exit Timing Data
        elseif ((!empty($entry_time) && empty($exit_time)) || (empty($entry_time) && !empty($exit_time))) {
            $row_class    = 'missed-punch-row';
            $status_text  = 'Missed Punch';
            $status_label = 'label label-orange';
            $data_status  = 'missed_punch';
            $summary['missed_punch']++;
        } elseif (!empty($entry_time) && !empty($exit_time)) {
            $is_late = !empty($data['is_late']);

            $early_exit = false;
            if (!empty($shift_exit)) {
                if (strtotime($exit_time) < strtotime($shift_exit)) {
                    $early_exit = true;
                }
            } else {
                $early_exit = !empty($data['early_exit']); 
            }

            if ($is_late) {
                $row_class    = 'warning';
                $status_text  = $early_exit ? 'Late Entry (Early Exit)' : 'Late Entry';
                $status_label = 'label label-warning';
                $data_status  = 'late_entry';
                $summary['late']++;
            } elseif ($early_exit) {
                $row_class    = 'early-exit-row';
                $status_text  = 'Early Exit';
                $status_label = 'label label-bright-red';
                $data_status  = 'early_exit';
                $summary['early_exit']++;
            } else {
                $row_class    = 'success';
                $status_text  = 'Present';
                $status_label = 'label label-success';
                $data_status  = 'present';
                $summary['present']++;
            }
        } else {
            $row_class    = 'danger';
            $status_text  = 'Absent';
            $status_label = 'label label-danger';
            $data_status  = 'absent';
            $summary['absent']++;
        }

        $processed_records[$date] = array_merge($data, [
            'row_class'    => $row_class,
            'status_text'  => $status_text,
            'status_label' => $status_label,
            'data_status'  => $data_status
        ]);
    }
}
?>

<style>
    .label-bright-red { background-color: #ff0033 !important; color: #fff !important; }
    .label-orange { background-color: #ff851b !important; color: #fff !important; }
    .early-exit-row { background-color: #fff0f0 !important; }
    .missed-punch-row { background-color: #fff8e7 !important; }
</style>

<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <!-- Staff Info Card -->
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-user"></i> Staff Information</h3>
                    </div>
                    <div class="box-body">
                        <table class="table table-striped">
                            <tr>
                                <th style="width: 40%;">Employee ID</th>
                                <td><?php echo html_escape($staff['employee_id'] ?? 'N/A'); ?></td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td><?php echo html_escape(trim(($staff['name'] ?? '') . ' ' . ($staff['surname'] ?? ''))); ?></td>
                            </tr>
                            <tr>
                                <th>Department</th>
                                <td><?php echo html_escape($staff['department_name'] ?? 'N/A'); ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?php echo html_escape($staff['email'] ?? 'N/A'); ?></td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td><?php echo html_escape($staff['contact_no'] ?? 'N/A'); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Dynamic Summary Cards -->
            <div class="col-md-8">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">
                            <i class="fa fa-bar-chart"></i> Attendance Summary 
                            <small class="text-muted">(<?php echo date('d M Y', strtotime($from_date)) . ' to ' . date('d M Y', strtotime($to_date)); ?>)</small>
                        </h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-3 col-sm-6">
                                <div class="small-box bg-green">
                                    <div class="inner">
                                        <h3><?php echo $summary['present']; ?></h3>
                                        <p>Present</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="small-box bg-red">
                                    <div class="inner">
                                        <h3><?php echo $summary['absent']; ?></h3>
                                        <p>Absent</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="small-box bg-yellow">
                                    <div class="inner">
                                        <h3><?php echo $summary['late']; ?></h3>
                                        <p>Late Entry</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="small-box bg-bright-red" style="background-color: #ff0033 !important; color:#fff;">
                                    <div class="inner">
                                        <h3><?php echo $summary['early_exit']; ?></h3>
                                        <p>Early Exit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 col-sm-6">
                                <div class="small-box bg-orange" style="background-color: #ff851b !important; color:#fff;">
                                    <div class="inner">
                                        <h3><?php echo $summary['missed_punch']; ?></h3>
                                        <p>Missed Punch</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="small-box bg-aqua">
                                    <div class="inner">
                                        <h3><?php echo $summary['off_day']; ?></h3>
                                        <p>Off Day</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="small-box bg-purple">
                                    <div class="inner">
                                        <h3><?php echo $summary['on_leave']; ?></h3>
                                        <p>On Leave</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="small-box bg-info" style="background-color: #17a2b8 !important; color: #fff !important;">
                                    <div class="inner">
                                        <h3><?php echo $summary['work_from_home']; ?></h3>
                                        <p>Work From Home</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Controls -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-filter"></i> Filter Attendance</h3>
                    </div>
                    <div class="box-body">
                        <form method="post" action="<?php echo site_url('admin/attandance_list/view_staff_attendance/' . (int)($staff['id'] ?? 0)); ?>" id="attendanceFilterForm">
                            
                            <div class="row" style="margin-bottom: 15px;">
                                <div class="col-md-12">
                                    <label class="radio-inline">
                                        <input type="radio" name="filter_type" value="month_year" <?php echo ($filter_type == 'month_year') ? 'checked' : ''; ?>> <strong>Cycle Monthly (26th - 25th)</strong>
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="filter_type" value="date_range" <?php echo ($filter_type == 'date_range') ? 'checked' : ''; ?>> <strong>Custom Date Range</strong>
                                    </label>
                                </div>
                            </div>

                            <!-- Month and Year Selection -->
                            <div class="row" id="month_year_block" style="<?php echo ($filter_type == 'date_range') ? 'display:none;' : ''; ?>">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Month</label>
                                        <select name="month" class="form-control auto-filter">
                                            <?php if (!empty($monthlist)) { 
                                                foreach ($monthlist as $key => $value) { ?>
                                                    <option value="<?php echo html_escape($key); ?>" <?php echo (isset($month) && $key == $month) ? 'selected' : ''; ?>>
                                                        <?php echo html_escape($value); ?>
                                                    </option>
                                            <?php } } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Year</label>
                                        <select name="year" class="form-control auto-filter">
                                            <?php if (!empty($yearlist)) { 
                                                foreach ($yearlist as $year_value) { ?>
                                                    <option value="<?php echo html_escape($year_value); ?>" <?php echo (isset($year) && $year_value == $year) ? 'selected' : ''; ?>>
                                                        <?php echo html_escape($year_value); ?>
                                                    </option>
                                            <?php } } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Attendance Status Filter</label>
                                        <select name="status_filter" id="status_filter" class="form-control auto-filter">
                                            <option value="all" <?php echo ($status_filter == 'all') ? 'selected' : ''; ?>>-- All Statuses --</option>
                                            <option value="early_exit" <?php echo ($status_filter == 'early_exit') ? 'selected' : ''; ?>>Early Exit</option>
                                            <option value="late_entry" <?php echo ($status_filter == 'late_entry') ? 'selected' : ''; ?>>Late Entry</option>
                                            <option value="off_day" <?php echo ($status_filter == 'off_day') ? 'selected' : ''; ?>>Off Day</option>
                                            <option value="missed_punch" <?php echo ($status_filter == 'missed_punch') ? 'selected' : ''; ?>>Missed Punch</option>
                                            <option value="present" <?php echo ($status_filter == 'present') ? 'selected' : ''; ?>>Present</option>
                                            <option value="absent" <?php echo ($status_filter == 'absent') ? 'selected' : ''; ?>>Absent</option>
                                            <option value="on_leave" <?php echo ($status_filter == 'on_leave') ? 'selected' : ''; ?>>On Leave</option>
                                            <option value="wfh" <?php echo ($status_filter == 'wfh') ? 'selected' : ''; ?>>Work From Home</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Custom Date Range Inputs -->
                            <div class="row" id="date_range_block" style="<?php echo ($filter_type == 'month_year') ? 'display:none;' : ''; ?>">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>From Date</label>
                                        <input type="date" name="from_date" class="form-control auto-filter" value="<?php echo html_escape($from_date); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>To Date</label>
                                        <input type="date" name="to_date" class="form-control auto-filter" value="<?php echo html_escape($to_date); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Attendance Status Filter</label>
                                        <select id="status_filter_range" class="form-control auto-filter">
                                            <option value="all" <?php echo ($status_filter == 'all') ? 'selected' : ''; ?>>-- All Statuses --</option>
                                            <option value="early_exit" <?php echo ($status_filter == 'early_exit') ? 'selected' : ''; ?>>Early Exit</option>
                                            <option value="late_entry" <?php echo ($status_filter == 'late_entry') ? 'selected' : ''; ?>>Late Entry</option>
                                            <option value="off_day" <?php echo ($status_filter == 'off_day') ? 'selected' : ''; ?>>Off Day</option>
                                            <option value="missed_punch" <?php echo ($status_filter == 'missed_punch') ? 'selected' : ''; ?>>Missed Punch</option>
                                            <option value="present" <?php echo ($status_filter == 'present') ? 'selected' : ''; ?>>Present</option>
                                            <option value="absent" <?php echo ($status_filter == 'absent') ? 'selected' : ''; ?>>Absent</option>
                                            <option value="on_leave" <?php echo ($status_filter == 'on_leave') ? 'selected' : ''; ?>>On Leave</option>
                                            <option value="wfh" <?php echo ($status_filter == 'wfh') ? 'selected' : ''; ?>>Work From Home</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <a href="<?php echo site_url('admin/attandance_list'); ?>" class="btn btn-default">
                                        <i class="fa fa-arrow-left"></i> Back
                                    </a>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Logs Table -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-table"></i> Attendance Log</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="attendanceTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Day</th>
                                    <th>Status</th>
                                    <th>Scheduled In</th>
                                    <th>Actual In</th>
                                    <th>Scheduled Out</th>
                                    <th>Actual Out</th>
                                    <th>Source</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $days = array('Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat');
                                $counter = 1;
                                
                                if (!empty($processed_records)) {
                                    foreach ($processed_records as $date => $data) {
                                        $day_idx  = date('w', strtotime($date));
                                        $day_name = $days[$day_idx];
                                        
                                        $data_status = $data['data_status'];

                                        if ($status_filter !== 'all') {
                                            if ($status_filter !== $data_status) {
                                                continue; 
                                            }
                                        }

                                        $scheduled_in  = !empty($data['shift_entry_time']) ? html_escape($data['shift_entry_time']) : 'N/A';
                                        $scheduled_out = !empty($data['shift_exit_time']) ? html_escape($data['shift_exit_time']) : 'N/A';
                                        ?>
                                        <tr class="<?php echo $data['row_class']; ?>" data-status="<?php echo $data_status; ?>">
                                            <td><?php echo $counter++; ?></td>
                                            <td><?php echo date('d-m-Y', strtotime($date)); ?></td>
                                            <td><strong><?php echo $day_name; ?></strong></td>
                                            <td><span class="<?php echo $data['status_label']; ?>"><?php echo $data['status_text']; ?></span></td>
                                            <td><?php echo $scheduled_in; ?></td>
                                            <td><?php echo !empty($data['entry_time']) ? date('h:i A', strtotime($data['entry_time'])) : '-'; ?></td>
                                            <td><?php echo $scheduled_out; ?></td>
                                            <td><?php echo !empty($data['exit_time']) ? date('h:i A', strtotime($data['exit_time'])) : '-'; ?></td>
                                            <td>
                                                <?php 
                                                $source = $data['source'] ?? '';
                                                if ($source === 'regular') {
                                                    echo '<span class="label label-info">Regular</span>';
                                                } elseif ($source === 'shift') {
                                                    echo '<span class="label label-primary">Shift</span>';
                                                } else {
                                                    echo '<span class="label label-default">N/A</span>';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No attendance records found for this period.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    // Switch filter blocks and submit
    $('input[name="filter_type"]').on('change', function() {
        var type = $(this).val();
        if (type === 'month_year') {
            $('#month_year_block').show();
            $('#date_range_block').hide();
        } else {
            $('#month_year_block').hide();
            $('#date_range_block').show();
        }
        $('#attendanceFilterForm').submit();
    });

    // Auto submit form on field change
    $('.auto-filter').on('change', function() {
        if ($(this).attr('id') === 'status_filter_range') {
            $('#status_filter').val($(this).val());
        }
        $('#attendanceFilterForm').submit();
    });
});
</script>