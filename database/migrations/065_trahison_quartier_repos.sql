ALTER TABLE `perso`
  ADD COLUMN `loyaute` tinyint UNSIGNED NOT NULL DEFAULT 100,
  ADD COLUMN `trahison` tinyint(1) NOT NULL DEFAULT 0 AFTER `repere`;

UPDATE `perso` SET `loyaute` = 90 + FLOOR(RAND() * 11) WHERE `heros` IS NULL AND `role` <> 'joueur';

ALTER TABLE `joueur` ADD COLUMN `repos_maj` datetime DEFAULT NULL;

CREATE TABLE IF NOT EXISTS `quartier_rebelle` (
  `id` tinyint NOT NULL,
  `id_planete` bigint(20) UNSIGNED NOT NULL,
  `arrivee` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `quartier_trouve` (
  `id_joueur` int(11) NOT NULL,
  PRIMARY KEY (`id_joueur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
