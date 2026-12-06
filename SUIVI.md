# SUIVI

## À faire

- « non c bon je la voi. par contre la time line en mobile les encart a gauche sont bouffé revoi le responsive design sur mobile » (06/12) : pas de numéro de version sur les images. Reproduit en 375 px : une carte sur deux (celles qui sont à droite sur ordinateur) reste décalée de 64 px vers la gauche, par-dessus la ligne et coupée au bord de l'écran. Cause : dans css/welcome.css, la règle mobile qui fait entrer ces cartes par la gauche vient après la règle « carte apparue » et l'écrase, donc la carte ne revient jamais à sa place. Proposé : limiter cette règle mobile aux cartes pas encore apparues (`:not(.frise__etape--visible)`), puis repasser toute la frise en 320, 375 et 414 px de large.

## Questions en suspens

Aucune.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
