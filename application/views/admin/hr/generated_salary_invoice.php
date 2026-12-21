<?php
$escape = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
$format_date = function ($value, $with_time = FALSE) {
    $time = $value ? strtotime($value) : FALSE;
    return $time === FALSE ? 'N/A' : date($with_time ? 'd M Y, H:i' : 'd M Y', $time);
};
$paid = strcasecmp((string) $salary['status'], 'Paid') === 0;
?>
<!doctype html>
<html><head><meta charset="UTF-8"><style>
body { font-family: freeserif; font-size: 11pt; color: #233b47; }
h1 { font-size: 21pt; color: #123d52; margin: 0 0 5mm; }
h2 { font-size: 16pt; color: #087f8c; margin: 0; }
.brand { border-bottom: 2px solid #087f8c; padding-bottom: 5mm; margin-bottom: 6mm; }
.muted { color: #607786; font-size: 10pt; }
.meta { width: 100%; margin: 5mm 0; border-collapse: collapse; }
.meta td { padding: 2mm 0; vertical-align: top; }
.amounts { width: 100%; border-collapse: collapse; margin-top: 7mm; }
.amounts th { background: #123d52; color: #fff; padding: 3mm; text-align: left; }
.amounts td { padding: 4mm 3mm; border-bottom: 1px solid #dce6eb; }
.amounts .right { text-align: right; }
.total td { background: #edf7f6; color: #123d52; font-size: 13pt; font-weight: bold; }
.status { font-weight: bold; color: <?php echo $paid ? '#217346' : '#9c6a12'; ?>; }
.signatures { width: 100%; margin-top: 22mm; }
.signatures td { width: 33%; text-align: center; padding: 3mm; color: #607786; font-size: 10pt; }
</style></head><body>
<div class="brand">
<h1><?php echo $escape(!empty($setting['name']) ? $setting['name'] : 'Medimine Healthcare Ltd.'); ?></h1>
<?php if (!empty($setting['address'])): ?><div class="muted"><?php echo nl2br($escape($setting['address'])); ?></div><?php endif; ?>
<div class="muted"><?php echo $escape($setting['phone'] ?? ''); ?><?php if (!empty($setting['email'])): ?> &nbsp; | &nbsp; <?php echo $escape($setting['email']); ?><?php endif; ?></div>
</div>
<h2>Staff Salary Invoice</h2>
<table class="meta">
<tr><td><strong>Invoice No:</strong> SAL-<?php echo str_pad((string) $salary['id'], 6, '0', STR_PAD_LEFT); ?></td><td><strong>Generated:</strong> <?php echo $escape($format_date($salary['created_at'], TRUE)); ?></td></tr>
<tr><td><strong>Employee ID:</strong> <?php echo $escape($salary['employee_id'] ?: ('Staff #' . $salary['staff_id'])); ?></td><td><strong>Status:</strong> <span class="status"><?php echo $escape($salary['status']); ?></span></td></tr>
<tr><td colspan="2"><strong>Employee Name:</strong> <?php echo $escape($salary['staff_name'] ?: ('Staff #' . $salary['staff_id'])); ?></td></tr>
<tr><td><strong>Department:</strong> <?php echo $escape($salary['department_name'] ?: 'N/A'); ?></td><td><strong>Branch:</strong> <?php echo $escape($salary['branch_name'] ?: 'N/A'); ?></td></tr>
<tr><td colspan="2"><strong>Salary Period:</strong> <?php echo $escape($format_date($salary['from_date'])); ?> to <?php echo $escape($format_date($salary['to_date'])); ?></td></tr>
</table>
<table class="amounts">
<thead><tr><th>Description</th><th class="right">Amount (BDT)</th></tr></thead>
<tbody>
<tr><td>Basic Salary</td><td class="right"><?php echo number_format((float) $salary['neat_salary'], 2); ?></td></tr>
<tr><td>Allowances (+)</td><td class="right"><?php echo number_format((float) $salary['total_merit_point'], 2); ?></td></tr>
<tr><td>Penalties / Deductions (-)</td><td class="right"><?php echo number_format((float) $salary['total_demerit_point'], 2); ?></td></tr>
<tr class="total"><td>Net Salary</td><td class="right">BDT <?php echo number_format((float) $salary['total_salary'], 2); ?></td></tr>
</tbody></table>
<p class="muted"><?php echo $paid ? 'Payment status: Paid.' : 'Payment status: Pending. Salary payment has not been recorded as paid.'; ?></p>
<table class="signatures"><tr><td>____________________<br>Prepared By</td><td>____________________<br>Authorized By</td><td>____________________<br>Received By</td></tr></table>
</body></html>
