-- Repair the legacy TVC primary key without recreating or deleting TVC records.
-- Verified against the local cablelinkwebsite database on 2026-08-29:
-- 38 rows, 38 distinct IDs, no ID 0 values, highest ID 39.

ALTER TABLE `tvc`
    ADD PRIMARY KEY (`ID`),
    MODIFY `ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 40;
