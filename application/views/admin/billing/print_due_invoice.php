<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Due Invoice - <?php echo html_escape($bill->bill_no); ?></title>
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            font-size: 11px;
            color: #000;
            margin: 0;
            padding: 4px;
            background: #fff;
        }

        .invoice {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            border: 2px solid #d63031;
            padding: 8px;
            box-sizing: border-box;
            background: #fff;
        }

        .invoice-header {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 2px solid #d63031;
        }

        .logo {
            width: 120px;
        }

        .logo img {
            height: 80px;
        }

        .hospital-details {
            flex: 1;
            text-align: center;
        }

        .hospital-details h1 {
            font-size: 20px;
            font-weight: bold;
            margin: 0 0 2px 0;
            color: #d63031;
        }

        .hospital-details p {
            margin: 1px 0;
            font-size: 10px;
        }

        .due-title {
            text-align: center;
            margin: 10px 0;
            padding: 8px;
            background: #d63031;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border-radius: 4px;
        }

        .info-section {
            margin-bottom: 10px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .info-table td {
            padding: 3px 5px;
            border: 1px solid #ddd;
            font-size: 10px;
        }

        .info-table td.label {
            background: #f8f9fa;
            font-weight: bold;
            width: 18%;
        }

        .bill-table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
        }

        .bill-table th,
        .bill-table td {
            border: 1px solid #ddd;
            padding: 4px;
            text-align: left;
            font-size: 10px;
        }

        .bill-table th {
            background: #d63031;
            color: white;
            font-weight: bold;
        }

        .bill-table tfoot td {
            background: #f8f9fa;
            font-weight: bold;
        }

        .payment-history {
            margin: 12px 0;
            border: 1px solid #ddd;
        }

        .payment-history h4 {
            background: #34495e;
            color: white;
            margin: 0;
            padding: 5px;
            font-size: 12px;
        }

        .payment-table {
            width: 100%;
            border-collapse: collapse;
        }

        .payment-table th,
        .payment-table td {
            border: 1px solid #ddd;
            padding: 4px;
            font-size: 10px;
        }

        .payment-table th {
            background: #ecf0f1;
        }

        .total-section {
            display: flex;
            justify-content: flex-end;
            margin: 10px 0;
        }

        .total-table {
            width: 300px;
            border-collapse: collapse;
        }

        .total-table td {
            padding: 5px;
            border: 1px solid #ddd;
        }

        .total-table td:first-child {
            background: #f8f9fa;
            font-weight: bold;
            text-align: right;
        }

        .total-table .due-row {
            background: #ffeaa7;
            font-weight: bold;
            color: #d63031;
        }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px dashed #ddd;
            font-size: 9px;
            color: #666;
        }

        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 80px;
            color: rgba(214, 48, 49, 0.1);
            font-weight: bold;
            z-index: -1;
        }

        .print-info {
            text-align: right;
            font-size: 9px;
            color: #666;
            margin-bottom: 5px;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            
            .invoice {
                border: none;
                padding: 0;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="watermark">DUE INVOICE</div>
    
    <div class="print-info">
        Printed on: <?php echo date('d-M-Y h:i A'); ?>
    </div>
    
    <div class="invoice">
        <div class="invoice-header">
            <div class="logo">
                <img src="<?php echo base_url('uploads/hospital_content/logo/1758328123-85797050068cdf53b2c4bf!Medimine-color-final-outline.png'); ?>" alt="Logo">
            </div>
            <div class="hospital-details">
                <h1>Medimine Diagnostic & Consultation Center</h1>
                <p><?php echo $hospital->address ?? ''; ?></p>
                <p>Phone: <?php echo $hospital->phone ?? ''; ?> | Email: <?php echo $hospital->email ?? ''; ?></p>
            </div>
        </div>
        
        <div class="due-title">
            ⚠️ DUE PAYMENT INVOICE
        </div>
        
        <div class="info-section">
            <table class="info-table">
                <tr>
                    <td class="label">Invoice No</td>
                    <td><strong><?php echo html_escape($bill->bill_no); ?></strong></td>
                    <td class="label">Invoice Date</td>
                    <td><?php echo date('d-M-Y', strtotime($bill->date)); ?></td>
                    <td class="label">Due Amount</td>
                    <td style="color: #d63031; font-weight: bold;"><?php echo $currency_symbol; ?><?php echo number_format($bill->due_amount, 2); ?></td>
                </tr>
                <tr>
                    <td class="label">Patient ID</td>
                    <td><?php echo html_escape($bill->patient_unique_id); ?></td>
                    <td class="label">Patient Name</td>
                    <td><strong><?php echo html_escape($bill->patient_name); ?></strong></td>
                    <td class="label">Mobile</td>
                    <td><?php echo html_escape($bill->mobileno); ?></td>
                </tr>
                <tr>
                    <td class="label">Case No</td>
                    <td><?php echo html_escape($bill->case_reference_id); ?></td>
                    <td class="label">Doctor</td>
                    <td><?php echo html_escape($bill->consultant_doctor); ?></td>
                    <td class="label">Age/Sex</td>
                    <td><?php echo $bill->age ?? ''; ?>/<?php echo $bill->gender ?? ''; ?></td>
                </tr>
            </table>
        </div>
        
        <!-- Bill Summary -->
        <table class="bill-table">
            <thead>
                <tr>
                    <th width="5%">SL</th>
                    <th width="15%">Item Code</th>
                    <th>Item Description</th>
                    <th width="10%">Quantity</th>
                    <th width="12%">Rate</th>
                    <th width="12%">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sl = 1;
                $subtotal = 0;
                
                if (!empty($bill_items)):
                foreach ($bill_items as $item): 
                    $amount = $item['amount'] ?? 0;
                    $subtotal += $amount;
                ?>
                <tr>
                    <td align="center"><?php echo $sl++; ?></td>
                    <td><?php echo $item['charge_id'] ?? '-'; ?></td>
                    <td><?php echo html_escape($item['charge_name'] ?? ''); ?></td>
                    <td align="center"><?php echo $item['qty'] ?? 1; ?></td>
                    <td align="right"><?php echo $currency_symbol; ?><?php echo number_format($item['rate'] ?? $amount, 2); ?></td>
                    <td align="right"><?php echo $currency_symbol; ?><?php echo number_format($amount, 2); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                
                <!-- Custom Items -->
                <?php 
                if (!empty($custom_items)):
                foreach ($custom_items as $item): 
                    $amount = $item['amount'] ?? 0;
                    $subtotal += $amount;
                ?>
                <tr>
                    <td align="center"><?php echo $sl++; ?></td>
                    <td>CUST</td>
                    <td><?php echo html_escape($item['item_name'] ?? ''); ?></td>
                    <td align="center"><?php echo $item['qty'] ?? 1; ?></td>
                    <td align="right"><?php echo $currency_symbol; ?><?php echo number_format($item['rate'] ?? $amount, 2); ?></td>
                    <td align="right"><?php echo $currency_symbol; ?><?php echo number_format($amount, 2); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                
                <?php if (empty($bill_items) && empty($custom_items)): ?>
                <tr>
                    <td colspan="6" align="center">No items found</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <!-- Payment History if exists -->
        <?php if (!empty($partial_payments)): ?>
        <div class="payment-history">
            <h4>PAYMENT HISTORY</h4>
            <table class="payment-table">
                <thead>
                    <tr>
                        <th width="10%">Date</th>
                        <th width="12%">Receipt No</th>
                        <th width="15%">Payment Method</th>
                        <th>Notes</th>
                        <th width="15%">Amount Paid</th>
                        <th width="15%">Collected By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($partial_payments as $payment): ?>
                    <tr>
                        <td><?php echo date('d-M-Y', strtotime($payment['payment_date'])); ?></td>
                        <td>RCPT-<?php echo str_pad($payment['id'], 5, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo html_escape($payment['payment_method']); ?></td>
                        <td><?php echo html_escape($payment['payment_notes']); ?></td>
                        <td align="right"><?php echo $currency_symbol; ?><?php echo number_format($payment['paid_amount'], 2); ?></td>
                        <td><?php echo $payment['collector_name'] ?? 'User-' . $payment['bill_collector_id']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        
        <!-- Totals -->
        <div class="total-section">
            <table class="total-table">
                <tr>
                    <td>Subtotal:</td>
                    <td align="right"><?php echo $currency_symbol; ?><?php echo number_format($subtotal, 2); ?></td>
                </tr>
                <tr>
                    <td>Discount (<?php echo $bill->discount_type ?? 'Fixed'; ?>):</td>
                    <td align="right">(<?php echo $currency_symbol; ?><?php echo number_format($bill->discount_amount ?? 0, 2); ?>)</td>
                </tr>
                <tr>
                    <td>Tax:</td>
                    <td align="right"><?php echo $currency_symbol; ?><?php echo number_format($bill->tax ?? 0, 2); ?></td>
                </tr>
                <tr>
                    <td>Round Off:</td>
                    <td align="right"><?php echo $currency_symbol; ?><?php echo number_format($bill->round_off ?? 0, 2); ?></td>
                </tr>
                <tr>
                    <td><strong>Grand Total:</strong></td>
                    <td align="right"><strong><?php echo $currency_symbol; ?><?php echo number_format($bill->grand_total, 2); ?></strong></td>
                </tr>
                <tr>
                    <td>Total Paid:</td>
                    <td align="right"><?php echo $currency_symbol; ?><?php echo number_format($bill->paid_amount, 2); ?></td>
                </tr>
                <tr class="due-row">
                    <td><strong>DUE BALANCE:</strong></td>
                    <td align="right"><strong><?php echo $currency_symbol; ?><?php echo number_format($bill->due_amount, 2); ?></strong></td>
                </tr>
            </table>
        </div>
        
        <div class="footer">
            <p><strong>Note:</strong> This is a due payment invoice. Please clear your outstanding balance at the earliest.</p>
            <p><strong>Payment Methods:</strong> Cash | Card | Bkash | Bank Transfer | Cheque</p>
            <p><strong>Contact:</strong> Accounts Department - <?php echo $hospital->phone ?? ''; ?></p>
            <p>Invoice generated on <?php echo date('d-M-Y h:i A'); ?></p>
        </div>
        
        <div class="no-print" style="margin-top: 20px; text-align: center;">
            <button onclick="window.print()" style="padding: 10px 20px; background: #d63031; color: white; border: none; cursor: pointer; border-radius: 4px;">
                🖨️ Print Due Invoice
            </button>
            <button onclick="window.close()" style="padding: 10px 20px; background: #666; color: white; border: none; cursor: pointer; border-radius: 4px; margin-left: 10px;">
                ✕ Close
            </button>
        </div>
    </div>
    
    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
        
        // Close window after print
        window.onafterprint = function() {
            setTimeout(function() {
                // window.close(); // Optional: auto close after print
            }, 1000);
        };
    </script>
</body>
</html>