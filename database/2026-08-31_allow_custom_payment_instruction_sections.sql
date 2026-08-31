-- Payment facilities can have any number of titled instruction sections.
ALTER TABLE `payment_partner_instructions`
  MODIFY `instruction_type` varchar(64) NOT NULL;

-- Remove historical placeholder-only sections. New saves reject these values.
DELETE FROM `payment_partner_instructions`
WHERE `content` = ''
   OR `content` IS NULL
   OR TRIM(`content`) IN ('<p><br></p>', '<div><br></div>', '<br>');
