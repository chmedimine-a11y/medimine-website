<!-- Select2 CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" />
<style>
    /* Adjust Select2 styling to match AdminLTE/Bootstrap form controls */
    .select2-container--default .select2-selection--single {
        height: 34px !important;
        padding: 3px 6px;
        border-color: #d2d6de;
        border-radius: 0px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 26px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 32px;
    }
</style>

<div class="content-wrapper">
   
    <section class="content">
        <!-- Summary Box -->
        <div class="row">
            <div class="col-md-12">
                <div class="info-box bg-red">
                    <span class="info-box-icon"><i class="fa fa-minus-circle"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total System Penalty Imposed</span>
                        <span class="info-box-number" style="font-size: 24px;">BDT <?php echo number_format($total_penalty_amount, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Entry Form -->
            <div class="col-md-4">
                <div class="box box-danger">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-plus-circle"></i> Add New Duty Penalty</h3>
                    </div>
                    <form action="<?php echo base_url('admin/staff_salary_controller/add_penalty'); ?>" method="POST">
                        <div class="box-body">
                            <!-- Staff Member Search Select -->
                            <div class="form-group">
                                <label>Staff Member <span class="text-danger">*</span></label>
                                <select name="staff_id" class="form-control select2-staff" style="width: 100%;" required>
                                    <option value="">-- Type or Select Staff --</option>
                                    <?php foreach ($staffs as $s): ?>
                                        <option value="<?php echo $s['id']; ?>">
                                            <?php echo $s['employee_id']; ?> - <?php echo $s['name'] ?? $s['employee_id']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Salary Month Select -->
                            <div class="form-group">
                                <label>Salary Month <span class="text-danger">*</span></label>
                                <select name="salary_month_id" class="form-control select2-month" style="width: 100%;" required>
                                    <option value="">-- Select Month --</option>
                                    <?php foreach ($salary_months as $m): ?>
                                        <option value="<?php echo $m['id']; ?>">
                                            <?php echo $m['Month'] . ' ' . $m['year']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Date Penalty <span class="text-danger">*</span></label>
                                <input type="date" name="date_penalty" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>

                            <div class="form-group">
                                <label>Amount (BDT) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                            </div>

                            <div class="form-group">
                                <label>Reason / Note</label>
                                <textarea name="note" class="form-control" rows="3" placeholder="Enter reason for penalty..."></textarea>
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-danger btn-block"><i class="fa fa-save"></i> Save Penalty Record</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Record List with Pagination -->
            <div class="col-md-8">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-list"></i> Penalty History List</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Staff Name</th>
                                    <th>Salary Month</th>
                                    <th>Date Penalty</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($penalties)): foreach ($penalties as $p): ?>
                                    <tr>
                                        <td><?php echo $p['id']; ?></td>
                                        <td>
                                            <strong><?php echo $p['staff_name']; ?></strong>
                                        </td>
                                        <td><?php echo $p['Month'] . ' ' . $p['year']; ?></td>
                                        <td><?php echo date('d-M-Y', strtotime($p['date_penalty'])); ?></td>
                                        <td class="text-danger text-bold">BDT <?php echo number_format($p['amount'], 2); ?></td>
                                        <td>
                                            <button type="button" class="btn btn-xs btn-info btn-view-note" 
                                                    data-staff="<?php echo htmlspecialchars($p['staff_name']); ?>"
                                                    data-note="<?php echo htmlspecialchars($p['note'] ?? 'N/A'); ?>"
                                                    data-amount="<?php echo number_format($p['amount'], 2); ?>"
                                                    data-date="<?php echo date('d-M-Y', strtotime($p['date_penalty'])); ?>">
                                                <i class="fa fa-eye"></i> View
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr><td colspan="6" class="text-center text-muted">No penalty records found.</td></tr>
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

<!-- Details View Modal -->
<div class="modal fade" id="viewDetailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-red">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><i class="fa fa-info-circle"></i> Penalty Details</h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <tr><th>Staff Member:</th><td id="modal_staff"></td></tr>
                    <tr><th>Date Imposed:</th><td id="modal_date"></td></tr>
                    <tr><th>Amount:</th><td id="modal_amount" class="text-danger text-bold"></td></tr>
                    <tr><th>Reason / Note:</th><td id="modal_note"></td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-right" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- jQuery & Select2 Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2 search on Staff Member dropdown
    $('.select2-staff').select2({
        placeholder: "Search staff by ID or Name...",
        allowClear: true
    });

    // Initialize Select2 on Month dropdown
    $('.select2-month').select2({
        placeholder: "Select Salary Month",
        allowClear: true
    });

    // View Modal trigger
    $('.btn-view-note').click(function() {
        $('#modal_staff').text($(this).data('staff'));
        $('#modal_date').text($(this).data('date'));
        $('#modal_amount').text('BDT ' + $(this).data('amount'));
        $('#modal_note').text($(this).data('note'));
        $('#viewDetailModal').modal('show');
    });
});
</script>