<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet" />
    <style>
        .filter-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .action-buttons .btn {
            margin: 0 2px;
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
        .select2-container--default .select2-selection--single {
            height: 38px;
            border-radius: 4px;
            border: 1px solid #d2d6de;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px;
            padding-left: 12px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }
        .filter-staff + .select2-container {
            width: 100% !important;
        }
        .bg-gray-light {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>

<div class="content-wrapper">
   
    <section class="content">
        <?php if ($this->session->flashdata('msg')): ?>
            <?php echo $this->session->flashdata('msg'); ?>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <div class="row">
                            <div class="col-md-6">
                                <h3 class="box-title"><i class="fa fa-clock-o"></i> Duty Records</h3>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="<?php echo base_url('admin/newhrcontroller/duty_roster'); ?>" class="btn btn-success btn-flat">
                                    <i class="fa fa-plus"></i> Add New Duty
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="box-body">
                        <!-- Filter Section -->
                        <div class="filter-section">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Staff Member</label>
                                        <select name="filter_staff" class="form-control filter-staff" style="width: 100%;">
                                            <option value="">-- All Staff --</option>
                                            <?php if (!empty($staff_list)): ?>
                                                <?php foreach ($staff_list as $staff): ?>
                                                    <option value="<?php echo $staff['id']; ?>" <?php echo ($this->input->get('staff_id') == $staff['id']) ? 'selected' : ''; ?>>
                                                        <?php echo html_escape($staff['name'] . ' ' . $staff['surname'] . ' (' . $staff['employee_id'] . ') - ' . $staff['role']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Duty Type</label>
                                        <select id="filter_duty_type" class="form-control">
                                            <option value="">-- All Types --</option>
                                            <option value="regular" <?php echo ($this->input->get('duty_type') == 'regular') ? 'selected' : ''; ?>>Regular Duty</option>
                                            <option value="shift" <?php echo ($this->input->get('duty_type') == 'shift') ? 'selected' : ''; ?>>Shift Duty</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>From Date</label>
                                        <input type="date" class="form-control" id="filter_from_date" value="<?php echo $this->input->get('duty_date_from'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>To Date</label>
                                        <input type="date" class="form-control" id="filter_to_date" value="<?php echo $this->input->get('duty_date_to'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div>
                                            <button class="btn btn-primary btn-flat" onclick="applyFilters()"><i class="fa fa-search"></i> Search</button>
                                            <button class="btn btn-default btn-flat" onclick="resetFilters()"><i class="fa fa-refresh"></i> Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr class="bg-gray-light">
                                        <th>#</th>
                                        <th>Staff Member</th>
                                        <th>Duty Type</th>
                                        <th>Duty Date</th>
                                        <th>Reg. Schedule / Timing</th>
                                        <th>Shift Schedule</th>
                                        <th>Off Day</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($duties)): ?>
                                        <?php $i = (isset($page) && isset($per_page)) ? (($page - 1) * $per_page) + 1 : 1; ?>
                                        <?php foreach ($duties as $row): ?>
                                            <?php $record_type = isset($row['duty_type']) ? $row['duty_type'] : (isset($row['shift_duty_date']) ? 'shift' : 'regular'); ?>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td>
                                                    <strong><?php echo html_escape(!empty(trim($row['staff_name'])) ? $row['staff_name'] : 'Staff ID: ' . $row['staff_id']); ?></strong>
                                                    <?php if (!empty($row['employee_id'])): ?>
                                                        <br><small class="text-muted">(<?php echo html_escape($row['employee_id']); ?>)</small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($record_type == 'shift'): ?>
                                                        <span class="label label-primary"><i class="fa fa-exchange"></i> Shift</span>
                                                    <?php else: ?>
                                                        <span class="label label-info"><i class="fa fa-calendar-check-o"></i> Regular</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                        $duty_date = ($record_type == 'shift') ? $row['shift_duty_date'] : $row['regular_duty_date'];
                                                        echo date('d M, Y', strtotime($duty_date)); 
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($row['entry_time']) && !empty($row['exit_time'])): ?>
                                                        <?php echo html_escape($row['entry_time']); ?> - <?php echo html_escape($row['exit_time']); ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($record_type == 'shift' && !empty($row['shift_entry_time']) && !empty($row['shift_exit_time'])): ?>
                                                        <?php echo html_escape($row['shift_entry_time']); ?> - <?php echo html_escape($row['shift_exit_time']); ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo !empty($row['off_day']) ? date('d M, Y', strtotime($row['off_day'])) : '<span class="text-muted">-</span>'; ?></td>
                                                <td>
                                                    <?php if (isset($row['duty_status']) && $row['duty_status'] == 'off_day'): ?>
                                                        <span class="label label-warning">Off Day</span>
                                                    <?php else: ?>
                                                        <span class="label label-success">On Duty</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="action-buttons">
                                                    <button class="btn btn-sm btn-info" onclick="editDuty('<?php echo $record_type; ?>', <?php echo $row['id']; ?>)">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-danger" onclick="deleteDuty('<?php echo $record_type; ?>', <?php echo $row['id']; ?>)">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="9" class="text-center text-muted">No duty records found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <?php if (isset($total_pages) && $total_pages > 1): ?>
                        <div class="text-center">
                            <ul class="pagination pagination-sm">
                                <li <?php echo ($page <= 1) ? 'class="disabled"' : ''; ?>>
                                    <a href="#" onclick="changePage(<?php echo $page - 1; ?>)">&laquo;</a>
                                </li>
                                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                                    <li <?php echo ($i == $page) ? 'class="active"' : ''; ?>>
                                        <a href="#" onclick="changePage(<?php echo $i; ?>)"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li <?php echo ($page >= $total_pages) ? 'class="disabled"' : ''; ?>>
                                    <a href="#" onclick="changePage(<?php echo $page + 1; ?>)">&raquo;</a>
                                </li>
                            </ul>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- Edit Modal -->
<div class="modal fade edit-modal" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalTitle">Edit Duty</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="hidden" name="type" id="edit_type">
                    
                    <div class="form-group">
                        <label>Staff Member <span class="text-danger">*</span></label>
                        <select name="staff_id" id="edit_staff_id" class="form-control staff-search-edit" style="width:100%;" required>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Duty Date <span class="text-danger">*</span></label>
                        <input type="date" name="duty_date" id="edit_duty_date" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Duty Status <span class="text-danger">*</span></label>
                        <select name="duty_status" id="edit_duty_status" class="form-control" onchange="toggleEditOffDay()">
                            <option value="on_duty">On Duty</option>
                            <option value="off_day">Off Day</option>
                        </select>
                    </div>

                    <div id="edit_regular_fields">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Entry Time</label>
                                <div class="input-group time-picker-container">
                                    <input type="text" name="entry_time" id="edit_entry_time" class="form-control time-picker-edit" placeholder="Select entry time">
                                    <span class="input-group-addon"><i class="fa fa-clock-o"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Exit Time</label>
                                <div class="input-group time-picker-container">
                                    <input type="text" name="exit_time" id="edit_exit_time" class="form-control time-picker-edit" placeholder="Select exit time">
                                    <span class="input-group-addon"><i class="fa fa-clock-o"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="edit_shift_fields" style="display:none;">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Shift Entry Time</label>
                                <div class="input-group time-picker-container">
                                    <input type="text" name="shift_entry_time" id="edit_shift_entry_time" class="form-control time-picker-edit" placeholder="Select shift entry time">
                                    <span class="input-group-addon"><i class="fa fa-clock-o"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Shift Exit Time</label>
                                <div class="input-group time-picker-container">
                                    <input type="text" name="shift_exit_time" id="edit_shift_exit_time" class="form-control time-picker-edit" placeholder="Select shift exit time">
                                    <span class="input-group-addon"><i class="fa fa-clock-o"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" id="edit_off_day_field" style="display:none;">
                        <label>Off Day Date</label>
                        <input type="date" name="off_day_date" id="edit_off_day_date" class="form-control">
                        <small class="text-muted">Select the date for off day</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="saveEditBtn"><i class="fa fa-save"></i> Update Duty</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Spinner Overlay -->
<div class="spinner-overlay" id="spinnerOverlay">
    <div class="spinner-box">
        <i class="fa fa-spinner fa-spin"></i>
        <p>Processing...</p>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>

<script type="text/javascript">
$(document).ready(function() {
    // Filter Staff Select2
    $('.filter-staff').select2({
        placeholder: "-- All Staff --",
        allowClear: true,
        width: '100%',
        ajax: {
            url: '<?php echo base_url("admin/newhrcontroller/ajax_search_staff"); ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) {
                return { q: params.term || '' };
            },
            processResults: function(data) {
                var results = [{ id: '', text: '-- All Staff --' }];
                if (data.results) {
                    results = results.concat(data.results);
                }
                return { results: results };
            },
            cache: true
        },
        minimumInputLength: 0
    });

    // Edit Staff Select2
    $('#edit_staff_id').select2({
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
        minimumInputLength: 0
    });

    // Time Picker Setup Function (Strictly Time Only)
    function initTimePickers() {
        $('.time-picker-edit').each(function() {
            // Destroy existing instances if already initialized to prevent duplication bugs
            if ($(this).data('DateTimePicker')) {
                $(this).data('DateTimePicker').destroy();
            }
            $(this).datetimepicker({
                format: 'hh:mm A', // 12-hour format with AM/PM
                stepping: 1,       // 1-minute increments
                useCurrent: false,
                icons: {
                    time: 'fa fa-clock-o',
                    date: 'fa fa-calendar',
                    up: 'fa fa-chevron-up',
                    down: 'fa fa-chevron-down',
                    previous: 'fa fa-chevron-left',
                    next: 'fa fa-chevron-right',
                    today: 'fa fa-dot-circle-o',
                    clear: 'fa fa-trash',
                    close: 'fa fa-times'
                }
            });
        });
    }

    // Initial call for timepickers
    initTimePickers();

    window.toggleEditOffDay = function() {
        var status = $('#edit_duty_status').val();
        if (status == 'off_day') {
            $('#edit_off_day_field').show();
        } else {
            $('#edit_off_day_field').hide();
        }
    };

    window.showSpinner = function() {
        $('#spinnerOverlay').addClass('show');
    };

    window.hideSpinner = function() {
        $('#spinnerOverlay').removeClass('show');
    };

    window.editDuty = function(type, id) {
        showSpinner();
        
        $.ajax({
            url: '<?php echo base_url("admin/newhrcontroller/get_duty_details"); ?>',
            type: 'POST',
            data: { id: id, type: type },
            dataType: 'json',
            success: function(response) {
                hideSpinner();
                if (response.status) {
                    var duty = response.data;
                    $('#edit_id').val(id);
                    $('#edit_type').val(type);
                    
                    var staffSelect = $('#edit_staff_id');
                    staffSelect.empty();
                    var staffName = duty.staff_name || 'Staff #' + duty.staff_id;
                    var staffId = duty.staff_id;
                    var newOption = new Option(staffName, staffId, true, true);
                    staffSelect.append(newOption);
                    staffSelect.trigger('change');
                    staffSelect.select2('data', [{ id: staffId, text: staffName }]);
                    
                    if (type == 'regular') {
                        $('#edit_duty_date').val(duty.regular_duty_date);
                        $('#edit_entry_time').val(duty.entry_time || '');
                        $('#edit_exit_time').val(duty.exit_time || '');
                        $('#edit_regular_fields').show();
                        $('#edit_shift_fields').hide();
                        $('#editModalTitle').text('Edit Regular Duty');
                    } else {
                        $('#edit_duty_date').val(duty.shift_duty_date);
                        $('#edit_entry_time').val(duty.entry_time || '');
                        $('#edit_exit_time').val(duty.exit_time || '');
                        $('#edit_shift_entry_time').val(duty.shift_entry_time || '');
                        $('#edit_shift_exit_time').val(duty.shift_exit_time || '');
                        $('#edit_regular_fields').show();
                        $('#edit_shift_fields').show();
                        $('#editModalTitle').text('Edit Shift Duty');
                    }
                    
                    $('#edit_duty_status').val(duty.duty_status || 'on_duty');
                    if (duty.duty_status == 'off_day') {
                        $('#edit_off_day_date').val(duty.off_day || duty.regular_duty_date || duty.shift_duty_date);
                        $('#edit_off_day_field').show();
                    } else {
                        $('#edit_off_day_field').hide();
                    }
                    
                    toggleEditOffDay();
                    $('#editModal').modal('show');
                } else {
                    showAlert('danger', 'Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                hideSpinner();
                showAlert('danger', 'Failed to fetch duty details: ' + error);
            }
        });
    };

    window.deleteDuty = function(type, id) {
        if (confirm('Are you sure you want to delete this duty record? This action cannot be undone.')) {
            showSpinner();
            $.ajax({
                url: '<?php echo base_url("admin/newhrcontroller/delete_duty"); ?>',
                type: 'POST',
                data: { id: id, type: type },
                dataType: 'json',
                success: function(response) {
                    hideSpinner();
                    if (response.status) {
                        showAlert('success', response.message);
                        setTimeout(function() { window.location.reload(); }, 1500);
                    } else {
                        showAlert('danger', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    hideSpinner();
                    showAlert('danger', 'Failed to delete duty: ' + error);
                }
            });
        }
    };

    $('#editForm').on('submit', function(e) {
        e.preventDefault();
        showSpinner();
        
        var formData = $(this).serialize();
        var type = $('#edit_type').val();
        var url = (type == 'regular') ? 
            '<?php echo base_url("admin/newhrcontroller/edit_regular_duty"); ?>' : 
            '<?php echo base_url("admin/newhrcontroller/edit_shift_duty"); ?>';
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                hideSpinner();
                if (response.status) {
                    $('#editModal').modal('hide');
                    showAlert('success', response.message);
                    setTimeout(function() { window.location.reload(); }, 1500);
                } else {
                    showAlert('danger', response.message);
                }
            },
            error: function(xhr, status, error) {
                hideSpinner();
                showAlert('danger', 'Failed to update duty: ' + error);
            }
        });
    });

    window.applyFilters = function() {
        var staff_id = $('.filter-staff').val();
        var duty_type = $('#filter_duty_type').val();
        var from_date = $('#filter_from_date').val();
        var to_date = $('#filter_to_date').val();
        
        var url = '<?php echo base_url("admin/newhrcontroller/view_duties"); ?>?';
        if (staff_id && staff_id != '') url += 'staff_id=' + staff_id + '&';
        if (duty_type && duty_type != '') url += 'duty_type=' + duty_type + '&';
        if (from_date) url += 'duty_date_from=' + from_date + '&';
        if (to_date) url += 'duty_date_to=' + to_date + '&';
        
        window.location.href = url;
    };

    window.resetFilters = function() {
        window.location.href = '<?php echo base_url("admin/newhrcontroller/view_duties"); ?>';
    };

    window.changePage = function(page) {
        var url = new URL(window.location.href);
        url.searchParams.set('page', page);
        window.location.href = url.toString();
    };

    function showAlert(type, message) {
        var alertHtml = '<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert">' +
            '<i class="fa fa-' + (type === 'success' ? 'check-circle' : 'exclamation-circle') + '"></i> ' +
            message +
            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
            '<span aria-hidden="true">&times;</span></button></div>';
        $('#alert-container').remove();
        $('.content').prepend('<div id="alert-container">' + alertHtml + '</div>');
        setTimeout(function() { 
            $('#alert-container').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);
    }

    // Re-initialize pickers when modal is visible
    $('#editModal').on('shown.bs.modal', function() {
        $('body').addClass('modal-open');
        $('body').css('overflow', 'hidden');
        initTimePickers();
    });

    $('#editModal').on('hidden.bs.modal', function() {
        $('body').removeClass('modal-open');
        $('body').css('overflow', '');
    });

    // Trigger initial load to set selected values from URL
    var selectedStaff = '<?php echo $this->input->get('staff_id'); ?>';
    if (selectedStaff) {
        $('.filter-staff').val(selectedStaff).trigger('change');
    }
});
</script>