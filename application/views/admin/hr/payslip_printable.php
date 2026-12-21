<!DOCTYPE html>
<html>
<head>
    <title>Staff Salary Invoice</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; margin: 30px; background-color: #f9f9f9; }
        .invoice-card { background: #fff; border: 1px solid #ddd; padding: 30px; border-radius: 6px; max-width: 750px; margin: 0 auto; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .header-title { text-align: center; border-bottom: 2px solid #1e3799; padding-bottom: 12px; margin-bottom: 20px; }
        .table-data { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table-data th, .table-data td { border: 1px solid #ddd; padding: 10px 15px; text-align: left; }
        .table-data th { background-color: #1e3799; color: #fff; }
        .text-right { text-align: right; }
        .print-btn { display: block; width: 120px; margin: 0 auto 15px auto; padding: 10px; background: #27ae60; color: #fff; text-align: center; text-decoration: none; border-radius: 4px; font-weight: bold; }
        @media print { .print-btn { display: none; } body { background-color: #fff; } .invoice-card { border: none; box-shadow: none; } }
    </style>
</head>
<body>

<a href="#" onclick="window.print();" class="print-btn">Print Invoice</a>

<div class="invoice-card">
    <div class="header-title">
        <h2 style="margin:0; color:#1e3799;">Salary Calculation Invoice</h2>
        <p style="margin:5px 0 0 0;"><strong>Period:</strong> <?php echo $month_info['Month'] . ' ' . $month_info['year']; ?> (<?php echo $month_info['from_date']; ?> to <?php echo $month_info['to_date']; ?>)</p>
    </div>

    <table style="width:100%; margin-top:10px; line-height: 1.8;">
        <tr>
            <td><strong>Employee ID:</strong> <?php echo $payroll['employee_id']; ?></td>
            <td><strong>Department:</strong> <?php echo $payroll['department']; ?></td>
        </tr>
        <tr>
            <td><strong>Employee Name:</strong> <?php echo $payroll['name']; ?></td>
            <td><strong>Total Days in Month:</strong> <?php echo $payroll['total_days']; ?> Days</td>
        </tr>
    </table>

    <table class="table-data">
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Basic Salary</td>
                <td class="text-right"><?php echo number_format($payroll['basic_salary'], 2); ?></td>
            </tr>
            <tr>
                <td>Late Entry (<?php echo $payroll['late_entry_days']; ?> Day(s))</td>
                <td class="text-right" style="color:#e74c3c;">- <?php echo number_format($payroll['late_entry_amount'], 2); ?></td>
            </tr>
            <tr>
                <td>Early Exit (<?php echo $payroll['early_exit_days']; ?> Day(s))</td>
                <td class="text-right" style="color:#e74c3c;">- <?php echo number_format($payroll['early_exit_amount'], 2); ?></td>
            </tr>
            <tr>
                <td>Missing Punch (<?php echo $payroll['missing_punch_days']; ?> Day(s))</td>
                <td class="text-right" style="color:#e74c3c;">- <?php echo number_format($payroll['missing_punch_amount'], 2); ?></td>
            </tr>
            <tr>
                <td>Total Attendance Deduction (<?php echo $payroll['late_deduction_days']; ?> Day(s))</td>
                <td class="text-right" style="color:#e74c3c;">- <?php echo number_format($payroll['late_deduction_amount'], 2); ?></td>
            </tr>
            <tr>
                <td>Duty Allowance</td>
                <td class="text-right" style="color:#27ae60;">+ <?php echo number_format($payroll['allowance'], 2); ?></td>
            </tr>
            <tr>
                <td>Penalty Deducted</td>
                <td class="text-right" style="color:#e74c3c;">- <?php echo number_format($payroll['penalty'], 2); ?></td>
            </tr>
            <tr style="font-weight:bold; background-color:#e8f8f5;">
                <td>Net Payable Salary</td>
                <td class="text-right" style="color:#1e7e34; font-size:16px;"><?php echo number_format($payroll['net_salary'], 2); ?></td>
            </tr>
        </tbody>
    </table>
</div>

</body>
</html>