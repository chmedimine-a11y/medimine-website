<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Digital Prescription System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <style>
        :root {
            --bg-blue: #cfe2f3;
            --header-blue: #3d85c6;
            --nav-blue: #ebf1f8;
            --border-gray: #a6a6a6;
            --primary-blue: #007bff;
        }

        body { background-color: var(--bg-blue); font-family: 'Segoe UI', sans-serif; font-size: 11px; height: 100vh; margin: 0; overflow: hidden; }
        .full-page-wrapper { display: flex; height: 100vh; flex-direction: column; }

        /* Navigation */
        .top-nav { background-color: var(--nav-blue); border-bottom: 1px solid var(--border-gray); display: flex; padding: 2px 10px; gap: 10px; }
        .top-nav a { text-decoration: none; color: #333; padding: 5px 8px; border-right: 1px solid #ccc; font-size: 11px; }
        .top-nav a.active { background: #fff; font-weight: bold; }

        /* Patient Info Bar */
        .patient-info-bar { background: #3399ff; padding: 8px 15px; border-bottom: 1px solid var(--border-gray); color: white; }
        .action-btn { background: white; border: 1px solid #aaa; padding: 4px 10px; text-align: center; border-radius: 4px; font-size: 11px; cursor: pointer; min-width: 80px; transition: 0.2s; color: #333; }
        .action-btn:hover { background: #f8f9fa; border-color: var(--header-blue); }
        .action-btn i { font-size: 16px; display: block; color: var(--header-blue); }

        /* Layout Grid */
        .main-grid { display: grid; grid-template-columns: 320px 1fr; height: calc(100vh - 120px); }
        .column { overflow-y: auto; padding: 12px; border-right: 1px solid var(--border-gray); }

        /* Sidebar Styling */
        .sidebar-section { margin-bottom: 12px; background: rgba(255,255,255,0.4); padding: 5px; border-radius: 4px; border: 1px solid rgba(0,0,0,0.05); }
        .section-header { font-size: 10px; font-weight: bold; color: #444; border-bottom: 1px solid var(--header-blue); margin-bottom: 6px; display: flex; justify-content: space-between; align-items: center; text-transform: uppercase; }
        
        .x-small { font-size: 9px; font-weight: bold; color: #666; }
        .info-label { font-size: 9px; font-weight: bold; text-transform: uppercase; display: block; margin-bottom: 2px; }

        /* Rx Panel */
        .rx-panel { background: white; padding: 20px; }
        .rx-symbol { font-size: 3rem; color: var(--header-blue); font-family: Georgia; font-weight: bold; line-height: 1; }
        .dose-input { width: 35px; text-align: center; border: 1px solid #ccc; font-weight: bold; border-radius: 3px; }
        
        .btn-add-item { font-size: 9px; color: #fff; background: var(--header-blue); cursor: pointer; padding: 1px 6px; border-radius: 2px; border: none; }
        .remove-row { color: #dc3545; cursor: pointer; font-weight: bold; font-size: 16px; }

        .select2-container--default .select2-selection--single { height: 31px; font-size: 11px; border: 1px solid #ced4da; }
        
        /* O/E Row Styles */
        .oe-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 5px; background: #fff; padding: 4px 8px; border: 1px solid #dee2e6; border-radius: 4px; }
        .oe-label { font-weight: 600; color: #444; font-size: 10px; flex: 1; }
        .oe-input-wrap { flex: 1.5; }

        .header-input-box {  padding: 5px 10px; border-radius: 4px; border: 1px solid rgba(255,255,255,0.2); }
        .top-nav a:hover {
    background-color: #0d6efd;
    transform: translateY(-1px);
}
    </style>
</head>
<body>

<form id="prescForm" action="<?= base_url('Prescription_controll/save_prescription') ?>" method="POST" class="full-page-wrapper">
    <div class="top-nav" style="background:#03495e; color: white;">
        <a href="<?= base_url('Prescription_controll/generate_prescription') ?>"style="color: white;">Generate Prescription</a>
        <a href="<?= base_url('Prescription_controll/prescription_list') ?>"style="color: white;">Prescription List</a>
        <a href="<?= base_url('Prescription_controll/manage_medicine') ?>"style="color: white;">Manage Medicine</a>
        <a href="<?= base_url('Prescription_controll/manage_disease') ?>"style="color: white;">Manage Disease</a>
        <a href="<?= base_url('Prescription_controll/patient_report') ?>"style="color: white;">Patient Report</a>
    </div>

    <div class="patient-info-bar">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="info-label text-white">Select Patient</label>
                <select name="patient_id" id="patient_search" class="form-select" required>
                    <option value="">-- Search Patient --</option>
                    <?php foreach($patients as $p): ?>
                        <option value="<?= $p['id'] ?>">
                            <?= $p['patient_name'] ?> | <?= $p['mobileno'] ?> | ID: <?= $p['medimine_id'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6">
                <div class="header-input-box">
                    <div class="row g-1">
                        <div class="col-2">
                            <label class="info-label text-white">Wt (kg)</label>
                            <input type="number" step="0.1" name="weight" id="weight" class="form-control form-control-sm bmi-calc">
                        </div>
                        <div class="col-2">
                            <label class="info-label text-white">Ht (cm)</label>
                            <input type="number" step="0.1" name="height" id="height" class="form-control form-control-sm bmi-calc">
                        </div>
                        <div class="col-3">
                            <label class="info-label text-white">BMI (Auto)</label>
                            <input type="text" name="bmi" id="bmi" class="form-control form-control-sm bg-light fw-bold" readonly>
                        </div>
                        <div class="col-5">
                            <label class="info-label text-white">Prescription Date</label>
                            <input type="date" name="prescription_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="d-flex gap-2 justify-content-end">
                    <button type="submit" class="action-btn"><i class="bi bi-printer"></i>Save & Print</button>
                    <button type="button" class="action-btn" onclick="$('#prescForm').submit();"><i class="bi bi-hdd"></i>Save Only</button>
                </div>
            </div>
        </div>
    </div>

    <div class="main-grid">
        <div class="column">



<!-- ... existing Rx Panel column ... -->
    
    <!-- ADD THIS NEW THIRD COLUMN AT THE END OF main-grid -->
  




            <div class="sidebar-section">
                <div class="section-header">Current Medicines <button type="button" class="btn-add-item" id="add_current">ADD</button></div>
                <div id="current_med_list">
                    <input type="text" name="prev_meds[]" class="form-control form-control-sm mb-1" placeholder="e.g. Napa 500mg...">
                </div>
            </div>

            <div class="sidebar-section">
                <div class="section-header">Symptoms (C/C) <button type="button" class="btn-add-item" id="add_cc">ADD</button></div>
                <div id="cc_list">
                    <input type="text" name="symptoms[]" class="form-control form-control-sm mb-1" placeholder="Symptoms...">
                </div>
            </div>

            <div class="sidebar-section">
    <div class="section-header">Examination (O/E) <button type="button" class="btn-add-item" id="add_oe">ADD</button></div>
    <div class="p-1">
        <div class="oe-row">
            <div class="oe-label">BP (mmHg)</div>
            <div class="oe-input-wrap"><input type="text" name="oe_bp" class="form-control form-control-sm" placeholder="120/80"></div>
        </div>
        <div class="oe-row">
            <div class="oe-label">Pulse (bpm)</div>
            <div class="oe-input-wrap"><input type="number" name="oe_pulse" class="form-control form-control-sm" placeholder="72"></div>
        </div>
        <div class="oe-row">
            <div class="oe-label">Temp (°F)</div>
            <div class="oe-input-wrap"><input type="text" name="oe_temp" class="form-control form-control-sm" placeholder="98.4"></div>
        </div>
        <div class="oe-row">
            <div class="oe-label">Anemia</div>
            <div class="oe-input-wrap">
                <select name="oe_anemia" class="form-select form-select-sm">
                    <option value="Negative">Negative</option>
                    <option value="Positive">Positive</option>
                    <option value="Mild">Mild</option>
                </select>
            </div>
        </div>
        <div class="oe-row">
            <div class="oe-label">Jaundice</div>
            <div class="oe-input-wrap">
                <select name="oe_jaundice" class="form-select form-select-sm">
                    <option value="Absent">Absent</option>
                    <option value="Present">Present</option>
                    <option value="Mild">Mild</option>
                </select>
            </div>
        </div>
        <div class="oe-row">
            <div class="oe-label">Heart/Lungs</div>
            <div class="oe-input-wrap"><input type="text" name="oe_heart" class="form-control form-control-sm" placeholder="NAD / Normal"></div>
        </div>
        <div class="oe-row">
            <div class="oe-label">Sugar</div>
            <div class="oe-input-wrap"><input type="text" name="oe_sugar" class="form-control form-control-sm" placeholder="RBS/FBS..."></div>
        </div>
        <div class="oe-row">
            <div class="oe-label">Other</div>
            <div class="oe-input-wrap"><input type="text" name="oe_other" class="form-control form-control-sm" placeholder="Edema/Etc"></div>
        </div>

        <div id="oe_list" class="mt-2"></div>
    </div>
    
            </div>

            <div class="sidebar-section">
                <div class="section-header">Advice / Tests <button type="button" class="btn-add-item" id="add_advice">ADD</button></div>
                <div id="advice_list">
                    <input type="text" name="test_name[]" class="form-control form-control-sm mb-1" placeholder="e.g. CBC, X-Ray...">
                </div>
            </div>
        </div>

        <div class="column rx-panel">

            
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rx-symbol">Rx</div>
                <div style="width: 280px;">
                    <label class="small fw-bold">QUICK TEMPLATE (DISEASE)</label>
                    <select id="disease_select" name="disease_id" class="form-select form-select-sm">
                        <option value="">-- Choose Template --</option>
                        <?php foreach($diseases as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= $d['disease_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>


<button type="button" class="btn btn-dark btn-sm rounded-pill px-3 mb-4" id="add_med_row">
                <i class="bi bi-plus-circle me-1"></i> Add New Medicine
            </button>
            <table class="table table-bordered table-sm align-middle">
                <thead class="table-primary small text-white">
                    <tr>
                        <th>Medicine Name</th>
                        <th width="230">Dose (Morning-Afternoon-Evening-Night)</th>
                        <th width="100">Duration</th>
                        <th>Remark / Instruction</th>
                        <th width="40"></th>
                    </tr>
                </thead>
                <tbody id="medicine_list"></tbody>
            </table>
            
            

            <div>
                <label class="fw-bold text-primary mb-1">FINAL ADVICE / SPECIAL NOTES</label>
                <textarea name="notes" id="final_notes" class="form-control mb-3" rows="5" placeholder="Enter general advice for the patient..."></textarea>
                
                <div class="d-flex align-items-center gap-3 bg-light p-2 border rounded" style="width: fit-content;">
                    <span class="x-small fw-bold text-secondary">FOLLOW-UP:</span>
                    <input type="number" id="follow_up_val" class="form-control form-control-sm" style="width: 70px;" placeholder="কত?">
                    <div class="d-flex gap-2 align-items-center">
                        <div class="form-check m-0">
                            <input class="form-check-input" type="radio" name="unit_choice" id="unit_day" value="দিন" checked>
                            <label class="form-check-label x-small" for="unit_day">দিন</label>
                        </div>
                        <div class="form-check m-0">
                            <input class="form-check-input" type="radio" name="unit_choice" id="unit_month" value="মাস">
                            <label class="form-check-label x-small" for="unit_month">মাস</label>
                        </div>
                    </div>
                    <span class="x-small text-muted">পর দেখা করবেন।</span>
                </div>
                <input type="hidden" name="doctor_id" value="<?= $staff['id'] ?>">
                
            </div>

        </div>
    </div>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // 1. Initialize Dropdowns
    $('#patient_search').select2({ placeholder: "-- Search Patient --", allowClear: true });
    $('#disease_select').select2({ placeholder: "-- Select Template --", allowClear: true });

    // 2. BMI Calculation
    $('.bmi-calc').on('input', function() {
        let weight = parseFloat($('#weight').val());
        let height = parseFloat($('#height').val()) / 100;
        if (weight > 0 && height > 0) {
            let bmi = (weight / (height * height)).toFixed(2);
            $('#bmi').val(bmi);
        }
    });

    // 3. Dynamic Sidebar Rows
    function appendAndFocus(listId, name, placeholder) {
        let html = `<input type="text" name="${name}" class="form-control form-control-sm mb-1" placeholder="${placeholder}">`;
        let $el = $(html);
        $(`#${listId}`).append($el);
        $el.focus();
    }

    $('#add_cc').click(() => appendAndFocus('cc_list', 'symptoms[]', 'Symptom...'));
    $('#add_oe').click(() => appendAndFocus('oe_list', 'examination[]', 'Finding...'));
    $('#add_advice').click(() => appendAndFocus('advice_list', 'test_name[]', 'Advice/Test...'));
    $('#add_current').click(() => appendAndFocus('current_med_list', 'prev_meds[]', 'Medicine...'));

    $(document).on('keydown', '.sidebar-section input', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            $(this).closest('.sidebar-section').find('.btn-add-item').click();
        }
    });

    // 4. Disease Template Loader (AJAX) - PRESERVED
    $('#disease_select').on('change', function() {
        var diseaseId = $(this).val();
        if(diseaseId) {
            $.ajax({
                url: '<?= base_url("Prescription_controll/fetch_template") ?>',
                method: 'POST',
                data: { disease_id: diseaseId },
                success: function(response) { 
                    $('#medicine_list').append(response); 
                    $('.med-select-dynamic').select2({ width: '100%' });
                    $('#disease_select').val('').trigger('change.select2');
                }
            });
        }
    });

    // 5. Add Medicine Row - PRESERVED
    $(document).ready(function() {
    
    // মেডিসিন রো অ্যাড করার ফাংশন
    function addNewMedicineRow() {
        var uniqueId = 'select_' + Math.random().toString(36).substr(2, 9);
        var html = `<tr>
            <td>
                <select name="med_id[]" class="form-select form-select-sm med-search-select" id="${uniqueId}">
                    <option value="">-- Search Medicine --</option>
                    <?php foreach($medicines as $m): ?>
                        <option value="<?= $m['id'] ?>" data-generic="<?= strtolower($m['generic_name'] ?? '') ?>">
                            <?= $m['medicine_type'] ?>. <?= $m['medicine_name'] ?> (<?= $m['medicine_strength'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td>
                <div class="d-flex gap-1 justify-content-center">
                    <input type="text" name="m[]" class="dose-input m-dose" value="0">
                    <input type="text" name="a[]" class="dose-input a-dose" value="0">
                    <input type="text" name="e[]" class="dose-input e-dose" value="0">
                    <input type="text" name="n[]" class="dose-input n-dose" value="0">
                </div>
            </td>
            <td><input type="text" name="duration[]" class="form-control form-control-sm dur-field" placeholder="Duration"></td>
            <td><input type="text" name="remark[]" class="form-control form-control-sm rem-field" placeholder="Instruction"></td>
            <td class="text-center"><span class="remove-row text-danger" style="cursor:pointer; font-size:18px;">&times;</span></td>
        </tr>`;

        $('#medicine_list').append(html);

        // Select2 ইনিশিয়ালাইজেশন
        var $newSelect = $(`#${uniqueId}`).select2({
            width: '100%',
            matcher: function(params, data) {
                if ($.trim(params.term) === '') return data;
                if (typeof data.text === 'undefined') return null;
                var term = params.term.toLowerCase();
                var text = data.text.toLowerCase();
                var generic = $(data.element).data('generic') || "";
                if (text.indexOf(term) > -1 || generic.indexOf(term) > -1) return data;
                return null;
            }
        });

        // ১. অটোমেটিক ড্রপডাউন ওপেন এবং সার্চ বক্সে ফোকাস
        $newSelect.select2('open');
        
        // Select2 এর সার্চ ফিল্ডে সরাসরি ফোকাস নিশ্চিত করা
        setTimeout(function() {
            document.querySelector('.select2-search__field').focus();
        }, 100);
    }

    // বাটন ক্লিক করলে নতুন রো আসবে
    $('#add_med_row').click(function() {
        addNewMedicineRow();
    });

    // ২. মেডিসিন সিলেক্ট করার পর অটোমেটিক নতুন রো তৈরি হওয়া
    $(document).on('select2:select', '.med-search-select', function(e) {
        // মেডিসিন সিলেক্ট করার পর সামান্য সময় নিয়ে নতুন রো অ্যাড হবে
        setTimeout(function() {
            addNewMedicineRow();
        }, 300);
    });

    // ঔষধের ডিটেইলস নিয়ে আসা (আপনার আগের AJAX কোড)
    $(document).on('change', '.med-search-select', function() {
        var medId = $(this).val();
        var row = $(this).closest('tr');
        if(medId) {
            $.ajax({
                url: '<?= base_url("Prescription_controll/get_medicine_details") ?>',
                method: 'POST',
                data: { medicine_id: medId },
                dataType: 'json',
                success: function(data) {
                    if(data) {
                        row.find('.m-dose').val(data.morning || 0);
                        row.find('.a-dose').val(data.afternoon || 0);
                        row.find('.e-dose').val(data.evening || 0);
                        row.find('.n-dose').val(data.night || 0);
                        row.find('.dur-field').val(data.duration || '');
                        row.find('.rem-field').val(data.remarks || '');
                    }
                }
            });
        }
    });

    $(document).on('click', '.remove-row', function() { $(this).closest('tr').remove(); });
});

    // 6. Get Medicine Details (AJAX) - PRESERVED
    $(document).on('change', '.med-search-select', function() {
        var medId = $(this).val();
        var row = $(this).closest('tr');
        if(medId) {
            $.ajax({
                url: '<?= base_url("Prescription_controll/get_medicine_details") ?>',
                method: 'POST',
                data: { medicine_id: medId },
                dataType: 'json',
                success: function(data) {
                    if(data) {
                        row.find('.m-dose').val(data.morning || 0);
                        row.find('.a-dose').val(data.afternoon || 0);
                        row.find('.e-dose').val(data.evening || 0);
                        row.find('.n-dose').val(data.night || 0);
                        row.find('.dur-field').val(data.duration || '');
                        row.find('.rem-field').val(data.remarks || '');
                    }
                }
            });
        }
    });

    $(document).on('click', '.remove-row', function() { $(this).closest('tr').remove(); });

    // 7. Follow-up Logic
    $('#follow_up_val').on('change', function() {
        let val = $(this).val();
        let unit = $('input[name="unit_choice"]:checked').val(); 
        let textArea = $('#final_notes');
        if (val > 0) {
            let advice = val + " " + unit + " পর দেখা করবেন।";
            let currentText = textArea.val().trim();
            textArea.val(currentText + (currentText.length > 0 ? "\n" : "") + advice);
            $(this).val('');
        }
    });
});
</script>
</body>
</html>



