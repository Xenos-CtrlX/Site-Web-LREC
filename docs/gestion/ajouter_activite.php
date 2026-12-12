<?php
require __DIR__ . '/commun.php';
exigerAdmin();
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $places = max(1, (int)($_POST['places_max'] ?? 20));
    $frequence = trim($_POST['frequence'] ?? '');
    if ($nom === '' || $frequence === '') {
        $erreur = 'Remplissez le nom et la fréquence de l’activité.';
    } else {
        ActiviteDAO::ajouter($nom, trim($_POST['lieu'] ?? ''), $_POST['statut'] ?? 'actif', $_POST['date_debut'] ?: null, $_POST['date_fin'] ?: null, $_POST['heure'] ?: null, $places, $frequence);
        header('Location: administration.php?section=activites&ajoute=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Ajouter une activité — LREC</title>
    <link rel="stylesheet" href="../styles/style_gestion.css">
</head>
<body>
<main class="gestion">
    <div class="barre">
        <div>
            <h1>Ajouter une activité</h1>
            <p class="texte">Nouvelle activité</p>
        </div>
    </div>
    <?php if ($erreur): ?><div class="message-erreur"><?= h($erreur) ?></div><?php endif; ?>
    <form method="post" class="bloc"><div class="fm3">
        <div class="fld"><label for="nom">Nom de l'activité :</label><input id="nom" name="nom" required></div>
            <div class="fld"><label for="lieu">Lieu :</label>
                <select id="lieu" name="lieu">
                    <?php foreach (LIEUX as $lieu): ?><option value="<?= $lieu ?>"><?= $lieu ?></option><?php endforeach; ?>
                </select>
            </div>
        <div class="fld"><label for="statut">Statut :</label>
                <select id="statut" name="statut">
                    <?php foreach (STATUTS_ACTIVITE as $s): ?><option value="<?= $s ?>"><?= ucfirst($s) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="fld"><label for="date_debut">Date de début :</label><input id="date_debut" type="date" name="date_debut"></div>
        <div class="fld"><label for="date_fin">Date de fin :</label><input id="date_fin" type="date" name="date_fin"></div>
            <div class="fld"><label for="heure">Heure :</label><input id="heure" type="time" name="heure" value="<?= h('') ?>"></div>
        <div class="fld"><label for="places_max">Nombre de places maximum :</label><input id="places_max" type="number" min="1" name="places_max" value="20"></div>
        <div class="fld"><label for="frequence">Fréquence :</label>
            <input id="frequence" type="text" name="frequence" maxlength="50" placeholder="Ex. : 2 fois par semaine" required>
        </div>
        </div>
        <div class="actions-bas">
            <button class="btn btn-vert" type="submit">Ajouter</button>
            <a class="btn btn-bleu" href="administration.php?section=activites">Annuler</a>
        </div>
    </form>
</main>
<?php require __DIR__ . '/../partiels/cookies.php'; ?>
</body>
</html>
