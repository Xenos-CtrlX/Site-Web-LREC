<?php

declare(strict_types=1);

class DemandeAccompagnementControleur extends FormulaireControleur
{
    private array $reasons = [
        'aide' => 'Demander de l’aide',
        'intervenant' => 'Parler à un intervenant',
        'accompagner' => 'Demander un accompagnement',
        'referer' => 'Référer un jeune',
    ];

    public function index(): void
    {
        $this->afficherVue(false, '', '', '');
    }

    public function envoyer(): void
    {
        global $sendEmailNotifications, $notificationEmail, $senderEmail;
        $reasons = $this->reasons;

        if (postText('site_web') !== '') {
            $this->index();
            return;
        }

        $person = postText('personne');
        $referralReason = postText('p_raison');
        $otherName = postText('o_nom');
        $reason = postText('raison');
        $requesterName = postText('v_nom');
        $email = postText('courriel');
        $phone = postText('telephone');
        $description = postText('description');
        $errors = [];

        if ($person !== 'moi' && $person !== 'autre') $errors[] = 'Veuillez indiquer à qui la demande est destinée.';
        if (!isset($reasons[$reason])) $errors[] = 'Veuillez choisir une raison valide.';
        if ($reason === 'referer' && $person !== 'autre') $errors[] = 'Référer un jeune est possible seulement pour une autre personne.';
        if ($person === 'autre') {
            if ($otherName === '') $errors[] = 'Le nom de la personne référée est requis.';
            if ($referralReason === '') $errors[] = 'Veuillez indiquer pourquoi vous référez cette personne.';
        }
        if ($requesterName === '') $errors[] = 'Votre nom est requis.';
        if ($email === '' && $phone === '') $errors[] = 'Veuillez fournir un courriel ou un téléphone.';
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Le courriel est invalide.';
        if ($phone !== '' && !isValidPhone($phone)) $errors[] = 'Le numéro de téléphone est invalide.';
        if (mb_strlen($description) > 3000 || mb_strlen($referralReason) > 3000) $errors[] = 'Un texte est trop long (3000 caractères max).';

        if ($errors) {
            $this->afficherVue(true, 'Oups, il y a un problème', 'Msg-err', errorListHtml($errors));
            return;
        }

        $forWho = $person === 'autre' ? 'Quelqu’un d’autre' : 'Moi-même';
        $message = "Demande pour : {$forWho}\n";
        if ($person === 'autre') $message .= "Personne concernée : {$otherName}\nMotif de référence : {$referralReason}\n";
        $details = $message . "Commentaire : {$description}\n";
        $message .= "Raison : {$reasons[$reason]}\nNom du demandeur : {$requesterName}\nCourriel : {$email}\nTéléphone : {$phone}\nCommentaire : {$description}\n";

        $this->enregistrerFormulaire('aide', $email, $phone, function (int $idFormulaire) use ($requesterName, $reasons, $reason, $details): void {
            FormulaireContactDAO::inserer(new FormulaireContact($idFormulaire, $requesterName, $reasons[$reason], $details));
        });

        sendFormNotification($sendEmailNotifications, $notificationEmail, $senderEmail, $email, 'Demande d’aide : ' . $reasons[$reason], $message);
        $this->afficherVue(true, 'Merci !', 'Msg-ok', escapeHtml('Votre demande a bien été envoyée. Un membre de notre équipe vous contactera.'));
    }

    private function afficherVue(bool $resultat, string $titreMessage, string $classe, string $messageHtml): void
    {
        $this->afficher('demande_accompagnement', [
            'titre' => "Demande d'aide",
            'css' => 'style_demande_accompagnement',
            'bootstrap' => 5,
            'resultat' => $resultat,
            'titreMessage' => $titreMessage,
            'classe' => $classe,
            'messageHtml' => $messageHtml,
        ]);
    }
}
