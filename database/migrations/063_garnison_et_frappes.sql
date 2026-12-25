ALTER TABLE `planete`
  ADD COLUMN `soulevee` tinyint NOT NULL DEFAULT 0,
  ADD COLUMN `frappe_maj` datetime DEFAULT NULL;
