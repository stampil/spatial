ALTER TABLE `joueur` DROP COLUMN `aide_icones_masquee`, DROP COLUMN `tuto_explication_lue`, DROP COLUMN `tuto_aneantie`, DROP COLUMN `tuto_agent`;
UPDATE `joueur` SET `etape_tuto` = 4, `fin_tuto` = COALESCE(`fin_tuto`, NOW());
