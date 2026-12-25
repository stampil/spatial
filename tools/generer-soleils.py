#!/usr/bin/env python3
"""Usage: generer-soleils.py [output folder].
Generates the suns of the map (img/soleil): for each star colour, a burning disc and two crowns of lava that the page turns against each other. 3D noise sampled on the sphere for the disc, and along the rays for the crowns."""
import colorsys
import os
import sys

import numpy
from PIL import Image
from scipy.ndimage import gaussian_filter, map_coordinates

COTE_COEUR = 256
COTE_LAVE = 512
# How far each crown goes, in radii of the disc: the page draws both at the first value.
ETENDUES_LAVE = (2.45, 2.63)
GRAINE = 3046
TAILLE_RESEAU = 48
NOMBRE_DE_RESEAUX = 3
OCTAVES = 5
PERSISTANCE = 0.55
DECALAGE_OCTAVE = 7.3
QUALITE_COEUR = 90
QUALITE_LAVE = 84

# hue, saturation, then how far the hue drifts and how much it saturates towards the cold edge of the flames.
ETOILES = {
    'bleu': (0.632, 0.39, 0.0, 1.0),
    'azur': (0.575, 0.21, 0.0, 0.62),
    'blanc': (0.62, 0.06, 0.0, 0.5),
    'or': (0.125, 0.34, -0.055, 1.0),
    'orange': (0.083, 0.58, -0.045, 1.0),
    'rouge': (0.048, 0.64, -0.03, 1.0),
}
PALIERS_DE_CHALEUR = (0.0, 0.22, 0.46, 0.74, 1.0)

hasard = numpy.random.default_rng(GRAINE)


def creer_reseau():
    reseau = gaussian_filter(hasard.standard_normal((TAILLE_RESEAU,) * 3), 1.0, mode='wrap')
    return reseau / reseau.std()


RESEAUX = [creer_reseau() for _ in range(NOMBRE_DE_RESEAUX)]


def couleurs_de(teinte, saturation, derive, force):
    """From the cold edge of the flames to the white heart."""
    def couleur(decalage, saturation_voulue, valeur):
        return colorsys.hsv_to_rgb((teinte + decalage) % 1, min(1, saturation_voulue), valeur)

    return (
        couleur(derive * 1.3, (saturation + 0.7) * force, 0.16),
        couleur(derive, (saturation + 0.62) * force, 0.62),
        couleur(derive * 0.6, (saturation + 0.42) * force, 0.98),
        couleur(0, saturation * 1.05, 1),
        couleur(0, saturation * 0.18, 1),
    )


def colorer(chaleur, couleurs):
    canaux = [numpy.interp(chaleur, PALIERS_DE_CHALEUR, [couleur[canal] for couleur in couleurs]) for canal in range(3)]
    return numpy.dstack(canaux)


def bruit(point, frequence, reseau):
    coordonnees = [(axe * frequence) % TAILLE_RESEAU for axe in point]
    return map_coordinates(RESEAUX[reseau], coordonnees, order=1, mode='grid-wrap')


def turbulence(point, frequence, octaves=OCTAVES, reseau=0, veines=False):
    somme = 0
    amplitude = 1
    total = 0
    for octave in range(octaves):
        decale = [axe + DECALAGE_OCTAVE * octave for axe in point]
        valeur = bruit(decale, frequence * 2 ** octave, reseau)
        if veines:
            somme = somme + amplitude * (1 - numpy.abs(valeur) * 1.25)
        else:
            somme = somme + amplitude * valeur * 0.5
        total += amplitude
        amplitude *= PERSISTANCE
    return somme / total


def tordre(point, frequence, force):
    return [axe + turbulence(point, frequence, 3, reseau) * force for reseau, axe in enumerate(point)]


def en_image(chaleur, opacite, couleurs):
    pixels = numpy.dstack([colorer(numpy.clip(chaleur, 0, 1), couleurs), numpy.clip(opacite, 0, 1)])
    return Image.fromarray((pixels * 255).astype('uint8'))


def creer_coeur(couleurs, depart):
    y, x = numpy.mgrid[-1:1:COTE_COEUR * 1j, -1:1:COTE_COEUR * 1j]
    rayon = numpy.hypot(x, y)
    hauteur = numpy.sqrt(numpy.clip(1 - rayon * rayon, 0, 1))
    point = tordre([x + depart, y + depart * 2, hauteur + 3], 3, 0.35)
    veines = numpy.clip(turbulence(point, 4.2, veines=True), 0, 1)
    cellules = turbulence(point, 2.2, 4, reseau=1)
    chaleur = 0.6 + 0.44 * veines ** 1.6 + 0.3 * cellules
    chaleur = chaleur * (0.6 + 0.52 * hauteur ** 0.6) + 0.2 * numpy.exp(-(rayon / 0.62) ** 2)
    return en_image(chaleur, numpy.clip((1 - rayon) / 0.07, 0, 1) ** 0.8, couleurs)


def creer_lave(couleurs, depart, etendue):
    y, x = numpy.mgrid[-etendue:etendue:COTE_LAVE * 1j, -etendue:etendue:COTE_LAVE * 1j]
    rayon = numpy.hypot(x, y)
    distance = (rayon - 1) / (etendue - 1)
    angle = numpy.arctan2(y, x) + 0.55 * distance
    rayon_x = numpy.cos(angle)
    rayon_y = numpy.sin(angle)
    point = tordre([rayon_x * 1.5 + depart, rayon_y * 1.5 + depart, rayon * 0.42 + depart * 3], 3.2, 0.42)
    filaments = numpy.clip(turbulence(point, 3.4, veines=True), 0, 1)
    gerbes = turbulence([rayon_x + depart, rayon_y - depart, numpy.full_like(rayon, depart)], 2.1, 3, reseau=2)
    portee = 0.2 + 0.62 * (0.5 + 0.5 * numpy.clip(gerbes * 2.1, -1, 1))
    flammes = numpy.clip(1 - distance / portee, 0, 1) ** 1.05 * (0.2 + 1.05 * filaments ** 1.9)
    lueur = numpy.exp(-numpy.clip(distance, 0, None) * 5.2) * 0.5
    chaleur = numpy.clip(flammes + lueur, 0, 1)
    opacite = numpy.clip(chaleur * 1.75, 0, 1) ** 1.15
    opacite = opacite * numpy.clip((1 - distance) / 0.12, 0, 1) * numpy.clip((rayon - 0.6) / 0.3, 0, 1)
    return en_image(chaleur + 0.06, opacite, couleurs)


def main():
    dossier = sys.argv[1] if len(sys.argv) > 1 else os.path.join(os.path.dirname(__file__), '..', 'img', 'soleil')
    os.makedirs(dossier, exist_ok=True)
    for rang, (nom, reglages) in enumerate(ETOILES.items()):
        couleurs = couleurs_de(*reglages)
        creer_coeur(couleurs, 1.7 + rang * 2.3).save(os.path.join(dossier, nom + '.webp'), quality=QUALITE_COEUR)
        for numero, etendue in enumerate(ETENDUES_LAVE, 1):
            lave = creer_lave(couleurs, 4.1 * numero + rang * 3.7, etendue)
            lave.save(os.path.join(dossier, nom + '-lave-' + str(numero) + '.webp'), quality=QUALITE_LAVE)


if __name__ == '__main__':
    main()
