<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Titre de la page (PHP obtient le titre approprié) -->
    <title>LREC - <?= htmlspecialchars($titre ?? 'Centre LREC', ENT_QUOTES, 'UTF-8') ?></title>

    <!--Bootstrap (PHP obtient la version 3 ou 5 selon le besoin de la page)-->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <?php if (($bootstrap ?? 5) === 3): ?>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <?php else: ?>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php endif; ?>

    <!-- Styles de pages.
         ?v= : date de modification du fichier. Le navigateur recharge le CSS dès qu'il change
         (sinon il peut garder une ancienne version en cache, surtout les fichiers chargés par @import). -->
    <?php
        $styleVersion = static function (string $nom): string {
            $fichier = __DIR__ . '/../styles/' . $nom . '.css';
            return 'styles/' . rawurlencode($nom) . '.css?v=' . (is_file($fichier) ? filemtime($fichier) : '1');
        };
    ?>
    <?php if (!empty($css) && is_file(__DIR__ . '/../styles/' . $css . '.css')): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($styleVersion($css), ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <!-- Palette et composants partagés : avant style_general (même ordre que l'ancien @import) -->
    <link rel="stylesheet" href="<?= $styleVersion('style_palette') ?>">
    <link rel="stylesheet" href="<?= $styleVersion('style_composants') ?>">
    <link rel="stylesheet" href="<?= $styleVersion('style_general') ?>">
    <link rel="stylesheet" href="<?= $styleVersion('style_header') ?>">
    <link rel="stylesheet" href="<?= $styleVersion('style_footer') ?>">
</head>

<body>
    <?php
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
        $estConnecte = !empty($_SESSION['ID_Utilisateur']);
        $estAdmin = $estConnecte && (($_SESSION['Role'] ?? '') === 'admin');
        $lienEspace = $estAdmin ? 'gestion/administration.php' : 'gestion/espace.php';
    ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <header class="lrec-header sticky-top">
        <div class="lrec-topbar d-flex justify-content-center align-items-center flex-wrap gap-2 py-1 px-4 text-center">
            <span>Places limitées — la session se remplit vite</span>
            <a href="index.php?action=inscription">Réserver une place <i class="bi bi-arrow-right"></i></a>
        </div>

        <!-- Barre de navigation Bootstrap 5 : le menu se replie en hamburger sur mobile -->
        <nav class="lrec-navbar navbar navbar-expand-lg py-1 px-4">
            <a class="lrec-brand" href="index.php" aria-label="Accueil Centre LREC">
                <img src="media/logo/logo.jpeg" alt="Logo Centre LREC" class="Logo">
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#MenuNavigation" aria-controls="MenuNavigation" aria-expanded="false" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end mt-3 mt-lg-0" id="MenuNavigation">
                <ul class="lrec-menu navbar-nav align-items-lg-center gap-2">
                    <li class="nav-item"><a class="nav-link Accueil px-2" href="index.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link A_Propos px-2" href="index.php?action=a_propos">À propos</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle Programmes px-2" href="index.php?action=programmes" role="button" data-bs-toggle="dropdown" aria-expanded="false">Programmes</a>
                        <ul class="dropdown-menu p-3">
                            <li><a class="dropdown-item Educatif" href="index.php?action=educatif">Programmes éducatifs</a></li>
                            <li><a class="dropdown-item Techno" href="index.php?action=club_techno">Club Techno</a></li>
                            <li><a class="dropdown-item Sport" href="index.php?action=sport">Sports et loisirs</a></li>
                            <li><a class="dropdown-item Entrepreneuriat" href="index.php?action=entrepreneuriat">Entrepreneuriat jeunesse</a></li>
                            <li><a class="dropdown-item Camps" href="index.php?action=camp">Camps de jour</a></li>
                            <li><a class="dropdown-item Tous" href="index.php?action=programmes">Tous les programmes</a></li>
                            <li><a class="dropdown-item Horaires" href="index.php?action=horaire">Horaires des activités</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link Intervention px-2" href="index.php?action=accompagnement">Intervention jeunesse</a></li>
                    <li class="nav-item"><a class="nav-link Partenaires px-2" href="index.php?action=partenaires">Partenaires</a></li>
                    <li class="nav-item"><a class="nav-link Contact px-2" href="index.php?action=contact">Contact</a></li>
                    <li class="nav-item">
                        <?php if ($estConnecte): ?>
                            <a class="nav-link Inscription py-2 text-center" href="<?= htmlspecialchars($lienEspace, ENT_QUOTES, 'UTF-8') ?>">Inscrire mon enfant</a>
                        <?php else: ?>
                            <a class="nav-link Inscription py-2 text-center" href="#" data-bs-toggle="modal" data-bs-target="#fenetreConnexion">Inscrire mon enfant</a>
                        <?php endif; ?>
                    </li>
                    <li class="nav-item">
                        <?php if ($estConnecte): ?>
                            <a class="nav-link lrec-account py-2 px-3 text-center" href="<?= htmlspecialchars($lienEspace, ENT_QUOTES, 'UTF-8') ?>"><i class="bi bi-person-circle"></i> Mon espace</a>
                        <?php else: ?>
                            <a class="nav-link lrec-account py-2 px-3 text-center" href="#" data-bs-toggle="modal" data-bs-target="#fenetreConnexion"><i class="bi bi-box-arrow-in-right"></i> Connexion</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="Bande-Couleurs d-block w-100"></div>
    </header>

    <?php if (!$estConnecte): ?>
        <!-- Fenêtre de connexion : modal Bootstrap 5 -->
        <div class="modal fade" id="fenetreConnexion" tabindex="-1" aria-labelledby="titreConnexion" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="lrec-login-modal modal-content p-4">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    <img src="media/logo/logo.jpeg" alt="Logo Centre LREC" class="lrec-modal-logo mb-3">
                    <h2 id="titreConnexion" class="mb-1">Connexion à votre espace</h2>
                    <p>Connectez-vous pour consulter les activités et les inscriptions de vos enfants.</p>
                    <?php if (!empty($_SESSION['inscription_en_attente'])): $ia = $_SESSION['inscription_en_attente']; ?>
                        <div class="alert alert-info py-2 my-2">Connectez-vous pour sauvegarder l’inscription de <strong><?= htmlspecialchars($ia['prenom_enfant'] . ' ' . $ia['nom_enfant'], ENT_QUOTES, 'UTF-8') ?></strong> (<?= htmlspecialchars($ia['programme_nom'], ENT_QUOTES, 'UTF-8') ?>).</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['connexion']) && $_GET['connexion'] === 'erreur'): ?><div class="alert alert-danger py-2 my-2">Courriel ou mot de passe incorrect. Vérifiez vos informations.</div><?php endif; ?>
                    <form action="gestion/connexion.php" method="post" class="form-champs mt-3">
                        <div class="champ">
                            <label for="lrec-email" class="form-label">Courriel</label>
                            <input id="lrec-email" class="form-control" type="email" name="email" value="<?= htmlspecialchars($_COOKIE['lrec_email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="champ">
                            <label for="lrec-password" class="form-label">Mot de passe</label>
                            <input id="lrec-password" class="form-control" type="password" name="mot_de_passe" required>
                        </div>
                        <div class="champ">
                            <div class="form-check m-0">
                                <input class="form-check-input" type="checkbox" id="souvenir" name="souvenir" <?= !empty($_COOKIE['lrec_email']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="souvenir">Se souvenir de mon courriel</label>
                            </div>
                        </div>
                        <button type="submit" class="btn-envoyer">Se connecter</button>
                    </form>
                    <p class="text-center mt-3 mb-0">Vous n'avez pas de compte ? <a href="gestion/gestion-creer_compte.php">Créer un compte</a></p>
                </div>
            </div>
        </div>
        <?php if (isset($_GET['connexion']) && $_GET['connexion'] === 'erreur'): ?>
            <script>
                // S'il y a une erreur de connexion, on rouvre la fenêtre automatiquement
                document.addEventListener('DOMContentLoaded', function() {
                    new bootstrap.Modal(document.getElementById('fenetreConnexion')).show();
                });
            </script>
        <?php endif; ?>
    <?php endif; ?>