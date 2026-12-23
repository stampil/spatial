#!/usr/bin/env python3
"""Draws the damaged and the ruined state of every building from its own picture.

Usage: python3 -I tools/generer-ruines.py img/batiment
"""
import sys
from pathlib import Path

import numpy
from PIL import Image, ImageFilter

TAILLE = 320
DOSSIER_ABIME = 'abime'
DOSSIER_RUINE = 'ruine'
QUALITE = 82
SUIE = numpy.array([22, 18, 16], dtype=float)
BRAISE = numpy.array([255, 120, 30], dtype=float)
PIXEL_VISIBLE = 40
LARGEUR_DE_PAN = 13


def bruit(hasard, pas):
    """Smooth noise between 0 and 1, one hill every `pas` pixels."""
    cases = TAILLE // pas + 2
    grille = Image.fromarray((hasard.random((cases, cases)) * 255).astype('uint8'))
    valeurs = numpy.asarray(grille.resize((TAILLE, TAILLE), Image.BICUBIC), dtype=float)
    return (valeurs - valeurs.min()) / (valeurs.max() - valeurs.min())


def noircir(pixels, force):
    couleurs = pixels[..., :3]
    pixels[..., :3] = couleurs * (1 - force[..., None]) + SUIE * force[..., None]


def rougeoyer(pixels, force):
    couleurs = pixels[..., :3]
    pixels[..., :3] = couleurs * (1 - force[..., None]) + BRAISE * force[..., None]


def cadre(pixels):
    lignes, colonnes = numpy.nonzero(pixels[..., 3] > PIXEL_VISIBLE)
    return colonnes.min(), lignes.min(), colonnes.max(), lignes.max()


def flouter(masque, rayon):
    image = Image.fromarray((masque * 255).astype('uint8')).filter(ImageFilter.GaussianBlur(rayon))
    return numpy.asarray(image, dtype=float) / 255


def abimer(source, hasard):
    """Soot everywhere, and holes in the upper half with glowing edges."""
    pixels = source.copy()
    _, haut, _, bas = cadre(source)
    hauteur = (numpy.arange(TAILLE)[:, None] - haut) / (bas - haut)
    noircir(pixels, numpy.clip(bruit(hasard, 60) * 1.1 - 0.15, 0, 0.75))
    relief = bruit(hasard, 34) * 0.6 + bruit(hasard, 7) * 0.4
    trou = relief > 0.64 + numpy.clip(hauteur, 0, 1) * 0.25
    bord = flouter(trou, 5)
    noircir(pixels, numpy.clip(bord * 1.8, 0, 0.92))
    rougeoyer(pixels, numpy.where(trou, 0, numpy.clip(flouter(trou, 1.6) * 1.1 - 0.1, 0, 0.7)))
    pixels[..., 3] *= 1 - flouter(trou, 0.8)
    return pixels


def ruiner(source, hasard):
    """Only the foot of the walls stands, under the rubble of what was above."""
    gauche, haut, droite, bas = cadre(source)
    largeur = droite - gauche
    hauteur = bas - haut
    colonnes = numpy.arange(TAILLE)
    pans = numpy.repeat(hasard.random(TAILLE // LARGEUR_DE_PAN + 1), LARGEUR_DE_PAN)[:TAILLE]
    profil = bruit(hasard, 60)[0] * 0.45 + pans * 0.4 + bruit(hasard, 6)[0] * 0.15
    crete = bas - hauteur * (0.2 + 0.34 * profil)
    lignes = numpy.arange(TAILLE)[:, None]
    debout = (lignes > crete[None, :]).astype(float)
    pixels = source.copy()
    profondeur = numpy.clip((lignes - crete[None, :]) / (hauteur * 0.22), 0, 1)
    noircir(pixels, numpy.clip(0.88 - profondeur * 0.5 + bruit(hasard, 24) * 0.2, 0, 0.92))
    rougeoyer(pixels, numpy.clip(0.55 - abs(lignes - crete[None, :] - 3) / 5, 0, 1) * (bruit(hasard, 14) > 0.72))
    pixels[..., 3] *= flouter(debout, 0.7)
    ruine = Image.fromarray(pixels.clip(0, 255).astype('uint8'), 'RGBA')
    debris = source.copy()
    noircir(debris, numpy.full((TAILLE, TAILLE), 0.5))
    matiere = Image.fromarray(debris.clip(0, 255).astype('uint8'), 'RGBA')
    for _ in range(46):
        cote = int(hasard.integers(8, 26))
        x = int(hasard.integers(gauche, droite - cote))
        y = int(hasard.integers(haut + hauteur // 3, bas - cote))
        eclat = matiere.crop((x, y, x + cote, y + int(cote * 0.7))).rotate(float(hasard.random() * 360), expand=True, resample=Image.BICUBIC)
        ecart = hasard.normal(0, 0.2)
        ruine.alpha_composite(eclat, (
            int(numpy.clip(gauche + largeur * (0.5 + ecart) - cote / 2, 0, TAILLE - eclat.width)),
            int(numpy.clip(bas - hauteur * (0.12 + 0.2 * hasard.random() * (1 - abs(ecart))) - eclat.height / 2, 0, TAILLE - eclat.height)),
        ))
    return numpy.asarray(ruine, dtype=float)


def enregistrer(pixels, chemin):
    chemin.parent.mkdir(exist_ok=True)
    Image.fromarray(pixels.clip(0, 255).astype('uint8'), 'RGBA').save(chemin, quality=QUALITE, method=6)


def principal(dossier):
    for rang, chemin in enumerate(sorted(dossier.glob('*.webp'))):
        source = numpy.asarray(Image.open(chemin).convert('RGBA').resize((TAILLE, TAILLE), Image.LANCZOS), dtype=float)
        hasard = numpy.random.default_rng(rang)
        enregistrer(abimer(source, hasard), dossier / DOSSIER_ABIME / chemin.name)
        enregistrer(ruiner(source, hasard), dossier / DOSSIER_RUINE / chemin.name)


principal(Path(sys.argv[1]))
