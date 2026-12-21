<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/hr-modern.css">

<style>
    /* Modern UI Custom Design Rules */
    .import-card-wrapper {
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        border: 1px solid #eef2f5;
        margin-bottom: 25px;
        overflow: hidden;
    }

    .import-card-header {
        background: #f8fafc;
        padding: 16px 24px;
        border-bottom: 1px solid #edf2f7;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .import-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .import-card-body {
        padding: 24px;
    }

    .custom-file-upload-box {
        border: 2px dashed #cbd5e1;
        background-color: #f8fafc;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        cursor: pointer;
    }

    .custom-file-upload-box:hover {
        border-color: #3b82f6;
        background-color: #f0f7ff;
    }

    .custom-file-upload-box input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .upload-icon-circle {
        width: 48px;
        height: 48px;
        background: #e0f2fe;
        color: #0284c7;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin: 0 auto 10px;
    }

    .btn-import-primary {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border: none;
        color: #ffffff;
        font-weight: 600;
        padding: 10px 24px;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-import-primary:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.3);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .btn-import-primary:disabled {
        background: #94a3b8;
        box-shadow: none;
        cursor: not-allowed;
        transform: none;
    }

    .btn-mapping-success {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
        color: #ffffff;
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 6px;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-mapping-success:hover {
        background: linear-gradient(135deg, #059669, #047857);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .btn-mapping-danger {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        border: none;
        color: #ffffff;
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 6px;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-mapping-danger:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .guidelines-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 20px;
    }

    .guideline-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 10px;
        font-size: 13px;
        color: #475569;
    }

    .guideline-badge {
        background: #e2e8f0;
        color: #334155;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 4px;
        min-width: 75px;
        text-align: center;
    }

    .stat-widget {
        border-radius: 8px;
        padding: 16px;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .stat-widget-green { background: linear-gradient(135deg, #10b981, #059669); }
    .stat-widget-yellow { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .stat-widget-blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }

    .stat-widget h3 {
        font-size: 32px;
        font-weight: 700;
        margin: 0 0 4px 0;
    }

    .stat-widget p {
        margin: 0;
        opacity: 0.9;
        font-size: 13px;
        font-weight: 500;
    }

    .staff-search-results {
        max-height: 200px;
        overflow-y: auto;
        position: absolute;
        z-index: 1000;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        width: 100%;
        display: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .staff-search-results .list-item {
        padding: 10px 15px;
        cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    .staff-search-results .list-item:hover {
        background-color: #f0f7ff;
    }

    .staff-search-results .list-item:last-child {
        border-bottom: none;
    }

    .staff-search-results .list-item .name {
        font-weight: 600;
        color: #1e293b;
    }

    .staff-search-results .list-item .details {
        font-size: 12px;
        color: #64748b;
    }

    .mapping-status-badge {
        font-size: 12px;
        padding: 3px 10px;
        border-radius: 12px;
        font-weight: 500;
    }

    .mapping-status-badge.mapped {
        background: #d1fae5;
        color: #065f46;
    }

    .mapping-status-badge.not-mapped {
        background: #fef3c7;
        color: #92400e;
    }

    #mappingTable td {
        vertical-align: middle;
    }

    .mapping-row:hover {
        background-color: #f8fafc !important;
    }

    .selected-row {
        background-color: #eff6ff !important;
        border-left: 3px solid #3b82f6 !important;
    }

    .form-control-mapping {
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 8px 12px;
        transition: all 0.2s ease;
    }

    .form-control-mapping:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .mapping-search-box {
        position: relative;
    }

    .mapping-search-box .input-group-addon {
        background: #f8fafc;
        border-color: #cbd5e1;
        border-radius: 6px 0 0 6px;
    }

    .mapping-search-box .form-control {
        border-color: #cbd5e1;
        border-radius: 0 6px 6px 0;
    }
</style>

<div class="content-wrapper">
   

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                
                <?php if ($this->session->flashdata('msg')): ?>
                    <div class="alert alert-success alert-dismissible" style="border-radius: 6px;">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <?php echo $this->session->flashdata('msg'); ?>
                    </div>
                <?php endif; ?>

                <!-- ============================================= -->
                <!-- SECTION 1: IMPORT ATTENDANCE (FIRST) -->
                <!-- ============================================= -->
                <div class="import-card-wrapper">
                    <div class="import-card-header">
                        <h3 class="import-card-title">
                            <i class="fa fa-upload text-primary"></i> Step 1: Import Attendance
                        </h3>
                        <a href="<?php echo base_url('uploads/sample_attendance_import.csv'); ?>" class="btn btn-default btn-sm" style="border-radius: 6px;" download>
                            <i class="fa fa-download text-muted"></i> Download Sample
                        </a>
                    </div>
                    
                    <div class="import-card-body">
                        <div class="row">
                            <!-- Left Column: Form -->
                            <div class="col-md-6">
                                <form id="importForm" method="post" enctype="multipart/form-data">
                                    <div class="form-group" style="margin-bottom: 20px;">
                                        <label for="attendance_date" style="font-weight: 600; color: #334155;">
                                            Attendance Date <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-addon" style="background: #f8fafc; border-color: #cbd5e1;"><i class="fa fa-calendar"></i></span>
                                            <input type="text" name="date" id="attendance_date" class="form-control datepicker" value="<?php echo set_value('date', $date); ?>" readonly style="border-color: #cbd5e1;">
                                        </div>
                                        <span class="text-muted" style="font-size: 12px; margin-top: 4px; display: block;">
                                            Default date for records without date
                                        </span>
                                    </div>

                                    <div class="form-group" style="margin-bottom: 20px;">
                                        <label for="attendance_file" style="font-weight: 600; color: #334155;">
                                            CSV File <span class="text-danger">*</span>
                                        </label>
                                        <div class="custom-file-upload-box" id="fileDropZone">
                                            <div class="upload-icon-circle">
                                                <i class="fa fa-cloud-upload"></i>
                                            </div>
                                            <strong style="color: #1e293b; display: block;" id="fileNameDisplay">
                                                Click or Drag CSV file here
                                            </strong>
                                            <span class="text-muted" style="font-size: 12px;">
                                                Allowed File Types: CSV, XLS, XLSX
                                            </span>
                                            <input type="file" name="attendance_file" id="attendance_file" accept=".csv,.xls,.xlsx">
                                        </div>
                                    </div>

                                    <div class="form-group" style="margin-top: 24px; margin-bottom: 0;">
                                        <button type="button" id="uploadBtn" class="btn-import-primary">
                                            <i class="fa fa-upload"></i> Upload and Import
                                        </button>
                                        <span id="loading" style="display:none; margin-left: 12px; color: #64748b; font-weight: 500;">
                                            <i class="fa fa-spinner fa-spin text-primary"></i> Processing...
                                        </span>
                                    </div>
                                </form>
                            </div>

                            <!-- Right Column: Guidelines -->
                            <div class="col-md-6">
                                <div class="guidelines-card">
                                    <h5 style="font-weight: 700; color: #1e293b; margin-top: 0;">
                                        <i class="fa fa-info-circle text-info"></i> CSV Format Guidelines
                                    </h5>
                                    <p style="color: #64748b; font-size: 13px;">CSV file should contain:</p>
                                    <div class="guideline-item">
                                        <span class="guideline-badge">Required</span>
                                        <span><strong>uid</strong> - Fingerprint user ID</span>
                                    </div>
                                    <div class="guideline-item">
                                        <span class="guideline-badge">Required</span>
                                        <span><strong>timestamp</strong> - Date and time of punch</span>
                                    </div>
                                    <div class="guideline-item">
                                        <span class="guideline-badge">Optional</span>
                                        <span><strong>date</strong> - Attendance date</span>
                                    </div>
                                    <div class="guideline-item">
                                        <span class="guideline-badge">Optional</span>
                                        <span><strong>time</strong> - Punch time</span>
                                    </div>
                                    <div class="guideline-item">
                                        <span class="guideline-badge">Optional</span>
                                        <span><strong>status</strong> - Punch status (IN, OUT)</span>
                                    </div>
                                    <div class="guideline-item">
                                        <span class="guideline-badge">Optional</span>
                                        <span><strong>punch</strong> - Punch type</span>
                                    </div>
                                    <div class="alert alert-warning" style="margin-top: 15px; border-radius: 6px; background: #fffbeb; border-color: #fef3c7; padding: 12px;">
                                        <i class="fa fa-warning"></i> 
                                        <strong>Note:</strong> Duplicate punches (same UID + date + time) will be skipped automatically.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Section -->
                        <div id="progressSection" style="display:none; margin-top: 25px;">
                            <hr style="border-color: #f1f5f9;">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 style="font-weight: 700; color: #1e293b;">
                                        <i class="fa fa-circle-o-notch fa-spin text-primary"></i> Import in Progress...
                                    </h5>
                                    <div class="progress" style="height: 20px; border-radius: 10px; background-color: #f1f5f9; box-shadow: inset 0 1px 2px rgba(0,0,0,0.05); margin-bottom: 8px;">
                                        <div id="progressBar" class="progress-bar progress-bar-striped active" role="progressbar" style="width: 0%; background-color: #2563eb; border-radius: 10px; line-height: 20px;">
                                            <span id="progressText" style="font-weight: 600; font-size: 11px;">0%</span>
                                        </div>
                                    </div>
                                    <p id="statusText" class="text-muted" style="font-size: 13px; margin: 0;">Preparing import...</p>
                                </div>
                            </div>
                        </div>

                        <!-- Results Section -->
                        <div id="resultsSection" style="display:none; margin-top: 25px;">
                            <hr style="border-color: #f1f5f9;">
                            <h4 style="font-weight: 700; color: #16a34a; margin-bottom: 20px;">
                                <i class="fa fa-check-circle"></i> Import Complete
                            </h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stat-widget stat-widget-green">
                                        <h3 id="importedCount">0</h3>
                                        <p>Records Imported</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="stat-widget stat-widget-yellow">
                                        <h3 id="skippedCount">0</h3>
                                        <p>Records Skipped</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="stat-widget stat-widget-blue">
                                        <h3 id="totalRows">0</h3>
                                        <p>Total Rows Processed</p>
                                    </div>
                                </div>
                            </div>

                            <div id="errorDetails" style="display:none; margin-top: 20px;">
                                <div class="alert alert-warning" style="border-radius: 6px; background-color: #fffbeb; border-color: #fef3c7; color: #92400e;">
                                    <h5 style="margin-top:0; font-weight:700;"><i class="fa fa-exclamation-triangle"></i> Error Details</h5>
                                    <ul id="errorList" style="padding-left: 20px; margin-bottom: 0;"></ul>
                                </div>
                            </div>

                            <div class="text-center" style="margin-top: 25px;">
                                <a href="<?php echo base_url('admin/staffattendance'); ?>" class="btn btn-primary" style="border-radius: 6px;">
                                    <i class="fa fa-arrow-left"></i> Back to Attendance
                                </a>
                                <button type="button" id="resetBtn" class="btn btn-default" style="border-radius: 6px; margin-left: 8px;">
                                    <i class="fa fa-refresh"></i> Import Another
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ============================================= -->
                <!-- SECTION 2: FINGERPRINT MAPPING (SECOND) -->
                <!-- ============================================= -->
                <div class="import-card-wrapper">
                    <div class="import-card-header">
                        <h3 class="import-card-title">
                            <i class="fa fa-link text-success"></i> Step 2: Fingerprint Mapping
                        </h3>
                        <span class="text-muted" style="font-size: 13px;">
                            <i class="fa fa-info-circle"></i> Map staff with fingerprint UID
                        </span>
                    </div>
                    
                    <div class="import-card-body">
                        <div class="alert alert-info" style="border-radius: 6px; background: #f0f7ff; border-color: #b8d4f0; color: #1e40af;">
                            <i class="fa fa-info-circle"></i> 
                            Search for staff member and assign a fingerprint user ID. This ID will be used to match attendance punches.
                            <br>
                            <strong>Note:</strong> Fingerprint user ID must be unique across all employees.
                        </div>

                        <!-- Mapping Form -->
                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-md-5">
                                <div class="form-group mapping-search-box">
                                    <label style="font-weight: 600; color: #334155;">Search Staff</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-search"></i></span>
                                        <input type="text" id="staffSearch" class="form-control" placeholder="Search by name or employee ID...">
                                    </div>
                                    <div id="staffSearchResults" class="staff-search-results"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #334155;">Selected Staff</label>
                                    <input type="text" id="selectedStaff" class="form-control form-control-mapping" readonly placeholder="Select from search" style="background: #f8fafc;">
                                    <input type="hidden" id="selectedStaffId" value="">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #334155;">Fingerprint User ID</label>
                                    <input type="text" id="fingerprintUserId" class="form-control form-control-mapping" placeholder="Enter fingerprint UID">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label style="font-weight: 600; color: #334155;">&nbsp;</label>
                                    <button class="btn-mapping-success" id="saveMappingBtn" style="width:100%;">
                                        <i class="fa fa-save"></i> Save
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Mapping Table -->
                        <div class="table-responsive" style="margin-top: 15px;">
                            <div class="row" style="margin-bottom: 10px;">
                                <div class="col-md-4 col-md-offset-8">
                                    <div class="input-group">
                                        <span class="input-group-addon" style="background: #f8fafc;"><i class="fa fa-filter"></i></span>
                                        <input type="text" id="tableSearch" class="form-control input-sm" placeholder="Filter table..." style="border-color: #cbd5e1;">
                                    </div>
                                </div>
                            </div>
                            <table class="table table-striped table-bordered table-hover" id="mappingTable">
                                <thead style="background: #f8fafc;">
                                    <tr>
                                        <th>#</th>
                                        <th>Employee Name</th>
                                        <th>Employee ID</th>
                                        <th>Department</th>
                                        <th>Fingerprint UID</th>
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
                                            <tr class="mapping-row" data-staff-id="<?php echo $employee['id']; ?>">
                                                <td><?php echo $counter++; ?></td>
                                                <td><?php echo $employee['name'] . ' ' . (isset($employee['surname']) ? $employee['surname'] : ''); ?></td>
                                                <td><?php echo $employee['employee_id']; ?></td>
                                                <td><?php echo isset($employee['department_name']) ? $employee['department_name'] : 'N/A'; ?></td>
                                                <td>
                                                    <?php if (isset($mappingArray[$employee['id']]) && $mappingArray[$employee['id']] != ''): ?>
                                                        <span class="label label-success" style="font-size:13px; padding:5px 12px; border-radius:12px;">
                                                            <i class="fa fa-check"></i> <?php echo $mappingArray[$employee['id']]; ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="label label-warning" style="font-size:13px; padding:5px 12px; border-radius:12px;">
                                                            <i class="fa fa-exclamation-triangle"></i> Not Mapped
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (isset($mappingArray[$employee['id']]) && $mappingArray[$employee['id']] != ''): ?>
                                                        <span class="mapping-status-badge mapped"><i class="fa fa-check"></i> Mapped</span>
                                                    <?php else: ?>
                                                        <span class="mapping-status-badge not-mapped"><i class="fa fa-exclamation-triangle"></i> Not Mapped</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <button class="btn btn-info btn-xs edit-mapping" 
                                                            data-id="<?php echo $employee['id']; ?>"
                                                            data-name="<?php echo $employee['name'] . ' ' . (isset($employee['surname']) ? $employee['surname'] : ''); ?>"
                                                            data-employee-id="<?php echo $employee['employee_id']; ?>"
                                                            data-fingerprint="<?php echo isset($mappingArray[$employee['id']]) ? $mappingArray[$employee['id']] : ''; ?>"
                                                            style="border-radius:4px;">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                    <?php if (isset($mappingArray[$employee['id']]) && $mappingArray[$employee['id']] != ''): ?>
                                                        <button class="btn btn-danger btn-xs delete-mapping" 
                                                                data-id="<?php echo $employee['id']; ?>"
                                                                data-name="<?php echo $employee['name'] . ' ' . (isset($employee['surname']) ? $employee['surname'] : ''); ?>"
                                                                data-fingerprint="<?php echo $mappingArray[$employee['id']]; ?>"
                                                                style="border-radius:4px;">
                                                            <i class="fa fa-trash"></i>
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
    </section>
</div>

<script>
$(document).ready(function() {
    // =============================================
    // PART 1: ATTENDANCE IMPORT (FIRST)
    // =============================================
    
    // Datepicker
    $('.datepicker').datepicker({
        format: '<?php echo $this->customlib->getHospitalDateFormat(); ?>',
        autoclose: true,
        todayHighlight: true
    });

    // Update File Name Display on Selection
    $('#attendance_file').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $('#fileNameDisplay').text(fileName).css('color', '#2563eb');
        } else {
            $('#fileNameDisplay').text('Click or Drag CSV file here').css('color', '#1e293b');
        }
    });

    var totalImported = 0;
    var totalSkipped = 0;
    var errors = [];
    var totalRows = 0;
    var tempFile = '';

    $('#uploadBtn').click(function() {
        var file = $('#attendance_file')[0].files[0];
        var date = $('#attendance_date').val();

        if (!file) {
            alert('Please select a file');
            return;
        }

        if (!date) {
            alert('Please select attendance date');
            return;
        }

        totalImported = 0;
        totalSkipped = 0;
        errors = [];
        totalRows = 0;
        tempFile = '';

        $('#progressSection').show();
        $('#resultsSection').hide();
        $('#uploadBtn').prop('disabled', true);
        $('#loading').show();
        updateProgress(0, 'Uploading file...');

        var formData = new FormData();
        formData.append('attendance_file', file);
        formData.append('date', date);

        $.ajax({
            url: '<?php echo site_url("admin/staffattendance/init_import"); ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    tempFile = response.temp_file;
                    totalRows = response.total_rows;
                    processBatch(tempFile, 1, totalRows);
                } else {
                    showError(response.message || 'Upload failed');
                }
            },
            error: function(xhr, status, error) {
                showError('Upload failed: ' + error);
            }
        });
    });

    function processBatch(tempFile, startRow, totalRows) {
        var batchSize = 500;
        var processedRows = startRow - 1;

        function processNextBatch() {
            if (processedRows >= totalRows) {
                finalizeImport(tempFile);
                return;
            }

            var currentBatch = Math.min(batchSize, totalRows - processedRows);
            var progress = Math.round((processedRows / totalRows) * 100);
            updateProgress(progress, 'Processing records ' + processedRows + '/' + totalRows + '...');

            $.ajax({
                url: '<?php echo site_url("admin/staffattendance/process_import_batch"); ?>',
                type: 'POST',
                data: {
                    temp_file: tempFile,
                    start_row: processedRows + 1,
                    batch_size: currentBatch,
                    date: $('#attendance_date').val()
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        totalImported += response.imported || 0;
                        totalSkipped += response.skipped || 0;
                        if (response.errors && response.errors.length > 0) {
                            errors = errors.concat(response.errors);
                        }
                        processedRows += currentBatch;
                        processNextBatch();
                    } else {
                        showError(response.message || 'Batch processing failed');
                    }
                },
                error: function(xhr, status, error) {
                    showError('Batch processing failed: ' + error);
                }
            });
        }

        processNextBatch();
    }

    function finalizeImport(tempFile) {
        updateProgress(100, 'Import Complete!');

        $.ajax({
            url: '<?php echo site_url("admin/staffattendance/finalize_import"); ?>',
            type: 'POST',
            data: {
                temp_file: tempFile
            },
            dataType: 'json',
            success: function(response) {
                $('#progressSection').hide();
                $('#resultsSection').show();
                $('#importedCount').text(totalImported);
                $('#skippedCount').text(totalSkipped);
                $('#totalRows').text(totalRows);

                if (errors.length > 0) {
                    $('#errorDetails').show();
                    var errorList = $('#errorList');
                    errorList.empty();
                    errors.slice(0, 20).forEach(function(error) {
                        errorList.append('<li>' + error + '</li>');
                    });
                    if (errors.length > 20) {
                        errorList.append('<li><em>and more errors...</em></li>');
                    }
                }

                $('#uploadBtn').prop('disabled', false);
                $('#loading').hide();
            },
            error: function(xhr, status, error) {
                showError('Finalization failed: ' + error);
            }
        });
    }

    function updateProgress(percent, message) {
        $('#progressBar').css('width', percent + '%').attr('aria-valuenow', percent);
        $('#progressText').text(percent + '%');
        $('#statusText').text(message);
    }

    function showError(message) {
        $('#progressSection').hide();
        $('#uploadBtn').prop('disabled', false);
        $('#loading').hide();
        alert('Error: ' + message);
    }

    $('#resetBtn').click(function() {
        $('#resultsSection').hide();
        $('#attendance_file').val('');
        $('#fileNameDisplay').text('Click or Drag CSV file here').css('color', '#1e293b');
        $('#importForm')[0].reset();
        $('#uploadBtn').prop('disabled', false);
        $('#loading').hide();
        totalImported = 0;
        totalSkipped = 0;
        errors = [];
        totalRows = 0;
        tempFile = '';
    });

    // =============================================
    // PART 2: FINGERPRINT MAPPING (SECOND)
    // =============================================
    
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
                        var item = $('<div class="list-item" data-id="' + staff.id + '">');
                        item.html(
                            '<div class="name">' + staff.name + ' ' + (staff.surname || '') + '</div>' +
                            '<div class="details">ID: ' + staff.employee_id + ' | Dept: ' + (staff.department_name || 'N/A') +
                            (staff.fingerprint_user_id ? ' | <span class="label label-success">Mapped: ' + staff.fingerprint_user_id + '</span>' : ' | <span class="label label-warning">Not Mapped</span>') +
                            '</div>'
                        );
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
        
        if (staff.fingerprint_user_id) {
            $('#fingerprintUserId').val(staff.fingerprint_user_id);
        } else {
            $('#fingerprintUserId').val('');
        }
        
        $('#staffSearchResults').hide();
        $('#staffSearch').val('');
        
        // Highlight row in table
        $('.mapping-row').removeClass('selected-row');
        $('.mapping-row[data-staff-id="' + id + '"]').addClass('selected-row');
        
        // Scroll to the row
        $('html, body').animate({
            scrollTop: $('.mapping-row[data-staff-id="' + id + '"]').offset().top - 200
        }, 300);
    }

    // Search input events
    $('#staffSearch').on('keyup', function() {
        searchStaff($(this).val());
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
        
        // Highlight row
        $('.mapping-row').removeClass('selected-row');
        $('.mapping-row[data-staff-id="' + id + '"]').addClass('selected-row');
        
        // Scroll to top of mapping section
        $('html, body').animate({
            scrollTop: $('.import-card-wrapper:eq(1)').offset().top - 100
        }, 500);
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
        $('.mapping-row').filter(function() {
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