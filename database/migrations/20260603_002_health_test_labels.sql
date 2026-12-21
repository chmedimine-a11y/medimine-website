-- Rename survey/token labels in permission settings.
-- Internal short codes stay unchanged so existing role permissions keep working.

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

UPDATE `permission_group`
SET `name` = 'Health Awareness Test'
WHERE `short_code` = 'survey_point'
   OR `name` IN ('Survey Point', 'Survey Pont');

UPDATE `permission_category`
SET `name` = 'Health Awareness Test'
WHERE `short_code` = 'survey_point'
   OR `name` IN ('Survey Point', 'Survey Pont');

UPDATE `permission_group`
SET `name` = 'Manage Gift Slip'
WHERE `short_code` = 'token'
   OR `name` IN ('Manage Token', 'Token');

UPDATE `permission_category`
SET `name` = 'Manage Gift Slip'
WHERE `short_code` = 'token'
   OR `name` IN ('Manage Token', 'Token');

INSERT INTO `schema_migrations` (`version`)
SELECT '20260603_002_health_test_labels'
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations`
  WHERE `version` = '20260603_002_health_test_labels'
);
