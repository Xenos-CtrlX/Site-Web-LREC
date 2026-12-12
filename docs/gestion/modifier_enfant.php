<?php
require __DIR__ . '/commun.php';
exigerAdmin();
$id = (int)($_GET['id'] ?? 0);
$enfants = EnfantDAO::chercherTous();
$enfant = null;
foreach ($enfants as $e) {
    if ((int)$e['ID_Enfant'] === $id) {
        $enfant = $e;
        break;
    }
}
if (!$enfant) {
    header('Location: administration.php?section=enfants');
    exit;
}
$utilisateurs = UtilisateurDAO::chercherTous();
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $parent = (int)($_POST['parent'] ?? 0);
    if ($prenom === '' || $nom === '' || $parent <= 0) {
        $erreur = 'Remplissez le prénom, le nom et choisissez un parent.';
    } else {
        try {
            EnfantDAO::modifierAvecParent($id, $prenom, $nom, $parent);
            header('Location: administration.php?section=enfants&modifie=1');
            exit;
        } catch (PDOException $e) {
            // 23000 : la cle unique uq_enfant_parent refuse un deuxieme enfant identique chez ce parent.
            if ($e->getCode() !== '23000') throw $e;
            $erreur = 'Ce parent a déjà un enfant avec ce prénom et ce nom.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Modifier un enfant — LREC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../styles/style_gestion.css">
</head>
<body ontouchstart="">
    <main class="gestion page-modification">
        <div class="barre">
            <div>
                <h1>Modifier un enfant</h1>
                <p class="texte"><?= h($enfant['Prenom'] . ' ' . $enfant['Nom']) ?></p>
            </div>
        </div>

        <?php if ($erreur !== ''): ?>
            <div class="message-erreur"><?= h($erreur) ?></div>
        <?php endif; ?>

        <div class="bloc">
            <form method="post" class="form-modification">
                <div class="champ">
                    <label for="prenom">Prénom :</label>
                    <input id="prenom" type="text" name="prenom" value="<?= h($enfant['Prenom']) ?>" required>
                </div>
                <div class="champ">
                    <label for="nom">Nom :</label>
                    <input id="nom" type="text" name="nom" value="<?= h($enfant['Nom']) ?>" required>
                </div>
                <div class="champ">
                    <label for="parent">Parent :</label>
                    <select id="parent" name="parent" required>
                        <?php foreach ($utilisateurs as $u): ?>
                            <option value="<?= (int)$u['ID_Utilisateur'] ?>" <?= (int)$u['ID_Utilisateur'] === (int)$enfant['ID_Utilisateur'] ? 'selected' : '' ?>>
                                <?= h($u['Prenom'] . ' ' . $u['Nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="actions-bas">
                    <button class="btn btn-vert" type="submit">Enregistrer</button>
                    <a class="btn btn-bleu" href="administration.php?section=enfants">Annuler</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
