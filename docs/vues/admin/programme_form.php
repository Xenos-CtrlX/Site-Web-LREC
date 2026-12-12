<?php
/**
 * @var string $titre
 * @var ?Programme $programme
 * @var string[] $erreurs
 * @var array<int, string> $lieux
 * @var array<int, string> $statuts
 */
require_once __DIR__ . '/../../coeur/form_helpers.php';

$titre = $titre ?? 'Programme';
$programme = $programme ?? null;
$erreurs = $erreurs ?? [];
$lieux = $lieux ?? [];
$statuts = $statuts ?? [];
$p = $programme;
$valeurDate = static fn(?string $d): string => $d ? date('Y-m-d', (int) strtotime($d)) : '';
?>
<main class="container my-5" style="max-width: 720px;">
    <h1><?= escapeHtml($titre) ?></h1>

    <?php if ($erreurs): ?>
        <div class="alert alert-danger"><?= errorListHtml($erreurs) ?></div>
    <?php endif; ?>

    <form method="post" action="index.php?action=admin_programme" class="form-champs">
        <input type="hidden" name="id" value="<?= $p ? $p->getId() : 0 ?>">

        <div class="champ">
            <label for="nom">Nom</label>
            <input class="form-control" id="nom" name="nom" maxlength="50" required value="<?= escapeHtml($p ? $p->getNom() : '') ?>">
        </div>

        <div class="champ">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4" required><?= escapeHtml($p ? $p->getDescription() : '') ?></textarea>
        </div>

        <div class="row g-0">
            <div class="col-md-6 pe-md-2">
                <div class="champ">
                    <label for="lieux_id">Lieu</label>
                    <select class="form-select" id="lieux_id" name="lieux_id" required>
                        <?php foreach ($lieux as $id => $nomLieu): ?>
                            <option value="<?= $id ?>"<?= $p && $p->getLieuxId() === $id ? ' selected' : '' ?>><?= escapeHtml($nomLieu) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6 ps-md-2">
                <div class="champ">
                    <label for="status_id">Statut</label>
                    <select class="form-select" id="status_id" name="status_id" required>
                        <?php foreach ($statuts as $id => $nomStatut): ?>
                            <option value="<?= $id ?>"<?= $p && $p->getStatusId() === $id ? ' selected' : '' ?>><?= escapeHtml($nomStatut) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6 pe-md-2">
                <div class="champ">
                    <label for="date_de_debut">Date de début</label>
                    <input class="form-control" type="date" id="date_de_debut" name="date_de_debut" required value="<?= $valeurDate($p ? $p->getDateDeDebut() : null) ?>">
                </div>
            </div>
            <div class="col-md-6 ps-md-2">
                <div class="champ">
                    <label for="date_de_fin">Date de fin</label>
                    <input class="form-control" type="date" id="date_de_fin" name="date_de_fin" required value="<?= $valeurDate($p ? $p->getDateDeFin() : null) ?>">
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-3 align-items-center">
            <button class="btn-envoyer w-auto px-5" type="submit">Enregistrer</button>
            <a class="btn-retour-lrec" href="index.php?action=admin_programmes">Annuler</a>
        </div>
    </form>
</main>
