<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" />

<div class="content-wrapper">
    <section class="content">
        <!-- Dashboard Summary Widget -->
        <div class="row">
            <div class="col-md-12">
                <div class="info-box bg-green">
                    <span class="info-box-icon"><i class="fa fa-plus-circle"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total System Allowance Awarded</span>
                        <span class="info-box-number" style="font-size: 24px;">BDT <?php echo number_format($total_allowance_amount, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Add Allowance Form -->
            <div class="col-md-4">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-plus-circle"></i> Add Duty Allowance</h3>
                    </div>
                    <form action="<?php echo base_url('admin/staff_salary_controller/add_allowance'); ?>" method="POST">
                        <div class="box-body">
                            <div class="form-group">
                                <label>Staff Member <span class="text-danger">*</span></label>
                                <select name="staff_id" class="form-control select2" style="width: 100%;" required>
                                    <option value="">Search & Select Staff</option>
                                    <?php foreach ($staffs as $s): ?>
                                        <option value="<?php echo $s['id']; ?>"><?php echo $s['employee_id']; ?> - <?php echo $s['name'] ?? $s['employee_id']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Salary Month <span class="text-danger">*</span></label>
                                <select name="salary_month_id" class="form-control select2" style="width: 100%;" required>
                                    <option value="">Select Month</option>
                                    <?php foreach ($salary_months as $m): ?>
                                        <option value="<?php echo $m['id']; ?>"><?php echo $m['Month'] . ' ' . $m['year']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Date Allowance <span class="text-danger">*</span></label>
                                <input type="date" name="date_allowance" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>

                            <div class="form-group">
                                <label>Amount (BDT) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                            </div>

                            <div class="form-group">
                                <label>Reason / Note</label>
                                <textarea name="note" class="form-control" rows="3" placeholder="Enter reason for allowance..."></textarea>
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-success btn-block"><i class="fa fa-save"></i> Save Allowance Record</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Allowance History List -->
            <div class="col-md-8">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-list"></i> Allowance History Records</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Staff Name</th>
                                    <th>Month</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($allowances)): foreach ($allowances as $a): ?>
                                    <tr>
                                        <td><?php echo $a['id']; ?></td>
                                        <td>
                                            <strong><?php echo $a['staff_name']; ?></strong><br>
                                            <small class="text-muted"><?php echo $a['employee_id']; ?></small>
                                        </td>
                                        <td><?php echo $a['Month'] . ' ' . $a['year']; ?></td>
                                        <td><?php echo date('d-M-Y', strtotime($a['date_allowance'])); ?></td>
                                        <td class="text-success text-bold">BDT <?php echo number_format($a['amount'], 2); ?></td>
                                        <td>
                                            <button type="button" class="btn btn-xs btn-info btn-view-note" 
                                                    data-staff="<?php echo htmlspecialchars($a['staff_name']); ?>"
                                                    data-note="<?php echo htmlspecialchars($a['note'] ?? 'No note recorded'); ?>"
                                                    data-amount="<?php echo number_format($a['amount'], 2); ?>"
                                                    data-date="<?php echo date('d-M-Y', strtotime($a['date_allowance'])); ?>">
                                                <i class="fa fa-eye"></i> View
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr><td colspan="6" class="text-center text-muted">No allowance records found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="box-footer clearfix">
                        <div class="pull-right">
                            <?php echo $pagination; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- View Details Modal -->
<div class="modal fade" id="viewDetailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-green">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><i class="fa fa-info-circle"></i> Allowance Details</h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <tr><th>Staff Member:</th><td id="modal_staff"></td></tr>
                    <tr><th>Allowance Date:</th><td id="modal_date"></td></tr>
                    <tr><th>Amount:</th><td id="modal_amount" class="text-success text-bold"></td></tr>
                    <tr><th>Reason / Note:</th><td id="modal_note"></td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-right" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({ placeholder: "Search & Select Option", allowClear: true });

    $('.btn-view-note').click(function() {
        $('#modal_staff').text($(this).data('staff'));
        $('#modal_date').text($(this).data('date'));
        $('#modal_amount').text('BDT ' + $(this).data('amount'));
        $('#modal_note').text($(this).data('note'));
        $('#viewDetailModal').modal('show');
    });
});
</script>