UPDATE `joueur` j JOIN (SELECT `gouverneur`, SUM(`nb_usine_vaiss_moyen`*200+`nb_usine_vaiss_lourd`*400) AS `rendu` FROM `planete` WHERE `gouverneur`<>0 GROUP BY `gouverneur`) p ON p.`gouverneur`=j.`id` SET j.`credits`=j.`credits`+p.`rendu`;
UPDATE `joueur` j JOIN (SELECT `id_joueur`, SUM(IF(`batiment`='nb_usine_vaiss_moyen', 200, 400)) AS `rendu` FROM `construction` WHERE `batiment` IN ('nb_usine_vaiss_moyen', 'nb_usine_vaiss_lourd') GROUP BY `id_joueur`) c ON c.`id_joueur`=j.`id` SET j.`credits`=j.`credits`+c.`rendu`;
DELETE FROM `construction` WHERE `batiment` IN ('nb_usine_vaiss_moyen', 'nb_usine_vaiss_lourd');
UPDATE `planete` SET `station_niveau`=GREATEST(`station_niveau`, IF(`nb_usine_vaiss_lourd`>0, 2, 1)) WHERE `nb_usine_vaiss_moyen`+`nb_usine_vaiss_lourd`>0;
UPDATE `planete` SET `nb_usine_vaiss_leger`=1 WHERE `nb_usine_vaiss_leger`=0 AND `nb_usine_vaiss_moyen`>0;
UPDATE `perso` SET `mission_objet`='nb_usine_vaiss_leger' WHERE `mission_objet` IN ('nb_usine_vaiss_moyen', 'nb_usine_vaiss_lourd');
UPDATE `affrontement` SET `etat`=REPLACE(REPLACE(`etat`, 'nb_usine_vaiss_moyen', 'nb_usine_vaiss_leger'), 'nb_usine_vaiss_lourd', 'nb_usine_vaiss_leger');
ALTER TABLE `planete` DROP COLUMN `nb_usine_vaiss_moyen`, DROP COLUMN `nb_usine_vaiss_lourd`;
