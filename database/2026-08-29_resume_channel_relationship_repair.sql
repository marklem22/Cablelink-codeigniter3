-- Local resume after the ID migration completed before the optional careers
-- schema statement. Repair the remaining orphaned channel relationship.
UPDATE `channels`
SET `category` = 36
WHERE `ID` = 133 AND `category` = 44 AND `name` = 'CCM';
