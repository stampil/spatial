<?php
$envois = Depart::vers($Joueur, $planete);
if(count($envois) > 0){
?>
<section class="panneau">
    <h2 class="panneau__titre"><?= Icone::html(Icone::VOYAGER) ?>Envoyer</h2>
    <?php
    foreach($envois as $envoi){
        $provenance = new Planete($envoi['depart']->planete);
    ?>
    <?= Vue::formulaire(Page::DEPLACER, $envoi['ordre'] + array('destination' => $planete->id), 'envoi') ?>
        <?= Vue::imageVaisseau(Vue::duPlusGros($envoi['depart']->types())[0], $Joueur->id_camp) ?>
        <span class="envoi__nom"><strong><?= htmlspecialchars($envoi['depart']->libelle) ?></strong><small><?= htmlspecialchars($provenance->nomComplet()) ?></small></span>
        <?= Vue::boutonTexte(Icone::VOYAGER, Tools::chrono($envoi['secondes']), Vue::BOUTON_TONAL, ' aria-label="Envoyer '.htmlspecialchars($envoi['depart']->libelle).'"'.Tuto::cible(Tuto::CLE_ENVOYER.$planete->id)) ?>
    </form>
    <?php } ?>
</section>
<?php } ?>
