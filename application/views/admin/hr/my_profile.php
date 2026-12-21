<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/hr-modern.css?v=20260512">
<div class="content-wrapper hr-modern">
    <section class="content-header">
        <div class="hr-page-head">
            <div>
                <h1 class="hr-page-title"><?php echo !empty($is_self_profile) ? 'My HR Profile' : 'Employee HR Profile'; ?></h1>
                <p class="hr-page-subtitle"><?php echo !empty($is_self_profile) ? 'Your own profile, attendance, leave, payroll and KPI information.' : 'Detailed employee profile, attendance, leave, payroll and KPI information.'; ?></p>
            </div>
            <form method="get" action="<?php echo !empty($is_self_profile) ? site_url('admin/hr/my_profile') : site_url('admin/hr/profile/' . $staff['id']); ?>" class="hr-filter-row">
                <div class="hr-field">
                    <input type="month" name="month" class="form-control" value="<?php echo date('Y-m', strtotime($month)); ?>">
                </div>
                <button type="submit" class="btn btn-default"><i class="fa fa-search"></i> Filter</button>
            </form>
        </div>
    </section>
    <section class="content">
        <div class="hr-panel hr-self-profile">
            <div class="hr-panel-head">
                <div>
                    <h3 class="hr-panel-title"><?php echo html_escape(trim($staff['name'] . ' ' . $staff['surname'])); ?></h3>
                    <p class="hr-muted-line"><?php echo html_escape($staff['employee_id']); ?> · <?php echo html_escape(!empty($staff['designation']) ? $staff['designation'] : 'Designation not set'); ?></p>
                </div>
                <div class="hr-action-row">
                    <?php if (!empty($is_self_profile)) { ?>
                        <a href="<?php echo site_url('admin/staff/leaverequest'); ?>" class="btn btn-sm btn-primary"><i class="fa fa-calendar-plus-o"></i> Apply Leave</a>
                    <?php } else { ?>
                        <a href="<?php echo site_url('admin/hr/employee_master?edit_staff_id=' . $staff['id']); ?>" class="btn btn-sm btn-primary"><i class="fa fa-pencil"></i> Update HR Profile</a>
                        <a href="<?php echo site_url('admin/staff/edit/' . $staff['id']); ?>" class="btn btn-sm btn-default"><i class="fa fa-user"></i> User Access</a>
                    <?php } ?>
                </div>
            </div>
            <div class="hr-panel-body">
                <div class="hr-profile-grid">
                    <div><span>Employee ID</span><strong><?php echo html_escape($staff['employee_id']); ?></strong></div>
                    <div><span>Email</span><strong><?php echo html_escape($staff['email']); ?></strong></div>
                    <div><span>Department</span><strong><?php echo html_escape(!empty($staff['department']) ? $staff['department'] : 'Not Set'); ?></strong></div>
                    <div><span>Designation</span><strong><?php echo html_escape(!empty($staff['designation']) ? $staff['designation'] : 'Not Set'); ?></strong></div>
                    <div><span>Joining Date</span><strong><?php echo html_escape(!empty($staff['date_of_joining']) ? $staff['date_of_joining'] : 'Not Set'); ?></strong></div>
                    <div><span>Contact</span><strong><?php echo html_escape(!empty($staff['contact_no']) ? $staff['contact_no'] : 'Not Set'); ?></strong></div>
                    <div><span>Branch</span><strong><?php echo html_escape(!empty($profile['branch_name']) ? $profile['branch_name'] : $staff['location']); ?></strong></div>
                    <div><span>Weekly Off</span><strong><?php echo html_escape(!empty($profile['weekly_off']) ? $profile['weekly_off'] : 'Not Set'); ?></strong></div>
                    <div><span>Duty Hours</span><strong><?php echo html_escape(!empty($profile['duty_hours']) ? $profile['duty_hours'] : 'Not Set'); ?></strong></div>
                    <div><span>Payment Type</span><strong><?php echo html_escape(!empty($profile['payment_type']) ? $profile['payment_type'] : 'Normal'); ?></strong></div>
                    <div><span>Gross Salary</span><strong><?php echo number_format((float) (!empty($profile['gross_salary']) ? $profile['gross_salary'] : 0), 2); ?></strong></div>
                    <div><span>Basic Salary</span><strong><?php echo number_format((float) (!empty($profile['basic_salary']) ? $profile['basic_salary'] : $staff['basic_salary']), 2); ?></strong></div>
                    <div><span>Hourly Rate</span><strong><?php echo number_format((float) (!empty($profile['hourly_rate']) ? $profile['hourly_rate'] : 0), 2); ?></strong></div>
                    <div><span>Status</span><strong><span class="hr-status hr-status-green"><?php echo html_escape(!empty($profile['employment_status']) ? $profile['employment_status'] : 'Active'); ?></span></strong></div>
                </div>
            </div>
        </div>

        <div class="hr-grid-2">
            <div class="hr-panel">
                <div class="hr-panel-head"><h3 class="hr-panel-title">My Attendance</h3></div>
                <div class="hr-table-wrap">
                    <table class="table table-bordered table-striped">
                        <thead><tr><th>Date</th><th>Status</th><th>In</th><th>Out</th><th>Remark</th></tr></thead>
                        <tbody>
                            <?php foreach ($attendance as $row) { ?>
                                <tr>
                                    <td><?php echo html_escape($row['date']); ?></td>
                                    <td><?php echo html_escape($row['type']); ?></td>
                                    <td><?php echo html_escape($row['in_time']); ?></td>
                                    <td><?php echo html_escape($row['out_time']); ?></td>
                                    <td><?php echo html_escape($row['remark']); ?></td>
                                </tr>
                            <?php } ?>
                            <?php if (empty($attendance)) { ?><tr><td colspan="5" class="hr-empty">No attendance found for this month.</td></tr><?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="hr-panel">
                <div class="hr-panel-head"><h3 class="hr-panel-title">My Leave Requests</h3></div>
                <div class="hr-table-wrap">
                    <table class="table table-bordered table-striped">
                        <thead><tr><th>Leave</th><th>From</th><th>To</th><th>Days</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($leaves, 0, 8) as $row) { ?>
                                <tr>
                                    <td><?php echo html_escape($row['type']); ?></td>
                                    <td><?php echo html_escape($row['leave_from']); ?></td>
                                    <td><?php echo html_escape($row['leave_to']); ?></td>
                                    <td><?php echo html_escape($row['leave_days']); ?></td>
                                    <td><span class="hr-status"><?php echo html_escape($row['status']); ?></span></td>
                                </tr>
                            <?php } ?>
                            <?php if (empty($leaves)) { ?><tr><td colspan="5" class="hr-empty">No leave request found.</td></tr><?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="hr-grid-2">
            <div class="hr-panel">
                <div class="hr-panel-head"><h3 class="hr-panel-title">My Payroll</h3></div>
                <div class="hr-table-wrap">
                    <table class="table table-bordered table-striped">
                        <thead><tr><th>Month</th><th>Year</th><th>Net Salary</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($payroll, 0, 8) as $row) { ?>
                                <tr><td><?php echo html_escape($row['month']); ?></td><td><?php echo html_escape($row['year']); ?></td><td><?php echo number_format((float) $row['net_salary'], 2); ?></td><td><span class="hr-status"><?php echo html_escape($row['status']); ?></span></td></tr>
                            <?php } ?>
                            <?php if (empty($payroll)) { ?><tr><td colspan="4" class="hr-empty">No payroll record found.</td></tr><?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="hr-panel">
                <div class="hr-panel-head"><h3 class="hr-panel-title">My KPI</h3></div>
                <div class="hr-table-wrap">
                    <table class="table table-bordered table-striped">
                        <thead><tr><th>Month</th><th>Total</th><th>Rating</th><th>Recommendation</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($kpis, 0, 8) as $row) { ?>
                                <tr><td><?php echo html_escape(date('M Y', strtotime($row['month']))); ?></td><td><?php echo html_escape($row['total_score']); ?></td><td><?php echo html_escape($row['rating']); ?></td><td><?php echo html_escape($row['recommendation']); ?></td></tr>
                            <?php } ?>
                            <?php if (empty($kpis)) { ?><tr><td colspan="4" class="hr-empty">No KPI record found.</td></tr><?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
