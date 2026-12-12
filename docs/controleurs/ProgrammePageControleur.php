<?php

declare(strict_types=1);

/**
 * Base des cinq pages de programme (Éducatif, Club Techno, Sport, Entrepreneuriat, Camp).
 *
 * Toutes utilisent le MÊME gabarit (vues/programme.php), construit sur le modèle de la page « À propos » :
 * introduction photo + texte, blocs bleus et bleu clair, cartes de couleur, listes, puis lien vers l'horaire et appel à l'action.
 * Chaque contrôleur enfant ne fournit que le CONTENU (textes, photos, sections) : voir EducatifControleur.
 *
 * Sections possibles dans $contenu['sections'] (affichées dans l'ordre) :
 *   ['type' => 'bloc',   'fond' => 'blue'|'sky', 'titre' => …, 'texte' => …, 'photos' => [[src, alt], …],
 *                        'items' => [['titre' => …, 'texte' => …], …]]
 *   ['type' => 'liste',  'titre' => …, 'texte' => …, 'items' => ['…', '…']]
 *   ['type' => 'cartes', 'titre' => …, 'fond' => 'camp' (facultatif : arrière-plan photo), 'items' => [['titre' => …, 'texte' => …, 'photo' => …], …]]
 *
 * HORAIRES : affichés seulement à la fin de la page (section « Horaire »), jamais dans l'introduction.
 * Les dates de session viennent de tbl_programmes (« Programmes du site ») et les lignes du tableau
 * de tbl_horaires (onglet « Horaires » de l'administration) : tout est modifiable par l'administrateur.
 * Le bouton de la section ouvre la page Horaire (calendrier du mois) sur ce programme.
 */
abstract class ProgrammePageControleur extends Controleur
{
    /**
     * Les cinq programmes : action du routeur => [libellé, classe du bouton, mot qui identifie le programme
     * dans tbl_programmes, clé du programme dans la liste déroulante de la page Horaire].
     */
    public const PROGRAMMES = [
        'educatif' => ['libelle' => 'Programmes éducatifs', 'bouton' => 'btn-sky', 'mot' => 'duca', 'horaire' => 'educatif'],
        'club_techno' => ['libelle' => 'Club Techno', 'bouton' => 'btn-yellow', 'mot' => 'techno', 'horaire' => 'techno'],
        'sport' => ['libelle' => 'Sports et loisirs', 'bouton' => 'btn-pink', 'mot' => 'sport', 'horaire' => 'sport'],
        'entrepreneuriat' => ['libelle' => 'Entrepreneuriat jeunesse', 'bouton' => 'btn-green', 'mot' => 'entrepren', 'horaire' => 'entrepreneur'],
        'camp' => ['libelle' => 'Camps de jour', 'bouton' => 'btn-blue', 'mot' => 'camp', 'horaire' => 'camp'],
    ];

    /** Lien vers la page Horaire, ouverte directement sur le programme. */
    public static function lienHoraire(string $action): string
    {
        return 'index.php?action=horaire&prog=' . rawurlencode(self::PROGRAMMES[$action]['horaire']);
    }

    protected function afficherProgramme(string $action, array $contenu): void
    {
        // Le programme dans la base sert au lien d'inscription et aux dates de session.
        // Si la base est indisponible, la page s'affiche quand même.
        $programme = null;
        try {
            $mot = self::PROGRAMMES[$action]['mot'];
            foreach (ProgrammeDAO::chercherActifs() as $p) {
                if (str_contains(mb_strtolower($p->getNom()), $mot)) {
                    $programme = $p;
                    break;
                }
            }
        } catch (Throwable $e) {
            $programme = null;
        }

        // Lignes d'horaire de ce programme (onglet « Horaires » de l'administration).
        $horaires = [];
        if ($programme !== null) {
            try {
                $horaires = HoraireDAO::chercherTousParProgramme()[$programme->getId()] ?? [];
            } catch (Throwable $e) {
                $horaires = [];
            }
        }

        $this->afficher('programme', $contenu + [
            'bootstrap' => 5,
            'action' => $action,
            'programme' => $programme,
            'horaires' => $horaires,
            'lienHoraire' => self::lienHoraire($action),
            'autres' => array_diff_key(self::PROGRAMMES, [$action => true]),
        ]);
    }
}
