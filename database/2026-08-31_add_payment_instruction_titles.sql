-- Allow each payment facility to use its own visible instruction headings.
-- The fixed instruction_type values keep the three sections ordered consistently.
ALTER TABLE `payment_partner_instructions`
  ADD COLUMN IF NOT EXISTS `title` varchar(100) NOT NULL DEFAULT '' AFTER `instruction_type`;

UPDATE `payment_partner_instructions`
SET `title` = CASE `instruction_type`
  WHEN 'otc' THEN 'Over-the-Counter'
  WHEN 'online' THEN 'Online payment'
  WHEN 'atm' THEN 'ATM Payment'
  ELSE `title`
END
WHERE `title` = '' OR `title` IS NULL;
