<?php

declare(strict_types=1);

class ProgrammesControleur extends Controleur
{
    /** Associe un programme à sa classe CSS et à sa page de détail (selon son nom). */
    public static function style(string $nom): array
    {
        $nom = mb_strtolower($nom);
        $correspondances = [
            'techno' => ['Tech', 'club_techno'],
            'éducati' => ['Edu', 'educatif'],
            'educati' => ['Edu', 'educatif'],
            'sport' => ['Spo', 'sport'],
            'entrepren' => ['Ent', 'entrepreneuriat'],
            'camp' => ['Camp', 'camp'],
        ];
        foreach ($correspondances as $mot => [$classe, $action]) {
            if (str_contains($nom, $mot)) {
                return ['classe' => $classe, 'action' => $action];
            }
        }
        return ['classe' => 'Edu', 'action' => null];
    }

    public function index(): void
    {
        $programmes = ProgrammeDAO::chercherActifs();
        $styles = [];
        foreach ($programmes as $p) {
            $styles[$p->getId()] = self::style($p->getNom());
        }
        $lieux = [];
        foreach (LieuDAO::chercherTous() as $lieu) {
            $lieux[$lieu->getId()] = $lieu->getLieu();
        }

        $this->afficher('programmes', [
            'titre' => 'Programmes',
            'css' => 'style_programmes',
            'bootstrap' => 5,
            'programmes' => $programmes,
            'styles' => $styles,
            'lieux' => $lieux,
        ]);
    }
}
