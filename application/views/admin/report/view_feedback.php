<?php
if (empty($fb)) {
    die("Record not found or data variable 'fb' is empty.");
}

if (!function_exists('isChecked')) {
    function isChecked($dbValue, $currentValue) {
        return (trim((string)$dbValue) === (string)$currentValue) ? 'checked' : '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedback Report - <?= htmlspecialchars($fb['patient_name']) ?></title>
    <style>
        :root { --teal: #008080; --border: #000; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; font-size: 13px; }
        .container { max-width: 950px; margin: 20px auto; background: #fff; padding: 25px; border: 1px solid #999; }
        h5 { text-align: center; margin-top: 0; border-bottom: 2px solid #000; padding-bottom: 10px; text-transform: uppercase; }
        
        .section-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .section-table td { border: 1px solid #000; padding: 8px; vertical-align: top; width: 25%; }
        
        label { font-weight: bold; display: block; margin-bottom: 5px; }
        
        /* Square Checkbox Styling */
        .check-container { display: block; margin-bottom: 5px; position: relative; padding-left: 22px; font-weight: normal; }
        .check-container input { position: absolute; opacity: 0; cursor: default; height: 0; width: 0; }
        .checkmark { position: absolute; top: 0; left: 0; height: 16px; width: 16px; background-color: #fff; border: 1px solid #000; }
        .check-container input:checked ~ .checkmark { background-color: #000; }
        .checkmark:after { content: "✔"; position: absolute; display: none; color: white; font-size: 12px; left: 2px; top: -1px; }
        .check-container input:checked ~ .checkmark:after { display: block; }

        .rating-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .rating-table th, .rating-table td { border: 1px solid #000; padding: 8px; text-align: center; }
        .text-left { text-align: left; }

        .textarea-group { margin-bottom: 10px; border-bottom: 1px solid #000; padding-bottom: 5px; }
        .val-text { display: block; padding: 5px 0; min-height: 20px; color: #333; }
        
        input[type="text"] { border: none; outline: none; width: 95%; background: transparent; font-weight: bold; color: #000; }
        
        @media print { 
            .no-print { display: none; } 
            .container { border: none; margin: 0; padding: 0; width: 100%; max-width: 100%; } 
            body { background: #fff; }
        }
    </style>
</head>
<body>
<!--
<div class="no-print" style="text-align:center; margin-top: 20px;">
    <button onclick="window.print()" style="padding:10px 20px; cursor:pointer; background: var(--teal); color: #fff; border:none; font-weight:bold;">PRINT REPORT</button>
</div>-->

<div class="container" style="margin-top:25px;">
    <h5>PATIENT FEEDBACK REPORT (VIEW)</h5>
    
    <table class="section-table">
        <tr>
            <td colspan="2">
                <label>Patient Name:</label>
                <input type="text" value="<?= htmlspecialchars($fb['patient_name']) ?>" readonly>
            </td>
            <td><label>Date:</label><input type="text" value="<?= htmlspecialchars($fb['visit_date']) ?>" readonly></td>
            <td><label>Token/Visit ID:</label><input type="text" value="<?= htmlspecialchars($fb['visit_id']) ?>" readonly></td>
        </tr>
        <tr>
            <td><label>Department:</label><input type="text" value="<?= htmlspecialchars($fb['department']) ?>" readonly></td>
            <td>
                <label>Doctor:</label>
                <input type="text" value="<?= htmlspecialchars($fb['doctor_name']) ?>" readonly>
            </td>
            <td>
                <label>Gender:</label>
                <label class="check-container">Male <input type="checkbox" disabled <?= isChecked($fb['gender'], 'Male') ?>> <span class="checkmark"></span></label>
                <label class="check-container">Female <input type="checkbox" disabled <?= isChecked($fb['gender'], 'Female') ?>> <span class="checkmark"></span></label>
            </td>
            <td><label>Contact:</label><input type="text" value="<?= htmlspecialchars($fb['contact'] ?? 'N/A') ?>" readonly></td>
        </tr>
        <tr>
            <td>
                <label>Channel:</label>
                <label class="check-container">Walk-in <input type="checkbox" disabled <?= isChecked($fb['channel'], 'Walk-in') ?>> <span class="checkmark"></span></label>
                <label class="check-container">Phone <input type="checkbox" disabled <?= isChecked($fb['channel'], 'Phone') ?>> <span class="checkmark"></span></label>
                <label class="check-container">Online <input type="checkbox" disabled <?= isChecked($fb['channel'], 'Online') ?>> <span class="checkmark"></span></label>
            </td>
            <td>
                <label>Wait Time:</label>
                <label class="check-container">&lt;10 min <input type="checkbox" disabled <?= isChecked($fb['wait_time'], '<10') ?>> <span class="checkmark"></span></label>
                <label class="check-container">10-30 min <input type="checkbox" disabled <?= isChecked($fb['wait_time'], '10-30') ?>> <span class="checkmark"></span></label>
                <label class="check-container">&gt;60 min <input type="checkbox" disabled <?= isChecked($fb['wait_time'], '>60') ?>> <span class="checkmark"></span></label>
            </td>
            <td>
                <label>Time with Doctor:</label>
                <label class="check-container">&lt;5 min <input type="checkbox" disabled <?= isChecked($fb['time_with_doctor'], '<5') ?>> <span class="checkmark"></span></label>
                <label class="check-container">5-15 min <input type="checkbox" disabled <?= isChecked($fb['time_with_doctor'], '5-15') ?>> <span class="checkmark"></span></label>
                <label class="check-container">&gt;20 min <input type="checkbox" disabled <?= isChecked($fb['time_with_doctor'], '>20') ?>> <span class="checkmark"></span></label>
            </td>
            <td>
                <label>Age Group:</label>
                <label class="check-container">&lt;18 <input type="checkbox" disabled <?= isChecked($fb['age_group'], '<18') ?>> <span class="checkmark"></span></label>
                <label class="check-container">18-45 <input type="checkbox" disabled <?= isChecked($fb['age_group'], '18-45') ?>> <span class="checkmark"></span></label>
                <label class="check-container">45+ <input type="checkbox" disabled <?= isChecked($fb['age_group'], '45+') ?>> <span class="checkmark"></span></label>
            </td>
        </tr>
    </table>

    <table class="rating-table">
        <thead>
            <tr>
                <th class="text-left">Criteria</th>
                <th>Excellent (5)</th><th>Good (4)</th><th>Average (3)</th><th>Poor (2)</th><th>Very Poor (1)</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $fields = [
                'rating_respect' => '1) Doctor was respectful & well-behaved',
                'rating_explanation' => '2) Doctor explained disease clearly',
                'rating_investigation' => '3) Doctor justified investigations',
                'rating_listening' => '4) Doctor listened to your concerns',
                'overall_satisfaction' => '5) Overall satisfaction'
            ];
            foreach($fields as $name => $label): ?>
            <tr>
                <td class="text-left"><?= $label ?></td>
                <?php for($i=5; $i>=1; $i--): ?>
                    <td><label class="check-container"><input type="checkbox" disabled <?= isChecked($fb[$name], $i) ?>> <span class="checkmark"></span></label></td>
                <?php endfor; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="border:1px solid #000; padding:10px; margin-bottom:20px;">
        <p>6) Was any unnecessary test suggested? &nbsp; 
            <label style="display:inline-block;" class="check-container">Yes <input type="checkbox" disabled <?= isChecked($fb['unnecessary_test'], 'Yes') ?>> <span class="checkmark"></span></label> &nbsp;
            <label style="display:inline-block;" class="check-container">No <input type="checkbox" disabled <?= isChecked($fb['unnecessary_test'], 'No') ?>> <span class="checkmark"></span></label>
        </p>
        <p>7) Would you recommend this doctor to others? &nbsp; 
            <label style="display:inline-block;" class="check-container">Yes <input type="checkbox" disabled <?= isChecked($fb['recommend_doctor'], 'Yes') ?>> <span class="checkmark"></span></label> &nbsp;
            <label style="display:inline-block;" class="check-container">No <input type="checkbox" disabled <?= isChecked($fb['recommend_doctor'], 'No') ?>> <span class="checkmark"></span></label>
        </p>
    </div>

    <div class="textarea-group">
        <label>What went well?</label>
        <div class="val-text"><?= nl2br(htmlspecialchars($fb['comments_well'] ?? '')) ?></div>
    </div>
    <div class="textarea-group">
        <label>What to improve?</label>
        <div class="val-text"><?= nl2br(htmlspecialchars($fb['comments_improve'] ?? '')) ?></div>
    </div>
    <div class="textarea-group">
        <label>Any complaints?</label>
        <div class="val-text"><?= nl2br(htmlspecialchars($fb['complaints'] ?? '')) ?></div>
    </div>

    <div style="display: flex; justify-content: space-between; margin-top: 30px;">
        <div style="width: 45%; border-top: 1px solid #000; padding-top: 5px;">
            <label>Collector (Staff):</label>
            <div class="val-text"><strong><?= htmlspecialchars($fb['collector_staff'] ?? 'N/A') ?></strong></div>
        </div>
        <div style="width: 45%; border-top: 1px solid #000; padding-top: 5px;">
            <label>Patient Signature/Name:</label>
            <div class="val-text"><strong><?= htmlspecialchars($fb['signature_name'] ?? 'N/A') ?></strong></div>
        </div>
    </div>
</div>

</body>
</html>