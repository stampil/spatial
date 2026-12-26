CREATE TABLE IF NOT EXISTS `affrontement` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `lieu` varchar(10) NOT NULL,
  `id_planete` bigint(20) UNSIGNED DEFAULT NULL,
  `suite` varchar(20) NOT NULL,
  `contexte` mediumtext NOT NULL,
  `etat` mediumtext NOT NULL,
  `echeance` datetime DEFAULT NULL,
  `fin` datetime DEFAULT NULL,
  `conclu` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `id_planete` (`id_planete`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `affrontement_camp` (
  `id_affrontement` bigint(20) UNSIGNED NOT NULL,
  `cote` varchar(10) NOT NULL,
  `id_joueur` int(11) DEFAULT NULL,
  `commande` varchar(10) NOT NULL,
  `tours_manques` tinyint UNSIGNED NOT NULL DEFAULT 0,
  `rapport` mediumtext DEFAULT NULL,
  PRIMARY KEY (`id_affrontement`, `cote`),
  KEY `id_joueur` (`id_joueur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `affrontement_evenement` (
  `id_affrontement` bigint(20) UNSIGNED NOT NULL,
  `numero` int UNSIGNED NOT NULL,
  `contenu` mediumtext NOT NULL,
  PRIMARY KEY (`id_affrontement`, `numero`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `presence` (
  `id_joueur` int(11) NOT NULL,
  `vu` datetime NOT NULL,
  PRIMARY KEY (`id_joueur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
