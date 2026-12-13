-- Table des scores des joueurs (Hall of Fame).
-- Le score est calculé par l'API à partir du temps, des erreurs et de la triche :
-- on garde ces trois valeurs pour pouvoir expliquer chaque score.
CREATE TABLE IF NOT EXISTS scores (
    id SERIAL PRIMARY KEY,
    pseudo VARCHAR(20) NOT NULL,
    temps_secondes INTEGER NOT NULL CHECK (temps_secondes >= 0),
    erreurs INTEGER NOT NULL DEFAULT 0 CHECK (erreurs >= 0),
    triche BOOLEAN NOT NULL DEFAULT FALSE,
    score INTEGER NOT NULL CHECK (score >= 0),
    date_partie TIMESTAMP NOT NULL DEFAULT NOW()
);

-- Accélère la lecture du top 10.
CREATE INDEX IF NOT EXISTS idx_scores_classement ON scores (score DESC, temps_secondes ASC);
