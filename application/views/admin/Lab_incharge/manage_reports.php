<div class="content-wrapper">
    <section class="content-header"><h1>Manage Patient Reports <small><?= (int) $total_rows ?> total</small></h1></section>
    <section class="content">
        <?php if ($message = $this->session->flashdata('msg')): ?><div class="alert alert-success"><?= html_escape($message) ?></div><?php endif; ?>
        <div class="box box-primary">
            <div class="box-header with-border">
                <form class="form-inline" method="get" action="<?= site_url('admin/Lab_controller/manage_reports') ?>">
                    <div class="form-group"><label class="sr-only" for="case-search">Search by case ID</label><input class="form-control" type="search" name="case_id" id="case-search" placeholder="Search by case ID" value="<?= html_escape($case_id) ?>"></div>
                    <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Search</button>
                    <?php if ($case_id !== ''): ?><a class="btn btn-default" href="<?= site_url('admin/Lab_controller/manage_reports') ?>">Clear</a><?php endif; ?>
                    <?php if ($this->rbac->hasPrivilege('pathology_test', 'can_add')): ?><a class="btn btn-success pull-right" href="<?= site_url('admin/Lab_controller/upload_report') ?>"><i class="fa fa-upload"></i> Upload report</a><?php endif; ?>
                </form>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-striped table-hover">
                    <thead><tr><th>Case ID</th><th>Patient ID</th><th>Report name</th><th>Uploaded by</th><th>Uploaded at</th><th>Status</th><th style="min-width:180px">Actions</th></tr></thead>
                    <tbody>
                    <?php if (empty($reports)): ?><tr><td colspan="7" class="text-center">No reports found.</td></tr><?php endif; ?>
                    <?php foreach ($reports as $report): ?>
                        <tr>
                            <td><?= (int) $report['case_id'] ?></td>
                            <td><?= html_escape($report['medimine_id']) ?></td>
                            <td><?= html_escape($report['report_name']) ?></td>
                            <td><?= html_escape(trim($report['staff_name'] . ' ' . $report['staff_surname'])) ?><br><small class="text-muted">Staff #<?= (int) $report['uploaded_by'] ?></small></td>
                            <td><?= html_escape($report['created_at']) ?></td>
                            <td><?= html_escape(ucfirst($report['status'])) ?></td>
                            <td>
                                <a class="btn btn-xs btn-info" href="<?= site_url('admin/Lab_controller/download_report/' . (int) $report['id']) ?>" title="Download report"><i class="fa fa-download"></i></a>
                                <?php if ($this->rbac->hasPrivilege('pathology_test', 'can_edit')): ?><a class="btn btn-xs btn-warning" href="<?= site_url('admin/Lab_controller/edit_report/' . (int) $report['id']) ?>" title="Edit report"><i class="fa fa-pencil"></i></a><?php endif; ?>
                                <?php if ($this->rbac->hasPrivilege('pathology_test', 'can_delete')): ?>
                                    <form method="post" action="<?= site_url('admin/Lab_controller/delete_report/' . (int) $report['id']) ?>" style="display:inline" onsubmit="return confirm('Delete this patient report? This cannot be undone.');">
                                        <?= $this->customlib->getCSRF() ?>
                                        <button class="btn btn-xs btn-danger" type="submit" title="Delete report"><i class="fa fa-trash"></i></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($pagination): ?><div class="box-footer clearfix"><div class="pull-left text-muted">Showing <?= $total_rows ? (($page - 1) * $per_page + 1) : 0 ?>–<?= min($page * $per_page, $total_rows) ?> of <?= (int) $total_rows ?> reports</div><div class="pull-right"><?= $pagination ?></div></div><?php endif; ?>
        </div>
    </section>
</div>