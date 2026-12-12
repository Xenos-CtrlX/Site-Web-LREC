<?php
require __DIR__ . '/commun.php';
exigerAdmin();
$id = (int)($_GET['id'] ?? 0);
$activite = ActiviteDAO::chercherParId($id);
if (!$activite) {
    header('Location: administration.php?section=activites');
    exit;
}
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $places = max(1, (int)($_POST['places_max'] ?? 20));
    $frequence = trim($_POST['frequence'] ?? '');
    if ($nom === '' || $frequence === '') {
        $erreur = 'Remplissez le nom et la fréquence de l’activité.';
    } else {
        ActiviteDAO::modifier($id, $nom, trim($_POST['lieu'] ?? ''), $_POST['statut'] ?? 'actif', $_POST['date_debut'] ?: null, $_POST['date_fin'] ?: null, $_POST['heure'] ?: null, $places, $frequence);
        header('Location: administration.php?section=activites&modifie=1');
        exit;
    }
}
$nb = (int)($activite['Nb_Inscrits'] ?? 0);
$max = (int)($activite['Places_Max'] ?? 20);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Modifier une activité — LREC</title>
    <link rel="stylesheet" href="../styles/style_gestion.css">
</head>
<body>
<main class="gestion">
    <div class="barre">
        <div>
            <h1>Modifier une activité</h1>
            <p class="texte"><?= h($activite['Nom_Activite']) ?></p>
        </div>
    </div>
    <?php if ($erreur): ?><div class="message-erreur"><?= h($erreur) ?></div><?php endif; ?>
    <form method="post" class="bloc"><div class="fm3">
        <div class="fld"><label for="nom">Nom de l'activité :</label><input id="nom" name="nom" value="<?= h($activite['Nom_Activite']) ?>" required></div>
            <div class="fld"><label for="lieu">Lieu :</label>
                <select id="lieu" name="lieu">
                    <?php foreach (LIEUX as $lieu): ?><option value="<?= $lieu ?>" <?= $activite['Lieu'] === $lieu ? 'selected' : '' ?>><?= $lieu ?></option><?php endforeach; ?>
                </select>
            </div>
        <div class="fld"><label for="statut">Statut :</label>
                <select id="statut" name="statut">
                    <?php foreach (STATUTS_ACTIVITE as $s): ?><option value="<?= $s ?>" <?= $activite['Statut'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="fld"><label for="date_debut">Date de début :</label><input id="date_debut" type="date" name="date_debut" value="<?= h($activite['Date_Debut']) ?>"></div>
        <div class="fld"><label for="date_fin">Date de fin :</label><input id="date_fin" type="date" name="date_fin" value="<?= h($activite['Date_Fin']) ?>"></div>
            <div class="fld"><label for="heure">Heure :</label><input id="heure" type="time" name="heure" value="<?= h($activite['Heure'] ?? '') ?>"></div>
        <div class="fld"><label for="places_max">Nombre de places maximum :</label><input id="places_max" type="number" min="1" name="places_max" value="<?= $max ?>"></div>
        <div class="fld"><label for="frequence">Fréquence :</label>
            <input id="frequence" type="text" name="frequence" maxlength="50" value="<?= h($activite['Frequence']) ?>" placeholder="Ex. : 2 fois par semaine" required>
        </div>
        <p class="texte">Inscrits actuellement : <strong><?= $nb ?></strong></p>
        <p class="texte"><?= $nb ?> / <?= $max ?> places</p>
        <div class="barre-places <?= $nb >= $max ? 'complet' : '' ?>"><div style="width:<?= $max ? round($nb / $max * 100) : 0 ?>%"></div></div>
        </div>
        <div class="actions-bas">
            <button class="btn btn-vert" type="submit">Enregistrer</button>
            <a class="btn btn-bleu" href="administration.php?section=activites">Annuler</a>
        </div>
    </form>
</main>
<?php require __DIR__ . '/../partiels/cookies.php'; ?>
</body>
</html>
