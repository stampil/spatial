<?php
Page::exigerJeton();
MyPDO::getInstance()->query("UPDATE joueur SET aide_icones_masquee=1 WHERE id=?",$Joueur->id);
Page::aller(Page::lien(Page::ACCUEIL_JOUEUR));
