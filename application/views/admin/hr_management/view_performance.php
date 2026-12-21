<div class="content-wrapper">
    <!-- Main Content -->
    <section class="content">

        <!-- Display Session Messages -->
        <?php if ($this->session->flashdata('msg')): ?>
            <?php echo $this->session->flashdata('msg'); ?>
        <?php endif; ?>

        <!-- Summary KPI Cards -->
        <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box bg-green">
                    <span class="info-box-icon"><i class="fa fa-thumbs-up"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Merit Points</span>
                        <span class="info-box-number"><?php echo number_format($summary['total_merit'] ?? 0); ?></span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box bg-red">
                    <span class="info-box-icon"><i class="fa fa-thumbs-down"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Demerit Points</span>
                        <span class="info-box-number"><?php echo number_format($summary['total_demerit'] ?? 0); ?></span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box bg-aqua">
                    <span class="info-box-icon"><i class="fa fa-clock-o"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Allowance Logs</span>
                        <span class="info-box-number"><?php echo number_format($summary['total_allowance'] ?? 0); ?></span>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box bg-yellow">
                    <span class="info-box-icon"><i class="fa fa-exclamation-triangle"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Penalty Logs</span>
                        <span class="info-box-number"><?php echo number_format($summary['total_penalty'] ?? 0); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="box box-default">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-filter"></i> Filter Performance Logs</h3>
                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                </div>
            </div>
            <div class="box-body">
                <form method="get" action="<?php echo base_url('admin/newhrcontroller/view_performance'); ?>">
                    <div class="row">
                        <!-- Select2 Staff Search -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="filter_staff_id">Search Staff</label>
                                <select name="staff_id" id="filter_staff_id" class="form-control select2-staff" style="width: 100%;">
                                    <option value="">-- All Staff Members --</option>
                                    <?php if (!empty($staff_list)): ?>
                                        <?php foreach ($staff_list as $staff): ?>
                                            <option value="<?php echo $staff['id']; ?>" <?php echo ($this->input->get('staff_id') == $staff['id']) ? 'selected' : ''; ?>>
                                                <?php echo html_escape($staff['name'] . ' ' . $staff['surname'] . ' (' . $staff['employee_id'] . ')'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Action Type Filter -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="filter_action_type">Record Type</label>
                                <select name="action_type" id="filter_action_type" class="form-control">
                                    <option value="">-- All Types --</option>
                                    <option value="merit" <?php echo ($this->input->get('action_type') == 'merit') ? 'selected' : ''; ?>>Merit Points</option>
                                    <option value="demerit" <?php echo ($this->input->get('action_type') == 'demerit') ? 'selected' : ''; ?>>Demerit Points</option>
                                    <option value="allowance" <?php echo ($this->input->get('action_type') == 'allowance') ? 'selected' : ''; ?>>Allowances (Delay / Leave)</option>
                                    <option value="penalty" <?php echo ($this->input->get('action_type') == 'penalty') ? 'selected' : ''; ?>>Penalties</option>
                                </select>
                            </div>
                        </div>

                        <!-- Date Range Filters -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="from_date">From Date</label>
                                <input type="date" name="from_date" id="from_date" class="form-control" value="<?php echo html_escape($this->input->get('from_date')); ?>">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="to_date">To Date</label>
                                <input type="date" name="to_date" id="to_date" class="form-control" value="<?php echo html_escape($this->input->get('to_date')); ?>">
                            </div>
                        </div>

                        <!-- Filter & Reset Buttons -->
                        <div class="col-md-2">
                            <div class="form-group" style="margin-top: 25px;">
                                <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button> &nbsp;
                                <a href="<?php echo base_url('admin/newhrcontroller/view_performance'); ?>" class="btn btn-default"><i class="fa fa-undo"></i> Reset</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Performance Log Table -->
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-list"></i> Staff Performance Data (Total: <?php echo $total; ?>)</h3>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Date</th>
                            <th>Staff Name</th>
                            <th>Staff ID</th>
                            <th>Type</th>
                            <th>Value / Details</th>
                            <th>Note / Description</th>
                            <th style="width: 60px;">Doc</th>
                             <th style="width: 140px;">Created At</th>
                            <th style="width: 140px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($performance_records)): ?>
                            <?php 
                                $i = ($page - 1) * $per_page + 1;
                                foreach ($performance_records as $row): 
                            ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td>
                                        <i class="fa fa-calendar text-muted"></i> 
                                        <?php echo !empty($row['record_date']) ? date('d-M-Y', strtotime($row['record_date'])) : 'N/A'; ?>
                                    </td>
                                    <td>
                                        <div><span><?php echo html_escape($row['staff_name']); ?></span></div>
                                    </td>
                                    <td>
                                        <small class="label label-default"><?php echo html_escape($row['employee_id']); ?></small>
                                        <small class="text-muted"><?php echo html_escape($row['role']); ?></small>
                                    </td>
                                   <td>
    <?php 
        $action_type = !empty($row['action_type']) ? strtolower(trim($row['action_type'])) : '';
        $record_type = !empty($row['record_type']) ? strtolower(trim($row['record_type'])) : '';
    ?>

    <?php if ($action_type === 'merit'): ?>
        <span class="label label-success" style="background-color: #00a65a; color: #fff;">
            <i class="fa fa-plus-circle"></i> Merit
        </span>

    <?php elseif ($action_type === 'demerit'): ?>
        <span class="label label-danger" style="background-color: #dd4b39; color: #fff;">
            <i class="fa fa-minus-circle"></i> Demerit
        </span>

    <?php elseif ($record_type === 'delay_allowance'): ?>
        <span class="label label-warning"><i class="fa fa-clock-o"></i> Delay Allowance</span>

    <?php elseif ($record_type === 'duty_leave_allowance'): ?>
        <span class="label label-primary"><i class="fa fa-calendar-check-o"></i> Duty Leave</span>

    <?php elseif ($record_type === 'penalty'): ?>
        <span class="label label-danger"><i class="fa fa-ban"></i> Penalty</span>

    <?php else: ?>
        <span class="label label-default">N/A</span>
    <?php endif; ?>
</td>
                                    <td>
                                        <?php if (!is_null($row['earned_point'])): ?>
                                            <span>Points: <?php echo $row['earned_point']; ?></span>
                                        <?php elseif (!is_null($row['delay_allowance_minute'])): ?>
                                            <span><?php echo $row['delay_allowance_minute']; ?> Mins</span>
                                        <?php elseif (!is_null($row['duty_hour'])): ?>
                                            <span><?php echo $row['duty_hour']; ?> Hours</span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo !empty($row['note']) ? html_escape($row['note']) : '<span class="text-muted">N/A</span>'; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if (!empty($row['file_name'])): ?>
                                            <a href="<?php echo base_url('uploads/performance/' . $row['file_name']); ?>" target="_blank" class="btn btn-xs btn-default" title="View Document">
                                                <i class="fa fa-paperclip text-blue"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
    <?php 
        echo !empty($row['created_at']) && $row['created_at'] !== '0000-00-00 00:00:00'
            ? html_escape(date('d/m/Y h:i A', strtotime($row['created_at']))) 
            : '<span class="text-muted">N/A</span>'; 
    ?>
</td>

                                    <td>
                                        <!-- Edit Button (Enabled for all record types) -->
                                        <button type="button" class="btn btn-xs btn-warning edit-performance-btn" data-id="<?php echo $row['id']; ?>" data-type="<?php echo $row['record_type']; ?>" title="Edit Record">
                                            <i class="fa fa-pencil"></i> Edit
                                        </button>
                                        
                                        <!-- Delete Button -->
                                        <a href="<?php echo base_url('admin/newhrcontroller/delete_performance/' . $row['id'] . '/' . $row['record_type']); ?>" class="btn btn-xs btn-danger delete-performance-btn" onclick="return confirm('Are you sure you want to delete this record? This action cannot be undone.');" title="Delete Record">
                                            <i class="fa fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted">
                                    <i class="fa fa-info-circle"></i> No performance or adjustment records match the query criteria.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
            <?php if ($total_pages > 1): ?>
                <div class="box-footer clearfix">
                    <ul class="pagination pagination-sm no-margin pull-right">
                        <!-- Previous Page -->
                        <li class="<?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                            <a href="<?php echo ($page > 1) ? base_url('admin/newhrcontroller/view_performance?page=' . ($page - 1) . '&staff_id=' . $staff_id . '&action_type=' . $action_type . '&from_date=' . $from_date . '&to_date=' . $to_date) : '#'; ?>">&laquo; Prev</a>
                        </li>

                        <!-- Page Numbers -->
                        <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                            <li class="<?php echo ($p == $page) ? 'active' : ''; ?>">
                                <a href="<?php echo base_url('admin/newhrcontroller/view_performance?page=' . $p . '&staff_id=' . $staff_id . '&action_type=' . $action_type . '&from_date=' . $from_date . '&to_date=' . $to_date); ?>"><?php echo $p; ?></a>
                            </li>
                        <?php endfor; ?>

                        <!-- Next Page -->
                        <li class="<?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                            <a href="<?php echo ($page < $total_pages) ? base_url('admin/newhrcontroller/view_performance?page=' . ($page + 1) . '&staff_id=' . $staff_id . '&action_type=' . $action_type . '&from_date=' . $from_date . '&to_date=' . $to_date) : '#'; ?>">Next &raquo;</a>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

    </section>
</div>

<!-- Modal: Edit Record -->
<div class="modal fade" id="editPerformanceModal" tabindex="-1" role="dialog" aria-labelledby="editPerformanceModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="editPerformanceForm" method="post" enctype="multipart/form-data" action="<?php echo base_url('admin/newhrcontroller/update_performance'); ?>">
                <div class="modal-header bg-yellow">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="editPerformanceModalLabel"><i class="fa fa-edit"></i> Edit Record</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="hidden" name="record_type" id="edit_record_type">

                    <div class="form-group">
                        <label>Staff Member</label>
                        <input type="text" id="edit_staff_name" class="form-control" readonly>
                    </div>

                    <div class="form-group">
                        <label for="edit_action_date">Action Date <span class="text-danger">*</span></label>
                        <input type="date" name="action_date" id="edit_action_date" class="form-control" required>
                    </div>

                    <!-- Performance Specific Fields -->
                    <div id="wrapper_performance_fields">
                        <div class="form-group">
                            <label for="edit_action_type">Action Type <span class="text-danger">*</span></label>
                            <select name="action_type" id="edit_action_type" class="form-control">
                                <option value="merit">Merit (+)</option>
                                <option value="demerit">Demerit (-)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit_earned_point">Earned Point <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="earned_point" id="edit_earned_point" class="form-control">
                        </div>
                    </div>

                    <!-- Delay Allowance Fields -->
                    <div id="wrapper_delay_fields" style="display: none;">
                        <div class="form-group">
                            <label for="edit_delay_allowance_minute">Delay Allowance (Minutes) <span class="text-danger">*</span></label>
                            <input type="number" step="1" name="delay_allowance_minute" id="edit_delay_allowance_minute" class="form-control">
                        </div>
                    </div>

                    <!-- Duty Leave Allowance Fields -->
                    <div id="wrapper_duty_fields" style="display: none;">
                        <div class="form-group">
                            <label for="edit_duty_hour">Duty Hours <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="duty_hour" id="edit_duty_hour" class="form-control">
                        </div>
                    </div>

                    <!-- Penalty Fields -->
                    <div id="wrapper_penalty_fields" style="display: none;">
                        <div class="form-group">
                            <label for="edit_penalty_value">Penalty Value / Deduction <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="penalty_value" id="edit_penalty_value" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_note">Remarks / Note</label>
                        <textarea name="note" id="edit_note" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="edit_documents">Update File Attachment</label>
                        <input type="file" name="documents" id="edit_documents" class="form-control">
                        <div id="current_document_wrapper" style="margin-top: 8px;"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning"><i class="fa fa-save"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Inline JavaScript Script -->
<script type="text/javascript">
$(document).ready(function() {

    function formatStaffResult(staff) {
        if (!staff.id) {
            return staff.text;
        }
        var $result = $(
            '<span>' + staff.text + '</span>' +
            '<div style="font-size: 11px; margin-top: 2px;">' +
                '<span class="label label-success" style="margin-right: 4px;">Merit: ' + (staff.total_merit || 0) + '</span>' +
                '<span class="label label-danger">Demerit: ' + (staff.total_demerit || 0) + '</span>' +
            '</div>'
        );
        return $result;
    }

    $('.select2-staff').select2({
        placeholder: '-- Search Staff (Name, ID, Role) --',
        allowClear: true,
        ajax: {
            url: '<?php echo base_url("admin/newhrcontroller/ajax_search_staff"); ?>',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term
                };
            },
            processResults: function (data) {
                return {
                    results: data.results
                };
            },
            cache: true
        },
        templateResult: formatStaffResult,
        minimumInputLength: 1
    });

    // Handle AJAX Fetching & Modal Opening for all record types
    $(document).on('click', '.edit-performance-btn', function(e) {
        e.preventDefault();
        var recordId = $(this).data('id');
        var recordType = $(this).data('type');

        $.ajax({
            url: '<?php echo base_url("admin/newhrcontroller/get_performance_by_id"); ?>/' + recordId + '/' + recordType,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var data = response.data;
                    
                    // Hide all type-specific wrappers first
                    $('#wrapper_performance_fields, #wrapper_delay_fields, #wrapper_duty_fields, #wrapper_penalty_fields').hide();

                    // Common fields
                    $('#edit_id').val(data.id);
                    $('#edit_record_type').val(recordType);
                    $('#edit_staff_name').val(data.staff_name);
                    $('#edit_action_date').val(data.action_date || data.record_date);
                    $('#edit_note').val(data.note);

                    // Show inputs conditionally based on type
                    if (recordType === 'performance') {
                        $('#wrapper_performance_fields').show();
                        $('#edit_action_type').val(data.action_type);
                        $('#edit_earned_point').val(Math.abs(parseFloat(data.earned_point) || 0));
                    } else if (recordType === 'delay_allowance') {
                        $('#wrapper_delay_fields').show();
                        $('#edit_delay_allowance_minute').val(data.delay_allowance_minute);
                    } else if (recordType === 'duty_leave_allowance') {
                        $('#wrapper_duty_fields').show();
                        $('#edit_duty_hour').val(data.duty_hour);
                    } else if (recordType === 'penalty') {
                        $('#wrapper_penalty_fields').show();
                        $('#edit_penalty_value').val(data.penalty_value || data.earned_point || 0);
                    }

                    if (data.documents || data.file_name) {
                        var fileName = data.documents || data.file_name;
                        var fileUrl = '<?php echo base_url("uploads/performance/"); ?>' + fileName;
                        $('#current_document_wrapper').html(
                            '<span class="label label-info"><i class="fa fa-paperclip"></i> Existing File: ' + 
                            '<a href="' + fileUrl + '" target="_blank" style="color: #fff; text-decoration: underline;">' + fileName + '</a></span>'
                        );
                    } else {
                        $('#current_document_wrapper').html('<span class="text-muted"><small>No existing document attached.</small></span>');
                    }

                    $('#editPerformanceModal').modal('show');
                } else {
                    alert(response.message || 'Error finding requested record.');
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error Details:", xhr.responseText);
                alert('A server error occurred while retrieving record data.');
            }
        });
    });

    // Ensure absolute value when changing action type inside modal
    $('#edit_action_type').on('change', function() {
        var val = parseFloat($('#edit_earned_point').val()) || 0;
        $('#edit_earned_point').val(Math.abs(val));
    });

});
</script>