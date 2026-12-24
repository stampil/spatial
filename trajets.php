<?php
// The trips of the other players, which the map asks for while it is open.
require_once 'inc/reponseJson.php';

session_write_close();
echo json_encode(Carte::trajetsDesAutres($Joueur));
