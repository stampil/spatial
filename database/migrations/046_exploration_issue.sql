ALTER TABLE `vaisseau`
  ADD COLUMN `issue_exploration` varchar(8) NOT NULL DEFAULT 'trouve' AFTER `exploration`;
