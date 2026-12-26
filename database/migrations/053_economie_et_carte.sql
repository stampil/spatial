CREATE TABLE `route` (`id_systeme_a` int(11) NOT NULL, `id_systeme_b` int(11) NOT NULL, PRIMARY KEY (`id_systeme_a`, `id_systeme_b`)) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `route` (`id_systeme_a`, `id_systeme_b`) SELECT (SELECT v.`id` FROM `systeme` v WHERE v.`id`<s.`id` ORDER BY (v.`x`-s.`x`)*(v.`x`-s.`x`)+(v.`y`-s.`y`)*(v.`y`-s.`y`), v.`id` LIMIT 1), s.`id` FROM `systeme` s WHERE s.`id`>(SELECT MIN(m.`id`) FROM `systeme` m);

CREATE TABLE `amelioration` (`id_joueur` int(11) NOT NULL, `cle` varchar(16) NOT NULL, `niveau` int(11) NOT NULL, PRIMARY KEY (`id_joueur`, `cle`)) ENGINE=InnoDB DEFAULT CHARSET=utf8;

ALTER TABLE `planete` ADD COLUMN `nb_centre_recherche` int(11) NOT NULL DEFAULT 0, ADD COLUMN `nb_avant_poste` int(11) NOT NULL DEFAULT 0, ADD COLUMN `nb_poste_ecoute` int(11) NOT NULL DEFAULT 0, ADD COLUMN `nb_cantina` int(11) NOT NULL DEFAULT 0, ADD COLUMN `nb_palais` int(11) NOT NULL DEFAULT 0, ADD COLUMN `site` varchar(16) DEFAULT NULL;

UPDATE `planete` SET `site`=IF(`id` % 7=3, 'cantina', 'palais') WHERE `id` % 7 IN (3, 5);

UPDATE `planete` SET `bonus`=ELT(1+`id` % 15, 'chantier', 'forge', 'marche', 'relais', 'arsenal', 'escorte', 'ecole', 'fonderie', 'fertile', 'mines', 'cale', 'reseau', 'cadence', 'metropole', 'loyaute') WHERE `bonus` IS NULL;
