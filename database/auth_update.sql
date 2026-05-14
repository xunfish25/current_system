ALTER TABLE `users`
DROP COLUMN `name`,
ADD COLUMN `first_name` VARCHAR(255) NOT NULL AFTER `id`,
ADD COLUMN `last_name` VARCHAR(255) NOT NULL AFTER `first_name`,
ADD COLUMN `google_id` VARCHAR(255) NULL UNIQUE AFTER `password_hash`,
ADD COLUMN `is_verified` BOOLEAN DEFAULT FALSE AFTER `is_supplier`,
ADD COLUMN `verification_token` VARCHAR(255) NULL,
ADD COLUMN `otp_code` VARCHAR(10) NULL,
ADD COLUMN `otp_expires_at` DATETIME NULL;
