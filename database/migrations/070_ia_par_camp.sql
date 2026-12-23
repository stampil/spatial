ALTER TABLE `joueur`
  ADD COLUMN `ia` tinyint(1) NOT NULL DEFAULT 0,
  ADD COLUMN `ia_tour` datetime DEFAULT NULL,
  ADD COLUMN `perte_absence` tinyint(1) NOT NULL DEFAULT 0;
