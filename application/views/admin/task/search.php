<?php
if (!function_exists('get_status_class')) {
    function get_status_class($status) {
        $classes = array(
            'not_started' => 'info',
            'in_progress' => 'primary',
            'pending' => 'warning',
            'on_hold' => 'warning',
            'transferred' => 'warning',
            'handed_over' => 'info',
            'completed' => 'success',
            'overdue' => 'danger'
        );

        return isset($classes[$status]) ? $classes[$status] : 'default';
    }
}

if (!function_exists('get_priority_class')) {
    function get_priority_class($priority) {
        $classes = array(
            'low' => 'info',
            'medium' => 'warning',
            'high' => 'danger',
            'urgent' => 'danger'
        );

        return isset($classes[$priority]) ? $classes[$priority] : 'default';
    }
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-search"></i> Search Tasks
            <small>Filter and find tasks</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?= base_url('admin/task_management/dashboard'); ?>">Task Management</a></li>
            <li class="active">Search</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Search Filters</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse">
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="box-body">
                        <form method="GET" action="<?= base_url('admin/task_management/search'); ?>" class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Search Term</label>
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="Task ID, Title, Description..." 
                                           value="<?= html_escape($filters['search'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Assigned To</label>
                                    <select name="assigned_to" class="form-control">
                                        <option value="">-- All --</option>
                                        <?php if (!empty($staff)): ?>
                                            <?php foreach ($staff as $s): ?>
                                                <option value="<?= $s['id']; ?>" <?= ($filters['assigned_to'] == $s['id']) ? 'selected' : ''; ?>>
                                                    <?= html_escape($s['name'] . ' ' . $s['surname']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">-- All --</option>
                                        <option value="not_started" <?= ($filters['status'] == 'not_started') ? 'selected' : ''; ?>>Not Started</option>
                                        <option value="in_progress" <?= ($filters['status'] == 'in_progress') ? 'selected' : ''; ?>>In Progress</option>
                                        <option value="pending" <?= ($filters['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                        <option value="on_hold" <?= ($filters['status'] == 'on_hold') ? 'selected' : ''; ?>>On Hold</option>
                                        <option value="transferred" <?= ($filters['status'] == 'transferred') ? 'selected' : ''; ?>>Transferred</option>
                                        <option value="handed_over" <?= ($filters['status'] == 'handed_over') ? 'selected' : ''; ?>>Handed Over</option>
                                        <option value="completed" <?= ($filters['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                                        <option value="overdue" <?= ($filters['status'] == 'overdue') ? 'selected' : ''; ?>>Overdue</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Priority</label>
                                    <select name="priority" class="form-control">
                                        <option value="">-- All --</option>
                                        <option value="low" <?= ($filters['priority'] == 'low') ? 'selected' : ''; ?>>Low</option>
                                        <option value="medium" <?= ($filters['priority'] == 'medium') ? 'selected' : ''; ?>>Medium</option>
                                        <option value="high" <?= ($filters['priority'] == 'high') ? 'selected' : ''; ?>>High</option>
                                        <option value="urgent" <?= ($filters['priority'] == 'urgent') ? 'selected' : ''; ?>>Urgent</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Progress</label>
                                    <select name="progress" class="form-control">
                                        <option value="">-- All --</option>
                                        <?php for ($i = 0; $i <= 100; $i += 10): ?>
                                            <option value="<?= $i; ?>" <?= ($filters['progress'] == $i) ? 'selected' : ''; ?>>
                                                <?= $i; ?>%
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Date From</label>
                                    <input type="date" name="date_from" class="form-control" 
                                           value="<?= html_escape($filters['date_from'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Date To</label>
                                    <input type="date" name="date_to" class="form-control" 
                                           value="<?= html_escape($filters['date_to'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fa fa-search"></i> Search
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <a href="<?= base_url('admin/task_management/search'); ?>" class="btn btn-default btn-block">
                                        <i class="fa fa-refresh"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Search Results</h3>
                        <div class="box-tools">
                            <span class="badge bg-primary"><?= count($tasks); ?> Tasks Found</span>
                        </div>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="tasksTable">
                            <thead>
                                <tr>
                                    <th>Task ID</th>
                                    <th>Title</th>
                                    <th>Assigned To</th>
                                    <th>Assigned By</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Progress</th>
                                    <th>Deadline</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($tasks)): ?>
                                    <?php foreach ($tasks as $task): ?>
                                        <?php $is_overdue = !empty($task['deadline']) && strtotime($task['deadline']) < time() && $task['status'] != 'completed'; ?>
                                        <tr>
                                            <td><strong><?= html_escape($task['task_id']); ?></strong></td>
                                            <td>
                                                <a href="<?= base_url('admin/task_management/view/' . $task['id']); ?>">
                                                <span class="label label-<?= $is_overdue ? 'danger' : get_status_class($task['status']); ?>">
                                                    <?= $is_overdue ? 'Overdue' : ucfirst(str_replace('_', ' ', $task['status'])); ?>
                                            </td>
                                            <td><?= html_escape($task['assigned_to_name'] ?? 'N/A') . ' ' . html_escape($task['assigned_to_surname'] ?? ''); ?></td>
                                            <td><?= html_escape($task['assigned_by_name'] ?? 'N/A') . ' ' . html_escape($task['assigned_by_surname'] ?? ''); ?></td>
                                            <td>
                                                <span class="label label-<?= get_status_class($task['status']); ?>">
                                                    <?= ucfirst(str_replace('_', ' ', $task['status'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="label label-<?= get_priority_class($task['priority']); ?>">
                                                    <?= ucfirst($task['priority']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="progress progress-xs">
                                                    <div class="progress-bar progress-bar-success" style="width: <?= $task['progress']; ?>%;">
                                                        <?= $task['progress']; ?>%
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if (strtotime($task['deadline']) < time() && $task['status'] != 'completed'): ?>
                                                    <span class="text-danger">
                                                        <i class="fa fa-clock-o"></i> 
                                                        <?= date('d M Y', strtotime($task['deadline'])); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <?= date('d M Y', strtotime($task['deadline'])); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('admin/task_management/view/' . $task['id']); ?>" class="btn btn-xs btn-info">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center">No tasks found matching your criteria</td>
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
        pageLength: 25
    });
});

function get_status_class(status) {
    var classes = {
        'not_started': 'info',
        'in_progress': 'primary',
        'pending': 'warning',
        'on_hold': 'warning',
        'transferred': 'warning',
        'handed_over': 'info',
        'completed': 'success'
    };
    return classes[status] || 'default';
}

function get_priority_class(priority) {
    var classes = {
        'low': 'info',
        'medium': 'warning',
        'high': 'danger',
        'urgent': 'danger'
    };
    return classes[priority] || 'default';
}
</script>