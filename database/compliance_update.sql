CREATE TABLE IF NOT EXISTS `compliance_applications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `role_requested` ENUM('Studio_Owner', 'Supplier') NOT NULL,
    `status` ENUM('pending', 'revision', 'approved', 'rejected') DEFAULT 'pending',
    `admin_notes` TEXT,
    `documents_json` JSON NOT NULL,
    `last_updated` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);
