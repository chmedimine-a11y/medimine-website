<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-gears"></i> Task Settings
            <small>Manage task assignment permissions</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?= base_url('admin/task_management/dashboard'); ?>">Task Management</a></li>
            <li class="active">Settings</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fa fa-check-circle"></i> <?= $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fa fa-exclamation-circle"></i> <?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="active"><a href="#assignment_permissions" data-toggle="tab"><i class="fa fa-shield"></i> Assignment Permissions</a></li>
                        <li><a href="#permission_list" data-toggle="tab"><i class="fa fa-list"></i> Permission List</a></li>
                    </ul>
                    <div class="tab-content">
                        <!-- Assignment Permissions Tab -->
                        <div class="tab-pane active" id="assignment_permissions">
                            <?php if (empty($staff_list)): ?>
                                <div class="alert alert-warning">
                                    <i class="fa fa-warning"></i> No staff found in the system. Please add staff first.
                                    <br><br>
                                    <a href="<?= base_url('admin/staff'); ?>" class="btn btn-warning btn-sm">
                                        <i class="fa fa-plus"></i> Add Staff
                                    </a>
                                </div>
                            <?php elseif (empty($roles)): ?>
                                <div class="alert alert-warning">
                                    <i class="fa fa-warning"></i> No roles found in the system. Please add roles first.
                                    <br><br>
                                    <a href="<?= base_url('admin/roles'); ?>" class="btn btn-warning btn-sm">
                                        <i class="fa fa-plus"></i> Add Roles
                                    </a>
                                </div>
                            <?php else: ?>
                                <form method="POST" action="<?= base_url('admin/task_management/settings'); ?>" id="permissionForm">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="staff_id">Select Staff <span class="text-danger">*</span></label>
                                                <select id="staff_id" name="staff_id" class="form-control select2" required>
                                                    <option value="">-- Select Staff --</option>
                                                    <?php foreach ($staff_list as $staff): ?>
                                                        <option value="<?= $staff['id']; ?>">
                                                            <?= html_escape($staff['name'] . ' ' . $staff['surname']); ?>
                                                            <?php if (!empty($staff['role_names'])): ?>
                                                                (<?= html_escape($staff['role_names']); ?>)
                                                            <?php else: ?>
                                                                (No Role)
                                                            <?php endif; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <p class="help-block">
                                                    <i class="fa fa-info-circle"></i> 
                                                    Select a staff member to configure which roles they can assign tasks to.
                                                    <br>
                                                    <strong>Note:</strong> The staff member's role will be auto-detected as the assigner role.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Selected Staff Details</label>
                                                <div id="selected_staff_display" class="well well-sm" style="margin-top: 5px; background-color: #f9f9f9; min-height: 80px; padding: 12px;">
                                                    <span class="text-muted">No staff selected</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="permission_container" style="display: none;">
                                        <div class="box box-primary">
                                            <div class="box-header with-border">
                                                <h3 class="box-title">
                                                    <i class="fa fa-shield"></i> 
                                                    Assignment Permissions for: 
                                                    <span id="staff_name_display" class="text-primary"></span>
                                                </h3>
                                                <div class="box-tools pull-right">
                                                    <button type="button" class="btn btn-success btn-sm" onclick="checkAll()">
                                                        <i class="fa fa-check-square-o"></i> Allow All
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="uncheckAll()">
                                                        <i class="fa fa-square-o"></i> Deny All
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="box-body">
                                                <div class="alert alert-info">
                                                    <i class="fa fa-info-circle"></i> 
                                                    <strong>Assigner Role(s):</strong> 
                                                    <span id="assigner_roles_display" class="text-primary"></span>
                                                    <br>
                                                    <small>Check the boxes below to allow this staff member to assign tasks to the corresponding roles.</small>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-striped table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 50%;">Assignee Role</th>
                                                                <th style="width: 50%;">Can Assign Tasks</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="permission_table_body">
                                                            <!-- Will be populated by JavaScript -->
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="box-footer">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="alert alert-info" style="margin-bottom: 0;">
                                                            <i class="fa fa-info-circle"></i> 
                                                            <strong>Tip:</strong> Check the box to allow this staff member to assign tasks to the target role.
                                                            <br>
                                                            <small>Staff members with the assigner role will be able to assign tasks to users with the target role.</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 text-right">
                                                        <button type="submit" class="btn btn-primary">
                                                            <i class="fa fa-save"></i> Save Permissions
                                                        </button>
                                                        <button type="reset" class="btn btn-default" onclick="resetForm()">
                                                            <i class="fa fa-refresh"></i> Reset
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>

                        <!-- Permission List Tab -->
                        <div class="tab-pane" id="permission_list">
                            <div class="box box-default">
                                <div class="box-header with-border">
                                    <h3 class="box-title"><i class="fa fa-list"></i> Existing Permissions</h3>
                                    <div class="box-tools pull-right">
                                        <button class="btn btn-danger btn-sm" onclick="deleteAllPermissions()">
                                            <i class="fa fa-trash"></i> Delete All
                                        </button>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <?php if (!empty($assignment_permissions)): ?>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-hover" id="permissionTable">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Staff (Assigner)</th>
                                                        <th>Assigner Role</th>
                                                        <th>Assignee Role</th>
                                                        <th>Can Assign</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $count = 1; ?>
                                                    <?php foreach ($assignment_permissions as $perm): ?>
                                                        <tr>
                                                            <td><?= $count++; ?></td>
                                                            <td>
                                                                <strong><?= html_escape($perm['staff_name'] . ' ' . $perm['staff_surname']); ?></strong>
                                                            </td>
                                                            <td><?= html_escape($perm['assigner_role_name']); ?></td>
                                                            <td><?= html_escape($perm['assignee_role_name']); ?></td>
                                                            <td>
                                                                <?php if ($perm['can_assign'] == 1): ?>
                                                                    <span class="label label-success"><i class="fa fa-check"></i> Allowed</span>
                                                                <?php else: ?>
                                                                    <span class="label label-danger"><i class="fa fa-times"></i> Denied</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <button class="btn btn-danger btn-xs" onclick="deletePermission(<?= $perm['id']; ?>)">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-info">
                                            <i class="fa fa-info-circle"></i> No permissions configured yet.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        placeholder: "Select a staff member",
        allowClear: true
    });

    // Load permissions when staff changes
    $('#staff_id').on('change', function() {
        var staffId = $(this).val();
        if (staffId) {
            loadPermissionsByStaff(staffId);
        } else {
            $('#permission_container').hide();
            $('#selected_staff_display').html('<span class="text-muted">No staff selected</span>');
        }
    });
});

var currentStaffId = 0;
var allRoles = <?= json_encode($roles); ?>;
var allPermissions = <?= json_encode($assignment_permissions); ?>;
var permissionsMatrix = <?= json_encode($permissions_matrix); ?>;

function loadPermissionsByStaff(staffId) {
    currentStaffId = staffId;
    
    // Show loading
    $('#selected_staff_display').html('<span class="text-muted"><i class="fa fa-spinner fa-spin"></i> Loading...</span>');
    $('#permission_container').show();
    
    // Get staff details
    var staffName = '';
    var staffRoles = [];
    var staffRoleIds = [];
    
    // Find staff in the list
    var staffSelect = $('#staff_id');
    var selectedOption = staffSelect.find('option:selected');
    staffName = selectedOption.text();
    
    // Get staff roles via AJAX
    $.ajax({
        url: '<?= base_url('admin/task_management/get_staff_roles'); ?>',
        type: 'POST',
        data: { staff_id: staffId },
        dataType: 'json',
        success: function(roles) {
            staffRoles = roles;
            staffRoleIds = roles.map(function(r) { return r.id; });
            
            // Update display
            var roleNames = roles.map(function(r) { return r.name; }).join(', ');
            var roleIds = roles.map(function(r) { return r.id; }).join(', ');
            
            $('#selected_staff_display').html(
                '<strong>' + staffName + '</strong><br>' +
                '<span class="text-muted">Role(s): </span><span class="text-primary">' + roleNames + '</span><br>' +
                '<span class="text-muted">Role ID(s): </span><span class="text-primary">' + roleIds + '</span>'
            );
            
            $('#staff_name_display').text(staffName);
            $('#assigner_roles_display').text(roleNames || 'No roles assigned');
            
            // Build permission table
            buildPermissionTable(staffId, staffRoleIds);
        },
        error: function() {
            $('#selected_staff_display').html('<span class="text-danger">Error loading staff roles</span>');
        }
    });
}

function buildPermissionTable(staffId, staffRoleIds) {
    var tbody = $('#permission_table_body');
    tbody.empty();
    
    if (staffRoleIds.length === 0) {
        tbody.html('<tr><td colspan="2" class="text-center text-danger">This staff has no roles assigned. Please assign a role first.</td></tr>');
        return;
    }
    
    // Get existing permissions for this staff
    var existingPerms = permissionsMatrix[staffId] || {};
    
    // Check if staff is superadmin
    var isSuperadmin = false;
    for (var i = 0; i < allRoles.length; i++) {
        if (staffRoleIds.indexOf(allRoles[i].id) !== -1 && allRoles[i].is_superadmin == 1) {
            isSuperadmin = true;
            break;
        }
    }
    
    // Loop through all roles as potential assignees
    for (var i = 0; i < allRoles.length; i++) {
        var assignee = allRoles[i];
        var checked = false;
        var assignerRoleId = staffRoleIds[0]; // Use first role as assigner role
        
        // Check if permission exists in matrix
        if (existingPerms[assignerRoleId] && existingPerms[assignerRoleId][assignee.id] !== undefined) {
            checked = existingPerms[assignerRoleId][assignee.id] == 1;
        }
        
        // If superadmin, always allow
        if (isSuperadmin) {
            checked = true;
        }
        
        var row = $('<tr></tr>');
        row.append('<td><strong>' + assignee.name + '</strong></td>');
        
        var checkboxHtml = '<div class="checkbox">';
        checkboxHtml += '<label>';
        checkboxHtml += '<input type="checkbox" ' + 
                       'name="permissions[' + assignerRoleId + '][' + assignee.id + ']" ' + 
                       'value="1" ' + 
                       (checked ? 'checked' : '') + 
                       (isSuperadmin ? ' disabled' : '') + 
                       ' class="permission-checkbox">';
        checkboxHtml += '<span class="permission-status ' + (checked ? 'text-success' : 'text-muted') + '">';
        checkboxHtml += checked ? '<i class="fa fa-check-circle"></i> Allowed' : '<i class="fa fa-times-circle"></i> Not Allowed';
        checkboxHtml += '</span>';
        checkboxHtml += '</label>';
        checkboxHtml += '</div>';
        
        if (isSuperadmin) {
            checkboxHtml += '<br><small class="text-muted"><i class="fa fa-star"></i> Superadmin - auto allowed</small>';
        }
        
        row.append('<td>' + checkboxHtml + '</td>');
        tbody.append(row);
    }
    
    // Add event listeners to new checkboxes
    $('.permission-checkbox').on('change', function() {
        var statusSpan = $(this).closest('label').find('.permission-status');
        if ($(this).is(':checked')) {
            statusSpan.html('<i class="fa fa-check-circle"></i> Allowed').removeClass('text-muted').addClass('text-success');
        } else {
            statusSpan.html('<i class="fa fa-times-circle"></i> Not Allowed').removeClass('text-success').addClass('text-muted');
        }
    });
}

function checkAll() {
    if (!currentStaffId) return;
    $('.permission-checkbox:not(:disabled)').prop('checked', true).trigger('change');
}

function uncheckAll() {
    if (!currentStaffId) return;
    $('.permission-checkbox:not(:disabled)').prop('checked', false).trigger('change');
}

function resetForm() {
    $('#staff_id').val('').trigger('change');
    $('#permission_container').hide();
    $('#selected_staff_display').html('<span class="text-muted">No staff selected</span>');
    $('#permission_table_body').empty();
}

function deletePermission(id) {
    if (!confirm('Are you sure you want to delete this permission?')) return;
    
    $.ajax({
        url: '<?= base_url('admin/task_management/delete_permission'); ?>',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function(response) {
            if (response.status == 'success') {
                location.reload();
            } else {
                alert('Error: ' + response.message);
            }
        },
        error: function() {
            alert('Error deleting permission');
        }
    });
}

function deleteAllPermissions() {
    if (!confirm('Are you sure you want to delete ALL permissions? This action cannot be undone.')) return;
    
    $.ajax({
        url: '<?= base_url('admin/task_management/delete_all_permissions'); ?>',
        type: 'POST',
        dataType: 'json',
        success: function(response) {
            if (response.status == 'success') {
                location.reload();
            } else {
                alert('Error: ' + response.message);
            }
        },
        error: function() {
            alert('Error deleting permissions');
        }
    });
}

// Load permissions on page load if staff is pre-selected
$(document).ready(function() {
    var initialStaff = $('#staff_id').val();
    if (initialStaff) {
        loadPermissionsByStaff(initialStaff);
    }
});
</script>

<style>
.select2-container--default .select2-selection--single {
    height: 34px;
    padding: 4px 12px;
}
.nav-tabs-custom {
    background: #fff;
    border-radius: 4px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
.nav-tabs-custom .nav-tabs {
    border-bottom: 1px solid #f4f4f4;
}
.nav-tabs-custom .nav-tabs > li.active > a {
    border-top-color: #3c8dbc;
}
.nav-tabs-custom .tab-content {
    padding: 20px;
}
.well-sm {
    background-color: #f9f9f9;
    border: 1px solid #e3e3e3;
    border-radius: 4px;
    box-shadow: inset 0 1px 1px rgba(0,0,0,.05);
    padding: 8px 12px;
    min-height: 34px;
}
.permission-status {
    margin-left: 5px;
    font-weight: normal;
}
.text-success {
    color: #00a65a;
}
.text-muted {
    color: #777;
}
.checkbox {
    margin: 0;
}
.checkbox label {
    display: flex;
    align-items: center;
    gap: 5px;
    cursor: pointer;
}
.table > tbody > tr > td {
    vertical-align: middle;
}
.help-block {
    color: #777;
    font-size: 12px;
    margin-top: 5px;
}
#permission_container .box {
    margin-top: 20px;
}
</style>