<?php
require __DIR__ . '/commun.php';

// Efface toutes les données de session (parent ou administrateur).
$_SESSION = [];

// Expire le cookie de session avec les mêmes paramètres que le cookie courant.
if (ini_get('session.use_cookies')) {
    $parametres = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $parametres['path'] ?: '/',
        'domain' => $parametres['domain'],
        'secure' => $parametres['secure'],
        'httponly' => $parametres['httponly'],
        'samesite' => $parametres['samesite'] ?? 'Lax'
    ]);
}

// Efface également le courriel mémorisé à la connexion.
setcookie('lrec_email', '', [
    'expires' => time() - 42000,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_destroy();
header('Location: ../index.php?deconnecte=1');
exit;
