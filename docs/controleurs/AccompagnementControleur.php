<?php

declare(strict_types=1);

class AccompagnementControleur extends Controleur
{
    public function index(): void
    {
        $this->afficher('accompagnement', [
            'titre' => 'Accompagnement',
            'css' => 'style_accompagnement',
            'bootstrap' => 5,
        ]);
    }
}
