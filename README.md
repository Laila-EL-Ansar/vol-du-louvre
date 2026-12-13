# Le Vol du Louvre - Le Secret du Dragon de Jade

Projet de développement web: ENSG, ING2, 2026-2027.

Réalisé par Fadila Hrird et Laila El Ansar.

## Présentation du projet

Le Secret du Dragon de Jade est un escape game géographique se déroulant à Paris. Un dragon de jade disparaît d’une exposition temporaire au Louvre. Alexandre Moreau, chargé d’en vérifier la provenance, est retrouvé mort. Un SMS anonyme invite le joueur à examiner la copie du rapport de disparition laissée par Alexandre près de la pyramide.

L’exposition, les personnages et les faits sont fictifs. Les lieux réels servent de décor à l’enquête.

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

Le champ `type` détermine le comportement de chaque objet. Les champs `objet_requis` et `objet_libere` permettent de gérer les dépendances entre les objets. Seul le rapport du Louvre possède `visible_depart = TRUE`. Comme il ouvre trois pistes, sa récupération déclenche dans `accueil.php` le chargement des objets 1, 2 et 6 via l’API.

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
| Rapport du Louvre | Pyramide du Louvre | 48.8606 | 2.3359 | 16 |
| Sceau impérial | Musée Cernuschi | 48.8794 | 2.3126 | 17 |
| Téléphone | Musée Cernuschi | 48.8793 | 2.3128 | 16 |
| Coffret en laque | Maison Loo | 48.87675 | 2.30775 | 17 |
| Manuscrit ancien | Musée Guimet | 48.8651 | 2.2938 | 16 |
| Archives confidentielles | Musée Guimet | 48.8653 | 2.2935 | 17 |
| Dossier du trafic | Centre culturel de Chine | 48.8620 | 2.3100 | 17 |
| Dragon de jade | Maison Guimet | 48.8664 | 2.2946 | 18 |

### Ordre de résolution

1. Zoomer sur la pyramide du Louvre et récupérer le rapport. Relever la référence **HL-MING-063** sur le bordereau de retour. La note manuscrite mentionne le musée Cernuschi et la Maison Loo.
2. Récupérer le sceau impérial et le téléphone au musée Cernuschi.
3. Déverrouiller le téléphone avec le code **1409**, jour et mois de naissance d’Alexandre. Comparer les SMS de Mei Lin aux informations de la photo du 10 décembre à 18 h 32. Elle affirme être à Londres alors que la photo la situe à Paris.
4. Sélectionner le sceau dans l'inventaire et ouvrir le coffret à la Maison Loo.
5. Consulter le manuscrit au musée Guimet pour découvrir le code **1368**.
6. Déverrouiller les archives confidentielles avec ce code.
7. Récupérer le dossier au Centre culturel de Chine. Le registre identifie le financier et les échanges internes éclairent le rôle de Mei Lin.
8. Comparer le bon de transfert au rapport du Louvre. Les deux portent la même référence, mais le dragon a été livré à la Maison Guimet au lieu de revenir au prêteur.
9. Récupérer le dragon au 19, avenue d’Iéna, au zoom 18. Répondre aux six questions du rapport final. Les documents restent accessibles dans l’inventaire en cas d’erreur.

### Résolution de l'enquête

- Meurtrier : Mei Lin.
- Financier : Victor Laurent.
- Mobile : empêcher la révélation du trafic d'antiquités.
- Organisation responsable du vol au Louvre : le Lotus Noir.
- Localisation du dragon : Maison Guimet.
- Référence commune au bordereau et au bon de transfert : **HL-MING-063**.

Le réseau comptait revendre le dragon avec de faux certificats. Mei Lin a agi seule pour empêcher Alexandre de prévenir la police. Victor Laurent finançait le trafic sans avoir commandité le meurtre. Claire Dubois est à l’origine du SMS anonyme.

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
  5. `louvre.sql` ajoute le huitième objet et fait du Louvre le point de départ.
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
Elle doit contenir uniquement le rapport du Louvre (identifiant 8).

### Mise à jour d’une base existante à sept objets

Si l’API renvoie encore les objets 1, 2 et 6, exécutez uniquement le script suivant depuis la racine du dépôt, avec le service `db` démarré. Dans PowerShell, utilisez ces deux lignes.

```powershell
docker compose cp ./db/louvre.sql db:/tmp/louvre.sql
docker compose exec -T db psql -v ON_ERROR_STOP=1 -U postgres -d mydb -f /tmp/louvre.sql
```

Le script conserve les sept objets, ajoute le rapport sans doublon et modifie la visibilité initiale. Rechargez la page pour démarrer la nouvelle enquête.

**Attention** à l’option `-v` de `docker compose down`. Elle supprime aussi les volumes de PostgreSQL, pgAdmin et GeoServer.

## Musique et bruitages

La musique démarre à l’ouverture du dossier. La note de musique permet de la couper
indépendamment des bruitages. Son volume baisse pendant les messages vocaux.

Musique d’ambiance — Alex Morgan, *Noir Jazz Detective Midnight Mystery* (Pixabay, 587403).

L’icône du haut-parleur active ou coupe les effets sonores sans modifier les messages vocaux.
Le navigateur conserve ce choix localement. Les effets de Kenney proviennent des collections
[Interface Sounds](https://kenney.nl/assets/interface-sounds) et [RPG Audio](https://kenney.nl/assets/rpg-audio),
sous licence [CC0](https://creativecommons.org/publicdomain/zero/1.0/).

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
