-- Run once if token_code.validity_type does not exist.
ALTER TABLE `token_code`
  ADD COLUMN `validity_type` enum('fixed_date','after_given_1_month') NOT NULL DEFAULT 'fixed_date' AFTER `validity`;
