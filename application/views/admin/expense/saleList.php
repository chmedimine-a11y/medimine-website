<style>
    .patient-card {
        cursor: pointer;
        transition: all 0.2s;
        border-left: 3px solid transparent;
    }
    .patient-card:hover {
        background-color: #f5f5f5;
        border-left-color: #3c8dbc;
        transform: translateX(5px);
    }
    .sale-detail-modal .modal-body {
        max-height: 70vh;
        overflow-y: auto;
    }
    .item-table {
        font-size: 13px;
    }
    .item-table th {
        background-color: #f0f0f0;
    }
    .payment-badge {
        font-size: 12px;
        padding: 3px 8px;
        border-radius: 12px;
    }
    .total-row {
        background-color: #e8f4f8;
        font-weight: bold;
    }
</style>

<div class="content-wrapper" style="margin-top:10px;">
    <section class="content-header">
       
        <ol class="breadcrumb">
            <li><a href="<?php echo site_url('admin/admin/dashboard'); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Today's Sales</li>
        </ol>
    </section>

    <section class="content">
        <!-- Summary Box -->
        <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box bg-green">
                    <span class="info-box-icon"><i class="fa fa-money"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Today</span>
                        <span class="info-box-number"><?php echo $currency_symbol . number_format($today_total, 2); ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box bg-aqua">
                    <span class="info-box-icon"><i class="fa fa-users"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Patients</span>
                        <span class="info-box-number"><?php echo count($today_bills); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Box -->
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Patient Sales List</h3>
                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                </div>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" id="patientSearch" class="form-control" placeholder="Search by Patient Name, ID or Phone...">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-info" onclick="exportToExcel()"><i class="fa fa-file-excel-o"></i> Export Excel</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Patients List -->
        <div class="box">
            <div class="box-body table-responsive no-padding">
                <table class="table table-hover table-striped" id="salesTable">
                    <thead>
                        <tr class="bg-gray">
                            <th>#</th>
                            <th>Medimine ID</th>
                            <th>Patient Name</th>
                            <th>Phone</th>
                            <th>Bill No</th>
                            <th>Time</th>
                            <th>Total Amount</th>
                            <th>Paid Amount</th>
                            <th>Due Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($today_bills as $index => $bill): ?>
                        <tr class="patient-row" data-bill-id="<?php echo $bill['id']; ?>">
                            <td><?php echo $index + 1; ?></td>
                            <td><strong><?php echo $bill['medimine_id']; ?></strong></td>
                            <td>
                                <a href="javascript:void(0);" onclick="viewPatientSales(<?php echo $bill['id']; ?>)">
                                    <?php echo $bill['patient_name']; ?>
                                </a>
                            </td>
                            <td><?php echo $bill['patient_phone'] ?: 'N/A'; ?></td>
                            <td><?php echo $bill['bill_no']; ?></td>
                            <td><?php echo date('h:i A', strtotime($bill['created_at'])); ?></td>
                            <td><?php echo $currency_symbol . number_format($bill['grand_total'], 2); ?></td>
                            <td><span class="text-green"><?php echo $currency_symbol . number_format($bill['paid_amount'], 2); ?></span></td>
                            <td><span class="text-red"><?php echo $currency_symbol . number_format($bill['due_amount'], 2); ?></span></td>
                            <td>
                                <?php if($bill['due_amount'] == 0): ?>
                                    <span class="label label-success">Paid</span>
                                <?php elseif($bill['paid_amount'] > 0): ?>
                                    <span class="label label-warning">Partial</span>
                                <?php else: ?>
                                    <span class="label label-danger">Unpaid</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button onclick="viewPatientSales(<?php echo $bill['id']; ?>)" class="btn btn-xs btn-primary" title="View Details">
                                    <i class="fa fa-eye"></i>
                                </button>
                                <button onclick="printInvoice(<?php echo $bill['id']; ?>)" class="btn btn-xs btn-default" title="Print Invoice">
                                    <i class="fa fa-print"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($today_bills)): ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted">
                                <i class="fa fa-info-circle"></i> No sales found for today
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- Sale Details Modal -->
<div class="modal fade" id="saleDetailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-blue">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><i class="fa fa-shopping-cart"></i> Patient Sales Details</h4>
            </div>
            <div class="modal-body" id="saleDetailContent">
                <div class="text-center">
                    <i class="fa fa-spinner fa-spin fa-3x"></i>
                    <p>Loading details...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
               <!-- <button type="button" class="btn btn-primary" onclick="printCurrentInvoice()"><i class="fa fa-print"></i> Print Invoice</button>-->
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Patient search functionality
    $("#patientSearch").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#salesTable tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});

function viewPatientSales(billId) {
    $('#saleDetailModal').modal('show');
    $('#saleDetailContent').html('<div class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i><p>Loading details...</p></div>');
    
    $.ajax({
        url: '<?php echo site_url("admin/expense/get_patient_sale_items"); ?>/' + billId,
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data.error) {
                $('#saleDetailContent').html('<div class="alert alert-danger">' + data.error + '</div>');
                return;
            }
            
            let currency = '<?php echo $currency_symbol; ?>';
            let html = `
                <div class="row">
                    <div class="col-md-12">
                        <div class="box box-widget">
                            <div class="box-header with-border">
                                <h3 class="box-title">Patient Information</h3>
                            </div>
                            <div class="box-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="20%">Patient Name</th>
                                        <td width="30%"><strong>${data.patient.patient_name}</strong></td>
                                        <th width="20%">Patient ID</th>
                                        <td width="30%">${data.patient.patient_unique_id}</td>
                                    </tr>
                                    <tr>
                                        <th>Phone</th>
                                        <td>${data.patient.mobileno || 'N/A'}</td>
                                        <th>Bill No</th>
                                        <td>${data.bill.bill_no}</td>
                                    </tr>
                                    <tr>
                                        <th>Date</th>
                                        <td>${data.bill.date}</td>
                                        <th>Time</th>
                                        <td>${new Date(data.bill.created_at).toLocaleTimeString()}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="box box-widget">
                            <div class="box-header with-border">
                                <h3 class="box-title">Services / Items Purchased</h3>
                            </div>
                            <div class="box-body">
                                <table class="table table-bordered item-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Item / Service</th>
                                            <th>Qty</th>
                                            <th>Unit Price</th>
                                            <th>Discount</th>
                                            <th>Tax</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>`;
            
            // Regular Items
            if (data.regular_items && data.regular_items.length > 0) {
                data.regular_items.forEach((item, index) => {
                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.item_name || 'Charge Item'}</td>
                            <td>${item.qty}</td>
                            <td>${currency} ${parseFloat(item.unit_price).toFixed(2)}</td>
                            <td>${currency} ${parseFloat(item.discount_fixed || 0).toFixed(2)}</td>
                            <td>${item.tax || 0}%</td>
                            <td>${currency} ${parseFloat(item.amount).toFixed(2)}</td>
                        </tr>`;
                });
            }
            
            // Custom Items
            if (data.custom_items && data.custom_items.length > 0) {
                data.custom_items.forEach((item, index) => {
                    html += `
                        <tr>
                            <td>${(data.regular_items?.length || 0) + index + 1}</td>
                            <td>${item.item_name} <small class="text-muted">(Custom)</small></td>
                            <td>${item.qty}</td>
                            <td>${currency} ${parseFloat(item.unit_price).toFixed(2)}</td>
                            <td>${currency} ${parseFloat(item.discount_fixed || 0).toFixed(2)}</td>
                            <td>${item.tax || 0}%</td>
                            <td>${currency} ${parseFloat(item.amount).toFixed(2)}</td>
                        </tr>`;
                });
            }
            
            // Totals
            html += `
                                    </tbody>
                                    <tfoot>
                                        <tr class="total-row">
                                            <th colspan="6" class="text-right">Subtotal:</th>
                                            <th>${currency} ${parseFloat(data.bill.subtotal).toFixed(2)}</th>
                                        </tr>
                                        <tr>
                                            <th colspan="6" class="text-right">Discount:</th>
                                            <th>${currency} ${parseFloat(data.bill.discount_amount || 0).toFixed(2)}</th>
                                        </tr>
                                        <tr>
                                            <th colspan="6" class="text-right">Tax:</th>
                                            <th>${currency} ${parseFloat(data.bill.tax || 0).toFixed(2)}</th>
                                        </tr>
                                        <tr class="total-row">
                                            <th colspan="6" class="text-right">Grand Total:</th>
                                            <th>${currency} ${parseFloat(data.bill.grand_total).toFixed(2)}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="box box-widget">
                            <div class="box-header with-border">
                                <h3 class="box-title">Payment Information</h3>
                            </div>
                            <div class="box-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Payment Method</th>
                                            <th>Amount</th>
                                            <th>Transaction ID</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>`;
            
            if (data.payments && data.payments.length > 0) {
                data.payments.forEach(payment => {
                    html += `
                        <tr>
                            <td><span class="payment-badge bg-info">${payment.payment_mode}</span></td>
                            <td>${currency} ${parseFloat(payment.amount).toFixed(2)}</td>
                            <td>${payment.transaction_id || 'N/A'}</td>
                            <td>${new Date(payment.payment_date).toLocaleString()}</td>
                        </tr>`;
                });
            } else {
                html += `
                        <tr>
                            <td colspan="4" class="text-center">No payment records found</td>
                        </tr>`;
            }
            
            html += `
                                    </tbody>
                                    <tfoot>
                                        <tr class="total-row">
                                            <th colspan="1" class="text-right">Total Paid:</th>
                                            <th>${currency} ${parseFloat(data.bill.paid_amount).toFixed(2)}</th>
                                            <th>Due Amount:</th>
                                            <th class="text-danger">${currency} ${parseFloat(data.bill.due_amount).toFixed(2)}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>`;
            
            $('#saleDetailContent').html(html);
            $('#saleDetailModal').data('billId', billId);
        },
        error: function() {
            $('#saleDetailContent').html('<div class="alert alert-danger">Failed to load details. Please try again.</div>');
        }
    });
}

function printInvoice(billId) {
    // Open print invoice page in new window
    window.open('<?php echo site_url("admin/bill/print/"); ?>' + billId, '_blank');
}

function printCurrentInvoice() {
    let billId = $('#saleDetailModal').data('billId');
    if (billId) {
        printInvoice(billId);
    }
}

function exportToExcel() {
    // Simple CSV export
    let csv = [];
    let rows = document.querySelectorAll("#salesTable tbody tr");
    
    // Add headers
    let headers = [];
    document.querySelectorAll("#salesTable thead th").forEach(th => {
        headers.push(th.innerText);
    });
    csv.push(headers.join(','));
    
    // Add data
    rows.forEach(row => {
        let rowData = [];
        row.querySelectorAll("td").forEach(td => {
            rowData.push('"' + td.innerText.replace(/"/g, '""') + '"');
        });
        csv.push(rowData.join(','));
    });
    
    // Download CSV
    let csvContent = csv.join('\n');
    let blob = new Blob([csvContent], { type: 'text/csv' });
    let url = window.URL.createObjectURL(blob);
    let a = document.createElement('a');
    a.href = url;
    a.download = 'today_sales_' + new Date().toISOString().slice(0,10) + '.csv';
    a.click();
}
</script>