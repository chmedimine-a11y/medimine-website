<style>
table.salary-month-list > thead > tr > th {
    background-color: #000 !important;
    color: #fff !important;
}
</style>
<div class="content-wrapper">
   

    <section class="content">
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-check"></i> Success!</h4>
                <?php echo $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-ban"></i> Alert!</h4>
                <?php echo $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Form Section -->
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Add New Salary Month</h3>
                    </div>
                    <?php echo form_open('admin/staff_salary_controller/add_salary_month'); ?>
                    <div class="box-body">
                        <div class="form-group">
                            <label for="Month">Select Month <span class="text-danger">*</span></label>
                            <select name="Month" class="form-control" required>
                                <option value="">-- Select Month --</option>
                                <?php
                                $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                                foreach ($months as $m) {
                                    echo "<option value='{$m}'>{$m}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="year">Year <span class="text-danger">*</span></label>
                            <input type="number" name="year" class="form-control" value="<?php echo date('Y'); ?>" min="2020" max="2099" required>
                        </div>

                        <div class="form-group">
                            <label for="from_date">From Date <span class="text-danger">*</span></label>
                            <input type="date" name="from_date" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="to_date">To Date <span class="text-danger">*</span></label>
                            <input type="date" name="to_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-save"></i> Save Salary Month</button>
                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div>

            <!-- Data Table Section -->
            <div class="col-md-8">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Salary Months List</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-striped table-hover salary-month-list">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 50px;">SL</th>
                                    <th>Month & Year</th>
                                    <th class="text-center">From Date</th>
                                    <th class="text-center">To Date</th>
                                    <th class="text-center">Created At</th>
                                    <th class="text-center" style="width: 80px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($salary_months)): ?>
                                    <?php $sl = 1; foreach ($salary_months as $row): ?>
                                        <tr>
                                            <td class="text-center"><?php echo $sl++; ?></td>
                                            <td><strong><?php echo $row['Month'] . ' ' . $row['year']; ?></strong></td>
                                            <td class="text-center"><span class="label label-info"><?php echo date('d-M-Y', strtotime($row['from_date'])); ?></span></td>
                                            <td class="text-center"><span class="label label-warning"><?php echo date('d-M-Y', strtotime($row['to_date'])); ?></span></td>
                                            <td class="text-center"><?php echo date('d-M-Y h:i A', strtotime($row['created_at'])); ?></td>
                                            <td class="text-center">
                                                <a href="<?php echo base_url('admin/staff_salary_controller/delete_salary_month/' . $row['id']); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Are you sure you want to delete this salary month?');" title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No salary month records found.</td>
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