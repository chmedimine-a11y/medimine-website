<div class="content-wrapper">
    <section class="content">
        <form action="<?php echo base_url('admin/purchase_management/store'); ?>" method="post" enctype="multipart/form-data">
            
            <!-- Purchase Overview -->
            <div class="box box-primary">
                <div class="box-header with-border"><h3 class="box-title">Purchase Overview</h3></div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Department <span class="text-danger">*</span></label>
                                <select name="department_id" id="department_id" class="form-control" required>
                                    <option value="">Select Department</option>
                                    <?php foreach($departments as $dept): ?>
                                        <option value="<?php echo $dept['id']; ?>"><?php echo $dept['department_name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Purchased By Staff <span class="text-danger">*</span></label>
                                <?php 
                                    $current_session_staff_id = $this->session->userdata('staff_id') ?? $this->session->userdata('id') ?? ($this->session->userdata('admin')['id'] ?? null);
                                ?>
                                <select name="purchased_by_staff_id" id="purchased_by_staff_id" class="form-control select2" style="width: 100%;" required>
                                    <option value="">Select Staff</option>
                                    <?php foreach($staff_list as $st): ?>
                                        <option value="<?php echo $st['id']; ?>" <?php echo ($st['id'] == $current_session_staff_id) ? 'selected="selected"' : ''; ?>>
                                            <?php echo $st['name'].' '.$st['surname'].' ('.$st['employee_id'].')'; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Payment Method <span class="text-danger">*</span></label>
                                <select name="payment_method" class="form-control" required>
                                    <option value="payable">Payable</option>
                                    <option value="cash">Cash</option>
                                    <option value="bkash">bKash</option>
                                    <option value="nagad">Nagad</option>
                                    <option value="rocket">Rocket</option>
                                    <option value="bank transfer">Bank Transfer</option>
                                    <option value="cheaque">Cheque</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="box box-success">
                <div class="box-header with-border" style="background: #52A0C7; color: white;">
                    <h3 class="box-title">Purchase Items</h3>
                    <button type="button" class="btn btn-xs btn-success pull-right" id="add-item-row"><i class="fa fa-plus"></i> Add Item Row</button>
                </div>
                <div class="box-body">
                    <table class="table table-bordered" id="items-table">
                        <thead>
                            <tr>
                                <th>Item Name</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Unit Price</th>
                                <th>Total Amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="items[0][item_name]" class="form-control" required></td>
                                <td><input type="number" step="0.01" name="items[0][quanity]" class="form-control qty" required></td>
                                <td>
                                    <select name="items[0][unit]" class="form-control" required>
                                        <option value="">Select Unit</option>
                                        <option value="Pcs">Piece (Pcs)</option>
                                        <option value="Kg">Kilogram (Kg)</option>
                                        <option value="Gram">Gram (g)</option>
                                        <option value="Liter">Liter (L)</option>
                                        <option value="Ml">Milliliter (ml)</option>
                                        <option value="Box">Box</option>
                                        <option value="Pkt">Packet (Pkt)</option>
                                        <option value="Carton">Carton</option>
                                        <option value="Bottle">Bottle</option>
                                        <option value="Strip">Strip</option>
                                        <option value="Vial">Vial</option>
                                        <option value="Ampoule">Ampoule</option>
                                        <option value="Meter">Meter (m)</option>
                                        <option value="Set">Set</option>
                                        <option value="Dozen">Dozen</option>
                                        <option value="Roll">Roll</option>
                                    </select>
                                </td>
                                <td><input type="number" step="0.01" name="items[0][total_price]" class="form-control unit_price" required></td>
                                <td><input type="number" step="0.01" name="items[0][amount]" class="form-control item_total" readonly></td>
                                <td><button type="button" class="btn btn-sm btn-danger remove-row"><i class="fa fa-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="row">
                        <div class="col-md-4 pull-right">
                            <label><strong>Grand Total Amount:</strong></label>
                            <input type="number" step="0.01" name="total_amount" id="grand_total" class="form-control input-lg" readonly value="0.00">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents Upload Section -->
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title">Invoices & Attachments</h3>
                </div>
                <div class="box-body">
                    <div class="document-upload-area" id="document-upload-area">
                        <div class="upload-icon">
                            <i class="fa fa-cloud-upload"></i>
                        </div>
                        <h4 class="upload-title">Upload Invoices & Documents</h4>
                        <p class="upload-description">Drag & drop your files here or click below</p>
                        <p class="upload-info"><i class="fa fa-info-circle"></i> Multiple files allowed</p>

                        <label for="invoice_files" class="btn btn-primary upload-button">
                            <i class="fa fa-folder-open"></i> Browse Files
                        </label>

                        <input type="file" name="invoices[]" id="invoice_files" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xls,.xlsx" style="display:none;">
                    </div>

                    <!-- File List Display Container -->
                    <div id="selected-files" class="selected-files"></div>
                </div>

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-check"></i> Save Purchase Entry
                    </button>
                    <a href="<?php echo base_url('admin/purchase_management/dashboard'); ?>" class="btn btn-default">
                        Cancel
                    </a>
                </div>
            </div>
            
        </form>
    </section>
</div>

<!-- Select2 CSS & JS CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<style>
/* Document Upload Container */
.document-upload-area {
    width: 100%;
    max-width: 450px;
    min-height: 140px;
    border: 2px dashed #52A0C7;
    border-radius: 6px;
    background: #f8fcfe;
    padding: 12px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-left: 0;
    margin-right: auto;
    box-sizing: border-box;
}

.document-upload-area.is-dragover {
    background: #e1f3fb;
    border-color: #2b669a;
}

.document-upload-area:hover {
    background: #eef9fd;
    border-color: #337ab7;
}

.upload-icon {
    font-size: 26px;
    color: #52A0C7;
    margin-bottom: 2px;
    line-height: 1;
}

.upload-title {
    font-size: 14px;
    font-weight: 600;
    color: #333;
    margin: 3px 0;
}

.upload-description {
    font-size: 11px;
    color: #777;
    margin: 2px 0;
}

.upload-info {
    font-size: 10px;
    color: #999;
    margin: 2px 0 6px;
}

.upload-button {
    display: inline-block;
    font-size: 11px;
    padding: 4px 10px;
    border-radius: 3px;
    cursor: pointer;
}

/* File List Display */
.selected-files {
    width: 100%;
    max-width: 450px;
    margin-top: 10px;
}

.selected-file-item {
    background: #fff;
    border: 1px solid #d9d9d9;
    border-radius: 4px;
    padding: 6px 10px;
    margin-bottom: 5px;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}

.selected-file-item .file-info {
    display: flex;
    align-items: center;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.selected-file-item i.file-icon {
    color: #52A0C7;
    margin-right: 8px;
}

.selected-file-item .file-name {
    font-weight: 500;
    color: #333;
}

.selected-file-item .file-size {
    color: #888;
    margin-left: 6px;
    font-size: 11px;
}

.selected-file-item .remove-file {
    color: #d9534f;
    cursor: pointer;
    padding: 2px 6px;
    border-radius: 2px;
}

.selected-file-item .remove-file:hover {
    background: #fbe1e1;
}

.box-footer {
    padding: 10px 15px;
}

.box-footer .btn {
    font-size: 13px;
    padding: 6px 12px;
}
</style>

<script>
$(document).ready(function() {
    var currentSessionStaffId = "<?php echo $current_session_staff_id; ?>";

    // Initialize Select2
    $('#purchased_by_staff_id').select2({
        placeholder: "Type to search staff...",
        allowClear: true
    });

    // Handle Department Change via AJAX
    $('#department_id').on('change', function() {
        var departmentId = $(this).val();
        var staffSelect = $('#purchased_by_staff_id');

        staffSelect.empty().append('<option value="">Select Staff</option>');

        if (departmentId !== '') {
            $.ajax({
                url: '<?php echo base_url("admin/purchase_management/get_staff_by_department"); ?>',
                type: 'POST',
                data: { department_id: departmentId },
                dataType: 'json',
                success: function(response) {
                    if (response && response.length > 0) {
                        $.each(response, function(index, staff) {
                            var isSelected = (staff.id == currentSessionStaffId) ? 'selected="selected"' : '';
                            var option = `<option value="${staff.id}" ${isSelected}>
                                            ${staff.name} ${staff.surname ? staff.surname : ''} (${staff.employee_id})
                                          </option>`;
                            staffSelect.append(option);
                        });
                    }
                    staffSelect.trigger('change');
                },
                error: function() {
                    alert('Failed to fetch staff members for the selected department.');
                }
            });
        } else {
            staffSelect.trigger('change');
        }
    });

    // Dynamic Items Table Logic
    var rowIndex = 1;

    $('#add-item-row').click(function() {
        var html = `<tr>
            <td><input type="text" name="items[${rowIndex}][item_name]" class="form-control" required></td>
            <td><input type="number" step="0.01" name="items[${rowIndex}][quanity]" class="form-control qty" required></td>
            <td>
                <select name="items[${rowIndex}][unit]" class="form-control" required>
                    <option value="">Select Unit</option>
                    <option value="Pcs">Piece (Pcs)</option>
                    <option value="Kg">Kilogram (Kg)</option>
                    <option value="Gram">Gram (g)</option>
                    <option value="Liter">Liter (L)</option>
                    <option value="Ml">Milliliter (ml)</option>
                    <option value="Box">Box</option>
                    <option value="Pkt">Packet (Pkt)</option>
                    <option value="Carton">Carton</option>
                    <option value="Bottle">Bottle</option>
                    <option value="Strip">Strip</option>
                    <option value="Vial">Vial</option>
                    <option value="Ampoule">Ampoule</option>
                    <option value="Meter">Meter (m)</option>
                    <option value="Set">Set</option>
                    <option value="Dozen">Dozen</option>
                    <option value="Roll">Roll</option>
                </select>
            </td>
            <td><input type="number" step="0.01" name="items[${rowIndex}][total_price]" class="form-control unit_price" required></td>
            <td><input type="number" step="0.01" name="items[${rowIndex}][amount]" class="form-control item_total" readonly></td>
            <td><button type="button" class="btn btn-sm btn-danger remove-row"><i class="fa fa-trash"></i></button></td>
        </tr>`;
        $('#items-table tbody').append(html);
        rowIndex++;
    });

    $(document).on('click', '.remove-row', function() {
        $(this).closest('tr').remove();
        calculateGrandTotal();
    });

    $(document).on('input', '.qty, .unit_price', function() {
        var tr = $(this).closest('tr');
        var qty = parseFloat(tr.find('.qty').val()) || 0;
        var price = parseFloat(tr.find('.unit_price').val()) || 0;
        var total = qty * price;
        tr.find('.item_total').val(total.toFixed(2));
        calculateGrandTotal();
    });

    function calculateGrandTotal() {
        var grandTotal = 0;
        $('.item_total').each(function() {
            grandTotal += parseFloat($(this).val()) || 0;
        });
        $('#grand_total').val(grandTotal.toFixed(2));
    }

    /* =========================================================
       Multi-File Upload & Drag-and-Drop Management
    ========================================================= */
    let fileStore = new DataTransfer(); 
    const fileInput = document.getElementById('invoice_files');
    const dropArea = document.getElementById('document-upload-area');
    const selectedFilesContainer = document.getElementById('selected-files');

    // Drag and Drop Visual Cues
    ['dragenter', 'dragover'].forEach(eventName => {
        dropArea.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropArea.classList.add('is-dragover');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropArea.classList.remove('is-dragover');
        }, false);
    });

    // Handle File Drop
    dropArea.addEventListener('drop', (e) => {
        const files = e.dataTransfer.files;
        handleFiles(files);
    });

    // Handle File Selection via File Picker
    fileInput.addEventListener('change', function() {
        handleFiles(this.files);
    });

    function handleFiles(files) {
        for (let i = 0; i < files.length; i++) {
            fileStore.items.add(files[i]);
        }
        fileInput.files = fileStore.files; 
        renderFileList();
    }

    function renderFileList() {
        selectedFilesContainer.innerHTML = '';
        const files = fileStore.files;

        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const fileSizeFormatted = (file.size / (1024 * 1024)).toFixed(2) + ' MB';

            const item = document.createElement('div');
            item.className = 'selected-file-item';
            item.innerHTML = `
                <div class="file-info">
                    <i class="fa fa-file-text-o file-icon"></i>
                    <span class="file-name">${file.name}</span>
                    <span class="file-size">(${fileSizeFormatted})</span>
                </div>
                <i class="fa fa-times remove-file" data-index="${i}" title="Remove file"></i>
            `;
            selectedFilesContainer.appendChild(item);
        }
    }

    // Remove single file from array
    $(document).on('click', '.remove-file', function(e) {
        e.stopPropagation();
        const indexToRemove = $(this).data('index');
        const newStore = new DataTransfer();

        for (let i = 0; i < fileStore.files.length; i++) {
            if (i !== indexToRemove) {
                newStore.items.add(fileStore.files[i]);
            }
        }

        fileStore = newStore;
        fileInput.files = fileStore.files;
        renderFileList();
    });
});
</script>