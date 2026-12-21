-- Add columns required by the patient appointment controller and views.
-- Run once against the active application database. method_appointment is
-- already present in databases that received the appointment feature update.
ALTER TABLE `patient_appointment`
  ADD COLUMN `created_by` int(11) NOT NULL DEFAULT 0 AFTER `created_at`,
  ADD COLUMN `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `created_by`,
  ADD COLUMN `updated_by` int(11) NOT NULL DEFAULT 0 AFTER `updated_at`;