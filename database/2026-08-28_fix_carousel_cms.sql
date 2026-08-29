-- Cablelink Carousel CMS database fix
-- Generated: 2026-08-28
-- Based on the current Cablelink carousel table and admin implementation.
--
-- Fixes:
-- 1. Converts legacy ID=0 rows to valid positive IDs.
-- 2. Makes carousel.ID a PRIMARY KEY + AUTO_INCREMENT.
-- 3. Increases image filename columns to 255 chars.
-- 4. Allows normal-length banner URLs.
-- 5. Normalizes banner target values.
-- 6. Replaces the legacy zero timestamp default with CURRENT_TIMESTAMP.
-- 7. Converts the table to utf8mb4.
-- 8. Adds an index for public carousel ordering/filtering.
--
-- Existing carousel records are preserved.
-- Import this ONCE into the Cablelink database used by CodeIgniter.

SET FOREIGN_KEY_CHECKS = 0;

-- Legacy inserts were being created with ID = 0 because ID was not AUTO_INCREMENT.
-- If more than one ID=0 row exists, give each one a unique positive ID.
SET @carousel_next_id := (SELECT COALESCE(MAX(`ID`), 0) FROM `carousel`);
UPDATE `carousel`
SET `ID` = (@carousel_next_id := @carousel_next_id + 1)
WHERE `ID` = 0;

-- Normalize values before tightening the schema.
UPDATE `carousel`
SET `banner_link_target` = '_self'
WHERE `banner_link_target` IS NULL
   OR `banner_link_target` NOT IN ('_blank', '_self');

UPDATE `carousel`
SET `date_updated` = CURRENT_TIMESTAMP
WHERE `date_updated` = '0000-00-00 00:00:00'
   OR `date_updated` IS NULL;

-- The supplied database has no primary key on carousel.ID.
ALTER TABLE `carousel`
  ADD PRIMARY KEY (`ID`);

-- Modernize the columns used by the CMS.
ALTER TABLE `carousel`
  MODIFY `ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  MODIFY `img_name_bg` varchar(255) NOT NULL,
  MODIFY `img_name_sm` varchar(255) NOT NULL DEFAULT '',
  MODIFY `banner_link` text NOT NULL,
  MODIFY `banner_link_target` enum('_blank','_self') NOT NULL DEFAULT '_self',
  MODIFY `display` tinyint(1) NOT NULL DEFAULT 0,
  MODIFY `display_order` int(11) UNSIGNED NOT NULL DEFAULT 0,
  MODIFY `date_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

ALTER TABLE `carousel`
  CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE `carousel`
  ADD INDEX `idx_carousel_public_order` (`display`, `display_order`);

SET FOREIGN_KEY_CHECKS = 1;
