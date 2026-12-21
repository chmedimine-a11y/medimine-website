<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/hr-modern.css">
<div class="content-wrapper hr-modern">
    <section class="content-header">
        <div class="hr-page-head">
            <div>
                <h1 class="hr-page-title">HR Dashboard</h1>
                <p class="hr-page-subtitle">Monthly workforce, attendance, payroll, KPI and discipline overview.</p>
            </div>
        </div>
    </section>
    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?>
        <div class="hr-panel">
            <div class="hr-panel-head">
                <h3 class="hr-panel-title">Monthly Summary</h3>
            </div>
            <form method="get" action="<?php echo site_url('admin/hr/dashboard'); ?>">
                <div class="hr-panel-body">
                    <div class="hr-filter-row">
                        <div class="hr-field">
                            <label>Reporting Month</label>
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
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Filter</button>
                        </div>
                    </div>
                    <div class="hr-metrics" style="margin-top:18px">
                        <?php
                        $category_counts = !empty($summary['category_counts']) ? $summary['category_counts'] : array();
                        $cards = array(
                            array('label' => 'HR Active People', 'value' => $summary['active_staff'], 'icon' => 'fa-users', 'color' => 'hr-metric-blue'),
                            array('label' => 'Regular Staff', 'value' => isset($category_counts['Regular Staff']) ? $category_counts['Regular Staff'] : 0, 'icon' => 'fa-user', 'color' => 'hr-metric-green'),
                            array('label' => 'Employee Doctor', 'value' => isset($category_counts['Employee Doctor']) ? $category_counts['Employee Doctor'] : 0, 'icon' => 'fa-user-md', 'color' => 'hr-metric-teal'),
                            array('label' => 'Authority', 'value' => isset($category_counts['Authority / Management']) ? $category_counts['Authority / Management'] : 0, 'icon' => 'fa-briefcase', 'color' => 'hr-metric-slate'),
                            array('label' => 'Chamber Doctor', 'value' => isset($category_counts['Chamber Doctor']) ? $category_counts['Chamber Doctor'] : 0, 'icon' => 'fa-stethoscope', 'color' => 'hr-metric-blue'),
                            array('label' => 'Present Days', 'value' => $summary['present_days'], 'icon' => 'fa-check', 'color' => 'hr-metric-green'),
                            array('label' => 'Absent Days', 'value' => $summary['absent_days'], 'icon' => 'fa-times', 'color' => 'hr-metric-red'),
                            array('label' => 'Late Entries', 'value' => $summary['late_entries'], 'icon' => 'fa-clock-o', 'color' => 'hr-metric-amber'),
                            array('label' => 'Pending Leaves', 'value' => $summary['pending_leaves'], 'icon' => 'fa-calendar', 'color' => 'hr-metric-slate'),
                            array('label' => 'Salary Payable', 'value' => number_format($summary['salary_payable'], 2), 'icon' => 'fa-money', 'color' => 'hr-metric-teal'),
                            array('label' => 'Average KPI', 'value' => $summary['average_kpi'], 'icon' => 'fa-line-chart', 'color' => 'hr-metric-blue'),
                            array('label' => 'Active Warnings', 'value' => $summary['active_warnings'], 'icon' => 'fa-exclamation-triangle', 'color' => 'hr-metric-red'),
                        );
                        foreach ($cards as $card) { ?>
                            <div class="hr-metric <?php echo $card['color']; ?>">
                                <div class="hr-metric-top">
                                    <span class="hr-metric-label"><?php echo $card['label']; ?></span>
                                    <span class="hr-metric-icon"><i class="fa <?php echo $card['icon']; ?>"></i></span>
                                </div>
                                <div class="hr-metric-value"><?php echo $card['value']; ?></div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </form>
        </div>
        <div class="hr-grid-2">
            <div class="hr-panel">
                <div class="hr-panel-head">
                    <h3 class="hr-panel-title">Recent KPI Evaluations</h3>
                    <a href="<?php echo site_url('admin/hr/kpi'); ?>" class="btn btn-default btn-sm">Open</a>
                </div>
                <div class="hr-table-wrap">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Total</th>
                                    <th>Rating</th>
                                    <th>Recommendation</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($kpis, 0, 8) as $row) { ?>
                                    <tr>
                                        <td><?php echo html_escape(trim($row['name'] . ' ' . $row['surname'])); ?> (<?php echo html_escape($row['employee_id']); ?>)</td>
                                        <td><?php echo html_escape($row['total_score']); ?></td>
                                        <td><?php echo html_escape($row['rating']); ?></td>
                                        <td><?php echo html_escape($row['recommendation']); ?></td>
                                    </tr>
                                <?php } ?>
                                <?php if (empty($kpis)) { ?>
                                    <tr><td colspan="4" class="hr-empty">No KPI evaluation found for this month.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                </div>
            </div>
            <div class="hr-panel">
                <div class="hr-panel-head">
                    <h3 class="hr-panel-title">Open Documents & Discipline</h3>
                    <a href="<?php echo site_url('admin/hr/documents'); ?>" class="btn btn-default btn-sm">Open</a>
                </div>
                <div class="hr-table-wrap">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Employee</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($documents, 0, 8) as $row) { ?>
                                    <tr>
                                        <td><?php echo html_escape($row['action_date']); ?></td>
                                        <td><?php echo html_escape(trim($row['name'] . ' ' . $row['surname'])); ?></td>
                                        <td><?php echo html_escape($row['action_type']); ?></td>
                                        <td><span class="hr-status"><?php echo html_escape($row['status']); ?></span></td>
                                    </tr>
                                <?php } ?>
                                <?php if (empty($documents)) { ?>
                                    <tr><td colspan="4" class="hr-empty">No open HR document or disciplinary record.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                </div>
            </div>
        </div>
    </section>
</div>
