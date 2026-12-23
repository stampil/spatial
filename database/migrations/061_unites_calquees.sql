ALTER TABLE `joueur` ADD COLUMN `ordre_formation` varchar(16) NOT NULL DEFAULT 'distance';
UPDATE `vaisseau` SET `degats`=0, `points_perdus`='';
UPDATE `planete` SET `station_degats`=0, `station_points`='';
