-- Migration: link studio_capex rows to their originating studio_inventory item
-- This enables reliable update sync when an inventory item is edited.

-- 1. Add inventory_item_id column to studio_capex (nullable — manual CAPEX entries have no link)
ALTER TABLE `studio_capex`
    ADD COLUMN IF NOT EXISTS `inventory_item_id` INT NULL DEFAULT NULL COMMENT 'References studio_inventory.id when linked from inventory',
    ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP;

-- 2. Ensure monthly_roi_requirement exists (it should already, but guard against older schemas)
ALTER TABLE `studio_capex`
    ADD COLUMN IF NOT EXISTS `monthly_roi_requirement` DECIMAL(15,2) NOT NULL DEFAULT 0.00;

-- 3. Backfill monthly_roi_requirement for existing rows that have 0 value
UPDATE `studio_capex`
SET `monthly_roi_requirement` = ROUND(`cost` / `recovery_period_months`, 2)
WHERE `monthly_roi_requirement` = 0
  AND `recovery_period_months` > 0
  AND `cost` > 0;

-- 4. Optional index for lookup performance
CREATE INDEX IF NOT EXISTS `idx_capex_inventory_item`
    ON `studio_capex` (`entity_id`, `inventory_item_id`);
