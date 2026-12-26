<?php
// The order that a link "Voyager" stands for, so that the map can start it without being loaded again.
require_once 'inc/reponseJson.php';

session_write_close();
echo json_encode(Carte::ordreDeLaRequete($Joueur, $_GET));
