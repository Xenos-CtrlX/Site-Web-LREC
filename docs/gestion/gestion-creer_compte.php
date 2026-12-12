<?php
require __DIR__ . '/commun.php';
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $mdp = $_POST['mot_de_passe'] ?? '';
    if ($prenom === '' || $nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !telephoneValide($telephone) || strlen($mdp) < 8) $erreur = 'Remplissez tous les champs. Entrez un numéro de téléphone valide et un mot de passe d’au moins 8 caractères.';
    elseif (UtilisateurDAO::chercherParEmail($email)) $erreur = 'Ce courriel est déjà utilisé.';
    if ($erreur === '') {
        UtilisateurDAO::ajouter($prenom, $nom, $email, $mdp, 'utilisateur', $telephone);
        if (!empty($_SESSION['inscription_en_attente'])) {
            // Inscription en attente : on connecte directement le nouveau compte pour la sauvegarder.
            $nouveau = UtilisateurDAO::chercherParEmail($email);
            if ($nouveau) {
                session_regenerate_id(true);
                $_SESSION['ID_Utilisateur'] = (int)$nouveau['ID_Utilisateur'];
                $_SESSION['Prenom'] = $nouveau['Prenom'];
                $_SESSION['Nom'] = $nouveau['Nom'];
                $_SESSION['Email'] = $nouveau['Email'];
                $_SESSION['Telephone'] = $nouveau['Telephone'] ?? '';
                $_SESSION['Role'] = $nouveau['Role'];
                header('Location: ../index.php?action=inscription_finaliser');
                exit;
            }
        }
        header('Location: connexion.php?cree=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Créer un compte LREC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../styles/style_Auth.css">
</head>

<body>
    <main class="auth" style="position:relative;"><a href="../index.php" class="auth-close" aria-label="Fermer" style="position:absolute;top:10px;right:14px;width:36px;height:36px;line-height:36px;text-align:center;border-radius:50%;background:#f0f0f0;color:#333;font-size:26px;text-decoration:none;">&times;</a>
        <img src="../media/logo/logo.jpeg" alt="Logo Centre LREC" class="auth-logo">
        <h1>Créer un compte</h1>
        <p class="sous-titre">Créez votre compte pour inscrire vos enfants aux activités.</p>
        <?php if ($erreur): ?><div class="alert alert-danger"><?= h($erreur) ?></div><?php endif; ?>
        <?php $ia = $_SESSION['inscription_en_attente'] ?? null; ?>
        <?php if ($ia): ?><div class="alert alert-info">Après la création du compte, l’inscription de <strong><?= h($ia['prenom_enfant'] . ' ' . $ia['nom_enfant']) ?></strong> (<?= h($ia['programme_nom']) ?>) sera sauvegardée automatiquement.</div><?php endif; ?>
        <form method="post" class="form-champs">
            <div class="champ"><label class="form-label" for="prenom">Prénom</label><input class="form-control" id="prenom" name="prenom" value="<?= h($_POST['prenom'] ?? '') ?>" required></div>
            <div class="champ"><label class="form-label" for="nom">Nom</label><input class="form-control" id="nom" name="nom" value="<?= h($_POST['nom'] ?? '') ?>" required></div>
            <div class="champ"><label class="form-label" for="email">Courriel</label><input class="form-control" type="email" id="email" name="email" value="<?= h($_POST['email'] ?? ($ia['courriel'] ?? '')) ?>" required></div>
            <div class="champ"><label class="form-label" for="telephone">Numéro de téléphone</label><input class="form-control" type="tel" id="telephone" name="telephone" value="<?= h($_POST['telephone'] ?? ($ia['telephone'] ?? '')) ?>" placeholder="514-555-1234 ou +33 6 12 34 56 78" required></div>
            <div class="champ"><label class="form-label" for="mot_de_passe">Mot de passe (8 caractères minimum)</label><input class="form-control" type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required></div>
            <button class="btn-envoyer">Créer mon compte</button>
        </form>
        <p class="lien-bas">Vous avez déjà un compte ? <a href="connexion.php">Se connecter</a></p>
        <a class="btn-retour-lrec btn-pink" href="../index.php">← Retour au site</a>
    </main>
<?php require __DIR__ . '/../partiels/cookies.php'; ?>
</body>

</html>