<?php
$escape = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
$format_date = function ($value) { $time = $value ? strtotime($value) : false; return $time === false ? '—' : date('d M Y', $time); };
$reference = 'INV-' . str_pad($investment['id'], 6, '0', STR_PAD_LEFT);
$amount = number_format((float) $investment['investment_amount'], 2);
?>
<style>
body {font-family:dejavusans,sans-serif;font-size:9pt;color:#000;line-height:1.5;}
table {width:100%;border-collapse:collapse;}
td {vertical-align:top;}
.header td {padding:0 0 5mm;border-bottom:0.6mm solid #000;}
.brand {font-size:17pt;font-weight:bold;letter-spacing:1pt;}
.company {font-size:8pt;letter-spacing:0.5pt;}
.right {text-align:right;}
.document-title {font-size:10pt;font-weight:bold;}
.reference {font-size:8pt;}
.metadata {margin-top:4mm;margin-bottom:5mm;}
.metadata td {font-size:8pt;padding:1mm 0;}
.details {margin-bottom:6mm;}
.details td {width:50%;padding:3mm;border:0.2mm solid #000;overflow-wrap:break-word;}
.label {font-size:7pt;letter-spacing:0.7pt;font-weight:bold;}
.name {font-size:10pt;font-weight:bold;}
.items th {font-size:8pt;text-align:left;border-top:0.4mm solid #000;border-bottom:0.3mm solid #000;padding:2.5mm 1.5mm;}
.items td {padding:4mm 1.5mm;border-bottom:0.2mm solid #000;font-size:8pt;}
.note {font-size:7pt;}
.total td {padding:3mm 1.5mm;border-bottom:0.6mm double #000;font-size:11pt;font-weight:bold;}
.payment {margin-top:5mm;}
.payment td {padding:1mm 0;font-size:8pt;}
.footer-note {margin-top:9mm;padding-top:3mm;border-top:0.2mm solid #000;font-size:7pt;}
</style>
<table class="header"><tr><td style="width:58%"><div class="brand">MEDIMINE</div><div class="company">HEALTHCARE LTD.</div></td><td class="right"><div class="document-title">INVESTMENT RECEIPT</div><div class="reference"><?php echo $escape($reference); ?></div></td></tr></table>
<table class="metadata"><tr><td>Issued: <strong><?php echo $format_date($investment['created_at'] ?? $investment['payment_date'] ?? null); ?></strong></td></tr></table>
<table class="details"><tr><td><div class="label">INVESTOR DETAILS</div><div class="name"><?php echo $escape($investment['staff_name'] ?? '—'); ?></div><?php foreach (array('contact_no', 'staff_email', 'local_address') as $field): ?><?php if (!empty($investment[$field])): ?><div><?php echo nl2br($escape($investment[$field])); ?></div><?php endif; ?><?php endforeach; ?></td><td><div class="label">HAO</div><div class="name"><?php echo $escape($investment['branch_name'] ?? '—'); ?></div></td></tr></table>
<table class="items"><thead><tr><th style="width:68%">DESCRIPTION</th><th style="text-align:right">AMOUNT (BDT)</th></tr></thead><tbody><tr><td><strong>Hospital equity / capital investment</strong><br><span class="note">Branch development &amp; operations</span></td><td class="right"><?php echo $amount; ?></td></tr></tbody></table>
<table class="total"><tr><td style="width:55%">TOTAL INVESTMENT</td><td class="right">BDT <?php echo $amount; ?></td></tr></table>
<table class="payment"><tr><td style="width:35%">Payment method</td><td><strong><?php echo $escape($investment['payment_method'] ?? '—'); ?></strong></td></tr><tr><td>Payment date</td><td><strong><?php echo $format_date($investment['payment_date'] ?? null); ?></strong></td></tr></table>
<div class="footer-note">Please retain this receipt for your records. For enquiries, quote <?php echo $escape($reference); ?>.</div>
