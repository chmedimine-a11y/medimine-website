<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-list"></i> Test List</h1>
    </section>

    <section class="content">
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-check"></i> Success!</h4>
                <?php echo $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Records</h3>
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
                            <th>Assigned Gift Slip</th>
                            <th width="20%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($survey_list as $row){
                            // Determine status for JS filtering
                            $status = ($row['coupon_code']) ? 'assigned' : 'blank';
                        ?>
                        <tr class="survey-row" data-status="<?php echo $status; ?>">
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['phone']; ?></td>
                            <td><?php echo $row['gender']; ?></td>
                            <td>
                                <?php if($row['coupon_code']): ?>
                                    <span class="label label-primary" style="font-size: 13px;">
                                        <i class="fa fa-tag"></i> <?php echo $row['coupon_code']; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="label label-default">Not Assigned</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo base_url('Survey/view_survey/'.$row['id']); ?>"
                                   class="btn btn-info btn-sm">
                                    <i class="fa fa-eye"></i> View
                                </a>

                                <?php if(!$row['coupon_code']): ?>
                                    <button class="btn btn-success btn-sm"
                                            onclick="openTokenModal(<?php echo $row['id']; ?>)">
                                        <i class="fa fa-plus-circle"></i> Add Gift Slip
                                    </button>
                                <?php elseif($this->rbac->hasPrivilege('survey_point', 'can_edit')): ?>
                                    <button class="btn btn-success btn-sm"
                                            onclick="openTokenModal(<?php echo $row['id']; ?>)">
                                        <i class="fa fa-refresh"></i> Change Gift Slip
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-default btn-sm" disabled>
                                        <i class="fa fa-check"></i> Assigned
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="tokenModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?php echo base_url('Survey/apply_token'); ?>">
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
                                            <input type="radio" name="token_number" value="<?php echo $t['token_number']; ?>" required>
                                        </td>
                                        <td class="token-name"><strong><?php echo $t['token_number']; ?></strong></td>
                                        <td><?php echo $t['less_amount']; ?></td>
                                        <td><small><?php echo date('d M, Y', strtotime($t['validity'])); ?></small></td>
                                    </tr>
                                    <?php endforeach; ?>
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
/**
 * 🔹 Filter Main Test List
 */
function filterByStatus(status, btn) {
    // Update button UI
    $('#statusFilterGroup .btn').removeClass('btn-primary active').addClass('btn-default');
    $(btn).addClass('btn-primary active').removeClass('btn-default');

    // Filter rows
    var rows = document.getElementsByClassName('survey-row');
    for (var i = 0; i < rows.length; i++) {
        var rowStatus = rows[i].getAttribute('data-status');
        if (status === 'all' || status === rowStatus) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
}

/**
 * 🔹 Token Modal Logic
 */
function openTokenModal(surveyId) {
    document.getElementById('modal_survey_id').value = surveyId;
    document.getElementById('tokenSearchBox').value = '';
    searchTokens();
    $('#tokenModal').modal('show');
}

function searchTokens() {
    var input = document.getElementById("tokenSearchBox").value.toUpperCase();
    var tr = document.getElementById("modalTokenTable").getElementsByClassName("token-item");
    for (var i = 0; i < tr.length; i++) {
        var td = tr[i].getElementsByClassName("token-name")[0];
        if (td) {
            var txtValue = td.textContent || td.innerText;
            tr[i].style.display = (txtValue.toUpperCase().indexOf(input) > -1) ? "" : "none";
        }
    }
}
</script>
