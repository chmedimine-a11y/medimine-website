<style>
    /* Clean AdminLTE 2 layout adjustments */
    .invest-form-box, .invest-table-box {
        background: #ffffff;
        border-top: 3px solid #3c8dbc;
        border-radius: 3px;
        box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    .invest-header {
        border-bottom: 1px solid #f4f4f4;
        padding: 10px 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .invest-header .box-title {
        font-size: 16px;
        font-weight: 600;
        margin: 0;
    }
    .invest-body {
        padding: 15px;
    }
    /* Fixed table cell padding so text does not touch borders */
    .invest-table-box table.table th, 
    .invest-table-box table.table td {
        padding: 8px 12px !important;
        vertical-align: middle;
    }
    .file-input-box {
        border: 1px dashed #d2d6de;
        padding: 6px 10px;
        border-radius: 3px;
        background: #f9f9f9;
    }
    .error-box {
        background-color: #f2dede;
        border: 1px solid #ebccd1;
        color: #a94442;
        padding: 10px 14px;
        border-radius: 4px;
        font-size: 12px;
        margin-bottom: 15px;
    }
</style>

<div class="content-wrapper">
    <section class="content">
        
        <!-- Flash Alert Messages -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-check"></i> Success!</h4>
                <?php echo $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-ban"></i> Error!</h4>
                <?php echo $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <div class="row">
            
            <!-- LEFT SIDE: Investment Entry Form -->
            <div class="col-md-5 col-xs-12">
                <div class="invest-form-box">
                    
                    <div class="invest-header">
                        <h3 class="box-title"><i class="fa fa-plus-circle text-primary"></i> Entry New Investment</h3>
                        <span class="label label-warning">Pending</span>
                    </div>

                    <div class="invest-body">
                        
                        <?php if (validation_errors()): ?>
                            <div class="error-box">
                                <?php echo validation_errors('<div>• ', '</div>'); ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?php echo site_url('admin/manage_investment/add_investment'); ?>" method="post" enctype="multipart/form-data">
                            
                            <!-- Investor Dropdown -->
                            <div class="form-group">
                                <label>Select Investor (Approved Staff) <span class="text-danger">*</span></label>
                                <select name="staff_id" class="form-control select2" style="width: 100%;" required>
                                    <option value="">-- Choose Investor --</option>
                                    <?php if (!empty($investors)): ?>
                                        <?php foreach($investors as $i): ?>
                                            <?php 
                                                // Handle both Array and Object query results
                                                $i_id    = is_array($i) ? ($i['id'] ?? $i['staff_id'] ?? '') : ($i->id ?? $i->staff_id ?? '');
                                                $i_name  = is_array($i) ? ($i['name'] ?? $i['staff_name'] ?? $i['full_name'] ?? 'Unknown') : ($i->name ?? $i->staff_name ?? $i->full_name ?? 'Unknown');
                                                $i_email = is_array($i) ? ($i['email'] ?? '') : ($i->email ?? '');
                                            ?>
                                            <option value="<?php echo $i_id; ?>" <?php echo set_select('staff_id', $i_id); ?>>
                                                <?php echo html_escape($i_name); ?><?php echo !empty($i_email) ? ' ('.html_escape($i_email).')' : ''; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>No Investors Available</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <!-- Hospital Branch -->
                            <div class="form-group">
                                <label>Select Branch <span class="text-danger">*</span></label>
                                <select name="hospital_branch_id" class="form-control" required>
                                    <option value="">-- Select Branch --</option>
                                    <?php if (!empty($branches)): ?>
                                        <?php foreach($branches as $b): ?>
                                            <?php 
                                                $b_id   = is_array($b) ? ($b['id'] ?? $b['branch_id'] ?? '') : ($b->id ?? $b->branch_id ?? '');
                                                $b_name = is_array($b) ? ($b['branch_name'] ?? $b['name'] ?? $b['title'] ?? 'Branch') : ($b->branch_name ?? $b->name ?? $b->title ?? 'Branch');
                                            ?>
                                            <option value="<?php echo $b_id; ?>" <?php echo set_select('hospital_branch_id', $b_id); ?>>
                                                <?php echo html_escape($b_name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>No Branches Available</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <!-- Investment Amount -->
                            <div class="form-group">
                                <label>Investment Amount (BDT) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="investment_amount" class="form-control" placeholder="0.00" value="<?php echo set_value('investment_amount'); ?>" required>
                            </div>

                            <!-- Payment Method -->
                            <div class="form-group">
                                <label>Payment Method <span class="text-danger">*</span></label>
                                <select name="payment_method" class="form-control" required>
                                    <option value="">-- Select Payment Method --</option>
                                    
                                    <optgroup label="Mobile Banking (MFS)">
                                        <option value="bKash" <?php echo set_select('payment_method', 'bKash'); ?>>bKash</option>
                                        <option value="Nagad" <?php echo set_select('payment_method', 'Nagad'); ?>>Nagad</option>
                                        <option value="Rocket" <?php echo set_select('payment_method', 'Rocket'); ?>>Rocket (DBBL)</option>
                                        <option value="Upay" <?php echo set_select('payment_method', 'Upay'); ?>>Upay</option>
                                        <option value="CellFin" <?php echo set_select('payment_method', 'CellFin'); ?>>CellFin</option>
                                    </optgroup>

                                    <optgroup label="Banking & Traditional">
                                        <option value="Bank Transfer" <?php echo set_select('payment_method', 'Bank Transfer'); ?>>Bank Transfer (EFT/BEFTN/NPSB)</option>
                                        <option value="Cheque" <?php echo set_select('payment_method', 'Cheque'); ?>>Cheque / Pay Order</option>
                                        <option value="Cash" <?php echo set_select('payment_method', 'Cash'); ?>>Cash Deposit</option>
                                    </optgroup>

                                    <optgroup label="Cards & Online">
                                        <option value="Debit / Credit Card" <?php echo set_select('payment_method', 'Debit / Credit Card'); ?>>Debit / Credit Card</option>
                                        <option value="Online Gateway" <?php echo set_select('payment_method', 'Online Gateway'); ?>>Online Payment Gateway</option>
                                    </optgroup>

                                    <optgroup label="Others">
                                        <option value="Other" <?php echo set_select('payment_method', 'Other'); ?>>Other</option>
                                    </optgroup>
                                </select>
                            </div>

                            <!-- Payment Date -->
                            <div class="form-group">
                                <label>Payment Date <span class="text-danger">*</span></label>
                                <input type="date" name="payment_date" class="form-control" value="<?php echo set_value('payment_date', date('Y-m-d')); ?>" required>
                            </div>

                            <!-- Document Attachment -->
                            <div class="form-group">
                                <label>Attach Payment Voucher (Optional)</label>
                                <div class="file-input-box">
                                    <input type="file" name="document" style="width:100%; font-size:12px;" accept="image/*,.pdf">
                                </div>
                            </div>

                            <!-- Note -->
                            <div class="form-group">
                                <label>Note / Transaction Ref</label>
                                <textarea name="note" class="form-control" rows="2" placeholder="e.g. TrxID: 9H8X7Y6Z..."><?php echo set_value('note'); ?></textarea>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="form-group" style="margin-top: 15px;">
                                <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-paper-plane"></i> Save Investment Entry</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE: Recent Investments Data Table -->
            <div class="col-md-7 col-xs-12">
                <div class="invest-table-box">
                    
                    <div class="invest-header">
                        <h3 class="box-title"><i class="fa fa-list-alt text-info"></i> Recent Investments</h3>
                        <a href="<?php echo site_url('admin/manage_investment/staff_list/pending'); ?>" class="btn btn-default btn-xs">View All List</a>
                    </div>

                    <div class="invest-body" style="padding: 10px 15px;">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover" style="font-size: 13px; margin-bottom: 0;">
                                <thead>
                                    <tr>
                                        <th style="width: 40px;" class="text-center">SL</th>
                                        <th style="width: 50px;">ID</th>
                                        <th>Date</th>
                                        <th>Investor</th>
                                        <th>Branch</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($recent_investments)): ?>
                                        <?php $sl = 1; ?>
                                        <?php foreach ($recent_investments as $row): ?>
                                            <?php 
                                                // Flexible extraction for array or object return types
                                                $id            = is_array($row) ? ($row['id'] ?? '') : ($row->id ?? '');
                                                $p_date        = is_array($row) ? ($row['payment_date'] ?? $row['created_at'] ?? date('Y-m-d')) : ($row->payment_date ?? $row->created_at ?? date('Y-m-d'));
                                                $investor_name = is_array($row) ? ($row['investor_name'] ?? $row['staff_name'] ?? $row['name'] ?? 'N/A') : ($row->investor_name ?? $row->staff_name ?? $row->name ?? 'N/A');
                                                $branch_name   = is_array($row) ? ($row['branch_name'] ?? $row['hospital_branch'] ?? 'N/A') : ($row->branch_name ?? $row->hospital_branch ?? 'N/A');
                                                $amount        = is_array($row) ? ($row['investment_amount'] ?? $row['amount'] ?? 0) : ($row->investment_amount ?? $row->amount ?? 0);
                                                $status_val    = is_array($row) ? ($row['status'] ?? 'pending') : ($row->status ?? 'pending');
                                                $status        = strtolower($status_val);
                                            ?>
                                            <tr>
                                                <td class="text-center"><?php echo $sl++; ?></td>
                                                <td><strong>#<?php echo html_escape($id); ?></strong></td>
                                                <td><?php echo date('d M, Y', strtotime($p_date)); ?></td>
                                                <td><strong><?php echo html_escape($investor_name); ?></strong></td>
                                                <td><?php echo html_escape($branch_name); ?></td>
                                                <td><strong>৳<?php echo number_format((float)$amount, 2); ?></strong></td>
                                                <td>
                                                    <?php if ($status === 'approved'): ?>
                                                        <span class="label label-success">Approved</span>
                                                    <?php elseif ($status === 'rejected' || $status === 'denied'): ?>
                                                        <span class="label label-danger">Rejected</span>
                                                    <?php else: ?>
                                                        <span class="label label-warning">Pending</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <a href="<?php echo site_url('admin/manage_investment/view/' . $id); ?>" class="btn btn-info btn-xs" title="View Details">
                                                        <i class="fa fa-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center text-muted" style="padding: 20px;">
                                                <em>No investment records added yet.</em>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>

<!-- Select2 Initialization Script -->
<script>
    if (typeof jQuery !== 'undefined') {
        $(document).ready(function() {
            if ($.fn.select2) {
                $('.select2').select2({
                    placeholder: "-- Choose Investor --",
                    allowClear: true
                });
            }
        });
    }
</script>