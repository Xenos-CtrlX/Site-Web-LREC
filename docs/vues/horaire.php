<?php
/**
 * @var string $titre
 * @var Programme[] $programmes
 * @var array<int, array<int, array<string, mixed>>> $horaires
 */
require_once __DIR__ . '/../coeur/form_helpers.php';

if (!isset($titre)) {
    header('Location: ../index.php?action=horaire');
    exit;
}
$programmesBD = $programmes ?? [];
$horairesBD = $horaires ?? [];

    /*
     * MOCKUP : horaires d'exemple de chaque programme de l'ancienne liste déroulante.
     * Ils s'affichent si la base de données n'est pas disponible (ou si le programme n'y existe pas).
     * Dès que la base fonctionne, ce sont les horaires de tbl_horaires (onglet « Horaires » de l'administration) qui s'affichent.
     */
    $mockup = [
        'techno' => [
            ['Lundi', '16:00', '17:30', 'Robotique (LEGO et robots éducatifs)', '8 à 12 ans'],
            ['Mardi', '16:00', '17:30', 'Programmation (Scratch et micro:bit)', '9 à 14 ans'],
            ['Mercredi', '16:30', '18:00', 'Impression 3D (Tinkercad)', '10 à 15 ans'],
            ['Jeudi', '16:30', '18:00', 'Initiation à l\'intelligence artificielle', '12 à 17 ans'],
            ['Samedi', '10:00', '12:00', 'Énergies vertes et sublimation', 'Tous'],
        ],
        'educatif' => [
            ['Lundi au jeudi', '15:30', '17:30', 'Aide aux devoirs', 'Primaire'],
            ['Lundi et mercredi', '17:30', '19:00', 'Tutorat personnalisé', 'Secondaire'],
            ['Mardi', '17:30', '19:00', 'Ateliers éducatifs', 'Primaire et secondaire'],
            ['Samedi', '09:30', '12:00', 'Préparation aux examens', 'Secondaire'],
            ['Vendredi', '15:30', '17:00', 'Soutien aux transitions scolaires', '6e année et sec. 1'],
        ],
        'sport' => [
            ['Lundi', '18:00', '19:30', 'Gym et bootcamp', '12 à 17 ans'],
            ['Mardi', '18:00', '19:30', 'Boxe', '12 à 17 ans'],
            ['Mercredi', '17:00', '18:30', 'Arts martiaux', '8 à 14 ans'],
            ['Jeudi', '17:00', '18:30', 'Basketball', '10 à 17 ans'],
            ['Samedi', '10:00', '12:00', 'Soccer', '6 à 14 ans'],
            ['Un dimanche par mois', null, null, 'Sorties récréatives', 'Tous'],
        ],
        'entrepreneur' => [
            ['Mardi', '17:00', '18:30', 'Barbier', '14 à 17 ans'],
            ['Mercredi', '17:00', '18:30', 'Fabrication de chandelles et savon', '12 à 17 ans'],
            ['Jeudi', '17:00', '18:30', 'Sublimation', '12 à 17 ans'],
            ['Samedi', '13:00', '15:00', 'Artisanat et vente des projets', 'Tous'],
        ],
        'camp' => [
            ['Lundi au vendredi', '08:00', '09:00', 'Service de garde (accueil)', 'Tous'],
            ['Lundi au vendredi', '09:00', '12:00', 'Ateliers éducatifs et technologiques', 'Prématernelle à secondaire'],
            ['Lundi au vendredi', '13:00', '16:00', 'Activités sportives', 'Prématernelle à secondaire'],
            ['Chaque mercredi', '09:00', '16:00', 'Sortie hebdomadaire', 'Tous'],
            ['Lundi au vendredi', '16:00', '17:30', 'Service de garde (départ)', 'Tous'],
        ],
    ];

    // Ancienne liste déroulante : valeur => [libellé, mot qui retrouve le programme dans tbl_programmes]
    $liste = [
        'techno' => ['Club Techno', 'techno'],
        'educatif' => ['Programme Educatif', 'duca'],
        'sport' => ['Sport et loisir', 'sport'],
        'entrepreneur' => ['Entrepreneuriat jeunesse', 'entrepren'],
        'camp' => ['Camps de jour', 'camp'],
    ];

    // Programmes affichés : les 5 de l'ancienne liste, puis tout autre programme actif ajouté par l'administrateur.
    $affiches = [];
    $utilises = [];
    foreach ($liste as $cle => [$libelle, $mot]) {
        $prog = null;
        foreach ($programmesBD as $p) {
            if (str_contains(mb_strtolower($p->getNom()), $mot)) {
                $prog = $p;
                $utilises[$p->getId()] = true;
                break;
            }
        }
        $affiches[$cle] = ['libelle' => $libelle, 'programme' => $prog];
    }
    foreach ($programmesBD as $p) {
        if (!isset($utilises[$p->getId()])) {
            $affiches['prog' . $p->getId()] = ['libelle' => $p->getNom(), 'programme' => $p];
        }
    }

    // Lignes de chaque tableau : la base de données, sinon le mockup.
    $tableaux = [];
    $calendrier = [];
    foreach ($affiches as $cle => $a) {
        $p = $a['programme'];
        if ($p !== null) {
            $lignes = array_map(static fn(array $l): array => [
                $l['jour'], $l['heure_debut'], $l['heure_fin'], $l['activite'], $l['groupe_age'] ?? '',
            ], $horairesBD[$p->getId()] ?? []);
        } else {
            $lignes = $mockup[$cle] ?? [];
        }
        $tableaux[$cle] = $lignes;

        $evenements = [];
        foreach ($lignes as [$jour, $debut, $fin, $activite, $groupe]) {
            $evenements[] = HoraireDAO::joursSemaine((string) $jour) + [
                'heures' => HoraireDAO::heures(['heure_debut' => $debut, 'heure_fin' => $fin]),
                'activite' => $activite,
            ];
        }
        $calendrier[$cle] = [
            'debut' => $p ? substr($p->getDateDeDebut(), 0, 10) : null,
            'fin' => $p ? substr($p->getDateDeFin(), 0, 10) : null,
            'evenements' => $evenements,
        ];
    }

    // Programme demandé par le lien « Voir l'horaire » d'une page de programme (?prog=techno, ?prog=camp, …).
    $choisi = (string) ($_GET['prog'] ?? '');
    if (!isset($affiches[$choisi])) {
        $choisi = (string) array_key_first($affiches);
    }

    // Couleur de chaque programme (même que ses boutons) : fond des titres du tableau et des activités du calendrier.
    $couleursProg = ['techno' => 'yellow', 'educatif' => 'sky', 'sport' => 'pink', 'entrepreneur' => 'green', 'camp' => 'sky'];
    $couleurs = [];
    foreach ($affiches as $cle => $a) {
        $couleurs[$cle] = $couleursProg[$cle] ?? 'sky';
    }
?>
<main>
        <div class="Ho horaire text-center py-5 px-3" data-couleur="<?= escapeHtml($couleurs[$choisi] ?? 'sky') ?>">
            <h1 class="mb-4" style="font-size:50px;">Horaires des activités</h1>
            <!-- Liste déroulante pour choisir le programme -->
            <label for="prog" class="d-block fs-4 fw-bold mb-2">Quel programme voulez vous voir?</label>
            <select class="form-select mx-auto" id="prog" onchange="switchSchedule()">
                <?php foreach ($affiches as $cle => $a): ?>
                    <option value="<?= escapeHtml($cle) ?>"<?= $cle === $choisi ? ' selected' : '' ?>><?= escapeHtml($a['libelle']) ?></option>
                <?php endforeach; ?>
            </select>

            <?php foreach ($tableaux as $cle => $lignes): ?>
                <!-- TABLEAU : <?= escapeHtml($affiches[$cle]['libelle']) ?> -->
                <div class="table-responsive schedule-wrap mx-auto mt-4" data-prog="<?= escapeHtml($cle) ?>">
                    <table id="<?= escapeHtml($cle) ?>" class="schedule-table table table-bordered mx-auto mb-0">
                        <thead>
                            <tr><th>Jour</th><th>Heure</th><th>Activité</th><th>Groupe d'âge</th></tr>
                        </thead>
                        <tbody>
                            <?php if (!$lignes): ?>
                                <tr><td><?= escapeHtml(HoraireDAO::A_CONFIRMER) ?></td><td><?= escapeHtml(HoraireDAO::A_CONFIRMER) ?></td><td><?= escapeHtml($affiches[$cle]['libelle']) ?></td><td>Tous</td></tr>
                            <?php endif; ?>
                            <?php foreach ($lignes as [$jour, $debut, $fin, $activite, $groupe]): ?>
                                <tr>
                                    <td data-label="Jour"><?= escapeHtml($jour) ?></td>
                                    <td data-label="Heure"><?= escapeHtml(HoraireDAO::heures(['heure_debut' => $debut, 'heure_fin' => $fin])) ?></td>
                                    <td data-label="Activité"><?= escapeHtml($activite) ?></td>
                                    <td data-label="Groupe d'âge"><?= escapeHtml($groupe) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>

            <!-- CALENDRIER DU MOIS : construit à partir des mêmes horaires que le tableau -->
            <section class="Ho-Cal mx-auto mt-5" aria-labelledby="cal-titre">
                <h2 class="Titre-Section mb-3">Calendrier du mois</h2>
                <div class="Ho-Cal-Nav d-flex align-items-center justify-content-center gap-3 mb-3">
                    <button type="button" class="Ho-Cal-Btn" id="cal-prec" aria-label="Mois précédent">&#8249;</button>
                    <h3 id="cal-titre" class="Ho-Cal-Mois m-0" aria-live="polite"></h3>
                    <button type="button" class="Ho-Cal-Btn" id="cal-suiv" aria-label="Mois suivant">&#8250;</button>
                </div>
                <p id="cal-session" class="Ho-Cal-Session mb-3"></p>
                <div class="Ho-Cal-Grille" id="cal-grille"></div>
            </section>
        </div>

        <script>
            var HORAIRES = <?= json_encode($calendrier, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
            var COULEURS = <?= json_encode($couleurs, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            var MOIS = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
            var JOURS = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
            var JOURS_LONGS = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
            var moisAffiche = null;

            function texteDate(iso) {
                var d = iso.split('-');
                return d[2] + '/' + d[1] + '/' + d[0];
            }

            // Premier mois à montrer : le mois courant, ramené dans la session du programme.
            function moisDeDepart(p) {
                var auj = new Date();
                var m = new Date(auj.getFullYear(), auj.getMonth(), 1);
                if (p.debut && new Date(p.debut + 'T00:00') > new Date(auj.getFullYear(), auj.getMonth() + 1, 0)) {
                    var d = new Date(p.debut + 'T00:00'); m = new Date(d.getFullYear(), d.getMonth(), 1);
                } else if (p.fin && new Date(p.fin + 'T00:00') < m) {
                    var f = new Date(p.fin + 'T00:00'); m = new Date(f.getFullYear(), f.getMonth(), 1);
                }
                return m;
            }

            function afficherCalendrier() {
                var p = HORAIRES[document.getElementById('prog').value];
                var an = moisAffiche.getFullYear(), mo = moisAffiche.getMonth();
                document.getElementById('cal-titre').textContent = MOIS[mo].charAt(0).toUpperCase() + MOIS[mo].slice(1) + ' ' + an;
                document.getElementById('cal-session').textContent = (p.debut && p.fin)
                    ? 'Session du ' + texteDate(p.debut) + ' au ' + texteDate(p.fin)
                    : 'Horaires à titre d’exemple';

                var debut = p.debut ? new Date(p.debut + 'T00:00') : null;
                var fin = p.fin ? new Date(p.fin + 'T23:59') : null;
                var grille = document.getElementById('cal-grille');
                grille.innerHTML = '';
                JOURS.forEach(function (j) {
                    var e = document.createElement('div'); e.className = 'Ho-Cal-Entete'; e.textContent = j; grille.appendChild(e);
                });
                var premier = new Date(an, mo, 1);
                var decalage = (premier.getDay() + 6) % 7; // lundi = 0
                for (var i = 0; i < decalage; i++) {
                    var vide = document.createElement('div'); vide.className = 'Ho-Cal-Jour vide'; vide.setAttribute('aria-hidden', 'true'); grille.appendChild(vide);
                }
                var nbJours = new Date(an, mo + 1, 0).getDate();
                var aujourdhui = new Date(); aujourdhui.setHours(0, 0, 0, 0);
                for (var j = 1; j <= nbJours; j++) {
                    var date = new Date(an, mo, j);
                    var jourSem = (date.getDay() + 6) % 7 + 1; // 1 = lundi
                    var case_ = document.createElement('div');
                    case_.className = 'Ho-Cal-Jour' + (date.getTime() === aujourdhui.getTime() ? ' aujourdhui' : '');
                    var num = document.createElement('div');
                    num.className = 'Ho-Cal-Num';
                    num.innerHTML = '<span class="Ho-Cal-NomJour">' + JOURS_LONGS[jourSem - 1] + ' </span>' + j;
                    case_.appendChild(num);
                    var dansSession = (!debut || date >= debut) && (!fin || date <= fin);
                    var n = 0;
                    if (dansSession) {
                        p.evenements.forEach(function (ev) {
                            if (ev.jours.indexOf(jourSem) === -1) return;
                            if (ev.mensuel && j > 7) return; // « un … par mois » : la première semaine du mois
                            var item = document.createElement('div');
                            item.className = 'Ho-Cal-Act';
                            var h = document.createElement('strong'); h.textContent = ev.heures;
                            item.appendChild(h);
                            item.appendChild(document.createTextNode(' ' + ev.activite));
                            case_.appendChild(item);
                            n++;
                        });
                    }
                    if (n === 0) case_.classList.add('sans');
                    grille.appendChild(case_);
                }
            }

            // Affiche seulement le tableau (et le calendrier) du programme choisi dans la liste déroulante.
            function switchSchedule() {
                var choix = document.getElementById('prog').value;
                document.querySelector('.Ho').dataset.couleur = COULEURS[choix] || 'sky';
                document.querySelectorAll('.schedule-wrap').forEach(function (bloc) {
                    var actif = bloc.dataset.prog === choix;
                    bloc.classList.toggle('active', actif);
                    bloc.querySelector('.schedule-table').classList.toggle('active', actif);
                });
                moisAffiche = moisDeDepart(HORAIRES[choix]);
                afficherCalendrier();
            }

            document.getElementById('cal-prec').addEventListener('click', function () {
                moisAffiche = new Date(moisAffiche.getFullYear(), moisAffiche.getMonth() - 1, 1); afficherCalendrier();
            });
            document.getElementById('cal-suiv').addEventListener('click', function () {
                moisAffiche = new Date(moisAffiche.getFullYear(), moisAffiche.getMonth() + 1, 1); afficherCalendrier();
            });
            switchSchedule();
        </script>
    </main>
