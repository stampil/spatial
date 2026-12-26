<?php
// What a ship, or a group of ships, and those on board have left to fire, then what it carries: one line per type.
$munitions = Vue::munitions(array_merge($porteurs, Vaisseau::chargement($porteurs)));
if($munitions !== ''){
?>
<br><?= $munitions ?>
<?php
}
foreach($embarquables as $typeEmbarque => $capacite){
?>
<br><?= Vue::note(Vaisseau::CATALOGUE[$typeEmbarque]['nom'].' '.($aBord[$typeEmbarque] ?? 0).'/'.$capacites[$typeEmbarque]) ?>
<?php } ?>
