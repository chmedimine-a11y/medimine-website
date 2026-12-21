<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/hr-modern.css">
<div class="content-wrapper hr-modern">
    <section class="content-header">
        <div class="hr-page-head">
            <div>
                <h1 class="hr-page-title">KPI Evaluation</h1>
                <p class="hr-page-subtitle">Record monthly role-wise scores and track recommendations.</p>
            </div>
        </div>
    </section>
    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?>
        <div class="hr-panel">
            <div class="hr-panel-head">
                <h3 class="hr-panel-title">Add Monthly KPI Score</h3>
            </div>
            <form method="post" action="<?php echo site_url('admin/hr/save_kpi'); ?>">
                <div class="hr-panel-body">
                    <?php echo $this->customlib->getCSRF(); ?>
                    <div class="hr-form-grid">
                        <div class="hr-field span-3">
                            <label>Month</label>
                            <input type="month" name="month" class="form-control" value="<?php echo date('Y-m', strtotime($month)); ?>" required>
                        </div>
                        <div class="hr-field span-5">
                            <label>Employee</label>
                            <select name="staff_id" class="form-control select2" required>
                                <option value="">Select</option>
                                <?php foreach ($staff as $member) { ?>
                                    <option value="<?php echo $member['id']; ?>"><?php echo html_escape(trim($member['name'] . ' ' . $member['surname']) . ' (' . $member['employee_id'] . ')'); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="hr-field span-4">
                            <label>Recommendation</label>
                            <input type="text" name="recommendation" class="form-control" placeholder="Promotion, training, retain">
                        </div>
                        <?php for ($i = 1; $i <= 8; $i++) { ?>
                            <div class="hr-field span-2">
                                <label>KPI <?php echo $i; ?></label>
                                <input type="number" min="0" max="10" step="0.01" name="kpi_<?php echo $i; ?>" class="form-control" value="0">
                            </div>
                        <?php } ?>
                        <div class="hr-field span-4">
                            <label>Remarks</label>
                            <input type="text" name="remarks" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="hr-panel-body" style="padding-top:0">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save KPI</button>
                </div>
            </form>
        </div>
        <div class="hr-panel">
            <div class="hr-panel-head">
                <h3 class="hr-panel-title">KPI Records</h3>
            </div>
            <div class="hr-panel-body">
                <form method="get" action="<?php echo site_url('admin/hr/kpi'); ?>" class="hr-filter-row">
                    <div class="hr-field">
                        <label>Month</label>
                        <input type="month" name="month" class="form-control" value="<?php echo date('Y-m', strtotime($month)); ?>">
                    </div>
                    <div class="hr-field">
                        <label>Employee</label>
                        <select name="staff_id" class="form-control select2">
                            <option value="">All Employees</option>
                            <?php foreach ($staff as $member) { ?>
                                <option value="<?php echo $member['id']; ?>" <?php echo ($staff_id == $member['id']) ? 'selected' : ''; ?>><?php echo html_escape(trim($member['name'] . ' ' . $member['surname']) . ' (' . $member['employee_id'] . ')'); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="hr-field">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-default"><i class="fa fa-search"></i> Filter</button>
                    </div>
                </form>
            </div>
            <div class="hr-table-wrap">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Total</th>
                            <th>Rating</th>
                            <th>Evaluator</th>
                            <th>Recommendation</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $row) { ?>
                            <tr>
                                <td><?php echo html_escape(date('M Y', strtotime($row['month']))); ?></td>
                                <td><?php echo html_escape(trim($row['name'] . ' ' . $row['surname']) . ' (' . $row['employee_id'] . ')'); ?></td>
                                <td><?php echo html_escape($row['department_name']); ?></td>
                                <td><?php echo html_escape($row['total_score']); ?></td>
                                <td><?php echo html_escape($row['rating']); ?></td>
                                <td><?php echo html_escape(trim($row['evaluator_name'] . ' ' . $row['evaluator_surname'])); ?></td>
                                <td><?php echo html_escape($row['recommendation']); ?></td>
                                <td>
                                    <?php if ($this->rbac->hasPrivilege('hr_kpi_evaluation', 'can_delete')) { ?>
                                        <a href="<?php echo site_url('admin/hr/delete_kpi/' . $row['id']); ?>" class="btn btn-default btn-xs" onclick="return confirm('Delete this KPI evaluation?')"><i class="fa fa-trash"></i></a>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if (empty($records)) { ?>
                            <tr><td colspan="8" class="hr-empty">No KPI records found.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
