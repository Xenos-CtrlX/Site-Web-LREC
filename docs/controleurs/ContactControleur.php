<?php

declare(strict_types=1);

class ContactControleur extends FormulaireControleur
{
    private array $reasons = [
        'question' => 'Question',
        'projet' => 'Proposition de projet',
        'erreur' => 'Erreur possible',
        'collab' => 'Collaboration',
        'partenaria' => 'Proposition de partenariat',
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

        $reason = postText('raison');
        $name = postText('nom');
        $email = postText('courriel');
        $phone = postText('telephone');
        $description = postText('description');
        $errors = [];

        if (!isset($reasons[$reason])) $errors[] = 'Veuillez choisir une raison valide.';
        if ($name === '') $errors[] = 'Votre nom est requis.';
        if (mb_strlen($name) > 100) $errors[] = 'Votre nom est trop long (100 caractères max).';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) $errors[] = 'Le courriel est invalide.';
        if ($phone !== '' && !isValidPhone($phone)) $errors[] = 'Le numéro de téléphone est invalide.';
        if ($description === '') $errors[] = 'Le commentaire est requis.';
        if (mb_strlen($description) > 3000) $errors[] = 'Le commentaire est trop long (3000 caractères max).';

        if ($errors) {
            $this->afficherVue(true, 'Oups, il y a un problème', 'Msg-err', errorListHtml($errors));
            return;
        }

        $this->enregistrerFormulaire('contact', $email, $phone, function (int $idFormulaire) use ($name, $reasons, $reason, $description): void {
            FormulaireContactDAO::inserer(new FormulaireContact($idFormulaire, $name, $reasons[$reason], $description));
        });

        $message = "Raison : {$reasons[$reason]}\nNom : {$name}\nCourriel : {$email}\nTéléphone : {$phone}\nCommentaire : {$description}\n";
        sendFormNotification($sendEmailNotifications, $notificationEmail, $senderEmail, $email, 'Contact : ' . $reasons[$reason], $message);
        $this->afficherVue(true, 'Merci !', 'Msg-ok', escapeHtml('Votre message a bien été envoyé. Nous vous répondrons sous peu.'));
    }

    private function afficherVue(bool $resultat, string $titreMessage, string $classe, string $messageHtml): void
    {
        $this->afficher('contact', [
            'titre' => 'Contact',
            'css' => 'style_contact',
            'bootstrap' => 5,
            'resultat' => $resultat,
            'titreMessage' => $titreMessage,
            'classe' => $classe,
            'messageHtml' => $messageHtml,
        ]);
    }
}
