<?php

declare(strict_types=1);

class InscriptionControleur extends FormulaireControleur
{
    /** Clé de session de l'inscription envoyée hors connexion, en attente de sauvegarde. */
    public const EN_ATTENTE = 'inscription_en_attente';

    /** Programmes actifs lus dans la base : [id => nom]. */
    private function programmes(): array
    {
        $liste = [];
        foreach (ProgrammeDAO::chercherActifs() as $p) {
            $liste[$p->getId()] = $p->getNom();
        }
        return $liste;
    }

    public function index(): void
    {
        $this->afficherVue(false, '', '', '');
    }

    public function envoyer(): void
    {
        global $sendEmailNotifications, $notificationEmail, $senderEmail;
        $programmes = $this->programmes();

        if (postText('site_web') !== '') {
            $this->index();
            return;
        }

        $childLastName = postText('nom_enfant');
        $childFirstName = postText('prenom_enfant');
        $programme = (int) postText('programme');
        $email = postText('courriel');
        $phone = postText('telephone');
        $parentName = postText('nom_parent');
        $information = postText('information');
        $errors = [];

        if ($childLastName === '') $errors[] = 'Le nom de l’enfant est requis.';
        if ($childFirstName === '') $errors[] = 'Le prénom de l’enfant est requis.';
        if (!isset($programmes[$programme])) $errors[] = 'Veuillez choisir un programme valide.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Le courriel est invalide.';
        if (!isValidPhone($phone)) $errors[] = 'Le numéro de téléphone est invalide.';
        if ($parentName === '') $errors[] = 'Votre nom est requis.';
        if (mb_strlen($information) > 2000) $errors[] = 'L’information est trop longue (2000 caractères max).';

        $programmeBD = isset($programmes[$programme]) ? ProgrammeDAO::chercher($programme) : null;

        if ($errors) {
            $this->afficherVue(true, 'Oups, il y a un problème', 'Msg-err', errorListHtml($errors));
            return;
        }

        // L'inscription est d'abord mise en attente dans la session. Elle n'est sauvegardée
        // (formulaire + enfant + inscription dans le compte) qu'une fois le parent connecté.
        $_SESSION[self::EN_ATTENTE] = [
            'prenom_enfant' => $childFirstName,
            'nom_enfant' => $childLastName,
            'programme_id' => $programmeBD->getId(),
            'programme_nom' => $programmes[$programme],
            'courriel' => $email,
            'telephone' => $phone,
            'nom_parent' => $parentName,
            'information' => $information,
            'formulaire_enregistre' => false,
        ];

        if (empty($_SESSION['ID_Utilisateur'])) {
            // Hors connexion : on demande de se connecter (ou de créer un compte) pour sauvegarder.
            $this->afficherVue(false, '', '', '', true);
            return;
        }
        $this->rediriger('inscription_finaliser');
    }

    /**
     * Après la connexion : enregistre le formulaire (une seule fois), puis passe à l'espace gestion
     * qui crée l'enfant et l'inscription dans le compte du parent (gestion/finaliser_inscription.php).
     */
    public function finaliser(): void
    {
        global $sendEmailNotifications, $notificationEmail, $senderEmail;
        $attente = $_SESSION[self::EN_ATTENTE] ?? null;
        if (!$attente) {
            $this->rediriger('inscription');
        }
        if (empty($_SESSION['ID_Utilisateur'])) {
            $this->afficherVue(false, '', '', '', true);
            return;
        }

        if (!$attente['formulaire_enregistre']) {
            $this->enregistrerFormulaire('inscription', $attente['courriel'], $attente['telephone'],
                function (int $idFormulaire) use ($attente): void {
                    FormulaireInscriptionDAO::inserer(new FormulaireInscription($idFormulaire, $attente['prenom_enfant'], $attente['nom_enfant'], $attente['information']));
                    InscriptionDAO::inserer(new Inscription($idFormulaire, (int) $attente['programme_id']));
                });
            $_SESSION[self::EN_ATTENTE]['formulaire_enregistre'] = true;

            $message = "Enfant (nom) : {$attente['nom_enfant']}\nEnfant (prénom) : {$attente['prenom_enfant']}\nProgramme : {$attente['programme_nom']}\nCourriel : {$attente['courriel']}\nTéléphone : {$attente['telephone']}\nParent / tuteur : {$attente['nom_parent']}\nCompte : {$_SESSION['Email']}\nInformation : {$attente['information']}\n";
            sendFormNotification($sendEmailNotifications, $notificationEmail, $senderEmail, $attente['courriel'], 'Inscription : ' . $attente['prenom_enfant'] . ' ' . $attente['nom_enfant'], $message);
        }

        header('Location: gestion/finaliser_inscription.php');
        exit;
    }

    private function afficherVue(bool $resultat, string $titreMessage, string $classe, string $messageHtml, bool $connexionRequise = false): void
    {
        $this->afficher('inscription', [
            'titre' => 'Inscription',
            'css' => 'style_inscription',
            'bootstrap' => 5,
            'programmes' => $this->programmes(),
            'programmeChoisi' => (int) ($_POST['programme'] ?? $_GET['programme'] ?? 0),
            'resultat' => $resultat,
            'titreMessage' => $titreMessage,
            'classe' => $classe,
            'messageHtml' => $messageHtml,
            'connexionRequise' => $connexionRequise,
            'attente' => $_SESSION[self::EN_ATTENTE] ?? null,
            'estConnecte' => !empty($_SESSION['ID_Utilisateur']),
        ]);
    }
}
