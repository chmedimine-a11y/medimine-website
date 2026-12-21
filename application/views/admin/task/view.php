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
            <i class="fa fa-file-text-o"></i> Task Details
            <small><?= html_escape($task['task_id']); ?></small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?= base_url('admin/task_management/dashboard'); ?>">Task Management</a></li>
            <li class="active">Task Details</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-8">
                <!-- Task Info -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?= html_escape($task['task_title']); ?></h3>
                        <div class="box-tools pull-right">
                            <a href="<?= base_url('admin/task_management/dashboard'); ?>" class="btn btn-default btn-sm">
                                <i class="fa fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong><i class="fa fa-user"></i> Assigned To:</strong>
                                <p class="text-muted">
                                    <?= html_escape($task['assigned_to_name'] ?? '') . ' ' . html_escape($task['assigned_to_surname'] ?? ''); ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <strong><i class="fa fa-user"></i> Assigned By:</strong>
                                <p class="text-muted">
                                    <?= html_escape($task['assigned_by_name'] ?? '') . ' ' . html_escape($task['assigned_by_surname'] ?? ''); ?>
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <strong><i class="fa fa-calendar"></i> Deadline:</strong>
                                <p class="text-muted">
                                    <?= date('d M Y H:i', strtotime($task['deadline'])); ?>
                                    <?php if (strtotime($task['deadline']) < time() && $task['status'] != 'completed'): ?>
                                        <span class="label label-danger">Overdue</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <strong><i class="fa fa-flag"></i> Priority:</strong>
                                <p>
                                    <span class="label label-<?= get_priority_class($task['priority']); ?>">
                                        <?= ucfirst($task['priority']); ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <strong><i class="fa fa-spinner"></i> Current Status:</strong>
                                <p>
                                    <span class="label label-<?= get_status_class($task['status']); ?>">
                                        <?= ucfirst(str_replace('_', ' ', $task['status'])); ?>
                                    </span>
                                    <?php if (!empty($current_status)): ?>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fa fa-user"></i> 
                                            Updated by: <?= html_escape($current_status['name'] ?? '') . ' ' . html_escape($current_status['surname'] ?? ''); ?>
                                            <br>
                                            <i class="fa fa-clock-o"></i> 
                                            <?= date('d M Y H:i', strtotime($current_status['created_at'])); ?>
                                        </small>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <strong><i class="fa fa-percent"></i> Progress:</strong>
                                <div class="progress progress-sm">
                                    <div class="progress-bar progress-bar-success" style="width: <?= $task['progress']; ?>%;">
                                        <?= $task['progress']; ?>%
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <strong><i class="fa fa-clock-o"></i> Estimated Hours:</strong>
                                <p class="text-muted"><?= $task['estimated_hours'] ?? 'N/A'; ?> hours</p>
                            </div>
                            <div class="col-md-6">
                                <strong><i class="fa fa-check-circle"></i> Completed:</strong>
                                <p class="text-muted">
                                    <?= $task['completed_date'] ? date('d M Y H:i', strtotime($task['completed_date'])) : 'Not completed yet'; ?>
                                </p>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <strong><i class="fa fa-align-left"></i> Description:</strong>
                                <p class="text-muted"><?= nl2br(html_escape($task['task_description'])); ?></p>
                            </div>
                        </div>

                        <?php if ($task['task_type'] || $task['category'] || $task['role_id'] || $task['department_id']): ?>
                            <div class="row">
                                <div class="col-md-12">
                                    <strong><i class="fa fa-tags"></i> Details:</strong>
                                    <div class="row" style="margin-top: 5px;">
                                        <?php if ($task['task_type']): ?>
                                            <div class="col-md-3">
                                                <span class="label label-info"><?= html_escape($task['task_type']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($task['category']): ?>
                                            <div class="col-md-3">
                                                <span class="label label-primary"><?= html_escape($task['category']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Status History -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-history"></i> Status History</h3>
                    </div>
                    <div class="box-body">
                        <?php if (!empty($status_history)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Status</th>
                                            <th>Action By</th>
                                            <th>Date & Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $count = 1; ?>
                                        <?php foreach ($status_history as $sh): ?>
                                            <tr>
                                                <td><?= $count++; ?></td>
                                                <td>
                                                    <span class="label label-<?= get_status_class($sh['status']); ?>">
                                                        <?= ucfirst(str_replace('_', ' ', $sh['status'])); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?= html_escape($sh['name'] ?? '') . ' ' . html_escape($sh['surname'] ?? ''); ?>
                                                    <?php if (empty($sh['name'])): ?>
                                                        <span class="text-muted">System</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= date('d M Y H:i', strtotime($sh['created_at'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info text-center">
                                <i class="fa fa-info-circle"></i> No status history available.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Documents Section -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-paperclip"></i> Task Documents</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#uploadDocumentModal">
                                <i class="fa fa-upload"></i> Upload Document
                            </button>
                        </div>
                    </div>
                    <div class="box-body">
                        <?php 
                        // Get documents for this task
                        $documents_query = $this->db
                            ->select('task_documents.*, staff.name, staff.surname')
                            ->join('staff', 'staff.id = task_documents.uploaded_by', 'left')
                            ->where('task_documents.task_id', $task['id'])
                            ->order_by('task_documents.created_at', 'DESC')
                            ->get('task_documents');
                        $documents = ($documents_query) ? $documents_query->result_array() : array();
                        ?>
                        
                        <?php if (!empty($documents)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover" id="documents_table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>File Name</th>
                                            <th>Type</th>
                                            <th>Note</th>
                                            <th>Uploaded By</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $count = 1; ?>
                                        <?php foreach ($documents as $doc): ?>
                                            <tr>
                                                <td><?= $count++; ?></td>
                                                <td>
                                                    <?php 
                                                    $file_name = basename($doc['documents']);
                                                    $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                                                    $icon_class = 'fa-file-o';
                                                    
                                                    // Set icon based on file type
                                                    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp'];
                                                    $doc_extensions = ['pdf', 'doc', 'docx', 'txt', 'rtf'];
                                                    $excel_extensions = ['xls', 'xlsx', 'csv'];
                                                    $ppt_extensions = ['ppt', 'pptx'];
                                                    $video_extensions = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv', 'webm'];
                                                    $archive_extensions = ['zip', 'rar', '7z', 'tar', 'gz'];
                                                    
                                                    if (in_array($file_extension, $image_extensions)) {
                                                        $icon_class = 'fa-file-image-o';
                                                    } elseif (in_array($file_extension, $doc_extensions)) {
                                                        $icon_class = 'fa-file-pdf-o';
                                                    } elseif (in_array($file_extension, $excel_extensions)) {
                                                        $icon_class = 'fa-file-excel-o';
                                                    } elseif (in_array($file_extension, $ppt_extensions)) {
                                                        $icon_class = 'fa-file-powerpoint-o';
                                                    } elseif (in_array($file_extension, $video_extensions)) {
                                                        $icon_class = 'fa-file-video-o';
                                                    } elseif (in_array($file_extension, $archive_extensions)) {
                                                        $icon_class = 'fa-file-archive-o';
                                                    }
                                                    ?>
                                                    <i class="fa <?= $icon_class; ?>"></i>
                                                    <?= html_escape($file_name); ?>
                                                </td>
                                                <td>
                                                    <span class="label label-info" style="text-transform: uppercase;">
                                                        <?= html_escape($file_extension); ?>
                                                    </span>
                                                </td>
                                                <td><?= html_escape($doc['note'] ?? ''); ?></td>
                                                <td>
                                                    <?= html_escape($doc['name'] ?? '') . ' ' . html_escape($doc['surname'] ?? ''); ?>
                                                </td>
                                                <td><?= date('d M Y H:i', strtotime($doc['created_at'])); ?></td>
                                                <td>
                                                    <a href="<?= base_url($doc['documents']); ?>" target="_blank" class="btn btn-primary btn-xs" title="View Document">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    <a href="<?= base_url($doc['documents']); ?>" download class="btn btn-success btn-xs" title="Download Document">
                                                        <i class="fa fa-download"></i>
                                                    </a>
                                                    <?php if ($this->rbac->hasPrivilege('task_management', 'can_delete')): ?>
                                                        <button class="btn btn-danger btn-xs" onclick="deleteDocument(<?= $doc['id']; ?>)" title="Delete Document">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-muted" style="font-size: 12px;">
                                <i class="fa fa-info-circle"></i> 
                                <strong><?= count($documents); ?></strong> document(s) attached to this task
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info text-center">
                                <i class="fa fa-info-circle"></i> 
                                No documents attached to this task yet.
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="box-footer text-center">
                        <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#uploadDocumentModal">
                            <i class="fa fa-upload"></i> Upload New Document
                        </button>
                    </div>
                </div>

                <!-- Update Status - Anyone assigned to task or admin can update -->
                <?php if (($is_assigned || $is_admin) && $task['status'] != 'completed'): ?>
                    <div class="box box-success">
                        <div class="box-header with-border">
                            <h3 class="box-title">Update Task Status</h3>
                            <small class="text-muted">(You are assigned to this task)</small>
                        </div>
                        <div class="box-body">
                            <form action="<?= base_url('admin/task_management/update_status/' . $task['id']); ?>" method="POST" class="row">
                                <div class="col-md-4">
                                    <select name="status" class="form-control">
                                        <option value="not_started" <?= ($task['status'] == 'not_started') ? 'selected' : ''; ?>>Not Started</option>
                                        <option value="in_progress" <?= ($task['status'] == 'in_progress') ? 'selected' : ''; ?>>In Progress</option>
                                        <option value="pending" <?= ($task['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                        <option value="on_hold" <?= ($task['status'] == 'on_hold') ? 'selected' : ''; ?>>On Hold</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select name="progress" class="form-control">
                                        <?php for ($i = 0; $i <= 100; $i += 5): ?>
                                            <option value="<?= $i; ?>" <?= ($task['progress'] == $i) ? 'selected' : ''; ?>>
                                                <?= $i; ?>%
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-success btn-block">
                                        <i class="fa fa-save"></i> Update Status
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Transfer/Handover - Only Admin -->
                <?php if ($is_admin && $task['status'] != 'completed'): ?>
                    <div class="box box-warning">
                        <div class="box-header with-border">
                            <h3 class="box-title">Transfer / Handover Task</h3>
                        </div>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <form action="<?= base_url('admin/task_management/transfer/' . $task['id']); ?>" method="POST">
                                        <div class="form-group">
                                            <label>Transfer To:</label>
                                            <select name="new_assignee" class="form-control" required>
                                                <option value="">-- Select Staff --</option>
                                                <?php if (!empty($staff)): ?>
                                                    <?php foreach ($staff as $s): ?>
                                                        <option value="<?= $s['id']; ?>">
                                                            <?= html_escape($s['name'] . ' ' . $s['surname']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Reason:</label>
                                            <input type="text" name="reason" class="form-control" placeholder="Reason for transfer" required>
                                        </div>
                                        <button type="submit" class="btn btn-warning">
                                            <i class="fa fa-exchange"></i> Transfer Task
                                        </button>
                                    </form>
                                </div>
                                <div class="col-md-6">
                                    <form action="<?= base_url('admin/task_management/handover/' . $task['id']); ?>" method="POST">
                                        <div class="form-group">
                                            <label>Handover To:</label>
                                            <select name="new_assignee" class="form-control" required>
                                                <option value="">-- Select Staff --</option>
                                                <?php if (!empty($staff)): ?>
                                                    <?php foreach ($staff as $s): ?>
                                                        <option value="<?= $s['id']; ?>">
                                                            <?= html_escape($s['name'] . ' ' . $s['surname']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Reason:</label>
                                            <input type="text" name="reason" class="form-control" placeholder="Reason for handover" required>
                                        </div>
                                        <button type="submit" class="btn btn-info">
                                            <i class="fa fa-handshake-o"></i> Handover Task
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Task Messages -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Task Messages / Issues</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#sendMessageModal">
                                <i class="fa fa-paper-plane"></i> Send Message / Issue
                            </button>
                        </div>
                    </div>
                    <div class="box-body">
                        <!-- Message List -->
                        <?php if (!empty($messages)): ?>
                            <?php foreach ($messages as $msg): ?>
                                <div class="direct-chat-msg <?= ($msg['staff_id'] == $this->session->userdata('hospitaladmin')['id']) ? 'right' : ''; ?>">
                                    <div class="direct-chat-info clearfix">
                                        <span class="direct-chat-name <?= ($msg['staff_id'] == $this->session->userdata('hospitaladmin')['id']) ? 'pull-right' : 'pull-left'; ?>">
                                            <?= html_escape($msg['name'] . ' ' . $msg['surname']); ?>
                                        </span>
                                        <span class="direct-chat-timestamp <?= ($msg['staff_id'] == $this->session->userdata('hospitaladmin')['id']) ? 'pull-left' : 'pull-right'; ?>">
                                            <?= date('d M Y H:i', strtotime($msg['created_at'])); ?>
                                            <?php if ($msg['is_issue']): ?>
                                                <span class="label label-danger">Issue</span>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <div class="direct-chat-img">
                                        <img src="<?= base_url($msg['image'] ? 'uploads/staff_images/' . $msg['image'] : 'assets/img/user.png'); ?>" 
                                             class="img-circle" alt="User Image">
                                    </div>
                                    <div class="direct-chat-text">
                                        <?= nl2br(html_escape($msg['message'])); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center">No messages yet</p>
                        <?php endif; ?>
                    </div>
                    <div class="box-footer text-center">
                        <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#sendMessageModal">
                            <i class="fa fa-paper-plane"></i> Add New Message or Issue
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Quick Actions -->
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">Quick Actions</h3>
                    </div>
                    <div class="box-body">
                        <?php if (($is_assigned || $is_admin) && $task['status'] != 'completed'): ?>
                            <button type="button" class="btn btn-success btn-block btn-sm" onclick="quickComplete(<?= $task['id']; ?>)">
                                <i class="fa fa-check-circle"></i> Mark as Complete
                            </button>
                        <?php endif; ?>
                        <button type="button" class="btn btn-primary btn-block btn-sm" data-toggle="modal" data-target="#uploadDocumentModal">
                            <i class="fa fa-upload"></i> Upload Document
                        </button>
                        <?php if ($is_admin): ?>
                            <button type="button" class="btn btn-danger btn-block btn-sm" onclick="deleteTask(<?= $task['id']; ?>)">
                                <i class="fa fa-trash"></i> Delete Task
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Assigned Staff Info -->
                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-users"></i> Task Assignment</h3>
                    </div>
                    <div class="box-body">
                        <div class="form-group">
                            <label>Assigned By:</label>
                            <p class="form-control-static">
                                <strong><?= html_escape($task['assigned_by_name'] ?? '') . ' ' . html_escape($task['assigned_by_surname'] ?? ''); ?></strong>
                            </p>
                        </div>
                        <div class="form-group">
                            <label>Assigned To:</label>
                            <p class="form-control-static">
                                <strong><?= html_escape($task['assigned_to_name'] ?? '') . ' ' . html_escape($task['assigned_to_surname'] ?? ''); ?></strong>
                                <?php if ($is_assigned): ?>
                                    <span class="label label-success"><i class="fa fa-check"></i> You</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="form-group">
                            <label>Current Status Updated By:</label>
                            <p class="form-control-static">
                                <?php if (!empty($current_status)): ?>
                                    <strong><?= html_escape($current_status['name'] ?? '') . ' ' . html_escape($current_status['surname'] ?? ''); ?></strong>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fa fa-clock-o"></i> <?= date('d M Y H:i', strtotime($current_status['created_at'])); ?>
                                    </small>
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Rating Section -->
                <?php if ($is_admin && $task['status'] == 'completed' && empty($rating)): ?>
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Rate Staff Performance</h3>
                        </div>
                        <div class="box-body">
                            <form action="<?= base_url('admin/task_management/add_rating/' . $task['id']); ?>" method="POST">
                                <div class="form-group">
                                    <label>Overall Rating (1-5):</label>
                                    <select name="rating" class="form-control" required>
                                        <option value="">Select Rating</option>
                                        <option value="1">1 - Poor</option>
                                        <option value="2">2 - Below Average</option>
                                        <option value="3">3 - Average</option>
                                        <option value="4">4 - Good</option>
                                        <option value="5">5 - Excellent</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Quality Score:</label>
                                    <select name="quality_score" class="form-control">
                                        <option value="">Select</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Punctuality Score:</label>
                                    <select name="punctuality_score" class="form-control">
                                        <option value="">Select</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Deadline Adherence:</label>
                                    <select name="deadline_adherence_score" class="form-control">
                                        <option value="">Select</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Feedback:</label>
                                    <textarea name="feedback" class="form-control" rows="2" placeholder="Add feedback..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fa fa-star"></i> Submit Rating
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($rating)): ?>
                    <div class="box box-success">
                        <div class="box-header with-border">
                            <h3 class="box-title">Task Rating</h3>
                        </div>
                        <div class="box-body text-center">
                            <h2><?= $rating['rating']; ?> <small>/ 5</small></h2>
                            <div class="star-rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fa <?= ($i <= round($rating['rating'])) ? 'fa-star text-warning' : 'fa-star-o'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <?php if ($rating['feedback']): ?>
                                <p class="text-muted" style="margin-top: 10px;"><?= nl2br(html_escape($rating['feedback'])); ?></p>
                            <?php endif; ?>
                            <small class="text-muted">
                                Rated by: <?php 
                                    $rated_by = $this->db->select('name, surname')->where('id', $rating['rated_by'])->get('staff')->row_array();
                                    echo html_escape($rated_by['name'] ?? '') . ' ' . html_escape($rated_by['surname'] ?? '');
                                ?>
                                on <?= date('d M Y', strtotime($rating['created_at'])); ?>
                            </small>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Task History -->
                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title">Activity History</h3>
                    </div>
                    <div class="box-body" style="max-height: 300px; overflow-y: auto;">
                        <ul class="timeline timeline-inverse">
                            <?php if (!empty($history)): ?>
                                <?php foreach ($history as $h): ?>
                                    <li>
                                        <i class="fa fa-clock-o bg-gray"></i>
                                        <div class="timeline-item">
                                            <span class="time">
                                                <i class="fa fa-clock-o"></i> <?= date('d M Y H:i', strtotime($h['created_at'])); ?>
                                            </span>
                                            <h3 class="timeline-header">
                                                <?= html_escape($h['name'] . ' ' . $h['surname']); ?>
                                            </h3>
                                            <div class="timeline-body">
                                                <?= nl2br(html_escape($h['action_description'])); ?>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="text-center text-muted">No activity yet</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Upload Document Modal -->
<div class="modal fade" id="uploadDocumentModal" tabindex="-1" role="dialog" aria-labelledby="uploadDocumentModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="<?= base_url('admin/task_management/upload_document/' . $task['id']); ?>" method="POST" enctype="multipart/form-data" id="uploadDocumentForm">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="uploadDocumentModalLabel"><i class="fa fa-upload"></i> Upload Document</h4>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> 
                        <strong>Supported Formats:</strong> All file types are supported
                        <br>
                        <strong>Max file size:</strong> 10MB per file
                    </div>
                    
                    <div class="form-group">
                        <label for="document_files">Select Files <span class="text-danger">*</span></label>
                        <input type="file" name="documents[]" id="document_files" class="form-control" multiple accept="*/*" required>
                        <small class="text-muted">You can select multiple files at once</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="document_note">Note / Description</label>
                        <textarea name="note" id="document_note" class="form-control" rows="2" placeholder="Enter a note or description for these documents..."></textarea>
                    </div>
                    
                    <div id="file_list" style="display: none; margin-top: 15px;">
                        <div class="box box-solid box-info">
                            <div class="box-header with-border">
                                <h4 class="box-title"><i class="fa fa-files-o"></i> Selected Files</h4>
                            </div>
                            <div class="box-body" id="selected_files_list">
                                <!-- File list will be populated here -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-upload"></i> Upload Documents
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Send Message / Issue Popup Modal -->
<div class="modal fade" id="sendMessageModal" tabindex="-1" role="dialog" aria-labelledby="sendMessageModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?= base_url('admin/task_management/add_message/' . $task['id']); ?>" method="POST">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="sendMessageModalLabel"><i class="fa fa-envelope-o"></i> Send Message / Issue</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="modal-message-input">Message</label>
                        <textarea id="modal-message-input" name="message" class="form-control" rows="4" placeholder="Type your message here..." required></textarea>
                    </div>
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" name="is_issue" value="1"> <strong>Mark as Issue</strong>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-send"></i> Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize DataTable for documents if present
    if ($('#documents_table').length) {
        $('#documents_table').DataTable({
            "pageLength": 10,
            "ordering": true,
            "searching": true,
            "language": {
                "search": "Search documents:",
                "lengthMenu": "Show _MENU_ documents per page",
                "info": "Showing _START_ to _END_ of _TOTAL_ documents"
            }
        });
    }

    // Show selected files list when files are selected
    $('#document_files').on('change', function() {
        var files = $(this)[0].files;
        var fileList = $('#selected_files_list');
        var fileContainer = $('#file_list');
        
        fileList.empty();
        
        if (files.length > 0) {
            fileContainer.show();
            var validFiles = 0;
            var invalidFiles = 0;
            
            for (var i = 0; i < files.length; i++) {
                var file = files[i];
                var fileSize = file.size / 1024 / 1024; // MB
                var fileExtension = file.name.split('.').pop().toLowerCase();
                
                // Check file size (10MB max)
                var isSizeValid = fileSize <= 10;
                
                if (isSizeValid) {
                    validFiles++;
                    var iconClass = 'fa-file-o';
                    
                    // Set icon based on file type
                    if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp'].indexOf(fileExtension) !== -1) {
                        iconClass = 'fa-file-image-o';
                    } else if (['pdf', 'doc', 'docx', 'txt', 'rtf'].indexOf(fileExtension) !== -1) {
                        iconClass = 'fa-file-pdf-o';
                    } else if (['xls', 'xlsx', 'csv'].indexOf(fileExtension) !== -1) {
                        iconClass = 'fa-file-excel-o';
                    } else if (['ppt', 'pptx'].indexOf(fileExtension) !== -1) {
                        iconClass = 'fa-file-powerpoint-o';
                    } else if (['mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv', 'webm'].indexOf(fileExtension) !== -1) {
                        iconClass = 'fa-file-video-o';
                    } else if (['zip', 'rar', '7z', 'tar', 'gz'].indexOf(fileExtension) !== -1) {
                        iconClass = 'fa-file-archive-o';
                    } else if (['mp3', 'wav', 'ogg', 'flac'].indexOf(fileExtension) !== -1) {
                        iconClass = 'fa-file-audio-o';
                    } else if (['php', 'html', 'css', 'js', 'json', 'xml'].indexOf(fileExtension) !== -1) {
                        iconClass = 'fa-file-code-o';
                    }
                    
                    fileList.append(
                        '<div class="file-item" style="padding: 5px; border-bottom: 1px solid #f0f0f0;">' +
                            '<i class="fa ' + iconClass + '"></i> ' +
                            '<strong>' + file.name + '</strong> ' +
                            '<span class="text-muted">(' + fileSize.toFixed(2) + ' MB)</span> ' +
                            '<span class="label label-success pull-right"><i class="fa fa-check"></i> Valid</span>' +
                        '</div>'
                    );
                } else {
                    invalidFiles++;
                    fileList.append(
                        '<div class="file-item" style="padding: 5px; border-bottom: 1px solid #f0f0f0; background-color: #fff5f5;">' +
                            '<i class="fa fa-file-o text-danger"></i> ' +
                            '<strong>' + file.name + '</strong> ' +
                            '<span class="text-muted">(' + fileSize.toFixed(2) + ' MB)</span> ' +
                            '<span class="label label-danger pull-right"><i class="fa fa-times"></i> Size exceeds 10MB</span>' +
                        '</div>'
                    );
                }
            }
            
            // Update info message
            if (invalidFiles > 0) {
                $('#file_list').prepend(
                    '<div class="alert alert-warning">' +
                        '<i class="fa fa-exclamation-triangle"></i> ' +
                        '<strong>' + invalidFiles + '</strong> file(s) will be skipped due to size limit.' +
                        ' Only <strong>' + validFiles + '</strong> file(s) will be uploaded.' +
                    '</div>'
                );
            } else if (validFiles > 0) {
                $('#file_list').prepend(
                    '<div class="alert alert-success">' +
                        '<i class="fa fa-check-circle"></i> ' +
                        '<strong>' + validFiles + '</strong> valid file(s) selected for upload.' +
                    '</div>'
                );
            }
        } else {
            fileContainer.hide();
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

function deleteDocument(docId) {
    if (confirm('Are you sure you want to delete this document? This action cannot be undone.')) {
        $.ajax({
            url: '<?= base_url('admin/task_management/delete_document/'); ?>' + docId,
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
                alert('Failed to delete document. Please try again.');
            }
        });
    }
}

function deleteTask(taskId) {
    if (confirm('Are you sure you want to delete this task? This action cannot be undone.')) {
        if (confirm('All associated data (documents, messages, history) will also be deleted. Are you sure?')) {
            window.location.href = '<?= base_url('admin/task_management/delete/'); ?>' + taskId;
        }
    }
}
</script>

<style>
.direct-chat-msg {
    margin-bottom: 15px;
}
.direct-chat-img {
    width: 40px;
    height: 40px;
}
.direct-chat-text {
    background: #f5f5f5;
    border-radius: 4px;
    padding: 10px 15px;
}
.direct-chat-msg.right .direct-chat-text {
    background: #dcf8c6;
}
.timeline-inverse {
    padding-left: 20px;
    list-style: none;
}
.timeline-inverse li {
    position: relative;
    margin-bottom: 10px;
}
.timeline-inverse .timeline-item {
    background: #f9f9f9;
    border-radius: 4px;
    padding: 10px 15px;
    margin-left: 20px;
}
.timeline-inverse .time {
    float: right;
    font-size: 11px;
    color: #777;
}
.file-item {
    padding: 8px 10px;
}
.file-item:hover {
    background-color: #f9f9f9;
}
#file_list .alert {
    margin-bottom: 10px;
}
</style>