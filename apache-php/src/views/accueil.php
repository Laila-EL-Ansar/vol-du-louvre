<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Le Secret du Dragon de Jade</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>

    <link rel="stylesheet" href="/style.css?v=24">

</head>

<body>

    <div id="app">

        <!-- Introduction et consultation des documents -->
        <section v-if="etapeIntroduction !== null" class="intro-enquete" role="dialog" aria-modal="true" aria-label="Dossier d'enquête">
            <div class="intro-cadre">
                <header class="intro-entete">
                    <span>AFFAIRE N° 2026-1210</span>
                    <span>CONFIDENTIEL</span>
                    <bouton-son></bouton-son>
                </header>
                <div class="intro-contenu" :key="etapeIntroduction">
                    <section v-if="etapeIntroduction === 0" class="intro-titre">
                        <p>PARIS — 11 DÉCEMBRE 2026</p>
                        <h1>Le Vol du Louvre</h1>
                        <h2>Le Secret du Dragon de Jade</h2>
                        <p>Un chef-d'œuvre disparu. Un expert retrouvé mort.<br>Deux affaires. Une seule vérité.</p>
                    </section>
                    <section v-else-if="etapeIntroduction === 1" class="intro-journal">
                        <img src="/images/documents/journal.png" alt="Article fictif : vol au Louvre et décès d'Alexandre Moreau">
                    </section>
                    <article v-else-if="etapeIntroduction === 2" class="fiche-police">
                        <div class="fiche-entete">
                            <span>PRÉFECTURE DE POLICE DE PARIS<br>
                                <small>Direction de la police judiciaire</small>
                            </span>
                            <span class="tampon-police">CONFIDENTIEL</span>
                        </div>
                        <h2>Rapport préliminaire</h2>
                        <p class="fiche-reference">AFFAIRE N° 2026-1210 · 11 DÉCEMBRE 2026</p>
                        <h3>Objet de l'enquête</h3>
                        <p>Un dragon de jade de la dynastie Ming a disparu de l’exposition temporaire du Louvre. Alexandre Moreau, chargé d’en vérifier la provenance, a été retrouvé mort.</p>
                        <h3>Premières constatations</h3>
                        <p>La victime a été retrouvée sans vie dans la soirée du 10 décembre. Son téléphone et plusieurs documents professionnels sont introuvables. Un lien entre les deux affaires est envisagé, sans être établi à ce stade.</p>
                        <h3>Personnes à entendre</h3>
                        <p>Claire Dubois, Victor Laurent et Mei Lin. Leurs déclarations et leurs liens avec la victime figurent dans les fiches jointes.</p>
                        <p class="fiche-observation">Priorité : retrouver les pièces manquantes et vérifier les déclarations recueillies.</p>
                    </article>
                    <section v-else-if="etapeIntroduction === 3">
                        <nav class="onglets-fiches" aria-label="Personnages">
                            <button v-for="(fiche,i) in fichesPolice" :key="fiche.nom" :class="{active: indexFiche === i}" :aria-pressed="indexFiche === i" @click="indexFiche = i">{{ fiche.nom }}</button>
                        </nav>
                        <article class="fiche-police">
                            <div class="fiche-entete">
                                <span>PRÉFECTURE DE POLICE DE PARIS<br>
                                    <small>Direction de la police judiciaire</small>
                                </span>
                                <span class="tampon-police">CONFIDENTIEL</span>
                            </div>
                            <h2>Fiche d'identification</h2>
                            <p class="fiche-reference">AFFAIRE N° 2026-1210 · FICHE N° 0{{ indexFiche + 1 }}</p>
                            <div class="fiche-identite">
                                <figure class="portrait-police">
                                    <img :src="ficheActive.image" :alt="'Portrait illustratif de ' + ficheActive.nom" :style="{objectPosition: ficheActive.cadrage}">
                                    <figcaption>PIÈCE PHOTOGRAPHIQUE 0{{ indexFiche + 1 }}</figcaption>
                                </figure>
                                <div>
                                    <p class="fiche-statut">{{ ficheActive.statut }}</p>
                                    <h3>{{ ficheActive.nom }}</h3>
                                    <p class="fiche-profession">{{ ficheActive.profession }}</p>
                                    <dl>
                                        <template v-for="info in ficheActive.infos" :key="info[0]">
                                            <dt>{{ info[0] }}</dt>
                                            <dd>{{ info[1] }}</dd>
                                        </template>
                                    </dl>
                                </div>
                            </div>
                            <h3>Contexte</h3>
                            <p>{{ ficheActive.contexte }}</p>
                            <h3>{{ ficheActive.titre }}</h3>
                            <p>{{ ficheActive.declaration }}</p>
                            <h3>Observations</h3>
                            <p class="fiche-observation">{{ ficheActive.observation }}</p>
                            <footer class="fiche-pied">
                                <span>Établi le 11 décembre 2026</span>
                                <span class="tampon-police">ENQUÊTE EN COURS</span>
                            </footer>
                        </article>
                        <div class="navigation-fiches">
                            <button class="bouton-enquete bouton-annuler" :disabled="indexFiche === 0" @click="indexFiche--">Fiche précédente</button>
                            <span>{{ indexFiche + 1 }} / {{ fichesPolice.length }}</span>
                            <button class="bouton-enquete bouton-annuler" :disabled="indexFiche === fichesPolice.length - 1" @click="indexFiche++">Fiche suivante</button>
                        </div>
                    </section>
                    <section v-else-if="etapeIntroduction === 4" class="intro-sms">
                        <p>VENDREDI 11 DÉCEMBRE — 08:37</p>
                        <h2>Numéro inconnu</h2>
                        <div>Alexandre savait qu'il prenait des risques.</div>
                        <div>Commencez au Louvre, près de la pyramide. Alexandre a laissé une note sur sa copie du rapport de disparition.</div>
                        <div>Je ne peux pas vous en dire plus. Soyez prudent.</div>
                    </section>
                    <section v-else class="intro-briefing">
                        <h2>Votre mission</h2>
                            <p>Un dragon de jade a disparu du Louvre. Alexandre Moreau enquêtait sur la provenance de plusieurs antiquités quand il a été tué. Retrouvez le dragon, identifiez le meurtrier et établissez son mobile.</p>
                        <ol>
                            <li><strong>Suivez le SMS anonyme.</strong> Cherchez le Louvre sur la rive droite de la Seine, à l’est du jardin des Tuileries. Zoomez sur la pyramide et ouvrez le rapport.</li>
                            <li><strong>Examinez les objets.</strong> Cliquez sur une icône. Si vous ramassez un objet, il quitte la carte et rejoint l’inventaire à gauche. Cliquez dessus pour le consulter ou le sélectionner.</li>
                            <li><strong>Ouvrez les serrures.</strong> Si un objet vous semble utile, sélectionnez-le dans l’inventaire, puis cliquez sur ce que vous voulez ouvrir sur la carte. Si un code est demandé, cherchez quatre chiffres dans les indices.</li>
                            <li><strong>Remontez la piste.</strong> Chaque découverte peut faire apparaître un nouvel objet ailleurs dans Paris. Repérez les lieux mentionnés et zoomez sur place, même si vous y êtes déjà passé.</li>
                        </ol>
                        <p>Une fois le dragon retrouvé, vous devrez répondre à six questions. Vous pourrez revenir aux indices avant de rendre votre rapport.</p>
                        <small>Le journal, le dossier de police, les fiches et le SMS restent accessibles sous « Documents » dans l’inventaire.</small>
                    </section>
                </div>
                <footer class="intro-navigation">
                    <template v-if="enqueteCommencee">
                        <button class="bouton-enquete" @click="etapeIntroduction = null">Retour à l'enquête</button>
                    </template>
                    <template v-else>
                        <button v-if="etapeIntroduction > 0" class="bouton-enquete bouton-annuler" @click="etapeIntroduction--">Précédent</button>
                        <span>{{ etapeIntroduction + 1 }} / 6</span>
                        <button class="bouton-enquete" @click="avancerIntroduction">{{ etapeIntroduction === 5 ? 'Démarrer l’enquête' : etapeIntroduction === 0 ? 'Ouvrir le dossier' : 'Continuer' }}</button>
                    </template>
                </footer>
                <small class="intro-fiction">Jeu de fiction pédagogique. Les portraits illustrent des personnages fictifs ; les personnes réelles représentées et les institutions citées ne sont pas associées aux événements inventés.</small>
            </div>
        </section>

        <dialog ref="rapportLouvre" class="rapport" aria-labelledby="titre-louvre">
            <header class="intro-entete">
                <span>LOUVRE · COPIE DE TRAVAIL</span>
                <bouton-son></bouton-son>
                <button aria-label="Fermer" @click="$refs.rapportLouvre.close()">✕</button>
            </header>
            <div class="intro-contenu">
                <article class="fiche-police">
                    <h2 id="titre-louvre">Rapport de disparition</h2>
                    <p class="fiche-reference">Exposition temporaire · Les jades des Ming</p>
                    <div class="transfert-identite">
                        <img src="/images/dragon.png" alt="Dragon de jade avant sa disparition">
                        <div>
                            <h3>Dragon de jade</h3>
                            <p>Chine, dynastie Ming<br>Inventaire de l’exposition <strong>DJ-142</strong></p>
                        </div>
                    </div>
                    <h3>Constat du service de sécurité</h3>
                    <p>La vitrine est vide. Le registre mentionne un retour de l’œuvre au prêteur. Contacté ce matin, celui-ci affirme n’avoir demandé aucun retour et n’avoir rien reçu.</p>
                    <p>Un bordereau portant la référence <strong>HL-MING-063</strong> est agrafé à la place du formulaire de prêt. Aucun autre document de l’exposition ne porte ce préfixe.</p>
                    <h3>Intervenants</h3>
                    <p>Mei Lin a préparé les notices de l’exposition. Alexandre Moreau devait vérifier les certificats. Laurent Patrimoine, la société de Victor Laurent, a financé une partie de l’exposition.</p>
                    <p class="fiche-observation">« Retrouver l’autre exemplaire du bordereau. J’ai laissé le sceau au musée Cernuschi, près du parc Monceau. Son empreinte correspond au coffret de la Maison Loo, rue de Courcelles. » — A. Moreau</p>
                </article>
            </div>
            <footer class="intro-navigation">
                <small>Document fictif · Affaire 2026-1210</small>
                <button class="bouton-enquete" @click="$refs.rapportLouvre.close()">Retour à la carte</button>
            </footer>
        </dialog>

        <!-- Dossier du trafic -->
        <section v-if="dossierTraficOuvert" class="intro-enquete trafic-fond" role="dialog" aria-modal="true" aria-label="Dossier du trafic international" @click.self="dossierTraficOuvert = false">
            <div class="intro-cadre">
                <header class="intro-entete">
                    <span>DOSSIER DU TRAFIC INTERNATIONAL</span>
                    <button class="bouton-enquete bouton-annuler" @click="dossierTraficOuvert = false" aria-label="Fermer">✕</button>
                </header>
                <div class="intro-contenu">
                    <nav class="onglets-fiches" aria-label="Documents du trafic">
                        <button v-for="(titre, i) in titresTrafic" :key="titre" :class="{active: indexTrafic === i}" :aria-pressed="indexTrafic === i" @click="indexTrafic = i">{{ titre }}</button>
                    </nav>
                    <article class="fiche-police document-trafic">
                        <header class="fiche-entete">
                            <span class="signature-lotus">
                                <svg viewBox="0 0 100 80" width="58" aria-hidden="true">
                                    <g fill="currentColor">
                                        <path d="M50 64 Q20 38 50 5 Q80 38 50 64Z"/>
                                        <path d="M46 66 Q8 57 8 20 Q44 29 46 66Z"/>
                                        <path d="M54 66 Q92 57 92 20 Q56 29 54 66Z"/>
                                        <path d="M47 70 Q7 76 1 43 Q31 44 47 70Z"/>
                                        <path d="M53 70 Q93 76 99 43 Q69 44 53 70Z"/>
                                    </g>
                                </svg>
                                <span>黑莲<br>
                                    <small>HĒI LIÁN — ARCHIVES INTERNES</small>
                                </span>
                            </span>
                            <span class="tampon-police">DIFFUSION RESTREINTE</span>
                        </header>
                        <template v-if="indexTrafic === 0">
                            <h2>Registre financier</h2>
                            <p class="fiche-reference">EXERCICE 2026 · HL-FIN-063</p>
                            <p><strong>Compte donneur d'ordre :</strong> Laurent Patrimoine &amp; Investissements<br><strong>Responsable :</strong> V. Laurent</p>
                            <table class="table-trafic">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Référence</th>
                                        <th>Montant</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="ligne in transactionsTrafic" :key="ligne[1]">
                                        <td v-for="(valeur, i) in ligne" :key="i">{{ valeur }}</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">TOTAL</th>
                                        <th>795 000 €</th>
                                    </tr>
                                </tfoot>
                            </table>
                            <p class="fiche-observation">Dernier versement validé. Attendre confirmation du transfert de la pièce Ming.</p>
                            <footer class="fiche-pied">
                                <span class="signature-trafic">V. Laurent</span>
                                <span class="tampon-police">APPROUVÉ</span>
                            </footer>
                        </template>
                        <template v-else-if="indexTrafic === 1">
                            <h2>Transcription des échanges</h2>
                            <p class="fiche-reference">CONVERSATION HL-1210 · 10 DÉCEMBRE 2026</p>
                            <div class="ligne-correspondance" v-for="message in correspondanceTrafic" :key="message[0]">
                                <time>{{ message[0] }}</time>
                                <strong>{{ message[1] }}</strong>
                                <span>{{ message[2] }}</span>
                            </div>
                            <p class="fin-transcription">Fin de la transcription — Aucun échange ultérieur enregistré.</p>
                            <footer class="fiche-pied">
                                <span>Copie interne</span>
                                <span class="tampon-police">NE PAS DIFFUSER</span>
                            </footer>
                        </template>
                        <template v-else>
                            <h2>Bon de transfert</h2>
                            <p class="fiche-reference">SERVICE LOGISTIQUE · HL-MING-063</p>
                            <div class="transfert-identite">
                                <img src="/images/dragon.png" alt="Dragon de jade">
                                <div>
                                    <h3>Dragon de jade</h3>
                                    <p>Origine : Chine<br>Période : dynastie Ming<br>Quantité : 1</p>
                                </div>
                            </div>
                            <table class="table-trafic transfert-table">
                                <tbody>
                                    <tr v-for="ligne in transfertTrafic" :key="ligne[0]">
                                        <th scope="row">{{ ligne[0] }}</th>
                                        <td>{{ ligne[1] }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <p class="fiche-observation">Ne procéder à aucun autre déplacement avant réception de nouvelles instructions.</p>
                            <footer class="fiche-pied">
                                <span>Référence HL-MING-063</span>
                                <span class="tampon-police">TRANSFERT EFFECTUÉ</span>
                            </footer>
                        </template>
                    </article>
                </div>
                <footer class="intro-navigation">
                    <button class="bouton-enquete bouton-annuler" :disabled="indexTrafic === 0" @click="indexTrafic--">Précédent</button>
                    <span>{{ indexTrafic + 1 }} / {{ titresTrafic.length }}</span>
                    <button v-if="indexTrafic < titresTrafic.length - 1" class="bouton-enquete" @click="indexTrafic++">Suivant</button>
                    <button v-else class="bouton-enquete" @click="terminerDossierTrafic">Retour à l'enquête</button>
                </footer>
                <small class="intro-fiction">Documents fictifs créés pour le jeu.</small>
            </div>
        </section>

        <!-- Inventaire -->
        <aside id="inventaire">

            <div class="entete-inventaire">
                <h2>Inventaire</h2>
                <bouton-son></bouton-son>
            </div>

            <p>{{ inventaire.length }}/5 pièces à conviction</p>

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
                <button v-if="dragonRetrouve" class="acces-rapport" @click="ouvrirRapport">
                    {{ affaireResolue ? 'Consulter le dénouement' : 'Rédiger le rapport final' }}
                </button>
            </nav>
        </aside>

        <!-- Rapport final et dénouement -->
        <dialog ref="rapport" class="rapport" aria-labelledby="titre-rapport">
            <header class="intro-entete">
                <span>AFFAIRE N° 2026-1210</span>
                <bouton-son></bouton-son>
                <button type="button" aria-label="Fermer le rapport" @click="$refs.rapport.close()">✕</button>
            </header>
            <form v-if="!affaireResolue" @submit.prevent="validerRapport">
                <div class="intro-contenu" ref="contenuRapport">
                    <article class="fiche-police">
                        <h2 id="titre-rapport">Rapport final</h2>
                        <p class="fiche-reference">Brigade criminelle · Paris, le 11 décembre 2026</p>
                        <p>Le dragon a été retrouvé. Recoupez les témoignages et les pièces à conviction pour établir les faits.</p>
                        <label v-for="(question, i) in questionsRapport" :key="question.libelle">
                            {{ i + 1 }}. {{ question.libelle }}
                            <select v-model="reponsesRapport[i]" required @change="resultatRapport = null">
                                <option disabled value="">Choisir une réponse…</option>
                                <option v-for="choix in question.choix" :key="choix">{{ choix }}</option>
                            </select>
                        </label>
                        <p v-if="resultatRapport !== null" role="status" class="fiche-observation">
                            {{ resultatRapport }} / {{ questionsRapport.length }} réponses justes.
                            Des incohérences subsistent. Vous pouvez revoir les indices et corriger le rapport.
                        </p>
                    </article>
                </div>
                <footer class="intro-navigation">
                    <button type="button" class="bouton-enquete bouton-annuler" @click="$refs.rapport.close()">Revoir les indices</button>
                    <button class="bouton-enquete" type="submit">Valider le rapport</button>
                </footer>
            </form>
            <template v-else>
                <div class="intro-contenu">
                    <article class="fiche-police">
                        <div class="fiche-entete"><span>BRIGADE CRIMINELLE</span><span class="tampon-police">AFFAIRE RÉSOLUE</span></div>
                        <h2 id="titre-rapport">Le secret du Dragon de jade</h2>
                        <p class="fiche-reference">Rapport validé · {{ resultatRapport }} / {{ questionsRapport.length }}</p>
                        <div class="chronologie">
                            <h3>Mercredi 9 décembre · Le dîner</h3>
                            <p>Sur la photo prise à 20 h 36, deux verres de vin. Dans la note qu’Alexandre écrit en rentrant, on découvre comment la soirée s’est terminée.</p>
                            <p>Au restaurant, Alexandre annonce à Claire qu’il compte remettre à la police des copies de certificats suspects. Claire veut savoir qui d’autre est au courant. Il insiste. Elle se lève et part avant la fin du dîner.</p>
                            <p class="fiche-observation">« Tu ne sais pas à qui tu as affaire, Alexandre. »</p>
                            <p>À 22 h 47, il lui écrit pour s’excuser. Elle ne répond pas. Alexandre se couche avec une question en tête. Qu’est-ce que Claire lui cache ?</p>

                            <h3>Jeudi 10 décembre · Trois objets, un seul numéro</h3>
                            <p>À midi, Alexandre a déjà repéré la même fleur noire sur plusieurs documents et une facture de Hong Kong. Il en note le nom dans son téléphone. Hēi Lián, le Lotus Noir.</p>
                            <p>Dans l’après-midi, Claire reprend contact. Elle lui conseille d’essayer l’année de fondation de la dynastie Ming pour ouvrir les archives de Guimet. Puis elle ajoute une demande.</p>
                            <p class="fiche-observation">« Mais ne fais rien avant qu’on se voie. »</p>
                            <p>À 17 h 04, Alexandre a les originaux sous les yeux. Trois antiquités, vendues à trois propriétaires différents, portent le même numéro d’enregistrement. Les dates ne correspondent pas aux registres du musée. Quelqu’un a fabriqué de faux papiers pour donner une provenance légitime à des pièces volées.</p>
                            <p>Une seule personne a validé les trois expertises. <strong>Mei Lin.</strong></p>

                            <h3>18 h 32 · La photographie</h3>
                            <p>Alexandre photographie Mei Lin devant le Centre culturel de Chine, à Paris. Quatre minutes plus tard, il lui écrit qu’il a retrouvé les originaux et lui propose de se voir le soir même.</p>
                            <p class="fiche-observation">« Impossible. Je suis à Londres. »<br>« Depuis quand ? »<br>« Hier. »</p>
                            <p>Le visage permet de reconnaître Mei Lin. L’heure et les coordonnées enregistrées dans la photo font tomber son alibi. Reste à comprendre pourquoi elle a menti.</p>

                            <h3>19 h 16 · La voix de Victor Laurent</h3>
                            <p>Après sept minutes au téléphone avec Alexandre, Victor rappelle et tombe sur sa messagerie. Il lui déconseille vivement de faire des copies. À l’écouter, on pourrait le croire prêt à tout pour récupérer les originaux.</p>
                            <p>Le registre que vous avez retrouvé explique sa peur. Quatre versements, pour un total de <strong>795 000 €</strong>, remontent à sa société. Le dernier, effectué ce jour-là, attend la confirmation du transfert d’une pièce Ming. Victor finance le trafic du Lotus Noir. La pièce, c’est le dragon du Louvre.</p>

                            <h3>19 h 42 · Le dernier appel décroché</h3>
                            <p>Mei Lin appelle Alexandre. Leur conversation dure trois minutes et douze secondes. À 19 h 48, dans la messagerie du Lotus Noir, un certain « Contact 07 » avertit « M.L. » qu’Alexandre a retrouvé les originaux.</p>
                            <p class="fiche-observation">19 h 51 · M.L. — « Je sais. Il m’a contactée. »</p>
                            <p>Ces mots font écho au SMS de 18 h 36. Alexandre avait annoncé sa découverte à Mei Lin. C’est elle qui répond sous les initiales « M.L. » dans la messagerie du Lotus Noir. Elle sait que, dès le lendemain, la police pourra comparer les documents et remonter jusqu’à elle.</p>
                            <p>À 20 h 02, elle écrit « Je m’en occupe. » Dans la soirée, <strong>Mei Lin tue Alexandre</strong> pour l’empêcher de révéler le trafic.</p>

                            <h3>21 h 24 · Ce que Laurent ignore</h3>
                            <p>La réaction de son correspondant éclaire le rôle de Victor. « Qu’est-ce qui s’est passé ? On avait pourtant été clairs. » Mei répond que les documents ne seront pas transmis. Quand il lui demande ce qu’il en est de Laurent, elle tranche.</p>
                            <p class="fiche-observation">21 h 36 · M.L. — « Il n’a pas besoin de connaître les détails. »</p>
                            <p>Victor voulait récupérer les certificats. Il n’a pas ordonné le meurtre. Mei a pris cette décision seule.</p>
                            <p>À 21 h 51, Claire laisse à son tour un message. Elle s’excuse d’être partie du restaurant. Elle supplie Alexandre de la rappeler. Il ne l’entendra jamais.</p>

                            <h3>Vendredi 11 décembre · 8 h 37</h3>
                            <p class="fiche-observation">« Commencez au Louvre, près de la pyramide. Alexandre a laissé une note sur sa copie du rapport de disparition. »</p>
                            <p>Ce matin-là, <strong>c’est Claire qui vous écrit</strong>. Elle connaissait le danger que représentait le Lotus Noir. Au dîner, elle avait essayé de retenir Alexandre le temps de le mettre à l’abri. Désormais, elle veut que quelqu’un retrouve ses preuves.</p>
                            <p>Sur le rapport du Louvre, la note d’Alexandre vous a conduit au musée Cernuschi. Le sceau impérial ouvrait le coffret de la Maison Loo. À l’intérieur, un fragment désignait le musée Guimet. Le manuscrit y révélait l’année que Claire avait soufflée à Alexandre. <strong>1368.</strong></p>
                            <p>Les archives ainsi ouvertes vous ont guidé jusqu’au Centre culturel de Chine. Là, parmi les comptes et les échanges du réseau, un bon de transfert indiquait un dépôt temporaire au 19, avenue d’Iéna. C’est à la <strong>Maison Guimet</strong> que vous avez retrouvé le dragon intact.</p>
                            <h3>Le faux retour au prêteur</h3>
                            <p>Posez les deux documents côte à côte. Au Louvre, le bordereau <strong>HL-MING-063</strong> annonçait un retour au prêteur. Sur le bon du Lotus Noir, la même référence désigne la livraison à la Maison Guimet. Le réseau a organisé le vol pour revendre le dragon avec de faux papiers. En remontant la piste des certificats, Alexandre avait découvert comment les œuvres volées réapparaissaient sur le marché.</p>
                            <p class="fiche-observation">À 21 h 31, Mei Lin avait écrit que les documents ne seraient jamais transmis. Ils sont désormais joints à votre rapport.</p>
                        </div>
                    </article>
                </div>
                <footer class="intro-navigation">
                    <span>Fin de l’enquête</span>
                    <button class="bouton-enquete" @click="$refs.rapport.close()">Retour à la carte</button>
                </footer>
            </template>
        </dialog>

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

                        <div v-if="['recuperation', 'dragon'].includes(fenetreEnquete.type)"
                            class="confirmation-recuperation">

                             Objet ajouté à l'inventaire !

                        </div>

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

                    <button v-else-if="fenetreEnquete.type === 'dragon'" class="bouton-enquete"
                            @click="fermerFenetre(); ouvrirRapport()">Rédiger le rapport final</button>
                    <button v-else
                            class="bouton-enquete"
                            @click="fermerFenetre()">

                        Poursuivre l'enquête

                    </button>
                </div>
            </div>
        </div>

        <!-- Téléphone -->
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

                    <!-- Écran verrouillé -->
                    <template v-if="!telephoneDeverrouille">

                        <p class="date-telephone">
                            Jeudi 10 décembre
                        </p>

                        <h1 class="heure-telephone">22:14</h1>

                        <div class="verrou-telephone">🔒</div>

                        <h3>Saisissez votre code PIN</h3>

                        <div class="points-pin">

                            <span v-for="n in 4"
                                  :key="n"
                                  :class="{ rempli: codePin.length >= n }">
                            </span>
                        </div>

                        <p class="erreur-pin" v-if="erreurPin">
                            Code incorrect
                        </p>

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

                    <template v-else>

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

                        <!-- Messages -->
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

                                <template v-for="(message, index) in conversationActive.messages"
                                        :key="index">

                                    <p v-if="message.date"
                                    class="date-discussion">

                                        {{ message.date }}

                                    </p>

                                    <div class="bulle-message"
                                        :class="message.auteur === 'Alexandre'
                                                ? 'message-envoye'
                                                : 'message-recu'">

                                        {{ message.texte }}

                                    </div>

                                    <span v-if="message.lu"
                                        class="message-lu">

                                        {{ message.lu }}

                                    </span>
                                </template>
                             </div>
                        </template>

                        <!-- Photos -->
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
                                <p class="aide-galerie">Ouvrez une photo, puis touchez ⓘ pour voir la date et, si disponible, le lieu de prise de vue.</p>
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

                        <!-- Notes -->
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

                        <!-- Appels -->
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
                                           @pause="finMessage" @ended="finMessage" @vue:before-unmount="finMessage"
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

        const musiqueActive = Vue.ref(true);
        const musique = new Audio();
        musique.preload = 'none';
        musique.src = '/audio/midnight-mystery.mp3';
        musique.loop = true;
        musique.volume = 0;
        let musiqueDemarree = false;
        let fondu;

        try {
            musiqueActive.value = localStorage.getItem('louvre.musique') !== 'non';
        } catch {
            // Le réglage reste disponible pendant la partie.
        }

        function ajusterMusique() {
            cancelAnimationFrame(fondu);
            if (!musiqueActive.value || document.hidden) {
                musique.pause();
                musique.volume = 0;
                return;
            }
            if (!musiqueDemarree) return;
            if (musique.paused) {
                musique.play().catch(erreur => {
                    if (erreur.name !== 'AbortError') musiqueActive.value = false;
                });
            }
            const vocal = [...document.querySelectorAll('.journal-appels audio')].some(a => !a.paused);
            const cible = vocal ? 0.015 : 0.12;
            const depart = musique.volume;
            const debut = performance.now();
            function transition(temps) {
                const progression = Math.max(0, Math.min(1, (temps - debut) / (vocal ? 150 : 900)));
                musique.volume = depart + (cible - depart) * progression;
                if (progression < 1) fondu = requestAnimationFrame(transition);
            }
            fondu = requestAnimationFrame(transition);
        }

        document.addEventListener('visibilitychange', ajusterMusique);

        const effetsActifs = Vue.ref(true);
        const lecteurEffets = new Audio();
        const effets = {
            dossier: ['bookOpen', 0.32],
            page: ['bookFlip1', 0.22],
            coffret: ['metalLatch', 0.32],
            selection: ['click_001', 0.18],
            sms: ['confirmation_001', 0.28],
            erreur: ['error_004', 0.18],
            telephone: ['select_002', 0.24],
            indice: ['pluck_001', 0.28],
            dragon: ['glass_002', 0.36],
            resolution: ['confirmation_004', 0.36]
        };

        try {
            effetsActifs.value = localStorage.getItem('louvre.effets') !== 'non';
        } catch {
            // Le jeu reste utilisable si le navigateur bloque le stockage.
        }

        function jouerEffet(nom) {
            if (!effetsActifs.value || document.hidden) return;
            if ([...document.querySelectorAll('.journal-appels audio')].some(audio => !audio.paused)) return;

            const [fichier, volume] = effets[nom];
            lecteurEffets.volume = volume;
            lecteurEffets.src = '/audio/effets/' + fichier + '.ogg';
            lecteurEffets.play().catch(() => {
                // Certains navigateurs refusent la lecture avant le premier clic.
            });
        }

        const app = Vue.createApp({
            data() {
                return {
                    etapeIntroduction: 0,
                    enqueteCommencee: false,
                    indexFiche: 0,
                    dossierTraficOuvert: false,
                    questionsRapport: [
                        {
                            libelle: 'Qui a tué Alexandre Moreau ?',
                            choix: ['Claire Dubois', 'Mei Lin', 'Victor Laurent'],
                            solution: 'Mei Lin'
                        },
                        {
                            libelle: 'Qui finançait le trafic ?',
                            choix: ['Victor Laurent', 'Claire Dubois', 'Mei Lin'],
                            solution: 'Victor Laurent'
                        },
                        {
                            libelle: 'Quel était le mobile du meurtre ?',
                            choix: ['Se venger après une dispute', 'Garder le dragon pour soi', 'Empêcher la révélation du trafic'],
                            solution: 'Empêcher la révélation du trafic'
                        },
                        {
                            libelle: 'Quelle organisation a orchestré le vol au Louvre ?',
                            choix: ['Le Dragon d’or', 'Le Lotus Noir', 'Le Cercle de jade'],
                            solution: 'Le Lotus Noir'
                        },
                        {
                            libelle: 'Où le dragon était-il caché ?',
                            choix: ['Musée Guimet', 'Maison Loo', 'Maison Guimet', 'Musée Cernuschi'],
                            solution: 'Maison Guimet'
                        },
                        {
                            libelle: 'Quelle référence relie le bordereau du Louvre au bon de transfert ?',
                            choix: ['HL-026', 'HL-MING-063', 'DJ-142', 'HL-057'],
                            solution: 'HL-MING-063'
                        }
                    ],
                    reponsesRapport: ['', '', '', '', '', ''],
                    resultatRapport: null,
                    affaireResolue: false,
                    pisteLivraisonAffichee: false,
                    indexTrafic: 0,
                    titresTrafic: ['Registre financier', 'Correspondance interne', 'Bon de transfert'],
                    transactionsTrafic: [
                        ['12/06/26', 'HL-026', '85 000 €'],
                        ['18/09/26', 'HL-041', '120 000 €'],
                        ['27/11/26', 'HL-057', '240 000 €'],
                        ['10/12/26', 'HL-063', '350 000 €']
                    ],
                    correspondanceTrafic: [
                        ['19:48', 'Contact 07', 'Il a retrouvé les originaux.'],
                        ['19:51', 'M.L.', 'Je sais. Il m’a contactée.'],
                        ['19:53', 'Contact 07', 'Laurent commence à perdre patience. Il veut que cette histoire soit réglée avant demain matin.'],
                        ['19:56', 'M.L.', 'Et Claire ? Elle est au courant ?'],
                        ['19:58', 'Contact 07', 'Elle en sait probablement plus qu’elle ne le laisse croire.'],
                        ['20:02', 'M.L.', 'Je m’en occupe.'],
                        ['21:24', 'Contact 07', 'Qu’est-ce qui s’est passé ? On avait pourtant été clairs.'],
                        ['21:31', 'M.L.', 'Les documents ne seront pas transmis.'],
                        ['21:33', 'Contact 07', 'Et Laurent ?'],
                        ['21:36', 'M.L.', 'Il n’a pas besoin de connaître les détails.']
                    ],
                    transfertTrafic: [
                        ['Date', '10 décembre 2026'], ['Provenance', 'Paris'],
                        ['Destination', 'Maison Guimet (hôtel d’Heidelbach)'],
                        ['Adresse', '19, avenue d’Iéna, Paris 16ᵉ'],
                        ['Nature du dépôt', 'Stockage temporaire'],
                        ['État de la pièce', 'Intact'], ['Statut', 'Livraison confirmée']
                    ],
                    fichesPolice: [
                        {
                            nom: 'Alexandre Moreau',
                            statut: 'Victime',
                            image: '/images/portraits/alexandre.png',
                            cadrage: '50% 30%',
                            profession: 'Expert en antiquités asiatiques',
                            infos: [['Date de naissance', '14 septembre 1978'], ['Âge', '48 ans'], ['Domicile', 'Paris']],
                            contexte: 'Spécialiste de la dynastie Ming. Travaillait sur l’authentification et la provenance de plusieurs antiquités chinoises.',
                            titre: 'Circonstances du décès',
                            declaration: 'Retrouvé sans vie dans la soirée du 10 décembre 2026. La piste criminelle est envisagée.',
                            observation: 'Le téléphone portable de la victime ainsi que plusieurs documents professionnels n’ont pas été retrouvés.'
                        },
                        {
                            nom: 'Claire Dubois',
                            statut: 'Personne d’intérêt',
                            image: '/images/portraits/claire.png',
                            cadrage: '50% 40%',
                            profession: 'Collaboratrice scientifique',
                            infos: [['Lien avec la victime', 'Collègue et amie proche'], ['Dernière rencontre déclarée', '9 décembre 2026'], ['Alibi', 'Non confirmé']],
                            contexte: 'Entretenait une relation étroite avec Alexandre. Ils ont dîné ensemble la veille du décès.',
                            titre: 'Déclaration recueillie',
                            declaration: '« Nous avons parlé de son travail. La discussion s’est un peu tendue, mais ça ne concernait que nous. »',
                            observation: 'Refuse de préciser le sujet de leur désaccord. Emploi du temps du 10 décembre à vérifier.'
                        },
                        {
                            nom: 'Victor Laurent',
                            statut: 'Personne d’intérêt',
                            image: '/images/portraits/victor.png',
                            cadrage: '54% 25%',
                            profession: 'Homme d’affaires et collectionneur',
                            infos: [['Lien avec la victime', 'Professionnel'], ['Dernier contact déclaré', '10 décembre 2026'], ['Alibi', 'À vérifier']],
                            contexte: 'Propriétaire d’une collection privée d’antiquités asiatiques. Sollicitait régulièrement l’expertise de la victime.',
                            titre: 'Déclaration recueillie',
                            declaration: '« Monsieur Moreau était un expert parmi d’autres. Nos rapports étaient strictement professionnels. »',
                            observation: 'Nature exacte de ses relations commerciales avec la victime à déterminer.'
                        },
                        {
                            nom: 'Mei Lin',
                            statut: 'Personne d’intérêt',
                            image: '/images/portraits/mei.png',
                            cadrage: '50% 25%',
                            profession: 'Historienne de l’art',
                            infos: [['Lien avec la victime', 'Professionnel'], ['Spécialité', 'Dynastie Ming'], ['Alibi déclaré', 'Londres depuis le 9 décembre']],
                            contexte: 'Spécialiste de l’authentification des antiquités chinoises. A collaboré avec Alexandre sur plusieurs expertises.',
                            titre: 'Déclaration recueillie',
                            declaration: '« Je suis à Londres depuis mercredi. Je n’ai rien de particulier à ajouter. »',
                            observation: 'Entretien réalisé à distance. Déplacement déclaré non confirmé à ce stade.'
                        }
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
                            texte:`J'ai enfin pu consulter les originaux.

Trois objets différents, trois propriétaires différents… et pourtant, le même numéro d'enregistrement.

Les dates ne correspondent pas non plus aux registres du musée.

Mei avait personnellement validé ces expertises. Difficile de croire qu'elle soit passée à côté.

Lui demander des explications avant d'aller voir la police demain matin.`
                        },
                        {
                            titre: '黑莲', date: '10 décembre', heure: '12:16',
                            texte:`Hēi Lián. Le Lotus Noir.

Ce symbole revient sur plusieurs documents, toujours dans le coin inférieur droit.

Retrouvé également sur une ancienne facture provenant de Hong Kong.

Une signature ? Un intermédiaire ? Une organisation ?

Vérifier les archives du musée Guimet.`
                        },
                        {
                            titre: 'Claire', date: '9 décembre', heure: '23:38',
                            texte:`On s'est disputés au restaurant ce soir.

Tout allait bien jusqu'à ce que je lui parle des certificats et de mon intention d'aller voir la police.

Elle s'est mise en colère. Elle m'a reproché de ne pas mesurer les conséquences de mes actes.

« Tu ne sais pas à qui tu as affaire, Alexandre. »

Elle est partie avant même qu'on ait terminé de dîner.

Je lui ai envoyé un message en rentrant. Aucune réponse.

Qu'est-ce qu'elle cherche à me cacher ?`
                        },
                        {
                            titre: 'V. Laurent', date: '8 décembre', heure: '16:52',
                            texte:`Encore lui.

Deux acquisitions en moins de six mois, pour un montant qui dépasse largement la valeur estimée des pièces.

Les paiements passent systématiquement par la même société écran.

Laurent prétend ne plus avoir de contact avec les marchands depuis septembre. J'ai pourtant retrouvé sa signature sur un document daté du 27 novembre.

Creuser la piste financière.`
                        },
                        {
                            titre: 'À faire', date: '6 décembre', heure: '10:48',
                            texte:`• Acheter des croquettes pour Moka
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

            watch: {
                etapeIntroduction(etape) {
                    if (etape === 4) jouerEffet('sms');
                    else if (etape !== null) jouerEffet(etape === 1 ? 'dossier' : 'page');
                },
                indexFiche() {
                    if (this.etapeIntroduction === 3) jouerEffet('page');
                },
                indexTrafic() {
                    if (this.dossierTraficOuvert) jouerEffet('page');
                }
            },

            computed: {
                dragonRetrouve() {
                    return this.inventaire.some(objet => Number(objet.id) === 5);
                },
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
                ouvrirRapport() {
                    if (this.dragonRetrouve) this.$refs.rapport.showModal();
                },
                validerRapport() {
                    if (!this.dragonRetrouve || this.affaireResolue || this.reponsesRapport.includes('')) return;
                    this.resultatRapport = this.questionsRapport.filter(
                        (question, i) => this.reponsesRapport[i] === question.solution
                    ).length;
                    if (this.resultatRapport < this.questionsRapport.length) {
                        this.$nextTick(() => {
                            const contenu = this.$refs.contenuRapport;
                            contenu.scrollTop = contenu.scrollHeight;
                        });
                        return;
                    }
                    this.affaireResolue = true;
                    jouerEffet('resolution');
                    // Point de raccordement pour le chronomètre et le classement.
                    window.dispatchEvent(new CustomEvent('enquete-terminee'));
                },
                avancerIntroduction() {
                    if (!musiqueDemarree) {
                        musiqueDemarree = true;
                        ajusterMusique();
                    }
                    if (this.etapeIntroduction < 5) { this.etapeIntroduction++; return; }
                    this.enqueteCommencee = true;
                    this.etapeIntroduction = null;
                    this.$nextTick(() => map.invalidateSize());
                    // Démarrer le chronomètre ici, après la lecture des documents.
                },
                ouvrirDossierTrafic() {
                    if (!this.inventaire.some(objet => Number(objet.id) === 7)) return;
                    this.indexTrafic = 0;
                    this.dossierTraficOuvert = true;
                    jouerEffet('dossier');
                },
                terminerDossierTrafic() {
                    this.dossierTraficOuvert = false;
                    if (this.pisteLivraisonAffichee || this.inventaire.some(objet => Number(objet.id) === 5)) return;

                    this.pisteLivraisonAffichee = true;
                    this.afficherFenetre(
                        "Une dernière livraison",
                        "Le dragon n’a donc jamais quitté Paris…\n\nD’après ce bon de transfert, il a été livré hier soir à la Maison Guimet, au 19, avenue d’Iéna. Le dépôt ne devait être que temporaire.\n\nAvec un peu de chance, il est encore là. Il faut faire vite.",
                        "dossier.png"
                    );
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
                    lecteurEffets.pause();
                    const journal = event.target.closest('.journal-appels');
                    for (const lecteur of journal.querySelectorAll('audio')) {
                        if (lecteur !== event.target) lecteur.pause();
                    }
                    ajusterMusique();
                },
                finMessage() {
                    this.$nextTick(ajusterMusique);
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
                    if (type === 'dragon') jouerEffet('dragon');
                    else if (type === 'recuperation') jouerEffet('indice');
                    else if (type === 'decouverte') {
                        if (image === 'coffret.png') jouerEffet('coffret');
                        else jouerEffet(image === 'archives.png' ? 'dossier' : 'indice');
                    }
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
                            jouerEffet('erreur');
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

                        this.afficherFenetre(
                            "Le secret du manuscrit",
                            "Parmi les inscriptions, une date a été soigneusement entourée à l'encre rouge : " + details.code + ".\n\nPourquoi cette année en particulier ? Alexandre devait avoir une bonne raison de s'y intéresser.",
                            objet.icone,
                            "decouverte"
                        );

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
                            if (details.objet_libere !== null) {
                                await chargerObjet(details.objet_libere);
                            }

                            this.objetsDebloques.push(Number(objet.id));

                            this.objetSelectionne = null;

                            this.afficherFenetre(
                                "Un déclic...",
                                "Le sceau s'insère parfaitement dans l'empreinte. Le coffret s'ouvre. À l'intérieur, un fragment de document mentionne le musée Guimet. Une nouvelle piste à explorer...",
                                objet.icone,
                                "decouverte"
                            );
                        } else {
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

                ouvrirObjet(objet) {
                    if (!objet) {
                        return;
                    }

                    if (Number(objet.id) === 8) {
                        this.$refs.rapportLouvre.showModal();
                        jouerEffet('dossier');
                    } else if (Number(objet.id) === 6) {
                        this.telephoneOuvert = true;
                    } else if (Number(objet.id) === 7) {
                        this.ouvrirDossierTrafic();
                    } else {
                        if (this.objetSelectionne !== null &&
                            this.objetSelectionne.id === objet.id) {
                            this.objetSelectionne = null;
                        } else {
                            this.objetSelectionne = objet;
                            jouerEffet('selection');
                        }
                    }
                },

                ajouterChiffre(chiffre) {
                    this.erreurPin = false;

                    if (this.codePin.length < 4) {
                        this.codePin += String(chiffre);
                    }

                    if (this.codePin.length === 4) {
                        this.verifierCode();
                    }
                },

                supprimerChiffre() {
                    this.codePin = this.codePin.slice(0, -1);

                    this.erreurPin = false;
                },

                verifierCode() {
                    if (this.codePin === "1409") {
                        jouerEffet('telephone');
                        this.telephoneDeverrouille = true;

                        this.erreurPin = false;
                    } else {
                        this.erreurPin = true;
                        jouerEffet('erreur');
                    }

                    this.codePin = "";
                }
            }
        });

        app.component('bouton-son', {
            setup() {
                function basculer() {
                    effetsActifs.value = !effetsActifs.value;
                    if (effetsActifs.value) jouerEffet('selection');
                    else lecteurEffets.pause();
                    try {
                        localStorage.setItem('louvre.effets', effetsActifs.value ? 'oui' : 'non');
                    } catch {
                        // La préférence ne sera conservée que pour cette partie.
                    }
                }
                function basculerMusique() {
                    musiqueActive.value = !musiqueActive.value;
                    musiqueDemarree = true;
                    ajusterMusique();
                    try {
                        localStorage.setItem('louvre.musique', musiqueActive.value ? 'oui' : 'non');
                    } catch {
                        // Le stockage local est facultatif.
                    }
                }
                return { effetsActifs, basculer, musiqueActive, basculerMusique };
            },
            template: `<div class="reglages-son">
            <button type="button" class="bouton-son" @click="basculerMusique"
                aria-label="Musique d’ambiance" :aria-pressed="musiqueActive"
                :title="musiqueActive ? 'Couper la musique' : 'Activer la musique'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 17V6l11-3v11M9 10l11-3"/>
                    <ellipse cx="6" cy="17.5" rx="3" ry="2.5"/>
                    <ellipse cx="17" cy="14.5" rx="3" ry="2.5"/>
                    <path v-if="!musiqueActive" d="M3 3l18 18"/>
                </svg>
            </button>
            <button type="button" class="bouton-son" @click="basculer"
                aria-label="Effets sonores" :aria-pressed="effetsActifs"
                :title="effetsActifs ? 'Couper les bruitages' : 'Activer les bruitages'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 9h4l5-4v14l-5-4H3z"/>
                    <path v-if="effetsActifs" d="M16 8q4 4 0 8M19 5q7 7 0 14"/>
                    <path v-else d="M16 9l6 6m0-6-6 6"/>
                </svg>
            </button></div>`
        });

        const jeu = app.mount('#app');

        // Carte et marqueurs
        var map = L.map('map').setView([48.8566, 2.3522], 13);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,

            className: 'carte-sombre',

            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        var marqueurs = [];

        function creerMarqueur(objet) {
            // Plusieurs découvertes peuvent débloquer le même marqueur.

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

            marker.on('click', async function () {
                var dejaRecupere = jeu.inventaire.some(
                    item => Number(item.id) === Number(objet.id)
                );

                if (objet.type === 'recuperation' && !dejaRecupere) {
                    try {
                        const response = await fetch('/api/objets/' + objet.id);

                        if (!response.ok) {
                            throw new Error("Objet introuvable");
                        }

                        const details = await response.json();

                        if (Number(objet.id) === 8) {
                            await Promise.all([1, 2, 6].map(chargerObjet));
                        }

                        if (details.objet_libere !== null) {
                            await chargerObjet(details.objet_libere);
                        }

                        if (!jeu.inventaire.some(
                            item => Number(item.id) === Number(objet.id)
                        )) {
                            jeu.inventaire.push(details);
                        }

                        actualiserMarqueurs();

                        if (Number(objet.id) === 8) {
                            jeu.ouvrirObjet(details);
                        } else if (Number(objet.id) === 1) {
                            jeu.afficherFenetre(
                                "Un symbole impérial",
                                "Un ancien sceau impérial... Sa base présente un motif particulièrement travaillé. Pourquoi Alexandre s'intéressait-il à cet objet ? Je ferais mieux de le garder.",
                                objet.icone,
                                "recuperation"
                            );
                        } else if (Number(objet.id) === 6) {
                            jeu.afficherFenetre(
                                "Le dernier appel...",
                                "Le téléphone d'Alexandre… Il est encore allumé, mais verrouillé.\n\nAvec un peu de chance, il contient encore des traces de ses dernières activités. Messages, photographies, notes, appels… Il va falloir tout examiner.\n\nUn simple détail pourrait remettre en question toute une déposition.",
                                objet.icone,
                                "recuperation"
                            );
                        } else if (Number(objet.id) === 7) {
                            jeu.ouvrirDossierTrafic();
                        } else if (Number(objet.id) === 5) {
                            jeu.afficherFenetre(
                                "Enfin retrouvé...",
                                "Le dragon de jade est là, intact. Mais quelque chose me trouble. Ce vol n'était que la partie visible d'une affaire bien plus vaste.\n\nIl reste encore à découvrir qui a tué Alexandre Moreau.",
                                objet.icone,
                                "dragon"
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

        fetch('/api/objets')
            .then(response => response.json())
            .then(data => {
                data.forEach(objet => {
                    creerMarqueur(objet);
                });
            })
            .catch(erreur => console.error(erreur));

        async function chargerObjet(id) {
            const response = await fetch('/api/objets/' + id);

            if (!response.ok) {
                throw new Error("Impossible de charger l'objet");
            }

            const objet = await response.json();

            // Anciennes bases du scénario, avant le déplacement à la Maison Guimet.
            if (Number(objet.id) === 5 && Number(objet.latitude) === 48.8645 && Number(objet.longitude) === 2.294) {
                objet.latitude = 48.8664;
                objet.longitude = 2.2946;
            }

            creerMarqueur(objet);
        }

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
