# Le Vol du Louvre - Le Secret du Dragon de Jade

Projet de développement web: ENSG, ING2, 2026-2027.

Réalisé par Fadila Hrird et Laila El Ansar.

## Présentation du projet

Le Secret du Dragon de Jade est un escape game géographique se déroulant à Paris. Le joueur doit retrouver une antiquité chinoise dérobée au Louvre et élucider le meurtre d'Alexandre Moreau.

Le jeu repose sur l'exploration d'une carte interactive, la récupération d'objets, la résolution d'énigmes et l'analyse de pièces à conviction. Les lieux sélectionnés sont liés au patrimoine culturel chinois à Paris.

## Architecture de l'application

L'application repose sur une architecture client-serveur :

- Front-end : HTML, CSS, JavaScript, Vue.js et Leaflet.
- Back-end : PHP et FlightPHP.
- Base de données : PostgreSQL/PostGIS.

Le client communique avec l'API à l'aide de requêtes Fetch. Le serveur interroge la base de données et renvoie les résultats au format JSON.

Vue.js met à jour dynamiquement l'interface et l'inventaire sans recharger la page.

## Base de données

Nous avons choisi de regrouper les quatre types d'objets dans une table unique `objets`, puisqu'ils possèdent plusieurs attributs communs : nom, description, géométrie, icône et niveau minimal de zoom.

Le champ `type` détermine le comportement de chaque objet. Les champs `objet_requis` et `objet_libere` permettent de gérer les dépendances entre les objets. Le champ `visible_depart` détermine leur disponibilité au démarrage.

Les positions sont stockées sous forme de points dans le système WGS84 (EPSG:4326). Les fonctions PostGIS `ST_X()` et `ST_Y()` permettent d'extraire leur longitude et leur latitude.

## API FlightPHP

| Méthode | Route | Fonction |
|---|---|---|
| GET | `/api/objets` | Récupération des objets disponibles initialement |
| GET | `/api/objets/N` | Informations détaillées d'un objet |
| POST | `/api/objets/N/verifier-code` | Vérification du code d'un objet verrouillé |

Les résultats sont transmis au format JSON. Nous avons choisi de transmettre séparément la latitude et la longitude plutôt que d'utiliser du GeoJSON, car tous nos objets sont ponctuels.

Les conversions numériques nécessaires aux comparaisons sont effectuées en JavaScript.

La vérification du code des archives est réalisée côté serveur. Les requêtes SQL utilisant des paramètres transmis par le client sont exécutées avec `pg_query_params()`.

## Interface cartographique

Nous avons choisi Leaflet pour sa simplicité d'utilisation et ses fonctionnalités adaptées au projet : gestion des marqueurs, des événements de clic et des niveaux de zoom.

Le fond OpenStreetMap est assombri à l'aide d'un filtre CSS pour correspondre à l'ambiance policière du jeu.

Les marqueurs sont créés dynamiquement à partir des données de l'API. Leur visibilité dépend du niveau de zoom et de la progression du joueur. Les icônes ont une taille de 75 × 75 pixels et une ancre centrale.

## Interactions avec les objets

Les quatre types d'interactions sont implémentés :

- Objet récupérable : ajouté à l'inventaire et retiré de la carte.
- Objet code : affiche un code à quatre chiffres.
- Objet bloqué par un objet : nécessite de sélectionner le bon objet dans l'inventaire.
- Objet bloqué par un code : nécessite la saisie d'un code vérifié côté serveur.

Les nouveaux objets sont chargés progressivement par des appels à l'API.

## Fonctionnalités complémentaires

Afin de rendre l'enquête immersive, nous avons ajouté :

- Une introduction avec un article de presse, un dossier de police, les fiches des suspects et un SMS anonyme.
- Un téléphone interactif contenant des messages, des photos, des notes et des messages vocaux.
- La localisation cartographique d'une photographie à partir de coordonnées GPS fictives.
- Un dossier du trafic international contenant des pièces à conviction.
- Un rapport final et la résolution de l'affaire.

## Solution du jeu

### Position des objets

Les coordonnées sont exprimées en degrés décimaux dans le système WGS84.

| Objet | Lieu | Latitude | Longitude | Zoom min. |
|---|---|---|---|---|
| Sceau impérial | Musée Cernuschi | 48.8794 | 2.3126 | 17 |
| Téléphone | Musée Cernuschi | 48.8793 | 2.3128 | 16 |
| Coffret en laque | Maison Loo | 48.87675 | 2.30775 | 17 |
| Manuscrit ancien | Musée Guimet | 48.8651 | 2.2938 | 16 |
| Archives confidentielles | Musée Guimet | 48.8653 | 2.2935 | 17 |
| Dossier du trafic | Centre culturel de Chine | 48.8620 | 2.3100 | 17 |
| Dragon de jade | Maison Guimet | 48.8664 | 2.2946 | 18 |

### Ordre de résolution

1. Récupérer le sceau impérial et le téléphone au musée Cernuschi.
2. Déverrouiller le téléphone avec le code **1409**, correspondant au jour et au mois de naissance de la victime.
3. Sélectionner le sceau dans l'inventaire et ouvrir le coffret à la Maison Loo.
4. Consulter le manuscrit au musée Guimet pour découvrir le code **1368**.
5. Déverrouiller les archives confidentielles avec ce code.
6. Récupérer le dossier du trafic au Centre culturel de Chine.
7. Consulter le bon de transfert pour localiser le dragon à la Maison Guimet.
8. Récupérer le dragon et compléter le rapport final.

### Résolution de l'enquête

- Meurtrier : Mei Lin.
- Financier : Victor Laurent.
- Mobile : empêcher la révélation du trafic d'antiquités.
- Organisation criminelle : le Lotus Noir.
- Localisation du dragon : Maison Guimet.

Claire Dubois est à l'origine du SMS anonyme.

Fond cartographique : © OpenStreetMap contributors.

---




## Environnement Docker et déploiement

Construit un environnement Docker avec Apache+PHP+Flight, Postgres/PostGIS, pgAdmin, GeoServer.

## Structure générale

L’environnement est composé de 5 services (définis dans `docker-compose.yml`) :

| Service                | Nom interne | Rôle                                    | Ports exposés (hôte:docker) | Volume principal                         |
| ---------------------- | ----------- | --------------------------------------- | --------------------------- | ---------------------------------------- |
| **Apache+PHP**         | web         | Serveur web pour application Flight PHP | `1234:80`                   | `./apache-php/src:/var/www/html`         |
| **PostgreSQL+PostGIS** | db          | Base de données spatiale                | `5432`                      | `pg_data:/var/lib/postgresql/data`       |
| **pgAdmin**            | pgadmin     | Interface web pour gérer Postgres       | `5050:80`                   | `pgadmin_data:/var/lib/pgadmin`          |
| **GeoServer**          | geoserver   | Serveur cartographique (WMS, WFS, WCS)  | `8080:8080`                 | `geoserver_data:/opt/geoserver/data_dir` |
| **GDAL**               | gdal        | Librairie de conversion de données géo  |                             | `./data:/data`

## Détails des services

### Apache+PHP+Flight

- basé sur `./apache-php/Dockerfile`
- fichiers sources dans `./apache-php/src`
- http://localhost:1234

### Postgres+PostGIS

- user: `postgres`, pass: `postgres`, base: `mydb`, port: `5432`
- Sur un volume PostgreSQL vierge, Docker exécute les scripts de `db/` dans cet ordre.
  1. `init.sql` active PostGIS et crée la table d’exemple `points`.
  2. `objets.sql` crée la table `objets` et ses cinq premières entrées.
  3. `scenario_chine.sql` installe le scénario du dragon et ajoute le téléphone et le dossier.
  4. `interactions.sql` configure les indices, les objets visibles et leur déblocage.
- Un volume existant conserve ses données. Modifier ces fichiers ne met pas à jour une base déjà initialisée.

### pgadmin

- user: `admin@admin.com`, pass: `admin`
- permet de se connecter à postgres si besoin (host `db`, port `5432`, user/pass, sans SSL)
- http://localhost:5050

### GeoServer

- user: `admin`, pass: `geoserver`
- http://localhost:8080/geoserver

### GDAL

- permet de faire des transformations de rasters ou vecteurs
- accède au dossier `./data`
- ouvrir un shell dans le conteneur: `docker compose run --rm -it gdal sh`
- exécuter des commandes GDAL

## Volumes & persistance

Les volumes Docker permettent de conserver les données même si le conteneur est supprimé et/ou relancé :

- un volume pour Apache+PHP (monté sur le dossier `./apache-php/src`)
- trois autres volumes Docker pour les données (attention, les données de ces volumes ne sont pas accessibles en local, voir «Sauvegarde» plus loin)
- un volume pour les données géospatiales (`./data`)

```yml
volumes:
  pg_data:
  pgadmin_data:
  geoserver_data:
```

- `pg_data` stocke la base PostGIS (schémas, données, utilisateurs)
- `pgadmin_data` stocke les données pgadmin (connexions)
- `geoserver_data` stocke la configuration GeoServer (workspaces)

## Commandes de base

```sh
# lance la stack Docker
docker compose up
docker compose up -d # en mode daemon

# arrête la stack
docker compose down
```

Après le démarrage, ouvrez [la liste des objets de départ](http://localhost:1234/api/objets).
Elle doit contenir le sceau impérial, le coffret en laque et le téléphone (identifiants 1, 2 et 6).

**Attention** à l’option `-v` de `docker compose down`. Elle supprime aussi les volumes de PostgreSQL, pgAdmin et GeoServer.

## Sauvegarde

Pour récupérer en local les données de la BDD et de GeoServer, exécutez les scripts respectifs depuis la racine du projet

```sh
# Copie des workspaces GeoServer
# docker compose cp <container>:<from> <to>
docker compose cp geoserver:/opt/geoserver/data_dir/workspaces/. ./geoserver-workspaces/

# Export SQL de la base (dump)
docker compose exec -t db pg_dump --inserts -U postgres -d mydb > "./db/backup.sql"
```

- un dossier `./geoserver-workspaces` est créé pour les données des workspaces GeoServer
- un fichier `./db/backup.sql` est créé pour un dump de la BDD
