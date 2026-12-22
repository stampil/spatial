UPDATE `camp` SET `jouable` = 1 WHERE `id` = 1;

DELETE FROM `schema_migrations` WHERE `version`='048_heros_a_bord' AND NOT EXISTS (SELECT 1 FROM `information_schema`.`columns` WHERE `table_schema`=DATABASE() AND `table_name`='perso' AND `column_name`='id_vaisseau');

DELETE FROM `schema_migrations` WHERE `version`='049_heros_uniques' AND NOT EXISTS (SELECT 1 FROM `information_schema`.`columns` WHERE `table_schema`=DATABASE() AND `table_name`='trajet_ia' AND `column_name`='heros');

DELETE FROM `schema_migrations` WHERE `version`='051_station_et_combat' AND NOT EXISTS (SELECT 1 FROM `information_schema`.`columns` WHERE `table_schema`=DATABASE() AND `table_name`='planete' AND `column_name`='station_niveau');

DELETE FROM `schema_migrations` WHERE `version`='052_combat_au_sol' AND NOT EXISTS (SELECT 1 FROM `information_schema`.`columns` WHERE `table_schema`=DATABASE() AND `table_name`='planete' AND `column_name`='nb_caserne');

DELETE FROM `schema_migrations` WHERE `version`='053_economie_et_carte' AND NOT EXISTS (SELECT 1 FROM `information_schema`.`columns` WHERE `table_schema`=DATABASE() AND `table_name`='planete' AND `column_name`='nb_centre_recherche');

DELETE FROM `schema_migrations` WHERE `version`='054_corruption' AND NOT EXISTS (SELECT 1 FROM `information_schema`.`columns` WHERE `table_schema`=DATABASE() AND `table_name`='planete' AND `column_name`='corruption');

DELETE FROM `schema_migrations` WHERE `version`='055_arme_ultime' AND NOT EXISTS (SELECT 1 FROM `information_schema`.`columns` WHERE `table_schema`=DATABASE() AND `table_name`='planete' AND `column_name`='detruite');

DELETE FROM `schema_migrations` WHERE `version`='056_victoires_et_missions' AND NOT EXISTS (SELECT 1 FROM `information_schema`.`columns` WHERE `table_schema`=DATABASE() AND `table_name`='mission_reussie' AND `column_name`='cle');

DELETE FROM `schema_migrations` WHERE `version`='057_ordres_au_sol' AND NOT EXISTS (SELECT 1 FROM `information_schema`.`columns` WHERE `table_schema`=DATABASE() AND `table_name`='joueur' AND `column_name`='ordre_sol_repli');

DELETE FROM `schema_migrations` WHERE `version`='058_dons' AND NOT EXISTS (SELECT 1 FROM `information_schema`.`columns` WHERE `table_schema`=DATABASE() AND `table_name`='don' AND `column_name`='montant');

DELETE FROM `schema_migrations` WHERE `version`='059_commandes' AND NOT EXISTS (SELECT 1 FROM `information_schema`.`columns` WHERE `table_schema`=DATABASE() AND `table_name`='commande' AND `column_name`='genre');
