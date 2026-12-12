<?php

declare(strict_types=1);

class SportControleur extends ProgrammePageControleur
{
    public function index(): void
    {
        $this->afficherProgramme('sport', [
            'titre' => 'Sport et loisirs',
            'css' => 'style_sport',
            'hero' => [
                'photo' => 'media/photos/photo10.jpeg',
                'alt' => 'Jeunes sur un parcours d’obstacles',
                'h1' => 'Sport et loisirs',
                'sous' => 'Bouger, se dépasser et s’amuser',
                'texte' => 'Boxe, soccer, basket, arts martiaux, bootcamp : des activités encadrées pour se dépenser, gagner en discipline et bâtir sa confiance, en équipe.',
            ],
            'sections' => [
                [
                    'type' => 'liste', 'titre' => 'Activités',
                    'items' => ['Gym', 'Boxe', 'Arts martiaux', 'Soccer', 'Basketball', 'Bootcamp', 'Sorties récréatives'],
                ],
                [
                    'type' => 'bloc', 'fond' => 'blue', 'titre' => 'Objectifs',
                    'texte' => 'Les activités sportives du Centre LREC visent à favoriser le développement physique et personnel des jeunes, tout en renforçant leur discipline, leur confiance en soi et leur esprit d’équipe.',
                    'photos' => [
                        ['media/photos/photo11.jpeg', 'Jeune sur un mur d’escalade'],
                        ['media/photos/photo13.jpeg', 'Parcours d’obstacles en plein air'],
                        ['media/photos/photo5.jpeg', 'Partie de tennis de table au parc'],
                    ],
                    'items' => [
                        ['titre' => 'Santé physique', 'texte' => 'Améliorer sa forme et rester actif'],
                        ['titre' => 'Discipline', 'texte' => 'Respecter les règles et persévérer.'],
                        ['titre' => 'Confiance', 'texte' => 'Croire en ses capacités et dépasser ses limites.'],
                        ['titre' => 'Esprit d’équipe', 'texte' => 'Collaborer et s’entraider avec les autres.'],
                    ],
                ],
            ],
            'cta' => [
                'texte' => 'Aidez votre enfant à apprendre, découvrir et s\'épanouir grâce à nos activités éducatives, sportives et technologiques.',
                'boutons' => [['Inscrire mon enfant', 'inscription', 'btn-pink'], ['Poser une question', 'contact', 'btn-sky']],
            ],
        ]);
    }
}
