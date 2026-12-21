<?php
// Define PHP helper functions for status and priority classes
function get_priority_class($priority) {
    $classes = array(
        'low' => 'info',
        'medium' => 'warning',
        'high' => 'danger',
        'urgent' => 'danger'
    );
    return isset($classes[$priority]) ? $classes[$priority] : 'default';
}

function get_status_class($status) {
    $classes = array(
        'not_started' => 'info',
        'in_progress' => 'primary',
        'pending' => 'warning',
        'on_hold' => 'warning',
        'transferred' => 'warning',
        'handed_over' => 'info',
        'completed' => 'success'
    );
    return isset($classes[$status]) ? $classes[$status] : 'default';
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-users"></i> Assigned Tasks
            <small>Tasks I have assigned</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?= base_url('admin/task_management/dashboard'); ?>">Task Management</a></li>
            <li class="active">Assigned Tasks</li>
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

                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Tasks Assigned by Me</h3>
                        <div class="box-tools pull-right">
                            <?php if ($this->rbac->hasPrivilege('task_management', 'can_add')): ?>
                                <a href="<?= base_url('admin/task_management/create'); ?>" class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus"></i> Create Task
                                </a>
                            <?php endif; ?>
                            <a href="<?= base_url('admin/task_management/dashboard'); ?>" class="btn btn-default btn-sm">
                                <i class="fa fa-dashboard"></i> Dashboard
                            </a>
                        </div>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="tasksTable">
                            <thead>
                                <tr>
                                    <th>Task ID</th>
                                    <th>Title</th>
                                    <th>Assigned To</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                    <th>Deadline</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($tasks)): ?>
                                    <?php foreach ($tasks as $task): ?>
                                        <tr>
                                            <td><strong><?= html_escape($task['task_id']); ?></strong></td>
                                            <td>
                                                <a href="<?= base_url('admin/task_management/view/' . $task['id']); ?>">
                                                    <?= html_escape($task['task_title']); ?>
                                                </a>
                                            </td>
                                            <td><?= html_escape($task['assigned_to_name'] ?? 'N/A') . ' ' . html_escape($task['assigned_to_surname'] ?? ''); ?></td>
                                            <td>
                                                <span class="label label-<?= get_priority_class($task['priority']); ?>">
                                                    <?= ucfirst($task['priority']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="label label-<?= get_status_class($task['status']); ?>">
                                                    <?= ucfirst(str_replace('_', ' ', $task['status'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="progress progress-xs">
                                                    <div class="progress-bar progress-bar-<?= ($task['progress'] == 100) ? 'success' : 'primary'; ?>" 
                                                         style="width: <?= $task['progress']; ?>%;">
                                                        <?= $task['progress']; ?>%
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if (strtotime($task['deadline']) < time() && $task['status'] != 'completed'): ?>
                                                    <span class="text-danger">
                                                        <i class="fa fa-clock-o"></i> 
                                                        <?= date('d M Y', strtotime($task['deadline'])); ?>
                                                        <span class="label label-danger">Overdue</span>
                                                    </span>
                                                <?php else: ?>
                                                    <?= date('d M Y', strtotime($task['deadline'])); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-xs">
                                                    <a href="<?= base_url('admin/task_management/view/' . $task['id']); ?>" class="btn btn-info" title="View Task">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    <?php if ($this->rbac->hasPrivilege('task_management', 'can_edit')): ?>
                                                        <?php if ($task['status'] != 'completed'): ?>
                                                            <button type="button" class="btn btn-warning" title="Update Progress" onclick="updateProgress(<?= $task['id']; ?>)">
                                                                <i class="fa fa-percent"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-success" title="Quick Complete" onclick="quickComplete(<?= $task['id']; ?>)">
                                                                <i class="fa fa-check"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No tasks assigned by you</td>
                                    </tr>
                                <?php endif; ?>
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
    $('#tasksTable').DataTable({
        responsive: true,
        order: [[6, 'asc']],
        pageLength: 25,
        language: {
            search: "Search Tasks:",
            lengthMenu: "Show _MENU_ tasks per page",
            info: "Showing _START_ to _END_ of _TOTAL_ tasks",
            infoEmpty: "No tasks found",
            infoFiltered: "(filtered from _MAX_ total tasks)"
        }
    });
});

function updateProgress(taskId) {
    var progress = prompt('Enter progress (0-100 in 5% increments):\n\nCurrent progress will be updated.');
    if (progress !== null) {
        progress = parseInt(progress);
        if (!isNaN(progress) && progress >= 0 && progress <= 100 && progress % 5 === 0) {
            $.ajax({
                url: '<?= base_url('admin/task_management/update_progress/'); ?>' + taskId,
                type: 'POST',
                data: {progress: progress},
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        location.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('Failed to update progress. Please try again.');
                }
            });
        } else {
            alert('Please enter a valid progress value (0-100 in 5% increments).');
        }
    }
}

function quickComplete(taskId) {
    if (confirm('Mark this task as completed? This will set progress to 100%.')) {
        $.ajax({
            url: '<?= base_url('admin/task_management/update_progress/'); ?>' + taskId,
            type: 'POST',
            data: {progress: 100},
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Failed to complete task. Please try again.');
            }
        });
    }
}
</script>

<style>
/* Additional styling for better display */
.progress-xs {
    height: 12px;
    margin-bottom: 0;
}
.progress-xs .progress-bar {
    font-size: 10px;
    line-height: 12px;
}
.btn-group-xs > .btn {
    padding: 1px 5px;
    font-size: 11px;
    line-height: 1.4;
}
.table > tbody > tr > td {
    vertical-align: middle;
}
.text-danger {
    color: #dd4b39 !important;
}
.label-danger {
    background-color: #dd4b39 !important;
}
.box-tools .btn {
    margin-left: 5px;
}
</style>