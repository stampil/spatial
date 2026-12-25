ALTER TABLE `vaisseau` ADD COLUMN `points_perdus` varchar(64) NOT NULL DEFAULT '' AFTER `degats`;

ALTER TABLE `joueur` ADD COLUMN `ordre_posture` varchar(16) NOT NULL DEFAULT 'equilibree', ADD COLUMN `ordre_cible` varchar(16) NOT NULL DEFAULT 'armes', ADD COLUMN `ordre_retraite` int(11) NOT NULL DEFAULT 55;

ALTER TABLE `planete` ADD COLUMN `nb_canon_ions` int(11) NOT NULL DEFAULT 0, ADD COLUMN `nb_canon_hypervitesse` int(11) NOT NULL DEFAULT 0, ADD COLUMN `zone` varchar(16) DEFAULT NULL, ADD COLUMN `station_niveau` int(11) NOT NULL DEFAULT 0, ADD COLUMN `station_degats` int(11) NOT NULL DEFAULT 0, ADD COLUMN `station_points` varchar(64) NOT NULL DEFAULT '', ADD COLUMN `station_puits` tinyint(1) NOT NULL DEFAULT 0, ADD COLUMN `station_scanner` tinyint(1) NOT NULL DEFAULT 0, ADD COLUMN `station_fin` datetime DEFAULT NULL;

UPDATE `planete` SET `zone`=CASE `id` % 6 WHEN 1 THEN 'asteroides' WHEN 4 THEN 'nebuleuse' ELSE NULL END;

UPDATE `planete` SET `station_niveau`=CASE WHEN `nb_usine_vaiss_lourd`>0 THEN 4 WHEN `nb_usine_vaiss_moyen`>0 THEN 2 ELSE 0 END WHERE `gouverneur`<>0;

UPDATE `planete` SET `station_niveau`=CASE WHEN `slot`>=12 THEN 2 WHEN `slot`>=8 THEN 1 ELSE 0 END WHERE `gouverneur`=0 AND `id_camp` IS NOT NULL AND `id_systeme` NOT IN (SELECT `id_systeme_voisin` FROM `joueur` WHERE `etape_tuto`<25 AND `id_systeme_voisin` IS NOT NULL);
