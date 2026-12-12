<?php
/**
 * @var Programme[] $programmes
 * @var string $recherche
 * @var string $message
 * @var array<int, string> $lieux
 * @var array<int, string> $statuts
 */
require_once __DIR__ . '/../../coeur/form_helpers.php';

$programmes = $programmes ?? [];
$recherche = $recherche ?? '';
$message = $message ?? '';
$lieux = $lieux ?? [];
$statuts = $statuts ?? [];
?>
<main class="container my-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h1>Gestion des programmes</h1>
        <div>
            <a class="btn-retour-lrec" href="gestion/administration.php">&larr; Administration</a>
            <a class="btn btn-lrec" href="index.php?action=admin_programme">+ Ajouter un programme</a>
        </div>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-info"><?= escapeHtml($message) ?></div>
    <?php endif; ?>

    <form class="form-bande d-flex gap-2 mb-4" method="get" action="index.php">
        <input type="hidden" name="action" value="admin_programmes">
        <input class="form-control" type="search" name="recherche" placeholder="Rechercher un programme (nom ou description)" value="<?= escapeHtml($recherche) ?>">
        <button class="btn btn-lrec" type="submit" style="width:auto;">Rechercher</button>
        <?php if ($recherche !== ''): ?><a class="btn btn-light" style="width:auto;" href="index.php?action=admin_programmes">Effacer</a><?php endif; ?>
    </form>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr><th>Nom</th><th>Lieu</th><th>Début</th><th>Fin</th><th>Statut</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                <?php if (empty($programmes)): ?>
                    <tr><td colspan="6" class="text-center">Aucun programme trouvé.</td></tr>
                <?php endif; ?>
                <?php foreach ($programmes as $p): ?>
                    <tr>
                        <td><?= escapeHtml($p->getNom()) ?></td>
                        <td><?= escapeHtml($lieux[$p->getLieuxId()] ?? '') ?></td>
                        <td><?= date('d/m/Y', strtotime($p->getDateDeDebut())) ?></td>
                        <td><?= date('d/m/Y', strtotime($p->getDateDeFin())) ?></td>
                        <td><?= escapeHtml($statuts[$p->getStatusId()] ?? '') ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="index.php?action=admin_programme&amp;id=<?= $p->getId() ?>">Modifier</a>
                            <form class="d-inline" method="post" action="index.php?action=admin_programme_supprimer" onsubmit="return confirm('Supprimer ce programme ?');">
                                <input type="hidden" name="id" value="<?= $p->getId() ?>">
                                <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
