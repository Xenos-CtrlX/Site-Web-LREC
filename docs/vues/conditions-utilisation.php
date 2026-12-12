<?php
$miseAJour = '9 décembre 2026';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Conditions d'utilisation – LREC</title>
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
    <h1>Conditions d'utilisation</h1>
    <p class="maj">Dernière mise à jour : <?= htmlspecialchars($miseAJour, ENT_QUOTES, 'UTF-8') ?></p>
    <nav class="sommaire" aria-label="Sections">
        <a href="index.php?action=conditions_utilisation">Conditions d'utilisation</a>
        <a href="index.php?action=politique_confidentialite">Politique de confidentialité</a>
    </nav>

<section class="bloc" id="conditions">
        <h2>Conditions d’utilisation</h2>
        <p>En utilisant le site de <span class="a-completer">[nom légal de l’organisme]</span> (« LREC », « nous »), vous acceptez les présentes conditions. Si vous n’êtes pas d’accord, veuillez ne pas utiliser le site.</p>

        <h3>1. Objet du site</h3>
        <p>Le site présente nos activités et permet aux parents ou tuteurs de créer un compte, d’ajouter leurs enfants et de les inscrire à des activités, ainsi que de nous joindre par formulaire.</p>

        <h3>2. Compte utilisateur</h3>
        <p>Vous devez fournir des renseignements exacts et à jour. Vous êtes responsable de la confidentialité de votre mot de passe et de toute activité faite depuis votre compte. Avertissez-nous sans délai si vous soupçonnez un accès non autorisé. Le compte est réservé aux parents ou tuteurs légaux, majeurs, qui inscrivent leurs propres enfants ou les enfants dont ils ont la garde.</p>

        <h3>3. Inscriptions aux activités</h3>
        <p>Une inscription est liée à un enfant et à une activité. Un même enfant ne peut être inscrit qu’une seule fois à une même activité. Les inscriptions dépendent des places disponibles, de l’âge exigé et du statut de l’activité. Vous pouvez annuler une inscription depuis votre espace et, selon les places restantes, la réactiver. Nous pouvons modifier, reporter ou annuler une activité et vous en informerons par les coordonnées fournies. <span class="a-completer">[Préciser ici les frais, le remboursement et les règles d’annulation, le cas échéant.]</span></p>

        <h3>4. Utilisation acceptable</h3>
        <p>Il est interdit de fournir de faux renseignements, d’inscrire une personne sans y être autorisé, de tenter d’accéder aux comptes ou aux données d’autrui, de perturber le fonctionnement du site ou de l’utiliser à des fins illégales. Nous pouvons suspendre ou fermer un compte qui ne respecte pas ces conditions.</p>

        <h3>5. Propriété intellectuelle</h3>
        <p>Les textes, images, logos et autres contenus du site appartiennent à LREC ou à leurs titulaires et ne peuvent être reproduits sans autorisation, sauf pour votre usage personnel et non commercial.</p>

        <h3>6. Responsabilité</h3>
        <p>Nous faisons des efforts raisonnables pour que le site soit disponible et exact, mais il est offert tel quel, sans garantie d’accès continu ni d’absence d’erreur. Dans la mesure permise par la loi, nous ne sommes pas responsables des dommages indirects liés à l’utilisation du site. Rien ici ne limite les droits que la loi vous reconnaît.</p>

        <h3>7. Modifications et droit applicable</h3>
        <p>Nous pouvons modifier ces conditions; la date de mise à jour ci-dessus sera alors changée. Les conditions sont régies par les lois du Québec et du Canada qui s’y appliquent, et les tribunaux du Québec sont compétents.</p>

        <h3>8. Nous joindre</h3>
        <p><span class="a-completer">[courriel et adresse de l’organisme]</span></p>
        <a class="retour" href="index.php?action=politique_confidentialite">Aller à la politique de confidentialité ↓</a>
    </section>
</main>
<p style="max-width:860px;margin:-60px auto 80px;padding:0 16px"><a class="btn-retour-lrec btn-pink" href="index.php">← Retour au site</a></p>
<?php require __DIR__ . '/../partiels/cookies.php'; ?>
</body>
</html>
