<div class="content-wrapper">
    <section class="content">


        <div class="box box-primary">
            <ul class="nav nav-tabs navlistscroll">
                <li class="active"><a href="#tab_today" data-toggle="tab">Today Appointment</a></li>
                <li><a href="#tab_upcoming" data-toggle="tab">Upcoming Appointment</a></li>
                <li><a href="#tab_old" data-toggle="tab">Old Appointment</a></li>
                <li><a href="#tab_confirmed" data-toggle="tab">Confirmed Appointment</a></li>
                <li><a href="#tab_consulted" data-toggle="tab">Consulted Appointment</a></li>
            </ul>

            <div class="box box-default">
    <div class="box-header with-border">
      
    </div>
    <div class="box-body">
        <form action="<?php echo base_url('admin/appointment/index'); ?>" method="get">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Patient Info</label>
                        <input type="text" name="search_text" class="form-control" placeholder="Name or Mobile..." value="<?php echo $this->input->get('search_text'); ?>">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Doctor</label>
                        <select name="doctor_id" class="form-control select2">
                            <option value="">All Doctors</option>
                            <?php foreach($doctors as $dr) { ?>
                                <option value="<?php echo $dr['id']; ?>" <?php echo ($this->input->get('doctor_id') == $dr['id']) ? 'selected' : ''; ?>>
                                    <?php echo $dr['name']." ".$dr['surname']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label>From Date</label>
                        <input type="date" name="date_from" class="form-control" value="<?php echo $this->input->get('date_from'); ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>To Date</label>
                        <input type="date" name="date_to" class="form-control" value="<?php echo $this->input->get('date_to'); ?>">
                    </div>
                </div>

                <div class="col-md-2">
                    <label style="display: block;">&nbsp;</label>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter</button>
                    <a href="<?php echo base_url('admin/appointment/index'); ?>" class="btn btn-default btn-sm">Clear</a>
                </div>
            </div>
        </form>
    </div>
</div>

            <div class="tab-content">
                <div class="tab-pane active" id="tab_today">
                    <div class="box-header with-border">
                        <button data-toggle="modal" data-target="#myModal" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Add Appointment</button>

                        <?php 
// Initialize visibility
$show_add_slot_btn = false;

// Check if user is Super Admin (Role 7)
if ($staff['role_id'] == 7) {
    $show_add_slot_btn = true;
} 
// OR check if they have the specific permission
elseif ($this->rbac->hasPrivilege('appointment_permission_slot', 'can_view')) {
    $show_add_slot_btn = true;
}

if ($show_add_slot_btn) { 
?>
    <a href="<?php echo base_url(); ?>admin/appointment/slots" class="btn btn-primary btn-sm" style="background:#1c519c;">
        <i class="fa fa-plus"></i> Add Chamber Time
    </a>
<?php } ?>


                                                                                          
                                                                                                         
                                                       

                    </div>
                    <?php renderTable($today_list); ?>
                </div>

                <div class="tab-pane" id="tab_upcoming">
                    <?php renderTable($upcoming_list); ?>
                </div>

                <div class="tab-pane" id="tab_old">
                    <?php renderTable($old_list); ?>
                </div>

                <div class="tab-pane" id="tab_confirmed">
                    <?php renderTable($confirmed_list); ?>
                </div>

                <div class="tab-pane" id="tab_consulted">
                    <?php renderTable($consulted_list); ?>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">New Appointment</h4>

               
            </div>


            <div class="modal-body" style="background:#f4f4f4; border-bottom: 1px solid #ddd;">
                <div class="row">
                    <div class="col-md-6" style="position: relative;"> <label>Search Patient (Medimine ID or Mobile)</label>
    <div class="input-group">
        <input type="text" id="m_search_id" class="form-control" placeholder="Start typing mobile or ID..." autocomplete="off">
        <span class="input-group-btn">
            <button type="button" class="btn btn-default"><i class="fa fa-search"></i></button>
        </span>
    </div>
    
    <div id="patient_results_list" 
         style="display: none; position: absolute; top: 100%; left: 15px; right: 15px; z-index: 9999; background: white; border: 1px solid #ccc; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-radius: 0 0 4px 4px;">
        <ul class="list-group" id="results_ul" style="margin-bottom: 0; max-height: 250px; overflow-y: auto;">
            </ul>
    </div>
</div>
                </div>
            </div>

            <form action="<?php echo base_url('admin/appointment/add'); ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="patient_id" id="val_patient_id" value="0">
                    <input type="hidden" name="medimine_id" id="val_medimine_id" value="0">

                    <div class="row">

                         <div class="col-md-4">
                            <div class="form-group">
                                <label>Date*</label>
                                <input type="date" name="date" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Patient Name*</label>
                                <input type="text" name="patient_name" id="val_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Gender</label>
                                <select name="gender" id="val_gender" class="form-control">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Age</label>
                                <input type="number" name="age" id="val_age" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" id="val_phone" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Doctor*</label>
                                <select name="doctorid" class="form-control" required>
                                    <option value="">Select Doctor</option>
                                    <?php foreach($doctors as $dr) { ?>
                                        <option value="<?php echo $dr['id']; ?>"><?php echo $dr['name']." ".$dr['surname']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>


                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Address*</label>
                               <input type="text" name="address" class="form-control" required>
                            </div>
                        </div>

                       <!--
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Shift</label>
                                <select name="shift" class="form-control">
                                    <option value="Morning">Morning</option>
                                    <option value="Evening">Evening</option>
                                    <option value="Night">Night</option>
                                </select>
                            </div>
                        </div>

                       -->


                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Serial Number</label>
                                <input type="text" name="serial_number" id="val_serial_number" class="form-control" readonly>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Slot</label>
                                <select name="slot" class="form-control">
 
                                  
                                </select>
                            </div>
                        </div>


                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Purpose</label>
                                <select name="purpose" class="form-control">
                                 <option value="" >Select Purpose</option>   
                                <option value="Chamber First visit">Chamber First visit</option>
                                <option value="Chamber Second Visit">Chamber Second Visit</option>
                                <option value="Follow Up">Follow Up</option>
                                <option value="Medical Test">Medical Test</option>

                                  
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Priority</label>
                                <select name="priority" class="form-control">
                                    <?php foreach($appoint_priority_list as $pr) { ?>
                                        <option value="<?php echo $pr['id']; ?>"><?php echo $pr['appoint_priority']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Live Consult</label>
                                <select name="live_consult" class="form-control">
                                    <option value="no">No</option>
                                    <option value="yes">Yes</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Note</label>
                                <textarea name="message" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary pull-right">Save Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="approveModal" role="dialog">
    <div class="modal-dialog modal-lg">
        <form action="<?php echo base_url('admin/appointment/confirm_approval'); ?>" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Approve Appointment & Generate Bill</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="appointment_id" id="app_id">
                    <input type="hidden" name="doctor_id" id="app_doctor_id">
                    <input type="hidden" name="patient_id" id="app_existing_patient_id">
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Patient Name</label>
                                <input type="text" name="patient_name" id="app_name" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="mobileno" id="app_phone" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Address*</label>
                                <input type="text" name="address" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Age</label>
                                <input type="number" name="age" id="app_age" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Gender</label>
                                <input type="text" name="gender" id="app_gender" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Payment Mode</label>
                                <select name="payment_mode" class="form-control">
                                    <option value="Cash">Cash</option>
                                    <option value="Bkash">Bkash</option>
                                    <option value="Nagad">Nagad</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Doctor Fee (Amount)*</label>
                                <input type="number" name="amount" class="form-control" required placeholder="0.00">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Confirm & Print Bill</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php function renderTable($list) { ?>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Appointment Id</th>
                <th>Patient</th>
                <th>Phone</th>
                <th>Doctor</th>
                <th>Date</th>

                <th>Serial Number</th>
                <th>Slot</th>
                <th>Purpose</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($list)) { foreach($list as $row) { ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo $row['patient_name']; ?></td>
                    <td><?php echo $row['mobileno']; ?></td>
                    <td>
                        <?php if (!empty($row['doctor'])) { ?>
                            <a href="<?php echo base_url('admin/staff/profile/' . $row['doctor']); ?>">
                                <?php echo composeStaffNameByString($row['doctor_name'], $row['doctor_surname'], isset($row['doctor_employee_id']) ? $row['doctor_employee_id'] : ''); ?>
                            </a>
                        <?php } else { ?>
                            <?php echo $row['doctor_name']; ?>
                        <?php } ?>
                    </td>
                    <td><?php echo date('d-M-Y', strtotime($row['date'])); ?></td>
                    <td><?php echo $row['serial_number']; ?></td>
                   <td>
<?php
if (!empty($row['slot'])) {

    $parts = explode('-', $row['slot']);

    $start = date("h:i A", strtotime($parts[0]));
    $end   = date("h:i A", strtotime($parts[1]));

    echo $start . " - " . $end;
}
?>
</td>
                     <td><?php echo $row['purpose']; ?></td>
                    <td>
                        <?php 
                            // Determine label color based on status
                            $labelClass = 'label-warning'; // Default (Pending)
                            if($row['appointment_status'] == 'approved'){
                                $labelClass = 'label-info'; // Blue for Approved
                            } elseif($row['appointment_status'] == 'consulted' || $row['appointment_status'] == 'checked'){
                                $labelClass = 'label-success'; // Green for Consulted
                            }
                        ?>
                        <span class="label <?php echo $labelClass; ?>">
                            <?php echo ucfirst($row['appointment_status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if($row['appointment_status'] == 'pending') { ?>
                            <button type="button" 
                                    class="btn btn-success btn-xs btn-approve" 
                                    data-id="<?php echo $row['id']; ?>"
                                    data-patientid="<?php echo $row['patient_id']; ?>"
                                    data-name="<?php echo $row['patient_name']; ?>"
                                    data-gender="<?php echo $row['gender']; ?>"
                                    data-age="<?php echo $row['age']; ?>"
                                    data-phone="<?php echo $row['mobileno']; ?>"
                                    data-doctorid="<?php echo $row['doctor']; ?>">
                                Create Bill
                            </button>
                        <?php } elseif($row['appointment_status'] == 'approved') { ?>
                            <a href="<?php echo base_url('admin/appointment/consult/'.$row['id']); ?>" 
                               class="btn btn-info btn-xs"
                               onclick="return confirm('Change status to Consulted?')">
                               Consult Now
                            </a>
                        <?php } else { ?>
                            <span class="text-success"><i class="fa fa-check"></i> Consulted</span>
                        <?php } ?>
                    </td>
                </tr>
            <?php } } else { echo "<tr><td colspan='7' class='text-center'>No Data Found</td></tr>"; } ?>
        </tbody>
    </table>
<?php } ?>

<script>
$(document).ready(function() {
    // 1. Fetch Patient by ID or Mobile
    $('#btn_m_search').click(function() {
        var term = $('#m_search_id').val();
        if(!term) return;
        $.ajax({
            url: '<?php echo base_url('admin/appointment/search_patient_ajax'); ?>',
            type: 'POST',
            data: {search_term: term}, // Matches the new controller logic
            dataType: 'json',
            success: function(res) {
                if(res.status == 'success') {
                    var patient = res.data[0];
                    $('#val_patient_id').val(patient.id);
                    $('#val_medimine_id').val(patient.medimine_id);
                    $('#val_name').val(patient.patient_name);
                    $('#val_gender').val(patient.gender);
                    $('#val_age').val(patient.age);
                    $('#val_phone').val(patient.mobileno);
                } else {
                    alert("Patient not found. Entering as New Patient.");
                    $('#val_patient_id').val(0);
                    $('#val_medimine_id').val(0);
                }
            }
        });
    });

    // 2. Open Approve Modal and Populate
    $('.btn-approve').on('click', function() {
        $('#app_id').val($(this).data('id'));
        $('#app_existing_patient_id').val($(this).data('patientid'));
        $('#app_name').val($(this).data('name'));
        $('#app_phone').val($(this).data('phone'));
        $('#app_age').val($(this).data('age'));
        $('#app_gender').val($(this).data('gender'));
        $('#app_doctor_id').val($(this).data('doctorid'));
        $('#approveModal').modal('show');
    });
});
</script>

<script>
   $(document).ready(function() {
    // Trigger search as user types (keyup)
    $('#m_search_id').on('keyup', function() {
        var term = $(this).val();
        
        // Only search if 3 or more characters are entered to save server resources
        if(term.length < 3) {
            $('#patient_results_list').hide();
            return;
        }

        $.ajax({
            url: '<?php echo base_url('admin/appointment/search_patient_ajax'); ?>',
            type: 'POST',
            data: {search_term: term},
            dataType: 'json',
            success: function(res) {
                var $listContainer = $('#patient_results_list');
                var $ul = $('#results_ul');
                $ul.empty();

                if(res.status == 'success') {
                    $listContainer.show();
                    
                    $.each(res.data, function(index, patient) {
                        var li = $('<li class="list-group-item" style="cursor:pointer;">')
                            .css({"padding": "10px", "border-bottom": "1px solid #eee"})
                            .html('<i class="fa fa-user text-primary"></i> <strong>' + patient.patient_name + '</strong><br>' +
                                  '<small class="text-muted">' + patient.mobileno + ' | ' + patient.gender + ' | Age: ' + patient.age + '</small>')
                            .attr('data-patient', JSON.stringify(patient));
                        
                        $ul.append(li);
                    });

                    // Handle selection from live list
                    $ul.find('li').off('click').on('click', function() {
                        var p = $(this).data('patient');
                        
                        // Populate the form
                        $('#val_patient_id').val(p.id);
                        $('#val_medimine_id').val(p.medimine_id);
                        $('#val_name').val(p.patient_name);
                        $('#val_gender').val(p.gender);
                        $('#val_age').val(p.age);
                        $('#val_phone').val(p.mobileno);
                        
                        $('#m_search_id').val(p.mobileno); // Update search box with selected number
                        
                        $listContainer.hide();
                    });
                } else {
                    // Show a "No results" or simply hide
                    $ul.append('<li class="list-group-item text-danger">No patient found. Proceed as new.</li>');
                    $listContainer.show();
                    
                    // Reset IDs for new patient
                    $('#val_patient_id').val(0);
                    $('#val_medimine_id').val(0);
                }
            }
        });
    });

    // Hide search results if user clicks outside the search area
    $(document).on('click', function (e) {
        if ($(e.target).closest("#m_search_id").length === 0) {
            $("#patient_results_list").hide();
        }
    });
});
</script>

<script>
$(document).ready(function(){

    // 🔥 Load Serial Number
    function loadSerial(){

        var doctor_id = $('select[name="doctorid"]').val();
        var date = $('input[name="date"]').val();

        if(!doctor_id || !date){
            $('#val_serial_number').val('');
            return;
        }

        $.ajax({
            url: "<?php echo base_url('admin/appointment/get_serial_ajax'); ?>",
            type: "POST",
            data: {
                doctor_id: doctor_id,
                date: date
            },
            success: function(res){

                try {
                    var data = JSON.parse(res);

                    if(data.serial !== undefined){
                        $('#val_serial_number').val(data.serial);
                    } else {
                        $('#val_serial_number').val(1);
                    }

                } catch(e){
                    $('#val_serial_number').val(1);
                }
            }
        });
    }

    // 🔥 Trigger when doctor or date changes
    $(document).on('change', 'select[name="doctorid"], input[name="date"]', function(){
        loadSerial();
    });

    // 🔥 Load when modal opens
    $('#myModal').on('shown.bs.modal', function () {
        loadSerial();
    });

});
</script>
<script>
$(document).ready(function(){

    // 🔥 Convert 24h to AM/PM
    function formatTime(timeStr) {
        if(!timeStr) return '';

        var parts = timeStr.split(':');
        var h = parseInt(parts[0]);
        var m = parts[1];

        var ampm = h >= 12 ? 'PM' : 'AM';
        h = h % 12;
        h = h ? h : 12;

        return (h < 10 ? '0' + h : h) + ':' + m + ' ' + ampm;
    }

    // 🔥 Load Slots from Server
    function loadSlots() {

        var doctor_id = $('select[name="doctorid"]').val();
        var date = $('input[name="date"]').val();

        if(!doctor_id || !date) return;

        $.ajax({
            url: "<?php echo base_url('admin/appointment/get_slots_ajax'); ?>",
            type: "POST",
            data: {
                doctor_id: doctor_id,
                date: date
            },
            success: function(res){

                var slots = JSON.parse(res);
                var html = '<option value="">Select Slot</option>';

                if(slots.length > 0){

                    slots.forEach(function(slot){

                        var parts = slot.split('-');

                        var start = parts[0];
                        var end = parts[1];

                        var startFormatted = formatTime(start);
                        var endFormatted = formatTime(end);

                        html += '<option value="'+slot+'">'+startFormatted+' - '+endFormatted+'</option>';

                    });

                } else {
                    html += '<option value="">No Slot Available</option>';
                }

                $('select[name="slot"]').html(html);
            }
        });
    }

    // 🔥 Trigger on doctor or date change
    $(document).on('change', 'select[name="doctorid"], input[name="date"]', function(){
        loadSlots();
    });

    // 🔥 When modal open
    $('#myModal').on('shown.bs.modal', function () {
        loadSlots();
    });

});
</script>


<script>
$(document).ready(function(){

    // 🔥 Get Day Name from Date
    function getDayName(dateStr){
        var days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
        var d = new Date(dateStr);
        return days[d.getDay()];
    }

    // 🔥 Load Doctors by Day
    function loadDoctorsByDay(){

        var date = $('input[name="date"]').val();
        if(!date) return;

        var day = getDayName(date);

        $.ajax({
            url: "<?php echo base_url('admin/appointment/get_doctors_by_day'); ?>",
            type: "POST",
            data: { day: day },
            success: function(res){

                var doctors = JSON.parse(res);

                var html = '<option value="">Select Doctor</option>';

                if(doctors.length > 0){

                    doctors.forEach(function(d){
                        html += '<option value="'+d.staff_id+'">'+d.name+' '+d.surname+' ('+d.start_time+'-'+d.end_time+')</option>';
                    });

                } else {
                    html += '<option value="">No Doctor Available</option>';
                }

                $('select[name="doctorid"]').html(html);
            }
        });
    }

    // 🔥 Trigger on date change
    $(document).on('change', 'input[name="date"]', function(){
        loadDoctorsByDay();
    });

    // 🔥 Modal open
    $('#myModal').on('shown.bs.modal', function () {
        loadDoctorsByDay();
    });

});
</script>

