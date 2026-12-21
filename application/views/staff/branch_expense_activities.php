<div class="content-wrapper">
  

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Filter Section -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-filter"></i> Filter Activities</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <!-- Action Filter Cards -->
                            <div class="col-md-6">
                                <div class="filter-cards" style="display: flex; flex-wrap: wrap; gap: 6px;">
                                    <div class="filter-card" data-filter="all" style="flex: 0 0 auto; background: #337ab7; color: #fff; padding: 6px 14px; border-radius: 4px; cursor: pointer; font-size: 12px; display: flex; align-items: center; gap: 5px; transition: all 0.3s; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        <i class="fa fa-list"></i> All
                                        <span class="badge" style="background: rgba(255,255,255,0.3); color: #fff; padding: 1px 7px; border-radius: 10px; font-size: 10px;"><?php echo count($all_activities); ?></span>
                                    </div>
                                    <div class="filter-card" data-filter="created" style="flex: 0 0 auto; background: #00a65a; color: #fff; padding: 6px 14px; border-radius: 4px; cursor: pointer; font-size: 12px; display: flex; align-items: center; gap: 5px; transition: all 0.3s; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        <i class="fa fa-plus-circle"></i> Created
                                        <span class="badge" style="background: rgba(255,255,255,0.3); color: #fff; padding: 1px 7px; border-radius: 10px; font-size: 10px;">
                                            <?php 
                                            $created_count = 0;
                                            foreach ($all_activities as $act) {
                                                if ($act['action'] == 'created') $created_count++;
                                            }
                                            echo $created_count;
                                            ?>
                                        </span>
                                    </div>
                                    <div class="filter-card" data-filter="updated" style="flex: 0 0 auto; background: #f39c12; color: #fff; padding: 6px 14px; border-radius: 4px; cursor: pointer; font-size: 12px; display: flex; align-items: center; gap: 5px; transition: all 0.3s; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        <i class="fa fa-edit"></i> Updated
                                        <span class="badge" style="background: rgba(255,255,255,0.3); color: #fff; padding: 1px 7px; border-radius: 10px; font-size: 10px;">
                                            <?php 
                                            $updated_count = 0;
                                            foreach ($all_activities as $act) {
                                                if ($act['action'] == 'updated') $updated_count++;
                                            }
                                            echo $updated_count;
                                            ?>
                                        </span>
                                    </div>
                                    <div class="filter-card" data-filter="deleted" style="flex: 0 0 auto; background: #dd4b39; color: #fff; padding: 6px 14px; border-radius: 4px; cursor: pointer; font-size: 12px; display: flex; align-items: center; gap: 5px; transition: all 0.3s; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        <i class="fa fa-trash"></i> Deleted
                                        <span class="badge" style="background: rgba(255,255,255,0.3); color: #fff; padding: 1px 7px; border-radius: 10px; font-size: 10px;">
                                            <?php 
                                            $deleted_count = 0;
                                            foreach ($all_activities as $act) {
                                                if ($act['action'] == 'deleted') $deleted_count++;
                                            }
                                            echo $deleted_count;
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <!-- Date Range Filter -->
                            <div class="col-md-6">
                                <div class="date-filter" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                                    <div style="display: flex; align-items: center; gap: 5px;">
                                        <label style="margin: 0; font-size: 12px; font-weight: 600; white-space: nowrap;">From:</label>
                                        <input type="date" id="filter_from_date" class="form-control input-sm" style="width: 140px; padding: 4px 8px; font-size: 12px;">
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 5px;">
                                        <label style="margin: 0; font-size: 12px; font-weight: 600; white-space: nowrap;">To:</label>
                                        <input type="date" id="filter_to_date" class="form-control input-sm" style="width: 140px; padding: 4px 8px; font-size: 12px;">
                                    </div>
                                    <button type="button" id="apply_date_filter" class="btn btn-primary btn-sm" style="padding: 4px 12px; font-size: 12px;">
                                        <i class="fa fa-search"></i> Apply
                                    </button>
                                    <button type="button" id="clear_date_filter" class="btn btn-default btn-sm" style="padding: 4px 12px; font-size: 12px;">
                                        <i class="fa fa-refresh"></i> Clear
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activities Table -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-list-alt"></i> Activity Logs</h3>
                        <div class="box-tools pull-right">
                            <a href="<?php echo base_url('admin/branch_expense'); ?>" class="btn btn-default btn-sm">
                                <i class="fa fa-arrow-left"></i> Back
                            </a>
                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="box-body">
                        <?php if (!empty($all_activities)) { ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="activities_table">
                                    <thead>
                                        <tr>
                                            <th width="50">#</th>
                                            <th width="160">Date & Time</th>
                                            <th width="180">User</th>
                                            <th width="100">Action</th>
                                            <th>Summary</th>
                                            <th width="200">Changes</th>
                                            <th width="120">IP Address</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $counter = 1;
                                        foreach ($all_activities as $activity) { 
                                            // Set default values
                                            $action = isset($activity['action']) ? $activity['action'] : 'unknown';
                                            $performed_at = isset($activity['performed_at']) ? $activity['performed_at'] : date('Y-m-d H:i:s');
                                            $staff_full_name = isset($activity['staff_full_name']) ? $activity['staff_full_name'] : (isset($activity['performed_by_name']) ? $activity['performed_by_name'] : 'System');
                                            $staff_employee_id = isset($activity['staff_employee_id']) ? $activity['staff_employee_id'] : (isset($activity['performed_by_employee_id']) ? $activity['performed_by_employee_id'] : '');
                                            $staff_role = isset($activity['staff_role']) ? $activity['staff_role'] : (isset($activity['performed_by_role']) ? $activity['performed_by_role'] : 'Admin');
                                            $summary = isset($activity['summary']) ? $activity['summary'] : 'No summary available';
                                            $changes_json = isset($activity['changes']) ? $activity['changes'] : '[]';
                                            $ip_address = isset($activity['ip_address']) ? $activity['ip_address'] : 'N/A';
                                            $module_id = isset($activity['module_id']) ? $activity['module_id'] : 'N/A';
                                            
                                            // Action badge
                                            $action_badge = '';
                                            if ($action == 'created') {
                                                $action_badge = '<span class="label label-success"><i class="fa fa-plus"></i> CREATED</span>';
                                            } elseif ($action == 'updated') {
                                                $action_badge = '<span class="label label-warning"><i class="fa fa-edit"></i> UPDATED</span>';
                                            } elseif ($action == 'deleted') {
                                                $action_badge = '<span class="label label-danger"><i class="fa fa-trash"></i> DELETED</span>';
                                            } else {
                                                $action_badge = '<span class="label label-default">' . strtoupper($action) . '</span>';
                                            }
                                            
                                            // Decode changes
                                            $changes = array();
                                            if (!empty($changes_json)) {
                                                $changes = json_decode($changes_json, true);
                                                if (!is_array($changes)) {
                                                    $changes = array();
                                                }
                                            }
                                            
                                            // Build changes display
                                            $changes_display = '';
                                            if (!empty($changes)) {
                                                $changes_display = '<button type="button" class="btn btn-xs btn-info view-changes" data-changes=\'' . htmlspecialchars(json_encode($changes)) . '\' data-expense="' . $module_id . '">
                                                    <i class="fa fa-eye"></i> View (' . count($changes) . ')
                                                </button>';
                                            } else {
                                                $changes_display = '<span class="text-muted">No changes</span>';
                                            }
                                        ?>
                                            <tr class="activity-row" data-action="<?php echo $action; ?>" data-date="<?php echo date('Y-m-d', strtotime($performed_at)); ?>">
                                                <td><?php echo $counter++; ?></td>
                                                <td>
                                                    <span title="<?php echo date('d-M-Y H:i:s', strtotime($performed_at)); ?>">
                                                        <i class="fa fa-clock-o"></i> <?php echo date('d-M-Y', strtotime($performed_at)); ?>
                                                        <br><small class="text-muted"><?php echo date('h:i A', strtotime($performed_at)); ?></small>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="user-info">
                                                        <strong><?php echo $staff_full_name; ?></strong>
                                                        <?php if (!empty($staff_employee_id)) { ?>
                                                            <br><small class="text-muted"><i class="fa fa-id-card"></i> <?php echo $staff_employee_id; ?></small>
                                                        <?php } ?>
                                                        <?php if (!empty($staff_role)) { ?>
                                                            <br><span class="label label-default"><?php echo $staff_role; ?></span>
                                                        <?php } ?>
                                                    </div>
                                                </td>
                                                <td><?php echo $action_badge; ?></td>
                                                <td>
                                                    <strong><?php echo $summary; ?></strong>
                                                    <br><small class="text-muted">Expense ID: #<?php echo $module_id; ?></small>
                                                </td>
                                                <td><?php echo $changes_display; ?></td>
                                                <td>
                                                    <span class="text-muted"><i class="fa fa-desktop"></i> <?php echo $ip_address; ?></span>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php } else { ?>
                            <div class="alert alert-info text-center">
                                <i class="fa fa-info-circle fa-2x"></i>
                                <p style="font-size: 16px; margin-top: 10px;">No activities found.</p>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="box-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <small>Showing <span id="visible_count"><?php echo count($all_activities); ?></span> activities</small>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="<?php echo base_url('admin/branch_expense'); ?>" class="btn btn-primary btn-sm">
                                    <i class="fa fa-arrow-left"></i> Back to Expenses
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Changes Modal -->
<div class="modal fade" id="changes_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: #3c8dbc; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-list"></i> Changes Details - Expense #<span id="modal_expense_id"></span></h4>
            </div>
            <div class="modal-body" id="changes_modal_body">
                <!-- Dynamic content -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap.min.css">

<script>
$(document).ready(function() {
    var table = $('#activities_table').DataTable({
        'paging': true,
        'lengthChange': true,
        'searching': true,
        'ordering': true,
        'info': true,
        'autoWidth': false,
        'pageLength': 25,
        'order': [[1, 'desc']],
        'language': {
            'search': '<i class="fa fa-search"></i> Search:',
            'lengthMenu': 'Show _MENU_ entries',
            'info': 'Showing _START_ to _END_ of _TOTAL_ activities',
            'infoEmpty': 'No activities available',
            'infoFiltered': '(filtered from _MAX_ total activities)'
        }
    });

    // Store current filters
    var currentActionFilter = 'all';
    var currentFromDate = '';
    var currentToDate = '';

    // Function to apply all filters
    function applyFilters() {
        // Clear all existing filters
        table.search('').columns().search('').draw();
        
        // Apply action filter
        if (currentActionFilter !== 'all') {
            table.column(3).search(currentActionFilter.toUpperCase()).draw();
        }
        
        // Apply date range filter
        if (currentFromDate && currentToDate) {
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    var date = data[1];
                    var actDate = date.split(' ')[0];
                    return actDate >= currentFromDate && actDate <= currentToDate;
                }
            );
            table.draw();
            $.fn.dataTable.ext.search.pop();
        }
        
        // Update visible count
        $('#visible_count').text(table.rows({filter: 'applied'}).count());
    }

    // Filter card click handler
    $('.filter-card').click(function() {
        // Remove active class from all cards
        $('.filter-card').css({
            'opacity': '0.6',
            'transform': 'scale(0.95)',
            'box-shadow': '0 1px 2px rgba(0,0,0,0.1)'
        });
        
        // Highlight active card
        $(this).css({
            'opacity': '1',
            'transform': 'scale(1)',
            'box-shadow': '0 4px 8px rgba(0,0,0,0.3)'
        });
        
        currentActionFilter = $(this).data('filter');
        applyFilters();
    });

    // Apply date filter
    $('#apply_date_filter').click(function() {
        currentFromDate = $('#filter_from_date').val();
        currentToDate = $('#filter_to_date').val();
        
        if (!currentFromDate || !currentToDate) {
            alert('Please select both From and To dates.');
            return;
        }
        
        if (currentFromDate > currentToDate) {
            alert('From date cannot be greater than To date.');
            return;
        }
        
        applyFilters();
    });

    // Clear date filter
    $('#clear_date_filter').click(function() {
        $('#filter_from_date').val('');
        $('#filter_to_date').val('');
        currentFromDate = '';
        currentToDate = '';
        applyFilters();
    });

    // Enter key support for date inputs
    $('#filter_from_date, #filter_to_date').keypress(function(e) {
        if (e.which === 13) {
            $('#apply_date_filter').click();
        }
    });

    // View changes modal
    $(document).on('click', '.view-changes', function() {
        var changesData = $(this).data('changes');
        var expenseId = $(this).data('expense');
        
        $('#modal_expense_id').text(expenseId);
        
        if (changesData && changesData.length > 0) {
            var html = '<div class="table-responsive"><table class="table table-bordered table-striped">';
            html += '<thead><tr><th>#</th><th>Field</th><th>Old Value</th><th>New Value</th></tr></thead><tbody>';
            
            $.each(changesData, function(index, change) {
                var oldVal = change.old || '';
                var newVal = change.new || '';
                var field = change.field || 'Unknown';
                
                var oldClass = (oldVal != newVal && oldVal != 'N/A' && newVal != 'REMOVED' && newVal != 'DELETED') ? 'text-danger' : '';
                var newClass = (oldVal != newVal && oldVal != 'N/A' && newVal != 'REMOVED' && newVal != 'DELETED') ? 'text-success' : '';
                
                if (newVal == 'REMOVED' || newVal == 'DELETED') {
                    newClass = 'text-danger';
                }
                
                html += '<tr>';
                html += '<td>' + (index + 1) + '</td>';
                html += '<td><strong>' + field + '</strong></td>';
                html += '<td class="' + oldClass + '">' + (oldVal || '<span class="text-muted">N/A</span>') + '</td>';
                html += '<td class="' + newClass + '">' + (newVal || '<span class="text-muted">N/A</span>') + '</td>';
                html += '</tr>';
            });
            
            html += '</tbody></table></div>';
            $('#changes_modal_body').html(html);
        } else {
            $('#changes_modal_body').html('<p class="text-center text-muted">No changes recorded for this activity.</p>');
        }
        
        $('#changes_modal').modal('show');
    });

    // Initialize with "All" filter active
    $('.filter-card[data-filter="all"]').css({
        'opacity': '1',
        'transform': 'scale(1)',
        'box-shadow': '0 4px 8px rgba(0,0,0,0.3)'
    });
});
</script>

<style>
/* Filter Cards */
.filter-card {
    font-weight: 500;
    letter-spacing: 0.3px;
    border: none;
    transition: all 0.3s ease;
    user-select: none;
}

.filter-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2) !important;
    opacity: 1 !important;
}

.filter-card:active {
    transform: scale(0.95);
}

.filter-card .badge {
    font-weight: 600;
}

/* Activity Row Styling */
.activity-row {
    transition: background-color 0.2s;
}
.activity-row:hover {
    background-color: #f5f5f5 !important;
}

/* User Info Styling */
.user-info {
    padding: 2px 0;
}

/* Badge Styling */
.label {
    font-size: 10px;
    padding: 3px 8px;
    border-radius: 3px;
}

/* Table Header */
.table > thead > tr > th {
    background-color: #f4f4f4;
    border-bottom: 2px solid #ddd;
    font-weight: 600;
    color: #333;
}

/* DataTables Customization */
.dataTables_wrapper .dataTables_filter input {
    border: 1px solid #ddd;
    border-radius: 3px;
    padding: 5px 10px;
    margin-left: 5px;
}
.dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 3px 8px;
    border-radius: 3px;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #3c8dbc;
    color: #fff !important;
    border-color: #3c8dbc;
}

/* Responsive */
@media (max-width: 768px) {
    .filter-card {
        font-size: 10px !important;
        padding: 4px 10px !important;
    }
    .filter-card .badge {
        font-size: 9px !important;
        padding: 1px 6px !important;
    }
    .date-filter {
        margin-top: 10px;
    }
    .date-filter input {
        width: 100px !important;
        font-size: 10px !important;
    }
}

/* Modal Styling */
.modal-header {
    border-radius: 3px 3px 0 0;
}
.modal-body {
    max-height: 500px;
    overflow-y: auto;
}

/* Change Table Styling */
#changes_modal_body table td {
    padding: 8px 12px;
}
.text-danger {
    color: #dd4b39 !important;
    font-weight: bold;
}
.text-success {
    color: #00a65a !important;
    font-weight: bold;
}

/* Date filter input styling */
.date-filter input[type="date"] {
    border: 1px solid #d2d6de;
    border-radius: 3px;
    background: #fff;
}
.date-filter input[type="date"]:focus {
    border-color: #3c8dbc;
    box-shadow: 0 0 0 1px #3c8dbc;
}
</style>