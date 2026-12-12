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
    else {
        UtilisateurDAO::ajouter($prenom, $nom, $email, $mdp, 'utilisateur', $telephone);
        header('Location: connexion.php?cree=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Créer un compte LREC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../styles/style_Auth.css"></head>
<body><main class="auth">
<img src="../media/logo/logo.jpeg" alt="Logo Centre LREC" class="auth-logo">
<h1>Créer un compte</h1><p class="sous-titre">Créez votre compte pour inscrire vos enfants aux activités.</p>
<?php if ($erreur): ?><div class="alert alert-danger"><?= h($erreur) ?></div><?php endif; ?>
<form method="post">
<label class="form-label" for="prenom">Prénom</label><input class="form-control mb-3" id="prenom" name="prenom" required>
<label class="form-label" for="nom">Nom</label><input class="form-control mb-3" id="nom" name="nom" required>
<label class="form-label" for="email">Courriel</label><input class="form-control mb-3" type="email" id="email" name="email" required>
<label class="form-label" for="telephone">Numéro de téléphone</label><input class="form-control mb-3" type="tel" id="telephone" name="telephone" placeholder="514-555-1234 ou +33 6 12 34 56 78" required>
<label class="form-label" for="mot_de_passe">Mot de passe (8 caractères minimum)</label><input class="form-control mb-3" type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>
<button class="btn btn-lrec">Créer mon compte</button></form>
<p class="lien-bas">Vous avez déjà un compte ? <a href="connexion.php">Se connecter</a></p>
<a class="btn-retour-lrec btn-pink" href="../index.php">Retour au site</a></main><?php require __DIR__ . '/../partiels/cookies.php'; ?>
</body></html>
