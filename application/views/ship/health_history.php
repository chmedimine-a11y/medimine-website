<div class="content-wrapper" style="margin-left: 240px; padding: 40px; background-color: #f8fafc; min-height: 100vh; font-family: 'Inter', system-ui, -apple-system, sans-serif;">

    <!-- Toast Notifications -->
    <div class="toast-container position-fixed top-0 end-0 p-4" style="z-index: 1070;">
        <div id="successToast" class="toast border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 8px; background: #ffffff;">
            <div class="toast-header bg-success text-white fw-bold" style="border-radius: 8px 8px 0 0;">
                <i class="fas fa-check-circle me-2"></i>
                <span class="me-auto">Success</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="successMessage" style="color: #1e293b; font-weight: 500;"></div>
        </div>

        <div id="errorToast" class="toast border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 8px; background: #ffffff;">
            <div class="toast-header bg-danger text-white fw-bold" style="border-radius: 8px 8px 0 0;">
                <i class="fas fa-exclamation-circle me-2"></i>
                <span class="me-auto">Error</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="errorMessage" style="color: #1e293b;"></div>
        </div>
    </div>

    <div class="container" style="max-width: 920px;margin-left: -250px; margin-top: -80px;">
        <div class="row g-4">

            <!-- Upload Card -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white border-0 py-4 px-4">
                        <h5 class="mb-0 fw-bold text-dark">
                            <i class="fas fa-cloud-upload-alt text-primary me-2"></i> Upload Document
                        </h5>
                        <p class="small text-muted mb-0 mt-1">Submit medical documents for verification</p>
                    </div>

                    <div class="card-body p-4 pt-0">
                        <form id="documentForm" method="post" action="<?= base_url('Ship_documents/upload_document') ?>" enctype="multipart/form-data">

                            <!-- Medimine ID -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary small text-uppercase">Medimine ID</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-id-card text-muted"></i></span>
                                    <input type="text" name="medimine_id" id="medimine_id" class="form-control border-start-0" placeholder="Enter Medimine ID" required style="height: 46px;">
                                </div>
                                <div id="verification-status" class="mt-2 small"></div>
                            </div>

                            <!-- Document Type -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary small text-uppercase">Document Type</label>
                                <select name="document_type" class="form-select" required style="height: 46px;">
                                    <option value="" disabled selected>Select Document Type</option>
                                    <option value="Prescription">Prescription</option>
        <option value="Doctor_Consultation_Report">Doctor Consultation Report</option>
        <option value="Medical_Report">Medical Report</option>
        <option value="Follow_Up_Report">Follow-up Report</option>

        <!-- Investigation -->
        <option value="Blood_Test_Report">Blood Test Report</option>
        <option value="Urine_Test_Report">Urine Test Report</option>
        <option value="Xray_Report">X-Ray Report</option>
        <option value="Ultrasound_Report">Ultrasound Report</option>
        <option value="ECG_Report">ECG Report</option>
        <option value="Echo_Report">Echocardiography Report</option>
        <option value="CT_Scan_Report">CT Scan Report</option>
        <option value="MRI_Report">MRI Report</option>

        <!-- Certificates -->
        <option value="Medical_Certificate">Medical Certificate</option>
        <option value="Fitness_Certificate">Fitness Certificate</option>
        <option value="Health_Certificate">Health Certificate</option>
        <option value="Sick_Leave_Certificate">Sick Leave Certificate</option>
        <option value="Disability_Certificate">Disability Certificate</option>

        <!-- Immunization -->
        <option value="Vaccination_Record">Vaccination Record</option>
        <option value="Immunization_Card">Immunization Card</option>

        <!-- School / SHIP -->
        <option value="Annual_Health_Checkup">Annual Health Checkup Report</option>
        <option value="School_Health_Record">School Health Record</option>
        <option value="Student_Medical_Profile">Student Medical Profile</option>

        <!-- Emergency & Hospital -->
        <option value="Hospital_Discharge_Summary">Hospital Discharge Summary</option>
        <option value="Emergency_Treatment_Record">Emergency Treatment Record</option>
        <option value="Operation_Report">Operation / Surgery Report</option>

        <!-- Insurance -->
        <option value="SHIP_Claim_Document">SHIP Claim Document</option>
        <option value="Insurance_Approval">Insurance Approval Document</option>

        <!-- Other -->
        <option value="Other">Other Medical Document</option>
                                </select>
                            </div>

                            <!-- File Upload -->
                           <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary small text-uppercase">Date Completion</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-id-card text-muted"></i></span>
                                    <input type="date" name="date_completion" id="date_completion" class="form-control border-start-0" placeholder="Enter Medimine ID" required style="height: 46px;">
                                </div>
                                <div id="verification-status" class="mt-2 small"></div>
                            </div>

                            <!-- Notes & Comments -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary small text-uppercase">Notes & Comments</label>
                                <textarea name="description" class="form-control mb-2" rows="2" placeholder="Document description..."></textarea>
                                <textarea name="comment" class="form-control" rows="2" placeholder="Internal comment (optional)..."></textarea>
                            </div>

                             <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary small text-uppercase">Select File</label>
                                <div class="border-dashed text-center p-3 rounded-2" style="border: 2px dashed #cbd5e1; background-color: #f1f5f9;">
                                    <input type="file" name="document_file" class="form-control form-control-sm" required>
                                    <div class="text-muted small mt-1">Allowed: PDF, JPG, PNG (Max 5MB)</div>
                                </div>
                            </div>
                            <!-- Submit -->
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm rounded-2">
                                <i class="fas fa-upload me-2"></i> Upload Document
                            </button>

                        </form>
                    </div>
                </div>
            </div>

            <!-- Patient Info Panel -->
            <div class="col-lg-5">
                <div id="patientInfoCard" class="card border-0 shadow-sm rounded-3 p-4 d-none" style="background-color: #ffffff; position: sticky; top: 20px;">
                    <div class="mx-auto mb-3" style="width: 70px; height: 70px; background: #e0f2fe; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-md text-primary" style="font-size: 30px;"></i>
                    </div>
                    <h5 id="p_name" class="fw-bold text-dark">---</h5>
                    <p class="text-muted small mb-3">Verified Student Profile</p>
                    <hr class="my-3">
                    <div class="text-start">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary small">Medimine ID</span>
                            <span class="fw-bold small" id="p_id">---</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary small">Age / Gender</span>
                            <span class="fw-bold small" id="p_meta">---</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary small">Institute</span>
                            <span class="fw-bold small text-truncate" id="p_school">---</span>
                        </div>
                    </div>
                </div>

                <div id="noPatientPlaceholder" class="card border-0 bg-transparent text-center p-5 rounded-3" style="border: 2px dashed #cbd5e1;">
                    <i class="fas fa-id-badge text-light mb-3" style="font-size: 48px;"></i>
                    <p class="text-secondary small mb-0">Enter a valid Medimine ID to preview student data</p>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    .btn-primary:hover {
        background-color: #2563eb !important;
        transform: translateY(-1px);
    }
    .border-dashed {
        transition: all 0.2s ease;
    }
    .border-dashed:hover {
        border-color: #3b82f6;
        background-color: #eff6ff;
    }
</style>

<script>
$(document).ready(function () {

    // Patient Verification
    $('#medimine_id').on('blur', function () {
        let medimineId = $(this).val().trim();
        if (!medimineId) return;

        $('#verification-status').html('<span class="text-muted small"><i class="fas fa-spinner fa-spin me-1"></i> Verifying...</span>');

        $.ajax({
            url: "<?= base_url('Ship_documents/check_medimine') ?>",
            type: "POST",
            data: { medimine_id: medimineId },
            dataType: "json",
            success: function (response) {
                if (response.status === 'success') {
                    $('#p_name').text(response.data.name);
                    $('#p_id').text(medimineId);
                    $('#p_meta').text(response.data.age + ' yrs / ' + response.data.gender);
                    $('#p_school').text(response.data.institute);

                    $('#noPatientPlaceholder').addClass('d-none');
                    $('#patientInfoCard').removeClass('d-none').hide().fadeIn(300);

                    $('#verification-status').html('<span class="text-success fw-bold small"><i class="fas fa-check-circle me-1"></i> Verified</span>');

                } else {
                    $('#verification-status').html('<span class="text-danger small"><i class="fas fa-times-circle me-1"></i> Not Found</span>');
                    $('#patientInfoCard').addClass('d-none');
                    $('#noPatientPlaceholder').removeClass('d-none');
                    showToast('error', 'Medimine ID not found.');
                }
            }
        });
    });

    function showToast(type, message) {
        if (type === 'success') {
            $('#successMessage').text(message);
            new bootstrap.Toast($('#successToast')[0]).show();
        } else {
            $('#errorMessage').text(message);
            new bootstrap.Toast($('#errorToast')[0]).show();
        }
    }

    <?php if ($this->session->flashdata('success')): ?>
        showToast('success', '<?= $this->session->flashdata("success") ?>');
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        showToast('error', '<?= $this->session->flashdata("error") ?>');
    <?php endif; ?>

});
</script>
