<?php

declare(strict_types=1);

require_once 'flight/Flight.php';

Flight::route('/', function () {
    Flight::render('accueil');
});

Flight::route('/test-db', function () {
    $host = 'db';
    $port = 5432;
    $dbname = 'mydb';
    $user = 'postgres';
    $pass = 'postgres';

    $link = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$pass");

    $sql = "SELECT id, name,
            ST_X(geom) AS longitude,
            ST_Y(geom) AS latitude
            FROM points";

    $query = pg_query($link, $sql);
    $results = pg_fetch_all($query);

    Flight::json($results);
});

Flight::route('GET /api/objets', function () {
    $link = pg_connect("host=db port=5432 dbname=mydb user=postgres password=postgres");

    $sql = "SELECT id, nom, type, zoom_min, icone,
            ST_X(geom) AS longitude,
            ST_Y(geom) AS latitude
            FROM objets
            WHERE visible_depart = TRUE
            ORDER BY id";

    $query = pg_query($link, $sql);
    $results = pg_fetch_all($query);

    Flight::json($results);
});

Flight::route('GET /api/objets/@id', function ($id) {
    $link = pg_connect("host=db port=5432 dbname=mydb user=postgres password=postgres");

    // Seul le manuscrit révèle son code. Les codes de déverrouillage restent côté serveur.
    $sql = "SELECT id, nom, description, type,
            zoom_min, icone,
            objet_requis, objet_libere, indice,
            CASE WHEN type = 'code' THEN code ELSE NULL END AS code,
            ST_X(geom) AS longitude,
            ST_Y(geom) AS latitude
            FROM objets
            WHERE id = $1";

    $query = pg_query_params($link, $sql, [$id]);

    $result = pg_fetch_assoc($query);

    if ($result) {
        Flight::json($result);
    } else {
        Flight::json(['erreur' => 'Objet introuvable'], 404);
    }
});

Flight::route('POST /api/objets/@id/verifier-code', function ($id) {
    $link = pg_connect("host=db port=5432 dbname=mydb user=postgres password=postgres");

    $donnees = json_decode(Flight::request()->getBody(), true);

    $codeSaisi = $donnees['code'] ?? '';

    $sql = "SELECT code, objet_libere
            FROM objets
            WHERE id = $1
            AND type = 'deblocage_code'";

    $query = pg_query_params($link, $sql, [$id]);

    $objet = pg_fetch_assoc($query);

    if (!$objet) {
        Flight::json(['erreur' => 'Objet introuvable'], 404);
        return;
    }

    if ($objet['code'] === $codeSaisi) {
        Flight::json([
            'succes' => true,
            'objet_libere' => $objet['objet_libere']
        ]);
    } else {
        Flight::json([
            'succes' => false
        ]);
    }
});

// ---------------------------------------------------------------
// Scores et Hall of Fame
// ---------------------------------------------------------------

// Calcul du score, fait côté serveur pour que le joueur ne puisse pas l'envoyer lui-même.
// On part de 10 000 points, puis on retire :
//  - 5 points par seconde de jeu,
//  - 250 points par code erroné,
//  - 1 500 points si la carte de chaleur (triche) a été affichée.
// Le score ne descend jamais sous 0.
function calculerScore(int $temps, int $erreurs, bool $triche): int
{
    $score = 10000 - 5 * $temps - 250 * $erreurs - ($triche ? 1500 : 0);
    return max(0, $score);
}

// GET /api/scores : les 10 meilleurs scores (Hall of Fame).
Flight::route('GET /api/scores', function () {
    $link = pg_connect("host=db port=5432 dbname=mydb user=postgres password=postgres");

    $sql = "SELECT pseudo, score, temps_secondes, erreurs, triche,
            TO_CHAR(date_partie, 'DD/MM/YYYY') AS date_partie
            FROM scores
            ORDER BY score DESC, temps_secondes ASC
            LIMIT 10";

    $resultats = pg_fetch_all(pg_query($link, $sql)) ?: [];

    // PostgreSQL renvoie tout en texte : on convertit pour avoir de vrais nombres et booléens en JSON.
    $classement = array_map(function ($ligne) {
        return [
            'pseudo' => $ligne['pseudo'],
            'score' => (int) $ligne['score'],
            'temps_secondes' => (int) $ligne['temps_secondes'],
            'erreurs' => (int) $ligne['erreurs'],
            'triche' => $ligne['triche'] === 't',
            'date_partie' => $ligne['date_partie']
        ];
    }, $resultats);

    Flight::json($classement);
});

// POST /api/scores : enregistre la partie d'un joueur.
// Corps JSON attendu : { "pseudo": "Fadila", "temps": 754, "erreurs": 2, "triche": false }
Flight::route('POST /api/scores', function () {
    $donnees = json_decode(Flight::request()->getBody(), true) ?? [];

    $pseudo = trim((string) ($donnees['pseudo'] ?? ''));
    $temps = filter_var($donnees['temps'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 86400]]);
    $erreurs = filter_var($donnees['erreurs'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1000]]);
    $triche = (bool) ($donnees['triche'] ?? false);

    // Vérification des données envoyées par le client.
    if ($pseudo === '' || mb_strlen($pseudo) > 20 || $temps === false || $erreurs === false) {
        Flight::json(['erreur' => 'Données invalides : pseudo (1 à 20 caractères), temps et erreurs entiers positifs.'], 400);
        return;
    }

    $score = calculerScore($temps, $erreurs, $triche);

    $link = pg_connect("host=db port=5432 dbname=mydb user=postgres password=postgres");

    // Requête paramétrée : protège contre les injections SQL.
    pg_query_params(
        $link,
        "INSERT INTO scores (pseudo, temps_secondes, erreurs, triche, score) VALUES ($1, $2, $3, $4, $5)",
        [$pseudo, $temps, $erreurs, $triche ? 't' : 'f', $score]
    );

    // Rang du joueur : nombre de parties strictement meilleures + 1.
    $rang = pg_fetch_result(pg_query_params(
        $link,
        "SELECT COUNT(*) + 1 FROM scores WHERE score > $1 OR (score = $1 AND temps_secondes < $2)",
        [$score, $temps]
    ), 0, 0);

    Flight::json(['score' => $score, 'rang' => (int) $rang], 201);
});

Flight::start();

?>
