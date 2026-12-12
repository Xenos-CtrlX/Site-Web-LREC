<?php
// Réglages des courriels. Les formulaires n'utilisent pas de base de données :
// chaque demande valide est envoyée par courriel quand l'envoi est activé.
$sendEmailNotifications = false; // Mettre true quand l'envoi de courriel est configuré sur l'hébergement.
$notificationEmail = 'infos@centre-lrec.com';
$senderEmail = 'no-reply@centre-lrec.com';

// Read a text field safely. If the field was missing, use an empty string.
function postText($fieldName)
{
    if (!isset($_POST[$fieldName]) || !is_string($_POST[$fieldName])) {
        return '';
    }
    return trim($_POST[$fieldName]);
}

// Escape text before showing it inside HTML.
function escapeHtml($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function isValidPhone($phone)
{
    return preg_match('/^[0-9+().\s-]{7,20}$/', $phone) === 1;
}

// Build the error list shown above the form.
function errorListHtml($errors)
{
    $html = '<ul>';
    foreach ($errors as $errorMessage) {
        $html .= '<li>' . escapeHtml($errorMessage) . '</li>';
    }
    return $html . '</ul>';
}

// Send the form by email when sending is enabled.
function sendFormNotification($enabled, $destination, $sender, $replyTo, $subject, $message)
{
    if (!$enabled) {
        return;
    }

    if (!filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $replyTo = $sender;
    }

    $headers = "From: " . $sender . "\r\n";
    $headers .= "Reply-To: " . $replyTo . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8";
    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';

    @mail($destination, $encodedSubject, $message, $headers);
}
function lienInscription($programme = '')
{
    if (empty($_SESSION['ID_Utilisateur'])) {
        // data-programme : la fenêtre de connexion le garde pour aller dans l'espace après
        return 'href="#" data-bs-toggle="modal" data-bs-target="#fenetreConnexion" data-programme="' . htmlspecialchars($programme, ENT_QUOTES, 'UTF-8') . '"';
    }
    $url = 'gestion/espace.php';
    if ($programme !== '') {
        $url .= '?programme=' . urlencode($programme);
    }
    return 'href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"';
}
