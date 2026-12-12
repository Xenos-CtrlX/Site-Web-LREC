<?php
/**
 * Sauvegarde dans le compte du parent l'inscription envoyée hors connexion
 * (formulaire public index.php?action=inscription) :
 *   1. l'enfant est ajouté à « Mes enfants » (ou réutilisé s'il existe déjà) ;
 *   2. il est inscrit à l'activité qui correspond au programme choisi.
 * Appelée automatiquement après la connexion (voir connexion.php et InscriptionControleur::finaliser).
 */
require __DIR__ . '/commun.php';
exigerConnexion();

const CLE_ATTENTE = 'inscription_en_attente';
$attente = $_SESSION[CLE_ATTENTE] ?? null;
if (!$attente) {
    header('Location: espace.php');
    exit;
}
// Le formulaire public est enregistré d'abord (InscriptionControleur::finaliser).
if (empty($attente['formulaire_enregistre'])) {
    header('Location: ../index.php?action=inscription_finaliser');
    exit;
}
unset($_SESSION[CLE_ATTENTE]);

if (($_SESSION['Role'] ?? '') === 'admin') {
    // Un administrateur n'a pas d'enfants : la demande reste visible dans les formulaires reçus.
    header('Location: administration.php');
    exit;
}

$idParent = (int)$_SESSION['ID_Utilisateur'];
$nomEnfant = $attente['prenom_enfant'] . ' ' . $attente['nom_enfant'];

/** Activité (table Activite) qui correspond au programme du site (tbl_programmes). */
function activitePourProgramme(string $nomProgramme): ?array
{
    $minuscules = static fn(string $t): string => function_exists('mb_strtolower') ? mb_strtolower($t) : strtolower($t);
    $programme = $minuscules($nomProgramme);
    $activites = ActiviteDAO::chercherToutes();
    foreach ($activites as $a) {
        if ($minuscules($a['Nom_Activite']) === $programme) return $a;
    }
    // Mots qui identifient chaque programme (mêmes que ProgrammePageControleur).
    foreach (['duca', 'techno', 'sport', 'entrepren', 'camp'] as $mot) {
        if (!str_contains($programme, $mot)) continue;
        foreach ($activites as $a) {
            if (str_contains($minuscules($a['Nom_Activite']), $mot)) return $a;
        }
    }
    return null;
}

try {
    $enfant = EnfantDAO::trouverOuCreer($attente['prenom_enfant'], $attente['nom_enfant'], $idParent);
    $activite = activitePourProgramme($attente['programme_nom']);

    if ($activite === null) {
        $message = $nomEnfant . ' a été ajouté à vos enfants. Choisissez l’activité « ' . $attente['programme_nom'] . ' » ci-dessous pour terminer l’inscription.';
    } elseif (InscriptionDAO::inscrire($enfant['id'], (int)$activite['ID_Activite'], $idParent)) {
        $message = 'Inscription sauvegardée : ' . $nomEnfant . ' est inscrit(e) à « ' . $activite['Nom_Activite'] . ' ».';
    } else {
        $existante = InscriptionDAO::chercherParEnfantEtActivite($enfant['id'], (int)$activite['ID_Activite']);
        if ($existante && ($existante['Statut'] ?? '') === 'annulée') {
            $message = $nomEnfant . ' avait une inscription annulée à « ' . $activite['Nom_Activite'] . ' » : utilisez « Réinscrire » dans Mes inscriptions.';
        } elseif ($existante) {
            $message = $nomEnfant . ' est déjà inscrit(e) à « ' . $activite['Nom_Activite'] . ' ».';
        } else {
            $message = 'Il n’y a plus de place à « ' . $activite['Nom_Activite'] . ' ». ' . $nomEnfant . ' a été ajouté à vos enfants.';
        }
    }
} catch (Throwable $e) {
    error_log('Finaliser inscription LREC : ' . $e->getMessage());
    $message = 'L’inscription n’a pas pu être sauvegardée. Réessayez depuis votre espace.';
}

$_SESSION['message_espace'] = $message;
header('Location: espace.php');
exit;
