CREATE TABLE IF NOT EXISTS `plan_packages` (
  `ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `package_key` VARCHAR(100) NOT NULL,
  `display_name` VARCHAR(120) NOT NULL,
  `service_type` ENUM('cabletv','bundle','internet') NOT NULL DEFAULT 'bundle',
  `plan_family` VARCHAR(50) NULL,
  `technology` VARCHAR(50) NULL,
  `tv_package` VARCHAR(100) NULL,
  `description` TEXT NULL,
  `features` TEXT NULL,
  `display` TINYINT(1) NOT NULL DEFAULT 1,
  `display_order` INT NOT NULL DEFAULT 0,
  `date_updated` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `uq_plan_packages_key` (`package_key`),
  KEY `idx_plan_packages_public` (`display`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `plan_package_tiers` (
  `ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `plan_package_id` INT UNSIGNED NOT NULL,
  `legacy_package_id` INT UNSIGNED NULL,
  `speed_mbps` INT NOT NULL,
  `monthly_price` DECIMAL(10,2) NOT NULL,
  `badge` VARCHAR(100) NULL,
  `display` TINYINT(1) NOT NULL DEFAULT 1,
  `display_order` INT NOT NULL DEFAULT 0,
  `date_updated` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `uq_plan_tier_legacy_package` (`legacy_package_id`),
  UNIQUE KEY `uq_plan_tier_speed` (`plan_package_id`, `speed_mbps`),
  KEY `idx_plan_tiers_public` (`plan_package_id`, `display`, `display_order`),
  CONSTRAINT `fk_plan_tiers_package` FOREIGN KEY (`plan_package_id`) REFERENCES `plan_packages` (`ID`) ON DELETE CASCADE,
  CONSTRAINT `fk_plan_tiers_legacy_package` FOREIGN KEY (`legacy_package_id`) REFERENCES `packages` (`ID`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `plan_packages` (`package_key`,`display_name`,`service_type`,`plan_family`,`technology`,`tv_package`,`description`,`features`,`display`,`display_order`)
SELECT CONCAT(p.`plan_family`, '-', p.`technology`),
       CONCAT(IF(p.`plan_family` = 'supercharged', 'Supercharged', 'Turbocharged'), ' ', IF(p.`technology` = 'fiberlink', 'FiberLink@Home', 'I-Blaze@Home')),
       'bundle', p.`plan_family`, p.`technology`,
       IF(p.`plan_family` = 'supercharged', 'Basic Plus', 'Basic Lite'),
       MAX(p.`description`), MAX(p.`features`), MAX(p.`display`), MIN(p.`display_order`)
FROM `packages` p
WHERE p.`service_type` = 'bundle' AND p.`plan_family` IN ('supercharged','turbocharged') AND p.`technology` IN ('iblaze','fiberlink')
GROUP BY p.`plan_family`, p.`technology`
ON DUPLICATE KEY UPDATE `display_name`=VALUES(`display_name`), `tv_package`=VALUES(`tv_package`), `description`=VALUES(`description`), `features`=VALUES(`features`), `display`=VALUES(`display`), `display_order`=VALUES(`display_order`);

INSERT INTO `plan_package_tiers` (`plan_package_id`,`legacy_package_id`,`speed_mbps`,`monthly_price`,`badge`,`display`,`display_order`)
SELECT pp.`ID`, p.`ID`, p.`speed_mbps`, p.`monthly_price`, p.`badge`, p.`display`, p.`display_order`
FROM `packages` p
INNER JOIN `plan_packages` pp ON pp.`package_key` = CONCAT(p.`plan_family`, '-', p.`technology`)
WHERE p.`service_type` = 'bundle' AND p.`plan_family` IN ('supercharged','turbocharged') AND p.`technology` IN ('iblaze','fiberlink')
ON DUPLICATE KEY UPDATE `speed_mbps`=VALUES(`speed_mbps`), `monthly_price`=VALUES(`monthly_price`), `badge`=VALUES(`badge`), `display`=VALUES(`display`), `display_order`=VALUES(`display_order`);
