<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rx_Print_#<?= $presc['id'] ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        /* A4 Page Setup */
        @page {
            size: A4;
            margin: 0;
        }
        body { 
            background-color: #f1f1f1; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact;
        }

        .prescription-wrap {
            background: #fff;
            width: 210mm; 
            min-height: 297mm; 
            margin: 20px auto;
            padding: 12mm 15mm; 
            position: relative;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }

        /* Header Styles */
        .header-top-border { 
            border-bottom: 2px solid #004085; 
            padding-bottom: 15px; 
            margin-bottom: 15px; 
        }
        .center-name {
            color: #004085; 
            font-size: 20px; 
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        .doctor-name { 
            font-size: 20px; 
            font-weight: bold; 
            color: #004085; 
            margin-bottom: 2px;
        }
        
        /* Patient Section */
        .patient-info-box {
            border: 1.5px solid #004085;
            padding: 10px 15px;
            margin-bottom: 15px;
            font-size: 13px;
        }
        .info-group {
            display: flex;
            align-items: baseline;
            margin-bottom: 3px;
        }
        .info-label { 
            font-weight: bold; 
            color: #333;
            margin-right: 5px;
        }
        .info-value { 
            flex-grow: 1;
            border-bottom: 1px dotted #ccc; 
            color: #000;
            font-weight: 600;
        }

        /* Main Body Layout */
        .rx-container { 
            display: flex; 
            flex: 1; /* This pushes the footer to the bottom */
        }
        .sidebar { 
            width: 30%; 
            border-right: 2px solid #004085; 
            padding-right: 15px; 
        }
        .main-content { 
            width: 70%; 
            padding-left: 20px; 
        }

        .rx-symbol { 
            font-size: 50px; 
            font-weight: bold; 
            font-family: "Georgia", serif; 
            color: #004085; 
            line-height: 1;
            margin-bottom: 10px;
            display: block; 
        }
        
        .section-title { 
            font-weight: bold; 
            background: #ebf1f8 !important; 
            padding: 4px 10px; 
            font-size: 13px; 
            margin-top: 15px; 
            display: block; 
            color: #004085; 
            border-left: 4px solid #004085;
        }
        
        .data-list { list-style: none; padding-left: 5px; font-size: 13px; margin-top: 8px; }
        .data-list li { margin-bottom: 4px; position: relative; padding-left: 15px; }
        .data-list li::before { content: "•"; position: absolute; left: 0; color: #004085; }

        .medicine-table {
            width: 100%;
            font-size: 14px;
        }
        .medicine-table th {
            border-bottom: 2px solid #333;
            padding: 8px 0;
        }
        .medicine-table td {
            padding: 10px 0;
            vertical-align: top;
            border-bottom: 1px solid #eee;
        }

        .footer-pad { 
            margin-top: 20px;
            border-top: 2px solid #004085; 
            padding-top: 10px; 
            font-size: 11px; 
            text-align: center; 
            color: #444; 
        }

        /* Print Overrides */
        @media print {
            .no-print { display: none; }
            body { background: #fff; }
            .prescription-wrap { 
                margin: 0; 
                box-shadow: none; 
                width: 100%;
                height: 297mm;
            }
            .rx-container {
                page-break-inside: auto;
            }
        }
    </style>
</head>
<body>

<div class="container no-print mt-3 text-center">
    <button onclick="window.print()" class="btn btn-primary px-5 shadow-sm">
        Print Prescription
    </button>
    <a href="<?= base_url('Prescription_controll/generate_prescription') ?>" class="btn btn-outline-dark ms-2">Back to Dashboard</a>
</div>

<div class="prescription-wrap">
    
    <!-- HEADER START -->
    <div class="header-top-border">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="center-name">Medimine Diagnostic & Consultation Center</h2>
            </div>
        </div>
        <div class="row align-items-end mt-2">
            <!-- Left Side: Doctor Info -->
            <div class="col-7">
                <div class="doctor-name">Dr. <?= $staff['name'] ?> <?= $staff['surname'] ?></div>
                <div class="fw-bold text-dark" style="font-size: 14px;"><?= $staff['qualification'] ?></div>
                <div class="text-muted" style="font-size: 13px;">
                    <?= $staff['department_name'] ?> <?= !empty($staff['specialization']) ? ' | ' . $staff['specialization'] : '' ?>
                </div>
                <div class="fw-bold small">Reg No: <?= $staff['employee_id'] ?></div>
            </div>
            <!-- Right Side: Address Info -->
            <div class="col-5 text-end" style="font-size: 13px; line-height: 1.4;">
                <div class="fw-bold">আরশিনগর মোড়, বসিলা ব্রিজ সংলগ্ন, ঢাকা-১৩১২</div>
                <div>Hotline: 01984600800</div>
                <div>Email: mediminebd@gmail.com</div>
                <div class="fst-italic text-muted">Prescription Id#: <?= $presc['id'] ?></div>
            </div>
        </div>
    </div>
    <!-- HEADER END -->

    <!-- PATIENT INFO START -->
    <div class="patient-info-box">
        <div class="row">
            <div class="col-4">
                <div class="info-group">
                    <span class="info-label">Name:</span> 
                    <span class="info-value"><?= strtoupper($presc['patient_name']) ?></span>
                </div>
            </div>
            <div class="col-2">
                <div class="info-group">
                    <span class="info-label">Age:</span> 
                    <span class="info-value"><?php 
                $age_string = "";
                if (!empty($presc['age']) && $presc['age'] > 0) {
                    $age_string .= $presc['age'] . "Y ";
                }
                if (!empty($presc['month']) && $presc['month'] > 0) {
                    $age_string .= $presc['month'] . "M ";
                }
                if (!empty($presc['day']) && $presc['day'] > 0) {
                    $age_string .= $presc['day'] . "D";
                }
                
                echo trim($age_string) ?: "0D"; 
            ?></span>
                </div>
            </div>
            <div class="col-3">
                <div class="info-group">
                    <span class="info-label">Gender:</span> 
                    <span class="info-value"><?= $presc['gender'] ?></span>
                </div>
            </div>
            <div class="col-3 text-end">
                <div class="info-group">
                    <span class="info-label">Date:</span> 
                    <span class="info-value"><?= date("d-M-Y", strtotime($presc['prescription_date'])) ?></span>
                </div>
            </div>
        </div>
        <div class="row mt-1">
            <div class="col-4">
                <div class="info-group">
                    <span class="info-label">Medimine ID:</span> 
                    <span class="info-value"><?= $presc['medimine_id'] ?></span>
                </div>
            </div>
            <div class="col-2">
                <div class="info-group">
                    <span class="info-label">W:</span> 
                    <span class="info-value"><?= !empty($health['weight']) ? $health['weight'].' kg' : '____' ?></span>
                </div>
            </div>
            <div class="col-4 text-end">
                <div class="info-group">
                    <span class="info-label">Mobile: <?= $presc['mobileno'] ?></span> 
                    <span class="info-value"></span>
                </div>
            </div>
        </div>
    </div>
    <!-- PATIENT INFO END -->

    <!-- RX CONTENT START -->
    <div class="rx-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <span class="section-title">C/C (Complaints)</span>
            <ul class="data-list">
                <?php if(!empty($symptoms)): foreach($symptoms as $s): ?>
                    <li><?= htmlspecialchars($s['symptoms']) ?></li>
                <?php endforeach; else: echo "<li>None</li>"; endif; ?>
            </ul>

        <span class="section-title">Current Medicines</span>
<ul class="data-list">
    <?php if(!empty($curr_meds)): ?>
        <?php foreach($curr_meds as $cm): ?>
            <!-- Note: We use $cm['name'] because your SQL query selects the 'name' column -->
            <li><?= htmlspecialchars($cm['name']) ?></li>
        <?php endforeach; ?>
    <?php else: ?>
        <li>None</li>
    <?php endif; ?>
</ul>

            <span class="section-title">O/E (Examination)</span>
            <ul class="data-list">
                <?php if(!empty($oe)): ?>
                    <?php if(!empty($oe['bp'])) echo "<li>BP: ".$oe['bp']." mmHg</li>"; ?>
                    <?php if(!empty($oe['puls'])) echo "<li>Pulse: ".$oe['puls']." bpm</li>"; ?>
                    <?php if(!empty($oe['temperature'])) echo "<li>Temp: ".$oe['temperature']." °F</li>"; ?>

                     <?php if(!empty($oe['  heart'])) echo "<li>Heart: ".$oe['   heart']." </li>"; ?>
                      <?php if(!empty($oe['anemia'])) echo "<li>Anemia: ".$oe['anemia']." </li>"; ?>
                       <?php if(!empty($oe['jaundice'])) echo "<li>Jaundice: ".$oe['jaundice']." </li>"; ?>

                       <?php if(!empty($oe['sugar'])) echo "<li>Sugar: ".$oe['sugar']." </li>"; ?>

                       <?php if(!empty($oe['other'])) echo "<li>Other: ".$oe['other']." </li>"; ?>

                    <?php if(!empty($oe['examination'])) echo "<li>".htmlspecialchars($oe['examination'])."</li>"; ?>
                <?php else: echo "<li>None recorded</li>"; endif; ?>
            </ul>

            <span class="section-title">Investigations</span>
            <ul class="data-list">
                <?php if(!empty($tests)): foreach($tests as $t): ?>
                    <li class="fw-bold"><?= htmlspecialchars($t['test_name']) ?></li>
                <?php endforeach; else: echo "<li>None</li>"; endif; ?>
            </ul>
        </div>

       <div class="main-content">
    <span class="rx-symbol">R<sub>x</sub></span>
    
    <table class="medicine-table">
        <thead>
            <tr>
                <th width="50%">Medicine Name</th>
                <th width="30%" class="text-center">Dosage</th>
                <th width="20%" class="text-end">Duration</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $has_first_visit = false;
            if(!empty($medicines)): 
                foreach($medicines as $m): 
                    // Only show medicines where type is 'first_visit'
                    if($m['type'] == 'first_visit'): 
                        $has_first_visit = true;
            ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?= $m['medicine_type'] ?>. <?= $m['medicine_name'] ?> <small class="text-muted"><?= $m['medicine_strength'] ?></small></div>
                            
                        </td>
                        <td class="text-center">
                            <div class="fw-bold"><?= $m['morning'] ?> - <?= $m['afternoon'] ?> - <?= $m['evening'] ?> - <?= $m['night'] ?></div>
                            <div class="small fst-italic" style="color: #555;"><?= !empty($m['remark']) ? '➔ ' . $m['remark'] : '' ?></div>
                        </td>
                        <td class="text-end"><?= $m['duration'] ?></td>
                    </tr>
            <?php 
                    endif; 
                endforeach; 
            endif; 

            if(!$has_first_visit): ?>
                <tr><td colspan="3" class="text-center py-4">No first visit medicines prescribed</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Advice / Notes section remains the same -->
    <?php if(!empty($presc['notes'])): ?>
    <div class="mt-4 p-3" style="border-top: 1px dashed #004085; background: #fafafa;">
        <h6 class="fw-bold mb-1" style="font-size: 13px;">Advice / Notes:</h6>
        <div class="small" style="line-height: 1.5;"><?= nl2br(htmlspecialchars($presc['notes'])) ?></div>
    </div>
    <?php endif; ?>
</div>
</div>
    <!-- RX CONTENT END -->

    <!-- FOOTER START -->
    <div class="footer-pad">
        <div class="row align-items-center">
            <div class="col-12">
                <p class="mb-1">This is a digitally generated prescription by <strong>Medimine Center</strong>.</p>
                <p class="mb-0 fw-bold">Please bring this prescription on your next visit.</p>
            </div>
        </div>
    </div>
    <!-- FOOTER END -->
</div>

</body>
</html>