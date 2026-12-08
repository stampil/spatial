UPDATE `perso` p JOIN `joueur` j ON j.id = p.id_joueur SET p.role = 'joueur' WHERE p.nom = j.nom;
