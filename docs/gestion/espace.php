<?php
require __DIR__ . '/commun.php';
exigerConnexion();
if ($_SESSION['Role'] === 'admin') {
    header('Location: administration.php');
    exit;
}
$id = (int)$_SESSION['ID_Utilisateur'];
// Message affiche une seule fois apres une redirection (voir plus bas).
$message = $_SESSION['message_espace'] ?? '';
unset($_SESSION['message_espace']);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_enfant'])) {
    $p = EnfantDAO::normaliser($_POST['prenom'] ?? '');
    $n = EnfantDAO::normaliser($_POST['nom'] ?? '');
    if ($p !== '' && $n !== '') {
        // L'enfant n'est cree qu'une fois : s'il existe deja pour ce parent, on le reutilise.
        if (EnfantDAO::ajouter($p, $n, $id)) {
            $message = 'Enfant ajouté.';
        } else {
            $message = 'Cet enfant est déjà dans votre liste : vous pouvez l’inscrire à une autre activité.';
        }
    } else $message = 'Remplissez le prénom et le nom.';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inscrire'])) {
    $enfant = (int)($_POST['enfant'] ?? 0);
    $activite = (int)($_POST['activite'] ?? 0);
    $enfants = EnfantDAO::chercherParUtilisateur($id);
    $ids = array_column($enfants, 'ID_Enfant');
    if (in_array($enfant, $ids)) {
        // Une inscription par activite, toujours liee au meme enfant (jamais de nouvel enfant ici).
        if (InscriptionDAO::inscrire($enfant, $activite, $id)) {
            $message = 'Inscription enregistrée.';
        } else {
            $existante = InscriptionDAO::chercherParEnfantEtActivite($enfant, $activite);
            if ($existante && ($existante['Statut'] ?? '') === 'annulée') {
                $message = 'Cette inscription a été annulée : utilisez « Réinscrire » dans Mes inscriptions.';
            } elseif ($existante) {
                $message = 'Cet enfant est déjà inscrit à cette activité.';
            } else {
                $message = 'Il n’y a plus de place ou l’activité sélectionnée est invalide.';
            }
        }
    } else $message = 'Enfant invalide.';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['annuler_inscription'])) {
    if (InscriptionDAO::annulerParParent((int)$_POST['id_inscription'], $id)) $message = 'Inscription annulée.';
    else $message = 'Impossible d’annuler cette inscription.';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reinscrire'])) {
    if (InscriptionDAO::reinscrireParParent((int)$_POST['id_inscription'], $id)) $message = 'Inscription enregistrée.';
    else $message = 'Impossible de réinscrire cet enfant.';
}
// Post/Redirect/Get : apres un envoi, on recharge la page en GET. Ainsi F5 ou un double clic
// ne renvoie pas le formulaire une seconde fois.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['message_espace'] = $message;
    header('Location: espace.php');
    exit;
}
$enfants = EnfantDAO::chercherParUtilisateur($id);
$activites = ActiviteDAO::chercherToutes();
$inscriptions = InscriptionDAO::activitesEnfant($id);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Mon espace LREC</title>
    <link rel="stylesheet" href="../styles/style_gestion.css">
</head>
<body>
<main class="gestion">
    <div class="barre">
        <div>
            <h1>Bonjour <?= h($_SESSION['Prenom']) ?> !</h1>
            <p class="texte">Votre espace</p>
        </div>
        <a class="btn btn-rose" href="deconnexion.php">Se déconnecter</a>
    </div>
    <?php if ($message): ?><div class="message-succes"><?= h($message) ?></div><?php endif; ?>

    <section class="bloc">
        <h2>Mes informations</h2>
        <p class="texte"><strong>Prénom :</strong> <?= h($_SESSION['Prenom']) ?> &nbsp; <strong>Nom :</strong> <?= h($_SESSION['Nom']) ?></p>
        <p class="texte"><strong>Courriel :</strong> <?= h($_SESSION['Email'] ?? '') ?> &nbsp; <strong>Téléphone :</strong> <?= h($_SESSION['Telephone'] ?? '') ?> &nbsp; <strong>Rôle :</strong> <?= h($_SESSION['Role'] ?? 'utilisateur') ?></p>
    </section>

    <section class="bloc">
        <h2>Mes enfants</h2>
        <?php if (!$enfants): ?><p class="texte">Aucun enfant ajouté.</p><?php else: ?><ul><?php foreach ($enfants as $e): ?><li><?= h($e['Prenom'] . ' ' . $e['Nom']) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <h2>Ajouter un enfant</h2>
        <form method="post" class="form-ligne">
            <label>Prénom :</label><input type="text" name="prenom" placeholder="Prénom" required>
            <label>Nom :</label><input type="text" name="nom" placeholder="Nom" required>
            <button class="btn btn-vert" name="ajouter_enfant">Ajouter</button>
        </form>
    </section>

    <section class="bloc">
        <h2>Activités offertes</h2>
        <?php if (!$activites): ?><p class="texte">Aucune activité n'est disponible pour le moment.</p><?php else: ?>
        <table>
            <colgroup><col style="width:16%"><col style="width:24%"><col style="width:18%"><col style="width:12%"><col style="width:16%"><col style="width:14%"></colgroup>
            <thead><tr><th>Activité</th><th>Lieu</th><th>Dates</th><th class="centre">Fréquence</th><th class="centre">Places</th><th class="centre">Statut</th></tr></thead>
            <tbody>
            <?php foreach ($activites as $a): ?><tr>
                <td><strong><?= h($a['Nom_Activite']) ?></strong></td>
                <td><?= h($a['Lieu']) ?></td>
                <td><?= h(dateAffichage($a['Date_Debut'])) ?> au <?= h(dateAffichage($a['Date_Fin'])) ?></td>
                <td class="centre"><?= h($a['Frequence']) ?></td>
                <td class="centre">Il reste <?= max(0, (int)$a['Places_Max'] - (int)($a['Nb_Inscrits'] ?? 0)) ?> places</td>
                <td class="centre"><?= badgeStatut($a['Statut']) ?></td>
            </tr><?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </section>

    <section class="bloc">
        <h2>Inscrire un enfant à une activité</h2>
        <?php if ($enfants && $activites): ?>
        <form method="post" class="form-ligne">
            <label>Enfant :</label><select name="enfant" required><?php foreach ($enfants as $e): ?><option value="<?= (int)$e['ID_Enfant'] ?>"><?= h($e['Prenom'] . ' ' . $e['Nom']) ?></option><?php endforeach; ?></select>
            <label>Activité :</label><select name="activite" required><?php foreach ($activites as $a): ?><option value="<?= (int)$a['ID_Activite'] ?>"><?= h($a['Nom_Activite']) ?></option><?php endforeach; ?></select>
            <button class="btn btn-vert" type="submit" name="inscrire" value="1">Inscrire</button>
        </form>
        <?php else: ?><p class="texte">Ajoutez un enfant et attendez que les activités soient ajoutées par l'administrateur.</p><?php endif; ?>
    </section>

    <section class="bloc">
        <h2>Mes inscriptions</h2>
        <?php if (!$inscriptions): ?><p class="texte">Aucune inscription pour le moment.</p><?php else: ?>
        <table>
            <colgroup><col style="width:18%"><col style="width:18%"><col style="width:14%"><col style="width:12%"><col style="width:12%"><col style="width:26%"></colgroup>
            <thead><tr><th>Enfant</th><th>Activité</th><th class="centre">Fréquence</th><th class="centre">Inscrit le</th><th class="centre">Statut</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($inscriptions as $i): ?><tr>
                <td><strong><?= h($i['EnfantPrenom'] . ' ' . $i['EnfantNom']) ?></strong></td>
                <td><?= h($i['Nom_Activite']) ?></td>
                <td class="centre"><?= h($i['Frequence']) ?></td>
                <td class="centre"><?= h(dateAffichage($i['Date_Inscription'])) ?></td>
                <td class="centre"><?= badgeStatut($i['Statut']) ?></td>
                <td><?php if (($i['Statut'] ?? '') === 'annulée'): ?>
                    <form method="post"><input type="hidden" name="id_inscription" value="<?= (int)$i['ID_Inscription'] ?>"><button class="btn btn-jaune btn-petit" name="reinscrire">Réinscrire</button></form>
                <?php else: ?>
                    <form method="post"><input type="hidden" name="id_inscription" value="<?= (int)$i['ID_Inscription'] ?>"><button class="btn btn-rose btn-petit" name="annuler_inscription" data-confirm="Annuler cette inscription ?">Annuler mon inscription</button></form>
                <?php endif; ?></td>
            </tr><?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </section>
    <div class="actions-droite"><a class="btn btn-pink" href="../index.php">Retour au site</a></div>
</main>
<?php require __DIR__ . '/../partiels/cookies.php'; ?>
</body>
</html>
