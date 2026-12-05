# SUIVI

## À faire

1. Durée de l'exploration en tutoriel. Instruction (05/12) : « pour le tuto seulement le vaisseau de reco doit prendre que 15sec », précisée : « explo vers l'inconu ». Compris : pour un joueur en tutoriel seulement (`enTuto()`), l'exploration « vers l'inconnu » (action Chercher) dure 15 s au lieu de 90 s. Un seul endroit à changer : `Vaisseau::dureeExpedition` (inc/class/Vaisseau.class.php:139), qui sert aussi au message de départ ; une constante nommée pour les 15 s. Hors tutoriel : inchangé (450 s). Attend « go ».

## Questions en suspens

Aucune.

## Mis en pause

Textures à régénérer plus tard : le reste de la section « à reformuler » de tools/prompts-images.md.
