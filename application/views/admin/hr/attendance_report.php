<div class="content-wrapper">
  
    <section class="content">
        <!-- Date Range Filter Form -->
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Filter Attendance Period</h3>
            </div>
            <div class="box-body">
                <form method="POST" action="<?php echo site_url('admin/attendance_controll/attendance_report'); ?>" class="form-inline">
                    <div class="form-group">
                        <label for="from_date">From Date: </label>
                        <input type="date" class="form-control" name="from_date" id="from_date" value="<?php echo html_escape($from_date); ?>" required>
                    </div>
                    <div class="form-group" style="margin-left: 15px;">
                        <label for="to_date">To Date: </label>
                        <input type="date" class="form-control" name="to_date" id="to_date" value="<?php echo html_escape($to_date); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm" style="margin-left: 15px;">
                        <i class="fa fa-search"></i> Generate Report
                    </button>

                    <!-- EXPORT EXCEL BUTTON -->
                    <a href="<?php echo site_url('admin/attendance_controll/export_attendance_excel?from_date=' . $from_date . '&to_date=' . $to_date); ?>" class="btn btn-success btn-sm" style="margin-left: 10px;">
                        <i class="fa fa-file-excel-o"></i> Export Excel
                    </a>
                </form>
            </div>
        </div>

        <!-- Attendance Report Table -->
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">Staff Attendance & Duty Hours Summary</h3>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr class="bg-gray">
                            <th>Employee ID</th>
                            <th>Staff Name</th>
                            <th>Role</th>
                            <th>Total Duty Hours</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($report_data)): ?>
                            <?php foreach ($report_data as $row): ?>
                                <tr>
                                    <td><?php echo html_escape($row['staff']['employee_id']); ?></td>
                                    <td><?php echo html_escape($row['staff']['name'] . ' ' . $row['staff']['surname']); ?></td>
                                    <td><?php echo html_escape($row['staff']['role']); ?></td>
                                    <td><strong class="text-primary"><?php echo $row['total_worked_formatted']; ?></strong></td>
                                    <td>
                                        <!-- REDIRECT ACTION LINK TO DETAILS PAGE -->
                                        <a href="<?php echo site_url('admin/attendance_controll/staff_attandance_page/' . $row['staff']['id'] . '?from_date=' . $from_date . '&to_date=' . $to_date); ?>" class="btn btn-xs btn-info">
                                            <i class="fa fa-eye"></i> View Daily Logs
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">No duty schedule records found for the selected period.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>