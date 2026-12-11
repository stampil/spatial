ALTER TABLE `vaisseau`
  ADD COLUMN `degats` int(11) NOT NULL DEFAULT '0';
ALTER TABLE `production`
  ADD COLUMN `id_vaisseau` bigint(20) UNSIGNED DEFAULT NULL,
  ADD COLUMN `id_hote` bigint(20) UNSIGNED DEFAULT NULL,
  ADD COLUMN `cout` int(11) NOT NULL DEFAULT '0',
  ADD COLUMN `duree` int(11) NOT NULL DEFAULT '0';
