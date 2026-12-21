<?php
$patient_name = composePatientName($patient['patient_name'], $patient['id']);
$login_url = base_url('site/userlogin');
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Patient Login Credential</h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-8 col-sm-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $patient_name; ?></h3>
                        <div class="box-tools pull-right">
                            <a href="<?php echo base_url('admin/patient/profile/' . $patient['id']); ?>" class="btn btn-default btn-sm">
                                <i class="fa fa-arrow-left"></i> Back To Profile
                            </a>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <table class="table table-bordered table-striped">
                                    <tbody>
                                        <tr>
                                            <th style="width: 180px;">Patient ID</th>
                                            <td><?php echo html_escape($patient['id']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Patient Name</th>
                                            <td><?php echo html_escape($patient['patient_name']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Mobile Number</th>
                                            <td><?php echo html_escape($patient['mobileno']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td><?php echo html_escape($patient['email']); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-sm-6">
                                <div class="well well-sm">
                                    <p class="text-muted mb5">Patient portal login</p>
                                    <table class="table table-bordered mb0">
                                        <tbody>
                                            <tr>
                                                <th style="width: 140px;">Username</th>
                                                <td><strong><?php echo html_escape(isset($credential['username']) ? $credential['username'] : ''); ?></strong></td>
                                            </tr>
                                            <tr>
                                                <th>Password</th>
                                                <td><strong><?php echo html_escape(isset($credential['password']) ? $credential['password'] : ''); ?></strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <a href="<?php echo $login_url; ?>" target="_blank" class="btn btn-primary btn-sm">
                                    <i class="fa fa-sign-in"></i> Open Patient Login
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
