<div class="content-wrapper">

    <section class="content">
        <div class="row" style="display: flex; flex-wrap: nowrap; gap: 10px;">

            <div style="flex: 1;">
                <div class="small-box bg-aqua" style="margin-bottom: 0;">
                    <div class="inner" style="padding: 10px;">
                        <h3 style="font-size: 25px;"><?php echo $total_survey; ?></h3>
                        <p style="font-size: 12px;">Total Test</p>
                    </div>
                    <div class="icon" style="top: 5px; font-size: 40px;">
                        <i class="fa fa-database"></i>
                    </div>
                    <a href="<?php echo base_url('Survey/survey_list'); ?>" class="small-box-footer" style="padding: 2px 0; font-size: 11px; margin-top: -18px;">
                        View <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div style="flex: 1;">
                <div class="small-box bg-green" style="margin-bottom: 0;">
                    <div class="inner" style="padding: 10px;">
                        <h3 style="font-size: 25px;"><?php echo $total_filled; ?></h3>
                        <p style="font-size: 12px;">Filled Test</p>
                    </div>
                    <div class="icon" style="top: 5px; font-size: 40px;">
                        <i class="fa fa-check-square"></i>
                    </div>
                    <a href="#" class="small-box-footer" style="padding: 2px 0; font-size: 11px; margin-top: -18px;">
                        View <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div style="flex: 1;">
                <div class="small-box bg-yellow" style="margin-bottom: 0;">
                    <div class="inner" style="padding: 10px;">
                        <h3 style="font-size: 25px;"><?php echo $total_token; ?></h3>
                        <p style="font-size: 12px;">Total Gift Slip</p>
                    </div>
                    <div class="icon" style="top: 5px; font-size: 40px;">
                        <i class="fa fa-ticket"></i>
                    </div>
                    <a href="#" class="small-box-footer" style="padding: 2px 0; font-size: 11px; margin-top: -18px;">
                        View <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div style="flex: 1;">
                <div class="small-box bg-red" style="margin-bottom: 0;">
                    <div class="inner" style="padding: 10px;">
                        <h3 style="font-size: 25px;"><?php echo $total_used_token; ?></h3>
                        <p style="font-size: 12px;">Used Gift Slip</p>
                    </div>
                    <div class="icon" style="top: 5px; font-size: 40px;">
                        <i class="fa fa-times-circle"></i>
                    </div>
                    <a href="#" class="small-box-footer" style="padding: 2px 0; font-size: 11px; margin-top: -18px;">
                        View <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div style="flex: 1;">
                <div class="small-box bg-purple" style="margin-bottom: 0;">
                    <div class="inner" style="padding: 10px;">
                        <h3 style="font-size: 25px;"><?php echo $survey_token_used; ?></h3>
                        <p style="font-size: 12px;">Test Gift Slip</p>
                    </div>
                    <div class="icon" style="top: 5px; font-size: 40px;">
                        <i class="fa fa-bar-chart"></i>
                    </div>
                    <a href="#" class="small-box-footer" style="padding: 2px 0; font-size: 11px; margin-top: -18px;">
                        View <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

        </div>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible" style="margin-top:15px;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-check"></i> Success!</h4>
                <?php echo $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible" style="margin-top:15px;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-warning"></i> Error!</h4>
                <?php echo $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <div class="box box-primary" style="margin-top:15px;">
            <div class="box-header with-border">
                <h3 class="box-title">Total Test</h3>
                <div class="box-tools">
                    <div class="btn-group" id="statusFilterGroup">
                        <button type="button" class="btn btn-sm btn-primary active" onclick="filterByStatus('all', this)">All</button>
                        <button type="button" class="btn btn-sm btn-default" onclick="filterByStatus('blank', this)">
                            <i class="fa fa-circle-o text-red"></i> Needs Gift Slip
                        </button>
                        <button type="button" class="btn btn-sm btn-default" onclick="filterByStatus('assigned', this)">
                            <i class="fa fa-check-circle text-green"></i> Assigned
                        </button>
                    </div>
                </div>
            </div>
            <div class="box-body table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th width="5%">ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>Address</th>
                            <th>Profession</th>
                            <th>Assigned Gift Slip</th>
                            <?php if ($this->rbac->hasPrivilege('survey_point', 'can_view') || $this->rbac->hasPrivilege('survey_point', 'can_add') || $this->rbac->hasPrivilege('survey_point', 'can_edit') || $this->rbac->hasPrivilege('survey_point', 'can_delete')): ?>
                            <th width="24%">Action</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($survey_list)): ?>
                            <?php foreach($survey_list as $row):
                                $status = (!empty($row['coupon_code'])) ? 'assigned' : 'blank';
                            ?>
                            <tr class="survey-row" data-status="<?php echo $status; ?>">
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo html_escape($row['name']); ?></td>
                                <td><?php echo html_escape($row['phone']); ?></td>
                                <td><?php echo html_escape($row['gender']); ?></td>
                                <td><?php echo html_escape($row['address']); ?></td>
                                <td><?php echo html_escape($row['profession']); ?></td>
                                <td>
                                    <?php if(!empty($row['coupon_code'])): ?>
                                        <span class="label label-primary" style="font-size: 13px;">
                                            <i class="fa fa-tag"></i> <?php echo html_escape($row['coupon_code']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="label label-default">Not Assigned</span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($this->rbac->hasPrivilege('survey_point', 'can_view') || $this->rbac->hasPrivilege('survey_point', 'can_add') || $this->rbac->hasPrivilege('survey_point', 'can_edit') || $this->rbac->hasPrivilege('survey_point', 'can_delete')): ?>
                                <td>
                                    <?php if ($this->rbac->hasPrivilege('survey_point', 'can_view')): ?>
                                    <a href="<?php echo base_url('Survey/view_survey/'.$row['id']); ?>" class="btn btn-info btn-sm">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                    <?php endif; ?>
                                    <?php if ($this->rbac->hasPrivilege('survey_point', 'can_edit')): ?>
                                    <button type="button"
                                            class="btn btn-default btn-sm survey-edit"
                                            data-toggle="modal"
                                            data-target="#surveyEditModal"
                                            data-id="<?php echo $row['id']; ?>"
                                            data-name="<?php echo html_escape($row['name']); ?>"
                                            data-phone="<?php echo html_escape($row['phone']); ?>"
                                            data-gender="<?php echo html_escape($row['gender']); ?>"
                                            data-address="<?php echo html_escape($row['address']); ?>"
                                            data-profession="<?php echo html_escape($row['profession']); ?>">
                                        <i class="fa fa-pencil"></i> Edit
                                    </button>
                                    <?php endif; ?>
                                    <?php if(($this->rbac->hasPrivilege('survey_point', 'can_add') && empty($row['coupon_code'])) || ($this->rbac->hasPrivilege('survey_point', 'can_edit') && !empty($row['coupon_code']))): ?>
                                        <button class="btn btn-success btn-sm" onclick="openTokenModal(<?php echo $row['id']; ?>)">
                                            <i class="fa fa-plus-circle"></i> <?php echo empty($row['coupon_code']) ? 'Add Gift Slip' : 'Change Gift Slip'; ?>
                                        </button>
                                    <?php elseif(!empty($row['coupon_code'])): ?>
                                        <button class="btn btn-default btn-sm" disabled>
                                            <i class="fa fa-check"></i> Assigned
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($this->rbac->hasPrivilege('survey_point', 'can_delete')): ?>
                                    <a href="<?php echo base_url('Survey/delete_survey/'.$row['id']); ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Delete this test record?');">
                                        <i class="fa fa-trash"></i> Delete
                                    </a>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="<?php echo ($this->rbac->hasPrivilege('survey_point', 'can_view') || $this->rbac->hasPrivilege('survey_point', 'can_add') || $this->rbac->hasPrivilege('survey_point', 'can_edit') || $this->rbac->hasPrivilege('survey_point', 'can_delete')) ? 8 : 7; ?>" class="text-center">No test found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="surveyEditModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?php echo base_url('Survey/update_survey'); ?>">
                <?php echo $this->customlib->getCSRF(); ?>
                <input type="hidden" name="id" id="survey_edit_id">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Edit Test</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" id="survey_edit_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" id="survey_edit_phone" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Gender</label>
                                <select name="gender" id="survey_edit_gender" class="form-control">
                                    <option value="">Select</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Profession</label>
                                <input type="text" name="profession" id="survey_edit_profession" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" id="survey_edit_address" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="tokenModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?php echo base_url('Survey/apply_token'); ?>">
                <?php echo $this->customlib->getCSRF(); ?>
                <div class="modal-header bg-green">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Search & Select Available Gift Slip</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="survey_id" id="modal_survey_id">
                    <div class="form-group">
                        <label>Quick Search Gift Slip Number:</label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-search"></i></span>
                            <input type="text" id="tokenSearchBox" class="form-control"
                                   placeholder="Enter Gift Slip Number..." onkeyup="searchTokens()">
                        </div>
                    </div>
                    <div style="max-height: 350px; overflow-y: auto; border: 1px solid #ddd;">
                        <table class="table table-hover table-condensed" id="modalTokenTable">
                            <thead>
                                <tr class="bg-gray">
                                    <th width="10%">Pick</th>
                                    <th>Gift Slip Number</th>
                                    <th>Discount</th>
                                    <th>Expiry</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($tokens)): ?>
                                    <?php foreach($tokens as $t): ?>
                                    <tr class="token-item">
                                        <td class="text-center">
                                            <input type="radio" name="token_number" value="<?php echo html_escape($t['token_number']); ?>" required>
                                        </td>
                                        <td class="token-name"><strong><?php echo html_escape($t['token_number']); ?></strong></td>
                                        <td><?php echo html_escape($t['less_amount']); ?></td>
                                        <td>
                                            <small>
                                                <?php
                                                    if (!empty($t['validity'])) {
                                                        echo date('d M, Y', strtotime($t['validity']));
                                                    } else {
                                                        echo '1 month after given';
                                                    }
                                                ?>
                                            </small>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center">No available Gift Slip found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Confirm & Assign Gift Slip</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function filterByStatus(status, btn) {
    $('#statusFilterGroup .btn').removeClass('btn-primary active').addClass('btn-default');
    $(btn).addClass('btn-primary active').removeClass('btn-default');

    var rows = document.getElementsByClassName('survey-row');
    for (var i = 0; i < rows.length; i++) {
        var rowStatus = rows[i].getAttribute('data-status');
        rows[i].style.display = (status === 'all' || status === rowStatus) ? '' : 'none';
    }
}

$('#surveyEditModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    $('#survey_edit_id').val(button.data('id') || '');
    $('#survey_edit_name').val(button.data('name') || '');
    $('#survey_edit_phone').val(button.data('phone') || '');
    $('#survey_edit_gender').val(button.data('gender') || '');
    $('#survey_edit_address').val(button.data('address') || '');
    $('#survey_edit_profession').val(button.data('profession') || '');
});

function openTokenModal(surveyId) {
    document.getElementById('modal_survey_id').value = surveyId;
    document.getElementById('tokenSearchBox').value = '';
    searchTokens();
    $('#tokenModal').modal('show');
}

function searchTokens() {
    var input = document.getElementById('tokenSearchBox').value.toUpperCase();
    var tr = document.getElementById('modalTokenTable').getElementsByClassName('token-item');
    for (var i = 0; i < tr.length; i++) {
        var td = tr[i].getElementsByClassName('token-name')[0];
        if (td) {
            var txtValue = td.textContent || td.innerText;
            tr[i].style.display = (txtValue.toUpperCase().indexOf(input) > -1) ? '' : 'none';
        }
    }
}
</script>
