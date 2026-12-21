<div class="content-wrapper">
    <section class="content">
        <form action="<?php echo base_url('admin/purchase_management/update/'.$purchase['id']); ?>" method="post" enctype="multipart/form-data">
            
            <!-- Purchase Overview Box -->
            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title">Edit Purchase Record #<?php echo $purchase['id']; ?></h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Department</label>
                                <select name="department_id" class="form-control" required>
                                    <?php foreach($departments as $dept): ?>
                                        <option value="<?php echo $dept['id']; ?>" <?php echo ($purchase['department_id'] == $dept['id']) ? 'selected' : ''; ?>>
                                            <?php echo $dept['department_name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Purchased By Staff</label>
                                <select name="purchased_by_staff_id" class="form-control" required>
                                    <?php foreach($staff_list as $st): ?>
                                        <option value="<?php echo $st['id']; ?>" <?php echo ($purchase['purchased_by_staff_id'] == $st['id']) ? 'selected' : ''; ?>>
                                            <?php echo $st['name'].' '.$st['surname']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Payment Method</label>
                                <select name="payment_method" class="form-control" required>
                                    <?php foreach(['payable','cash','bkash','nagad','rocket','bank transfer','cheaque'] as $pm): ?>
                                        <option value="<?php echo $pm; ?>" <?php echo ($purchase['payment_method'] == $pm) ? 'selected' : ''; ?>>
                                            <?php echo strtoupper($pm); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="pending" <?php echo ($purchase['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two-Column Layout: Left (Compact Documents) & Right (Purchase Items) -->
            <div class="row">
                
                <!-- Left Column: Compact Documents Section -->
                <div class="col-md-4">
                    <div class="box box-solid" style="border-top: 3px solid #307EA6; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                        <div class="box-header with-border" style="background: #f8fafc; padding: 10px 15px;">
                            <h3 class="box-title" style="color: #1e293b; font-weight: 600; font-size: 14px;">
                                <i class="fa fa-paperclip" style="color: #307EA6; margin-right: 5px;"></i> Documents (<?php echo count($invoices); ?>)
                            </h3>
                        </div>
                        
                        <div class="box-body" style="padding: 12px;">
                            <!-- Existing Files List -->
                            <div id="existing-files-list" style="max-height: 180px; overflow-y: auto; margin-bottom: 10px;">
                                <?php if(!empty($invoices)): foreach($invoices as $inv): 
                                    $ext = strtolower(pathinfo($inv['file'], PATHINFO_EXTENSION));
                                    $icon_class = 'fa-file-o';
                                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) { $icon_class = 'fa-file-image-o'; }
                                    elseif ($ext === 'pdf') { $icon_class = 'fa-file-pdf-o'; }
                                    elseif (in_array($ext, ['doc', 'docx'])) { $icon_class = 'fa-file-word-o'; }
                                    elseif (in_array($ext, ['xls', 'xlsx'])) { $icon_class = 'fa-file-excel-o'; }
                                ?>
                                    <div style="border: 1px solid #e2e8f0; border-radius: 4px; padding: 6px 10px; background: #fff; margin-bottom: 6px; display: flex; align-items: center; justify-content: space-between;">
                                        <div style="display: flex; align-items: center; overflow: hidden; margin-right: 6px;">
                                            <i class="fa <?php echo $icon_class; ?>" style="color: #307EA6; font-size: 14px; margin-right: 8px; flex-shrink: 0;"></i>
                                            <span style="font-size: 12px; font-weight: 600; color: #334155; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?php echo $inv['file']; ?>">
                                                <?php echo $inv['file']; ?>
                                            </span>
                                        </div>
                                        <div style="display: flex; gap: 3px; flex-shrink: 0;">
                                            <a href="<?php echo base_url('uploads/purchase_invoices/'.$inv['file']); ?>" target="_blank" class="btn btn-default btn-xs" style="padding: 1px 5px;" title="View">
                                                <i class="fa fa-eye" style="color: #307EA6; font-size: 11px;"></i>
                                            </a>
                                            <a href="<?php echo base_url('admin/purchase_management/remove_document/'.$inv['id'].'/'.$purchase['id']); ?>" class="btn btn-default btn-xs" style="padding: 1px 5px;" onclick="return confirm('Remove file?')" title="Delete">
                                                <i class="fa fa-trash-o" style="color: #dd4b39; font-size: 11px;"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; else: ?>
                                    <div style="text-align: center; padding: 12px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 4px; color: #94a3b8; font-size: 12px;">
                                        No files attached.
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Compact Drop Zone -->
                            <div style="position: relative; border: 1.5px dashed #307EA6; border-radius: 6px; background: #f4f8fa; padding: 12px; text-align: center; cursor: pointer;" id="drop-zone">
                                <input type="file" name="invoices[]" id="invoice-input" multiple style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;">
                                <i class="fa fa-cloud-upload" style="font-size: 20px; color: #307EA6; margin-bottom: 2px; display: block;"></i>
                                <span style="font-weight: 600; color: #1e293b; font-size: 12px; display: block;">Upload Files</span>
                                <span style="font-size: 10px; color: #64748b; display: block;">PDF, JPG, PNG, DOCX</span>
                            </div>

                            <!-- Selected File Preview List -->
                            <ul id="selected-files-list" class="list-group" style="margin-top: 8px; margin-bottom: 0; display: none;"></ul>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Purchase Items Section -->
                <div class="col-md-8">
                    <div class="box box-success">
                        <div class="box-header with-border">
                            <h3 class="box-title">Purchase Items</h3>
                            <button type="button" class="btn btn-xs btn-success pull-right" id="add-item-row">
                                <i class="fa fa-plus"></i> Add Item Row
                            </button>
                        </div>
                        <div class="box-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="items-table" style="margin-bottom: 10px;">
                                    <thead>
                                        <tr>
                                            <th>Item Name</th>
                                            <th style="width: 90px;">Qty</th>
                                            <th style="width: 130px;">Unit</th>
                                            <th style="width: 110px;">Unit Price</th>
                                            <th style="width: 120px;">Total Amount</th>
                                            <th style="width: 45px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $unit_options = [
                                            "Pcs" => "Piece (Pcs)",
                                            "Kg" => "Kilogram (Kg)",
                                            "Gram" => "Gram (g)",
                                            "Liter" => "Liter (L)",
                                            "Ml" => "Milliliter (ml)",
                                            "Box" => "Box",
                                            "Pkt" => "Packet (Pkt)",
                                            "Carton" => "Carton",
                                            "Bottle" => "Bottle",
                                            "Strip" => "Strip",
                                            "Vial" => "Vial",
                                            "Ampoule" => "Ampoule",
                                            "Meter" => "Meter (m)",
                                            "Set" => "Set",
                                            "Dozen" => "Dozen",
                                            "Roll" => "Roll"
                                        ];
                                        foreach($items as $i => $item): 
                                        ?>
                                            <tr>
                                                <td><input type="text" name="items[<?php echo $i; ?>][item_name]" value="<?php echo $item['item_name']; ?>" class="form-control input-sm" required></td>
                                                <td><input type="number" step="0.01" name="items[<?php echo $i; ?>][quanity]" value="<?php echo $item['quanity']; ?>" class="form-control input-sm qty" required></td>
                                                <td>
                                                    <select name="items[<?php echo $i; ?>][unit]" class="form-control input-sm" required>
                                                        <option value="">Select Unit</option>
                                                        <?php foreach($unit_options as $val => $label): ?>
                                                            <option value="<?php echo $val; ?>" <?php echo ($item['unit'] == $val) ? 'selected' : ''; ?>><?php echo $label; ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>
                                                <td><input type="number" step="0.01" name="items[<?php echo $i; ?>][total_price]" value="<?php echo $item['total_price']; ?>" class="form-control input-sm unit_price" required></td>
                                                <td><input type="number" step="0.01" name="items[<?php echo $i; ?>][amount]" value="<?php echo $item['amount']; ?>" class="form-control input-sm item_total" readonly></td>
                                                <td class="text-center"><button type="button" class="btn btn-xs btn-danger remove-row"><i class="fa fa-trash"></i></button></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="col-md-6 pull-right">
                                    <label style="font-size: 13px;"><strong>Grand Total Amount:</strong></label>
                                    <input type="number" step="0.01" name="total_amount" id="grand_total" class="form-control input-lg" readonly value="<?php echo $purchase['total_amount']; ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Global Action Bar -->
            <div class="box-footer" style="background: #fff; padding: 12px 20px; border-top: 1px solid #e2e8f0; margin-top: 10px; border-radius: 4px;">
                <button type="submit" class="btn btn-primary" style="background: #307EA6; border-color: #307EA6; padding: 6px 20px; font-weight: 600;">
                    <i class="fa fa-save" style="margin-right: 5px;"></i> Save Changes
                </button>
                <a href="<?php echo base_url('admin/purchase_management/dashboard'); ?>" class="btn btn-default" style="padding: 6px 20px; color: #64748b; margin-left: 5px;">
                    Cancel
                </a>
            </div>

        </form>
    </section>
</div>

<script>
$(document).ready(function() {
    var rowIndex = <?php echo count($items); ?>;

    // Unit Options Template for JS Dynamic Rows
    var unitOptionsHtml = `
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
    `;

    // Dynamic Row Addition
    $('#add-item-row').click(function() {
        var html = `<tr>
            <td><input type="text" name="items[${rowIndex}][item_name]" class="form-control input-sm" required></td>
            <td><input type="number" step="0.01" name="items[${rowIndex}][quanity]" class="form-control input-sm qty" required></td>
            <td>
                <select name="items[${rowIndex}][unit]" class="form-control input-sm" required>
                    ${unitOptionsHtml}
                </select>
            </td>
            <td><input type="number" step="0.01" name="items[${rowIndex}][total_price]" class="form-control input-sm unit_price" required></td>
            <td><input type="number" step="0.01" name="items[${rowIndex}][amount]" class="form-control input-sm item_total" readonly></td>
            <td class="text-center"><button type="button" class="btn btn-xs btn-danger remove-row"><i class="fa fa-trash"></i></button></td>
        </tr>`;
        $('#items-table tbody').append(html);
        rowIndex++;
    });

    // Remove Row
    $(document).on('click', '.remove-row', function() {
        $(this).closest('tr').remove();
        calculateGrandTotal();
    });

    // Dynamic Calculations
    $(document).on('input', '.qty, .unit_price', function() {
        var tr = $(this).closest('tr');
        var qty = parseFloat(tr.find('.qty').val()) || 0;
        var price = parseFloat(tr.find('.unit_price').val()) || 0;
        tr.find('.item_total').val((qty * price).toFixed(2));
        calculateGrandTotal();
    });

    function calculateGrandTotal() {
        var grandTotal = 0;
        $('.item_total').each(function() {
            grandTotal += parseFloat($(this).val()) || 0;
        });
        $('#grand_total').val(grandTotal.toFixed(2));
    }

    // Dynamic Upload Preview List (Compact)
    $('#invoice-input').on('change', function(e) {
        var files = e.target.files;
        var $list = $('#selected-files-list');
        $list.empty().hide();

        if (files.length > 0) {
            $list.show();
            $.each(files, function(i, file) {
                var item = `<li class="list-group-item" style="background: #fafafa; font-size: 11px; padding: 4px 8px; border-color: #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                    <span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 180px;"><i class="fa fa-paperclip" style="color: #307EA6; margin-right: 4px;"></i> ${file.name}</span>
                    <span class="label label-info" style="font-size: 9px; padding: 2px 4px;">New</span>
                </li>`;
                $list.append(item);
            });
        }
    });
});
</script>