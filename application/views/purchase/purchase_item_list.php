<style>
/* Styling for Table Issue Status Indicators */
tr.row-has-issue {
    background-color: #f2dede !important;
}

tr.row-issue-fixed {
    background-color: #e8f8f5 !important;
}

.badge-issue-found {
    color: #dd4b39;
    font-weight: bold;
    padding: 3px 6px;
    border-radius: 3px;
    display: inline-block;
    animation: pulse-red 1.2s infinite alternate;
}

.badge-issue-fixed {
    color: #00a65a;
    font-weight: bold;
    padding: 3px 6px;
    border-radius: 3px;
    display: inline-block;
}

.badge-issue-notfound {
    color: #8a6d3b;
    padding: 3px 6px;
    border-radius: 3px;
    display: inline-block;
}

.text-issue {
    color: #dd4b39 !important;
    font-weight: bold;
}

@keyframes pulse-red {
    0% { opacity: 1; transform: scale(1); }
    100% { opacity: 0.65; transform: scale(1.02); }
}

/* Compact KPI Cards */
.kpi-row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -5px;
    margin-left: -5px;
}

.kpi-row [class*="col-"] {
    padding-right: 5px;
    padding-left: 5px;
}

.small-box.kpi-box-sm {
    border-radius: 4px;
    margin-bottom: 12px;
    padding: 8px 12px;
    position: relative;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.small-box.kpi-box-sm .inner {
    padding: 2px 5px;
}

.small-box.kpi-box-sm .inner h3 {
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 2px 0;
    white-space: nowrap;
}

.small-box.kpi-box-sm .inner p {
    font-size: 11px;
    margin: 0;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    opacity: 0.9;
}

.small-box.kpi-box-sm .icon {
    top: 2px;
    right: 8px;
    font-size: 36px;
    opacity: 0.25;
    transition: all .3s linear;
}

.small-box.kpi-box-sm:hover .icon {
    font-size: 40px;
    opacity: 0.35;
}

/* Fixed Table Layout */
.fixed-purchase-table {
    table-layout: fixed !important;
    width: 100% !important;
}

.fixed-purchase-table th, 
.fixed-purchase-table td {
    vertical-align: middle !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Payment Method Badges */
.badge-payment {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.badge-payment-bkash { background: #e2136e; color: #fff; }
.badge-payment-nagad { background: #ff6b00; color: #fff; }
.badge-payment-rocket { background: #8b1a4a; color: #fff; }
.badge-payment-cheaque { background: #2c3e50; color: #fff; }
.badge-payment-bank { background: #1a5276; color: #fff; }
.badge-payment-cash { background: #27ae60; color: #fff; }
.badge-payment-payable { background: #7f8c8d; color: #fff; }

/* Department Badge */
.badge-department {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 500;
    background: #e8f0fe;
    color: #1a73e8;
}

/* Action Buttons Container Alignment */
.action-btn-group {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 3px;
    flex-wrap: nowrap;
}

.action-btn-group .btn {
    white-space: nowrap;
    padding: 2px 6px;
    font-size: 11px;
}

/* Summary Row */
.summary-row {
    background: #f0f4fa !important;
    font-weight: 600;
}

.summary-row td {
    border-top: 2px solid #1696CC !important;
    padding: 12px 15px !important;
}

/* ID Badge */
.id-badge {
    display: inline-block;
    background: #e8ecf1;
    color: #2c3e50;
    padding: 2px 10px;
    border-radius: 4px;
    font-weight: 600;
    font-size: 12px;
}
</style>

<div class="content-wrapper">
    <section class="content" style="padding-top: 10px;">
        <?php echo $this->session->flashdata('msg'); ?>

        <!-- Filter & Table Box -->
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title" style="font-size: 15px;">Purchase Item Records</h3>
                <div class="box-tools pull-right">
                    <!-- Export Button -->
                    <button id="btnExportExcel" type="button" class="btn btn-xs btn-success" style="margin-right: 5px;">
                        <i class="fa fa-file-excel-o"></i> Export Items to Excel
                    </button>
                    <a href="<?php echo base_url('admin/purchase_management/add'); ?>" class="btn btn-xs btn-primary">
                        <i class="fa fa-plus"></i> Add New Purchase
                    </a>
                </div>
            </div>

            <div class="box-body">
                <!-- Search & Filters -->
                <form method="get" action="<?php echo base_url('admin/purchase_management/purchase_item_list'); ?>" class="form-inline mb-3">
                    <div class="form-group" style="margin-right: 8px;">
                        <label style="font-size: 12px;">Department: </label>
                        <select name="department_id" class="form-control input-sm">
                            <option value="">All Departments</option>
                            <?php if(!empty($departments)): foreach ($departments as $dept): ?>
                                <option value="<?php echo htmlspecialchars($dept['id']); ?>" <?php echo (isset($filters['department_id']) && $filters['department_id'] == $dept['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($dept['department_name']); ?>
                                </option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>

                    <div class="form-group" style="margin-right: 8px;">
                        <label style="font-size: 12px;">Status: </label>
                        <select name="status" class="form-control input-sm">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo (isset($filters['status']) && strtolower($filters['status']) == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="Completed" <?php echo (isset($filters['status']) && strtolower($filters['status']) == 'completed') ? 'selected' : ''; ?>>Completed</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-right: 8px;">
                        <label style="font-size: 12px;">Payment Method: </label>
                        <select name="payment_method" class="form-control input-sm">
                            <option value="">All Methods</option>
                            <option value="bkash" <?php echo (isset($filters['payment_method']) && $filters['payment_method'] == 'bkash') ? 'selected' : ''; ?>>bKash</option>
                            <option value="nagad" <?php echo (isset($filters['payment_method']) && $filters['payment_method'] == 'nagad') ? 'selected' : ''; ?>>Nagad</option>
                            <option value="rocket" <?php echo (isset($filters['payment_method']) && $filters['payment_method'] == 'rocket') ? 'selected' : ''; ?>>Rocket</option>
                            <option value="cheaque" <?php echo (isset($filters['payment_method']) && $filters['payment_method'] == 'cheaque') ? 'selected' : ''; ?>>Cheaque</option>
                            <option value="bank transfer" <?php echo (isset($filters['payment_method']) && $filters['payment_method'] == 'bank transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                            <option value="cash" <?php echo (isset($filters['payment_method']) && $filters['payment_method'] == 'cash') ? 'selected' : ''; ?>>Cash</option>
                            <option value="payable" <?php echo (isset($filters['payment_method']) && $filters['payment_method'] == 'payable') ? 'selected' : ''; ?>>Payable</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-right: 8px;">
                        <label style="font-size: 12px;">From: </label>
                        <input type="date" name="from_date" value="<?php echo isset($filters['from_date']) ? htmlspecialchars($filters['from_date']) : ''; ?>" class="form-control input-sm">
                    </div>

                    <div class="form-group" style="margin-right: 8px;">
                        <label style="font-size: 12px;">To: </label>
                        <input type="date" name="to_date" value="<?php echo isset($filters['to_date']) ? htmlspecialchars($filters['to_date']) : ''; ?>" class="form-control input-sm">
                    </div>

                    <button type="submit" class="btn btn-sm btn-info"><i class="fa fa-search"></i> Filter</button>
                    <a href="<?php echo base_url('admin/purchase_management/purchase_item_list'); ?>" class="btn btn-sm btn-default">Reset</a>
                </form>
                <hr style="margin: 10px 0;">

                <!-- Main Item List Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-condensed fixed-purchase-table">
                        <thead>
                            <tr>
                                <th style="width: 5%; background: #1696CC; color: white;">Item #</th>
                                <th style="width: 6%; background: #1696CC; color: white;">Purchase</th>
                                <th style="width: 10%; background: #1696CC; color: white;">Department</th>
                                <th style="width: 15%; background: #1696CC; color: white;">Item Name</th>
                                <th style="width: 8%; background: #1696CC; color: white; text-align: center;">Qty</th>
                                <th style="width: 7%; background: #1696CC; color: white; text-align: center;">Unit</th>
                                <th style="width: 10%; background: #1696CC; color: white; text-align: right;">Unit Price</th>
                                <th style="width: 10%; background: #1696CC; color: white; text-align: right;">Amount</th>
                                <th style="width: 10%; background: #1696CC; color: white;">Staff</th>
                                <th style="width: 9%; background: #1696CC; color: white;">Payment</th>
                                <th style="width: 8%; background: #1696CC; color: white;">Status</th>
                                <th style="width: 10%; background: #1696CC; color: white;">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $grand_total = 0;
                            if (!empty($purchase_items)): 
                                foreach ($purchase_items as $item):
                                    $grand_total += (float)($item['amount'] ?? 0);
                                    
                                    $payment_class = 'badge-payment-' . strtolower(str_replace(' ', '-', $item['payment_method'] ?? 'payable'));
                                    $status_class = (strtolower($item['status'] ?? 'pending') == 'completed') ? 'label-success' : 'label-warning';
                            ?>
                                <tr>
                                    <td><span class="id-badge">#<?php echo htmlspecialchars($item['item_id'] ?? $item['id'] ?? 'N/A'); ?></span></td>
                                    <td><strong>#<?php echo htmlspecialchars($item['purchase_id'] ?? 'N/A'); ?></strong></td>
                                    <td>
                                        <span class="badge-department">
                                            <?php echo htmlspecialchars($item['department_name'] ?? 'N/A'); ?>
                                        </span>
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($item['item_name'] ?? 'N/A'); ?></strong></td>
                                    <td style="text-align: center; font-weight: 600;">
                                        <?php echo number_format((float)($item['quanity'] ?? 0), 2); ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <span style="background: #e8ecf1; padding: 2px 8px; border-radius: 3px; font-size: 10px; font-weight: 600;">
                                            <?php echo htmlspecialchars($item['unit'] ?? 'Pcs'); ?>
                                        </span>
                                    </td>
                                    <td style="text-align: right; font-weight: 500;">
                                        <?php echo number_format((float)($item['total_price'] ?? 0), 2); ?>
                                    </td>
                                    <td style="text-align: right; font-weight: 700; color: #27ae60;">
                                        <?php echo number_format((float)($item['amount'] ?? 0), 2); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($item['staff_name'] ?? $item['purchased_by_staff_id'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="badge-payment <?php echo $payment_class; ?>">
                                            <?php echo strtoupper(htmlspecialchars($item['payment_method'] ?? 'Payable')); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="label <?php echo $status_class; ?>">
                                            <?php echo htmlspecialchars($item['status'] ?? 'Pending'); ?>
                                        </span>
                                    </td>
                                    <td style="font-size: 11px; color: #6c757d;">
                                        <?php echo !empty($item['created_at']) ? date('d-M-Y h:i A', strtotime($item['created_at'])) : 'N/A'; ?>
                                    </td>
                                </tr>
                            <?php 
                                endforeach; 
                            else: 
                            ?>
                                <tr>
                                    <td colspan="12" style="text-align: center; padding: 30px; color: #6c757d;">
                                        <i class="fa fa-inbox" style="font-size: 30px; display: block; margin-bottom: 10px; opacity: 0.5;"></i>
                                        No Purchase Items Found
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <?php if (!empty($purchase_items)): ?>
                        <tfoot>
                            <tr class="summary-row">
                                <td colspan="7" style="text-align: right; font-size: 13px; color: #2c3e50;">
                                    <i class="fa fa-calculator"></i> Grand Total:
                                </td>
                                <td style="text-align: right; font-size: 15px; color: #27ae60; font-weight: 700;">
                                    <?php echo number_format($grand_total, 2); ?>
                                </td>
                                <td colspan="4"></td>
                            </tr>
                        </tfoot>
                        <?php endif; ?>
                    </table>
                </div>

                <div class="box-footer clearfix">
                    <?php echo isset($links) ? $links : ''; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Hidden Export Table -->
<div style="display:none;">
    <table id="exportTableHidden" border="1" style="border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11px; width: 100%;">
        <thead>
            <tr>
                <th style="background-color: #1696CC; color: #FFFFFF; font-weight: bold; padding: 8px; text-align: center;">Item ID</th>
                <th style="background-color: #1696CC; color: #FFFFFF; font-weight: bold; padding: 8px; text-align: center;">Purchase ID</th>
                <th style="background-color: #1696CC; color: #FFFFFF; font-weight: bold; padding: 8px; text-align: left;">Department</th>
                <th style="background-color: #1696CC; color: #FFFFFF; font-weight: bold; padding: 8px; text-align: left;">Item Name</th>
                <th style="background-color: #1696CC; color: #FFFFFF; font-weight: bold; padding: 8px; text-align: center;">Quantity</th>
                <th style="background-color: #1696CC; color: #FFFFFF; font-weight: bold; padding: 8px; text-align: center;">Unit</th>
                <th style="background-color: #1696CC; color: #FFFFFF; font-weight: bold; padding: 8px; text-align: right;">Unit Price</th>
                <th style="background-color: #1696CC; color: #FFFFFF; font-weight: bold; padding: 8px; text-align: right;">Amount</th>
                <th style="background-color: #1696CC; color: #FFFFFF; font-weight: bold; padding: 8px; text-align: left;">Purchased By</th>
                <th style="background-color: #1696CC; color: #FFFFFF; font-weight: bold; padding: 8px; text-align: center;">Payment Method</th>
                <th style="background-color: #1696CC; color: #FFFFFF; font-weight: bold; padding: 8px; text-align: center;">Status</th>
                <th style="background-color: #1696CC; color: #FFFFFF; font-weight: bold; padding: 8px; text-align: center;">Purchase Date</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $row_num = 0;
            if (!empty($purchase_items)):
                foreach ($purchase_items as $item):
                    $row_num++;
                    $bg_color = ($row_num % 2 == 0) ? '#F7FAFC' : '#FFFFFF';
            ?>
                <tr style="background-color: <?php echo $bg_color; ?>;">
                    <td style="padding: 6px 8px; border: 1px solid #CBD5E0; text-align: center;">#<?php echo htmlspecialchars($item['item_id'] ?? $item['id'] ?? 'N/A'); ?></td>
                    <td style="padding: 6px 8px; border: 1px solid #CBD5E0; text-align: center;">#<?php echo htmlspecialchars($item['purchase_id'] ?? 'N/A'); ?></td>
                    <td style="padding: 6px 8px; border: 1px solid #CBD5E0;"><?php echo htmlspecialchars($item['department_name'] ?? 'N/A'); ?></td>
                    <td style="padding: 6px 8px; border: 1px solid #CBD5E0;"><?php echo htmlspecialchars($item['item_name'] ?? 'N/A'); ?></td>
                    <td style="padding: 6px 8px; border: 1px solid #CBD5E0; text-align: center;"><?php echo number_format((float)($item['quanity'] ?? 0), 2); ?></td>
                    <td style="padding: 6px 8px; border: 1px solid #CBD5E0; text-align: center;"><?php echo htmlspecialchars($item['unit'] ?? 'Pcs'); ?></td>
                    <td style="padding: 6px 8px; border: 1px solid #CBD5E0; text-align: right;"><?php echo number_format((float)($item['total_price'] ?? 0), 2); ?></td>
                    <td style="padding: 6px 8px; border: 1px solid #CBD5E0; text-align: right;"><?php echo number_format((float)($item['amount'] ?? 0), 2); ?></td>
                    <td style="padding: 6px 8px; border: 1px solid #CBD5E0;"><?php echo htmlspecialchars($item['staff_name'] ?? $item['purchased_by_staff_id'] ?? 'N/A'); ?></td>
                    <td style="padding: 6px 8px; border: 1px solid #CBD5E0; text-align: center;"><?php echo strtoupper(htmlspecialchars($item['payment_method'] ?? 'Payable')); ?></td>
                    <td style="padding: 6px 8px; border: 1px solid #CBD5E0; text-align: center;"><?php echo htmlspecialchars($item['status'] ?? 'Pending'); ?></td>
                    <td style="padding: 6px 8px; border: 1px solid #CBD5E0; text-align: center;"><?php echo !empty($item['created_at']) ? date('d-M-Y h:i A', strtotime($item['created_at'])) : 'N/A'; ?></td>
                </tr>
            <?php 
                endforeach;
            endif;
            ?>
        </tbody>
        <?php if (!empty($purchase_items)): ?>
        <tfoot>
            <tr>
                <td colspan="7" style="padding: 8px; text-align: right; font-weight: bold; background: #e8ecf1;">
                    GRAND TOTAL:
                </td>
                <td style="padding: 8px; text-align: right; font-weight: bold; color: #27ae60; background: #e8ecf1;">
                    <?php echo number_format($grand_total, 2); ?>
                </td>
                <td colspan="4" style="background: #e8ecf1;"></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
</div>

<script type="text/javascript">
$(document).ready(function() {
    // Excel Export via BLOB Generation
    $('#btnExportExcel').on('click', function() {
        var tableElement = document.getElementById('exportTableHidden');
        if (!tableElement) {
            alert('Table data not found to export.');
            return;
        }

        var tableHtml = tableElement.outerHTML;
        var today = new Date().toISOString().slice(0, 10);
        var filename = 'Purchase_Items_Export_' + today + '.xls';

        var excelTemplate = 
            '<html xmlns:o="urn:schemas-microsoft-com:office:office" ' +
            'xmlns:x="urn:schemas-microsoft-com:office:excel" ' +
            'xmlns="http://www.w3.org/TR/REC-html40">' +
            '<head>' +
                '<meta http-equiv="Content-Type" content="text/html; charset=utf-8">' +
                '<!--[if gte mso 9]>' +
                '<xml>' +
                    '<x:ExcelWorkbook>' +
                        '<x:ExcelWorksheets>' +
                            '<x:ExcelWorksheet>' +
                                '<x:Name>Purchase Items</x:Name>' +
                                '<x:WorksheetOptions>' +
                                    '<x:DisplayGridlines/>' +
                                '</x:WorksheetOptions>' +
                            '</x:ExcelWorksheet>' +
                        '</x:ExcelWorksheets>' +
                    '</x:ExcelWorkbook>' +
                '</xml>' +
                '<![endif]-->' +
                '<style>' +
                    'th { background-color: #1696CC; color: #ffffff; font-weight: bold; padding: 8px; }' +
                    'td { padding: 6px 8px; }' +
                '</style>' +
            '</head>' +
            '<body>' + tableHtml + '</body>' +
            '</html>';

        var blob = new Blob(['\ufeff' + excelTemplate], {
            type: 'application/vnd.ms-excel;charset=utf-8;'
        });

        if (window.navigator && window.navigator.msSaveOrOpenBlob) {
            window.navigator.msSaveOrOpenBlob(blob, filename);
        } else {
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }
    });
});
</script>