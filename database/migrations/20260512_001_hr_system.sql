-- Medimine HR system migration
-- Run once on staging/live before deploying the HR code.

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE IF NOT EXISTS `hr_staff_profiles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `staff_id` int NOT NULL,
  `is_hr_employee` tinyint(1) NOT NULL DEFAULT '0',
  `employment_category` varchar(80) NOT NULL DEFAULT 'Regular Staff',
  `payment_type` varchar(30) NOT NULL DEFAULT 'Normal',
  `hourly_rate` decimal(12,2) NOT NULL DEFAULT '0.00',
  `doctor_payment_basis` varchar(80) DEFAULT NULL,
  `doctor_share_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `branch_name` varchar(150) DEFAULT NULL,
  `grade` varchar(50) DEFAULT NULL,
  `weekly_off` varchar(50) DEFAULT NULL,
  `duty_hours` decimal(5,2) DEFAULT NULL,
  `reporting_to` int DEFAULT NULL,
  `access_role` varchar(100) DEFAULT NULL,
  `employment_status` varchar(50) DEFAULT 'Active',
  `gross_salary` decimal(12,2) NOT NULL DEFAULT '0.00',
  `basic_salary` decimal(12,2) NOT NULL DEFAULT '0.00',
  `house_rent` decimal(12,2) NOT NULL DEFAULT '0.00',
  `medical` decimal(12,2) NOT NULL DEFAULT '0.00',
  `transport` decimal(12,2) NOT NULL DEFAULT '0.00',
  `other_allowance` decimal(12,2) NOT NULL DEFAULT '0.00',
  `remarks` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `staff_id` (`staff_id`),
  KEY `branch_name` (`branch_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE IF NOT EXISTS `hr_payroll_automation` (
  `id` int NOT NULL AUTO_INCREMENT,
  `month` date NOT NULL,
  `staff_id` int NOT NULL,
  `employee_id` varchar(200) DEFAULT NULL,
  `employee_name` varchar(255) DEFAULT NULL,
  `branch_name` varchar(150) DEFAULT NULL,
  `department_name` varchar(150) DEFAULT NULL,
  `gross_salary` decimal(12,2) NOT NULL DEFAULT '0.00',
  `basic_salary` decimal(12,2) NOT NULL DEFAULT '0.00',
  `house_rent` decimal(12,2) NOT NULL DEFAULT '0.00',
  `medical` decimal(12,2) NOT NULL DEFAULT '0.00',
  `transport` decimal(12,2) NOT NULL DEFAULT '0.00',
  `other_allowance` decimal(12,2) NOT NULL DEFAULT '0.00',
  `present_days` decimal(6,2) NOT NULL DEFAULT '0.00',
  `absent_days` decimal(6,2) NOT NULL DEFAULT '0.00',
  `lwp_days` decimal(6,2) NOT NULL DEFAULT '0.00',
  `daily_salary` decimal(12,2) NOT NULL DEFAULT '0.00',
  `deduction` decimal(12,2) NOT NULL DEFAULT '0.00',
  `bonus_incentive` decimal(12,2) NOT NULL DEFAULT '0.00',
  `net_payable` decimal(12,2) NOT NULL DEFAULT '0.00',
  `payment_status` varchar(50) NOT NULL DEFAULT 'Draft',
  `remarks` text,
  `generated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `month_staff` (`month`,`staff_id`),
  KEY `branch_name` (`branch_name`),
  KEY `payment_status` (`payment_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE IF NOT EXISTS `hr_kpi_evaluations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `month` date NOT NULL,
  `staff_id` int NOT NULL,
  `kpi_1` decimal(5,2) NOT NULL DEFAULT '0.00',
  `kpi_2` decimal(5,2) NOT NULL DEFAULT '0.00',
  `kpi_3` decimal(5,2) NOT NULL DEFAULT '0.00',
  `kpi_4` decimal(5,2) NOT NULL DEFAULT '0.00',
  `kpi_5` decimal(5,2) NOT NULL DEFAULT '0.00',
  `kpi_6` decimal(5,2) NOT NULL DEFAULT '0.00',
  `kpi_7` decimal(5,2) NOT NULL DEFAULT '0.00',
  `kpi_8` decimal(5,2) NOT NULL DEFAULT '0.00',
  `total_score` decimal(6,2) NOT NULL DEFAULT '0.00',
  `rating` varchar(50) DEFAULT NULL,
  `recommendation` varchar(255) DEFAULT NULL,
  `evaluator_id` int DEFAULT NULL,
  `remarks` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `month_staff` (`month`,`staff_id`),
  KEY `staff_id` (`staff_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE IF NOT EXISTS `hr_documents_discipline` (
  `id` int NOT NULL AUTO_INCREMENT,
  `action_date` date NOT NULL,
  `staff_id` int NOT NULL,
  `action_type` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Open',
  `due_date` date DEFAULT NULL,
  `responsible_staff_id` int DEFAULT NULL,
  `confidentiality` varchar(50) DEFAULT 'Normal',
  `file_location` varchar(255) DEFAULT NULL,
  `remarks` text,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `staff_id` (`staff_id`),
  KEY `status` (`status`),
  KEY `action_type` (`action_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE IF NOT EXISTS `hr_fingerprint_user_map` (
  `id` int NOT NULL AUTO_INCREMENT,
  `staff_id` int NOT NULL,
  `fingerprint_user_id` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `staff_id` (`staff_id`),
  UNIQUE KEY `fingerprint_user_id` (`fingerprint_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE IF NOT EXISTS `hr_fingerprint_attendance_punches` (
  `id` int NOT NULL AUTO_INCREMENT,
  `punch_uid` varchar(100) NOT NULL,
  `fingerprint_user_id` varchar(100) NOT NULL,
  `staff_id` int NOT NULL,
  `punch_date` date NOT NULL,
  `punch_time` time NOT NULL,
  `machine_status` varchar(20) DEFAULT NULL,
  `punch_index` varchar(20) DEFAULT NULL,
  `raw_data` text,
  `imported_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `punch_uid` (`punch_uid`),
  KEY `staff_date` (`staff_id`,`punch_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

SET @hr_group_id := (
  SELECT `id` FROM `permission_group`
  WHERE `short_code` = 'human_resource'
  LIMIT 1
);

INSERT INTO `permission_category`
  (`perm_group_id`, `name`, `short_code`, `enable_view`, `enable_add`, `enable_edit`, `enable_delete`)
SELECT @hr_group_id, 'HR Dashboard', 'hr_dashboard', 1, 0, 0, 0
WHERE @hr_group_id IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `permission_category` WHERE `short_code` = 'hr_dashboard');

INSERT INTO `permission_category`
  (`perm_group_id`, `name`, `short_code`, `enable_view`, `enable_add`, `enable_edit`, `enable_delete`)
SELECT @hr_group_id, 'HR KPI Evaluation', 'hr_kpi_evaluation', 1, 1, 1, 1
WHERE @hr_group_id IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `permission_category` WHERE `short_code` = 'hr_kpi_evaluation');

INSERT INTO `permission_category`
  (`perm_group_id`, `name`, `short_code`, `enable_view`, `enable_add`, `enable_edit`, `enable_delete`)
SELECT @hr_group_id, 'HR Documents Discipline', 'hr_documents_discipline', 1, 1, 1, 1
WHERE @hr_group_id IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `permission_category` WHERE `short_code` = 'hr_documents_discipline');

INSERT INTO `permission_category`
  (`perm_group_id`, `name`, `short_code`, `enable_view`, `enable_add`, `enable_edit`, `enable_delete`)
SELECT @hr_group_id, 'HR Leave Balance', 'hr_leave_balance', 1, 0, 0, 0
WHERE @hr_group_id IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `permission_category` WHERE `short_code` = 'hr_leave_balance');

INSERT INTO `permission_category`
  (`perm_group_id`, `name`, `short_code`, `enable_view`, `enable_add`, `enable_edit`, `enable_delete`)
SELECT @hr_group_id, 'HR Employee Master', 'hr_employee_master', 1, 1, 1, 0
WHERE @hr_group_id IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `permission_category` WHERE `short_code` = 'hr_employee_master');

INSERT INTO `permission_category`
  (`perm_group_id`, `name`, `short_code`, `enable_view`, `enable_add`, `enable_edit`, `enable_delete`)
SELECT @hr_group_id, 'HR Payroll Automation', 'hr_payroll_automation', 1, 1, 1, 0
WHERE @hr_group_id IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `permission_category` WHERE `short_code` = 'hr_payroll_automation');

INSERT INTO `permission_category`
  (`perm_group_id`, `name`, `short_code`, `enable_view`, `enable_add`, `enable_edit`, `enable_delete`)
SELECT @hr_group_id, 'HR Chamber Doctors', 'hr_chamber_doctors', 1, 1, 1, 0
WHERE @hr_group_id IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `permission_category` WHERE `short_code` = 'hr_chamber_doctors');

INSERT INTO `roles_permissions`
  (`role_id`, `perm_cat_id`, `can_view`, `can_add`, `can_edit`, `can_delete`)
SELECT r.`id`, pc.`id`, pc.`enable_view`, pc.`enable_add`, pc.`enable_edit`, pc.`enable_delete`
FROM `roles` r
JOIN `permission_category` pc ON pc.`short_code` IN (
  'hr_dashboard',
  'hr_kpi_evaluation',
  'hr_documents_discipline',
  'hr_leave_balance',
  'hr_employee_master',
  'hr_payroll_automation',
  'hr_chamber_doctors'
)
LEFT JOIN `roles_permissions` rp ON rp.`role_id` = r.`id` AND rp.`perm_cat_id` = pc.`id`
WHERE r.`name` IN ('Super Admin', 'HR')
  AND rp.`id` IS NULL;

UPDATE `roles_permissions` rp
JOIN `roles` r ON r.`id` = rp.`role_id`
JOIN `permission_category` pc ON pc.`id` = rp.`perm_cat_id`
SET
  rp.`can_view` = pc.`enable_view`,
  rp.`can_add` = pc.`enable_add`,
  rp.`can_edit` = pc.`enable_edit`,
  rp.`can_delete` = pc.`enable_delete`
WHERE r.`name` IN ('Super Admin', 'HR')
  AND pc.`short_code` IN (
    'hr_dashboard',
    'hr_kpi_evaluation',
    'hr_documents_discipline',
    'hr_leave_balance',
    'hr_employee_master',
    'hr_payroll_automation',
    'hr_chamber_doctors'
  );

INSERT IGNORE INTO `schema_migrations` (`version`) VALUES ('20260512_001_hr_system');

