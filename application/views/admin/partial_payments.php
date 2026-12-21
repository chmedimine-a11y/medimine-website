<?php
$total_due_amount = 0;
if (!empty($partial_bills)) {
    foreach ($partial_bills as $partial_bill) {
        $total_due_amount += max(0, (float) $partial_bill->due_amount);
    }
}
?>
<div class="content-wrapper">
    <section class="content">

        <!-- Search Box -->
        <div class="box box-default">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-search"></i> Quick Search</h3>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="input-group">
                            <input type="text" class="form-control" id="searchBox" 
                                   placeholder="Search by Bill No, Patient Name, Mobile, Patient ID, or Status...">
                            <span class="input-group-btn">
                                <button class="btn btn-primary" id="clearSearch">
                                    <i class="fa fa-times"></i> Clear
                                </button>
                            </span>
                        </div>
                        <small class="text-muted">Type anything - search across all fields instantly</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border">
                <button class="btn btn-success btn-sm" id="bulkPaymentBtn">
                    <i class="fa fa-money"></i> Bulk Payment
                </button>

                <div class="pull-right">
                    <span class="text-red" style="display: inline-block; margin-right: 12px; vertical-align: middle;">
                        <strong>Total Due: <?= $currency_symbol . number_format($total_due_amount, 2); ?></strong>
                    </span>
                    <a href="<?= base_url('admin/dashboard/export_due_payments'); ?>" class="btn btn-info btn-sm">
                        <i class="fa fa-download"></i> Export CSV
                    </a>
                </div>
            </div>

            <div class="box-body table-responsive">
                <table id="partialPaymentsTable" class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr class="bg-primary"style="color: black;">
                            <th>#</th>
                            <th>Bill No</th>
                            <th>Medimine Id</th>
                            <th>Patient Name</th>
                            <th>Mobile</th>
                            <th>Date</th>
                            <th>Grand Total</th>
                            <th>Paid</th>
                            <th>Due</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="tableBody">
                        <?php $count = 1; ?>
                        <?php if (!empty($partial_bills)): ?>
                        <?php foreach ($partial_bills as $bill): ?>
                            <tr data-billno="<?= strtolower($bill->bill_no) ?>" 
                                data-patientid="<?= strtolower($bill->patient_unique_id) ?>"
                                data-patientname="<?= strtolower($bill->patient_name) ?>"
                                data-mobile="<?= strtolower($bill->mobileno) ?>"
                                data-status="<?= strtolower($bill->status) ?>">
                                <td><?= $count++; ?></td>
                                <td><?= $bill->bill_no; ?></td>
                                <td><?= $bill->medimine_id; ?></td>
                                <td><?= $bill->patient_name; ?></td>
                                <td><?= $bill->mobileno; ?></td>
                                <td><?= date("d-M-Y", strtotime($bill->date)); ?></td>
                                <td><?= $currency_symbol . number_format($bill->grand_total, 2); ?></td>
                                <td><?= $currency_symbol . number_format($bill->paid_amount, 2); ?></td>
                                <td class="text-red due-amount" data-due="<?= $bill->due_amount; ?>">
                                    <?= $currency_symbol . number_format($bill->due_amount, 2); ?>
                                </td>
                                <td>
                                    <?php if ($bill->status == 'partial'): ?>
                                        <span class="label label-warning">Partial</span>
                                    <?php elseif ($bill->status == 'paid'): ?>
                                        <span class="label label-success">Paid</span>
                                    <?php else: ?>
                                        <span class="label label-danger">Due</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                   <!-- <button class="btn btn-primary btn-xs viewDetails" data-id="<?= $bill->id; ?>">
                                        <i class="fa fa-eye"></i>
                                    </button>-->

                                    <button class="btn btn-success btn-xs payNow" data-id="<?= $bill->id; ?>">
                                        <i class="fa fa-money"></i>
                                    </button>

                                   <!-- <button class="btn btn-info btn-xs reminderBtn" data-id="<?= $bill->id; ?>">
                                        <i class="fa fa-bell"></i>
                                    </button>-->

                                    <a href="<?= base_url('admin/dashboard/print_payment_receipt/' . $bill->id); ?>" 
                                       target="_blank" class="btn btn-default btn-xs">
                                        <i class="fa fa-print"></i>
                                    </a>
                                    
                                    <!-- Add this new button for due invoice -->
                                    <button class="btn btn-warning btn-xs printDueInvoice" data-id="<?= $bill->id; ?>">
                                        <i class="fa fa-file-invoice-dollar"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No partial payments found
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>

                    <!-- Totals Row -->
                    <tfoot id="tableTotals">
                        <tr class="bg-gray">
                            <th colspan="6" class="text-right">TOTALS:</th>
                            <th id="totalGrand"><?= $currency_symbol ?>0.00</th>
                            <th id="totalPaid"><?= $currency_symbol ?>0.00</th>
                            <th id="totalDue" class="text-red"><?= $currency_symbol ?>0.00</th>
                            <th colspan="2"></th>
                        </tr>
                    </tfoot>

                </table>
            </div>
        </div>
    </section>
</div>


<!-- ============================= -->
<!--   BILL DETAILS MODAL         -->
<!-- ============================= -->

<div class="modal fade" id="billDetailsModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="billDetailsContent">
            <!-- AJAX loads bill_details_modal.php -->
        </div>
    </div>
</div>


<!-- ============================= -->
<!--   SINGLE PAYMENT MODAL       -->
<!-- ============================= -->

<div class="modal fade" id="singlePaymentModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="singlePaymentForm">
                <div class="modal-header bg-success">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><i class="fa fa-money"></i> Collect Payment</h4>
                </div>

                <div class="modal-body">
                    <div id="spBillInfo" class="alert alert-info"></div>

                    <input type="hidden" name="bill_id" id="spBillId">

                   <div class="form-group">
    <label>Bill Date*</label>
    <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
        <input type="date" class="form-control" name="payment_date"
               value="<?= date('Y-m-d'); ?>"
               required>
    </div>
</div>

                    <div class="form-group">
                        <label>Payment Amount *</label>
                        <div class="input-group">
                            <span class="input-group-addon"><?= $currency_symbol ?></span>
                            <input type="number" step="0.01" class="form-control" name="payment_amount" 
                                    required>
                        </div>
                        <small class="text-muted">Maximum: <span id="maxAmount"><?= $currency_symbol ?>0.00</span></small>
                    </div>

                    <div class="form-group">
                        <label>Payment Method *</label>
                        <select class="form-control" name="payment_method" required>
                            <option value="">Select Payment Method</option>
                            <option value="Cash">Cash</option>
                            <option value="Card">Card</option>
                            <option value="Bkash">Bkash</option>
                            <option value="Cheque">Cheque</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Notes</label>
                        <textarea class="form-control" name="payment_notes" rows="2" placeholder="Optional notes"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        <i class="fa fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-check"></i> Submit Payment
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>



<!-- ============================= -->
<!--       BULK PAYMENT MODAL     -->
<!-- ============================= -->

<div class="modal fade" id="bulkPaymentModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="bulkPaymentForm">

                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><i class="fa fa-money"></i> Bulk Payment</h4>
                </div>

                <div class="modal-body">

                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> Select bills and enter payment amounts
                    </div>

                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr class="bg-light-blue">
                                <th width="50">
                                    <input type="checkbox" id="selectAllBills">
                                </th>
                                <th>Bill No</th>
                                <th>Patient</th>
                                <th>Due Amount</th>
                                <th width="200">Pay Now</th>
                            </tr>
                        </thead>

                        <tbody id="bulkTableBody">
                            <?php if (!empty($partial_bills)): ?>
                            <?php foreach ($partial_bills as $bill): ?>
                                <?php if ($bill->due_amount > 0): ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" class="billSelect" 
                                               data-id="<?= $bill->id ?>" 
                                               data-due="<?= $bill->due_amount ?>">
                                    </td>
                                    <td><?= $bill->bill_no ?></td>
                                    <td><?= $bill->patient_name ?></td>
                                    <td><?= $currency_symbol . number_format($bill->due_amount, 2) ?></td>
                                    <td>
                                        <input type="number" class="form-control payAmount" 
                                               data-id="<?= $bill->id ?>" 
                                               min="0" 
                                               max="<?= $bill->due_amount ?>" 
                                               step="0.01" 
                                               placeholder="0.00"
                                               disabled>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No bills available for bulk payment
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                        
                        <tfoot>
                            <tr class="bg-gray">
                                <th colspan="3" class="text-right">Total Selected:</th>
                                <th id="bulkTotalDue"><?= $currency_symbol ?>0.00</th>
                                <th id="bulkTotalPayment"><?= $currency_symbol ?>0.00</th>
                            </tr>
                        </tfoot>
                    </table>

                    <div class="form-group">
                        <label>Payment Method *</label>
                        <select class="form-control" name="payment_method" required>
                            <option value="">Select Payment Method</option>
                            <option value="Cash">Cash</option>
                            <option value="Card">Card</option>
                            <option value="Bkash">Bkash</option>
                            <option value="Cheque">Cheque</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Notes</label>
                        <textarea class="form-control" name="payment_notes" rows="2"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        <i class="fa fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-check"></i> Submit Bulk Payment
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- ============================= -->
<!--       JAVASCRIPT / AJAX      -->
<!-- ============================= -->

    <script>
$(document).ready(function () {
    // Initialize totals
    calculateTotals();
    
    // Search function
    function performSearch() {
        let searchTerm = $('#searchBox').val().toLowerCase().trim();
        let visibleCount = 0;
        
        if (searchTerm === '') {
            // Show all rows
            $('tbody tr').show();
            visibleCount = $('tbody tr').length;
        } else {
            // Search across all fields
            $('tbody tr').each(function() {
                let row = $(this);
                let billNo = row.data('billno');
                let patientId = row.data('patientid');
                let patientName = row.data('patientname');
                let mobile = row.data('mobile');
                let status = row.data('status');
                
                // Check if search term matches any field
                let matches = false;
                
                // Check bill number
                if (billNo && billNo.includes(searchTerm)) matches = true;
                
                // Check patient ID
                if (patientId && patientId.includes(searchTerm)) matches = true;
                
                // Check patient name
                if (patientName && patientName.includes(searchTerm)) matches = true;
                
                // Check mobile number
                if (mobile && mobile.includes(searchTerm)) matches = true;
                
                // Check status
                if (status && status.includes(searchTerm)) matches = true;
                
                // Show or hide row
                if (matches) {
                    row.show();
                    visibleCount++;
                } else {
                    row.hide();
                }
            });
        }
        
        // Update totals
        calculateTotals();
        
        // Update result count
        $('#resultCount').text(visibleCount + ' Bill' + (visibleCount !== 1 ? 's' : ''));
        
        // Show message if no results
        if (visibleCount === 0 && searchTerm !== '') {
            if (!$('#noResults').length) {
                $('#tableBody').append(
                    '<tr id="noResults"><td colspan="11" class="text-center text-muted">' +
                    '<i class="fa fa-search"></i> No bills found for "' + searchTerm + '"</td></tr>'
                );
            }
        } else {
            $('#noResults').remove();
        }
    }
    
    // Calculate totals
    function calculateTotals() {
        let totalGrand = 0, totalPaid = 0, totalDue = 0;
        
        $('tbody tr:visible').each(function() {
            let grand = parseFloat($(this).find('td:nth-child(7)').text().replace(/[^0-9.-]+/g, ''));
            let paid = parseFloat($(this).find('td:nth-child(8)').text().replace(/[^0-9.-]+/g, ''));
            let due = parseFloat($(this).find('td:nth-child(9)').text().replace(/[^0-9.-]+/g, ''));
            
            totalGrand += isNaN(grand) ? 0 : grand;
            totalPaid += isNaN(paid) ? 0 : paid;
            totalDue += isNaN(due) ? 0 : due;
        });
        
        $('#totalGrand').text('<?= $currency_symbol ?>' + totalGrand.toFixed(2));
        $('#totalPaid').text('<?= $currency_symbol ?>' + totalPaid.toFixed(2));
        $('#totalDue').text('<?= $currency_symbol ?>' + totalDue.toFixed(2));
    }
    
    // Bulk Payment functions
    function calculateBulkTotals() {
        let totalDue = 0;
        let totalPayment = 0;
        
        $('.billSelect:checked').each(function() {
            let billId = $(this).data('id');
            let dueAmount = parseFloat($(this).data('due'));
            let paymentAmount = parseFloat($(`.payAmount[data-id="${billId}"]`).val()) || 0;
            
            totalDue += dueAmount;
            totalPayment += paymentAmount;
        });
        
        $('#bulkTotalDue').text('<?= $currency_symbol ?>' + totalDue.toFixed(2));
        $('#bulkTotalPayment').text('<?= $currency_symbol ?>' + totalPayment.toFixed(2));
    }
    
    // Search on input (real-time)
    $('#searchBox').on('input', function() {
        performSearch();
    });
    
    // Clear search
    $('#clearSearch').click(function() {
        $('#searchBox').val('');
        performSearch();
        $('#searchBox').focus();
    });
    
    // Enter key to search
    $('#searchBox').keypress(function(e) {
        if (e.which == 13) {
            e.preventDefault();
            performSearch();
        }
    });
    
    // Bulk Payment Modal - Select All
    $('#selectAllBills').change(function() {
        let isChecked = $(this).prop('checked');
        $('.billSelect').prop('checked', isChecked).trigger('change');
    });
    
    // Bulk Payment - Enable/disable amount input
    $(document).on('change', '.billSelect', function() {
        let billId = $(this).data('id');
        let amountInput = $(`.payAmount[data-id="${billId}"]`);
        
        if ($(this).prop('checked')) {
            amountInput.prop('disabled', false);
            amountInput.focus();
        } else {
            amountInput.prop('disabled', true).val('');
        }
        
        calculateBulkTotals();
    });
    
    // Bulk Payment - Validate amount
    $(document).on('input', '.payAmount', function() {
        let maxAmount = parseFloat($(this).attr('max'));
        let enteredAmount = parseFloat($(this).val()) || 0;
        
        if (enteredAmount > maxAmount) {
            $(this).val(maxAmount);
            alert('Payment amount cannot exceed due amount');
        }
        
        calculateBulkTotals();
    });
    
    // Load Bill Details
    $(document).on('click', '.viewDetails', function () {
        let id = $(this).data("id");

        $("#billDetailsContent").html("<div class='text-center p-3'><i class='fa fa-spinner fa-spin'></i> Loading...</div>");

        $("#billDetailsModal").modal("show");

        $.post("<?= base_url('admin/dashboard/get_bill_details'); ?>/" + id, function (data) {
            $("#billDetailsContent").html(data);
        });
    });

    // Single Payment Modal
    $(document).on('click', '.payNow', function () {
        let bill_id = $(this).data("id");
        $("#spBillId").val(bill_id);

        $("#spBillInfo").html("<div class='text-center'><i class='fa fa-spinner fa-spin'></i> Loading...</div>");
        $("#singlePaymentModal").modal("show");

        $.post("<?= base_url('admin/dashboard/get_bill_info'); ?>", 
        { 
            bill_id: bill_id,
            <?= $this->security->get_csrf_token_name(); ?>: '<?= $this->security->get_csrf_hash(); ?>'
        }, 
        function (response) {
            let data = JSON.parse(response);
            if (data.success) {
                $("#spBillInfo").html(
                    "<b>Bill No:</b> " + data.bill_no + "<br>" +
                    "<b>Patient:</b> " + data.patient_name + "<br>" +
                    "<b>Grand Total:</b> <?= $currency_symbol ?>" + data.grand_total + "<br>" +
                    "<b>Paid Amount:</b> <?= $currency_symbol ?>" + data.paid_amount + "<br>" +
                    "<b>Due Amount:</b> <span class='text-red'><?= $currency_symbol ?>" + data.due_amount + "</span>"
                );
                $("#paymentAmount").val(data.due_amount);
                $("#paymentAmount").attr('max', data.due_amount);
                $("#maxAmount").text('<?= $currency_symbol ?>' + data.due_amount);
            } else {
                $("#spBillInfo").html("<div class='alert alert-danger'>" + data.message + "</div>");
            }
        });
    });

    // Submit Single Payment - UPDATED VERSION (OPENS IN NEW TAB)
    $("#singlePaymentForm").submit(function (e) {
        e.preventDefault();
        
        let paymentAmount = parseFloat($("#paymentAmount").val());
        let dueAmount = parseFloat($("#maxAmount").text().replace(/[^0-9.-]+/g, ''));
        
        if (paymentAmount > dueAmount) {
            alert('Payment amount cannot exceed due amount');
            return;
        }
        
        if (paymentAmount <= 0) {
            alert('Please enter a valid payment amount');
            return;
        }

        // Show loading
        let submitBtn = $(this).find('button[type="submit"]');
        let originalText = submitBtn.html();
        submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Processing...').prop('disabled', true);

        $.post("<?= base_url('admin/dashboard/submit_payment'); ?>", 
        $(this).serialize() + "&<?= $this->security->get_csrf_token_name(); ?>=<?= $this->security->get_csrf_hash(); ?>", 
        function (response) {
            submitBtn.html(originalText).prop('disabled', false);
            
            try {
                let data = JSON.parse(response);

                if (data.success) {
                    // Close modal
                    $("#singlePaymentModal").modal("hide");
                    
                    // Check if SweetAlert is available
                    if (typeof Swal !== 'undefined') {
                        // Use SweetAlert for better UI
                        Swal.fire({
                            icon: 'success',
                            title: 'Payment Successful!',
                            text: data.message,
                            showDenyButton: true,
                            showCancelButton: false,
                            confirmButtonText: 'Print Receipt',
                            denyButtonText: 'Return to List',
                            allowOutsideClick: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Open print receipt in NEW TAB
                                let printUrl = "<?= base_url('admin/dashboard/print_payment_receipt/'); ?>" + data.bill_id;
                                
                                // Open in new tab
                                let newTab = window.open(printUrl, '_blank');
                                
                                // Focus on the new tab
                                if (newTab) {
                                    newTab.focus();
                                }
                                
                                // Refresh the main page after a short delay
                                setTimeout(function() {
                                    location.reload();
                                }, 1500);
                            } else if (result.isDenied) {
                                // Just refresh the page
                                location.reload();
                            }
                        });
                    } else {
                        // Fallback to regular confirm if SweetAlert not available
                        if (confirm('Payment collected successfully! Do you want to print the receipt?')) {
                            // Open print receipt in NEW TAB
                            let printUrl = "<?= base_url('admin/dashboard/print_payment_receipt/'); ?>" + data.bill_id;
                            
                            // Open in new tab
                            let newTab = window.open(printUrl, '_blank');
                            
                            // Focus on the new tab
                            if (newTab) {
                                newTab.focus();
                            }
                            
                            // Refresh the main page after a short delay
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        } else {
                            // Just refresh the page
                            location.reload();
                        }
                    }
                } else {
                    // Error handling
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Payment Failed',
                            text: data.message
                        });
                    } else {
                        alert('Error: ' + data.message);
                    }
                }
            } catch (error) {
                console.error('JSON Parse Error:', error, 'Response:', response);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Invalid response from server. Please try again.'
                    });
                } else {
                    alert('Invalid response from server. Please try again.');
                }
            }
        }).fail(function(jqXHR, textStatus, errorThrown) {
            submitBtn.html(originalText).prop('disabled', false);
            console.error('AJAX Error:', textStatus, errorThrown);
            
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Server error occurred. Please try again.'
                });
            } else {
                alert('Server error occurred. Please try again.');
            }
        });
    });

    // Bulk Payment Open
    $("#bulkPaymentBtn").click(function () {
        $("#bulkPaymentModal").modal("show");
        calculateBulkTotals();
    });

    // Submit Bulk Payment
    $("#bulkPaymentForm").submit(function (e) {
        e.preventDefault();

        let bills = [];
        let hasValidBill = false;

        $(".billSelect:checked").each(function () {
            let id = $(this).data("id");
            let amount = parseFloat($(".payAmount[data-id='" + id + "']").val()) || 0;
            
            if (amount > 0) {
                bills.push({ bill_id: id, amount: amount });
                hasValidBill = true;
            }
        });

        if (!hasValidBill) {
            alert('Please select at least one bill with payment amount');
            return;
        }

        if (!confirm('Are you sure you want to submit bulk payments for ' + bills.length + ' bill(s)?')) {
            return;
        }

        // Show loading for bulk payment
        let submitBtn = $(this).find('button[type="submit"]');
        let originalText = submitBtn.html();
        submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Processing...').prop('disabled', true);

        $.post("<?= base_url('admin/dashboard/submit_bulk_payment'); ?>",
            {
                bills: JSON.stringify(bills),
                payment_method: $("select[name='payment_method']").val(),
                payment_notes: $("textarea[name='payment_notes']").val(),
                <?= $this->security->get_csrf_token_name(); ?>: '<?= $this->security->get_csrf_hash(); ?>'
            },
            function (response) {
                submitBtn.html(originalText).prop('disabled', false);
                
                try {
                    let data = JSON.parse(response);
                    if (data.success) {
                        // Close modal
                        $("#bulkPaymentModal").modal("hide");
                        
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Bulk Payment Successful!',
                                html: data.message,
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        } else {
                            alert(data.message);
                            location.reload();
                        }
                    } else {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Bulk Payment Failed',
                                text: data.message
                            });
                        } else {
                            alert('Error: ' + data.message);
                        }
                    }
                } catch (error) {
                    console.error('JSON Parse Error:', error);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Invalid response from server.'
                        });
                    } else {
                        alert('Invalid response from server.');
                    }
                }
            }
        ).fail(function() {
            submitBtn.html(originalText).prop('disabled', false);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Server error occurred. Please try again.'
                });
            } else {
                alert('Server error occurred. Please try again.');
            }
        });
    });

    // Payment Reminder
    $(document).on('click', '.reminderBtn', function () {
        let id = $(this).data("id");

        if (!confirm('Send payment reminder to this patient?')) {
            return;
        }

        $.post("<?= base_url('admin/dashboard/send_payment_reminder'); ?>",
            { 
                bill_id: id,
                <?= $this->security->get_csrf_token_name(); ?>: '<?= $this->security->get_csrf_hash(); ?>'
            },
            function (response) {
                let data = JSON.parse(response);
                alert(data.message);
            }
        );
    });
    
    // Print Due Invoice - ALSO UPDATED TO OPEN IN NEW TAB
    $(document).on('click', '.printDueInvoice', function () {
        let billId = $(this).data("id");
        
        // Open in new tab
        let url = "<?= base_url('admin/dashboard/print_payment_receipt/'); ?>" + billId;
        window.open(url, '_blank');
    });
    
    // Print Bill 2 - UPDATE THIS TOO IF NEEDED
    // The existing link uses target="_blank" which already opens in new tab
    
    // Initialize result count
    $('#resultCount').text($('tbody tr').length + ' Bills');
});
</script>


<style>
/* Search box styling */
.box-default {
    border-top: 3px solid #3c8dbc;
    margin-bottom: 15px;
}

.input-group .form-control {
    border-right: 0;
}

.input-group .btn {
    border-left: 0;
}

/* Badge styling */
.badge.bg-green {
    background-color: #00a65a;
    color: white;
    margin-right: 10px;
    padding: 5px 10px;
}

/* Amount styling */
.text-red {
    color: #dd4b39;
    font-weight: bold;
}

/* Label styling */
.label-warning {
    background-color: #f39c12;
}

.label-success {
    background-color: #00a65a;
}

.label-danger {
    background-color: #dd4b39;
}

/* Modal header colors */
.modal-header.bg-success {
    background-color: #00a65a;
    color: white;
}

.modal-header.bg-primary {
    background-color: #3c8dbc;
    color: white;
}

/* Table header */
.bg-light-blue {
    background-color: #3c8dbc;
    color: white;
}

/* Hover effect */
.table-hover tbody tr:hover {
    background-color: #f5f5f5;
}

/* Input group addon */
.input-group-addon {
    background-color: #f4f4f4;
    border: 1px solid #d2d6de;
}

/* Responsive */
@media (max-width: 768px) {
    .box-body .row > div {
        margin-bottom: 10px;
    }
    
    #searchBox {
        margin-bottom: 10px;
    }
}
</style>