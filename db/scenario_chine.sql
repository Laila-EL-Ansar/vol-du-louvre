-- Musée Cernuschi
UPDATE objets
SET nom = 'Sceau impérial',
    description = 'Un sceau ancien portant le symbole d’un dragon. Il pourrait permettre d’ouvrir un coffret.',
    geom = ST_SetSRID(ST_MakePoint(2.3126, 48.8794), 4326),
    type = 'recuperation',
    zoom_min = 17,
    icone = 'sceau.png',
    code = NULL,
    objet_requis = NULL
WHERE id = 1;

-- Maison Loo

UPDATE objets
SET nom = 'Coffret en laque',
    description = 'Un coffret ancien portant le même symbole que le sceau impérial.',
    geom = ST_SetSRID(ST_MakePoint(2.30775, 48.87675), 4326),
    type = 'deblocage_objet',
    zoom_min = 17,
    icone = 'coffret.png',
    code = NULL,
    objet_requis = 1
WHERE id = 2;

-- Musée Guimet

UPDATE objets
SET nom = 'Manuscrit ancien',
    description = 'Un manuscrit consacré à la dynastie Ming.',
    geom = ST_SetSRID(ST_MakePoint(2.2938, 48.8651), 4326),
    type = 'code',
    zoom_min = 16,
    icone = 'manuscrit.png',
    code = '1368',
    objet_requis = 2
WHERE id = 3;

-- Musée Guimet

UPDATE objets
SET nom = 'Archives confidentielles',
    description = 'Des documents protégés par un code. Examinez les conversations du téléphone de la victime.',
    geom = ST_SetSRID(ST_MakePoint(2.2935, 48.8653), 4326),
    type = 'deblocage_code',
    zoom_min = 17,
    icone = 'archives.png',
    code = '1368',
    objet_requis = 3
WHERE id = 4;

-- Le téléphone et le dossier prennent les identifiants 6 et 7.
INSERT INTO objets (
    nom, description, geom, type, zoom_min, icone, code
)
VALUES (
    'Téléphone de la victime',
    'Le téléphone d’Alexandre Moreau. Il est verrouillé par un code à quatre chiffres.',
    ST_SetSRID(ST_MakePoint(2.3128, 48.8793), 4326),
    'recuperation',
    16,
    'telephone.png',
    '1409'
);

INSERT INTO objets (
    nom, description, geom, type, zoom_min, icone, objet_requis
)
VALUES (
    'Dossier du trafic international',
    'Un dossier confidentiel contenant des certificats falsifiés, des transactions financières et des conversations compromettantes.',
    ST_SetSRID(ST_MakePoint(2.3100, 48.8620), 4326),
    'recuperation',
    17,
    'dossier.png',
    4
);

-- Maison Guimet
UPDATE objets
SET nom = 'Dragon de jade',
    description = 'Le précieux dragon de jade de la dynastie Ming dérobé au Louvre.',
    geom = ST_SetSRID(ST_MakePoint(2.2946, 48.8664), 4326),
    type = 'recuperation',
    zoom_min = 18,
    icone = 'dragon.png',
    code = NULL,
    objet_requis = (
        SELECT id FROM objets
        WHERE nom = 'Dossier du trafic international'
    )
WHERE id = 5;
