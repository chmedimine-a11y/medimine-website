-- Keep portal-created appointment history linked to the authenticated patient.
ALTER TABLE `patient_appointment`
  ADD COLUMN `patient_id` int(11) NULL AFTER `id`;

ALTER TABLE `patient_appointment`
  ADD KEY `patient_appointment_patient_id` (`patient_id`);