-- Phase 1: PayMongo Batch Checkout Schema

-- Supplier config table for encrypted PayMongo keys
CREATE TABLE IF NOT EXISTS `supplier_configs` (
    `id`                    INT AUTO_INCREMENT PRIMARY KEY,
    `supplier_entity_id`    INT NOT NULL UNIQUE,
    `paymongo_public_key`   TEXT NULL,
    `paymongo_secret_key`   TEXT NULL COMMENT 'AES-256-CBC encrypted',
    `encryption_iv`         VARCHAR(64) NULL COMMENT 'Base64 IV for decryption',
    `gateway_enabled`       TINYINT(1) DEFAULT 0,
    `created_at`            TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`supplier_entity_id`) REFERENCES `entities`(`id`) ON DELETE CASCADE
);

-- Parent batch order per checkout session
CREATE TABLE IF NOT EXISTS `batch_orders` (
    `id`                    INT AUTO_INCREMENT PRIMARY KEY,
    `studio_id`             INT NOT NULL,
    `supplier_id`           INT NOT NULL,
    `checkout_session_id`   VARCHAR(255) NULL COMMENT 'PayMongo checkout session ID',
    `checkout_url`          TEXT NULL,
    `total_amount`          DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `vat_amount`            DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `status`                ENUM('pending','paid','failed','cancelled') DEFAULT 'pending',
    `notes`                 TEXT NULL,
    `created_at`            TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`studio_id`)   REFERENCES `entities`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`supplier_id`) REFERENCES `entities`(`id`) ON DELETE CASCADE
);

-- Individual line items per batch
CREATE TABLE IF NOT EXISTS `batch_order_items` (
    `id`                    INT AUTO_INCREMENT PRIMARY KEY,
    `batch_order_id`        INT NOT NULL,
    `recommendation_id`     INT NULL COMMENT 'NULL for direct cart purchases (non-recommendation)',
    `product_id`            INT NOT NULL COMMENT 'Reference to supplier_products for stock tracking',
    `product_name`          VARCHAR(255) NOT NULL,
    `unit_price`            DECIMAL(15,2) NOT NULL,
    `quantity`              INT NOT NULL DEFAULT 1,
    `line_total`            DECIMAL(15,2) NOT NULL,
    FOREIGN KEY (`batch_order_id`)     REFERENCES `batch_orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`recommendation_id`)  REFERENCES `product_recommendations`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`)         REFERENCES `supplier_products`(`id`) ON DELETE CASCADE
);

-- Add batch tracking columns to product_recommendations
ALTER TABLE `product_recommendations`
    ADD COLUMN IF NOT EXISTS `batch_order_id`   INT NULL DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS `updated_at`        TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP;
