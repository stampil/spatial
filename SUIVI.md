# SUIVI

## À faire

1. Reset 2 : repartir de zéro, comptes compris. Instruction (06/12) : « passe en reset 2, ce reset detruira les comptes, un vrai truncate de table pour repartir de zero ». Compris : le bouton du menu passe de « Reset 1 » à « Reset 2 » (`RESET_NUMERO`, inc/const.php) ; il vide toutes les tables de jeu par TRUNCATE, comptes compris (joueur, jeton_connexion, perso, planete, systeme, production, vaisseau, flotte, decouverte, journal, menace, analyse_planete, construction, defi), garde seulement les camps et la liste des migrations, recrée l'univers, et renvoie à l'inscription. Le message de confirmation dit que les comptes seront supprimés. Attend « go ».

## Questions en suspens

Aucune.

## Mis en pause

Textures à régénérer plus tard : le reste de la section « à reformuler » de tools/prompts-images.md.
