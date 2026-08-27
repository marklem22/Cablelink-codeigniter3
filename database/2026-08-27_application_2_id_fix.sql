-- Cablelink Apply Now schema repair
-- Safe to run after backing up the database.
-- Purpose: restore the primary key/AUTO_INCREMENT metadata that may be missing
-- from legacy SQL exports of application_2.

SET @schema_name := DATABASE();

-- Add a primary key on ID only when application_2 currently has no primary key.
SET @has_primary_key := (
  SELECT COUNT(*)
  FROM information_schema.TABLE_CONSTRAINTS
  WHERE CONSTRAINT_SCHEMA = @schema_name
    AND TABLE_NAME = 'application_2'
    AND CONSTRAINT_TYPE = 'PRIMARY KEY'
);
SET @sql := IF(
  @has_primary_key = 0,
  'ALTER TABLE `application_2` ADD PRIMARY KEY (`ID`)',
  'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Restore AUTO_INCREMENT on ID if it is missing.
SET @has_auto_increment := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @schema_name
    AND TABLE_NAME = 'application_2'
    AND COLUMN_NAME = 'ID'
    AND EXTRA LIKE '%auto_increment%'
);
SET @sql := IF(
  @has_auto_increment = 0,
  'ALTER TABLE `application_2` MODIFY `ID` INT(11) NOT NULL AUTO_INCREMENT',
  'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
