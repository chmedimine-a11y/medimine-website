<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/hr-modern.css">
<div class="content-wrapper hr-modern">
    <section class="content-header">
        <div class="hr-page-head">
            <div>
                <h1 class="hr-page-title">HR Documents & Discipline</h1>
                <p class="hr-page-subtitle">Track appointment letters, warnings, show cause, due dates and confidential files.</p>
            </div>
        </div>
    </section>
    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?>
        <div class="hr-panel">
            <div class="hr-panel-head">
                <h3 class="hr-panel-title">Add Record</h3>
            </div>
            <form method="post" action="<?php echo site_url('admin/hr/save_document'); ?>">
                <div class="hr-panel-body">
                    <?php echo $this->customlib->getCSRF(); ?>
                    <div class="hr-form-grid">
                        <div class="hr-field span-2">
                            <label>Date</label>
                            <input type="date" name="action_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="hr-field span-4">
                            <label>Employee</label>
                            <select name="staff_id" class="form-control select2" required>
                                <option value="">Select</option>
                                <?php foreach ($staff as $member) { ?>
                                    <option value="<?php echo $member['id']; ?>"><?php echo html_escape(trim($member['name'] . ' ' . $member['surname']) . ' (' . $member['employee_id'] . ')'); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="hr-field span-3">
                            <label>Document / Action Type</label>
                            <select name="action_type" class="form-control">
                                <option>Appointment Letter</option>
                                <option>Confirmation</option>
                                <option>Job Responsibility</option>
                                <option>Leave Approval</option>
                                <option>Training</option>
                                <option>Warning</option>
                                <option>Show Cause</option>
                                <option>Termination</option>
                            </select>
                        </div>
                        <div class="hr-field span-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option>Open</option>
                                <option>Completed</option>
                                <option>Closed</option>
                                <option>On Hold</option>
                            </select>
                        </div>
                        <div class="hr-field span-2">
                            <label>Due Date</label>
                            <input type="date" name="due_date" class="form-control">
                        </div>
                        <div class="hr-field span-4">
                            <label>Responsible Person</label>
                            <select name="responsible_staff_id" class="form-control select2">
                                <option value="">Select</option>
                                <?php foreach ($staff as $member) { ?>
                                    <option value="<?php echo $member['id']; ?>"><?php echo html_escape(trim($member['name'] . ' ' . $member['surname']) . ' (' . $member['employee_id'] . ')'); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="hr-field span-2">
                            <label>Confidentiality</label>
                            <select name="confidentiality" class="form-control">
                                <option>Normal</option>
                                <option>Restricted</option>
                                <option>Confidential</option>
                            </select>
                        </div>
                        <div class="hr-field span-4">
                            <label>File Link / Location</label>
                            <input type="text" name="file_location" class="form-control" placeholder="HR Drive / Employee File">
                        </div>
                        <div class="hr-field span-12">
                            <label>Remarks</label>
                            <textarea name="remarks" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="hr-panel-body" style="padding-top:0">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Record</button>
                </div>
            </form>
        </div>
        <div class="hr-panel">
            <div class="hr-panel-head">
                <h3 class="hr-panel-title">Register</h3>
            </div>
            <div class="hr-panel-body">
                <form method="get" action="<?php echo site_url('admin/hr/documents'); ?>" class="hr-filter-row">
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
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <?php foreach (array('Open', 'Completed', 'Closed', 'On Hold') as $option) { ?>
                                <option value="<?php echo $option; ?>" <?php echo ($status == $option) ? 'selected' : ''; ?>><?php echo $option; ?></option>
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
                            <th>Date</th>
                            <th>Employee</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Due Date</th>
                            <th>Responsible</th>
                            <th>Confidentiality</th>
                            <th>Location</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $row) { ?>
                            <tr>
                                <td><?php echo html_escape($row['action_date']); ?></td>
                                <td><?php echo html_escape(trim($row['name'] . ' ' . $row['surname']) . ' (' . $row['employee_id'] . ')'); ?></td>
                                <td><?php echo html_escape($row['action_type']); ?></td>
                                <td><?php echo html_escape($row['status']); ?></td>
                                <td><?php echo html_escape($row['due_date']); ?></td>
                                <td><?php echo html_escape(trim($row['responsible_name'] . ' ' . $row['responsible_surname'])); ?></td>
                                <td><?php echo html_escape($row['confidentiality']); ?></td>
                                <td><?php echo html_escape($row['file_location']); ?></td>
                                <td>
                                    <?php if ($this->rbac->hasPrivilege('hr_documents_discipline', 'can_delete')) { ?>
                                        <a href="<?php echo site_url('admin/hr/delete_document/' . $row['id']); ?>" class="btn btn-default btn-xs" onclick="return confirm('Delete this record?')"><i class="fa fa-trash"></i></a>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if (empty($records)) { ?>
                            <tr><td colspan="9" class="hr-empty">No records found.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
