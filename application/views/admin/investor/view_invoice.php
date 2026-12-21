<style>
.investment-page {background:#edf2f5;padding:25px 15px;min-height:100vh;}
.invoice {background:white;color:#233747;font-family:dejavusans,Arial,sans-serif;font-size:12px;line-height:1.6;}
.invoice .page-header {color:#164c61;font-size:23px;border-bottom:3px solid #247d83!important;}
.invoice .text-blue {color:#164c61!important;}
.invoice table {width:100%;border-collapse:collapse;margin-top:15px;}
.invoice table th {background:#164c61;color:#fff;font-size:11px;padding:12px;}
.invoice table td {padding:16px 12px;border-bottom:1px solid #dce5e9;vertical-align:top;}
.invoice .well {background:#eef6f6!important;padding:15px;border:0;}
.invoice .invoice-info {margin:22px 0;}
.invoice address {font-style:normal;}
.invoice .text-right {text-align:right;}
@media print {@page {size:A4;margin:16mm;} body * {visibility:hidden;} .invoice,.invoice * {visibility:visible;} .invoice {position:absolute;left:0;top:0;width:100%;padding:0!important;margin:0!important;box-shadow:none!important;border:0!important;} .no-print {display:none!important;} }
</style>
<div class="content-wrapper"><div class="investment-page">
    <div>
        <section class="content container-fluid">
            
            <div class="invoice" style="margin: 10px auto; max-width: 900px; padding: 30px; border-radius: 3px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                
                <!-- Invoice Header -->
                <div class="row">
                    <div class="col-xs-12">
                        <h2 class="page-header" style="margin-top: 0; border-bottom: 2px solid #f4f4f4; padding-bottom: 15px;">
                            <i class="fa fa-hospital-o text-blue"></i> MEDIMINE HEALTHCARE LTD.
                            <small class="pull-right" style="font-size: 14px; margin-top: 5px;">
                                <strong>Date:</strong> <?php echo date('d M, Y', strtotime($investment['created_at'] ?? $investment['payment_date'] ?? 'now')); ?>
                            </small>
                        </h2>
                    </div>
                </div>

                <!-- Receipt Info & Branch Details -->
                <div class="row invoice-info" style="margin-bottom: 20px;">
                    <div class="col-sm-4 invoice-col">
                        <strong class="text-muted">BRANCH DETAILS</strong>
                        <address style="margin-top: 5px;">
                            <strong class="text-blue" style="font-size: 16px;"><?php echo htmlspecialchars($investment['branch_name']); ?></strong><br>
                            Medimine Healthcare Center<br>
                            Diagnostic & Consultation Unit
                        </address>
                    </div>

                    <div class="col-sm-4 invoice-col">
                        <strong class="text-muted">INVESTOR DETAILS</strong>
                        <address style="margin-top: 5px;">
                            <strong style="font-size: 15px; color: #333;"><?php echo htmlspecialchars($investment['staff_name']); ?></strong><br>
                            <i class="fa fa-envelope text-muted"></i> <?php echo htmlspecialchars($investment['staff_email']); ?><br>
                            <i class="fa fa-phone text-muted"></i> <?php echo htmlspecialchars($investment['contact_no']); ?><br>
                            <i class="fa fa-map-marker text-muted"></i> <?php echo htmlspecialchars($investment['local_address']); ?>
                        </address>
                    </div>

                    <div class="col-sm-4 invoice-col text-right">
                        <div class="well well-sm no-shadow" style="background-color: #f9f9f9; border-left: 3px solid #3c8dbc;">
                            <h4 style="margin-top: 0; font-weight: bold;" class="text-blue">INVESTMENT RECEIPT</h4>
                            <b>Receipt ID:</b> #INV-<?php echo str_pad($investment['id'], 6, '0', STR_PAD_LEFT); ?><br>
                            <b>Status:</b> 
                            <?php 
                                $labelClass = 'label-warning';
                                $statusIcon = 'fa-clock-o';
                                if ($investment['status'] == 'Approved') {
                                    $labelClass = 'label-success';
                                    $statusIcon = 'fa-check-circle';
                                } else if ($investment['status'] == 'Denied') {
                                    $labelClass = 'label-danger';
                                    $statusIcon = 'fa-times-circle';
                                }
                            ?>
                            <span class="label <?php echo $labelClass; ?>" style="font-size: 11px; padding: 4px 8px;">
                                <i class="fa <?php echo $statusIcon; ?>"></i> <?php echo strtoupper($investment['status']); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Financial Data Table -->
                <div class="row">
                    <div class="col-xs-12 table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr class="bg-gray-light">
                                    <th>Description</th>
                                    <th>Payment Method</th>
                                    <th>Payment Date</th>
                                    <th class="text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <strong>Hospital Equity / Capital Investment</strong><br>
                                        <small class="text-muted">Capital allocation towards branch development & operations</small>
                                    </td>
                                    <td><span class="badge bg-gray"><?php echo htmlspecialchars($investment['payment_method']); ?></span></td>
                                    <td><?php echo date('d-M-Y', strtotime($investment['payment_date'])); ?></td>
                                    <td class="text-right" style="font-size: 16px; font-weight: bold; color: #00a65a;">
                                        ৳ <?php echo number_format($investment['investment_amount'], 2); ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php if (empty($pdf_mode)): ?>
<!-- Attached Documents Section -->
                <div class="row no-print" style="margin-top: 20px;">
                    <div class="col-xs-12">
                        <div class="box box-default box-solid">
                            <div class="box-header with-border">
                                <h3 class="box-title" style="font-size: 14px;">
                                    <i class="fa fa-paperclip"></i> Attached Documents
                                </h3>
                            </div>
                            <div class="box-body style-flat">
                                <?php if(!empty($documents)): ?>
                                    <ul class="products-list product-list-in-box">
                                        <?php foreach($documents as $doc): ?>
                                            <li class="item">
                                                <div class="product-img">
                                                    <i class="fa fa-file-pdf-o fa-2x text-red" style="margin-top: 5px;"></i>
                                                </div>
                                                <div class="product-info">
                                                    <a href="<?php echo base_url('uploads/investor_documents/'.$doc['document']); ?>" target="_blank" class="product-title">
                                                        <?php echo htmlspecialchars($doc['document']); ?>
                                                    </a>
                                                    <a href="<?php echo base_url('uploads/investor_documents/'.$doc['document']); ?>" target="_blank" class="btn btn-xs btn-default pull-right">
                                                        <i class="fa fa-download"></i> Download / View
                                                    </a>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted italic" style="margin: 0;">No documents uploaded for this transaction.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity Log Timeline -->
                <div class="row no-print" style="margin-top: 10px;">
                    <div class="col-xs-12">
                        <div class="box box-default box-solid">
                            <div class="box-header with-border">
                                <h3 class="box-title" style="font-size: 14px;">
                                    <i class="fa fa-history"></i> Audit & Activity Timeline
                                </h3>
                            </div>
                            <div class="box-body">
                                <?php if(!empty($activities)): ?>
                                    <ul class="timeline timeline-inverse" style="margin-bottom: 0;">
                                        <?php foreach($activities as $act): ?>
                                            <li>
                                                <i class="fa fa-arrow-right bg-blue"></i>
                                                <div class="timeline-item">
                                                    <span class="time"><i class="fa fa-clock-o"></i> Status Log</span>
                                                    <h3 class="timeline-header" style="font-size: 13px; font-weight: bold;">
                                                        Transition: <span class="label label-default"><?php echo htmlspecialchars($act['old_status']); ?></span> &rarr; <span class="label label-info"><?php echo htmlspecialchars($act['new_status']); ?></span>
                                                    </h3>
                                                    <div class="timeline-body" style="font-size: 12px; color: #555;">
                                                        <?php echo htmlspecialchars($act['details']); ?>
                                                    </div>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                        <li>
                                            <i class="fa fa-clock-o bg-gray"></i>
                                        </li>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted" style="margin: 0;">No activity history recorded.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Print & Action Buttons -->
                <div class="row no-print" style="margin-top: 20px;">
                    <div class="col-xs-12 text-center">
                        <a class="btn btn-success btn-lg" href="<?php echo site_url('admin/manage_investment/view_invoice/' . (int) $investment['id']) . '?download=pdf'; ?>">Download PDF</a>
                        <button type="button" onclick="window.print();" class="btn btn-primary btn-lg" style="margin-right: 10px;">
                            <i class="fa fa-print"></i> Print Receipt
                        </button>
                        <a href="<?php echo site_url('admin/manage_investment'); ?>" class="btn btn-default btn-lg">
                            <i class="fa fa-reply"></i> Back to Dashboard
                        </a>
                    </div>
                </div>

<?php endif; ?>
            </div>
            
        </section>
    </div>
</div>

