-- The journal is emptied on every reset and shares the analyses' clock: an analysis older than the player's first journal entry comes from a previous universe.
DELETE a FROM `analyse_planete` a LEFT JOIN (SELECT `id_joueur`, MIN(`creato`) AS `debut` FROM `journal` GROUP BY `id_joueur`) j ON j.`id_joueur` = a.`id_joueur` WHERE j.`debut` IS NULL OR a.`analyse_le` < j.`debut`;

DELETE c FROM `construction` c LEFT JOIN `planete` p ON p.`id` = c.`id_planete` AND p.`gouverneur` = c.`id_joueur` WHERE p.`id` IS NULL;
