<?php
Page::exigerJeton();
MyPDO::getInstance()->query("UPDATE joueur SET tuto_explication_lue=etape_tuto WHERE id=?",$Joueur->id);
Page::aller(Page::lien(Page::ACCUEIL_JOUEUR));
