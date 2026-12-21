<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        /* A5 Paper Size: 148mm × 210mm or 5.83in × 8.27in */
        @page {
            size: A5;
            margin: 0;
        }
        
        @page :first {
            margin-top: 8mm;
        }
        
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            font-size: 10px;
            color: #000;
            margin: 0;
            padding: 0;
            width: 148mm;
        }

        .page {
            width: 148mm;
            min-height: 210mm;
            padding: 8mm;
            box-sizing: border-box;
            page-break-after: always;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .page:last-child {
            page-break-after: auto;
        }

        .receipt {
            width: 100%;
            margin: 0 auto;
            padding: 0;
            box-sizing: border-box;
            flex: 1;
        }

        /* First page specific margin */
        .first-page .receipt {
            margin-top: 90px;
        }

        .header-row {
            display: flex;
            align-items: center;
            margin-bottom: 6px;
            position: fixed;
            top: 8mm;
            left: 8mm;
            right: 8mm;
            background: white;
            z-index: 1000;
        }

        .logo {
            width: 70px;
            margin-right: 8px;
        }

        .logo img {
            width: 70px;
            height: auto;
            max-height: 50px;
            object-fit: contain;
        }

        .hospital-details {
            flex: 1;
            text-align: center;
            font-size: 9px;
            line-height: 1.2;
            padding: 0 4px;
        }

        .hospital-details h1 {
            font-size: 14px;
            font-weight: bold;
            margin: 0 0 2px 0;
        }

        .top-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #000;
            padding: 3px 6px;
            margin: 6px 0;
            margin-top: 70px; /* Space for fixed header */
        }

        .barcode-box img {
            height: 30px;
        }

        .status-panel {
            width: 100px;
            height: 40px;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2px 4px;
            box-sizing: border-box;
            border-radius: 10px;
        }

        .status-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .status-text {
            font-size: 14px;
            font-weight: bold;
            line-height: 1;
        }

        .status-amount {
            font-size: 11px;
            font-weight: bold;
            line-height: 1;
        }

        .status-paid {
            color: #11823b;
            border-color: #11823b;
        }

        .status-due {
            color: #000;
            border-color: #000;
        }

        .receipt-title {
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin-left: 130px;
        }

        .meta-info {
            text-align: right;
            font-size: 8px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
            font-size: 13px;
        }

        .info-table td {
            padding: 2px 3px;
            vertical-align: top;
        }

        .info-table td.label {
            font-weight: bold;
            width: 18%;
            white-space: nowrap;
        }

        .test-table {
            width: 100%;
            border: 1px solid #000;
            border-collapse: collapse;
            margin-bottom: 6px;
            font-size: 12px;
            page-break-inside: auto;
        }

        .test-table thead {
            display: table-header-group;
        }

        .test-table tbody {
            display: table-row-group;
        }

        .test-table th,
        .test-table td {
            border: 1px solid #000;
            padding: 2px;
            text-align: left;
            page-break-inside: avoid;
            page-break-after: auto;
        }

        .test-table th {
            background: #f4f4f4;
            font-size: 9px;
            position: sticky;
            top: 140px; /* Adjust based on your header height */
            z-index: 10;
        }

        .test-table tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        .test-table tbody td.amount {
            text-align: right;
            width: 60px;
        }

        .summary-wrap {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 4px;
            margin: 6px 0;
            page-break-inside: avoid;
        }

        .amount-summary {
            flex: 1;
            border-collapse: collapse;
            margin-left: auto;
            page-break-inside: avoid;
        }

        .amount-summary td {
            padding: 2px 3px;
            font-size: 9px;
        }

        .amount-summary td.label {
            font-weight: bold;
            text-align: right;
            white-space: nowrap;
        }

        .amount-summary td:last-child {
            width: 70px;
            white-space: nowrap;
            text-align: right;
        }

        .words-row {
            margin: 4px 0;
            font-size: 9px;
            font-weight: bold;
            page-break-inside: avoid;
        }

        .delivery-row {
            margin: 4px 0 6px;
            font-size: 9px;
            font-weight: bold;
            page-break-inside: avoid;
        }

        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 12px;
            font-size: 8px;
            page-break-inside: avoid;
            position: absolute;
            bottom: 15mm;
            left: 8mm;
            right: 8mm;
            width: calc(100% - 16mm);
        }

        .sign-line2 {
            width: 100%;
            padding-top: 2px;
            text-align: left;
        }

        .sign-line {
            border-top: 1px solid #000;
            width: 100px;
            padding-top: 2px;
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

        .discount-details-row {
            font-size: 8px !important;
            color: #666 !important;
            padding-top: 1px !important;
            padding-bottom: 1px !important;
        }
        
        .discount-details-row td {
            padding-top: 1px !important;
            padding-bottom: 1px !important;
            border-top: none !important;
            border-bottom: none !important;
        }
        
        /* Coupon code styles */
        .coupon-display {
            background: #f0f8ff;
            border: 1px solid #4a90d9;
            border-radius: 4px;
            padding: 2px 8px;
            font-size: 8px;
            display: inline-block;
            margin-top: 2px;
        }
        
        .coupon-display .coupon-label {
            color: #4a90d9;
            font-weight: bold;
        }
        
        .coupon-display .coupon-code {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .coupon-display .coupon-discount {
            color: #27ae60;
            font-weight: bold;
        }

        @media print {
            body {
                padding: 0;
                margin: 0;
                width: 148mm;
                background: white;
            }
            
            .page {
                padding: 8mm;
                margin: 0;
                border: none;
            }
            
            .header-row {
                position: fixed;
                top: 8mm;
                left: 8mm;
                right: 8mm;
            }
            
            .first-page .top-strip {
                margin-top: 70px;
            }
            
            .test-table th {
                position: sticky;
                top: 140px;
            }
            
            .status-due {
                color: #000 !important;
                border-color: #000 !important;
            }
            
            @page {
                margin: 0;
            }
            
            @page :first {
                margin-top: 8mm;
            }
            
            .signatures {
                position: absolute;
                bottom: 15mm;
            }
        }
        
        @media screen {
            body {
                background: #f0f0f0;
                padding: 20px;
            }
            .page {
                background: white;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                margin-bottom: 20px;
            }
        }
        
        /* Compact layout styles */
        .compact-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        
        .compact-label {
            font-weight: bold;
            min-width: 100px;
        }
        
        .compact-value {
            flex: 1;
        }
    </style>
</head>

<body>
    <?php
    $hospital_name = isset($hospital->name) ? $hospital->name : '';
    $hospital_address = isset($hospital->address) ? $hospital->address : '';
    $hospital_phone = isset($hospital->phone) ? $hospital->phone : '';
    $hospital_email = isset($hospital->email) ? $hospital->email : '';
    $print_time = !empty($bill['date']) ? date('d-M-Y h:i A', strtotime($bill['date'])) : date('d-M-Y h:i A');
    $bill_time = !empty($bill['date']) ? date('h:i A', strtotime($bill['date'])) : '';
    
    $subtotal = isset($bill['subtotal']) ? (float)$bill['subtotal'] : 0;
    
    $discount_type = isset($bill['discount_type']) ? $bill['discount_type'] : '';
    $discount_value = isset($bill['discount_value']) ? (float)$bill['discount_value'] : 0;
    $discount_amount = isset($bill['discount_amount']) ? (float)$bill['discount_amount'] : 0;
    
    $additional_discount = isset($bill['additional_discount']) ? (float)$bill['additional_discount'] : 0;
    $additional_discount_type = isset($bill['additional_discount_type']) ? $bill['additional_discount_type'] : '';
    $additional_discount_value = isset($bill['additional_discount_value']) ? (float)$bill['additional_discount_value'] : 0;
    
    $total_tax = isset($bill['tax']) ? (float)$bill['tax'] : 0;
    $round_off = isset($bill['round_off']) ? (float)$bill['round_off'] : 0;
    $grand_total = isset($bill['grand_total']) ? (float)$bill['grand_total'] : 0;
    $paid_amount = isset($bill['paid_amount']) ? (float)$bill['paid_amount'] : 0;
    $due_amount = isset($bill['due_amount']) ? (float)$bill['due_amount'] : 0;
    $payment_mode = isset($bill['payment_mode']) ? $bill['payment_mode'] : '';
    $delivery_date = !empty($bill['delivery_date']) ? date('d-M-Y', strtotime($bill['delivery_date'])) : date('d-M-Y');
    $doctor_name = isset($bill['referal_from']) ? $bill['referal_from'] : '';
    
    // Coupon data
    $coupon_discount = isset($bill['coupon_discount']) ? (float)$bill['coupon_discount'] : 0;
    $coupon_code = isset($bill['coupon_code']) ? $bill['coupon_code'] : '';
    $has_coupon = !empty($coupon_code) && $coupon_discount > 0;
    
    // Format age from years, months, days
    $formatted_age = isset($bill['formatted_age']) ? $bill['formatted_age'] : '';
    
    // Get Medimine ID
    $medimine_id = isset($bill['medimine_id']) ? $bill['medimine_id'] : '';

    if (!function_exists('bill_amount_to_words')) {
        function bill_amount_to_words($number)
        {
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
                return $dictionary[$hundreds] . ' ' . $dictionary[100] . ($remainder ? ' ' . bill_amount_to_words($remainder) : '');
            }
            if ($number < 100000) {
                $thousands = (int)($number / 1000);
                $remainder = $number % 1000;
                return bill_amount_to_words($thousands) . ' ' . $dictionary[1000] . ($remainder ? ' ' . bill_amount_to_words($remainder) : '');
            }
            if ($number < 10000000) {
                $lakhs = (int)($number / 100000);
                $remainder = $number % 100000;
                return bill_amount_to_words($lakhs) . ' ' . $dictionary[100000] . ($remainder ? ' ' . bill_amount_to_words($remainder) : '');
            }
            $crores = (int)($number / 10000000);
            $remainder = $number % 10000000;
            return bill_amount_to_words($crores) . ' ' . $dictionary[10000000] . ($remainder ? ' ' . bill_amount_to_words($remainder) : '');
        }
    }

    $amount_in_words = trim(bill_amount_to_words($grand_total)) . ' Only';
    
    // Calculate if we need multiple pages
    $items = array_merge($bill['bill_items'], !empty($bill['custom_items']) ? $bill['custom_items'] : []);
    $items_per_page = 15; // Adjust based on your content
    $total_pages = ceil(count($items) / $items_per_page);
    ?>

    <div class="page first-page" style="margin-top: -70px;">
        <div class="receipt">
            <!-- Header with Logo on Left -->
            <div class="header-row">
                <!-- Your logo content here -->
            </div>

            <!-- Title Strip -->
            <div class="top-strip">
                <div class="barcode-box">
                    <?php if (!empty($bill_barcode_base64)): ?>
                        <img src="<?php echo $bill_barcode_base64; ?>" alt="Barcode">
                    <?php endif; ?>
                </div>
                <div class="receipt-title">MONEY RECEIPT</div>
                <div class="meta-info">
                    <div><strong>Bill:</strong> <?php echo date('d-M-Y h:i A'); ?></div>
                </div>
            </div>

            <!-- Patient Information Table -->
            <table class="info-table">
                <tr>
                    <td class="label">Patient Name : </td>
                    <td><?php echo html_escape($bill['patient_name']); ?></td>
                    <td class="label">
                        Date : 
                        <span style="font-weight: normal;">
                            <?php echo !empty($bill['date']) ? date('d-M-Y', strtotime($bill['date'])) : ''; ?>
                        </span>
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td class="label">Mobile : </td>
                    <td><?php echo html_escape($bill['mobileno']); ?></td>
                    <td class="label">
                        Bill No : 
                        <span style="font-weight: normal;">
                            <?php echo html_escape($bill['bill_no']); ?>
                        </span>
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td class="label">Medimine ID : </td>
                    <td><?php echo !empty($medimine_id) ? html_escape($medimine_id) : 'N/A'; ?></td>
                    <td class="label">
                        Age : 
                        <span style="font-weight: normal;">
                            <?php echo !empty($formatted_age) ? html_escape($formatted_age) : 'N/A'; ?>
                        </span>
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td class="label">Gender : </td>
                    <td><?php echo !empty($bill['gender']) ? html_escape($bill['gender']) : 'N/A'; ?></td>
                    <td class="label">
                        Referred By : 
                        <span style="font-weight: normal;">
                            <?php echo html_escape($doctor_name); ?>
                        </span>
                    </td>
                    <td></td>
                </tr>
                <?php if (!empty($bill['patient_unique_id'])): ?>
                <tr>
                    <td class="label">Patient ID : </td>
                    <td colspan="3"><?php echo html_escape($bill['patient_unique_id']); ?></td>
                </tr>
                <?php endif; ?>
            </table>

            <!-- Tests/Items Table with repeating header -->
            <table class="test-table">
                <thead>
                    <tr>
                        <th width="8%" style="font-size: 12px;">SL</th>
                        <th style="font-size: 12px;">Bill Particulars</th>
                        <th width="20%" class="text-right" style="font-size: 12px;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sl = 1;
                    $item_count = 0;
                    $current_page = 1;
                    
                    foreach ($items as $item):
                        $item_count++;
                        
                        // Check if we need a page break
                        if ($item_count > $items_per_page && $current_page < $total_pages) {
                            echo '</tbody></table></div></div>'; // Close current table and page
                            
                            // Start new page
                            echo '<div class="page">';
                            echo '<div class="receipt">';
                            
                            // Repeat header on new page
                            echo '<table class="test-table">';
                            echo '<thead>';
                            echo '<tr>';
                            echo '<th width="8%">SL</th>';
                            echo '<th>Bill Particulars</th>';
                            echo '<th width="20%" class="text-right">Amount</th>';
                            echo '</tr>';
                            echo '</thead>';
                            echo '<tbody>';
                            
                            $item_count = 1;
                            $current_page++;
                        }
                    ?>
                        <tr>
                            <td class="text-left"><?php echo $sl++; ?></td>
                            <td>
                                <?php echo html_escape(isset($item['charge_name']) ? $item['charge_name'] : $item['item_name']); ?>
                                <?php if (isset($item['charge_source']) && $item['charge_source'] === 'TCDC'): ?>
                                    <span style="float: right;">TCDC</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-right"><?php echo amountFormat($item['amount']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Summary Section -->
            <div class="summary-wrap">
                <!-- Status Stamp with amount in same row -->
                <div class="status-panel <?php echo $due_amount > 0 ? 'status-due' : 'status-paid'; ?>" style="margin-top: 150px; margin-left: 50px;">
                    <div class="status-row">
                        <span class="status-text">
                            <?php echo $due_amount > 0 ? 'DUE -' : 'PAID'; ?> 
                        </span>

                        <?php if ($due_amount > 0): ?>
                            <span class="status-amount">
                                <?php echo floatval(amountFormat($due_amount)); ?>৳
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <table class="amount-summary">
                    <tr>
                        <td class="label">Subtotal</td>
                        <td><?php echo amountFormat($subtotal); ?> ৳</td>
                    </tr>
                    
                    <!-- Discount Section -->
                    <?php if ($discount_amount > 0 || $discount_value > 0): ?>
                    <tr>
                        <td class="label">Discount</td>
                        <td>
                            <?php
                            $formatted_discount = rtrim(rtrim(number_format($discount_value, 2), '0'), '.');
                            if ($discount_type === 'percent') {
                                echo $formatted_discount . '%';
                            } elseif ($discount_type === 'fixed') {
                                echo $formatted_discount . ' ৳';
                            } else {
                                echo $formatted_discount;
                            }
                            ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    
                    <!-- COUPON DISCOUNT SECTION -->
                    <?php if ($has_coupon): ?>
                    <tr style="background: #f0f8ff;">
                        <td class="label" style="color: #4a90d9;">
                            <i class="fa fa-ticket"></i> Coupon
                        </td>
                        <td>
                            <div class="coupon-display">
                                <span class="coupon-label">Code:</span>
                                <span class="coupon-code"><?php echo html_escape($coupon_code); ?></span>
                                <span class="coupon-label"> | </span>
                                <span class="coupon-discount">- <?php echo amountFormat($coupon_discount); ?> ৳</span>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                    
                    <!-- Additional Discount / Round Off Section -->
                    <?php if ($additional_discount > 0): ?>
                    <tr>
                        <td class="label">Round Off</td>
                        <td><?php echo amountFormat($additional_discount); ?> ৳</td>
                    </tr>
                    <?php endif; ?>
                    
                    <?php if ($total_tax > 0): ?>
                    <tr>
                        <td class="label">Tax</td>
                        <td><?php echo amountFormat($total_tax); ?> ৳</td>
                    </tr>
                    <?php endif; ?>
                    
                    <?php if ($round_off != 0): ?>
                    <tr>
                        <td class="label">Round Off</td>
                        <td><?php echo amountFormat($round_off); ?> ৳</td>
                    </tr>
                    <?php endif; ?>
                    
                    <tr>
                        <td class="label"><strong>Grand Total</strong></td>
                        <td><strong><?php echo amountFormat($grand_total); ?> ৳</strong></td>
                    </tr>
                    
                    <tr>
                        <td class="label">Paid</td>
                        <td><?php echo amountFormat($paid_amount); ?> ৳</td>
                    </tr>
                    
                    <?php if ($due_amount > 0): ?>
                    <tr>
                        <td class="label"><strong>Due</strong></td>
                        <td><strong><?php echo amountFormat($due_amount); ?> ৳</strong></td>
                    </tr>
                    <?php endif; ?>
                    
                    <tr>
                        <td class="label"><strong>Payment Mode</strong></td>
                        <td><strong><?php echo html_escape($payment_mode); ?></strong></td>
                    </tr>
                </table>
            </div>

            <!-- Amount in words -->
            <div class="words-row">
                In words : <?php echo $amount_in_words; ?>
            </div>
            
            <!-- Coupon info if applied (additional line) -->
            <?php if ($has_coupon): ?>
            <div class="words-row" style="font-size: 8px; color: #4a90d9; border-top: 1px dashed #4a90d9; padding-top: 3px;">
                <i class="fa fa-ticket"></i> Coupon Applied: <strong><?php echo html_escape($coupon_code); ?></strong> 
                (Discount: <?php echo amountFormat($coupon_discount); ?> ৳)
            </div>
            <?php endif; ?>

            <!-- Signatures - Now absolutely positioned at bottom -->
            <div class="signatures">
                <div>
                    <span><strong>Prepared By:</strong> <?php echo html_escape($bill['generated_by']); ?></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>