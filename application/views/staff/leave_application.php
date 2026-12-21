<div class="content-wrapper">
   <!-- <section class="content-header">
        <h1><i class="fa fa-calendar-check-o"></i> Leave Management</h1>
    </section>-->

    <section class="content">
        <!-- System Status Alerts -->
        <div class="row">
            <div class="col-md-12">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <h4><i class="icon fa fa-check"></i> Success</h4>
                        <?php echo $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <h4><i class="icon fa fa-ban"></i> Error</h4>
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <!-- LEFT COLUMN: APPLICATION FORM PANEL -->
            <div class="col-lg-5 col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-edit"></i> Request New Leave</h3>
                    </div>
                    <?php echo form_open_multipart('admin/leave_application', array('id' => 'leave_form')); ?>
                        <div class="box-body">
                            
                            <div class="form-group">
                                <label>Leave Type Category <small class="text-danger">*</small></label>
                                <select name="leave_type_id" id="leave_type_id" class="form-control select2" style="width: 100%;" required>
                                    <option value="">-- Select Leave Category --</option>
                                    <?php foreach ($all_balances as $balance): ?>
                                        <option value="<?php echo $balance['leave_type_id']; ?>" data-remaining="<?php echo $balance['remaining_leave']; ?>">
                                            <?php echo $balance['type']; ?> (Available: <?php echo $balance['remaining_leave']; ?> Days)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Date From <small class="text-danger">*</small></label>
                                        <input type="date" name="leave_from" id="leave_from" class="form-control" min="<?php echo date('Y-m-d'); ?>" required />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Date To <small class="text-danger">*</small></label>
                                        <input type="date" name="leave_to" id="leave_to" class="form-control" min="<?php echo date('Y-m-d'); ?>" required />
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Calculated Duration</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-clock-o"></i></span>
                                    <input type="text" id="calculated_days" class="form-control text-center" value="0 Days" readonly style="background-color: #f4f4f4; font-weight: bold; font-size: 16px; color: #3c8dbc;" />
                                </div>
                            </div>

                            <!-- ADVANCED SPLIT MATRIX: Only visible if primary balance is insufficient -->
                            <div id="split_deduction_panel" class="panel panel-warning" style="display: none; margin-top: 15px; border-width: 2px;">
                                <div class="panel-heading" style="font-weight: bold;">
                                    <i class="fa fa-exclamation-triangle"></i> Inadequate Balance Allocation System
                                </div>
                                <div class="panel-body no-padding table-responsive">
                                    <table class="table table-condensed table-bordered" style="margin-bottom: 0;">
                                        <thead>
                                            <tr class="bg-warning text-warning-inverse">
                                                <th>Alternative Category</th>
                                                <th class="text-center" style="width: 25%;">Available</th>
                                                <th class="text-center" style="width: 35%;">Days to Deduct</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($all_balances as $balance): ?>
                                                <tr class="matrix-row" data-type-id="<?php echo $balance['leave_type_id']; ?>" data-remaining="<?php echo $balance['remaining_leave']; ?>">
                                                    <td style="vertical-align: middle;"><strong><?php echo $balance['type']; ?></strong></td>
                                                    <td class="text-center" style="vertical-align: middle;">
                                                        <span class="label label-success"><?php echo $balance['remaining_leave']; ?> Days</span>
                                                    </td>
                                                    <td>
                                                        <input type="number" 
                                                               name="deductions[<?php echo $balance['leave_type_id']; ?>]" 
                                                               class="form-control deduction-qty-input input-sm text-center" 
                                                               min="0" 
                                                               max="<?php echo $balance['remaining_leave']; ?>" 
                                                               value="0" 
                                                               style="font-weight: bold;" />
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr class="bg-gray" style="font-weight: bold;">
                                                <td class="text-right" style="vertical-align: middle;">Allocated Summary:</td>
                                                <td colspan="2" class="text-center">
                                                    <span id="allocated_sum_badge" class="badge bg-red" style="font-size: 13px; padding: 5px 10px;">0 / 0 Days</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- IMPROVED FILE UPLOAD SECTION WITH ATTACHMENT MANAGER -->
                            <div class="form-group">
                                <label>Supporting Verification Documents</label>
                                <div class="file-upload-container" style="border: 2px dashed #d2d6de; padding: 15px; border-radius: 4px; background: #fafafa; text-align: center;">
                                    <input type="file" id="file_attachments" class="form-control" multiple accept=".pdf,.png,.jpg,.jpeg,.doc,.docx" style="display: none;" />
                                    <button type="button" class="btn btn-default btn-sm" id="browse_btn" style="font-weight: 600;">
                                        <i class="fa fa-folder-open text-primary"></i> Select Files
                                    </button>
                                    <p class="text-muted" style="margin: 5px 0 0 0; font-size: 11px;">
                                        Accepted Formats: PDF, PNG, JPG, DOC, DOCX. Hold Ctrl/Cmd to select multiple.
                                    </p>
                                </div>
                                
                                <!-- File Drop Zone Render Area -->
                                <div id="attachment_queue" style="margin-top: 10px;"></div>
                                
                                <!-- Hidden element holding actual file buffer transfer array -->
                                <div id="hidden_file_inputs" style="display: none;"></div>
                            </div>

                            <div class="form-group">
                                <label>Reason Note Details <small class="text-danger">*</small></label>
                                <textarea name="note" class="form-control" rows="3" placeholder="Provide reason parameters..." required></textarea>
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary btn-block btn-flat" id="submit_btn"><i class="fa fa-paper-plane"></i> Submit Leave Request</button>
                        </div>
                    <?php echo form_close(); ?>
                </div>
            </div>

            <!-- RIGHT COLUMN: RECENT REQUEST LOG HISTORY -->
            <div class="col-lg-7 col-md-12">
                <div class="box box-info">
                   
                    <div class="box-body table-responsive no-padding">
                        <table class="table table-hover table-striped table-bordered" style="margin-bottom: 0;">
                            <thead>
                                <tr class="bg-navy">
                                    <th class="text-center" style="width: 6%; background-color: skyblue; color: white;">Sl.</th>
                                    <th style="width: 32%; background-color: skyblue; color: white;">Application Context</th>
                                    <th style="width: 24%; background-color: skyblue; color: white;">Duration Matrix</th>
                                    <th style="width: 20%; background-color: skyblue; color: white;">Deduction Distributions</th>
                                    <th style="width: 18%; background-color: skyblue; color: white;">Files</th>
                                    <th class="text-center" style="width: 10%; background-color: skyblue; color: white;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($my_leaves)): ?>
                                    <?php 
                                        $sl_counter = 1; 
                                        foreach ($my_leaves as $leave): 
                                            $status_labels = array(
                                                'Pending' => 'label-warning',
                                                'Approved' => 'label-success',
                                                'Cancelled' => 'label-danger',
                                                'Processing' => 'label-info',
                                                'Done' => 'label-primary'
                                            );
                                            $label = isset($status_labels[$leave['status']]) ? $status_labels[$leave['status']] : 'label-default';
                                    ?>
                                        <tr>
                                            <td class="text-center" style="vertical-align: middle; font-weight: bold; color: #555;">
                                                <?php echo $sl_counter++; ?>
                                            </td>
                                            <td>
                                                <strong><?php echo $leave['leave_type']; ?></strong><br/>
                                                <small class="text-muted"><i class="fa fa-clock-o"></i> <?php echo date('d-M-Y h:i A', strtotime($leave['created_at'])); ?></small><br/>
                                                <small class="text-muted">Note: <?php echo html_escape($leave['note']); ?></small>
                                            </td>
                                            <td>
                                                <span class="text-aqua" style="font-weight: bold;"><?php echo date('d-M-Y', strtotime($leave['leave_from'])); ?></span><br/>
                                                to <span class="text-aqua" style="font-weight: bold;"><?php echo date('d-M-Y', strtotime($leave['leave_to'])); ?></span><br/>
                                                <span class="badge bg-purple" style="margin-top: 4px;"><?php echo $leave['number_of_days']; ?> Day(s)</span>
                                            </td>
                                            <td>
                                                <ul style="padding-left: 12px; margin: 0; font-size: 11px;">
                                                    <?php foreach ($leave['splits'] as $split): ?>
                                                        <li><?php echo $split['type_name']; ?>: <strong><?php echo $split['leave_quantities']; ?></strong></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </td>
                                            <td>
                                                <?php if(!empty($leave['documents'])): ?>
                                                    <?php foreach($leave['documents'] as $doc): 
                                                        $filename = basename($doc['file']);
                                                    ?>
                                                        <a href="<?php echo base_url($doc['file']); ?>" target="_blank" class="btn btn-default btn-xs" style="margin-bottom: 3px; display: block; text-align: left; overflow: hidden; text-overflow: ellipsis; max-width: 110px;">
                                                            <i class="fa fa-download text-primary"></i> <?php echo $filename; ?>
                                                        </a>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <span class="text-muted" style="font-size:11px;">None</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center" style="vertical-align: middle;">
                                                <span class="label <?php echo $label; ?>" style="font-size: 11px; padding: .2em .6em .3em;"><?php echo $leave['status']; ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted" style="padding: 20px;">No historical leave records available.</td>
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

<!-- Reactive Form Processor Script Module Engine -->
<script type="text/javascript">
document.addEventListener("DOMContentLoaded", function() {
    const leaveFrom = document.getElementById('leave_from');
    const leaveTo = document.getElementById('leave_to');
    const calculatedDaysInput = document.getElementById('calculated_days');
    const leaveTypeSelect = document.getElementById('leave_type_id');
    const splitPanel = document.getElementById('split_deduction_panel');
    const badgeSum = document.getElementById('allocated_sum_badge');
    const form = document.getElementById('leave_form');
    const qtyInputs = document.querySelectorAll('.deduction-qty-input');

    // Dynamic Multi-File Attachment Elements
    const fileAttachmentsInput = document.getElementById('file_attachments');
    const browseBtn = document.getElementById('browse_btn');
    const attachmentQueue = document.getElementById('attachment_queue');
    const hiddenFileInputsContainer = document.getElementById('hidden_file_inputs');
    
    let selectedFilesArray = [];
    let totalTargetDays = 0;

    // Trigger Hidden Input via Browse Button
    browseBtn.addEventListener('click', function() {
        fileAttachmentsInput.click();
    });

    // File Input Selection Handler
    fileAttachmentsInput.addEventListener('change', function() {
        for (let i = 0; i < this.files.length; i++) {
            selectedFilesArray.push(this.files[i]);
        }
        renderFileQueue();
    });

    // Redraw File Attachment Layout Elements
    function renderFileQueue() {
        attachmentQueue.innerHTML = '';
        hiddenFileInputsContainer.innerHTML = '';

        if (selectedFilesArray.length === 0) return;

        const dataTransfer = new DataTransfer();

        selectedFilesArray.forEach((file, index) => {
            dataTransfer.items.add(file);

            // Create Visual Queue Badge Item row line entry
            const item = document.createElement('div');
            item.className = 'alert alert-default';
            item.style.marginBottom = '5px';
            item.style.padding = '6px 10px';
            item.style.background = '#f4f4f4';
            item.style.border = '1px solid #ddd';
            item.style.borderRadius = '3px';
            item.style.display = 'flex';
            item.style.justifyContent = 'space-between';
            item.style.alignItems = 'center';

            let fileIcon = 'fa-file-o';
            if (file.type.match('image.*')) fileIcon = 'fa-file-image-o';
            else if (file.type === 'application/pdf') fileIcon = 'fa-file-pdf-o';
            else if (file.name.match(/\.(doc|docx)$/i)) fileIcon = 'fa-file-word-o';

            item.innerHTML = `
                <span style="font-size: 12px; font-weight: 500; text-overflow: ellipsis; overflow: hidden; white-space: nowrap; max-width: 85%;">
                    <i class="fa ${fileIcon} text-muted" style="margin-right: 5px;"></i> ${file.name} 
                    <small class="text-muted">(${(file.size / 1024).toFixed(1)} KB)</small>
                </span>
                <button type="button" class="btn btn-box-tool remove-file-btn" data-index="${index}" style="padding: 0 5px; color: #dd4b39;">
                    <i class="fa fa-times-circle" style="font-size: 15px;"></i>
                </button>
            `;
            attachmentQueue.appendChild(item);
        });

        // Create a mirror file input node element containing the compiled files list array block
        const finalInput = document.createElement('input');
        finalInput.type = 'file';
        finalInput.name = 'documents[]';
        finalInput.multiple = true;
        finalInput.files = dataTransfer.files;
        hiddenFileInputsContainer.appendChild(finalInput);

        // Bind Individual Removal Engine Event Handlers
        document.querySelectorAll('.remove-file-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const targetIdx = parseInt(this.getAttribute('data-index'), 10);
                selectedFilesArray.splice(targetIdx, 1);
                renderFileQueue();
            });
        });
    }

    function checkLeaveAvailabilityCondition() {
        if (!leaveFrom.value || !leaveTo.value) {
            totalTargetDays = 0;
            calculatedDaysInput.value = "0 Days";
            splitPanel.style.display = "none";
            return;
        }

        const start = new Date(leaveFrom.value);
        const end = new Date(leaveTo.value);
        
        if (end < start) {
            totalTargetDays = 0;
            calculatedDaysInput.value = "Invalid Date Range";
            splitPanel.style.display = "none";
            return;
        }

        const diffTime = Math.abs(end - start);
        totalTargetDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
        calculatedDaysInput.value = totalTargetDays + " Day" + (totalTargetDays > 1 ? "s" : "");

        const selectedOption = leaveTypeSelect.options[leaveTypeSelect.selectedIndex];
        if (!selectedOption || !selectedOption.value) {
            splitPanel.style.display = "none";
            return;
        }

        const primaryAvailable = parseInt(selectedOption.getAttribute('data-remaining') || 0, 10);

        // CONDITIONAL TOGGLE VIEW LOGIC
        if (primaryAvailable >= totalTargetDays) {
            // Enough leave available -> Hide alternative matrix inputs entirely
            splitPanel.style.display = "none";
            qtyInputs.forEach(input => input.value = 0);
        } else {
            // Inadequate balance -> Automatically show split options matrix box table panel
            splitPanel.style.display = "block";
            
            // Re-initialize dynamic values elegantly
            qtyInputs.forEach(input => {
                const row = input.closest('.matrix-row');
                const rowTypeId = row.getAttribute('data-type-id');
                if (rowTypeId === selectedOption.value) {
                    input.value = primaryAvailable; // default main to maximum available ceiling
                } else {
                    input.value = 0;
                }
            });
            updateSumBadge();
        }
    }

    function updateSumBadge() {
        let currentAllocatedSum = 0;
        qtyInputs.forEach(input => {
            currentAllocatedSum += parseInt(input.value || 0, 10);
        });

        badgeSum.textContent = `${currentAllocatedSum} / ${totalTargetDays} Days`;
        badgeSum.className = (currentAllocatedSum === totalTargetDays && totalTargetDays > 0) ? "badge bg-green" : "badge bg-red";
    }

    leaveFrom.addEventListener('change', function() {
        leaveTo.min = this.value;
        checkLeaveAvailabilityCondition();
    });
    leaveTo.addEventListener('change', checkLeaveAvailabilityCondition);
    leaveTypeSelect.addEventListener('change', checkLeaveAvailabilityCondition);
    qtyInputs.forEach(input => input.addEventListener('input', updateSumBadge));

    form.addEventListener('submit', function(e) {
        const selectedType = leaveTypeSelect.value;
        if (!selectedType) {
            alert('Please select a leave category.');
            e.preventDefault();
            return;
        }

        if (totalTargetDays <= 0) {
            alert("Please pick a valid date matrix range schema configuration.");
            e.preventDefault();
            return;
        }

        const selectedOption = leaveTypeSelect.options[leaveTypeSelect.selectedIndex];
        const primaryAvailable = parseInt(selectedOption.getAttribute('data-remaining') || 0, 10);

        // Submit-time structural validation logic loop
        if (primaryAvailable < totalTargetDays) {
            let currentAllocatedSum = 0;
            let balanceError = false;

            qtyInputs.forEach(input => {
                const val = parseInt(input.value || 0, 10);
                currentAllocatedSum += val;
                
                const row = input.closest('.matrix-row');
                const maxAllowed = parseInt(row.getAttribute('data-remaining'), 10);
                if (val > maxAllowed) { balanceError = true; }
            });

            if (balanceError) {
                alert("Submission Blocked: You cannot deduct more days than what is currently available.");
                e.preventDefault();
                return;
            }

            if (currentAllocatedSum !== totalTargetDays) {
                alert(`Allocation Error: The split distribution totals (${currentAllocatedSum} Days) do not match requested total duration (${totalTargetDays} Days).`);
                e.preventDefault();
            }
        }
    });
});
</script>