<?php
declare(strict_types=1);

require_once __DIR__ . '/../Inscription.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class InscriptionDAO
{
    private static function versObjet(array $ligne): Inscription
    {
        return new Inscription(
            (int) $ligne['formulaires_id'],
            (int) $ligne['programmes_id']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_inscriptions ORDER BY formulaires_id, programmes_id'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $formulairesId, int $programmesId): ?Inscription
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_inscriptions WHERE formulaires_id = :formulaires_id AND programmes_id = :programmes_id'
        );
        $requete->execute(['formulaires_id' => $formulairesId, 'programmes_id' => $programmesId]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(Inscription $inscription): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'INSERT INTO tbl_inscriptions (formulaires_id, programmes_id)
             VALUES (:formulaires_id, :programmes_id)'
        );
        return $requete->execute([
            'formulaires_id' => $inscription->getFormulairesId(),
            'programmes_id' => $inscription->getProgrammesId()
        ]);
    }

    public static function supprimer(int $formulairesId, int $programmesId): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_inscriptions WHERE formulaires_id = :formulaires_id AND programmes_id = :programmes_id'
        );
        $requete->execute(['formulaires_id' => $formulairesId, 'programmes_id' => $programmesId]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParProgrammesId(int $programmesId): array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_inscriptions WHERE programmes_id = :programmesId ORDER BY formulaires_id'
        );
        $requete->execute(['programmesId' => $programmesId]);
        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }
}
