-- Permission cleanup for role management.
-- Run once on staging/live so new permission controls appear in Roles & Permissions.

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

INSERT INTO `permission_group`
  (`name`, `short_code`, `is_active`, `system`, `sort_order`)
SELECT 'General Bill', 'general_bill', 1, 0, 0
WHERE NOT EXISTS (SELECT 1 FROM `permission_group` WHERE `short_code` = 'general_bill');

INSERT INTO `permission_group`
  (`name`, `short_code`, `is_active`, `system`, `sort_order`)
SELECT 'Patient Feedback', 'patient_feedback', 1, 0, 0
WHERE NOT EXISTS (SELECT 1 FROM `permission_group` WHERE `short_code` = 'patient_feedback');

SET @general_bill_group_id := (
  SELECT `id` FROM `permission_group`
  WHERE `short_code` = 'general_bill'
  LIMIT 1
);

SET @patient_feedback_group_id := (
  SELECT `id` FROM `permission_group`
  WHERE `short_code` = 'patient_feedback'
  LIMIT 1
);

UPDATE `permission_category`
SET `perm_group_id` = @general_bill_group_id,
    `name` = 'General Bill',
    `enable_view` = 1,
    `enable_add` = 1,
    `enable_edit` = 1,
    `enable_delete` = 1
WHERE `short_code` = 'generate_bill'
  AND @general_bill_group_id IS NOT NULL;

INSERT INTO `permission_category`
  (`perm_group_id`, `name`, `short_code`, `enable_view`, `enable_add`, `enable_edit`, `enable_delete`)
SELECT @general_bill_group_id, 'General Bill', 'generate_bill', 1, 1, 1, 1
WHERE @general_bill_group_id IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `permission_category` WHERE `short_code` = 'generate_bill');

INSERT INTO `permission_category`
  (`perm_group_id`, `name`, `short_code`, `enable_view`, `enable_add`, `enable_edit`, `enable_delete`)
SELECT @patient_feedback_group_id, 'Patient Feedback', 'patient_feedback', 1, 1, 1, 1
WHERE @patient_feedback_group_id IS NOT NULL
  AND NOT EXISTS (SELECT 1 FROM `permission_category` WHERE `short_code` = 'patient_feedback');

UPDATE `permission_category`
SET `perm_group_id` = @patient_feedback_group_id,
    `name` = 'Patient Feedback',
    `enable_view` = 1,
    `enable_add` = 1,
    `enable_edit` = 1,
    `enable_delete` = 1
WHERE `short_code` = 'patient_feedback'
  AND @patient_feedback_group_id IS NOT NULL;

INSERT INTO `roles_permissions`
  (`role_id`, `perm_cat_id`, `can_view`, `can_add`, `can_edit`, `can_delete`)
SELECT r.`id`, pc.`id`, pc.`enable_view`, pc.`enable_add`, pc.`enable_edit`, pc.`enable_delete`
FROM `roles` r
JOIN `permission_category` pc ON pc.`short_code` IN ('generate_bill', 'patient_feedback')
LEFT JOIN `roles_permissions` rp ON rp.`role_id` = r.`id` AND rp.`perm_cat_id` = pc.`id`
WHERE r.`name` = 'Super Admin'
  AND rp.`id` IS NULL;

INSERT INTO `schema_migrations` (`version`)
SELECT '20260603_001_permission_cleanup'
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations`
  WHERE `version` = '20260603_001_permission_cleanup'
);
