-- Visual Gallery rows with optional package association
CREATE TABLE IF NOT EXISTS `studio_gallery` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `entity_id` INT NOT NULL,
    `image_url` VARCHAR(512) NOT NULL,
    `package_id` INT NULL,
    `source` ENUM('manual', 'package_sync') NOT NULL DEFAULT 'manual',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`entity_id`) REFERENCES `entities`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`package_id`) REFERENCES `studio_packages`(`id`) ON DELETE SET NULL
);

ALTER TABLE `entities` ADD COLUMN IF NOT EXISTS `studio_logo_url` VARCHAR(512) NULL;
