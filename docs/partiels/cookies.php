<?php if (!defined('LREC_COOKIES_PARTIAL')): define('LREC_COOKIES_PARTIAL', true); ?>
    <link rel="stylesheet" href="<?= (str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/gestion/')) ? '../styles/style_cookies.css' : 'styles/style_cookies.css' ?>">
    <div id="lrec-cookie-banner" class="lrec-cookie-banner" role="dialog" aria-label="Choix des cookies" aria-live="polite" hidden>
        <div class="lrec-cookie-texte">
            <h2>Votre confidentialité est importante</h2>
            <p>Les cookies nécessaires permettent au site de fonctionner. Vous pouvez accepter ou refuser les cookies facultatifs. Votre choix sera mémorisé.</p>
            <p class="lrec-cookie-liens">
                <a href="<?= (str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/gestion/')) ? '../index.php?action=conditions_utilisation' : 'index.php?action=conditions_utilisation' ?>">Conditions d'utilisation</a> ·
                <a href="<?= (str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/gestion/')) ? '../index.php?action=politique_confidentialite' : 'index.php?action=politique_confidentialite' ?>">Politique de confidentialité</a>
            </p>
        </div>
        <div class="lrec-cookie-actions">
            <button type="button" id="lrec-cookie-accept">Accepter les cookies facultatifs</button>
            <button type="button" id="lrec-cookie-refuse">Refuser les cookies facultatifs</button>
        </div>
    </div>
    <button type="button" id="lrec-cookie-open" class="lrec-cookie-preferences">Préférences cookies</button>
    <script src="<?= (str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/gestion/')) ? '../scripts/site.js' : 'scripts/site.js' ?>" defer></script>
<?php endif; ?>