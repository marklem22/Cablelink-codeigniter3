INSERT INTO `plan_packages` (`package_key`,`display_name`,`service_type`,`tv_package`,`description`,`features`,`display`,`display_order`)
SELECT p.`package_name`, p.`display_name`, 'cabletv', p.`display_name`, p.`description`, p.`features`, p.`display`, p.`display_order`
FROM `packages` p
WHERE p.`service_type`='cabletv'
ON DUPLICATE KEY UPDATE `display_name`=VALUES(`display_name`), `tv_package`=VALUES(`tv_package`), `description`=VALUES(`description`), `features`=VALUES(`features`), `display`=VALUES(`display`), `display_order`=VALUES(`display_order`);
