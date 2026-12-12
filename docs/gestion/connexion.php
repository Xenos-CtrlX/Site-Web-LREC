<?php
require __DIR__ . '/commun.php';
if (!empty($_SESSION['ID_Utilisateur'])) {
    header('Location: ' . (!empty($_SESSION['inscription_en_attente']) ? '../index.php?action=inscription_finaliser' : 'espace.php'));
    exit;
}
$erreur = '';
$rememberEmail = $_COOKIE['lrec_email'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $utilisateur = null;
    try {
        $utilisateur = UtilisateurDAO::chercherParEmail($email);
    } catch (Throwable $e) {
        error_log('Connexion LREC : ' . $e->getMessage());
        $erreur = 'Connexion impossible : ' . ConnexionBD::expliquer($e);
    }
    if ($erreur !== '') {
        // On reste sur la page pour afficher le problème.
    } elseif ($utilisateur && password_verify($motDePasse, $utilisateur['Mot_De_Passe'])) {
        if (($utilisateur['Statut'] ?? 'actif') === 'inactif') {
            $erreur = 'Ce compte a été désactivé. Contactez le Centre LREC.';
        } else {
            session_regenerate_id(true);
        $_SESSION['ID_Utilisateur'] = (int)$utilisateur['ID_Utilisateur'];
        $_SESSION['Prenom'] = $utilisateur['Prenom'];
        $_SESSION['Nom'] = $utilisateur['Nom'];
        $_SESSION['Email'] = $utilisateur['Email'];
        $_SESSION['Telephone'] = $utilisateur['Telephone'] ?? '';
        $_SESSION['Role'] = $utilisateur['Role'];
        if (!empty($_POST['souvenir'])) setcookie('lrec_email', $email, time() + 60 * 60 * 24 * 30, '/', '', false, true);
        else setcookie('lrec_email', '', time() - 3600, '/');
            // Inscription envoyée hors connexion : on la sauvegarde maintenant dans le compte.
            header('Location: ' . (!empty($_SESSION['inscription_en_attente']) ? '../index.php?action=inscription_finaliser' : 'espace.php'));
            exit;
        }
    } else {
        header('Location: ../index.php?connexion=erreur');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Connexion LREC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../styles/style_gestion.css">
</head>

<body>
    <div class="gestion" style="max-width:520px">
        <h1>Connexion</h1>
        <p>Accédez à votre espace Centre LREC.</p>
        <?php if (isset($_GET['cree'])): ?><div class="alert alert-success">Compte créé. Vous pouvez vous connecter.</div><?php endif; ?>
        <?php if ($erreur): ?><div class="alert alert-danger"><?= h($erreur) ?></div><?php endif; ?>
        <?php if (!empty($_SESSION['inscription_en_attente'])): $ia = $_SESSION['inscription_en_attente']; ?><div class="alert alert-info">Connectez-vous pour sauvegarder l’inscription de <strong><?= h($ia['prenom_enfant'] . ' ' . $ia['nom_enfant']) ?></strong> (<?= h($ia['programme_nom']) ?>).</div><?php endif; ?>
        <form method="post" class="form-champs">
            <div class="champ">
                <label class="form-label" for="email">Courriel</label>
                <input class="form-control" type="email" id="email" name="email" required value="<?= h($rememberEmail) ?>">
            </div>
            <div class="champ">
                <label class="form-label" for="mot_de_passe">Mot de passe</label>
                <input class="form-control" type="password" id="mot_de_passe" name="mot_de_passe" required>
            </div>
            <div class="champ">
                <div class="form-check m-0">
                    <input class="form-check-input" type="checkbox" name="souvenir" id="souvenir" <?= $rememberEmail ? 'checked' : '' ?>>
                    <label class="form-check-label" for="souvenir">Se souvenir de mon courriel</label>
                </div>
            </div>
            <button class="btn-envoyer">Se connecter</button>
        </form>
        <hr>
        <p>Vous n'avez pas de compte ? <a href="gestion-creer_compte.php">Créer un compte</a></p>
        <p class="petit">Le site mémorise uniquement le courriel, jamais le mot de passe.</p>
        <a class="btn-retour-lrec btn-pink" href="../index.php">← Retour au site</a>
    </div>
<?php require __DIR__ . '/../partiels/cookies.php'; ?>
</body>

</html>
