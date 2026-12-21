<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet" />
    <style>
        .submitted-data-box {
            background: #f8f9fa;
            border: 2px solid #28a745;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .submitted-data-box h4 {
            color: #28a745;
            margin-top: 0;
        }
        .summary-stats {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin: 10px 0;
        }
        .summary-stats .stat-item {
            background: #f8f9fa;
            padding: 8px 15px;
            border-radius: 4px;
            border-left: 3px solid #007bff;
        }
        .summary-stats .stat-item .stat-number {
            font-weight: bold;
            font-size: 18px;
            color: #007bff;
        }
        .stat-item.success { border-left-color: #28a745; }
        .stat-item.info { border-left-color: #17a2b8; }
        .table-scroll {
            max-height: 500px;
            overflow-y: auto;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #007bff;
            color: white;
            border: none;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: white;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: #ffcccc;
        }
        .select2-container .select2-selection--multiple {
            min-height: 38px;
        }
        .off-day-field {
            display: none;
        }
        .off-day-field.show {
            display: block;
        }
        .action-buttons .btn {
            margin: 0 2px;
        }
        .nav-tabs-custom .nav-tabs li a {
            cursor: pointer;
        }
        .quick-actions {
            margin-bottom: 20px;
        }
        .quick-actions .btn {
            margin-right: 5px;
        }
        .alert-success {
            animation: slideDown 0.2s ease;
        }
        @keyframes slideDown {
            0% { opacity: 0; transform: translateY(-20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .spinner-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.3);
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
        }
        .spinner-overlay.show {
            display: flex;
        }
        .spinner-box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            text-align: center;
        }
        .spinner-box .fa-spinner {
            font-size: 40px;
            color: #007bff;
        }
        .spinner-box p {
            margin-top: 15px;
            color: #333;
            font-weight: 500;
        }
        .view-all-link {
            margin-top: 15px;
        }
    </style>
</head>
<body>
<style>
    /* Styling for hidden/visible dynamic fields */
    .off-day-field {
        display: none;
    }
    .off-day-field.show {
        display: block;
    }
    /* Simple Loading Overlay */
    #spinnerOverlay {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(255, 255, 255, 0.7);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
    }
    #spinnerOverlay.show {
        display: flex;
    }
</style>

<!-- Spinner Overlay -->
<div id="spinnerOverlay">
    <div class="text-center">
        <i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i>
        <span class="sr-only">Loading...</span>
        <h4 class="text-muted">Processing, please wait...</h4>
    </div>
</div>

<div class="content-wrapper">
   
    <section class="content">

        <?php if ($this->session->flashdata('msg')): ?>
            <?php echo $this->session->flashdata('msg'); ?>
        <?php endif; ?>

        <!-- Quick Action Buttons -->
        <div class="quick-actions margin-bottom">
            <a href="<?php echo base_url('admin/newhrcontroller/view_duties'); ?>" class="btn btn-info btn-flat">
                <i class="fa fa-list-alt"></i> View Roster
            </a>
            <a href="<?php echo base_url('admin/newhrcontroller/view_activities'); ?>" class="btn btn-warning btn-flat">
                <i class="fa fa-history"></i> View Activity Logs
            </a>
        </div>

        <!-- Submitted Data Display -->
        <?php if (!empty($submitted_data) && isset($submitted_data['records']) && count($submitted_data['records']) > 0): ?>
        <div class="submitted-data-box margin-bottom">
            <div class="row">
                <div class="col-md-12">
                    <h4><i class="fa fa-check-circle text-success"></i> Successfully Submitted Data</h4>
                    <div class="summary-stats">
                        <div class="stat-item success">
                            <span class="stat-number"><?php echo $submitted_data['total']; ?></span> Records Added
                        </div>
                        <div class="stat-item info">
                            <span class="stat-number"><?php echo date('d M Y', strtotime(explode(' to ', $submitted_data['date_range'])[0])); ?></span> to 
                            <span class="stat-number"><?php echo date('d M Y', strtotime(explode(' to ', $submitted_data['date_range'])[1])); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="table-responsive table-scroll">
                        <table class="table table-striped table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Staff Name</th>
                                    <th>Date</th>
                                    <?php if ($submitted_data['type'] == 'regular'): ?>
                                        <th>Entry Time</th>
                                        <th>Exit Time</th>
                                    <?php else: ?>
                                        <th>Reg Entry</th>
                                        <th>Reg Exit</th>
                                        <th>Shift Entry</th>
                                        <th>Shift Exit</th>
                                    <?php endif; ?>
                                    <th>Off Day</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach ($submitted_data['records'] as $record): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo html_escape($record['staff_name']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($record['date'])); ?></td>
                                    <?php if ($submitted_data['type'] == 'regular'): ?>
                                        <td><?php echo $record['entry_time']; ?></td>
                                        <td><?php echo $record['exit_time']; ?></td>
                                    <?php else: ?>
                                        <td><?php echo $record['entry_time']; ?></td>
                                        <td><?php echo $record['exit_time']; ?></td>
                                        <td><?php echo $record['shift_entry_time']; ?></td>
                                        <td><?php echo $record['shift_exit_time']; ?></td>
                                    <?php endif; ?>
                                    <td><?php echo $record['off_day']; ?></td>
                                    <td>
                                        <?php if ($record['status'] == 'off_day'): ?>
                                            <span class="label label-warning">Off Day</span>
                                        <?php else: ?>
                                            <span class="label label-success">On Duty</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row">
            <!-- Left Column: Assignment Forms -->
            <div class="col-md-6">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs pull-right">
                        <li><a href="#tab_adjustments" data-toggle="tab"><i class="fa fa-sliders"></i> Merit/Demerit</a></li>
                        <li><a href="#tab_shift" data-toggle="tab"><i class="fa fa-clock-o"></i> Shift Duty</a></li>
                        <li class="active"><a href="#tab_regular" data-toggle="tab"><i class="fa fa-calendar-check-o"></i> Regular Duty</a></li>
                        <li class="pull-left header"><i class="fa fa-plus-circle"></i> Assign Duty</li>
                    </ul>
                    <div class="tab-content">
                        
                        <!-- Regular Duty Form -->
                        <div class="tab-pane active" id="tab_regular">
                            <form method="post" action="<?php echo base_url('admin/newhrcontroller/save_regular_duty'); ?>" id="regularDutyForm" onsubmit="showSpinner()">
                                <div class="form-group">
                                    <label>Select Staff Members <span class="text-danger">*</span></label>
                                    <select name="staff_ids[]" class="form-control staff-search-ajax-multiple" multiple="multiple" style="width: 100%;" required>
                                    </select>
                                    <small class="text-muted">Type to search and select multiple staff members</small>
                                </div>

                                <div class="form-group">
                                    <label>Date Range <span class="text-danger">*</span></label>
                                    <input type="text" name="date_range" class="form-control date-range-picker" placeholder="Select date range" required>
                                </div>

                                <div class="form-group">
                                    <label>Duty Status <span class="text-danger">*</span></label>
                                    <select name="duty_status" class="form-control" id="regular_duty_status" onchange="toggleRegularOffDay()">
                                        <option value="on_duty">On Duty</option>
                                        <option value="off_day">Off Day</option>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Entry Time</label>
                                        <input type="text" name="entry_time" class="form-control time-picker" placeholder="Select entry time">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Exit Time</label>
                                        <input type="text" name="exit_time" class="form-control time-picker" placeholder="Select exit time">
                                    </div>
                                </div>

                                <div class="form-group off-day-field" id="regular_off_day_field">
                                    <label>Off Day Date</label>
                                    <input type="date" name="off_day_date" class="form-control">
                                    <small class="text-muted">Select the date for off day (default is the duty date)</small>
                                </div>

                                <button type="submit" class="btn btn-primary btn-flat btn-block"><i class="fa fa-save"></i> Save Regular Duties</button>
                            </form>
                        </div>

                        <!-- Shift Duty Form -->
                        <div class="tab-pane" id="tab_shift">
                            <form method="post" action="<?php echo base_url('admin/newhrcontroller/save_shift_duty'); ?>" id="shiftDutyForm" onsubmit="showSpinner()">
                                <div class="form-group">
                                    <label>Select Staff Members <span class="text-danger">*</span></label>
                                    <select name="staff_ids[]" class="form-control staff-search-ajax-multiple" multiple="multiple" style="width: 100%;" required>
                                    </select>
                                    <small class="text-muted">Type to search and select multiple staff members</small>
                                </div>

                                <div class="form-group">
                                    <label>Date Range <span class="text-danger">*</span></label>
                                    <input type="text" name="date_range" class="form-control date-range-picker" placeholder="Select date range" required>
                                </div>

                                <div class="form-group">
                                    <label>Duty Status <span class="text-danger">*</span></label>
                                    <select name="duty_status" class="form-control" id="shift_duty_status" onchange="toggleShiftOffDay()">
                                        <option value="on_duty">On Duty</option>
                                        <option value="off_day">Off Day</option>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Reg. Entry Time</label>
                                        <input type="text" name="entry_time" class="form-control time-picker" placeholder="Select entry time">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Reg. Exit Time</label>
                                        <input type="text" name="exit_time" class="form-control time-picker" placeholder="Select exit time">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Shift Entry Time</label>
                                        <input type="text" name="shift_entry_time" class="form-control time-picker" placeholder="Select shift entry time">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Shift Exit Time</label>
                                        <input type="text" name="shift_exit_time" class="form-control time-picker" placeholder="Select shift exit time">
                                    </div>
                                </div>

                                <div class="form-group off-day-field" id="shift_off_day_field">
                                    <label>Off Day Date</label>
                                    <input type="date" name="off_day_date" class="form-control">
                                    <small class="text-muted">Select the date for off day (default is the duty date)</small>
                                </div>

                                <button type="submit" class="btn btn-info btn-flat btn-block"><i class="fa fa-save"></i> Save Shift Duties</button>
                            </form>
                        </div>

                        <!-- Adjustments Form - Only Merit/Demerit -->
                        <div class="tab-pane" id="tab_adjustments">
                            <form method="post" action="<?php echo base_url('admin/newhrcontroller/save_adjustment'); ?>" enctype="multipart/form-data" onsubmit="showSpinner()">
                                <div class="form-group">
                                    <label>Select Staff <span class="text-danger">*</span></label>
                                    <select name="staff_id" class="form-control staff-search-ajax-single" style="width: 100%;" required>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Action Category <span class="text-danger">*</span></label>
                                    <select name="type" id="adjustment_type" class="form-control" required>
                                        <option value="">-- Choose Category --</option>
                                        <option value="performance">Performance Point (Merit / Demerit)</option>
                                    </select>
                                </div>

                                <div id="dynamic_adjustment_fields"></div>

                                <button type="submit" class="btn btn-success btn-flat btn-block" style="margin-top:10px;"><i class="fa fa-check"></i> Submit Record</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Right Column: Quick Stats -->
            <div class="col-md-6">
                <div class="box box-solid">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-bar-chart"></i> Quick Stats</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-4 col-sm-6">
                                <div class="small-box bg-green">
                                    <div class="inner">
                                        <h3><?php echo isset($regular_total) ? number_format($regular_total) : 0; ?></h3>
                                        <p>Regular Duties</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fa fa-calendar-check-o"></i>
                                    </div>
                                    <a href="<?php echo base_url('admin/newhrcontroller/view_regular_duties'); ?>" class="small-box-footer">
                                        View All <i class="fa fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="small-box bg-blue">
                                    <div class="inner">
                                        <h3><?php echo isset($shift_total) ? number_format($shift_total) : 0; ?></h3>
                                        <p>Shift Duties</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fa fa-clock-o"></i>
                                    </div>
                                    <a href="<?php echo base_url('admin/newhrcontroller/view_shift_duties'); ?>" class="small-box-footer">
                                        View All <i class="fa fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="small-box bg-yellow">
                                    <div class="inner">
                                        <h3><?php echo isset($log_count) ? number_format($log_count) : 0; ?></h3>
                                        <p>Activity Logs</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fa fa-history"></i>
                                    </div>
                                    <a href="<?php echo base_url('admin/newhrcontroller/view_activities'); ?>" class="small-box-footer">
                                        View All <i class="fa fa-arrow-circle-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <h5><i class="fa fa-info-circle"></i> Recent Activities</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr class="bg-gray-light">
                                                <th>#</th>
                                                <th>Action</th>
                                                <th>Timestamp</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($recent_activities)): ?>
                                                <?php foreach (array_slice($recent_activities, 0, 5) as $idx => $act): ?>
                                                    <tr>
                                                        <td><?php echo $idx + 1; ?></td>
                                                        <td><?php echo html_escape($act['action']); ?></td>
                                                        <td><small class="text-muted"><i class="fa fa-clock-o"></i> <?php echo date('d M, Y h:i A', strtotime($act['created_at'])); ?></small></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                <?php if (count($recent_activities) > 5): ?>
                                                    <tr>
                                                        <td colspan="3" class="text-center">
                                                            <a href="<?php echo base_url('admin/newhrcontroller/view_activities'); ?>" class="btn btn-xs btn-warning">
                                                                <i class="fa fa-history"></i> View All Activities
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <tr><td colspan="3" class="text-center text-muted">No recent activity logs recorded.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>

<script type="text/javascript">
$(document).ready(function() {
    // STAFF SEARCH - MULTIPLE (For forms)
    $('.staff-search-ajax-multiple').select2({
        placeholder: "-- Search and Select Staff --",
        allowClear: true,
        width: '100%',
        closeOnSelect: false,
        ajax: {
            url: '<?php echo base_url("admin/newhrcontroller/ajax_search_staff"); ?>',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return { q: params.term || '' };
            },
            processResults: function(data) {
                return { results: data.results || [] };
            },
            cache: true
        },
        minimumInputLength: 0,
        templateResult: formatStaffResult,
        templateSelection: formatStaffSelection
    });

    loadInitialStaffMultiple();

    // STAFF SEARCH - SINGLE (For adjustments)
    $('.staff-search-ajax-single').select2({
        placeholder: "-- Search and Select Staff --",
        allowClear: true,
        width: '100%',
        ajax: {
            url: '<?php echo base_url("admin/newhrcontroller/ajax_search_staff"); ?>',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return { q: params.term || '' };
            },
            processResults: function(data) {
                return { results: data.results || [] };
            },
            cache: true
        },
        minimumInputLength: 0,
        templateResult: formatStaffResult,
        templateSelection: formatStaffSelection
    });

    loadInitialStaffSingle();

    function formatStaffResult(staff) {
        if (staff.loading) return staff.text;
        return $('<span>' + staff.text + '</span>');
    }

    function formatStaffSelection(staff) {
        return staff.text || staff.id;
    }

    function loadInitialStaffMultiple() {
        $.ajax({
            url: '<?php echo base_url("admin/newhrcontroller/get_all_staff"); ?>',
            dataType: 'json',
            success: function(data) {
                if (data.results) {
                    $.each(data.results, function(index, item) {
                        var option = new Option(item.text, item.id, false, false);
                        $('.staff-search-ajax-multiple').append(option);
                    });
                    $('.staff-search-ajax-multiple').trigger('change');
                }
            }
        });
    }

    function loadInitialStaffSingle() {
        $.ajax({
            url: '<?php echo base_url("admin/newhrcontroller/get_all_staff"); ?>',
            dataType: 'json',
            success: function(data) {
                if (data.results) {
                    $.each(data.results, function(index, item) {
                        var option = new Option(item.text, item.id, false, false);
                        $('.staff-search-ajax-single').append(option);
                    });
                    $('.staff-search-ajax-single').trigger('change');
                }
            }
        });
    }

    // DATE RANGE PICKER
    $('.date-range-picker').daterangepicker({
        autoUpdateInput: false,
        locale: { format: 'YYYY-MM-DD', cancelLabel: 'Clear' },
        opens: 'left',
        ranges: {
            'Today': [moment(), moment()],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
    });

    $('.date-range-picker').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(picker.startDate.format('YYYY-MM-DD') + ' to ' + picker.endDate.format('YYYY-MM-DD'));
    });

    $('.date-range-picker').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
    });

    // TIME PICKER - Fixed Moment JS format tokens
    $('.time-picker, .time-picker-edit').datetimepicker({
        format: 'hh:mm A',
        stepping: 15,
        useCurrent: false,
        icons: {
            up: 'fa fa-chevron-up',
            down: 'fa fa-chevron-down'
        }
    });

    // TOGGLE OFF DAY FIELDS
    window.toggleRegularOffDay = function() {
        var status = $('#regular_duty_status').val();
        if (status === 'off_day') {
            $('#regular_off_day_field').addClass('show');
        } else {
            $('#regular_off_day_field').removeClass('show');
        }
    };

    window.toggleShiftOffDay = function() {
        var status = $('#shift_duty_status').val();
        if (status === 'off_day') {
            $('#shift_off_day_field').addClass('show');
        } else {
            $('#shift_off_day_field').removeClass('show');
        }
    };

    // DYNAMIC ADJUSTMENT FIELDS - Only Performance
    $('#adjustment_type').on('change', function() {
        var type = $(this).val();
        var html = '';
        if (type === 'performance') {
            html = '<div class="form-group"><label>Action Date <span class="text-danger">*</span></label><input type="date" name="action_date" class="form-control" required></div>' +
                   '<div class="form-group"><label>Action Type <span class="text-danger">*</span></label><select name="action_type" class="form-control" required><option value="merit">Merit</option><option value="demerit">Demerit</option></select></div>' +
                   '<div class="form-group"><label>Points <span class="text-danger">*</span></label><input type="number" step="0.01" name="earned_point" class="form-control" required></div>' +
                   '<div class="form-group"><label>Attachment Document</label><input type="file" name="documents" class="form-control"></div>' +
                   '<div class="form-group"><label>Note / Remarks</label><textarea name="note" class="form-control" rows="2"></textarea></div>';
        }
        $('#dynamic_adjustment_fields').html(html);
    });

    // SPINNER / LOADING OVERLAY
    window.showSpinner = function() {
        $('#spinnerOverlay').addClass('show');
        return true;
    };

    window.hideSpinner = function() {
        $('#spinnerOverlay').removeClass('show');
    };

    // Initial toggles
    toggleRegularOffDay();
    toggleShiftOffDay();

    // Set default date for off day fields
    $('#regular_off_day_field input[type="date"], #shift_off_day_field input[type="date"]').val('<?php echo date("Y-m-d"); ?>');
});
</script>

</body>
</html>