-- Store editable office coordinates separately from legacy Google Maps links.
-- Safe to run more than once.
SET @has_office_latitude := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'offices' AND COLUMN_NAME = 'latitude'
);
SET @add_office_latitude_sql := IF(
  @has_office_latitude = 0,
  'ALTER TABLE `offices` ADD COLUMN `latitude` DECIMAL(10,7) NULL DEFAULT NULL AFTER `address`',
  'SELECT ''office latitude column already exists'' AS info'
);
PREPARE add_office_latitude_stmt FROM @add_office_latitude_sql;
EXECUTE add_office_latitude_stmt;
DEALLOCATE PREPARE add_office_latitude_stmt;

SET @has_office_longitude := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'offices' AND COLUMN_NAME = 'longitude'
);
SET @add_office_longitude_sql := IF(
  @has_office_longitude = 0,
  'ALTER TABLE `offices` ADD COLUMN `longitude` DECIMAL(10,7) NULL DEFAULT NULL AFTER `latitude`',
  'SELECT ''office longitude column already exists'' AS info'
);
PREPARE add_office_longitude_stmt FROM @add_office_longitude_sql;
EXECUTE add_office_longitude_stmt;
DEALLOCATE PREPARE add_office_longitude_stmt;
