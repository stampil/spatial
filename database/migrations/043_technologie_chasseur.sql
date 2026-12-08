ALTER TABLE `joueur`
  ADD COLUMN `palier` int(11) NOT NULL DEFAULT '1',
  ADD COLUMN `tuto_agent` bigint(20) UNSIGNED DEFAULT NULL;
UPDATE `joueur` SET `etape_tuto` = `etape_tuto` + 1 WHERE `etape_tuto` >= 15;
UPDATE `joueur` SET `tuto_explication_lue` = `tuto_explication_lue` + 1 WHERE `tuto_explication_lue` >= 15;
UPDATE `joueur` SET `etape_tuto` = `etape_tuto` + 1 WHERE `etape_tuto` >= 20;
UPDATE `joueur` SET `tuto_explication_lue` = `tuto_explication_lue` + 1 WHERE `tuto_explication_lue` >= 20;
UPDATE `joueur` SET `palier` = 3 WHERE `etape_tuto` >= 21 AND `etape_tuto` < 25;
