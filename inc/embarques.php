<?php
// What a ship, or a group of ships, carries: one line per type.
foreach($embarquables as $typeEmbarque => $capacite){
?>
<br><?= Vue::note(Vaisseau::CATALOGUE[$typeEmbarque]['nom'].' '.($aBord[$typeEmbarque] ?? 0).'/'.$capacites[$typeEmbarque]) ?>
<?php } ?>
