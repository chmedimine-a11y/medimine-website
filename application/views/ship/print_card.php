<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.maateen.me/kalpurush/font.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #0099cc;
            --light-bg: #f2f7f9;
            --border-color: #d1e5ed;
        }

        * { 
            box-sizing: border-box; 
            margin: 0;
            padding: 0;
        }

        body {
            background-color: white;
            font-family: 'Kalpurush', 'Segoe UI', Arial, sans-serif;
            padding: 0;
            margin: 0;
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
        }

        /* Header Section with Patient Info */
        .patient-header {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-blue);
        }

        .patient-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            font-size: 13px;
        }

        .info-item {
            margin-bottom: 5px;
        }

        .info-label {
            font-weight: bold;
            color: #00567a;
        }

        /* Print Action Buttons - Only visible on screen */
        .print-actions {
            max-width: 297mm;
            margin: 10px auto;
            text-align: center;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        @media print {
            .print-actions {
                display: none !important;
            }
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
        }

        .btn-back {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Table Structure & Colors */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            page-break-inside: auto;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        th {
            background-color: var(--primary-blue);
            color: white;
            font-weight: normal;
            font-size: 14px;
            padding: 12px 5px;
            border: 1px solid #fff;
            text-align: center;
            -webkit-print-color-adjust: exact;
        }

        td {
            border: 1px solid var(--border-color);
            vertical-align: top;
            padding: 8px;
            height: 52px; /* Fixed height for A4 layout consistency */
        }

        tr:nth-child(even) td { 
            background-color: var(--light-bg);
            -webkit-print-color-adjust: exact;
        }

        /* Column Widths */
        .month-col { width: 8%; text-align: center; vertical-align: middle; font-weight: bold; color: #00567a; font-size: 14px; }
        .stats-col { width: 14%; font-size: 11px; color: #555; }
        .content-col { width: 35%; }
        .sig-col { width: 8%; text-align: center; font-size: 11px; }

        .stats-item {
            border-bottom: 1px dashed #bbb;
            margin-bottom: 3px;
            display: flex;
            justify-content: space-between;
        }

        .medical-content {
            font-size: 13px;
            line-height: 1.3;
        }

        .label-bold { font-weight: 600; color: #000; }

        /* Print Guardrails */
        @media print {
            @page { 
                size: landscape; 
                margin: 0; 
            }
            body { 
                background: none; 
                padding: 0; 
                margin: 0;
                width: 100%;
            }
            .page { 
                margin: 0; 
                box-shadow: none; 
                width: 100%; 
                padding: 10mm; 
                min-height: auto;
            }
            .patient-header {
                margin-bottom: 5mm;
            }
            /* Force background colors to show in print */
            th, tr:nth-child(even) td { 
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }

        /* Footer for print */
        .print-footer {
            margin-top: 20px;
            text-align: center;
            font-size: 11px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <!-- Print Action Buttons (only on screen) -->
    <div class="print-actions">
        <button onclick="window.print()" class="btn-print">
            <i class="bi bi-printer"></i> Print Now
        </button>
        <button onclick="window.history.back()" class="btn-back">
            <i class="bi bi-arrow-left"></i> Back
        </button>
    </div>

    <div class="page">
        <!-- Patient Information Header -->
        <div class="patient-header">
            <h3 style="color: var(--primary-blue); margin-bottom: 10px; text-align: center;">
                School Health Insurance Program (SHIP) - Health Card
            </h3>
            <div class="patient-info">
                <div class="info-item">
                    <span class="info-label">ছাত্র/ছাত্রীর নাম:</span> 
                    <?php echo htmlspecialchars($patient['patient_name'] ?? 'N/A'); ?>
                </div>
                <div class="info-item">
                    <span class="info-label">পিতার নাম:</span> 
                    <?php echo htmlspecialchars($patient['father_name'] ?? 'N/A'); ?>
                </div>
                <div class="info-item">
                    <span class="info-label">মাতার নাম:</span> 
                    <?php echo htmlspecialchars($patient['mother_name'] ?? 'N/A'); ?>
                </div>
                <div class="info-item">
                    <span class="info-label">মেডিমিন আইডি:</span> 
                    <?php echo htmlspecialchars($patient['medimine_id'] ?? 'N/A'); ?>
                </div>
                <div class="info-item">
                    <span class="info-label">শিক্ষা প্রতিষ্ঠান:</span> 
                    <?php echo htmlspecialchars($patient['institute_name'] ?? 'N/A'); ?>
                </div>
                <div class="info-item">
                    <span class="info-label">শ্রেণী:</span> 
                    <?php echo htmlspecialchars($patient['class'] ?? 'N/A'); ?>
                </div>
                <div class="info-item">
                    <span class="info-label">রোল নং:</span> 
                    <?php echo htmlspecialchars($patient['roll'] ?? 'N/A'); ?>
                </div>
                <div class="info-item">
                    <span class="info-label">লিঙ্গ:</span> 
                    <?php echo htmlspecialchars($patient['gender'] ?? 'N/A'); ?>
                </div>
                <div class="info-item">
                    <span class="info-label">বয়স:</span> 
                    <?php echo htmlspecialchars($patient['age'] ?? 'N/A'); ?>
                </div>
                <div class="info-item">
                    <span class="info-label">রক্তের গ্রুপ:</span> 
                    <?php echo htmlspecialchars($patient['blood_group'] ?? 'N/A'); ?>
                </div>
                <div class="info-item">
                    <span class="info-label">মোবাইল:</span> 
                    <?php echo htmlspecialchars($patient['guardian_mobile'] ?? 'N/A'); ?>
                </div>
                <div class="info-item">
                    <span class="info-label">ঠিকানা:</span> 
                    <?php echo htmlspecialchars($patient['present_address'] ?? $patient['address'] ?? 'N/A'); ?>
                </div>
            </div>
        </div>

        <?php
        // Data processing for the table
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

        <!-- Medical Log Table -->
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
                            <?php if($first && !empty($first['doctor_name'])): ?>
                                <div style="margin-top:10px; border-top:1px solid #333; padding-top:2px;">
                                    <?= htmlspecialchars($first['doctor_name']) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Print Footer -->
        <div class="print-footer">
            Generated on: <?php echo date('d/m/Y H:i:s'); ?> | SHIP Health Card
        </div>
    </div>

    <script>
        // Auto-print when page loads (optional)
        window.onload = function() {
            // Optional: Auto-print after 1 second
            // setTimeout(function() {
            //     window.print();
            // }, 1000);
        };

        // Close window after printing (optional)
        window.onafterprint = function() {
            // Optional: Close the print window after printing
            // window.close();
        };
    </script>
</body>
</html>