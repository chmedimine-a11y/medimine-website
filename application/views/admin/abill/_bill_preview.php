<?php
$currency_symbol = isset($currency_symbol) ? $currency_symbol : $this->customlib->getHospitalCurrencyFormat();
$bill = isset($bill) ? $bill : array();
?>

<div class="invoice-preview">
    <div class="row">
        <div class="col-md-6">
            <h4 class="mb-10">Bill Information</h4>
            <table class="table table-sm">
                <tr>
                    <th>Bill No</th>
                    <td><?php echo html_escape($bill['bill_no']); ?></td>
                </tr>
                <tr>
                    <th>Case Reference</th>
                    <td><?php echo html_escape($bill['case_reference_id']); ?></td>
                </tr>
                <tr>
                    <th>Bill Date</th>
                    <td><?php echo date($this->customlib->getHospitalDateFormat(true, false), strtotime($bill['date'])); ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><span class="label label-<?php echo ($bill['status'] === 'Paid') ? 'success' : 'warning'; ?>"><?php echo html_escape($bill['status']); ?></span></td>
                </tr>
            </table>
        </div>
        <div class="col-md-6">
            <h4 class="mb-10">Patient</h4>
            <table class="table table-sm">
                <tr>
                    <th>Name</th>
                    <td><?php echo html_escape($bill['patient_name']); ?> (<?php echo html_escape($bill['patient_unique_id']); ?>)</td>
                </tr>
                <tr>
                    <th>Mobile</th>
                    <td><?php echo html_escape($bill['mobileno']); ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?php echo html_escape($bill['email']); ?></td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td><?php echo html_escape($bill['address']); ?></td>
                </tr>
            </table>
        </div>
    </div>

    <h4 class="mt-20">Bill Items</h4>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr class="active">
                    <th>#</th>
                    <th>Description</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Unit Price (<?php echo $currency_symbol; ?>)</th>
                    <th class="text-right">Tax (%)</th>
                    <th class="text-right">Amount (<?php echo $currency_symbol; ?>)</th>
                </tr>
            </thead>
            <tbody>
                <?php $counter = 1; ?>
                <?php foreach ($bill['bill_items'] as $item): ?>
                    <tr>
                        <td><?php echo $counter++; ?></td>
                        <td>
                            <?php echo html_escape($item['charge_name']); ?>
                            <?php if (!empty($item['charge_category_name'])): ?>
                                <br><small class="text-muted"><?php echo html_escape($item['charge_category_name']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td class="text-center"><?php echo (float) $item['qty']; ?></td>
                        <td class="text-right"><?php echo amountFormat($item['unit_price']); ?></td>
                        <td class="text-right"><?php echo amountFormat($item['tax']); ?></td>
                        <td class="text-right"><?php echo amountFormat($item['amount']); ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!empty($bill['custom_items'])): ?>
                    <?php foreach ($bill['custom_items'] as $custom): ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td>
                                <?php echo html_escape($custom['item_name']); ?>
                                <?php if (!empty($custom['description'])): ?>
                                    <br><small class="text-muted"><?php echo html_escape($custom['description']); ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?php echo (float) $custom['qty']; ?></td>
                            <td class="text-right"><?php echo amountFormat($custom['unit_price']); ?></td>
                            <td class="text-right"><?php echo amountFormat($custom['tax']); ?></td>
                            <td class="text-right"><?php echo amountFormat($custom['amount']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="row">
        <div class="col-md-6">
            <h4>Payments</h4>
            <table class="table table-sm table-striped">
                <thead>
                    <tr>
                        <th>Mode</th>
                        <th class="text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($bill['payments'])): ?>
                        <?php foreach ($bill['payments'] as $payment): ?>
                            <tr>
                                <td><?php echo html_escape($payment['payment_mode']); ?></td>
                                <td class="text-right"><?php echo amountFormat($payment['amount']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" class="text-center text-muted">No payment records</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="col-md-6">
            <h4>Summary</h4>
            <table class="table table-sm">
                <tr>
                    <th>Subtotal</th>
                    <td class="text-right"><?php echo amountFormat(isset($bill['subtotal']) ? $bill['subtotal'] : 0); ?></td>
                </tr>
                <tr>
                    <th>Discount</th>
                    <td class="text-right"><?php echo amountFormat(isset($bill['discount_amount']) ? $bill['discount_amount'] : 0); ?> (<?php echo html_escape(isset($bill['discount_type']) ? $bill['discount_type'] : 'fixed'); ?>)</td>
                </tr>
                <tr>
                    <th>Tax</th>
                    <td class="text-right"><?php echo amountFormat(isset($bill['tax']) ? $bill['tax'] : 0); ?></td>
                </tr>
                <tr>
                    <th>Round Off</th>
                    <td class="text-right"><?php echo amountFormat(isset($bill['round_off']) ? $bill['round_off'] : 0); ?></td>
                </tr>
                <tr>
                    <th>Grand Total</th>
                    <td class="text-right"><strong><?php echo amountFormat(isset($bill['grand_total']) ? $bill['grand_total'] : 0); ?></strong></td>
                </tr>
                <tr>
                    <th>Paid Amount</th>
                    <td class="text-right"><?php echo amountFormat(isset($bill['paid_amount']) ? $bill['paid_amount'] : 0); ?></td>
                </tr>
                <tr>
                    <th>Due Amount</th>
                    <td class="text-right text-danger"><strong><?php echo amountFormat(isset($bill['due_amount']) ? $bill['due_amount'] : 0); ?></strong></td>
                </tr>
            </table>
        </div>
    </div>

    <?php if (!empty($bill['note'])): ?>
        <div class="alert alert-info mt-20">
            <strong>Note:</strong> <?php echo nl2br(html_escape($bill['note'])); ?>
        </div>
    <?php endif; ?>
</div>

