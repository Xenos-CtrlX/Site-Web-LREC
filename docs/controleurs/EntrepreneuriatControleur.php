<?php

declare(strict_types=1);

class EntrepreneuriatControleur extends ProgrammePageControleur
{
    public function index(): void
    {
        $this->afficherProgramme('entrepreneuriat', [
            'titre' => 'Entrepreneuriat jeunesse',
            'css' => 'style_entrepreneuriat',
            'hero' => [
                'photo' => 'media/photos/photo21.jpeg',
                'alt' => 'Jeunes en atelier de création',
                'h1' => 'Entrepreneuriat Jeunesse',
                'sous' => 'Ton idée. Ton projet. Tes premiers revenus.',
                'texte' => 'Ici, on apprend l\'entrepreneuriat pour vrai : les jeunes fabriquent, présentent et vendent leurs propres créations. Un premier pas concret vers l\'autonomie.',
            ],
            'sections' => [
                [
                    'type' => 'liste', 'titre' => 'Ateliers',
                    'items' => ['Barbier', 'Fabrication de chandelles', 'Savon', 'Sublimation', 'Artisanat'],
                ],
                [
                    'type' => 'bloc', 'fond' => 'blue', 'titre' => 'Objectifs',
                    'texte' => 'Les activités du Centre LREC visent à favoriser le développement personnel des jeunes, tout en renforçant leur discipline, leur confiance en soi et leur esprit d’équipe.',
                    'items' => [
                        ['titre' => 'Apprentissage par la pratique'],
                        ['titre' => 'Projets réels'],
                        ['titre' => 'Possibilité de vendre'],
                    ],
                ],
            ],
            'cta' => [
                'texte' => 'Aidez votre enfant à apprendre, découvrir et s\'épanouir grâce à nos activités éducatives, sportives et technologiques.',
                'boutons' => [['Rejoindre le programme', 'inscription', 'btn-pink'], ['Proposer un projet', 'contact', 'btn-sky']],
            ],
        ]);
    }
}
