<?php
require __DIR__ . '/commun.php';
exigerAdmin();
$id = (int)($_GET['id'] ?? 0);
$utilisateur = UtilisateurDAO::chercherParId($id);
if (!$utilisateur) {
    header('Location: administration.php?section=utilisateurs');
    exit;
}
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $role = $_POST['role'] ?? 'utilisateur';
    $statut = $_POST['statut'] ?? 'actif';
    if ($prenom === '' || $nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !telephoneValide($telephone)) {
        $erreur = 'Remplissez le prénom, le nom et un courriel valide.';
    } elseif (!in_array($role, ['utilisateur', 'admin'], true) || !in_array($statut, STATUTS_UTILISATEUR, true)) {
        $erreur = 'Rôle ou statut invalide.';
    } else {
        try {
            UtilisateurDAO::modifier($id, $prenom, $nom, $email, $role, $statut, $telephone);
            header('Location: administration.php?section=utilisateurs&modifie=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;
            $erreur = 'Ce courriel est déjà utilisé.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Modifier un utilisateur — LREC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../styles/style_gestion.css">
</head>
<body ontouchstart="">
    <main class="gestion page-modification">
        <div class="barre">
            <div>
                <h1>Modifier un utilisateur</h1>
                <p class="texte"><?= h($utilisateur['Prenom'] . ' ' . $utilisateur['Nom']) ?></p>
            </div>
        </div>

        <?php if ($erreur !== ''): ?>
            <div class="message-erreur"><?= h($erreur) ?></div>
        <?php endif; ?>

        <div class="bloc">
            <form method="post" class="form-modification">
                <div class="champ">
                    <label for="prenom">Prénom :</label>
                    <input id="prenom" type="text" name="prenom" value="<?= h($utilisateur['Prenom']) ?>" required>
                </div>
                <div class="champ">
                    <label for="nom">Nom :</label>
                    <input id="nom" type="text" name="nom" value="<?= h($utilisateur['Nom']) ?>" required>
                </div>
                <div class="champ">
                    <label for="email">Courriel :</label>
                    <input id="email" type="email" name="email" value="<?= h($utilisateur['Email']) ?>" required>
                </div>
                <div class="champ">
                    <label for="telephone">Numéro de téléphone :</label>
                    <input id="telephone" type="tel" name="telephone" value="<?= h($utilisateur['Telephone'] ?? '') ?>" required>
                </div>
                <div class="champ">
                    <label for="role">Rôle :</label>
                    <select id="role" name="role">
                        <option value="utilisateur" <?= ($utilisateur['Role'] ?? '') === 'utilisateur' ? 'selected' : '' ?>>Utilisateur</option>
                        <option value="admin" <?= ($utilisateur['Role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>
                <div class="champ">
                    <label for="statut">Statut :</label>
                    <select id="statut" name="statut">
                        <option value="actif" <?= ($utilisateur['Statut'] ?? '') === 'actif' ? 'selected' : '' ?>>Actif</option>
                        <option value="inactif" <?= ($utilisateur['Statut'] ?? '') === 'inactif' ? 'selected' : '' ?>>Inactif</option>
                    </select>
                </div>
                <p class="petit">Compte créé le <?= h(dateAffichage($utilisateur['Date_Creation'] ?? '')) ?> — <?= badgeStatut($utilisateur['Statut'] ?? 'actif') ?></p>
                <p class="petit">Un compte inactif ne peut plus se connecter.</p>
                <div class="actions-bas">
                    <button class="btn btn-vert" type="submit">Enregistrer</button>
                    <a class="btn btn-bleu" href="administration.php?section=utilisateurs">Annuler</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
