ALTER TABLE objets
ADD COLUMN IF NOT EXISTS visible_depart BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS objet_libere INTEGER REFERENCES objets(id),
ADD COLUMN IF NOT EXISTS indice TEXT;

UPDATE objets
SET visible_depart = FALSE;

UPDATE objets
SET visible_depart = TRUE
WHERE id IN (1, 2, 6);

-- Coffret → manuscrit → archives → dossier → dragon.
UPDATE objets SET objet_libere = 3 WHERE id = 2;
UPDATE objets SET objet_libere = 4 WHERE id = 3;
UPDATE objets SET objet_libere = 7 WHERE id = 4;
UPDATE objets SET objet_libere = 5 WHERE id = 7;

UPDATE objets
SET indice = 'Ce coffret porte une empreinte impériale. Un objet correspondant pourrait permettre de l''ouvrir.'
WHERE id = 2;

UPDATE objets
SET indice = 'Le manuscrit contient une référence au début de la dynastie Ming.'
WHERE id = 3;

UPDATE objets
SET indice = 'Un code à quatre chiffres protège ces archives. Consultez le manuscrit et les conversations de la victime.'
WHERE id = 4;

SELECT id, nom, type, visible_depart,
       objet_requis, objet_libere, indice
FROM objets
ORDER BY id;
