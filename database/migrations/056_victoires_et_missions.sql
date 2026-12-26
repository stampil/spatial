CREATE TABLE `victoire` (`id` int(11) NOT NULL AUTO_INCREMENT, `objectif` varchar(16) NOT NULL, `id_camp` int(11) NOT NULL, `id_camp_vaincu` int(11) NOT NULL, `detail` varchar(100) NOT NULL, `creato` datetime NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `mission_reussie` (`id_joueur` int(11) NOT NULL, `cle` varchar(16) NOT NULL, PRIMARY KEY (`id_joueur`, `cle`)) ENGINE=InnoDB DEFAULT CHARSET=utf8;
