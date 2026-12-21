<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
/* Custom compact styling for left list items */
.expense-item {
    border-radius: 4px !important;
    margin-bottom: 4px !important;
    padding: 8px 12px !important;
    transition: background-color 0.15s ease-in-out;
}

.expense-item:hover {
    background-color: #f5f5f5 !important;
}

.expense-item.active {
    background-color: #edf4fb !important;
    border-color: #3c8dbc !important;
}

.expense-item.active strong {
    color: #3c8dbc !important;
}

/* Chat bubble aesthetics */
.chat-message-container {
    display: flex;
    flex-direction: column;
}

.message-mine {
    align-self: flex-end;
    text-align: right;
}

.message-theirs {
    align-self: flex-start;
    text-align: left;
}

.message-bubble {
    display: inline-block;
    max-width: 80%;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 13px;
    word-wrap: break-word;
    text-align: left;
    box-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

.message-mine .message-bubble {
    background-color: #dcf8c6;
    color: #222;
}

.message-theirs .message-bubble {
    background-color: #ffffff;
    color: #222;
    border: 1px solid #e0e0e0;
}
</style>

<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <!-- Left Column - Speed-Optimized Compact Expense Queries List -->
            <div class="col-md-5">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-comments"></i> Expense Queries</h3>
                        <div class="box-tools pull-right">
                            <a href="<?php echo base_url('admin/branch_expense'); ?>" class="btn btn-default btn-xs">
                                <i class="fa fa-arrow-left"></i> Back
                            </a>
                            <?php if (isset($unread_query_count) && $unread_query_count > 0) { ?>
                                <span class="label label-danger" style="font-size: 11px; padding: 3px 6px;">
                                    <i class="fa fa-envelope"></i> <?php echo (int)$unread_query_count; ?>
                                </span>
                            <?php } ?>
                        </div>
                    </div>
                    
                    <div class="box-body no-padding" style="max-height: 580px; overflow-y: auto; padding: 8px;">
                        <?php if (!empty($grouped_queries)) { 
                            $first_expense_id = null;
                            $first_expense_title = null;
                            $selected_expense_id = isset($_GET['expense_id']) ? (int)$_GET['expense_id'] : 0;
                            
                            // Get the last message for each expense from the query table
                            foreach ($grouped_queries as $expense_id => &$expense_data) {
                                $this->db->select('query.*, CONCAT(sender.name, " ", sender.surname) as sender_name');
                                $this->db->from('query');
                                $this->db->join('staff as sender', 'sender.id = query.sender_id', 'left');
                                $this->db->where('query.branch_expense_id', $expense_id);
                                $this->db->order_by('query.created_at', 'DESC');
                                $this->db->limit(1);
                                $last_msg = $this->db->get()->row_array();
                                
                                $expense_data['last_message'] = $last_msg;
                            }
                        ?>
                            <div class="list-group expense-list" style="margin-bottom: 0;">
                            <?php foreach ($grouped_queries as $expense_id => $expense_data) { 
                                if ($first_expense_id === null) {
                                    $first_expense_id = $expense_id;
                                    $first_expense_title = $expense_data['expense_title'];
                                }
                                $is_selected = ($selected_expense_id == $expense_id);
                                $status = $expense_data['expense_status'] ?? 'pending';
                                $status_class = $status == 'approved' ? 'success' : ($status == 'denied' ? 'danger' : 'warning');
                                $border_color = $status == 'approved' ? '#00a65a' : ($status == 'denied' ? '#dd4b39' : '#f39c12');
                                
                                // Get last message details
                                $last_msg = $expense_data['last_message'] ?? null;
                                $last_sender_name = $last_msg['sender_name'] ?? 'Unknown';
                                $last_message_text = $last_msg['message'] ?? '';
                                $last_message_time = isset($last_msg['created_at']) ? date('h:i A', strtotime($last_msg['created_at'])) : '';
                                $is_from_me = ($last_msg['sender_id'] ?? 0) == ($current_staff_id ?? 0);
                            ?>
                                <a href="javascript:void(0);" 
                                   class="list-group-item expense-item <?php echo $is_selected ? 'active' : ''; ?>" 
                                   style="border-left: 4px solid <?php echo $border_color; ?> !important;"
                                   data-expense-id="<?php echo $expense_id; ?>"
                                   data-expense-title="<?php echo htmlspecialchars($expense_data['expense_title'], ENT_QUOTES); ?>"
                                   data-receiver-id="<?php echo $last_msg['sender_id'] ?? $expense_data['created_by'] ?? 0; ?>"
                                   data-receiver-name="<?php echo htmlspecialchars($last_sender_name, ENT_QUOTES); ?>"
                                   onclick="loadExpenseChat(<?php echo $expense_id; ?>, '<?php echo htmlspecialchars(addslashes($expense_data['expense_title']), ENT_QUOTES); ?>', <?php echo $last_msg['sender_id'] ?? $expense_data['created_by'] ?? 0; ?>, '<?php echo htmlspecialchars(addslashes($last_sender_name), ENT_QUOTES); ?>')">
                                   
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <strong style="max-width: 55%; font-size: 13px; color: #333; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            <?php echo htmlspecialchars($expense_data['expense_title']); ?>
                                        </strong>
                                        <div>
                                            <small style="margin-right: 5px; font-weight: bold; color: #3c8dbc;">৳<?php echo number_format($expense_data['expense_amount'], 2); ?></small>
                                            <span class="label label-<?php echo $status_class; ?>" style="font-size: 10px;">
                                                <?php echo ucfirst($status); ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 4px; font-size: 11px;" class="text-muted">
                                        <span>
                                            <i class="fa fa-calendar"></i> <?php echo date('d M Y', strtotime($expense_data['expense_date'])); ?>
                                            <?php if (isset($expense_data['has_unread']) && $expense_data['has_unread']) { ?>
                                                <span class="label label-danger" style="font-size: 8px; padding: 1px 4px; margin-left: 4px;">NEW</span>
                                            <?php } ?>
                                        </span>
                                        
                                        <span>
                                            <i class="fa fa-comments-o"></i> <?php echo count($expense_data['queries']); ?>
                                            &nbsp;
                                            <button type="button" class="btn btn-default btn-xs" style="padding: 0 4px; font-size: 10px;" onclick="event.stopPropagation(); viewExpenseDetails(<?php echo $expense_id; ?>)">
                                                <i class="fa fa-eye"></i> Details
                                            </button>
                                        </span>
                                    </div>

                                    <!-- Last Message Preview - Show last message from query table -->
                                    <?php if ($last_msg) { ?>
                                        <div style="margin: 6px 0 0 0; padding: 6px 10px; background: <?php echo $is_from_me ? '#e8f5e9' : '#f5f5f5'; ?>; border-radius: 4px; border-left: 3px solid <?php echo $is_from_me ? '#4CAF50' : '#9E9E9E'; ?>;">
                                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                                <p style="margin: 0; font-size: 11px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 85%; color: #333;">
                                                    <strong style="color: #3c8dbc;"><?php echo htmlspecialchars($last_sender_name); ?>:</strong> 
                                                    <span><?php echo htmlspecialchars($last_message_text); ?></span>
                                                </p>
                                                <small style="font-size: 9px; color: #999; white-space: nowrap;">
                                                    <i class="fa fa-clock-o"></i> <?php echo $last_message_time; ?>
                                                </small>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <div style="margin: 6px 0 0 0; padding: 6px 10px; background: #f9f9f9; border-radius: 4px; border-left: 3px solid #ddd;">
                                            <p style="margin: 0; font-size: 11px; color: #999;">
                                                <i class="fa fa-info-circle"></i> No messages yet
                                            </p>
                                        </div>
                                    <?php } ?>
                                </a>
                            <?php } ?>
                            </div>

                            <!-- Hidden inputs for initial JS loading -->
                            <input type="hidden" id="first_expense_id" value="<?php echo $first_expense_id; ?>">
                            <input type="hidden" id="first_expense_title" value="<?php echo htmlspecialchars($first_expense_title, ENT_QUOTES); ?>">
                            <input type="hidden" id="selected_expense_id" value="<?php echo $selected_expense_id; ?>">

                        <?php } else { ?>
                            <div class="text-center text-muted" style="padding: 40px 15px;">
                                <i class="fa fa-info-circle fa-3x"></i>
                                <p style="font-size: 14px; margin-top: 10px; font-weight: bold;">No Queries Found</p>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Right Column - Standard AdminLTE Chat Box -->
            <div class="col-md-7">
                <div class="box box-success" id="chat_box">
                    <div class="box-header with-border" style="background: #3c8dbc; color: #fff;">
                        <h3 class="box-title">
                            <i class="fa fa-commenting"></i> 
                            <span id="chat_title">Select an expense to start chatting</span>
                        </h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse" style="color: #fff;">
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="box-body" style="padding: 0;">
                        <div id="chat_messages_container" style="height: 430px; overflow-y: auto; padding: 15px; background: #f9f9f9;">
                            <div class="text-center text-muted" style="padding: 80px 0;">
                                <i class="fa fa-comments fa-3x"></i>
                                <p style="margin-top: 10px;">Click on an expense from the left panel to start chatting</p>
                            </div>
                        </div>
                        <div style="padding: 10px 15px; border-top: 1px solid #ddd; background: #fff;">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <input type="text" id="chat_message_input" class="form-control" placeholder="Type your message here..." style="border-radius: 4px 0 0 4px;">
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary" onclick="sendChatMessage()" style="border-radius: 0 4px 4px 0;">
                                                <i class="fa fa-send"></i> Send
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <small class="text-muted" style="display: block; margin-top: 5px;">
                                <i class="fa fa-info-circle"></i> 
                                <span id="receiver_info">Select an expense to see receiver information</span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- View Expense Details Modal -->
<div class="modal fade" id="expense_details_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: #f39c12; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-file-text-o"></i> Expense Details</h4>
            </div>
            <div class="modal-body" id="expense_details_body">
                <div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
var currentStaffId = <?php echo isset($current_staff_id) ? json_encode($current_staff_id) : '0'; ?>;
var currentExpenseId = 0;
var currentExpenseTitle = '';
var currentReceiverId = 0;
var currentReceiverName = '';
var chatInterval = null;
var isLoadingMessages = false;

function loadExpenseChat(expenseId, expenseTitle, receiverId, receiverName) {
    if (isLoadingMessages) return;
    isLoadingMessages = true;
    
    currentExpenseId = expenseId;
    currentExpenseTitle = expenseTitle;
    
    // Set receiver from parameters if provided
    if (receiverId && parseInt(receiverId) !== parseInt(currentStaffId)) {
        currentReceiverId = parseInt(receiverId);
        currentReceiverName = receiverName || 'Participant';
        $('#receiver_info').html(
            '<strong>Messaging:</strong> ' + currentReceiverName
        );
    } else {
        currentReceiverId = 0;
        currentReceiverName = '';
        $('#receiver_info').html('Loading receiver info...');
    }
    
    $('#chat_title').text(expenseTitle);
    
    $('.expense-item').removeClass('active');
    $('.expense-item[data-expense-id="' + expenseId + '"]').addClass('active');

    $('#chat_messages_container').html('<div class="text-center text-muted" style="padding: 80px 0;"><i class="fa fa-spinner fa-spin fa-2x"></i><p style="margin-top: 10px;">Loading messages...</p></div>');
    $('#chat_message_input').val('');
    
    // If receiver is already set, load messages directly
    if (currentReceiverId > 0 && currentReceiverId !== parseInt(currentStaffId)) {
        loadChatMessages(expenseId);
        isLoadingMessages = false;
        return;
    }
    
    // Otherwise, get the receiver from the expense data
    $.ajax({
        url: "<?php echo base_url('admin/branch_expense/get_expense_data/'); ?>" + expenseId,
        type: "GET",
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'success') {
                var exp = response.expense;
                
                // First, try to get the last message sender
                $.ajax({
                    url: "<?php echo base_url('admin/branch_expense/get_last_message_sender/'); ?>" + expenseId,
                    type: "GET",
                    dataType: "JSON",
                    success: function(resp) {
                        if (resp.status === 'success') {
                            currentReceiverId = resp.receiver_id;
                            currentReceiverName = resp.receiver_name || 'Participant';
                            
                            if (parseInt(currentReceiverId) === parseInt(currentStaffId)) {
                                $('#receiver_info').html(
                                    '<i class="fa fa-exclamation-triangle text-warning"></i> ' +
                                    '<strong>Warning:</strong> You are the only participant. No one to message.'
                                );
                                currentReceiverId = 0;
                            } else {
                                $('#receiver_info').html(
                                    '<strong>Messaging:</strong> ' + currentReceiverName
                                );
                            }
                            loadChatMessages(expenseId);
                        } else {
                            // Fallback: use expense submitter
                            if (exp.created_by && exp.created_by != currentStaffId) {
                                currentReceiverId = exp.created_by;
                                currentReceiverName = exp.staff_name || 'Submitter';
                                $('#receiver_info').html(
                                    '<strong>Messaging:</strong> ' + currentReceiverName
                                );
                            } else {
                                $('#receiver_info').html(
                                    '<i class="fa fa-exclamation-triangle text-warning"></i> ' +
                                    '<strong>Warning:</strong> No other participant found.'
                                );
                                currentReceiverId = 0;
                            }
                            loadChatMessages(expenseId);
                        }
                        isLoadingMessages = false;
                    },
                    error: function() {
                        // Fallback: use expense submitter
                        if (exp.created_by && exp.created_by != currentStaffId) {
                            currentReceiverId = exp.created_by;
                            currentReceiverName = exp.staff_name || 'Submitter';
                            $('#receiver_info').html(
                                '<strong>Messaging:</strong> ' + currentReceiverName
                            );
                        } else {
                            $('#receiver_info').html(
                                '<i class="fa fa-exclamation-triangle text-warning"></i> ' +
                                '<strong>Warning:</strong> No other participant found.'
                            );
                            currentReceiverId = 0;
                        }
                        loadChatMessages(expenseId);
                        isLoadingMessages = false;
                    }
                });
            } else {
                $('#chat_messages_container').html('<div class="text-center text-danger" style="padding: 80px 0;"><i class="fa fa-exclamation-circle fa-2x"></i><p style="margin-top: 10px;">Error loading expense</p></div>');
                $('#receiver_info').html('Error loading expense data');
                isLoadingMessages = false;
            }
        },
        error: function() {
            $('#chat_messages_container').html('<div class="text-center text-danger" style="padding: 80px 0;"><i class="fa fa-exclamation-circle fa-2x"></i><p style="margin-top: 10px;">Error loading expense</p></div>');
            $('#receiver_info').html('Error loading expense data');
            isLoadingMessages = false;
        }
    });
    
    if (chatInterval) {
        clearInterval(chatInterval);
    }
    
    // Auto refresh chat every 15 seconds
    chatInterval = setInterval(function() {
        if (currentExpenseId > 0) {
            loadChatMessages(currentExpenseId, true);
        }
    }, 15000);
}

function loadChatMessages(expenseId, isAutoRefresh) {
    if (!isAutoRefresh) {
        $('#chat_messages_container').html('<div class="text-center text-muted" style="padding: 80px 0;"><i class="fa fa-spinner fa-spin fa-2x"></i><p style="margin-top: 10px;">Loading messages...</p></div>');
    }
    
    $.ajax({
        url: "<?php echo base_url('admin/branch_expense/get_queries/'); ?>" + expenseId,
        type: "GET",
        dataType: "JSON",
        cache: false,
        success: function(response) {
            if (response.status === 'success') {
                var html = '';
                var staffId = currentStaffId;
                
                if (response.queries && response.queries.length > 0) {
                    var sortedQueries = response.queries.sort(function(a, b) {
                        return new Date(a.created_at) - new Date(b.created_at);
                    });
                    
                    var currentDate = '';
                    $.each(sortedQueries, function(key, query) {
                        var queryDate = new Date(query.created_at).toLocaleDateString('en-GB', {day:'2-digit', month:'short', year:'numeric'});
                        
                        if (queryDate !== currentDate) {
                            html += '<div class="text-center" style="margin: 12px 0;"><span class="label label-default" style="font-size: 10px; padding: 2px 8px;">' + queryDate + '</span></div>';
                            currentDate = queryDate;
                        }
                        
                        var isMine = query.sender_id == staffId;
                        var msgClass = isMine ? 'message-mine' : 'message-theirs';
                        var senderDisplay = query.sender_name || 'Unknown';
                        var receiverDisplay = query.receiver_name || 'Unknown';
                        var statusBadge = '';
                        
                        if (query.receiver_id == staffId && query.status == 'unseen') {
                            statusBadge = '<span class="label label-danger label-xs" style="font-size: 8px; padding: 1px 4px; margin-left: 4px;">New</span>';
                        }
                        
                        html += `
                            <div class="chat-message-container ${msgClass}" style="margin-bottom: 12px;">
                                <div class="message-bubble">
                                    <small style="display: block; margin-bottom: 2px;">
                                        <strong>${escapeHtml(senderDisplay)}</strong>
                                        <span style="font-size: 9px; color: #777;">→ ${escapeHtml(receiverDisplay)}</span>
                                        ${statusBadge}
                                    </small>
                                    <p style="margin: 0; font-size: 13px;">${escapeHtml(query.message)}</p>
                                    <small class="text-muted" style="font-size: 9px; display: block; margin-top: 3px; text-align: right;">
                                        <i class="fa fa-clock-o"></i> ${new Date(query.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}
                                        ${isMine ? ' <i class="fa fa-check text-blue"></i>' : ''}
                                    </small>
                                </div>
                            </div>
                        `;
                    });
                } else {
                    html = '<div class="text-center text-muted" style="padding: 80px 0;"><i class="fa fa-comments fa-3x"></i><p style="margin-top: 10px;">No messages yet for this expense. Start a conversation!</p></div>';
                }
                
                var scrollPos = $('#chat_messages_container').scrollTop();
                var isAtBottom = ($('#chat_messages_container')[0].scrollHeight - $('#chat_messages_container').scrollTop() - $('#chat_messages_container').outerHeight()) < 50;
                
                $('#chat_messages_container').html(html);
                
                if (isAtBottom || !isAutoRefresh) {
                    $('#chat_messages_container').scrollTop($('#chat_messages_container')[0].scrollHeight);
                } else {
                    $('#chat_messages_container').scrollTop(scrollPos);
                }
                
                isLoadingMessages = false;
            }
        },
        error: function() {
            if (!isAutoRefresh) {
                $('#chat_messages_container').html('<div class="text-center text-danger" style="padding: 80px 0;"><i class="fa fa-exclamation-circle fa-2x"></i><p style="margin-top: 10px;">Error loading messages</p></div>');
            }
            isLoadingMessages = false;
        }
    });
}

function escapeHtml(text) {
    if (!text) return '';
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function sendChatMessage() {
    var message = $('#chat_message_input').val().trim();
    
    if (!message) {
        alert('Please enter a message');
        $('#chat_message_input').focus();
        return;
    }
    
    if (!currentExpenseId) {
        alert('Please select an expense first');
        return;
    }
    
    if (!currentReceiverId) {
        alert('No receiver found. You cannot send a message.');
        return;
    }
    
    // Prevent sending message to yourself
    if (parseInt(currentReceiverId) === parseInt(currentStaffId)) {
        alert('You cannot send a message to yourself.');
        return;
    }
    
    var btn = $('#chat_box .btn-primary');
    var originalText = btn.html();
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
    
    $.ajax({
        url: "<?php echo base_url('admin/branch_expense/send_query'); ?>",
        type: "POST",
        data: {
            expense_id: currentExpenseId,
            message: message,
            receiver_id: currentReceiverId
        },
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'success') {
                $('#chat_message_input').val('');
                loadChatMessages(currentExpenseId);
                setTimeout(function() {
                    $('#chat_messages_container').scrollTop($('#chat_messages_container')[0].scrollHeight);
                }, 100);
                
                // Update unread count
                if (typeof updateUnreadCount === 'function') {
                    updateUnreadCount();
                }
            } else {
                alert(response.message || 'Failed to send message');
            }
            btn.prop('disabled', false).html(originalText);
        },
        error: function(xhr, status, error) {
            alert('Error sending message: ' + error);
            btn.prop('disabled', false).html(originalText);
        }
    });
}

function viewExpenseDetails(expenseId) {
    $('#expense_details_body').html('<div class="text-center" style="padding: 30px;"><i class="fa fa-spinner fa-spin fa-2x"></i><p style="margin-top:10px;">Loading expense details...</p></div>');
    $('#expense_details_modal').modal('show');
    
    var base_url = "<?php echo base_url(); ?>";
    
    $.ajax({
        url: "<?php echo base_url('admin/branch_expense/get_expense_details/'); ?>" + expenseId,
        type: "GET",
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'success') {
                var exp = response.expense;
                var subItems = response.sub_items || [];
                var subTotal = parseFloat(response.sub_total || 0);
                var mainAmount = parseFloat(exp.expense_amount || 0);
                var grandTotal = mainAmount + subTotal;
                var status = exp.status || 'pending';
                var statusColor = status == 'approved' ? 'success' : (status == 'denied' ? 'danger' : 'warning');
                
                var html = `
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box box-solid">
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-striped table-condensed">
                                                <tr>
                                                    <td style="width: 120px;"><strong>Title:</strong></td>
                                                    <td>${escapeHtml(exp.title || 'Not provided')}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Date:</strong></td>
                                                    <td>${exp.expense_date ? new Date(exp.expense_date).toLocaleDateString('en-GB', {day:'2-digit', month:'short', year:'numeric'}) : 'Not set'}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Category:</strong></td>
                                                    <td>${escapeHtml(exp.category_name || 'No Category')}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Status:</strong></td>
                                                    <td><span class="label label-${statusColor}">${status.toUpperCase()}</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-striped table-condensed">
                                                <tr>
                                                    <td style="width: 120px;"><strong>Submitted By:</strong></td>
                                                    <td>${escapeHtml(exp.staff_name || 'System')} ${exp.staff_employee_id ? '<br><small><i class="fa fa-id-card"></i> ' + escapeHtml(exp.staff_employee_id) + '</small>' : ''}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Main Amount:</strong></td>
                                                    <td><strong style="color: #3c8dbc;">৳${mainAmount.toFixed(2)}</strong></td>
                                                </tr>
                                                ${subTotal > 0 ? `
                                                <tr>
                                                    <td><strong>Additional Items:</strong></td>
                                                    <td><strong style="color: #00a65a;">+ ৳${subTotal.toFixed(2)}</strong></td>
                                                </tr>
                                                <tr style="background: #e8f4f8;">
                                                    <td><strong>Grand Total:</strong></td>
                                                    <td><strong style="color: #f39c12; font-size: 16px;">৳${grandTotal.toFixed(2)}</strong></td>
                                                </tr>
                                                ` : ''}
                                                <tr>
                                                    <td><strong>Attachment:</strong></td>
                                                    <td>
                                                        ${exp.documents ? `<a href="${base_url}uploads/expense_documents/${exp.documents}" target="_blank" class="btn btn-xs btn-success"><i class="fa fa-download"></i> Download</a>` : '<span class="text-muted">No attachment</span>'}
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                if (subItems.length > 0) {
                    html += `
                        <div class="row">
                            <div class="col-md-12">
                                <div class="box box-success">
                                    <div class="box-header with-border">
                                        <h4 class="box-title"><i class="fa fa-list"></i> Item Breakdown</h4>
                                    </div>
                                    <div class="box-body table-responsive">
                                        <table class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Item Name</th>
                                                    <th class="text-right">Amount</th>
                                                    <th class="text-center">Attachment</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                    `;
                    
                    $.each(subItems, function(index, item) {
                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${escapeHtml(item.item_name)}</td>
                                <td class="text-right">৳${parseFloat(item.expense_amount || 0).toFixed(2)}</td>
                                <td class="text-center">
                                    ${item.documents ? `<a href="${base_url}uploads/expense_documents/${item.documents}" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-paperclip"></i> View</a>` : '-'}
                                </td>
                            </tr>
                        `;
                    });
                    
                    html += `
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                }
                
                $('#expense_details_body').html(html);
            } else {
                $('#expense_details_body').html('<div class="alert alert-danger text-center"><i class="fa fa-exclamation-triangle"></i> ' + (response.message || 'Failed to load expense details.') + '</div>');
            }
        },
        error: function(xhr, status, error) {
            $('#expense_details_body').html('<div class="alert alert-danger text-center"><i class="fa fa-exclamation-triangle"></i> Error loading expense details: ' + error + '</div>');
        }
    });
}

// Initialization on document load
$(document).ready(function() {
    // Get receiver from URL parameters
    var urlParams = new URLSearchParams(window.location.search);
    var expenseId = urlParams.get('expense_id');
    var receiverId = urlParams.get('receiver_id');
    var receiverName = urlParams.get('receiver_name');
    
    if (expenseId && expenseId > 0) {
        // Auto-select from URL parameter
        var expenseTitle = $('.expense-item[data-expense-id="' + expenseId + '"]').data('expense-title') || ('Expense #' + expenseId);
        loadExpenseChat(expenseId, expenseTitle, receiverId, receiverName);
    } else {
        // Fallback to first expense
        var firstId = $('#first_expense_id').val();
        var firstTitle = $('#first_expense_title').val();
        if (firstId && firstId > 0) {
            loadExpenseChat(firstId, firstTitle);
        }
    }

    $('#chat_message_input').on('keypress', function(e) {
        if (e.which === 13) {
            sendChatMessage();
        }
    });
});
</script>