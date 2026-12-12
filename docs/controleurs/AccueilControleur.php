<?php

declare(strict_types=1);

class AccueilControleur extends Controleur
{
    public function index(): void
    {
        $this->afficher('accueil', [
            'titre' => 'Accueil',
            'css' => 'style_index',
            'bootstrap' => 5,
        ]);
    }
}
