<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Duty Hours & Leave Management</title>
    
    <style>
        body { background: #f4f7fc; font-family: 'Segoe UI', Roboto, system-ui, sans-serif; }
        
        /* Step Navigation Bar */
        .step-nav { display: flex; border-bottom: 2px solid #dce3ec; margin-bottom: 1.5rem; background: #fff; border-radius: 0.5rem 0.5rem 0 0; }
        .step-nav-item { flex: 1; text-align: center; padding: 1rem; font-weight: 600; color: #5e7188; cursor: pointer; transition: 0.2s; border-bottom: 3px solid transparent; }
        .step-nav-item.active { color: #1e3a5f; border-bottom-color: #1f7b4d; background: #f8fafc; }
        .step-nav-item:hover { background: #f1f5f9; }
        .step-number { background: #cbd5e1; color: #fff; border-radius: 50%; padding: 2px 8px; margin-right: 8px; font-size: 0.85rem; }
        .step-nav-item.active .step-number { background: #1f7b4d; }

        .tab-content-step { display: none; }
        .tab-content-step.active { display: block; }

        /* General Card & Form Elements */
        .card { border: 1px solid #dde2e9; border-radius: 0.5rem; box-shadow: 0 4px 10px rgba(0,0,0,0.02); background: #ffffff; margin-bottom: 1.5rem; }
        .card-header { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 0.9rem 1.25rem; }
        .card-header h3 { font-size: 1.1rem; font-weight: 600; margin: 0; color: #0b2b4a; }
        .card-body { padding: 1.25rem; }

        .form-group label { font-weight: 600; color: #1e3a5f; font-size: 0.85rem; margin-bottom: 0.3rem; }
        .form-control { border: 1px solid #d0d7e2; border-radius: 0.35rem; padding: 0.5rem; font-size: 0.9rem; }
        .staff_select_box { min-height: 120px; font-size: 13px; }
        .staff_select_box option { padding: 0.4rem; font-size: 12px; }

        /* Buttons & Badges */
        .btn { border-radius: 0.3rem; font-weight: 500; padding: 0.45rem 0.9rem; font-size: 0.85rem; }
        .btn-success { background-color: #1f7b4d; border-color: #1a6a41; color: #fff; }
        .btn-info { background-color: #2c5a7a; border-color: #234862; color: #fff; }
        .btn-warning { background-color: #d97706; border-color: #b45309; color: #fff; }
        .btn-danger { background-color: #dc2626; border-color: #b91c1c; color: #fff; }
        .btn-block { width: 100%; }

        .badge { font-weight: 500; padding: 0.35rem 0.65rem; border-radius: 20px; font-size: 0.75rem; }
        .badge-success { background-color: #1f7b4d; color: white; }
        .badge-danger { background-color: #b13e3e; color: white; }
        .badge-info { background-color: #2c5a7a; color: white; }

        /* Tables */
        .table { margin-bottom: 0; font-size: 0.85rem; }
        .table thead th { background-color: #1e2f44 !important; color: #ffffff !important; font-weight: 600; padding: 0.75rem; font-size: 11px; text-transform: uppercase; }
        .table td { vertical-align: middle; padding: 0.65rem; font-size: 12px; border-color: #e6edf5; }
        .table-hover tbody tr:hover { background-color: #f4f9ff; }

        .alert { border-radius: 0.3rem; border-left: 5px solid; background: #fff; padding: 0.8rem 1rem; }
        .alert-success { border-left-color: #1f7b4d; color: #13522e; background: #eafaf0; }
        .alert-danger { border-left-color: #b13e3e; color: #861f1f; background: #fceeef; }
    </style>
</head>
<body>
<div class="content-wrapper p-3">

    <section class="content-header mb-3">
        <h1 style="font-size:1.5rem; font-weight:600; color:#102a40;">
            <i class="fas fa-tasks mr-2" style="color:#2c5a7a;"></i>Staff Operations Dashboard
        </h1>
    </section>

    <!-- Flash Messages -->
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success mb-3"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger mb-3"><?= $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <!-- Multi-Step Navigation -->
    <div class="step-nav">
        <div class="step-nav-item active" onclick="switchStep(1)">
            <span class="step-number">1</span> Step 1: Set Duty Hours
        </div>
        <div class="step-nav-item" onclick="switchStep(2)">
            <span class="step-number">2</span> Step 2: Set Leave Type
        </div>
    </div>

    <section class="content">

        <!-- ==========================================
             STEP 1: DUTY HOUR SECTION
        ========================================== -->
        <div id="step-1" class="tab-content-step active">
            <div class="row">
                <!-- Form Column -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title" id="duty_form_title"><i class="fas fa-clock mr-2"></i>Set Duty Hours</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-2">
                                <label><i class="fa fa-search"></i> Search Staff</label>
                                <input type="text" class="form-control staff_filter_input" data-target="#duty_staff_select" placeholder="Search Name or ID...">
                            </div>

                            <?= form_open('admin/Leave_type_controller/save_duty_hour', ['id' => 'duty_form']); ?>
                                <input type="hidden" name="duty_id" id="duty_id_input" value="">
                                
                                <div class="form-group">
                                    <label>Select Staff</label>
                                    <select name="staff_id" id="duty_staff_select" class="form-control staff_select_box" required size="5">
                                        <?php foreach($staff_list as $st): ?>
                                            <option value="<?= $st['id']; ?>" data-name="<?= strtolower($st['staff_name']); ?>" data-emp="<?= strtolower($st['employee_id']); ?>">
                                                <?= $st['staff_name']; ?> (ID: <?= $st['employee_id']; ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Duty Hours (Per Working Day)</label>
                                    <input type="number" step="0.01" min="0.1" max="24" name="duty_hours" id="duty_hours_input" class="form-control" placeholder="e.g. 8.00" required>
                                </div>
                                
                                <button type="submit" class="btn btn-info btn-block" id="duty_submit_btn">
                                    <i class="fas fa-save mr-1"></i> Save Duty Hours
                                </button>
                                <button type="button" class="btn btn-secondary btn-block mt-2" id="duty_cancel_btn" style="display:none;" onclick="resetDutyForm()">
                                    Cancel Edit
                                </button>
                            <?= form_close(); ?>
                        </div>
                    </div>
                </div>

                <!-- Table Column -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-list mr-2"></i>Active Duty Hour Roster</h3>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Staff Name</th>
                                        <th>Employee ID</th>
                                        <th>Daily Hours</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($duty_records)): foreach($duty_records as $idx => $row): ?>
                                        <tr>
                                            <td><?= $idx + 1; ?></td>
                                            <td><strong><?= $row['staff_name']; ?></strong></td>
                                            <td><?= $row['employee_id']; ?></td>
                                            <td>
                                                <span class="badge badge-info"><?= number_format($row['duty_hours'], 2); ?> Hours</span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-warning" onclick="editDuty('<?= $row['duty_id']; ?>', '<?= $row['staff_id']; ?>', '<?= $row['duty_hours']; ?>')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="<?= site_url('admin/Leave_type_controller/delete_duty_hour/'.$row['duty_id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this record?');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; else: ?>
                                        <tr><td colspan="5" class="text-center text-muted">No duty hours assigned yet.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             STEP 2: LEAVE TYPE SECTION
        ========================================== -->
        <div id="step-2" class="tab-content-step">
            <div class="row">
                <!-- Form Column -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title" id="leave_form_title"><i class="fas fa-plus-circle mr-2"></i>Add Staff Leave</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-2">
                                <label><i class="fa fa-search"></i> Search Staff</label>
                                <input type="text" class="form-control staff_filter_input" data-target="#leave_staff_select" placeholder="Search Name or ID...">
                            </div>

                            <?= form_open('admin/Leave_type_controller/save_leave_type', ['id' => 'leave_form']); ?>
                                <input type="hidden" name="leave_id" id="leave_id_input" value="">

                                <div class="form-group">
                                    <label>Select Staff</label>
                                    <select name="staff_id" id="leave_staff_select" class="form-control staff_select_box" required size="5">
                                        <?php foreach($staff_list as $st): ?>
                                            <option value="<?= $st['id']; ?>" data-name="<?= strtolower($st['staff_name']); ?>" data-emp="<?= strtolower($st['employee_id']); ?>">
                                                <?= $st['staff_name']; ?> (ID: <?= $st['employee_id']; ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Leave Type</label>
                                    <select name="leave_type" id="leave_type_input" class="form-control" required>
                                        <option value="Paid">Paid</option>
                                        <option value="Non Paid">Non Paid (Salary Deducted)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Leave Date</label>
                                    <input type="date" name="leave_date" id="leave_date_input" class="form-control" required>
                                </div>

                                <button type="submit" class="btn btn-success btn-block" id="leave_submit_btn">
                                    <i class="fas fa-check-circle mr-1"></i> Save Leave Record
                                </button>
                                <button type="button" class="btn btn-secondary btn-block mt-2" id="leave_cancel_btn" style="display:none;" onclick="resetLeaveForm()">
                                    Cancel Edit
                                </button>
                            <?= form_close(); ?>
                        </div>
                    </div>
                </div>

                <!-- Table Column -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-history mr-2"></i>Leave History</h3>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Staff Name</th>
                                        <th>Employee ID</th>
                                        <th>Type</th>
                                        <th>Leave Date</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($leave_records)): foreach($leave_records as $idx => $row): ?>
                                        <tr>
                                            <td><?= $idx + 1; ?></td>
                                            <td><strong><?= $row['staff_name']; ?></strong></td>
                                            <td><?= $row['employee_id']; ?></td>
                                            <td>
                                                <span class="badge badge-<?= $row['leave_type'] == 'Paid' ? 'success' : 'danger'; ?>">
                                                    <?= $row['leave_type']; ?>
                                                </span>
                                            </td>
                                            <td><?= $row['leave_date']; ?></td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-warning" onclick="editLeave('<?= $row['id']; ?>', '<?= $row['staff_id']; ?>', '<?= $row['leave_type']; ?>', '<?= $row['leave_date']; ?>')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="<?= site_url('admin/Leave_type_controller/delete_leave_type/'.$row['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this leave record?');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; else: ?>
                                        <tr><td colspan="6" class="text-center text-muted">No leave records found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Toggle Steps
function switchStep(step) {
    $('.step-nav-item').removeClass('active');
    $('.tab-content-step').removeClass('active');
    
    $('.step-nav-item:nth-child(' + step + ')').addClass('active');
    $('#step-' + step).addClass('active');
}

// Search Filter Logic
$(document).ready(function() {
    $('.staff_filter_input').on('keyup input', function() {
        var query = $(this).val().toLowerCase().trim();
        var target = $(this).data('target');
        
        $(target + ' option').each(function() {
            var name  = $(this).attr('data-name') || '';
            var empId = $(this).attr('data-emp') || '';
            
            if (name.indexOf(query) > -1 || empId.indexOf(query) > -1 || query === '') {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
});

// Edit Duty Hour Record
function editDuty(id, staffId, hours) {
    $('#duty_id_input').val(id);
    $('#duty_staff_select').val(staffId);
    $('#duty_hours_input').val(hours);
    
    $('#duty_form_title').html('<i class="fas fa-edit mr-2"></i>Update Duty Hours');
    $('#duty_submit_btn').removeClass('btn-info').addClass('btn-warning').html('<i class="fas fa-sync mr-1"></i> Update Duty Hours');
    $('#duty_cancel_btn').show();
}

function resetDutyForm() {
    $('#duty_id_input').val('');
    $('#duty_form')[0].reset();
    $('#duty_form_title').html('<i class="fas fa-clock mr-2"></i>Set Duty Hours');
    $('#duty_submit_btn').removeClass('btn-warning').addClass('btn-info').html('<i class="fas fa-save mr-1"></i> Save Duty Hours');
    $('#duty_cancel_btn').hide();
}

// Edit Leave Record
function editLeave(id, staffId, type, date) {
    $('#leave_id_input').val(id);
    $('#leave_staff_select').val(staffId);
    $('#leave_type_input').val(type);
    $('#leave_date_input').val(date);
    
    $('#leave_form_title').html('<i class="fas fa-edit mr-2"></i>Update Staff Leave');
    $('#leave_submit_btn').removeClass('btn-success').addClass('btn-warning').html('<i class="fas fa-sync mr-1"></i> Update Leave Record');
    $('#leave_cancel_btn').show();
}

function resetLeaveForm() {
    $('#leave_id_input').val('');
    $('#leave_form')[0].reset();
    $('#leave_form_title').html('<i class="fas fa-plus-circle mr-2"></i>Add Staff Leave');
    $('#leave_submit_btn').removeClass('btn-warning').addClass('btn-success').html('<i class="fas fa-check-circle mr-1"></i> Save Leave Record');
    $('#leave_cancel_btn').hide();
}
</script>
</body>
</html>