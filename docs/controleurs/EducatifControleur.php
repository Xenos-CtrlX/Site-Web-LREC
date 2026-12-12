<?php

declare(strict_types=1);

class EducatifControleur extends ProgrammePageControleur
{
    public function index(): void
    {
        $this->afficherProgramme('educatif', [
            'titre' => 'Soutien scolaire et réussite éducative',
            'css' => 'style_educatif',
            'hero' => [
                'photo' => 'media/photos/photo16.jpeg',
                'alt' => 'Enfants qui lisent autour d’une table',
                'h1' => 'Programmes éducatifs',
                'sous' => 'Réussir à l\'école, ça s\'apprend',
                'texte' => 'Aide aux devoirs, tutorat, préparation aux examens : on accompagne votre enfant pas à pas. Il reprend confiance, gagne en autonomie et retrouve le goût d\'apprendre.',
            ],
            'sections' => [
                [
                    'type' => 'bloc', 'fond' => 'blue', 'titre' => 'Objectifs',
                    'texte' => 'Le Centre LREC collabore avec les parents, les écoles et les partenaires afin de promouvoir la réussite éducative, prévenir le décrochage scolaire et offrir aux jeunes un environnement encadré, stimulant et sécuritaire',
                    'photos' => [
                        ['media/photos/photo9.jpeg', 'Jeunes à des tables de travail'],
                        ['media/photos/photo15.jpeg', 'Deux jeunes qui travaillent ensemble'],
                        ['media/photos/photo14.jpeg', 'Enfants qui lisent sur une couverture'],
                    ],
                    'items' => [
                        ['titre' => 'Développer l’autonomie'],
                        ['titre' => 'Améliorer les résultats scolaires'],
                        ['titre' => 'Favoriser la persévérance'],
                    ],
                ],
                [
                    'type' => 'liste', 'titre' => 'Les activités proposées',
                    'items' => ['Aide aux devoirs', 'Tutorat personnalisé', 'Ateliers éducatifs', 'Préparation aux examens', 'Soutien aux transitions scolaires'],
                ],
                [
                    'type' => 'bloc', 'fond' => 'sky', 'titre' => 'Public cible',
                    'texte' => 'Le Centre LREC s’adresse aux élèves du primaire et du secondaire, aux nouveaux arrivants ainsi qu’aux jeunes qui rencontrent des difficultés scolaires et qui souhaitent bénéficier d’un accompagnement adapté à leurs besoins',
                    'items' => [
                        ['titre' => 'Primaire et secondaire'],
                        ['titre' => 'Nouveaux arrivants'],
                        ['titre' => 'Élèves en difficulté'],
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
