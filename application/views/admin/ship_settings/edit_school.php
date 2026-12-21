<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
       
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?php echo base_url('admin/ship_settings/school_list'); ?>">School List</a></li>
            <li class="active">Edit School</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Select School to Edit</h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <form id="selectSchoolForm">
                            <div class="form-group">
                                <label>Select School <span class="text-danger">*</span></label>
                                <select class="form-control select2" name="school_id" required style="width: 100%;">
                                    <option value="">Select School</option>
                                    <?php if(!empty($school)): ?>
                                        <option value="<?php echo $school['id']; ?>" selected>
                                            <?php echo html_escape($school['institute'] . ' (' . $school['school_code'] . ')'); ?>
                                        </option>
                                    <?php else: ?>
                                        <?php if(!empty($schools)): ?>
                                            <?php foreach($schools as $sch): ?>
                                                <option value="<?php echo $sch['id']; ?>">
                                                    <?php echo html_escape($sch['institute'] . ' (' . $sch['school_code'] . ')'); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search"></i> Load School Data
                                </button>
                                <a href="<?php echo base_url('admin/ship_settings/school_list'); ?>" class="btn btn-default">
                                    <i class="fa fa-times"></i> Cancel
                                </a>
                            </div>
                        </form>
                        
                        <div id="editFormContainer" style="display: none;">
                            <hr>
                            <h4>Edit School Information</h4>
                            <form id="editSchoolForm">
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
                                
                                <div class="row">
                                    <div class="col-md-6">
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
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Status <span class="text-danger">*</span></label>
                                            <select class="form-control" name="status" required>
                                                <option value="active">Active</option>
                                                <option value="inactive">Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <input type="hidden" name="id">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa fa-check"></i> Update School
                                    </button>
                                    <button type="button" class="btn btn-default" onclick="$('#editFormContainer').hide();">
                                        <i class="fa fa-times"></i> Cancel Edit
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>

<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2();
    
    // Select School Form Submit
    $('#selectSchoolForm').submit(function(e) {
        e.preventDefault();
        var schoolId = $('select[name="school_id"]').val();
        
        if (!schoolId) {
            alert('Please select a school');
            return;
        }
        
        $.ajax({
            url: '<?php echo base_url("admin/ship_settings/get_school_data"); ?>',
            type: 'POST',
            data: {id: schoolId},
            dataType: 'json',
            beforeSend: function() {
                $('button[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Loading...');
            },
            success: function(response) {
                if (response.success) {
                    var school = response.data;
                    $('#editSchoolForm input[name="id"]').val(school.id);
                    $('#editSchoolForm input[name="institute"]').val(school.institute);
                    $('#editSchoolForm input[name="school_code"]').val(school.school_code);
                    $('#editSchoolForm textarea[name="address"]').val(school.address);
                    $('#editSchoolForm select[name="school_type"]').val(school.school_type);
                    $('#editSchoolForm select[name="status"]').val(school.status);
                    $('#editFormContainer').show();
                } else {
                    alert(response.message);
                }
                $('button[type="submit"]').prop('disabled', false).html('<i class="fa fa-search"></i> Load School Data');
            },
            error: function() {
                alert('An error occurred. Please try again.');
                $('button[type="submit"]').prop('disabled', false).html('<i class="fa fa-search"></i> Load School Data');
            }
        });
    });
    
    // Edit School Form Submit
    $('#editSchoolForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '<?php echo base_url("admin/ship_settings/update_school"); ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            beforeSend: function() {
                $('button[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Updating...');
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    window.location.href = '<?php echo base_url("admin/ship_settings/school_list"); ?>';
                } else {
                    alert(response.message);
                }
                $('button[type="submit"]').prop('disabled', false).html('<i class="fa fa-check"></i> Update School');
            },
            error: function() {
                alert('An error occurred. Please try again.');
                $('button[type="submit"]').prop('disabled', false).html('<i class="fa fa-check"></i> Update School');
            }
        });
    });
});
</script>