# SUIVI

## À faire

1. « pour chaque planete tu lui fait une description, une partie qui bouge pas suivant son skin, mais qui en fonction de la taille généré , doit avoir des texte dynamique pour la décrire, et avec une taille de population coherente, les meme skin de planete par le modulo quand elle reviennet doivent avec des description differente, excepté pour leur composition... donc faut un générateur de description suivant plusieurs parametre dont la texture et la taille générée, integre cette description au design, » (08/12)
   « go pour tout en recommandé », « item 2 oui population et faune seulement descriptive » (08/12)
   Compris : un générateur de description de planète.
   - Partie fixe par texture (165 textures, choisies par id modulo 165) : la composition (surface, climat, ressources). Les fichiers de img/texture ont été mélangés le 27/11 : les numéros des prompts ne correspondent plus aux fichiers, donc chaque composition s'écrit en regardant la texture elle-même.
   - Partie dynamique : selon la taille générée (emplacements 1 à 16) et des tirages déterminés par l'id de la planète, des phrases variées (taille, relief, histoire) et une population et une faune cohérentes avec la taille et la composition (un monde glacé ou toxique peuplé moins qu'un monde tempéré). Population et faune sont seulement descriptives, elles ne jouent pas. Deux planètes au même skin n'ont donc pas la même description, sauf la composition.
   - Affichée sur la fiche planète seulement, sous le nom, dans le design existant.
   - Fait : le générateur, l'affichage sur la fiche et les compositions des textures 1 à 5 (hors commit : une planète d'une autre texture n'a pas encore de composition).
   - Reste : les compositions des textures 6 à 165, après validation des exemples.

## Questions en suspens

- Item 1 : ton, longueur et chiffres de population des exemples (textures 1 à 5).

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
