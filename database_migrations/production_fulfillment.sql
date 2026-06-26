-- Production & Fulfillment Module Tables

CREATE TABLE IF NOT EXISTS `booking_checklists` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `client_booking_id` INT NULL,
    `booking_id` INT NULL,
    `category` ENUM('Pre-Event Preparation', 'Equipment Check', 'Day of the Event') NOT NULL,
    `task_name` VARCHAR(255) NOT NULL,
    `is_completed` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`client_booking_id`) REFERENCES `client_bookings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `booking_gear_allocations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `client_booking_id` INT NULL,
    `booking_id` INT NULL,
    `gear_id` INT NOT NULL,
    `quantity` INT NOT NULL DEFAULT 1,
    `status` ENUM('Allocated', 'Checked Out', 'Returned') DEFAULT 'Allocated',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`client_booking_id`) REFERENCES `client_bookings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`gear_id`) REFERENCES `studio_inventory`(`id`) ON DELETE CASCADE
);

-- Alter booking_media to support production features
-- First check if columns exist before adding them (standard safe upgrade pattern)
-- In pure SQL:
ALTER TABLE `booking_media` ADD COLUMN `client_booking_id` INT NULL AFTER `booking_id`;
ALTER TABLE `booking_media` ADD COLUMN `file_name` VARCHAR(255) NULL AFTER `file_path`;
ALTER TABLE `booking_media` ADD COLUMN `file_size` BIGINT NULL AFTER `file_name`;
ALTER TABLE `booking_media` ADD COLUMN `status` VARCHAR(50) DEFAULT 'Uploaded' AFTER `stage`;
ALTER TABLE `booking_media` ADD COLUMN `is_locked` TINYINT(1) DEFAULT 0 AFTER `status`;
ALTER TABLE `booking_media` ADD FOREIGN KEY (`client_booking_id`) REFERENCES `client_bookings`(`id`) ON DELETE CASCADE;

CREATE TABLE IF NOT EXISTS `booking_fulfillments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `client_booking_id` INT NULL,
    `booking_id` INT NULL,
    `status` ENUM('Raw Uploaded', 'In Editing', 'Studio QA Audit', 'Published') DEFAULT 'Raw Uploaded',
    `editor_id` INT NULL,
    `editor_notes` TEXT NULL,
    `qa_notes` TEXT NULL,
    `raw_photos_link` VARCHAR(1024) NULL,
    `edited_photos_link` VARCHAR(1024) NULL,
    `audit_status` ENUM('Pending Review', 'Changes Required', 'Approved for Client Delivery') DEFAULT 'Pending Review',
    `audit_notes` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`client_booking_id`) REFERENCES `client_bookings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`editor_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
);

-- Safe ALTER statements for existing installations (run these if the table already exists)
-- ALTER TABLE `booking_fulfillments` ADD COLUMN IF NOT EXISTS `raw_photos_link` VARCHAR(1024) NULL;
-- ALTER TABLE `booking_fulfillments` ADD COLUMN IF NOT EXISTS `edited_photos_link` VARCHAR(1024) NULL;
-- ALTER TABLE `booking_fulfillments` ADD COLUMN IF NOT EXISTS `audit_status` ENUM('Pending Review','Changes Required','Approved for Client Delivery') DEFAULT 'Pending Review';
-- ALTER TABLE `booking_fulfillments` ADD COLUMN IF NOT EXISTS `audit_notes` TEXT NULL;
