<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>শিক্ষার্থী স্বাস্থ্য সুরক্ষা প্রোগ্রাম</title>
    <style>
        body {
            font-family: 'Arial', 'SolaimanLipi', sans-serif;
            background: #f2f6fb;
            margin: 0;
            padding: 0;
            height: 100vh;
            overflow: hidden;
        }
        .main-container {
            display: flex;
            flex-direction: column;
            height: 100vh;
            padding: 8px;
            box-sizing: border-box;
        }
        .content-wrapper {
            flex: 1;
            overflow: hidden;
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }
        .form-container {
            flex: 1;
            overflow-y: auto;
            padding: 12px;
            max-height: calc(100vh - 50px);
        }
        h5 {
            text-align: center;
            margin: 8px 0 12px 0;
            color: #2c3e50;
            font-size: 15px;
            line-height: 1.3;
            padding: 0 10px;
        }
        .row {
            display: flex;
            gap: 8px;
            margin-bottom: 6px;
            flex-wrap: wrap;
        }
        .col {
            flex: 1;
            min-width: 180px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 2px;
            color: #2c3e50;
            font-size: 12px;
        }
        label.required:after {
            content: " *";
            color: red;
            font-size: 11px;
        }
        input, textarea, select {
            width: 95%;
            padding: 5px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 16px;
            height: 32px;
        }
        textarea {
            min-height: 55px;
            resize: vertical;
            height: auto;
            width: 97%;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.1);
        }
        input:required, select:required, textarea:required {
            border-left: 2px solid #ff6b6b;
        }
        input:valid, select:valid, textarea:valid {
            border-left: 2px solid #51cf66;
        }
        .btn1 {
            background: #0d6efd;
            color: white;
            padding: 7px 20px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            margin: 8px auto;
            font-size: 13px;
            display: block;
            width: 200px;
        }
        .btn1:hover {
            background: #0b5ed7;
            transform: translateY(-1px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .btn1:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .message {
            padding: 7px;
            border-radius: 3px;
            margin: 4px 10px;
            display: none;
            text-align: center;
            font-size: 12px;
        }
        .success {
            background: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }
        .error {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }
        .loading {
            display: none;
            text-align: center;
            color: #0d6efd;
            margin: 4px 0;
            font-size: 12px;
        }
        .error-input {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.1) !important;
        }
        .error-message {
            color: #dc3545;
            font-size: 10px;
            margin-top: 2px;
            display: none;
            width: 95%;
        }
        
        /* Scrollbar styling */
        .form-container::-webkit-scrollbar {
            width: 5px;
        }
        .form-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 2px;
        }
        .form-container::-webkit-scrollbar-thumb {
            background: #aaa;
            border-radius: 2px;
        }
        .form-container::-webkit-scrollbar-thumb:hover {
            background: #888;
        }
        
        /* For mobile numbers - slightly wider */
        input[name="father_mobile"],
        input[name="mother_mobile"],
        input[name="guardian_mobile"] {
            width: 96%;
        }
        
        /* Adjust for smaller screens */
        @media (max-height: 768px) {
            .row {
                margin-bottom: 5px;
            }
            input, textarea, select {
                padding: 4px;
                font-size: 11.5px;
                height: 30px;
            }
            textarea {
                min-height: 45px;
            }
            .form-container {
                padding: 8px;
            }
            h5 {
                font-size: 13px;
                margin: 6px 0 8px 0;
            }
            .btn1 {
                padding: 6px 18px;
                font-size: 12px;
                width: 180px;
            }
        }
        
        /* Make form elements align nicely */
        .form-container form {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        /* Readonly input styling */
        input[readonly] {
            background-color: #f8f9fa;
            cursor: not-allowed;
            color: #6c757d;
        }
    </style>
</head>
<body>

<div class="main-container"style="margin-top: -30px;">
    <div class="content-wrapper">
        <h5>শিক্ষার্থী স্বাস্থ্য সুরক্ষা প্রোগ্রাম রেজিস্ট্রেশন ফরম</h5>
        
        <div id="message" class="message"></div>
        <div id="loading" class="loading">অপেক্ষা করুন...</div>
        
        <div class="form-container">
            <form id="studentRegistrationForm"enctype="multipart/form-data">
                <!-- First Row -->
                <div class="row">
                    <div class="col">
                        <label class="required">তারিখ</label>
                        <input type="date" name="date_entry" id="date_registration" required>
                        <div class="error-message" id="date_error"></div>
                    </div>

                     <div class="col">
                        <label>মেডিমাইন আইডি</label>
                        <input type="text" name="medimine_id" id="medimine_id" readonly placeholder="স্বয়ংক্রিয়ভাবে তৈরি হবে">
                        <div class="error-message" id="medimine_error"></div>
                    </div>
                    <div class="col">
                        <label class="required">রোগীর ধরণ</label>
                        <select name="patient_type" id="patient_type" required>
                         <!--   <option value="">ধরণ নির্বাচন করুন</option>-->
                            <option value="SHIP">SHIP</option>
                           <!-- <option value="Telemedicine">Telemedicine</option>-->
                        </select>
                        <div class="error-message" id="patient_type_error"></div>
                    </div>
                </div>

                <!-- Second Row -->
               

                <!-- Name -->
                <div class="row">
                    <div class="col">
                        <label class="required">নাম</label>
                        <input type="text" name="patient_name" required>
                        <div class="error-message" id="name_error"></div>
                    </div>
                </div>

                <!-- Father Info -->
                <div class="row">
                    <div class="col">
                        <label class="required">পিতার নাম</label>
                        <input type="text" name="father_name" required>
                        <div class="error-message" id="father_name_error"></div>
                    </div>
                    <div class="col">
                        <label class="required">পিতার মোবাইল</label>
                        <input type="text" name="father_mobile" id="father_mobile" required>
                        <div class="error-message" id="father_mobile_error"></div>
                    </div>
                </div>

                <!-- Mother Info -->
                <div class="row">
                    <div class="col">
                        <label class="required">মাতার নাম</label>
                        <input type="text" name="mother_name" required>
                        <div class="error-message" id="mother_name_error"></div>
                    </div>
                    <div class="col">
                        <label class="required">মাতার মোবাইল</label>
                        <input type="text" name="mother_mobile" id="mother_mobile" required>
                        <div class="error-message" id="mother_mobile_error"></div>
                    </div>
                </div>

                <!-- Guardian Info -->
                <div class="row">
                    <div class="col">
                        <label class="required">অভিভাবকের নাম</label>
                        <input type="text" name="guardian_name" required>
                        <div class="error-message" id="guardian_name_error"></div>
                    </div>
                    <div class="col">
                        <label class="required">অভিভাবকের মোবাইল</label>
                        <input type="text" name="guardian_mobile" id="guardian_mobile" required>
                        <div class="error-message" id="guardian_mobile_error"></div>
                    </div>
                </div>

                <!-- Institute -->
                <div class="row">
                    <div class="col">
                        <label class="required">শিক্ষা প্রতিষ্ঠানের নাম</label>
                        <select name="institute_id" id="institute_id" required>
                            <option value="">প্রতিষ্ঠান নির্বাচন করুন</option>
                            <?php
                            // Get schools from database using CodeIgniter
                            $this->db->select('id, institute, school_code');
                            $this->db->where('status', 1);
                            $this->db->order_by('institute', 'ASC');
                            $schools = $this->db->get('ship_school')->result_array();
                            
                            if (!empty($schools)) {
                                foreach ($schools as $school) {
                                    $id = $school['id'];
                                    $name = htmlspecialchars($school['institute'], ENT_QUOTES, 'UTF-8');
                                   
                                    echo "<option value='{$id}' data-name='{$name}'>{$name}{$code}</option>";
                                }
                            } else {
                                echo '<option value="" disabled>কোন প্রতিষ্ঠান পাওয়া যায়নি</option>';
                            }
                            ?>
                        </select>
                        <input type="hidden" name="institute_name" id="institute_name">
                        <div class="error-message" id="institute_error"></div>
                    </div>
                </div>

                <!-- Class, Section, Group -->
                <div class="row">
                    <div class="col">
                        <label class="required">শ্রেণি</label>
                        <select name="class" required>
                            <option value="">শ্রেণি নির্বাচন করুন</option>
                            <option value="Class 1">Class 1</option>
                            <option value="Class 2">Class 2</option>
                            <option value="Class 3">Class 3</option>
                            <option value="Class 4">Class 4</option>
                            <option value="Class 5">Class 5</option>
                            <option value="Class 6">Class 6</option>
                            <option value="Class 7">Class 7</option>
                            <option value="Class 8">Class 8</option>
                            <option value="Class 9">Class 9</option>
                            <option value="Class 10">Class 10</option>
                            <option value="Class 11">Class 11</option>
                            <option value="Class 12">Class 12</option>
                        </select>
                        <div class="error-message" id="class_error"></div>
                    </div>
                    <div class="col">
                        <label class="required">শাখা</label>
                        <select name="section" required>
                            <option value="">শাখা নির্বাচন করুন</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                        </select>
                        <div class="error-message" id="section_error"></div>
                    </div>
                    <div class="col">
                        <label class="required">বিভাগ</label>
                        <select name="group_name" required>
                            <option value="">বিভাগ নির্বাচন করুন</option>
                            <option value="Science">Science</option>
                            <option value="Commerce">Commerce</option>
                            <option value="Arts">Arts</option>
                            <option value="General">General</option>
                            <option value="Undefined">Undefined</option>
                        </select>
                        <div class="error-message" id="group_error"></div>
                    </div>
                </div>

                <!-- Roll, Student ID, Blood Group -->
                <div class="row">
                    <div class="col">
                        <label class="required">রোল নং</label>
                        <input type="number" name="roll" required>
                        <div class="error-message" id="roll_error"></div>
                    </div>
                    <div class="col">
                        <label class="required">স্টুডেন্ট আইডি</label>
                        <input type="text" name="student_id" required>
                        <div class="error-message" id="student_id_error"></div>
                    </div>
                    <div class="col">
                        <label class="required">রক্তের গ্রুপ</label>
                        <select name="blood_group" required>
                            <option value="">রক্তের গ্রুপ নির্বাচন করুন</option>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                        </select>
                        <div class="error-message" id="blood_group_error"></div>
                    </div>
                </div>

                <!-- DOB and Gender -->
                <div class="row">
                    <div class="col">
                        <label class="required">জন্ম তারিখ</label>
                        <input type="date" name="dob" id="dob" required>
                        <div class="error-message" id="dob_error"></div>
                    </div>
                    <div class="col">
                        <label class="required">লিঙ্গ</label>
                        <select name="gender" required>
                            <option value="">লিঙ্গ নির্বাচন করুন</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Others">Others</option>
                        </select>
                        <div class="error-message" id="gender_error"></div>
                    </div>
                </div>

                <!-- Addresses -->
                <div class="row">
                    <div class="col">
                        <label class="required">স্থায়ী ঠিকানা</label>
                        <textarea name="permanent_address" rows="1" required></textarea>
                        <div class="error-message" id="permanent_address_error"></div>
                    </div>
           

               
                    <div class="col">
                        <label class="required">বর্তমান ঠিকানা</label>
                        <textarea name="present_address" id="present_address" rows="1" required></textarea>
                        <div class="error-message" id="present_address_error"></div>
                    </div>
                </div>

                <div class="row">
    <div class="col">
        <label>প্রোফাইল ছবি</label>
        <input type="file" name="profile_image" id="profile_image"
               accept=".jpg,.jpeg,.png,.webp" >
        <div class="error-message" id="profile_image_error"></div>
    


                <button class="btn1" type="submit" id="submitBtn">রেজিস্ট্রেশন করুন</button>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {

    /* ================= DEFAULT DATE ================= */
    const today = new Date().toISOString().split('T')[0];
    $('#date_registration').val(today);
    $('#dob').removeAttr('max').removeAttr('min');

    /* ================= INSTITUTE NAME ================= */
    $('#institute_id').on('change', function () {
        const text = $(this).find('option:selected').text();
        const name = text.split('(কোড:')[0].trim();
        $('#institute_name').val(name || '');
    });

    /* ================= MEDIMINE ID ================= */
    function getLatestMedimineId() {
    $.ajax({url: '<?php echo base_url("admin/ship/get_latest_medimine_id"); ?>', type:'POST', dataType:'json', data:{mobileno:$('#guardian_mobile').val()},
      success:function(res){$('#medimine_id').val(res.next_id || 'AUTO');}, error:function(){$('#medimine_id').val('AUTO');}});
}
$('#guardian_mobile').on('change',getLatestMedimineId);

    getLatestMedimineId();

    /* ================= ERROR HELPERS ================= */
    function clearErrors() {
        $('.error-message').hide();
        $('input,select,textarea').removeClass('error-input');
    }

    function showError(id, msg) {
        $(id).text(msg).show();
        $(id).prev().addClass('error-input');
    }

    function showMessage(msg, type) {
        $('#message').removeClass('success error')
            .addClass(type).html(msg).show();
        setTimeout(() => $('#message').fadeOut(), 5000);
    }

    /* ================= VALIDATION ================= */
    function validateForm() {
        clearErrors();
        let ok = true;

        const mobileRegex = /^01[3-9]\d{8}$/;
        ['father_mobile','mother_mobile','guardian_mobile'].forEach(n => {
            const v = $(`input[name="${n}"]`).val().trim();
            if (!mobileRegex.test(v)) {
                showError(`#${n}_error`, 'সঠিক ১১ ডিজিটের মোবাইল দিন (01xxxxxxxxx)');
                ok = false;
            }
        });

        $('#studentRegistrationForm [required]').each(function () {
            if (!$(this).val()) {
                const e = '#' + $(this).attr('name') + '_error';
                if ($(e).length) showError(e, 'এই তথ্যটি আবশ্যক');
                ok = false;
            }
        });

        /* image validation */
        const file = $('#profile_image')[0]?.files[0];
        if (file) {
            const allow = ['image/jpeg','image/png','image/webp'];
            if (!allow.includes(file.type)) {
                showError('#profile_image_error', 'jpg, jpeg, png, webp অনুমোদিত');
                ok = false;
            }
            if (file.size > 1024 * 1024) {
                showError('#profile_image_error', 'ছবি ১MB এর বেশি হতে পারবে না');
                ok = false;
            }
        }
        return ok;
    }

    /* ================= FORM SUBMIT ================= */
    $('#studentRegistrationForm').on('submit', function (e) {
        e.preventDefault();

        if (!validateForm()) {
            showMessage('সব তথ্য সঠিকভাবে পূরণ করুন', 'error');
            return;
        }

        $('#loading').show();
        $('#message').hide();
        $('#submitBtn').prop('disabled', true);

        /* age */
        let age = 0;
        const dob = $('input[name="dob"]').val();
        if (dob) {
            const b = new Date(dob), t = new Date();
            age = t.getFullYear() - b.getFullYear();
            if (t.getMonth() < b.getMonth() || (t.getMonth() === b.getMonth() && t.getDate() < b.getDate())) age--;
        }

        /* FULL FORMDATA */
        const fd = new FormData(this);
        fd.append('age', age);
        fd.append('mobileno', $('input[name="guardian_mobile"]').val());
        fd.append('address', $('textarea[name="present_address"]').val());

        $.ajax({
            url: '<?php echo base_url("admin/ship/save_student"); ?>',
            type: 'POST',
            data: fd,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (res) {
                $('#loading').hide();
                $('#submitBtn').prop('disabled', false);

                if (res.success) {
                    showMessage(
                        'রেজিস্ট্রেশন সফল হয়েছে ✔️<br>মেডিমাইন আইডি: ' + res.medimine_id,
                        'success'
                    );
                    $('#studentRegistrationForm')[0].reset();
                    $('#date_registration').val(today);
                    $('#institute_name').val('');
                    clearErrors();
                    getLatestMedimineId();
                } else {
                    if (res.field_errors) {
                        $.each(res.field_errors, function (k, v) {
                            showError('#' + k + '_error', v);
                        });
                    }
                    showMessage(res.message || 'ত্রুটি হয়েছে', 'error');
                }
            },

            error: function () {
                $('#loading').hide();
                $('#submitBtn').prop('disabled', false);
                showMessage('সার্ভার ত্রুটি! আবার চেষ্টা করুন', 'error');
            }
        });
    });

    /* ================= LIVE ERROR REMOVE ================= */
    $('input,select,textarea').on('input change', function () {
        const n = $(this).attr('name');
        $('#' + n + '_error').hide();
        $(this).removeClass('error-input');
    });

});
</script>

</body>
</html>