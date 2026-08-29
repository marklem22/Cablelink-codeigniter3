-- Repair the existing local promo CMS tables without replacing them.
-- This migration is based on the verified local state on 2026-08-29:
-- promo has three duplicate ID=0 rows and promomechanics has two duplicate
-- ID=0 rows, one for each Back to School promo.

START TRANSACTION;

UPDATE promo
SET ID = 80
WHERE ID = 0 AND name = 'fiberlink-back-2-school'
LIMIT 1;

UPDATE promo
SET ID = 81
WHERE ID = 0 AND name = 'iblaze-back-2-school'
LIMIT 1;

UPDATE promo
SET ID = 82
WHERE ID = 0 AND name = 'Mark Lem'
LIMIT 1;

UPDATE promomechanics
SET ID = 201, promo_id = 80
WHERE ID = 0
  AND promo_id = 0
  AND mechanics = 'Get ready for the school year with FiberLink@Home. Contact Cablelink to learn about the available Back 2 School offer and plan options.'
LIMIT 1;

UPDATE promomechanics
SET ID = 202, promo_id = 81
WHERE ID = 0
  AND promo_id = 0
  AND mechanics = 'Get ready for the school year with I-Blaze@Home. Contact Cablelink to learn about the available Back 2 School offer and plan options.'
LIMIT 1;

COMMIT;

ALTER TABLE promo
  ADD PRIMARY KEY (ID),
  MODIFY ID INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 83;

ALTER TABLE promomechanics
  ADD PRIMARY KEY (ID),
  MODIFY ID INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 203;
