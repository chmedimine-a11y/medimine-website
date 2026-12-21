<script src="<?php echo base_url(); ?>backend/bootstrap/js/bootstrap.min.js"></script>

<div class="table-container" style="margin-top:50px; width: 85%; margin-left: 230px; padding: 20px; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 5px;">
    
    <div class="row" style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px;">
        <div class="col-md-8">
            <h3 style="margin:0; font-size: 18px; color: #333;">
                <i class="fa fa-list-alt text-aqua"></i> 
                Category: <span class="text-primary"><?php echo !empty($ledger['ledger_name']) ? $ledger['ledger_name'] : 'All Categories'; ?></span>
            </h3>
            <p class="text-muted" style="margin-bottom:0; margin-top:5px;">
                <?php if($this->input->get('from_date')): ?>
                    Period: <b><?php echo date('d M, Y', strtotime($this->input->get('from_date'))); ?></b> to <b><?php echo date('d M, Y', strtotime($this->input->get('to_date'))); ?></b>
                <?php else: ?>
                    Showing all-time transactions.
                <?php endif; ?>
            </p>
        </div>

        <div class="col-md-4 text-right">
            <div style="background: #fcfcfc; border: 1px solid #eee; padding: 10px; border-radius: 4px; display: inline-block; min-width: 150px;">
                <p style="margin:0; font-size: 11px; color: #777; text-transform: uppercase; letter-spacing: 1px;">Total Amount</p>
                <h3 style="margin:0; color: #d9534f; font-weight: bold; font-size: 22px;">
                    <?php echo $currency_symbol . number_format($total_voucher_amount, 2); ?>
                </h3>
            </div>
           
        </div>
    </div>

    <table class="table table-hover table-striped" style="margin-top:-25px;">
        <thead>
            <tr>
                <th style="background: #00c0ef; color:white; width: 40px;">Sl</th>
                <th style="background: #00c0ef; color:white;">Date</th>
                <th style="background: #00c0ef; color:white;">Handovered To</th>
                <th style="background: #00c0ef; color:white;">Details</th>
                <th style="background: #00c0ef; color:white; text-right">Amount</th>
              
                <th style="background: #00c0ef; color:white;">Note</th>
                <th style="background: #00c0ef; color:white; width: 50px;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($expense_list)) { 
                $sl = $start_index + 1; 
                foreach($expense_list as $row) { 
                    $json_data = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                    ?>
                    <tr>
                        <td><?php echo $sl++; ?></td>
                        <td><?php echo date('d-m-Y', strtotime($row['date_expanse'])); ?></td>
                        <td><i class="fa fa-user text-muted"></i> <?php echo $row['staff_name']; ?></td>
                        <td><?php echo $row['detail']; ?></td>
                        <td style="font-weight: bold; color: #333;"><?php echo $currency_symbol . number_format($row['amount'], 2); ?></td>
                       
                        <td class="text-muted" style="font-size: 11px;">
                            <?php echo (strlen($row['note']) > 30) ? substr($row['note'],0,30).'...' : $row['note']; ?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-default btn-xs" onclick='viewRecord(<?php echo $json_data; ?>)' title="View Details">
                                <i class="fa fa-eye"></i>
                            </button>
                        </td>
                    </tr>
            <?php } 
            } else { ?>
                <tr><td colspan="8" class="text-center" style="padding: 50px;">No records found for this selection.</td></tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="row">
        <div class="col-md-12">
            <div class="pull-right">
                <?php echo $links; ?>
            </div>
            <p class="text-muted">Showing <?php echo count($expense_list); ?> of <?php echo $total_rows; ?> entries</p>
        </div>
    </div>
</div>

<div class="modal fade" id="viewModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: #00c0ef; color: #fff;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Transaction Details</h4>
            </div>
            <div class="modal-body">
                <table class="table table-striped">
                    <tr><th width="40%">Handover To</th><td id="view_staff"></td></tr>
                    <tr class="bg-warning"><th>Amount</th><td id="view_amount" style="font-weight: bold; font-size: 16px;"></td></tr>
                    <tr><th>Date</th><td id="view_date"></td></tr>
                    <tr><th>Category</th><td id="view_ledger"></td></tr>
                    <!--<tr><th>Payment Method</th><td id="view_method"></td></tr>-->
                    <tr><th>Invoice No</th><td id="view_invoice"></td></tr>
                    <tr><th>Note</th><td id="view_note"></td></tr>
                    <tr><th>Documents</th><td id="view_document"></td></tr>
                   <!-- <tr id="cash_hand_row" class="bg-info">
                        <th>Staff Cash In Hand</th>
                        <td id="view_cash_hand" style="font-weight: bold; color: #004085;">Calculating...</td>
                    </tr>-->
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewRecord(data) {
    var symbol = "<?php echo $currency_symbol; ?>";
   $('#view_date').html(data.date_expanse.split(' ')[0]);
    $('#view_staff').html(data.staff_name);
    $('#view_amount').html(symbol + parseFloat(data.amount).toLocaleString(undefined, {minimumFractionDigits: 2}));
    $('#view_method').html(data.provide_payment_method);
    $('#view_ledger').html(data.ledger_name);
    $('#view_invoice').html(data.invoice_no || '-');
    $('#view_note').html(data.note || '-');

    if (data.documents) {
        var fileUrl = "<?php echo base_url(); ?>uploads/hospital_expense/" + data.documents;
        $('#view_document').html('<a href="' + fileUrl + '" target="_blank" class="btn btn-xs btn-primary">View Voucher</a>');
    } else {
        $('#view_document').html('<span class="text-muted">No file</span>');
    }

    if (data.staff_id) {
        $('#cash_hand_row').show();
        $('#view_cash_hand').text('Loading...');
        $.ajax({
            url: "<?php echo base_url('admin/expense/get_staff_balance'); ?>",
            type: "POST",
            data: { staff_id: data.staff_id },
            dataType: "json",
            success: function(res) { $('#view_cash_hand').text(symbol + res.balance); },
            error: function() { $('#view_cash_hand').text('Error'); }
        });
    } else {
        $('#cash_hand_row').hide();
    }
    $('#viewModal').modal('show');
}
</script>