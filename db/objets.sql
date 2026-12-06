-- PROJET WEB : VOL DU LOUVRE
-- Création et remplissage de la table objets

-- Création de la table
CREATE TABLE objets (
    id SERIAL PRIMARY KEY,
    nom TEXT NOT NULL,
    description TEXT,
    geom GEOMETRY(Point, 4326) NOT NULL,
    type TEXT NOT NULL,
    zoom_min INTEGER NOT NULL,
    icone TEXT,
    code TEXT,
    objet_requis INTEGER REFERENCES objets(id)
);

-- Clé mystérieuse : Jardin des Tuileries
INSERT INTO objets (
    nom, description, geom, type, zoom_min, icone
)
VALUES (
    'Clé mystérieuse',
    'Une clé abandonnée par le voleur.',
    ST_SetSRID(ST_MakePoint(2.3270, 48.8635), 4326),
    'recuperation',
    16,
    'cle.png'
);

-- Mallette du voleur : Place de la Concorde
INSERT INTO objets (
    nom, description, geom, type, zoom_min, icone, objet_requis
)
VALUES (
    'Mallette du voleur',
    'Une mallette verrouillée. Il semble falloir une clé pour l’ouvrir.',
    ST_SetSRID(ST_MakePoint(2.3212, 48.8656), 4326),
    'deblocage_objet',
    17,
    'mallette.png',
    (SELECT id FROM objets WHERE nom = 'Clé mystérieuse')
);

-- Message secret : Arc de Triomphe
INSERT INTO objets (
    nom, description, geom, type, zoom_min, icone, code
)
VALUES (
    'Message secret',
    'Un mystérieux message laissé par le voleur.',
    ST_SetSRID(ST_MakePoint(2.2950, 48.8738), 4326),
    'code',
    16,
    'message.png',
    '1789'
);

--Coffre-fort : Tour Eiffel
INSERT INTO objets (
    nom, description, geom, type, zoom_min, icone, code
)
VALUES (
    'Coffre-fort',
    'Un coffre verrouillé par un code à quatre chiffres.',
    ST_SetSRID(ST_MakePoint(2.2945, 48.8584), 4326),
    'deblocage_code',
    18,
    'coffre.png',
    '1789'
);

--Tableau volé : Musée d'Orsay
INSERT INTO objets (
    nom, description, geom, type, zoom_min, icone, objet_requis
)
VALUES (
    'Tableau volé',
    'Vous avez retrouvé le tableau dérobé au Louvre !',
    ST_SetSRID(ST_MakePoint(2.3266, 48.8600), 4326),
    'recuperation',
    18,
    'tableau.png',
    (SELECT id FROM objets WHERE nom = 'Coffre-fort')
);