<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-link"></i> Fingerprint User Mapping
            <small>Map staff with fingerprint user IDs</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?php echo base_url('admin/staffattendance'); ?>">Staff Attendance</a></li>
            <li class="active">Fingerprint Mapping</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-edit"></i> Manage Fingerprint Mappings</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="box-body">
                        
                        <?php if ($this->session->flashdata('msg')): ?>
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <?php echo $this->session->flashdata('msg'); ?>
                            </div>
                        <?php endif; ?>

                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> 
                            Search for staff member and assign a fingerprint user ID. This ID will be used to match attendance punches from the fingerprint device.
                            <br>
                            <strong>Note:</strong> Fingerprint user ID must be unique across all employees.
                        </div>

                        <!-- Search and Add Section -->
                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-md-12">
                                <div class="box box-success">
                                    <div class="box-header with-border">
                                        <h3 class="box-title"><i class="fa fa-user-plus"></i> Add / Edit Mapping</h3>
                                    </div>
                                    <div class="box-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Search Staff</label>
                                                    <div class="input-group">
                                                        <input type="text" id="staffSearch" class="form-control" placeholder="Search by name or employee ID...">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="button" id="searchStaffBtn">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                    <div id="staffSearchResults" style="display:none; position:absolute; z-index:1000; background:#fff; border:1px solid #ccc; width:100%; max-height:200px; overflow-y:auto;"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Selected Staff</label>
                                                    <input type="text" id="selectedStaff" class="form-control" readonly placeholder="Select staff from search">
                                                    <input type="hidden" id="selectedStaffId" value="">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Fingerprint User ID</label>
                                                    <input type="text" id="fingerprintUserId" class="form-control" placeholder="Enter fingerprint user ID">
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label>&nbsp;</label>
                                                    <button class="btn btn-success btn-block" id="saveMappingBtn">
                                                        <i class="fa fa-save"></i> Save
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Existing Mappings Table -->
                        <div class="box box-primary">
                            <div class="box-header with-border">
                                <h3 class="box-title"><i class="fa fa-list"></i> Existing Mappings</h3>
                                <div class="box-tools">
                                    <input type="text" id="tableSearch" class="form-control input-sm" placeholder="Filter table..." style="width: 200px; display: inline-block;">
                                </div>
                            </div>
                            <div class="box-body table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="mappingTable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Employee Name</th>
                                            <th>Employee ID</th>
                                            <th>Department</th>
                                            <th>Fingerprint User ID</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $staffList = isset($staff_list) ? $staff_list : array();
                                        $mappings = isset($mappings) ? $mappings : array();
                                        $mappingArray = array();
                                        foreach ($mappings as $m) {
                                            $mappingArray[$m['staff_id']] = $m['fingerprint_user_id'];
                                        }
                                        $counter = 1;
                                        ?>
                                        <?php if (!empty($staffList)): ?>
                                            <?php foreach ($staffList as $employee): ?>
                                                <tr class="staff-row" data-staff-id="<?php echo $employee['id']; ?>">
                                                    <td><?php echo $counter++; ?></td>
                                                    <td><?php echo $employee['name'] . ' ' . (isset($employee['surname']) ? $employee['surname'] : ''); ?></td>
                                                    <td><?php echo $employee['employee_id']; ?></td>
                                                    <td><?php echo isset($employee['department_name']) ? $employee['department_name'] : 'N/A'; ?></td>
                                                    <td class="fingerprint-cell">
                                                        <?php if (isset($mappingArray[$employee['id']]) && $mappingArray[$employee['id']] != ''): ?>
                                                            <span class="label label-success" style="font-size:14px;">
                                                                <i class="fa fa-check"></i> <?php echo $mappingArray[$employee['id']]; ?>
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="label label-warning" style="font-size:14px;">
                                                                <i class="fa fa-exclamation-triangle"></i> Not Mapped
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if (isset($mappingArray[$employee['id']]) && $mappingArray[$employee['id']] != ''): ?>
                                                            <span class="label label-success"><i class="fa fa-check"></i> Mapped</span>
                                                        <?php else: ?>
                                                            <span class="label label-warning"><i class="fa fa-exclamation-triangle"></i> Not Mapped</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-info btn-xs edit-mapping" 
                                                                data-id="<?php echo $employee['id']; ?>"
                                                                data-name="<?php echo $employee['name'] . ' ' . (isset($employee['surname']) ? $employee['surname'] : ''); ?>"
                                                                data-employee-id="<?php echo $employee['employee_id']; ?>"
                                                                data-fingerprint="<?php echo isset($mappingArray[$employee['id']]) ? $mappingArray[$employee['id']] : ''; ?>">
                                                            <i class="fa fa-edit"></i> Edit
                                                        </button>
                                                        <?php if (isset($mappingArray[$employee['id']]) && $mappingArray[$employee['id']] != ''): ?>
                                                            <button class="btn btn-danger btn-xs delete-mapping" 
                                                                    data-id="<?php echo $employee['id']; ?>"
                                                                    data-name="<?php echo $employee['name'] . ' ' . (isset($employee['surname']) ? $employee['surname'] : ''); ?>"
                                                                    data-fingerprint="<?php echo $mappingArray[$employee['id']]; ?>">
                                                                <i class="fa fa-trash"></i> Delete
                                                            </button>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center">No staff members found</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
#staffSearchResults {
    max-height: 250px;
    overflow-y: auto;
}
#staffSearchResults .list-group-item {
    cursor: pointer;
}
#staffSearchResults .list-group-item:hover {
    background-color: #f5f5f5;
}
#mappingTable td {
    vertical-align: middle;
}
.fingerprint-cell {
    font-weight: bold;
}
</style>

<script>
$(document).ready(function() {
    var selectedStaffId = null;

    // Search staff
    function searchStaff(query) {
        if (query.length < 2) {
            $('#staffSearchResults').hide();
            return;
        }

        $.ajax({
            url: '<?php echo site_url("admin/staffattendance/ajax_search_staff"); ?>',
            type: 'POST',
            data: { search: query },
            dataType: 'json',
            success: function(response) {
                var results = $('#staffSearchResults');
                results.empty();
                
                if (response.data && response.data.length > 0) {
                    results.show();
                    $.each(response.data, function(index, staff) {
                        var item = $('<div class="list-group-item" data-id="' + staff.id + '">');
                        item.html('<strong>' + staff.name + ' ' + (staff.surname || '') + '</strong><br>' +
                                  '<small>ID: ' + staff.employee_id + ' | Dept: ' + (staff.department_name || 'N/A') + '</small>' +
                                  (staff.fingerprint_user_id ? ' <span class="label label-success">Mapped: ' + staff.fingerprint_user_id + '</span>' : ' <span class="label label-warning">Not Mapped</span>'));
                        item.click(function() {
                            selectStaff($(this).data('id'), staff);
                        });
                        results.append(item);
                    });
                } else {
                    results.hide();
                }
            }
        });
    }

    function selectStaff(id, staff) {
        selectedStaffId = id;
        $('#selectedStaff').val(staff.name + ' ' + (staff.surname || '') + ' (' + staff.employee_id + ')');
        $('#selectedStaffId').val(id);
        
        // If already mapped, show existing fingerprint
        if (staff.fingerprint_user_id) {
            $('#fingerprintUserId').val(staff.fingerprint_user_id);
        } else {
            $('#fingerprintUserId').val('');
        }
        
        $('#staffSearchResults').hide();
        $('#staffSearch').val('');
        
        // Highlight row in table
        $('.staff-row').removeClass('success');
        $('.staff-row[data-staff-id="' + id + '"]').addClass('success');
    }

    // Search input events
    $('#staffSearch').on('keyup', function() {
        searchStaff($(this).val());
    });

    $('#searchStaffBtn').click(function() {
        searchStaff($('#staffSearch').val());
    });

    // Save mapping
    $('#saveMappingBtn').click(function() {
        var staffId = $('#selectedStaffId').val();
        var fingerprintId = $('#fingerprintUserId').val().trim();

        if (!staffId) {
            alert('Please select a staff member first.');
            return;
        }

        if (!fingerprintId) {
            if (!confirm('Fingerprint ID is empty. This will delete the mapping. Continue?')) {
                return;
            }
        }

        $.ajax({
            url: '<?php echo site_url("admin/staffattendance/ajax_save_mapping"); ?>',
            type: 'POST',
            data: {
                staff_id: staffId,
                fingerprint_user_id: fingerprintId
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert(response.message);
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error saving mapping.');
            }
        });
    });

    // Edit mapping
    $('.edit-mapping').click(function() {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var fingerprint = $(this).data('fingerprint');
        
        $('#selectedStaff').val(name);
        $('#selectedStaffId').val(id);
        $('#fingerprintUserId').val(fingerprint || '');
        
        // Scroll to top
        $('html, body').animate({
            scrollTop: $('.box-success').offset().top - 100
        }, 500);
        
        // Highlight row
        $('.staff-row').removeClass('success');
        $('.staff-row[data-staff-id="' + id + '"]').addClass('success');
    });

    // Delete mapping
    $('.delete-mapping').click(function() {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var fingerprint = $(this).data('fingerprint');
        
        if (!confirm('Delete fingerprint mapping for "' + name + '" (UID: ' + fingerprint + ')?')) {
            return;
        }

        $.ajax({
            url: '<?php echo site_url("admin/staffattendance/ajax_delete_mapping"); ?>',
            type: 'POST',
            data: { staff_id: id },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert(response.message);
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error deleting mapping.');
            }
        });
    });

    // Table search
    $('#tableSearch').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('.staff-row').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Click outside to close search results
    $(document).click(function(e) {
        if (!$(e.target).closest('#staffSearch').length && !$(e.target).closest('#staffSearchResults').length) {
            $('#staffSearchResults').hide();
        }
    });
});
</script>