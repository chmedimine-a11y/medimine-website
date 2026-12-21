<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">School List</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content"style="margin-top:-20px;">
        <div class="row">
            <div class="col-xs-12">
                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">All Schools</h3>
                        <div class="box-tools">
                            <a href="<?php echo base_url('admin/ship_settings/add_school_view'); ?>" class="btn btn-primary btn-sm">
                                <i class="fa fa-plus"></i> Add New School
                            </a>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <?php if($this->session->flashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <h4><i class="icon fa fa-check"></i> Success!</h4>
                                <?php echo $this->session->flashdata('success'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <h4><i class="icon fa fa-ban"></i> Error!</h4>
                                <?php echo $this->session->flashdata('error'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <table id="schoolTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>School Name</th>
                                    <th>School Code</th>
                                    <th>Address</th>
                                    <th>Type</th>
                                    <th>Added Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($schools)): ?>
                                    <?php $counter = 1; ?>
                                    <?php foreach($schools as $school): ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <td><?php echo html_escape($school['institute']); ?></td>
                                        <td><?php echo html_escape($school['school_code']); ?></td>
                                        <td><?php echo html_escape($school['address']); ?></td>
                                        <td>
                                            <?php 
                                            switch($school['school_type']) {
                                                case 'government':
                                                    echo "Government";
                                                    break;
                                                case 'non_government':
                                                    echo "Non-Government";
                                                    break;
                                                case 'semi_government':
                                                    echo "Semi-Government";
                                                    break;
                                                case 'english_medium':
                                                    echo "English Medium";
                                                    break;
                                                case 'madrasa':
                                                    echo "Madrasa";
                                                    break;
                                                default:
                                                    echo html_escape(ucfirst($school['school_type']));
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo date('d M, Y', strtotime($school['date_added'])); ?></td>
                                        <td>
                                            <span class="label label-<?php echo ($school['status'] == 'active') ? 'success' : 'danger'; ?>">
                                                <?php echo ucfirst($school['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-primary btn-xs edit-school-btn" 
                                                    data-id="<?php echo $school['id']; ?>">
                                                <i class="fa fa-edit"></i> Edit
                                            </button>
                                            <button class="btn btn-danger btn-xs delete-school-btn" 
                                                    data-id="<?php echo $school['id']; ?>"
                                                    data-name="<?php echo html_escape($school['institute']); ?>">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No schools found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
</div>

<!-- Edit School Modal -->
<div class="modal fade" id="editSchoolModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Edit School</h4>
            </div>
            <form id="editSchoolForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label>School Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="institute" required>
                    </div>
                    <div class="form-group">
                        <label>School Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="school_code" required>
                    </div>
                    <div class="form-group">
                        <label>Address <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="address" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>School Type <span class="text-danger">*</span></label>
                        <select class="form-control" name="school_type" required>
                            <option value="">Select Type</option>
                            <option value="government">Government</option>
                            <option value="non_government">Non-Government</option>
                            <option value="semi_government">Semi-Government</option>
                            <option value="english_medium">English Medium</option>
                            <option value="madrasa">Madrasa</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status <span class="text-danger">*</span></label>
                        <select class="form-control" name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="id">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update School</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete School Modal -->
<div class="modal fade" id="deleteSchoolModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Delete School</h4>
            </div>
            <form id="deleteSchoolForm">
                <div class="modal-body">
                    <p>Are you sure you want to delete "<span id="schoolName"></span>"?</p>
                    <p class="text-danger">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="id">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#schoolTable').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false
    });

    // Edit School Button Click
    $('.edit-school-btn').click(function() {
        var schoolId = $(this).data('id');
        
        $.ajax({
            url: '<?php echo base_url("admin/ship_settings/get_school_data"); ?>',
            type: 'POST',
            data: {id: schoolId},
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    var school = response.data;
                    $('#editSchoolForm input[name="id"]').val(school.id);
                    $('#editSchoolForm input[name="institute"]').val(school.institute);
                    $('#editSchoolForm input[name="school_code"]').val(school.school_code);
                    $('#editSchoolForm textarea[name="address"]').val(school.address);
                    $('#editSchoolForm select[name="school_type"]').val(school.school_type);
                    $('#editSchoolForm select[name="status"]').val(school.status);
                    $('#editSchoolModal').modal('show');
                } else {
                    alert(response.message);
                }
            }
        });
    });

    // Delete School Button Click
    $('.delete-school-btn').click(function() {
        var schoolId = $(this).data('id');
        var schoolName = $(this).data('name');
        
        $('#deleteSchoolForm input[name="id"]').val(schoolId);
        $('#schoolName').text(schoolName);
        $('#deleteSchoolModal').modal('show');
    });

    // Edit School Form Submit
    $('#editSchoolForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '<?php echo base_url("admin/ship_settings/update_school"); ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    $('#editSchoolModal').modal('hide');
                    location.reload();
                } else {
                    alert(response.message);
                }
            }
        });
    });

    // Delete School Form Submit
    $('#deleteSchoolForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '<?php echo base_url("admin/ship_settings/delete_school"); ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    $('#deleteSchoolModal').modal('hide');
                    location.reload();
                } else {
                    alert(response.message);
                }
            }
        });
    });
});
</script>