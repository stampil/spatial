<?php
// The order that a link "Voyager" or a dragged unit stands for; with a destination, what the trip would be.
require_once 'inc/reponseJson.php';

session_write_close();
$depart = Depart::lire($Joueur, $_GET);
if(!isset($_GET['destination'])){
    echo json_encode($depart);
}
elseif($depart === null){
    echo json_encode(array('refus' => Depart::DEJA_PARTI));
}
else{
    echo json_encode($depart->apercu(new Planete((int) $_GET['destination'])));
}
