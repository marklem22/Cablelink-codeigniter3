UPDATE `packages`
SET `display_name`='Basic 495', `monthly_price`=495.00,
    `description`='Analog cable television package.',
    `features`='66 Live Channels\nAnalog (SD) Cable\nNo Internet Required',
    `badge`='', `display`=1, `display_order`=101
WHERE `package_name`='basic495' AND `service_type`='cabletv';

UPDATE `packages`
SET `display_name`='Basic Lite', `monthly_price`=NULL,
    `description`='Digital cable television package for digitally activated service areas.',
    `features`='54 Live Channels\nSD/HD CATV for digitally activated service areas\nNo Internet Required',
    `badge`='', `display`=1, `display_order`=102
WHERE `package_name`='basic-lite' AND `service_type`='cabletv';

UPDATE `packages`
SET `display_name`='Basic Plus', `monthly_price`=NULL,
    `description`='Digital cable television package with the widest channel selection.',
    `features`='110 Live Channels\nSD/HD CATV for digitally activated service areas\nNo Internet Required',
    `badge`='Most Channels', `display`=1, `display_order`=103
WHERE `package_name`='basicplus' AND `service_type`='cabletv';
