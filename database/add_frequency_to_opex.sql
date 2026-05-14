-- Add frequency column to finance_opex table
ALTER TABLE finance_opex ADD COLUMN frequency VARCHAR(20) NOT NULL DEFAULT 'Monthly' AFTER description;

-- Update existing records to have 'Monthly' as default frequency
UPDATE finance_opex SET frequency = 'Monthly' WHERE frequency IS NULL OR frequency = '';
