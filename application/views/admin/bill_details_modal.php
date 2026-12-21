<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');
$currency_symbol = isset($currency_symbol) ? $currency_symbol : '$';

// Function to format amount
function amountFormat($amount, $currency_symbol = '$') {
    return $currency_symbol . number_format($amount, 2);
}
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Bill Header -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-file-invoice-dollar"></i> Bill Information</h3>
                    <div class="box-tools pull-right">
                        <span class="label label-<?php echo ($bill['due_amount'] > 0) ? 'warning' : 'success'; ?>">
                            <?php echo strtoupper($bill['status']); ?>
                        </span>
                    </div>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-4">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Bill No</th>
                                    <td><strong class="text-primary"><?php echo $bill['bill_no']; ?></strong></td>
                                </tr>
                                <tr>
                                    <th>Patient ID</th>
                                    <td><?php echo isset($bill['patient_unique_id']) ? $bill['patient_unique_id'] : 'N/A'; ?></td>
                                </tr>
                                <tr>
                                    <th>Patient Name</th>
                                    <td><strong><?php echo $bill['patient_name']; ?></strong></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Date</th>
                                    <td><?php echo date('d M Y', strtotime($bill['date'])); ?></td>
                                </tr>
                                <tr>
                                    <th>Mobile</th>
                                    <td><?php echo $bill['mobileno']; ?></td>
                                </tr>
                                <tr>
                                    <th>Age/Gender</th>
                                    <td><?php echo $bill['age']; ?> / <?php echo $bill['gender']; ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-4">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Consultant</th>
                                    <td><?php echo !empty($bill['consultant_doctor']) ? $bill['consultant_doctor'] : 'N/A'; ?></td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td><?php echo !empty($bill['address']) ? $bill['address'] : 'N/A'; ?></td>
                                </tr>
                                <tr>
                                    <th>Case Ref</th>
                                    <td><?php echo !empty($bill['case_reference_id']) ? $bill['case_reference_id'] : 'N/A'; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bill Items -->
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-list"></i> Bill Items</h3>
                </div>
                <div class="box-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="bg-info">
                                <th width="5%">#</th>
                                <th width="60%">Item Name</th>
                                <th width="15%">Type</th>
                                <th width="15%">Room No</th>
                                <th width="15%" class="text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $sl = 1; $total_items = 0; ?>
                            <?php if(!empty($bill_items)): ?>
                                <?php foreach($bill_items as $item): ?>
                                <tr>
                                    <td><?php echo $sl++; ?></td>
                                    <td><?php echo html_escape($item['charge_name']); ?></td>
                                    <td><span class="label label-default"><?php echo !empty($item['charge_type']) ? html_escape($item['charge_type']) : 'N/A'; ?></span></td>
                                    <td><?php echo !empty($item['room_no']) ? html_escape($item['room_no']) : '-'; ?></td>
                                    <td class="text-right"><?php echo amountFormat($item['amount'], $currency_symbol); ?></td>
                                </tr>
                                <?php $total_items += $item['amount']; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        <i class="fa fa-info-circle"></i> No items found
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-light-blue">
                                <th colspan="4" class="text-right"><strong>Subtotal:</strong></th>
                                <th class="text-right"><strong><?php echo amountFormat($bill['subtotal'], $currency_symbol); ?></strong></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="row">
                <div class="col-md-6">
                    <div class="box box-success">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-calculator"></i> Bill Calculation</h3>
                        </div>
                        <div class="box-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="60%">Subtotal</th>
                                    <td class="text-right"><?php echo amountFormat($bill['subtotal'], $currency_symbol); ?></td>
                                </tr>
                                <?php if(isset($bill['discount_amount']) && $bill['discount_amount'] > 0): ?>
                                <tr>
                                    <th>Discount 
                                        <?php if(!empty($bill['discount_type'])): ?>
                                        (<?php echo $bill['discount_type'] == 'percentage' ? $bill['discount_value'] . '%' : 'Fixed'; ?>)
                                        <?php endif; ?>
                                    </th>
                                    <td class="text-right text-danger">- <?php echo amountFormat($bill['discount_amount'], $currency_symbol); ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php if(isset($bill['tax']) && $bill['tax'] > 0): ?>
                                <tr>
                                    <th>Tax</th>
                                    <td class="text-right">+ <?php echo amountFormat($bill['tax'], $currency_symbol); ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php if(isset($bill['round_off']) && $bill['round_off'] != 0): ?>
                                <tr>
                                    <th>Round Off</th>
                                    <td class="text-right"><?php echo amountFormat($bill['round_off'], $currency_symbol); ?></td>
                                </tr>
                                <?php endif; ?>
                                <tr class="bg-light-blue">
                                    <th><strong>Grand Total</strong></th>
                                    <td class="text-right"><strong><?php echo amountFormat($bill['grand_total'], $currency_symbol); ?></strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="box box-<?php echo ($bill['due_amount'] > 0) ? 'danger' : 'success'; ?>">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-money-bill-wave"></i> Payment Status</h3>
                        </div>
                        <div class="box-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="60%">Total Paid</th>
                                    <td class="text-right text-success">
                                        <strong><?php echo amountFormat($bill['paid_amount'], $currency_symbol); ?></strong>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Total Due</th>
                                    <td class="text-right text-danger">
                                        <strong><?php echo amountFormat($bill['due_amount'], $currency_symbol); ?></strong>
                                    </td>
                                </tr>
                                <tr class="bg-<?php echo ($bill['due_amount'] > 0) ? 'red' : 'green'; ?>">
                                    <th><strong>Balance Status</strong></th>
                                    <td class="text-right">
                                        <strong>
                                            <?php if($bill['due_amount'] > 0): ?>
                                            DUE <?php echo amountFormat($bill['due_amount'], $currency_symbol); ?>
                                            <?php else: ?>
                                            PAID IN FULL
                                            <?php endif; ?>
                                        </strong>
                                    </td>
                                </tr>
                                <?php 
                                $paid_percentage = ($bill['grand_total'] > 0) ? ($bill['paid_amount'] / $bill['grand_total'] * 100) : 0;
                                ?>
                                <tr>
                                    <td colspan="2">
                                        <div class="progress" style="height: 20px; margin-bottom: 0;">
                                            <div class="progress-bar progress-bar-success" 
                                                 style="width: <?php echo $paid_percentage; ?>%; line-height: 20px;">
                                                <?php echo round($paid_percentage, 1); ?>% Paid
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment History -->
            <?php if(!empty($partial_payments)): ?>
            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-history"></i> Payment History</h3>
                    <div class="box-tools pull-right">
                        <span class="badge bg-yellow"><?php echo count($partial_payments); ?> Payments</span>
                    </div>
                </div>
                <div class="box-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="bg-yellow">
                                <th width="5%">#</th>
                                <th width="15%">Payment Date</th>
                                <th width="15%">Method</th>
                                <th width="20%">Cheque/Bank</th>
                                <th width="25%">Notes</th>
                                <th width="10%" class="text-right">Amount</th>
                                <th width="10%">Collected By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $sl = 1; $total_paid = 0; ?>
                            <?php foreach($partial_payments as $payment): ?>
                            <tr>
                                <td><?php echo $sl++; ?></td>
                                <td>
                                    <?php echo date('d M Y', strtotime($payment['payment_date'])); ?><br>
                                    <small class="text-muted"><?php echo date('h:i A', strtotime($payment['collected_date'])); ?></small>
                                </td>
                                <td>
                                    <span class="label label-info"><?php echo ucfirst($payment['payment_method']); ?></span>
                                </td>
                                <td>
                                    <?php if(!empty($payment['cheque_no'])): ?>
                                        <strong>Cheque:</strong> <?php echo $payment['cheque_no']; ?><br>
                                        <?php if(!empty($payment['bank_name'])): ?>
                                        <strong>Bank:</strong> <?php echo $payment['bank_name']; ?>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><?php echo !empty($payment['payment_notes']) ? html_escape($payment['payment_notes']) : '-'; ?></td>
                                <td class="text-right text-success">
                                    <strong><?php echo amountFormat($payment['paid_amount'], $currency_symbol); ?></strong>
                                </td>
                                <td><?php echo !empty($payment['collector_name']) ? $payment['collector_name'] : 'System'; ?></td>
                            </tr>
                            <?php $total_paid += $payment['paid_amount']; ?>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-light-yellow">
                                <th colspan="5" class="text-right"><strong>Total Paid:</strong></th>
                                <th class="text-right"><strong><?php echo amountFormat($total_paid, $currency_symbol); ?></strong></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <?php else: ?>
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-history"></i> Payment History</h3>
                </div>
                <div class="box-body text-center text-muted">
                    <i class="fa fa-info-circle fa-2x"></i><br>
                    <p>No payment history available</p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Notes -->
            <?php if(!empty($bill['note'])): ?>
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-sticky-note"></i> Additional Notes</h3>
                </div>
                <div class="box-body">
                    <?php echo nl2br(html_escape($bill['note'])); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>