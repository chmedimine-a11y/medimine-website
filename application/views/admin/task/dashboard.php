<?php
// Define helper functions for status and priority classes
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

function get_priority_class($priority) {
    $classes = array(
        'low' => 'info',
        'medium' => 'warning',
        'high' => 'danger',
        'urgent' => 'danger'
    );
    return isset($classes[$priority]) ? $classes[$priority] : 'default';
}

// Get staff performance data
$staff_id = isset($staff_info['id']) ? $staff_info['id'] : 0;
$performance_data = array();
if ($staff_id > 0) {
    $perf_query = $this->db->where('staff_id', $staff_id)->get('staff_performance_points');
    $performance_data = $perf_query->row_array();
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-tasks"></i> Task Dashboard
            <small>Overview of all tasks</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Task Dashboard</li>
        </ol>
    </section>

    <section class="content">
        <!-- Welcome & Performance Card -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h3><i class="fa fa-user-circle"></i> Welcome Back, <?= isset($staff_info['name']) ? html_escape($staff_info['name'] . ' ' . $staff_info['surname']) : 'User'; ?>!</h3>
                                <p class="text-muted">Here's your task performance overview for today.</p>
                            </div>
                            <div class="col-md-6 text-right">
                                <?php if (!empty($performance_data)): ?>
                                    <div class="row">
                                        <div class="col-xs-4">
                                            <div class="info-box">
                                                <span class="info-box-icon bg-green"><i class="fa fa-star"></i></span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Rating</span>
                                                    <span class="info-box-number"><?= number_format($performance_data['average_rating'] ?? 0, 1); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xs-4">
                                            <div class="info-box">
                                                <span class="info-box-icon bg-aqua"><i class="fa fa-trophy"></i></span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Points</span>
                                                    <span class="info-box-number"><?= $performance_data['total_points'] ?? 0; ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xs-4">
                                            <div class="info-box">
                                                <span class="info-box-icon bg-yellow"><i class="fa fa-check-circle"></i></span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Completed</span>
                                                    <span class="info-box-number"><?= $performance_data['completed_tasks'] ?? 0; ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted">Start completing tasks to earn performance points!</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards - Flexbox Grid -->
        <div class="row">
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-aqua">
                    <div class="inner">
                        <h3><?= isset($statistics['total']) ? $statistics['total'] : 0; ?></h3>
                        <p>Total Tasks</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-tasks"></i>
                    </div>
                    <a href="<?= base_url('admin/task_management/all_tasks'); ?>" class="small-box-footer">
                        View All <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-yellow">
                    <div class="inner">
                        <h3><?= isset($statistics['pending']) ? $statistics['pending'] : 0; ?></h3>
                        <p>Pending Tasks</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-clock-o"></i>
                    </div>
                    <a href="<?= base_url('admin/task_management/search?status=pending'); ?>" class="small-box-footer">
                        View <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-green">
                    <div class="inner">
                        <h3><?= isset($statistics['completed']) ? $statistics['completed'] : 0; ?></h3>
                        <p>Completed</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <a href="<?= base_url('admin/task_management/search?status=completed'); ?>" class="small-box-footer">
                        View <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-red">
                    <div class="inner">
                        <h3><?= isset($statistics['overdue']) ? $statistics['overdue'] : 0; ?></h3>
                        <p>Overdue</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-exclamation-triangle"></i>
                    </div>
                    <a href="<?= base_url('admin/task_management/search?status=overdue'); ?>" class="small-box-footer">
                        View <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Second Row Statistics - Smaller Flexbox Cards -->
        <div class="row task-status-row">
            <div class="col-md-3 col-sm-6 col-xs-12 task-status-column">
                <a href="<?= base_url('admin/task_management/search?status=not_started'); ?>" class="dashboard-stat-link">
                <div class="info-box">
                    <span class="info-box-icon bg-blue"><i class="fa fa-hourglass-start"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Not Started</span>
                        <span class="info-box-number"><?= isset($statistics['not_started']) ? $statistics['not_started'] : 0; ?></span>
                    </div>
                </div>
                </a>
            </div>
            
            <div class="col-md-3 col-sm-6 col-xs-12 task-status-column">
                <a href="<?= base_url('admin/task_management/search?status=in_progress'); ?>" class="dashboard-stat-link">
                <div class="info-box">
                    <span class="info-box-icon bg-purple"><i class="fa fa-spinner"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">In Progress</span>
                        <span class="info-box-number"><?= isset($statistics['in_progress']) ? $statistics['in_progress'] : 0; ?></span>
                    </div>
                </div>
                </a>
            </div>
            
            <div class="col-md-3 col-sm-6 col-xs-12 task-status-column">
                <a href="<?= base_url('admin/task_management/search?status=transferred'); ?>" class="dashboard-stat-link">
                <div class="info-box">
                    <span class="info-box-icon bg-orange"><i class="fa fa-exchange"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Transferred</span>
                        <span class="info-box-number"><?= isset($statistics['transferred']) ? $statistics['transferred'] : 0; ?></span>
                    </div>
                </div>
                </a>
            </div>
            
            <div class="col-md-3 col-sm-6 col-xs-12 task-status-column">
                <a href="<?= base_url('admin/task_management/search?status=handed_over'); ?>" class="dashboard-stat-link">
                <div class="info-box">
                    <span class="info-box-icon bg-teal"><i class="fa fa-handshake-o"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Handed Over</span>
                        <span class="info-box-number"><?= isset($statistics['handed_over']) ? $statistics['handed_over'] : 0; ?></span>
                    </div>
                </div>
                </a>
            </div>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-list"></i> Task Register</h3>
                <div class="box-tools pull-right">
                    <?php if (!empty($is_task_manager)): ?>
                        <form method="get" action="<?= base_url('admin/task_management/dashboard'); ?>" class="form-inline">
                            <select name="task_view" class="form-control input-sm" onchange="this.form.submit()">
                                <option value="all" <?= $task_view === 'all' ? 'selected' : ''; ?>>All staff tasks</option>
                                <option value="mine" <?= $task_view === 'mine' ? 'selected' : ''; ?>>My tasks</option>
                                <option value="staff" <?= $task_view === 'staff' ? 'selected' : ''; ?>>Selected staff</option>
                            </select>
                            <?php if ($task_view === 'staff'): ?>
                                <select name="staff_id" class="form-control input-sm select2" data-placeholder="Search staff by name" onchange="this.form.submit()">
                                    <option value="">Choose staff</option>
                                    <?php foreach ($task_staff as $staff): ?>
                                        <option value="<?= $staff['id']; ?>" <?= (int) $selected_staff_id === (int) $staff['id'] ? 'selected' : ''; ?>>
                                            <?= html_escape(trim($staff['name'] . ' ' . $staff['surname'])); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped table-hover" id="dashboardTasksTable">
                    <thead>
                        <tr><th>Task</th><th>Assigned To</th><th>Assigned By</th><th>Status</th><th>Priority</th><th>Deadline</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($dashboard_tasks)): foreach ($dashboard_tasks as $task): ?>
                            <tr>
                                <td><a href="<?= base_url('admin/task_management/view/' . $task['id']); ?>"><?= html_escape($task['task_title']); ?></a><br><small><?= html_escape($task['task_id']); ?></small></td>
                                <td><?= html_escape(trim(($task['assigned_to_name'] ?? 'N/A') . ' ' . ($task['assigned_to_surname'] ?? ''))); ?></td>
                                <td><?= html_escape(trim(($task['assigned_by_name'] ?? 'N/A') . ' ' . ($task['assigned_by_surname'] ?? ''))); ?></td>
                                <td><span class="label label-<?= get_status_class($task['status']); ?>"><?= ucfirst(str_replace('_', ' ', $task['status'])); ?></span></td>
                                <td><span class="label label-<?= get_priority_class($task['priority']); ?>"><?= ucfirst($task['priority']); ?></span></td>
                                <td><?= !empty($task['deadline']) ? date('d M Y', strtotime($task['deadline'])) : 'No deadline'; ?></td>
                                <td><a href="<?= base_url('admin/task_management/view/' . $task['id']); ?>" class="btn btn-info btn-xs"><i class="fa fa-eye"></i> View / Update</a></td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="7" class="text-center text-muted">No tasks found for this filter.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Charts Row - Flex Layout -->
        <div class="row">
            <div class="col-md-7">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-pie-chart"></i> Task Status Distribution</h3>
                    </div>
                    <div class="box-body">
                        <canvas id="statusChart" style="height: 280px; width: 100%;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-bar-chart"></i> Department Tasks</h3>
                    </div>
                    <div class="box-body">
                        <canvas id="departmentChart" style="height: 280px; width: 100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent & Upcoming - Flex Grid -->
        <div class="row">
            <div class="col-md-6">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-list"></i> Recent Tasks</h3>
                        <div class="box-tools pull-right">
                            <a href="<?= base_url('admin/task_management/my_tasks'); ?>" class="btn btn-primary btn-sm">
                                <i class="fa fa-eye"></i> View All
                            </a>
                        </div>
                    </div>
                    <div class="box-body table-responsive" style="max-height: 350px; overflow-y: auto;">
                        <table class="table table-hover table-striped table-condensed">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                    <th>Deadline</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recent_tasks)): ?>
                                    <?php foreach ($recent_tasks as $task): ?>
                                        <tr>
                                            <td>
                                                <a href="<?= base_url('admin/task_management/view/' . $task['id']); ?>">
                                                    <?= html_escape($task['task_title']); ?>
                                                </a>
                                            </td>
                                            <td>
                                                <span class="label label-<?= get_status_class($task['status']); ?>">
                                                    <?= ucfirst(str_replace('_', ' ', $task['status'])); ?>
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
                                                        <?= date('d M', strtotime($task['deadline'])); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <?= date('d M', strtotime($task['deadline'])); ?>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            <i class="fa fa-info-circle"></i> No tasks found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="box box-danger">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-clock-o"></i> Upcoming Deadlines</h3>
                        <div class="box-tools pull-right">
                            <span class="label label-warning">Due Soon</span>
                        </div>
                    </div>
                    <div class="box-body table-responsive" style="max-height: 350px; overflow-y: auto;">
                        <table class="table table-hover table-striped table-condensed">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Priority</th>
                                    <th>Deadline</th>
                                    <th>Days Left</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($upcoming_deadlines)): ?>
                                    <?php foreach ($upcoming_deadlines as $task): ?>
                                        <?php 
                                            $days_left = round((strtotime($task['deadline']) - time()) / (60 * 60 * 24));
                                            $days_class = $days_left <= 2 ? 'text-danger' : ($days_left <= 5 ? 'text-warning' : 'text-success');
                                        ?>
                                        <tr>
                                            <td>
                                                <a href="<?= base_url('admin/task_management/view/' . $task['id']); ?>">
                                                    <?= html_escape($task['task_title']); ?>
                                                </a>
                                            </td>
                                            <td>
                                                <span class="label label-<?= get_priority_class($task['priority']); ?>">
                                                    <?= ucfirst($task['priority']); ?>
                                                </span>
                                            </td>
                                            <td><?= date('d M', strtotime($task['deadline'])); ?></td>
                                            <td class="<?= $days_class; ?>">
                                                <strong><?= $days_left; ?></strong>d
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            <i class="fa fa-info-circle"></i> No upcoming deadlines
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Overdue Tasks with Action -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-danger">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-exclamation-circle"></i> Overdue Tasks</h3>
                        <div class="box-tools pull-right">
                            <span class="label label-danger">Urgent Action Required</span>
                        </div>
                    </div>
                    <div class="box-body table-responsive" style="max-height: 250px; overflow-y: auto;">
                        <table class="table table-hover table-striped table-condensed">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Assigned To</th>
                                    <th>Priority</th>
                                    <th>Deadline</th>
                                    <th>Overdue</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($overdue_tasks)): ?>
                                    <?php foreach ($overdue_tasks as $task): ?>
                                        <tr class="danger">
                                            <td>
                                                <a href="<?= base_url('admin/task_management/view/' . $task['id']); ?>">
                                                    <?= html_escape($task['task_title']); ?>
                                                </a>
                                            </td>
                                            <td><?= isset($task['assigned_to_name']) ? html_escape($task['assigned_to_name']) : 'N/A'; ?></td>
                                            <td>
                                                <span class="label label-<?= get_priority_class($task['priority']); ?>">
                                                    <?= ucfirst($task['priority']); ?>
                                                </span>
                                            </td>
                                            <td><?= date('d M Y', strtotime($task['deadline'])); ?></td>
                                            <td>
                                                <span class="text-danger">
                                                    <strong><?= round((time() - strtotime($task['deadline'])) / (60 * 60 * 24)); ?></strong> days
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-xs">
                                                    <a href="<?= base_url('admin/task_management/view/' . $task['id']); ?>" class="btn btn-primary">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    <?php if ($task['status'] != 'completed'): ?>
                                                        <button class="btn btn-success" onclick="quickComplete(<?= $task['id']; ?>)">
                                                            <i class="fa fa-check"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            <i class="fa fa-check-circle text-success"></i> No overdue tasks! Great job!
                                        </td>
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

<!-- Charts JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(function () {
    $('.select2').select2({ width: '220px', placeholder: 'Search staff by name', allowClear: true });
});

$(document).ready(function() {
    // Status Chart
    var ctx1 = document.getElementById('statusChart').getContext('2d');
    var statusData = <?= json_encode($status_distribution); ?>;
    
    var statusLabels = statusData.map(function(item) {
        return item.status.replace('_', ' ').toUpperCase();
    });
    var statusCounts = statusData.map(function(item) {
        return parseInt(item.count);
    });
    
    var colors = {
        'not_started': '#3c8dbc',
        'in_progress': '#605ca8',
        'pending': '#f39c12',
        'on_hold': '#f39c12',
        'transferred': '#f39c12',
        'handed_over': '#00c0ef',
        'completed': '#00a65a'
    };
    
    var backgroundColors = statusData.map(function(item) {
        return colors[item.status] || '#777';
    });

    new Chart(ctx1, {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusCounts,
                backgroundColor: backgroundColors,
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 10,
                        usePointStyle: true,
                        font: {
                            size: 11
                        }
                    }
                }
            },
            cutout: '65%'
        }
    });

    // Department Chart
    var ctx2 = document.getElementById('departmentChart').getContext('2d');
    var deptData = <?= json_encode($department_distribution); ?>;
    
    var deptLabels = deptData.map(function(item) {
        return item.department_name || 'Unassigned';
    });
    var deptCounts = deptData.map(function(item) {
        return parseInt(item.task_count);
    });

    var deptColors = [
        '#3c8dbc', '#00a65a', '#f39c12', '#dd4b39', 
        '#605ca8', '#00c0ef', '#f012be', '#ff851b',
        '#39cccc', '#d2d6de'
    ];

    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: deptLabels,
            datasets: [{
                label: 'Tasks by Department',
                data: deptCounts,
                backgroundColor: deptColors.slice(0, deptLabels.length),
                borderColor: '#fff',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: {
                            size: 10
                        }
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 10
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});

function quickComplete(taskId) {
    if (confirm('Mark this task as completed?')) {
        $.ajax({
            url: '<?= base_url('admin/task_management/quick_complete/'); ?>' + taskId,
            type: 'POST',
            success: function(response) {
                location.reload();
            },
            error: function() {
                alert('Failed to complete task. Please try again.');
            }
        });
    }
}
</script>

<style>
/* Dashboard Styles - Professional & Clean */
.small-box {
    border-radius: 6px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    position: relative;
    display: block;
    margin-bottom: 20px;
    transition: all 0.3s ease;
}
.small-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.12);
}
.small-box .inner {
    padding: 12px 18px;
}
.small-box .icon {
    position: absolute;
    top: 10px;
    right: 10px;
    font-size: 45px;
    opacity: 0.2;
    transition: all 0.3s ease;
}
.small-box:hover .icon {
    opacity: 0.4;
    transform: scale(1.1);
}
.small-box .small-box-footer {
    background: rgba(0,0,0,0.08);
    color: #fff;
    display: block;
    padding: 6px 10px;
    text-align: center;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 13px;
}
.small-box .small-box-footer:hover {
    background: rgba(0,0,0,0.15);
    color: #fff;
}
.small-box .inner h3 {
    font-size: 34px;
    font-weight: 700;
    margin: 0 0 3px 0;
    white-space: nowrap;
}
.small-box .inner p {
    font-size: 15px;
    margin: 0;
    opacity: 0.9;
}

/* Info Box - Modern Flex Style */
.info-box {
    display: flex;
    align-items: stretch;
    min-height: 75px;
    background: #fff;
    border-radius: 6px;
    box-shadow: 0 1px 5px rgba(0,0,0,0.06);
    margin-bottom: 15px;
    transition: all 0.3s ease;
}
.info-box:hover {
    box-shadow: 0 2px 12px rgba(0,0,0,0.1);
    transform: translateY(-3px);
}
.info-box .info-box-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    min-height: 75px;
    font-size: 28px;
    color: #fff;
    border-radius: 6px 0 0 6px;
}
.info-box .info-box-content {
    flex: 1;
    padding: 10px 15px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.info-box .info-box-text {
    font-size: 12px;
    text-transform: uppercase;
    color: #777;
    font-weight: 600;
    letter-spacing: 0.5px;
}
.info-box .info-box-number {
    font-size: 22px;
    font-weight: 700;
    color: #333;
    line-height: 1.2;
}

/* Background Colors */
.bg-aqua { background: linear-gradient(135deg, #00c0ef 0%, #0097b3 100%) !important; color: #fff; }
.bg-yellow { background: linear-gradient(135deg, #f39c12 0%, #d68910 100%) !important; color: #fff; }
.bg-green { background: linear-gradient(135deg, #00a65a 0%, #007a42 100%) !important; color: #fff; }
.bg-red { background: linear-gradient(135deg, #dd4b39 0%, #b03a2a 100%) !important; color: #fff; }
.bg-blue { background: linear-gradient(135deg, #0073b7 0%, #005a8c 100%) !important; color: #fff; }
.bg-purple { background: linear-gradient(135deg, #605ca8 0%, #4a4782 100%) !important; color: #fff; }
.bg-orange { background: linear-gradient(135deg, #ff851b 0%, #e67e22 100%) !important; color: #fff; }
.bg-teal { background: linear-gradient(135deg, #39cccc 0%, #2ba6a6 100%) !important; color: #fff; }

/* Box Styles */
.box {
    border-radius: 6px;
    box-shadow: 0 1px 8px rgba(0,0,0,0.06);
    margin-bottom: 20px;
    border-top: 3px solid transparent;
}
.box-primary {
    border-top-color: #3c8dbc;
}
.box-danger {
    border-top-color: #dd4b39;
}
.box-header {
    padding: 12px 18px;
    border-bottom: 1px solid #f0f0f0;
}
.box-header .box-title {
    font-size: 16px;
    font-weight: 600;
}
.box-body {
    padding: 15px;
}
.box-footer {
    padding: 10px 15px;
    border-top: 1px solid #f0f0f0;
}

/* Progress Bar */
.progress-xs {
    height: 8px;
    margin: 4px 0;
    border-radius: 4px;
    background-color: #f0f0f0;
}
.progress-xs .progress-bar {
    border-radius: 4px;
    transition: width 0.6s ease;
}

/* Table Styles */
.table > tbody > tr > td {
    vertical-align: middle;
    padding: 6px 8px;
    font-size: 13px;
}
.table > thead > tr > th {
    background-color: #f8f8f8;
    border-bottom: 2px solid #e8e8e8;
    padding: 8px 8px;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    color: #555;
}
.table-hover > tbody > tr:hover {
    background-color: #f5f9ff;
}
.table-striped > tbody > tr:nth-of-type(odd) {
    background-color: #fbfbfb;
}
.table-condensed > tbody > tr > td {
    padding: 4px 6px;
}
.table-condensed > thead > tr > th {
    padding: 6px 6px;
}
.table > tbody > tr.danger {
    background-color: #fff5f5;
}
.table > tbody > tr.danger:hover {
    background-color: #ffeeee;
}

/* Label Styles */
.label {
    font-weight: 500;
    padding: 3px 8px;
    border-radius: 3px;
    font-size: 11px;
}
.label-info { background-color: #3c8dbc; }
.label-primary { background-color: #605ca8; }
.label-warning { background-color: #f39c12; }
.label-danger { background-color: #dd4b39; }
.label-success { background-color: #00a65a; }
.label-default { background-color: #999; }

/* Button Groups */
.btn-group-xs > .btn {
    padding: 2px 8px;
    font-size: 12px;
    border-radius: 3px;
}
.btn-group-xs > .btn:hover {
    transform: scale(1.05);
}

/* Scrollbar Styling */
.table-responsive::-webkit-scrollbar {
    width: 4px;
    height: 4px;
}
.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 2px;
}
.table-responsive::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 2px;
}
.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #aaa;
}

/* Responsive */
@media (max-width: 768px) {
    .small-box .inner h3 {
        font-size: 22px;
    }
    .small-box .icon {
        font-size: 30px;
        top: 5px;
        right: 5px;
    }
    .info-box .info-box-number {
        font-size: 18px;
    }
    .info-box .info-box-icon {
        width: 50px;
        font-size: 22px;
        min-height: 65px;
    }
}

/* Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.small-box, .info-box, .box {
    animation: fadeInUp 0.5s ease forwards;
}
.small-box:nth-child(2) { animation-delay: 0.1s; }
.small-box:nth-child(3) { animation-delay: 0.2s; }
.small-box:nth-child(4) { animation-delay: 0.3s; }
.task-status-row { display: flex; flex-wrap: wrap; margin-left: -7px; margin-right: -7px; }
.task-status-row .task-status-column { width: 25%; padding-left: 7px; padding-right: 7px; }
.dashboard-stat-link { display: block; color: inherit; text-decoration: none; }
.dashboard-stat-link:hover { color: inherit; text-decoration: none; }
.dashboard-stat-link .info-box { margin-bottom: 15px; }
@media (max-width: 991px) {
    .task-status-row .task-status-column { width: 50%; }
}
@media (max-width: 767px) {
    .task-status-row .task-status-column { width: 100%; }
}
</style>