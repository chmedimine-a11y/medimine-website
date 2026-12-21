<main>
    <section class="dynamic-section appointment-section">
        <?php if ($this->session->flashdata('error')): ?><div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div><?php endif; ?>
        <?php if ($this->session->flashdata('success')): ?><div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div><?php endif; ?>
        <div class="appointment-layout">
            <div class="appointment-doctor-column">
                <div class="appointment-doctor-card">
                    <div class="appointment-doctor-image">
                        <?php if (!empty($doctor['image'])): ?><img src="<?php echo base_url('uploads/staff_images/' . rawurlencode($doctor['image'])); ?>" alt="<?php echo htmlspecialchars(trim($doctor['name'] . ' ' . $doctor['surname'])); ?> profile photo"><?php else: ?><i class="fa-solid fa-user-doctor"></i><?php endif; ?>
                    </div>
                    <span class="eyebrow">Selected doctor</span>
                    <h2><?php echo htmlspecialchars(trim($doctor['name'] . ' ' . $doctor['surname'])); ?></h2>
                    <p class="appointment-doctor-role"><?php echo htmlspecialchars($doctor['designation'] ?: 'Medical Specialist'); ?><?php if (!empty($doctor['department'])): ?> · <?php echo htmlspecialchars($doctor['department']); ?><?php endif; ?></p>
                    <div class="appointment-doctor-details">
                        <?php if (!empty($doctor['department'])): ?><div><i class="fa-solid fa-building"></i><span><strong>Department</strong><?php echo htmlspecialchars($doctor['department']); ?></span></div><?php endif; ?>
                        <?php if (!empty($doctor['specialist'])): ?><div><i class="fa-solid fa-stethoscope"></i><span><strong>Specialty</strong><?php echo htmlspecialchars($doctor['specialist']); ?></span></div><?php endif; ?>
                        <?php if (!empty($doctor['qualification'])): ?><div><i class="fa-solid fa-graduation-cap"></i><span><strong>Qualification</strong><?php echo nl2br(htmlspecialchars($doctor['qualification'])); ?></span></div><?php endif; ?>
                        <?php if (!empty($doctor['work_exp'])): ?><div><i class="fa-solid fa-award"></i><span><strong>Experience</strong><?php echo htmlspecialchars($doctor['work_exp']); ?></span></div><?php endif; ?>
                        <?php if (!empty($doctor['specialization'])): ?><div><i class="fa-solid fa-book-medical"></i><span><strong>Specialization</strong><?php echo htmlspecialchars($doctor['specialization']); ?></span></div><?php endif; ?>
                        <div><i class="fa-solid fa-phone"></i><span><strong>Contact</strong>+880 1984 600 800</span></div>
                    </div>
                </div>
                <article class="appointment-career">
                    <span class="eyebrow">Career and biography</span>
                    <h2>A career built around better patient care</h2>
                    <p><?php echo htmlspecialchars($doctor['note'] ?: 'This doctor is part of the active Medimine medical team and is available for consultation by appointment.'); ?></p>
                    <p><?php echo !empty($doctor['work_exp']) ? 'Professional experience: ' . htmlspecialchars($doctor['work_exp']) . '.' : 'Their medical career combines clinical knowledge, careful diagnosis, attentive listening, and a patient-first approach.'; ?></p>
                    <?php if (!empty($doctor['qualification'])): ?><p><strong>Education and qualifications:</strong> <?php echo nl2br(htmlspecialchars($doctor['qualification'])); ?></p><?php endif; ?>
                    <?php if (!empty($doctor['specialization'])): ?><p><strong>Clinical focus:</strong> <?php echo htmlspecialchars($doctor['specialization']); ?></p><?php endif; ?>
                    <p><strong>Practice location:</strong> Medimine Healthcare Ltd. (Arshinagar)</p>
                </article>
            </div>
            <div class="appointment-form-column">
                <span class="eyebrow">Appointment request</span>
                <h1>Book your consultation</h1>
                <p class="appointment-form-intro">Complete the form and our team will contact you to confirm the appointment time.</p>
                <?php if(!empty($selected_package)): ?><aside style="padding:18px;background:#eaf6fa;border-left:4px solid #087488;margin:18px 0"><strong><?=html_escape($selected_package['name'])?> · ৳ <?=number_format($selected_package['price'])?></strong><p style="margin:8px 0 0">This package choice will be included with your appointment request. The team will confirm the arrangements.</p></aside><?php endif; ?>
                <form class="appointment-form appointment-form-full" method="post" action="<?php echo site_url('doctors/appointment/submit'); ?>">
                    <?php echo $this->customlib->getCSRF(); ?>
                    <input type="hidden" name="appointment_csrf" value="<?=html_escape($appointment_csrf)?>">
                    <input type="hidden" name="requested_package" value="<?=html_escape($package_key)?>">
                    <input type="hidden" name="doctor_id" value="<?php echo (int) $doctor['id']; ?>">
                    <div class="appointment-form-heading">
                        <div class="appointment-form-icon"><i class="fa-solid fa-calendar-check"></i></div>
                        <div>
                            <h2>Patient information</h2>
                            <p>Tell us a little about the person attending the consultation.</p>
                        </div>
                    </div>

                    <div class="appointment-field appointment-field-wide">
                        <label for="patient_name">Patient name <span>*</span></label>
                        <input id="patient_name" type="text" name="patient_name" placeholder="Enter full name" autocomplete="name" required>
                    </div>
                    <div class="appointment-field">
                        <label for="phone">Phone <span>*</span></label>
                        <input id="phone" type="tel" name="phone" placeholder="Enter phone number" autocomplete="tel" required>
                    </div>
                    <div class="appointment-field">
                        <label for="email">Email <small>Optional</small></label>
                        <input id="email" type="email" name="email" placeholder="name@example.com" autocomplete="email">
                    </div>

                    <div class="appointment-age-field appointment-field-wide">
                        <div class="appointment-field-label">Age and gender</div>
                        <div class="age-inline-group">
                            <div class="field-item">
                                <label for="age_year">Years</label>
                                <input id="age_year" type="number" name="age_year" min="0" max="120" placeholder="0">
                            </div>
                            <div class="field-item">
                                <label for="age_month">Months</label>
                                <input id="age_month" type="number" name="age_month" min="0" max="12" placeholder="0">
                            </div>
                            <div class="field-item">
                                <label for="age_day">Days</label>
                                <input id="age_day" type="number" name="age_day" min="0" max="31" placeholder="0">
                            </div>
                            <div class="field-item gender-item">
                                <label for="gender">Gender <span>*</span></label>
                                <select id="gender" name="gender" required>
                                    <option value="">Select gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="others">Others</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="appointment-field appointment-field-wide appointment-date-field">
                        <label for="date_appointment">Preferred date and time <span>*</span></label>
                        <input id="date_appointment" type="datetime-local" name="date_appointment" min="<?=(new DateTimeImmutable('now',new DateTimeZone('Asia/Dhaka')))->format('Y-m-d\TH:i')?>" required>
                    </div>
                    <div class="appointment-field appointment-field-wide">
                        <label for="description">Symptoms or notes <small>Optional</small></label>
                        <textarea id="description" name="description" rows="4" placeholder="Share anything the doctor should know before the visit"></textarea>
                    </div>
                    <div class="appointment-form-footer">
                        <p><i class="fa-solid fa-lock"></i> Your information is kept private and used only to arrange your appointment.</p>
                        <button type="submit" class="btn-book"><i class="fa-solid fa-paper-plane"></i> Submit appointment request</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<style>
    /* Desktop: All 4 items inline in 1 row */
.age-inline-group {
    display: grid;
    grid-template-columns: repeat(3, 1fr) 2fr;
    gap: 12px;
    align-items: end;
}

.age-inline-group .field-item label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
}

.age-inline-group .field-item input,
.age-inline-group .field-item select {
    width: 100%;
}

/* Mobile View: Years/Months/Days stay in 1 row, Gender shifts below */
@media (max-width: 600px) {
    .age-inline-group {
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .age-inline-group .gender-item {
        grid-column: span 3;
    }
}

/* Keep the patient form readable on narrow tablets as well as phones. */
.appointment-doctor-column,.appointment-form-column,.appointment-field,.age-inline-group .field-item { min-width:0; }
@media (max-width:991px) {
    .appointment-layout { grid-template-columns:minmax(0,1fr); gap:28px; }
    .appointment-form { min-width:0; }
}
</style>