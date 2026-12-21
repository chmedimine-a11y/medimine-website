<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/hr-modern.css">
<div class="content-wrapper hr-modern">
    <section class="content-header">
        <div class="hr-page-head">
            <div>
                <h1 class="hr-page-title">Payroll Automation</h1>
                <p class="hr-page-subtitle">Preview monthly salary from employee master, attendance and approved leave data.</p>
            </div>
        </div>
    </section>
    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?>
        <div class="hr-panel">
            <div class="hr-panel-head">
                <h3 class="hr-panel-title">Payroll Preview</h3>
            </div>
            <div class="hr-panel-body">
                <form method="get" action="<?php echo site_url('admin/hr/payroll_automation'); ?>" class="hr-filter-row">
                    <div class="hr-field">
                        <label>Month</label>
                        <input type="month" name="month" class="form-control" value="<?php echo date('Y-m', strtotime($month)); ?>">
                    </div>
                    <div class="hr-field">
                        <label>Branch</label>
                        <select name="branch" class="form-control">
                            <option value="">All</option>
                            <?php foreach ($branches as $branch_row) { ?>
                                <option value="<?php echo html_escape($branch_row['branch_name']); ?>" <?php echo ($branch == $branch_row['branch_name']) ? 'selected' : ''; ?>><?php echo html_escape($branch_row['branch_name']); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="hr-field">
                        <label>Category</label>
                        <select name="category" class="form-control">
                            <option value="">All Payroll Categories</option>
                            <?php foreach ($payroll_categories as $cat) { ?>
                                <option value="<?php echo html_escape($cat); ?>" <?php echo ($category == $cat) ? 'selected' : ''; ?>><?php echo html_escape($cat); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="hr-field"><label>&nbsp;</label><button type="submit" class="btn btn-default"><i class="fa fa-search"></i> Preview</button></div>
                </form>
                <form method="post" action="<?php echo site_url('admin/hr/generate_payroll_automation'); ?>" style="margin-top:12px">
                    <?php echo $this->customlib->getCSRF(); ?>
                    <input type="hidden" name="month" value="<?php echo html_escape($month); ?>">
                    <input type="hidden" name="branch" value="<?php echo html_escape($branch); ?>">
                    <input type="hidden" name="category" value="<?php echo html_escape($category); ?>">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-calculator"></i> Generate Draft Payroll</button>
                </form>
            </div>
            <div class="hr-table-wrap">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Employee</th><th>Branch</th><th>Department</th><th>Gross/Hourly</th><th>Present</th><th>Absent</th><th>LWP</th><th>Daily</th><th>Deduction</th><th>Bonus</th><th>Net Payable</th><th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $row) { ?>
                            <tr>
                                <td><?php echo html_escape($row['employee_name'] . ' (' . $row['employee_id'] . ')'); ?></td>
                                <td><?php echo html_escape($row['branch_name']); ?></td>
                                <td><?php echo html_escape($row['department_name']); ?></td>
                                <td><?php echo number_format($row['gross_salary'], 2); ?></td>
                                <td><?php echo html_escape($row['present_days']); ?></td>
                                <td><?php echo html_escape($row['absent_days']); ?></td>
                                <td><?php echo html_escape($row['lwp_days']); ?></td>
                                <td><?php echo number_format($row['daily_salary'], 2); ?></td>
                                <td><?php echo number_format($row['deduction'], 2); ?></td>
                                <td><?php echo number_format($row['bonus_incentive'], 2); ?></td>
                                <td><strong><?php echo number_format($row['net_payable'], 2); ?></strong></td>
                                <td><span class="hr-status"><?php echo html_escape($row['payment_status']); ?></span></td>
                            </tr>
                        <?php } ?>
                        <?php if (empty($records)) { ?><tr><td colspan="12" class="hr-empty">No payroll row found for this filter.</td></tr><?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
