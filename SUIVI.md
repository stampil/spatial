# SUIVI

## À faire

- « fait un générateur de phrase pour la diplomatie, que pendant la diplomatie en cours on vois par ex nom du joueur rencontre une delegation, soudoie un haut fonctinnaire, offre du pain au peuple etc il faut plein de cominaison pour que sa soit assez diversifier » (06/12). Proposé :
  - où : sur la fiche du perso, sous « Fin de la diplomatie : compte à rebours », une ligne en italique qui change toutes les 5 secondes avec un fondu, tant que la diplomatie (conquête ou apaisement) dure ; rien pendant un sabotage de bouclier ;
  - comment : un script propre à la page (`js/affichePerso.js`, chargé tout seul pour cette page) assemble « nom du perso + verbe + interlocuteur + circonstance », par exemple « Vexa soudoie un haut fonctionnaire dans un bar du spatioport. », « Vexa reçoit une délégation de mineurs au palais du gouverneur. » ; plus des actions complètes pour le peuple : « Vexa offre du pain au peuple sur la place centrale. » ;
  - variété : environ 20 verbes × 25 interlocuteurs × 20 circonstances, soit près de 10 000 phrases, plus une vingtaine d'actions pour le peuple ; jamais deux fois la même phrase de suite ;
  - grammaire : uniquement des verbes qui prennent un complément direct (rencontre, soudoie, flatte, reçoit, rassure…) pour qu'aucune combinaison ne donne une faute (« de les chefs ») ;
  - le perso est nommé par son nom de perso (celui qui mène la diplomatie), pas par le nom du joueur.

## Questions en suspens

Aucune.

## Mis en pause

« les prompt planete tu met tout en pose arrete d'en parler » (06/12) : textures à régénérer plus tard, soit tout le reste de la section « à reformuler » de tools/prompts-images.md, plus les 14 prompts jamais intégrés (planete-110b, 173, 182, 184, 189, 191, 197, 212, 226, 232, 242, 251, 256, 268).
