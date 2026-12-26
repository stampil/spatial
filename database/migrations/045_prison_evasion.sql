ALTER TABLE `perso`
  ADD COLUMN `fin_peine` datetime DEFAULT NULL;
UPDATE `perso` SET `fin_prison` = NULL WHERE `fin_prison` <= NOW();
UPDATE `perso` SET `fin_peine` = `fin_prison` WHERE `fin_prison` IS NOT NULL;
