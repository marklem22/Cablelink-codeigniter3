-- Normalize Payment Facilities instruction sections.
-- payment_partners remains the facility metadata table.
-- payment_partner_instructions becomes the canonical source for its three
-- editable instruction sections. The deprecated instructions LONGTEXT column
-- remains nullable for import compatibility; rollback data is kept separately.

ALTER TABLE `payment_partners`
  MODIFY `ID` int(10) unsigned NOT NULL AUTO_INCREMENT;

CREATE TABLE IF NOT EXISTS `payment_partner_instructions` (
  `ID` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `payment_partner_id` int(10) unsigned NOT NULL,
  `instruction_type` enum('otc','online','atm') NOT NULL,
  `content` longtext NOT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT 0,
  `display_order` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`ID`),
  UNIQUE KEY `uq_payment_partner_instruction_type` (`payment_partner_id`,`instruction_type`),
  KEY `idx_payment_partner_instruction_order` (`payment_partner_id`,`display_order`),
  CONSTRAINT `fk_payment_partner_instruction_partner`
    FOREIGN KEY (`payment_partner_id`) REFERENCES `payment_partners` (`ID`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
