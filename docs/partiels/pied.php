<footer class="Footer">
    <div class="row g-4 m-0 py-4 px-4 text-center text-md-start">
        <div class="col-md-3">
            <a href="index.php">
                <img src="media/logo/logo.jpeg" alt="Logo Centre LREC" class="Logo_Footer d-block mx-auto mx-md-0 mb-2">
            </a>
            <p class="Texte_Footer mb-1">Centre Lavallois de Ressources Éducatives et Culturelles</p>
            <p class="lrec-footer-signature mb-1">Apprendre • Bouger • Créer • Réussir</p>
        </div>
        <div class="col-md-3 Liens">
            <h5 class="text-start mb-3">Explorer le site</h5>
            <a class="Accueil d-block py-1 px-2 mx-auto mx-md-0" href="index.php">Accueil</a>
            <a class="A_Propos d-block py-1 px-2 mx-auto mx-md-0" href="index.php?action=a_propos">À propos</a>
            <a class="Programmes d-block py-1 px-2 mx-auto mx-md-0" href="index.php?action=programmes">Programmes</a>
            <a class="Intervention d-block py-1 px-2 mx-auto mx-md-0" href="index.php?action=accompagnement">Intervention jeunesse</a>
            <a class="Partenaires d-block py-1 px-2 mx-auto mx-md-0" href="index.php?action=partenaires">Partenaires</a>
            <a class="Contact d-block py-1 px-2 mx-auto mx-md-0" href="index.php?action=contact">Contact</a>
            <a class="Inscription d-block py-1 px-2 mx-auto mx-md-0" href="index.php?action=inscription">Inscrire mon enfant</a>
        </div>
        <div class="col-md-4">
            <h5 class="text-start mb-3">Nous joindre</h5>
            <p class="contact-ligne d-flex justify-content-center justify-content-md-start gap-2 mb-1"><i class="bi bi-geo-alt-fill"></i><span>110-1170, boulevard Curé-Labelle<br>Laval, Québec</span></p>
            <p class="contact-ligne d-flex justify-content-center justify-content-md-start gap-2 mb-1"><i class="bi bi-telephone-fill"></i><a href="tel:4509343313">450-934-3313</a></p>
            <p class="contact-ligne d-flex justify-content-center justify-content-md-start gap-2 mb-1"><i class="bi bi-envelope-fill"></i><a href="mailto:infos@centre-lrec.com">infos@centre-lrec.com</a></p>
        </div>
        <div class="col-md-2 Liens">
            <h5 class="text-start mb-3">Espace membre</h5>
            <?php if (!empty($_SESSION['ID_Utilisateur'])): ?>
                <a class="Compte d-block py-1 px-2 mx-auto mx-md-0 mb-1" href="<?= (($_SESSION['Role'] ?? '') === 'admin') ? 'gestion/administration.php' : 'gestion/espace.php' ?>">Mon espace</a>
                <a class="d-block py-1 px-2 mx-auto mx-md-0" href="gestion/deconnexion.php">Déconnexion</a>
            <?php else: ?>
                <a href="#" class="Compte d-block py-1 px-2 mx-auto mx-md-0 mb-1" data-bs-toggle="modal" data-bs-target="#fenetreConnexion">Connexion</a>
                <a href="gestion/gestion-creer_compte.php" class="CreerCompte d-block py-1 px-2 mx-auto mx-md-0">Créer un compte</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="Bandeau_Bas d-flex justify-content-center justify-content-md-between flex-wrap gap-2 py-2 px-4 text-center"><span>Un lieu sûr, encadré et inspirant, au cœur du quartier</span><small>© <?= date('Y') ?> Centre LREC — Tous droits réservés · <a href="index.php?action=conditions_utilisation">Conditions d'utilisation</a> · <a href="index.php?action=politique_confidentialite">Politique de confidentialité</a></small></div>
</footer>
<?php require __DIR__ . '/cookies.php'; ?>
</body>

</html>
