<div class="content-wrapper" style="margin-left: 240px; padding: 25px; background-color: #f4f7fa; min-height: 100vh;">

    <?php if($this->session->flashdata('message')): ?>
        <div id="success-toast" class="alert-success-custom">
            <i class="fas fa-check-circle"></i> 
            <?php echo $this->session->flashdata('message'); ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="main-card" style="position: relative; margin-left: -300px; width: 100%;">
                <div class="card-header-custom" style="background: #3399ff; color: white;">
                    <i class="fas fa-edit"></i> New Health Entry
                </div>
                <div id="student_info_mini_box" class="mini-info-box">
                        <div class="mini-header">Student Profile</div>
                        <div class="mini-content">
                            <p><strong>Name:</strong> <span id="disp_name">---</span></p>
                            <p><strong>ID:</strong> <span id="disp_medimine_id">---</span></p>
                            <p><strong>Class:</strong> <span id="disp_class">---</span> (Roll: <span id="disp_roll">---</span>)</p>
                            <p><strong>School:</strong> <span id="disp_school" class="text-truncate d-block">---</span></p>
                        </div>
                    </div>
                <div class="card-body-custom">
                    

                    <form action="<?php echo base_url('insert_data/save'); ?>" method="post" >
                        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                        <input type="hidden" name="patient_id" id="patient_id_input">

                        <div class="row">
                            <div class="col-md-7">
                                <div class="form-group custom-group">
                                    <label>Medimine ID</label>
                                    <div class="input-with-icon">
                                        <i class="fas fa-id-card"></i>
                                        <input type="text" name="medimine_id" id="medimine_id_input" class="form-control-custom" placeholder="Search ID..." required>
                                    </div>
                                    <small id="search_status"></small>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group custom-group">
                                    <label>Assessment Month</label>
                                    <select name="month" class="form-control-custom" required>
                                        <option value="">Select</option>
                                        <?php
                                        $months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
                                        foreach ($months as $m) echo "<option value='$m'>$m</option>";
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Height (cm)</label>
                                    <input type="number" name="height" class="form-control-custom" step="0.1">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Weight (kg)</label>
                                    <input type="number" name="weight" class="form-control-custom" step="0.1">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Doctor Name</label>
                                    <input type="text" name="doctor_name" class="form-control-custom" placeholder="Optional">
                                </div>
                            </div>
                        </div>

                        <div class="form-group custom-group">
                            <label>Chief Complaints (CC)</label>
                            <textarea name="cc" class="form-control-custom" rows="2" placeholder="Describe symptoms..." required></textarea>
                        </div>

                        <div class="form-group custom-group">
                            <label>Investigations</label>
                            <textarea name="investigation" class="form-control-custom" rows="2" placeholder="Lab tests/Findings..." required></textarea>
                        </div>

                        <div class="form-group custom-group">
                            <label>Treatment (Rx)</label>
                            <textarea name="treatment" class="form-control-custom" rows="2" placeholder="Prescription..." required></textarea>
                        </div>

                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Finalize & Save Record
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="main-card"style="margin-left: -250px;">
                <div class="card-header-custom" style="border-bottom: 1px solid #eeeeee; color: #333;">
                    <i class="fas fa-history"></i> Recent Activity
                </div>
                <div class="recent-list" style="max-height: 650px; overflow-y: auto; ">
                    <?php if(!empty($recent_data)): ?>
                        <?php foreach($recent_data as $row): ?>
                        <div class="recent-item">
                            <div class="recent-icon"><i class="fas fa-user-md"></i></div>
                            <div class="recent-info">
                                <strong><?php echo $row['patient_name']; ?></strong>
                                <span><?php echo $row['month']; ?> - <?php echo $row['treatment']; ?></span>
                                <small><?php echo date('d M, h:i A', strtotime($row['create_at'])); ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center p-4">No records found today.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Layout & Cards */
    .main-card { background: #ffffff; border-radius: 4px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border: 1px solid #dddddd; margin-bottom: 20px; }
    .card-header-custom { padding: 12px 20px; font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 8px; }
    .card-body-custom { padding: 20px; }

    /* Small Student Info Box (Top Right) */
    .mini-info-box {
        position: absolute; top: -2px; right: -740px; width: 220px;
        background: #fdfdfd; border: 1px solid #cccccc; border-radius: 4px;
        z-index: 10; font-size: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .mini-header { background: #39f; padding: 5px 10px; font-weight: bold; border-bottom: 1px solid #cccccc; color:white; }
    .mini-content { padding: 10px; color: #333; }
    .mini-content p { margin-bottom: 4px; line-height: 1.2; }

    /* Form Styling */
    .custom-group label { font-size: 11px; font-weight: 700; color: #666; text-transform: uppercase; margin-bottom: 5px; display: block; }
    .form-control-custom { width: 100%; padding: 8px 12px; border: 1px solid #cccccc; border-radius: 4px; font-size: 13px; }
    .form-control-custom:focus { border-color: #3399ff; outline: none; }
    .input-with-icon { position: relative; width: 60%; } /* Narrowed to avoid overlap with mini box */
    .input-with-icon i { position: absolute; left: 10px; top: 10px; color: #3399ff; }
    .input-with-icon input { padding-left: 35px; }

    /* Button - No Gradient */
    .btn-submit { background: #3399ff; color: #ffffff; border: none; padding: 12px 25px; font-weight: 600; border-radius: 4px; cursor: pointer; margin-top: 15px; }
    .btn-submit:hover { background: #2277ee; }

    /* Recent Items */
    .recent-item { display: flex; align-items: center; padding: 12px; border-bottom: 1px solid #f2f2f2; }
    .recent-icon { width: 32px; height: 32px; background: #eef6ff; color: #3399ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; flex-shrink: 0; }
    .recent-info strong { display: block; font-size: 13px; color: #333; }
    .recent-info span { display: block; font-size: 11px; color: #666; }
    .recent-info small { font-size: 10px; color: #999; }

    /* Success Message */
    .alert-success-custom { position: fixed; top: 20px; left: 50%; transform: translateX(-50%); background: #28a745; color: white; padding: 12px 25px; border-radius: 4px; z-index: 9999; animation: slideDown 0.3s; }
    @keyframes slideDown { from { top: -50px; } to { top: 20px; } }
    .fade-out { opacity: 0; transition: opacity 0.5s; }
</style>

<script>
$(document).ready(function() {
    $('#medimine_id_input').on('keyup', function() {
        var id = $(this).val();
        if (id.length > 2) {
            $.ajax({
                url: "<?php echo base_url('insert_data/fetch_student_live'); ?>",
                method: "POST",
                data: {medimine_id: id},
                dataType: "json",
                success: function(data) {
                    if (data.success) {
                        $('#disp_name').text(data.patient.patient_name);
                        $('#disp_medimine_id').text(data.patient.medimine_id);
                        $('#disp_school').text(data.patient.institute_name);
                        $('#disp_class').text(data.patient.class);
                        $('#disp_roll').text(data.patient.roll);
                        $('#patient_id_input').val(data.patient.id);
                        $('#search_status').html('<span style="color:green">✔ Found</span>');
                    } else {
                        resetInfo();
                    }
                }
            });
        } else {
            resetInfo();
        }
    });

    function resetInfo() {
        $('#disp_name, #disp_medimine_id, #disp_school, #disp_class, #disp_roll').text('---');
        $('#patient_id_input').val('');
        $('#search_status').text('');
    }

    if ($('#success-toast').length) {
        setTimeout(function() {
            $('#success-toast').addClass('fade-out');
            setTimeout(function() { $('#success-toast').remove(); }, 500);
        }, 3000);
    }
});
</script>