-- Cablelink website application reference number
-- Safe to run against the existing cablelinkwebsite database.
-- Existing application_2 rows are intentionally left with NULL references.
-- New submissions receive WEB-YYYYMMDD-##### in CodeIgniter after insert.

SET @db_name := DATABASE();

SET @has_ref_column := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'application_2'
    AND COLUMN_NAME = 'application_ref_no'
);
SET @add_ref_column_sql := IF(
  @has_ref_column = 0,
  'ALTER TABLE `application_2` ADD COLUMN `application_ref_no` VARCHAR(30) NULL AFTER `ID`',
  'SELECT ''application_ref_no column already exists'' AS info'
);
PREPARE add_ref_column_stmt FROM @add_ref_column_sql;
EXECUTE add_ref_column_stmt;
DEALLOCATE PREPARE add_ref_column_stmt;

SET @has_ref_index := (
  SELECT COUNT(*)
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'application_2'
    AND INDEX_NAME = 'uq_application_2_ref'
);
SET @add_ref_index_sql := IF(
  @has_ref_index = 0,
  'ALTER TABLE `application_2` ADD UNIQUE KEY `uq_application_2_ref` (`application_ref_no`)',
  'SELECT ''uq_application_2_ref index already exists'' AS info'
);
PREPARE add_ref_index_stmt FROM @add_ref_index_sql;
EXECUTE add_ref_index_stmt;
DEALLOCATE PREPARE add_ref_index_stmt;
