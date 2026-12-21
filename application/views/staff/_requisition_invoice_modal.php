<div class="invoice-box" style="padding: 15px; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333;">
    
    <!-- Printable Styling -->
    <style>
        .info-card {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 4px;
            padding: 12px 15px;
            height: 100%;
        }
        .info-card-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            border-radius: 3px;
            letter-spacing: 0.5px;
        }
        .status-approved { background-color: #e6f4ea; color: #137333; border: 1px solid #ceead6; }
        .status-given { background-color: #e8f0fe; color: #1a73e8; border: 1px solid #d2e3fc; }
        .status-rejected { background-color: #fce8e6; color: #c5221f; border: 1px solid #fad2cf; }
        .status-pending { background-color: #fef7e0; color: #b06000; border: 1px solid #feefc3; }
        .status-cancelled { background-color: #f1f3f4; color: #5f6368; border: 1px solid #dadce0; }

        .items-table thead th {
            background-color: #2c3e50 !important;
            color: #ffffff !important;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none !important;
            padding: 10px !important;
        }
        .items-table tbody td {
            vertical-align: middle !important;
            padding: 10px !important;
            font-size: 13px;
        }

        @media print {
            .invoice-box { padding: 0 !important; }
            .info-card { border: 1px solid #ddd !important; background-color: #fff !important; }
            .items-table thead th { background-color: #333 !important; color: #fff !important; }
            a { text-decoration: none !important; color: #333 !important; }
        }
    </style>

    <!-- Header Section -->
    <div class="row" style="margin-bottom: 20px;">
        <div class="col-xs-7">
           
            <span class="text-muted" style="font-size: 14px;">Requisition ID: <strong style="color: #333;">#<?= html_escape($requisition['id']); ?></strong></span>
        </div>
        <div class="col-xs-5 text-right">
            <?php 
                $status = strtolower($requisition['status'] ?? 'pending');
                $status_class = 'status-' . ($status_map[$status] ?? $status);
            ?>
            <div style="margin-bottom: 5px;">
                <span class="status-badge <?= $status_class; ?>">
                    <?= ucfirst($status); ?>
                </span>
            </div>
            <p style="margin: 0; font-size: 12px; color: #6c757d;">
                <strong>Created Date:</strong> <?= !empty($requisition['created_at']) ? date('d M, Y h:i A', strtotime($requisition['created_at'])) : '-'; ?>
            </p>
        </div>
    </div>

    <!-- Metadata Grid (2 Cards) -->
    <div class="row" style="margin-bottom: 20px;">
        <div class="col-xs-6">
            <div class="info-card">
                <div class="info-card-title"><i class="fa fa-user"></i> Requester Information</div>
                <div style="font-size: 14px; font-weight: 600; color: #2c3e50;">
                    <?= html_escape(trim(($requisition['staff_name'] ?? '') . ' ' . ($requisition['staff_surname'] ?? ''))); ?>
                </div>
                <div style="font-size: 12px; color: #6c757d; margin-top: 3px;">
                    Employee ID: <strong><?= html_escape($requisition['employee_id'] ?? 'N/A'); ?></strong>
                </div>
            </div>
        </div>
        <div class="col-xs-6">
            <div class="info-card">
                <div class="info-card-title"><i class="fa fa-building"></i> Department Info</div>
                <div style="font-size: 14px; font-weight: 600; color: #2c3e50;">
                    <?= html_escape($requisition['department'] ?? 'N/A'); ?>
                </div>
                <div style="font-size: 12px; color: #6c757d; margin-top: 3px;">
                    Branch / Location: <strong>Main Office</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Requested Items Table -->
    <div style="margin-bottom: 10px;">
        <h5 style="font-weight: 700; color: #2c3e50; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; margin-bottom: 10px;">
            <i class="fa fa-list-alt"></i> Requested Items
        </h5>
    </div>
    
    <div class="table-responsive" style="border: 1px solid #e9ecef; border-radius: 4px; margin-bottom: 20px;">
        <table class="table table-striped items-table" style="margin-bottom: 0;">
            <thead>
                <tr>
                    <th style="width: 40px;" class="text-center">#</th>
                    <th>Specification / Description</th>
                    <th style="width: 90px;" class="text-center">Qty</th>
                    <th style="width: 130px;">Required Date</th>
                    <th>Purpose</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($items) && is_array($items)): ?>
                    <?php $count = 1; foreach ($items as $item): ?>
                        <tr>
                            <td class="text-center text-muted"><?= $count++; ?></td>
                            <td style="font-weight: 500; color: #2c3e50;"><?= nl2br(html_escape($item['specification'])); ?></td>
                            <td class="text-center">
                                <span style="background-color: #e9ecef; padding: 2px 8px; border-radius: 3px; font-weight: 700; font-size: 12px;">
                                    <?= html_escape($item['qty']); ?>
                                </span>
                            </td>
                            <td style="white-space: nowrap;">
                                <i class="fa fa-calendar-o text-muted" style="font-size: 11px;"></i>
                                <?= !empty($item['required_date']) ? date('d M, Y', strtotime($item['required_date'])) : 'N/A'; ?>
                            </td>
                            <td class="text-muted"><?= html_escape($item['purpose'] ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted" style="padding: 20px !important;">
                            <i class="fa fa-info-circle"></i> No items recorded for this requisition.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Notes & Attachments Grid -->
    <div class="row">
        <!-- Notes Section -->
        <?php if (!empty($requisition['note'])): ?>
            <div class="<?= !empty($documents) ? 'col-xs-7' : 'col-xs-12'; ?>">
                <div style="background-color: #fdfdfe; border-left: 3px solid #3c8dbc; border-top: 1px solid #eee; border-right: 1px solid #eee; border-bottom: 1px solid #eee; padding: 10px 15px; border-radius: 0 4px 4px 0;">
                    <strong style="font-size: 12px; color: #2c3e50; text-transform: uppercase;"><i class="fa fa-comment-o"></i> Additional Notes:</strong>
                    <p style="margin: 5px 0 0 0; font-size: 12px; color: #555; line-height: 1.5;">
                        <?= nl2br(html_escape($requisition['note'])); ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Attachments Section -->
        <?php if (!empty($documents)): ?>
            <div class="<?= !empty($requisition['note']) ? 'col-xs-5' : 'col-xs-12'; ?>">
                <div class="info-card">
                    <div class="info-card-title"><i class="fa fa-paperclip"></i> Attached Documents</div>
                    <ul class="list-unstyled" style="margin: 5px 0 0 0; padding: 0;">
                        <?php foreach ($documents as $doc): ?>
                            <li style="margin-bottom: 5px;">
                                <a href="<?= base_url('uploads/requisition_documents/' . $doc['documents']); ?>" target="_blank" style="font-size: 12px; color: #3c8dbc; font-weight: 500; text-decoration: none;">
                                    <i class="fa fa-file-text-o"></i> <?= html_escape($doc['documents']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>