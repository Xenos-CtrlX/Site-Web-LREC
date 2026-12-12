<?php

declare(strict_types=1);

class HoraireControleur extends Controleur
{
    public function index(): void
    {
        // Les horaires viennent de la base de données (tbl_horaires), gérés par l'administrateur.
        // Si la base n'est pas disponible, la vue affiche les horaires d'exemple (mockup) : jamais de page vide.
        $programmes = [];
        $horaires = [];
        $erreurBD = false;
        try {
            $programmes = ProgrammeDAO::chercherActifs();
            $horaires = HoraireDAO::chercherTousParProgramme();
        } catch (Throwable $e) {
            $erreurBD = true;
        }

        $this->afficher('horaire', [
            'titre' => 'Horaires d\'activités',
            'css' => 'style_horaire',
            'bootstrap' => 5,
            'programmes' => $programmes,
            'horaires' => $horaires,
            'erreurBD' => $erreurBD,
        ]);
    }
}
