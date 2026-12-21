<div class="content-wrapper">
    <section class="content-header">
        <h1>Manage Gift Slips</h1>
        <div class="pull-right" style="margin-top: -30px;">
            <?php if ($this->rbac->hasPrivilege('token', 'can_add')): ?>
            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#tokenModal">
                <i class="fa fa-plus"></i> Add Gift Slip
            </button>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#uploadModal">
                <i class="fa fa-file-excel-o"></i> Import Excel
            </button>
            <?php endif; ?>
        </div>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-body table-responsive">
                <div class="well well-sm">
                    <form method="GET" action="<?php echo base_url('survey/manage_token'); ?>" class="row">
                        <div class="col-md-4">
                            <input type="text" name="search_token" class="form-control" placeholder="Search Gift Slip Code..." value="<?php echo html_escape($search_token); ?>">
                        </div>
                        <div class="col-md-4">
                            <select name="search_status" class="form-control">
                                <option value="">-- All Statuses --</option>
                                <option value="available" <?php echo ($search_status == 'available') ? 'selected' : ''; ?>>Available</option>
                                <option value="given" <?php echo ($search_status == 'given') ? 'selected' : ''; ?>>Given</option>
                                <option value="used" <?php echo ($search_status == 'used') ? 'selected' : ''; ?>>Used</option>
                                <option value="expired" <?php echo ($search_status == 'expired') ? 'selected' : ''; ?>>Expired</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-info"><i class="fa fa-filter"></i> Filter</button>
                            <a href="<?php echo base_url('survey/manage_token'); ?>" class="btn btn-default">Reset</a>
                        </div>
                    </form>
                </div>

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
                <?php endif; ?>
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
                <?php endif; ?>

                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="width: 60px;">ID</th>
                            <th>Gift Slip Code</th>
                            <th>Amount</th>
                            <th>Usage</th>
                            <th>Validity</th>
                            <th>Status</th>
                            <th>Description</th>
                            <?php if ($this->rbac->hasPrivilege('token', 'can_edit') || $this->rbac->hasPrivilege('token', 'can_delete')): ?>
                            <th class="text-right" style="width: 110px;">Action</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($tokens)): ?>
                            <?php foreach ($tokens as $t): ?>
                                <?php
                                    $validity_type = isset($t['validity_type']) ? $t['validity_type'] : 'fixed_date';
                                    $validity_text = $validity_type == 'after_given_1_month'
                                        ? (!empty($t['validity']) ? $t['validity'] . ' (1 month after given)' : '1 month after given')
                                        : $t['validity'];
                                    $label_class = 'default';
                                    if ($t['availability'] == 'available') $label_class = 'success';
                                    if ($t['availability'] == 'given') $label_class = 'info';
                                    if ($t['availability'] == 'used') $label_class = 'warning';
                                    if ($t['availability'] == 'expired') $label_class = 'danger';
                                ?>
                                <tr>
                                    <td><?php echo $t['id']; ?></td>
                                    <td><strong><?php echo html_escape($t['token_number']); ?></strong></td>
                                    <td><?php echo number_format((float)$t['less_amount'], 2); ?></td>
                                    <td><?php echo (int)$t['used_time']; ?> / <?php echo (int)$t['max_use']; ?></td>
                                    <td><?php echo html_escape($validity_text); ?></td>
                                    <td><span class="label label-<?php echo $label_class; ?>"><?php echo html_escape($t['availability']); ?></span></td>
                                    <td><?php echo html_escape($t['description']); ?></td>
                                    <?php if ($this->rbac->hasPrivilege('token', 'can_edit') || $this->rbac->hasPrivilege('token', 'can_delete')): ?>
                                    <td class="text-right">
                                        <?php if ($this->rbac->hasPrivilege('token', 'can_edit')): ?>
                                        <button type="button"
                                            class="btn btn-default btn-xs token-edit"
                                            data-toggle="modal"
                                            data-target="#tokenModal"
                                            data-id="<?php echo $t['id']; ?>"
                                            data-token_number="<?php echo html_escape($t['token_number']); ?>"
                                            data-less_amount="<?php echo html_escape($t['less_amount']); ?>"
                                            data-max_use="<?php echo html_escape($t['max_use']); ?>"
                                            data-date_issued="<?php echo html_escape($t['date_issued']); ?>"
                                            data-validity="<?php echo html_escape($t['validity']); ?>"
                                            data-validity_type="<?php echo html_escape($validity_type); ?>"
                                            data-availability="<?php echo html_escape($t['availability']); ?>"
                                            data-description="<?php echo html_escape($t['description']); ?>">
                                            <i class="fa fa-pencil"></i>
                                        </button>
                                        <?php endif; ?>
                                        <?php if ($this->rbac->hasPrivilege('token', 'can_delete')): ?>
                                        <a href="<?php echo base_url('survey/delete_token/' . $t['id']); ?>"
                                           class="btn btn-danger btn-xs"
                                           onclick="return confirm('Delete this Gift Slip? Used Gift Slips cannot be deleted.');">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        <?php endif; ?>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="<?php echo ($this->rbac->hasPrivilege('token', 'can_edit') || $this->rbac->hasPrivilege('token', 'can_delete')) ? 8 : 7; ?>" class="text-center">No Gift Slips found matching your criteria.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="pull-right"><?php echo $links; ?></div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="tokenModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="<?php echo base_url('survey/save_token'); ?>" method="POST">
                <?php echo $this->customlib->getCSRF(); ?>
                <input type="hidden" name="id" id="token_id">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" id="tokenModalTitle">Add Gift Slip</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Gift Slip Code <small class="req">*</small></label>
                                <input type="text" name="token_number" id="token_number" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Amount</label>
                                <input type="number" step="0.01" name="less_amount" id="less_amount" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Max Use</label>
                                <input type="number" name="max_use" id="max_use" class="form-control" value="1" min="1">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="availability" id="availability" class="form-control">
                                    <option value="available">Available</option>
                                    <option value="given">Given</option>
                                    <option value="used">Used</option>
                                    <option value="expired">Expired</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Date Given</label>
                                <input type="date" name="date_issued" id="date_issued" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Validity Type</label>
                                <select name="validity_type" id="validity_type" class="form-control">
                                    <option value="fixed_date">Fixed Date</option>
                                    <option value="after_given_1_month">1 Month After Given</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" id="fixedValidityWrap">
                            <div class="form-group">
                                <label>Validity Date</label>
                                <input type="date" name="validity" id="validity" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Description</label>
                                <input type="text" name="description" id="description" class="form-control" placeholder="Campaign, offer or note">
                            </div>
                        </div>
                    </div>
                    <p class="text-muted">If validity type is "1 Month After Given", the expiry date will be calculated from the given date when the Gift Slip is assigned.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save Gift Slip</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="uploadModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?php echo base_url('survey/import_excel'); ?>" method="POST" enctype="multipart/form-data">
                <?php echo $this->customlib->getCSRF(); ?>
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Upload Gift Slips via Excel</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group text-center">
                        <label for="excel_file" style="cursor: pointer; display: block; border: 2px dashed #3c8dbc; padding: 30px; border-radius: 10px; background: #fbfbfb;">
                            <i class="fa fa-file-excel-o fa-4x text-primary" style="margin-bottom: 15px; display: block;"></i>
                            <span style="font-size: 16px; color: #333; font-weight: bold;">Click here to select Excel File</span>
                            <p class="text-muted" id="file-name-display">No file selected</p>
                        </label>
                        <input type="file" name="excel_file" id="excel_file" class="hidden" required accept=".xlsx, .csv" onchange="displayFileName(this)">
                        <p class="help-block" style="margin-top: 15px;">
                            Columns: Gift Slip, Amount, Max Use, Validity Date, Validity Type (optional: after_given_1_month)
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Upload Now</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function displayFileName(input) {
    var label = document.getElementById('file-name-display');
    label.innerHTML = input.files && input.files.length ? input.files[0].name : 'No file selected';
}

function toggleValidityFields() {
    if ($('#validity_type').val() === 'after_given_1_month') {
        $('#fixedValidityWrap').hide();
    } else {
        $('#fixedValidityWrap').show();
    }
}

$('#validity_type').on('change', toggleValidityFields);

$('#tokenModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var id = button.data('id') || '';
    $('#tokenModalTitle').text(id ? 'Edit Gift Slip' : 'Add Gift Slip');
    $('#token_id').val(id);
    $('#token_number').prop('readonly', !!id).val(button.data('token_number') || '');
    $('#less_amount').val(button.data('less_amount') || '0');
    $('#max_use').val(button.data('max_use') || '1');
    $('#date_issued').val(button.data('date_issued') || '');
    $('#validity').val(button.data('validity') || '');
    $('#validity_type').val(button.data('validity_type') || 'fixed_date');
    $('#availability').val(button.data('availability') || 'available');
    $('#description').val(button.data('description') || '');
    toggleValidityFields();
});
</script>
