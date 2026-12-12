<?php
$miseAJour = '9 décembre 2026';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Politique de confidentialité – LREC</title>
<style>
        :root { --texte:#1f2933; --fond:#f6f8fa; --carte:#fff; --accent:#1d5fa8; --bord:#d9e0e7; }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin:0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color:var(--texte); background:var(--fond); line-height:1.65; }
        main { max-width: 860px; margin: 0 auto; padding: 24px 16px 80px; }
        h1 { font-size: 1.8rem; margin: 0 0 4px; }
        h2 { font-size: 1.45rem; margin: 0 0 12px; }
        h3 { font-size: 1.1rem; margin: 22px 0 6px; }
        .maj { color:#52606d; margin:0 0 20px; }
        nav.sommaire { display:flex; gap:10px; flex-wrap:wrap; margin: 0 0 24px; }
        nav.sommaire a { padding: 8px 14px; border:1px solid var(--accent); border-radius: 999px; color: var(--accent); text-decoration:none; font-weight:600; }
        nav.sommaire a:hover,
nav.sommaire a:active,
nav.sommaire a:focus-visible { background: var(--accent); color:#fff; }
        section.bloc { background:var(--carte); border:1px solid var(--bord); border-radius:12px; padding: 22px 24px; margin-bottom: 24px; scroll-margin-top: 16px; }
        section.bloc:target { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(29,95,168,.18); }
        .a-completer { background:#fff3bf; padding:0 4px; border-radius:4px; }
        table { border-collapse: collapse; width:100%; margin: 8px 0; font-size:.95rem; }
        th, td { border:1px solid var(--bord); padding:8px 10px; text-align:left; vertical-align:top; }
        th { background:#eef2f6; }
        .retour { display:inline-block; margin-top:8px; color:var(--accent); }
        .btn-pink { display:inline-block; padding:10px 20px; border-radius:8px; background:#fd316a; color:#fff; font-weight:600; text-decoration:none; }
        .btn-pink:hover,
.btn-pink:focus,
.btn-pink:active,
.btn-pink:focus-visible { background:#E81A54; color:#fff; }
    </style>
</head>
<body>
<main>
    <h1>Politique de confidentialité</h1>
    <p class="maj">Dernière mise à jour : <?= htmlspecialchars($miseAJour, ENT_QUOTES, 'UTF-8') ?></p>
    <nav class="sommaire" aria-label="Sections">
        <a href="index.php?action=conditions_utilisation">Conditions d'utilisation</a>
        <a href="index.php?action=politique_confidentialite">Politique de confidentialité</a>
        <a href="#temoins">Témoins (cookies)</a>
    </nav>

<section class="bloc" id="confidentialite">
        <h2>Politique de confidentialité</h2>
        <p>Cette politique explique quels renseignements personnels nous recueillons, pourquoi, comment nous les protégeons et quels sont vos droits, conformément à la Loi sur la protection des renseignements personnels dans le secteur privé du Québec (modifiée par la Loi 25).</p>

        <h3>1. Renseignements recueillis</h3>
        <table>
            <thead><tr><th>Catégorie</th><th>Renseignements</th><th>Pourquoi</th></tr></thead>
            <tbody>
                <tr><td>Compte du parent ou tuteur</td><td>Prénom, nom, courriel, téléphone (facultatif), mot de passe, rôle, statut et date de création du compte</td><td>Créer et gérer votre compte, vous joindre</td></tr>
                <tr><td>Enfants</td><td>Prénom, nom, date de naissance (si fournie)</td><td>Identifier l’enfant et vérifier l’âge exigé pour une activité</td></tr>
                <tr><td>Inscriptions</td><td>Enfant, activité, date et statut de l’inscription</td><td>Gérer les places et le suivi des activités</td></tr>
                <tr><td>Formulaires de contact</td><td>Nom, sujet, message, courriel ou téléphone, date d’envoi</td><td>Répondre à votre demande</td></tr>
                <tr><td>Données techniques</td><td>Témoin de session et, selon l’hébergeur, adresse IP et journaux de connexion</td><td>Maintenir votre connexion, sécuriser le site</td></tr>
            </tbody>
        </table>
        <p>Les renseignements sur les enfants sont fournis par leur parent ou tuteur, qui confirme avoir le droit de le faire. Nous ne recueillons que ce qui est nécessaire.</p>

        <h3>2. Utilisation et consentement</h3>
        <p>Nous utilisons ces renseignements seulement pour gérer les comptes, les inscriptions et les communications liées aux activités. En créant un compte ou en envoyant un formulaire, vous consentez à cette utilisation. Nous ne vendons pas vos renseignements et ne les utilisons pas à des fins publicitaires.</p>

        <h3>3. Communication à des tiers</h3>
        <p>Les renseignements sont accessibles au personnel autorisé de LREC (administration des comptes et des inscriptions). Ils ne sont communiqués à l’extérieur que si la loi l’exige ou avec votre consentement, ou à un fournisseur (par exemple l’hébergeur du site) tenu à la confidentialité. <span class="a-completer">[Nommer l’hébergeur et son lieu, car des données peuvent être stockées hors Québec.]</span> Les pages d’administration chargent aussi une bibliothèque de création de PDF depuis un réseau de diffusion de contenu (cdnjs / Cloudflare), qui peut voir l’adresse IP du poste de l’administrateur.</p>

        <h3>4. Conservation et sécurité</h3>
        <p>Nous conservons les renseignements le temps nécessaire à la gestion du compte et des activités, puis les détruisons ou les anonymisons. <span class="a-completer">[Indiquer la durée de conservation.]</span> Nous appliquons des mesures de sécurité raisonnables (accès par compte, accès restreint aux administrateurs). Aucune méthode n’étant infaillible, nous vous avisons et avisons la Commission d’accès à l’information en cas d’incident présentant un risque de préjudice sérieux.</p>

        <h3>5. Vos droits</h3>
        <p>Vous pouvez demander l’accès à vos renseignements, leur correction, leur retrait ou la fermeture de votre compte, retirer votre consentement et demander des précisions sur notre façon de faire. Une partie de ces actions est possible depuis votre espace (par exemple modifier un enfant ou annuler une inscription); pour le reste, écrivez au responsable ci-dessous. Vous pouvez aussi porter plainte à la Commission d’accès à l’information du Québec (cai.gouv.qc.ca).</p>

        <h3>6. Responsable de la protection des renseignements personnels</h3>
        <p><span class="a-completer">[nom ou titre, courriel, adresse]</span></p>

        <h3>7. Modifications</h3>
        <p>Nous pouvons mettre cette politique à jour; la date ci-dessus indique la dernière version.</p>
    </section>

<section class="bloc" id="temoins">
        <h2>Témoins (cookies)</h2>
        <p>Un témoin est un petit fichier enregistré dans votre navigateur.</p>
        <table>
            <thead><tr><th>Témoin</th><th>Rôle</th><th>Durée</th></tr></thead>
            <tbody>
                <tr><td>Session (PHPSESSID)</td><td>Essentiel : vous garder connecté à votre espace</td><td>Jusqu’à la fermeture du navigateur ou la déconnexion</td></tr>
                <tr><td>Choix des témoins</td><td>Mémoriser votre réponse au bandeau</td><td>1 an</td></tr>
                <tr><td>Courriel mémorisé (lrec_email)</td><td>Préremplir la connexion si vous cochez « Se souvenir »</td><td>30 jours ou jusqu’à la déconnexion</td></tr>
            </tbody>
        </table>
        <p>Nous n’utilisons pas de témoins publicitaires ni de suivi. Vous pouvez supprimer ou bloquer les témoins dans votre navigateur, mais les témoins essentiels sont nécessaires pour vous connecter.</p>
        <a class="retour" href="#confidentialite">↑ Haut de la page</a>
    </section>
</main>
<p style="max-width:860px;margin:-60px auto 80px;padding:0 16px"><a class="btn-retour-lrec btn-pink" href="index.php">← Retour au site</a></p>
<?php require __DIR__ . '/../partiels/cookies.php'; ?>
</body>
</html>
