<?php

declare(strict_types=1);

class AProposControleur extends Controleur
{
    public function index(): void
    {
        $this->afficher('a_propos', [
            'titre' => 'À Propos',
            'css' => 'style_a_propos',
            'bootstrap' => 5,
        ]);
    }
}
