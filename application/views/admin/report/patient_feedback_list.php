<div class="content-wrapper">
    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Patient Feedback List</h3>
                <!-- Total feedback count -->
                <div class="pull-right">
                    <strong>Total Feedback: </strong> <?= !empty($feedback_list) ? count($feedback_list) : 0 ?>
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped table-bordered datatable">
                    <thead>
                        <tr>
                            <th style="background: #39f; color:white;">Date</th>
                            <th style="background: #39f; color:white;">Visit ID</th>
                            <th style="background: #39f; color:white;">Patient Name</th>
                            <th style="background: #39f; color:white;">Doctor</th>
                            <th style="background: #39f; color:white;">Department</th>
                            <th class="text-right" style="background: #39f; color:white;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($feedback_list)): ?>
                            <?php foreach($feedback_list as $row): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($row['visit_date'])) ?></td>
                                <td><?= $row['visit_id'] ?></td>
                                <td><?= $row['patient_name'] ?></td>
                                <td><?= $row['doctor_name'] ?></td>
                                <td><?= $row['department'] ?></td>
                                <td class="text-right">
                                    <a href="<?= base_url('admin/report/view_feedback/'.$row['id']) ?>" 
                                       class="btn btn-primary btn-xs" title="View Detail">
                                        <i class="fa fa-eye"></i> View Report
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No feedback records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>