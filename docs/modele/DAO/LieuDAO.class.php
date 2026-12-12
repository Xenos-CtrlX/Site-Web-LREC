<?php
declare(strict_types=1);

require_once __DIR__ . '/../Lieu.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class LieuDAO
{
    private static function versObjet(array $ligne): Lieu
    {
        return new Lieu(
            (string) $ligne['lieu'],
            (int) $ligne['id']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_lieux ORDER BY lieu'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $id): ?Lieu
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_lieux WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(Lieu $lieu): int
    {
        $connexion = ConnexionBD::getInstance();
        $requete = $connexion->prepare(
            'INSERT INTO tbl_lieux (lieu)
             VALUES (:lieu)'
        );
        $requete->execute([
            'lieu' => $lieu->getLieu()
        ]);
        $id = (int) $connexion->lastInsertId();
        $lieu->setId($id);
        return $id;
    }

    public static function modifier(Lieu $lieu): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_lieux
                SET lieu = :lieu
              WHERE id = :id'
        );
        $requete->execute([
            'lieu' => $lieu->getLieu(),
            'id' => $lieu->getId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_lieux WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParLieu(string $lieu): ?Lieu
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_lieux WHERE lieu = :lieu'
        );
        $requete->execute(['lieu' => $lieu]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }
}
