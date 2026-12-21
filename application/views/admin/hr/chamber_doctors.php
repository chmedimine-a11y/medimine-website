<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/hr-modern.css">
<div class="content-wrapper hr-modern">
    <section class="content-header">
        <div class="hr-page-head">
            <div>
                <h1 class="hr-page-title">Chamber Doctors</h1>
                <p class="hr-page-subtitle">Consultation-share and chamber doctor settlement settings.</p>
            </div>
            <a href="<?php echo site_url('admin/appointment'); ?>" class="btn btn-default"><i class="fa fa-calendar"></i> Appointments</a>
        </div>
    </section>
    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?>
        <div class="hr-panel">
            <div class="hr-panel-head">
                <h3 class="hr-panel-title">Chamber Doctor List</h3>
                <span class="hr-count"><?php echo count($records); ?></span>
            </div>
            <div class="hr-table-wrap">
                <table class="table table-hover table-striped example hr-data-table">
                    <thead>
                        <tr>
                            <th style="width:60px">SL</th>
                            <th>Doctor</th>
                            <th>Branch</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Payment Basis</th>
                            <th class="text-right">Share</th>
                            <th>Remarks</th>
                            <th class="text-right noExport" style="width:100px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $sl = 1; foreach ($records as $row) { ?>
                            <tr>
                                <td><?php echo $sl++; ?></td>
                                <td><?php echo html_escape(trim($row['name'] . ' ' . $row['surname']) . ' (' . $row['employee_id'] . ')'); ?></td>
                                <td><?php echo html_escape(!empty($row['branch_name']) ? $row['branch_name'] : $row['location']); ?></td>
                                <td><?php echo html_escape($row['department_name']); ?></td>
                                <td><?php echo html_escape($row['designation']); ?></td>
                                <td><?php echo html_escape($row['doctor_payment_basis']); ?></td>
                                <td class="text-right"><?php echo number_format((float) $row['doctor_share_percent'], 2); ?>%</td>
                                <td><?php echo html_escape($row['remarks']); ?></td>
                                <td class="text-right noExport">
                                    <button type="button"
                                        class="btn btn-primary btn-xs chamber-edit"
                                        data-toggle="modal"
                                        data-target="#chamberDoctorModal"
                                        data-staff-id="<?php echo (int) $row['staff_id']; ?>"
                                        data-doctor="<?php echo html_escape(trim($row['name'] . ' ' . $row['surname']) . ' (' . $row['employee_id'] . ')'); ?>"
                                        data-branch="<?php echo html_escape(!empty($row['branch_name']) ? $row['branch_name'] : $row['location']); ?>"
                                        data-basis="<?php echo html_escape($row['doctor_payment_basis']); ?>"
                                        data-share="<?php echo html_escape($row['doctor_share_percent']); ?>"
                                        data-remarks="<?php echo html_escape($row['remarks']); ?>">
                                        <i class="fa fa-pencil"></i> Update
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="chamberDoctorModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="post" action="<?php echo site_url('admin/hr/save_chamber_doctor'); ?>">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Update Chamber Doctor</h4>
                </div>
                <div class="modal-body">
                    <?php echo $this->customlib->getCSRF(); ?>
                    <input type="hidden" name="staff_id" id="chamber_staff_id">
                    <div class="form-group">
                        <label>Doctor</label>
                        <input type="text" id="chamber_doctor_name" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label>Branch</label>
                        <input type="text" name="branch_name" id="chamber_branch" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Payment Basis</label>
                        <select name="doctor_payment_basis" id="chamber_basis" class="form-control">
                            <option>Patient Percentage</option>
                            <option>Fixed Consultation Share</option>
                            <option>Manual Settlement</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Doctor Share %</label>
                        <input type="number" step="0.01" name="doctor_share_percent" id="chamber_share" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Remarks</label>
                        <input type="text" name="remarks" id="chamber_remarks" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).on('click', '.chamber-edit', function () {
    var button = $(this);
    $('#chamber_staff_id').val(button.data('staff-id'));
    $('#chamber_doctor_name').val(button.data('doctor'));
    $('#chamber_branch').val(button.data('branch'));
    $('#chamber_basis').val(button.data('basis'));
    $('#chamber_share').val(button.data('share'));
    $('#chamber_remarks').val(button.data('remarks'));
});
</script>
