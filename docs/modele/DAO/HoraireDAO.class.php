<?php

declare(strict_types=1);

/**
 * Accès à la table tbl_horaires : les lignes des tableaux de la page « Horaires ».
 *
 * Structure modulable : chaque programme a autant de lignes qu'il faut
 * (jour, heure de début, heure de fin, activité, groupe d'âge, ordre d'affichage).
 * L'administrateur les ajoute, modifie et supprime dans gestion/administration.php (onglet « Horaires »).
 *
 * Utilisé par le site public ET par l'espace gestion : la classe ConnexionBD est celle
 * que la page appelante a chargée.
 */
class HoraireDAO
{
    public const A_CONFIRMER = 'À confirmer';

    private const SELECT = 'SELECT h.*, p.nom AS programme
                            FROM tbl_horaires h
                            JOIN tbl_programmes p ON p.id = h.programmes_id';

    private const ORDRE = 'ORDER BY h.programmes_id, h.ordre, h.heure_debut, h.id';

    /** Toutes les lignes. */
    public static function chercherTous(): array
    {
        return ConnexionBD::getInstance()->query(self::SELECT . ' ' . self::ORDRE)->fetchAll();
    }

    /** Toutes les lignes, classées par programme : [programmes_id => [ligne, ligne…]]. */
    public static function chercherTousParProgramme(): array
    {
        $groupes = [];
        foreach (self::chercherTous() as $ligne) {
            $groupes[(int) $ligne['programmes_id']][] = $ligne;
        }
        return $groupes;
    }

    /** [id => nom] des programmes, pour la liste déroulante de l'administration. */
    public static function listeProgrammes(): array
    {
        $liste = [];
        foreach (ConnexionBD::getInstance()->query('SELECT id, nom FROM tbl_programmes ORDER BY id') as $ligne) {
            $liste[(int) $ligne['id']] = $ligne['nom'];
        }
        return $liste;
    }

    /** « 16 h 00 – 17 h 30 », « 16 h 00 » ou « À confirmer ». */
    public static function heures(array $ligne): string
    {
        $format = static fn(?string $h): string => $h ? str_replace(':', ' h ', substr($h, 0, 5)) : '';
        $debut = $format($ligne['heure_debut'] ?? null);
        $fin = $format($ligne['heure_fin'] ?? null);
        if ($debut !== '' && $fin !== '') {
            return $debut . ' – ' . $fin;
        }
        return $debut !== '' ? $debut : self::A_CONFIRMER;
    }

    /**
     * Lit le texte du champ « jour » pour le calendrier du mois.
     * Exemples : « Lundi » → [1] ; « Lundi au jeudi » → [1,2,3,4] ; « Lundi et mercredi » → [1,3] ;
     * « Fin de semaine » → [6,7] ; « Un dimanche par mois » → [7] + mensuel (1er dimanche du mois).
     * Retourne ['jours' => [1..7], 'mensuel' => bool]. Un texte non reconnu donne une liste vide
     * (la ligne reste dans le tableau, mais n'apparaît pas dans le calendrier).
     */
    public static function joursSemaine(string $jour): array
    {
        $texte = mb_strtolower($jour);
        $noms = ['lundi' => 1, 'mardi' => 2, 'mercredi' => 3, 'jeudi' => 4, 'vendredi' => 5, 'samedi' => 6, 'dimanche' => 7];
        $mensuel = str_contains($texte, 'par mois');

        if (preg_match('/tous les jours|chaque jour/u', $texte)) {
            return ['jours' => [1, 2, 3, 4, 5, 6, 7], 'mensuel' => false];
        }
        if (str_contains($texte, 'fin de semaine')) {
            return ['jours' => [6, 7], 'mensuel' => $mensuel];
        }
        $motif = implode('|', array_keys($noms));
        if (preg_match('/(' . $motif . ')s?\s+(?:au|à)\s+(' . $motif . ')/u', $texte, $m)) {
            $debut = $noms[$m[1]];
            $fin = $noms[$m[2]];
            $jours = [];
            for ($j = $debut; ; $j = $j % 7 + 1) {
                $jours[] = $j;
                if ($j === $fin) {
                    break;
                }
            }
            return ['jours' => $jours, 'mensuel' => $mensuel];
        }
        $jours = [];
        foreach ($noms as $nom => $numero) {
            if (preg_match('/\b' . $nom . 's?\b/u', $texte)) {
                $jours[] = $numero;
            }
        }
        return ['jours' => $jours, 'mensuel' => $mensuel];
    }

    /**
     * Valide et nettoie les champs envoyés par le formulaire de l'administration.
     * Lance une InvalidArgumentException avec un message lisible si un champ est invalide.
     */
    public static function nettoyer(array $post): array
    {
        $texte = static fn(string $champ): string => trim((string) ($post[$champ] ?? ''));

        $programme = (int) ($post['programme'] ?? 0);
        if (!isset(self::listeProgrammes()[$programme])) {
            throw new InvalidArgumentException('Choisissez un programme.');
        }

        $jour = $texte('jour');
        $activite = $texte('activite');
        $groupe = $texte('groupe_age');
        if ($jour === '' || $activite === '') {
            throw new InvalidArgumentException('Le jour et l’activité sont obligatoires.');
        }
        if (mb_strlen($jour) > 60 || mb_strlen($activite) > 120 || mb_strlen($groupe) > 60) {
            throw new InvalidArgumentException('Un des textes est trop long.');
        }

        $heures = [];
        foreach (['heure_debut', 'heure_fin'] as $champ) {
            $valeur = $texte($champ);
            if ($valeur !== '' && !preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $valeur)) {
                throw new InvalidArgumentException('Heure invalide.');
            }
            $heures[$champ] = $valeur === '' ? null : $valeur;
        }
        if ($heures['heure_debut'] !== null && $heures['heure_fin'] !== null && $heures['heure_fin'] <= $heures['heure_debut']) {
            throw new InvalidArgumentException('L’heure de fin doit être après l’heure de début.');
        }
        if ($heures['heure_debut'] === null) {
            $heures['heure_fin'] = null; // pas d'heure de fin sans heure de début : « À confirmer »
        }

        return [
            'programmes_id' => $programme,
            'jour' => $jour,
            'heure_debut' => $heures['heure_debut'],
            'heure_fin' => $heures['heure_fin'],
            'activite' => $activite,
            'groupe_age' => $groupe === '' ? null : $groupe,
            'ordre' => max(0, min(999, (int) ($post['ordre'] ?? 0))),
        ];
    }

    public static function ajouter(array $donnees): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'INSERT INTO tbl_horaires (programmes_id, jour, heure_debut, heure_fin, activite, groupe_age, ordre)
             VALUES (:programmes_id, :jour, :heure_debut, :heure_fin, :activite, :groupe_age, :ordre)'
        );
        return $requete->execute($donnees);
    }

    public static function modifier(int $id, array $donnees): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_horaires
                SET programmes_id = :programmes_id, jour = :jour, heure_debut = :heure_debut,
                    heure_fin = :heure_fin, activite = :activite, groupe_age = :groupe_age, ordre = :ordre
              WHERE id = :id'
        );
        return $requete->execute($donnees + ['id' => $id]);
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare('DELETE FROM tbl_horaires WHERE id = :id');
        return $requete->execute(['id' => $id]);
    }
}
