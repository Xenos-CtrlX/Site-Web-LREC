<?php
declare(strict_types=1);

require_once __DIR__ . '/../Telephone.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class TelephoneDAO
{
    private static function versObjet(array $ligne): Telephone
    {
        return new Telephone(
            (string) $ligne['telephone'],
            (int) $ligne['id']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_telephones ORDER BY telephone'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $id): ?Telephone
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_telephones WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(Telephone $telephone): int
    {
        $connexion = ConnexionBD::getInstance();
        $requete = $connexion->prepare(
            'INSERT INTO tbl_telephones (telephone)
             VALUES (:telephone)'
        );
        $requete->execute([
            'telephone' => $telephone->getTelephone()
        ]);
        $id = (int) $connexion->lastInsertId();
        $telephone->setId($id);
        return $id;
    }

    public static function modifier(Telephone $telephone): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_telephones
                SET telephone = :telephone
              WHERE id = :id'
        );
        $requete->execute([
            'telephone' => $telephone->getTelephone(),
            'id' => $telephone->getId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_telephones WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParTelephone(string $telephone): ?Telephone
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_telephones WHERE telephone = :telephone'
        );
        $requete->execute(['telephone' => $telephone]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function obtenirOuCreer(string $telephone): Telephone
    {
        $existant = self::chercherParTelephone($telephone);
        if ($existant !== null) {
            return $existant;
        }
        $nouveau = new Telephone($telephone);
        self::inserer($nouveau);
        return $nouveau;
    }
}
