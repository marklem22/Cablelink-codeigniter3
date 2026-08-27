-- Separate channel website links from the plain channel display name.
-- Safe to run more than once.
SET @has_channel_navlink := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'channels'
    AND COLUMN_NAME = 'navlink'
);
SET @add_channel_navlink_sql := IF(
  @has_channel_navlink = 0,
  'ALTER TABLE `channels` ADD COLUMN `navlink` VARCHAR(255) NOT NULL DEFAULT '''' AFTER `name`',
  'SELECT ''navlink column already exists'' AS info'
);
PREPARE add_channel_navlink_stmt FROM @add_channel_navlink_sql;
EXECUTE add_channel_navlink_stmt;
DEALLOCATE PREPARE add_channel_navlink_stmt;

-- Legacy records stored a complete anchor element in channels.name. Preserve
-- valid HTTP(S) destinations in navlink and retain only the anchor text as name.
UPDATE `channels`
SET
  `navlink` = CASE
    WHEN TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(`name`, 'href="', -1), '"', 1))
      REGEXP '^https?://[^[:space:]<>]+$'
    THEN TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(`name`, 'href="', -1), '"', 1))
    ELSE ''
  END,
  `name` = TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(`name`, '</a>', 1), '>', -1))
WHERE LOWER(`name`) LIKE '%<a %'
  AND LOWER(`name`) LIKE '%</a>%';
