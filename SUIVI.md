# SUIVI

## À faire

- Refonte de l'interface du jeu sur le design v2 (`maquette/index.html`) : « Oui, refonte du jeu » (07/12, réponse à « le jeu lui-même n'a pas changé, faut-il refaire l'interface du jeu sur ce design ? »). Plan, écran par écran, chaque écran vérifié en bureau et en mobile (sous 600 px) avant le suivant :
  1. cadre commun : barre de ressources en haut, rail à gauche en bureau, barre de navigation en bas en mobile, couleurs et polices de la maquette ;
  2. carte (sans panneau) et vue Système ;
  3. QG ;
  4. colonies et fiche de planète ;
  5. flottes ;
  6. persos et fiche de perso ;
  7. camps ;
  8. les pages absentes de la maquette (journal, accueil, connexion, inscription, fiches joueur) reprennent le cadre et les styles communs, contenu inchangé.
  Le tuto (flèche, missions) et le robot `tools/test-tuto.cjs` suivent la refonte : le robot repasse tout le tuto à la fin. Publication : « A, branche à part » (07/12) : refonte sur la branche `refonte-v2`, partie de `revival`, publiée d'un bloc quand tout est fini ; le site garde l'ancien design d'ici là, et les correctifs urgents continuent sur `revival`.

## Questions en suspens

Aucune.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
