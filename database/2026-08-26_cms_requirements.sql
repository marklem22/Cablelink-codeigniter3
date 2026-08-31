-- Cablelink modern CMS requirements migration
-- Generated for the 2026-08-26 prototype. Run once after backing up the database.
SET NAMES utf8mb4;


ALTER TABLE `packages`
  ADD COLUMN IF NOT EXISTS `display_name` VARCHAR(120) NULL AFTER `package_name`,
  ADD COLUMN IF NOT EXISTS `plan_family` VARCHAR(50) NULL AFTER `service_type`,
  ADD COLUMN IF NOT EXISTS `technology` VARCHAR(50) NULL AFTER `plan_family`,
  ADD COLUMN IF NOT EXISTS `speed_mbps` INT NULL AFTER `technology`,
  ADD COLUMN IF NOT EXISTS `monthly_price` DECIMAL(10,2) NULL AFTER `speed_mbps`,
  ADD COLUMN IF NOT EXISTS `tv_package` VARCHAR(100) NULL AFTER `monthly_price`,
  ADD COLUMN IF NOT EXISTS `description` TEXT NULL AFTER `tv_package`,
  ADD COLUMN IF NOT EXISTS `features` TEXT NULL AFTER `description`,
  ADD COLUMN IF NOT EXISTS `badge` VARCHAR(100) NULL AFTER `features`,
  ADD COLUMN IF NOT EXISTS `display` TINYINT(1) NOT NULL DEFAULT 1 AFTER `badge`,
  ADD COLUMN IF NOT EXISTS `display_order` INT NOT NULL DEFAULT 0 AFTER `display`;


ALTER TABLE `areas`
  ADD COLUMN IF NOT EXISTS `region_name` VARCHAR(100) NULL AFTER `name`,
  ADD COLUMN IF NOT EXISTS `iblaze_available` TINYINT(1) NOT NULL DEFAULT 1 AFTER `type_of_new_rate`,
  ADD COLUMN IF NOT EXISTS `fiberlink_available` TINYINT(1) NOT NULL DEFAULT 0 AFTER `iblaze_available`,
  ADD COLUMN IF NOT EXISTS `latitude` DECIMAL(10,7) NULL AFTER `fiberlink_available`,
  ADD COLUMN IF NOT EXISTS `longitude` DECIMAL(10,7) NULL AFTER `latitude`,
  ADD COLUMN IF NOT EXISTS `coverage_radius` INT UNSIGNED NOT NULL DEFAULT 4500 AFTER `longitude`,
  ADD COLUMN IF NOT EXISTS `display` TINYINT(1) NOT NULL DEFAULT 1 AFTER `coverage_radius`,
  ADD COLUMN IF NOT EXISTS `display_order` INT NOT NULL DEFAULT 0 AFTER `display`;


ALTER TABLE `application_2`
  ADD COLUMN IF NOT EXISTS `application_ref_no` VARCHAR(30) NULL AFTER `ID`,
  ADD COLUMN IF NOT EXISTS `valid_id_file` VARCHAR(255) NULL AFTER `application_ref_no`,
  ADD COLUMN IF NOT EXISTS `proof_of_billing_file` VARCHAR(255) NULL AFTER `valid_id_file`,
  MODIFY COLUMN `birth_date` DATE NULL,
  MODIFY COLUMN `status` VARCHAR(50) NOT NULL DEFAULT 'New',
  ADD UNIQUE INDEX IF NOT EXISTS `uq_application_2_ref` (`application_ref_no`);


CREATE TABLE IF NOT EXISTS `payment_partners` (
  `ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(150) NOT NULL,
  `category` VARCHAR(50) NOT NULL DEFAULT 'payment-center',
  `logo` VARCHAR(255) NOT NULL DEFAULT '',
  `instructions` LONGTEXT NULL,
  `url` VARCHAR(500) NOT NULL DEFAULT '',
  `display` TINYINT(1) NOT NULL DEFAULT 1,
  `display_order` INT NOT NULL DEFAULT 0,
  `date_updated` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`), UNIQUE KEY `uq_payment_partner_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE IF NOT EXISTS `cms_pages` (
  `ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_key` VARCHAR(100) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `content` LONGTEXT NULL,
  `display` TINYINT(1) NOT NULL DEFAULT 1,
  `date_updated` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`), UNIQUE KEY `uq_cms_page_key` (`page_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'supercharged-iblaze-20','I-Blaze@Home 20 Mbps','bundle','supercharged','iblaze',20,588.00,'Basic Plus','DOCSIS cable internet bundled with Basic Plus.','DOCSIS Technology
126 Live TV Channels
No Hidden Fees
24/7 Support
Free Installation','',1,1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='supercharged-iblaze-20' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'supercharged-iblaze-30','I-Blaze@Home 30 Mbps','bundle','supercharged','iblaze',30,888.00,'Basic Plus','DOCSIS cable internet bundled with Basic Plus.','DOCSIS Technology
126 Live TV Channels
No Hidden Fees
24/7 Support
Free Installation','',1,2 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='supercharged-iblaze-30' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'supercharged-iblaze-35','I-Blaze@Home 35 Mbps','bundle','supercharged','iblaze',35,999.00,'Basic Plus','DOCSIS cable internet bundled with Basic Plus.','DOCSIS Technology
126 Live TV Channels
No Hidden Fees
24/7 Support
Free Installation','',1,3 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='supercharged-iblaze-35' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'supercharged-iblaze-50','I-Blaze@Home 50 Mbps','bundle','supercharged','iblaze',50,1088.00,'Basic Plus','DOCSIS cable internet bundled with Basic Plus.','DOCSIS Technology
126 Live TV Channels
No Hidden Fees
24/7 Support
Free Installation','',1,4 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='supercharged-iblaze-50' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'supercharged-iblaze-88','I-Blaze@Home 88 Mbps','bundle','supercharged','iblaze',88,1388.00,'Basic Plus','DOCSIS cable internet bundled with Basic Plus.','DOCSIS Technology
126 Live TV Channels
No Hidden Fees
24/7 Support
Free Installation','',1,5 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='supercharged-iblaze-88' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'supercharged-iblaze-120','I-Blaze@Home 120 Mbps','bundle','supercharged','iblaze',120,1699.00,'Basic Plus','DOCSIS cable internet bundled with Basic Plus.','DOCSIS Technology
126 Live TV Channels
No Hidden Fees
24/7 Support
Free Installation','',1,6 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='supercharged-iblaze-120' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'turbocharged-iblaze-30','I-Blaze@Home 30 Mbps','bundle','turbocharged','iblaze',30,599.00,'Basic Lite','Budget-friendly DOCSIS internet bundled with Basic Lite.','DOCSIS Technology
53 Live TV Channels
Budget-Friendly
No Contracts
Free Installation','',1,7 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='turbocharged-iblaze-30' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'turbocharged-iblaze-50','I-Blaze@Home 50 Mbps','bundle','turbocharged','iblaze',50,999.00,'Basic Lite','Budget-friendly DOCSIS internet bundled with Basic Lite.','DOCSIS Technology
53 Live TV Channels
Budget-Friendly
No Contracts
Free Installation','',1,8 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='turbocharged-iblaze-50' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'turbocharged-iblaze-100','I-Blaze@Home 100 Mbps','bundle','turbocharged','iblaze',100,1499.00,'Basic Lite','Budget-friendly DOCSIS internet bundled with Basic Lite.','DOCSIS Technology
53 Live TV Channels
Budget-Friendly
No Contracts
Free Installation','',1,9 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='turbocharged-iblaze-100' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'supercharged-fiberlink-50','FiberLink@Home 50 Mbps','bundle','supercharged','fiberlink',50,888.00,'Basic Plus','Dedicated FTTH fiber bundled with Basic Plus.','Dedicated Fiber Line
126 Live TV Channels
Free Router Included
Priority Support
Free Installation','Most Popular',1,10 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='supercharged-fiberlink-50' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'supercharged-fiberlink-75','FiberLink@Home 75 Mbps','bundle','supercharged','fiberlink',75,999.00,'Basic Plus','Dedicated FTTH fiber bundled with Basic Plus.','Dedicated Fiber Line
126 Live TV Channels
Free Router Included
Priority Support
Free Installation','',1,11 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='supercharged-fiberlink-75' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'supercharged-fiberlink-88','FiberLink@Home 88 Mbps','bundle','supercharged','fiberlink',88,1088.00,'Basic Plus','Dedicated FTTH fiber bundled with Basic Plus.','Dedicated Fiber Line
126 Live TV Channels
Free Router Included
Priority Support
Free Installation','',1,12 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='supercharged-fiberlink-88' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'supercharged-fiberlink-188','FiberLink@Home 188 Mbps','bundle','supercharged','fiberlink',188,1388.00,'Basic Plus','Dedicated FTTH fiber bundled with Basic Plus.','Dedicated Fiber Line
126 Live TV Channels
Free Router Included
Priority Support
Free Installation','',1,13 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='supercharged-fiberlink-188' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'supercharged-fiberlink-300','FiberLink@Home 300 Mbps','bundle','supercharged','fiberlink',300,1699.00,'Basic Plus','Dedicated FTTH fiber bundled with Basic Plus.','Dedicated Fiber Line
126 Live TV Channels
Free Router Included
Priority Support
Free Installation','',1,14 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='supercharged-fiberlink-300' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'turbocharged-fiberlink-50','FiberLink@Home 50 Mbps','bundle','turbocharged','fiberlink',50,599.00,'Basic Lite','Gigabit-ready FTTH fiber bundled with Basic Lite.','Dedicated Fiber Line
53 Live TV Channels
Gigabit-Ready Line
Budget-Friendly
Free Installation','Best Value',1,15 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='turbocharged-fiberlink-50' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'turbocharged-fiberlink-200','FiberLink@Home 200 Mbps','bundle','turbocharged','fiberlink',200,999.00,'Basic Lite','Gigabit-ready FTTH fiber bundled with Basic Lite.','Dedicated Fiber Line
53 Live TV Channels
Gigabit-Ready Line
Budget-Friendly
Free Installation','',1,16 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='turbocharged-fiberlink-200' LIMIT 1);

INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`plan_family`,`technology`,`speed_mbps`,`monthly_price`,`tv_package`,`description`,`features`,`badge`,`display`,`display_order`)
SELECT 'turbocharged-fiberlink-300','FiberLink@Home 300 Mbps','bundle','turbocharged','fiberlink',300,1299.00,'Basic Lite','Gigabit-ready FTTH fiber bundled with Basic Lite.','Dedicated Fiber Line
53 Live TV Channels
Gigabit-Ready Line
Budget-Friendly
Free Installation','',1,17 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='turbocharged-fiberlink-300' LIMIT 1);


-- Cable TV package CMS metadata. Preserve the existing Basic 495 / Basic Plus IDs and add Basic Lite if missing.
UPDATE `packages` SET `display_name`='Basic 495', `monthly_price`=495.00, `display`=1, `display_order`=101 WHERE `package_name`='basic495' AND `service_type`='cabletv';
UPDATE `packages` SET `display_name`='Basic Plus', `display`=1, `display_order`=103 WHERE `package_name`='basicplus' AND `service_type`='cabletv';
INSERT INTO `packages` (`package_name`,`display_name`,`service_type`,`monthly_price`,`display`,`display_order`)
SELECT 'basic-lite','Basic Lite','cabletv',NULL,1,102 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `packages` WHERE `package_name`='basic-lite' AND `service_type`='cabletv' LIMIT 1);


INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('Bayad Center','bayad','payment-center','remittance/bayad.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="heading" role="tab">
<h5 aria-controls="otcbayad" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcbayad">
                                Over-the-counter
                            </h5>
</div>
</div>
<div aria-labelledby="heading" class="panel-collapse collapse in" id="otcbayad" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Subscriber/s should bring their Service Invoice   or ask the teller for " BILLS PAYMENT FORM" then indicate the required details such as ( Account number, Account name, and amount to be paid.</li>
<li>Review all the details.</li>
<li>Subscriber/s can settle the balance through CASH or DATED CHEQUE.</li>
<li>Wait for the validation on your invoice or Bills payment form.</li>
<li>Check if validated details are all correct before leaving the counter.</li>
</ol>
</div>
</div>
</div>
</div>
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="heading" role="tab">
<h5 aria-controls="opbayad" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#opbayad">
                                Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="heading" class="panel-collapse collapse in" id="opbayad" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here''s how to pay your Cablelink bill thru BDO: </strong><br /><br /> -->
<ol>
<li>Go to Bayad Online: <a href="https://www.online.bayad.com" rel="noopener noreferrer" target="_blank">https://www.online.bayad.com</a></li>
<li>Log in to your Bayad Online account.</li>
<li>On the ''BILLS PAYMENT'' section, click ''Cable/Internet'' then "CABLELINK".</li>
<li>Fill out the required details and then review before payment. Tip: Enable the SAVE BILLER feature for your next payment.</li>
<li>Wait for your payment confirmation receipt and you''re done!.</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,1) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('BDO','bdo','bank','remittance/bdo.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otc" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otc">
                                Over-the-counter
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otc" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Subscriber must fill “Bills Payment Form” and “Cablelink” as the Company name</li>
<li>Indicate also the account number and account name for correct posting</li>
</ol>
</div>
</div>
</div>
</div>
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="op" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#op">
                                Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="op" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<strong>Here''s how to pay your Cablelink bill thru BDO: </strong><br/><br/>
<ol>
<li>Log in to your <strong>BDO Online Banking Account</strong> at <a href="https://online.bdo.com.ph" rel="noopener noreferrer" target="_blank">https://online.bdo.com.ph</a></li>
<li>Fill out the Enrollment Details and Submit. Once enrolled, go to Pay Bills and Reload &gt; Bills Payment &gt; Pay Bills</li>
</ol>
</div>
</div>
</div>
</div>
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="atmp" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#atmp">
                                ATM Payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="atmp" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Select the Bills Payment Button</li>
<li>Select the type of account that will be used to pay</li>
<li>Enter the amount to be paid</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,2) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('ECPay','ecpay','payment-center','remittance/ECPay.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcecpay" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcecpay">
                                Over-the-counter
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcecpay" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Subscriber/s should bring their Service Invoice   or ask the teller for " BILLS PAYMENT FORM" then indicate the required details such as Account number, Account name, and amount to be paid.</li>
<li>Review all the details.</li>
<li>Subscriber/s can settle the balance through CASH</li>
<li>Wait for the validation on your invoice or Bills payment form.</li>
</ol>
</div>
</div>
</div>
</div>
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="opecpay" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#opecpay">
                                Over kiosk machine
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="opecpay" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here''s how to pay your Cablelink bill thru BDO: </strong><br /><br /> -->
<ol>
<li>In any ecpay kiosk machine. Select “Bills Payment” and display All Billers</li>
<li>Click “Cable and Internet”</li>
<li>Enter the account number and amount to be paid</li>
<li>Hand over your kiosk payment slip and cash (no checks please) to the cashier</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,3) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('7-Eleven','seven-eleven','payment-center','remittance/7-Eleven.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otc711" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otc711">
                               Over kiosk machine:
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otc711" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Go to any 7-11 branch and look for the Cliqq touch-screen payment kiosk. Select “Bills Payment” and display All Billers</li>
<li>Click “Cable and Internet”</li>
<li>Click “Cablelink”</li>
<li>Enter the account number and amount to be paid</li>
<li>Hand over your kiosk payment slip and cash (no checks please) to the cashier</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,4) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('TouchPay','touchpay','payment-center','remittance/TouchPay.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otctouchpay" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otctouchpay">
                               Over kiosk machine:
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otctouchpay" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Look for Touchpay kiosk, at the screen, select “bills payment” and display All Billers</li>
<li>Click Cable and Internet</li>
<li>Click Cablelink</li>
<li>Enter the account number and amount to be paid</li>
<li>Disclaimer will appear on the screen, read and click “Continue if you agree”</li>
<li>Insert cash</li>
<li>Wait for the receipt for confirmation</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,5) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('EastWest Bank','eastwest','bank','remittance/eastwest.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otceastwest" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otceastwest">
                                Over-the-Counter:
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otceastwest" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Subscriber must fill “Bills Payment Form” and “Cablelink” as the Company name</li>
<li>Indicate also the account number and account name for correct posting</li>
</ol>
</div>
</div>
</div>
</div>
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="opeastwest" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#opeastwest">
                                Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="opeastwest" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here''s how to pay your Cablelink bill thru BDO: </strong><br /><br /> -->
<ol>
<li>Simply register your Eastwest Deposit Account in <a href="https://www.eastwestbanker.com" rel="noopener noreferrer" target="_blank">https://www.eastwestbanker.com</a></li>
<li>Log in and choose Cablelink from the enrolled list of Biller, enter the amount then “Confirm”</li>
</ol>
</div>
</div>
</div>
</div>
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="atmpeastwest" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#atmpeastwest">
                                ATM Payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="atmpeastwest" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!--<strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br />-->
<ol>
<li>Select the Bills Payment Button</li>
<li>Select the type of account that will be used to pay</li>
<li>Enter the amount to be paid</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,6) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('BPI','bpi','bank','remittance/bpi.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcBPI" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcBPI">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcBPI" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Must enroll first their BPI account in BPI Online Banking</li>
<li>Enroll the company / biller in BPI Online Banking for bills payment</li>
<li>Pay your bills online with BPI Online Banking</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,7) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('RCBC','rcbc','bank','remittance/RCBC Blue-01.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcRCBC" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcRCBC">
                                Over-the-Counter:
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcRCBC" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Subscriber must fill “Bills Payment Form” and “Cablelink” as the Company name</li>
<li>Indicate also the account number and account name for correct posting</li>
</ol>
</div>
</div>
</div>
</div>
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="opRCBC" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#opRCBC">
                                Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="opRCBC" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here''s how to pay your Cablelink bill thru BDO: </strong><br /><br /> -->
<ol>
<li>Go to <a href="https://www.rcbconlinebanking.com" rel="noopener noreferrer" target="_blank">https://www.rcbconlinebanking.com</a> or use your RCBC Mobile App</li>
<li>Type your User ID &amp; Password, click log-in and enter OTP</li>
<li>Go to “ Pay Bills “ Menu</li>
<li>Select List of Billers, Choose “ CABLELINK”</li>
<li>Input required information and enter the amount to be paid, then click “SUBMIT” button.</li>
<li>Then Proceed to Payment and Input OTP.</li>
<li>Wait for RCBC confirmation on payment via SMS/Email.</li>
</ol>
</div>
</div>
</div>
</div>
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="atmpRCBC" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#atmpRCBC">
                                ATM Payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="atmpRCBC" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Select the Bills Payment Button</li>
<li>Select the type of account that will be used to pay</li>
<li>Enter the amount to be paid</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,8) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('BancNet','bancnet','bank','remittance/Bancnet.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcbancnet" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcbancnet">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcbancnet" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Log on to <a href="https://www.bancnetonline.com" rel="noopener noreferrer" target="_blank">https://www.bancnetonline.com</a></li>
<li>On the homepage, click on your bank</li>
<li>Read the agreement in using Bancnet Online and Click the “I Agree” button if you agree with the Terms and Conditions</li>
<li>Click on “Payment”</li>
<li>Fill out the required fields:</li>
<li>Enter your ATM PIN on the onscreen keypad</li>
<li>Click the Submit Button</li>
<li>Details of your transaction will prompt on screen, once verified that they are all correct, click “OK”</li>
<li>You may print the screen that shows your transaction details as your transaction receipt or click “Close” to conclude the transaction</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,9) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('Any Visa, MasterCard, AMEX and JCB','cards','payment-center','remittance/visa-master.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otccards" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otccards">
                               Any Visa, MasterCard, AMEX and JCB
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otccards" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<strong>Two ways to settle:</strong><br/><br/>
<ol>
<li>Over-the-Counter - Credit Card payment is accepted at selected Cablelink offices.
                                            ( Parañaque, Las Piñas, Muntinlupa, Pateros and Imus)
                                        </li>
<li>Auto Debit Arrangement - Subscribers may enroll at any Cable Link satellite office or fill out the application form provided above.</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,10) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('Asia United Bank','aub','bank','remittance/aub.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcaub" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcaub">
                                Over-the-Counter:
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcaub" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Subscriber must fill “Bills Payment Form” and “Cablelink” as the Company name</li>
<li>Indicate also the account number and account name for correct posting</li>
</ol>
</div>
</div>
</div>
</div>
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="opaub" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#opaub">
                                Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="opaub" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here''s how to pay your Cablelink bill thru BDO: </strong><br /><br /> -->
<ol>
<li>Log on to <a href="https://www.aub.com.ph" rel="noopener noreferrer" target="_blank">https://www.aub.com.ph</a> enter your user name and and password</li>
<li>Under the transaction menu, click “Bills Payment”</li>
<li>Choose the AUB account from which the payment will come from</li>
<li>Under the biller institution/Merchant, choose “Cablelink and Holdings Corp"</li>
<li>Enter your account information and amount. Click “Pay” to confirm payment</li>
</ol>
<p>Note: You should receive a confirmation email from AUB if payment is successful </p>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,11) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('GCash','gcash','e-wallet','remittance/gcash.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcgcash" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcgcash">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcgcash" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>From the Gcash dashboard. Tap “Pay bills “.</li>
<li>Choose the biller category of Cable/Internet</li>
<li>Choose “Cablelink” and fill out the amount to pay and the account details</li>
<li>Review your bills payment details before tapping “Confirm”</li>
<li>Wait for the text confirmation of your transaction</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,12) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('CLiQQ','cliqq','e-wallet','remittance/cliqq.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otccliqq" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otccliqq">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otccliqq" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Open the CliQQ app and log in to your account</li>
<li>Tap the “Pay Bills” icon</li>
<li>Choose the biller category of Cable T.V.</li>
<li>Choose “Cablelink” and enter the required payment details and tap Confirm</li>
<li>Visit the nearest 7-eleven store, show the barcode to the cashier and pay for your bill in cash</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,13) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('Lazada','lazada','e-wallet','remittance/lazada.jpg','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otclazada" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otclazada">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otclazada" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Go to Top Up Pay, tap Bills payment, then tap more billers</li>
<li>Select Cable/Internet under select provider look for Cable Link under and add necessary details, and then tap “Pay Now”</li>
<li>Select the preferred payment method, and then tap “Place order”</li>
<li>Once payment is successful, you will receive your order details</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,14) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('ShopeePay','shopeepay','e-wallet','remittance/shopeepay.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcshopeepay" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcshopeepay">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcshopeepay" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Go to the Load, Bills &amp; eServices, and then tap “TV Cable”</li>
<li>Select Cable Link under postpaid and add necessary details, and then tap “Continue”</li>
<li>Select the preferred payment method, and then tap “Confirm”</li>
<li>Tap “Pay now”. Once payment is successful, you will receive your order details</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,15) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('GrabPay','grabpay','e-wallet','remittance/GrabPay.jpg','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcgrabpay" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcgrabpay">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcgrabpay" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>On the main dashboard, tap the Bills icon to start the process</li>
<li>Browse the biller''s list and select “Cablelink”</li>
<li>Enter the Customer Account Number and the Payment Amount to be paid</li>
<li>Review the transaction details and press the Confirmation button</li>
<li>Then, tap the pay button to process the payment</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,16) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('Maya','maya','e-wallet','remittance/maya.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcmaya" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcmaya">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcmaya" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Select “Pay Bills” on the homepage of the Maya App</li>
<li>Choose the biller “Cablelink”</li>
<li>Input the required information</li>
<li>Enter the amount to be paid</li>
<li>Confirm the payment</li>
<li>Wait for Maya''s confirmation on your payment via SMS</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,17) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('Coins.ph','coinsph','e-wallet','remittance/coinsph.jpg','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otccoinsph" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otccoinsph">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otccoinsph" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Sign up for an account</li>
<li>Choose an outlet to cash in</li>
<li>Tap the Pay Bills icon on the App</li>
<li>Select the “Cablelink”, input the required information and the amount</li>
<li>Slide to pay</li>
<li>Wait for the Coins.Ph confirmation on payment via SMS</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,18) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('JuanCash','juancash','e-wallet','remittance/juancash.webp','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcjuancash" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcjuancash">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcjuancash" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Log-in to JUANCASH App</li>
<li>Click “ Pay bills “, Then select “Cablelink”</li>
<li>Input required information</li>
<li>Confirm payment</li>
<li>Wait for JuanCash confirmation on payment via SMS</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,19) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('DiskarTech','diskartech','e-wallet','remittance/DISKARTECH.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcdiskartech" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcdiskartech">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcdiskartech" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Open Diskartech App and enter your 4- Digits Passcode</li>
<li>Select “Pay Bills” on the homepage of Diskartech App</li>
<li>Click Internet in the Category then choose “Cablelink”</li>
<li>Input the required information</li>
<li>Confirm the payment</li>
<li>Wait for Diskartech confirmation on your payment via SM</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,20) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('Peppermint','peppermint','e-wallet','remittance/peppermint.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcpeppermint" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcpeppermint">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcpeppermint" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Log-in on Peppermint Apps</li>
<li>On the home page select “Pay Bills”</li>
<li>Choose “Cablelink”, Then input the required information</li>
<li>Click confirm payment</li>
<li>Wait for the Peppermint confirmation on payment via SMS</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,21) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('JustPayTo','justpayto','payment-center','remittance/justpayto.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcjustpayto" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcjustpayto">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcjustpayto" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Visit the JUSTPAYTO Bayad Center Payment Page</li>
<li>Choose your type of bill</li>
<li>Choose “Cablelink”''</li>
<li>Fill up account details</li>
<li>Click “payment option”</li>
<li>Select “Online Banking”</li>
<li>Select where your bank is located</li>
<li>Select what type of Online Banking you will use</li>
<li>Choose what bank you will use</li>
<li>After verifying the inputs and check the “ Terms and Conditions” Click “Pay Now”</li>
<li>Enter your contact information then Click “OK”</li>
<li>Review transaction details then click “Confirm”</li>
<li>Check your email to complete the transaction and see payment details</li>
<li>Open your email to check transaction details and to see special instructions about how to deposit</li>
<li>You will receive email and SMS notification for a successful transaction</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,22) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('WeChat Pay','wechatpay','e-wallet','remittance/wechat.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcwechatpay" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcwechatpay">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcwechatpay" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Login to Wechat App</li>
<li>Click “Pay bills” then choose “Cablelink”</li>
<li>Input the required information</li>
<li>Confirm Payment</li>
<li>Wait for Wechat PAY confirmation on payment via SMS</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,23) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `payment_partners` (`name`,`slug`,`category`,`logo`,`instructions`,`url`,`display`,`display_order`) VALUES ('Alipay','alipay','e-wallet','remittance/alipay.png','<p id="bankModalText">Over-the-counter</p> 
<div class="bank-card-box">
<div class="bank-card-header">
<div class="panel-heading" id="headingOne" role="tab">
<h5 aria-controls="otcalipay" aria-expanded="true" class="panel-title /*!collapsed*/ custom-carlo" data-parent="#accordion" data-toggle="collapse" href="#otcalipay">
                               Online payment
                            </h5>
</div>
</div>
<div aria-labelledby="headingOne" class="panel-collapse collapse in" id="otcalipay" role="tabpanel">
<div class="bank-card-body">
<div class="panel-body">
<!-- <strong>Here’s how to pay your Cablelink bill thru Over-the-Counter:</strong><br /><br /> -->
<ol>
<li>Login to Alipay App</li>
<li>Click “Pay bills “ then choose “Cablelink“</li>
<li>Input the required information</li>
<li>Confirm Payment </li>
<li>Wait for Alipay confirmation on payment via SMS</li>
</ol>
</div>
</div>
</div>
</div>
 <button class="btn btn-primary btn-block">
                    Continue
                </button>','',1,24) ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`category`=VALUES(`category`),`logo`=VALUES(`logo`),`instructions`=VALUES(`instructions`),`url`=VALUES(`url`),`display_order`=VALUES(`display_order`);

INSERT INTO `cms_pages` (`page_key`,`title`,`content`,`display`) VALUES ('privacy_notice','Cablelink Privacy Policy','<div class="privacy-policy-stack">
<article class="card privacy-policy privacy-policy--intro">
<header class="privacy-policy__intro">
<div>
<span class="section__tag">Privacy Policy</span>
<h2 class="section__title" id="privacy-policy-title">Your privacy matters to Cablelink</h2>
<p>CABLELINK aims to secure and protect personal data and information of both its subscribers and
                  employees. The Company shall ensure, at all times, the confidentiality of any personal information
                  that comes to its knowledge and possession.</p>
<p>This Privacy Policy is hereby adopted in compliance with Republic Act No. 10173 or the Data Privacy
                  Act of 2012 (DPA), its Implementing Rules and Regulations, and other relevant policies, including
                  issuances of the National Privacy Commission. CABLELINK respects and values your data privacy rights,
                  and makes sure that all personal data collected from you, our clients and customers, are processed in
                  adherence to the general principles of transparency, legitimate purpose, and proportionality.</p>
<p>This Policy shall inform you of our data protection and security measures, and may serve as your
                  guide in exercising your rights under the DPA.</p>
</div>
<figure class="privacy-policy__seal">
<img alt="2024 Data Privacy seal" height="718" src="assets/images/privacypolicy/dpseal_2024.png" width="402"/>
</figure>
</header>
</article>
<article class="card privacy-policy privacy-policy--details">
<div class="privacy-policy__content">
<section aria-labelledby="privacy-scope">
<span aria-hidden="true" class="privacy-policy__topic-icon"><svg viewbox="0 0 24 24">
<path d="M7 3h7l3 3v15H7z"></path>
<path d="M14 3v4h4M10 12h4M10 16h4"></path>
</svg></span>
<h2 id="privacy-scope">Scope of This Privacy Policy</h2>
<p>This Policy covers all Personal Information and Sensitive Personal Information gathered through our
                  Service Application Forms, social media platform and any other applications or means of procuring
                  information that will be used and maintained by the Company, in relation to rendering the cable and
                  internet products and services offered.</p>
</section>
<section aria-labelledby="privacy-principles">
<span aria-hidden="true" class="privacy-policy__topic-icon"><svg viewbox="0 0 24 24">
<path d="M12 4v16M6 7h12"></path>
<path d="m7 7-3 5h6L7 7ZM17 7l-3 5h6l-3-5Z"></path>
<path d="M9 20h6"></path>
</svg></span>
<h2 id="privacy-principles">Data Privacy Principles</h2>
<p>All Processing of Personal Data within the Company shall be conducted in compliance with the
                  following data privacy principles as espoused in the Data Privacy Act:</p>
<ol class="privacy-policy__list privacy-policy__list--lettered">
<li><strong>Transparency.</strong> The Data Subject must be aware of the nature, purpose, and extent
                    of the Processing of his Personal Data by the Company, including the risks and safeguards involved,
                    the identity of persons and entities involved in Processing his Personal Data, his rights as a Data
                    Subject, and how these can be exercised. Any information and communication relating to the
                    Processing of Personal Data should be easy to access and understand, using clear and plain language.
                  </li>
<li><strong>Legitimate purpose.</strong> The Processing of Personal Data by the Company shall be
                    compatible with a declared and specified purpose which must not be contrary to law, morals, or
                    public policy.</li>
<li><strong>Proportionality.</strong> The Processing of Personal Data shall be adequate, relevant,
                    suitable, necessary, and not excessive in relation to a declared and specified purpose. Personal
                    Data shall be processed by the Company only if the purpose of the Processing could not reasonably be
                    fulfilled by other means.</li>
</ol>
</section>
<section aria-labelledby="privacy-collection">
<span aria-hidden="true" class="privacy-policy__topic-icon"><svg viewbox="0 0 24 24">
<circle cx="12" cy="8" r="3"></circle>
<path d="M5 21c.6-4 3-6 7-6s6.4 2 7 6"></path>
</svg></span>
<h2 id="privacy-collection">Information Collection</h2>
<p>The Company’s collection of Personal Information is done for purposes of inquiring and
                  subscribing to the Company’s services such as Cable TV and Internet. The Company collects the
                  following information from subscribers, non-subscribers and other visitors:</p>
<ul class="privacy-policy__list">
<li>Personally Identifiable Information, which may include, but shall not be limited to, their name,
                    e-mail address, home or work address, landline or mobile number, date of birth and their Cablelink
                    account number;</li>
<li>Sensitive Personal Information, for applicants and/or employees such as nationality, marital
                    status, health, education and government issued identification document which includes, but is not
                    limited to identity (ID) cards, licenses, social security numbers, and the like;</li>
<li>Anonymous demographic information, which is not unique to the Data Subject, which may include, but
                    shall not be limited to, the ZIP code, age, gender, preferences and social media platforms.</li>
</ul>
<p>The Company’s objective in collecting information is to ensure that the customers and employees
                  are able to reach the Company for any and all their needs in relation to the subscription and
                  employment.</p>
<p>In reaching out to the Company’s customer relations officers for any and all queries relating
                  to the account, subscription, and technical assistance through phone calls and/or SMS, the Company
                  reserves the right to record the communication with any subscriber or non-subscriber.</p>
</section>
<section aria-labelledby="privacy-processing">
<span aria-hidden="true" class="privacy-policy__topic-icon"><svg viewbox="0 0 24 24">
<rect height="16" rx="2" width="12" x="6" y="5"></rect>
<path d="M9 5V3h6v2M9 12l2 2 4-4M9 17h6"></path>
</svg></span>
<h2 id="privacy-processing">Data Processing Procedure</h2>
<p>The Company collects the categories of information listed above. Thereafter, the personal information
                  gathered by the Company about the Data Subject is used to operate the Company website and deliver the
                  services requested.</p>
<p>The Company shall ensure at all times that only authorized personnel may gain access to information
                  and any violation to its set procedure will be accompanied by corrective measures and remedies within
                  the Company. The Company also reserves its right to use the available legal remedies to correct any
                  breach of protocol and procedure.</p>
</section>
<section aria-labelledby="privacy-rights">
<span aria-hidden="true" class="privacy-policy__topic-icon"><svg viewbox="0 0 24 24">
<path d="M12 3 19 6v5c0 4.7-2.9 8.8-7 10-4.1-1.2-7-5.3-7-10V6l7-3Z"></path>
<path d="M9 12h6M12 9v6"></path>
</svg></span>
<h2 id="privacy-rights">Rights of the Data Subject</h2>
<p>As provided under the DPA, employees and subscribers have the following rights in connection with the
                  Processing of their Personal Data: right to be informed, right to object, right to access, right to
                  rectification, right to erasure or blocking, and right to damages. Employees and agents of the Company
                  are required to strictly respect and obey the rights of the Data Subjects.</p>
<h3>Right to Be Informed</h3>
<p>The Data Subject has the right to be informed when Personal Data pertaining to him shall be, are
                  being, or have been processed. The Data Subject shall be notified and furnished with information
                  indicated hereunder before the entry of his Personal Data into the records of the Company, or at the
                  next practical opportunity:</p>
<ol class="privacy-policy__list">
<li>Description of the Personal Data to be entered into the system;</li>
<li>Basis of Processing, when Processing is not based on the consent of the Data Subject;</li>
<li>Scope and method of the Personal Data Processing;</li>
<li>The recipients or classes of recipients to whom the Personal Data are or may be disclosed or
                    shared;</li>
<li>Methods utilized for automated access, if the same is allowed by the Data Subject, and the extent
                    to which such access is authorized, including meaningful information about the logic involved, as
                    well as the significance and the envisaged consequences of such Processing for the Data Subject;
                  </li>
<li>The period for which the Personal Data will be stored; and</li>
<li>The existence of their rights as Data Subjects, including the right to access, correction, and to
                    object to the Processing, as well as the right to lodge a complaint before the National Privacy
                    Commission.</li>
</ol>
<h3>Right to Object</h3>
<p>The Data Subject shall have the right to object to the Processing of his Personal Data, including
                  Processing for direct marketing, automated Processing or profiling. The Data Subject shall also be
                  notified and given an opportunity to withhold consent to the Processing in case of changes or any
                  amendment to the information supplied or declared to the Data Subject in the preceding paragraph. When
                  a Data Subject objects or withholds consent, the Company shall no longer process the Personal Data,
                  unless:</p>
<ol class="privacy-policy__list">
<li>The Processing is for obvious purposes, including, when it is necessary for the performance of or
                    in relation to a contract or service to which the Data Subject is a party, or when necessary or
                    desirable in the context of an employer-employee relationship between the Company and the Data
                    Subject; or</li>
<li>The Personal Data is being collected and processed to comply with a legal obligation.</li>
</ol>
<h3>Right to Access</h3>
<p>The Data Subject has the right to reasonable access to, upon demand, the following:</p>
<ol class="privacy-policy__list">
<li>Contents of his or her Personal Data that were processed;</li>
<li>Sources from which Personal Data were obtained;</li>
<li>Names and addresses of recipients of the Personal Data;</li>
<li>Manner by which his or her Personal Data were processed;</li>
<li>Reasons for the disclosure of the Personal Data to recipients, if any;</li>
<li>Information on automated processes where the Personal Data will, or is likely to, be made as the
                    sole basis for any decision that significantly affects or will affect the Data Subject; and</li>
<li>Date when Personal Data concerning the Data Subject were last accessed and modified.</li>
</ol>
<h3>Right to Rectification</h3>
<p>The Data Subject has the right to dispute the inaccuracy or rectify the error in his or her Personal
                  Data, and the Company shall correct it immediately and accordingly, unless the request is vexatious or
                  otherwise unreasonable. If the Personal Data has been corrected, the Company shall ensure the
                  accessibility of both the new and the retracted Personal Data and the simultaneous receipt of the new
                  and the retracted Personal Data by the intended recipients thereof: Provided, That recipients or third
                  parties who have previously received such processed Personal Data shall be informed of its inaccuracy
                  and its rectification, upon reasonable request of the Data Subject.</p>
<h3>Right to Erasure or Blocking</h3>
<p>The Data Subject shall have the right to suspend, withdraw, or order the blocking, removal, or
                  destruction of his or her Personal Data from the Company’s filing system.</p>
<ol class="privacy-policy__list">
<li>This right may be exercised upon discovery and substantial proof of any of the following:
                    <ol>
<li>The Personal Data is incomplete, outdated, false, or unlawfully obtained;</li>
<li>The Personal Data is being used for purpose not authorized by the Data Subject;</li>
<li>The Personal Data is no longer necessary for the purposes for which they were collected;</li>
<li>The Data Subject withdraws consent or objects to the Processing, and there is no other legal
                        ground or overriding legitimate interest for the Processing by the Company;</li>
<li>The Personal Data concerns private information that is prejudicial to Data Subject, unless
                        justified by freedom of speech, of expression, or of the press or otherwise authorized;</li>
<li>The Processing is unlawful; or</li>
<li>The Data Subject’s rights have been violated.</li>
</ol>
</li>
<li>The Data Protection Officer may notify third parties who have previously received such processed
                    Personal Data that the Data Subject has withdrawn his or her consent to the Processing thereof upon
                    reasonable request by the Data Subject.</li>
</ol>
</section>
<section aria-labelledby="privacy-care">
<span aria-hidden="true" class="privacy-policy__topic-icon"><svg viewbox="0 0 24 24">
<rect height="10" rx="2" width="14" x="5" y="10"></rect>
<path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v2"></path>
</svg></span>
<h2 id="privacy-care">How Do We Take Care of Your Personal Data?</h2>
<p>The Company stores information in paper and electronic formats. The security of personal data is
                  important to the Company and we take reasonable steps to protect it from misuse, interference, loss,
                  unauthorized access, modification, and unauthorized disclosure by establishing and enforcing:</p>
<ul class="privacy-policy__list">
<li>Confidentiality requirements and data privacy training of our employees;</li>
<li>Document storage security policies;</li>
<li>Security measures to control access to our systems and premises;</li>
<li>Limitation on access to personal data;</li>
<li>Strict selection of third party data processors and partner; and</li>
<li>Electronic security systems, such as firewalls and data encryption of our websites.</li>
</ul>
</section>
<section aria-labelledby="privacy-security">
<span aria-hidden="true" class="privacy-policy__topic-icon"><svg viewbox="0 0 24 24">
<path d="M12 3 19 6v5c0 4.7-2.9 8.8-7 10-4.1-1.2-7-5.3-7-10V6l7-3Z"></path>
<path d="M9 12.5 11 15l4-5"></path>
</svg></span>
<h2 id="privacy-security">Security Measures</h2>
<p>Access to personal data is not given beyond what is required to render the service. A variety of
                  tools are used, including data encryption and data loss prevention software, to securely transmit and
                  process your data.</p>
</section>
<section aria-labelledby="privacy-modifications">
<span aria-hidden="true" class="privacy-policy__topic-icon"><svg viewbox="0 0 24 24">
<path d="M7 3h7l3 3v15H7z"></path>
<path d="M14 3v4h4M10 12h4M10 16h4"></path>
</svg></span>
<h2 id="privacy-modifications">Modifications to the Policy</h2>
<p>The Company reserves the right to modify or supplement this Privacy Policy statement at any time, and
                  will post the revised policy on the website. If material changes are made to the Policy that expands
                  the Company’s right to collect and/or use Personal Information, the Data Subject shall be
                  notified.</p>
</section>
<section aria-labelledby="privacy-retention">
<span aria-hidden="true" class="privacy-policy__topic-icon"><svg viewbox="0 0 24 24">
<path d="M5 8h14v11H5z"></path>
<path d="M8 8V5h8v3M9 13h6"></path>
</svg></span>
<h2 id="privacy-retention">Retention and Disposal</h2>
<p>CABLELINK use standard physical destruction methods:</p>
<ul class="privacy-policy__list">
<li>Shred</li>
<li>Disintegrate</li>
</ul>
<p>The Company keeps personal and sensitive information in secured facilities and are retained in
                  accordance with the laws and regulations, unless the Personal Data is requested to be deleted from the
                  Company’s systems, databases, and hardcopies within a reasonable time.</p>
</section>
<section aria-labelledby="privacy-contact" class="privacy-policy__contact">
<span aria-hidden="true" class="privacy-policy__topic-icon"><svg viewbox="0 0 24 24">
<rect height="12" rx="2" width="16" x="4" y="6"></rect>
<path d="m5 8 7 5 7-5"></path>
</svg></span>
<h2 id="privacy-contact">Contact Information</h2>
<dl>
<div>
<dt>Corporation’s Name</dt>
<dd>Cable Link &amp; Holdings Corporation</dd>
</div>
<div>
<dt>Corporation’s Office Address</dt>
<dd>8210 Dr. A. Santos Ave. San Isidro Parañaque City</dd>
</div>
<div>
<dt>Corporation’s Contact Number</dt>
<dd>8825 6789</dd>
</div>
<div>
<dt>DPO Email Address</dt>
<dd><a href="mailto:clhc_dpo@cablelink.com.ph">clhc_dpo@cablelink.com.ph</a></dd>
</div>
</dl>
<p class="privacy-policy__effective-date">This Privacy Policy is effective on November 2,
                  2019.<br/>Revised on July 2024.</p>
</section>
</div>
</article>
</div>',1) ON DUPLICATE KEY UPDATE `title`=VALUES(`title`),`content`=VALUES(`content`);

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'LAS PIÑAS','Metro Manila','all','entire',1,1,14.4445000,120.9939000,1,1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('LAS PIÑAS') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.4445000,`longitude`=120.9939000,`display`=1,`display_order`=1 WHERE UPPER(`name`)=UPPER('LAS PIÑAS');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'PARAÑAQUE','Metro Manila','all','entire',1,1,14.4793000,121.0198000,1,2 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('PARAÑAQUE') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.4793000,`longitude`=121.0198000,`display`=1,`display_order`=2 WHERE UPPER(`name`)=UPPER('PARAÑAQUE');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'MUNTINLUPA','Metro Manila','all','entire',1,1,14.4081000,121.0415000,1,3 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('MUNTINLUPA') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.4081000,`longitude`=121.0415000,`display`=1,`display_order`=3 WHERE UPPER(`name`)=UPPER('MUNTINLUPA');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'PASAY','Metro Manila','all','entire',1,0,14.5378000,120.9980000,1,4 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('PASAY') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=1,`fiberlink_available`=0,`latitude`=14.5378000,`longitude`=120.9980000,`display`=1,`display_order`=4 WHERE UPPER(`name`)=UPPER('PASAY');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'TAGUIG','Metro Manila','all','entire',1,1,14.5176000,121.0509000,1,5 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('TAGUIG') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.5176000,`longitude`=121.0509000,`display`=1,`display_order`=5 WHERE UPPER(`name`)=UPPER('TAGUIG');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'MANILA','Metro Manila','all','entire',1,1,14.5995000,120.9842000,1,6 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('MANILA') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.5995000,`longitude`=120.9842000,`display`=1,`display_order`=6 WHERE UPPER(`name`)=UPPER('MANILA');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'VALENZUELA','Metro Manila','all','entire',1,1,14.7000000,120.9833000,1,7 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('VALENZUELA') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.7000000,`longitude`=120.9833000,`display`=1,`display_order`=7 WHERE UPPER(`name`)=UPPER('VALENZUELA');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'MANDALUYONG','Metro Manila','all','entire',1,1,14.5794000,121.0359000,1,8 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('MANDALUYONG') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.5794000,`longitude`=121.0359000,`display`=1,`display_order`=8 WHERE UPPER(`name`)=UPPER('MANDALUYONG');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'MAKATI','Metro Manila','all','entire',1,0,14.5547000,121.0244000,1,9 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('MAKATI') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=1,`fiberlink_available`=0,`latitude`=14.5547000,`longitude`=121.0244000,`display`=1,`display_order`=9 WHERE UPPER(`name`)=UPPER('MAKATI');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'PASIG','Metro Manila','all','entire',1,0,14.5764000,121.0851000,1,10 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('PASIG') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=1,`fiberlink_available`=0,`latitude`=14.5764000,`longitude`=121.0851000,`display`=1,`display_order`=10 WHERE UPPER(`name`)=UPPER('PASIG');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'PATEROS','Metro Manila','all','entire',0,1,14.5440000,121.0690000,1,11 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('PATEROS') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=0,`fiberlink_available`=1,`latitude`=14.5440000,`longitude`=121.0690000,`display`=1,`display_order`=11 WHERE UPPER(`name`)=UPPER('PATEROS');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'QUEZON CITY','Metro Manila','all','entire',0,1,14.6760000,121.0437000,1,12 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('QUEZON CITY') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=0,`fiberlink_available`=1,`latitude`=14.6760000,`longitude`=121.0437000,`display`=1,`display_order`=12 WHERE UPPER(`name`)=UPPER('QUEZON CITY');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'SAN JUAN','Metro Manila','all','entire',0,1,14.6019000,121.0355000,1,13 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('SAN JUAN') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=0,`fiberlink_available`=1,`latitude`=14.6019000,`longitude`=121.0355000,`display`=1,`display_order`=13 WHERE UPPER(`name`)=UPPER('SAN JUAN');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'MARIKINA','Metro Manila','all','entire',0,1,14.6507000,121.1029000,1,14 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('MARIKINA') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=0,`fiberlink_available`=1,`latitude`=14.6507000,`longitude`=121.1029000,`display`=1,`display_order`=14 WHERE UPPER(`name`)=UPPER('MARIKINA');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'CALOOCAN','Metro Manila','all','entire',0,1,14.6760000,120.9970000,1,15 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('CALOOCAN') LIMIT 1);

UPDATE `areas` SET `region_name`='Metro Manila',`iblaze_available`=0,`fiberlink_available`=1,`latitude`=14.6760000,`longitude`=120.9970000,`display`=1,`display_order`=15 WHERE UPPER(`name`)=UPPER('CALOOCAN');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'BACOOR','Cavite','all','entire',1,1,14.4624000,120.9645000,1,16 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('BACOOR') LIMIT 1);

UPDATE `areas` SET `region_name`='Cavite',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.4624000,`longitude`=120.9645000,`display`=1,`display_order`=16 WHERE UPPER(`name`)=UPPER('BACOOR');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'IMUS','Cavite','all','entire',1,1,14.4297000,120.9367000,1,17 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('IMUS') LIMIT 1);

UPDATE `areas` SET `region_name`='Cavite',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.4297000,`longitude`=120.9367000,`display`=1,`display_order`=17 WHERE UPPER(`name`)=UPPER('IMUS');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'KAWIT','Cavite','all','entire',0,1,14.4441000,120.9016000,1,18 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('KAWIT') LIMIT 1);

UPDATE `areas` SET `region_name`='Cavite',`iblaze_available`=0,`fiberlink_available`=1,`latitude`=14.4441000,`longitude`=120.9016000,`display`=1,`display_order`=18 WHERE UPPER(`name`)=UPPER('KAWIT');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'SAN PEDRO','Laguna','all','entire',1,1,14.3583000,121.0583000,1,19 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('SAN PEDRO') LIMIT 1);

UPDATE `areas` SET `region_name`='Laguna',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.3583000,`longitude`=121.0583000,`display`=1,`display_order`=19 WHERE UPPER(`name`)=UPPER('SAN PEDRO');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'BIÑAN','Laguna','all','entire',1,1,14.3386000,121.0827000,1,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('BIÑAN') LIMIT 1);

UPDATE `areas` SET `region_name`='Laguna',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.3386000,`longitude`=121.0827000,`display`=1,`display_order`=20 WHERE UPPER(`name`)=UPPER('BIÑAN');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'STA. ROSA','Laguna','all','entire',1,1,14.3122000,121.1114000,1,21 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('STA. ROSA') LIMIT 1);

UPDATE `areas` SET `region_name`='Laguna',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.3122000,`longitude`=121.1114000,`display`=1,`display_order`=21 WHERE UPPER(`name`)=UPPER('STA. ROSA');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'ANTIPOLO','Rizal','all','entire',1,1,14.6255000,121.1245000,1,22 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('ANTIPOLO') LIMIT 1);

UPDATE `areas` SET `region_name`='Rizal',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.6255000,`longitude`=121.1245000,`display`=1,`display_order`=22 WHERE UPPER(`name`)=UPPER('ANTIPOLO');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'SAN MATEO','Rizal','all','entire',1,1,14.6969000,121.1230000,1,23 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('SAN MATEO') LIMIT 1);

UPDATE `areas` SET `region_name`='Rizal',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.6969000,`longitude`=121.1230000,`display`=1,`display_order`=23 WHERE UPPER(`name`)=UPPER('SAN MATEO');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'RODRIGUEZ','Rizal','all','entire',1,1,14.7276000,121.1418000,1,24 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('RODRIGUEZ') LIMIT 1);

UPDATE `areas` SET `region_name`='Rizal',`iblaze_available`=1,`fiberlink_available`=1,`latitude`=14.7276000,`longitude`=121.1418000,`display`=1,`display_order`=24 WHERE UPPER(`name`)=UPPER('RODRIGUEZ');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'CAINTA','Rizal','all','entire',1,0,14.5786000,121.1222000,1,25 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('CAINTA') LIMIT 1);

UPDATE `areas` SET `region_name`='Rizal',`iblaze_available`=1,`fiberlink_available`=0,`latitude`=14.5786000,`longitude`=121.1222000,`display`=1,`display_order`=25 WHERE UPPER(`name`)=UPPER('CAINTA');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'STA. MARIA','Bulacan','all','entire',0,1,14.8187000,120.9569000,1,26 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('STA. MARIA') LIMIT 1);

UPDATE `areas` SET `region_name`='Bulacan',`iblaze_available`=0,`fiberlink_available`=1,`latitude`=14.8187000,`longitude`=120.9569000,`display`=1,`display_order`=26 WHERE UPPER(`name`)=UPPER('STA. MARIA');

INSERT INTO `areas` (`name`,`region_name`,`dwelling_type`,`type_of_new_rate`,`iblaze_available`,`fiberlink_available`,`latitude`,`longitude`,`display`,`display_order`) SELECT 'PANDI','Bulacan','all','entire',0,1,14.8650000,120.9570000,1,27 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `areas` WHERE UPPER(`name`)=UPPER('PANDI') LIMIT 1);

UPDATE `areas` SET `region_name`='Bulacan',`iblaze_available`=0,`fiberlink_available`=1,`latitude`=14.8650000,`longitude`=120.9570000,`display`=1,`display_order`=27 WHERE UPPER(`name`)=UPPER('PANDI');

INSERT INTO `promo` (`name`,`title`,`detail`,`img_home`,`img_bg`,`google_form`,`promo_form`,`display`,`expired`) SELECT 'fiberlink-back-2-school','FiberLink@Home Back 2 School Promo','Get ready for the school year with FiberLink@Home. Contact Cablelink to learn about the available Back 2 School offer and plan options.','FIBERLINK BACK 2 SCHOOL.png','FIBERLINK BACK 2 SCHOOL.png','','',1,0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `promo` WHERE `img_home`='FIBERLINK BACK 2 SCHOOL.png' OR `name`='fiberlink-back-2-school' LIMIT 1);

INSERT INTO `promomechanics` (`promo_id`,`type`,`mechanics`,`url`) SELECT p.ID,'text','Get ready for the school year with FiberLink@Home. Contact Cablelink to learn about the available Back 2 School offer and plan options.','' FROM `promo` p WHERE (p.img_home='FIBERLINK BACK 2 SCHOOL.png' OR p.name='fiberlink-back-2-school') AND NOT EXISTS (SELECT 1 FROM `promomechanics` m WHERE m.promo_id=p.ID AND m.mechanics='Get ready for the school year with FiberLink@Home. Contact Cablelink to learn about the available Back 2 School offer and plan options.') LIMIT 1;

INSERT INTO `promo` (`name`,`title`,`detail`,`img_home`,`img_bg`,`google_form`,`promo_form`,`display`,`expired`) SELECT 'iblaze-back-2-school','I-Blaze@Home Back 2 School Promo','Get ready for the school year with I-Blaze@Home. Contact Cablelink to learn about the available Back 2 School offer and plan options.','I-BLAZE BACK 2 SCHOOL.png','I-BLAZE BACK 2 SCHOOL.png','','',1,0 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `promo` WHERE `img_home`='I-BLAZE BACK 2 SCHOOL.png' OR `name`='iblaze-back-2-school' LIMIT 1);

INSERT INTO `promomechanics` (`promo_id`,`type`,`mechanics`,`url`) SELECT p.ID,'text','Get ready for the school year with I-Blaze@Home. Contact Cablelink to learn about the available Back 2 School offer and plan options.','' FROM `promo` p WHERE (p.img_home='I-BLAZE BACK 2 SCHOOL.png' OR p.name='iblaze-back-2-school') AND NOT EXISTS (SELECT 1 FROM `promomechanics` m WHERE m.promo_id=p.ID AND m.mechanics='Get ready for the school year with I-Blaze@Home. Contact Cablelink to learn about the available Back 2 School offer and plan options.') LIMIT 1;

INSERT INTO `carousel` (`name`,`title`,`img_name_bg`,`img_name_sm`,`banner_link`,`banner_link_target`,`display`,`display_order`) SELECT 'HBO Banner','HBO','HBO_Banner1.jpg','','','_self',1,1 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `carousel` WHERE `img_name_bg`='HBO_Banner1.jpg' LIMIT 1);

INSERT INTO `carousel` (`name`,`title`,`img_name_bg`,`img_name_sm`,`banner_link`,`banner_link_target`,`display`,`display_order`) SELECT 'Viber','Cablelink Viber','viber_image_2025-11-18_10-22-13-178.jpg','','','_self',1,2 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `carousel` WHERE `img_name_bg`='viber_image_2025-11-18_10-22-13-178.jpg' LIMIT 1);

INSERT INTO `carousel` (`name`,`title`,`img_name_bg`,`img_name_sm`,`banner_link`,`banner_link_target`,`display`,`display_order`) SELECT 'Web Banner','Cablelink','WEB_BANNER.jpg','','','_self',1,3 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `carousel` WHERE `img_name_bg`='WEB_BANNER.jpg' LIMIT 1);

INSERT INTO `carousel` (`name`,`title`,`img_name_bg`,`img_name_sm`,`banner_link`,`banner_link_target`,`display`,`display_order`) SELECT 'Cablelink Offer','Cablelink','502966283_1120394043450252_1240752865008053425_n.jpg','','','_self',1,4 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `carousel` WHERE `img_name_bg`='502966283_1120394043450252_1240752865008053425_n.jpg' LIMIT 1);

INSERT INTO `carousel` (`name`,`title`,`img_name_bg`,`img_name_sm`,`banner_link`,`banner_link_target`,`display`,`display_order`) SELECT 'Turbocharged','Turbocharged','turbocharged_website.jpg','','','_self',1,5 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `carousel` WHERE `img_name_bg`='turbocharged_website.jpg' LIMIT 1);
