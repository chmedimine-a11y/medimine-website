<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url('admin/dashboard'); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?php echo base_url('admin/ship_settings/school_list'); ?>">School List</a></li>
            <li class="active">Update Status</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Update School Status</h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <form id="updateStatusForm">
                            <div class="form-group">
                                <label>Select School <span class="text-danger">*</span></label>
                                <select class="form-control select2" name="school_id" required style="width: 100%;">
                                    <option value="">Select School</option>
                                    <?php if(!empty($schools)): ?>
                                        <?php foreach($schools as $school): ?>
                                            <option value="<?php echo $school['id']; ?>">
                                                <?php echo html_escape($school['institute'] . ' (' . $school['school_code'] . ') - ' . ucfirst($school['status'])); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Select New Status <span class="text-danger">*</span></label>
                                <select class="form-control" name="status" required>
                                    <option value="">Select Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-refresh"></i> Update Status
                                </button>
                                <a href="<?php echo base_url('admin/ship_settings/school_list'); ?>" class="btn btn-default">
                                    <i class="fa fa-times"></i> Cancel
                                </a>
                            </div>
                        </form>
                        
                        <div id="statusInfo" style="display: none; margin-top: 20px;">
                            <div class="callout callout-info">
                                <h4>Current Status</h4>
                                <p>School: <span id="currentSchoolName"></span></p>
                                <p>Current Status: <span id="currentStatus" class="label"></span></p>
                                <p>New Status: <span id="newStatus" class="label"></span></p>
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
                        $('#currentSchoolName').text(school.institute + ' (' + school.school_code + ')');
                        $('#currentStatus').text(school.status).removeClass().addClass('label label-' + (school.status == 'active' ? 'success' : 'danger'));
                        $('#statusInfo').show();
                    }
                }
            });
        } else {
            $('#statusInfo').hide();
        }
    });
    
    // Update status on new status selection
    $('select[name="status"]').change(function() {
        var newStatus = $(this).val();
        if (newStatus) {
            $('#newStatus').text(newStatus).removeClass().addClass('label label-' + (newStatus == 'active' ? 'success' : 'danger'));
        }
    });
    
    // Update Status Form Submit
    $('#updateStatusForm').submit(function(e) {
        e.preventDefault();
        
        var schoolId = $('select[name="school_id"]').val();
        var newStatus = $('select[name="status"]').val();
        
        if (!schoolId || !newStatus) {
            alert('Please select both school and new status');
            return;
        }
        
        if (!confirm('Are you sure you want to update the status?')) {
            return;
        }
        
        $.ajax({
            url: '<?php echo base_url("admin/ship_settings/change_status"); ?>',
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
                $('button[type="submit"]').prop('disabled', false).html('<i class="fa fa-refresh"></i> Update Status');
            },
            error: function() {
                alert('An error occurred. Please try again.');
                $('button[type="submit"]').prop('disabled', false).html('<i class="fa fa-refresh"></i> Update Status');
            }
        });
    });
});
</script>