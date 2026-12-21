<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
.margin-top-5 { margin-top: 5px; }
.item-row { border-left: 3px solid #3c8dbc; }
.text-danger { font-size: 12px; margin-top: 3px; display: block; }

/* Timeline styles */
.timeline { list-style: none; padding: 0; }
.timeline > li { margin-bottom: 20px; position: relative; }
.timeline > li:before { content: ''; position: absolute; left: 25px; top: 0; bottom: 0; width: 2px; background: #ddd; }
.timeline > li > .fa { width: 30px; height: 30px; line-height: 30px; border-radius: 50%; text-align: center; background: #fff; border: 1px solid #ddd; position: relative; z-index: 1; }
.timeline-item { margin-left: 50px; background: #fff; border: 1px solid #ddd; border-radius: 4px; padding: 10px; }
.timeline-item .time { float: right; color: #999; font-size: 12px; }
.timeline-header { border-bottom: 1px solid #f5f5f5; padding-bottom: 5px; margin-bottom: 5px; }

/* Pagination */
.pagination { margin: 0; }
.pagination > li > a { padding: 3px 10px; }

/* Upload Box Styles */
.upload-box {
    border: 2px dashed #3c8dbc;
    background: #f8fcff;
    padding: 20px;
    border-radius: 8px;
    transition: all 0.3s ease;
}
.upload-box:hover {
    background: #eef8ff;
    border-color: #2a6a8a;
}
.file-input-wrapper {
    position: relative;
}
.file-input-hidden {
    display: none;
}
.file-input-visible {
    text-align: center;
    padding: 20px 10px;
    cursor: pointer;
}
.file-input-visible i {
    display: block;
    margin-bottom: 10px;
}
.file-input-visible p {
    margin: 5px 0;
}
.file-name-display {
    text-align: center;
    padding: 8px;
    background: #f5f5f5;
    border-radius: 4px;
    margin-top: 8px;
    display: none;
    font-weight: 500;
}

.upload-mini-box {
    border: 1px dashed #ccc;
    padding: 8px;
    border-radius: 4px;
    background: #fafafa;
}
.upload-mini-box:hover {
    border-color: #3c8dbc;
    background: #f4fbff;
}

/* Modal styling */
.modal-header {
    border-radius: 4px 4px 0 0;
}
.modal-footer {
    border-radius: 0 0 4px 4px;
}
.table-condensed > tbody > tr > td {
    padding: 5px 8px;
}
.table-condensed > tbody > tr:hover {
    background-color: #f9f9f9;
}

/* Chat styles */
.chat-container {
    max-height: 500px;
    overflow-y: auto;
}
.query-item {
    margin-bottom: 15px;
    padding: 12px;
    border-radius: 8px;
}
.query-item.unread {
    border-left: 4px solid #d9534f;
}

/* Floating Notification Badge */
#message_notification .btn {
    border-radius: 50%;
    padding: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    position: relative;
}
#message_notification .badge {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #fff;
    color: #d9534f;
    font-size: 16px;
    border-radius: 10px;
    min-width: 20px;
    text-align: center;
    padding: 2px 6px;
}

/* Action buttons */
.action-group {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 3px;
    flex-wrap: nowrap;
    min-width: 250px;
}
.action-group .btn-xs {
    padding: 1px 0;
    font-size: 11px;
    line-height: 1.5;
    border-radius: 3px;
    height: 22px;
}
.action-group .btn-xs.btn-icon {
    width: 28px;
    text-align: center;
}
.action-group .btn-xs.btn-status {
    width: 65px;
    text-align: center;
    padding: 1px 5px;
}
.action-group .btn-xs.btn-primary {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    padding: 1px 0;
}
.action-group .btn-xs.btn-primary .badge {
    background: #d9534f;
    color: #fff;
    font-size: 8px;
    padding: 1px 4px;
    position: absolute;
    top: -4px;
    right: -4px;
    border-radius: 50%;
    min-width: 14px;
    text-align: center;
    line-height: 1.2;
}

/* Responsive */
@media (max-width: 768px) {
    .action-group {
        flex-wrap: wrap;
        gap: 2px;
        min-width: auto;
    }
    .action-group .btn-xs {
        width: auto !important;
        padding: 1px 5px !important;
    }
}
</style>

<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <!-- Add/Edit Column -->
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title" id="form_title">Add Corporate Expense</h3>
                    </div>
                    <form id="expense_form" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="expense_id" value="">
                        <div class="box-body">
                            <div class="form-group">
                                <label>Category <small class="text-muted">(Optional)</small></label>
                                <select name="corporate_category_id" id="expense_category" class="form-control">
                                    <option value="">Select Category (Optional)</option>
                                    <?php foreach ($categories as $id => $name) { ?>
                                        <option value="<?php echo $id; ?>"><?php echo $name; ?></option>
                                    <?php } ?>
                                </select>
                                <span class="text-danger error_corporate_category_id"></span>
                            </div>

                            <div class="form-group">
                                <label>Title <span style="color: red;">*</span></label>
                                <input type="text" name="title" id="title" class="form-control" placeholder="Enter expense title" required>
                                <span class="text-danger error_title"></span>
                            </div>

                            <div class="form-group">
                                <label>Total Amount (৳) <small class="text-muted">(Optional)</small></label>
                                <input type="number" step="0.01" name="expense_amount" id="expense_amount" class="form-control" placeholder="0.00">
                                <span class="text-danger error_expense_amount"></span>
                            </div>

                            
                            <div class="form-group">
                                <label>Expense Date <span style="color: red;">*</span></label>
                                <input type="date" name="expense_date" id="expense_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                                <span class="text-danger error_expense_date"></span>
                            </div>

                            <div class="form-group">
    <label>Payment Method <small class="text-muted"style="color: red;">*</small></label>
    <select name="payment_method" id="payment_method" class="form-control" required>
        <option value="">Select Payment Method</option>
        <option value="Cash">Cash</option>
        <option value="Bkash">Bkash</option>
        <option value="Cheque">Cheque</option>
        <option value="Nagad">Nagad</option>
        <option value="Rocket">Rocket</option>
        <option value="Payable">Payable</option>
        <option value="Bank Transfer">Bank Transfer</option>
    </select>
</div>


                            <div class="form-group">
                                <label>Description <small class="text-muted">(Optional)</small></label>
                                <textarea name="description" id="description" class="form-control" rows="3" placeholder="Add any additional details (optional)"></textarea>
                            </div>

                            <!-- File Upload Section -->
                            <div class="form-group">
                                <label>Upload Main Receipt/Document <small class="text-muted">(Optional)</small></label>
                                <div class="upload-box">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="file-input-wrapper">
                                                <input type="file" name="parent_document" id="parent_document" class="file-input-hidden" onchange="updateFileName(this, 'parent_file_name')">
                                                <div class="file-input-visible" onclick="document.getElementById('parent_document').click();">
                                                    <i class="fa fa-cloud-upload fa-2x text-primary"></i>
                                                    <p><strong>Click to upload</strong> or drag and drop</p>
                                                    <p class="text-muted small">Supported formats: JPG, PNG, PDF, DOC, DOCX, XLSX, XLS, TXT, GIF (Max 5MB)</p>
                                                </div>
                                                <div id="parent_file_name" class="file-name-display"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="existing_parent_doc" class="margin-top-5"></div>
                            </div>

                            <hr>
                           
                            <div id="additional_items_container"></div>
                            <button type="button" class="btn btn-xs btn-success" id="add_item_row"><i class="fa fa-plus"></i> Add Additional Item</button>
                        </div>

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right" id="submit_btn"><i class="fa fa-save"></i> Save Expense</button>
                            <button type="button" class="btn btn-default pull-left" id="reset_form">Reset</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Expense List Column -->
           <div class="col-md-8">
    <!-- Total Expenses Summary -->
    <div class="row">
          <?php if ($this->rbac->hasPrivilege('corporate_expense_summary', 'can_view')): ?>
        <div class="col-md-12">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-calculator"></i> Expense Summary</h3>
                    <div class="box-tools pull-right">
                        <span class="label label-success"><i class="fa fa-check"></i> Approved Only</span>
                    </div>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <h4>Total Expenses <small class="text-muted">(Approved)</small></h4>
                            <h5 class="text-primary">৳<?php echo number_format($total_expenses ?? 0, 2); ?></h5>
                        </div>
                        <div class="col-md-4 text-center">
                            <h4>Total Records</h4>
                            <h5 class="text-success"><?php echo $total_records ?? 0; ?></h5>
                        </div>
                        <div class="col-md-4 text-center">
                            <h4>This Month <small class="text-muted">(Approved)</small></h4>
                            <h5 class="text-warning">৳<?php echo number_format($this_month_expenses ?? 0, 2); ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

                <!-- Filter Section -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-filter"></i> Filter Expenses</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="box-body">
                        <form id="filter_form" method="get" action="<?php echo base_url('admin/corporate_expense/index'); ?>">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>From Date</label>
                                        <input type="date" name="from_date" class="form-control" value="<?php echo $this->input->get('from_date'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>To Date</label>
                                        <input type="date" name="to_date" class="form-control" value="<?php echo $this->input->get('to_date'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select name="category_filter" class="form-control">
                                            <option value="">All Categories</option>
                                            <?php foreach ($categories as $key => $value) { ?>
                                                <option value="<?php echo $key; ?>" <?php echo ($this->input->get('category_filter') == $key) ? 'selected' : ''; ?>>
                                                    <?php echo $value; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Filter</button>
                                    <a href="<?php echo base_url('admin/corporate_expense/index'); ?>" class="btn btn-default"><i class="fa fa-refresh"></i> Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Expense List -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Expense Log & Records</h3>
                        <div class="box-tools pull-right">
                            <span class="label label-success">Approved</span>
                            <span class="label label-warning">Pending</span>
                            <span class="label label-danger">Denied</span>
                        </div>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Category</th>
                                    <th>Title</th>
                                    <th>Amount</th>
                                     <th>Method</th>
                                    <!--<th>Items</th>-->
                                    <th>Created By</th>
                                    <th>Attachment</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($expense_list)) { 
                                    $counter = ($pagination['current_page'] - 1) * $pagination['per_page'] + 1;
                                    foreach ($expense_list as $exp) { 
                                        // Get sub items
                                        $sub_items = $this->db->get_where('additional_corporate_expense', array('corporate_expense_id' => $exp['id']))->result_array();
                                        $sub_items_total = 0;
                                        foreach ($sub_items as $sub) {
                                            $sub_items_total += floatval($sub['expense_amount']);
                                        }
                                        $total_with_sub = floatval($exp['expense_amount'] ?? 0) + $sub_items_total;
                                        
                                        // Get status
                                        $status = $exp['status'] ?? 'pending';
                                        $status_label = ucfirst($status);
                                        $status_color = $status == 'approved' ? 'success' : ($status == 'denied' ? 'danger' : 'warning');
                                        
                                        // Get category name
                                        $category_name = 'No Category';
                                        if (!empty($exp['corporate_category_id'])) {
                                            $cat = $this->db->get_where('corporate_expense_category', array('id' => $exp['corporate_category_id']))->row_array();
                                            $category_name = $cat['category_name'] ?? 'No Category';
                                        }
                                        
                                        // Get unread query count
                                        $query_count = 0;
                                        if (isset($current_staff_id) && $this->db->table_exists('corporate_query')) {
                                            $query_count = $this->db->where('corporate_expense_id', $exp['id'])
                                                                     ->group_start()
                                                                     ->where('receiver_id', $current_staff_id)
                                                                     ->or_where('sender_id', $current_staff_id)
                                                                     ->group_end()
                                                                     ->where('status', 'unseen')
                                                                     ->count_all_results('corporate_query');
                                        }
                                    ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <td><?php echo date('d-M-Y', strtotime($exp['expense_date'])); ?></td>
                                        <td><strong><?php echo $category_name; ?></strong></td>
                                        <td><?php echo $exp['title'] ?? '-'; ?></td>
                                        <td>
                                            <?php if ($sub_items_total > 0) { ?>
                                                <strong class="text-primary">৳<?php echo number_format($total_with_sub, 2); ?></strong>
                                            <?php } elseif (!empty($exp['expense_amount'])) { ?>
                                                ৳<?php echo number_format($exp['expense_amount'], 2); ?>
                                            <?php } else { ?>
                                                <span class="text-muted">-</span>
                                            <?php } ?>
                                        </td>

                                         <td><?php echo $exp['payment_method'] ?? '-'; ?></td>
                                       <!-- <td>
                                            <?php if (!empty($sub_items)) { ?>
                                                <span class="label label-info"><?php echo count($sub_items); ?> item(s)</span>
                                            <?php } else { ?>
                                                <span class="text-muted">-</span>
                                            <?php } ?>
                                        </td>-->
                                        <td>
                                            <?php if (!empty($exp['staff_name'])) { ?>
                                                <strong><?php echo $exp['staff_name']; ?></strong>
                                                <small class="text-muted">
                                                    <i class="fa fa-id-card"></i> <?php echo $exp['staff_employee_id'] ?? 'N/A'; ?>
                                                </small>
                                            <?php } else { ?>
                                                <span class="text-muted">System</span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($exp['documents'])) { ?>
                                                <a href="<?php echo base_url('uploads/corporate_expense_documents/' . $exp['documents']); ?>" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-download"></i> View</a>
                                            <?php } else { echo '<span class="text-muted">-</span>'; } ?>
                                        </td>
                                        <td class="text-right">
                                            <div class="action-group">
                                                <button onclick="viewDetails(<?php echo $exp['id']; ?>)" class="btn btn-xs btn-info btn-icon" title="View Details">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                                
                                                <?php if ($this->rbac->hasPrivilege('corporate_expense', 'can_edit')) { ?>
                                                    <button onclick="editExpense(<?php echo $exp['id']; ?>)" class="btn btn-xs btn-warning btn-icon" title="Edit">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                <?php } ?>
                                                
                                                <!-- Message/Query Button -->
                                                <a href="<?php echo base_url('admin/corporate_expense/message?expense_id='); ?><?php echo $exp['id']; ?>" 
                                                   class="btn btn-xs btn-primary" 
                                                   title="View Queries"
                                                   data-expense-id="<?php echo $exp['id']; ?>">
                                                    <i class="fa fa-comments"></i>
                                                    <?php if ($query_count > 0) { ?>
                                                        <span class="badge"><?php echo $query_count; ?></span>
                                                    <?php } ?>
                                                </a>

                                                
                                                <!-- Status Button -->
                                                <button onclick="openActionModal(<?php echo $exp['id']; ?>, '<?php echo htmlspecialchars($exp['title'] ?? 'Untitled', ENT_QUOTES); ?>', <?php echo $exp['created_by']; ?>)" 
                                                        class="btn btn-xs <?php echo $status == 'approved' ? 'btn-success' : ($status == 'denied' ? 'btn-danger' : 'btn-warning'); ?> btn-status" 
                                                        title="<?php echo ucfirst($status); ?>">
                                                    <i class="fa <?php echo $status == 'approved' ? 'fa-check-circle' : ($status == 'denied' ? 'fa-times-circle' : 'fa-hourglass-half'); ?>"></i>
                                                    <?php echo ucfirst($status); ?>
                                                </button>

                                                <button onclick="viewActivities(<?php echo $exp['id']; ?>)" class="btn btn-xs btn-primary btn-icon" title="View Activities">
                                                    <i class="fa fa-history"></i>
                                                </button>

                                                <?php if ($this->rbac->hasPrivilege('corporate_expense', 'can_delete')) { ?>
                                                    <a href="<?php echo base_url('admin/corporate_expense/delete/' . $exp['id']); ?>"
                                                       onclick="return confirm('Are you sure you want to delete this expense record?');"
                                                       class="btn btn-xs btn-danger btn-icon"
                                                       title="Delete">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                <?php } ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } } else { ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No expense logs found.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination -->
                    <?php if (!empty($pagination) && $pagination['total_pages'] > 0) { ?>
                    <div class="box-footer clearfix">
                        <div class="row">
                            <div class="col-md-6">
                                <small>Showing <?php echo (($pagination['current_page'] - 1) * $pagination['per_page'] + 1); ?> to 
                                <?php echo min($pagination['current_page'] * $pagination['per_page'], $pagination['total_rows']); ?> 
                                of <?php echo $pagination['total_rows']; ?> entries</small>
                            </div>
                            <div class="col-md-6 text-right">
                                <ul class="pagination pagination-sm no-margin">
                                    <?php if ($pagination['current_page'] > 1) { ?>
                                        <li><a href="<?php echo $pagination['base_url']; ?>?page=1<?php echo $pagination['query_string']; ?>">&laquo; First</a></li>
                                        <li><a href="<?php echo $pagination['base_url']; ?>?page=<?php echo $pagination['current_page'] - 1; ?><?php echo $pagination['query_string']; ?>">&lsaquo; Prev</a></li>
                                    <?php } ?>
                                    
                                    <?php 
                                    $start_page = max(1, $pagination['current_page'] - 2);
                                    $end_page = min($pagination['total_pages'], $pagination['current_page'] + 2);
                                    
                                    for ($i = $start_page; $i <= $end_page; $i++) { 
                                        $active = ($i == $pagination['current_page']) ? 'active' : '';
                                    ?>
                                        <li class="<?php echo $active; ?>">
                                            <a href="<?php echo $pagination['base_url']; ?>?page=<?php echo $i; ?><?php echo $pagination['query_string']; ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    
                                    <?php if ($pagination['current_page'] < $pagination['total_pages']) { ?>
                                        <li><a href="<?php echo $pagination['base_url']; ?>?page=<?php echo $pagination['current_page'] + 1; ?><?php echo $pagination['query_string']; ?>">Next &rsaquo;</a></li>
                                        <li><a href="<?php echo $pagination['base_url']; ?>?page=<?php echo $pagination['total_pages']; ?><?php echo $pagination['query_string']; ?>">Last &raquo;</a></li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Activity Modal -->
<div class="modal fade" id="activity_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-history"></i> Activity History</h4>
            </div>
            <div class="modal-body" id="activity_body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- View Details Modal -->
<div class="modal fade" id="view_details_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: #3c8dbc; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-file-text-o"></i> Corporate Expense Details</h4>
            </div>
            <div class="modal-body" id="details_body">
                <div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Status Update and Query Modal -->
<div class="modal fade" id="status_query_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: #f39c12; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-gavel"></i> Expense Action</h4>
            </div>
            <div class="modal-body">
                <input type="hidden" id="action_expense_id">
                <div id="action_expense_info" class="well well-sm"></div>
                
                <div class="form-group">
                    <label>Action</label>
                    <div class="btn-group btn-group-justified" role="group">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-success" onclick="setExpenseAction('approved')">
                                <i class="fa fa-check"></i> Approve
                            </button>
                        </div>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-danger" onclick="setExpenseAction('denied')">
                                <i class="fa fa-times"></i> Deny
                            </button>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="selected_action">
                
                <div class="form-group">
                    <label>Comment (Optional)</label>
                    <textarea id="action_comment" class="form-control" rows="3" placeholder="Add any remarks or notes about this action..."></textarea>
                </div>

                <hr>
                <div class="form-group">
                    <label>Or Send a Query</label>
                    <div class="input-group">
                        <input type="text" id="query_message" class="form-control" placeholder="Ask a question about this expense...">
                        <span class="input-group-btn">
                            <button class="btn btn-primary" onclick="sendQuery()"><i class="fa fa-send"></i> Send</button>
                        </span>
                    </div>
                    <small class="text-muted"><i class="fa fa-info-circle"></i> Query will be sent to the expense submitter</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="confirm_action_btn" onclick="confirmAction()" disabled>
                    <i class="fa fa-check"></i> Confirm
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Query Messages Modal -->
<div class="modal fade" id="query_messages_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: #3c8dbc; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-comments"></i> Queries & Replies</h4>
            </div>
            <div class="modal-body" id="query_messages_body">
                <div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading queries...</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Message Notification Badge -->
<div style="position: fixed; top: 70px; right: 20px; z-index: 9999; display: none;" id="message_notification">
    <a href="<?php echo base_url('admin/corporate_expense/message'); ?>" class="btn btn-danger btn-lg" style="border-radius: 50%; padding: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
        <i class="fa fa-envelope"></i>
        <span class="badge" style="position: absolute; top: -8px; right: -8px; background: #fff; color: #d9534f; font-size: 16px; border-radius: 10px; min-width: 20px; text-align: center; padding: 2px 6px;" id="unread_count_badge">0</span>
    </a>
</div>

<script>
// Pass staff ID from PHP to JavaScript
var currentStaffId = <?php echo isset($current_staff_id) ? json_encode($current_staff_id) : '0'; ?>;

$(document).ready(function() {
    // Add Dynamic Item row
    $('#add_item_row').click(function() {
        addItemRow('', '', '', '');
    });

    // Form Submit via AJAX
    // Form Submit via AJAX
$('#expense_form').on('submit', function(e) {
    e.preventDefault();
    $('.text-danger').text('');
    
    var formData = new FormData(this);
    var submitBtn = $('#submit_btn');
    var originalText = submitBtn.html();
    submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

    $.ajax({
        url: "<?php echo base_url('admin/corporate_expense/save'); ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'fail') {
                if (response.error) {
                    $.each(response.error, function(key, val) {
                        $('.error_' + key).text(val);
                    });
                }
                if (response.message) {
                    alert(response.message);
                }
                submitBtn.prop('disabled', false).html(originalText);
            } else if (response.status === 'success') {
                // Show success message with delay before reload
                alert(response.message);
                // Add a small delay to ensure alert is shown
                setTimeout(function() {
                    location.reload();
                }, 500);
            } else {
                alert('Something went wrong. Please try again.');
                submitBtn.prop('disabled', false).html(originalText);
            }
        },
        error: function(xhr, status, error) {
            alert('An error occurred: ' + error);
            submitBtn.prop('disabled', false).html(originalText);
        }
    });
});

    // Reset form
    $('#reset_form').click(function() {
        $('#expense_form')[0].reset();
        $('#expense_id').val('');
        $('#form_title').text('Add Corporate Expense');
        $('#additional_items_container').html('');
        $('#existing_parent_doc').html('');
        $('#parent_file_name').html('').hide();
        $('.text-danger').text('');
        $('#expense_date').val(new Date().toISOString().split('T')[0]);
    });

    if ($('#expense_date').length) {
        if (!$('#expense_date').val()) {
            $('#expense_date').val(new Date().toISOString().split('T')[0]);
        }
    }
    
    // Update unread count
    updateUnreadCount();
    
    // Auto-refresh unread count every 30 seconds
    setInterval(updateUnreadCount, 30000);
});

function updateFileName(input, displayId) {
    var fileName = input.files[0] ? input.files[0].name : '';
    var displayElement = document.getElementById(displayId);
    if (displayElement) {
        if (fileName) {
            var fileSize = (input.files[0].size / 1024 / 1024).toFixed(2);
            displayElement.innerHTML = '<i class="fa fa-file-text-o text-success"></i> ' + fileName + ' <span class="text-muted">(' + fileSize + ' MB)</span>';
            displayElement.style.display = 'block';
        } else {
            displayElement.innerHTML = '';
            displayElement.style.display = 'none';
        }
    }
}

function updateSubFileName(input, displayId) {
    var fileName = input.files[0] ? input.files[0].name : '';
    var displayElement = document.getElementById(displayId);
    if (displayElement) {
        if (fileName) {
            displayElement.innerHTML = '<i class="fa fa-paperclip text-success"></i> ' + fileName;
            displayElement.style.display = 'block';
        } else {
            displayElement.innerHTML = '';
            displayElement.style.display = 'none';
        }
    }
}

function addItemRow(id, name, amount, documentName) {
    var uniq = Date.now();
    var docLink = documentName ? `<br><small><a href="<?php echo base_url('uploads/corporate_expense_documents/'); ?>${documentName}" target="_blank" class="text-info"><i class="fa fa-eye"></i> View Attachment</a></small>` : '';
    
    var html = `
        <div class="row item-row" style="margin-bottom: 10px; padding: 10px; background: #f9f9f9; border-radius: 4px; border-left: 3px solid #3c8dbc;" id="row_${uniq}">
            <input type="hidden" name="item_id[]" value="${id}">
            <div class="col-xs-12 col-sm-5">
                <input type="text" name="item_name[]" class="form-control input-sm" placeholder="Item/Service Name" value="${name}" >
            </div>
            <div class="col-xs-12 col-sm-3">
                <input type="number" step="0.01" name="item_amount[]" class="form-control input-sm" placeholder="0.00" value="${amount}" >
            </div>
            <div class="col-xs-11 col-sm-3">
                <div class="upload-mini-box">
                    <input type="file" name="sub_document[]" class="form-control input-sm" style="padding: 2px; font-size: 11px;" onchange="updateSubFileName(this, 'sub_file_name_${uniq}')">
                    <div id="sub_file_name_${uniq}" class="file-name-display small" style="margin-top: 3px;"></div>
                    ${docLink}
                </div>
            </div>
            <div class="col-xs-1 col-sm-1 text-right" style="padding-top: 5px;">
                <button type="button" class="btn btn-xs btn-danger remove-row-btn" onclick="removeItemRow('row_${uniq}')">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        </div>
    `;
    $('#additional_items_container').append(html);
}

function removeItemRow(rowId) {
    if (confirm('Are you sure you want to remove this item?')) {
        $('#' + rowId).fadeOut(300, function() {
            $(this).remove();
        });
    }
}

function editExpense(id) {
    $('#expense_form')[0].reset();
    $('#additional_items_container').html('');
    $('#existing_parent_doc').html('');
    $('#parent_file_name').html('').hide();
    $('.text-danger').text('');
    $('#expense_id').val('');

    $.ajax({
        url: "<?php echo base_url('admin/corporate_expense/get_expense_data/'); ?>" + id,
        type: "GET",
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'success') {
                $('#form_title').text('Edit Corporate Expense');
                $('#expense_id').val(response.expense.id);
                $('#expense_category').val(response.expense.corporate_category_id || '');
                $('#title').val(response.expense.title || '');
                $('#expense_amount').val(response.expense.expense_amount || '');
                $('#expense_date').val(response.expense.expense_date || '');
                $('#description').val(response.expense.description || '');

                if (response.expense.documents) {
                    $('#existing_parent_doc').html(`
                        <div class="alert alert-info" style="padding: 8px; margin-top: 8px;">
                            <i class="fa fa-file-text-o text-info"></i> 
                            <strong>Current File:</strong> 
                            <a href="<?php echo base_url('uploads/corporate_expense_documents/'); ?>${response.expense.documents}" target="_blank" class="text-primary">
                                <i class="fa fa-eye"></i> View File
                            </a>
                            <span class="text-muted">(Upload new file to replace)</span>
                        </div>
                    `);
                }

                if (response.sub_items && response.sub_items.length > 0) {
                    $.each(response.sub_items, function(key, val) {
                        addItemRow(val.id, val.item_name, val.expense_amount, val.documents);
                    });
                }
                
                $('html, body').animate({
                    scrollTop: $('.box-primary').offset().top - 20
                }, 500);
            } else {
                alert(response.message || 'Record not found');
            }
        },
        error: function(xhr, status, error) {
            alert('Error loading expense data: ' + error);
            console.log(xhr.responseText);
        }
    });
}

function viewActivities(id) {
    $('#activity_body').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
    $('#activity_modal').modal('show');

    $.ajax({
        url: "<?php echo base_url('admin/corporate_expense/get_activities/'); ?>" + id,
        type: "GET",
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'success') {
                var html = '';
                if (response.activities && response.activities.length > 0) {
                    html = '<ul class="timeline">';
                    $.each(response.activities, function(key, activity) {
                        var action = activity.action || 'unknown';
                        var icon = 'fa-edit';
                        var color = 'bg-blue';
                        if (action === 'created') {
                            icon = 'fa-plus';
                            color = 'bg-green';
                        } else if (action === 'deleted') {
                            icon = 'fa-trash';
                            color = 'bg-red';
                        } else if (action === 'updated') {
                            icon = 'fa-pencil';
                            color = 'bg-yellow';
                        } else if (action === 'approved') {
                            icon = 'fa-check';
                            color = 'bg-green';
                        } else if (action === 'denied') {
                            icon = 'fa-times';
                            color = 'bg-red';
                        }
                        
                        var staffName = activity.staff_full_name || activity.performed_by_name || 'System';
                        var performedAt = activity.performed_at || new Date().toISOString();
                        var employeeId = activity.staff_employee_id || '';
                        
                        html += `
                            <li>
                                <i class="fa ${icon} ${color}"></i>
                                <div class="timeline-item">
                                    <span class="time"><i class="fa fa-clock-o"></i> ${new Date(performedAt).toLocaleString()}</span>
                                    <h4 class="timeline-header">
                                        <strong>${staffName}</strong>
                                        ${employeeId ? `<small><i class="fa fa-id-card"></i> ${employeeId}</small>` : ''}
                                        <span class="label label-${action === 'created' ? 'success' : (action === 'deleted' ? 'danger' : (action === 'approved' ? 'success' : (action === 'denied' ? 'danger' : 'warning')))}">
                                            ${action.toUpperCase()}
                                        </span>
                                    </h4>
                                    <div class="timeline-body">
                                        ${activity.summary ? `<p><small>${activity.summary}</small></p>` : ''}
                                    </div>
                                </div>
                            </li>
                        `;
                    });
                    html += '</ul>';
                } else {
                    html = '<p class="text-center text-muted">No activities found for this expense.</p>';
                }
                $('#activity_body').html(html);
            } else {
                $('#activity_body').html('<p class="text-center text-danger">Error loading activities</p>');
            }
        },
        error: function(xhr, status, error) {
            $('#activity_body').html('<p class="text-center text-danger">Error loading activities</p>');
            console.log(xhr.responseText);
        }
    });
}

function viewAllActivities() {
    window.location.href = "<?php echo base_url('admin/corporate_expense/view_activities'); ?>";
}

function viewDetails(id) {
    $('#details_body').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
    $('#view_details_modal').modal('show');

    var base_url = "<?php echo base_url(); ?>";

    $.ajax({
        url: "<?php echo base_url('admin/corporate_expense/get_expense_details/'); ?>" + id,
        type: "GET",
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'success') {
                var exp = response.expense;
                var subItems = response.sub_items || [];
                var subTotal = response.sub_total || 0;
                var grandTotal = parseFloat(exp.expense_amount || 0) + parseFloat(subTotal);
                var status = exp.status || 'pending';
                var statusColor = status == 'approved' ? 'success' : (status == 'denied' ? 'danger' : 'warning');
                var categoryDisplay = exp.category_name || 'No Category';
                
                var html = `
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box box-solid">
                                <div class="box-header with-border" style="background: #f5f5f5;">
                                    <h4 class="box-title"><i class="fa fa-info-circle"></i> Expense Information</h4>
                                    <span class="pull-right label label-${statusColor}">${status.toUpperCase()}</span>
                                </div>
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-striped table-condensed">
                                                <tr>
                                                    <td style="width: 120px;"><strong>Title:</strong></td>
                                                    <td>${exp.title || '<span class="text-muted">Not provided</span>'}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Date:</strong></td>
                                                    <td>${exp.expense_date ? new Date(exp.expense_date).toLocaleDateString('en-GB', {day:'2-digit', month:'short', year:'numeric'}) : 'Not set'}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Category:</strong></td>
                                                    <td><span class="label label-primary">${categoryDisplay}</span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Description:</strong></td>
                                                    <td>${exp.description || '<span class="text-muted">No description</span>'}</td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-striped table-condensed">
                                                <tr>
                                                    <td style="width: 120px;"><strong>Created By:</strong></td>
                                                    <td>${exp.staff_name || 'System'} ${exp.staff_employee_id ? '<br><small><i class="fa fa-id-card"></i> ' + exp.staff_employee_id + '</small>' : ''}</td>
                                                </tr>
                                                ${exp.staff_role ? `<tr><td><strong>Role:</strong></td><td>${exp.staff_role}</td></tr>` : ''}
                                                <tr>
                                                    <td><strong>Main Amount:</strong></td>
                                                    <td><strong style="color: #3c8dbc;">${parseFloat(exp.expense_amount || 0).toFixed(2) ? '৳' + parseFloat(exp.expense_amount || 0).toFixed(2) : '<span class="text-muted">Not set</span>'}</strong></td>
                                                </tr>
                                                ${subTotal > 0 ? `
                                                <tr>
                                                    <td><strong>Sub Total:</strong></td>
                                                    <td><strong style="color: #00a65a;">+ ৳${parseFloat(subTotal).toFixed(2)}</strong></td>
                                                </tr>
                                                <tr style="background: #e8f4f8;">
                                                    <td><strong>Grand Total:</strong></td>
                                                    <td><strong style="color: #f39c12; font-size: 16px;">৳${grandTotal.toFixed(2)}</strong></td>
                                                </tr>
                                                ` : ''}
                                                <tr>
                                                    <td><strong>Attachment:</strong></td>
                                                    <td>
                                                        ${exp.documents ? `<a href="${base_url}uploads/corporate_expense_documents/${exp.documents}" target="_blank" class="btn btn-xs btn-success"><i class="fa fa-download"></i> Download</a>` : '<span class="text-muted">No attachment</span>'}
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
                
                // Item Breakdown Table
                if (subItems.length > 0) {
                    html += `
                        <div class="row">
                            <div class="col-md-12">
                                <div class="box box-success">
                                    <div class="box-header with-border">
                                        <h4 class="box-title"><i class="fa fa-list"></i> Item Breakdown</h4>
                                        <div class="box-tools pull-right">
                                            <span class="badge bg-green">${subItems.length} Item(s)</span>
                                        </div>
                                    </div>
                                    <div class="box-body table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr style="background: #f5f5f5;">
                                                    <th style="width: 50px;">#</th>
                                                    <th>Item Name</th>
                                                    <th style="width: 150px;" class="text-right">Amount</th>
                                                    <th style="width: 150px;" class="text-center">Attachment</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                    `;
                    
                    var counter = 1;
                    var displayTotal = 0;
                    $.each(subItems, function(index, item) {
                        displayTotal += parseFloat(item.expense_amount || 0);
                        var hasDoc = item.documents && item.documents !== '';
                        var itemAmount = parseFloat(item.expense_amount || 0);
                        html += `
                            <tr>
                                <td class="text-center">${counter++}</td>
                                <td><strong>${item.item_name || 'Unnamed Item'}</strong></td>
                                <td class="text-right">${itemAmount > 0 ? '৳' + itemAmount.toFixed(2) : '<span class="text-muted">Not set</span>'}</td>
                                <td class="text-center">
                                    ${hasDoc ? `<a href="${base_url}uploads/corporate_expense_documents/${item.documents}" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-paperclip"></i> View</a>` : '<span class="text-muted">No Attachment</span>'}
                                </td>
                            </tr>
                        `;
                    });
                    
                    html += `
                                            </tbody>
                                            <tfoot>
                                                <tr style="background: #f5f5f5; font-weight: bold;">
                                                    <td colspan="2" class="text-right">Sub Total:</td>
                                                    <td class="text-right" style="color: #3c8dbc;">৳${displayTotal.toFixed(2)}</td>
                                                    <td></td>
                                                </tr>
                                                <tr style="background: #e8f4f8; font-weight: bold;">
                                                    <td colspan="2" class="text-right">Grand Total (Main + Sub):</td>
                                                    <td class="text-right" style="color: #f39c12; font-size: 16px;">৳${grandTotal.toFixed(2)}</td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    html += `
                        <div class="row">
                            <div class="col-md-12">
                                <div class="alert alert-info text-center">
                                    <i class="fa fa-info-circle"></i> No breakdown items found for this expense.
                                </div>
                            </div>
                        </div>
                    `;
                }
                
                html += `
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box box-info">
                                <div class="box-header with-border">
                                    <h4 class="box-title"><i class="fa fa-history"></i> Recent Activities</h4>
                                </div>
                                <div class="box-body">
                                    <div id="details_activities">
                                        <div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading activities...</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                $('#details_body').html(html);
                loadDetailsActivities(id);
                
            } else {
                $('#details_body').html('<div class="alert alert-danger">' + (response.message || 'Error loading details') + '</div>');
            }
        },
        error: function(xhr, status, error) {
            $('#details_body').html('<div class="alert alert-danger">Error loading details: ' + error + '</div>');
            console.log(xhr.responseText);
        }
    });
}

function loadDetailsActivities(id) {
    $.ajax({
        url: "<?php echo base_url('admin/corporate_expense/get_activities/'); ?>" + id,
        type: "GET",
        dataType: "JSON",
        success: function(response) {
            var container = $('#details_activities');
            if (response.status === 'success' && response.activities && response.activities.length > 0) {
                var html = '<ul class="timeline" style="max-height: 300px; overflow-y: auto;">';
                $.each(response.activities.slice(0, 5), function(key, activity) {
                    var action = activity.action || 'unknown';
                    var icon = 'fa-edit';
                    var color = 'bg-blue';
                    if (action === 'created') {
                        icon = 'fa-plus';
                        color = 'bg-green';
                    } else if (action === 'deleted') {
                        icon = 'fa-trash';
                        color = 'bg-red';
                    } else if (action === 'updated') {
                        icon = 'fa-pencil';
                        color = 'bg-yellow';
                    } else if (action === 'approved') {
                        icon = 'fa-check';
                        color = 'bg-green';
                    } else if (action === 'denied') {
                        icon = 'fa-times';
                        color = 'bg-red';
                    }
                    
                    var staffName = activity.staff_full_name || activity.performed_by_name || 'System';
                    var performedAt = activity.performed_at || new Date().toISOString();
                    
                    html += `
                        <li>
                            <i class="fa ${icon} ${color}"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fa fa-clock-o"></i> ${new Date(performedAt).toLocaleString()}</span>
                                <h4 class="timeline-header">
                                    <strong>${staffName}</strong>
                                    <span class="label label-${action === 'created' ? 'success' : (action === 'deleted' ? 'danger' : (action === 'approved' ? 'success' : (action === 'denied' ? 'danger' : 'warning')))}">
                                        ${action.toUpperCase()}
                                    </span>
                                </h4>
                                <div class="timeline-body">
                                    ${activity.summary ? `<p><small>${activity.summary}</small></p>` : ''}
                                </div>
                            </div>
                        </li>
                    `;
                });
                html += '</ul>';
                if (response.activities.length > 5) {
                    html += `<p class="text-center"><small><a href="#" onclick="viewActivities(${id}); $('#view_details_modal').modal('hide'); return false;">View all ${response.activities.length} activities</a></small></p>`;
                }
                container.html(html);
            } else {
                container.html('<p class="text-muted text-center">No activities recorded for this expense.</p>');
            }
        },
        error: function(xhr, status, error) {
            $('#details_activities').html('<p class="text-muted text-center">Could not load activities.</p>');
            console.log(xhr.responseText);
        }
    });
}

// ============================================================
// STATUS AND QUERY FUNCTIONS
// ============================================================

function openActionModal(id, title, creatorId) {
    $('#action_expense_id').val(id);
    $('#selected_action').val('');
    $('#action_comment').val('');
    $('#query_message').val('');
    $('#confirm_action_btn').prop('disabled', true).text('Select an action first');
    
    $('#action_expense_info').html(`
        <strong>Expense:</strong> ${title}<br>
        <hr>
        <small><i class="fa fa-info-circle"></i> Choose approve or deny, or send a query to the submitter</small>
    `);
    
    $.ajax({
        url: "<?php echo base_url('admin/corporate_expense/get_expense_data/'); ?>" + id,
        type: "GET",
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'success') {
                var status = response.expense.status || 'pending';
                var statusLabel = status.charAt(0).toUpperCase() + status.slice(1);
                var statusColor = status == 'approved' ? 'success' : (status == 'denied' ? 'danger' : 'warning');
                $('#action_expense_info').html(`
                    <strong>Expense:</strong> ${title}<br>
                    <strong>Current Status:</strong> <span class="label label-${statusColor}">${statusLabel}</span>
                    <hr>
                    <small><i class="fa fa-info-circle"></i> Choose approve or deny, or send a query to the submitter</small>
                `);
            }
        }
    });
    
    $('#status_query_modal').modal('show');
}

function setExpenseAction(action) {
    $('#selected_action').val(action);
    $('#confirm_action_btn').prop('disabled', false).html('<i class="fa fa-check"></i> Confirm ' + action.charAt(0).toUpperCase() + action.slice(1));
}

function confirmAction() {
    var action = $('#selected_action').val();
    if (!action) {
        alert('Please select an action (Approve or Deny)');
        return;
    }
    
    var id = $('#action_expense_id').val();
    var comment = $('#action_comment').val();
    
    if (!confirm('Are you sure you want to ' + action + ' this expense?')) {
        return;
    }
    
    var btn = $('#confirm_action_btn');
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
    
    $.ajax({
        url: "<?php echo base_url('admin/corporate_expense/update_status'); ?>",
        type: "POST",
        data: {
            expense_id: id,
            status: action,
            comment: comment
        },
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'success') {
                alert(response.message);
                location.reload();
            } else {
                alert(response.message);
                btn.prop('disabled', false).html('<i class="fa fa-check"></i> Confirm');
            }
        },
        error: function(xhr, status, error) {
            alert('Error: ' + error);
            btn.prop('disabled', false).html('<i class="fa fa-check"></i> Confirm');
        }
    });
}

function sendQuery() {
    var id = $('#action_expense_id').val();
    var message = $('#query_message').val().trim();
    
    if (!message) {
        alert('Please enter a message');
        return;
    }
    
    $.ajax({
        url: "<?php echo base_url('admin/corporate_expense/get_expense_data/'); ?>" + id,
        type: "GET",
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'success') {
                var receiver_id = response.expense.created_by;
                
                if (parseInt(receiver_id) === parseInt(currentStaffId)) {
                    alert('You cannot send a message to yourself.');
                    return;
                }
                
                $.ajax({
                    url: "<?php echo base_url('admin/corporate_expense/send_query'); ?>",
                    type: "POST",
                    data: {
                        expense_id: id,
                        message: message,
                        receiver_id: receiver_id
                    },
                    dataType: "JSON",
                    success: function(resp) {
                        if (resp.status === 'success') {
                            alert(resp.message);
                            $('#query_message').val('');
                            $('#status_query_modal').modal('hide');
                            updateUnreadCount();
                        } else {
                            alert(resp.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('Error sending query: ' + error);
                    }
                });
            }
        }
    });
}

function viewQueries(expenseId) {
    $('#query_messages_body').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading queries...</div>');
    $('#query_messages_modal').modal('show');
    
    $.ajax({
        url: "<?php echo base_url('admin/corporate_expense/get_queries/'); ?>" + expenseId,
        type: "GET",
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'success') {
                var html = '';
                var queries = response.queries || [];
                var staffId = response.staff_id || currentStaffId;
                
                if (queries.length === 0) {
                    html = '<p class="text-center text-muted">No queries found for this expense.</p>';
                } else {
                    html = '<div class="chat-container">';
                    
                    queries.forEach(function(q) {
                        var isFromMe = (parseInt(q.sender_id) === parseInt(staffId));
                        var senderName = q.sender_name || 'Unknown';
                        var receiverName = q.receiver_name || 'Unknown';
                        var isUnread = (q.receiver_id == staffId && q.status === 'unseen');
                        var formattedDate = new Date(q.created_at).toLocaleString();
                        
                        html += `
                            <div class="query-item" style="background: ${isFromMe ? '#dcf8c6' : '#f1f0f0'}; border-left: 4px solid ${isFromMe ? '#4CAF50' : '#2196F3'};">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <div>
                                        <strong>${senderName}</strong>
                                        <small class="text-muted">→ ${receiverName}</small>
                                        <span class="label label-${isFromMe ? 'success' : 'info'}">${isFromMe ? 'Sent' : 'Received'}</span>
                                        ${isUnread ? '<span class="label label-danger">Unread</span>' : ''}
                                    </div>
                                    <small class="text-muted">${formattedDate}</small>
                                </div>
                                <p style="margin: 0;">${q.message}</p>
                            </div>
                        `;
                    });
                    html += '</div>';
                }
                
                html += `
                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd;">
                        <div class="form-group">
                            <label>Send Reply</label>
                            <div class="input-group">
                                <input type="text" id="reply_message_${expenseId}" class="form-control" placeholder="Type your reply...">
                                <span class="input-group-btn">
                                    <button class="btn btn-primary" onclick="sendReply(${expenseId})">
                                        <i class="fa fa-send"></i> Send
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                `;
                
                $('#query_messages_body').html(html);
                
                $.ajax({
                    url: "<?php echo base_url('admin/corporate_expense/mark_queries_seen/'); ?>" + expenseId,
                    type: "POST",
                    success: function() {
                        updateUnreadCount();
                    }
                });
            } else {
                $('#query_messages_body').html('<p class="text-center text-danger">Error loading queries</p>');
            }
        },
        error: function(xhr, status, error) {
            $('#query_messages_body').html('<p class="text-center text-danger">Error loading queries</p>');
        }
    });
}

function sendReply(expenseId) {
    var message = $('#reply_message_' + expenseId).val().trim();
    if (!message) {
        alert('Please enter a message');
        return;
    }
    
    $.ajax({
        url: "<?php echo base_url('admin/corporate_expense/get_latest_query_id/'); ?>" + expenseId,
        type: "GET",
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'success' && response.query_id) {
                $.ajax({
                    url: "<?php echo base_url('admin/corporate_expense/send_reply'); ?>",
                    type: "POST",
                    data: {
                        query_id: response.query_id,
                        message: message
                    },
                    dataType: "JSON",
                    success: function(resp) {
                        if (resp.status === 'success') {
                            $('#reply_message_' + expenseId).val('');
                            viewQueries(expenseId);
                            updateUnreadCount();
                        } else {
                            alert(resp.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('Error sending reply: ' + error);
                    }
                });
            } else {
                alert('No query found to reply to');
            }
        },
        error: function(xhr, status, error) {
            alert('Error finding query: ' + error);
        }
    });
}

function updateUnreadCount() {
    $.ajax({
        url: "<?php echo base_url('admin/corporate_expense/get_unread_query_count'); ?>",
        type: "GET",
        dataType: "JSON",
        success: function(response) {
            if (response.status === 'success') {
                var count = response.count || 0;
                if (count > 0) {
                    $('#message_notification').show();
                    $('#unread_count_badge').text(count);
                } else {
                    $('#message_notification').hide();
                }
            }
        },
        error: function(xhr, status, error) {
            console.log('Error updating unread count:', error);
        }
    });
}

// Reset modals when hidden
$(document).on('hidden.bs.modal', '#status_query_modal', function () {
    $('#selected_action').val('');
    $('#action_comment').val('');
    $('#query_message').val('');
    $('#confirm_action_btn').prop('disabled', true).text('Select an action first');
});

$(document).on('hidden.bs.modal', '#view_details_modal', function () {
    $('#details_body').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
});

$(document).on('hidden.bs.modal', '#activity_modal', function () {
    $('#activity_body').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
});

$(document).on('hidden.bs.modal', '#query_messages_modal', function () {
    $('#query_messages_body').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading queries...</div>');
});
</script>