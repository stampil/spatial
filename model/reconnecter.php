<?php
$infos = Joueur::connecterParJeton(Page::texteRecu('jeton'));
ob_clean();
if($infos === null){
    http_response_code(HTTP_NON_AUTORISE);
    exit();
}
(new Joueur($infos->id))->ouvrirSession();
exit();
