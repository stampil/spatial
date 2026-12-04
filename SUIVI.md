# SUIVI

## À faire

1. Mélange des textures. Instruction (04/12) : « ok melange les textures physiquement entre elles pour que l'iteration naturel ne mette pas les 4 planete spacioport a coté l'une de lautre dans un meme systeme ». Compris : renommer les fichiers `img/texture/1.jpg` à `161.jpg` selon une permutation fixe, pour que deux planètes d'id voisins (`id % 161 + 1`, donc même système) n'aient jamais deux textures de même thème côte à côte. Rien d'autre ne change dans le code (`TEXTURES` reste 161). Proposition : le fichier n°i prend le contenu de l'ancien n°(i×100 mod 161), 100 étant premier avec 161 ; deux ids consécutifs sont alors séparés de 100 dans l'ancien ordre, donc les 4 spatioports (158 à 161) ne tombent plus dans le même système. Pas de code, seulement des renommages, annulables par git. Attend « go ».

## Questions en suspens

Aucune.

## Mis en pause

Textures à régénérer plus tard : planete-131 (îles de tapis de soufre, donné sans réponse), planete-118 (hexagones), le reste de la section « à reformuler » de tools/prompts-images.md, et les images de planete-125 et planete-256 qui ne sont jamais arrivées.
