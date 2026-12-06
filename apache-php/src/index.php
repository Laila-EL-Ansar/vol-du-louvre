<?php

declare(strict_types=1);

require_once 'flight/Flight.php';

Flight::route('/', function() {
    Flight::render('accueil');
});

Flight::route('/test-db', function () {
    $host = 'db';
    $port = 5432;
    $dbname = 'mydb';
    $user = 'postgres';
    $pass = 'postgres';

    // Connexion BDD
    $link = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$pass");

    $sql = "SELECT id, name, ST_X(geom) AS longitude,
        ST_Y(geom) AS latitude FROM points";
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
            ORDER BY id";

    $query = pg_query($link, $sql);
    $results = pg_fetch_all($query);

    Flight::json($results);
});

Flight::route('GET /api/objets/@id', function ($id) {

    $link = pg_connect("host=db port=5432 dbname=mydb user=postgres password=postgres");

    $sql = "SELECT id, nom, description, type,
            zoom_min, icone, objet_requis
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

Flight::start();

?>