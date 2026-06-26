-- Income Statement audit log & period immutability tracking
CREATE TABLE IF NOT EXISTS `financial_statements_log` (
    `statement_id` INT AUTO_INCREMENT PRIMARY KEY,
    `entity_id` INT NOT NULL,
    `reporting_period` VARCHAR(64) NOT NULL,
    `period_start` DATE NOT NULL,
    `period_end` DATE NOT NULL,
    `gross_revenue` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `total_opex` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `net_profit` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `revenue_breakdown` JSON NULL,
    `opex_breakdown` JSON NULL,
    `status` ENUM('Approved', 'Rejected') NOT NULL,
    `manager_comments` TEXT NULL,
    `generated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `processed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_entity_processed` (`entity_id`, `processed_at` DESC),
    INDEX `idx_entity_status` (`entity_id`, `status`),
    INDEX `idx_entity_period` (`entity_id`, `period_start`, `period_end`)
);
