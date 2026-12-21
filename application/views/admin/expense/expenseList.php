<style>
    .relative { position: relative; }
    .result-box {
        position: absolute; z-index: 1050; background: #ffffff; width: 100%;
        border: 1px solid #d2d6de; border-radius: 0 0 4px 4px;
        box-shadow: 0 6px 12px rgba(0,0,0,.175); display: none;
        max-height: 250px; overflow-y: auto;
    }
    .search-item { padding: 10px 15px; cursor: pointer; border-bottom: 1px solid #f4f4f4; }
    .search-item:hover { background-color: #3c8dbc; color: #ffffff !important; }
    
    .staff-stats-box {
        display: none; position: fixed; top: 50%; right: 20px;
        transform: translateY(-50%); background: #ffffff; border: 1px solid #ddd;
        padding: 15px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        z-index: 9999; min-width: 220px;
    }
    .stats-label { font-size: 10px; color: #888; text-transform: uppercase; display: block; font-weight: 600; }
    .stats-value { font-size: 15px; font-weight: bold; color: #333; margin-bottom: 8px; display: block; }
    .text-success-custom { color: #28a745; }
    .text-danger-custom { color: #dc3545; }
    .text-info-custom { color: #17a2b8; }
    .stats-hr { margin: 8px 0; border: 0; border-top: 1px solid #eee; }
    .hint-text { font-size: 12px; font-style: italic; color: #777; margin-top: 5px; display: block; }

    .upload-box {
        position: relative; border: 1px dashed #3c8dbc; border-radius: 8px;
        padding: 30px; text-align: center; cursor: pointer; transition: all 0.3s ease; background-color: #f9f9f9;
    }
    .upload-box:hover { border-color: #1a73e8; background-color: #e6f0fa; }
    .upload-input { position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
    .upload-content { display: flex; flex-direction: column; align-items: center; justify-content: center; }
    .upload-content i { font-size: 40px; color: #3c8dbc; margin-bottom: 8px; transition: transform 0.3s ease; }
    .upload-box:hover .upload-content i { transform: scale(1.2); }
    .upload-content p { font-weight: 500; margin: 0; font-size: 16px; color: #333; }
    .upload-content small { font-size: 12px; color: #555; }
    #file_name_preview { margin-top: 10px; font-size: 14px; color: #3c8dbc; font-weight: 500; }
    #file_name_preview span { display: inline-block; background-color: #e6f0fa; padding: 5px 10px; margin: 3px 0; border-radius: 5px; font-size: 13px; color: #1a73e8; }
</style>

<div class="content-wrapper" style="margin-top:0px;">
    <section class="content-header">
        <div class="row">
       <div class="col-md-3">
    <div class="info-box bg-yellow" style="height: 65px; cursor:pointer;" onclick="window.location.href='<?php echo site_url('admin/expense/expenseData'); ?>'">
        <span class="info-box-icon" style="height: 65px; line-height: 65px;"><i class="fa fa-money"></i></span>
        <div class="info-box-content">
            <span class="info-box-text">
                <?php echo ($this->input->get('from_date')) ? 'Filtered Expense' : 'Total Voucher Expense'; ?>
            </span>
            <span class="info-box-number">
                <?php echo $currency_symbol . number_format($filtered_total_expense, 2); ?>
            </span>
        </div>
    </div>
</div>
          
           <div class="col-md-3">
    <div class="info-box bg-red" style="height: 65px;">
        <span class="info-box-icon" style="height: 65px; line-height: 65px;">
            <i class="fa fa-arrow-down"></i>
        </span>

        <div class="info-box-content">

            <?php
                $from = $this->input->get('from_date');
                $to   = $this->input->get('to_date');
                $today = date('Y-m-d');

                if (!empty($from) && !empty($to)) {

                    if ($from == $today && $to == $today) {
                        $title = "Today Cash Out";
                    } else {
                        $title = "Cash Out (" .
                                 date('d M Y', strtotime($from)) .
                                 " - " .
                                 date('d M Y', strtotime($to)) .
                                 ")";
                    }

                } else {
                    $title = "All Time Cash Out";
                }
            ?>

            <span class="info-box-text">
                <?php echo $title; ?>
            </span>

            <span class="info-box-number">
                <?php echo $currency_symbol . number_format($period_expense, 2); ?>
            </span>

        </div>
    </div>
</div>

            <div class="col-md-3">
                <div class="info-box bg-green" style="height: 65px;">
                    <span class="info-box-icon" style="height: 65px; line-height: 65px;"><i class="fa fa-plus"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Income</span>
                        <span class="info-box-number">
                            <?php echo $currency_symbol . number_format($period_income, 2); ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="info-box bg-aqua" style="height: 65px; cursor:pointer;" onclick="window.location.href='<?php echo site_url('admin/expense/staff_list'); ?>'">
                    <span class="info-box-icon" style="height: 65px; line-height: 65px;"><i class="fa fa-user"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Staff Cash Hand</span>
                        <span class="info-box-number">
                            <?php echo $currency_symbol . number_format($total_cash_advance, 2); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-body">
                <form method="get" action="<?php echo site_url('admin/expense'); ?>">
                    <div class="row">
                        <div class="col-md-2">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-control" 
                                   value="<?php echo $this->input->get('from_date') ?? date('Y-m-d'); ?>">
                        </div>

                        <div class="col-md-2">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-control" 
                                   value="<?php echo $this->input->get('to_date') ?? date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-2">
                            <label>Data Type</label>
                            <select name="type_filter" class="form-control">
                                <option value="">All Transactions</option>
                                <option value="Cash Advance" <?php if($this->input->get('type_filter')=='Cash Advance') echo 'selected'; ?>>Cash Given</option>
                                <option value="voucher expense" <?php if($this->input->get('type_filter')=='voucher expense') echo 'selected'; ?>>Voucher Expense</option>
                                <option value="Return" <?php if($this->input->get('type_filter')=='Return') echo 'selected'; ?>>Returns</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Search Staff/Purpose</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" value="<?php echo $this->input->get('search'); ?>" placeholder="Search...">
                                <span class="input-group-btn">
                                    <button type="submit" class="btn btn-info btn-flat" title="Search"><i class="fa fa-search"></i></button>
                                    <a href="<?php echo site_url('admin/expense'); ?>" class="btn btn-danger btn-flat" title="Reset Filter">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row" style="margin-top: 15px;">
                        <div class="col-md-12 text-right">
                            <button type="button" onclick="openAddModal('Cash Advance')" class="btn btn-primary"><i class="fa fa-plus"></i> Give Amount</button>
                            <button type="button" onclick="openAddModal('voucher expense')" class="btn btn-warning"><i class="fa fa-file-text"></i> Voucher Expense</button>
                            <button type="button" onclick="openReturnModal()" class="btn btn-success"><i class="fa fa-undo"></i> Return Cash</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="box">
            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped" id="expenseTable">
                    <thead>
                        <tr>
                            <th style="background:#00c0ef; color: white;">SL</th>
                            <th style="background:#00c0ef; color: white; cursor:pointer;">
                                Date <i class="fa fa-sort-amount-desc pull-right" style="opacity: 0.5;"></i>
                            </th>
                            <th style="background:#00c0ef; color: white; cursor:pointer;">
                                Staff <i class="fa fa-sort pull-right" style="opacity: 0.3;"></i>
                            </th>
                            <th style="background:#00c0ef; color: white; cursor:pointer;">
                                Amount <i class="fa fa-sort pull-right" style="opacity: 0.3;"></i>
                            </th>
                            <th style="background:#00c0ef; color: white;">Payment Method</th>
                            <th style="background:#00c0ef; color: white;">Note</th>
                            <th style="background:#00c0ef; color: white;">Responsible</th>
                            <th style="background:#00c0ef; color: white;">Category</th>
                            <th style="background:#00c0ef; color: white;">Type</th>
                            <th style="background:#00c0ef; color: white; width: 80px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if(!empty($expenselist)){ 
                            $sl = 1; 
                            foreach ($expenselist as $row): 
                                $is_return = ($row['expense_type'] == 'Return');
                                $row_style = $is_return ? 'style="background-color: #f0fff4;"' : '';
                        ?>
                        <tr <?php echo $row_style; ?>>
                            <td><?php echo $sl++; ?></td> 
                           <td data-order="<?php echo strtotime($row['date_expanse']); ?>">
    <?php 
    // Check if this is a return record (from additional_return table)
    if ($row['expense_type'] == 'Return') {
        // For returns: combine date and return_time
        if (!empty($row['return_time'])) {
            // If return_time exists, use it
            echo date('d-m-Y h:i A', strtotime($row['date_expanse'] . ' ' . $row['return_time']));
        } else {
            // Fallback to just date
            echo date('d-m-Y', strtotime($row['date_expanse']));
        }
    } else {
        // For expenses: check if expense_time exists
        if (!empty($row['expense_time'])) {
            // If expense_time exists as a separate field
            if (strlen($row['expense_time']) <= 8) {
                // It's just a time string (HH:MM:SS)
                echo date('d-m-Y', strtotime($row['date_expanse'])) . ' ' . date('h:i A', strtotime($row['expense_time']));
            } else {
                // expense_time might already contain full datetime
                echo date('d-m-Y h:i A', strtotime($row['expense_time']));
            }
        } else {
            // Use date_expanse which might contain datetime
            echo date('d-m-Y h:i A', strtotime($row['date_expanse']));
        }
    }
    ?>
</td>
                            <td><?php echo $row['handovered_to']; ?></td>
                            <td><?php echo number_format($row['amount'], 2); ?></td>
                            <td><?php echo $row['provide_payment_method']; ?></td>
                            <td><?php echo $row['note']; ?></td>
                            <td><?php echo $row['generated_by']; ?></td>
                            <td><?php echo $row['ledger_name']; ?></td>
                            <td>
                                <?php 
                                    if($row['expense_type'] == 'Cash Advance') echo '<span class="label label-primary">Cash Given</span>';
                                    elseif($row['expense_type'] == 'voucher expense') echo '<span class="label label-warning">Voucher</span>';
                                    else echo '<span class="label label-success">Return</span>';
                                ?>
                            </td>
                            <td>
    <button type="button" class="btn btn-info btn-xs" onclick='viewRecord(<?php echo json_encode($row); ?>)' title="View Details">
        <i class="fa fa-eye"></i>
    </button>
    
    <button type="button" class="btn btn-default btn-xs" onclick='openEditModal(<?php echo json_encode($row); ?>)' title="Edit">
        <i class="fa fa-pencil"></i>
    </button>
    <button type="button" class="btn btn-default btn-xs" onclick="deleteRecord(<?php echo $row['id']; ?>, '<?php echo $row['expense_type']; ?>')" title="Delete">
        <i class="fa fa-trash text-danger"></i>
    </button>
</td>
                        </tr>
                        <?php endforeach; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- Expense Modal (Voucher & Cash Advance) -->
<div class="modal fade" id="expenseModal" role="dialog">
    <div class="modal-dialog modal-lg">
        <form id="expenseForm" method="post" action="<?php echo site_url('admin/expense/save_expense'); ?>" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header bg-blue" style="display:flex; align-items:center; justify-content:space-between;">
                    <h4 class="modal-title" id="modalTitle" style="margin:0;">Expense Entry</h4>
                    <div style="display:flex; align-items:center; gap:15px;">
                        <span id="current_balance" style="background:#fff; color:black; padding:4px 12px; border-radius:20px; font-weight:bold; font-size:13px;">Staff Cash in: 0.00</span>
                        <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:1;">&times;</button>
                    </div>
                </div>
                <div class="modal-body">
                    <!-- Hidden Fields -->
                    <input type="hidden" name="expense_type" id="f_expense_type">
                    <input type="hidden" name="ledger_code" id="hidden_ledger_code">
                    <input type="hidden" name="ledger_name" id="hidden_ledger_name">
                    <input type="hidden" name="sub_ledger_name" id="hidden_sub_ledger_name">
                    <input type="hidden" name="staff_id" id="staff_id">
                    <input type="hidden" name="exp_head_id" value="0">
                    
                    <div class="row">
                        <!-- Date Field -->
                        <div class="col-md-4">
                            <label>Date <span class="text-danger">*</span></label>
                            <input type="date" name="date_expanse" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <!-- Time Field -->
                        <div class="col-md-4">
                            <label>Time <span class="text-danger">*</span></label>
                            <input type="time" name="expense_time" class="form-control" value="<?php echo date('H:i'); ?>" required>
                        </div>
                        
                        <!-- Staff Search -->
                        <div class="col-md-4 relative">
                            <label>Select Staff <span class="text-danger">*</span></label>
                            <input type="text" id="staff_search" name="handovered_to" class="form-control" autocomplete="off" placeholder="Search staff..." required>
                            <div id="staff_list" class="result-box"></div>
                        </div>
                        
                        <!-- Category (Voucher only) -->
                        <div class="expense-extra-fields col-md-4" style="margin-top:15px;">
                            <label>Category <span class="text-danger">*</span></label>
                            <select name="sub_ledger_code" class="form-control" onchange="autoSelectLedger(this.value)">
                                <option value="">Select Category</option>
                                <?php foreach($sub_ledgers as $sl): ?>
                                    <option value="<?php echo $sl['sub_ledger_code']; ?>"><?php echo $sl['sub_ledger_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Details (Voucher only) -->
                        <div class="expense-extra-fields col-md-4" style="margin-top:15px;">
                            <label>Details <span class="text-danger">*</span></label>
                            <input type="text" name="detail" class="form-control">
                        </div>
                        
                        <!-- Purpose (Cash Advance only) -->
                        <div class="col-md-4" id="purpose-field" style="margin-top:15px;">
                            <label>Purpose <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control">
                        </div>
                        
                        <!-- Amount -->
                        <div class="col-md-4" style="margin-top:15px;">
                            <label>Amount <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="amount" id="amount_input" class="form-control" required>
                        </div>
                        
                        <!-- Invoice No (Optional - Voucher only) -->
                        <div class="col-md-4 expense-extra-fields" style="margin-top:15px;">
                            <label>Invoice No</label>
                            <input type="text" name="invoice_no" class="form-control" placeholder="Enter invoice number (optional)">
                        </div>
                        
                        <!-- Payment Method (Cash Advance only) -->
                        <div class="col-md-4 payment-method-field" style="margin-top:15px;">
                            <label>Payment Method <span class="text-danger">*</span></label>
                            <select name="provide_payment_method" class="form-control">
                                <option value="">Select Payment method</option>
                                <option value="Cash">Cash</option>
                                <option value="Bkash">Bkash</option>
                                <option value="Rocket">Rocket</option>
                                <option value="Nagad">Nagad</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                            </select>
                        </div>
                        
                        <!-- Note -->
                        <div class="col-md-4" style="margin-top:15px;">
                            <label>Note</label>
                            <input type="text" name="note" class="form-control">
                        </div>
                        
                        <!-- Document Upload -->
                        <div class="col-md-4 expense-extra-fields" style="margin-top:15px;">
                            <label>Attach Document</label>
                            <div class="upload-box">
                                <input type="file" name="documents" id="documents" class="upload-input" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                <div class="upload-content">
                                    <i class="fa fa-cloud-upload"></i>
                                    <p>Click or Drag file</p>
                                    <small>JPG, PNG, PDF (Max 5MB)</small>
                                </div>
                            </div>
                            <div id="file_name_preview"></div>
                        </div>
                    </div>
                </div>





<!-- Cash In Hand Option (Voucher Only) -->
<div class="col-md-12 expense-extra-fields" style="margin-top:15px;">
    <label>
        <input type="checkbox" id="cash_hand_checkbox" name="create_cash_hand" value="1">
        Also add this amount to Staff Cash In Hand
    </label>
</div>

<div class="col-md-4 cash-hand-extra" style="display:none;">
   
    <label>Purpose</label>
    <input type="text" name="cash_purpose" class="form-control" placeholder="Purpose for cash hand">
</div>

<div class="col-md-4 cash-hand-extra" style="display:none;">
    <label>Cash Amount</label>
    <input type="number" step="0.01" name="cash_amount" class="form-control">
</div>

<script>
    // Cash Hand Checkbox Toggle
$(document).on('change', '#cash_hand_checkbox', function() {

    if($(this).is(':checked')){

        $('.cash-hand-extra').slideDown();

    }else{

        $('.cash-hand-extra').slideUp();
        $('input[name="cash_purpose"]').val('');
        $('input[name="cash_amount"]').val('');

    }

});
</script>



                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Return Modal -->
<div class="modal fade" id="returnModal" role="dialog">
    <div class="modal-dialog">
        <form id="returnForm" method="post" action="<?php echo site_url('admin/expense/save_return_amount'); ?>">
            <div class="modal-content">
                <div class="modal-header bg-green" style="color:white;">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Record Return Cash</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Return Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Time <span class="text-danger">*</span></label>
                            <input type="time" name="return_time" class="form-control" value="<?php echo date('H:i'); ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Staff Name <span class="text-danger">*</span></label>
                            <input type="text" id="ret_staff_search" class="form-control" autocomplete="off" placeholder="Type name..." required>
                            <input type="hidden" id="ret_staff_id" name="staff_id">
                            <div id="ret_staff_list" class="result-box"></div>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Amount Returned <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" id="ret_amt_input" name="return_amount" class="form-control" required oninput="calculateLiveBalance()">
                            <span id="balance_hint" class="hint-text"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Payment Method <span class="text-danger">*</span></label>
                            <select name="return_payment_mode" class="form-control" required>
                                <option value="Cash" selected>Cash</option>
                                <option value="Bkash">Bkash</option>
                                <option value="Rocket">Rocket</option>
                                <option value="Nagad">Nagad</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Note</label>
                            <textarea name="note" id="ret_note" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Process Return</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="view_title">Transaction Details</h4>
            </div>
            <div class="modal-body">
                <table class="table table-striped">
                    <tr><th width="40%">Expense Type</th><td id="view_type"></td></tr>
                    <tr><th>Date</th><td id="view_date"></td></tr>
                    <tr><th>Handover To</th><td id="view_staff"></td></tr>
                    <tr class="bg-warning"><th>Amount</th><td id="view_amount" style="font-weight: bold;"></td></tr>
                    <tr><th>Payment Method</th><td id="view_method"></td></tr>
                    <tr><th>Category</th><td id="view_ledger"></td></tr>
                    <tr><th>InvoiceNo</th><td id="view_invoice"></td></tr>
                    <tr><th>Note</th><td id="view_note"></td></tr>
                    <tr><th>Given By</th><td id="view_generated"></td></tr>
                    <tr id="cash_hand_row" class="bg-info">
                        <th>Staff Cash In Hand</th>
                        <td id="view_cash_hand" style="font-weight: bold; color: #004085;">Calculating...</td>
                    </tr>
                    <tr>
                        <th>Documents</th>
                        <td id="view_document"></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>
    function viewRecord(data) {
    // Basic Information
    $('#view_type').html(data.expense_type);
    $('#view_date').html(data.date_expanse);
    $('#view_staff').html(data.handovered_to);
    $('#view_amount').html(data.amount);
    $('#view_method').html(data.provide_payment_method);
    $('#view_ledger').html(data.ledger_name);
    $('#view_invoice').html(data.invoice_no || '-');
    $('#view_note').html(data.note || '-');
    $('#view_generated').html(data.generated_by);

    // Handle Voucher Link
    if (data.documents) {
        var fileUrl = "<?php echo base_url(); ?>uploads/hospital_expense/" + data.documents;
        $('#view_document').html('<a href="' + fileUrl + '" target="_blank" class="btn btn-xs btn-primary"><i class="fa fa-download"></i> View/Download Voucher</a>');
    } else {
        $('#view_document').html('<span class="text-muted">No file attached</span>');
    }

    // Fetch Staff Cash in Hand via AJAX
    if (data.staff_id) {
        $('#view_cash_hand').text('Loading...');
        $.ajax({
            url: "<?php echo base_url('admin/expense/get_staff_balance'); ?>",
            type: "POST",
            data: { staff_id: data.staff_id },
            dataType: "json",
            success: function(res) {
                // Assuming balance logic: (Advances - Returns - Spent)
                // Note: You may need to tweak your get_staff_balance controller to subtract vouchers too
                $('#view_cash_hand').text(res.balance);
            },
            error: function() {
                $('#view_cash_hand').text('Error fetching balance');
            }
        });
    } else {
        $('#cash_hand_row').hide();
    }

    $('#viewModal').modal('show');
}
</script>
<script>
$(document).ready(function () {
    // ============================================
    // INITIALIZATION & VARIABLES
    // ============================================
    var currentBalance = 0;
    var global_current_bal = 0;
    
    // Check if date filter is active for DataTable
    var isFiltered = "<?php echo $this->input->get('from_date'); ?>" !== "";

    // ============================================
    // DATA TABLE INITIALIZATION
    // ============================================
    if ($.fn.DataTable.isDataTable('#expenseTable')) {
        $('#expenseTable').DataTable().destroy();
    }
    
    $('#expenseTable').DataTable({
        "order": [[1, "desc"]],
        "pageLength": 25,
        "language": {
            "emptyTable": isFiltered ? "No transactions found for these dates" : "No transactions today"
        },
        "columnDefs": [
            {"type": "num", "targets": 1}
        ]
    });

    // ============================================
    // STAFF SEARCH FUNCTIONALITY
    // ============================================
    function showFullStaffList(context) {
        const container = context === 'return' ? $("#ret_staff_list") : $("#staff_list");
        $.get("<?php echo site_url('admin/expense/search_staff'); ?>", {
            keyword: '',
            context: context
        }, function(data) {
            container.html(data).show();
        });
    }

    // Expense staff search
    $("#staff_search").on("keyup input", function() {
        let key = $(this).val();
        if (key.length > 0) {
            $.get("<?php echo site_url('admin/expense/search_staff'); ?>", {
                keyword: key,
                context: 'expense'
            }, function(data) {
                $("#staff_list").html(data).show();
            });
        } else {
            showFullStaffList('expense');
        }
    }).on("focus click", function() {
        showFullStaffList('expense');
    });

    // Return staff search
    $("#ret_staff_search").on("keyup input", function() {
        let key = $(this).val();
        if (key.length > 0) {
            $.get("<?php echo site_url('admin/expense/search_staff'); ?>", {
                keyword: key,
                context: 'return'
            }, function(data) {
                $("#ret_staff_list").html(data).show();
            });
        } else {
            showFullStaffList('return');
        }
    }).on("focus click", function() {
        showFullStaffList('return');
    });

    // Hide staff lists when clicking outside
    $(document).on("click", function(e) {
        if (!$(e.target).closest("#staff_search, #staff_list").length) $("#staff_list").hide();
        if (!$(e.target).closest("#ret_staff_search, #ret_staff_list").length) $("#ret_staff_list").hide();
    });

    // ============================================
    // STAFF SELECTION FUNCTIONS
    // ============================================
    window.selectStaff = function(id, name) {
        $("#staff_search").val(name);
        $("#staff_id").val(id);
        $("#staff_list").hide();
        $.post("<?php echo site_url('admin/expense/get_staff_balance'); ?>", {
            staff_id: id
        }, function(res) {
            let obj = JSON.parse(res);
            currentBalance = parseFloat(obj.balance) || 0;
            updateExpenseLiveBalance();
        });
    };

    window.selectStaffForReturn = function(id, name) {
        $("#ret_staff_search").val(name);
        $("#ret_staff_id").val(id);
        $("#ret_staff_list").hide();
        $.post("<?php echo site_url('admin/expense/get_staff_balance'); ?>", {
            staff_id: id
        }, function(res) {
            let obj = JSON.parse(res);
            global_current_bal = parseFloat(obj.balance) || 0;
            calculateLiveBalance();
        });
    };

    // ============================================
    // BALANCE CALCULATION FUNCTIONS
    // ============================================
    function updateExpenseLiveBalance() {
        let amount = parseFloat($("#amount_input").val()) || 0;
        let type = $('#f_expense_type').val();
        let newBalance = (type === 'voucher expense') ? currentBalance - amount : currentBalance + amount;
        $("#current_balance").html(`Staff Cash: ${currentBalance.toFixed(2)} &rarr; <span style="color:${newBalance < 0 ? 'red' : 'black'}">${newBalance.toFixed(2)}</span>`);
    }

    $("#amount_input").on("input", updateExpenseLiveBalance);

    window.calculateLiveBalance = function() {
        let returnInput = parseFloat($("#ret_amt_input").val()) || 0;
        let remaining = global_current_bal - returnInput;
        if ($("#ret_staff_id").val() !== "") {
            $("#balance_hint").html(`Staff has <b>${global_current_bal.toFixed(2)}</b>. Remaining: <b style='color:green;'>${remaining.toFixed(2)}</b>.`);
        }
    };

    // ============================================
    // FILE UPLOAD PREVIEW
    // ============================================
    $(document).on('change', '#documents', function() {
        const preview = $('#file_name_preview');
        preview.empty();
        if (this.files.length > 0) {
            Array.from(this.files).forEach(file => {
                preview.append(`<span><i class="fa fa-file"></i> ${file.name}</span> `);
            });
        }
    });

    $(document).on('click', '.upload-box', function() {
        $(this).find('input[type="file"]').click();
    });

    // ============================================
    // AUTO-SELECT LEDGER FUNCTION
    // ============================================
    window.autoSelectLedger = function(subCode) {
        if (!subCode) return;
        $.post("<?php echo site_url('admin/expense/get_ledger_by_sub'); ?>", {
            sub_ledger_code: subCode
        }, function(res) {
            try {
                let obj = JSON.parse(res);
                if (obj) {
                    $('#hidden_ledger_code').val(obj.ledger_code);
                    $('#hidden_ledger_name').val(obj.ledger_name);
                    
                    // Also set sub_ledger_name from the selected option
                    let selectedText = $('select[name="sub_ledger_code"] option:selected').text();
                    $('#hidden_sub_ledger_name').val(selectedText);
                    
                    console.log('Ledger set:', obj);
                }
            } catch(e) {
                console.log('Error parsing ledger response:', e);
            }
        });
    };

    // ============================================
    // MODAL OPEN FUNCTIONS
    // ============================================
    window.openAddModal = function(type) {
        let form = $('#expenseForm')[0];
        form.reset();

        // Reset form attributes
        $(form).attr('action', "<?php echo site_url('admin/expense/save_expense'); ?>");
        $('#f_expense_type').val(type);
        
        // Reset all fields
        $('#staff_id').val('');
        $('#staff_search').val('');
        $('#hidden_ledger_code, #hidden_ledger_name, #hidden_sub_ledger_name').val('');
        $('#file_name_preview').empty();
        
        // Clear all input fields
        $('input[name="name"]').val(''); // Purpose
        $('input[name="detail"]').val(''); // Details
        $('input[name="invoice_no"]').val(''); // Invoice
        $('select[name="sub_ledger_code"]').val(''); // Category
        $('input[name="amount"]').val(''); // Amount
        $('select[name="provide_payment_method"]').val(''); // Payment method
        $('input[name="note"]').val(''); // Note
        $('input[name="date_expanse"]').val('<?php echo date('Y-m-d'); ?>');
        $('input[name="expense_time"]').val('<?php echo date('H:i'); ?>');

        if (type === 'voucher expense') {
            $('#modalTitle').text('Voucher Expense Entry');
            
            // Show/hide fields
            $('.expense-extra-fields').show();
            $('.payment-method-field').hide();
            $('#purpose-field').hide();
            
            // Set required attributes for voucher
            $('input[name="name"]').prop('required', false); // Purpose NOT required
            $('select[name="sub_ledger_code"]').prop('required', true); // Category required
            $('input[name="detail"]').prop('required', true); // Details required
            $('input[name="invoice_no"]').prop('required', false); // Invoice OPTIONAL
            $('select[name="provide_payment_method"]').prop('required', false); // Payment method not required
            
        } else { // Cash Advance
            $('#modalTitle').text('Cash Given');
            
            // Show/hide fields
            $('.expense-extra-fields').hide();
            $('.payment-method-field').show();
            $('#purpose-field').show();
            
            // Set required attributes for cash advance
            $('input[name="name"]').prop('required', true); // Purpose required
            $('select[name="sub_ledger_code"]').prop('required', false); // Category not required
            $('input[name="detail"]').prop('required', false); // Details not required
            $('input[name="invoice_no"]').prop('required', false); // Invoice not required
            $('select[name="provide_payment_method"]').prop('required', true); // Payment method required
        }

        $('#expenseModal').modal('show');
    };

    window.openReturnModal = function() {
        let form = $('#returnForm')[0];
        form.reset();
        
        // Reset return form
        $(form).attr('action', "<?php echo site_url('admin/expense/save_return_amount'); ?>");
        $('#ret_staff_id').val('');
        $('#ret_staff_search').val('');
        $('#ret_amt_input').val('');
        $('#ret_note').val('');
        $('select[name="return_payment_mode"]').val('Cash');
        $('#balance_hint').text('');
        
        $('#returnModal').modal('show');
    };

    // ============================================
    // EDIT FUNCTIONS
    // ============================================
    window.openEditModal = function(data) {
        if (data.expense_type == 'Return') {
            // Edit return
            $('#returnModal').modal('show');
            $('#ret_staff_id').val(data.staff_id);
            $('#ret_staff_search').val(data.handovered_to);
            $('#ret_amt_input').val(data.amount);
            $('#ret_note').val(data.note);
            $('select[name="return_payment_mode"]').val(data.provide_payment_method);
            $('#returnForm').attr('action', '<?php echo site_url("admin/expense/update_return/"); ?>' + data.id);
        } else {
            // Edit expense (voucher or cash advance)
            $('#expenseModal').modal('show');
            $('#expenseForm').attr('action', '<?php echo site_url("admin/expense/update_expense/"); ?>' + data.id);
            $('#f_expense_type').val(data.expense_type);
            
            // Set common fields
            $('#staff_id').val(data.staff_id);
            $('#staff_search').val(data.handovered_to);
            $('input[name="name"]').val(data.name);
            $('#amount_input').val(data.amount);
            $('input[name="note"]').val(data.note);
            
            if (data.date_expanse) {
                $('input[name="date_expanse"]').val(data.date_expanse.split(' ')[0]);
            }
            
            if (data.expense_time) {
                // Handle time format
                if (typeof data.expense_time === 'string' && data.expense_time.includes(':')) {
                    $('input[name="expense_time"]').val(data.expense_time.substring(0, 5));
                }
            }
            
            // Set hidden ledger fields
            $('#hidden_ledger_code').val(data.ledger_code);
            $('#hidden_ledger_name').val(data.ledger_name);
            $('#hidden_sub_ledger_name').val(data.sub_ledger_name);
            
            // Set type-specific fields and UI
            if (data.expense_type === 'voucher expense') {
                $('#modalTitle').text('Edit Voucher Expense');
                $('.expense-extra-fields').show();
                $('.payment-method-field').hide();
                $('#purpose-field').hide();
                
                $('select[name="sub_ledger_code"]').val(data.sub_ledger_code);
                $('input[name="detail"]').val(data.detail);
                $('input[name="invoice_no"]').val(data.invoice_no);
                
                // Set required attributes
                $('input[name="name"]').prop('required', false);
                $('select[name="sub_ledger_code"]').prop('required', true);
                $('input[name="detail"]').prop('required', true);
                $('input[name="invoice_no"]').prop('required', false);
                $('select[name="provide_payment_method"]').prop('required', false);
                
            } else {
                $('#modalTitle').text('Edit Cash Advance');
                $('.expense-extra-fields').hide();
                $('.payment-method-field').show();
                $('#purpose-field').show();
                
                $('select[name="provide_payment_method"]').val(data.provide_payment_method);
                
                // Set required attributes
                $('input[name="name"]').prop('required', true);
                $('select[name="sub_ledger_code"]').prop('required', false);
                $('input[name="detail"]').prop('required', false);
                $('input[name="invoice_no"]').prop('required', false);
                $('select[name="provide_payment_method"]').prop('required', true);
            }
        }
    };

    // ============================================
    // DELETE FUNCTION
    // ============================================
    window.deleteRecord = function(id, type) {
        if (confirm("Are you sure you want to permanently delete this " + type + "?")) {
            $.ajax({
                url: "<?php echo site_url('admin/expense/delete_record'); ?>",
                type: 'POST',
                data: {
                    id: id,
                    type: type
                },
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        alert('Deleted successfully');
                        location.reload();
                    } else {
                        alert('Error: ' + res.message);
                    }
                },
                error: function() {
                    alert('Error occurred while deleting');
                }
            });
        }
    };

    // ============================================
    // FORM SUBMISSIONS (AJAX)
    // ============================================
    
    // Expense Form Submit (Voucher/Cash Advance)
    $('#expenseForm').on('submit', function(e) {

    e.preventDefault();

    let form = $(this);
    let submitBtn = form.find('button[type="submit"]');
    let formData = new FormData(this);

    submitBtn.prop('disabled', true).text('Saving...');

    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',

        success: function(res){

            console.log("Server response:", res);

            alert(res.message || "Process completed");

            // close modal
            $('#expenseModal').modal('hide');

            // reload page
            location.reload();

        },

        error: function(xhr){

            console.log("AJAX Error:", xhr.responseText);

            alert("Server error occurred");

            // close modal
            $('#expenseModal').modal('hide');

            // reload page
            location.reload();

        }

    });

});

    // Return Form Submit
    $('#returnForm').on('submit', function(e) {
        e.preventDefault();
        
        let submitBtn = $(this).find('button[type="submit"]');
        submitBtn.prop('disabled', true).text('Processing...');

        let actionUrl = $(this).attr('action');

        $.ajax({
            url: actionUrl,
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                try {
                    let res = typeof response === 'string' ? JSON.parse(response) : response;
                    if (res.status === 'success') {
                        alert(res.message || 'Return Processed!');
                        location.reload();
                    } else {
                        alert(res.message || 'Error occurred');
                        submitBtn.prop('disabled', false).text('Process Return');
                    }
                } catch(e) {
                    alert('Return Processed!');
                    location.reload();
                }
            },
            error: function(xhr, status, error) {
                console.log('Error:', error);
                console.log('Response:', xhr.responseText);
                alert('Error occurred while processing return!');
                submitBtn.prop('disabled', false).text('Process Return');
            }
        });
    });
    
});
</script>


