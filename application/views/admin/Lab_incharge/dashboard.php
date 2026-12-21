<div class="content-wrapper">
    <section class="content-header"><h1>Lab Incharge Dashboard <small>Patient report delivery</small></h1></section>
    <section class="content">
        <?php if ($message = $this->session->flashdata('msg')): ?><div class="alert alert-success"><?= html_escape($message) ?></div><?php endif; ?>
        <div class="row">
            <div class="col-lg-3 col-xs-6"><div class="small-box bg-aqua"><div class="inner"><h3><?= (int) $report_total ?></h3><p>Total Reports</p></div><div class="icon"><i class="fa fa-file-text"></i></div><a href="<?= site_url('admin/Lab_controller/manage_reports') ?>" class="small-box-footer">Manage reports <i class="fa fa-arrow-circle-right"></i></a></div></div>
            <div class="col-lg-3 col-xs-6"><div class="small-box bg-yellow"><div class="inner"><h3><?= (int) $report_pending ?></h3><p>Pending</p></div><div class="icon"><i class="fa fa-clock-o"></i></div><a href="<?= site_url('admin/Lab_controller/manage_reports') ?>" class="small-box-footer">Review reports <i class="fa fa-arrow-circle-right"></i></a></div></div>
            <div class="col-lg-3 col-xs-6"><div class="small-box bg-green"><div class="inner"><h3><?= (int) $report_ready ?></h3><p>Ready for delivery</p></div><div class="icon"><i class="fa fa-check-circle"></i></div><a href="<?= site_url('admin/Lab_controller/manage_reports') ?>" class="small-box-footer">View reports <i class="fa fa-arrow-circle-right"></i></a></div></div>
            <div class="col-lg-3 col-xs-6"><div class="small-box bg-blue"><div class="inner"><h3><?= (int) $report_delivered ?></h3><p>Delivered</p></div><div class="icon"><i class="fa fa-paper-plane"></i></div><a href="<?= site_url('admin/Lab_controller/manage_reports') ?>" class="small-box-footer">View reports <i class="fa fa-arrow-circle-right"></i></a></div></div>
        </div>
        <div class="row">
            <div class="col-md-6"><a class="btn btn-primary" href="<?= site_url('admin/Lab_controller/upload_report') ?>"><i class="fa fa-upload"></i> Upload report</a> <a class="btn btn-default" href="<?= site_url('admin/Lab_controller/manage_reports') ?>"><i class="fa fa-list"></i> Manage reports</a></div>
        </div>
        <div class="box box-primary" style="margin-top:20px">
            <div class="box-header with-border"><h3 class="box-title">Recently uploaded</h3></div>
            <div class="box-body table-responsive">
                <table class="table table-striped table-hover">
                    <thead><tr><th>Case ID</th><th>Report</th><th>Patient ID</th><th>Uploaded by</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php if (empty($recent_reports)): ?><tr><td colspan="6" class="text-center">No reports uploaded yet.</td></tr><?php endif; ?>
                    <?php foreach ($recent_reports as $report): ?>
                        <tr><td><?= (int) $report['case_id'] ?></td><td><?= html_escape($report['report_name']) ?></td><td><?= html_escape($report['medimine_id']) ?></td><td><?= html_escape(trim($report['staff_name'] . ' ' . $report['staff_surname'])) ?></td><td><?= html_escape(ucfirst($report['status'])) ?></td><td><?= html_escape($report['created_at']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>