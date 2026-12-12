<?php
/** @var array<int, array<string, mixed>> $categories */
require_once __DIR__ . '/../coeur/form_helpers.php';

$categories = $categories ?? [];
?>
<main>
    <!-- Intro -->
    <section class="Pa Intro container py-5">
        <div class="row align-items-center g-4">
            <div class="col-md-6">
                <img src="media/photos/photo2.jpeg" alt="Groupe de jeunes et d'intervenants" class="Photo Intro-Photo w-100">
            </div>
            <div class="col-md-6 text-center">
                <h1 class="Grand-Titre">Partenaires</h1>
                <h2 class="Sous-Titre pt-2 fs-6 fw-bold">Ensemble, pour la réussite des jeunes</h2>
                <p class="Texte-gris text-justify mx-auto">
                    Le Centre LREC travaille en collaboration avec des écoles, organismes communautaires et
                    partenaires institutionnels pour offrir des services de qualité.
                </p>
                <div class="Btn mt-4">
                    <a class="btn-sky d-inline-block p-3 m-2" href="index.php?action=contact">Devenir partenaire</a>
                    <a class="btn-pink d-inline-block p-3 m-2" href="index.php?action=accompagnement">Notre intervention jeunesse</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Partenaires par catégorie -->
    <?php foreach ($categories as $n => $categorie): ?>
        <section class="Pa Cat container-fluid text-center py-5 px-3 <?= $n % 2 === 0 ? 'Bg-blue' : '' ?>">
            <h2 class="Titre-Section mb-3"<?= $n % 2 === 0 ? ' style="color:var(--lrec-blanc);"' : '' ?>><?= escapeHtml($categorie['titre']) ?></h2>
            <p class="<?= $n % 2 === 0 ? 'Texte-blanc' : 'Texte-gris' ?> text-justify mx-auto mb-4"><?= escapeHtml($categorie['texte']) ?></p>
            <div class="container">
                <div class="Galerie row justify-content-center g-4">
                    <?php foreach ($categorie['partenaires'] as $p): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="Part-Carte p-4">
                                <div class="Part-Logo mb-3">
                                    <?php if (!empty($p['logo'])): ?>
                                        <img src="<?= escapeHtml($p['logo']) ?>" alt="Logo <?= escapeHtml($p['nom']) ?>">
                                    <?php else: ?>
                                        <i class="bi bi-building" aria-hidden="true"></i>
                                    <?php endif; ?>
                                </div>
                                <h3><?= escapeHtml($p['nom']) ?></h3>
                                <?php if (!empty($p['description'])): ?><p class="text-justify mb-2"><?= escapeHtml($p['description']) ?></p><?php endif; ?>
                                <?php if (!empty($p['url'])): ?><a class="Part-Lien" href="<?= escapeHtml($p['url']) ?>" target="_blank" rel="noopener">Visiter le site</a><?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endforeach; ?>

    <!-- Appel à l'action -->
    <section class="Pa CTA container-fluid text-center py-5 px-3">
        <h3>Rejoindre le Centre LREC</h3>
        <p class="Texte-gris text-justify mx-auto mt-3" style="max-width:700px;">
            Ensemble, contribuons au développement et à la réussite des jeunes grâce à des collaborations enrichissantes
            et des projets porteurs. Rejoignez le Centre LREC et devenez un partenaire de notre mission.
        </p>
        <div class="Btn mt-4">
            <a class="btn-sky d-inline-block py-3 px-4 m-2" href="index.php?action=contact">Devenir partenaire</a>
            <a class="btn-green d-inline-block py-3 px-4 m-2" href="index.php?action=contact">Collaborer avec nous</a>
        </div>
    </section>
</main>
