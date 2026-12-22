<?php

class DescriptionPlanete {

    const MILIEU_SANS_AIR = 'sans-air';
    const MILIEU_ROCHE = 'roche';
    const MILIEU_MINIER = 'minier';
    const MILIEU_TOXIQUE = 'toxique';
    const MILIEU_VOLCANIQUE = 'volcanique';
    const MILIEU_CRISTAL = 'cristal';
    const MILIEU_GLACE = 'glace';
    const MILIEU_TOUNDRA = 'toundra';
    const MILIEU_DESERT = 'desert';
    const MILIEU_MARAIS = 'marais';
    const MILIEU_JUNGLE = 'jungle';
    const MILIEU_OCEAN = 'ocean';
    const MILIEU_TEMPERE = 'tempere';
    const MILIEU_AGRICOLE = 'agricole';
    const MILIEU_INDUSTRIEL = 'industriel';
    const MILIEU_URBAIN = 'urbain';
    const MILIEU_GAZEUX = 'gazeux';
    // Keyed by texture file number (img/texture/<n>.jpg): the composition never changes for a given skin.
    const COMPOSITIONS = array(
        1 => array('milieu' => self::MILIEU_SANS_AIR, 'texte' => 'Roche grise criblée de cratères, sans atmosphère ; de la glace bleue dort au fond des plus grands, et des dépôts de fer rouillé tachent les plaines.', 'habitat' => 'sous des dômes pressurisés'),
        2 => array('milieu' => self::MILIEU_MINIER, 'texte' => 'Roche bleue veinée de minerais verts et orangés, creusée de mines à ciel ouvert reliées par des routes ; quelques lacs de sel blanchissent les bas-fonds.', 'habitat' => 'dans les cités-puits des mines'),
        3 => array('milieu' => self::MILIEU_TOXIQUE, 'texte' => 'Croûte de soufre jaune, déchirée de coulées sombres encore tièdes ; l\'air empeste et brûle la gorge.', 'habitat' => 'dans des abris scellés'),
        4 => array('milieu' => self::MILIEU_OCEAN, 'texte' => 'Un océan profond couvre presque tout ; quelques îles vertes aux sommets enneigés, et de longues spirales de nuages.', 'habitat' => 'dans des cités flottantes et sur les îles'),
        5 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Désert de sable rose fendu de canyons rouges ramifiés ; des glaciers bleutés coiffent les rares massifs.', 'habitat' => 'au fond des canyons'),
        6 => array('milieu' => self::MILIEU_VOLCANIQUE, 'texte' => 'Croûte de basalte noir fendue de veines de lave orange et de fissures givrées bleues ; des panaches de vapeur blanche montent des évents.', 'habitat' => 'sur les plateaux de basalte refroidi'),
        7 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Plaine noire de cendres traversée d\'un unique fleuve d\'or pâle qui serpente d\'un bout à l\'autre ; des calottes blanches coiffent les pôles.', 'habitat' => 'le long du fleuve d\'or'),
        8 => array('milieu' => self::MILIEU_SANS_AIR, 'texte' => 'Roche grise et lisse, usée par des milliards d\'impacts ; de vieux cratères à demi effacés et de longues rides de compression.', 'habitat' => 'sous des dômes enterrés'),
        9 => array('milieu' => self::MILIEU_TOUNDRA, 'texte' => 'Steppes ocre et brunes semées de lacs bleu-vert, de plaques de neige et de bosquets sombres.', 'habitat' => 'dans des villages de pierre au bord des lacs'),
        10 => array('milieu' => self::MILIEU_OCEAN, 'texte' => 'Mer sombre semée d\'îles vertes et de bancs de sable clair ; des récifs turquoise ourlent les côtes.', 'habitat' => 'sur les îles et dans des ports sur pilotis'),
        11 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Plaines de sel craquelées, ocre et orange, tachées de lacs rouge sang chargés de fer.', 'habitat' => 'autour des salines'),
        12 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Désert fauve traversé de rivières vertes ; des champs circulaires irrigués et des bassins turquoise jalonnent leurs rives.', 'habitat' => 'le long des rivières irriguées'),
        13 => array('milieu' => self::MILIEU_VOLCANIQUE, 'texte' => 'Roche sombre craquelée de failles de lave et de fissures bleu vif où suinte un gaz froid.', 'habitat' => 'dans des forteresses bâties sur les rares plateaux stables'),
        14 => array('milieu' => self::MILIEU_MINIER, 'texte' => 'Roche sombre et cratérisée, où des grappes de dômes argentés bordent d\'immenses fosses en gradins.', 'habitat' => 'dans les grappes de dômes'),
        15 => array('milieu' => self::MILIEU_AGRICOLE, 'texte' => 'Continents entièrement cultivés, damier de champs verts et blonds bordé d\'une mer peu profonde.', 'habitat' => 'dans des bourgs agricoles reliés par des routes'),
        16 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Banquise blanche et bleue, crevée de puits sombres et de réseaux de fissures où l\'eau regèle.', 'habitat' => 'dans des stations creusées sous la glace'),
        17 => array('milieu' => self::MILIEU_INDUSTRIEL, 'texte' => 'Désert fauve quadrillé de champs de panneaux solaires et de grandes antennes paraboliques ; quelques salines blanches.', 'habitat' => 'dans des cités-dortoirs entre les centrales'),
        18 => array('milieu' => self::MILIEU_CRISTAL, 'texte' => 'Plateaux de cristal rose entaillés de gouffres violets ; des bassins turquoise brillent au creux des failles.', 'habitat' => 'dans des galeries creusées sous les plateaux'),
        19 => array('milieu' => self::MILIEU_TOXIQUE, 'texte' => 'Croûte jaune et orange marbrée de crêtes noires, avec de rares lacs turquoise ; du givre s\'accroche aux pôles.', 'habitat' => 'sous abri, près des lacs turquoise'),
        20 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Désert rouille sillonné de canyons, strié de longues traînées de poussière noire soufflées par les vents.', 'habitat' => 'dans des villes creusées dans les falaises'),
        21 => array('milieu' => self::MILIEU_JUNGLE, 'texte' => 'Forêt continue d\'un vert profond, à peine percée de lacs sombres et de rivières sinueuses ; des bancs de brume flottent au-dessus.', 'habitat' => 'dans des villes perchées dans la canopée'),
        22 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Plaine pâle étoilée de cratères d\'où rayonnent de longues fractures ; leurs fonds gelés abritent des lacs roses et bleus.', 'habitat' => 'au bord des lacs de cratère'),
        23 => array('milieu' => self::MILIEU_URBAIN, 'texte' => 'Une ville continue couvre les terres, quadrillée de grandes avenues vertes ; la forêt ne survit qu\'en lisière.', 'habitat' => 'dans des tours qui ne dorment jamais'),
        24 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Terres arides et ravinées, brunes et beiges, plissées de crêtes à perte de vue.', 'habitat' => 'dans des hameaux à l\'abri des crêtes'),
        25 => array('milieu' => self::MILIEU_INDUSTRIEL, 'texte' => 'Roche noire couverte d\'un tissu d\'usines et de dômes, piquée de cratères que l\'industrie contourne.', 'habitat' => 'dans les blocs ouvriers entre les usines'),
        26 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Roche grise et brune poudrée de givre, creusée de lits de rivières asséchées ; de larges calottes glaciaires aux pôles.', 'habitat' => 'dans des abris chauffés au fond des anciens lits'),
        27 => array('milieu' => self::MILIEU_OCEAN, 'texte' => 'Océan vert d\'eau où flottent des anneaux de plateformes autour de grandes îles artificielles reliées par des passerelles.', 'habitat' => 'sur les plateformes flottantes'),
        28 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Désert rouge et brun fait de mesas, de cratères et de vastes cuvettes sombres.', 'habitat' => 'au pied des mesas'),
        29 => array('milieu' => self::MILIEU_ROCHE, 'texte' => 'Immenses dalles de roche pâle veinées de rose et de bleu, comme un marbre fendu à l\'échelle d\'un monde.', 'habitat' => 'dans des cités taillées dans la pierre'),
        30 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Un seul long continent de forêts et de déserts dorés borde un océan sombre ; la banquise ferme les pôles.', 'habitat' => 'sur la côte du grand continent'),
        31 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Désert orange taillé en terrasses, où des cônes d\'alluvions blancs s\'étalent au pied des reliefs ; quelques gouffres noirs percent le sol.', 'habitat' => 'dans des villes en terrasses'),
        32 => array('milieu' => self::MILIEU_TOUNDRA, 'texte' => 'Toundra grise et verte parcourue de rivières tressées, sous des chaînes de montagnes enneigées.', 'habitat' => 'dans des villages de rondins le long des rivières'),
        33 => array('milieu' => self::MILIEU_CRISTAL, 'texte' => 'Plaine grise piquée de cratères où poussent des amas de cristaux violets et cyan.', 'habitat' => 'dans des colonies minières au bord des cratères'),
        34 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Continents verts aux chaînes enneigées, rivages turquoise et déserts clairs ; des îles volcaniques au large et la banquise aux pôles.', 'habitat' => 'dans des villes côtières et des vallées fertiles'),
        35 => array('milieu' => self::MILIEU_ROCHE, 'texte' => 'Champs d\'obsidienne noire brisés en éclats, parcourus d\'un réseau de fissures claires.', 'habitat' => 'sous des voûtes d\'obsidienne taillée'),
        36 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Une calotte de glace bleutée couvre tout, plissée de crêtes et de sillons par la pression.', 'habitat' => 'dans des stations sous la glace'),
        37 => array('milieu' => self::MILIEU_GAZEUX, 'texte' => 'Bandes de nuages ocre et crème balayées de tempêtes ; aucun sol visible sous les couches.', 'habitat' => 'dans des cités flottant dans les hautes couches'),
        38 => array('milieu' => self::MILIEU_MARAIS, 'texte' => 'Marais sombres vert-de-gris et violets, constellés d\'étangs circulaires et de rivières noires.', 'habitat' => 'dans des villes sur pilotis'),
        39 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Prairies pâles, vertes et crème, traversées de larges bandes de végétation violette.', 'habitat' => 'dans des villages dispersés au milieu des prairies'),
        40 => array('milieu' => self::MILIEU_TOUNDRA, 'texte' => 'Hauts plateaux fauves traversés de rivières tressées turquoise, semés d\'étangs bleus sous des sommets enneigés.', 'habitat' => 'dans des villages de bergers au bord des rivières'),
        41 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Hautes terres brunes ouvertes par un grand rift sombre, où dorment des lacs roses et des croûtes de sel blanc.', 'habitat' => 'sur les rebords du rift'),
        42 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Croûte de sel blanc tachée de mares rouges et vertes, bordée de hautes terres brunes.', 'habitat' => 'dans des villes bâties en blocs de sel'),
        43 => array('milieu' => self::MILIEU_ROCHE, 'texte' => 'Labyrinthe de roche grise et noire balayé de traînées de poussière pâle ; des mares sombres stagnent dans les creux.', 'habitat' => 'dans des abris au creux des roches'),
        44 => array('milieu' => self::MILIEU_URBAIN, 'texte' => 'Une mégapole sombre couvre tout le sol, fendue de failles de lave ; des nuages de fumée brune flottent au-dessus.', 'habitat' => 'dans des tours scellées contre les fumées'),
        45 => array('milieu' => self::MILIEU_TOXIQUE, 'texte' => 'Une ceinture de montagnes grises sépare deux plaines de soufre jaune tachées de mares rouges.', 'habitat' => 'dans des cités accrochées aux flancs des montagnes'),
        46 => array('milieu' => self::MILIEU_CRISTAL, 'texte' => 'Terrasses minérales concentriques, roses, vertes et jaunes, ponctuées de vasques turquoise.', 'habitat' => 'sur les gradins des terrasses'),
        47 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Désert beige fendu d\'une longue faille sombre, où luisent du sel rose et des coulées incandescentes.', 'habitat' => 'le long des lèvres de la faille'),
        48 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Roche sombre et rouille rayée de longues bandes de givre bleu ; de la glace remplit les petits cratères.', 'habitat' => 'dans des abris enterrés sous le givre'),
        49 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Terres brunes et grises ravinées de réseaux de rivières noires, avec de rares taches vertes et des salines blanches.', 'habitat' => 'près des taches vertes, le long des rivières'),
        50 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Désert rouge hérissé de massifs volcaniques noirs ; des routes y relient de petits avant-postes.', 'habitat' => 'dans des avant-postes reliés par des routes'),
        51 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Plaines beiges et grises où rayonnent des réseaux de ravines sombres ; des lacs de sel blanc dorment au fond des cuvettes.', 'habitat' => 'au bord des lacs de sel'),
        52 => array('milieu' => self::MILIEU_GAZEUX, 'texte' => 'Bandes de nuages beige et sable, calmes et sans fin ; aucun sol n\'apparaît.', 'habitat' => 'dans des stations suspendues sous des ballons'),
        53 => array('milieu' => self::MILIEU_OCEAN, 'texte' => 'Un continent rouille aux sommets blancs émerge d\'un océan sombre, entouré de hauts-fonds turquoise et d\'îlots.', 'habitat' => 'sur les côtes du continent rouille'),
        54 => array('milieu' => self::MILIEU_INDUSTRIEL, 'texte' => 'Terres brunes couvertes de carcasses rouillées alignées par milliers ; des mares noires et des plaques de poussière blanche entre les épaves.', 'habitat' => 'dans des quartiers de tôles de récupération'),
        55 => array('milieu' => self::MILIEU_SANS_AIR, 'texte' => 'Poussière grise et claire, éclaboussée de cratères noirs aux rayons sombres.', 'habitat' => 'dans des bases creusées sous la poussière'),
        56 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Terres rouille balayées de longues traînées de neige tourbillonnantes.', 'habitat' => 'dans des villes abritées du blizzard'),
        57 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Plaine rose pâle striée de lignes d\'écoulement anciennes, coupée d\'une longue faille sombre.', 'habitat' => 'à l\'ombre de la grande faille'),
        58 => array('milieu' => self::MILIEU_URBAIN, 'texte' => 'Une cité circulaire couvre la planète, anneau après anneau, ponctuée de bassins ronds et de parcs.', 'habitat' => 'dans les anneaux de la cité'),
        59 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Glace bleu pâle percée de crêtes de roche brune et de cratères aux remparts nets.', 'habitat' => 'dans des cratères couverts de verrières'),
        60 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Plaines de sable beige griffées de fins réseaux de ravines sombres.', 'habitat' => 'dans des oasis creusées sous le sable'),
        61 => array('milieu' => self::MILIEU_VOLCANIQUE, 'texte' => 'Croûte noire découpée en plaques par un réseau de lave rouge vif.', 'habitat' => 'dans des bastions blindés sur les plaques les plus épaisses'),
        62 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Plaines rosées sous des voiles de poussière, hérissées de rares buttes isolées et fendues de crevasses.', 'habitat' => 'au pied des buttes'),
        63 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Poussière brune et fauve brassée par des tempêtes qui ne retombent jamais.', 'habitat' => 'dans des abris enterrés contre les tempêtes'),
        64 => array('milieu' => self::MILIEU_MARAIS, 'texte' => 'Tourbières brunes et vertes criblées de lacs noirs, sous un ciel bas et gris.', 'habitat' => 'dans des villages sur pilotis'),
        65 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Glace pâle teintée de rose, veinée de fissures bleu nuit et piquée de petits cratères.', 'habitat' => 'dans des stations sous la banquise'),
        66 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Un immense œil de roche fait d\'anneaux concentriques beiges et blancs couvre presque tout un hémisphère.', 'habitat' => 'sur les anneaux extérieurs de l\'œil'),
        67 => array('milieu' => self::MILIEU_CRISTAL, 'texte' => 'Croûte violette et magenta marbrée de veines blanches, comme un cristal géant.', 'habitat' => 'dans des galeries taillées dans le cristal'),
        68 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Glaciers et montagnes enneigées plongent dans des fjords sombres semés d\'icebergs.', 'habitat' => 'au fond des fjords'),
        69 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Continents verts et bruns découpés par des mers intérieures aux hauts-fonds turquoise.', 'habitat' => 'dans des villes portuaires des mers intérieures'),
        70 => array('milieu' => self::MILIEU_TOXIQUE, 'texte' => 'Une atmosphère orange et dorée, épaisse et brûlante, cache entièrement le sol.', 'habitat' => 'dans des cités flottant au-dessus des nuages acides'),
        71 => array('milieu' => self::MILIEU_GAZEUX, 'texte' => 'Bandes de nuages bleus agités de remous, au-dessus d\'un océan de gaz glacé.', 'habitat' => 'dans des stations arrimées aux courants d\'altitude'),
        72 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Dunes grises et blanches alignées par le vent, d\'où émergent des îlots de roche et de rares lacs turquoise.', 'habitat' => 'autour des lacs turquoise'),
        73 => array('milieu' => self::MILIEU_TOUNDRA, 'texte' => 'Terres brunes et sombres semées de petits lacs et de cratères effacés ; du givre borde les pôles.', 'habitat' => 'dans des fermes isolées près des lacs'),
        74 => array('milieu' => self::MILIEU_VOLCANIQUE, 'texte' => 'Plaques de roche sombre soudées par des fleuves de lave, sous de grands dômes de cendre pâle.', 'habitat' => 'dans des cités blindées, loin des coulées'),
        75 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Plaines vertes aux plateaux clairs, piquées de massifs sombres en étoile et de champs de fleurs jaunes.', 'habitat' => 'dans des villages entre les champs de fleurs'),
        76 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Prairies olive et humides, semées de mares et de rivières lentes sous des bancs de brume.', 'habitat' => 'dans des fermes dispersées entre les mares'),
        77 => array('milieu' => self::MILIEU_JUNGLE, 'texte' => 'Continents couverts de forêts roses et rouges, découpés de canaux turquoise, dans un océan bleu-vert.', 'habitat' => 'dans des villes au bord des canaux'),
        78 => array('milieu' => self::MILIEU_MINIER, 'texte' => 'Plaques de roche rouille et vert-de-gris trouées de puits noirs, rayées de tranchées droites comme des circuits.', 'habitat' => 'dans des galeries entre les puits'),
        79 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Continents verdoyants et dorés, déchiquetés par de nombreuses mers, sous des nuages épars.', 'habitat' => 'dans des villes réparties sur toutes les côtes'),
        80 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Terres ocre et crème aux strates tourbillonnantes, criblées de petits cratères remplis d\'eau verte.', 'habitat' => 'près des cratères d\'eau verte'),
        81 => array('milieu' => self::MILIEU_URBAIN, 'texte' => 'Une ceinture de villes quadrillées suit l\'équateur entre des montagnes grises et des plaines vertes.', 'habitat' => 'dans la ceinture urbaine de l\'équateur'),
        82 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Glace bleue tourmentée, striée de bandes de roche dorée et noire tordues par les courants.', 'habitat' => 'dans des stations ancrées aux bandes de roche'),
        83 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Deux continents fauves aux sommets enneigés, frangés de vert et de lagons turquoise, dans un océan profond.', 'habitat' => 'sur les franges vertes des côtes'),
        84 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Plaine brune constellée de cratères où pousse une végétation vert olive, entre des ruines géométriques.', 'habitat' => 'dans les cratères verdoyants'),
        85 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Plaine de glace grise et pâle, rayée de bandes sombres et marquée de cratères en anneau.', 'habitat' => 'dans des stations chauffées sous la glace'),
        86 => array('milieu' => self::MILIEU_SANS_AIR, 'texte' => 'Roche brune presque noire, tachée de rouille, où brille la glace de quelques cratères.', 'habitat' => 'sous des dômes près des cratères de glace'),
        87 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Hautes terres brunes et fauves, plissées de crêtes et de vallées sombres, sous quelques nuages.', 'habitat' => 'dans des villages accrochés aux vallées'),
        88 => array('milieu' => self::MILIEU_SANS_AIR, 'texte' => 'Un bassin d\'impact géant étale ses anneaux de roche grise sur tout un hémisphère.', 'habitat' => 'dans des bases au centre du bassin'),
        89 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Roche bleu ardoise tachée de plaques de neige et de lacs gelés.', 'habitat' => 'dans des villes abritées sous la roche'),
        90 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Glace blanche d\'où émergent des îles de roche grise, éclaboussée de traînées jaunes autour de cratères récents.', 'habitat' => 'sur les îles de roche'),
        91 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Une bande de terre pâle, criblée de lacs ronds et profonds, serpente entre deux océans.', 'habitat' => 'au bord des lacs ronds'),
        92 => array('milieu' => self::MILIEU_TOUNDRA, 'texte' => 'Plateaux blancs et rosés parcourus d\'une unique rivière bleu sombre, avec quelques cratères et un massif volcanique éteint.', 'habitat' => 'le long de la rivière bleue'),
        93 => array('milieu' => self::MILIEU_VOLCANIQUE, 'texte' => 'De grandes mers de lave orange cernent des continents de roche grise hérissés de cônes.', 'habitat' => 'dans des villes sur les continents de roche'),
        94 => array('milieu' => self::MILIEU_ROCHE, 'texte' => 'Strates de roche brune et grise empilées sur des kilomètres, entaillées d\'un long chenal sombre.', 'habitat' => 'dans des cités creusées dans les strates'),
        95 => array('milieu' => self::MILIEU_ROCHE, 'texte' => 'Plaine de craie blanche trouée de dolines sombres cerclées de vert.', 'habitat' => 'dans des villes au bord des dolines'),
        96 => array('milieu' => self::MILIEU_CRISTAL, 'texte' => 'Terrain violet et gris bosselé, aux cratères remplis de cristaux mauves et bleus.', 'habitat' => 'dans des colonies minières entre les cratères'),
        97 => array('milieu' => self::MILIEU_OCEAN, 'texte' => 'Océan vert sombre parcouru de grandes spirales d\'algues dorées ; quelques îles noires et de la banquise aux pôles.', 'habitat' => 'sur les îles noires et sur des radeaux d\'algues'),
        98 => array('milieu' => self::MILIEU_SANS_AIR, 'texte' => 'Plaine de roche brune où de grands cratères sombres déploient des rayons d\'éjecta pâles.', 'habitat' => 'dans des bases enterrées entre les cratères'),
        99 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Plaines blanches de sel et de neige, hérissées de crêtes noires aux longues ombres.', 'habitat' => 'à l\'abri des crêtes noires'),
        100 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Sable crème et fauve tourné en grands tourbillons, comme si le vent avait dessiné le sol.', 'habitat' => 'dans des villes à demi enterrées'),
        101 => array('milieu' => self::MILIEU_TOUNDRA, 'texte' => 'Continents gris et ocre aux reliefs tourbillonnants, entourés d\'une mer gris-bleu et froide.', 'habitat' => 'dans des ports battus par le vent'),
        102 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Roches rouges, crème et brunes tordues en immenses spirales, coupées d\'une faille noire ; des mares rouges dorment au creux des volutes.', 'habitat' => 'au creux des volutes'),
        103 => array('milieu' => self::MILIEU_MINIER, 'texte' => 'Sable beige taché de lacs noirs comme du goudron, d\'où partent de sombres réseaux de chenaux.', 'habitat' => 'autour des puits de goudron'),
        104 => array('milieu' => self::MILIEU_ROCHE, 'texte' => 'Une longue chaîne claire, effilochée par le vent, traverse en diagonale des plaines de cendre grise.', 'habitat' => 'au pied de la grande chaîne'),
        105 => array('milieu' => self::MILIEU_GAZEUX, 'texte' => 'Bandes jaunes et orangées d\'une atmosphère brûlante, avec une tache claire près de l\'équateur.', 'habitat' => 'dans des stations en orbite basse'),
        106 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Désert orange semé de grandes taches de roche sombre.', 'habitat' => 'à l\'ombre des roches sombres'),
        107 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Plaines vertes parcourues d\'un lacis de rivières et de deltas, sous des nuages bas.', 'habitat' => 'dans des villes bâties sur les deltas'),
        108 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Désert beige ourlé de chaînes enneigées, où de grands lacs bleus cerclés de vert remplissent d\'anciens cratères.', 'habitat' => 'autour des lacs de cratère'),
        109 => array('milieu' => self::MILIEU_SANS_AIR, 'texte' => 'Roche sombre et poussiéreuse, constellée de cratères brillants aux rayons étoilés.', 'habitat' => 'sous des dômes entre les cratères'),
        110 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Deux grands continents verts et dorés, bordés de lagons turquoise, dans un océan d\'un bleu profond.', 'habitat' => 'dans des villes côtières'),
        111 => array('milieu' => self::MILIEU_AGRICOLE, 'texte' => 'Un continent de champs jaunes et verts quadrillés, traversé de grands canaux, au milieu de mers grises.', 'habitat' => 'dans des bourgs agricoles le long des canaux'),
        112 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Glace blanche découpée en gradins par de profondes crevasses bleues, où s\'alignent des rangées de dômes.', 'habitat' => 'dans les rangées de dômes'),
        113 => array('milieu' => self::MILIEU_TOUNDRA, 'texte' => 'Un continent gris-vert criblé de lacs ronds, bruns, rouges et bleus, sous des nuages froids.', 'habitat' => 'entre les lacs colorés'),
        114 => array('milieu' => self::MILIEU_VOLCANIQUE, 'texte' => 'Deux ceintures de roche brûlante, craquelées de lave, traversent une banquise blanche semée de mares turquoise.', 'habitat' => 'à la lisière de la glace et de la roche chaude'),
        115 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Plaines blanches de sel, ponctuées de reliefs bruns et de quelques lacs turquoise.', 'habitat' => 'au bord des lacs turquoise'),
        116 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Glace blanche rayée de crêtes qui rayonnent autour de lacs de cratère roses et turquoise.', 'habitat' => 'dans des stations autour des lacs roses'),
        117 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Désert ocre et fauve, lisse au nord, déchiqueté de ravines au sud.', 'habitat' => 'dans des villes du plateau nord'),
        118 => array('milieu' => self::MILIEU_SANS_AIR, 'texte' => 'Roche grise criblée de cratères anciens, dont de grands bassins aux remparts effondrés.', 'habitat' => 'sous des dômes au fond des bassins'),
        119 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Terres rouille marbrées de roche sombre, avec quelques plaques de sel clair.', 'habitat' => 'dans des villages de pierre sombre'),
        120 => array('milieu' => self::MILIEU_CRISTAL, 'texte' => 'Une mosaïque de plaques cristallines rouges, vertes, bleues et ambrées couvre le sol, rayée de traînées blanches.', 'habitat' => 'dans des cités aux murs de cristal'),
        121 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Plaines saumon au pied de terres rouges aux volutes de poussière, creusées de cuvettes sombres.', 'habitat' => 'au bord des cuvettes'),
        122 => array('milieu' => self::MILIEU_TOUNDRA, 'texte' => 'Terres sombres, brunes et grises, entre des plaques de sable doré et une région froide et bleutée au nord.', 'habitat' => 'au sud, entre les plaques de sable'),
        123 => array('milieu' => self::MILIEU_INDUSTRIEL, 'texte' => 'Plaine gris-vert monotone, traversée à l\'équateur par une seule ligne de villes et de spatioports.', 'habitat' => 'le long de la ligne équatoriale'),
        124 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Continents verts aux déserts dorés, éparpillés sur un océan bleu profond.', 'habitat' => 'dans des villes côtières et des plaines fertiles'),
        125 => array('milieu' => self::MILIEU_TOUNDRA, 'texte' => 'Terres tourmentées, brunes, crème et vert sombre, sous des voiles de nuages.', 'habitat' => 'dans des villages des vallées abritées'),
        126 => array('milieu' => self::MILIEU_ROCHE, 'texte' => 'Plaine grise criblée de petits cratères, traversée de rivières turquoise ; des amas roses et orangés fleurissent près des berges.', 'habitat' => 'le long des rivières turquoise'),
        127 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Terres rouges et brunes, usées par des cratères et des canyons anciens.', 'habitat' => 'dans des villes creusées dans les parois des canyons'),
        128 => array('milieu' => self::MILIEU_VOLCANIQUE, 'texte' => 'Roche noire fendue de lave, d\'où montent de longues fumées brunes poussées par le vent.', 'habitat' => 'dans des abris pressurisés, au vent des fumées'),
        129 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Roche grise coupée de longues fissures de glace bleue toutes droites, entre des plaques blanches et des taches de rouille.', 'habitat' => 'dans des stations le long des fissures de glace'),
        130 => array('milieu' => self::MILIEU_MARAIS, 'texte' => 'Terres ocre criblées de puits noirs, noyées dans une eau sombre vert-bleu, avec des plaques de neige.', 'habitat' => 'sur les buttes entre les eaux'),
        131 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Plaines rouges et orangées, lissées par la poussière, tachées de quelques régions sombres.', 'habitat' => 'dans des villes sous verrière'),
        132 => array('milieu' => self::MILIEU_OCEAN, 'texte' => 'Un océan peu profond a noyé presque toutes les terres ; seules leurs côtes vertes et leurs hauts-fonds clairs affleurent.', 'habitat' => 'sur les anciennes côtes devenues îles'),
        133 => array('milieu' => self::MILIEU_TOUNDRA, 'texte' => 'Roche brune et grise poudrée de givre, lézardée de longues fractures.', 'habitat' => 'dans des villages de pierre à l\'abri du gel'),
        134 => array('milieu' => self::MILIEU_AGRICOLE, 'texte' => 'Plaine grise semée de centaines de cercles cultivés autour de puits centraux, entre des massifs sombres.', 'habitat' => 'autour des cercles cultivés'),
        135 => array('milieu' => self::MILIEU_TOXIQUE, 'texte' => 'Croûte orange craquelée, tachée de mares rouges et de soufre jaune, sous des crêtes grises.', 'habitat' => 'dans des cités scellées sur les crêtes'),
        136 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Vaste désert de sable pâle, bordé au nord de reliefs sombres.', 'habitat' => 'au pied des reliefs du nord'),
        137 => array('milieu' => self::MILIEU_GAZEUX, 'texte' => 'Bandes de nuages crème, rouille et brunes, marquées d\'une grande tempête ovale.', 'habitat' => 'dans des cités suspendues entre les bandes de nuages'),
        138 => array('milieu' => self::MILIEU_ROCHE, 'texte' => 'Plaines bleu nuit balayées de longues traînées pâles, d\'où émergent des plateaux gris ; de petites mares cyan luisent çà et là.', 'habitat' => 'sur les plateaux gris'),
        139 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Désert sable et rose pâle, ciselé de fins canyons.', 'habitat' => 'dans des villes à l\'ombre des canyons'),
        140 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Collines couvertes de forêts vert olive, entaillées de vallées fluviales et de clairières rousses.', 'habitat' => 'dans des villages des vallées'),
        141 => array('milieu' => self::MILIEU_CRISTAL, 'texte' => 'Roche noire où jaillissent des forêts de cristaux blanc rosé, entre des mares turquoise et des fumerolles.', 'habitat' => 'dans des abris entre les forêts de cristaux'),
        142 => array('milieu' => self::MILIEU_TOXIQUE, 'texte' => 'Terrain jaune et orange de sources chaudes, aux vasques turquoise fumantes et aux dépôts minéraux en éventail.', 'habitat' => 'dans des villes thermales entre les vasques'),
        143 => array('milieu' => self::MILIEU_TOXIQUE, 'texte' => 'Plaines orange brûlantes, veinées de dépôts blancs et tachées de roches sombres.', 'habitat' => 'dans des abris thermiques enterrés'),
        144 => array('milieu' => self::MILIEU_TOUNDRA, 'texte' => 'Terres brunes et violacées couvertes de mousses olive, semées de lacs gris.', 'habitat' => 'dans des hameaux au bord des lacs gris'),
        145 => array('milieu' => self::MILIEU_OCEAN, 'texte' => 'Mer turquoise peu profonde semée d\'îlots verts ; sous l\'eau, on devine les avenues d\'une cité engloutie.', 'habitat' => 'sur les îlots, au-dessus de la cité engloutie'),
        146 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Montagnes de glace bleue entaillées de vallées gelées, percées de puits sombres.', 'habitat' => 'dans des cités creusées sous les vallées gelées'),
        147 => array('milieu' => self::MILIEU_CRISTAL, 'texte' => 'Croûte rose pâle veinée de violet et tachée de noir, comme un quartz fracturé.', 'habitat' => 'dans des galeries sous le quartz'),
        148 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Montagnes enneigées autour d\'un grand lac gelé d\'un bleu profond.', 'habitat' => 'sur les rives du lac gelé'),
        149 => array('milieu' => self::MILIEU_CRISTAL, 'texte' => 'Strates pastel, vertes, crème et roses, ondulées comme du marbre, piquées de petites vasques bleues.', 'habitat' => 'au bord des vasques bleues'),
        150 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Terres rouges et brunes coupées d\'un long canyon et d\'une bande sombre ; de petits points blancs marquent des avant-postes près des cratères.', 'habitat' => 'dans les avant-postes près des cratères'),
        151 => array('milieu' => self::MILIEU_ROCHE, 'texte' => 'Roche noire enserrée dans un réseau de veines bleu pâle, comme une toile tendue sur tout le globe.', 'habitat' => 'aux nœuds du réseau de veines'),
        152 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Un immense bassin effondré en gradins bruns occupe le centre ; de petits lacs bleus dorment sur ses terrasses.', 'habitat' => 'sur les terrasses du bassin'),
        153 => array('milieu' => self::MILIEU_MARAIS, 'texte' => 'Une bande de terre bosselée de cratères roses et bruns, fendue de failles noires, entre des marais vert olive.', 'habitat' => 'en bordure des marais'),
        154 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Collines vertes et dorées semées de lacs, découpées par des bras de mer bleus.', 'habitat' => 'dans des villes au bord des lacs'),
        155 => array('milieu' => self::MILIEU_VOLCANIQUE, 'texte' => 'Terres noires et calcinées, veinées de rouille, sous des plateaux de cendre grise.', 'habitat' => 'sur les plateaux de cendre'),
        156 => array('milieu' => self::MILIEU_GLACE, 'texte' => 'Des continents entiers dorment sous la glace bleue et blanche ; seuls leurs contours percent encore.', 'habitat' => 'dans des cités ensevelies sous la glace'),
        157 => array('milieu' => self::MILIEU_TOUNDRA, 'texte' => 'Rivières glaciaires tressées à travers des plaines grises, semées d\'étangs bleus, au pied de glaciers.', 'habitat' => 'dans des villages entre les bras des rivières'),
        158 => array('milieu' => self::MILIEU_CRISTAL, 'texte' => 'Terrasses de calcaire orange et rose remplies de vasques vertes, barrées de longues crêtes sombres en diagonale.', 'habitat' => 'sur les terrasses entre les crêtes'),
        159 => array('milieu' => self::MILIEU_DESERT, 'texte' => 'Plaine grise et brune parcourue de rivières pâles et ramifiées, tachée de rouille.', 'habitat' => 'aux confluents des rivières pâles'),
        160 => array('milieu' => self::MILIEU_MARAIS, 'texte' => 'Marais vert et jaune où l\'eau et les algues se confondent sur tout le globe.', 'habitat' => 'dans des villes sur radeaux'),
        161 => array('milieu' => self::MILIEU_URBAIN, 'texte' => 'Plaines vertes traversées à l\'équateur par une longue ville en damier, entre des montagnes brunes.', 'habitat' => 'dans la ville de l\'équateur'),
        162 => array('milieu' => self::MILIEU_SANS_AIR, 'texte' => 'Roche grise piquetée de cratères, avec de grandes mers de lave sombre figée depuis longtemps.', 'habitat' => 'sous des dômes au bord des mers sombres'),
        163 => array('milieu' => self::MILIEU_TEMPERE, 'texte' => 'Continents verts sous une épaisse couverture de nuages, dans un océan sombre où tournent des cyclones.', 'habitat' => 'dans des villes à l\'abri des cyclones'),
        164 => array('milieu' => self::MILIEU_CRISTAL, 'texte' => 'Roche vert sombre d\'où rayonnent deux immenses étoiles de filaments vert pâle et mauves, entre des cratères bleutés.', 'habitat' => 'à l\'écart des grandes étoiles de filaments'),
        165 => array('milieu' => self::MILIEU_OCEAN, 'texte' => 'Un océan bleu sans terre, ceinturé à l\'équateur par une chaîne de cités flottantes en étoile.', 'habitat' => 'dans la chaîne de cités flottantes de l\'équateur'),
    );
    const HABITANTS_PAR_EMPLACEMENT = array(
        self::MILIEU_SANS_AIR => 50000,
        self::MILIEU_ROCHE => 300000,
        self::MILIEU_MINIER => 3000000,
        self::MILIEU_TOXIQUE => 20000,
        self::MILIEU_VOLCANIQUE => 200000,
        self::MILIEU_CRISTAL => 1000000,
        self::MILIEU_GLACE => 500000,
        self::MILIEU_TOUNDRA => 6000000,
        self::MILIEU_DESERT => 8000000,
        self::MILIEU_MARAIS => 10000000,
        self::MILIEU_JUNGLE => 40000000,
        self::MILIEU_OCEAN => 60000000,
        self::MILIEU_TEMPERE => 300000000,
        self::MILIEU_AGRICOLE => 150000000,
        self::MILIEU_INDUSTRIEL => 80000000,
        self::MILIEU_URBAIN => 1500000000,
        self::MILIEU_GAZEUX => 5000000,
    );
    const FAUNES = array(
        self::MILIEU_SANS_AIR => array(
            'Aucune vie indigène : seuls des lichens importés poussent dans les serres des colons.',
            'Rien ne vit en surface ; des bactéries dorment dans la glace des cratères.',
            'Pas de faune, hormis les rats de soute arrivés avec les premiers cargos.',
        ),
        self::MILIEU_ROCHE => array(
            'Des lichens orangés couvrent les rochers ; quelques insectes s\'en nourrissent.',
            'La faune se résume à des rongeurs nocturnes qui vivent dans les fissures.',
            'Des rapaces planent très haut, à l\'affût de rares proies.',
        ),
        self::MILIEU_MINIER => array(
            'Des insectes de roche, gros comme le poing, rongent les filons de minerai.',
            'La faune se résume à des lézards gris qui se chauffent sur les remblais.',
            'Des nuées d\'acariens attaquent les joints des machines.',
        ),
        self::MILIEU_TOXIQUE => array(
            'Seules des bactéries soufrées tapissent le bord des mares chaudes.',
            'Aucune faune : l\'air brûle les poumons en quelques minutes.',
            'Des vers translucides vivent dans les mares de soufre tiède.',
        ),
        self::MILIEU_VOLCANIQUE => array(
            'Seuls des insectes cuirassés supportent la chaleur des coulées.',
            'Des bactéries rouges prospèrent autour des évents brûlants.',
            'Aucune faune : les cendres étouffent tout ce qui respire.',
        ),
        self::MILIEU_CRISTAL => array(
            'Des créatures minérales, lentes et translucides, se nourrissent des cristaux.',
            'De petits invertébrés à carapace cristalline vivent dans les fissures.',
            'Aucune faune, mais le vent fait chanter les cristaux à la tombée du jour.',
        ),
        self::MILIEU_GLACE => array(
            'Sous la glace, des poissons pâles et aveugles nagent dans une eau sombre.',
            'Des bêtes au pelage épais creusent leurs terriers dans la neige.',
            'Rien ne vit en surface ; des algues tapissent le dessous de la glace.',
        ),
        self::MILIEU_TOUNDRA => array(
            'Des hardes de cervidés au long poil traversent les plaines au rythme des saisons.',
            'Des loups blancs suivent les troupeaux ; des lièvres se cachent sous les mousses.',
            'Des oiseaux de mer nichent par millions sur les falaises au printemps.',
        ),
        self::MILIEU_DESERT => array(
            'Des troupeaux de bêtes à six pattes migrent d\'un point d\'eau à l\'autre.',
            'Des rapaces planent au-dessus des rocs ; des rongeurs vivent sous le sable.',
            'La faune se cache le jour et sort la nuit, quand le froid tombe.',
        ),
        self::MILIEU_MARAIS => array(
            'Des sauriens à l\'affût glissent entre les racines ; des nuées de moustiques montent le soir.',
            'Des oiseaux échassiers fouillent la vase en longues colonnes.',
            'Des batraciens gros comme des chiens chantent toute la nuit.',
        ),
        self::MILIEU_JUNGLE => array(
            'Des singes à quatre bras se balancent dans la canopée, au-dessus de prédateurs invisibles.',
            'Insectes géants, serpents arboricoles et oiseaux criards : la forêt n\'est jamais silencieuse.',
            'Des herbivores colossaux ouvrent des sentiers que les colons empruntent.',
        ),
        self::MILIEU_OCEAN => array(
            'Des bancs de poissons argentés suivent les courants chauds ; de grands cétacés y chantent la nuit.',
            'Les récifs abritent des crustacés géants que pêchent les colons.',
            'Des méduses lumineuses éclairent la surface au crépuscule.',
        ),
        self::MILIEU_TEMPERE => array(
            'Des troupeaux paissent dans les plaines, et les forêts résonnent de cris d\'oiseaux.',
            'La faune est riche : cervidés tachetés, loups gris et nuées d\'oiseaux migrateurs.',
            'Des bêtes de somme indigènes, dociles et robustes, ont été domestiquées par les colons.',
        ),
        self::MILIEU_AGRICOLE => array(
            'Le bétail a remplacé la faune sauvage, repoussée dans les dernières haies.',
            'Des nuées d\'oiseaux pillent les champs à chaque moisson.',
            'Des insectes pollinisateurs importés bourdonnent au-dessus des cultures.',
        ),
        self::MILIEU_INDUSTRIEL => array(
            'La faune a fui les usines ; seuls des charognards rôdent autour des déchets.',
            'Des rats de fonderie, à la peau grise et épaisse, supportent la chaleur des hauts fourneaux.',
            'Des oiseaux noirs nichent dans les cheminées éteintes.',
        ),
        self::MILIEU_URBAIN => array(
            'Plus aucune faune sauvage, hormis les pigeons et les rats des niveaux inférieurs.',
            'Des faucons nichent au sommet des tours et chassent les oiseaux des parcs.',
            'La seule faune vit dans des parcs-réserves, entre deux avenues.',
        ),
        self::MILIEU_GAZEUX => array(
            'Des créatures géantes, gonflées comme des ballons, dérivent dans les courants.',
            'Des bancs de méduses aériennes scintillent entre les couches de nuages.',
            'Aucune faune connue : les sondes n\'ont trouvé que des spores en suspension.',
        ),
    );
    const TAILLE_PETITE = 'petite';
    const TAILLE_MOYENNE = 'moyenne';
    const TAILLE_GRANDE = 'grande';
    const EMPLACEMENTS_PETITE_MAXIMUM = 5;
    const EMPLACEMENTS_MOYENNE_MAXIMUM = 11;
    const TAILLES = array(
        self::TAILLE_PETITE => array(
            'Un petit monde de %s km de diamètre, à la gravité légère.',
            'Avec %s km de diamètre, ce petit monde retient à peine ses visiteurs.',
        ),
        self::TAILLE_MOYENNE => array(
            'Un monde de taille moyenne, %s km de diamètre, à la gravité proche de la norme.',
            'Ses %s km de diamètre lui donnent une gravité familière aux colons.',
        ),
        self::TAILLE_GRANDE => array(
            'Un monde massif de %s km de diamètre, à la gravité pesante.',
            'Avec %s km de diamètre, ce géant écrase les nouveaux venus sous sa gravité.',
        ),
    );
    const POPULATIONS = array(
        'Environ %s, %s.',
        'Près de %s vivent %s.',
    );
    const HISTOIRES = array(
        'Les premiers colons s\'y sont posés il y a %d siècles.',
        'Une balise de navigation oubliée y émet encore, sans qu\'on sache qui l\'a posée.',
        'Son nom figure déjà sur les cartes des anciennes routes marchandes.',
        'Une guerre oubliée y a laissé des épaves que les ferrailleurs dépècent encore.',
    );
    const SIECLES_MINIMUM = 2;
    const SIECLES_TIRAGES = 8;
    const DIAMETRE_KM_MINIMUM = 3000;
    const DIAMETRE_KM_PAR_EMPLACEMENT = 900;
    const DIAMETRE_KM_ECART = 400;
    const DIAMETRE_KM_ARRONDI = 10;
    const POPULATION_ECART_POURCENT = 25;
    const POURCENT = 100;
    const CHIFFRES_GARDES = 100;
    const BASE_DIX = 10;
    const MILLION = 1000000;
    const MILLIARD = 1000000000;

    public static function milieu(Planete $planete): string {
        return self::COMPOSITIONS[Planete::numeroTextureDe($planete->id)]['milieu'];
    }

    public static function texte(Planete $planete): string {
        $composition = self::COMPOSITIONS[Planete::numeroTextureDe($planete->id)];
        $milieu = $composition['milieu'];
        $phrases = array(
            $composition['texte'],
            sprintf(self::choisir($planete, 'taille', self::TAILLES[self::taille($planete->slot)]), self::formaterEntier(self::diametre($planete))),
            self::choisir($planete, 'faune', self::FAUNES[$milieu]),
            sprintf(self::choisir($planete, 'population', self::POPULATIONS), self::formaterPopulation(self::habitants($planete, $milieu)), $composition['habitat']),
            sprintf(self::choisir($planete, 'histoire', self::HISTOIRES), self::SIECLES_MINIMUM + self::tirage($planete, 'siecles', self::SIECLES_TIRAGES)),
        );
        return implode(' ', $phrases);
    }

    // Each draw hashes the planet id with its own key: two planets sharing a skin get different sentences.
    private static function tirage(Planete $planete, string $cle, int $possibilites): int {
        return crc32($cle.'-'.$planete->id) % $possibilites;
    }

    private static function choisir(Planete $planete, string $cle, array $variantes): string {
        return $variantes[self::tirage($planete, $cle, count($variantes))];
    }

    private static function taille(int $emplacements): string {
        if($emplacements <= self::EMPLACEMENTS_PETITE_MAXIMUM){
            return self::TAILLE_PETITE;
        }
        if($emplacements <= self::EMPLACEMENTS_MOYENNE_MAXIMUM){
            return self::TAILLE_MOYENNE;
        }
        return self::TAILLE_GRANDE;
    }

    private static function diametre(Planete $planete): int {
        $ecart = self::tirage($planete, 'diametre', 2 * self::DIAMETRE_KM_ECART + 1) - self::DIAMETRE_KM_ECART;
        $diametre = self::DIAMETRE_KM_MINIMUM + ($planete->slot - Planete::$min_slot) * self::DIAMETRE_KM_PAR_EMPLACEMENT + $ecart;
        return intdiv($diametre, self::DIAMETRE_KM_ARRONDI) * self::DIAMETRE_KM_ARRONDI;
    }

    private static function habitants(Planete $planete, string $milieu): int {
        $pourcent = self::POURCENT - self::POPULATION_ECART_POURCENT + self::tirage($planete, 'population', 2 * self::POPULATION_ECART_POURCENT + 1);
        return self::arrondir(intdiv($planete->slot * self::HABITANTS_PAR_EMPLACEMENT[$milieu] * $pourcent, self::POURCENT));
    }

    // Keeps the first two digits: 31 250 becomes 31 000, 2 437 000 becomes 2 400 000.
    private static function arrondir(int $nombre): int {
        $pas = 1;
        while($nombre / $pas >= self::CHIFFRES_GARDES){
            $pas *= self::BASE_DIX;
        }
        return (int) round($nombre / $pas) * $pas;
    }

    private static function formaterEntier(int $nombre): string {
        return number_format($nombre, 0, ',', ESPACE_INSECABLE);
    }

    private static function formaterPopulation(int $habitants): string {
        if($habitants >= self::MILLIARD){
            return self::formaterUnite($habitants / self::MILLIARD, 'milliard', 'milliards');
        }
        if($habitants >= self::MILLION){
            return self::formaterUnite($habitants / self::MILLION, 'million', 'millions');
        }
        return self::formaterEntier($habitants).ESPACE_INSECABLE.'habitants';
    }

    private static function formaterUnite(float $valeur, string $unite, string $unitePluriel): string {
        $decimales = $valeur === floor($valeur) ? 0 : 1;
        return number_format($valeur, $decimales, ',', ESPACE_INSECABLE).ESPACE_INSECABLE.__($unite, $unitePluriel, (int) floor($valeur)).' d\'habitants';
    }

}
