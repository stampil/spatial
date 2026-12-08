# SUIVI

## À faire

1. Constat en jouant (08/12) : moins d'une heure après la fin du tuto, l'IA pirate attaque pour reprendre sa planète de départ ; la garnison d'une troupe laissée par le tuto meurt en la repoussant et la planète redevient neutre.
   « go pour tout » (08/12) : on protège le secteur du tuto pendant un temps après la fin, en plus de la garnison que laisse désormais la conquête recyclée.
   Question : combien de temps ?

2. « tout evenement dot etre illustrer […] » (08/12), reste : trois fenêtres attendent leur image propre. Les prompts sont dans tools/prompts-images.md : `evenement-echappe` (« Une planète vous échappe »), `evenement-reprise` (« Planète reprise »), `evenement-attaque-repoussee` (« Attaque repoussée »). Tant qu'elles manquent, ces fenêtres gardent l'image actuelle (révolte, combat spatial) : la bascule est prête dans le code mais reste hors commit, je la commite avec les images.
   À faire générer : les trois images, une par une.

3. « pour chaque planete tu lui fait une description, une partie qui bouge pas suivant son skin, mais qui en fonction de la taille généré , doit avoir des texte dynamique pour la décrire, et avec une taille de population coherente, les meme skin de planete par le modulo quand elle reviennet doivent avec des description differente, excepté pour leur composition... donc faut un générateur de description suivant plusieurs parametre dont la texture et la taille générée, integre cette description au design, » (08/12)
   Compris : un générateur de description de planète.
   - Partie fixe par texture (165 textures, choisies par id modulo 165) : la composition (surface, climat, ressources), écrite une fois pour chaque texture à partir de son prompt d'image.
   - Partie dynamique : selon la taille générée (emplacements 1 à 16) et des tirages déterminés par l'id de la planète, des phrases variées (relief, histoire, ambiance) et une population cohérente avec la taille et la composition (un monde glacé ou toxique peuplé moins qu'un monde tempéré). Deux planètes au même skin n'ont donc pas la même description, sauf la composition.
   - Affichée sur la fiche planète, sous le nom, dans le design existant.
   Questions :
   - La population est-elle seulement descriptive, ou doit-elle jouer (revenu, troupes, révolte) ?
   - Je rédige les 165 compositions depuis les prompts d'image : je t'en montre d'abord 5 pour valider le ton et la longueur ?
   - Aussi sur la fiche de planète de la carte, ou seulement sur la fiche planète ?

## Questions en suspens

- Item 1 : durée de la protection du secteur après le tuto.
- Prix de recrutement de l'Infiltrateur : valeur posée par moi, 150 cr (comme le Saboteur). D'accord, ou quel prix ?
- Item 3 : les trois questions ci-dessus.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
