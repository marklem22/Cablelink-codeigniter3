ALTER TABLE `plan_packages`
  ADD COLUMN IF NOT EXISTS `monthly_price` DECIMAL(10,2) NULL AFTER `tv_package`,
  ADD COLUMN IF NOT EXISTS `badge` VARCHAR(100) NULL AFTER `features`;

UPDATE `plan_packages` pp
INNER JOIN `packages` p ON p.`package_name`=pp.`package_key` AND p.`service_type`='cabletv'
SET pp.`monthly_price`=p.`monthly_price`, pp.`badge`=p.`badge`
WHERE pp.`service_type`='cabletv';
