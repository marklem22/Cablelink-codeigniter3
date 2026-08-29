-- Repair legacy modern-admin IDs without recreating tables or deleting rows.
-- This migration deliberately excludes packages and channelcategory: those
-- tables have duplicated parent IDs that need a semantic mapping first.

-- advisory_text has nine orphaned duplicate ID=0 rows.
SET @next_advisory_text_id := (SELECT COALESCE(MAX(`ID`), 0) FROM `advisory_text`);
UPDATE `advisory_text`
SET `ID` = (@next_advisory_text_id := @next_advisory_text_id + 1)
WHERE `ID` = 0
ORDER BY `advisory_id` ASC;

-- areas has six duplicate ID=0 rows and no child rows using area_id=0.
SET @next_area_id := (SELECT COALESCE(MAX(`ID`), 0) FROM `areas`);
UPDATE `areas`
SET `ID` = (@next_area_id := @next_area_id + 1)
WHERE `ID` = 0
ORDER BY `name` ASC;

ALTER TABLE `offices`
    ADD PRIMARY KEY (`ID`),
    MODIFY `ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 22;

ALTER TABLE `troubleshoot`
    ADD PRIMARY KEY (`ID`),
    MODIFY `ID` INT NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 4;

ALTER TABLE `application_2`
    ADD PRIMARY KEY (`ID`),
    MODIFY `ID` INT NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 166;

ALTER TABLE `faq`
    ADD PRIMARY KEY (`ID`),
    MODIFY `ID` INT NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 41;

ALTER TABLE `faq_answers`
    ADD PRIMARY KEY (`ID`),
    MODIFY `ID` INT NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 61;

ALTER TABLE `advisory`
    MODIFY `date_updated` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ADD PRIMARY KEY (`ID`),
    MODIFY `ID` INT NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 30;

ALTER TABLE `advisory_text`
    ADD PRIMARY KEY (`ID`),
    MODIFY `ID` INT NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 58;

ALTER TABLE `channels`
    ADD PRIMARY KEY (`ID`),
    MODIFY `ID` INT NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 388;

ALTER TABLE `cabletv`
    MODIFY `date_updated` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ADD PRIMARY KEY (`ID`),
    MODIFY `ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 3;

ALTER TABLE `areas`
    ADD PRIMARY KEY (`ID`),
    MODIFY `ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 28;

ALTER TABLE `newratesareas`
    ADD PRIMARY KEY (`ID`),
    MODIFY `ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 92;
