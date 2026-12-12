<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/modele/DAO/connexionBD.class.php';
require_once __DIR__ . '/modele/DAO/UtilisateurDAO.class.php';
require_once __DIR__ . '/modele/DAO/EnfantDAO.class.php';
require_once __DIR__ . '/modele/DAO/ActiviteDAO.class.php';
require_once __DIR__ . '/modele/DAO/InscriptionDAO.class.php';
require_once __DIR__ . '/modele/DAO/ProgrammeDAO.class.php';
// Horaires de la page publique « Horaires » (même DAO que le site, table tbl_horaires)
require_once __DIR__ . '/../modele/DAO/HoraireDAO.class.php';

// Toute erreur non prévue (base injoignable, table absente...) s'affiche proprement au lieu d'un écran blanc.
set_exception_handler(function (Throwable $e): void {
    error_log('LREC : ' . $e->getMessage());
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Erreur LREC</title>'
        . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>'
        . '<body class="container py-5"><div class="alert alert-danger"><h1 class="h4">Une erreur est survenue</h1>'
        . '<p class="mb-0">' . htmlspecialchars(ConnexionBD::expliquer($e), ENT_QUOTES, 'UTF-8') . '</p></div>'
        . '<a href="../index.php">&larr; Retour au site</a></body></html>';
});

// Lieux possibles pour une activite.
const LIEUX = ['Centre LREC - 1170 boul. Curé-Labelle', 'Gymnase du quartier'];
// Statuts possibles pour une activite.
const STATUTS_ACTIVITE = ['actif', 'inactif'];
// Statuts possibles pour un utilisateur.
const STATUTS_UTILISATEUR = ['actif', 'inactif'];
// Statuts possibles pour une inscription.
const STATUTS_INSCRIPTION = ['confirmée', 'en attente', 'annulée'];

function h($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
function dateAffichage(mixed $date): string
{
    if (empty($date)) return 'À confirmer';
    $timestamp = strtotime((string)$date);
    return $timestamp ? date('d/m/Y', $timestamp) : (string)$date;
}
function heureAffichage(mixed $heure): string
{
    if (empty($heure)) return 'À confirmer';
    return substr((string)$heure, 0, 5);
}

function telephoneValide(string $telephone): bool
{
    $telephone = trim($telephone);
    if ($telephone === '' || !preg_match('/^\+?[0-9\s().-]+$/', $telephone)) return false;
    $nombreChiffres = strlen(preg_replace('/\D/', '', $telephone));
    return $nombreChiffres >= 7 && $nombreChiffres <= 15;
}

function exigerConnexion(): void
{
    if (empty($_SESSION['ID_Utilisateur'])) {
        header('Location: connexion.php');
        exit;
    }
}
function exigerAdmin(): void
{
    exigerConnexion();
    if (($_SESSION['Role'] ?? '') !== 'admin') {
        header('Location: espace.php');
        exit;
    }
}
// Statut en texte gras, couleurs du site seulement (pas de pastille, pas de bouton).
function badgeStatut($statut): string
{
    $statut = (string)$statut;
    $classe = 'statut-noir';
    if (in_array($statut, ['actif', 'confirmée'], true)) $classe = 'statut-vert';
    elseif (in_array($statut, ['inactif', 'annulée'], true)) $classe = 'statut-rose';
    return '<span class="' . $classe . '">' . h($statut) . '</span>';
}
