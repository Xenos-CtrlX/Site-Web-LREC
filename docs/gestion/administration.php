<?php
require __DIR__ . '/commun.php';
exigerAdmin();
$section = $_GET['section'] ?? 'activites';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';
        // Suppressions.
        if ($action === 'supprimer_activite') ActiviteDAO::supprimer((int)$_POST['id']);
        if ($action === 'supprimer_enfant') EnfantDAO::supprimer((int)$_POST['id']);
        if ($action === 'supprimer_utilisateur' && (int)$_POST['id'] !== (int)$_SESSION['ID_Utilisateur']) UtilisateurDAO::supprimer((int)$_POST['id']);
        if ($action === 'supprimer_inscription') InscriptionDAO::supprimer((int)$_POST['id']);
        // Horaires de la page « Horaires » (autant de lignes que nécessaire par programme)
        if ($action === 'ajouter_horaire') HoraireDAO::ajouter(HoraireDAO::nettoyer($_POST));
        if ($action === 'modifier_horaire') HoraireDAO::modifier((int)$_POST['id'], HoraireDAO::nettoyer($_POST));
        if ($action === 'supprimer_horaire') HoraireDAO::supprimer((int)$_POST['id']);
        // Ajouts : le role est toujours « utilisateur ».
        if ($action === 'ajouter_utilisateur') {
            $telephone = trim($_POST['telephone'] ?? '');
            if (!telephoneValide($telephone)) throw new InvalidArgumentException('Numéro de téléphone invalide.');
            UtilisateurDAO::ajouter(trim($_POST['prenom']), trim($_POST['nom']), trim($_POST['email']), $_POST['mot_de_passe'], 'utilisateur', $telephone);
        }
        if ($action === 'ajouter_enfant') {
            // Réutilise l'enfant s'il existe déjà pour ce parent (pas de doublon).
            if (!EnfantDAO::ajouter(trim($_POST['prenom']), trim($_POST['nom']), (int)$_POST['parent'])) {
                $message = 'Cet enfant existe déjà pour ce parent : aucun doublon créé.';
            }
        }
        // Changement de statut d'une inscription : confirmee <-> annulee, en attente -> confirmee.
        if ($action === 'changer_statut_inscription') {
            $ins = InscriptionDAO::chercherParId((int)$_POST['id']);
            if ($ins) {
                $nouveau = $ins['Statut'] === 'annulée' ? 'confirmée' : ($ins['Statut'] === 'confirmée' ? 'annulée' : 'confirmée');
                InscriptionDAO::changerStatut((int)$_POST['id'], $nouveau);
            }
        }
        // Le bouton Enregistrer sous le tableau Inscriptions confirme l'enregistrement.
        if ($action === 'enregistrer_inscriptions') $message = 'Modifications enregistrées.';
        if ($action !== '') $message = $message === '' ? 'Modification enregistrée.' : $message;
    } catch (Throwable $e) {
        $message = 'Erreur : ' . $e->getMessage();
    }
}
$utilisateurs = UtilisateurDAO::chercherTous();
$enfants = EnfantDAO::chercherTous();
$activites = ActiviteDAO::chercherToutes();
$inscriptions = InscriptionDAO::chercherToutes();
$programmesListe = [];
$horairesParProgramme = [];
if ($section === 'horaires') {
    $programmesListe = HoraireDAO::listeProgrammes();
    $horairesParProgramme = HoraireDAO::chercherTousParProgramme();
}

/** Champs d'une ligne d'horaire (formulaire d'ajout et de modification). */
function champsHoraire(?array $x, array $programmes): void
{
    $v = static fn(string $c): string => h($x[$c] ?? '');
    $hh = static fn(string $c): string => h(substr((string)($x[$c] ?? ''), 0, 5));
    ?>
    <select name="programme" aria-label="Programme" required><?php foreach ($programmes as $id => $nom): ?><option value="<?= $id ?>" <?= (int)($x['programmes_id'] ?? 0) === $id ? 'selected' : '' ?>><?= h($nom) ?></option><?php endforeach; ?></select>
    <input type="text" name="jour" maxlength="60" placeholder="Jour (ex. Lundi au jeudi)" aria-label="Jour" value="<?= $v('jour') ?>" required>
    <input type="time" name="heure_debut" aria-label="Heure de début" title="Heure de début (vide = À confirmer)" value="<?= $hh('heure_debut') ?>">
    <input type="time" name="heure_fin" aria-label="Heure de fin" title="Heure de fin" value="<?= $hh('heure_fin') ?>">
    <input type="text" name="activite" maxlength="120" placeholder="Activité" aria-label="Activité" value="<?= $v('activite') ?>" required>
    <input type="text" name="groupe_age" maxlength="60" placeholder="Groupe d'âge" aria-label="Groupe d'âge" value="<?= $v('groupe_age') ?>">
    <input type="number" name="ordre" min="0" max="999" placeholder="Ordre" aria-label="Ordre d'affichage" title="Ordre d'affichage dans le tableau" value="<?= $v('ordre') ?>">
    <?php
}

// Recherche d'un utilisateur : les résultats détaillent son compte, ses enfants et leurs inscriptions.
$rechercheParent = trim($_GET['recherche_parent'] ?? '');
$utilisateursTrouves = [];
if ($rechercheParent !== '') {
    $contientParent = static function ($valeur) use ($rechercheParent) {
        return stripos((string)$valeur, $rechercheParent) !== false;
    };
    foreach ($utilisateurs as $u) {
        if ($contientParent($u['Prenom'].' '.$u['Nom'])
            || $contientParent($u['Nom'].' '.$u['Prenom'])
            || $contientParent($u['Email'])
            || $contientParent($u['Telephone'] ?? '')
            || $contientParent($u['ID_Utilisateur'])) {
            $utilisateursTrouves[] = $u;
        }
    }
}

// Enfants de chaque utilisateur (pour la colonne Enfants).
$enfantsParUtilisateur = [];
foreach ($enfants as $e) $enfantsParUtilisateur[(int)$e['ID_Utilisateur']][] = $e;
// Activites de chaque enfant (pour la colonne Activite du tableau Enfants).
$activitesParEnfant = [];
foreach ($inscriptions as $i) {
    if (($i['Statut'] ?? '') !== 'annulée') $activitesParEnfant[(int)$i['ID_Enfant']][] = $i['Nom_Activite'];
}

// Recherche d'un utilisateur par prenom ou nom.
$rechercheUtilisateur = trim($_GET['recherche_utilisateur'] ?? '');
if ($rechercheUtilisateur !== '') {
    $utilisateurs = array_values(array_filter($utilisateurs, static function ($u) use ($rechercheUtilisateur) {
        $nomComplet = trim(($u['Prenom'] ?? '') . ' ' . ($u['Nom'] ?? ''));
        $nomInverse = trim(($u['Nom'] ?? '') . ' ' . ($u['Prenom'] ?? ''));
        return stripos($nomComplet, $rechercheUtilisateur) !== false
            || stripos($nomInverse, $rechercheUtilisateur) !== false
            || stripos($u['Prenom'] ?? '', $rechercheUtilisateur) !== false
            || stripos($u['Nom'] ?? '', $rechercheUtilisateur) !== false;
    }));
}

// Recherche d'une activite par nom.
$rechercheActivite = trim($_GET['recherche_activite'] ?? '');
if ($rechercheActivite !== '') {
    $activites = array_values(array_filter($activites, static function ($a) use ($rechercheActivite) {
        return stripos($a['Nom_Activite'] ?? '', $rechercheActivite) !== false;
    }));
}

// Filtre des enfants par activite.
$filtreActivite = (int)($_GET['filtre_activite'] ?? 0);
if ($filtreActivite > 0) {
    $idsEnfantsFiltres = [];
    foreach ($inscriptions as $i) {
        if ((int)$i['ID_Activite'] === $filtreActivite) $idsEnfantsFiltres[] = (int)$i['ID_Enfant'];
    }
    $enfants = array_values(array_filter($enfants, static function ($e) use ($idsEnfantsFiltres) {
        return in_array((int)$e['ID_Enfant'], $idsEnfantsFiltres, true);
    }));
}

// Filtre des inscriptions par statut.
$filtreStatut = $_GET['filtre_statut'] ?? '';
if ($filtreStatut !== '' && in_array($filtreStatut, STATUTS_INSCRIPTION, true)) {
    $inscriptions = array_values(array_filter($inscriptions, static function ($i) use ($filtreStatut) {
        return ($i['Statut'] ?? '') === $filtreStatut;
    }));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Administration LREC</title>
    <link rel="stylesheet" href="../styles/style_gestion.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" defer></script>
</head>
<body>
<main class="gestion">
    <div class="barre">
        <div>
            <h1>Administration</h1>
            <p class="texte">Connecté : <?= h($_SESSION['Prenom'] . ' ' . $_SESSION['Nom']) ?></p>
        </div>
        <a class="btn btn-rose" href="deconnexion.php">Se déconnecter</a>
    </div>
    <?php if ($message): ?><div class="message-succes"><?= h($message) ?></div><?php endif; ?>
    <nav class="onglets"><?php foreach (['recherche' => 'Recherche', 'activites' => 'Activités', 'utilisateurs' => 'Utilisateurs', 'enfants' => 'Enfants', 'horaires' => 'Horaires', 'inscriptions' => 'Inscriptions'] as $k => $v): ?><a href="?section=<?= $k ?>" class="<?= $section === $k ? 'actif' : '' ?>"><?= h($v) ?></a><?php endforeach; ?></nav>

    <?php if ($section === 'recherche'): ?>
        <section class="bloc">
            <h2>Rechercher un utilisateur</h2>
            <p class="texte">Entrez le nom, le prénom, le courriel, le téléphone ou le numéro du compte pour afficher les informations du parent, ses enfants et leurs inscriptions.</p>
            <form method="get" class="actions recherche">
                <input type="hidden" name="section" value="recherche">
                <input type="search" name="recherche_parent" value="<?= h($rechercheParent) ?>" placeholder="Nom, courriel, téléphone ou numéro du compte..." required>
                <button class="btn btn-bleu" type="submit">Rechercher</button>
                <a class="btn btn-rose" href="administration.php?section=recherche">Effacer</a>
            </form>
        </section>
        <?php if ($rechercheParent !== ''): ?>
            <?php if (!$utilisateursTrouves): ?>
                <section class="bloc"><p class="texte">Aucun utilisateur trouvé.</p></section>
            <?php else: ?>
                <?php foreach ($utilisateursTrouves as $parent): ?>
                    <?php
                    $enfantsDuParent = array_values(array_filter($enfants, static function ($e) use ($parent) {
                        return (int)$e['ID_Utilisateur'] === (int)$parent['ID_Utilisateur'];
                    }));
                    $idsEnfantsDuParent = array_map(static function ($e) { return (int)$e['ID_Enfant']; }, $enfantsDuParent);
                    $inscriptionsDuParent = array_values(array_filter($inscriptions, static function ($i) use ($idsEnfantsDuParent) {
                        return in_array((int)$i['ID_Enfant'], $idsEnfantsDuParent, true);
                    }));
                    ?>
                    <div class="recherche-pdf" id="recherche-pdf-<?= (int)$parent['ID_Utilisateur'] ?>">
                        <section class="bloc bloc-informations-parent">
                            <h2>Informations de l'utilisateur</h2>
                            <div class="informations-parent">
                                <p><strong>Numéro du compte :</strong> <?= (int)$parent['ID_Utilisateur'] ?></p>
                                <p><strong>Prénom :</strong> <?= h($parent['Prenom']) ?></p>
                                <p><strong>Nom :</strong> <?= h($parent['Nom']) ?></p>
                                <p><strong>Courriel :</strong> <?= h($parent['Email']) ?></p>
                                <p><strong>Téléphone :</strong> <?= h($parent['Telephone'] ?? 'Non renseigné') ?></p>
                                <p><strong>Rôle :</strong> <?= h($parent['Role']) ?></p>
                                <p><strong>Statut du compte :</strong> <?= h($parent['Statut']) ?></p>
                                <p><strong>Date de création :</strong> <?= h(dateAffichage($parent['Date_Creation'])) ?></p>
                            </div>
                        </section>
                        <section class="bloc">
                            <h2>Enfants (<?= count($enfantsDuParent) ?>)</h2>
                            <?php if (!$enfantsDuParent): ?><p class="texte">Aucun enfant associé à cet utilisateur.</p><?php else: ?>
                                <div class="table-responsive"><table>
                                    <thead><tr><th>Numéro</th><th>Prénom</th><th>Nom</th><th>Date de naissance</th></tr></thead>
                                    <tbody><?php foreach ($enfantsDuParent as $enfant): ?>
                                        <tr><td><?= (int)$enfant['ID_Enfant'] ?></td><td><?= h($enfant['Prenom']) ?></td><td><?= h($enfant['Nom']) ?></td><td><?= h(!empty($enfant['Date_Naissance']) ? dateAffichage($enfant['Date_Naissance']) : 'Non renseignée') ?></td></tr>
                                    <?php endforeach; ?></tbody>
                                </table></div>
                            <?php endif; ?>
                        </section>
                        <section class="bloc">
                            <h2>Inscriptions des enfants (<?= count($inscriptionsDuParent) ?>)</h2>
                            <?php if (!$inscriptionsDuParent): ?><p class="texte">Aucune inscription pour les enfants de cet utilisateur.</p><?php else: ?>
                                <div class="table-responsive"><table>
                                    <thead><tr><th>N° inscription</th><th>Enfant</th><th>Activité</th><th>Lieu</th><th>Dates de l’activité</th><th>Heure</th><th>Fréquence</th><th>Date d’inscription</th><th>Statut</th></tr></thead>
                                    <tbody><?php foreach ($inscriptionsDuParent as $inscription): ?>
                                        <tr><td><?= (int)$inscription['ID_Inscription'] ?></td><td><?= h($inscription['EnfantPrenom'].' '.$inscription['EnfantNom']) ?></td><td><?= h($inscription['Nom_Activite']) ?></td><td><?= h($inscription['Lieu'] ?? 'Non renseigné') ?></td><td><?= h(dateAffichage($inscription['Date_Debut']).' au '.dateAffichage($inscription['Date_Fin'])) ?></td><td><?= h(heureAffichage($inscription['Heure'] ?? null)) ?></td><td><?= h($inscription['Frequence'] ?? '') ?></td><td><?= h(dateAffichage($inscription['Date_Inscription'])) ?></td><td><?= badgeStatut($inscription['Statut']) ?></td></tr>
                                    <?php endforeach; ?></tbody>
                                </table></div>
                            <?php endif; ?>
                        </section>
                    </div>
                    <div class="actions-droite actions-pdf">
                        <button class="btn btn-vert" type="button" data-pdf-element="recherche-pdf-<?= (int)$parent['ID_Utilisateur'] ?>" data-pdf-filename="dossier-utilisateur-<?= (int)$parent['ID_Utilisateur'] ?>.pdf">Télécharger les informations en PDF</button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>

    <?php elseif ($section === 'activites'): ?>
        <section class="bloc">
            <h2>Rechercher une activité</h2>
            <form method="get" class="actions recherche">
                <input type="hidden" name="section" value="activites">
                <input type="search" name="recherche_activite" value="<?= h($rechercheActivite) ?>" placeholder="Rechercher par nom...">
                <button class="btn btn-bleu" type="submit">Rechercher</button>
                <a class="btn btn-rose" href="administration.php?section=activites">Effacer</a>
            </form>
        </section>
        <section class="bloc">
            <h2>Activités (<?= count($activites) ?>)</h2>
            <div class="actions-droite"><a class="btn btn-vert" href="ajouter_activite.php">Ajouter une activité</a></div>
            <div class="table-responsive table-activites-responsive">
            <table class="table-activites">
                <colgroup><col style="width:16%"><col style="width:22%"><col style="width:18%"><col style="width:11%"><col style="width:11%"><col style="width:8%"><col style="width:14%"></colgroup>
                <thead><tr><th>Activité</th><th>Lieu</th><th>Dates</th><th>Fréquence</th><th class="centre">Nombre d'inscription</th><th class="centre">Statut</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($activites as $a): ?><tr>
                    <td><strong><?= h($a['Nom_Activite']) ?></strong></td>
                    <td><?= h($a['Lieu']) ?></td>
                    <td><?= h(dateAffichage($a['Date_Debut'])) ?> au <?= h(dateAffichage($a['Date_Fin'])) ?></td>
                    <td><?= h($a['Frequence']) ?></td>
                    <td class="centre"><?= (int)($a['Nb_Inscrits'] ?? 0) ?> / <?= (int)$a['Places_Max'] ?></td>
                    <td class="centre"><?= badgeStatut($a['Statut']) ?></td>
                    <td><div class="actions">
                        <a class="btn btn-vert btn-petit" href="modifier_activite.php?id=<?= (int)$a['ID_Activite'] ?>">Modifier</a>
                        <form method="post"><input type="hidden" name="id" value="<?= (int)$a['ID_Activite'] ?>"><button class="btn btn-rose btn-petit" name="action" value="supprimer_activite" data-confirm="Supprimer cette activité ?">Supprimer</button></form>
                    </div></td>
                </tr><?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <div class="actions-droite">
                <a class="btn btn-pink" href="../index.php">Retour au site</a>
            </div>
        </section>

    <?php elseif ($section === 'utilisateurs'): ?>
        <section class="bloc">
            <h2>Ajouter un utilisateur</h2>
            <form method="post" class="form-utilisateur">
                <input type="hidden" name="action" value="ajouter_utilisateur">
                <div class="champ-utilisateur">
                    <label for="nouveau-prenom">Prénom :</label>
                    <input id="nouveau-prenom" type="text" name="prenom" placeholder="Prénom" required>
                </div>
                <div class="champ-utilisateur">
                    <label for="nouveau-nom">Nom :</label>
                    <input id="nouveau-nom" type="text" name="nom" placeholder="Nom" required>
                </div>
                <div class="champ-utilisateur">
                    <label for="nouveau-email">Courriel :</label>
                    <input id="nouveau-email" type="email" name="email" placeholder="Courriel" required>
                </div>
                <div class="champ-utilisateur">
                    <label for="nouveau-telephone">Numéro de téléphone :</label>
                    <input id="nouveau-telephone" type="tel" name="telephone" placeholder="514-555-1234" required>
                </div>
                <div class="champ-utilisateur">
                    <label for="nouveau-mot-de-passe">Mot de passe :</label>
                    <input id="nouveau-mot-de-passe" type="password" name="mot_de_passe" placeholder="Mot de passe" minlength="8" required>
                </div>
                <div class="form-utilisateur-actions">
                    <button class="btn btn-vert" type="submit">Ajouter</button>
                </div>
            </form>
        </section>
        <section class="bloc">
            <h2>Rechercher un utilisateur</h2>
            <form method="get" class="actions recherche">
                <input type="hidden" name="section" value="utilisateurs">
                <input type="search" name="recherche_utilisateur" value="<?= h($rechercheUtilisateur) ?>" placeholder="Rechercher par prénom ou nom...">
                <button class="btn btn-bleu" type="submit">Rechercher</button>
                <a class="btn btn-rose" href="administration.php?section=utilisateurs">Effacer</a>
            </form>
        </section>
        <section class="bloc">
            <h2>Utilisateurs (<?= count($utilisateurs) ?>)</h2>
            <table>
                <colgroup><col style="width:14%"><col style="width:15%"><col style="width:12%"><col style="width:8%"><col style="width:19%"><col style="width:8%"><col style="width:11%"><col style="width:13%"></colgroup>
                <thead><tr><th>Nom</th><th>Courriel</th><th>Téléphone</th><th class="centre">Rôle</th><th>Enfants</th><th class="centre">Statut</th><th class="centre">Compte créé le</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($utilisateurs as $u): ?><tr>
                    <td><strong><?= h($u['Prenom'] . ' ' . $u['Nom']) ?></strong></td>
                    <td><?= h($u['Email']) ?></td>
                    <td><?= h($u['Telephone'] ?? '') ?></td>
                    <td class="centre"><?= h($u['Role']) ?></td>
                    <td><?php $enf = $enfantsParUtilisateur[(int)$u['ID_Utilisateur']] ?? []; ?><?= $enf ? h(implode(', ', array_map(static function ($e) { return $e['Prenom'] . ' ' . $e['Nom']; }, $enf))) : '—' ?></td>
                    <td class="centre"><?= badgeStatut($u['Statut']) ?></td>
                    <td class="centre"><?= h(dateAffichage($u['Date_Creation'])) ?></td>
                    <td><div class="actions">
                        <a class="btn btn-vert btn-petit" href="modifier_utilisateur.php?id=<?= (int)$u['ID_Utilisateur'] ?>">Modifier</a>
                        <form method="post"><input type="hidden" name="id" value="<?= (int)$u['ID_Utilisateur'] ?>"><button class="btn btn-rose btn-petit" name="action" value="supprimer_utilisateur" data-confirm="Supprimer cet utilisateur et ses enfants ?">Supprimer</button></form>
                    </div></td>
                </tr><?php endforeach; ?>
                </tbody>
            </table>
            <div class="actions-droite">
                <a class="btn btn-pink" href="../index.php">Retour au site</a>
            </div>
        </section>

    <?php elseif ($section === 'enfants'): ?>
        <section class="bloc">
            <h2>Ajouter un enfant</h2>
            <form method="post" class="form-ligne">
                <input type="hidden" name="action" value="ajouter_enfant">
                <label>Prénom :</label><input type="text" name="prenom" placeholder="Prénom" required>
                <label>Nom :</label><input type="text" name="nom" placeholder="Nom" required>
                <label>Parent :</label><select name="parent" required><?php foreach ($utilisateurs as $u): ?><option value="<?= (int)$u['ID_Utilisateur'] ?>"><?= h($u['Prenom'] . ' ' . $u['Nom']) ?></option><?php endforeach; ?></select>
                <button class="btn btn-vert" type="submit">Ajouter</button>
            </form>
        </section>
        <section class="bloc">
            <h2>Filtrer les enfants par activité</h2>
            <form method="get" class="actions">
                <input type="hidden" name="section" value="enfants">
                <select name="filtre_activite"><option value="0">Toutes les activités</option><?php foreach (ActiviteDAO::chercherToutes() as $a): ?><option value="<?= (int)$a['ID_Activite'] ?>" <?= $filtreActivite === (int)$a['ID_Activite'] ? 'selected' : '' ?>><?= h($a['Nom_Activite']) ?></option><?php endforeach; ?></select>
                <button class="btn btn-bleu" type="submit">Appliquer</button>
                <a class="btn btn-rose" href="administration.php?section=enfants">Effacer</a>
            </form>
        </section>
        <section class="bloc">
            <h2>Enfants (<?= count($enfants) ?>)</h2>
            <table>
                <colgroup><col style="width:22%"><col style="width:30%"><col style="width:25%"><col style="width:23%"></colgroup>
                <thead><tr><th>Enfant</th><th>Parent</th><th>Activité</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($enfants as $e): ?><tr>
                    <td><strong><?= h($e['Prenom'] . ' ' . $e['Nom']) ?></strong></td>
                    <td><?= h($e['ParentPrenom'] . ' ' . $e['ParentNom']) ?><br><span class="texte-gris"><?= h($utilisateurs[array_search((int)$e['ID_Utilisateur'], array_column($utilisateurs, 'ID_Utilisateur'))]['Email'] ?? '') ?></span><br><span class="texte-gris"><?= h($e['ParentTelephone'] ?? '') ?></span></td>
                    <td><?= h(implode(', ', $activitesParEnfant[(int)$e['ID_Enfant']] ?? []) ?: '—') ?></td>
                    <td><div class="actions">
                        <a class="btn btn-vert btn-petit" href="modifier_enfant.php?id=<?= (int)$e['ID_Enfant'] ?>">Modifier</a>
                        <form method="post"><input type="hidden" name="id" value="<?= (int)$e['ID_Enfant'] ?>"><button class="btn btn-rose btn-petit" name="action" value="supprimer_enfant" data-confirm="Supprimer cet enfant ?">Supprimer</button></form>
                    </div></td>
                </tr><?php endforeach; ?>
                </tbody>
            </table>
            <div class="actions-droite">
                <a class="btn btn-pink" href="../index.php">Retour au site</a>
            </div>
        </section>

    <?php elseif ($section === 'horaires'): ?>
        <section class="bloc">
            <h2>Ajouter une ligne d'horaire</h2>
            <p class="texte">Chaque ligne s'affiche dans le tableau du programme sur la page publique « Horaires ». Laissez l'heure vide pour afficher « À confirmer ».</p>
            <form method="post" class="form-ligne form-horaire">
                <input type="hidden" name="action" value="ajouter_horaire">
                <?php champsHoraire(null, $programmesListe); ?>
                <button class="btn btn-vert" type="submit">Ajouter</button>
            </form>
        </section>
        <?php foreach ($programmesListe as $pid => $pnom): ?>
            <?php $lignes = $horairesParProgramme[$pid] ?? []; ?>
            <section class="bloc">
                <h2><?= h($pnom) ?> (<?= count($lignes) ?>)</h2>
                <?php if (!$lignes): ?><p class="texte">Aucune ligne : la page publique affiche « À confirmer ».</p><?php endif; ?>
                <?php foreach ($lignes as $x): ?>
                    <form method="post" class="form-ligne form-horaire">
                        <input type="hidden" name="id" value="<?= (int)$x['id'] ?>">
                        <?php champsHoraire($x, $programmesListe); ?>
                        <div class="actions">
                            <button class="btn btn-vert btn-petit" name="action" value="modifier_horaire">Modifier</button>
                            <button class="btn btn-rose btn-petit" name="action" value="supprimer_horaire" data-confirm="Supprimer cette ligne d'horaire ?">Supprimer</button>
                        </div>
                    </form>
                <?php endforeach; ?>
            </section>
        <?php endforeach; ?>

    <?php else: ?>
        <section class="bloc">
            <h2>Filtrer les inscriptions</h2>
            <form method="get" class="actions">
                <input type="hidden" name="section" value="inscriptions">
                <select name="filtre_statut"><option value="">Tous les statuts</option><?php foreach (STATUTS_INSCRIPTION as $s): ?><option value="<?= $s ?>" <?= $filtreStatut === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select>
                <button class="btn btn-bleu" type="submit">Appliquer</button>
                <a class="btn btn-rose" href="administration.php?section=inscriptions">Effacer</a>
            </form>
        </section>
        <section class="bloc">
            <h2>Inscriptions (<?= count($inscriptions) ?>)</h2>
            <?php if (!$inscriptions): ?><p class="texte">Aucune inscription pour le moment.</p><?php else: ?>
            <div class="tbl6">
            <table>
                <colgroup><col style="width:12%"><col style="width:12%"><col style="width:16%"><col style="width:11%"><col style="width:11%"><col style="width:8%"><col style="width:12%"><col style="width:18%"></colgroup>
                <thead><tr><th>Enfant</th><th>Activité</th><th>Parent</th><th class="centre">Inscrit le</th><th class="centre">Fréquence</th><th class="centre">Heure</th><th class="centre">Statut</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($inscriptions as $i): ?><tr>
                    <td><strong><?= h($i['EnfantPrenom'] . ' ' . $i['EnfantNom']) ?></strong></td>
                    <td><?= h($i['Nom_Activite']) ?></td>
                    <td><?= h($i['ParentPrenom'] . ' ' . $i['ParentNom']) ?><br><span class="texte-gris"><?= h($i['ParentEmail']) ?></span><br><span class="texte-gris"><?= h($i['ParentTelephone'] ?? '') ?></span></td>
                    <td class="centre"><?= h(dateAffichage($i['Date_Inscription'])) ?></td>
                    <td class="centre"><?= h($i['Frequence']) ?></td>
                    <td class="centre"><?= h(heureAffichage($i['Heure'] ?? null)) ?></td>
                    <td class="centre"><?= badgeStatut($i['Statut']) ?></td>
                    <td><div class="actions">
                        <form method="post"><input type="hidden" name="id" value="<?= (int)$i['ID_Inscription'] ?>"><button class="btn btn-bleu btn-petit" name="action" value="changer_statut_inscription">Changer le statut</button></form>
                        <form method="post"><input type="hidden" name="id" value="<?= (int)$i['ID_Inscription'] ?>"><button class="btn btn-rose btn-petit" name="action" value="supprimer_inscription" data-confirm="Supprimer cette inscription ?">Supprimer</button></form>
                    </div></td>
                </tr><?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
            <div class="actions-droite">
                <a class="btn btn-pink" href="../index.php">Retour au site</a>
                <form method="post"><button class="btn btn-vert" name="action" value="enregistrer_inscriptions">Enregistrer</button></form>
            </div>
        </section>
    <?php endif; ?>
</main>
<script src="../scripts/administration.js" defer></script>
<script src="../scripts/pdf-telechargement.js" defer></script>
<?php require __DIR__ . '/../partiels/cookies.php'; ?>
</body>
</html>
