-- Explicit public classification for the modern Advisories filter.
-- Existing rows are seeded from the legacy keyword classification.
SET @has_advisory_type := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'advisory'
    AND COLUMN_NAME = 'advisory_type'
);
SET @add_advisory_type_sql := IF(
  @has_advisory_type = 0,
  'ALTER TABLE `advisory` ADD COLUMN `advisory_type` VARCHAR(20) NOT NULL DEFAULT ''channel'' AFTER `s_title`',
  'SELECT ''advisory_type column already exists'' AS info'
);
PREPARE add_advisory_type_stmt FROM @add_advisory_type_sql;
-- This legacy table has a zero-date timestamp default. Temporarily relax the
-- session mode so MariaDB can retain that unchanged legacy definition while
-- adding the new column.
SET @original_sql_mode := @@SESSION.sql_mode;
SET SESSION sql_mode = '';
EXECUTE add_advisory_type_stmt;
SET SESSION sql_mode = @original_sql_mode;
DEALLOCATE PREPARE add_advisory_type_stmt;

UPDATE `advisory`
SET `advisory_type` = CASE
  WHEN LOWER(CONCAT_WS(' ', `title`, `under_title`, `s_title`)) LIKE '%outage%'
    OR LOWER(CONCAT_WS(' ', `title`, `under_title`, `s_title`)) LIKE '%service interruption%'
    OR LOWER(CONCAT_WS(' ', `title`, `under_title`, `s_title`)) LIKE '%public notice%'
    OR LOWER(CONCAT_WS(' ', `title`, `under_title`, `s_title`)) LIKE '%sun outage%'
    OR LOWER(CONCAT_WS(' ', `title`, `under_title`, `s_title`)) LIKE '%maintenance%'
    OR LOWER(CONCAT_WS(' ', `title`, `under_title`, `s_title`)) LIKE '%fiberlink@home now available%'
  THEN 'service'
  ELSE 'channel'
END;
