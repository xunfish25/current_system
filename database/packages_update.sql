-- Migration: extend studio_packages with new fields
ALTER TABLE `studio_packages`
    ADD COLUMN IF NOT EXISTS `category`         VARCHAR(100)    NULL DEFAULT NULL AFTER `name`,
    ADD COLUMN IF NOT EXISTS `duration`         VARCHAR(100)    NULL DEFAULT NULL AFTER `price`,
    ADD COLUMN IF NOT EXISTS `pax`              INT             NULL DEFAULT NULL AFTER `duration`,
    ADD COLUMN IF NOT EXISTS `turnaround_time`  VARCHAR(100)    NULL DEFAULT NULL AFTER `pax`,
    ADD COLUMN IF NOT EXISTS `sample_images`    JSON            NULL DEFAULT NULL AFTER `turnaround_time`,
    ADD COLUMN IF NOT EXISTS `add_ons`          JSON            NULL DEFAULT NULL AFTER `inclusions`;
