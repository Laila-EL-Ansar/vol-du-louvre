
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Le Secret du Dragon de Jade</title>

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Vue.js -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>

    <!-- Notre feuille de style -->
    <link rel="stylesheet" href="/style.css?v=8">

</head>

<body>

    <div id="app">

        <!-- Inventaire -->

        <aside id="inventaire">

            <h2>Inventaire</h2>

            <p>{{ inventaire.length }}/7 objets récupérés</p>

            <div class="grille-inventaire">

                <div class="case-inventaire"
                    v-for="n in 8"
                    :key="n"
                    :class="{ selectionne: inventaire[n - 1] &&
                            objetSelectionne !== null &&
                            objetSelectionne.id === inventaire[n - 1].id }"
                    @click="ouvrirObjet(inventaire[n - 1])">

                    <template v-if="inventaire[n - 1]">

                        <img :src="'/images/' + inventaire[n - 1].icone"
                             :alt="inventaire[n - 1].nom">

                        <span>{{ inventaire[n - 1].nom }}</span>

                    </template>

                </div>

            </div>

            <p v-if="inventaire.length === 0">
                Aucun objet récupéré.
            </p>

        </aside>


        <!-- Carte Leaflet -->

        <div id="map"></div>


        <!-- Téléphone interactif -->

        <div class="fond-telephone"
             v-if="telephoneOuvert"
             @click.self="telephoneOuvert = false">

            <div class="telephone-fenetre">

                <button class="fermer-telephone"
                        @click="telephoneOuvert = false">
                    ✕
                </button>

                <div class="encoche-telephone"></div>

                <div class="ecran-telephone">

                    <!-- Téléphone verrouillé -->

                    <template v-if="!telephoneDeverrouille">

                        <p class="date-telephone">
                            Jeudi 10 décembre
                        </p>

                        <h1 class="heure-telephone">22:14</h1>

                        <div class="verrou-telephone">🔒</div>

                        <h3>Saisissez votre code PIN</h3>


                        <!-- Les quatre points du code PIN -->

                        <div class="points-pin">

                            <span v-for="n in 4"
                                  :key="n"
                                  :class="{ rempli: codePin.length >= n }">
                            </span>

                        </div>


                        <!-- Message d'erreur -->

                        <p class="erreur-pin" v-if="erreurPin">
                            Code incorrect
                        </p>


                        <!-- Clavier numérique -->

                        <div class="clavier-pin">

                            <button v-for="n in 9"
                                    :key="n"
                                    @click="ajouterChiffre(n)">
                                {{ n }}
                            </button>

                            <div></div>

                            <button @click="ajouterChiffre(0)">
                                0
                            </button>

                            <button @click="supprimerChiffre()">
                                ⌫
                            </button>

                        </div>

                    </template>


                    <!-- Téléphone déverrouillé -->

                    <template v-else>

                        <!-- Ecran d'accueil -->

                        <template v-if="applicationActive === null">

                            <p class="date-telephone">Jeudi 10 décembre</p>

                            <h1 class="heure-telephone">22:14</h1>

                            <div class="applications-telephone">

                                <div class="application"
                                    @click="ouvrirApplication('messages')">

                                    <div class="icone-app app-messages">💬</div>
                                    <span>Messages</span>

                                </div>

                                <div class="application"
                                    @click="ouvrirApplication('photos')">

                                    <div class="icone-app app-photos">🖼️</div>
                                    <span>Photos</span>

                                </div>

                                <div class="application"
                                    @click="ouvrirApplication('notes')">

                                    <div class="icone-app app-notes">📝</div>
                                    <span>Notes</span>

                                </div>

                                <div class="application"
                                    @click="ouvrirApplication('appels')">

                                    <div class="icone-app app-appels">📞</div>
                                    <span>Appels</span>

                                </div>

                            </div>

                            <p class="proprietaire-telephone">
                                Alexandre Moreau
                            </p>

                        </template>


                        <!-- Application Messages -->

                        <template v-else-if="applicationActive === 'messages'">

                            <div class="entete-application">

                                <button @click="retourTelephone()">❮</button>

                                <h3 v-if="conversationActive === null">
                                    Messages
                                </h3>

                                <h3 v-else>
                                    {{ conversationActive.nom }}
                                </h3>

                            </div>


                            <!-- Liste des conversations -->

                            <div class="liste-conversations"
                                v-if="conversationActive === null">

                                <div class="conversation"
                                    v-for="conversation in conversations"
                                    :key="conversation.id"
                                    @click="ouvrirConversation(conversation)">

                                    <div class="avatar-conversation">
                                        {{ conversation.initiales }}
                                    </div>

                                    <div class="info-conversation">

                                        <div class="nom-conversation">

                                            {{ conversation.nom }}

                                            <span>{{ conversation.heure }}</span>

                                        </div>

                                        <p class="apercu-message">
                                            {{ conversation.messages[conversation.messages.length - 1].texte }}
                                        </p>

                                    </div>

                                </div>

                            </div>


                            <!-- Conversation ouverte -->

                            <div class="discussion" v-else>

                                <p class="date-discussion">
                                    Jeudi 10 décembre
                                </p>

                                <div v-for="(message, index) in conversationActive.messages"
                                    :key="index"
                                    class="bulle-message"
                                    :class="message.auteur === 'Alexandre'
                                            ? 'message-envoye'
                                            : 'message-recu'">

                                    {{ message.texte }}

                                </div>

                            </div>

                        </template>


                        <!-- Autres applications : provisoire -->

                        <template v-else>

                            <div class="entete-application">

                                <button @click="retourTelephone()">❮</button>

                                <h3>{{ applicationActive }}</h3>

                            </div>

                            <p>Application en cours de développement.</p>

                        </template>

                    </template>

                </div>

                <div class="barre-telephone"></div>

            </div>

        </div>

    </div>


    <script>

        // ==========================
        // INITIALISATION DE VUE.JS
        // ==========================

        const app = Vue.createApp({

            data() {
                return {
                    inventaire: [],
                    objetSelectionne: null,
                    objetsDebloques: [],
                    telephoneOuvert: false,
                    telephoneDeverrouille: false,
                    codePin: "",
                    erreurPin: false,
                    applicationActive: null,
                    conversationActive: null,

                    conversations : [
                        {
                            id: 1,
                            nom: "Claire Dubois",
                            initiales:"CD",
                            heure:"21:43",
                            messages: [
                                {
                                    auteur: "Claire",
                                    texte: "Alexandre, as-tu avancé sur les recherches concernant le dragon ?"
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Oui. Quelque chose ne colle pas dans les certificats de provenance."
                                },
                                {
                                    auteur: "Claire",
                                    texte: "Tu devrais consulter les archives du musée Guimet."
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Tu connais le code d'accès ?"
                                },
                                {
                                    auteur: "Claire",
                                    texte: "On m'a dit que c'était l'année du début de la dynastie Ming."
                                },
                                {
                                    auteur: "Claire",
                                    texte: "Alexandre, rappelle-moi dès que possible. C'est urgent."
                                }
                            ]
                        },
                        {
                            id: 2,
                            nom: "Victor Laurent",
                            initiales: "VL",
                            heure: "19:26",
                            messages: [
                                {
                                    auteur: "Victor",
                                    texte: "Avez-vous retrouvé les documents dont nous avions parlé ?"
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Oui. Je sais désormais d'où viennent certaines pièces de votre collection."
                                },
                                {
                                    auteur: "Victor",
                                    texte: "Vous ne comprenez pas la situation."
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Les autorités seront informées demain matin."
                                },
                                {
                                    auteur: "Victor",
                                    texte: "Nous devons trouver un arrangement."
                                }
                            ]
                        },
                        {
                            id: 3,
                            nom: "Mei Lin",
                            initiales: "ML",
                            heure: "18:52",
                            messages: [
                                {
                                    auteur: "Alexandre",
                                    texte: "Il faut que nous parlions des certificats falsifiés."
                                },
                                {
                                    auteur: "Mei Lin",
                                    texte: "Je ne vois pas de quoi vous parlez."
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Retrouvons-nous ce soir au musée."
                                },
                                {
                                    auteur: "Mei Lin",
                                    texte: "Impossible. Je suis à Londres actuellement."
                                }
                            ]
                        }
                    ]
                };
            },

            methods: {

                ouvrirApplication(application) {

                    this.applicationActive = application;
                    this.conversationActive = null;
                },

                ouvrirConversation(conversation) {

                    this.conversationActive = conversation;
                },

                retourTelephone() {

                    if (this.conversationActive !== null) {

                        this.conversationActive = null;

                    } else {

                        this.applicationActive = null;

                    }
                },

                async debloquerParCode(objet) {

                    // Vérifier si l'objet est déjà débloqué

                    if (this.objetsDebloques.includes(Number(objet.id))) {

                        alert("Ces archives sont déjà ouvertes.");
                        return;

                    }

                    try {

                        // Récupération de l'indice

                        const response = await fetch('/api/objets/' + objet.id);

                        if (!response.ok) {
                            throw new Error("Objet introuvable");
                        }

                        const details = await response.json();

                        // Demander le code au joueur

                        const codeSaisi = prompt(
                            details.indice + "\n\nSaisissez le code à quatre chiffres :"
                        );

                        if (codeSaisi === null) {
                            return;
                        }

                        // Vérifier le format du code

                        if (!/^\d{4}$/.test(codeSaisi)) {

                            alert("Le code doit contenir quatre chiffres.");
                            return;

                        }

                        // Envoyer le code à notre API

                        const verification = await fetch(
                            '/api/objets/' + objet.id + '/verifier-code',
                            {
                                method: 'POST',

                                headers: {
                                    'Content-Type': 'application/json'
                                },

                                body: JSON.stringify({
                                    code: codeSaisi
                                })
                            }
                        );

                        if (!verification.ok) {
                            throw new Error("Erreur de vérification");
                        }

                        const resultat = await verification.json();

                        if (resultat.succes) {

                            // Faire apparaître le nouvel objet

                            if (resultat.objet_libere !== null) {

                                await chargerObjet(resultat.objet_libere);

                            }

                            this.objetsDebloques.push(Number(objet.id));

                            alert("Les archives sont déverrouillées.");

                        } else {

                            alert("Code incorrect.");

                        }

                    } catch (erreur) {

                        console.error(erreur);

                        alert("Impossible de déverrouiller les archives.");

                    }
                },

                async afficherCode(objet) {

                    try {

                        const response = await fetch('/api/objets/' + objet.id);

                        if (!response.ok) {
                            throw new Error("Objet introuvable");
                        }

                        const details = await response.json();

                        // Affichage du code découvert

                        alert("Code découvert : " + details.code);

                        // Chargement du nouvel objet

                        if (!this.objetsDebloques.includes(Number(objet.id))) {

                            if (details.objet_libere !== null) {

                                await chargerObjet(details.objet_libere);

                            }

                            this.objetsDebloques.push(Number(objet.id));
                        }

                    } catch (erreur) {

                        console.error(erreur);

                        alert("Impossible de consulter le manuscrit.");

                    }
                },

                async debloquerObjet(objet) {

                    if (this.objetsDebloques.includes(Number(objet.id))) {

                        alert("Cet objet a déjà été débloqué.");
                        return;
                    }

                    try {

                        const response = await fetch('/api/objets/' + objet.id);

                        if (!response.ok) {
                            throw new Error("Objet introuvable");
                        }

                        const details = await response.json();

                        if (this.objetSelectionne !== null &&
                            Number(this.objetSelectionne.id) ===
                            Number(details.objet_requis)) {

                            // Chargement du nouvel objet

                            if (details.objet_libere !== null) {

                                await chargerObjet(details.objet_libere);

                            }

                            // Enregistrement du déblocage

                            this.objetsDebloques.push(Number(objet.id));

                            this.objetSelectionne = null;

                            alert("Bravo ! Vous avez déverrouillé le coffret.");

                        } else {

                            // Affichage de l'indice provenant de PostGIS

                            alert(details.indice || "Il vous manque un objet.");

                        }

                    } catch (erreur) {

                        console.error(erreur);

                        alert("Impossible de débloquer cet objet.");

                    }
                },
                                                // Ouverture d'un objet de l'inventaire

                ouvrirObjet(objet) {

                    if (!objet) {
                        return;
                    }

                    // Ouverture du téléphone
                    if (Number(objet.id) === 6) {

                        this.telephoneOuvert = true;

                    } else {

                        // Sélection ou désélection de l'objet

                        if (this.objetSelectionne !== null &&
                            this.objetSelectionne.id === objet.id) {

                            this.objetSelectionne = null;

                        } else {

                            this.objetSelectionne = objet;

                        }
                    }
                },


                // Ajouter un chiffre au code PIN

                ajouterChiffre(chiffre) {

                    this.erreurPin = false;

                    if (this.codePin.length < 4) {

                        this.codePin += String(chiffre);

                    }

                    if (this.codePin.length === 4) {

                        this.verifierCode();

                    }
                },


                // Supprimer le dernier chiffre

                supprimerChiffre() {

                    this.codePin = this.codePin.slice(0, -1);

                    this.erreurPin = false;
                },


                // Vérification du code PIN

                verifierCode() {

                    if (this.codePin === "1409") {

                        this.telephoneDeverrouille = true;

                        this.erreurPin = false;

                    } else {

                        this.erreurPin = true;

                    }

                    this.codePin = "";
                }

            }

        });

        const jeu = app.mount('#app');


        // ==========================
        // INITIALISATION DE LA CARTE
        // ==========================

        var map = L.map('map').setView([48.8566, 2.3522], 13);


        // Fond cartographique sombre

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {

            maxZoom: 19,

            className: 'carte-sombre',

            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'

        }).addTo(map);


        // Tableau des marqueurs

        var marqueurs = [];


        // ==========================
        // RECUPERATION DES OBJETS
        // ==========================

        // Création d'un marqueur sur la carte

        function creerMarqueur(objet) {

            // Empêcher la création de doublons

            var existeDeja = marqueurs.some(
                element => Number(element.objet.id) === Number(objet.id)
            );

            if (existeDeja) {
                return;
            }

            var icone = L.icon({
                iconUrl: '/images/' + objet.icone,
                iconSize: [75, 75],
                iconAnchor: [37.5, 37.5],
                popupAnchor: [0, -37.5]
            });

            var marker = L.marker([
                objet.latitude,
                objet.longitude
            ], {
                icon: icone
            });

            // Interaction avec les objets

            marker.on('click', async function () {

                var dejaRecupere = jeu.inventaire.some(
                    item => Number(item.id) === Number(objet.id)
                );

                if (objet.type === 'recuperation' && !dejaRecupere) {

                    try {

                        // Récupération des informations de l'objet

                        const response = await fetch('/api/objets/' + objet.id);

                        if (!response.ok) {
                            throw new Error("Objet introuvable");
                        }

                        const details = await response.json();

                        // Chargement de l'objet éventuellement libéré

                        if (details.objet_libere !== null) {

                            await chargerObjet(details.objet_libere);

                        }

                        // Ajout à l'inventaire sans doublon

                        if (!jeu.inventaire.some(
                            item => Number(item.id) === Number(objet.id)
                        )) {

                            jeu.inventaire.push(details);

                        }

                        actualiserMarqueurs();

                        // Récupération du dragon de jade

                        if (Number(objet.id) === 5) {

                            alert("Vous avez retrouvé le dragon de jade !");

                        }

    } catch (erreur) {

        console.error(erreur);

        alert("Impossible de récupérer cet objet.");

    }

                } else if (objet.type === 'deblocage_objet') {

                    jeu.debloquerObjet(objet);

                } else if (objet.type === 'code') {

                    jeu.afficherCode(objet);

                } else if (objet.type === 'deblocage_code') {

                    jeu.debloquerParCode(objet);

                } else {

                    marker.bindPopup(objet.nom).openPopup();

                }

            });

            marqueurs.push({
                marker: marker,
                objet: objet
            });

            actualiserMarqueurs();
        }


        // Chargement des objets disponibles au démarrage

        fetch('/api/objets')
            .then(response => response.json())
            .then(data => {

                data.forEach(objet => {
                    creerMarqueur(objet);
                });

            })
            .catch(erreur => console.error(erreur));

        // Chargement d'un nouvel objet depuis l'API

        async function chargerObjet(id) {

            const response = await fetch('/api/objets/' + id);

            if (!response.ok) {
                throw new Error("Impossible de charger l'objet");
            }

            const objet = await response.json();

            creerMarqueur(objet);
        }
        // ==========================
        // GESTION DU ZOOM
        // ==========================

        function actualiserMarqueurs() {

            var zoomActuel = map.getZoom();

            marqueurs.forEach(element => {

                var dejaRecupere = jeu.inventaire.some(

                    objet => String(objet.id) === String(element.objet.id)

                );

                if (zoomActuel >= Number(element.objet.zoom_min)
                    && !dejaRecupere) {

                    element.marker.addTo(map);

                } else {

                    element.marker.remove();

                }

            });

        }

        map.on('zoomend', actualiserMarqueurs);

    </script>

</body>

</html>
