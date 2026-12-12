<?php
    if (session_status() === PHP_SESSION_NONE) session_start();
    $messageConnexion = $_SESSION['message'] ?? '';
    unset($_SESSION['message']);
    $courrielSouvenir = $_COOKIE['courriel_souvenir'] ?? '';

    require_once __DIR__ . '/autoload.php';
    require_once __DIR__ . '/coeur/Routeur.php';
    require_once __DIR__ . '/coeur/form_helpers.php';

    $routeur = new Routeur();

    // Pages publiques
    $routeur->get('accueil', [AccueilControleur::class, 'index']);
    $routeur->get('a_propos', [AProposControleur::class, 'index']);
    $routeur->get('programmes', [ProgrammesControleur::class, 'index']);
    $routeur->get('educatif', [EducatifControleur::class, 'index']);
    $routeur->get('club_techno', [ClubTechnoControleur::class, 'index']);
    $routeur->get('sport', [SportControleur::class, 'index']);
    $routeur->get('entrepreneuriat', [EntrepreneuriatControleur::class, 'index']);
    $routeur->get('camp', [CampControleur::class, 'index']);
    $routeur->get('horaire', [HoraireControleur::class, 'index']);
    $routeur->get('accompagnement', [AccompagnementControleur::class, 'index']);
    $routeur->get('partenaires', [PartenairesControleur::class, 'index']);

    // Pages légales
    $routeur->get('conditions_utilisation', [LegalControleur::class, 'conditions']);
    $routeur->get('politique_confidentialite', [LegalControleur::class, 'confidentialite']);

    // Formulaires (GET = afficher, POST = traiter)
    $routeur->get('contact', [ContactControleur::class, 'index']);
    $routeur->post('contact', [ContactControleur::class, 'envoyer']);
    $routeur->get('inscription', [InscriptionControleur::class, 'index']);
    $routeur->post('inscription', [InscriptionControleur::class, 'envoyer']);
    $routeur->get('inscription_finaliser', [InscriptionControleur::class, 'finaliser']);
    $routeur->get('demande_accompagnement', [DemandeAccompagnementControleur::class, 'index']);
    $routeur->post('demande_accompagnement', [DemandeAccompagnementControleur::class, 'envoyer']);

    // Administration du contenu (CRUD des programmes) - réservé aux administrateurs
    $routeur->get('admin_programmes', [AdminProgrammesControleur::class, 'lister']);
    $routeur->get('admin_programme', [AdminProgrammesControleur::class, 'formulaire']);
    $routeur->post('admin_programme', [AdminProgrammesControleur::class, 'enregistrer']);
    $routeur->post('admin_programme_supprimer', [AdminProgrammesControleur::class, 'supprimer']);

    try {
        $routeur->executer();
    } catch (PDOException $e) {
        error_log('LREC : ' . $e->getMessage());
        http_response_code(500);
        echo htmlspecialchars('Erreur de base de données. ' . ConnexionBD::expliquer($e), ENT_QUOTES, 'UTF-8');
    }