# SUIVI

## À faire

- « je vois tjrs pas l'illustration de la cité forteresse du vrai site sur le mie dans la time line ! » (06/12) : la nouvelle image est bien en ligne (envoyée par la publication de 11:46, « File replace: img/univers/eckume.jpg »). Le navigateur garde l'ancienne en cache, parce que son adresse n'a pas changé ; Ctrl+F5 la montre tout de suite. Le CSS et le JS ont déjà un numéro de version dans leur adresse (`Vue::ressource`, `?v=` + date du fichier), mais pas les images. Proposé : faire passer toutes les adresses d'images par `Vue::ressource` (frise, fonds, bandeaux, vaisseaux, icônes, logos, textures des planètes, logo ECKUME), pour qu'une image remplacée s'affiche chez tout le monde sans vider le cache.

## Questions en suspens

Aucune.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
