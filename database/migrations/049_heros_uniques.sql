ALTER TABLE `perso` MODIFY COLUMN `role` varchar(24) NOT NULL DEFAULT 'diplomate';

ALTER TABLE `perso` ADD COLUMN `heros` varchar(24) DEFAULT NULL AFTER `role`;

ALTER TABLE `trajet_ia` ADD COLUMN `heros` varchar(24) DEFAULT NULL;

UPDATE `perso` p JOIN (SELECT q.id, COUNT(r.id) AS rang FROM `perso` q LEFT JOIN `perso` r ON r.id_joueur=q.id_joueur AND r.role='heros' AND r.id<q.id WHERE q.role='heros' GROUP BY q.id) c ON c.id=p.id JOIN `joueur` j ON j.id=p.id_joueur SET p.heros=CASE j.id_camp WHEN 1 THEN ELT(c.rang+1, 'hadrek', 'rokka', 'seko', 'nesta') WHEN 2 THEN ELT(c.rang+1, 'ostravane', 'vessarine', 'brask', 'ishvane') ELSE ELT(c.rang+1, 'maera', 'tobias', 'lyska', 'dario') END;

UPDATE `perso` SET `role`='commandant_terrain' WHERE `role`='heros' AND `heros` IS NULL;

UPDATE `perso` SET `nom`=CASE `heros` WHEN 'hadrek' THEN 'Hadrek le Skull' WHEN 'rokka' THEN 'Rokka Duvain' WHEN 'seko' THEN 'Séko Marrow' WHEN 'nesta' THEN 'Nesta Corvalis' WHEN 'ostravane' THEN 'Ostravane' WHEN 'vessarine' THEN 'Vessarine Korth' WHEN 'brask' THEN 'Brask Ordelin' WHEN 'ishvane' THEN 'Ishvane Dol' WHEN 'maera' THEN 'Maëra Sandoval' WHEN 'tobias' THEN 'Tobias Helgard' WHEN 'lyska' THEN 'Lyska Varro' ELSE 'Dario Quintel' END WHERE `heros` IS NOT NULL;

UPDATE `perso` SET `PV`=4, `FO`=6, `diplomatie`=10 WHERE `heros` IN ('ostravane', 'maera', 'hadrek');

UPDATE `perso` SET `PV`=6, `FO`=10, `diplomatie`=4 WHERE `heros` IN ('vessarine', 'tobias');

UPDATE `perso` SET `PV`=8, `FO`=10, `diplomatie`=2 WHERE `heros` IN ('brask', 'rokka');

UPDATE `perso` SET `PV`=8, `FO`=8, `diplomatie`=4 WHERE `heros` IN ('lyska', 'seko');

UPDATE `perso` SET `PV`=6, `FO`=6, `diplomatie`=8 WHERE `heros` IN ('dario', 'nesta');

UPDATE `perso` SET `PV`=6, `FO`=4, `diplomatie`=10 WHERE `heros`='ishvane';
