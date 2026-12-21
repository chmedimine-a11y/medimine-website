<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Log Table Only</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.maateen.me/kalpurush/font.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #0099cc;
            --light-bg: #f2f7f9;
            --border-color: #d1e5ed;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 20px;
            background-color: #f5f7fa;
            font-family: 'Kalpurush', 'Segoe UI', Arial, sans-serif;
        }

        /* Container for the table - Matches A4 Landscape */
        .page {
            width: 297mm;
            min-height: 210mm;
            padding: 5mm;
            margin: 0 auto;
            background: white;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* Patient Info Box - Top Right - Screen Only */
        .patient-info-box {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid var(--primary-blue);
            border-radius: 5px;
            padding: 10px;
            width: 250px;
            font-size: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 100;
        }

        .patient-info-box h4 {
            margin: 0 0 8px 0;
            color: var(--primary-blue);
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            font-size: 13px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .info-label {
            font-weight: bold;
            color: #555;
            min-width: 80px;
        }

        .info-value {
            color: #000;
            text-align: right;
            flex: 1;
        }

        /* Hide patient info in print */
        @media print {
            .patient-info-box {
                display: none !important;
            }
        }

        .action-buttons {
            max-width: 297mm;
            margin: 0 auto 10px auto;
            display: flex;
            gap: 10px;
        }

        .btn-print {
            background-color: var(--primary-blue);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-print:hover {
            background-color: #0077aa;
        }

        /* Table Structure & Colors - Optimized for A4 Landscape */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 14px;
            margin-top: 10px;
        }

        th {
            background-color: var(--primary-blue);
            color: white;
            font-weight: normal;
            font-size: 14px;
            padding: 8px 4px;
            border: 1px solid #fff;
            text-align: center;
            height: 45px;
        }

        td {
            border: 1px solid var(--border-color);
            vertical-align: top;
            padding: 6px 4px;
            height: 45px;
            overflow: hidden;
            word-wrap: break-word;
        }

        tr:nth-child(even) td { background-color: var(--light-bg); }

        /* Column Widths - Adjusted for A4 */
        .month-col { 
            width: 7%;
            text-align: center; 
            vertical-align: middle; 
            font-weight: bold; 
            color: #00567a; 
            font-size: 12px; 
        }
        
        .stats-col { 
            width: 12%;
            font-size: 13px;
            color: #555; 
        }
        
        .content-col { 
            width: 36.5%;
            font-size: 13.5px;
        }
        
        .sig-col { 
            width: 7%;
            text-align: center; 
            font-size: 10px;
        }

        .stats-item {
            border-bottom: 1px dashed #bbb;
            margin-bottom: 2px;
            display: flex;
            justify-content: space-between;
            line-height: 1.2;
        }

        .medical-content {
            font-size: 12.5px;
            line-height: 1.2;
            max-height: 38px;
            overflow: hidden;
        }

        .label-bold { 
            font-weight: 600; 
            color: #000; 
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="action-buttons">
        <!-- Button to open print-only window -->
        <button onclick="openA4PrintWindow()" class="btn-print">
            <i class="bi bi-printer"></i> Print A4 Format
        </button>
        
        <!-- Optional: Keep direct print button as well -->
        <button onclick="window.print()" class="btn-print">
            <i class="bi bi-printer"></i> Print Current Page
        </button>
    </div>
 <div class="patient-info-box" style="margin-left: 250px; margin-top: 170px;">
            <h4>ছাত্র/ছাত্রীর তথ্য</h4>
            <div class="info-row">
                <span class="info-label">নাম:</span>
                <span class="info-value"><?php echo htmlspecialchars($patient['patient_name'] ?? 'N/A'); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">প্রতিষ্ঠান:</span>
                <span class="info-value"><?php echo htmlspecialchars($patient['institute_name'] ?? 'N/A'); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">শ্রেণী:</span>
                <span class="info-value"><?php echo htmlspecialchars($patient['class'] ?? 'N/A'); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">রোল:</span>
                <span class="info-value"><?php echo htmlspecialchars($patient['roll'] ?? 'N/A'); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">মেডিমিন আইডি:</span>
                <span class="info-value"><?php echo htmlspecialchars($patient['medimine_id'] ?? 'N/A'); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">ছাত্র/ছাত্রী আইডি:</span>
                <span class="info-value"><?php echo htmlspecialchars($patient['student_id'] ?? 'N/A'); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">জেন্ডার:</span>
                <span class="info-value"><?php echo htmlspecialchars($patient['gender'] ?? 'N/A'); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">বয়স:</span>
                <span class="info-value"><?php echo htmlspecialchars($patient['age'] ?? 'N/A'); ?></span>
            </div>
        </div>
    <div class="page">
        <!-- Patient Information Box (Top Right - Screen Only) -->
       

        <?php
        // Data processing
        $months_data = [];
        if(!empty($ship_data)) {
            foreach($ship_data as $record) {
                $month = $record['month'] ?? 'Unknown';
                $months_data[$month][] = $record;
            }
        }

        $bangla_months = [
            'January' => 'জানুয়ারি', 'February' => 'ফেব্রুয়ারি', 'March' => 'মার্চ',
            'April' => 'এপ্রিল', 'May' => 'মে', 'June' => 'জুন',
            'July' => 'জুলাই', 'August' => 'আগস্ট', 'September' => 'সেপ্টেম্বর',
            'October' => 'অক্টোবর', 'November' => 'নভেম্বর', 'December' => 'ডিসেম্বর'
        ];
        ?>

        <table>
            <thead>
                <tr>
                    <th class="month-col">মাস-তারিখ</th>
                    <th class="stats-col">শারীরিক পরিমাপ</th>
                    <th class="content-col">সমস্যাসমূহ (C/C) ও পরীক্ষা (O/E)</th>
                    <th class="content-col">চিকিৎসা ও পরামর্শ (Rx)</th>
                    <th class="sig-col">স্বাক্ষর</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($bangla_months as $eng_month => $bangla_month): ?>
                    <?php 
                        $records = $months_data[$eng_month] ?? []; 
                        $first = !empty($records) ? $records[0] : null;
                    ?>
                    <tr>
                        <td class="month-col"><?= $bangla_month ?></td>
                        
                        <td class="stats-col">
                            <div class="stats-item"><span>উচ্চতা:</span> <strong><?= ($first && !empty($first['height'])) ? $first['height'].' cm' : '-' ?></strong></div>
                            <div class="stats-item"><span>ওজন:</span> <strong><?= ($first && !empty($first['weight'])) ? $first['weight'].' kg' : '-' ?></strong></div>
                            <div class="stats-item"><span>বিএমআই:</span> 
                                <strong>
                                    <?php 
                                    if($first && !empty($first['height']) && !empty($first['weight'])) {
                                        $h = $first['height']/100;
                                        echo number_format($first['weight']/($h*$h), 1);
                                    } else { echo '-'; }
                                    ?>
                                </strong>
                            </div>
                        </td>

                        <td class="content-col">
                            <div class="medical-content">
                                <?php if(!empty($records)): ?>
                                    <?php 
                                        $cc = array_filter(array_column($records, 'cc'));
                                        $oe = array_filter(array_column($records, 'investigation'));
                                    ?>
                                    <span class="label-bold">C/C:</span> <?= htmlspecialchars(implode(', ', $cc)) ?><br>
                                    <span class="label-bold">O/E:</span> <?= htmlspecialchars(implode(', ', $oe)) ?>
                                <?php endif; ?>
                            </div>
                        </td>

                        <td class="content-col">
                            <div class="medical-content">
                                <?php if(!empty($records)): ?>
                                    <?php $rx = array_filter(array_column($records, 'treatment')); ?>
                                    <span class="label-bold">Rx:</span> <?= htmlspecialchars(implode(', ', $rx)) ?>
                                <?php endif; ?>
                            </div>
                        </td>

                        <td class="sig-col">
                           <!-- <?php if($first && !empty($first['doctor_name'])): ?>
                                <div style="margin-top:8px; border-top:1px solid #333; padding-top:1px; font-size: 10px;">
                                    <?= htmlspecialchars($first['doctor_name']) ?>
                                </div>
                            <?php endif; ?>-->
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
        function openA4PrintWindow() {
            // Get the entire page HTML with optimized styles for A4
            const pageHTML = document.querySelector('.page').outerHTML;
            
            // Create a new window
            const printWindow = window.open('', '_blank', 'width=1123,height=794'); // A4 dimensions in pixels at 96dpi
            
            // Write the A4-optimized HTML to the new window
            printWindow.document.write(`
                <!DOCTYPE html>
                <html lang="bn">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Medical Log - A4 Print</title>
                    <link href="https://fonts.maateen.me/kalpurush/font.css" rel="stylesheet">
                    <style>
                        /* A4 Landscape specific styles - exact fit */
                        @page {
                            size: landscape;
                            margin: 5mm; /* Minimal margins */
                        }
                        
                        * {
                            margin: 0;
                            padding: 0;
                            box-sizing: border-box;
                        }
                        
                        body {
                            font-family: 'Kalpurush', 'Segoe UI', Arial, sans-serif;
                            background: white;
                            padding: 0;
                            margin: 0;
                            width: 297mm; /* Exact A4 landscape width */
                            height: 210mm; /* Exact A4 landscape height */
                        }
                        
                        /* Container for the table - Exact A4 dimensions */
                        .page {
                            width: 297mm;
                            height: 210mm;
                            padding: 5mm;
                            margin: 0;
                            background: white;
                            page-break-inside: avoid;
                            overflow: hidden;
                            position: relative;
                        }
                        
                        /* Patient Info Box - Hidden in print */
                        .patient-info-box {
                            display: none !important;
                        }
                        
                        /* Table Structure & Colors - Exact fit for A4 */
                        table {
                            width: 100%;
                            border-collapse: collapse;
                            table-layout: fixed;
                            font-size: 14px;
                            height: 190mm;
                            margin-top: 0;
                        }
                        
                        th {
                            background-color: #0099cc !important;
                            color: white !important;
                            font-weight: normal;
                            font-size: 14px;
                            padding: 8px 4px;
                            border: 1px solid #fff;
                            text-align: center;
                            height: 45px;
                            -webkit-print-color-adjust: exact;
                            print-color-adjust: exact;
                        }
                        
                        td {
                            border: 1px solid #d1e5ed;
                            vertical-align: top;
                            padding: 6px 4px;
                            height: 45px;
                            overflow: hidden;
                            word-wrap: break-word;
                            page-break-inside: avoid;
                        }
                        
                        tr:nth-child(even) td {
                            background-color: #f2f7f9 !important;
                            -webkit-print-color-adjust: exact;
                            print-color-adjust: exact;
                        }
                        
                        /* Column Widths */
                        .month-col { 
                            width: 7%;
                            text-align: center;
                            vertical-align: middle;
                            font-weight: bold;
                            color: #00567a;
                            font-size: 12px;
                        }
                        
                        .stats-col { 
                            width: 12%;
                            font-size: 13px;
                            color: #555;
                        }
                        
                        .content-col { 
                            width: 36.5%;
                            font-size: 13.5px;
                        }
                        
                        .sig-col { 
                            width: 7%;
                            text-align: center;
                            font-size: 10px;
                        }
                        
                        .stats-item {
                            border-bottom: 1px dashed #bbb;
                            margin-bottom: 2px;
                            display: flex;
                            justify-content: space-between;
                            line-height: 1.2;
                        }
                        
                        .medical-content {
                            font-size: 12.5px;
                            line-height: 1.2;
                            max-height: 38px;
                            overflow: hidden;
                        }
                        
                        .label-bold { 
                            font-weight: 600;
                            color: #000;
                            font-size: 14px;
                        }
                        
                        /* Print controls - hidden during print */
                        .print-controls {
                            position: fixed;
                            top: 10px;
                            right: 10px;
                            z-index: 1000;
                            background: white;
                            padding: 10px;
                            border: 1px solid #ccc;
                            border-radius: 5px;
                            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                        }
                        
                        @media print {
                            .print-controls {
                                display: none !important;
                            }
                            
                            body {
                                margin: 0 !important;
                                padding: 0 !important;
                            }
                            
                            .page {
                                padding: 5mm !important;
                                margin: 0 !important;
                                box-shadow: none !important;
                            }
                            
                            /* Ensure colors print correctly */
                            th, tr:nth-child(even) td {
                                -webkit-print-color-adjust: exact !important;
                                color-adjust: exact !important;
                                print-color-adjust: exact !important;
                            }
                        }
                        
                        /* Ensure no page breaks within table rows */
                        tr {
                            page-break-inside: avoid;
                            page-break-after: auto;
                        }
                    </style>
                </head>
                <body>
                    <!-- Print controls (only visible on screen) -->
                    <div class="print-controls" style="display: none;">
                        <button onclick="window.print()" style="padding: 8px 16px; background: #0099cc; color: white; border: none; border-radius: 3px; cursor: pointer; margin-right: 5px;">
                            🖨️ Print
                        </button>
                        <button onclick="window.close()" style="padding: 8px 16px; background: #666; color: white; border: none; border-radius: 3px; cursor: pointer;">
                            ✖ Close
                        </button>
                    </div>
                    
                    <!-- The exact same table structure (patient info will be hidden) -->
                    ${pageHTML}
                    
                    <script>
                        // Show print controls after content loads
                        window.onload = function() {
                            document.querySelector('.print-controls').style.display = 'block';
                            
                            // Auto-print after 500ms
                            setTimeout(() => {
                                window.print();
                            }, 500);
                        };
                        
                        // Optional: Close window after printing
                        window.onafterprint = function() {
                            // Uncomment to auto-close
                            // setTimeout(() => window.close(), 1000);
                        };
                    <\/script>
                </body>
                </html>
            `);
            
            printWindow.document.close();
        }
    </script>
</body>
</html>