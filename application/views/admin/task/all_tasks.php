<?php
$task_count = count($tasks);
$completed_count = 0;
$active_count = 0;
$overdue_count = 0;
$urgent_count = 0;

foreach ($tasks as $task) {
    $status = $task['status'] ?? 'not_started';
    $priority = $task['priority'] ?? 'medium';
    if ($status === 'completed') {
        $completed_count++;
    } else {
        $active_count++;
    }
    if ($priority === 'urgent') {
        $urgent_count++;
    }
    if (!empty($task['deadline']) && strtotime($task['deadline']) < time() && $status !== 'completed') {
        $overdue_count++;
    }
}
?>

<div class="content-wrapper task-page">
    <section class="content-header task-header">
        <div>
            <p class="task-eyebrow">TASK MANAGEMENT / OPERATIONS</p>
            <h1><i class="fa fa-layer-group"></i> All Tasks</h1>
            <p class="task-subtitle">A live view of work moving through your organisation.</p>
        </div>
        <div class="task-header-actions">
            <a href="<?= base_url('admin/task_management/dashboard'); ?>" class="btn btn-default task-button">
                <i class="fa fa-dashboard"></i> Dashboard
            </a>
            <?php if ($this->rbac->hasPrivilege('task_management', 'can_add')): ?>
                <a href="<?= base_url('admin/task_management/create'); ?>" class="btn btn-primary task-button">
                    <i class="fa fa-plus"></i> Create task
                </a>
            <?php endif; ?>
        </div>
    </section>

    <section class="content">
        <div class="task-summary-grid">
            <div class="task-summary task-summary-blue"><span class="task-summary-icon"><i class="fa fa-list"></i></span><span><strong><?= $task_count; ?></strong><small>Total tasks</small></span></div>
            <div class="task-summary task-summary-amber"><span class="task-summary-icon"><i class="fa fa-bolt"></i></span><span><strong><?= $active_count; ?></strong><small>Active work</small></span></div>
            <div class="task-summary task-summary-green"><span class="task-summary-icon"><i class="fa fa-check"></i></span><span><strong><?= $completed_count; ?></strong><small>Completed</small></span></div>
            <div class="task-summary task-summary-red"><span class="task-summary-icon"><i class="fa fa-clock-o"></i></span><span><strong><?= $overdue_count; ?></strong><small>Overdue</small></span></div>
        </div>

        <div class="task-panel">
            <div class="task-panel-heading">
                <div><h2>Work register</h2><p>Search, sort, and open any task to inspect its full history.</p></div>
                <span class="task-urgent"><i class="fa fa-flag"></i> <?= $urgent_count; ?> urgent</span>
            </div>
            <div class="task-table-wrap">
                <table class="table task-table" id="tasksTable">
                    <thead><tr><th>Task</th><th>Assigned To</th><th>Assigned By</th><th>Status</th><th>Priority</th><th>Progress</th><th>Deadline</th><th class="task-action-column">Action</th></tr></thead>
                    <tbody>
                    <?php if (!empty($tasks)): foreach ($tasks as $task):
                        $status = $task['status'] ?? 'not_started';
                        $priority = $task['priority'] ?? 'medium';
                        $progress = max(0, min(100, (int) ($task['progress'] ?? 0)));
                        $is_overdue = !empty($task['deadline']) && strtotime($task['deadline']) < time() && $status !== 'completed';
                    ?>
                        <tr>
                            <td><span class="task-id"><?= html_escape($task['task_id']); ?></span><a class="task-title" href="<?= base_url('admin/task_management/view/' . $task['id']); ?>"><?= html_escape($task['task_title']); ?></a></td>
                            <td><div class="task-person"><span class="task-avatar"><?= strtoupper(substr($task['assigned_to_name'] ?? '?', 0, 1)); ?></span><b><?= html_escape(trim(($task['assigned_to_name'] ?? 'N/A') . ' ' . ($task['assigned_to_surname'] ?? ''))); ?></b></div></td>
                            <td><div class="task-person"><span class="task-avatar"><?= strtoupper(substr($task['assigned_by_name'] ?? '?', 0, 1)); ?></span><b><?= html_escape(trim(($task['assigned_by_name'] ?? 'N/A') . ' ' . ($task['assigned_by_surname'] ?? ''))); ?></b></div></td>
                            <td><span class="task-status task-status-<?= html_escape($status); ?>"><i></i><?= ucfirst(str_replace('_', ' ', $status)); ?></span></td>
                            <td><span class="task-priority task-priority-<?= html_escape($priority); ?>"><?= ucfirst($priority); ?></span></td>
                            <td><div class="task-progress"><div><span><?= $progress; ?>%</span></div><div class="task-progress-track"><i style="width: <?= $progress; ?>%"></i></div></div></td>
                            <td class="<?= $is_overdue ? 'task-deadline-overdue' : ''; ?>"><?php if ($is_overdue): ?><i class="fa fa-clock-o"></i><?php endif; ?> <?= !empty($task['deadline']) ? date('d M Y', strtotime($task['deadline'])) : 'No deadline'; ?></td>
                            <td class="task-actions"><div class="task-action-buttons"><a href="<?= base_url('admin/task_management/view/' . $task['id']); ?>" title="View task"><i class="fa fa-eye"></i><span>View</span></a><a class="task-delete" href="<?= base_url('admin/task_management/delete/' . $task['id']); ?>" title="Delete task" onclick="return confirm('Delete this task?')"><i class="fa fa-trash"></i><span>Delete</span></a></div></td>
                        </tr>
                    <?php endforeach; else: ?><tr><td colspan="8" class="task-empty"><i class="fa fa-inbox"></i><strong>No tasks found</strong><span>There are no tasks matching this view yet.</span></td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<script>
$(function () {
    $('#tasksTable').DataTable({ responsive: true, order: [[5, 'asc']], pageLength: 25, language: { search: '', searchPlaceholder: 'Search tasks...' } });
});
</script>

<style>
.task-page { background: #f5f7fb; min-height: calc(100vh - 101px); color: #253047; }
.task-header { display: flex; justify-content: space-between; align-items: flex-end; padding: 28px 30px 18px; background: #fff; border-bottom: 1px solid #e7ebf2; }
.task-eyebrow { margin: 0 0 6px; color: #5470a5; font-size: 10px; font-weight: 700; letter-spacing: 1.5px; }
.task-header h1 { margin: 0; color: #18243a; font-size: 28px; font-weight: 700; }
.task-header h1 i { color: #3767d6; margin-right: 8px; }
.task-subtitle { margin: 7px 0 0; color: #7d8799; font-size: 13px; }.task-header-actions { display: flex; gap: 8px; }.task-button { border-radius: 4px; font-weight: 600; }
.task-page > .content { padding: 22px 30px 35px; }.task-summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }
.task-summary { display: flex; align-items: center; gap: 13px; padding: 17px 18px; background: #fff; border: 1px solid #e8ecf3; border-radius: 6px; box-shadow: 0 4px 14px rgba(31, 48, 82, .04); }.task-summary-icon { width: 38px; height: 38px; display: grid; place-items: center; border-radius: 5px; font-size: 16px; }.task-summary strong { display: block; color: #18243a; font-size: 23px; line-height: 22px; }.task-summary small { display: block; margin-top: 5px; color: #8791a3; font-size: 11px; }.task-summary-blue .task-summary-icon { color: #3767d6; background: #eaf0ff; }.task-summary-amber .task-summary-icon { color: #b87808; background: #fff4dc; }.task-summary-green .task-summary-icon { color: #23845a; background: #e4f6ed; }.task-summary-red .task-summary-icon { color: #c74a4a; background: #ffebeb; }
.task-panel { overflow: hidden; background: #fff; border: 1px solid #e5eaf2; border-radius: 6px; box-shadow: 0 5px 18px rgba(31, 48, 82, .05); }.task-panel-heading { display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid #edf0f5; }.task-panel-heading h2 { margin: 0; color: #1c2940; font-size: 17px; }.task-panel-heading p { margin: 5px 0 0; color: #8993a4; font-size: 12px; }.task-urgent { color: #c74a4a; font-size: 12px; font-weight: 600; }.task-table-wrap { padding: 0 10px 12px; }.task-table { margin: 0; font-size: 12px; }.task-table > thead > tr > th { padding: 14px 10px; border: 0; color: #8a94a6; font-size: 10px; font-weight: 700; letter-spacing: .7px; text-transform: uppercase; }.task-table > tbody > tr > td { padding: 14px 10px; border-top: 1px solid #f0f2f6; vertical-align: middle; }.task-id { display: block; color: #8b96a9; font-size: 10px; font-weight: 700; letter-spacing: .6px; }.task-title { display: block; max-width: 230px; margin-top: 4px; overflow: hidden; color: #263b68; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }.task-person { display: flex; align-items: center; gap: 8px; min-width: 145px; }.task-avatar { display: grid; flex: 0 0 27px; width: 27px; height: 27px; place-items: center; border-radius: 50%; color: #3767d6; background: #eaf0ff; font-size: 11px; font-weight: 700; }.task-person b, .task-person small { display: block; }.task-person b { color: #354158; font-size: 11px; }.task-person small { margin-top: 3px; color: #9aa3b2; font-size: 10px; }.task-status, .task-priority { display: inline-flex; align-items: center; gap: 5px; border-radius: 12px; padding: 5px 9px; font-size: 10px; font-weight: 700; white-space: nowrap; }.task-status i { width: 5px; height: 5px; border-radius: 50%; background: currentColor; }.task-status-not_started { color: #4d76c9; background: #edf2ff; }.task-status-in_progress { color: #3767d6; background: #eaf0ff; }.task-status-pending, .task-status-on_hold, .task-status-transferred { color: #a66d08; background: #fff4dc; }.task-status-completed { color: #23845a; background: #e5f6ed; }.task-status-handed_over { color: #59708e; background: #eef2f6; }.task-priority { color: #6d7788; background: #f0f2f5; }.task-priority-high, .task-priority-urgent { color: #c74a4a; background: #ffebeb; }.task-priority-medium { color: #a66d08; background: #fff4dc; }.task-progress { width: 90px; color: #677389; font-size: 10px; }.task-progress > div:first-child { display: flex; justify-content: flex-end; }.task-progress-track { height: 5px; margin-top: 5px; overflow: hidden; border-radius: 4px; background: #edf0f5; }.task-progress-track i { display: block; height: 100%; border-radius: 4px; background: #3767d6; }.task-deadline-overdue { color: #c74a4a; font-weight: 700; }.task-actions { white-space: nowrap; }.task-action-buttons { display: flex; align-items: center; gap: 6px; }.task-actions .task-action-buttons a { display: inline-flex; align-items: center; justify-content: center; width: auto; min-width: 62px; height: 28px; margin-left: 0; padding: 0 8px; gap: 5px; border-radius: 4px; color: #5470a5; background: #f0f3f8; font-size: 11px; font-weight: 600; line-height: 1; }.task-actions .task-action-buttons a:hover { color: #fff; background: #3767d6; }.task-actions .task-action-buttons .task-delete:hover { background: #c74a4a; }.task-empty { padding: 55px 10px !important; text-align: center; }.task-empty i, .task-empty strong, .task-empty span { display: block; }.task-empty i { margin-bottom: 12px; color: #aeb8c8; font-size: 28px; }.task-empty strong { color: #526077; }.task-empty span { margin-top: 5px; color: #9aa3b2; font-size: 11px; }
@media (max-width: 767px) { .task-header { display: block; padding: 20px 15px; }.task-header-actions { margin-top: 15px; }.task-page > .content { padding: 15px; }.task-summary-grid { grid-template-columns: repeat(2, 1fr); }.task-summary { padding: 13px; }.task-panel-heading { align-items: flex-start; }.task-urgent { margin-top: 3px; }.task-table-wrap { overflow-x: auto; }.task-table { min-width: 900px; } }
</style>