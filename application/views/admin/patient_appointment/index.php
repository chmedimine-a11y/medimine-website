<style>
.dashboard-flex-container {
    display: flex;
    gap: 15px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}
.dashboard-card {
    flex: 1;
    min-width: 180px;
    background: #fff;
    border-radius: 3px;
    padding: 15px;
    box-shadow: 0 1px 1px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-left: 5px solid #d2d6de;
    text-decoration: none !important;
    color: #333;
    transition: all 0.3s ease;
}
.dashboard-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}
.dashboard-card.pending { border-left-color: #f39c12; }
.dashboard-card.approved { border-left-color: #00c0ef; }
.dashboard-card.consulted { border-left-color: #00a65a; }
.dashboard-card.denied { border-left-color: #dd4b39; }
.dashboard-card .info h3 { margin: 0; font-size: 24px; font-weight: bold; }
.dashboard-card .info p { margin: 0; color: #777; font-size: 13px; }
.dashboard-card .icon { font-size: 28px; opacity: 0.3; }

.filter-panel {
    background: #f4f4f4;
    border: 1px solid #d2d6de;
    border-radius: 3px;
    padding: 15px;
    margin-bottom: 15px;
}
.filter-panel > form {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
}
.filter-panel > form > .form-group {
    margin-bottom: 0;
}
.filter-action-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 5px;
}

/* Age & Gender Field Group Design */
.age-gender-wrapper {
    display: flex;
    gap: 10px;
}
.age-box-group {
    display: flex;
    gap: 6px;
    flex: 2;
}
.age-box-group .age-input-box {
    flex: 1;
}
.age-box-group .age-input-box label {
    font-size: 11px;
    color: #666;
    margin-bottom: 2px;
    display: block;
}
.gender-box {
    flex: 1;
}

@media (max-width: 767px) {
    .age-gender-wrapper {
        flex-direction: column;
    }
}
.appointment-actions-row {
    display: flex;
    flex-wrap: nowrap;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
    overflow-x: auto;
    white-space: nowrap;
    padding: 8px 0;
}
.appointment-report-column { flex: 1 0 auto; }
.appointment-report-column > .box {
    display: flex;
    align-items: center;
    gap: 14px;
    width: auto;
    margin: 0;
    border: 0;
    box-shadow: none;
    border-radius: 0;
}
.appointment-report-column .box-header,
.appointment-report-column .box-body { padding: 0; }
.appointment-report-column .box-header { flex-shrink: 0; }
.appointment-report-column .box-title { font-size: 15px; white-space: nowrap; }
.appointment-report-column .box-body {
    display: flex;
    align-items: center;
    flex-wrap: nowrap;
    gap: 14px;
}
.appointment-report-column .form-inline {
    display: flex;
    flex-wrap: nowrap;
    align-items: center;
    gap: 8px;
    margin: 0;
}
.appointment-report-column .form-inline label {
    display: flex;
    align-items: center;
    gap: 6px;
    margin: 0;
    font-weight: normal;
    white-space: nowrap;
}
.appointment-report-column .form-inline .form-control {
    display: inline-block;
    width: 140px;
    height: 32px;
    padding: 5px 8px;
}
.appointment-report-column .form-inline select.form-control { width: 135px; }
.appointment-report-column .box-body > p { margin: 0 !important; white-space: nowrap; }
.appointment-report-column .box-body > a { white-space: nowrap; }
.appointment-actions-row > #createAppointment { flex: 0 0 auto; margin-left: auto; }
.appointment-toast {
    position: fixed;
    top: 70px;
    right: 20px;
    z-index: 1100;
    width: auto;
    max-width: min(420px, calc(100vw - 32px));
    margin: 0;
    padding: 14px 20px;
    border-radius: 6px;
    box-shadow: 0 5px 20px rgba(0,0,0,.16);
    overflow-wrap: anywhere;
}
.appointment-toast i { margin-right: 6px; }
.appointment-toast + .appointment-toast { top: 145px; }
</style>

<div class="content-wrapper">
    <section class="content">
        <?php if ($this->session->flashdata('success')): ?><div class="alert alert-success appointment-toast" role="status"><i class="fa fa-check-circle" aria-hidden="true"></i> <?php echo html_escape($this->session->flashdata('success')); ?></div><?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?><div class="alert alert-danger appointment-toast appointment-toast-error" role="alert"><?php echo html_escape(strip_tags($this->session->flashdata('error'))); ?></div><?php endif; ?>
        <!-- Dashboard Summary Cards -->
        <div class="dashboard-flex-container">
            <a href="<?php echo site_url('admin/patient_appointment/index?tab=pending'); ?>" class="dashboard-card pending">
                <div class="info">
                    <h3><?php echo $count_pending; ?></h3>
                    <p>Pending</p>
                </div>
                <div class="icon"><i class="fa fa-clock-o text-yellow"></i></div>
            </a>
            <a href="<?php echo site_url('admin/patient_appointment/index?tab=approved'); ?>" class="dashboard-card approved">
                <div class="info">
                    <h3><?php echo $count_approved; ?></h3>
                    <p>Approved</p>
                </div>
                <div class="icon"><i class="fa fa-check-circle text-aqua"></i></div>
            </a>
            <a href="<?php echo site_url('admin/patient_appointment/index?tab=consulted'); ?>" class="dashboard-card consulted">
                <div class="info">
                    <h3><?php echo $count_consulted; ?></h3>
                    <p>Consulted</p>
                </div>
                <div class="icon"><i class="fa fa-user-md text-green"></i></div>
            </a>
            <a href="<?php echo site_url('admin/patient_appointment/index?tab=denied'); ?>" class="dashboard-card denied">
                <div class="info">
                    <h3><?php echo $count_denied; ?></h3>
                    <p>Denied</p>
                </div>
                <div class="icon"><i class="fa fa-times-circle text-red"></i></div>
            </a>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><?php echo ucfirst($active_tab); ?> Appointments</h3>
            </div>
            <div class="box-body">
                <div class="filter-panel">
                    <form id="filterForm" method="GET" action="<?php echo site_url('admin/patient_appointment/index'); ?>" class="row">
                        <?php foreach (array('report_period','report_from','report_to','patient_type') as $key): ?><input type="hidden" name="<?php echo $key; ?>" value="<?php echo html_escape($this->input->get($key)); ?>"><?php endforeach; ?>
                        <input type="hidden" name="tab" value="<?php echo html_escape($active_tab); ?>">
                        <div class="col-md-2 form-group">
                            <label for="realtimeSearch">Name / phone / Medimine ID</label>
                            <input type="text" id="realtimeSearch" name="search" class="form-control" placeholder="Type a name or phone..." value="<?php echo html_escape($this->input->get('search')); ?>">
                        </div>
                        <div class="col-md-2 form-group">
                            <label for="doctorFilter">Doctor</label>
                            <select id="doctorFilter" name="doctor_id" class="form-control select2" style="width: 100%;" data-placeholder="Search doctor...">
                                <option value="">All Doctors</option>
                                <?php foreach ($doctors as $doctor) { ?>
                                    <option value="<?php echo (int) $doctor['id']; ?>" <?php echo ((string) $doctor_filter === (string) $doctor['id']) ? 'selected' : ''; ?>>
                                        <?php echo html_escape(trim(($doctor['name'] ?? '') . ' ' . ($doctor['surname'] ?? '')) ?: ($doctor['employee_id'] ?? 'Doctor')); ?>
                                        <?php echo !empty($doctor['employee_id']) ? ' (' . html_escape($doctor['employee_id']) . ')' : ''; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-2 form-group">
                            <label for="dateFilter">Date</label>
                            <select id="dateFilter" name="date_filter" class="form-control">
                                <option value="all" <?php echo (!$this->input->get('date_filter') || $this->input->get('date_filter') == 'all') ? 'selected' : ''; ?>>All Dates</option>
                                <option value="today" <?php echo ($this->input->get('date_filter') == 'today') ? 'selected' : ''; ?>>Today</option>
                                <option value="tomorrow" <?php echo ($this->input->get('date_filter') == 'tomorrow') ? 'selected' : ''; ?>>Tomorrow</option>
                            </select>
                        </div>
                        <div class="col-md-2 form-group">
                            <label for="methodFilter">Appointment Method</label>
                            <select id="methodFilter" name="method_filter" class="form-control" onchange="this.form.submit();">
                                <option value="" <?php echo $method_filter === '' ? 'selected' : ''; ?>>All Methods</option>
                                <option value="Online" <?php echo $method_filter === 'Online' ? 'selected' : ''; ?>>Online</option>
                                <option value="Phone Call" <?php echo $method_filter === 'Phone Call' ? 'selected' : ''; ?>>Phone Call</option>
                                <option value="Branch Visit" <?php echo $method_filter === 'Branch Visit' ? 'selected' : ''; ?>>Branch Visit</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group" style="padding-top: 24px;">
                            <button type="submit" class="btn btn-primary filter-action-btn"><i class="fa fa-search"></i> Search</button>
                            <a href="<?php echo site_url('admin/patient_appointment/index?tab=' . rawurlencode($active_tab)); ?>" class="btn btn-default filter-action-btn">Reset</a>
                            <button type="submit" name="export" value="xls" class="btn btn-success filter-action-btn"><i class="fa fa-file-excel-o"></i> Export</button>
                        </div>
                    </form>
                </div>

                <div class="appointment-actions-row">
                    <div class="appointment-report-column">
                        <?php $this->load->view('admin/patient_appointment/returning_report'); ?>
                    </div>
                    <button type="button" class="btn btn-primary" id="createAppointment">
                        <i class="fa fa-plus"></i> New Appointment
                    </button>
                </div>

                <?php
                    $this->load->view('admin/patient_appointment/appointment_table', array('appointments' => $appointments));
                ?>

                <div class="row">
                    <div class="col-md-12 text-center">
                        <?php echo $pagination; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Scripts with AdminLTE 2 Modal Fixes for Select2 -->
<script type="text/javascript">
$(document).ready(function() {
    setTimeout(function() { $('.appointment-toast').remove(); }, 3000);
    var searchTimer;

    $('#realtimeSearch').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            $('#filterForm')[0].submit();
        }, 400);
    });

    if ($.fn.select2) {
        $('.select2').not('#newPatientAppointmentModal .select2').select2({
            width: '100%'
        });
    }

    $('#newPatientAppointmentModal').on('shown.bs.modal', function () {
        $(this).find('.select2').select2({
            width: '100%',
            dropdownParent: $('#newPatientAppointmentModal')
        });
    });

    $(document).on('click', '.view-appointment-button', function() {
        var $button = $(this);
        var ageParts = [];
        var years = parseInt($button.data('year'), 10) || 0;
        var months = parseInt($button.data('month'), 10) || 0;
        var days = parseInt($button.data('day'), 10) || 0;
        var directAge = parseInt($button.data('age'), 10);

        if (years > 0) ageParts.push(years + ' year' + (years > 1 ? 's' : ''));
        if (months > 0) ageParts.push(months + ' month' + (months > 1 ? 's' : ''));
        if (days > 0) ageParts.push(days + ' day' + (days > 1 ? 's' : ''));

        var patientAge = ageParts.length ? ageParts.join(' ') : (directAge ? directAge + ' year' + (directAge > 1 ? 's' : '') : 'N/A');
        var description = ($button.data('description') || '').toString();

        $('#viewAppointmentId').text($button.data('id'));
        $('#viewPatientName').text($button.data('patientName') || 'N/A');
        $('#viewPhone').text($button.data('phone') || 'N/A');
        $('#viewEmail').text($button.data('email') || 'N/A');
        $('#viewGender').text(($button.data('gender') || 'N/A').charAt(0).toUpperCase() + ($button.data('gender') || 'N/A').slice(1));
        $('#viewAge').text(patientAge);
        $('#viewDoctor').text($button.data('doctorName') || 'N/A');
        $('#viewDepartment').text($button.data('departmentName') || 'N/A');
        $('#viewServiceType').text($button.data('serviceType') || 'Not specified');
        $('#viewPatientType').text($button.data('patientLabel'));
        $('#viewMethod').text($button.data('method') || 'N/A');
        $('#viewCreatedBy').text($button.data('createdBy') || 'N/A');
        $('#viewCreatedAt').text($button.data('createdAt') || 'N/A');
        $('#viewDate').text($button.data('dateAppointment') || 'N/A');
        $('#viewStatus').text(($button.data('status') || 'N/A').charAt(0).toUpperCase() + ($button.data('status') || 'N/A').slice(1));
        $('#viewDescription').text(description || 'No description provided.');
        $('#viewAppointmentModal').modal('show');
    });

    $(document).on('click', '.change-status-button', function() {
        $('#statusAppointmentId').val($(this).data('id'));
        $('#statusSelect').val($(this).data('status'));
        $('#statusModal').modal('show');
    });

    $('#statusForm').on('submit', function(event) {
        event.preventDefault();
        $.ajax({
            url: '<?php echo site_url("admin/patient_appointment/change_status"); ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            }
        });
    });
});
</script>

<!-- New Appointment Modal Form (Professional Clean UI Layout) -->
<div class="modal fade" id="newPatientAppointmentModal" tabindex="-1" role="dialog" aria-labelledby="newPatientAppointmentModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <?php echo form_open('admin/patient_appointment/save_appointment', array('id'=>'appointmentForm')); ?>
                <input type="hidden" name="appointment_csrf" value="<?php echo html_escape($this->session->userdata('appointment_csrf')); ?>"><input type="hidden" name="appointment_id">
                <input type="hidden" name="patient_id">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" id="newPatientAppointmentModalLabel"><i class="fa fa-plus-square"></i> Create New Appointment</h4>
                </div>
                <div class="modal-body" style="padding: 20px 25px;">
                    
                    <div class="form-group">
                        <label>Find existing patient by Medimine ID / mobile number</label>
                        <input id="patientLookup" class="form-control" autocomplete="off" placeholder="Enter at least 3 characters">
                        <div id="patientResults" class="list-group"></div>
                        <p id="selectedPatient" class="text-success" aria-live="polite">New / unlinked patient</p>
                        <button type="button" id="clearPatient" class="btn btn-default btn-sm">Clear patient selection</button>
                    </div>
                    <div class="form-group"><label>Service Type *</label><select name="service_type" class="form-control" required>
                        <option value="">Select service type</option><option>Telemedicine</option><option value="Live Consultation">Live Consultation (সরাসরি সাক্ষাৎ)</option>
                    </select></div>
                    <!-- Section 1: Appointment Details -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><i class="fa fa-user-md"></i> Doctor <span class="text-red">*</span></label>
                                <select name="doctor_id" class="form-control select2" style="width: 100%;" data-placeholder="Select doctor..." required>
                                    <option value="">Select doctor</option>
                                    <?php foreach ($doctors as $doctor) { ?>
                                        <option value="<?php echo (int) $doctor['id']; ?>">
                                            <?php echo html_escape(trim(($doctor['name'] ?? '') . ' ' . ($doctor['surname'] ?? '')) ?: ($doctor['employee_id'] ?? 'Doctor')); ?>
                                            <?php echo !empty($doctor['employee_id']) ? ' (' . html_escape($doctor['employee_id']) . ')' : ''; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><i class="fa fa-calendar"></i> Appointment Date <span class="text-red">*</span></label>
                                <input type="datetime-local" name="date_appointment" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><i class="fa fa-tag"></i> Appointment Method <span class="text-red">*</span></label>
                                <select name="method_appointment" class="form-control" required>
                                    <option value="">Select method</option>
                                    <option value="Online">Online</option><option value="Phone Call">Phone Call</option>
                                    <option value="Branch Visit">Branch Visit</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr style="margin: 10px 0 20px 0; border-top: 1px dashed #d2d6de;">

                    <!-- Section 2: Patient Information -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><i class="fa fa-user"></i> Patient Name <span class="text-red">*</span></label>
                                <input type="text" name="patient_name" class="form-control" placeholder="Enter patient name" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><i class="fa fa-phone"></i> Phone Number <span class="text-red">*</span></label>
                                <input type="text" name="phone" class="form-control" placeholder="017XXXXXXXX" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><i class="fa fa-envelope"></i> Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="patient@example.com">
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Age & Gender -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label><i class="fa fa-info-circle"></i> Age & Gender</label>
                                <div class="age-gender-wrapper">
                                    <div class="age-box-group">
                                        <div class="age-input-box">
                                            <label>Years</label>
                                            <input type="number" name="age_year" min="0" max="120" placeholder="Yrs" class="form-control">
                                        </div>
                                        <div class="age-input-box">
                                            <label>Months</label>
                                            <input type="number" name="age_month" min="0" max="12" placeholder="Mth" class="form-control">
                                        </div>
                                        <div class="age-input-box">
                                            <label>Days</label>
                                            <input type="number" name="age_day" min="0" max="31" placeholder="Day" class="form-control">
                                        </div>
                                    </div>
                                    <div class="gender-box">
                                        <label style="font-size: 11px; color: #666; margin-bottom: 2px; display: block;">Gender</label>
                                        <select name="gender" class="form-control">
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                            <option value="others">Others</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Notes / Description -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label><i class="fa fa-pencil"></i> Description / Problem Notes</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Write any additional symptoms or details here..."></textarea>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Create Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Appointment Details Modal -->
<div class="modal fade" id="viewAppointmentModal" tabindex="-1" role="dialog" aria-labelledby="viewAppointmentModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="viewAppointmentModalLabel"><i class="fa fa-user-md"></i> Appointment Details</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Appointment ID:</strong> <span id="viewAppointmentId">-</span></p>
                        <p><strong>Patient Name:</strong> <span id="viewPatientName">-</span></p>
                        <p><strong>Phone:</strong> <span id="viewPhone">-</span></p>
                        <p><strong>Email:</strong> <span id="viewEmail">-</span></p>
                        <p><strong>Gender:</strong> <span id="viewGender">-</span></p>
                        <p><strong>Age:</strong> <span id="viewAge">-</span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Doctor:</strong> <span id="viewDoctor">-</span></p>
                        <p><strong>Department:</strong> <span id="viewDepartment">-</span></p>
                        <p><strong>Appointment Method:</strong> <span id="viewMethod">-</span></p><p><strong>Service Type:</strong> <span id="viewServiceType"></span></p><p><strong>Patient Type:</strong> <span id="viewPatientType"></span></p>
                        <p><strong>Appointment Date:</strong> <span id="viewDate">-</span></p>
                        <p><strong>Created By:</strong> <span id="viewCreatedBy">-</span></p>
                        <p><strong>Created At:</strong> <span id="viewCreatedAt">-</span></p>
                        <p><strong>Status:</strong> <span id="viewStatus">-</span></p>
                    </div>
                </div>

                <div class="well" style="margin-top: 10px; margin-bottom: 0;">
                    <h5 style="margin-top: 0; margin-bottom: 10px;"><strong>Description / Notes</strong></h5>
                    <div id="viewDescription" style="white-space: pre-line;">-</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="statusModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="statusForm"><input type="hidden" name="appointment_csrf" value="<?php echo html_escape($this->session->userdata('appointment_csrf')); ?>">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" id="statusModalLabel">Change appointment status</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="statusAppointmentId">
                    <div class="form-group">
                        <label for="statusSelect">New status</label>
                        <select name="status" id="statusSelect" class="form-control" required>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="denied">Denied</option>
                            <option value="Consulted">Consulted</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save status</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
$(function() {
 var form = $('#appointmentForm'), timer, request, sequence = 0;
 function clearPatient() {
  form.find('[name=patient_id]').val(''); form.find('[name=patient_name]').prop('readonly', false);
  $('#selectedPatient').text('New / unlinked patient'); $('#patientResults').empty();
 }
 $('#clearPatient').on('click', clearPatient);
 $('#createAppointment').on('click', function() {
  form[0].reset(); clearPatient(); form.find('[name=appointment_id]').val('');
  form.find('select').trigger('change'); $('#newPatientAppointmentModalLabel').text('Create Appointment');
  $('#newPatientAppointmentModal').modal('show');
 });
 $('.edit-appointment').on('click', function() {
  var row = JSON.parse($(this).attr('data-appointment')); form[0].reset(); clearPatient();
  $.each(['doctor_id','patient_id','patient_name','phone','email','gender','description','service_type','method_appointment'], function(_, key) { form.find('[name='+key+']').val(row[key] || ''); });
  form.find('[name=gender]').val((row.gender || '').toLowerCase());
  form.find('[name=appointment_id]').val(row.id);
  form.find('[name=date_appointment]').val(row.date_appointment.replace(' ', 'T').slice(0,16));
  $.each({age_year:'year',age_month:'month',age_day:'day'},function(key,value){ form.find('[name='+key+']').val(row[value] || 0); });
  if (row.patient_id) { form.find('[name=patient_name]').prop('readonly', true); $('#selectedPatient').text('Existing patient: ' + (row.medimine_id || row.patient_id)); }
  form.find('select').trigger('change'); $('#newPatientAppointmentModalLabel').text('Edit Appointment #' + row.id);
  $('#newPatientAppointmentModal').modal('show');
 });
 $('#patientLookup').on('input', function() {
  clearTimeout(timer); if(request) request.abort(); var q = this.value.trim(), version = ++sequence;
  $('#patientResults').empty(); if(q.length < 3) return;
  timer = setTimeout(function() {
   request = $.getJSON(<?php echo json_encode(site_url('admin/patient_appointment/search_patients')); ?>, {q:q}).done(function(rows) {
    if(version !== sequence) return;
    var results = $('#patientResults').empty(); if(!rows.length) results.text('No matching patients.');
    $.each(rows, function(_, patient) {
     $('<button type="button" class="list-group-item"></button>').text(patient.patient_name + ' | ' + (patient.medimine_id || 'ID ' + patient.id) + ' | ' + patient.mobileno).on('click', function() {
      form.find('[name=patient_id]').val(patient.id);
      $.each({patient_name:'patient_name',phone:'mobileno',email:'email',age_year:'age',age_month:'month',age_day:'day'}, function(field, key) { form.find('[name='+field+']').val(patient[key] || ''); });
      form.find('[name=gender]').val((patient.gender || '').toLowerCase());
      form.find('[name=patient_name]').prop('readonly',true);
      $('#selectedPatient').text('Existing patient: ' + patient.patient_name + ' | ' + (patient.medimine_id || patient.id)); results.empty();
     }).appendTo(results);
    });
   }).fail(function(_,status) { if(status !== 'abort') $('#patientResults').text('Patient search failed. Please try again.'); });
  }, 300);
 });
});
</script>
