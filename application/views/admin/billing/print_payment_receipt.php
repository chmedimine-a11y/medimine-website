<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Receipt - <?php echo html_escape($bill['bill_no']); ?></title>
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
            padding: 4px;
        }

        .receipt {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 4px;
            box-sizing: border-box;
            margin-top: 90px;
        }

        .top-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #000;
            padding: 4px;
            margin: 12px 0;
        }

        .barcode-box img {
            height: 45px;
        }

        .receipt-title {
            font-size: 13px;
        }

        .meta-info {
            text-align: right;
            font-size: 9px;
        }

        /* ===== Professional Info Table (Borderless) ===== */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 12px;
        }

        .info-table td {
            border: none;
            padding: 4px 6px;
            vertical-align: top;
        }

        .info-table td.label {
            font-weight: 600;
            color: #000;
            width: 16%;
            white-space: nowrap;
        }

        .info-table tr + tr td {
            padding-top: 6px;
        }

        /* Bill Items Table */
        .items-table {
            width: 100%;
            border: 1px solid #000;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 11px;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        .items-table th {
            background: #f4f4f4;
            font-weight: bold;
            text-align: center;
        }

        .items-table td:nth-child(3),
        .items-table td:nth-child(4),
        .items-table td:nth-child(5),
        .items-table td:nth-child(6) {
            text-align: right;
        }

        .items-table th:nth-child(1) { width: 5%; }
        .items-table th:nth-child(2) { width: 45%; }
        .items-table th:nth-child(3) { width: 10%; }
        .items-table th:nth-child(4) { width: 15%; }
        .items-table th:nth-child(5) { width: 10%; }
        .items-table th:nth-child(6) { width: 15%; }

        /* Payment History Table */
        .payment-table {
            width: 100%;
            border: 1px solid #000;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 11px;
        }

        .payment-table th,
        .payment-table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        .payment-table th {
            background: #f4f4f4;
            font-weight: bold;
        }

        /* Summary Section */
        .summary-wrap {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin: 8px 0;
        }

        .status-panel {
            width: auto;
            height: 30px;
            border: 1px solid #000;
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 4px 8px;
            box-sizing: border-box;
            overflow: hidden;
            border-radius: 10px;
            gap: 6px;
        }

        .status-text {
            font-size: 16px;
            font-weight: bold;
        }

        .status-amount {
            font-size: 14px;
            font-weight: bold;
        }

        /* Amount Summary */
        .amount-summary {
            flex: 1;
            border-collapse: collapse;
            margin-left: auto;
            position: relative;
        }

        .amount-summary td {
            padding: 4px;
            font-size: 11px;
            position: relative;
        }

        .amount-summary td.label {
            font-weight: bold;
            text-align: right;
        }

        .amount-summary td.value {
            width: 120px;
            white-space: nowrap;
            text-align: right;
        }

        .total-row td.value {
            position: relative;
        }
        
        .total-row td.value::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #000;
        }

        .due-row {
            color: #d9534f;
            font-weight: bold;
        }

        /* Amount in Words */
        .words-row {
            margin: 10px 0;
            padding: 8px;
            background: #f8f8f8;
            border: 1px dashed #666;
            font-weight: bold;
            font-style: italic;
        }

        /* Signatures - FIXED POSITION */
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 60px; /* Increased margin for more space */
            font-size: 11px;
            position: relative;
            min-height: 80px;
        }

        .sign-line {
            border-top: 1px solid #000;
            width: 180px;
            padding-top: 4px;
            text-align: center;
            position: absolute;
            right: 0;
            bottom: 0;
        }

        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .text-left {
            text-align: left !important;
        }

        /* Print-specific styles */
        @media print {
            body {
                padding: 4px;
            }

            .receipt {
                padding: 4px;
            }

            .status-due {
                color: #000 !important;
                border-color: #000 !important;
            }
            
            /* Ensure line prints properly */
            .total-row td.value::before {
                border-top: 1px solid #000 !important;
            }
            
            /* Prevent page breaks in critical sections */
            .signatures {
                page-break-inside: avoid;
            }
        }

        /* Screen controls */
        .no-print {
            display: none;
        }

        @media screen {
            .no-print {
                display: block;
                text-align: center;
                margin: 20px auto;
                padding: 15px;
                background: #f5f5f5;
                border: 1px solid #ddd;
                border-radius: 5px;
                max-width: 1000px;
            }

            .print-controls button {
                padding: 10px 25px;
                margin: 0 10px;
                font-size: 14px;
                border: none;
                background: #2c5aa0;
                color: white;
                cursor: pointer;
                border-radius: 4px;
                transition: background 0.3s;
            }

            .print-controls button:hover {
                background: #1d4075;
            }
        }

        /* Bill Items Container */
        .bill-items-section {
            margin: 15px 0;
            page-break-inside: avoid;
        }

        .section-title {
            font-weight: bold;
            margin: 15px 0 8px;
            font-size: 13px;
            border-bottom: 1px solid #000;
            padding-bottom: 4px;
        }

        /* Due Collection Badge */
        .due-collection-badge {
            display: inline-block;
            padding: 4px 10px;
            border: 1px solid #000;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            background-color: #f5f5f5;
        }

        .info-table td.label span {
            font-weight: normal;
            padding-left: 5px;
        }

        /* Compact items table for bill items */
        .compact-items {
            font-size: 10px;
        }
        
        .compact-items td {
            padding: 4px 6px;
        }
        
        .compact-items th {
            padding: 6px;
        }
    </style>
</head>

<body>
    <?php
    // Hospital details
    $hospital_name = isset($hospital->name) ? $hospital->name : '';
    $hospital_address = isset($hospital->address) ? $hospital->address : '';
    $hospital_phone = isset($hospital->phone) ? $hospital->phone : '';
    $hospital_email = isset($hospital->email) ? $hospital->email : '';
    
    // Bill details
    $print_time = date('d-M-Y h:i A');
    $bill_time = !empty($bill['date']) ? date('h:i A', strtotime($bill['date'])) : '';
    $bill_date = !empty($bill['date']) ? date('d-M-Y', strtotime($bill['date'])) : '';
    
    // Amount calculations
    $grand_total = isset($bill['grand_total']) ? (float)$bill['grand_total'] : 0;
    $subtotal = isset($bill['subtotal']) ? (float)$bill['subtotal'] : 0;
    $discount_amount = isset($bill['discount_amount']) ? (float)$bill['discount_amount'] : 0;
    $additional_discount = isset($bill['additional_discount']) ? (float)$bill['additional_discount'] : 0;
    $tax = isset($bill['tax']) ? (float)$bill['tax'] : 0;
    $round_off = isset($bill['round_off']) ? (float)$bill['round_off'] : 0;
    $paid_amount = isset($bill['paid_amount']) ? (float)$bill['paid_amount'] : 0;
    $due_amount = isset($bill['due_amount']) ? (float)$bill['due_amount'] : 0;
    $doctor_name = isset($bill['referal_from']) ? $bill['referal_from'] : '';
    
    // Determine current payment amount
    $current_payment = 0;
    $payment_method = 'Cash';
    $payment_date = date('d-M-Y h:i A');
    
    if (isset($partial_payments) && !empty($partial_payments)) {
        $latest_payment = end($partial_payments);
        $current_payment = isset($latest_payment['paid_amount']) ? (float)$latest_payment['paid_amount'] : 0;
        $payment_method = isset($latest_payment['payment_method']) ? $latest_payment['payment_method'] : 'Cash';
        $payment_date = isset($latest_payment['payment_date']) ? date('d-M-Y h:i A', strtotime($latest_payment['payment_date'])) : $print_time;
    }
    
    // Get bill items from database
    $bill_items = [];
    $custom_items = [];
    
    // Get regular bill items from bill_items table
    if (isset($bill['id'])) {
        $this->load->database();
        $this->db->select('bi.*, c.name as charge_name, c.standard_charge');
        $this->db->from('bill_items bi');
        $this->db->join('charges c', 'c.id = bi.charge_id', 'left');
        $this->db->where('bi.bill_id', $bill['id']);
        $bill_items_query = $this->db->get();
        if ($bill_items_query) {
            $bill_items = $bill_items_query->result_array();
        }
        
        // Get custom bill items
        $this->db->select('*');
        $this->db->from('bill_custom_items');
        $this->db->where('bill_id', $bill['id']);
        $custom_items_query = $this->db->get();
        if ($custom_items_query) {
            $custom_items = $custom_items_query->result_array();
        }
    }
    
    // Combine all items
    $all_items = array_merge($bill_items, $custom_items);
    
    // Check if amount_to_words function exists
    if (!function_exists('amount_to_words')) {
        function amount_to_words($number) {
            $number = (int)round($number);
            $dictionary = array(
                0 => 'Zero',
                1 => 'One',
                2 => 'Two',
                3 => 'Three',
                4 => 'Four',
                5 => 'Five',
                6 => 'Six',
                7 => 'Seven',
                8 => 'Eight',
                9 => 'Nine',
                10 => 'Ten',
                11 => 'Eleven',
                12 => 'Twelve',
                13 => 'Thirteen',
                14 => 'Fourteen',
                15 => 'Fifteen',
                16 => 'Sixteen',
                17 => 'Seventeen',
                18 => 'Eighteen',
                19 => 'Nineteen',
                20 => 'Twenty',
                30 => 'Thirty',
                40 => 'Forty',
                50 => 'Fifty',
                60 => 'Sixty',
                70 => 'Seventy',
                80 => 'Eighty',
                90 => 'Ninety',
                100 => 'Hundred',
                1000 => 'Thousand',
                100000 => 'Lakh',
                10000000 => 'Crore'
            );

            if ($number < 21) return $dictionary[$number];
            if ($number < 100) {
                $tens = ((int)($number / 10)) * 10;
                $units = $number % 10;
                return $dictionary[$tens] . ($units ? '-' . $dictionary[$units] : '');
            }
            if ($number < 1000) {
                $hundreds = (int)($number / 100);
                $remainder = $number % 100;
                return $dictionary[$hundreds] . ' ' . $dictionary[100] . ($remainder ? ' ' . amount_to_words($remainder) : '');
            }
            if ($number < 100000) {
                $thousands = (int)($number / 1000);
                $remainder = $number % 1000;
                return amount_to_words($thousands) . ' ' . $dictionary[1000] . ($remainder ? ' ' . amount_to_words($remainder) : '');
            }
            if ($number < 10000000) {
                $lakhs = (int)($number / 100000);
                $remainder = $number % 100000;
                return amount_to_words($lakhs) . ' ' . $dictionary[100000] . ($remainder ? ' ' . amount_to_words($remainder) : '');
            }
            $crores = (int)($number / 10000000);
            $remainder = $number % 10000000;
            return amount_to_words($crores) . ' ' . $dictionary[10000000] . ($remainder ? ' ' . amount_to_words($remainder) : '');
        }
    }

    $current_amount_in_words = trim(amount_to_words($current_payment)) . ' Only';
    $total_amount_in_words = trim(amount_to_words($grand_total)) . ' Only';
    ?>

    <div class="receipt">
        <!-- Title Strip -->
        <div class="top-strip">
            <div class="barcode-box">
                <?php if (!empty($bill_barcode_base64)): ?>
                    <img src="<?php echo $bill_barcode_base64; ?>" alt="Barcode">
                <?php endif; ?>
            </div>
            <div class="receipt-title" style="text-align:center;margin-left:120px;">PAYMENT RECEIPT</div>
            <div class="meta-info">
                <div><strong>Bill:</strong> <?php echo $print_time; ?></div>
            </div>
        </div>

        <!-- Patient Information -->
       <table class="info-table">
    <tr>
        <td class="label">
            Patient Name : <span><?php echo html_escape($bill['patient_name']); ?></span>
        </td>
        <td class="label">
            Medimine ID : <span><?php echo !empty($bill['medimine_id']) ? html_escape($bill['medimine_id']) : 'N/A'; ?></span>
        </td>
    </tr>
    <tr>
        <td class="label">
            Bill No : <span><?php echo html_escape($bill['bill_no']); ?></span>
        </td>
        <td class="label">
            Age / Gender : <span>
                <?php 
                    $age_parts = [];
                    if (!empty($bill['age'])) {
                        $age_parts[] = html_escape($bill['age']) . ' Y';
                    }
                    if (!empty($bill['month'])) {
                        $age_parts[] = html_escape($bill['month']) . ' M';
                    }
                    if (!empty($bill['day'])) {
                        $age_parts[] = html_escape($bill['day']) . ' D';
                    }
                    $age_str = implode(' ', $age_parts);

                    if (!empty($bill['gender'])) {
                        echo $age_str . ' / ' . html_escape($bill['gender']);
                    } else {
                        echo $age_str;
                    }
                ?>
            </span>
        </td>
    </tr>
    <tr>
        <td class="label">
            Mobile : <span><?php echo html_escape($bill['mobileno']); ?></span>
        </td>
        <td class="label">
            Referred By : <span><?php echo html_escape($doctor_name); ?></span>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <span class="due-collection-badge">Due Collection</span>
        </td>
    </tr>
</table>


        <!-- Bill Items 
        <?php if (!empty($all_items)): ?>
        <div class="bill-items-section">
            <div class="section-title">BILL ITEMS</div>
            
            <table class="items-table compact-items">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Description</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>Disc.</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sl = 1;
                    foreach ($all_items as $item): 
                        $item_name = isset($item['charge_name']) ? $item['charge_name'] : (isset($item['description']) ? $item['description'] : '');
                        $qty = isset($item['quantity']) ? $item['quantity'] : 1;
                        $rate = isset($item['standard_charge']) ? $item['standard_charge'] : (isset($item['amount']) ? $item['amount'] : 0);
                        $discount = isset($item['discount_percentage']) ? $item['discount_percentage'] : 0;
                        $amount = isset($item['amount']) ? $item['amount'] : ($rate * $qty);
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $sl++; ?></td>
                        <td><?php echo html_escape($item_name); ?></td>
                        <td class="text-right"><?php echo $qty; ?></td>
                        <td class="text-right"><?php echo number_format($rate, 2); ?></td>
                        <td class="text-right"><?php echo $discount > 0 ? number_format($discount, 1) . '%' : '-'; ?></td>
                        <td class="text-right"><?php echo $currency_symbol . number_format($amount, 2); ?></td>
                    </tr>
                    <?php endforeach; ?>Section -->
                    
                    <!-- Bill 
                    <tr>
                        <td colspan="3" rowspan="4" style="border-right: none; border-bottom: none;">
                            <strong>Bill Summary:</strong><br>
                            Subtotal: <?php echo $currency_symbol . number_format($subtotal, 2); ?><br>
                            <?php if ($discount_amount > 0): ?>
                            Discount: <?php echo $currency_symbol . number_format($discount_amount, 2); ?><br>
                            <?php endif; ?>
                            <?php if ($additional_discount > 0): ?>
                            Additional Disc: <?php echo $currency_symbol . number_format($additional_discount, 2); ?><br>
                            <?php endif; ?>
                            <?php if ($tax > 0): ?>
                            Tax: <?php echo $currency_symbol . number_format($tax, 2); ?><br>
                            <?php endif; ?>
                            <?php if ($round_off != 0): ?>
                            Round Off: <?php echo $currency_symbol . number_format($round_off, 2); ?><br>
                            <?php endif; ?>
                        </td>
                        <td colspan="2" style="text-align: right; font-weight: bold; background: #f8f8f8;">
                            Subtotal:
                        </td>
                        <td style="text-align: right; font-weight: bold; background: #f8f8f8;">
                            <?php echo $currency_symbol . number_format($subtotal, 2); ?>
                        </td>
                    </tr>
                    
                    <?php if ($discount_amount > 0): ?>
                    <tr>
                        <td colspan="2" style="text-align: right;">Discount:</td>
                        <td style="text-align: right;">- <?php echo $currency_symbol . number_format($discount_amount, 2); ?></td>
                    </tr>
                    <?php endif; ?>
                    
                    <?php if ($additional_discount > 0): ?>
                    <tr>
                        <td colspan="2" style="text-align: right;">Additional Disc:</td>
                        <td style="text-align: right;">- <?php echo $currency_symbol . number_format($additional_discount, 2); ?></td>
                    </tr>
                    <?php endif; ?>
                    
                    <?php if ($tax > 0): ?>
                    <tr>
                        <td colspan="2" style="text-align: right;">Tax:</td>
                        <td style="text-align: right;">+ <?php echo $currency_symbol . number_format($tax, 2); ?></td>
                    </tr>
                    <?php endif; ?>
                    
                    <tr style="font-weight: bold; background: #e8e8e8;">
                        <td colspan="2" style="text-align: right;">Grand Total:</td>
                        <td style="text-align: right;"><?php echo $currency_symbol . number_format($grand_total, 2); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <?php endif; ?>Summary Row -->

        <!-- Payment History -->
        <?php if (!empty($partial_payments)): ?>
        <div class="section-title">PAYMENT HISTORY</div>
        
        <table class="payment-table">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Payment Date</th>
                    <th>Method</th>
                    <th>Paid Amount</th>
                    <th>Balance Due</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sl = 1;
                $running_due = $grand_total;
                $running_paid = 0;
                
                // Start with initial payment
                if ($grand_total > 0 && !empty($partial_payments)) {
                    $first_payment_date = $bill_date;
                    $first_payment_amount = $partial_payments[0]['paid_amount'] ?? 0;
                    ?>
                    <tr>
                        <td>1</td>
                        <td><?php echo $first_payment_date; ?></td>
                        <td>Initial Payment</td>
                        <td class="text-right"><?php echo $currency_symbol . number_format($first_payment_amount, 2); ?></td>
                        <td class="text-right"><?php echo $currency_symbol . number_format($grand_total - $first_payment_amount, 2); ?></td>
                    </tr>
                    <?php
                    $running_paid = $first_payment_amount;
                    $sl = 2;
                }
                
                // Display other partial payments
                foreach (array_reverse($partial_payments) as $index => $payment): 
                    if ($index === 0 && isset($first_payment_amount)) {
                        continue;
                    }
                    
                    $payment_amount = isset($payment['paid_amount']) ? (float)$payment['paid_amount'] : 0;
                    $running_paid += $payment_amount;
                    $running_due = $grand_total - $running_paid;
                    
                    if ($payment_amount <= 0) continue;
                ?>
                <tr>
                    <td><?php echo $sl++; ?></td>
                    <td><?php echo date('d-M-Y', strtotime($payment['payment_date'])); ?></td>
                    <td><?php echo html_escape($payment['payment_method']); ?></td>
                    <td class="text-right"><?php echo $currency_symbol . number_format($payment_amount, 2); ?></td>
                    <td class="text-right"><?php echo $currency_symbol . number_format($running_due, 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>

        <!-- Amount Summary -->
        <div class="summary-wrap">
            <!-- Status Stamp -->
            <div class="status-panel <?php echo $due_amount > 0 ? 'status-due' : 'status-paid'; ?>" style="margin-left: 50px; margin-top: 150px;">
                <div class="status-text">
                    <?php echo $due_amount > 0 ? 'DUE' : 'PAID'; ?>
                </div>
                <?php if ($due_amount > 0): ?>
                    <div class="status-amount">
                        <?php echo number_format($due_amount, 2) . ' ' . $currency_symbol; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Amount Summary Table -->
            <table class="amount-summary">
                <tr>
                    <td class="label">Grand Total</td>
                    <td class="value"><?php echo rtrim(rtrim(number_format($grand_total, 2), '0'), '.') . ' ' . $currency_symbol; ?></td>
                </tr>
                <tr>
                    <td class="label">Amount Paid</td>
                    <td class="value"><?php echo rtrim(rtrim(number_format($paid_amount, 2), '0'), '.') . ' ' . $currency_symbol; ?></td>
                </tr>
                <tr class="total-row">
                    <td class="label">Current Payment</td>
                    <td class="value"><?php echo rtrim(rtrim(number_format($current_payment, 2), '0'), '.') . ' ' . $currency_symbol; ?></td>
                </tr>
                <tr class="due-row">
                    <td class="label"style="color: black;">Balance Due</td>
                    <td class="value" style="color: black;"><?php echo rtrim(rtrim(number_format($due_amount, 2), '0'), '.') . ' ' . $currency_symbol; ?></td>
                </tr>
            </table>
        </div>

        <!-- Signatures - FIXED POSITION -->
        <div class="signatures" style="margin-top:-25px;">
            <!-- Left and middle sections can be empty or have other content -->
           
            <div class="sign-line">Authorized Signature</div>
        </div>

        <!-- Footer -->
        <div style="text-align: center; margin-top: 0px; font-size: 10px; color: #666; border-top: 1px dashed #999; padding-top: 8px;">
            *** This is a computer generated receipt - No signature required ***<br>
           <!-- Receipt No: <?php echo html_escape($bill['bill_no']); ?> | Generated on: <?php echo $print_time; ?>-->
        </div>
    </div>

    <script>
        // Auto-print on load
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 800);
        };
        
        // Print button functionality
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>
</html>