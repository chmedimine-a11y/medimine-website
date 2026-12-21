<div class="content-wrapper">
   
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                       <h3 class="box-title">
    <a href="<?php echo base_url(); ?>admin/staffattendance/import" 
       class="btn btn-primary btn-sm" style="color: white;">
        <i class="fa fa-upload"></i> Import Attendance
    </a>
</h3>
                        <div class="box-tools pull-right">
                            <div class="input-group input-group-sm" style="width: 300px;">
                                <input type="text" id="searchStaff" class="form-control" placeholder="Search by name, ID or department...">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"><i class="fa fa-search"></i></button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="staffTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Employee ID</th>
                                        <th>Name</th>
                                        <th>Department</th>
                                        <th>Role</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $counter = 1;
                                    if (!empty($staff_list)) {
                                        foreach ($staff_list as $staff) { ?>
                                            <tr>
                                                <td><?php echo $counter++; ?></td>
                                                <td><span class="label label-info"><?php echo $staff['employee_id']; ?></span></td>
                                                <td>
                                                    <strong><?php echo $staff['name'] . ' ' . (isset($staff['surname']) ? $staff['surname'] : ''); ?></strong>
                                                </td>
                                                <td><?php echo isset($staff['department_name']) ? $staff['department_name'] : 'N/A'; ?></td>
                                                <td><?php echo isset($staff['role_name']) ? $staff['role_name'] : 'N/A'; ?></td>
                                                <td><?php echo isset($staff['email']) ? $staff['email'] : 'N/A'; ?></td>
                                                <td><?php echo isset($staff['contact_no']) ? $staff['contact_no'] : 'N/A'; ?></td>
                                                <td>
                                                    <a href="<?php echo site_url('admin/attandance_list/view_staff_attendance/' . $staff['id']); ?>" 
                                                       class="btn btn-primary btn-xs" 
                                                       title="View Attendance">
                                                        <i class="fa fa-calendar-check-o"></i> View Attendance
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td colspan="8" class="text-center">No staff members found</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    // Search functionality
    $("#searchStaff").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#staffTable tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
});
</script>

<style>
    .table td {
        vertical-align: middle !important;
    }
    .label {
        font-size: 11px;
        padding: 4px 8px;
    }
</style>