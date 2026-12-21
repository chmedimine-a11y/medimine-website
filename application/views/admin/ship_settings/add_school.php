<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
       
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?php echo base_url('admin/ship_settings/school_list'); ?>">School List</a></li>
            <li class="active">Add School</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">School Information</h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <form id="addSchoolForm">
                            <div class="form-group">
                                <label>School Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="institute" placeholder="Enter school name" required>
                            </div>
                            
                            <div class="form-group">
                                <label>School Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="school_code" placeholder="Enter unique school code" required>
                                <small class="text-muted">Must be unique</small>
                            </div>
                            
                            <div class="form-group">
                                <label>Address <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="address" rows="3" placeholder="Enter school address" required></textarea>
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
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Save School
                                </button>
                                <a href="<?php echo base_url('admin/ship_settings/school_list'); ?>" class="btn btn-default">
                                    <i class="fa fa-times"></i> Cancel
                                </a>
                            </div>
                        </form>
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
    // Add School Form Submit
    $('#addSchoolForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '<?php echo base_url("admin/ship_settings/save_school"); ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            beforeSend: function() {
                $('button[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    window.location.href = '<?php echo base_url("admin/ship_settings/school_list"); ?>';
                } else {
                    alert(response.message);
                    $('button[type="submit"]').prop('disabled', false).html('<i class="fa fa-save"></i> Save School');
                }
            },
            error: function() {
                alert('An error occurred. Please try again.');
                $('button[type="submit"]').prop('disabled', false).html('<i class="fa fa-save"></i> Save School');
            }
        });
    });
});
</script>