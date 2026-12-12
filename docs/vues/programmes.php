<?php
    if (!isset($titre)) {
        header('Location: ../index.php?action=programmes');
        exit;
    }
    $programmes = $programmes ?? [];
    $styles = $styles ?? [];
    $lieux = $lieux ?? [];
?>

<main>
    <!--Intro-->
    <div class="Pro-Intro container py-5">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-md-6 text-center">
                <h1 class="Grand-Titre">Programmes</h1>
                <h2 class="Sous-Titre pt-2 fs-6 fw-bold">Trouvez le programme qui va allumer votre enfant</h2>
                <p class="Texte-gris mx-auto" style="max-width:500px;">
                    Apprendre, coder, bouger, entreprendre : six portes d'entrée, un seul objectif. Aider chaque jeune
                    à révéler son potentiel.
                </p>
                <div class="Pro Btn mt-4">
                    <a class="btn-pink d-inline-block p-3 m-2" href="index.php?action=inscription">Inscrire mon enfant</a>
                </div>
            </div>
            <div class="col-md-6 text-center">
                <img src="media/photos/photo18.jpeg" alt="Jeunes du LREC réunis" class="Photo Intro-Photo w-100">
            </div>
        </div>
    </div>

    <div class="Pro Bg-blue py-5 px-3">
        <h2 class="Titre-Section text-center mb-4">Nos programmes</h2>

        <!-- Accordéon Bootstrap 5 généré à partir de la table tbl_programmes (programmes actifs seulement) -->
        <div class="accordion container" id="programmes">
            <?php if (empty($programmes)): ?>
                <p class="text-center">Aucun programme n'est offert pour le moment.</p>
            <?php endif; ?>

            <?php foreach ($programmes as $p): ?>
                <?php
                    $style = $styles[$p->getId()];
                    // Photo du programme (la même que sur sa page), trouvée par son nom.
                    $photo = 'media/photos/photo2.jpeg';
                    foreach (['techno' => 'photo1', 'duca' => 'photo16', 'sport' => 'photo10', 'entrepren' => 'photo21', 'camp' => 'photo20'] as $mot => $fichier) {
                        if (str_contains(mb_strtolower($p->getNom()), $mot)) {
                            $photo = 'media/photos/' . $fichier . '.jpeg';
                            break;
                        }
                    }
                ?>
                <div class="accordion-item border-0 mt-2">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#prog<?= $p->getId() ?>">
                            <?= htmlspecialchars($p->getNom(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')?>
                        </button>
                    </h2>
                    <div id="prog<?= $p->getId() ?>" class="Pro <?= $style['classe'] ?> accordion-collapse collapse" data-bs-parent="#programmes">
                        <div class="accordion-body">
                            <div class="row align-items-start">
                                <div class="col-md-6 mb-3">
                                    <img src="<?= $photo ?>" alt="<?= htmlspecialchars($p->getNom(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" class="Photo img-fluid w-100" style="height:380px;">
                                </div>
                                <div class="col-md-6 text-center">
                                    <p class="Texte-gris m-0">
                                        <?= nl2br(htmlspecialchars($p->getDescription(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?><br>
                                        <strong>Lieu :</strong> <?= htmlspecialchars($lieux[$p->getLieuxId()] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?><br>
                                        <strong>Du</strong> <?= date('d/m/Y', strtotime($p->getDateDeDebut())) ?>
                                        <strong>au</strong> <?= date('d/m/Y', strtotime($p->getDateDeFin())) ?>
                                    </p>
                                    <div class="Pro Btn mt-4">
                                        <?php if ($style['action'] !== null): ?>
                                            <a class="btn-green d-inline-block p-3 m-2" href="index.php?action=<?= $style['action'] ?>">Voir le programme</a>
                                        <?php endif; ?>
                                        <a class="btn-pink d-inline-block p-3 m-2" href="index.php?action=inscription&amp;programme=<?= $p->getId() ?>">Inscrire mon enfant</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
