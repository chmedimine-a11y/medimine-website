<?php
// Include Select2 for better dropdowns
?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/hr-modern.css">
<style>
    .leave-entry-container { padding: 20px 0; }
    
    /* Elegant Header Flex Layout */
    .hr-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
        margin-bottom: 20px;
    }
    .hr-title-area {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .hr-page-title { 
        font-size: 24px; 
        font-weight: 700; 
        color: #2c3e50;
        margin: 0;
    }
    .staff-count-badge {
        background: #ebf2ff;
        color: #3b82f6;
        font-size: 14px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 20px;
        border: 1px solid #bfdbfe;
    }
    .hr-page-subtitle { 
        font-size: 13px; 
        color: #7f8c8d; 
        margin: 4px 0 0 0;
    }

    /* Cards Setup */
    .leave-entry-card {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 1px 2px rgba(0,0,0,0.02);
        border: 1px solid #e2e8f0;
        margin-bottom: 25px;
        overflow: hidden;
    }
    .leave-entry-card .card-header {
        background: #fff;
        color: #334155;
        padding: 15px 20px;
        font-weight: 600;
        font-size: 15px;
        border-bottom: 1px solid #e2e8f0;
    }
    .leave-entry-card .card-body { padding: 20px; }
    
    /* Interactive Elements */
    .btn-save-allocation {
        background: deepskyblue;
        color: #fff;
        border: none;
        padding: 9px 20px;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .btn-save-allocation:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); color: #fff; }
    .btn-save-allocation:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
    
    .btn-reset-allocation {
        background: #f8fafc;
        color: #64748b;
        border: 1px solid #cbd5e1;
        padding: 9px 20px;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.2s;
        cursor: pointer;
        margin-left: 8px;
    }
    .btn-reset-allocation:hover { background: #f1f5f9; color: #334155; }
    
    /* Pagination Styler Styling */
    .pagination-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        background: #fff;
        border-top: 1px solid #e2e8f0;
        flex-wrap: wrap;
        gap: 10px;
    }
    .pagination-info {
        font-size: 13px;
        color: #64748b;
    }
    .pagination-controls {
        display: flex;
        gap: 5px;
    }
    .page-btn {
        padding: 6px 12px;
        font-size: 13px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
        border-radius: 4px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.1s;
    }
    .page-btn:hover:not(:disabled) {
        background: #f1f5f9;
        border-color: #94a3b8;
    }
    .page-btn.active {
        background: deepskyblue;
        color: white;
        border-color: deepskyblue;
    }
    .page-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Real-time Status Notification Toast */
    .toast-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 25px;
        border-radius: 8px;
        color: #fff;
        font-weight: 500;
        z-index: 9999;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        transform: translateX(120%);
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        max-width: 400px;
    }
    .toast-notification.show { transform: translateX(0); }
    .toast-notification.success { background: #10b981; }
    .toast-notification.error { background: #ef4444; }
    
    .spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: 50%;
        border-top-color: #fff;
        animation: spin 0.8s linear infinite;
        vertical-align: middle;
        margin-right: 8px;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>

<div class="content-wrapper hr-modern" style="padding: 15px 25px; margin-top:25px;">
    <section class="content" style="padding: 0;">
        <div class="leave-entry-container">
            
            <div class="leave-entry-card">
                <div class="card-header">
                    <i class="fa fa-plus-circle" style="color: #4f46e5; margin-right: 6px;"></i> Allocate Leave Entitlement <!--<span class="staff-count-badge" id="totalStaffCount">Total Staff: <?php echo count($staff_list); ?></span>-->
                </div>
                <div class="card-body">
                    <form id="allocationForm">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label style="font-weight: 500; color: #475569;">Select Staff Member <span class="text-danger">*</span></label>
                                    <select class="form-control select2" id="staffSelect" name="staff_id" required>
                                        <option value="">-- Search Profile --</option>
                                        <?php foreach ($staff_list as $staff) { ?>
                                            <option value="<?php echo $staff['id']; ?>">
                                                <?php echo html_escape($staff['name'] . ' ' . $staff['surname'] . ' (' . $staff['employee_id'] . ')'); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label style="font-weight: 500; color: #475569;">Leave Type <span class="text-danger">*</span></label>
                                    <select class="form-control" id="leaveTypeSelect" name="leave_type_id" required style="height: 38px; border-radius: 4px;">
                                        <option value="">-- Select Type --</option>
                                        <?php foreach ($leave_types as $type) { ?>
                                            <option value="<?php echo $type['id']; ?>">
                                                <?php echo html_escape($type['type']); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label style="font-weight: 500; color: #475569;">Alloted Days <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="allotedDays" name="alloted_leave" 
                                           placeholder="0" min="0" step="0.5" required style="height: 38px; border-radius: 4px;">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group" style="margin-top: 24px;">
                                    <button type="submit" class="btn-save-allocation" id="saveBtn">
                                        <i class="fa fa-save"></i> Save
                                    </button>
                                    <button type="button" class="btn-reset-allocation" id="resetBtn">
                                        <i class="fa fa-refresh"></i> Reset
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="leave-entry-card">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                    <div><i class="fa fa-list" style="color: #4f46e5; margin-right: 6px;"></i> Active Allocation Logs</div>
                    <div>
                        <button class="btn btn-default btn-sm" id="refreshTable" style="border-radius: 50%; width: 34px; height: 34px; padding: 0; line-height: 34px; border: 1px solid #cbd5e1; background: #fff;">
                            <i class="fa fa-refresh" style="color: #64748b;"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body" style="padding: 0;">
                    <div class="table-responsive">
                        <table class="table table-hover" id="allocationTable" style="margin-bottom: 0; border: none;">
                            <thead style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <tr>
                                    <th style="padding: 12px 20px; border: none; font-weight: 600; color: #475569;">#</th>
                                    <th style="padding: 12px 20px; border: none; font-weight: 600; color: #475569;">Staff</th>
                                    <th style="padding: 12px 20px; border: none; font-weight: 600; color: #475569;">Employee ID</th>
                                    <th style="padding: 12px 20px; border: none; font-weight: 600; color: #475569;">Department</th>
                                    <th style="padding: 12px 20px; border: none; font-weight: 600; color: #475569;">Leave Type</th>
                                    <th style="padding: 12px 20px; border: none; font-weight: 600; color: #475569;">Alloted</th>
                                    <th style="padding: 12px 20px; border: none; font-weight: 600; color: #475569;">Submitted By</th>
                                    <th style="padding: 12px 20px; border: none; font-weight: 600; color: #475569;">Date</th>
                                    <th style="padding: 12px 20px; border: none; font-weight: 600; color: #475569; width: 100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="allocationTableBody">
                                <tr>
                                    <td colspan="9" class="text-center" style="padding: 40px; color: #94a3b8;">
                                        <i class="fa fa-inbox" style="font-size: 32px; display: block; margin-bottom: 10px; color: #cbd5e1;"></i>
                                        No active configurations discovered. Begin configuration entries above.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="pagination-footer" id="paginationFooter" style="display: none;">
                        <div class="pagination-info" id="paginationInfo">Showing 0 to 0 of 0 entries</div>
                        <div class="pagination-controls" id="paginationButtons"></div>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
</div>

<div class="toast-notification" id="toast">
    <button class="close-toast" onclick="closeToast()" style="background:none;border:none;color:#fff;font-size:20px;float:right;cursor:pointer;line-height:1;">&times;</button>
    <span id="toastMessage"></span>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
// Global Scope variables controlling structural dataset views tracking
var allAllocationsData = [];
var filteredAllocationsData = [];
var currentPage = 1;
var rowsPerPage = 30;

$(document).ready(function() {
    $('.select2').select2({
        placeholder: 'Search name or identifier...',
        allowClear: true,
        width: '100%'
    });
    
    loadAllAllocations();
    
    $('#allocationForm').on('submit', function(e) {
        e.preventDefault();
        saveAllocation();
    });
    
    $('#resetBtn').on('click', function() {
        $('#staffSelect').val('').trigger('change');
        $('#leaveTypeSelect').val('');
        $('#allotedDays').val('');
        $('#staffSelect').focus();
    });
    
    $('#refreshTable').on('click', function() {
        loadAllAllocations();
        showToast('Records sync successful!', 'success');
    });
    
    $('#staffSelect, #leaveTypeSelect').on('change', function() {
        var staffId = $('#staffSelect').val();
        var leaveTypeId = $('#leaveTypeSelect').val();
        if (staffId && leaveTypeId) {
            loadStaffLeaveAllocation(staffId, leaveTypeId);
        }
    });
});

function loadAllAllocations() {
    $.ajax({
        url: '<?php echo base_url("admin/newhr/get_allocations"); ?>',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            allAllocationsData = data || [];
            
            // Only capture profiles whose leaves logic evaluates higher than zero indices
            if (allAllocationsData.length > 0) {
                filteredAllocationsData = $.grep(allAllocationsData, function(item) {
                    var val = item.alloted_leave && item.alloted_leave !== '' ? parseFloat(item.alloted_leave) : 0;
                    return val > 0;
                });
            } else {
                filteredAllocationsData = [];
            }
            
            currentPage = 1; // Reset parameters back to index 1 view natively
            renderAllocationsTable();
        },
        error: function() {
            showToast('Failed to pull allocations records.', 'error');
        }
    });
}

function loadStaffLeaveAllocation(staffId, leaveTypeId) {
    $.ajax({
        url: '<?php echo base_url("admin/newhr/get_allocation"); ?>',
        type: 'POST',
        data: { staff_id: staffId, leave_type_id: leaveTypeId },
        dataType: 'json',
        success: function(data) {
            if (data && data.alloted_leave) {
                $('#allotedDays').val(data.alloted_leave);
            } else {
                $('#allotedDays').val('');
            }
        }
    });
}

function saveAllocation() {
    var formData = $('#allocationForm').serialize();
    var saveBtn = $('#saveBtn');
    var staffId = $('#staffSelect').val();
    var leaveTypeId = $('#leaveTypeSelect').val();
    var allotedDays = $('#allotedDays').val();
    
    if (!staffId || !leaveTypeId || allotedDays === '') {
        showToast('Incomplete context properties identified.', 'error');
        return;
    }
    
    if (parseFloat(allotedDays) < 0) {
        showToast('Value range parameters error.', 'error');
        return;
    }
    
    saveBtn.prop('disabled', true).html('<span class="spinner"></span> Syncing...');
    
    $.ajax({
        url: '<?php echo base_url("admin/newhr/save_allocation"); ?>',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(data) {
            if (data.status === 'success') {
                showToast(data.message, 'success');
                loadAllAllocations();
                $('#allotedDays').val('');
                $('#staffSelect').focus();
            } else {
                showToast(data.message || 'Operation commit exception.', 'error');
            }
        },
        error: function() {
            showToast('An architecture pipeline error occurred.', 'error');
        },
        complete: function() {
            saveBtn.prop('disabled', false).html('<i class="fa fa-save"></i> Save');
        }
    });
}

function renderAllocationsTable() {
    var tbody = $('#allocationTableBody');
    var totalEntries = filteredAllocationsData.length;
    
    if (totalEntries === 0) {
        tbody.html('<tr><td colspan="9" class="text-center" style="padding:40px;color:#94a3b8;"><i class="fa fa-inbox" style="font-size:32px;display:block;margin-bottom:10px;color:#cbd5e1;"></i>No matching configuration records found.</td></tr>');
        $('#paginationFooter').hide();
        return;
    }
    
    // Page calculations setup window rules metrics parameters bounded framework
    var totalPages = Math.ceil(totalEntries / rowsPerPage);
    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;
    
    var startIndex = (currentPage - 1) * rowsPerPage;
    var endIndex = Math.min(startIndex + rowsPerPage, totalEntries);
    
    var pageData = filteredAllocationsData.slice(startIndex, endIndex);
    var html = '';
    
    $.each(pageData, function(index, item) {
        var globalIndex = startIndex + index + 1;
        var submittedBy = item.submitted_by_name ? item.submitted_by_name + ' ' + item.submitted_by_surname : 'System';
        var createdDate = item.created_at ? new Date(item.created_at).toLocaleDateString() : 'N/A';
        var allotedValue = parseFloat(item.alloted_leave);
        
        var badgeStyle = 'background:#d1fae5;color:#065f46;padding:3px 8px;border-radius:4px;font-weight:600;';
        
        html += `
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:14px 20px;vertical-align:middle;">${globalIndex}</td>
                <td style="padding:14px 20px;vertical-align:middle;color:#1e293b;"><strong>${item.name || ''} ${item.surname || ''}</strong></td>
                <td style="padding:14px 20px;vertical-align:middle;color:#475569;">${item.employee_id || '—'}</td>
                <td style="padding:14px 20px;vertical-align:middle;color:#475569;">${item.department_name || '—'}</td>
                <td style="padding:14px 20px;vertical-align:middle;color:#475569;"><span class="label label-default" style="background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;text-shadow:none;font-weight:500;">${item.leave_type_name || '—'}</span></td>
                <td style="padding:14px 20px;vertical-align:middle;"><span style="${badgeStyle}">${allotedValue}</span></td>
                <td style="padding:14px 20px;vertical-align:middle;color:#64748b;font-size:12px;">${submittedBy}</td>
                <td style="padding:14px 20px;vertical-align:middle;color:#64748b;font-size:12px;">${createdDate}</td>
                <td style="padding:14px 20px;vertical-align:middle;">
                    <button class="btn btn-default btn-xs" onclick="editAllocation(${item.staff_id}, ${item.leave_type_id})" style="border-radius:4px;padding:4px 8px;border-color:#cbd5e1;" title="Edit">
                        <i class="fa fa-edit" style="color:#4f46e5;"></i>
                    </button>
                    <button class="btn btn-default btn-xs" onclick="deleteAllocation(${item.id})" style="border-radius:4px;padding:4px 8px;border-color:#cbd5e1;" title="Delete">
                        <i class="fa fa-trash" style="color:#ef4444;"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    tbody.html(html);
    
    // Refresh footer variables text layout fields
    $('#paginationInfo').text(`Showing ${startIndex + 1} to ${endIndex} of ${totalEntries} entries`);
    renderPaginationButtons(totalPages);
    $('#paginationFooter').show();
}

function renderPaginationButtons(totalPages) {
    var container = $('#paginationButtons');
    container.empty();
    
    // Previous Link context Button
    var prevBtn = $('<button class="page-btn">Previous</button>')
        .prop('disabled', currentPage === 1)
        .on('click', function() {
            currentPage--;
            renderAllocationsTable();
        });
    container.append(prevBtn);
    
    // Page indexes looping elements mapping dynamic context array window 
    var startPage = Math.max(1, currentPage - 2);
    var endPage = Math.min(totalPages, startPage + 4);
    if (endPage - startPage < 4) {
        startPage = Math.max(1, endPage - 4);
    }
    
    if (startPage > 1) {
        var firstBtn = $('<button class="page-btn">1</button>').on('click', function() { currentPage = 1; renderAllocationsTable(); });
        container.append(firstBtn);
        if (startPage > 2) container.append('<span style="align-self:center;color:#64748b;padding:0 4px;">...</span>');
    }
    
    for (var i = startPage; i <= endPage; i++) {
        (function(pageIndex) {
            var pageBtn = $(`<button class="page-btn">${pageIndex}</button>`);
            if (pageIndex === currentPage) pageBtn.addClass('active');
            pageBtn.on('click', function() {
                currentPage = pageIndex;
                renderAllocationsTable();
            });
            container.append(pageBtn);
        })(i);
    }
    
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) container.append('<span style="align-self:center;color:#64748b;padding:0 4px;">...</span>');
        var lastBtn = $(`<button class="page-btn">${totalPages}</button>`).on('click', function() { currentPage = totalPages; renderAllocationsTable(); });
        container.append(lastBtn);
    }
    
    // Next Row pagination tracking buttons element frame
    var nextBtn = $('<button class="page-btn">Next</button>')
        .prop('disabled', currentPage === totalPages)
        .on('click', function() {
            currentPage++;
            renderAllocationsTable();
        });
    container.append(nextBtn);
}

function editAllocation(staffId, leaveTypeId) {
    $('#staffSelect').val(staffId).trigger('change');
    $('#leaveTypeSelect').val(leaveTypeId);
    $('#staffSelect, #leaveTypeSelect').trigger('change');
    $('.leave-entry-card:first').get(0).scrollIntoView({ behavior: 'smooth' });
    setTimeout(function() { $('#allotedDays').focus().select(); }, 500);
}

function deleteAllocation(id) {
    if (!confirm('Confirm removal of this allocation entry?')) return;
    $.ajax({
        url: '<?php echo base_url("admin/newhr/delete_allocation"); ?>',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function(data) {
            if (data.status === 'success') {
                showToast(data.message, 'success');
                loadAllAllocations();
            } else {
                showToast(data.message || 'Error executing transactional request.', 'error');
            }
        },
        error: function() {
            showToast('Deletion routine broken.', 'error');
        }
    });
}

function showToast(message, type) {
    type = type || 'success';
    var toast = $('#toast');
    toast.removeClass('success error').addClass(type);
    $('#toastMessage').text(message);
    toast.addClass('show');
    clearTimeout(toast.data('timeout'));
    var timeout = setTimeout(function() { toast.removeClass('show'); }, 4000);
    toast.data('timeout', timeout);
}

function closeToast() {
    $('#toast').removeClass('show');
}
</script>