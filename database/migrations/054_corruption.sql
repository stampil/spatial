ALTER TABLE `perso` CHANGE `mission_batiment` `mission_objet` varchar(32) DEFAULT NULL;

ALTER TABLE `planete` ADD COLUMN `corruption` varchar(16) DEFAULT NULL, ADD COLUMN `corrupteur` int(11) DEFAULT NULL, ADD COLUMN `corrompue_le` datetime DEFAULT NULL;
