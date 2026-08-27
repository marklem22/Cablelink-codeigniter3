-- Cablelink CI3 Careers fix (v2)
-- This version DOES NOT use information_schema.
-- Safe for the database export provided in this chat.
--
-- Purpose:
-- - Make careers.ID auto-generated for new career records
-- - Make jobdescription.ID auto-generated when career descriptions are re-saved
--
-- Existing rows are preserved.

SET FOREIGN_KEY_CHECKS = 0;

-- Give careers.ID a unique index so it can safely become AUTO_INCREMENT.
ALTER TABLE `careers`
  ADD UNIQUE KEY `uq_careers_id_ai_fix` (`ID`);

ALTER TABLE `careers`
  MODIFY `ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

-- Give jobdescription.ID a unique index so new description rows
-- can be inserted without manually supplying an ID.
ALTER TABLE `jobdescription`
  ADD UNIQUE KEY `uq_jobdescription_id_ai_fix` (`ID`);

ALTER TABLE `jobdescription`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

SET FOREIGN_KEY_CHECKS = 1;
