<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" />

<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <!-- Salary Calculation Form -->
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Calculate Staff Salary</h3>
                    </div>
                    <form id="salary_form">
                        <div class="box-body">
                            <!-- Select Salary Month -->
                            <div class="form-group">
                                <label for="salary_month_id">Salary Month <span class="text-danger">*</span></label>
                                <select name="salary_month_id" id="salary_month_id" class="form-control select2" style="width: 100%;" required>
                                    <option value="">Select Month</option>
                                    <?php foreach ($salary_months as $month): ?>
                                        <option value="<?php echo $month['id']; ?>">
                                            <?php echo $month['Month'] . ' ' . $month['year']; ?> 
                                            (<?php echo $month['from_date'] . ' to ' . $month['to_date']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Select Staff -->
                            <div class="form-group">
                                <label for="staff_id">Select Staff <span class="text-danger">*</span></label>
                                <select name="staff_id" id="staff_id" class="form-control select2" style="width: 100%;" required>
                                    <option value="">Select Staff</option>
                                    <?php if (!empty($staffs)): ?>
                                        <?php foreach ($staffs as $staff): ?>
                                            <option value="<?php echo $staff['id']; ?>">
                                                <?php echo $staff['employee_id']; ?> - <?php echo $staff['name'] ?? $staff['employee_id']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <button type="button" id="btn_calculate" class="btn btn-primary btn-block">
                                <i class="fa fa-calculator"></i> Calculate Net Salary
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Display Calculated Salary Summary -->
            <div class="col-md-8">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Salary Summary</h3>
                    </div>
                    <div class="box-body">
                        <div id="salary_result_container" style="display: none;">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Staff Name:</th>
                                    <td id="res_staff_name" class="text-bold"></td>
                                </tr>
                                <tr>
                                    <th>Basic Salary:</th>
                                    <td>BDT <span id="res_basic_salary">0.00</span></td>
                                </tr>
                                <tr>
                                    <th>Duty Allowance (+):</th>
                                    <td class="text-success">+ BDT <span id="res_total_allowance">0.00</span></td>
                                </tr>
                                <tr>
                                    <th>Penalty (-):</th>
                                    <td class="text-danger">- BDT <span id="res_total_penalty">0.00</span></td>
                                </tr>
                                <tr class="bg-gray-light">
                                    <th>Net Payable Salary:</th>
                                    <td class="text-bold text-navy" style="font-size: 18px;">
                                        BDT <span id="res_final_salary">0.00</span>
                                    </td>
                                </tr>
                            </table>

                            <button type="button" id="btn_save_salary" class="btn btn-success btn-lg pull-right">
                                <i class="fa fa-save"></i> Save & Generate Salary
                            </button>
                        </div>

                        <div id="no_result_msg" class="text-center text-muted py-5">
                            <p>Select Salary Month and Staff, then click "Calculate Net Salary".</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Generated Salary History Tabs (Pending & Paid) -->
        <div class="row">
            <div class="col-md-12">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="active">
                            <a href="#tab_pending" data-toggle="tab">
                                <i class="fa fa-clock-o text-warning"></i> Pending Salaries 
                                <span class="label label-warning"><?php echo count($pending_salaries ?? []); ?></span>
                            </a>
                        </li>
                        <li>
                            <a href="#tab_paid" data-toggle="tab">
                                <i class="fa fa-check-circle text-success"></i> Paid Salaries 
                                <span class="label label-success"><?php echo count($paid_salaries ?? []); ?></span>
                            </a>
                        </li>
                        <li>
                            <a href="#tab_all" data-toggle="tab">
                                <i class="fa fa-list"></i> All History
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <!-- PENDING SALARIES TAB -->
                        <div class="tab-pane active" id="tab_pending">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered datatable">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Employee ID</th>
                                            <th>Staff Name</th>
                                            <th>Date Range</th>
                                            <th>Basic Salary</th>
                                            <th>Allowances</th>
                                            <th>Penalties</th>
                                            <th>Net Salary</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($pending_salaries)): foreach ($pending_salaries as $gs): ?>
                                            <tr>
                                                <td><?php echo $gs['id']; ?></td>
                                                <td><?php echo $gs['employee_id']; ?></td>
                                                <td><?php echo $gs['staff_name']; ?></td>
                                                <td><?php echo $gs['from_date'] . ' to ' . $gs['to_date']; ?></td>
                                                <td>BDT <?php echo number_format($gs['neat_salary'], 2); ?></td>
                                                <td>BDT <?php echo number_format($gs['total_merit_point'], 2); ?></td>
                                                <td>BDT <?php echo number_format($gs['total_demerit_point'], 2); ?></td>
                                                <td><strong>BDT <?php echo number_format($gs['total_salary'], 2); ?></strong></td>
                                                <td><span class="label label-warning"><?php echo $gs['status']; ?></span></td>
                                                <td>
                                                    <a href="<?php echo site_url('admin/staff_salary_controller/print_invoice/' . (int) $gs['id']); ?>" target="_blank" rel="noopener" class="btn btn-xs btn-info" title="Open PDF salary invoice for printing">
                                                        <i class="fa fa-print" aria-hidden="true"></i> Invoice
                                                    </a>
                                                    <a href="<?php echo base_url('admin/staff_salary_controller/change_status/' . $gs['id'] . '/Paid'); ?>" class="btn btn-xs btn-success" onclick="return confirm('Mark this salary as Paid?');">
                                                        <i class="fa fa-check"></i> Mark as Paid
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; else: ?>
                                            <tr>
                                                <td colspan="10" class="text-center">No pending salary records found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- PAID SALARIES TAB -->
                        <div class="tab-pane" id="tab_paid">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered datatable">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Employee ID</th>
                                            <th>Staff Name</th>
                                            <th>Date Range</th>
                                            <th>Basic Salary</th>
                                            <th>Allowances</th>
                                            <th>Penalties</th>
                                            <th>Net Salary</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($paid_salaries)): foreach ($paid_salaries as $gs): ?>
                                            <tr>
                                                <td><?php echo $gs['id']; ?></td>
                                                <td><?php echo $gs['employee_id']; ?></td>
                                                <td><?php echo $gs['staff_name']; ?></td>
                                                <td><?php echo $gs['from_date'] . ' to ' . $gs['to_date']; ?></td>
                                                <td>BDT <?php echo number_format($gs['neat_salary'], 2); ?></td>
                                                <td>BDT <?php echo number_format($gs['total_merit_point'], 2); ?></td>
                                                <td>BDT <?php echo number_format($gs['total_demerit_point'], 2); ?></td>
                                                <td><strong>BDT <?php echo number_format($gs['total_salary'], 2); ?></strong></td>
                                                <td><span class="label label-success"><?php echo $gs['status']; ?></span></td>
                                                <td>
                                                    <a href="<?php echo site_url('admin/staff_salary_controller/print_invoice/' . (int) $gs['id']); ?>" target="_blank" rel="noopener" class="btn btn-xs btn-info" title="Open PDF salary invoice for printing">
                                                        <i class="fa fa-print" aria-hidden="true"></i> Invoice
                                                    </a>
                                                    <a href="<?php echo base_url('admin/staff_salary_controller/change_status/' . $gs['id'] . '/Pending'); ?>" class="btn btn-xs btn-warning" onclick="return confirm('Revert status back to Pending?');">
                                                        <i class="fa fa-undo"></i> Mark Pending
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; else: ?>
                                            <tr>
                                                <td colspan="10" class="text-center">No paid salary records found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- ALL HISTORY TAB -->
                        <div class="tab-pane" id="tab_all">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered datatable">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Employee ID</th>
                                            <th>Staff Name</th>
                                            <th>Date Range</th>
                                            <th>Basic Salary</th>
                                            <th>Allowances</th>
                                            <th>Penalties</th>
                                            <th>Net Salary</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($generated_salaries)): foreach ($generated_salaries as $gs): ?>
                                            <tr>
                                                <td><?php echo $gs['id']; ?></td>
                                                <td><?php echo $gs['employee_id']; ?></td>
                                                <td><?php echo $gs['staff_name']; ?></td>
                                                <td><?php echo $gs['from_date'] . ' to ' . $gs['to_date']; ?></td>
                                                <td>BDT <?php echo number_format($gs['neat_salary'], 2); ?></td>
                                                <td>BDT <?php echo number_format($gs['total_merit_point'], 2); ?></td>
                                                <td>BDT <?php echo number_format($gs['total_demerit_point'], 2); ?></td>
                                                <td><strong>BDT <?php echo number_format($gs['total_salary'], 2); ?></strong></td>
                                                <td>
                                                    <span class="label label-<?php echo ($gs['status'] === 'Paid') ? 'success' : 'warning'; ?>">
                                                        <?php echo $gs['status']; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('Y-m-d H:i', strtotime($gs['created_at'])); ?></td>
                                                <td>
                                                    <a href="<?php echo site_url('admin/staff_salary_controller/print_invoice/' . (int) $gs['id']); ?>" target="_blank" rel="noopener" class="btn btn-xs btn-info" title="Open PDF salary invoice for printing">
                                                        <i class="fa fa-print" aria-hidden="true"></i> Invoice
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; else: ?>
                                            <tr>
                                                <td colspan="11" class="text-center">No salary records generated yet.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Select an option",
        allowClear: true
    });

    $('#btn_calculate').click(function() {
        var staff_id = $('#staff_id').val();
        var salary_month_id = $('#salary_month_id').val();

        if (!staff_id || !salary_month_id) {
            alert('Please select both Salary Month and Staff.');
            return;
        }

        $.ajax({
            url: "<?php echo base_url('admin/staff_salary_controller/calculate_salary_ajax'); ?>",
            type: "POST",
            dataType: "JSON",
            data: {
                staff_id: staff_id,
                salary_month_id: salary_month_id
            },
            success: function(response) {
                if (response.status === 'success') {
                    var data = response.data;
                    $('#res_staff_name').text(data.staff_name + ' (' + data.employee_id + ')');
                    $('#res_basic_salary').text(parseFloat(data.basic_salary).toFixed(2));
                    $('#res_total_allowance').text(parseFloat(data.total_allowance).toFixed(2));
                    $('#res_total_penalty').text(parseFloat(data.total_penalty).toFixed(2));
                    $('#res_final_salary').text(parseFloat(data.final_salary).toFixed(2));

                    $('#no_result_msg').hide();
                    $('#salary_result_container').show();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Server request failed.');
            }
        });
    });

    $('#btn_save_salary').click(function() {
        var staff_id = $('#staff_id').val();
        var salary_month_id = $('#salary_month_id').val();

        if (!staff_id || !salary_month_id) {
            alert('Missing parameters.');
            return;
        }

        $.ajax({
            url: "<?php echo base_url('admin/staff_salary_controller/save_generated_salary'); ?>",
            type: "POST",
            dataType: "JSON",
            data: {
                staff_id: staff_id,
                salary_month_id: salary_month_id
            },
            success: function(response) {
                if (response.status === 'success') {
                    alert(response.message);
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Server error.');
            }
        });
    });
});
</script>