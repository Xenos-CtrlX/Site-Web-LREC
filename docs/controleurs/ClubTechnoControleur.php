<?php

declare(strict_types=1);

class ClubTechnoControleur extends ProgrammePageControleur
{
    public function index(): void
    {
        $this->afficherProgramme('club_techno', [
            'titre' => 'Club Techno',
            'css' => 'style_club_techno',
            'hero' => [
                'photo' => 'media/photos/photo1.jpeg',
                'alt' => 'Jeune avec un ordinateur portable',
                'h1' => 'Club Techno',
                'sous' => 'Crée • Programme • Innove',
                'texte' => 'Le labo où les jeunes du quartier deviennent inventeurs. Robots, code, impression 3D, gravure laser, intelligence artificielle : ici, on ne regarde pas la technologie, on la fabrique.',
            ],
            'sections' => [
                [
                    'type' => 'bloc', 'fond' => 'sky', 'titre' => 'Compétences',
                    'items' => [
                        ['titre' => 'Pensée logique'],
                        ['titre' => 'Créativité'],
                        ['titre' => 'Résolution de problèmes'],
                        ['titre' => 'Travail d\'équipe'],
                    ],
                ],
                [
                    'type' => 'liste', 'titre' => 'Ateliers',
                    'items' => [
                        'Robotique avec LEGO et robots éducatifs',
                        'Programmation avec Scratch et micro:bit',
                        'Impression 3D avec Tinkercad',
                        'Initiation à l\'intelligence artificielle',
                        'Énergies vertes (Panneaux solaires et éoliennes)',
                        'Sublimation (Création de produits personnalisés)',
                    ],
                ],
                [
                    'type' => 'bloc', 'fond' => 'blue', 'titre' => 'Format',
                    'photos' => [
                        ['media/photos/photo6.jpeg', 'Jeune qui assemble un robot LEGO'],
                        ['media/photos/photo9.jpeg', 'Atelier autour des tables'],
                        ['media/photos/photo15.jpeg', 'Deux jeunes qui réalisent un projet'],
                    ],
                    'items' => [
                        ['titre' => 'Sessions hebdomadaires'],
                        ['titre' => 'Ateliers pratiques'],
                        ['titre' => 'Projets concrets'],
                    ],
                ],
            ],
            'cta' => [
                'texte' => '',
                'boutons' => [['Inscrire mon enfant', 'inscription', 'btn-pink'], ['Poser une question', 'contact', 'btn-sky']],
            ],
        ]);
    }
}
