<div class="content-wrapper">
   
    <section class="content">
        <!-- Invoice Layout -->
        <div class="invoice" style="margin: 0; padding: 20px; background: #fff; border: 1px solid #ddd;">
            <div class="row">
                <div class="col-xs-12">
                    <h2 class="page-header">
                        <i class="fa fa-hospital-o"></i> Purchase Invoice
                        <small class="pull-right">Date: <?php echo date('d/m/Y h:i A', strtotime($purchase['created_at'])); ?></small>
                    </h2>
                </div>
            </div>

            <div class="row invoice-info">
                <div class="col-sm-4 invoice-col">
                    <strong>Purchased By Staff:</strong>
                    <address>
                        <strong><?php echo $purchase['staff_name']; ?></strong><br>
                        Staff ID: <?php echo $purchase['staff_code']; ?><br>
                        Department: <?php echo $purchase['department_name']; ?>
                    </address>
                </div>

                <div class="col-sm-4 invoice-col">
                    <strong>Created By:</strong>
                    <address>
                        <strong><?php echo $purchase['created_by_name']; ?></strong><br>
                        Created Date: <?php echo date('d-M-Y', strtotime($purchase['created_at'])); ?>
                    </address>
                </div>

                <div class="col-sm-4 invoice-col">
                    <b>Invoice ID:</b> #PUR-<?php echo sprintf('%05d', $purchase['id']); ?><br>
                    <b>Payment Method:</b> <span class="label label-default"><?php echo strtoupper($purchase['payment_method']); ?></span><br>
                    <b>Status:</b> 
                    <?php if ($purchase['status'] == 'Completed'): ?>
                        <span class="label label-success">Completed</span>
                    <?php else: ?>
                        <span class="label label-warning">Pending</span>
                    <?php endif; ?>
                </div>
            </div>

            <hr>

            <!-- Item Table -->
            <div class="row">
                <div class="col-xs-12 table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="background: #1696CC; color: white;">#</th>
                                <th style="background: #1696CC; color: white;">Item Description</th>
                                <th style="background: #1696CC; color: white;">Qty</th>
                                <th style="background: #1696CC; color: white;">Unit</th>
                                <th style="background: #1696CC; color: white;">Unit Price</th>
                                <th style="background: #1696CC; color: white;">Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($items)): foreach($items as $idx => $item): ?>
                                <tr>
                                    <td><?php echo $idx + 1; ?></td>
                                    <td><?php echo $item['item_name']; ?></td>
                                    <td><?php echo $item['quanity']; ?></td>
                                    <td><?php echo $item['unit']; ?></td>
                                    <td><?php echo number_format($item['total_price'], 2); ?></td>
                                    <td><?php echo number_format($item['amount'], 2); ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-xs-6">
                    <p class="lead">Attached Documents:</p>
                    <?php if(!empty($invoices)): foreach($invoices as $doc): ?>
                        <a href="<?php echo base_url('uploads/purchase_invoices/'.$doc['file']); ?>" target="_blank" class="btn btn-default btn-xs"><i class="fa fa-paperclip"></i> <?php echo $doc['file']; ?></a>
                    <?php endforeach; else: ?>
                        <p class="text-muted">No attachments linked to this purchase.</p>
                    <?php endif; ?>
                </div>

                <div class="col-xs-6">
                    <p class="lead">Summary</p>
                    <div class="table-responsive">
                        <table class="table">
                            <tr>
                                <th style="width:50%">Grand Total:</th>
                                <td><strong style="font-size: 18px; color: #00a65a;"><?php echo number_format($purchase['total_amount'], 2); ?></strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Printable Action Row -->
            <div class="row no-print">
                <div class="col-xs-12">
                    <button onclick="window.print();" class="btn btn-default"><i class="fa fa-print"></i> Print Invoice</button>
                    <a href="<?php echo base_url('admin/purchase_management/dashboard'); ?>" class="btn btn-primary pull-right"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>
                </div>
            </div>
        </div>

        <br>

        <!-- Audit Activities Log -->
        <div class="box box-default">
            <div class="box-header with-border" style="background: #87898A; color: white;">
                <h5 class="box-title"><i class="fa fa-history"></i> Purchase Activity Audit Trail</h5>
            </div>
            <div class="box-body">
                <ul class="timeline">
                    <?php if(!empty($activities)): foreach($activities as $act): ?>
                        <li>
                            <i class="fa fa-info bg-blue"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fa fa-clock-o"></i> <?php echo date('d-M-Y h:i A', strtotime($act['created_at'])); ?></span>
                                <h3 class="timeline-header"><strong><?php echo $act['action']; ?></strong> by <?php echo $act['staff_name']; ?></h3>
                                <div class="timeline-body"><?php echo $act['details']; ?></div>
                            </div>
                        </li>
                    <?php endforeach; endif; ?>
                </ul>
            </div>
        </div>
    </section>
</div>