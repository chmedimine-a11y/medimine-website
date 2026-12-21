<main>
    <section class="appointment-profile-hero">
        <div class="appointment-profile-inner">
            <div class="appointment-profile-image">
                <?php if (!empty($doctor['image'])): ?><img src="<?php echo base_url('uploads/staff_images/' . rawurlencode($doctor['image'])); ?>" alt="<?php echo htmlspecialchars(trim($doctor['name'] . ' ' . $doctor['surname'])); ?> profile photo"><?php else: ?><i class="fa-solid fa-user-doctor"></i><?php endif; ?>
            </div>
            <div class="appointment-profile-copy">
                <span class="eyebrow">Selected doctor</span>
                <h1><?php echo htmlspecialchars(trim($doctor['name'] . ' ' . $doctor['surname'])); ?></h1>
                <p class="appointment-doctor-role"><?php echo htmlspecialchars($doctor['designation'] ?: 'Medical Specialist'); ?><?php if (!empty($doctor['department'])): ?> · <?php echo htmlspecialchars($doctor['department']); ?><?php endif; ?></p>
                <div class="appointment-doctor-details">
                    <?php if (!empty($doctor['department'])): ?><div><i class="fa-solid fa-building"></i><span><strong>Department</strong><?php echo htmlspecialchars($doctor['department']); ?></span></div><?php endif; ?>
                    <?php if (!empty($doctor['specialist'])): ?><div><i class="fa-solid fa-stethoscope"></i><span><strong>Specialty</strong><?php echo htmlspecialchars($doctor['specialist']); ?></span></div><?php endif; ?>
                    <?php if (!empty($doctor['qualification'])): ?><div><i class="fa-solid fa-graduation-cap"></i><span><strong>Qualification</strong><?php echo nl2br(htmlspecialchars($doctor['qualification'])); ?></span></div><?php endif; ?>
                    <?php if (!empty($doctor['work_exp'])): ?><div><i class="fa-solid fa-award"></i><span><strong>Experience</strong><?php echo htmlspecialchars($doctor['work_exp']); ?></span></div><?php endif; ?>
                    <?php if (!empty($doctor['contact_no'])): ?><div><i class="fa-solid fa-phone"></i><span><strong>Contact</strong><?php echo htmlspecialchars($doctor['contact_no']); ?></span></div><?php endif; ?>
                </div>
                <p class="appointment-doctor-note">Your request will be reviewed by our team. We will contact you to confirm the appointment time.</p>
            </div>
        </div>
    </section>
    <section class="dynamic-section appointment-section">
        <?php if ($this->session->flashdata('error')): ?><div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div><?php endif; ?>
        <?php if ($this->session->flashdata('success')): ?><div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div><?php endif; ?>
        <form class="appointment-form appointment-form-full" method="post" action="<?php echo site_url('doctors/appointment/submit'); ?>">
                <input type="hidden" name="doctor_id" value="<?php echo (int) $doctor['id']; ?>">
                <label>Patient name *<input type="text" name="patient_name" required></label>
                <label>Age *<input type="number" name="age" min="1" max="120" required></label>
                <label>Gender *<select name="gender" required><option value="">Select gender</option><option value="male">Male</option><option value="female">Female</option><option value="others">Others</option></select></label>
                <label>Phone *<input type="tel" name="phone" required></label>
                <label>Email<input type="email" name="email"></label>
                <label>Preferred date and time *<input type="datetime-local" name="date_appointment" required></label>
                <label>Symptoms or notes<textarea name="description" rows="5"></textarea></label>
                <button type="submit" class="btn-book">Submit appointment request</button>
        </form>
    </section>
</main>
