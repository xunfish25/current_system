-- Post-Production Audit revision comment thread
CREATE TABLE IF NOT EXISTS `booking_audit_comments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `client_booking_id` INT NULL,
    `booking_id` INT NULL,
    `author_id` INT NOT NULL,
    `author_role` ENUM('Manager', 'Auditor') NOT NULL DEFAULT 'Manager',
    `comment_text` TEXT NOT NULL,
    `reference_image_path` VARCHAR(512) NULL,
    `reference_images` TEXT NULL,
    `status` ENUM('Pending Revision', 'Resolved') NOT NULL DEFAULT 'Pending Revision',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`client_booking_id`) REFERENCES `client_bookings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);
