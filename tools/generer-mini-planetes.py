#!/usr/bin/env python3
"""Usage: generer-mini-planetes.py [number ...].
Generates the small globes of the galaxy (img/texture/mini) from the planet textures: every texture, or only the given ones.
Each globe is the middle of its texture wrapped on a sphere, lit from the right like the large ones."""
import os
import sys

import numpy
from PIL import Image

RACINE = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DOSSIER = os.path.join(RACINE, 'img', 'texture')
DOSSIER_MINI = os.path.join(DOSSIER, 'mini')
COTE = 96
# Drawn larger then reduced, for a smooth edge.
SURECHANTILLONNAGE = 3
QUALITE = 82
LUMIERE = (0.62, -0.18, 0.76)
OMBRE_MINIMUM = 0.16


def globe(texture):
    cote = COTE * SURECHANTILLONNAGE
    axe = (numpy.arange(cote) + 0.5) / cote * 2 - 1
    x, y = numpy.meshgrid(axe, axe)
    distance = x * x + y * y
    dedans = distance <= 1
    z = numpy.sqrt(numpy.where(dedans, 1 - distance, 0))
    hauteur, largeur = texture.shape[:2]
    colonne = (numpy.arctan2(x, z) / (2 * numpy.pi) + 0.5) * (largeur - 1)
    ligne = (numpy.arcsin(numpy.clip(y, -1, 1)) / numpy.pi + 0.5) * (hauteur - 1)
    couleurs = texture[ligne.astype(int), colonne.astype(int)].astype(float)
    eclairage = numpy.clip(x * LUMIERE[0] + y * LUMIERE[1] + z * LUMIERE[2], 0, 1)
    couleurs *= (OMBRE_MINIMUM + (1 - OMBRE_MINIMUM) * eclairage)[..., None] * 1.25
    image = numpy.dstack([numpy.clip(couleurs, 0, 255), dedans * 255]).astype('uint8')
    return Image.fromarray(image, 'RGBA').resize((COTE, COTE), Image.LANCZOS)


def principal():
    os.makedirs(DOSSIER_MINI, exist_ok=True)
    noms = sys.argv[1:] or [os.path.splitext(nom)[0] for nom in os.listdir(DOSSIER) if nom.endswith('.jpg')]
    for nom in noms:
        with Image.open(os.path.join(DOSSIER, nom + '.jpg')) as image:
            texture = numpy.asarray(image.convert('RGB').resize((480, 240), Image.LANCZOS))
        globe(texture).save(os.path.join(DOSSIER_MINI, nom + '.webp'), quality=QUALITE)
    print(len(noms), 'globes')


if __name__ == '__main__':
    principal()
