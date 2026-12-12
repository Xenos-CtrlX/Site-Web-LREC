<?php

declare(strict_types=1);

class CampControleur extends ProgrammePageControleur
{
    public function index(): void
    {
        $this->afficherProgramme('camp', [
            'titre' => 'Camps de jour',
            'css' => 'style_camp',
            'hero' => [
                'photo' => 'media/photos/photo20.jpeg',
                'alt' => 'Groupe de campeurs dans un parc intérieur',
                'h1' => 'Camp de jour',
                'sous' => 'Des camps qu\'on attend toute l\'année',
                'texte' => 'Apprendre, bouger, créer et partir en sortie chaque semaine : des journées pleines, encadrées et inoubliables, de la prématernelle au secondaire.',
            ],
            'sections' => [
                [
                    'type' => 'cartes', 'titre' => 'Activités', 'fond' => 'camp',
                    'items' => [
                        ['titre' => 'Ateliers éducatifs quotidiens', 'photo' => ['media/photos/photo9.jpeg', 'Atelier éducatif']],
                        ['titre' => 'Activités sportives', 'photo' => ['media/photos/photo12.jpeg', 'Sortie en canot']],
                        ['titre' => 'Ateliers technologiques', 'photo' => ['media/photos/photo6.jpeg', 'Atelier de robotique']],
                        ['titre' => 'Sorties hebdomadaires', 'photo' => ['media/photos/photo23.jpeg', 'Campeurs dans l’autobus scolaire']],
                    ],
                ],
                ['type' => 'bloc', 'fond' => 'blue', 'titre' => 'Pour prématernelle à secondaire'],
            ],
            'cta' => [
                'texte' => 'Aidez votre enfant à apprendre, découvrir et s\'épanouir grâce à nos activités éducatives, sportives et technologiques.',
                'boutons' => [['Inscrire mon enfant au camp', 'inscription', 'btn-pink'], ['Poser une question', 'contact', 'btn-sky']],
            ],
        ]);
    }
}
