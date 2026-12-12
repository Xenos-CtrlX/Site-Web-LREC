/* JavaScript commun du site LREC : cookies, confirmations et ouverture de connexion. */
(() => {
    'use strict';

    // Mobile : sans écouteur « touchstart », Safari (iPhone/iPad) n'applique pas :active quand on touche un lien,
    // donc les effets de survol (:hover / :active dans le CSS) ne s'afficheraient pas au toucher.
    document.addEventListener('touchstart', () => {}, { passive: true });

    function lireCookie(nom) {
        const prefixe = nom + '=';
        const entree = document.cookie.split('; ').find(partie => partie.startsWith(prefixe));
        return entree ? decodeURIComponent(entree.substring(prefixe.length)) : null;
    }

    function initialiserCookies() {
        const bannière = document.getElementById('lrec-cookie-banner');
        const boutonPreferences = document.getElementById('lrec-cookie-open');
        const accepter = document.getElementById('lrec-cookie-accept');
        const refuser = document.getElementById('lrec-cookie-refuse');
        if (!bannière || !boutonPreferences || !accepter || !refuser) return;

        function ouvrirBanniere() {
            bannière.hidden = false;
            boutonPreferences.hidden = true;
        }

        function enregistrerChoix(valeur) {
            const securise = window.location.protocol === 'https:' ? '; Secure' : '';
            document.cookie = 'lrec_consentement=' + encodeURIComponent(valeur)
                + '; Max-Age=31536000; Path=/; SameSite=Lax' + securise;
            bannière.hidden = true;
            boutonPreferences.hidden = false;
        }

        if (!lireCookie('lrec_consentement')) ouvrirBanniere();
        accepter.addEventListener('click', () => enregistrerChoix('accepte'));
        refuser.addEventListener('click', () => enregistrerChoix('refuse'));
        boutonPreferences.addEventListener('click', ouvrirBanniere);
        window.lrecModifierConsentementCookies = ouvrirBanniere;
    }

    function initialiserConfirmations() {
        document.addEventListener('click', evenement => {
            const bouton = evenement.target.closest('[data-confirm]');
            if (!bouton) return;
            if (!window.confirm(bouton.dataset.confirm)) {
                evenement.preventDefault();
                evenement.stopPropagation();
            }
        });
        document.addEventListener('submit', evenement => {
            const formulaire = evenement.target;
            if (formulaire.dataset.confirm && !window.confirm(formulaire.dataset.confirm)) {
                evenement.preventDefault();
            }
        });
    }

    function initialiserFenetreConnexion() {
        if (document.body.dataset.ouvrirConnexion !== 'oui') return;
        const fenetre = document.getElementById('fenetreConnexion');
        if (fenetre && window.bootstrap) window.bootstrap.Modal.getOrCreateInstance(fenetre).show();
    }


    document.addEventListener('DOMContentLoaded', () => {
        initialiserCookies();
        initialiserConfirmations();
        initialiserFenetreConnexion();
    });
})();
