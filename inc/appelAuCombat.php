<div class="voile-de-bataille" id="appel" data-adresse="combat.php" data-page="<?= Page::lien(Page::COMBAT) ?>"
    data-cle-jeton="<?= CSRF_KEY ?>" data-jeton="<?= htmlspecialchars($_SESSION[CSRF_KEY]) ?>" role="alertdialog" aria-label="Bataille" hidden></div>
<a class="combat-en-cours" id="combat-en-cours" hidden>Combat en cours</a>
