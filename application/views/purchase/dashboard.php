<style>
/* Styling for Table Issue Status Indicators */
tr.row-has-issue {
    background-color: #f2dede !important; /* Soft red background for active issues */
}

tr.row-issue-fixed {
    background-color: #e8f8f5 !important; /* Soft green background for fixed issues */
}

.badge-issue-found {
    color: red;
    font-weight: bold;
    padding: 3px 6px;
    border-radius: 3px;
    display: inline-block;
    animation: pulse-red 1.2s infinite alternate;
}

.badge-issue-fixed {
    color: green;
    font-weight: bold;
    padding: 3px 6px;
    border-radius: 3px;
    display: inline-block;
}

.badge-issue-notfound {
    color: #8a6d3b;
    padding: 3px 6px;
    border-radius: 3px;
    display: inline-block;
}

.text-issue {
    color: #dd4b39 !important;
    font-weight: bold;
}

@keyframes pulse-red {
    0% { opacity: 1; transform: scale(1); }
    100% { opacity: 0.65; transform: scale(1.02); }
}

/* Compact KPI Cards (Smaller Flexbox/Grid Layout) */
.kpi-row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -5px;
    margin-left: -5px;
}

.kpi-row [class*="col-"] {
    padding-right: 5px;
    padding-left: 5px;
}

.small-box.kpi-box-sm {
    border-radius: 4px;
    margin-bottom: 12px;
    padding: 8px 12px;
    position: relative;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.small-box.kpi-box-sm .inner {
    padding: 2px 5px;
}

.small-box.kpi-box-sm .inner h3 {
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 2px 0;
    white-space: nowrap;
}

.small-box.kpi-box-sm .inner p {
    font-size: 11px;
    margin: 0;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    opacity: 0.9;
}

.small-box.kpi-box-sm .icon {
    top: 2px;
    right: 8px;
    font-size: 36px;
    opacity: 0.25;
    transition: all .3s linear;
}

.small-box.kpi-box-sm:hover .icon {
    font-size: 40px;
    opacity: 0.35;
}

/* Fixed Table Layout to Prevent Column Shift */
.fixed-purchase-table {
    table-layout: fixed !important;
    width: 100% !important;
}

.fixed-purchase-table th, 
.fixed-purchase-table td {
    vertical-align: middle !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Action Buttons Container Alignment */
.action-btn-group {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 3px;
    flex-wrap: nowrap;
}

.action-btn-group .btn {
    white-space: nowrap;
    padding: 2px 6px;
    font-size: 11px;
}
</style>

<div class="content-wrapper">
    <section class="content" style="padding-top: 10px;">
        <?php echo $this->session->flashdata('msg'); ?>

        <!-- Smaller Compact KPI Summary Cards -->
        <div class="row kpi-row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                <div class="small-box bg-aqua kpi-box-sm">
                    <div class="inner">
                        <h3><?php echo isset($stats['total_purchases']) ? $stats['total_purchases'] : 0; ?></h3>
                        <p>Total Active Purchases</p>
                    </div>
                    <div class="icon"><i class="fa fa-list"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                <div class="small-box bg-green kpi-box-sm">
                    <div class="inner">
                        <h3><?php echo number_format(isset($stats['total_completed_amount']) ? $stats['total_completed_amount'] : 0, 2); ?></h3>
                        <p>Completed Purchases ($)</p>
                    </div>
                    <div class="icon"><i class="fa fa-check-circle"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                <div class="small-box bg-yellow kpi-box-sm">
                    <div class="inner">
                        <h3><?php echo isset($stats['total_pending']) ? $stats['total_pending'] : 0; ?></h3>
                        <p>Pending Purchases</p>
                    </div>
                    <div class="icon"><i class="fa fa-clock-o"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                <div class="small-box bg-red kpi-box-sm">
                    <div class="inner">
                        <h3><?php echo number_format(isset($stats['total_pending_amount']) ? $stats['total_pending_amount'] : 0, 2); ?></h3>
                        <p>Pending Amount ($)</p>
                    </div>
                    <div class="icon"><i class="fa fa-money"></i></div>
                </div>
            </div>
        </div>

        <!-- Filter & Table Box -->
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title" style="font-size: 15px;">Purchase Records</h3>
                <div class="box-tools pull-right">
                    <a href="<?php echo base_url('admin/purchase_management/add'); ?>" class="btn btn-xs btn-primary"><i class="fa fa-plus"></i> Add New Purchase</a>
                </div>
            </div>

            <div class="box-body">
                <!-- Search & Filters -->
                <form method="get" action="<?php echo base_url('admin/purchase_management/dashboard'); ?>" class="form-inline mb-3">
                    <div class="form-group" style="margin-right: 8px;">
                        <label style="font-size: 12px;">Department: </label>
                        <select name="department_id" class="form-control input-sm">
                            <option value="">All Departments</option>
                            <?php if(!empty($departments)): foreach ($departments as $dept): ?>
                                <option value="<?php echo $dept['id']; ?>" <?php echo (isset($filters['department_id']) && $filters['department_id'] == $dept['id']) ? 'selected' : ''; ?>><?php echo $dept['department_name']; ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>

                    <div class="form-group" style="margin-right: 8px;">
                        <label style="font-size: 12px;">Status: </label>
                        <select name="status" class="form-control input-sm">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo (isset($filters['status']) && $filters['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="Completed" <?php echo (isset($filters['status']) && $filters['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-right: 8px;">
                        <label style="font-size: 12px;">Issue Status: </label>
                        <select name="issue_filter" class="form-control input-sm">
                            <option value="">All</option>
                            <option value="Found" <?php echo (isset($filters['issue_filter']) && $filters['issue_filter'] == 'Found') ? 'selected' : ''; ?>>Issue Found</option>
                            <option value="Issue Fixed" <?php echo (isset($filters['issue_filter']) && $filters['issue_filter'] == 'Issue Fixed') ? 'selected' : ''; ?>>Issue Fixed</option>
                            <option value="Not Found" <?php echo (isset($filters['issue_filter']) && $filters['issue_filter'] == 'Not Found') ? 'selected' : ''; ?>>Not Found</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-right: 8px;">
                        <label style="font-size: 12px;">From: </label>
                        <input type="date" name="from_date" value="<?php echo isset($filters['from_date']) ? $filters['from_date'] : ''; ?>" class="form-control input-sm">
                    </div>

                    <div class="form-group" style="margin-right: 8px;">
                        <label style="font-size: 12px;">To: </label>
                        <input type="date" name="to_date" value="<?php echo isset($filters['to_date']) ? $filters['to_date'] : ''; ?>" class="form-control input-sm">
                    </div>

                    <button type="submit" class="btn btn-sm btn-info"><i class="fa fa-search"></i> Filter</button>
                    <a href="<?php echo base_url('admin/purchase_management/dashboard'); ?>" class="btn btn-sm btn-default">Reset</a>
                </form>
                <hr style="margin: 10px 0;">

                <!-- Table with Separate Issue Status Column & Explicit Column Widths -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-condensed fixed-purchase-table">
                        <thead>
                            <tr>
                                <th style="width: 6%; background: #1696CC; color: white;">#ID</th>
                                <th style="width: 13%; background: #1696CC; color: white;">Department</th>
                                <th style="width: 12%; background: #1696CC; color: white;">Purchased By</th>
                                <th style="width: 11%; background: #1696CC; color: white;">Total Amount</th>
                                <th style="width: 11%; background: #1696CC; color: white;">Payment Method</th>
                                <th style="width: 9%; background: #1696CC; color: white;">Status</th>
                                <th class="text-center" style="width: 11%; background: #1696CC; color: white;">Issue Status</th>
                                <th style="width: 12%; background: #1696CC; color: white;">Created At</th>
                                <th class="text-center" style="width: 15%; background: #1696CC; color: white;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($purchases)): foreach ($purchases as $row): 
                                $is_found = ($row['issue_status'] == 'Found');
                                $is_fixed = ($row['issue_status'] == 'Issue Fixed');

                                $row_class = '';
                                if ($is_found) { $row_class = 'row-has-issue'; }
                                elseif ($is_fixed) { $row_class = 'row-issue-fixed'; }
                            ?>
                                <tr class="<?php echo $row_class; ?>">
                                    <td>
                                        <strong class="<?php echo $is_found ? 'text-issue' : ''; ?>">
                                            #<?php echo $row['id']; ?>
                                        </strong>
                                    </td>
                                    <td title="<?php echo htmlspecialchars($row['department_name']); ?>"><?php echo $row['department_name']; ?></td>
                                    <td title="<?php echo htmlspecialchars($row['staff_name']); ?>"><?php echo $row['staff_name']; ?></td>
                                    <td><strong><?php echo number_format($row['total_amount'], 2); ?></strong></td>
                                    <td><span class="label label-default"><?php echo strtoupper($row['payment_method']); ?></span></td>

                                    <!-- Purchase Status Column -->
                                    <td>
                                        <?php if ($row['status'] == 'Completed'): ?>
                                            <span class="label label-success">Completed</span>
                                        <?php else: ?>
                                            <span class="label label-warning">Pending</span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Issue Status Column -->
                                    <td class="text-center">
                                        <?php if ($row['issue_status'] == 'Found'): ?>
                                            <span class="badge-issue-found" title="Active Issue Flagged">
                                                <i class="fa fa-exclamation-triangle"></i> Found 
                                            </span>
                                        <?php elseif ($row['issue_status'] == 'Issue Fixed'): ?>
                                            <span class="badge-issue-fixed" title="Issue Resolved">
                                                <i class="fa fa-check-circle"></i> Issue Fixed
                                            </span>
                                        <?php elseif ($row['issue_status'] == 'Not Found'): ?>
                                            <span class="badge-issue-notfound">
                                                <i class="fa fa-times-circle"></i> Not Found
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size: 11px;">N/A</span>
                                        <?php endif; ?>
                                    </td>

                                    <td><?php echo date('d-M-Y h:i A', strtotime($row['created_at'])); ?></td>

                                    <!-- Actions Column with Flexible Grid Alignment -->
                                    <td class="text-center">
                                        <div class="action-btn-group">
                                            <a href="<?php echo base_url('admin/purchase_management/view/'.$row['id']); ?>" class="btn btn-xs btn-info" title="View"><i class="fa fa-eye"></i> View</a>
                                            <a href="<?php echo base_url('admin/purchase_management/edit/'.$row['id']); ?>" class="btn btn-xs btn-warning" title="Edit"><i class="fa fa-pencil"></i> Edit</a>

                                            <button type="button" class="btn btn-xs <?php echo $is_found ? 'btn-danger' : ($is_fixed ? 'btn-success' : 'btn-primary'); ?> open-chat-modal" data-id="<?php echo $row['id']; ?>" title="Comment">
                                                <i class="fa fa-comment"></i> Comment 
                                            </button>

                                            <a href="<?php echo base_url('admin/purchase_management/delete/'.$row['id']); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Delete this record?');" title="Delete"><i class="fa fa-trash"></i> Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="9" class="text-center">No Purchase Records Found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="box-footer clearfix">
                    <?php echo isset($links) ? $links : ''; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Comment Modal -->
<div class="modal fade" id="chatModal" tabindex="-1" role="dialog" aria-labelledby="chatModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                <h4 class="modal-title" id="chatModalLabel">
                    <i class="fa fa-comments"></i> Purchase Comments - #<span id="chat_purchase_id"></span>
                </h4>
            </div>
            <div class="modal-body">
                <!-- Chat Messages Box -->
                <div id="chat-box" style="height: 320px; overflow-y: auto; border: 1px solid #d2d6de; padding: 15px; background: #f9f9f9; border-radius: 4px; margin-bottom: 15px;">
                    <!-- Populated via AJAX -->
                </div>

                <!-- Form -->
                <form id="chatForm">
                    <input type="hidden" id="modal_purchase_id" name="purchase_id">

                    <!-- Radio Options for Issue Status -->
                    <div class="row" style="margin-bottom: 12px;">
                        <div class="col-md-12">
                            <label style="font-size: 13px; font-weight: 600; display: block; margin-bottom: 5px;">Update Issue Status:</label>
                            <label class="radio-inline text-danger" style="cursor: pointer; font-weight: bold;">
                                <input type="radio" name="issue_status" value="Found"> 🚨 Issue Found
                            </label>
                            <label class="radio-inline text-success" style="cursor: pointer; font-weight: bold; margin-left: 15px;">
                                <input type="radio" name="issue_status" value="Issue Fixed"> 🛠️ Issue Fixed
                            </label>
                            <label class="radio-inline text-muted" style="cursor: pointer; font-weight: bold; margin-left: 15px;">
                                <input type="radio" name="issue_status" value="Not Found"> ❌ Not Found
                            </label>
                            <label class="radio-inline" style="cursor: pointer; margin-left: 15px;">
                                <input type="radio" name="issue_status" value="" checked> Keep Existing Status
                            </label>
                        </div>
                    </div>

                    <!-- Input and Action Buttons -->
                    <div class="row">
                        <div class="col-md-10 col-xs-9">
                            <textarea name="message" id="chat_message" class="form-control" rows="2" placeholder="Type your comment here..." required style="resize: vertical;"></textarea>
                        </div>
                        <div class="col-md-2 col-xs-3">
                            <button type="submit" id="btn-send-chat" class="btn btn-primary btn-block" style="height: 52px;">
                                <i class="fa fa-paper-plane"></i> Send
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    var activePurchaseId = null;

    // Open Chat/Comment Modal
    $(document).on('click', '.open-chat-modal', function() {
        activePurchaseId = $(this).data('id');
        $('#chat_purchase_id').text(activePurchaseId);
        $('#modal_purchase_id').val(activePurchaseId);

        // Reset inputs
        $('#chat_message').val('');
        $('input[name="issue_status"][value=""]').prop('checked', true);

        loadMessages(activePurchaseId);
        $('#chatModal').modal('show');
    });

    // Fetch Messages Function
    function loadMessages(purchaseId) {
        $.ajax({
            url: "<?php echo base_url('admin/purchase_management/fetch_messages'); ?>",
            type: "POST",
            data: { purchase_id: purchaseId },
            dataType: "json",
            success: function(res) {
                var html = '';
                if (res.data && res.data.length > 0) {
                    $.each(res.data, function(i, msg) {
                        var isMe = (msg.sender_id == res.current_user);
                        var align = isMe ? 'text-right' : 'text-left';
                        var badgeClass = isMe ? 'label-primary' : 'label-info';

                        var issueBadge = '';
                        if (msg.issue_status === 'Found') {
                            issueBadge = ' <span class="label label-danger"><i class="fa fa-exclamation-triangle"></i> Issue Found</span>';
                        } else if (msg.issue_status === 'Issue Fixed') {
                            issueBadge = ' <span class="label label-success"><i class="fa fa-wrench"></i> Issue Fixed</span>';
                        } else if (msg.issue_status === 'Not Found') {
                            issueBadge = ' <span class="label label-default"><i class="fa fa-times"></i> Not Found</span>';
                        }

                        html += '<div style="margin-bottom: 12px;" class="' + align + '">';
                        html += '<small class="text-muted">' + (msg.sender_name || 'Staff') + ' (' + msg.created_at + ')</small>' + issueBadge + '<br>';
                        html += '<div class="label ' + badgeClass + '" style="display:inline-block; font-size:13px; text-align:left; max-width:75%; white-space:pre-wrap; word-break:break-word; padding:8px 12px; margin-top:3px; border-radius:10px;">' + msg.message + '</div>';
                        html += '</div>';
                    });
                } else {
                    html = '<div class="text-center text-muted" style="margin-top: 120px;">No comments found for this purchase yet.</div>';
                }

                $('#chat-box').html(html);
                $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
            },
            error: function() {
                $('#chat-box').html('<div class="text-center text-danger">Failed to load comments.</div>');
            }
        });
    }

    // Submit Message & Status Change
    $('#chatForm').on('submit', function(e) {
        e.preventDefault();

        var $btn = $('#btn-send-chat');
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Sending...');

        $.ajax({
            url: "<?php echo base_url('admin/purchase_management/send_message'); ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(res) {
                $btn.prop('disabled', false).html('<i class="fa fa-paper-plane"></i> Send');

                if (res.status === 'success') {
                    $('#chat_message').val('');
                    $('input[name="issue_status"][value=""]').prop('checked', true);

                    loadMessages(activePurchaseId);

                    // If Issue Status was updated, reload main page table to reflect badge change
                    if (res.issue_updated) {
                        setTimeout(function() {
                            location.reload();
                        }, 500);
                    }
                } else {
                    alert(res.message || 'Unable to send comment.');
                }
            },
            error: function() {
                $btn.prop('disabled', false).html('<i class="fa fa-paper-plane"></i> Send');
                alert('An error occurred. Please check your network or try again.');
            }
        });
    });
});
</script>