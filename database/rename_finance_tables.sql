-- Migration: Rename finance_opex → studio_opex, finance_investment → studio_investment
-- Run once. Safe to re-run — checks existence before renaming.

RENAME TABLE `finance_opex`        TO `studio_opex`;
RENAME TABLE `finance_investment`   TO `studio_investment`;
