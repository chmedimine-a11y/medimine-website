<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?php echo base_url('admin/ship_settings/school_list'); ?>">School List</a></li>
            <li class="active">Remove School</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="box box-danger">
                    <div class="box-header with-border">
                        <h3 class="box-title">Remove School</h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <form id="removeSchoolForm">
                            <div class="form-group">
                                <label>Select School to Remove <span class="text-danger">*</span></label>
                                <select class="form-control select2" name="school_id" required style="width: 100%;">
                                    <option value="">Select School</option>
                                    <?php if(!empty($schools)): ?>
                                        <?php foreach($schools as $school): ?>
                                            <option value="<?php echo $school['id']; ?>">
                                                <?php echo html_escape($school['institute'] . ' (' . $school['school_code'] . ')'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Confirm School Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="confirm_name" placeholder="Type the school name to confirm" required>
                                <small class="text-muted">Type the exact school name to confirm deletion</small>
                            </div>
                            
                            <div class="form-group">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="confirm_delete" required>
                                        I understand this action cannot be undone
                                    </label>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fa fa-trash"></i> Remove School
                                </button>
                                <a href="<?php echo base_url('admin/ship_settings/school_list'); ?>" class="btn btn-default">
                                    <i class="fa fa-times"></i> Cancel
                                </a>
                            </div>
                        </form>
                        
                        <div id="schoolInfo" style="display: none; margin-top: 20px;">
                            <div class="callout callout-warning">
                                <h4>School Information</h4>
                                <p>Name: <strong id="infoSchoolName"></strong></p>
                                <p>Code: <strong id="infoSchoolCode"></strong></p>
                                <p>Address: <strong id="infoSchoolAddress"></strong></p>
                                <p>Type: <strong id="infoSchoolType"></strong></p>
                                <p>Status: <span id="infoSchoolStatus" class="label"></span></p>
                                <p class="text-danger"><i class="fa fa-warning"></i> This school will be permanently deleted!</p>
                            </div>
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
    
    // Load school data when selection changes
    $('select[name="school_id"]').change(function() {
        var schoolId = $(this).val();
        
        if (schoolId) {
            $.ajax({
                url: '<?php echo base_url("admin/ship_settings/get_school_data"); ?>',
                type: 'POST',
                data: {id: schoolId},
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        var school = response.data;
                        $('#infoSchoolName').text(school.institute);
                        $('#infoSchoolCode').text(school.school_code);
                        $('#infoSchoolAddress').text(school.address);
                        
                        // Format school type
                        var schoolType = school.school_type;
                        var typeText = schoolType.replace(/_/g, ' ');
                        typeText = typeText.charAt(0).toUpperCase() + typeText.slice(1);
                        $('#infoSchoolType').text(typeText);
                        
                        $('#infoSchoolStatus').text(school.status).removeClass().addClass('label label-' + (school.status == 'active' ? 'success' : 'danger'));
                        $('#schoolInfo').show();
                    }
                }
            });
        } else {
            $('#schoolInfo').hide();
        }
    });
    
    // Remove School Form Submit
    $('#removeSchoolForm').submit(function(e) {
        e.preventDefault();
        
        var schoolId = $('select[name="school_id"]').val();
        var confirmName = $('input[name="confirm_name"]').val();
        var confirmDelete = $('input[name="confirm_delete"]').is(':checked');
        
        if (!schoolId) {
            alert('Please select a school');
            return;
        }
        
        if (!confirmName) {
            alert('Please type the school name to confirm');
            return;
        }
        
        if (!confirmDelete) {
            alert('Please confirm that you understand this action cannot be undone');
            return;
        }
        
        // Verify school name matches
        $.ajax({
            url: '<?php echo base_url("admin/ship_settings/get_school_data"); ?>',
            type: 'POST',
            data: {id: schoolId},
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    var school = response.data;
                    
                    if (confirmName !== school.institute) {
                        alert('School name does not match. Please type the exact school name.');
                        return;
                    }
                    
                    if (!confirm('Are you absolutely sure you want to permanently delete "' + school.institute + '"? This action cannot be undone.')) {
                        return;
                    }
                    
                    // Proceed with deletion
                    $.ajax({
                        url: '<?php echo base_url("admin/ship_settings/delete_school"); ?>',
                        type: 'POST',
                        data: {id: schoolId},
                        dataType: 'json',
                        beforeSend: function() {
                            $('button[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Deleting...');
                        },
                        success: function(response) {
                            if (response.success) {
                                alert(response.message);
                                window.location.href = '<?php echo base_url("admin/ship_settings/school_list"); ?>';
                            } else {
                                alert(response.message);
                            }
                            $('button[type="submit"]').prop('disabled', false).html('<i class="fa fa-trash"></i> Remove School');
                        },
                        error: function() {
                            alert('An error occurred. Please try again.');
                            $('button[type="submit"]').prop('disabled', false).html('<i class="fa fa-trash"></i> Remove School');
                        }
                    });
                }
            }
        });
    });
});
</script>