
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
    <link rel="stylesheet" href="/style.css?v=18">

</head>

<body>

    <div id="app">


        <!-- Introduction et documents consultables pendant la partie -->
        <section v-if="etapeIntroduction !== null" class="intro-enquete" role="dialog" aria-modal="true" aria-label="Dossier d'enquête">
            <div class="intro-cadre">
                <header class="intro-entete"><span>AFFAIRE N° 2026-1210</span><span>CONFIDENTIEL</span></header>
                <div class="intro-contenu" :key="etapeIntroduction">
                    <section v-if="etapeIntroduction === 0" class="intro-titre">
                        <p>PARIS — 11 DÉCEMBRE 2026</p>
                        <h1>Le Vol du Louvre</h1><h2>Le Secret du Dragon de Jade</h2>
                        <p>Un chef-d'œuvre disparu. Un expert retrouvé mort.<br>Deux affaires. Une seule vérité.</p>
                    </section>
                    <section v-else-if="etapeIntroduction === 1" class="intro-journal">
                        <img src="/images/documents/journal.png" alt="Article fictif : vol au Louvre et décès d'Alexandre Moreau">
                    </section>
                    <article v-else-if="etapeIntroduction === 2" class="fiche-police">
                        <div class="fiche-entete"><span>PRÉFECTURE DE POLICE DE PARIS<br><small>Direction de la police judiciaire</small></span><span class="tampon-police">CONFIDENTIEL</span></div>
                        <h2>Rapport préliminaire</h2>
                        <p class="fiche-reference">AFFAIRE N° 2026-1210 · 11 DÉCEMBRE 2026</p>
                        <h3>Objet de l'enquête</h3><p>Disparition d'un dragon de jade de la dynastie Ming et décès suspect d'Alexandre Moreau, expert en antiquités asiatiques.</p>
                        <h3>Premières constatations</h3><p>La victime a été retrouvée sans vie dans la soirée du 10 décembre. Son téléphone et plusieurs documents professionnels sont introuvables. Un lien entre les deux affaires est envisagé, sans être établi à ce stade.</p>
                        <h3>Personnes à entendre</h3><p>Claire Dubois, Victor Laurent et Mei Lin. Leurs déclarations et leurs liens avec la victime figurent dans les fiches jointes.</p>
                        <p class="fiche-observation">Priorité : retrouver les pièces manquantes et vérifier les déclarations recueillies.</p>
                    </article>
                    <section v-else-if="etapeIntroduction === 3">
                        <nav class="onglets-fiches" aria-label="Personnages">
                            <button v-for="(fiche,i) in fichesPolice" :key="fiche.nom" :class="{active: indexFiche === i}" :aria-pressed="indexFiche === i" @click="indexFiche = i">{{ fiche.nom }}</button>
                        </nav>
                        <article class="fiche-police">
                            <div class="fiche-entete"><span>PRÉFECTURE DE POLICE DE PARIS<br><small>Direction de la police judiciaire</small></span><span class="tampon-police">CONFIDENTIEL</span></div>
                            <h2>Fiche d'identification</h2><p class="fiche-reference">AFFAIRE N° 2026-1210 · FICHE N° 0{{ indexFiche + 1 }}</p>
                            <div class="fiche-identite">
                                <figure class="portrait-police"><img :src="ficheActive.image" :alt="'Portrait illustratif de ' + ficheActive.nom" :style="{objectPosition: ficheActive.cadrage}"><figcaption>PIÈCE PHOTOGRAPHIQUE 0{{ indexFiche + 1 }}</figcaption></figure>
                                <div><p class="fiche-statut">{{ ficheActive.statut }}</p><h3>{{ ficheActive.nom }}</h3><p class="fiche-profession">{{ ficheActive.profession }}</p><dl><template v-for="info in ficheActive.infos" :key="info[0]"><dt>{{ info[0] }}</dt><dd>{{ info[1] }}</dd></template></dl></div>
                            </div>
                            <h3>Contexte</h3><p>{{ ficheActive.contexte }}</p>
                            <h3>{{ ficheActive.titre }}</h3><p>{{ ficheActive.declaration }}</p>
                            <h3>Observations</h3><p class="fiche-observation">{{ ficheActive.observation }}</p>
                            <footer class="fiche-pied"><span>Établi le 11 décembre 2026</span><span class="tampon-police">ENQUÊTE EN COURS</span></footer>
                        </article>
                        <div class="navigation-fiches"><button class="bouton-enquete bouton-annuler" :disabled="indexFiche === 0" @click="indexFiche--">Fiche précédente</button><span>{{ indexFiche + 1 }} / {{ fichesPolice.length }}</span><button class="bouton-enquete bouton-annuler" :disabled="indexFiche === fichesPolice.length - 1" @click="indexFiche++">Fiche suivante</button></div>
                    </section>
                    <section v-else-if="etapeIntroduction === 4" class="intro-sms">
                        <p>VENDREDI 11 DÉCEMBRE — 08:37</p><h2>Numéro inconnu</h2>
                        <div>Alexandre savait qu'il prenait des risques.</div>
                        <div>Si vous voulez comprendre ce qui lui est arrivé, commencez par le musée Cernuschi. Il y a laissé quelque chose.</div>
                        <div>Je ne peux pas vous en dire plus. Soyez prudent.</div>
                    </section>
                    <section v-else class="intro-briefing"><h2>Votre mission</h2><p>Retrouvez le dragon de jade et découvrez la vérité sur la mort d'Alexandre Moreau.</p><ol><li>Explorez Paris et zoomez pour révéler les objets.</li><li>Cliquez sur les objets pour les examiner ou les récupérer.</li><li>Sélectionnez une pièce de l'inventaire pour ouvrir un objet verrouillé.</li><li>Relevez les indices et les codes dans les documents et le téléphone.</li></ol><p>Le journal, le dossier et les fiches resteront accessibles dans l'inventaire.</p></section>
                </div>
                <footer class="intro-navigation">
                    <template v-if="enqueteCommencee"><button class="bouton-enquete" @click="etapeIntroduction = null">Retour à l'enquête</button></template>
                    <template v-else><button v-if="etapeIntroduction > 0" class="bouton-enquete bouton-annuler" @click="etapeIntroduction--">Précédent</button><span>{{ etapeIntroduction + 1 }} / 6</span><button class="bouton-enquete" @click="avancerIntroduction">{{ etapeIntroduction === 5 ? 'Démarrer l’enquête' : etapeIntroduction === 0 ? 'Ouvrir le dossier' : 'Continuer' }}</button></template>
                </footer>
                <small class="intro-fiction">Jeu de fiction pédagogique. Les portraits illustrent des personnages fictifs ; les personnes réelles représentées et les institutions citées ne sont pas associées aux événements inventés.</small>
            </div>
        </section>

        <!-- Inventaire -->

        <aside id="inventaire">

            <h2>Inventaire</h2>

            <p>{{ inventaire.length }}/4 pièces à conviction</p>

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

            <nav class="documents-enquete" aria-label="Documents de l'enquête">
                <h3>Documents</h3>
                <button @click="ouvrirDocument(1)">Article de presse</button>
                <button @click="ouvrirDocument(2)">Dossier de police</button>
                <button @click="ouvrirDocument(3)">Fiches des suspects</button>
                <button @click="ouvrirDocument(4)">SMS anonyme</button>
            </nav>
        </aside>


        <!-- Carte Leaflet -->

        <div id="map"></div>

        <!-- Fenêtre d'enquête -->

        <div class="fond-enquete"
            v-if="fenetreEnquete.ouverte"
            @click.self="fermerFenetre()">

            <div class="fenetre-enquete">

                <div class="entete-enquete">

                    <span>AFFAIRE N° 2026-1210</span>

                    <span class="mention-confidentiel">
                        CONFIDENTIEL
                    </span>

                </div>

                <div class="contenu-enquete">

                    <img v-if="fenetreEnquete.image"
                        :src="'/images/' + fenetreEnquete.image"
                        class="image-enquete">

                    <div class="texte-enquete">

                        <h2>{{ fenetreEnquete.titre }}</h2>

                        <p>{{ fenetreEnquete.texte }}</p>

                        <div v-if="fenetreEnquete.type === 'recuperation'"
                            class="confirmation-recuperation">

                             Objet ajouté à l'inventaire !

                        </div>

                        <!-- Formulaire de déverrouillage -->

                        <div v-if="fenetreEnquete.type === 'code'"
                            class="formulaire-archives">

                            <input type="text"
                                v-model="codeArchives"
                                maxlength="4"
                                inputmode="numeric"
                                autocomplete="off"
                                placeholder="····"
                                class="saisie-archives"
                                @input="codeArchives = codeArchives.replace(/\D/g, ''); erreurArchives = ''"
                                @keyup.enter="verifierCodeArchives()">

                            <p v-if="erreurArchives"
                            class="erreur-archives">

                                {{ erreurArchives }}

                            </p>

                        </div>

                    </div>

                </div>

                <div class="pied-enquete">

                    <template v-if="fenetreEnquete.type === 'code'">

                        <button class="bouton-enquete bouton-annuler"
                                @click="fermerFenetre()"
                                :disabled="verificationEnCours">

                            Annuler

                        </button>

                        <button class="bouton-enquete"
                                @click="verifierCodeArchives()"
                                :disabled="codeArchives.length !== 4 || verificationEnCours">

                            Déverrouiller les archives

                        </button>

                    </template>

                    <button v-else
                            class="bouton-enquete"
                            @click="fermerFenetre()">

                        Poursuivre l'enquête

                    </button>

                </div>
            
            </div>
        
        </div>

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

                            <!-- Conversation ouverte -->

                            <div class="discussion" v-else>

                                <template v-for="(message, index) in conversationActive.messages"
                                        :key="index">

                                    <!-- Date ou heure du message -->

                                    <p v-if="message.date"
                                    class="date-discussion">

                                        {{ message.date }}

                                    </p>

                                    <!-- Bulle du message -->

                                    <div class="bulle-message"
                                        :class="message.auteur === 'Alexandre'
                                                ? 'message-envoye'
                                                : 'message-recu'">

                                        {{ message.texte }}

                                    </div>

                                    <!-- Confirmation de lecture -->

                                    <span v-if="message.lu"
                                        class="message-lu">

                                        {{ message.lu }}

                                    </span>

                                </template>

                             </div>

                        </template>

                        <template v-else-if="applicationActive === 'photos'">
                            <div class="entete-application">
                                <button @click="retourTelephone" aria-label="Retour">❮</button>
                                <h3>{{ photoActive ? photoActive.date : 'Photos' }}</h3>
                            </div>

                            <div v-if="!photoActive" class="galerie">
                                <button v-for="(photo, i) in photos" :key="photo.id"
                                        @click="choisirPhoto(i)">
                                    <img :src="photo.src" :alt="photo.description">
                                </button>
                            </div>
                            <section v-else class="visionneuse" aria-label="Photographie">
                                <img :src="photoActive.src" :alt="photoActive.description">
                                <div v-if="infosPhoto" class="infos-photo">
                                    <strong>IMG_{{ photoActive.id }}.png</strong>
                                    <div>{{ photoActive.date }} 2026 à {{ photoActive.heure }}</div>
                                    <template v-if="photoActive.lieu">
                                        <div>{{ photoActive.lieu }}</div>
                                        <div>Latitude {{ photoActive.latitude.toFixed(4) }}° N</div>
                                        <div>Longitude {{ photoActive.longitude.toFixed(4) }}° E</div>
                                        <button @click="localiserPhoto">Voir sur la carte</button>
                                    </template>
                                    <div v-else>Localisation indisponible</div>
                                </div>
                                <div class="commandes-photo">
                                    <button aria-label="Précédente" :disabled="indexPhoto === 0"
                                            @click="choisirPhoto(indexPhoto - 1)">‹</button>
                                    <span aria-live="polite">{{ indexPhoto + 1 }} / {{ photos.length }}</span>
                                    <button aria-label="Informations" :aria-expanded="infosPhoto"
                                            @click="infosPhoto = !infosPhoto">ⓘ</button>
                                    <button aria-label="Suivante" :disabled="indexPhoto === photos.length - 1"
                                            @click="choisirPhoto(indexPhoto + 1)">›</button>
                                </div>
                            </section>
                        </template>

                        <template v-else-if="applicationActive === 'notes'">
                            <div class="entete-application entete-notes">
                                <button @click="retourTelephone" aria-label="Retour">❮</button>
                                <h3>Notes</h3>
                            </div>
                            <article v-if="noteActive" class="lecture-note">
                                <small>{{ noteActive.date }} 2026 à {{ noteActive.heure }}</small>
                                <h2>{{ noteActive.titre }}</h2>
                                <p>{{ noteActive.texte }}</p>
                            </article>
                            <div v-else class="liste-notes">
                                <button v-for="note in notes" :key="note.titre" @click="noteActive = note">
                                    <strong>{{ note.titre }}</strong>
                                    <span><small>{{ note.date }}</small>{{ note.texte.split('\n')[0] }}</span>
                                </button>
                            </div>
                        </template>

                        <template v-else-if="applicationActive === 'appels'">
                            <div class="entete-application">
                                <button @click="retourTelephone" aria-label="Retour">❮</button>
                                <h3>Appels</h3>
                            </div>
                            <div class="onglets-appels">
                                <button :aria-pressed="!messagerie" @click="messagerie = false">Récents</button>
                                <button :aria-pressed="messagerie" @click="ouvrirMessagerie()">Messagerie vocale</button>
                            </div>
                            <div v-if="!messagerie" class="journal-appels">
                                <details v-for="appel in appels" :key="appel.date + appel.heure">
                                    <summary>
                                        <span :class="{ manque: appel.type === 'Manqué' }">
                                            {{ appel.nom }}
                                            <small>{{ appel.type }}{{ appel.audio ? ' · Message vocal' : '' }}</small>
                                        </span>
                                        <small>{{ appel.heure }}<br>{{ appel.date }} déc.</small>
                                        <span aria-hidden="true">ⓘ</span>
                                    </summary>
                                    <button v-if="appel.audio" @click="ouvrirMessagerie(appel.audio)">Écouter le message</button>
                                    <small v-else>{{ appel.duree || 'Aucune réponse' }}</small>
                                </details>
                            </div>
                            <div v-else class="journal-appels">
                                <article v-for="appel in messagesVocaux" :key="appel.audio">
                                    <strong>{{ appel.nom }}</strong>
                                    <small>{{ appel.date }} décembre 2026 à {{ appel.heure }}</small>
                                    <audio controls preload="metadata" :src="appel.audio" @play="pauseAutresMessages"
                                           :aria-label="'Message de ' + appel.nom"></audio>
                                    <details>
                                        <summary>Transcription</summary>
                                        <p>{{ appel.transcription }}</p>
                                    </details>
                                </article>
                            </div>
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
                    etapeIntroduction: 0,
                    enqueteCommencee: false,
                    indexFiche: 0,
                    fichesPolice: [
                        { nom: 'Alexandre Moreau', statut: 'Victime', image: '/images/portraits/alexandre.png', cadrage: '50% 30%', profession: 'Expert en antiquités asiatiques', infos: [['Date de naissance', '14 septembre 1978'], ['Âge', '48 ans'], ['Domicile', 'Paris']], contexte: 'Spécialiste de la dynastie Ming. Travaillait sur l’authentification et la provenance de plusieurs antiquités chinoises.', titre: 'Circonstances du décès', declaration: 'Retrouvé sans vie dans la soirée du 10 décembre 2026. La piste criminelle est envisagée.', observation: 'Le téléphone portable de la victime ainsi que plusieurs documents professionnels n’ont pas été retrouvés.' },
                        { nom: 'Claire Dubois', statut: 'Personne d’intérêt', image: '/images/portraits/claire.png', cadrage: '50% 40%', profession: 'Collaboratrice scientifique', infos: [['Lien avec la victime', 'Collègue et amie proche'], ['Dernière rencontre déclarée', '9 décembre 2026'], ['Alibi', 'Non confirmé']], contexte: 'Entretenait une relation étroite avec Alexandre. Ils ont dîné ensemble la veille du décès.', titre: 'Déclaration recueillie', declaration: '« Nous avons parlé de son travail. La discussion s’est un peu tendue, mais ça ne concernait que nous. »', observation: 'Refuse de préciser le sujet de leur désaccord. Emploi du temps du 10 décembre à vérifier.' },
                        { nom: 'Victor Laurent', statut: 'Personne d’intérêt', image: '/images/portraits/victor.png', cadrage: '54% 25%', profession: 'Homme d’affaires et collectionneur', infos: [['Lien avec la victime', 'Professionnel'], ['Dernier contact déclaré', '10 décembre 2026'], ['Alibi', 'À vérifier']], contexte: 'Propriétaire d’une collection privée d’antiquités asiatiques. Sollicitait régulièrement l’expertise de la victime.', titre: 'Déclaration recueillie', declaration: '« Monsieur Moreau était un expert parmi d’autres. Nos rapports étaient strictement professionnels. »', observation: 'Nature exacte de ses relations commerciales avec la victime à déterminer.' },
                        { nom: 'Mei Lin', statut: 'Personne d’intérêt', image: '/images/portraits/mei.png', cadrage: '50% 25%', profession: 'Historienne de l’art', infos: [['Lien avec la victime', 'Professionnel'], ['Spécialité', 'Dynastie Ming'], ['Alibi déclaré', 'Londres depuis le 9 décembre']], contexte: 'Spécialiste de l’authentification des antiquités chinoises. A collaboré avec Alexandre sur plusieurs expertises.', titre: 'Déclaration recueillie', declaration: '« Je suis à Londres depuis mercredi. Je n’ai rien de particulier à ajouter. »', observation: 'Entretien réalisé à distance. Déplacement déclaré non confirmé à ce stade.' }
                    ],
                    inventaire: [],
                    objetSelectionne: null,
                    objetsDebloques: [],
                    telephoneOuvert: false,
                    telephoneDeverrouille: false,
                    codePin: "",
                    erreurPin: false,
                    applicationActive: null,
                    indexPhoto: null,
                    noteActive: null,
                    messagerie: false,
                    audioPrioritaire: null,
                    appels: [
                        {
                            nom: 'Claire Dubois', date: 10, heure: '21:51', type: 'Manqué',
                            audio: '/audio/claire.m4a',
                            transcription: "Alex, c’est encore moi. Écoute, euh… je suis désolée pour hier soir. J’aurais pas dû partir comme ça. Il faut vraiment que tu me rappelles. J’ai appris quelque chose et euh… enfin, je préfère pas en parler au téléphone. Écoute, tu commences vraiment à m’inquiéter, là. Rappelle-moi, s’il te plaît."
                        },
                        { nom: 'Claire Dubois', date: 10, heure: '21:26', type: 'Manqué' },
                        { nom: 'Numéro masqué', date: 10, heure: '20:48', type: 'Manqué' },
                        { nom: 'Mei Lin', date: 10, heure: '19:42', type: 'Entrant', duree: '3 min 12 s' },
                        {
                            nom: 'Victor Laurent', date: 10, heure: '19:16', type: 'Manqué',
                            audio: '/audio/victor.m4a',
                            transcription: "Monsieur Moreau, Victor Laurent à l’appareil. Visiblement, notre conversation de tout à l’heure n’a pas suffi. Je vais donc être très clair. Les documents que vous avez en votre possession ne vous appartiennent pas. Et je vous déconseille vivement d’en faire des copies. Vous avez encore le temps de faire le bon choix, Monsieur Moreau. Profitez-en."
                        },
                        { nom: 'Victor Laurent', date: 10, heure: '18:54', type: 'Entrant', duree: '7 min 43 s' },
                        { nom: 'Musée Guimet', date: 10, heure: '16:23', type: 'Sortant', duree: '2 min 08 s' },
                        { nom: 'Maman', date: 10, heure: '11:32', type: 'Entrant', duree: '12 min 34 s' },
                        { nom: 'Claire Dubois', date: 9, heure: '19:48', type: 'Sortant', duree: '24 s' },
                        { nom: 'Numéro masqué', date: 9, heure: '15:17', type: 'Entrant', duree: '46 s' },
                        { nom: 'Victor Laurent', date: 8, heure: '10:12', type: 'Sortant', duree: '5 min 21 s' }
                    ],
                    notes: [
                        {
                            titre: 'Les certificats', date: '10 décembre', heure: '17:04',
                            texte: `J'ai enfin pu consulter les originaux.

Trois objets différents, trois propriétaires différents… et pourtant, le même numéro d'enregistrement.

Les dates ne correspondent pas non plus aux registres du musée.

Mei avait personnellement validé ces expertises. Difficile de croire qu'elle soit passée à côté.

Lui demander des explications avant d'aller voir la police demain matin.`
                        },
                        {
                            titre: '黑莲', date: '10 décembre', heure: '12:16',
                            texte: `Hēi Lián. Le Lotus Noir.

Ce symbole revient sur plusieurs documents, toujours dans le coin inférieur droit.

Retrouvé également sur une ancienne facture provenant de Hong Kong.

Une signature ? Un intermédiaire ? Une organisation ?

Vérifier les archives du musée Guimet.`
                        },
                        {
                            titre: 'Claire', date: '9 décembre', heure: '23:38',
                            texte: `On s'est disputés au restaurant ce soir.

Tout allait bien jusqu'à ce que je lui parle des certificats et de mon intention d'aller voir la police.

Elle s'est mise en colère. Elle m'a reproché de ne pas mesurer les conséquences de mes actes.

« Tu ne sais pas à qui tu as affaire, Alexandre. »

Elle est partie avant même qu'on ait terminé de dîner.

Je lui ai envoyé un message en rentrant. Aucune réponse.

Qu'est-ce qu'elle cherche à me cacher ?`
                        },
                        {
                            titre: 'V. Laurent', date: '8 décembre', heure: '16:52',
                            texte: `Encore lui.

Deux acquisitions en moins de six mois, pour un montant qui dépasse largement la valeur estimée des pièces.

Les paiements passent systématiquement par la même société écran.

Laurent prétend ne plus avoir de contact avec les marchands depuis septembre. J'ai pourtant retrouvé sa signature sur un document daté du 27 novembre.

Creuser la piste financière.`
                        },
                        {
                            titre: 'À faire', date: '6 décembre', heure: '10:48',
                            texte: `• Acheter des croquettes pour Moka
• Récupérer le manteau au pressing
• Appeler maman dimanche
• Rendre les livres à la bibliothèque
• Réserver le restaurant pour mercredi
• Acheter les cadeaux de Noël`
                        }
                    ],
                    infosPhoto: false,
                    // Métadonnées fictives. Position reprise de l'objet 7 dans scenario_chine.sql.
                    photos: [
                        { id: 1847, date: '10 décembre', heure: '18:32', description: 'Femme en manteau noir',
                          lieu: 'Centre culturel de Chine, Paris', latitude: 48.8620, longitude: 2.3100 },
                        { id: 1846, date: '10 décembre', heure: '16:47', description: 'Fragment sur un certificat' },
                        { id: 1844, date: '10 décembre', heure: '11:23', description: 'Lotus noir et or' },
                        { id: 1841, date: '9 décembre', heure: '20:36', description: 'Deux verres au bar' },
                        { id: 1839, date: '9 décembre', heure: '17:12', description: 'Quais au coucher du soleil' },
                        { id: 1834, date: '8 décembre', heure: '14:05', description: 'Boutique d’antiquités' },
                        { id: 1825, date: '6 décembre', heure: '10:42', description: 'Livre et café' },
                        { id: 1810, date: '3 décembre', heure: '15:18', description: 'Travail en atelier' },
                        { id: 1794, date: '22 novembre', heure: '12:30', description: 'Chat sur un canapé' }
                    ].map(photo => ({ ...photo, src: '/images/photos/IMG_' + photo.id + '.png' })),
                    conversationActive: null,

                    fenetreEnquete: {
                        ouverte: false,
                        titre:"",
                        texte:"",
                        image:"",
                        type:"indice"
                    },

                    objetVerrouille: null,
                    codeArchives: "",
                    erreurArchives: "",
                    verificationEnCours: false,

                    conversations: [
                        {
                            id: 1,
                            nom: "Claire Dubois",
                            initiales: "CD",
                            heure: "21:43",

                            messages: [
                                {
                                    date: "Mardi 8 décembre — 12:34",
                                    auteur: "Claire",
                                    texte: "Alex, t'es libre demain soir ? On pourrait aller dîner."
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Oui bien sûr ! Au même endroit que la dernière fois ?"
                                },
                                {
                                    auteur: "Claire",
                                    texte: "Parfait, 20h ?"
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Ça marche 😊"
                                },
                                {
                                    date: "Mercredi 9 décembre — 22:47",
                                    auteur: "Alexandre",
                                    texte: "Je viens de rentrer. Désolé d'avoir insisté au resto. Tu es bien rentrée ?"
                                },
                                {
                                    date: "Jeudi 10 décembre — 14:08",
                                    auteur: "Claire",
                                    texte: "J'ai repensé à ce que tu m'as dit hier soir. Tu comptes vraiment aller voir la police ?"
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Oui. Je peux plus faire comme si je savais rien."
                                },
                                {
                                    auteur: "Claire",
                                    texte: "Alex, on avait dit qu'on en parlerait avant de prendre une décision."
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Qu'est-ce que tu ne me dis pas, Claire ?"
                                },
                                {
                                    auteur: "Claire",
                                    texte: "C'est pas une conversation à avoir par téléphone."
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Bon. Je vais passer aux archives de Guimet. Tu connais le code ?"
                                },
                                {
                                    auteur: "Claire",
                                    texte: "Essaie l'année du début de la dynastie Ming."
                                },
                                {
                                    auteur: "Claire",
                                    texte: "Mais ne fais rien avant qu'on se voie."
                                },
                                {
                                    date: "Jeudi 10 décembre — 20:56",
                                    auteur: "Claire",
                                    texte: "T'es où ?"
                                },
                                {
                                    date: "21:18",
                                    auteur: "Claire",
                                    texte: "Alex, il faut vraiment qu'on parle."
                                },
                                {
                                    date: "21:43",
                                    auteur: "Claire",
                                    texte: "Rappelle-moi dès que tu vois mes messages."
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
                                    date: "Jeudi 10 décembre — 19:12",
                                    auteur: "Victor",
                                    texte: "Moreau, il paraît que vous avez mis la main sur certains documents."
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Je sais d'où viennent les pièces de votre collection, Victor."
                                },
                                {
                                    auteur: "Victor",
                                    texte: "Vous faites erreur, Moreau. Je vous conseille de vous mêler de vos affaires."
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Demain matin, tout sera entre les mains de la police."
                                },
                                {
                                    auteur: "Victor",
                                    texte: "Vous ne savez pas dans quoi vous vous engagez."
                                },
                                {
                                    date: "19:26",
                                    auteur: "Victor",
                                    texte: "Pour votre bien, j'espère que vous saurez rester raisonnable."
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
                                    date: "Mercredi 9 décembre — 10:12",
                                    auteur: "Alexandre",
                                    texte: "Bonjour Mei, aurais-tu quelques minutes pour discuter des certificats de provenance ?",
                                    lu: "Lu à 10:24"
                                },
                                {
                                    date: "11:47",
                                    auteur: "Mei Lin",
                                    texte: "Pas aujourd'hui."
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Demain peut-être ? C'est important.",
                                    lu: "Lu à 11:52"
                                },
                                {
                                    date: "Jeudi 10 décembre — 18:36",
                                    auteur: "Alexandre",
                                    texte: "Mei, j'ai retrouvé les documents originaux."
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Il y a plusieurs incohérences dans ton rapport."
                                },
                                {
                                    auteur: "Mei Lin",
                                    texte: "Je ne vois pas de quoi tu parles."
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "On peut se voir ce soir ? J'aimerais éclaircir certaines choses avec toi."
                                },
                                {
                                    auteur: "Mei Lin",
                                    texte: "Impossible. Je suis à Londres."
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Depuis quand ?"
                                },
                                {
                                    auteur: "Mei Lin",
                                    texte: "Hier."
                                },
                                {
                                    auteur: "Alexandre",
                                    texte: "Très bien. On en reparlera à ton retour.",
                                    lu: "Lu à 18:52"
                                }
                            ]
                        }
                    ]
                };
            },

            computed: {
                ficheActive() { return this.fichesPolice[this.indexFiche]; },
                messagesVocaux() {
                    const messages = this.appels.filter(appel => appel.audio);
                    const index = messages.findIndex(appel => appel.audio === this.audioPrioritaire);
                    if (index > 0) messages.unshift(...messages.splice(index, 1));
                    return messages;
                },
                photoActive() {
                    return this.photos[this.indexPhoto];
                }
            },

            methods: {
                avancerIntroduction() {
                    if (this.etapeIntroduction < 5) { this.etapeIntroduction++; return; }
                    this.enqueteCommencee = true;
                    this.etapeIntroduction = null;
                    this.$nextTick(() => map.invalidateSize());
                    // Point de raccordement pour le chronometre de Laila.
                },
                ouvrirDocument(etape) {
                    this.indexFiche = 0;
                    this.etapeIntroduction = etape;
                },
                ouvrirMessagerie(audio = null) {
                    this.audioPrioritaire = audio;
                    this.messagerie = true;
                },

                pauseAutresMessages(event) {
                    const journal = event.target.closest('.journal-appels');
                    for (const lecteur of journal.querySelectorAll('audio')) {
                        if (lecteur !== event.target) lecteur.pause();
                    }
                },
                choisirPhoto(index) {
                    this.indexPhoto = index;
                    this.infosPhoto = false;
                },

                localiserPhoto() {
                    const photo = this.photoActive;
                    const position = [photo.latitude, photo.longitude];
                    this.telephoneOuvert = false;
                    map.setView(position, 17, { animate: false });
                    L.popup().setLatLng(position)
                        .setContent('<strong>' + photo.lieu + '</strong><br>' + photo.date + ' · ' + photo.heure)
                        .openOn(map);
                },

                afficherFenetre(titre, texte, image = "", type = "indice") {

                    this.fenetreEnquete = {
                        ouverte: true,
                        titre: titre,
                        texte: texte,
                        image: image,
                        type: type
                    };
                },

                fermerFenetre() {

                    this.fenetreEnquete.ouverte = false;

                },

                ouvrirApplication(application) {
                    this.messagerie = false;

                    this.applicationActive = application;
                    this.conversationActive = null;
                },

                ouvrirConversation(conversation) {

                    this.conversationActive = conversation;
                },

                retourTelephone() {
                    if (this.noteActive) {
                        this.noteActive = null;
                        return;
                    }
                    if (this.photoActive) {
                        this.choisirPhoto(null);
                        return;
                    }

                    if (this.conversationActive !== null) {

                        this.conversationActive = null;

                    } else {

                        this.applicationActive = null;

                    }
                },

                async debloquerParCode(objet) {

                    if (this.objetsDebloques.includes(Number(objet.id))) {

                        this.afficherFenetre(
                            "Les archives sont ouvertes",
                            "J'ai déjà consulté ces documents. Il est temps de suivre la nouvelle piste.",
                            objet.icone,
                            "indice"
                        );

                        return;
                    }

                    try {

                        const response = await fetch('/api/objets/' + objet.id);

                        if (!response.ok) {
                            throw new Error("Objet introuvable");
                        }

                        const details = await response.json();

                        this.objetVerrouille = details;
                        this.codeArchives = "";
                        this.erreurArchives = "";

                        this.afficherFenetre(
                            "Archives confidentielles",
                            details.indice,
                            objet.icone,
                            "code"
                        );

                    } catch (erreur) {

                        console.error(erreur);

                        this.afficherFenetre(
                            "Accès impossible",
                            "Impossible de consulter ces archives pour le moment.",
                            objet.icone,
                            "indice"
                        );

                    }
                },

                async verifierCodeArchives() {

                    if (this.verificationEnCours || !this.objetVerrouille) {
                        return;
                    }

                    if (!/^\d{4}$/.test(this.codeArchives)) {

                        this.erreurArchives = "Quatre chiffres sont nécessaires.";
                        return;

                    }

                    this.verificationEnCours = true;

                    try {

                        const verification = await fetch(
                            '/api/objets/' + this.objetVerrouille.id + '/verifier-code',
                            {
                                method: 'POST',

                                headers: {
                                    'Content-Type': 'application/json'
                                },

                                body: JSON.stringify({
                                    code: this.codeArchives
                                })
                            }
                        );

                        if (!verification.ok) {
                            throw new Error("Erreur de vérification");
                        }

                        const resultat = await verification.json();

                        if (resultat.succes) {

                            if (resultat.objet_libere !== null) {

                                await chargerObjet(resultat.objet_libere);

                            }

                            this.objetsDebloques.push(
                                Number(this.objetVerrouille.id)
                            );

                            this.afficherFenetre(
                                "L'ombre du Lotus Noir",
                                "Des certificats falsifiés, des transactions suspectes... Tous ces documents portent le même symbole : un lotus noir.\n\nAlexandre enquêtait sur une triade chinoise connue sous le nom de Hēi Lián (黑莲), le Lotus Noir. Il était sur le point de démanteler leur réseau.\n\nUne note manuscrite attire mon attention : « Centre culturel de Chine, avenue de la Tour-Maubourg. Les preuves sont là. »",
                                this.objetVerrouille.icone,
                                "decouverte"
                            );

                            this.codeArchives = "";
                            this.objetVerrouille = null;

                        } else {

                            this.erreurArchives =
                                "Accès refusé. Ce n'est pas le bon code.";

                            this.codeArchives = "";

                        }

                    } catch (erreur) {

                        console.error(erreur);

                        this.erreurArchives =
                            "La vérification a échoué. Réessayez.";

                    } finally {

                        this.verificationEnCours = false;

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

                        this.afficherFenetre(
                            "Le secret du manuscrit",
                            "Parmi les inscriptions, une date a été soigneusement entourée à l'encre rouge : " + details.code + ".\n\nPourquoi cette année en particulier ? Alexandre devait avoir une bonne raison de s'y intéresser.",
                            objet.icone,
                            "decouverte"
                        );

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

                            this.afficherFenetre(
                                "Un déclic...",
                                "Le sceau s'insère parfaitement dans l'empreinte. Le coffret s'ouvre. À l'intérieur, un fragment de document mentionne le musée Guimet. Une nouvelle piste à explorer...",
                                objet.icone,
                                "decouverte"
                            );

                        } else {

                            // Affichage de l'indice provenant de PostGIS

                            this.afficherFenetre(
                                "Une étrange serrure...",
                                "Pas de trou de clé. Seulement une empreinte gravée dans le métal. Ce motif me rappelle quelque chose...",
                                objet.icone,
                                "indice"
                            );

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

                        // Fenêtres de découverte des objets récupérables

                        if (Number(objet.id) === 1) {

                            jeu.afficherFenetre(
                                "Un symbole impérial",
                                "Un ancien sceau impérial... Sa base présente un motif particulièrement travaillé. Pourquoi Alexandre s'intéressait-il à cet objet ? Je ferais mieux de le garder.",
                                objet.icone,
                                "recuperation"
                            );

                        } else if (Number(objet.id) === 6) {

                            jeu.afficherFenetre(
                                "Le dernier appel...",
                                "Le téléphone d'Alexandre. Il est encore allumé, mais verrouillé. Ses derniers échanges pourraient m'aider à comprendre ce qui s'est passé cette nuit-là.",
                                objet.icone,
                                "recuperation"
                            );

                        } else if (Number(objet.id) === 7) {

                            jeu.afficherFenetre(
                                "Bien plus qu'un simple vol",
                                "Des transactions clandestines, des certificats falsifiés, des noms de collectionneurs... Le Lotus Noir était partout.\n\nAu milieu des documents, un bon de transfert attire mon attention. Une dernière livraison est mentionnée,l'adresse indique la Maison Guimet.\n\nEt si le dragon n'avait jamais quitté Paris ?",
                                objet.icone,
                                "recuperation"
                            );

                        } else if (Number(objet.id) === 5) {

                            jeu.afficherFenetre(
                                "Enfin retrouvé...",
                                "Le dragon de jade est là, intact. Mais quelque chose me trouble. Ce vol n'était que la partie visible d'une affaire bien plus vaste.\n\nIl reste encore à découvrir qui a tué Alexandre Moreau.",
                                objet.icone,
                                "recuperation"
                            );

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
