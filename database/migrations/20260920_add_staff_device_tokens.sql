CREATE TABLE IF NOT EXISTS `staff_device_tokens` (
  `staff_id` int NOT NULL,
  `token` varchar(512) NOT NULL,
  `platform` varchar(20) NOT NULL DEFAULT 'android',
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`staff_id`, `token`),
  KEY `idx_staff_device_token` (`staff_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;