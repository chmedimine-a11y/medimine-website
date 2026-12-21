<?php
// view_info.php - Complete Leave Management with Enhanced Deductions & Activities
?>
<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/hr-modern.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/styles.css">

<?php 
$has_record = isset($record) && !empty($record);
$staff_name = isset($staff) && !empty($staff) ? html_escape($staff['name'] . ' ' . $staff['surname']) : 'N/A';
$employee_id = isset($staff) && !empty($staff) ? html_escape($staff['employee_id']) : 'N/A';
$formatted_staff_name = $staff_name . ' (' . $employee_id . ')';
$formatted_leave_period = ($has_record) ? date('d M Y', strtotime($record['leave_from'])) . ' To ' . date('d M Y', strtotime($record['leave_to'])) : 'N/A';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="hr-page-head">
         <!--   <div>
                <h1 class="hr-page-title"><?php echo $has_record ? 'Leave Details Profile' : 'Staff Leave Records'; ?></h1>
                <p class="hr-page-subtitle"><?php echo $has_record ? 'Complete leave allocation lifecycle tracking' : 'Manage and trace employee absences'; ?></p>
            </div>-->
            <?php if ($has_record) { ?>
                <div class="no-print" style="margin-top: 10px;">
                    <a href="<?php echo base_url('admin/leave_taken'); ?>" class="btn-back"><i class="fa fa-arrow-left"></i> Back to Registry</a>
                    <button class="btn-print" onclick="window.print()"><i class="fa fa-print"></i> Print Details</button>
                </div>
            <?php } ?>
        </div>
    </section>
    
    <section class="content">
        <?php if ($this->session->flashdata('success')) { ?>
            <div class="alert alert-success alert-dismissible no-print"><button type="button" class="close" data-dismiss="alert">&times;</button><h4><i class="icon fa fa-check"></i> Success!</h4><?php echo $this->session->flashdata('success'); ?></div>
        <?php } ?>
        <?php if ($this->session->flashdata('error')) { ?>
            <div class="alert alert-danger alert-dismissible no-print"><button type="button" class="close" data-dismiss="alert">&times;</button><h4><i class="icon fa fa-ban"></i> Error!</h4><?php echo $this->session->flashdata('error'); ?></div>
        <?php } ?>

        <?php if ($has_record) { ?>
            <!-- ===== DETAIL VIEW WITH ENHANCED DEDUCTIONS & ACTIVITIES ===== -->
            <div class="leave-detail-container">
                <div class="row">
                    <!-- LEFT COLUMN -->
                    <div class="col-md-7">
                        <!-- Transaction Master Record -->
                        <div class="detail-card">
                            <div class="card-header"><i class="fa fa-info-circle"></i> Transaction Master Record <span style="float:right;"><span class="status-badge <?php echo $record['status']; ?>"><?php echo $record['status']; ?></span></span></div>
                            <div class="card-body">
                                <div class="detail-row"><div class="detail-label">Staff Assignment</div><div class="detail-value"><strong><?php echo $staff_name; ?></strong><br><small class="text-muted">Staff ID: <?php echo $employee_id; ?></small></div></div>
                                <div class="detail-row"><div class="detail-label">Department</div><div class="detail-value"><?php echo isset($staff['department_name']) ? html_escape($staff['department_name']) : 'N/A'; ?></div></div>
                                <div class="detail-row"><div class="detail-label">Leave Type</div><div class="detail-value"><?php echo isset($record['leave_type_name']) ? html_escape($record['leave_type_name']) : 'General Leave'; ?></div></div>
                                <div class="detail-row"><div class="detail-label">Leave Period</div><div class="detail-value"><strong>From:</strong> <?php echo date('d M Y', strtotime($record['leave_from'])); ?><br><strong>To:</strong> <?php echo date('d M Y', strtotime($record['leave_to'])); ?><br><span class="badge-days" style="margin-top:5px;display:inline-block;"><i class="fa fa-clock-o"></i> <?php echo $record['number_of_days']; ?> Days</span></div></div>
                                <div class="detail-row"><div class="detail-label">Remarks</div><div class="detail-value"><?php echo !empty($record['note']) ? nl2br(html_escape($record['note'])) : '<span class="text-muted">No remarks</span>'; ?></div></div>
                            </div>
                        </div>

                        <!-- ===== ENHANCED DEDUCTIONS SECTION ===== -->
                        <div class="detail-card">
                            <div class="card-header">
                                <i class="fa fa-calculator"></i> Leave Deductions Breakdown
                                <span class="badge" style="background: #6f42c1; color: #fff; float: right; padding: 3px 10px; border-radius: 12px;">
                                    <?php echo isset($deductions) ? count($deductions) : 0; ?> Deduction(s)
                                </span>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($deductions)) { ?>
                                    <!-- Deduction Summary by Leave Type -->
                                    <div class="deduction-summary-box">
                                        <h6 style="font-weight: 600; color: #555; margin: 0 0 8px 0;">
                                            <i class="fa fa-pie-chart" style="color: #6f42c1;"></i> Summary by Leave Type
                                        </h6>
                                        <div>
                                            <?php 
                                            $total_days_all = 0;
                                            if (isset($deduction_summary) && !empty($deduction_summary)) {
                                                foreach ($deduction_summary as $summary) {
                                                    $total_days_all += $summary['total_days'];
                                            ?>
                                                <div class="deduction-summary-item">
                                                    <span class="leave-name"><?php echo html_escape($summary['leave_type_name']); ?></span>
                                                    <span class="leave-days">
                                                        <?php echo $summary['total_days']; ?> days
                                                        <small style="font-weight: 400; color: #999; font-size: 10px;">
                                                            (<?php echo $summary['deduction_count']; ?> deduction<?php echo $summary['deduction_count'] > 1 ? 's' : ''; ?>)
                                                        </small>
                                                    </span>
                                                </div>
                                            <?php 
                                                }
                                            } 
                                            ?>
                                        </div>
                                        <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #e8e8e8;">
                                            <strong>Total Days Deducted:</strong> 
                                            <span style="font-size: 18px; font-weight: 700; color: #6f42c1;">
                                                <?php echo $total_days_all; ?> days
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Detailed Deduction Table -->
                                    <table class="deduction-table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Leave Type</th>
                                                <th>Days</th>
                                                <th>Type</th>
                                                <th>Note</th>
                                                <th>Added By</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $total_days = 0;
                                            foreach ($deductions as $index => $deduction) { 
                                                $total_days += $deduction['leave_quantities'];
                                                $is_primary = (isset($record) && $deduction['leave_type_id'] == $record['leave_types_id']);
                                            ?>
                                                <tr>
                                                    <td><?php echo $index + 1; ?></td>
                                                    <td><strong><?php echo isset($deduction['leave_type_name']) ? html_escape($deduction['leave_type_name']) : 'N/A'; ?></strong></td>
                                                    <td><strong><?php echo $deduction['leave_quantities']; ?></strong> days</td>
                                                    <td>
                                                        <?php if ($is_primary) { ?>
                                                            <span class="badge-primary">Primary</span>
                                                        <?php } else { ?>
                                                            <span class="badge-alternative">Alternative</span>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo !empty($deduction['note']) ? html_escape($deduction['note']) : '-'; ?></td>
                                                    <td>
                                                        <?php 
                                                        if (isset($deduction['staff_name']) && isset($deduction['staff_surname'])) {
                                                            echo html_escape($deduction['staff_name'] . ' ' . $deduction['staff_surname']);
                                                        } else {
                                                            echo '-';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><small><?php echo date('d M Y h:i A', strtotime($deduction['created_at'])); ?></small></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                        <tfoot>
                                            <tr class="total-row">
                                                <td colspan="2" class="text-right">Total Days:</td>
                                                <td><strong><?php echo $total_days; ?></strong> days</td>
                                                <td colspan="4"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                <?php } else { ?>
                                    <p class="text-muted"><i class="fa fa-info-circle"></i> No deductions recorded for this leave request.</p>
                                <?php } ?>
                            </div>
                        </div>

                        <!-- Documents -->
                        <div class="detail-card">
                            <div class="card-header"><i class="fa fa-paperclip"></i> Documents <span class="badge" style="background:#4a6cf7;color:#fff;float:right;padding:3px 10px;border-radius:12px;"><?php echo isset($documents) ? count($documents) : 0; ?></span></div>
                            <div class="card-body">
                                <?php if (!empty($documents)) { ?>
                                    <div style="display:flex;flex-wrap:wrap;gap:10px;">
                                        <?php foreach($documents as $doc){ $file_path=FCPATH.$doc['documents_path']; $exists=file_exists($file_path); $ext=pathinfo($doc['documents_path'], PATHINFO_EXTENSION); $icon='fa-file-text-o'; if(in_array(strtolower($ext), ['jpg','jpeg','png','gif'])) $icon='fa-file-image-o'; elseif(strtolower($ext)=='pdf') $icon='fa-file-pdf-o'; elseif(in_array(strtolower($ext), ['doc','docx'])) $icon='fa-file-word-o'; ?>
                                            <div class="document-item"><i class="fa <?php echo $icon; ?>" style="color:#4a6cf7;"></i><?php if($exists){ ?><a href="<?php echo base_url($doc['documents_path']); ?>" target="_blank"><?php echo basename($doc['documents_path']); ?></a><a href="<?php echo base_url($doc['documents_path']); ?>" target="_blank" class="btn-view-doc"><i class="fa fa-eye"></i></a><?php }else{ ?><span style="color:#dc3545;"><?php echo basename($doc['documents_path']); ?> (Missing)</span><?php } ?></div>
                                        <?php } ?>
                                    </div>
                                <?php } else { ?>
                                    <p class="text-muted"><i class="fa fa-folder-open-o"></i> No documents attached.</p>
                                <?php } ?>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="detail-card no-print">
                            <div class="card-header"><i class="fa fa-cogs"></i> Actions</div>
                            <div class="card-body">
                                <div class="action-buttons">
                                    <div class="btn-group"><button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown"><i class="fa fa-exchange"></i> Change Status</button>
                                        <ul class="dropdown-menu"><li><a href="#" onclick="openStatusModal('Pending')">Pending</a></li><li><a href="#" onclick="openStatusModal('Processing')">Processing</a></li><li><a href="#" onclick="openStatusModal('Approved')">Approved</a></li><li><a href="#" onclick="openStatusModal('Cancelled')">Cancelled</a></li><li><a href="#" onclick="openStatusModal('Done')">Done</a></li></ul>
                                    </div>
                                    <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#updateModal"><i class="fa fa-edit"></i> Update</button>
                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteModal"><i class="fa fa-trash"></i> Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="col-md-5">
                        <!-- Balance -->
                        <?php if(isset($balance)){ ?>
                            <div class="detail-card">
                                <div class="card-header"><i class="fa fa-pie-chart"></i> Leave Balance</div>
                                <div class="card-body">
                                    <div class="row" style="margin-bottom:15px;">
                                        <div class="col-xs-4 text-center" style="border-right:1px solid #eee;"><h4 style="margin:0;font-weight:700;"><?php echo $balance['alloted']; ?></h4><small class="text-muted">Allotted</small></div>
                                        <div class="col-xs-4 text-center" style="border-right:1px solid #eee;"><h4 style="margin:0;font-weight:700;color:#fbbc04;"><?php echo $balance['taken']; ?></h4><small class="text-muted">Taken</small></div>
                                        <div class="col-xs-4 text-center"><h4 style="margin:0;font-weight:700;color:<?php echo ($balance['balance']<=0)?'#dc3545':'#28a745';?>;"><?php echo $balance['balance']; ?></h4><small class="text-muted">Remaining</small></div>
                                    </div>
                                    <h5 style="font-weight:600;color:#444;border-bottom:1px solid #f0f0f0;padding-bottom:8px;"><i class="fa fa-bars"></i> All Leave Types</h5>
                                    <?php if(isset($all_balances) && is_array($all_balances)){ foreach($all_balances as $bal){ ?>
                                        <div class="balance-item"><span><?php echo html_escape($bal['leave_type_name']); ?></span><span><strong><?php echo $bal['balance']; ?></strong> remaining <small class="text-muted">(<?php echo $bal['taken']; ?>/<?php echo $bal['alloted']; ?>)</small></span></div>
                                    <?php }} ?>
                                </div>
                            </div>
                        <?php } ?>

                        <!-- Additional Leaves -->
                        <div class="detail-card">
                            <div class="card-header"><i class="fa fa-calendar-plus-o"></i> Additional Leaves <button type="button" class="btn-add-additional no-print" data-toggle="modal" data-target="#additionalLeaveModal"><i class="fa fa-plus"></i> Add</button></div>
                            <div class="card-body" style="max-height:250px;overflow-y:auto;">
                                <?php if(!empty($additional_leaves)){ foreach($additional_leaves as $add){ ?>
                                    <div class="additional-leave-item"><div style="display:flex;justify-content:space-between;"><span class="badge-days"><?php echo isset($add['number_of_days'])?$add['number_of_days']:0; ?> Days</span><small class="text-muted"><?php echo date('d M Y', strtotime($add['updated_at'])); ?></small></div><div style="font-size:13px;color:#555;"><?php echo date('d M Y', strtotime($add['leave_from'])); ?> → <?php echo date('d M Y', strtotime($add['leave_to'])); ?></div><?php if(!empty($add['note'])){ ?><div style="font-size:12px;font-style:italic;color:#777;">"<?php echo html_escape($add['note']); ?>"</div><?php } ?></div>
                                <?php }}else{ ?><p class="text-muted text-center" style="margin:15px 0;">No additional leaves.</p><?php } ?>
                            </div>
                        </div>

                        <!-- ===== ENHANCED ACTIVITIES / AUDIT TRAIL ===== -->
                        <div class="detail-card no-print">
                            <div class="card-header">
                                <i class="fa fa-history"></i> Activities / Audit Trail
                                <span class="badge" style="background: #4a6cf7; color: #fff; float: right; padding: 3px 10px; border-radius: 12px;">
                                    <?php echo isset($status_history) ? count($status_history) : 0; ?> Activities
                                </span>
                            </div>
                            <div class="card-body" style="padding: 15px 20px; max-height: 500px; overflow-y: auto;">
                                <div class="audit-trail-container">
                                    
                                    <!-- Current Status Display -->
                                    <div style="background: #e8f0fe; padding: 10px 15px; border-radius: 4px; margin-bottom: 15px; border-left: 4px solid #4a6cf7;">
                                        <strong>Current Status:</strong> 
                                        <span class="status-badge <?php echo $record['status']; ?>" style="font-size: 14px; padding: 4px 16px;">
                                            <?php echo $record['status']; ?>
                                        </span>
                                        <?php if ($record['status'] == 'Approved' && isset($approver) && $approver) { ?>
                                            <br><small class="text-muted">
                                                <i class="fa fa-check-circle" style="color: #28a745;"></i> 
                                                Approved by: <strong><?php echo html_escape($approver['name'] . ' ' . $approver['surname']); ?></strong>
                                                on <?php echo date('d M Y h:i A', strtotime($record['updated_date'])); ?>
                                            </small>
                                        <?php } ?>
                                    </div>

                                    <!-- Status Change History from staff_leave_status table -->
                                    <?php if (isset($status_history) && !empty($status_history)) { ?>
                                        <div style="margin-bottom: 15px;">
                                            <div class="activity-header">
                                                <h6><i class="fa fa-exchange" style="color: #4a6cf7;"></i> Activity Log 
                                                    <small style="font-weight: 400; color: #999; font-size: 11px;">
                                                        (From staff_leave_status table)
                                                    </small>
                                                </h6>
                                                <span class="activity-count"><?php echo count($status_history); ?> entries</span>
                                            </div>
                                            <?php foreach ($status_history as $history) { 
                                                $is_created = ($history['old_status'] == 'Created');
                                                $icon_class = $is_created ? 'fa-plus-circle' : 'fa-exchange';
                                                $icon_color = $is_created ? '#28a745' : '#4a6cf7';
                                            ?>
                                                <div class="status-history-item" style="border-left-color: <?php echo $icon_color; ?>;">
                                                    <span>
                                                        <i class="fa <?php echo $icon_class; ?>" style="color: <?php echo $icon_color; ?>; margin-right: 5px;"></i>
                                                        <?php if ($is_created) { ?>
                                                            <span style="font-weight: 500;">Leave Request Created</span>
                                                        <?php } else { ?>
                                                            <span class="old-status"><?php echo $history['old_status']; ?></span>
                                                            <i class="fa fa-arrow-right" style="color: #999; margin: 0 5px;"></i>
                                                            <span class="new-status"><?php echo $history['new_status']; ?></span>
                                                        <?php } ?>
                                                        
                                                        <?php if (!empty($history['created_by_name'])) { ?>
                                                            <span class="status-actor">
                                                                by <strong><?php echo html_escape($history['created_by_name']); ?></strong>
                                                                <?php if (!empty($history['created_by_employee_id'])) { ?>
                                                                    <span class="text-muted" style="font-size: 11px;">
                                                                        (<?php echo $history['created_by_employee_id']; ?>)
                                                                    </span>
                                                                <?php } ?>
                                                            </span>
                                                        <?php } ?>
                                                        
                                                        <span class="badge" style="background: <?php echo $icon_color; ?>; color: #fff; font-size: 10px; margin-left: 5px;">
                                                            <?php echo $is_created ? 'Initial' : 'Status Change'; ?>
                                                        </span>
                                                    </span>
                                                    <span class="status-time">
                                                        <i class="fa fa-clock-o"></i> <?php echo date('d M Y h:i A', strtotime($history['created_at'])); ?>
                                                    </span>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    <?php } else { ?>
                                        <div class="alert alert-info" style="margin-bottom: 15px;">
                                            <i class="fa fa-info-circle"></i> No activity logs found in staff_leave_status table.
                                        </div>
                                    <?php } ?>

                                    <!-- Additional Activities -->
                                    <div style="margin-top: 15px;">
                                        <div class="activity-header">
                                            <h6 style="font-weight: 600; color: #555; margin: 0;"><i class="fa fa-list-alt" style="color: #6f42c1;"></i> Additional Activity Details</h6>
                                        </div>
                                        
                                        <!-- Created Entry -->
                                        <div class="audit-item">
                                            <div class="audit-icon created"><i class="fa fa-plus"></i></div>
                                            <div class="audit-content">
                                                <div class="audit-title">
                                                    Leave Request Created
                                                    <span class="audit-badge status-badge-small">Initial</span>
                                                </div>
                                                <div class="audit-detail">
                                                    <strong>Created by:</strong> 
                                                    <?php echo isset($submitter) && $submitter ? html_escape($submitter['name'] . ' ' . $submitter['surname']) : 'System'; ?>
                                                    <?php if (isset($submitter) && $submitter) { ?>
                                                        <small class="text-muted">(<?php echo $submitter['employee_id']; ?>)</small>
                                                    <?php } ?>
                                                </div>
                                                <div class="audit-detail">
                                                    <strong>Status at creation:</strong> Pending
                                                </div>
                                                <div class="audit-time">
                                                    <i class="fa fa-clock-o"></i> <?php echo date('d M Y h:i A', strtotime($record['created_at'])); ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Approval Entry -->
                                        <?php if ($record['approved_by'] > 0 && isset($approver) && $approver) { ?>
                                        <div class="audit-item">
                                            <div class="audit-icon approved"><i class="fa fa-check"></i></div>
                                            <div class="audit-content">
                                                <div class="audit-title">
                                                    Leave Request Approved
                                                    <span class="audit-badge" style="background: #28a745; color: #fff;">Approved</span>
                                                </div>
                                                <div class="audit-detail">
                                                    <strong>Approved by:</strong> 
                                                    <?php echo html_escape($approver['name'] . ' ' . $approver['surname']); ?>
                                                    <small class="text-muted">(<?php echo $approver['employee_id']; ?>)</small>
                                                </div>
                                                <?php if (!empty($record['note'])) { ?>
                                                    <div class="audit-detail">
                                                        <strong>Note:</strong> <?php echo nl2br(html_escape($record['note'])); ?>
                                                    </div>
                                                <?php } ?>
                                                <div class="audit-time">
                                                    <i class="fa fa-clock-o"></i> <?php echo date('d M Y h:i A', strtotime($record['updated_date'])); ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php } ?>

                                        <!-- Last Update Entry -->
                                        <?php if ($record['updated_by'] > 0 && isset($updater) && $updater) { ?>
                                        <div class="audit-item">
                                            <div class="audit-icon updated"><i class="fa fa-edit"></i></div>
                                            <div class="audit-content">
                                                <div class="audit-title">
                                                    Last Record Update
                                                    <span class="audit-badge" style="background: #fbbc04; color: #333;">Updated</span>
                                                </div>
                                                <div class="audit-detail">
                                                    <strong>Updated by:</strong> 
                                                    <?php echo html_escape($updater['name'] . ' ' . $updater['surname']); ?>
                                                    <small class="text-muted">(<?php echo $updater['employee_id']; ?>)</small>
                                                </div>
                                                <div class="audit-detail">
                                                    <strong>Current Status:</strong> 
                                                    <span class="status-badge <?php echo $record['status']; ?>" style="font-size: 11px; padding: 2px 10px;">
                                                        <?php echo $record['status']; ?>
                                                    </span>
                                                </div>
                                                <?php if (!empty($record['note'])) { ?>
                                                    <div class="audit-detail">
                                                        <strong>Note:</strong> <?php echo nl2br(html_escape($record['note'])); ?>
                                                    </div>
                                                <?php } ?>
                                                <div class="audit-time">
                                                    <i class="fa fa-clock-o"></i> Last updated: <?php echo date('d M Y h:i A', strtotime($record['updated_date'])); ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php } ?>

                                        <!-- Deduction Entries -->
                                        <?php if (!empty($deductions)) { 
                                            foreach ($deductions as $deduction) { ?>
                                                <div class="audit-item">
                                                    <div class="audit-icon deduction"><i class="fa fa-minus"></i></div>
                                                    <div class="audit-content">
                                                        <div class="audit-title">
                                                            Leave Deduction Applied
                                                            <span class="audit-badge" style="background: #6f42c1; color: #fff;">Deduction</span>
                                                        </div>
                                                        <div class="audit-detail">
                                                            <strong>Type:</strong> <?php echo isset($deduction['leave_type_name']) ? html_escape($deduction['leave_type_name']) : 'N/A'; ?>
                                                            <br><strong>Quantity:</strong> <?php echo $deduction['leave_quantities']; ?> days
                                                            <?php if (isset($record) && $deduction['leave_type_id'] == $record['leave_types_id']) { ?>
                                                                <span class="badge-primary" style="margin-left: 5px;">Primary</span>
                                                            <?php } else { ?>
                                                                <span class="badge-alternative" style="margin-left: 5px;">Alternative</span>
                                                            <?php } ?>
                                                        </div>
                                                        <?php if (!empty($deduction['note'])) { ?>
                                                            <div class="audit-detail">
                                                                <strong>Note:</strong> <?php echo html_escape($deduction['note']); ?>
                                                            </div>
                                                        <?php } ?>
                                                        <div class="audit-time">
                                                            <i class="fa fa-clock-o"></i> <?php echo date('d M Y h:i A', strtotime($deduction['created_at'])); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } 
                                        } ?>

                                        <!-- Additional Leave Entries -->
                                        <?php if (!empty($additional_leaves)) { 
                                            foreach ($additional_leaves as $add) { ?>
                                                <div class="audit-item">
                                                    <div class="audit-icon updated"><i class="fa fa-calendar-plus-o"></i></div>
                                                    <div class="audit-content">
                                                        <div class="audit-title">
                                                            Additional Leave Added
                                                            <span class="audit-badge" style="background: #fbbc04; color: #333;">Extension</span>
                                                        </div>
                                                        <div class="audit-detail">
                                                            <strong>Period:</strong> <?php echo date('d M Y', strtotime($add['leave_from'])); ?> to <?php echo date('d M Y', strtotime($add['leave_to'])); ?>
                                                            <br><strong>Days:</strong> <?php echo isset($add['number_of_days']) ? $add['number_of_days'] : '0'; ?> days
                                                        </div>
                                                        <?php if (!empty($add['note'])) { ?>
                                                            <div class="audit-detail">
                                                                <strong>Note:</strong> <?php echo html_escape($add['note']); ?>
                                                            </div>
                                                        <?php } ?>
                                                        <div class="audit-time">
                                                            <i class="fa fa-clock-o"></i> Added on: <?php echo date('d M Y h:i A', strtotime($add['updated_at'])); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } 
                                        } ?>

                                        <!-- Deletion Entry -->
                                        <?php if ($record['is_delete'] == 'yes') { ?>
                                        <div class="audit-item">
                                            <div class="audit-icon deleted"><i class="fa fa-trash"></i></div>
                                            <div class="audit-content">
                                                <div class="audit-title" style="color: #dc3545;">
                                                    Record Deleted
                                                    <span class="audit-badge" style="background: #dc3545; color: #fff;">Deleted</span>
                                                </div>
                                                <div class="audit-detail">
                                                    <strong>Deleted on:</strong> <?php echo date('d M Y h:i A', strtotime($record['deleted_date'])); ?>
                                                </div>
                                                <?php if (!empty($record['delete_note'])) { ?>
                                                    <div class="audit-detail">
                                                        <strong>Reason:</strong> <?php echo html_escape($record['delete_note']); ?>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                        <?php } ?>
                                    </div>

                                    <!-- Summary Statistics -->
                                    <div style="margin-top: 15px; padding: 10px; background: #f8f9fa; border-radius: 4px; border: 1px solid #e8e8e8;">
                                        <h6 style="font-weight: 600; color: #555; margin: 0 0 8px 0;">
                                            <i class="fa fa-bar-chart"></i> Activity Summary
                                        </h6>
                                        <div class="row">
                                            <div class="col-xs-3 text-center">
                                                <div><strong style="color: #28a745;"><?php echo isset($submitter) ? 1 : 0; ?></strong></div>
                                                <small class="text-muted">Created</small>
                                            </div>
                                            <div class="col-xs-3 text-center">
                                                <div><strong style="color: #4a6cf7;"><?php echo isset($status_history) ? count($status_history) : 0; ?></strong></div>
                                                <small class="text-muted">Status Changes</small>
                                            </div>
                                            <div class="col-xs-3 text-center">
                                                <div><strong style="color: #6f42c1;"><?php echo isset($deductions) ? count($deductions) : 0; ?></strong></div>
                                                <small class="text-muted">Deductions</small>
                                            </div>
                                            <div class="col-xs-3 text-center">
                                                <div><strong style="color: #fbbc04;"><?php echo count($additional_leaves); ?></strong></div>
                                                <small class="text-muted">Extensions</small>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php } else { ?>
            <!-- ===== REGISTRY VIEW ===== -->
            <div class="row">
                <div class="col-md-4 no-print">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-plus"></i> Record Staff Leave</h3>
                        </div>
                        <form id="leave_entry_form" method="POST" action="<?php echo base_url('admin/leave_taken/save'); ?>" enctype="multipart/form-data">
                            <div class="box-body">
                                <!-- Staff Selection -->
                                <div class="form-group">
                                    <label>Select Staff Member <small class="text-danger">*</small></label>
                                    <select name="staff_id" id="form_staff_id" class="form-control select2" style="width: 100%;" required>
                                        <option value="">-- Select Employee --</option>
                                        <?php if (isset($staff_list) && !empty($staff_list)) { 
                                            foreach ($staff_list as $stf) { ?>
                                                <option value="<?php echo $stf['id']; ?>"><?php echo html_escape($stf['name'] . ' ' . $stf['surname'] . ' (' . $stf['employee_id'] . ')'); ?></option>
                                            <?php } 
                                        } ?>
                                    </select>
                                </div>
                                
                                <!-- Leave Category with Balance -->
                                <div class="form-group">
                                    <label>Leave Category <small class="text-danger">*</small></label>
                                    <select name="leave_type_id" id="form_leave_type_id" class="form-control" required>
                                        <option value="">-- Choose Category --</option>
                                        <?php if (isset($leave_types) && !empty($leave_types)) { 
                                            foreach ($leave_types as $lt) { ?>
                                                <option value="<?php echo $lt['id']; ?>">
                                                    <?php echo html_escape($lt['type']); ?>
                                                    <span class="leave-balance-text" id="balance_<?php echo $lt['id']; ?>">
                                                        (Select staff first)
                                                    </span>
                                                </option>
                                            <?php } 
                                        } ?>
                                    </select>
                                    <p class="help-block" id="leave_balance_hint" style="font-size: 12px; color: #666; margin-top: 5px;">
                                        <i class="fa fa-info-circle"></i> Select a staff member to see available leave balance
                                    </p>
                                </div>
                                
                                <!-- Days Required Display -->
                                <div class="days-required-box" id="days_required_box">
                                    <div style="display:flex;align-items:center;gap:15px;">
                                        <div>
                                            <div class="days-label">Days Required</div>
                                            <div class="days-number" id="days_required_number">0</div>
                                        </div>
                                        <div style="flex:1;">
                                            <div class="days-detail" id="days_required_detail">
                                                <i class="fa fa-calendar"></i> Select dates to calculate
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Balance Display -->
                                <div id="balance_display_container" style="display: none;">
                                    <div class="balance-display-box">
                                        <div class="row">
                                            <div class="col-xs-4 text-center">
                                                <div><small style="font-weight:500;color:#555;font-size:11px;">Allotted</small></div>
                                                <div><strong id="display_alloted" style="font-size:18px;">0</strong></div>
                                            </div>
                                            <div class="col-xs-4 text-center">
                                                <div><small style="font-weight:500;color:#555;font-size:11px;">Taken</small></div>
                                                <div><strong id="display_taken" style="font-size:18px;color:#fbbc04;">0</strong></div>
                                            </div>
                                            <div class="col-xs-4 text-center">
                                                <div><small style="font-weight:500;color:#555;font-size:11px;">Available</small></div>
                                                <div><strong id="display_balance" style="font-size:18px;color:#28a745;">0</strong></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Date Selection -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Date From <small class="text-danger">*</small></label>
                                            <input type="date" name="leave_from" id="form_leave_from" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Date To <small class="text-danger">*</small></label>
                                            <input type="date" name="leave_to" id="form_leave_to" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Total Days Summary -->
                                <div class="total-days-summary" id="total_days_summary">
                                    <div style="display:flex;justify-content:space-between;align-items:center;">
                                        <span class="total-label"><i class="fa fa-clock-o"></i> Total Leave Days:</span>
                                        <span class="total-value" id="total_days_value">0</span>
                                    </div>
                                    <div class="total-detail" id="total_days_detail">Select dates to calculate total days</div>
                                </div>
                                
                                <div class="form-group">
                                    <label>Operational Remarks</label>
                                    <textarea name="note" class="form-control" rows="3" placeholder="Enter reason or additional details..."></textarea>
                                </div>
                                
                                <!-- Alternative Leave Type Selection -->
                                <div class="alternative-leave-option" id="alternative_leave_container" style="display: none; border-left: 3px solid #dc3545; padding-left: 10px;">
                                    <div class="alert alert-warning" id="balance_alert">
                                        <i class="fa fa-exclamation-triangle"></i> 
                                        <span id="balance_message">Insufficient balance for selected leave type.</span>
                                    </div>
                                    
                                    <div class="form-group" style="background:#f8f9fa;padding:10px;border-radius:4px;margin-bottom:10px;">
                                        <label>Total Days Required: <strong id="remaining_days_label" style="color:#dc3545;font-size:18px;">0</strong> days</label>
                                        <p class="help-block" style="font-size:11px;color:#666;">You need to deduct these days from alternative leave types</p>
                                    </div>
                                    
                                    <select id="alternative_leave_type_id" style="display:none;">
                                        <option value="">-- Select Alternative --</option>
                                    </select>
                                    
                                    <div id="deduction_container" style="display: none;">
                                        <div class="form-group">
                                            <label>Select Alternative Leave Types for Deduction:</label>
                                            <div id="alternative_deduction_list">
                                                <div class="deduction-row">
                                                    <span class="row-number">1</span>
                                                    <select name="alternative_leave_types[]" class="form-control" style="flex:2;" required>
                                                        <option value="">-- Select Leave Type --</option>
                                                    </select>
                                                    <input type="number" name="alternative_quantities[]" class="form-control" style="flex:1;width:80px;" placeholder="Days" min="1" required>
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeDeductionRow(this)" title="Remove">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-info" onclick="addDeductionRow()" style="margin-top:5px;">
                                                <i class="fa fa-plus"></i> Add Another Deduction
                                            </button>
                                            <p class="help-block" id="alternative_balance_info" style="font-size:12px;color:#1a73e8;margin-top:5px;"></p>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Use Alternative Leave Types</label>
                                        <div>
                                            <label class="radio-inline">
                                                <input type="radio" name="use_alternative" value="yes" id="use_alternative_yes"> Yes, use alternatives
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="use_alternative" value="no" id="use_alternative_no" checked> No, cancel request
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label>Verification Documents</label>
                                    <input type="file" name="documents[]" id="documents" class="form-control" multiple onchange="previewFiles(this)">
                                    <p class="help-block" style="font-size:11px;">PDF, Images, Word Docs (Max 2MB per file)</p>
                                    <div id="file_preview" class="upload-preview"></div>
                                </div>
                            </div>
                            <div class="box-footer">
    <div class="row">
        <div class="col-md-6">
            <button type="submit" id="submit_leave_btn" class="btn btn-primary btn-block" style="background:#4a6cf7;border-color:#4a6cf7;">
                <i class="fa fa-save"></i> Submit with Deductions
            </button>
            <small class="text-muted">Submit using primary leave type or alternative deductions</small>
        </div>
        <div class="col-md-6">
            <button type="submit" id="submit_leave_direct_btn" class="btn btn-success btn-block" style="background:#28a745;border-color:#28a745;">
                <i class="fa fa-check"></i> Submit Direct (No Deductions)
            </button>
            <small class="text-muted">Submit without any leave deductions</small>
        </div>
    </div>
</div>
                        </form>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-table"></i> Leave Records</h3>
                            <div class="box-tools no-print">
                                <div class="input-group input-group-sm" style="width:200px;">
                                    <input type="text" id="ledger_search" class="form-control pull-right" placeholder="Search...">
                                    <div class="input-group-btn">
                                        <button type="button" class="btn btn-default"><i class="fa fa-search"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-body table-responsive no-padding">
                            <table class="table table-hover" id="leave_records_table">
                                <thead><tr><th>Staff</th><th>Leave Type</th><th>Period</th><th>Days</th><th>Status</th><th class="text-right no-print">Action</th></tr></thead>
                                <tbody id="ledger_data_target">
                                    <tr><td colspan="6" class="text-center text-muted" style="padding:30px;"><i class="fa fa-circle-o-notch fa-spin fa-2x" style="color:#4a6cf7;margin-bottom:10px;"></i><br>Loading records...</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="box-footer clearfix no-print">
                            <ul class="pagination pagination-sm no-margin pull-right" id="ledger_pagination"></ul>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </section>
</div>

<!-- ============================================ -->
<!-- MODALS -->
<!-- ============================================ -->
<?php if ($has_record) { ?>
<div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md"><div class="modal-content"><div class="modal-header" style="background:#fbbc04;color:#333;"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><i class="fa fa-edit"></i> Update Leave Record</h4></div>
    <form id="update_leave_form" action="<?php echo base_url('admin/leave_taken/update'); ?>" method="POST" enctype="multipart/form-data">
        <div class="modal-body"><input type="hidden" name="id" value="<?php echo $record['id']; ?>"><div class="modal-context-box"><div><strong>Staff:</strong> <?php echo $formatted_staff_name; ?></div><div><strong>Leave Type:</strong> <?php echo isset($record['leave_type_name']) ? html_escape($record['leave_type_name']) : 'N/A'; ?></div></div>
        <div class="row"><div class="col-md-6"><div class="form-group"><label>Date From <small class="text-danger">*</small></label><input type="date" name="leave_from" id="update_leave_from" class="form-control" value="<?php echo $record['leave_from']; ?>" required></div></div><div class="col-md-6"><div class="form-group"><label>Date To <small class="text-danger">*</small></label><input type="date" name="leave_to" id="update_leave_to" class="form-control" value="<?php echo $record['leave_to']; ?>" required></div></div></div>
        <div class="form-group"><label>Total Days</label><input type="number" step="0.5" name="number_of_days" id="update_number_of_days" class="form-control" value="<?php echo $record['number_of_days']; ?>" readonly></div>
        <div class="form-group"><label>Status</label><select name="status" class="form-control"><option value="Pending" <?php echo ($record['status']=='Pending')?'selected':''; ?>>Pending</option><option value="Processing" <?php echo ($record['status']=='Processing')?'selected':''; ?>>Processing</option><option value="Approved" <?php echo ($record['status']=='Approved')?'selected':''; ?>>Approved</option><option value="Cancelled" <?php echo ($record['status']=='Cancelled')?'selected':''; ?>>Cancelled</option><option value="Done" <?php echo ($record['status']=='Done')?'selected':''; ?>>Done</option></select></div>
        <div class="form-group"><label>Note</label><textarea name="note" class="form-control" rows="3"><?php echo html_escape($record['note']); ?></textarea></div></div>
        <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button><button type="submit" class="btn btn-warning" style="background:#fbbc04;color:#333;border:none;font-weight:600;"><i class="fa fa-save"></i> Update</button></div>
    </form></div></div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md"><div class="modal-content"><div class="modal-header" style="background:#dc3545;color:#fff;"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><i class="fa fa-trash"></i> Delete Leave Record</h4></div>
    <form id="delete_leave_form" action="<?php echo base_url('admin/leave_taken/delete'); ?>" method="POST">
        <div class="modal-body"><input type="hidden" name="id" value="<?php echo $record['id']; ?>"><div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> <strong>Warning!</strong> This will soft delete the record.</div>
        <div class="modal-context-box"><div><strong>Staff:</strong> <?php echo $formatted_staff_name; ?></div><div><strong>Leave Type:</strong> <?php echo isset($record['leave_type_name']) ? html_escape($record['leave_type_name']) : 'N/A'; ?></div><div><strong>Period:</strong> <?php echo date('d M Y', strtotime($record['leave_from'])) . ' to ' . date('d M Y', strtotime($record['leave_to'])); ?></div><div><strong>Status:</strong> <span class="status-badge <?php echo $record['status']; ?>"><?php echo $record['status']; ?></span></div></div>
        <div class="form-group"><label>Reason <small class="text-danger">*</small></label><textarea name="delete_note" class="form-control" rows="3" placeholder="Enter reason..." required></textarea></div></div>
        <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button><button type="submit" class="btn btn-danger"><i class="fa fa-trash"></i> Delete</button></div>
    </form></div></div>
</div>

<div class="modal fade" id="additionalLeaveModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md"><div class="modal-content"><div class="modal-header" style="background:#fbbc04;color:#333;"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><i class="fa fa-calendar-plus-o"></i> Add Additional Leave</h4></div>
    <form id="add_additional_leave_form" action="<?php echo base_url('admin/leave_taken/add_additional_leave'); ?>" method="POST">
        <div class="modal-body"><div class="modal-context-box"><div><strong>Staff:</strong> <?php echo $formatted_staff_name; ?></div><div><strong>Parent Leave:</strong> <?php echo $formatted_leave_period; ?></div></div>
        <input type="hidden" name="leave_request_id" value="<?php echo $record['id']; ?>"><input type="hidden" name="staff_id" value="<?php echo $record['staff_id']; ?>">
        <div class="row"><div class="col-md-6"><div class="form-group"><label>From <small class="text-danger">*</small></label><input type="date" name="leave_from" id="add_leave_from" class="form-control" required></div></div><div class="col-md-6"><div class="form-group"><label>To <small class="text-danger">*</small></label><input type="date" name="leave_to" id="add_leave_to" class="form-control" required></div></div></div>
        <div class="form-group"><label>Days</label><input type="number" step="0.5" name="number_of_days" id="add_number_of_days" class="form-control" readonly></div>
        <div class="form-group"><label>Note</label><textarea name="note" class="form-control" rows="3" placeholder="Reason for extension..."></textarea></div></div>
        <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button><button type="submit" class="btn btn-warning" style="background:#fbbc04;color:#333;border:none;font-weight:600;"><i class="fa fa-plus"></i> Add Extension</button></div>
    </form></div></div>
</div>

<div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm"><div class="modal-content"><div class="modal-header" style="background:#4a6cf7;color:#fff;"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><i class="fa fa-exchange"></i> Change Status</h4></div>
    <form id="status_change_form" action="<?php echo base_url('admin/leave_taken/update_status'); ?>" method="POST">
        <div class="modal-body"><input type="hidden" name="id" value="<?php echo $record['id']; ?>"><input type="hidden" name="status" id="status_value" value="">
        <div class="modal-context-box"><div><strong>Staff:</strong> <?php echo $formatted_staff_name; ?></div><div><strong>Current Status:</strong> <span class="status-badge <?php echo $record['status']; ?>"><?php echo $record['status']; ?></span></div></div>
        <div class="alert alert-info">Change status to <strong id="status_change_text"></strong>?</div></div>
        <div class="modal-footer"><button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary" style="background:#4a6cf7;border-color:#4a6cf7;"><i class="fa fa-check"></i> Confirm</button></div>
    </form></div></div>
</div>
<?php } ?>

<!-- ============================================ -->
<!-- JAVASCRIPT -->
<!-- ============================================ -->
<script type="text/javascript">
// ===== STATUS MODAL =====
function openStatusModal(status) {
    document.getElementById('status_value').value = status;
    document.getElementById('status_change_text').textContent = status;
    $('#statusModal').modal('show');
}

// ===== FILE PREVIEW =====
function previewFiles(input) {
    var preview = document.getElementById('file_preview');
    preview.innerHTML = '';
    if (input.files && input.files.length > 0) {
        for (var i = 0; i < input.files.length; i++) {
            var file = input.files[i];
            var size = (file.size / 1024).toFixed(2);
            var ext = file.name.split('.').pop().toLowerCase();
            var icon = 'fa-file-o';
            if (['jpg','jpeg','png','gif'].indexOf(ext) > -1) icon = 'fa-file-image-o';
            else if (ext === 'pdf') icon = 'fa-file-pdf-o';
            else if (['doc','docx'].indexOf(ext) > -1) icon = 'fa-file-word-o';
            var div = document.createElement('div');
            div.className = 'file-item';
            div.innerHTML = '<i class="fa ' + icon + '"></i> ' + file.name + ' (' + size + ' KB)';
            preview.appendChild(div);
        }
    }
}

// ===== CALCULATE DAYS =====
function calculateDays() {
    var from = document.getElementById('form_leave_from');
    var to = document.getElementById('form_leave_to');
    var daysDisplay = document.getElementById('total_days_summary');
    var daysValue = document.getElementById('total_days_value');
    var daysDetail = document.getElementById('total_days_detail');
    var daysRequiredBox = document.getElementById('days_required_box');
    var daysRequiredNumber = document.getElementById('days_required_number');
    var daysRequiredDetail = document.getElementById('days_required_detail');
    
    if (from && to && from.value && to.value) {
        var d1 = new Date(from.value);
        var d2 = new Date(to.value);
        if (d2 >= d1) {
            var diff = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
            
            daysDisplay.style.display = 'block';
            daysValue.textContent = diff + ' days';
            daysDetail.innerHTML = '<i class="fa fa-calendar"></i> From ' + from.value + ' to ' + to.value + ' (' + diff + ' days)';
            
            daysRequiredBox.style.display = 'block';
            daysRequiredNumber.textContent = diff;
            daysRequiredDetail.innerHTML = '<i class="fa fa-calendar"></i> ' + diff + ' day(s) needed for this leave request';
            
            window.totalDaysNeeded = diff;
            
            var remainingLabel = document.getElementById('remaining_days_label');
            if (remainingLabel) {
                remainingLabel.textContent = diff;
            }
            
            autoFillDeductionQuantities(diff);
            
            return diff;
        } else {
            daysDisplay.style.display = 'none';
            daysRequiredBox.style.display = 'none';
        }
    } else {
        daysDisplay.style.display = 'none';
        daysRequiredBox.style.display = 'none';
    }
    return 0;
}

// ===== AUTO-FILL DEDUCTION QUANTITIES =====
function autoFillDeductionQuantities(totalDays) {
    if (!totalDays || totalDays <= 0) return;
    
    var deductionRows = document.querySelectorAll('.deduction-row');
    var remaining = totalDays;
    var totalAllocated = 0;
    
    deductionRows.forEach(function(row, index) {
        var qtyInput = row.querySelector('input[name="alternative_quantities[]"]');
        var select = row.querySelector('select[name="alternative_leave_types[]"]');
        
        if (select && select.value && qtyInput) {
            var selectedOption = select.options[select.selectedIndex];
            var balanceText = selectedOption.text;
            var balance = 0;
            var match = balanceText.match(/\((\d+)\s*days?\)/);
            if (match) {
                balance = parseInt(match[1]);
            }
            
            if (balance > 0 && remaining > 0) {
                var toAllocate = Math.min(balance, remaining);
                qtyInput.value = toAllocate;
                remaining -= toAllocate;
                totalAllocated += toAllocate;
            }
        }
    });
    
    var remainingLabel = document.getElementById('remaining_days_label');
    if (remainingLabel) {
        var remainingDays = totalDays - totalAllocated;
        remainingLabel.textContent = remainingDays > 0 ? remainingDays : 0;
        remainingLabel.style.color = remainingDays > 0 ? '#dc3545' : '#28a745';
    }
}

// ===== UPDATE LEAVE TYPE BALANCES =====
function updateLeaveTypeBalances(staff_id) {
    if (!staff_id) {
        document.querySelectorAll('#form_leave_type_id option').forEach(function(opt) {
            if (opt.value != '') {
                var span = opt.querySelector('.leave-balance-text');
                if (span) span.textContent = '(Select staff first)';
            }
        });
        document.getElementById('leave_balance_hint').innerHTML = '<i class="fa fa-info-circle"></i> Select a staff member to see available leave balance';
        return;
    }
    
    var base_url = "<?php echo base_url(); ?>";
    $.ajax({
        url: base_url + "admin/leave_taken/get_staff_leave_balances",
        type: "POST",
        dataType: "json",
        data: { staff_id: staff_id },
        success: function(response) {
            if (response.status == 'success' && response.balances) {
                document.querySelectorAll('#form_leave_type_id option').forEach(function(opt) {
                    if (opt.value != '') {
                        var leaveId = parseInt(opt.value);
                        var span = opt.querySelector('.leave-balance-text');
                        if (span) {
                            var found = false;
                            response.balances.forEach(function(bal) {
                                if (bal.leave_type_id == leaveId) {
                                    found = true;
                                    var balance = bal.balance;
                                    var alloted = bal.alloted;
                                    if (alloted > 0) {
                                        if (balance <= 0) {
                                            span.innerHTML = '<span class="balance-zero"> (0 available)</span>';
                                            opt.style.color = '#dc3545';
                                        } else {
                                            span.innerHTML = '<span class="balance-available"> (' + balance + ' available)</span>';
                                            opt.style.color = '#28a745';
                                        }
                                    } else {
                                        span.innerHTML = '<span class="balance-zero"> (No balance)</span>';
                                        opt.style.color = '#999';
                                    }
                                }
                            });
                            if (!found) {
                                span.innerHTML = '<span class="balance-zero"> (No data)</span>';
                                opt.style.color = '#999';
                            }
                        }
                    }
                });
                
                var hasBalance = false;
                response.balances.forEach(function(bal) {
                    if (bal.balance > 0) hasBalance = true;
                });
                if (hasBalance) {
                    document.getElementById('leave_balance_hint').innerHTML = '<i class="fa fa-check-circle" style="color:#28a745;"></i> <span style="color:#28a745;">Green</span> = Available, <span style="color:#dc3545;">Red</span> = No balance';
                } else {
                    document.getElementById('leave_balance_hint').innerHTML = '<i class="fa fa-exclamation-triangle" style="color:#fbbc04;"></i> No leave balance available. Please allocate leave first.';
                }
            }
        },
        error: function() {
            console.log('Failed to fetch leave balances');
        }
    });
}

// ===== CHECK LEAVE BALANCE =====
function checkLeaveBalance() {
    var staff_id = document.getElementById('form_staff_id').value;
    var leave_type_id = document.getElementById('form_leave_type_id').value;
    var leave_from = document.getElementById('form_leave_from').value;
    var leave_to = document.getElementById('form_leave_to').value;
    
    if (!staff_id || !leave_type_id || !leave_from || !leave_to) {
        return;
    }
    
    var daysNeeded = calculateDays();
    if (daysNeeded <= 0) return;
    
    var base_url = "<?php echo base_url(); ?>";
    $.ajax({
        url: base_url + "admin/leave_taken/check_balance",
        type: "POST",
        dataType: "json",
        data: { 
            staff_id: staff_id, 
            leave_type_id: leave_type_id, 
            leave_from: leave_from, 
            leave_to: leave_to 
        },
        success: function(response) {
            var container = document.getElementById('alternative_leave_container');
            var msg = document.getElementById('balance_message');
            var altSelect = document.getElementById('alternative_leave_type_id');
            var altInfo = document.getElementById('alternative_balance_info');
            var deductionContainer = document.getElementById('deduction_container');
            var remainingLabel = document.getElementById('remaining_days_label');
            
            if (remainingLabel) {
                remainingLabel.textContent = daysNeeded;
            }
            
            var balDisplay = document.getElementById('balance_display_container');
            if (balDisplay) {
                balDisplay.style.display = 'block';
                var currentBal = 0, alloted = 0, taken = 0;
                if (response.all_balances) {
                    response.all_balances.forEach(function(b) {
                        if (b.leave_type_id == leave_type_id) { 
                            currentBal = b.balance; 
                            alloted = b.alloted; 
                            taken = b.taken; 
                        }
                    });
                }
                document.getElementById('display_alloted').textContent = alloted || 0;
                document.getElementById('display_taken').textContent = taken || 0;
                var balEl = document.getElementById('display_balance');
                balEl.textContent = currentBal;
                balEl.style.color = currentBal >= daysNeeded ? '#28a745' : '#dc3545';
            }
            
            altSelect.innerHTML = '<option value="">-- Select Alternative --</option>';
            var hasAlternatives = false;
            if (response.all_leave_types) {
                response.all_leave_types.forEach(function(alt) {
                    if (alt.leave_type_id == leave_type_id) return;
                    if (alt.balance > 0) {
                        hasAlternatives = true;
                        var opt = document.createElement('option');
                        opt.value = alt.leave_type_id;
                        var displayText = alt.leave_type_name + ' (Available: ' + alt.balance + ' days)';
                        if (alt.balance < daysNeeded) {
                            displayText += ' ⚠️ Partial';
                            opt.style.color = '#fbbc04';
                        } else {
                            opt.style.color = '#28a745';
                        }
                        opt.text = displayText;
                        altSelect.appendChild(opt);
                    }
                });
            }
            
            if (response.available) {
                container.style.display = 'none';
                document.querySelector('input[name="use_alternative"][value="yes"]').disabled = true;
                document.querySelector('input[name="use_alternative"][value="no"]').disabled = true;
                // Set default checked value so form submission works
                document.querySelector('input[name="use_alternative"][value="no"]').checked = true;
                deductionContainer.style.display = 'none';
                msg.innerHTML = '✅ Sufficient balance: <strong>' + currentBal + '</strong> days (Required: ' + daysNeeded + ' days)';
                container.style.display = 'block';
                container.style.borderLeft = '3px solid #28a745';
                document.getElementById('balance_alert').className = 'alert alert-success';
            } else {
                container.style.display = 'block';
                container.style.borderLeft = '3px solid #dc3545';
                document.getElementById('balance_alert').className = 'alert alert-warning';
                
                var msgText = '⚠️ Insufficient balance. Available: <strong>' + currentBal + 
                    '</strong> days, Required: <strong>' + daysNeeded + '</strong> days';
                
                if (currentBal > 0) {
                    msgText += '<br><small>You have ' + currentBal + ' days available. You still need ' + 
                        (daysNeeded - currentBal) + ' more days from alternatives.</small>';
                }
                msg.innerHTML = msgText;
                
                if (hasAlternatives) {
                    var firstRow = document.querySelector('.deduction-row');
                    if (firstRow) {
                        var select = firstRow.querySelector('select');
                        if (select) {
                            select.innerHTML = '<option value="">-- Select Leave Type --</option>';
                            response.all_leave_types.forEach(function(a) {
                                if (a.leave_type_id != leave_type_id && a.balance > 0) {
                                    var opt = document.createElement('option');
                                    opt.value = a.leave_type_id;
                                    var txt = a.leave_type_name + ' (' + a.balance + ' days)';
                                    if (a.balance < daysNeeded) {
                                        txt += ' ⚠️ Partial';
                                        opt.style.color = '#fbbc04';
                                    } else {
                                        opt.style.color = '#28a745';
                                    }
                                    opt.text = txt;
                                    select.appendChild(opt);
                                }
                            });
                        }
                    }
                    
                    deductionContainer.style.display = 'block';
                    document.querySelector('input[name="use_alternative"][value="yes"]').disabled = false;
                    document.querySelector('input[name="use_alternative"][value="no"]').disabled = false;
                    // Set default to "No" to prevent accidental submission
                    document.querySelector('input[name="use_alternative"][value="no"]').checked = true;
                    altInfo.innerHTML = '✅ Select alternative leave types below for deduction. The required days will be auto-calculated.';
                    altInfo.style.color = '#28a745';
                    
                    setTimeout(function() {
                        autoFillDeductionQuantities(daysNeeded);
                    }, 300);
                } else {
                    deductionContainer.style.display = 'none';
                    document.querySelector('input[name="use_alternative"][value="yes"]').disabled = true;
                    document.querySelector('input[name="use_alternative"][value="no"]').disabled = false;
                    document.querySelector('input[name="use_alternative"][value="no"]').checked = true;
                    altInfo.innerHTML = '❌ No alternative leave types available.';
                    altInfo.style.color = '#dc3545';
                }
            }
        },
        error: function() { 
            console.log('Balance check failed.'); 
        }
    });
}

// ===== DEDUCTION ROWS =====
function addDeductionRow() {
    var container = document.getElementById('alternative_deduction_list');
    var rowCount = container.getElementsByClassName('deduction-row').length + 1;
    var altSelect = document.getElementById('alternative_leave_type_id');
    var options = altSelect.options;
    var availableTypes = [];
    for (var i = 0; i < options.length; i++) {
        if (options[i].value != '') {
            availableTypes.push({ value: options[i].value, text: options[i].text });
        }
    }
    if (availableTypes.length === 0) {
        alert('No alternative leave types available for deduction.');
        return;
    }
    var row = document.createElement('div');
    row.className = 'deduction-row';
    row.innerHTML = `
        <span class="row-number">${rowCount}</span>
        <select name="alternative_leave_types[]" class="form-control" style="flex:2;" required>
            <option value="">-- Select Leave Type --</option>
            ${availableTypes.map(t => `<option value="${t.value}">${t.text}</option>`).join('')}
        </select>
        <input type="number" name="alternative_quantities[]" class="form-control" style="flex:1;width:80px;" placeholder="Days" min="1" required>
        <button type="button" class="btn btn-danger btn-sm" onclick="removeDeductionRow(this)" title="Remove"><i class="fa fa-times"></i></button>
    `;
    container.appendChild(row);
    updateRowNumbers();
    
    var totalDays = window.totalDaysNeeded || 0;
    if (totalDays > 0) {
        setTimeout(function() {
            autoFillDeductionQuantities(totalDays);
        }, 200);
    }
}

function removeDeductionRow(btn) {
    var row = btn.closest('.deduction-row');
    if (row) {
        var container = document.getElementById('alternative_deduction_list');
        if (container.getElementsByClassName('deduction-row').length > 1) {
            row.remove();
            updateRowNumbers();
            var totalDays = window.totalDaysNeeded || 0;
            if (totalDays > 0) {
                autoFillDeductionQuantities(totalDays);
            }
        } else {
            alert('You must have at least one deduction row.');
        }
    }
}

function updateRowNumbers() {
    var rows = document.getElementsByClassName('deduction-row');
    for (var i = 0; i < rows.length; i++) {
        var span = rows[i].querySelector('.row-number');
        if (span) span.textContent = i + 1;
    }
}

// ===== UPDATE MODAL DAYS =====
function calculateUpdateDays() {
    var from = document.getElementById('update_leave_from');
    var to = document.getElementById('update_leave_to');
    var days = document.getElementById('update_number_of_days');
    if (from && to && days && from.value && to.value) {
        var d1 = new Date(from.value);
        var d2 = new Date(to.value);
        if (d2 >= d1) {
            days.value = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
        }
    }
}

function calculateAddDays() {
    var from = document.getElementById('add_leave_from');
    var to = document.getElementById('add_leave_to');
    var days = document.getElementById('add_number_of_days');
    if (from && to && days && from.value && to.value) {
        var d1 = new Date(from.value);
        var d2 = new Date(to.value);
        if (d2 >= d1) {
            days.value = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
        }
    }
}

// ===== LOAD LEDGER =====
function loadLedgerRecords(page, search) {
    var target = document.getElementById('ledger_data_target');
    var base = "<?php echo base_url(); ?>";
    search = search || '';
    $.ajax({
        url: base + "admin/leave_taken/get_records",
        type: "POST",
        dataType: "json",
        data: { page: page, search: search },
        success: function(res) {
            target.innerHTML = '';
            if (res.records && res.records.length > 0) {
                res.records.forEach(function(row) {
                    var action = '<a href="' + base + 'admin/leave_taken/view/' + row.id + '" class="btn btn-default btn-xs" title="View"><i class="fa fa-reorder"></i></a>';
                    var tr = document.createElement('tr');
                    tr.innerHTML = '<td><strong>' + (row.name || '') + ' ' + (row.surname || '') + '</strong><br><small class="text-muted">' + (row.employee_id || '') + '</small></td>' +
                        '<td>' + (row.leave_type_name || 'General') + '</td>' +
                        '<td>' + (row.leave_from || '') + ' to ' + (row.leave_to || '') + '</td>' +
                        '<td><span class="badge" style="background:#e8f0fe;color:#1a73e8;">' + (row.number_of_days || 0) + ' Days</span></td>' +
                        '<td><span class="status-badge ' + (row.status || 'Pending') + '">' + (row.status || 'Pending') + '</span></td>' +
                        '<td class="text-right no-print">' + action + '</td>';
                    target.appendChild(tr);
                });
                buildPagination(res.total_pages, res.current_page);
            } else {
                target.innerHTML = '<tr><td colspan="6" class="text-center text-muted" style="padding:20px;">No records found.</td></tr>';
                document.getElementById('ledger_pagination').innerHTML = '';
            }
        },
        error: function() { target.innerHTML = '<tr><td colspan="6" class="text-center text-danger" style="padding:20px;">Failed to load records.</td></tr>'; }
    });
}

function buildPagination(total, current) {
    var box = document.getElementById('ledger_pagination');
    if (!box) return;
    box.innerHTML = '';
    for (var i = 1; i <= total; i++) {
        var li = document.createElement('li');
        if (i === current) li.className = 'active';
        var a = document.createElement('a');
        a.href = '#';
        a.textContent = i;
        a.dataset.page = i;
        a.addEventListener('click', function(e) {
            e.preventDefault();
            loadLedgerRecords(parseInt(this.dataset.page), document.getElementById('ledger_search').value);
        });
        li.appendChild(a);
        box.appendChild(li);
    }
}

// ===== DOM READY =====
document.addEventListener('DOMContentLoaded', function() {
    var staffSelect = document.getElementById('form_staff_id');
    var typeSelect = document.getElementById('form_leave_type_id');
    var fromDate = document.getElementById('form_leave_from');
    var toDate = document.getElementById('form_leave_to');
    
    if (staffSelect) {
        staffSelect.addEventListener('change', function() {
            updateLeaveTypeBalances(this.value);
            checkLeaveBalance();
        });
        if (staffSelect.value) updateLeaveTypeBalances(staffSelect.value);
    }
    if (typeSelect) typeSelect.addEventListener('change', checkLeaveBalance);
    if (fromDate) {
        fromDate.addEventListener('change', function() { 
            calculateDays();
            checkLeaveBalance(); 
        });
    }
    if (toDate) {
        toDate.addEventListener('change', function() { 
            calculateDays();
            checkLeaveBalance(); 
        });
    }
    
    var upFrom = document.getElementById('update_leave_from');
    var upTo = document.getElementById('update_leave_to');
    if (upFrom) upFrom.addEventListener('change', calculateUpdateDays);
    if (upTo) upTo.addEventListener('change', calculateUpdateDays);
    
    var addFrom = document.getElementById('add_leave_from');
    var addTo = document.getElementById('add_leave_to');
    if (addFrom) addFrom.addEventListener('change', calculateAddDays);
    if (addTo) addTo.addEventListener('change', calculateAddDays);
    
    if (document.getElementById('ledger_data_target')) loadLedgerRecords(1);
    var search = document.getElementById('ledger_search');
    if (search) search.addEventListener('keyup', function() { loadLedgerRecords(1, this.value); });
    
    if (fromDate && fromDate.value && toDate && toDate.value) {
        calculateDays();
    }
});

// ===== CONFIRMATIONS =====
document.getElementById('delete_leave_form') && document.getElementById('delete_leave_form').addEventListener('submit', function(e) {
    if (!confirm('Are you sure you want to delete this record?')) e.preventDefault();
});
document.getElementById('status_change_form') && document.getElementById('status_change_form').addEventListener('submit', function(e) {
    if (!confirm('Are you sure you want to change the status?')) e.preventDefault();
});

// ===== FORM SUBMISSION =====
// ===== FORM SUBMISSION =====
document.getElementById('leave_entry_form') && document.getElementById('leave_entry_form').addEventListener('submit', function(e) {
    var staff_id = document.getElementById('form_staff_id').value;
    var leave_type_id = document.getElementById('form_leave_type_id').value;
    var leave_from = document.getElementById('form_leave_from').value;
    var leave_to = document.getElementById('form_leave_to').value;
    
    // Basic validation - required fields
    if (!staff_id || !leave_type_id || !leave_from || !leave_to) {
        e.preventDefault();
        alert('Please fill in all required fields (Staff, Leave Category, Date From, Date To).');
        return false;
    }
    
    // Get the alternative container
    var altContainer = document.getElementById('alternative_leave_container');
    var balanceAlert = document.getElementById('balance_alert');
    
    // Check if container is visible and has warning class
    var isAltVisible = altContainer && altContainer.style.display !== 'none' && altContainer.style.display !== '';
    var isWarning = balanceAlert && balanceAlert.className.indexOf('alert-warning') !== -1;
    
    // CASE 1: Container is HIDDEN (sufficient balance) - Submit directly
    if (!isAltVisible) {
        // Make sure we have a use_alternative value set (default to 'no' for sufficient balance)
        var useAltRadios = document.querySelectorAll('input[name="use_alternative"]');
        var hasChecked = false;
        useAltRadios.forEach(function(radio) {
            if (radio.checked) hasChecked = true;
        });
        if (!hasChecked && useAltRadios.length > 0) {
            // Set default to 'no' if nothing is checked
            document.querySelector('input[name="use_alternative"][value="no"]').checked = true;
        }
        return true; // Submit the form
    }
    
    // CASE 2: Container is VISIBLE but NOT a warning (success message) - Submit directly
    if (isAltVisible && !isWarning) {
        return true; // Submit the form
    }
    
    // CASE 3: Container is VISIBLE and HAS warning (insufficient balance) - User must choose
    if (isAltVisible && isWarning) {
        var useAlternative = document.querySelector('input[name="use_alternative"]:checked');
        
        // If no radio is checked, ask user to make a choice
        if (!useAlternative) {
            e.preventDefault();
            alert('Please select either "Yes, use alternatives" or "No, cancel request" to proceed.');
            return false;
        }
        
        // User selected "No" - confirm cancellation
        if (useAlternative.value == 'no') {
            if (!confirm('You have selected "No, cancel request" but there is insufficient balance. This will cancel the leave request. Are you sure?')) {
                e.preventDefault();
                return false;
            }
            return true; // Submit with 'no' value - controller will handle cancellation
        }
        
        // User selected "Yes" - validate alternatives
        if (useAlternative.value == 'yes') {
            var altSelects = document.querySelectorAll('select[name="alternative_leave_types[]"]');
            var hasAlt = false;
            altSelects.forEach(function(sel) {
                if (sel.value != '') hasAlt = true;
            });
            
            if (!hasAlt) {
                e.preventDefault();
                alert('You selected "Use Alternative Leave Types" but no alternative leave types are selected. Please select alternatives or choose "No, cancel request".');
                return false;
            }
            
            var qtyInputs = document.querySelectorAll('input[name="alternative_quantities[]"]');
            var totalAltDays = 0;
            qtyInputs.forEach(function(inp) {
                if (inp.value && parseInt(inp.value) > 0) {
                    totalAltDays += parseInt(inp.value);
                }
            });
            
            var daysNeeded = parseInt(document.getElementById('days_required_number').textContent) || 0;
            
            if (daysNeeded > 0 && totalAltDays < daysNeeded) {
                e.preventDefault();
                alert('Total alternative days (' + totalAltDays + ') is less than required (' + daysNeeded + ' days). Please adjust the quantities.');
                return false;
            }
            
            if (totalAltDays === 0) {
                e.preventDefault();
                alert('Please enter the number of days for the selected alternative leave types.');
                return false;
            }
        }
    }
    
    return true;
});
</script>

<script type="text/javascript">
// ============================================
// LEAVE MANAGEMENT SYSTEM - COMPLETE JS
// ============================================

// ===== STATUS MODAL =====
function openStatusModal(status) {
    document.getElementById('status_value').value = status;
    document.getElementById('status_change_text').textContent = status;
    $('#statusModal').modal('show');
}

// ===== FILE PREVIEW =====
function previewFiles(input) {
    var preview = document.getElementById('file_preview');
    preview.innerHTML = '';
    if (input.files && input.files.length > 0) {
        for (var i = 0; i < input.files.length; i++) {
            var file = input.files[i];
            var size = (file.size / 1024).toFixed(2);
            var ext = file.name.split('.').pop().toLowerCase();
            var icon = 'fa-file-o';
            if (['jpg','jpeg','png','gif'].indexOf(ext) > -1) icon = 'fa-file-image-o';
            else if (ext === 'pdf') icon = 'fa-file-pdf-o';
            else if (['doc','docx'].indexOf(ext) > -1) icon = 'fa-file-word-o';
            var div = document.createElement('div');
            div.className = 'file-item';
            div.innerHTML = '<i class="fa ' + icon + '"></i> ' + file.name + ' (' + size + ' KB)';
            preview.appendChild(div);
        }
    }
}

// ===== CALCULATE DAYS =====
function calculateDays() {
    var from = document.getElementById('form_leave_from');
    var to = document.getElementById('form_leave_to');
    var daysDisplay = document.getElementById('total_days_summary');
    var daysValue = document.getElementById('total_days_value');
    var daysDetail = document.getElementById('total_days_detail');
    var daysRequiredBox = document.getElementById('days_required_box');
    var daysRequiredNumber = document.getElementById('days_required_number');
    var daysRequiredDetail = document.getElementById('days_required_detail');
    var leaveQuantityBox = document.getElementById('leave_quantity_box');
    var leaveQuantityDisplay = document.getElementById('leave_quantity_display');
    var leaveQuantityDetail = document.getElementById('leave_quantity_detail');
    
    if (from && to && from.value && to.value) {
        var d1 = new Date(from.value);
        var d2 = new Date(to.value);
        if (d2 >= d1) {
            var diff = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
            
            daysDisplay.style.display = 'block';
            daysValue.textContent = diff + ' days';
            daysDetail.innerHTML = '<i class="fa fa-calendar"></i> From ' + from.value + ' to ' + to.value + ' (' + diff + ' days)';
            
            daysRequiredBox.style.display = 'block';
            daysRequiredNumber.textContent = diff;
            daysRequiredDetail.innerHTML = '<i class="fa fa-calendar"></i> ' + diff + ' day(s) needed for this leave request';
            
            if (leaveQuantityBox) {
                leaveQuantityBox.style.display = 'block';
                leaveQuantityDisplay.textContent = diff;
                leaveQuantityDetail.innerHTML = '<i class="fa fa-clock-o"></i> ' + diff + ' day(s) will be deducted from leave balance';
            }
            
            window.totalDaysNeeded = diff;
            
            var remainingLabel = document.getElementById('remaining_days_label');
            if (remainingLabel) {
                remainingLabel.textContent = diff;
            }
            
            autoFillDeductionQuantities(diff);
            
            return diff;
        } else {
            daysDisplay.style.display = 'none';
            daysRequiredBox.style.display = 'none';
            if (leaveQuantityBox) leaveQuantityBox.style.display = 'none';
        }
    } else {
        daysDisplay.style.display = 'none';
        daysRequiredBox.style.display = 'none';
        if (leaveQuantityBox) leaveQuantityBox.style.display = 'none';
    }
    return 0;
}

// ===== AUTO-FILL DEDUCTION QUANTITIES =====
function autoFillDeductionQuantities(totalDays) {
    if (!totalDays || totalDays <= 0) return;
    
    var deductionRows = document.querySelectorAll('.deduction-row');
    var remaining = totalDays;
    var totalAllocated = 0;
    
    deductionRows.forEach(function(row, index) {
        var qtyInput = row.querySelector('input[name="alternative_quantities[]"]');
        var select = row.querySelector('select[name="alternative_leave_types[]"]');
        
        if (select && select.value && qtyInput) {
            var selectedOption = select.options[select.selectedIndex];
            var balanceText = selectedOption.text;
            var balance = 0;
            var match = balanceText.match(/\((\d+)\s*days?\)/);
            if (match) {
                balance = parseInt(match[1]);
            }
            
            if (balance > 0 && remaining > 0) {
                var toAllocate = Math.min(balance, remaining);
                qtyInput.value = toAllocate;
                remaining -= toAllocate;
                totalAllocated += toAllocate;
            }
        }
    });
    
    var remainingLabel = document.getElementById('remaining_days_label');
    if (remainingLabel) {
        var remainingDays = totalDays - totalAllocated;
        remainingLabel.textContent = remainingDays > 0 ? remainingDays : 0;
        remainingLabel.style.color = remainingDays > 0 ? '#dc3545' : '#28a745';
    }
}

// ===== UPDATE LEAVE TYPE BALANCES =====
function updateLeaveTypeBalances(staff_id) {
    if (!staff_id) {
        document.querySelectorAll('#form_leave_type_id option').forEach(function(opt) {
            if (opt.value != '') {
                var span = opt.querySelector('.leave-balance-text');
                if (span) span.textContent = '(Select staff first)';
            }
        });
        document.getElementById('leave_balance_hint').innerHTML = '<i class="fa fa-info-circle"></i> Select a staff member to see available leave balance';
        return;
    }
    
    var base_url = "<?php echo base_url(); ?>";
    $.ajax({
        url: base_url + "admin/leave_taken/get_staff_leave_balances",
        type: "POST",
        dataType: "json",
        data: { staff_id: staff_id },
        success: function(response) {
            if (response.status == 'success' && response.balances) {
                document.querySelectorAll('#form_leave_type_id option').forEach(function(opt) {
                    if (opt.value != '') {
                        var leaveId = parseInt(opt.value);
                        var span = opt.querySelector('.leave-balance-text');
                        if (span) {
                            var found = false;
                            response.balances.forEach(function(bal) {
                                if (bal.leave_type_id == leaveId) {
                                    found = true;
                                    var balance = bal.balance;
                                    var alloted = bal.alloted;
                                    if (alloted > 0) {
                                        if (balance <= 0) {
                                            span.innerHTML = '<span class="balance-zero"> (0 available)</span>';
                                            opt.style.color = '#dc3545';
                                        } else {
                                            span.innerHTML = '<span class="balance-available"> (' + balance + ' available)</span>';
                                            opt.style.color = '#28a745';
                                        }
                                    } else {
                                        span.innerHTML = '<span class="balance-zero"> (No balance)</span>';
                                        opt.style.color = '#999';
                                    }
                                }
                            });
                            if (!found) {
                                span.innerHTML = '<span class="balance-zero"> (No data)</span>';
                                opt.style.color = '#999';
                            }
                        }
                    }
                });
                
                var hasBalance = false;
                response.balances.forEach(function(bal) {
                    if (bal.balance > 0) hasBalance = true;
                });
                if (hasBalance) {
                    document.getElementById('leave_balance_hint').innerHTML = '<i class="fa fa-check-circle" style="color:#28a745;"></i> <span style="color:#28a745;">Green</span> = Available, <span style="color:#dc3545;">Red</span> = No balance';
                } else {
                    document.getElementById('leave_balance_hint').innerHTML = '<i class="fa fa-exclamation-triangle" style="color:#fbbc04;"></i> No leave balance available. Please allocate leave first.';
                }
            }
        },
        error: function() {
            console.log('Failed to fetch leave balances');
        }
    });
}

// ===== CHECK LEAVE BALANCE =====
function checkLeaveBalance() {
    var staff_id = document.getElementById('form_staff_id').value;
    var leave_type_id = document.getElementById('form_leave_type_id').value;
    var leave_from = document.getElementById('form_leave_from').value;
    var leave_to = document.getElementById('form_leave_to').value;
    
    if (!staff_id || !leave_type_id || !leave_from || !leave_to) {
        return;
    }
    
    var daysNeeded = calculateDays();
    if (daysNeeded <= 0) return;
    
    var base_url = "<?php echo base_url(); ?>";
    $.ajax({
        url: base_url + "admin/leave_taken/check_balance",
        type: "POST",
        dataType: "json",
        data: { 
            staff_id: staff_id, 
            leave_type_id: leave_type_id, 
            leave_from: leave_from, 
            leave_to: leave_to 
        },
        success: function(response) {
            var container = document.getElementById('alternative_leave_container');
            var msg = document.getElementById('balance_message');
            var altSelect = document.getElementById('alternative_leave_type_id');
            var altInfo = document.getElementById('alternative_balance_info');
            var deductionContainer = document.getElementById('deduction_container');
            var remainingLabel = document.getElementById('remaining_days_label');
            
            if (remainingLabel) {
                remainingLabel.textContent = daysNeeded;
            }
            
            var balDisplay = document.getElementById('balance_display_container');
            if (balDisplay) {
                balDisplay.style.display = 'block';
                var currentBal = 0, alloted = 0, taken = 0;
                if (response.all_balances) {
                    response.all_balances.forEach(function(b) {
                        if (b.leave_type_id == leave_type_id) { 
                            currentBal = b.balance; 
                            alloted = b.alloted; 
                            taken = b.taken; 
                        }
                    });
                }
                document.getElementById('display_alloted').textContent = alloted || 0;
                document.getElementById('display_taken').textContent = taken || 0;
                var balEl = document.getElementById('display_balance');
                balEl.textContent = currentBal;
                balEl.style.color = currentBal >= daysNeeded ? '#28a745' : '#dc3545';
            }
            
            altSelect.innerHTML = '<option value="">-- Select Alternative --</option>';
            var hasAlternatives = false;
            if (response.all_leave_types) {
                response.all_leave_types.forEach(function(alt) {
                    if (alt.leave_type_id == leave_type_id) return;
                    if (alt.balance > 0) {
                        hasAlternatives = true;
                        var opt = document.createElement('option');
                        opt.value = alt.leave_type_id;
                        var displayText = alt.leave_type_name + ' (Available: ' + alt.balance + ' days)';
                        if (alt.balance < daysNeeded) {
                            displayText += ' ⚠️ Partial';
                            opt.style.color = '#fbbc04';
                        } else {
                            opt.style.color = '#28a745';
                        }
                        opt.text = displayText;
                        altSelect.appendChild(opt);
                    }
                });
            }
            
            if (response.available) {
                container.style.display = 'none';
                document.querySelector('input[name="use_alternative"][value="yes"]').disabled = true;
                document.querySelector('input[name="use_alternative"][value="no"]').disabled = true;
                document.querySelector('input[name="use_alternative"][value="no"]').checked = true;
                deductionContainer.style.display = 'none';
                msg.innerHTML = '✅ Sufficient balance: <strong>' + currentBal + '</strong> days (Required: ' + daysNeeded + ' days)';
                container.style.display = 'block';
                container.style.borderLeft = '3px solid #28a745';
                document.getElementById('balance_alert').className = 'alert alert-success';
            } else {
                container.style.display = 'block';
                container.style.borderLeft = '3px solid #dc3545';
                document.getElementById('balance_alert').className = 'alert alert-warning';
                
                var msgText = '⚠️ Insufficient balance. Available: <strong>' + currentBal + 
                    '</strong> days, Required: <strong>' + daysNeeded + '</strong> days';
                
                if (currentBal > 0) {
                    msgText += '<br><small>You have ' + currentBal + ' days available. You still need ' + 
                        (daysNeeded - currentBal) + ' more days from alternatives.</small>';
                }
                msg.innerHTML = msgText;
                
                if (hasAlternatives) {
                    var firstRow = document.querySelector('.deduction-row');
                    if (firstRow) {
                        var select = firstRow.querySelector('select');
                        if (select) {
                            select.innerHTML = '<option value="">-- Select Leave Type --</option>';
                            response.all_leave_types.forEach(function(a) {
                                if (a.leave_type_id != leave_type_id && a.balance > 0) {
                                    var opt = document.createElement('option');
                                    opt.value = a.leave_type_id;
                                    var txt = a.leave_type_name + ' (' + a.balance + ' days)';
                                    if (a.balance < daysNeeded) {
                                        txt += ' ⚠️ Partial';
                                        opt.style.color = '#fbbc04';
                                    } else {
                                        opt.style.color = '#28a745';
                                    }
                                    opt.text = txt;
                                    select.appendChild(opt);
                                }
                            });
                        }
                    }
                    
                    deductionContainer.style.display = 'block';
                    document.querySelector('input[name="use_alternative"][value="yes"]').disabled = false;
                    document.querySelector('input[name="use_alternative"][value="no"]').disabled = false;
                    document.querySelector('input[name="use_alternative"][value="no"]').checked = true;
                    altInfo.innerHTML = '✅ Select alternative leave types below for deduction. The required days will be auto-calculated.';
                    altInfo.style.color = '#28a745';
                    
                    setTimeout(function() {
                        autoFillDeductionQuantities(daysNeeded);
                    }, 300);
                } else {
                    deductionContainer.style.display = 'none';
                    document.querySelector('input[name="use_alternative"][value="yes"]').disabled = true;
                    document.querySelector('input[name="use_alternative"][value="no"]').disabled = false;
                    document.querySelector('input[name="use_alternative"][value="no"]').checked = true;
                    altInfo.innerHTML = '❌ No alternative leave types available.';
                    altInfo.style.color = '#dc3545';
                }
            }
        },
        error: function() { 
            console.log('Balance check failed.'); 
        }
    });
}

// ===== DEDUCTION ROWS =====
function addDeductionRow() {
    var container = document.getElementById('alternative_deduction_list');
    var rowCount = container.getElementsByClassName('deduction-row').length + 1;
    var altSelect = document.getElementById('alternative_leave_type_id');
    var options = altSelect.options;
    var availableTypes = [];
    for (var i = 0; i < options.length; i++) {
        if (options[i].value != '') {
            availableTypes.push({ value: options[i].value, text: options[i].text });
        }
    }
    if (availableTypes.length === 0) {
        alert('No alternative leave types available for deduction.');
        return;
    }
    var row = document.createElement('div');
    row.className = 'deduction-row';
    row.innerHTML = `
        <span class="row-number">${rowCount}</span>
        <select name="alternative_leave_types[]" class="form-control" style="flex:2;" required>
            <option value="">-- Select Leave Type --</option>
            ${availableTypes.map(t => `<option value="${t.value}">${t.text}</option>`).join('')}
        </select>
        <input type="number" name="alternative_quantities[]" class="form-control" style="flex:1;width:80px;" placeholder="Days" min="1" required>
        <button type="button" class="btn btn-danger btn-sm" onclick="removeDeductionRow(this)" title="Remove"><i class="fa fa-times"></i></button>
    `;
    container.appendChild(row);
    updateRowNumbers();
    
    var totalDays = window.totalDaysNeeded || 0;
    if (totalDays > 0) {
        setTimeout(function() {
            autoFillDeductionQuantities(totalDays);
        }, 200);
    }
}

function removeDeductionRow(btn) {
    var row = btn.closest('.deduction-row');
    if (row) {
        var container = document.getElementById('alternative_deduction_list');
        if (container.getElementsByClassName('deduction-row').length > 1) {
            row.remove();
            updateRowNumbers();
            var totalDays = window.totalDaysNeeded || 0;
            if (totalDays > 0) {
                autoFillDeductionQuantities(totalDays);
            }
        } else {
            alert('You must have at least one deduction row.');
        }
    }
}

function updateRowNumbers() {
    var rows = document.getElementsByClassName('deduction-row');
    for (var i = 0; i < rows.length; i++) {
        var span = rows[i].querySelector('.row-number');
        if (span) span.textContent = i + 1;
    }
}

// ===== UPDATE MODAL DAYS =====
function calculateUpdateDays() {
    var from = document.getElementById('update_leave_from');
    var to = document.getElementById('update_leave_to');
    var days = document.getElementById('update_number_of_days');
    if (from && to && days && from.value && to.value) {
        var d1 = new Date(from.value);
        var d2 = new Date(to.value);
        if (d2 >= d1) {
            days.value = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
        }
    }
}

function calculateAddDays() {
    var from = document.getElementById('add_leave_from');
    var to = document.getElementById('add_leave_to');
    var days = document.getElementById('add_number_of_days');
    if (from && to && days && from.value && to.value) {
        var d1 = new Date(from.value);
        var d2 = new Date(to.value);
        if (d2 >= d1) {
            days.value = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
        }
    }
}

// ===== LOAD LEDGER =====
function loadLedgerRecords(page, search) {
    var target = document.getElementById('ledger_data_target');
    var base = "<?php echo base_url(); ?>";
    search = search || '';
    $.ajax({
        url: base + "admin/leave_taken/get_records",
        type: "POST",
        dataType: "json",
        data: { page: page, search: search },
        success: function(res) {
            target.innerHTML = '';
            if (res.records && res.records.length > 0) {
                res.records.forEach(function(row) {
                    var action = '<a href="' + base + 'admin/leave_taken/view/' + row.id + '" class="btn btn-default btn-xs" title="View"><i class="fa fa-reorder"></i></a>';
                    var tr = document.createElement('tr');
                    tr.innerHTML = '<td><strong>' + (row.name || '') + ' ' + (row.surname || '') + '</strong><br><small class="text-muted">' + (row.employee_id || '') + '</small></td>' +
                        '<td>' + (row.leave_type_name || 'General') + '</td>' +
                        '<td>' + (row.leave_from || '') + ' to ' + (row.leave_to || '') + '</td>' +
                        '<td><span class="badge" style="background:#e8f0fe;color:#1a73e8;">' + (row.number_of_days || 0) + ' Days</span></td>' +
                        '<td><span class="status-badge ' + (row.status || 'Pending') + '">' + (row.status || 'Pending') + '</span></td>' +
                        '<td class="text-right no-print">' + action + '</td>';
                    target.appendChild(tr);
                });
                buildPagination(res.total_pages, res.current_page);
            } else {
                target.innerHTML = '<tr><td colspan="6" class="text-center text-muted" style="padding:20px;">No records found.</td></tr>';
                document.getElementById('ledger_pagination').innerHTML = '';
            }
        },
        error: function() { 
            target.innerHTML = '<tr><td colspan="6" class="text-center text-danger" style="padding:20px;">Failed to load records.</td></tr>'; 
        }
    });
}

function buildPagination(total, current) {
    var box = document.getElementById('ledger_pagination');
    if (!box) return;
    box.innerHTML = '';
    for (var i = 1; i <= total; i++) {
        var li = document.createElement('li');
        if (i === current) li.className = 'active';
        var a = document.createElement('a');
        a.href = '#';
        a.textContent = i;
        a.dataset.page = i;
        a.addEventListener('click', function(e) {
            e.preventDefault();
            loadLedgerRecords(parseInt(this.dataset.page), document.getElementById('ledger_search').value);
        });
        li.appendChild(a);
        box.appendChild(li);
    }
}

// ============================================
// DUAL SUBMISSION HANDLERS
// ============================================

// ===== DOM READY =====
document.addEventListener('DOMContentLoaded', function() {
    // Initialize form elements
    var staffSelect = document.getElementById('form_staff_id');
    var typeSelect = document.getElementById('form_leave_type_id');
    var fromDate = document.getElementById('form_leave_from');
    var toDate = document.getElementById('form_leave_to');
    
    // Staff selection change
    if (staffSelect) {
        staffSelect.addEventListener('change', function() {
            updateLeaveTypeBalances(this.value);
            checkLeaveBalance();
        });
        if (staffSelect.value) updateLeaveTypeBalances(staffSelect.value);
    }
    
    // Leave type change
    if (typeSelect) {
        typeSelect.addEventListener('change', checkLeaveBalance);
    }
    
    // Date changes
    if (fromDate) {
        fromDate.addEventListener('change', function() { 
            calculateDays();
            checkLeaveBalance(); 
        });
    }
    if (toDate) {
        toDate.addEventListener('change', function() { 
            calculateDays();
            checkLeaveBalance(); 
        });
    }
    
    // Update modal date changes
    var upFrom = document.getElementById('update_leave_from');
    var upTo = document.getElementById('update_leave_to');
    if (upFrom) upFrom.addEventListener('change', calculateUpdateDays);
    if (upTo) upTo.addEventListener('change', calculateUpdateDays);
    
    // Additional leave modal date changes
    var addFrom = document.getElementById('add_leave_from');
    var addTo = document.getElementById('add_leave_to');
    if (addFrom) addFrom.addEventListener('change', calculateAddDays);
    if (addTo) addTo.addEventListener('change', calculateAddDays);
    
    // Load ledger records
    if (document.getElementById('ledger_data_target')) loadLedgerRecords(1);
    var search = document.getElementById('ledger_search');
    if (search) search.addEventListener('keyup', function() { loadLedgerRecords(1, this.value); });
    
    // Initial calculation if dates are pre-filled
    if (fromDate && fromDate.value && toDate && toDate.value) {
        calculateDays();
    }
    
    // ===== SUBMIT WITH DEDUCTIONS HANDLER =====
    var submitWithDeductions = document.getElementById('submit_leave_btn');
    if (submitWithDeductions) {
        submitWithDeductions.addEventListener('click', function(e) {
            e.preventDefault();
            var form = document.getElementById('leave_entry_form');
            
            // Set form action
            form.action = '<?php echo base_url("admin/leave_taken/save_with_deductions"); ?>';
            
            // Add hidden field to identify submission type
            var flag = document.getElementById('submit_type_flag');
            if (flag) flag.remove();
            var hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'submit_type';
            hiddenInput.value = 'with_deductions';
            hiddenInput.id = 'submit_type_flag';
            form.appendChild(hiddenInput);
            
            // Validate with deductions
            if (validateWithDeductions(form)) {
                form.submit();
            }
        });
    }
    
    // ===== SUBMIT DIRECT (NO DEDUCTIONS) HANDLER =====
    var submitDirect = document.getElementById('submit_leave_direct_btn');
    if (submitDirect) {
        submitDirect.addEventListener('click', function(e) {
            e.preventDefault();
            var form = document.getElementById('leave_entry_form');
            
            // Set form action
            form.action = '<?php echo base_url("admin/leave_taken/save_direct"); ?>';
            
            // Add hidden field to identify submission type
            var flag = document.getElementById('submit_type_flag');
            if (flag) flag.remove();
            var hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'submit_type';
            hiddenInput.value = 'direct';
            hiddenInput.id = 'submit_type_flag';
            form.appendChild(hiddenInput);
            
            // Validate direct submission
            if (validateDirectSubmission(form)) {
                form.submit();
            }
        });
    }
});

// ============================================
// VALIDATE WITH DEDUCTIONS
// ============================================
function validateWithDeductions(form) {
    var staff_id = document.getElementById('form_staff_id').value;
    var leave_type_id = document.getElementById('form_leave_type_id').value;
    var leave_from = document.getElementById('form_leave_from').value;
    var leave_to = document.getElementById('form_leave_to').value;
    
    // Basic validation
    if (!staff_id || !leave_type_id || !leave_from || !leave_to) {
        alert('Please fill in all required fields (Staff, Leave Category, Date From, Date To).');
        return false;
    }
    
    var d1 = new Date(leave_from);
    var d2 = new Date(leave_to);
    if (d2 < d1) {
        alert('"Date To" must be after or equal to "Date From".');
        return false;
    }
    
    var altContainer = document.getElementById('alternative_leave_container');
    var balanceAlert = document.getElementById('balance_alert');
    
    var isAltVisible = altContainer && altContainer.style.display !== 'none' && altContainer.style.display !== '';
    var isWarning = balanceAlert && balanceAlert.className.indexOf('alert-warning') !== -1;
    
    // CASE 1: Container is HIDDEN (sufficient balance)
    if (!isAltVisible) {
        if (!confirm('Leave balance is sufficient. Submit with primary deduction?')) {
            return false;
        }
        return true;
    }
    
    // CASE 2: Container is VISIBLE but NOT a warning (success message)
    if (isAltVisible && !isWarning) {
        if (!confirm('Leave balance is sufficient. Submit with primary deduction?')) {
            return false;
        }
        return true;
    }
    
    // CASE 3: Container is VISIBLE and HAS warning (insufficient balance)
    if (isAltVisible && isWarning) {
        var useAlternative = document.querySelector('input[name="use_alternative"]:checked');
        
        if (!useAlternative) {
            alert('Please select either "Yes, use alternatives" or "No, cancel request" to proceed.');
            return false;
        }
        
        if (useAlternative.value == 'no') {
            if (!confirm('You have selected "No, cancel request" but there is insufficient balance. This will cancel the leave request. Are you sure?')) {
                return false;
            }
            return true;
        }
        
        if (useAlternative.value == 'yes') {
            var altSelects = document.querySelectorAll('select[name="alternative_leave_types[]"]');
            var hasAlt = false;
            altSelects.forEach(function(sel) {
                if (sel.value != '') hasAlt = true;
            });
            
            if (!hasAlt) {
                alert('You selected "Use Alternative Leave Types" but no alternative leave types are selected. Please select alternatives or choose "No, cancel request".');
                return false;
            }
            
            var qtyInputs = document.querySelectorAll('input[name="alternative_quantities[]"]');
            var totalAltDays = 0;
            var hasValidQty = false;
            qtyInputs.forEach(function(inp) {
                var val = parseInt(inp.value);
                if (val > 0) {
                    totalAltDays += val;
                    hasValidQty = true;
                }
            });
            
            var daysNeeded = parseInt(document.getElementById('days_required_number').textContent) || 0;
            
            if (!hasValidQty) {
                alert('Please enter the number of days for at least one selected alternative leave type.');
                return false;
            }
            
            if (daysNeeded > 0 && totalAltDays < daysNeeded) {
                alert('Total alternative days (' + totalAltDays + ') is less than required (' + daysNeeded + ' days). Please adjust the quantities.');
                return false;
            }
            
            if (!confirm('Submit leave with ' + totalAltDays + ' days from alternative leave types? This will deduct from the selected leave balances.')) {
                return false;
            }
        }
    }
    
    return true;
}

// ============================================
// VALIDATE DIRECT SUBMISSION (NO DEDUCTIONS)
// ============================================
function validateDirectSubmission(form) {
    var staff_id = document.getElementById('form_staff_id').value;
    var leave_type_id = document.getElementById('form_leave_type_id').value;
    var leave_from = document.getElementById('form_leave_from').value;
    var leave_to = document.getElementById('form_leave_to').value;
    
    // Basic validation
    if (!staff_id || !leave_type_id || !leave_from || !leave_to) {
        alert('Please fill in all required fields (Staff, Leave Category, Date From, Date To).');
        return false;
    }
    
    var d1 = new Date(leave_from);
    var d2 = new Date(leave_to);
    if (d2 < d1) {
        alert('"Date To" must be after or equal to "Date From".');
        return false;
    }
    
    // Check for insufficient balance warning
    var altContainer = document.getElementById('alternative_leave_container');
    var balanceAlert = document.getElementById('balance_alert');
    
    var isAltVisible = altContainer && altContainer.style.display !== 'none' && altContainer.style.display !== '';
    var isWarning = balanceAlert && balanceAlert.className.indexOf('alert-warning') !== -1;
    
    // If there's insufficient balance, warn the user
    if (isAltVisible && isWarning) {
        if (!confirm('⚠️ Insufficient leave balance! Submitting directly may cause negative balance. Are you sure you want to continue?')) {
            return false;
        }
    }
    
    // Set use_alternative to 'no' for direct submission
    var useAltRadios = document.querySelectorAll('input[name="use_alternative"]');
    if (useAltRadios.length > 0) {
        document.querySelector('input[name="use_alternative"][value="no"]').checked = true;
    }
    
    // Confirm direct submission
    if (!confirm('You are submitting leave without any deductions. This will not affect the leave balance. Continue?')) {
        return false;
    }
    
    return true;
}

// ============================================
// CONFIRMATIONS FOR MODALS
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    var deleteForm = document.getElementById('delete_leave_form');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to delete this record?')) {
                e.preventDefault();
            }
        });
    }
    
    var statusForm = document.getElementById('status_change_form');
    if (statusForm) {
        statusForm.addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to change the status?')) {
                e.preventDefault();
            }
        });
    }
    
    var updateForm = document.getElementById('update_leave_form');
    if (updateForm) {
        updateForm.addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to update this leave record?')) {
                e.preventDefault();
            }
        });
    }
    
    var additionalForm = document.getElementById('add_additional_leave_form');
    if (additionalForm) {
        additionalForm.addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to add additional leave for this staff?')) {
                e.preventDefault();
            }
        });
    }
});

// ============================================
// ADDITIONAL LEAVE FUNCTIONS
// ============================================

function loadAdditionalLeaves(staffLeaveTakenId) {
    var base_url = "<?php echo base_url(); ?>";
    $.ajax({
        url: base_url + "admin/leave_taken/get_additional_leaves",
        type: "POST",
        dataType: "json",
        data: { staff_leave_taken_id: staffLeaveTakenId },
        success: function(response) {
            if (response.status == 'success' && response.additional) {
                var container = document.getElementById('additional_leaves_container');
                if (container) {
                    container.innerHTML = '';
                    if (response.additional.length > 0) {
                        response.additional.forEach(function(add) {
                            var div = document.createElement('div');
                            div.className = 'additional-leave-item';
                            div.innerHTML = `
                                <div style="display:flex;justify-content:space-between;">
                                    <span class="badge-days">${add.number_of_days || 0} Days</span>
                                    <small class="text-muted">${add.updated_at || ''}</small>
                                </div>
                                <div style="font-size:13px;color:#555;">
                                    ${add.leave_from || ''} → ${add.leave_to || ''}
                                </div>
                                ${add.note ? `<div style="font-size:12px;font-style:italic;color:#777;">"${add.note}"</div>` : ''}
                            `;
                            container.appendChild(div);
                        });
                    } else {
                        container.innerHTML = '<p class="text-muted text-center" style="margin:15px 0;">No additional leaves.</p>';
                    }
                }
            }
        },
        error: function() {
            console.log('Failed to load additional leaves');
        }
    });
}

// ============================================
// UTILITY FUNCTIONS
// ============================================

function resetLeaveForm() {
    var form = document.getElementById('leave_entry_form');
    if (form) {
        form.reset();
        document.getElementById('file_preview').innerHTML = '';
        document.getElementById('total_days_summary').style.display = 'none';
        document.getElementById('days_required_box').style.display = 'none';
        document.getElementById('leave_quantity_box').style.display = 'none';
        document.getElementById('alternative_leave_container').style.display = 'none';
        document.getElementById('balance_display_container').style.display = 'none';
        document.getElementById('deduction_container').style.display = 'none';
        
        var altSelect = document.getElementById('alternative_leave_type_id');
        if (altSelect) altSelect.innerHTML = '<option value="">-- Select Alternative --</option>';
        var dedList = document.getElementById('alternative_deduction_list');
        if (dedList) {
            dedList.innerHTML = `
                <div class="deduction-row">
                    <span class="row-number">1</span>
                    <select name="alternative_leave_types[]" class="form-control" style="flex:2;" required>
                        <option value="">-- Select Leave Type --</option>
                    </select>
                    <input type="number" name="alternative_quantities[]" class="form-control" style="flex:1;width:80px;" placeholder="Days" min="1" required>
                    <button type="button" class="btn btn-danger btn-sm" onclick="removeDeductionRow(this)" title="Remove">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            `;
        }
        window.totalDaysNeeded = 0;
        document.getElementById('leave_quantity_display').textContent = '0';
    }
}

function printLeaveDetails() {
    window.print();
}

function exportLeaveData() {
    var base_url = "<?php echo base_url(); ?>";
    window.location.href = base_url + "admin/leave_taken/export_csv";
}

function toggleAlternativeDetails() {
    var container = document.getElementById('alternative_leave_container');
    if (container) {
        if (container.style.display === 'none' || container.style.display === '') {
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
        }
    }
}

function validateFileSize(input, maxSize) {
    maxSize = maxSize || 2048;
    if (input.files) {
        for (var i = 0; i < input.files.length; i++) {
            var file = input.files[i];
            if (file.size > maxSize * 1024) {
                alert('File "' + file.name + '" exceeds the maximum size of ' + maxSize + 'KB.');
                input.value = '';
                document.getElementById('file_preview').innerHTML = '';
                return false;
            }
        }
    }
    return true;
}

function autoRefreshLedger() {
    setInterval(function() {
        var search = document.getElementById('ledger_search');
        if (search) {
            loadLedgerRecords(1, search.value);
        } else {
            loadLedgerRecords(1);
        }
    }, 30000);
}

// ============================================
// EVENT LISTENERS FOR DYNAMIC ELEMENTS
// ============================================

document.addEventListener('change', function(e) {
    if (e.target && e.target.name === 'alternative_leave_types[]') {
        var totalDays = window.totalDaysNeeded || 0;
        if (totalDays > 0) {
            autoFillDeductionQuantities(totalDays);
        }
    }
});

document.addEventListener('input', function(e) {
    if (e.target && e.target.name === 'alternative_quantities[]') {
        var totalDays = window.totalDaysNeeded || 0;
        if (totalDays > 0) {
            var totalAltDays = 0;
            var qtyInputs = document.querySelectorAll('input[name="alternative_quantities[]"]');
            qtyInputs.forEach(function(inp) {
                var val = parseInt(inp.value);
                if (val > 0) totalAltDays += val;
            });
            var remainingLabel = document.getElementById('remaining_days_label');
            if (remainingLabel) {
                var remaining = totalDays - totalAltDays;
                remainingLabel.textContent = remaining > 0 ? remaining : 0;
                remainingLabel.style.color = remaining > 0 ? '#dc3545' : '#28a745';
            }
        }
    }
});

// ============================================
// INITIALIZATION
// ============================================

console.log('Leave Management System initialized successfully!');
console.log('Features: Dual Submission, Balance Checks, Deductions, Leave Quantity, Additional Leaves');
console.log('Total Days Needed: ' + (window.totalDaysNeeded || 0));

</script>

