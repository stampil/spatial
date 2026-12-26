CREATE TABLE `tir_ultime` (`id` int(11) NOT NULL AUTO_INCREMENT, `id_joueur` int(11) DEFAULT NULL, `id_depart` int(11) NOT NULL, `id_cible` int(11) NOT NULL, `fin` datetime NOT NULL, `issue` varchar(16) DEFAULT NULL, PRIMARY KEY (`id`), KEY `issue` (`issue`)) ENGINE=InnoDB DEFAULT CHARSET=utf8;

ALTER TABLE `planete` ADD COLUMN `detruite` tinyint(1) NOT NULL DEFAULT 0;
