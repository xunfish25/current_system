-- Client Booking Pipeline Table
-- Supports the multi-step booking form with PayMongo reservation fee
CREATE TABLE IF NOT EXISTS `client_bookings` (
    `id`                    INT AUTO_INCREMENT PRIMARY KEY,
    `studio_id`             INT NOT NULL,
    `package_id`            INT NOT NULL,
    `client_user_id`        INT NULL,                          -- NULL if guest
    `client_name`           VARCHAR(255) NOT NULL,
    `client_email`          VARCHAR(255) NOT NULL,
    `client_phone`          VARCHAR(50)  NOT NULL,
    `shoot_type`            VARCHAR(100) NOT NULL,
    `venue`                 VARCHAR(500) NOT NULL,
    `shoot_date`            DATE NOT NULL,
    `shoot_time`            TIME NOT NULL,
    `terms_agreed`          TINYINT(1) DEFAULT 0,
    `status`                ENUM('INQUIRY','CONFIRMED','IN_PROGRESS','COMPLETED','CANCELLED') DEFAULT 'INQUIRY',
    `reservation_fee`       DECIMAL(10,2) DEFAULT 1000.00,
    `payment_method`        VARCHAR(50) NULL,
    `paymongo_session_id`   VARCHAR(255) NULL,
    `paymongo_checkout_url` VARCHAR(1024) NULL,
    `payment_status`        ENUM('pending','paid','failed') DEFAULT 'pending',
    `notes`                 TEXT NULL,
    `created_at`            TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`studio_id`)  REFERENCES `entities`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`package_id`) REFERENCES `studio_packages`(`id`) ON DELETE RESTRICT
);

-- Index for faster pipeline queries
CREATE INDEX IF NOT EXISTS idx_client_bookings_studio ON client_bookings(studio_id, status);
CREATE INDEX IF NOT EXISTS idx_client_bookings_session ON client_bookings(paymongo_session_id);
