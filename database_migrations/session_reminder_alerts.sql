-- Session reminder alert flags on client_bookings
ALTER TABLE `client_bookings`
    ADD COLUMN IF NOT EXISTS `alert_48h_sent` TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN IF NOT EXISTS `alert_24h_sent` TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN IF NOT EXISTS `alert_2h_sent`  TINYINT(1) NOT NULL DEFAULT 0;

CREATE INDEX IF NOT EXISTS idx_client_bookings_reminders
    ON client_bookings (shoot_date, shoot_time, status, alert_48h_sent, alert_24h_sent, alert_2h_sent);

-- Automated notification dispatch log
CREATE TABLE IF NOT EXISTS `system_notifications` (
    `id`              INT AUTO_INCREMENT PRIMARY KEY,
    `booking_id`      INT NOT NULL,
    `studio_id`       INT NOT NULL,
    `recipient_user_id` INT NULL,
    `recipient_role`  ENUM('customer','studio_admin') NOT NULL,
    `tier`            ENUM('48h','24h','2h') NOT NULL,
    `priority`        ENUM('normal','high') NOT NULL DEFAULT 'normal',
    `title`           VARCHAR(255) NOT NULL,
    `message`         TEXT NOT NULL,
    `message_html`    TEXT NULL,
    `remaining_balance` DECIMAL(10,2) NULL DEFAULT NULL,
    `is_read`         TINYINT(1) NOT NULL DEFAULT 0,
    `toast_dismissed` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at`      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_sn_recipient (recipient_user_id, is_read, created_at),
    INDEX idx_sn_studio (studio_id, created_at),
    INDEX idx_sn_booking_tier (booking_id, tier),
    INDEX idx_sn_toast (recipient_role, priority, toast_dismissed, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
