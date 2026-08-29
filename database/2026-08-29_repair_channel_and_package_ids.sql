-- Complete the modern-admin ID repair for the remaining legacy tables.
-- No records are deleted. Historical application package text is retained.

-- Give each duplicate channel category a permanent ID. The three channels
-- using the ambiguous category 0 currently appear under HAPPYI (Basic Lite),
-- so retain that public grouping explicitly.
UPDATE `channelcategory` SET `ID` = 76
WHERE `ID` = 0 AND `name` = 'CATEGORY NAME TEST' AND `Product_type` = 1;
UPDATE `channelcategory` SET `ID` = 77
WHERE `ID` = 0 AND `name` = 'HORROR' AND `Product_type` = 1;
UPDATE `channelcategory` SET `ID` = 78
WHERE `ID` = 0 AND `name` = 'TEST NAME' AND `Product_type` = 1;
UPDATE `channelcategory` SET `ID` = 79
WHERE `ID` = 0 AND `name` = 'HAPPYI' AND `Product_type` = 4;
UPDATE `channels` SET `category` = 79 WHERE `category` = 0;
-- CCM referenced deleted legacy category 44; it is a Basic 495 religious
-- channel, so retain it in the existing RELIGIOUS category (ID 36).
UPDATE `channels` SET `category` = 36
WHERE `ID` = 133 AND `category` = 44 AND `name` = 'CCM';

ALTER TABLE `channelcategory`
    ADD PRIMARY KEY (`ID`),
    MODIFY `ID` INT NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 80;

-- The legacy package ID 0 was shared by 18 distinct packages. Allocate
-- permanent IDs, then retain only verified application package references.
ALTER TABLE `application_2`
    MODIFY `package_id` INT NULL;

SET @next_package_id := (SELECT COALESCE(MAX(`ID`), 0) FROM `packages`);
UPDATE `packages`
SET `ID` = (@next_package_id := @next_package_id + 1)
WHERE `ID` = 0
ORDER BY `service_type` ASC, `package_name` ASC;

ALTER TABLE `packages`
    ADD PRIMARY KEY (`ID`),
    ADD UNIQUE KEY `uq_packages_service_package_name` (`service_type`, `package_name`),
    MODIFY `ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 29;

-- Repair exact historical matches, then mark any remaining legacy values as
-- unknown rather than attaching them to an unrelated package.
UPDATE `application_2` a
INNER JOIN `packages` p
    ON LOWER(REPLACE(REPLACE(p.`package_name`, '-', ''), '@', '')) = LOWER(REPLACE(REPLACE(a.`package`, '-', ''), '@', ''))
SET a.`package_id` = p.`ID`
WHERE a.`package_id` = 0;

UPDATE `application_2` a
LEFT JOIN `packages` p ON p.`ID` = a.`package_id`
SET a.`package_id` = NULL
WHERE a.`package_id` IS NOT NULL AND p.`ID` IS NULL;

ALTER TABLE `application_2`
    ADD KEY `idx_application_2_package_id` (`package_id`);

-- careers and jobdescription already use unique, auto-incremented ID indexes.
-- Their existing identity behavior is therefore already safe for admin writes.
