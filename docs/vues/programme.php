<?php
/**
 * Gabarit commun des pages de programme. Données : voir ProgrammePageControleur.
 * Les variables viennent de Controleur::afficher() (extract).
 */
require_once __DIR__ . '/../modele/Programme.class.php';
require_once __DIR__ . '/../coeur/form_helpers.php';

/** @var array{photo: string, alt: string, h1: string, sous: string, texte: string}|null $hero */
$hero = $hero ?? null;
if ($hero === null) {
    header('Location: ../index.php?action=programmes');
    exit;
}

/** @var ?Programme $programme */
$programme = $programme ?? null;
/** @var array<int, array<string, mixed>> $sections */
$sections = $sections ?? [];
/** @var array{texte?: string, boutons?: array<int, array{0: string, 1: string, 2: string}>} $cta */
$cta = $cta ?? ['texte' => '', 'boutons' => []];
/** @var array<int, array<string, mixed>> $horaires */
$horaires = $horaires ?? [];
/** @var string $lienHoraire */
$lienHoraire = $lienHoraire ?? 'index.php?action=horaire';
/** @var array<string, array{libelle: string, bouton: string, mot: string, horaire: string}> $autres */
$autres = $autres ?? [];
$lienInscription = 'index.php?action=inscription' . ($programme ? '&amp;programme=' . $programme->getId() : '');
$e = static fn(?string $t): string => escapeHtml((string) $t);
// Couleurs des cartes, dans le même ordre que les « Valeurs » de la page À propos
$couleurs = [['En', 'Bg-pink'], ['Re', 'Bg-green'], ['In', 'Bg-sky'], ['As', 'Bg-yellow'], ['Enc', 'Bg-blue']];
?>
<main class="Prog">

    <!-- Intro -->
    <section class="Prog-Intro container py-5">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-md-5">
                <img src="<?= $e($hero['photo']) ?>" alt="<?= $e($hero['alt']) ?>" class="Photo Intro-Photo w-100">
            </div>
            <div class="col-md-7 text-center">
                <h1 class="Grand-Titre"><?= $e($hero['h1']) ?></h1>
                <h2 class="Sous-Titre pt-2 fs-6 fw-bold"><?= $e($hero['sous']) ?></h2>
                <p class="Texte-gris text-justify mx-auto"><?= $e($hero['texte']) ?></p>
                <div class="Btn mt-4">
                    <a class="btn-sky d-inline-block p-3 m-2" href="index.php?action=programmes">Découvrir nos programmes</a>
                    <a class="btn-pink d-inline-block p-3 m-2" href="<?= $lienInscription ?>">Inscrire mon enfant</a>
                </div>
            </div>
        </div>
    </section>

    <?php foreach ($sections as $section): ?>
        <?php if ($section['type'] === 'bloc'): ?>
            <?php
            $fond = ($section['fond'] ?? 'sky') === 'blue' ? 'Bg-blue' : 'Bg-sky';
            $items = $section['items'] ?? [];
            $largeur = [1 => 12, 2 => 6, 3 => 4, 4 => 3][count($items)] ?? 4;
            ?>
            <!-- Bloc de couleur (comme Mission / Vision) -->
            <section class="Prog-Col <?= $fond ?> container-fluid text-center py-5 px-3">
                <h2 class="Titre-Section mb-3"><?= $e($section['titre']) ?></h2>
                <?php if (!empty($section['texte'])): ?>
                    <p class="Texte-blanc text-justify mx-auto mb-4"><?= $e($section['texte']) ?></p>
                <?php endif; ?>
                <?php if (!empty($section['photos'])): ?>
                    <div class="Galerie Prog-Photos row justify-content-center g-3 mx-auto mb-4" style="max-width:1100px;">
                        <?php foreach ($section['photos'] as [$src, $alt]): ?>
                            <div class="col-md-4"><img src="<?= $e($src) ?>" alt="<?= $e($alt) ?>" class="Photo img-fluid w-100" style="height:260px;"></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?php if ($items): ?>
                    <div class="row justify-content-center g-3 px-md-4">
                        <?php foreach ($items as $item): ?>
                            <div class="col-md-<?= $largeur ?>">
                                <div class="h-100 py-2 px-4">
                                    <h3><?= $e($item['titre']) ?></h3>
                                    <?php if (!empty($item['texte'])): ?><p class="fs-5 text-justify"><?= $e($item['texte']) ?></p><?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

        <?php elseif ($section['type'] === 'liste'): ?>
            <!-- Liste : bandes bleu/vert sur fond bleu foncé -->
            <section class="Prog-Liste section-liste container-fluid text-center py-5 px-3">
                <h2 class="Titre-Section mb-4"><?= $e($section['titre']) ?></h2>
                <?php if (!empty($section['texte'])): ?><p class="Texte-gris text-justify mx-auto mb-4"><?= $e($section['texte']) ?></p><?php endif; ?>
                <ul class="liste-lrec container">
                    <?php foreach ($section['items'] as $texte): ?><li><?= $e($texte) ?></li><?php endforeach; ?>
                </ul>
            </section>

        <?php elseif ($section['type'] === 'cartes'): ?>
            <!-- Cartes de couleur alternées (comme « Nos Valeurs ») -->
            <section class="Ap-Val<?= ($section['fond'] ?? '') === 'camp' ? ' camp-act' : '' ?> container-fluid py-5 px-3">
                <h2 class="Titre-Section text-center fw-bold mb-5"><?= $e($section['titre']) ?></h2>
                <div class="container">
                    <?php foreach ($section['items'] as $i => $item): ?>
                        <?php
                        [$classe, $fond] = $couleurs[$i % count($couleurs)];
                        $inverse = $i % 2 === 1;
                        [$src, $alt] = $item['photo'] ?? ['media/photos/photo20.jpeg', $item['titre']];
                        ?>
                        <div class="<?= $classe ?> d-flex flex-column flex-md-row<?= $inverse ? '-reverse' : '' ?> align-items-center gap-3 p-md-4 rounded-4 mb-5 <?= $fond ?>">
                            <div class="col-md-5">
                                <img src="<?= $e($src) ?>" alt="<?= $e($alt) ?>" class="img-fluid d-block mx-auto rounded-3">
                            </div>
                            <div class="text-center text-md-<?= $inverse ? 'end' : 'start' ?> px-3">
                                <h3 class="mb-2 text-md-<?= $inverse ? 'end' : 'start' ?>"><?= $e($item['titre']) ?></h3>
                                <?php if (!empty($item['texte'])): ?><p class="fs-6 mb-0"><?= $e($item['texte']) ?></p><?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endforeach; ?>

    <!-- Horaire : tout vient de la base de données, géré par l'administrateur.
         Dates de session : « Programmes du site » (tbl_programmes).
         Lignes du tableau : onglet « Horaires » de l'administration (tbl_horaires). -->
    <?php
    $dateSession = static function (?string $d): string {
        $t = $d ? strtotime($d) : false;
        return $t ? date('d/m/Y', $t) : HoraireDAO::A_CONFIRMER;
    };
    $lignesHoraire = $horaires ?? [];
    ?>
    <section class="Prog-Horaires container-fluid text-center py-5 px-3">
        <h2 class="Titre-Section mb-3">Horaire</h2>
        <p class="Texte-gris mx-auto mb-4">
            <?php if ($programme): ?>
                Session du <strong><?= $dateSession($programme->getDateDeDebut()) ?></strong>
                au <strong><?= $dateSession($programme->getDateDeFin()) ?></strong>
            <?php else: ?>
                Dates de la session : <?= HoraireDAO::A_CONFIRMER ?>
            <?php endif; ?>
        </p>
        <div class="table-responsive schedule-wrap active mx-auto">
            <table class="schedule-table table table-bordered mx-auto mb-0">
                <thead>
                    <tr><th>Jour</th><th>Heure</th><th>Activité</th><th>Groupe d'âge</th></tr>
                </thead>
                <tbody>
                    <?php if (!$lignesHoraire): ?>
                        <tr>
                            <td data-label="Jour"><?= HoraireDAO::A_CONFIRMER ?></td>
                            <td data-label="Heure"><?= HoraireDAO::A_CONFIRMER ?></td>
                            <td data-label="Activité"><?= $e($hero['h1']) ?></td>
                            <td data-label="Groupe d'âge">Tous</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($lignesHoraire as $l): ?>
                        <tr>
                            <td data-label="Jour"><?= $e($l['jour']) ?></td>
                            <td data-label="Heure"><?= $e(HoraireDAO::heures($l)) ?></td>
                            <td data-label="Activité"><?= $e($l['activite']) ?></td>
                            <td data-label="Groupe d'âge"><?= $e($l['groupe_age'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="Btn mt-4">
            <a class="btn-sky d-inline-block py-3 px-4 m-2" href="<?= $e($lienHoraire) ?>">Voir le calendrier du mois</a>
        </div>
    </section>

    <!-- Appel à l'action -->
    <section class="Prog-CTA CTA container-fluid text-center py-5 px-3">
        <div>
            <h3>Rejoindre le Centre LREC</h3>
            <?php if (!empty($cta['texte'])): ?>
                <p class="Texte-gris text-justify mx-auto mt-3" style="max-width:700px;"><?= $e($cta['texte']) ?></p>
            <?php endif; ?>
            <div class="Btn my-4">
                <?php foreach ($cta['boutons'] as [$libelle, $cible, $classe]): ?>
                    <a class="<?= $e($classe) ?> d-inline-block py-3 px-4 m-2" href="<?= match ($cible) { 'inscription' => $lienInscription, 'horaire' => $e($lienHoraire), default => 'index.php?action=' . $e($cible) } ?>"><?= $e($libelle) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <div>
            <h3>Découvrir aussi</h3>
            <div class="Btn mt-4">
                <?php foreach ($autres as $cle => $autre): ?>
                    <a class="<?= $e($autre['bouton']) ?> d-inline-block py-3 px-4 m-2" href="index.php?action=<?= $e($cle) ?>"><?= $e($autre['libelle']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
