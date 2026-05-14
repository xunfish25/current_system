-- Add is_active to studio_packages (default 1 = active)
ALTER TABLE `studio_packages`
    ADD COLUMN IF NOT EXISTS `is_active` TINYINT(1) NOT NULL DEFAULT 1 AFTER `add_ons`;
