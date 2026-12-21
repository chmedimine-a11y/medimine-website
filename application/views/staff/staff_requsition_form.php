<div class="content-wrapper">
   
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Success Flash Notification -->
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <?= $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <!-- Error Flash Notification -->
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-file-text-o"></i> Create New Requisition</h3>
                        <?php if ($this->rbac->hasPrivilege('view_list', 'can_view')): ?>
                        <a href="<?= base_url('Requisition_form/requisition_list'); ?>" class="btn btn-default btn-sm pull-right">
                            <i class="fa fa-list"></i> View All Requisitions
                        </a>
                        <?php endif; ?>
                    </div>



            
      



                    <form action="<?= base_url('Requisition_form/save'); ?>" method="POST" enctype="multipart/form-data">
                        <div class="box-body">
                            
                            <!-- Department Selection Dropdown -->
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="department_id">Department <span class="text-danger">*</span></label>
                                        <select name="department_id" id="department_id" class="form-control select2" required style="width: 100%;">
                                            <option value="">-- Select Department --</option>
                                            <?php if (!empty($departments)): ?>
                                                <?php foreach ($departments as $dept): ?>
                                                    <?php 
                                                        $dept_name = !empty($dept['department_name']) ? $dept['department_name'] : ($dept['department'] ?? '');
                                                    ?>
                                                    <option value="<?= $dept['id']; ?>" <?= (set_value('department_id') == $dept['id']) ? 'selected' : ''; ?>>
                                                        <?= html_escape($dept_name); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <option value="" disabled>No departments found in database</option>
                                            <?php endif; ?>
                                        </select>
                                    </div>

                                    <!--<div class="form-group" style="margin-top: 15px;">
                                        <label for="note">Additional Notes</label>
                                        <textarea name="note" id="note" class="form-control" rows="4" placeholder="Add any additional remarks..."></textarea>
                                    </div>-->
                                </div>

                                <!-- Document Upload Section -->
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label>Attach Supporting Documents</label>
                                        <div class="upload-dropzone" id="dropzone">
                                            <i class="fa fa-cloud-upload text-primary" style="font-size: 38px; margin-bottom: 8px;"></i>
                                            <p style="margin-bottom: 5px; font-weight: 600; font-size: 14px;">
                                                Drag and drop files here or <span class="text-primary" style="text-decoration: underline;">browse</span>
                                            </p>
                                            <span class="text-muted" style="font-size: 12px; display: block; margin-bottom: 8px;">
                                                Supported formats: <strong>PDF, DOC, DOCX, JPG, PNG</strong> (Max size: 5MB per file)
                                            </span>
                                            <input type="file" name="documents[]" id="documents" class="file-input-hidden" multiple>
                                        </div>

                                        <div id="file-list-container" class="margin-top-10">
                                            <ul id="file-list" class="list-group" style="margin-bottom: 0;"></ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr style="margin-top: 10px; margin-bottom: 20px;">

                            <!-- Items Section -->
                            <h4 class="page-header" style="font-size: 16px; font-weight: bold; margin-bottom: 15px;">
                                <i class="fa fa-list-ol"></i> Requisition Items
                            </h4>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="items_table">
                                    <thead style="background-color: #f4f5f7;">
                                        <tr>
                                            <th>Specification <span class="text-danger">*</span></th>
                                            <th style="width: 130px;">Qty <span class="text-danger">*</span></th>
                                            <th style="width: 170px;">Required Date</th>
                                            <th>Purpose</th>
                                            <th style="width: 50px; text-align: center;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input name="specification[]" class="form-control" rows="2" placeholder="Item Name" required>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" name="qty[]" class="form-control" placeholder="0.00" required>
                                            </td>
                                            <td>
                                                <input type="date" name="required_date[]" class="form-control">
                                            </td>
                                            <td>
                                                <textarea name="purpose[]" class="form-control" rows="2" placeholder="Reason for requirement"></textarea>
                                            </td>
                                            <td class="text-center" style="vertical-align: middle;">
                                                <button type="button" class="btn btn-danger btn-sm remove-row" disabled><i class="fa fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-info btn-sm" id="add_row">
                                <i class="fa fa-plus"></i> Add Item Row
                            </button>
                        </div>

                        <div class="box-footer" style="margin-top: 15px;">
                            <button type="submit" class="btn btn-primary pull-right">
                                <i class="fa fa-paper-plane"></i> Submit Requisition
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.upload-dropzone {
    border: 2px dashed #3c8dbc;
    border-radius: 6px;
    background-color: #f9fbfd;
    padding: 20px;
    text-align: center;
    position: relative;
    cursor: pointer;
    transition: background-color 0.2s ease, border-color 0.2s ease;
}
.upload-dropzone:hover, .upload-dropzone.dragover {
    background-color: #eef5fc;
    border-color: #2e6da4;
}
.file-input-hidden {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}
#file-list .list-group-item {
    padding: 6px 12px;
    font-size: 13px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #fcfcfc;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const itemsTable = document.getElementById('items_table').getElementsByTagName('tbody')[0];
    const addRowBtn = document.getElementById('add_row');

    addRowBtn.addEventListener('click', function() {
        const newRow = itemsTable.rows[0].cloneNode(true);
        newRow.querySelectorAll('input, textarea').forEach(input => input.value = '');
        newRow.querySelector('.remove-row').removeAttribute('disabled');
        itemsTable.appendChild(newRow);
    });

    itemsTable.addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            const btn = e.target.closest('.remove-row');
            if (!btn.hasAttribute('disabled')) {
                btn.closest('tr').remove();
            }
        }
    });

    const fileInput = document.getElementById('documents');
    const dropzone = document.getElementById('dropzone');
    const fileList = document.getElementById('file-list');

    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            dropzone.classList.add('dragover');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            dropzone.classList.remove('dragover');
        }, false);
    });

    fileInput.addEventListener('change', updateFileList);

    function updateFileList() {
        fileList.innerHTML = '';
        const files = fileInput.files;

        if (files.length === 0) return;

        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);

            const li = document.createElement('li');
            li.className = 'list-group-item';
            
            li.innerHTML = `
                <span>
                    <i class="fa fa-file-text-o text-info" style="margin-right: 8px;"></i>
                    <strong>${file.name}</strong> 
                    <span class="text-muted">(${sizeInMB} MB)</span>
                </span>
                <span class="label label-success"><i class="fa fa-check"></i> Ready</span>
            `;

            fileList.appendChild(li);
        }
    }
});
</script>