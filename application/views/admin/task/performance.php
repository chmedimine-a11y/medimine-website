<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-star"></i> Staff Performance
            <small>Task completion and rating overview</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?= base_url('admin/task_management/dashboard'); ?>">Task Management</a></li>
            <li class="active">Staff Performance</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Staff Performance Dashboard</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover" id="performanceTable">
                                        <thead>
                                            <tr>
                                                <th>Staff</th>
                                                <th>Role</th>
                                                <th>Completed Tasks</th>
                                                <th>On-Time Completion</th>
                                                <th>Total Points</th>
                                                <th>Average Rating</th>
                                                <th>Performance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($staff_performance)): ?>
                                                <?php foreach ($staff_performance as $staff): ?>
                                                    <tr>
                                                        <td>
                                                            <img src="<?= base_url($staff['image'] ? 'uploads/staff_images/' . $staff['image'] : 'assets/img/user.png'); ?>" 
                                                                 class="img-circle" style="width: 30px; height: 30px; margin-right: 5px;">
                                                            <?= html_escape($staff['name'] . ' ' . $staff['surname']); ?>
                                                        </td>
                                                        <td>
                                                            <?php 
                                                                $role = $this->db->select('roles.name')
                                                                    ->join('roles', 'roles.id = staff_roles.role_id')
                                                                    ->where('staff_roles.staff_id', $staff['staff_id'])
                                                                    ->get('staff_roles')
                                                                    ->row_array();
                                                                echo html_escape($role['name'] ?? 'N/A');
                                                            ?>
                                                        </td>
                                                        <td><?= $staff['completed_tasks'] ?? 0; ?></td>
                                                        <td><?= $staff['on_time_completion'] ?? 0; ?></td>
                                                        <td><?= $staff['total_points'] ?? 0; ?></td>
                                                        <td>
                                                            <?= number_format($staff['average_rating'] ?? 0, 1); ?> / 5
                                                        </td>
                                                        <td>
                                                            <?php 
                                                                $points = $staff['total_points'] ?? 0;
                                                                $class = $points >= 100 ? 'success' : ($points >= 50 ? 'warning' : 'danger');
                                                            ?>
                                                            <div class="progress progress-sm">
                                                                <div class="progress-bar progress-bar-<?= $class; ?>" 
                                                                     style="width: <?= min($points, 100); ?>%;">
                                                                    <?= $points; ?>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">No performance data available</td>
                                                </tr>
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

        <!-- Top Performers -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">Top Performers</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <?php if (!empty($top_performers)): ?>
                                <?php foreach ($top_performers as $index => $performer): ?>
                                    <div class="col-md-2 text-center">
                                        <div class="small-box bg-<?= $index < 3 ? 'success' : 'default'; ?>" style="padding: 15px;">
                                            <div class="inner">
                                                <img src="<?= base_url($performer['image'] ? 'uploads/staff_images/' . $performer['image'] : 'assets/img/user.png'); ?>" 
                                                     class="img-circle" style="width: 60px; height: 60px; margin-bottom: 10px;">
                                                <h4 style="font-size: 14px; margin: 0;">
                                                    <?= html_escape($performer['name'] . ' ' . $performer['surname']); ?>
                                                </h4>
                                                <p>
                                                    <span class="label label-<?= $index < 3 ? 'success' : 'default'; ?>">
                                                        Rank #<?= $index + 1; ?>
                                                    </span>
                                                </p>
                                                <p style="font-size: 12px;">
                                                    <i class="fa fa-tasks"></i> <?= $performer['completed_tasks']; ?> tasks
                                                    <br>
                                                    <i class="fa fa-star text-warning"></i> <?= number_format($performer['average_rating'] ?? 0, 1); ?>
                                                </p>
                                                <h3 style="margin: 5px 0;">
                                                    <?= $performer['total_points']; ?>
                                                    <small>pts</small>
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-md-12 text-center text-muted">No performers data available</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    $('#performanceTable').DataTable({
        responsive: true,
        order: [[4, 'desc']],
        pageLength: 25
    });
});
</script>