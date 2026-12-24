#!/usr/bin/env python3
"""Cuts a sheet of nine pictures made from nine intact pictures of the game, each one in the place of its original.

Usage: python3 -I tools/decouper-planche.py <sheet> <folder of the state: abime, ruine> <intact picture> ... (nine, "-" skips a cell)
"""
import importlib.util
import sys
from pathlib import Path

from PIL import Image

COLONNES = 3
# In the reference sheets a picture fills 640 of the 680 pixels of its cell.
PART_DE_LA_CASE = 640 / 680
TAILLE = 320
QUALITE = 85
CASE_IGNOREE = '-'
VOILE = 10


def charger_detourage():
    chemin = Path(__file__).resolve().parent / 'detourer-magenta.py'
    spec = importlib.util.spec_from_file_location('detourer_magenta', chemin)
    module = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(module)
    return module


def retirer_le_voile(image):
    """Drops the faint veil a cut-out can leave far from the picture."""
    image.putalpha(image.getchannel('A').point(lambda valeur: 0 if valeur < VOILE else valeur))
    return image


def main():
    if len(sys.argv) != 3 + COLONNES * COLONNES:
        sys.exit(__doc__)
    planche = retirer_le_voile(charger_detourage().detourer(Image.open(sys.argv[1])))
    case = planche.width / COLONNES
    cote = case * PART_DE_LA_CASE
    marge = (case - cote) / 2
    for rang, originale in enumerate(sys.argv[3:]):
        if originale == CASE_IGNOREE:
            continue
        gauche = (rang % COLONNES) * case + marge
        haut = (rang // COLONNES) * case + marge
        image = planche.resize((TAILLE, TAILLE), Image.LANCZOS, box=(gauche, haut, gauche + cote, haut + cote))
        sortie = Path(originale).parent / sys.argv[2] / Path(originale).name
        sortie.parent.mkdir(exist_ok=True)
        image.save(sortie, quality=QUALITE, method=6)


main()
