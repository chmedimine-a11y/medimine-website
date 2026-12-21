<div class="content-wrapper">
   
    <section class="content">
        <!-- Month Selection Box -->
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-calendar"></i> Select Salary Month</h3>
            </div>
            <div class="box-body">
                <form action="<?php echo site_url('admin/auto_generated_salary'); ?>" method="post">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group">
                                <label>Salary Period / Month</label>
                                <select name="salary_month_id" class="form-control" required>
                                    <option value="">-- Select Salary Month --</option>
                                    <?php foreach ($salary_months as $sm): ?>
                                        <option value="<?php echo $sm['id']; ?>" <?php echo ($selected_month_id == $sm['id']) ? 'selected' : ''; ?>>
                                            <?php echo $sm['Month'] . " " . $sm['year'] . " (" . $sm['from_date'] . " to " . $sm['to_date'] . ")"; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label>&nbsp;</label><br>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-refresh"></i> Generate Salary</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Calculated Payroll Summary Table -->
        <?php if (!empty($payroll_summary)): ?>
        <div class="box box-success">
            <div class="box-header with-border" style="display:flex; justify-content:space-between; align-items:center;">
                <h3 class="box-title"><i class="fa fa-list-alt"></i> Generated Payroll Sheet</h3>
                <a href="<?php echo site_url('admin/auto_generated_salary/export_payroll_excel/' . $selected_month_id); ?>" class="btn btn-success btn-sm">
                    <i class="fa fa-file-excel-o"></i> Export to Excel (.xlsx)
                </a>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-bordered custom-salary-table">
                    <thead>
                        <tr>
                            <th style="background-color: #1e3799; color: white;">Emp ID</th>
                            <th style="background-color: #1e3799; color: white;">Staff Name</th>
                            <th style="background-color: #1e3799; color: white;">Department</th>
                            <th style="background-color: #1e3799; color: white;">Basic Salary</th>
                            <th style="background-color: #1e3799; color: white;">Total Days</th>
                            <th style="background-color: #1e3799; color: white;">Per Day Rate</th>
                            <th style="background-color: #1e3799; color: white;">Late Entry</th>
                            <th style="background-color: #1e3799; color: white;">Early Exit</th>
                            <th style="background-color: #1e3799; color: white;">Missing Punch</th>
                            <th style="background-color: #1e3799; color: white;">Total Deduction</th>
                            <th style="background-color: #1e3799; color: white;">Allowance</th>
                            <th style="background-color: #1e3799; color: white;">Penalty</th>
                            <th style="background-color: #1e3799; color: white;">Net Payable</th>
                            <th style="background-color: #1e3799; color: white;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payroll_summary as $row): ?>
                            <tr>
                                <td><strong><?php echo $row['employee_id']; ?></strong></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['department']; ?></td>
                                <td><strong><?php echo number_format($row['basic_salary'], 2); ?></strong></td>
                                <td><?php echo $row['total_days']; ?></td>
                                <td><?php echo number_format($row['per_day_rate'], 2); ?></td>
                                <td style="color:#e74c3c;"><?php echo $row['late_entry_days']; ?> / -<?php echo number_format($row['late_entry_amount'], 2); ?></td>
                                <td style="color:#e74c3c;"><?php echo $row['early_exit_days']; ?> / -<?php echo number_format($row['early_exit_amount'], 2); ?></td>
                                <td style="color:#e74c3c;"><?php echo $row['missing_punch_days']; ?> / -<?php echo number_format($row['missing_punch_amount'], 2); ?></td>
                                <td style="color:#e74c3c; font-weight:bold;"><?php echo $row['late_deduction_days']; ?> / -<?php echo number_format($row['late_deduction_amount'], 2); ?></td>
                                <td style="color:#27ae60;">+<?php echo number_format($row['allowance'], 2); ?></td>
                                <td style="color:#e74c3c;">-<?php echo number_format($row['penalty'], 2); ?></td>
                                <td style="background-color: #e8f8f5; font-weight: bold; color: #1e7e34; font-size:14px;">
                                    <?php echo number_format($row['net_salary'], 2); ?>
                                </td>
                                <td>
                                    <a href="<?php echo site_url('admin/auto_generated_salary/print_payslip/' . $row['staff_id'] . '/' . $row['salary_month_id']); ?>" target="_blank" class="btn btn-info btn-xs" title="Download / Print Invoice"><i class="fa fa-print"></i> Invoice</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </section>
</div>

<style>
.custom-salary-table th {
    text-align: center;
    vertical-align: middle !important;
}
.custom-salary-table td {
    text-align: center;
    vertical-align: middle !important;
}
</style>