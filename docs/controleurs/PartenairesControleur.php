<?php

declare(strict_types=1);

class PartenairesControleur extends Controleur
{
    /**
     * Partenaires par catégorie. Pour ajouter un partenaire, ajoutez une ligne dans la bonne catégorie :
     *   ['nom' => …, 'description' => …, 'logo' => 'media/partenaires/xxx.png' (facultatif), 'url' => 'https://…' (facultatif)]
     * Pour une nouvelle catégorie, ajoutez un bloc avec 'titre', 'texte' et 'partenaires'.
     * Les noms ci-dessous sont des EXEMPLES À REMPLACER par les vrais partenaires du Centre LREC.
     */
    private function partenaires(): array
    {
        return [
            [
                'titre' => 'Écoles',
                'texte' => 'Nous travaillons avec les écoles du quartier pour soutenir la réussite éducative et prévenir le décrochage.',
                'partenaires' => [
                    ['nom' => 'École primaire (à confirmer)', 'description' => 'Référencement et suivi des élèves.'],
                    ['nom' => 'École secondaire (à confirmer)', 'description' => 'Soutien aux transitions scolaires.'],
                ],
            ],
            [
                'titre' => 'Organismes communautaires',
                'texte' => 'Ensemble, nous offrons aux jeunes et aux familles des services complémentaires.',
                'partenaires' => [
                    ['nom' => 'Organisme communautaire (à confirmer)', 'description' => 'Activités et services aux familles.'],
                    ['nom' => 'Services aux jeunes (à confirmer)', 'description' => 'Accompagnement des jeunes en difficulté.'],
                ],
            ],
            [
                'titre' => 'Partenaires institutionnels',
                'texte' => 'Des institutions et des bailleurs de fonds qui rendent nos programmes possibles.',
                'partenaires' => [
                    ['nom' => 'Ville de Laval (à confirmer)', 'description' => 'Soutien aux organismes du milieu.'],
                    ['nom' => 'Partenaire financier (à confirmer)', 'description' => 'Financement de programmes.'],
                ],
            ],
        ];
    }

    public function index(): void
    {
        $this->afficher('partenaires', [
            'titre' => 'Partenaires',
            'css' => 'style_partenaires',
            'bootstrap' => 5,
            'categories' => $this->partenaires(),
        ]);
    }
}
