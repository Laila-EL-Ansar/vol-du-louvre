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

Flight::start();

?>
