-- Étape d’ouverture, également applicable à une installation du scénario à sept objets.
BEGIN;

DO $$
BEGIN
    IF (SELECT count(*) FROM objets WHERE id BETWEEN 1 AND 7) <> 7
       OR EXISTS (SELECT 1 FROM objets WHERE id = 8 AND nom <> 'Rapport du Louvre') THEN
        RAISE EXCEPTION 'Vérifier les identifiants du scénario avant de charger le rapport du Louvre';
    END IF;
END $$;

INSERT INTO objets (id, nom, description, geom, type, zoom_min, icone, visible_depart)
VALUES (8, 'Rapport du Louvre', 'Rapport de disparition du dragon de jade, exposition temporaire.',
        ST_SetSRID(ST_MakePoint(2.3359, 48.8606), 4326), 'recuperation', 16, 'archives.png', TRUE)
ON CONFLICT (id) DO NOTHING;

UPDATE objets SET visible_depart = FALSE WHERE id IN (1, 2, 6);
SELECT setval(pg_get_serial_sequence('objets', 'id'),
              GREATEST((SELECT max(id) FROM objets), (SELECT last_value FROM objets_id_seq)));
COMMIT;
