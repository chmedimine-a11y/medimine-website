<?php
$profile = !empty($edit_profile) ? $edit_profile : array();
$form_open = $show_form || !empty($profile);
$value = function ($key, $default = '') use ($profile) {
    return isset($profile[$key]) && $profile[$key] !== '' ? $profile[$key] : $default;
};
$selected = function ($key, $option, $default = '') use ($value) {
    return $value($key, $default) == $option ? 'selected' : '';
};
?>
<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/hr-modern.css">
<div class="content-wrapper hr-modern">
    <section class="content-header">
        <div class="hr-page-head">
            <div>
                <h1 class="hr-page-title">Employee List</h1>
                <p class="hr-page-subtitle">Segmented people list for staff, employee doctors, chamber doctors and authority.</p>
            </div>
            <div class="hr-action-row">
                <a href="<?php echo site_url('admin/hr/employee_master_export'); ?>" class="btn btn-default"><i class="fa fa-download"></i> Export</a>
                <button type="button" class="btn btn-default" data-toggle="modal" data-target="#employeeMasterImport"><i class="fa fa-upload"></i> Import</button>
                <a href="<?php echo site_url('admin/staff'); ?>" class="btn btn-primary"><i class="fa fa-users"></i> User Directory</a>
            </div>
        </div>
    </section>
    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?>

        <div class="modal fade" id="employeeMasterImport" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form method="post" action="<?php echo site_url('admin/hr/employee_master_import'); ?>" enctype="multipart/form-data">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <h4 class="modal-title">Import Employee Master CSV</h4>
                        </div>
                        <div class="modal-body">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="form-group">
                                <label>CSV File</label>
                                <input type="file" name="employee_master_file" class="form-control" accept=".csv" required>
                            </div>
                            <p class="text-muted mb0">Export first, edit the CSV, then import it here. Employee ID is used to match records; department, designation and specialist can be edited by name.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-upload"></i> Import</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="hr-panel">
            <div class="hr-panel-body">
                <div class="hr-segment-toolbar">
                    <?php $first_segment = true; foreach ($segments as $segment_name => $rows) { ?>
                        <button type="button" class="btn <?php echo $first_segment ? 'btn-primary' : 'btn-default'; ?> hr-segment-btn" data-segment="<?php echo html_escape(urlencode($segment_name)); ?>"><?php echo html_escape($segment_name); ?> <span class="hr-count"><?php echo count($rows); ?></span></button>
                    <?php $first_segment = false; } ?>
                    <input type="text" id="hrEmployeeSearch" class="form-control hr-segment-search" placeholder="Search employee, branch, department">
                </div>
            </div>
        </div>

        <?php if ($form_open) { ?>
            <div class="hr-panel">
                <div class="hr-panel-head">
                    <h3 class="hr-panel-title"><?php echo !empty($profile) ? 'Update Employee Profile' : 'Add Employee Profile'; ?></h3>
                    <a href="<?php echo site_url('admin/hr/employee_master'); ?>" class="btn btn-default btn-sm"><i class="fa fa-times"></i> Close</a>
                </div>
                <form method="post" action="<?php echo site_url('admin/hr/save_employee_profile'); ?>">
                    <div class="hr-panel-body">
                        <?php echo $this->customlib->getCSRF(); ?>

                        <div class="hr-form-section">
                            <div class="hr-section-head"><h4>Identity & Category</h4></div>
                            <div class="hr-form-grid">
                                <div class="hr-field span-4">
                                    <label>Employee / User</label>
                                    <select name="staff_id" class="form-control select2" required>
                                        <option value="">Select</option>
                                        <?php foreach ($staff as $member) { ?>
                                            <option value="<?php echo $member['id']; ?>" <?php echo $value('staff_id') == $member['id'] ? 'selected' : ''; ?>><?php echo html_escape(trim($member['name'] . ' ' . $member['surname']) . ' (' . $member['employee_id'] . ')'); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="hr-field span-2">
                                    <label>HR Employee</label>
                                    <div class="hr-checkline"><label><input type="checkbox" name="is_hr_employee" value="1" <?php echo (int) $value('is_hr_employee', 0) === 1 ? 'checked' : ''; ?>> Include in HR</label></div>
                                </div>
                                <div class="hr-field span-3">
                                    <label>Category</label>
                                    <select name="employment_category" class="form-control">
                                        <?php foreach (array('Regular Staff', 'Employee Doctor', 'Chamber Doctor', 'Authority / Management', 'System User') as $option) { ?>
                                            <option <?php echo $selected('employment_category', $option, 'Regular Staff'); ?>><?php echo $option; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="hr-field span-3">
                                    <label>Employment Status</label>
                                    <select name="employment_status" class="form-control">
                                        <?php foreach (array('Active', 'Probation', 'Suspended', 'Separated') as $option) { ?>
                                            <option <?php echo $selected('employment_status', $option, 'Active'); ?>><?php echo $option; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="hr-form-section">
                            <div class="hr-section-head"><h4>Work Assignment</h4></div>
                            <div class="hr-form-grid">
                                <div class="hr-field span-3"><label>Branch</label><input type="text" name="branch_name" class="form-control" value="<?php echo html_escape($value('branch_name')); ?>"></div>
                                <div class="hr-field span-2"><label>Grade</label><input type="text" name="grade" class="form-control" value="<?php echo html_escape($value('grade')); ?>"></div>
                                <div class="hr-field span-2"><label>Weekly Off</label><input type="text" name="weekly_off" class="form-control" value="<?php echo html_escape($value('weekly_off', 'Friday')); ?>"></div>
                                <div class="hr-field span-2"><label>Duty Hours</label><input type="number" step="0.25" name="duty_hours" class="form-control" value="<?php echo html_escape($value('duty_hours', 8)); ?>"></div>
                                <div class="hr-field span-3">
                                    <label>Reporting To</label>
                                    <select name="reporting_to" class="form-control select2">
                                        <option value="">Select</option>
                                        <?php foreach ($staff as $member) { ?>
                                            <option value="<?php echo $member['id']; ?>" <?php echo $value('reporting_to') == $member['id'] ? 'selected' : ''; ?>><?php echo html_escape(trim($member['name'] . ' ' . $member['surname'])); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="hr-field span-4"><label>Access Role</label><input type="text" name="access_role" class="form-control" value="<?php echo html_escape($value('access_role')); ?>" placeholder="HR Manager, Branch In-Charge"></div>
                                <div class="hr-field span-8"><label>Remarks</label><input type="text" name="remarks" class="form-control" value="<?php echo html_escape($value('remarks')); ?>"></div>
                            </div>
                        </div>

                        <div class="hr-form-section">
                            <div class="hr-section-head"><h4>Salary & Payment</h4></div>
                            <div class="hr-form-grid">
                                <div class="hr-field span-2"><label>Payment Type</label><select name="payment_type" class="form-control"><option <?php echo $selected('payment_type', 'Normal', 'Normal'); ?>>Normal</option><option <?php echo $selected('payment_type', 'Hourly'); ?>>Hourly</option></select></div>
                                <div class="hr-field span-2"><label>Hourly Rate</label><input type="number" step="0.01" name="hourly_rate" class="form-control" value="<?php echo html_escape($value('hourly_rate', 0)); ?>"></div>
                                <div class="hr-field span-2"><label>Gross Salary</label><input type="number" step="0.01" name="gross_salary" class="form-control" value="<?php echo html_escape($value('gross_salary', 0)); ?>"></div>
                                <div class="hr-field span-2"><label>Basic</label><input type="number" step="0.01" name="basic_salary" class="form-control" value="<?php echo html_escape($value('basic_salary', 0)); ?>"></div>
                                <div class="hr-field span-2"><label>House Rent</label><input type="number" step="0.01" name="house_rent" class="form-control" value="<?php echo html_escape($value('house_rent', 0)); ?>"></div>
                                <div class="hr-field span-2"><label>Medical</label><input type="number" step="0.01" name="medical" class="form-control" value="<?php echo html_escape($value('medical', 0)); ?>"></div>
                                <div class="hr-field span-2"><label>Transport</label><input type="number" step="0.01" name="transport" class="form-control" value="<?php echo html_escape($value('transport', 0)); ?>"></div>
                                <div class="hr-field span-2"><label>Other</label><input type="number" step="0.01" name="other_allowance" class="form-control" value="<?php echo html_escape($value('other_allowance', 0)); ?>"></div>
                            </div>
                        </div>
                    </div>
                    <div class="hr-panel-body" style="padding-top:0">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Profile</button>
                    </div>
                </form>
            </div>
        <?php } ?>

        <?php $first_segment = true; foreach ($segments as $segment_name => $rows) { ?>
            <div class="hr-panel hr-segment-panel" data-segment="<?php echo html_escape(urlencode($segment_name)); ?>" style="<?php echo $first_segment ? '' : 'display:none'; ?>">
                <div class="hr-panel-head">
                    <h3 class="hr-panel-title"><?php echo html_escape($segment_name); ?> <span class="hr-count"><?php echo count($rows); ?></span></h3>
                </div>
                <div class="hr-table-wrap">
                    <table class="table table-bordered table-striped example hr-employee-table">
                        <thead>
                            <tr><th>Employee/User</th><th>HR</th><th>Payment</th><th>Branch</th><th>Department</th><th>Designation</th><th>Grade</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $row) { ?>
                                <tr>
                                    <td><?php echo html_escape(trim($row['name'] . ' ' . $row['surname']) . ' (' . $row['employee_id'] . ')'); ?></td>
                                    <td><?php echo ((int) $row['is_hr_employee'] === 1) ? 'Yes' : 'No'; ?></td>
                                    <td><?php echo html_escape(($row['payment_type'] ? $row['payment_type'] : 'Normal') . ((float) $row['hourly_rate'] > 0 ? ' - ' . number_format((float) $row['hourly_rate'], 2) . '/hr' : '')); ?></td>
                                    <td><?php echo html_escape(!empty($row['branch_name']) ? $row['branch_name'] : $row['location']); ?></td>
                                    <td><?php echo html_escape($row['department_name']); ?></td>
                                    <td><?php echo html_escape($row['designation']); ?></td>
                                    <td><?php echo html_escape($row['grade']); ?></td>
                                    <td><span class="hr-status"><?php echo html_escape($row['employment_status'] ? $row['employment_status'] : 'Active'); ?></span></td>
                                    <td>
                                        <a class="btn btn-default btn-xs" href="<?php echo site_url('admin/staff/profile/' . $row['staff_id']); ?>"><i class="fa fa-reorder"></i> View</a>
                                            <a class="btn btn-default btn-xs" href="<?php echo site_url('admin/staff/edit/' . $row['staff_id']); ?>"><i class="fa fa-pencil"></i> Update</a>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if (empty($rows)) { ?><tr><td colspan="9" class="hr-empty">No record in this segment.</td></tr><?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php $first_segment = false; } ?>
    </section>
</div>
<script>
(function ($) {
    $('.hr-segment-btn').on('click', function () {
        var segment = $(this).data('segment');
        $('.hr-segment-btn').removeClass('btn-primary').addClass('btn-default');
        $(this).removeClass('btn-default').addClass('btn-primary');
        $('.hr-segment-panel').hide();
        $('.hr-segment-panel[data-segment="' + segment + '"]').show();
    });

    $('#hrEmployeeSearch').on('keyup', function () {
        var value = $(this).val().toLowerCase();
        $('.hr-segment-panel:visible tbody tr').each(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
})(jQuery);
</script>
