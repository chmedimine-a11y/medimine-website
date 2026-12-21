<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-plus"></i> Create New Task
            <small>Assign and manage tasks</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?= base_url('admin/task_management/dashboard'); ?>">Task Management</a></li>
            <li class="active">Create Task</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <?= $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Task Details</h3>
                        <div class="box-tools pull-right">
                            <a href="<?= base_url('admin/task_management/dashboard'); ?>" class="btn btn-default btn-sm">
                                <i class="fa fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>

                    <form action="<?= base_url('admin/task_management/create'); ?>" method="POST" enctype="multipart/form-data">
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="task_title">Task Title <span class="text-danger">*</span></label>
                                        <input type="text" name="task_title" id="task_title" class="form-control" 
                                               placeholder="Enter task title" value="<?= set_value('task_title'); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="task_description">Task Description <span class="text-danger">*</span></label>
                                        <textarea name="task_description" id="task_description" class="form-control" 
                                                  rows="4" placeholder="Enter task description" required><?= set_value('task_description'); ?></textarea>
                                    </div>

                                    <!-- Role Selection - Shows assignee roles you can assign to -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="role_id">Select Assignee Role <span class="text-danger">*</span></label>
                                                <select name="role_id" id="role_id" class="form-control select2" required>
                                                    <option value="">-- Select Role --</option>
                                                    <?php 
                                                    // Role Mapping থেকে ইউনিক Assignee Roles সংগ্রহ করা হচ্ছে
                                                    $assignee_roles_list = [];
                                                    if (!empty($role_mapping)) {
                                                        foreach ($role_mapping as $assigner_role_id => $assignee_roles) {
                                                            if (!empty($assignee_roles)) {
                                                                foreach ($assignee_roles as $assignee) {
                                                                    $assignee_roles_list[$assignee['id']] = $assignee;
                                                                }
                                                            }
                                                        }
                                                    } elseif (!empty($permitted_roles)) {
                                                        // Fallback logic for permitted roles
                                                        foreach ($permitted_roles as $role) {
                                                            $assignee_roles_list[$role['id']] = $role;
                                                        }
                                                    }
                                                    ?>

                                                    <?php if (!empty($assignee_roles_list)): ?>
                                                        <?php foreach ($assignee_roles_list as $role): ?>
                                                            <option value="<?= $role['id']; ?>" <?= (set_value('role_id') == $role['id']) ? 'selected' : ''; ?>>
                                                                <?= html_escape($role['name']); ?>
                                                                <?php if (!empty($role['staff_count'])): ?>
                                                                    (<?= $role['staff_count']; ?> staff)
                                                                <?php endif; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <option value="">No roles available to assign</option>
                                                    <?php endif; ?>
                                                </select>
                                                <small class="help-block">
                                                    <i class="fa fa-info-circle"></i> 
                                                    Select a role that you have permission to assign tasks to
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="assigned_to">Assign To Staff <span class="text-danger">*</span></label>
                                                <select name="assigned_to" id="assigned_to" class="form-control select2" required>
                                                    <option value="">-- Select Staff --</option>
                                                    <?php if (!empty($permitted_staff)): ?>
                                                        <?php foreach ($permitted_staff as $staff): ?>
                                                            <?php if (isset($staff['id'], $staff['is_active']) && (int) $staff['is_active'] === 1 && $staff['id'] != $staff_info['id']): ?>
                                                                <option value="<?= $staff['id']; ?>" <?= (set_value('assigned_to') == $staff['id']) ? 'selected' : ''; ?>>
                                                                    <?= html_escape($staff['name'] . ' ' . $staff['surname']); ?>
                                                                    <?php if (!empty($staff['role_name'])): ?>
                                                                        (<?= html_escape($staff['role_name']); ?>)
                                                                    <?php endif; ?>
                                                                </option>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                                <small class="help-block">
                                                    <i class="fa fa-info-circle"></i> 
                                                    Select a staff member with the selected role
                                                </small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="priority">Priority <span class="text-danger">*</span></label>
                                                <select name="priority" id="priority" class="form-control" required>
                                                    <option value="low" <?= (set_value('priority') == 'low') ? 'selected' : ''; ?>>Low</option>
                                                    <option value="medium" <?= (set_value('priority') == 'medium' || empty(set_value('priority'))) ? 'selected' : ''; ?>>Medium</option>
                                                    <option value="high" <?= (set_value('priority') == 'high') ? 'selected' : ''; ?>>High</option>
                                                    <option value="urgent" <?= (set_value('priority') == 'urgent') ? 'selected' : ''; ?>>Urgent</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="deadline">Deadline <span class="text-danger">*</span></label>
                                                <input type="datetime-local" name="deadline" id="deadline" class="form-control" 
                                                       value="<?= set_value('deadline'); ?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="estimated_hours">Estimated Hours</label>
                                                <input type="number" step="0.5" name="estimated_hours" id="estimated_hours" 
                                                       class="form-control" placeholder="0.00" value="<?= set_value('estimated_hours'); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="department_id">Department</label>
                                                <select name="department_id" id="department_id" class="form-control select2">
                                                    <option value="">-- Select Department --</option>
                                                    <?php if (!empty($departments)): ?>
                                                        <?php foreach ($departments as $dept): ?>
                                                            <option value="<?= $dept['id']; ?>" <?= (set_value('department_id') == $dept['id']) ? 'selected' : ''; ?>>
                                                                <?= html_escape($dept['department_name'] ?? $dept['department'] ?? ''); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="task_type">Task Type</label>
                                                <input type="text" name="task_type" id="task_type" class="form-control" 
                                                       placeholder="e.g., Development, Design, Testing" value="<?= set_value('task_type'); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="category">Category</label>
                                                <input type="text" name="category" id="category" class="form-control" 
                                                       placeholder="e.g., Frontend, Backend, UI/UX" value="<?= set_value('category'); ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Document Upload Section -->
                                    <div class="box box-solid box-info" style="margin-top: 20px;">
                                        <div class="box-header with-border">
                                            <h3 class="box-title"><i class="fa fa-paperclip"></i> Task Documents</h3>
                                            <div class="box-tools pull-right">
                                                <button type="button" class="btn btn-primary btn-sm" onclick="addDocumentRow()">
                                                    <i class="fa fa-plus"></i> Add Document
                                                </button>
                                            </div>
                                        </div>
                                        <div class="box-body">
                                            <div class="alert alert-info">
                                                <i class="fa fa-info-circle"></i> 
                                                <strong>Supported Formats:</strong> Images (jpg, jpeg, png, gif, bmp, svg), 
                                                Documents (pdf, doc, docx, xls, xlsx, ppt, pptx, txt), 
                                                Videos (mp4, avi, mov, wmv, flv, mkv), 
                                                Archives (zip, rar, 7z)
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover" id="document_table">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 40%;">Document File</th>
                                                            <th style="width: 40%;">Note / Description</th>
                                                            <th style="width: 20%;">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="document_body">
                                                        <tr id="document_row_1">
                                                            <td>
                                                                <input type="file" name="documents[]" class="form-control document-file" accept="*/*">
                                                                <small class="text-muted">Max size: 10MB</small>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="document_notes[]" class="form-control" placeholder="Enter note for this document">
                                                            </td>
                                                            <td class="text-center">
                                                                <button type="button" class="btn btn-danger btn-sm remove-document" onclick="removeDocumentRow(this)">
                                                                    <i class="fa fa-trash"></i> Remove
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div id="document_count_info" class="text-muted" style="font-size: 12px;">
                                                <i class="fa fa-info-circle"></i> 
                                                <span id="doc_count">1</span> document(s) added
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <!-- Your Information (Assigner) -->
                                    <div class="box box-solid box-info">
                                        <div class="box-header with-border">
                                            <h3 class="box-title"><i class="fa fa-user"></i> Your Information</h3>
                                        </div>
                                        <div class="box-body">
                                            <div class="form-group">
                                                <label>Your Name</label>
                                                <p class="form-control-static">
                                                    <strong><?= html_escape($staff_info['name'] ?? '') . ' ' . html_escape($staff_info['surname'] ?? ''); ?></strong>
                                                </p>
                                            </div>
                                            <div class="form-group">
                                                <label>Your Role(s) - <small class="text-muted">(Assigner)</small></label>
                                                <p class="form-control-static">
                                                    <?php if (!empty($my_roles)): ?>
                                                        <?php foreach ($my_roles as $role): ?>
                                                            <span class="label label-primary" style="margin: 2px; font-size: 12px;">
                                                                <i class="fa fa-id-badge"></i> <?= html_escape($role['name']); ?>
                                                            </span>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">No role assigned</span>
                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                            <div class="form-group">
                                                <label>Roles You Can Assign To - <small class="text-muted">(Assignee)</small></label>
                                                <p class="form-control-static">
                                                    <?php if (!empty($assignee_roles_list)): ?>
                                                        <?php foreach ($assignee_roles_list as $role): ?>
                                                            <span class="label label-success" style="margin: 2px; font-size: 12px;">
                                                                <i class="fa fa-check-circle"></i> <?= html_escape($role['name']); ?>
                                                            </span>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">No permissions to assign</span>
                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Task Status -->
                                    <div class="box box-solid box-default">
                                        <div class="box-header with-border">
                                            <h3 class="box-title"><i class="fa fa-info-circle"></i> Task Status</h3>
                                        </div>
                                        <div class="box-body">
                                            <div class="form-group">
                                                <label>Status</label>
                                                <p class="form-control-static">
                                                    <span class="label label-info">Not Started</span>
                                                </p>
                                            </div>
                                            <div class="form-group">
                                                <label>Progress</label>
                                                <p class="form-control-static">
                                                    <span class="label label-default">0%</span>
                                                </p>
                                            </div>
                                            <div class="form-group">
                                                <label>Task ID</label>
                                                <p class="form-control-static text-muted">
                                                    <i>Will be auto-generated</i>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">
                                <i class="fa fa-paper-plane"></i> Create Task
                            </button>
                            <a href="<?= base_url('admin/task_management/dashboard'); ?>" class="btn btn-default">
                                <i class="fa fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    // Initialize select2 with better styling
    $('.select2').select2({
        placeholder: "Select an option",
        allowClear: true,
        width: '100%'
    });

    // When role changes, load staff dynamically based on role
    $('#role_id').on('change', function() {
        var role_id = $(this).val();
        var staff_dropdown = $('#assigned_to');
        
        // Show loading state
        staff_dropdown.html('<option value="">Loading...</option>');
        staff_dropdown.prop('disabled', true);
        
        if (role_id) {
            // AJAX call to get staff by role
            $.ajax({
                url: '<?= base_url('admin/task_management/get_staff_by_role'); ?>',
                type: 'POST',
                data: { role_id: role_id },
                dataType: 'json',
                success: function(data) {
                    staff_dropdown.prop('disabled', false);
                    staff_dropdown.html('<option value="">-- Select Staff --</option>');
                    
                    if (data && data.length > 0) {
                        $.each(data, function(index, staff) {
                            var role_name = staff.role_name ? ' (' + staff.role_name + ')' : '';
                            staff_dropdown.append('<option value="' + staff.id + '">' + 
                                staff.name + ' ' + staff.surname + role_name + '</option>');
                        });
                    } else {
                        staff_dropdown.html('<option value="">No staff available for this role</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    console.error('Response:', xhr.responseText);
                    staff_dropdown.prop('disabled', false);
                    staff_dropdown.html('<option value="">Error loading staff</option>');
                }
            });
        } else {
            // If no role selected, load all permitted staff
            $.ajax({
                url: '<?= base_url('admin/task_management/get_staff_by_role'); ?>',
                type: 'POST',
                data: { role_id: '' },
                dataType: 'json',
                success: function(data) {
                    staff_dropdown.prop('disabled', false);
                    staff_dropdown.html('<option value="">-- Select Staff --</option>');
                    
                    if (data && data.length > 0) {
                        $.each(data, function(index, staff) {
                            var role_name = staff.role_name ? ' (' + staff.role_name + ')' : '';
                            staff_dropdown.append('<option value="' + staff.id + '">' + 
                                staff.name + ' ' + staff.surname + role_name + '</option>');
                        });
                    } else {
                        staff_dropdown.html('<option value="">No staff available</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    console.error('Response:', xhr.responseText);
                    staff_dropdown.prop('disabled', false);
                    staff_dropdown.html('<option value="">Error loading staff</option>');
                }
            });
        }
    });

    // Validate form before submit
    $('form').on('submit', function(e) {
        var role_id = $('#role_id').val();
        var assigned_to = $('#assigned_to').val();
        
        if (!role_id) {
            alert('Please select a role first');
            e.preventDefault();
            return false;
        }
        
        if (!assigned_to) {
            alert('Please select a staff member to assign the task');
            e.preventDefault();
            return false;
        }
        
        // Validate file sizes
        var valid = true;
        $('.document-file').each(function() {
            if (this.files && this.files[0]) {
                var fileSize = this.files[0].size / 1024 / 1024; // in MB
                if (fileSize > 10) {
                    alert('File size exceeds 10MB limit. Please compress or choose a smaller file.');
                    valid = false;
                    return false;
                }
            }
        });
        
        return valid;
    });
});

// Function to add a new document row
function addDocumentRow() {
    var rowCount = $('#document_body tr').length + 1;
    var newRow = `
        <tr id="document_row_${rowCount}">
            <td>
                <input type="file" name="documents[]" class="form-control document-file" accept="*/*">
                <small class="text-muted">Max size: 10MB</small>
            </td>
            <td>
                <input type="text" name="document_notes[]" class="form-control" placeholder="Enter note for this document">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm remove-document" onclick="removeDocumentRow(this)">
                    <i class="fa fa-trash"></i> Remove
                </button>
            </td>
        </tr>
    `;
    $('#document_body').append(newRow);
    updateDocumentCount();
}

// Function to remove a document row
function removeDocumentRow(button) {
    var rowCount = $('#document_body tr').length;
    if (rowCount > 1) {
        $(button).closest('tr').remove();
        updateDocumentCount();
    } else {
        alert('You must keep at least one document row. If you don\'t want to upload a document, you can leave it empty.');
    }
}

// Function to update document count
function updateDocumentCount() {
    var count = $('#document_body tr').length;
    $('#doc_count').text(count);
}
</script>

<style>
.select2-container--default .select2-selection--single {
    border-radius: 4px;
    border-color: #d2d6de;
    height: 34px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 34px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 34px;
}
.label {
    font-weight: 500;
    padding: 5px 10px;
}
.help-block {
    font-size: 11px;
    color: #777;
    margin-top: 3px;
}
.box-success .label-success {
    background-color: #28a745;
    color: #fff;
}
#document_table .form-control {
    border-radius: 3px;
}
#document_table .remove-document {
    border-radius: 3px;
}
#document_table td {
    vertical-align: middle;
}
.document-file {
    padding: 5px;
}
</style>