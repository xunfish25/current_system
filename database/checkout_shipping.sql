-- Add shipping/delivery fields to batch_orders
ALTER TABLE `batch_orders`
    ADD COLUMN IF NOT EXISTS `contact_phone`      VARCHAR(30)  NULL AFTER `notes`,
    ADD COLUMN IF NOT EXISTS `payment_method`     VARCHAR(50)  NULL AFTER `contact_phone`,
    ADD COLUMN IF NOT EXISTS `shipping_region`    VARCHAR(120) NULL AFTER `payment_method`,
    ADD COLUMN IF NOT EXISTS `shipping_province`  VARCHAR(120) NULL AFTER `shipping_region`,
    ADD COLUMN IF NOT EXISTS `shipping_city`      VARCHAR(120) NULL AFTER `shipping_province`,
    ADD COLUMN IF NOT EXISTS `shipping_barangay`  VARCHAR(120) NULL AFTER `shipping_city`,
    ADD COLUMN IF NOT EXISTS `shipping_street`    VARCHAR(255) NULL AFTER `shipping_barangay`;
