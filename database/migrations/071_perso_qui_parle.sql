ALTER TABLE `journal`
  ADD COLUMN `id_perso` int(11) DEFAULT NULL,
  ADD KEY `compte_rendu` (`id_joueur`, `id_perso`);
