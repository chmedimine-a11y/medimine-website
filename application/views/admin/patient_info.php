<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-3">
                <div class="box box-primary">
                    <div class="box-body box-profile">
                        <img class="profile-user-img img-responsive img-circle" src="<?php echo base_url() . ($patient['image'] ? $patient['image'] : 'uploads/patient_images/no_image.png'); ?>" alt="User profile picture">
                        <h3 class="profile-username text-center"><?php echo $patient['patient_name']; ?></h3>
                        <p class="text-muted text-center"><?php echo $patient['medimine_id']; ?></p>

                        <ul class="list-group list-group-unbordered">
                            <li class="list-group-item">
                                <b>Total Spend</b> <a class="pull-right text-green"><b>$<?php echo number_format($total_spend, 2); ?></b></a>
                            </li>
                            <li class="list-group-item">
                                <b>Patient Due</b> <a class="pull-right text-red"><b>$<?php echo number_format($total_due, 2); ?></b></a>
                            </li>
                            <li class="list-group-item">
                                <b>Appointments</b> <a class="pull-right"><?php echo count($appointments); ?></a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="box box-primary">
                    <div class="box-body no-padding">
                        <ul class="nav nav-pills nav-stacked">
                            <li class="active"><a href="#overview" data-toggle="tab"><i class="fa fa-user"></i> Overview</a></li>
                            <li><a href="#appointments" data-toggle="tab"><i class="fa fa-calendar-check-o"></i> Appointments History</a></li>
                            <li><a href="#billing" data-toggle="tab"><i class="fa fa-file-text-o"></i> Billing History</a></li>
                            <li><a href="#medical_history" data-toggle="tab"><i class="fa fa-history"></i> Medical History</a></li>
                            <li><a href="#prescriptions" data-toggle="tab"><i class="fa fa-pencil-square-o"></i> Prescriptions</a></li>
                            <li><a href="#reports" data-toggle="tab"><i class="fa fa-flask"></i> Medical Reports</a></li>
                            <li><a href="#address" data-toggle="tab"><i class="fa fa-map-marker"></i> Address & Bio</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <div class="nav-tabs-custom">
                    <div class="tab-content">
                        
                        <div class="active tab-pane" id="overview">
                            <h4 class="box-title">Basic Information</h4>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Gender:</strong> <?php echo $patient['gender']; ?></p>
                                    <p><strong>Age:</strong> <?php echo $patient['age']; ?> Yrs</p>
                                    <p><strong>Phone:</strong> <?php echo $patient['mobileno']; ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Blood Group:</strong> <span class="label label-danger"><?php echo $patient['blood_group']; ?></span></p>
                                    <p><strong>Marital Status:</strong> <?php echo $patient['marital_status']; ?></p>
                                    <p><strong>Guardian:</strong> <?php echo $patient['guardian_name']; ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="appointments">
                            <h4 class="box-title">Appointment History</h4>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>Date</th><th>Serial #</th><th>Doctor</th><th>Slot</th><th>Purpose</th><th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($appointments)){ foreach($appointments as $app){ ?>
                                            <tr>
                                                <td><?php echo date('d-m-Y', strtotime($app['date'])); ?></td>
                                                <td><span class="badge bg-blue"><?php echo $app['serial_number']; ?></span></td>
                                                <td><?php echo $app['doctor_name']." ".$app['doctor_surname']; ?></td>
                                                <td><?php echo $app['slot']; ?></td>
                                                <td><?php echo $app['purpose']; ?></td>
                                                <td><span class="label label-info"><?php echo ucfirst($app['appointment_status']); ?></span></td>
                                            </tr>
                                        <?php }} else { echo "<tr><td colspan='6' class='text-center'>No data found</td></tr>"; } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane" id="billing">
                            <h4 class="box-title">Billing History</h4>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr><th>Bill No</th><th>Date</th><th>Total</th><th>Paid</th><th>Status</th><th>Action</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($bills as $bill){ ?>
                                            <tr>
                                                <td><?php echo $bill['bill_no']; ?></td>
                                                <td><?php echo date('d-m-Y', strtotime($bill['date'])); ?></td>
                                                <td>$<?php echo number_format($bill['grand_total'],2); ?></td>
                                                <td class="text-green">$<?php echo number_format($bill['paid_amount'],2); ?></td>
                                                <td>
                                                    <?php $lbl = (strtolower($bill['status']) == 'paid') ? 'label-success' : 'label-warning'; ?>
                                                    <span class="label <?php echo $lbl; ?>"><?php echo ucfirst($bill['status']); ?></span>
                                                </td>
                                                <td><button onclick="view_invoice(<?php echo $bill['id']; ?>)" class="btn btn-default btn-xs"><i class="fa fa-file-text-o"></i></button></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane" id="medical_history">
    <h4 class="box-title">Chronic Conditions</h4>
    <hr>
    <table class="table table-bordered">
        <thead>
            <tr class="active">
                <th>Condition</th>
                <th>Diagnosed Date</th> <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Hypertension</td>
                <td>12-Jan-2023</td>
                <td><span class="label label-danger">Active</span></td>
            </tr>
            <tr>
                <td>Dust Allergy</td>
                <td>05-Mar-2021</td>
                <td><span class="label label-success">Controlled</span></td>
            </tr>
        </tbody>
    </table>
</div>

<div class="tab-pane" id="prescriptions">
    <h4 class="box-title">Prescriptions</h4>
    <hr>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Prescribed Date</th> <th>Doctor</th>
                    <th>Medicine Details</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>12-04-2024</td>
                    <td>Dr. Smith</td>
                    <td><b>Paracetamol 500mg</b> (1-0-1) After Food</td>
                    <td>
                        <button class="btn btn-default btn-xs" title="Print Prescription">
                            <i class="fa fa-print"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>01-02-2024</td>
                    <td>Dr. Wilson</td>
                    <td><b>Amoxicillin 250mg</b> (1-1-1) 5 Days</td>
                    <td>
                        <button class="btn btn-default btn-xs" title="Print Prescription">
                            <i class="fa fa-print"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="tab-pane" id="reports">
    <h4 class="box-title">Medical Reports</h4>
    <hr>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Report Name</th>
                    <th>Generated Date</th> <th>File Type</th>
                    <th class="text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Complete Blood Count (CBC)</td>
                    <td>15-04-2024</td>
                    <td><span class="label label-danger"><i class="fa fa-file-pdf-o"></i> PDF</span></td>
                    <td class="text-right">
                        <a href="#" class="btn btn-xs btn-default"><i class="fa fa-download"></i> Download</a>
                    </td>
                </tr>
                <tr>
                    <td>Chest X-Ray</td>
                    <td>10-04-2024</td>
                    <td><span class="label label-primary"><i class="fa fa-file-image-o"></i> Image</span></td>
                    <td class="text-right">
                        <a href="#" class="btn btn-xs btn-default"><i class="fa fa-eye"></i> View</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

                        <div class="tab-pane" id="address">
                            <h4>Full Contact Detail</h4>
                            <hr>
                            <address>
                                <strong>Address:</strong><br><?php echo $patient['address']; ?><br><br>
                                <strong>Email:</strong> <?php echo $patient['email']; ?><br>
                                <strong>Allergies:</strong> <?php echo $patient['known_allergies']; ?>
                            </address>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="invoiceModal" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Patient Invoice</h4>
            </div>
            <div class="modal-body" id="invoice_details"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printDiv('invoice_details')"><i class="fa fa-print"></i> Print</button>
            </div>
        </div>
    </div>
</div>

<style>
    .nav-pills > li.active > a { border-left: 3px solid #3c8dbc; background: #f4f4f4 !important; color: #333 !important; font-weight: bold; }
    .text-red { color: #dd4b39; }
    .text-green { color: #00a65a; }
</style>

<script type="text/javascript">
function view_invoice(id) {
    $('#invoiceModal').modal('show');
    $('#invoice_details').html('<div class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i></div>');
    $.ajax({
        url: '<?php echo base_url(); ?>admin/admin/get_bill_details/' + id,
        type: 'POST',
        success: function (data) { $('#invoice_details').html(data); }
    });
}

function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;
     document.body.innerHTML = printContents;
     window.print();
     document.body.innerHTML = originalContents;
     location.reload();
}
</script>