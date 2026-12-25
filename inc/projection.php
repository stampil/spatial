<?php
$rapports = Tools::takeRapports();
$infos = Tools::takeInfos();
$nombreDeRapports = count($rapports) + count($infos);
$rang = 0;
?>
<div id="projection">
<?php if($nombreDeRapports > 0){ ?>
<div class="projection" aria-hidden="true">
    <div class="projection__volet projection__volet--haut"></div>
    <div class="projection__volet projection__volet--bas"></div>
    <div class="projection__penombre"></div>
    <svg class="projection__faisceau" viewBox="0 0 1380 652" preserveAspectRatio="none">
        <defs>
            <radialGradient id="projection-cone" gradientUnits="userSpaceOnUse" cx="690" cy="588" r="560">
                <stop offset="0" stop-color="currentColor" stop-opacity=".85"></stop>
                <stop offset=".12" stop-color="currentColor" stop-opacity=".34"></stop>
                <stop offset=".5" stop-color="currentColor" stop-opacity=".12"></stop>
                <stop offset="1" stop-color="currentColor" stop-opacity="0"></stop>
            </radialGradient>
        </defs>
        <path d="M646 588L60 470V20H1320V470L734 588z" fill="url(#projection-cone)"></path>
        <path d="M668 588L330 20H470L684 588zM700 588L880 20H960L712 588z" fill="url(#projection-cone)" opacity=".5"></path>
    </svg>
    <div class="projection__projecteur"></div>
</div>
<?php
}
foreach($rapports as $rapport){
    $rang++;
    require 'inc/rapport.php';
}
foreach($infos as $info){
    $rang++;
    require 'inc/info.php';
}
?>
</div>
