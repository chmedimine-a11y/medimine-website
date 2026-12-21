<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-12">

                <!-- Notifications -->
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <?= $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <!-- Inline Filter Panel -->
                <div class="box box-default">
                    <div class="box-body">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                            
                            <!-- Filter Form -->
                            <form method="GET" action="<?= base_url('Requisition_form/requisition_list'); ?>" id="filterForm" class="form-inline" style="margin: 0;">
                                
                                <!-- Department Filter -->
                                <div class="form-group" style="margin-right: 25px;">
                                    <label for="department_id" style="margin-right: 8px;">Department:</label>
                                    <?php $selected_dept = $this->input->get('department_id'); ?>
                                    <select name="department_id" id="department_id" class="form-control select2" onchange="this.form.submit();" style="width: 150px;">
                                        <option value="">-- All Departments --</option>
                                        <?php if (!empty($departments) && is_array($departments)): ?>
                                            <?php foreach ($departments as $dept): ?>
                                                <?php 
                                                    $dept_id = $dept['id'] ?? '';
                                                    $dept_title = !empty($dept['department_name']) ? $dept['department_name'] : ($dept['department'] ?? 'Department #'.$dept_id);
                                                    $selected = ($selected_dept == $dept_id) ? 'selected' : '';
                                                ?>
                                                <option value="<?= $dept_id; ?>" <?= $selected; ?>>
                                                    <?= html_escape($dept_title); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>

                                <!-- Status Filter -->
                                <div class="form-group">
                                    <label for="status" style="margin-right: 8px;">Status:</label>
                                    <?php 
                                        $current_status = $this->input->get('status');
                                        $status_options = [
                                            'pending'   => 'Pending',
                                            'approved'  => 'Approved',
                                            'given'     => 'Given',
                                            'rejected'  => 'Rejected',
                                            'cancelled' => 'Cancelled'
                                        ];
                                    ?>
                                    <select name="status" id="status" class="form-control select2" onchange="this.form.submit();" style="width: 150px;">
                                        <option value="" <?= empty($current_status) ? 'selected' : ''; ?>>-- All Statuses --</option>
                                        <?php foreach ($status_options as $key => $label): ?>
                                            <option value="<?= $key; ?>" <?= ($current_status === $key) ? 'selected' : ''; ?>>
                                                <?= $label; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                            </form>

                            <!-- Right: Requisition Count Counter Badge -->
                            <div>
                                <span class="label label-primary" style="font-size: 13px; padding: 8px 12px; display: inline-block; font-weight: 600;">
                                    Total Items: <span id="req_count_badge">0</span>
                                </span>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Requisitions Table Box -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-list"></i> Requisition Item Specifications List</h3>
                        <div class="pull-right">
                            <!-- Excel Export Button -->
                            <button type="button" id="btnExportExcel" class="btn btn-success btn-sm" style="margin-right: 5px;">
                                <i class="fa fa-file-excel-o"></i> Export to Excel
                            </button>
                            <a href="<?= base_url('Requisition_form'); ?>" class="btn btn-primary btn-sm">
                                <i class="fa fa-plus"></i> Create Requisition
                            </a>
                        </div>
                    </div>

                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-striped" id="requisitionTable" style="width:100%;">
                            <thead>
                                <tr>
                                    <th style="width: 40px;" class="text-center">SL</th>
                                    <th style="width: 70px;">Req ID</th>
                                    <th>Item Name</th>
                                    <th style="width: 60px;" class="text-center">Qty</th>
                                    <th>Purpose</th>
                                    <th>Department</th>
                                    <th>Required Date</th>
                                    <th>Status</th>
                                    <th class="text-center no-export" style="width: 70px;">View</th>
                                    <th class="text-center no-export" style="width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($requisitions) && is_array($requisitions)): ?>
                                    <?php 
                                        $sl = 1;
                                        $status_map = [
                                            'pending'   => 'label-warning',
                                            'approved'  => 'label-success',
                                            'given'     => 'label-info',
                                            'rejected'  => 'label-danger',
                                            'cancelled' => 'label-default'
                                        ];
                                    ?>
                                    <?php foreach ($requisitions as $req): ?>
                                        <?php 
                                            $req_id      = !empty($req['req_id']) ? $req['req_id'] : ($req['id'] ?? '');
                                            $status      = $req['status'] ?? 'default';
                                            $badge_class = $status_map[$status] ?? 'label-default';
                                            $spec        = !empty($req['specification']) ? $req['specification'] : 'N/A';
                                        ?>
                                        <tr>
                                            <td class="text-center"><?= $sl++; ?></td>
                                            <td><strong>#<?= $req_id ?: '-'; ?></strong></td>
                                            <td><?= html_escape($spec); ?></td>
                                            <td class="text-center"><?= html_escape($req['qty'] ?? 1); ?></td>
                                            <td><?= html_escape($req['purpose'] ?? '-'); ?></td>
                                            <td><?= html_escape($req['department'] ?? 'N/A'); ?></td>
                                            <td><?= !empty($req['required_date']) ? date('Y-m-d', strtotime($req['required_date'])) : '-'; ?></td>
                                            <td>
                                                <span class="label <?= $badge_class; ?>">
                                                    <?= ucfirst(html_escape($status)); ?>
                                                </span>
                                            </td>
                                            
                                            <!-- View Column -->
                                            <td class="text-center no-export">
                                                <button type="button" class="btn btn-primary btn-xs btn-view-details" data-id="<?= $req_id; ?>" title="View Details">
                                                    <i class="fa fa-eye"></i> View
                                                </button>
                                            </td>

                                            <!-- Actions Column -->
                                            <td class="text-center no-export">
                                                <?php if ($status === 'pending' || $status === 'approved'): ?>
                                                     <?php if ($this->rbac->hasPrivilege('action_button', 'can_view')): ?>
                                                    <button type="button" 
                                                            class="btn btn-warning btn-xs btn-action-popup" 
                                                            data-id="<?= $req_id; ?>" 
                                                            data-status="<?= $status; ?>"
                                                            title="Change Status">
                                                        <i class="fa fa-cogs"></i> Action
                                                    </button>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                        <?php if ($this->rbac->hasPrivilege('view_list', 'can_delete')): ?>
 
                                                <!-- Standalone Delete Button -->
                                                <a href="<?= base_url('Requisition_form/delete/' . $req_id); ?>" 
                                                   class="btn btn-danger btn-xs" 
                                                   onclick="return confirm('Are you sure you want to permanently delete this requisition?');"
                                                   title="Delete Requisition">
                                                    <i class="fa fa-trash"></i> Delete
                                                </a> <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" class="text-center">No requisition specifications found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

<!-- Modal 1: Details View Modal -->
<div class="modal fade" id="requisitionDetailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><i class="fa fa-file-text-o"></i> Requisition Details #<span id="modal_req_id"></span></h4>
            </div>
            <div class="modal-body" id="modal_invoice_body">
                <div class="text-center" style="padding: 30px;">
                    <i class="fa fa-spinner fa-spin fa-3x text-blue"></i>
                    <p style="margin-top:10px;">Loading details...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal 2: Perform Action Window Popup (Delete Button Removed) -->
<div class="modal fade" id="requisitionActionModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary" style="color: #fff;">
                <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
                <h4 class="modal-title"><i class="fa fa-tasks"></i> Select Action (#<span id="action_req_id"></span>)</h4>
            </div>
            <div class="modal-body text-center" style="padding: 20px;">
                <p style="margin-bottom: 20px; font-weight: 600;">Choose an action to perform:</p>
                
                <!-- Action Buttons Container -->
                <div id="action_buttons_wrapper" style="display: flex; flex-direction: column; gap: 10px;">
                    <!-- Approve Button -->
                    <a id="btnModalApprove" href="#" class="btn btn-success btn-block" onclick="return confirm('Approve this requisition?');">
                        <i class="fa fa-check"></i> Approve Requisition
                    </a>

                    <!-- Reject Button -->
                    <a id="btnModalReject" href="#" class="btn btn-danger btn-block" onclick="return confirm('Reject this requisition?');">
                        <i class="fa fa-times"></i> Reject Requisition
                    </a>

                    <!-- Given Button -->
                    <a id="btnModalGiven" href="#" class="btn btn-info btn-block" onclick="return confirm('Change status to Given?');">
                        <i class="fa fa-hand-o-right"></i> Mark as Given
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-block" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- DataTables Export Libraries -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

<script>
$(document).ready(function() {
    var table;
    if ($.fn.DataTable && $('#requisitionTable').length) {
        table = $('#requisitionTable').DataTable({
            "pageLength": 35,
            "lengthMenu": [[10, 25, 35, 50, -1], [10, 25, 35, 50, "All"]],
            "ordering": true,
            "searching": true,
            "stateSave": true,
            "autoWidth": false,
            "buttons": [
                {
                    extend: 'excelHtml5',
                    title: 'Requisition_Specifications_' + new Date().toISOString().slice(0,10),
                    exportOptions: {
                        columns: ':not(.no-export)'
                    }
                }
            ]
        });

        // Custom Excel Export Trigger
        $('#btnExportExcel').on('click', function() {
            table.button('.buttons-excel').trigger();
        });

        // Live Total Count Update
        var updateCount = function() {
            var info = table.page.info();
            $('#req_count_badge').text(info.recordsDisplay);
        };

        updateCount();
        table.on('draw', updateCount);
    }

    // Modal View Script
    var $modal = $('#requisitionDetailModal');
    var $modalBody = $('#modal_invoice_body');
    var $modalReqId = $('#modal_req_id');
    var spinnerHtml = '<div class="text-center" style="padding: 30px;"><i class="fa fa-spinner fa-spin fa-3x text-blue"></i><p style="margin-top:10px;">Loading details...</p></div>';

    $(document).on('click', '.btn-view-details', function(e) {
        e.preventDefault();
        var reqId = $(this).data('id');
        if (!reqId) return;

        $modalReqId.text(reqId);
        $modalBody.html(spinnerHtml);
        $modal.modal('show');

        $.ajax({
            url: '<?= base_url("Requisition_form/get_requisition_details/"); ?>' + reqId,
            type: 'GET',
            dataType: 'html',
            success: function(response) {
                $modalBody.html(response);
            },
            error: function() {
                $modalBody.html('<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Failed to load details.</div>');
            }
        });
    });

    // Action Modal Popup Script
    var $actionModal = $('#requisitionActionModal');
    var baseUrl = '<?= base_url("Requisition_form/update_status/"); ?>';

    $(document).on('click', '.btn-action-popup', function(e) {
        e.preventDefault();
        var reqId = $(this).data('id');
        var status = $(this).data('status');

        if (!reqId) return;

        $('#action_req_id').text(reqId);

        // Update URLs dynamically
        $('#btnModalApprove').attr('href', baseUrl + reqId + '/approved');
        $('#btnModalReject').attr('href', baseUrl + reqId + '/rejected');
        $('#btnModalGiven').attr('href', baseUrl + reqId + '/given');

        // Toggle buttons based on current status
        if (status === 'pending') {
            $('#btnModalApprove, #btnModalReject, #btnModalGiven').show();
        } else if (status === 'approved') {
            $('#btnModalApprove, #btnModalReject').hide();
            $('#btnModalGiven').show();
        }

        $actionModal.modal('show');
    });
});
</script>