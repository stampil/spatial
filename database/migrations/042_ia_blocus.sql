ALTER TABLE `planete`
  ADD COLUMN `camp_origine` int(11) DEFAULT NULL,
  ADD COLUMN `flotte_adverse` int(11) NOT NULL DEFAULT '0',
  ADD COLUMN `camp_adverse` int(11) DEFAULT NULL,
  ADD COLUMN `blocus_source` bigint(20) UNSIGNED DEFAULT NULL,
  ADD COLUMN `blocus_debut` datetime DEFAULT NULL,
  ADD COLUMN `ia_decision` datetime DEFAULT NULL;
UPDATE `planete` SET `camp_origine` = `id_camp` WHERE `gouverneur` = 0 AND `id_camp` IS NOT NULL;
CREATE TABLE IF NOT EXISTS `trajet_ia` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_camp` int(11) NOT NULL,
  `id_depart` bigint(20) UNSIGNED NOT NULL,
  `id_destination` bigint(20) UNSIGNED NOT NULL,
  `chasseurs` int(11) NOT NULL DEFAULT '0',
  `troupes` int(11) NOT NULL DEFAULT '0',
  `depart` datetime NOT NULL,
  `arrivee` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `arrivee` (`arrivee`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
