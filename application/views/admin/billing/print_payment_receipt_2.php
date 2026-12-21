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
            border: 2px solid #000;
            padding: 4px;
            box-sizing: border-box;
        }

        .header-row {
            display: flex;
            align-items: center;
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
            font-size: 12px;
            line-height: 1.4;
            padding: 0 4px;
        }

        .hospital-details h1 {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 2px;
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
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 0.8px;
        }

        .meta-info {
            text-align: right;
            font-size: 11px;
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

        .items-table th:nth-child(1) { width: 5%; }   /* SL */
        .items-table th:nth-child(2) { width: 45%; }  /* Description */
        .items-table th:nth-child(3) { width: 10%; }  /* Qty */
        .items-table th:nth-child(4) { width: 15%; }  /* Rate */
        .items-table th:nth-child(5) { width: 10%; }  /* Disc. */
        .items-table th:nth-child(6) { width: 15%; }  /* Amount */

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

        .payment-table tfoot {
            background: #f8f8f8;
            font-weight: bold;
        }

        .payment-table th:nth-child(1) { width: 8%; }   /* SL */
        .payment-table th:nth-child(2) { width: 25%; }  /* Date */
        .payment-table th:nth-child(3) { width: 20%; }  /* Method */
        .payment-table th:nth-child(4) { width: 20%; }  /* Paid */
        .payment-table th:nth-child(5) { width: 27%; }  /* Balance */

        /* Summary Section */
        .summary-wrap {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin: 8px 0;
        }

        /* Status Stamp - Fixed Size 80x50 px */
        .status-panel {
            width: 80px;
            height: 50px;
            border: 1px solid #000;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2px;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
        }

        .status-paid {
            color: #11823b;
            border-color: #11823b;
        }

        .status-due {
            color: #d9534f;
            border-color: #d9534f;
        }

        .status-text {
            font-size: 18px;
            font-weight: bold;
            line-height: 1;
            margin: 0;
            padding: 0;
        }

        .status-amount {
            font-size: 12px;
            font-weight: bold;
            line-height: 1;
            margin: 2px 0 0 0;
            padding: 0;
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

        /* FIXED: Line only under the amount column */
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

        /* Signatures */
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            font-size: 11px;
        }

        .sign-line {
            border-top: 1px solid #000;
            width: 180px;
            padding-top: 4px;
            text-align: center;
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

        /* Current Payment Highlight */
        .current-payment-box {
            margin: 15px 0;
            padding: 10px;
            background: #f0f8ff;
            border: 1px solid #b0d4ff;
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

        /* Bill Summary Section */
        .bill-summary {
            width: 100%;
            border: 1px solid #000;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 11px;
        }

        .bill-summary td {
            padding: 6px;
            border: 1px solid #000;
        }

        .bill-summary td.label {
            font-weight: bold;
            text-align: right;
            background: #f4f4f4;
            width: 30%;
        }

        .bill-summary td.value {
            text-align: right;
            width: 20%;
        }
    </style>
</head>

<body>
    <!-- Print Controls for Screen -->
    <div class="no-print print-controls">
        <button onclick="window.print()">🖨️ Print Receipt</button>
        <button onclick="window.close()">✕ Close</button>
    </div>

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
    
    // Calculate running totals for payment history
    $running_paid = 0;
    $running_due = $grand_total;
    
    // Check if amount_to_words function exists, if not create it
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
        <!-- Header with Logo -->
        <div class="header-row">
            <div class="logo">
                <img src="https://medimine.com.bd/uploads/hospital_content/logo/1758328123-85797050068cdf53b2c4bf!Medimine-color-final-outline.png?1762532792" alt="Hospital Logo" style="height: 50px;">
            </div>
            <div class="hospital-details">
                <h1 style="color:skyblue;">Medimine Diagnostic & Consultation Center</h1>
                <div> আরশিনগর মোড় (বসিলা ব্রিজ সংলগ্ন), ঢাকা-১৩১২, বাংলাদেশ</div>
                <div><strong>Phone:</strong> 01984600800, 01314788032</div>
                <div><strong>Email:</strong> mediminebd@gmail.com <strong>Website:</strong> www.medimine.com.bd</div>
            </div>
        </div>

        <!-- Title Strip -->
        <div class="top-strip">
            <div class="barcode-box">
                <?php if (!empty($bill_barcode_base64)): ?>
                    <img src="<?php echo $bill_barcode_base64; ?>" alt="Barcode">
                <?php endif; ?>
            </div>
            <div class="receipt-title" style="text-align:center;margin-left:250px;">PAYMENT RECEIPT</div>
            <div class="meta-info">
                <div><strong>Receipt Time:</strong> <?php echo $print_time; ?></div>
                <div><strong>Bill Time:</strong> <?php echo $bill_time; ?></div>
            </div>
        </div>

        <!-- Patient Information -->
        <table class="info-table">
            <tr>
                <td class="label">Patient Name</td>
                <td><?php echo html_escape($bill['patient_name']); ?></td>
                <td class="label">Bill No</td>
                <td><?php echo html_escape($bill['bill_no']); ?></td>
                <td class="label">Date</td>
                <td><?php echo $bill_date; ?></td>
            </tr>
            <tr>
                <td class="label">Mobile</td>
                <td><?php echo html_escape($bill['mobileno']); ?></td>
                <td class="label">Age</td>
                <td><?php echo !empty($bill['age']) ? html_escape($bill['age']) : ''; ?></td>
                <td class="label">Gender</td>
                <td><?php echo !empty($bill['gender']) ? html_escape($bill['gender']) : ''; ?></td>
            </tr>
            <tr>
                <td class="label">Patient ID</td>
                <td><?php echo !empty($bill['patient_unique_id']) ? html_escape($bill['patient_unique_id']) : ''; ?></td>
                <td class="label">Case Ref.</td>
                <td><?php echo !empty($bill['case_reference_id']) ? html_escape($bill['case_reference_id']) : ''; ?></td>
                <td class="label">Prescription</td>
                <td><?php echo !empty($bill['prescription_no']) ? html_escape($bill['prescription_no']) : ''; ?></td>
            </tr>
        </table>

        <!-- Bill Summary -->
        <div style="font-weight: bold; margin: 10px 0 8px; font-size: 13px; border-bottom: 1px solid #000;">
            BILL SUMMARY
        </div>
        
        <table class="bill-summary">
            <tr>
                <td class="label">Subtotal</td>
                <td class="value"><?php echo $currency_symbol . number_format($subtotal, 2); ?></td>
                <td class="label">Discount</td>
                <td class="value"><?php echo $currency_symbol . number_format($discount_amount, 2); ?></td>
            </tr>
            <tr>
                <td class="label">Additional Discount</td>
                <td class="value"><?php echo $currency_symbol . number_format($additional_discount, 2); ?></td>
                <td class="label">Tax</td>
                <td class="value"><?php echo $currency_symbol . number_format($tax, 2); ?></td>
            </tr>
            <tr>
                <td class="label">Round Off</td>
                <td class="value"><?php echo $currency_symbol . number_format($round_off, 2); ?></td>
                <td class="label">Grand Total</td>
                <td class="value" style="font-weight: bold;"><?php echo $currency_symbol . number_format($grand_total, 2); ?></td>
            </tr>
        </table>

        <!-- Bill Items -->
        <?php if (!empty($bill_items) || !empty($custom_items)): ?>
        <div style="font-weight: bold; margin: 15px 0 8px; font-size: 13px; border-bottom: 1px solid #000;">
            BILL ITEMS
        </div>
        
        <table class="items-table">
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
                $total_items_amount = 0;
                
                // Display regular bill items
                foreach ($bill_items as $item): 
                    $item_name = !empty($item['charge_name']) ? $item['charge_name'] : 'Service Item';
                    $qty = isset($item['qty']) ? (float)$item['qty'] : 1;
                    $rate = isset($item['unit_price']) ? (float)$item['unit_price'] : 0;
                    $discount = isset($item['discount_fixed']) ? (float)$item['discount_fixed'] : 0;
                    $amount = isset($item['amount']) ? (float)$item['amount'] : ($rate * $qty - $discount);
                    $total_items_amount += $amount;
                ?>
                <tr>
                    <td class="text-center"><?php echo $sl++; ?></td>
                    <td><?php echo html_escape($item_name); ?></td>
                    <td class="text-right"><?php echo number_format($qty, 0); ?></td>
                    <td class="text-right"><?php echo $currency_symbol . number_format($rate, 2); ?></td>
                    <td class="text-right"><?php echo $currency_symbol . number_format($discount, 2); ?></td>
                    <td class="text-right"><?php echo $currency_symbol . number_format($amount, 2); ?></td>
                </tr>
                <?php endforeach; ?>
                
                <!-- Display custom items -->
                <?php foreach ($custom_items as $item): 
                    $item_name = !empty($item['item_name']) ? $item['item_name'] : 'Custom Item';
                    $description = !empty($item['description']) ? ' - ' . $item['description'] : '';
                    $qty = isset($item['qty']) ? (float)$item['qty'] : 1;
                    $rate = isset($item['unit_price']) ? (float)$item['unit_price'] : 0;
                    $discount = isset($item['discount_fixed']) ? (float)$item['discount_fixed'] : 0;
                    $amount = isset($item['amount']) ? (float)$item['amount'] : ($rate * $qty - $discount);
                    $total_items_amount += $amount;
                ?>
                <tr>
                    <td class="text-center"><?php echo $sl++; ?></td>
                    <td><?php echo html_escape($item_name . $description); ?></td>
                    <td class="text-right"><?php echo number_format($qty, 0); ?></td>
                    <td class="text-right"><?php echo $currency_symbol . number_format($rate, 2); ?></td>
                    <td class="text-right"><?php echo $currency_symbol . number_format($discount, 2); ?></td>
                    <td class="text-right"><?php echo $currency_symbol . number_format($amount, 2); ?></td>
                </tr>
                <?php endforeach; ?>
                
                <tr style="font-weight: bold; background: #f8f8f8;">
                    <td colspan="5" class="text-right">Subtotal</td>
                    <td class="text-right"><?php echo $currency_symbol . number_format($total_items_amount, 2); ?></td>
                </tr>
            </tbody>
        </table>
        <?php endif; ?>

        <!-- Current Payment Details -->
        <div class="current-payment-box">
            <div style="text-align: center; font-weight: bold; margin-bottom: 8px; font-size: 14px;">
                CURRENT PAYMENT DETAILS
            </div>
            <table style="width: 100%;">
                <tr>
                    <td style="width: 50%; padding: 5px;">
                        <strong>Payment Date:</strong> <?php echo $payment_date; ?>
                    </td>
                    <td style="width: 50%; padding: 5px; text-align: right;">
                        <strong>Payment Method:</strong> <?php echo $payment_method; ?>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="padding: 5px;">
                        <strong>Payment Amount:</strong> <?php echo $currency_symbol . number_format($current_payment, 2); ?>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Payment History -->
        <?php if (!empty($partial_payments)): ?>
        <div style="font-weight: bold; margin: 15px 0 8px; font-size: 13px; border-bottom: 1px solid #000;">
            PAYMENT HISTORY
        </div>
        
        <table class="payment-table">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Payment Date</th>
                    <th>Method</th>
                    <th>Paid Amount</th>
                    <th style="color:black;">Balance Due</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sl = 1;
                $running_due = $grand_total;
                $running_paid = 0;
                
                // Start with initial payment (bill's paid_amount on creation)
                if ($grand_total > 0 && !empty($partial_payments)) {
                    $first_payment_date = $bill_date . ' ' . $bill_time;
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
                    // Skip the first one if we already displayed it as initial payment
                    if ($index === 0 && isset($first_payment_amount)) {
                        continue;
                    }
                    
                    $payment_amount = isset($payment['paid_amount']) ? (float)$payment['paid_amount'] : 0;
                    $running_paid += $payment_amount;
                    $running_due = $grand_total - $running_paid;
                    
                    // Skip zero amount payments
                    if ($payment_amount <= 0) continue;
                ?>
                <tr>
                    <td><?php echo $sl++; ?></td>
                    <td><?php echo date('d-M-Y h:i A', strtotime($payment['payment_date'])); ?></td>
                    <td><?php echo html_escape($payment['payment_method']); ?></td>
                    <td class="text-right"><?php echo $currency_symbol . number_format($payment_amount, 2); ?></td>
                    <td class="text-right"><?php echo $currency_symbol . number_format($running_due, 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right"><strong>Total Paid</strong></td>
                    <td class="text-right"><strong><?php echo $currency_symbol . number_format($running_paid, 2); ?></strong></td>
                    <td class="text-right"><strong><?php echo $currency_symbol . number_format($running_due, 2); ?></strong></td>
                </tr>
            </tfoot>
        </table>
        <?php endif; ?>

        <!-- Amount Summary -->
        <div class="summary-wrap">
            <!-- Status Stamp -->
            <div class="status-panel <?php echo $due_amount > 0 ? 'status-due' : 'status-paid'; ?>" style="margin-left: 150px; margin-top: 50px;">
                <div class="status-text">
                    <?php echo $due_amount > 0 ? 'DUE' : 'PAID'; ?>
                </div>
                <?php if ($due_amount > 0): ?>
                    <div class="status-amount">
                        <?php echo $currency_symbol . number_format($due_amount, 2); ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Amount Summary Table -->
            <table class="amount-summary">
                <tr>
                    <td class="label">Grand Total</td>
                    <td class="value"><?php echo $currency_symbol . number_format($grand_total, 2); ?></td>
                </tr>
                <tr>
                    <td class="label">Total Paid</td>
                    <td class="value"><?php echo $currency_symbol . number_format($running_paid, 2); ?></td>
                </tr>
                <tr class="total-row">
                    <td class="label">Current Payment</td>
                    <td class="value"><?php echo $currency_symbol . number_format($current_payment, 2); ?></td>
                </tr>
                <tr class="due-row">
                    <td class="label" style="color:black;">Balance Due</td>
                    <td class="value" style="color:black;"><?php echo $currency_symbol . number_format($due_amount, 2); ?></td>
                </tr>
            </table>
        </div>

        <!-- Amount in Words -->
        <div class="words-row">
            <strong>Received Amount:</strong> <?php echo $current_amount_in_words; ?><br>
            <strong>Total Bill Amount:</strong> <?php echo $total_amount_in_words; ?>
        </div>

        <!-- Footer Notes -->
        <div style="margin: 15px 0; padding: 8px; background: #f8f8f8; border: 1px solid #ddd; font-size: 10px;">
            <strong>Notes:</strong> 
            <?php if ($due_amount > 0): ?>
                Partial payment received. Balance due: <?php echo $currency_symbol . number_format($due_amount, 2); ?>
            <?php else: ?>
                Full payment received. Bill is now paid in full.
            <?php endif; ?>
            <?php if (!empty($bill['note'])): ?>
                <br><?php echo html_escape($bill['note']); ?>
            <?php endif; ?>
        </div>

        <!-- Signatures -->
        <div class="signatures">
            <div>
                <div class="sign-line">Received By</div>
            </div>
            <div>
                <div class="sign-line">Patient/Guardian Signature</div>
            </div>
            <div>
                <div class="sign-line">Authorized Signature</div>
            </div>
        </div>

        <!-- Footer -->
        <div style="text-align: center; margin-top: 20px; font-size: 10px; color: #666; border-top: 1px dashed #999; padding-top: 8px;">
            *** This is a computer generated receipt - No signature required ***<br>
            Receipt No: <?php echo html_escape($bill['bill_no']); ?> | Generated on: <?php echo $print_time; ?>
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


<!--

its the print due amount invoice.
that contain also bililng inforation like test name.
pathology,opd test nmae, previous income . 

-->