<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" />

<div class="content-wrapper">
    
    <section class="content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Process Monthly Salaries for Rostered Staff</h3>
                    </div>
                    
                    <div class="box-body">
                        <div class="form-group">
                            <label for="salary_month_id">Select Salary Month <span class="text-danger">*</span></label>
                            <select name="salary_month_id" id="salary_month_id" class="form-control select2" style="width: 100%;" required>
                                <option value="">-- Choose Month --</option>
                                <?php foreach ($salary_months as $month): ?>
                                    <option value="<?php echo $month['id']; ?>">
                                        <?php echo $month['Month'] . ' ' . $month['year']; ?> 
                                        (<?php echo $month['from_date'] . ' to ' . $month['to_date']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <p class="text-muted">
                            <i class="fa fa-info-circle"></i> Calculates basic salaries, allowances, and penalties for all staff scheduled in <code>shift_duty_table</code> or <code>regular_duty_table</code> for the selected month.
                        </p>
                    </div>

                    <div class="box-footer">
                        <button type="button" id="btn_process_bulk" class="btn btn-primary btn-block btn-lg">
                            <i class="fa fa-cogs"></i> Process Bulk Salary Now
                        </button>
                        <button type="button" id="btn_export_excel" class="btn btn-success btn-block btn-lg" style="margin-top: 10px;">
                            <i class="fa fa-file-excel-o"></i> Export Professional Excel Sheet (.xls)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "-- Choose Month --",
        allowClear: true
    });

    $('#btn_process_bulk').click(function() {
        var salary_month_id = $('#salary_month_id').val();

        if (!salary_month_id) {
            alert('Please select a salary month first.');
            return;
        }

        if (!confirm('Are you sure you want to run automated calculations for all rostered staff for this month?')) {
            return;
        }

        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing Salaries...');

        $.ajax({
            url: "<?php echo base_url('admin/staff_salary_controller/process_bulk_salary_ajax'); ?>",
            type: "POST",
            dataType: "JSON",
            data: { salary_month_id: salary_month_id },
            success: function(response) {
                btn.prop('disabled', false).html('<i class="fa fa-cogs"></i> Process Bulk Salary Now');
                if (response.status === 'success') {
                    alert(response.message);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                btn.prop('disabled', false).html('<i class="fa fa-cogs"></i> Process Bulk Salary Now');
                alert('Server request failed while generating bulk salaries.');
            }
        });
    });

    $('#btn_export_excel').click(function() {
        var salary_month_id = $('#salary_month_id').val();
        if (!salary_month_id) {
            alert('Please select a salary month to export.');
            return;
        }
        
        window.location.href = "<?php echo base_url('admin/staff_salary_controller/export_salary_excel/'); ?>" + salary_month_id;
    });
});
</script>