-- Idempotent: preserves existing appointments and portal patient links.
SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='patient_appointment' AND COLUMN_NAME='patient_id')=0,
 'ALTER TABLE patient_appointment ADD COLUMN patient_id INT(11) NULL, ADD KEY patient_appointment_patient_id (patient_id)', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='patient_appointment' AND COLUMN_NAME='service_type')=0,
 'ALTER TABLE patient_appointment ADD COLUMN service_type VARCHAR(30) NULL', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
