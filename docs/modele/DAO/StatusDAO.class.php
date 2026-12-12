<?php
declare(strict_types=1);

require_once __DIR__ . '/../Status.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class StatusDAO
{
    private static function versObjet(array $ligne): Status
    {
        return new Status(
            (string) $ligne['status'],
            (int) $ligne['id']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_status ORDER BY status'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $id): ?Status
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_status WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(Status $status): int
    {
        $connexion = ConnexionBD::getInstance();
        $requete = $connexion->prepare(
            'INSERT INTO tbl_status (status)
             VALUES (:status)'
        );
        $requete->execute([
            'status' => $status->getStatus()
        ]);
        $id = (int) $connexion->lastInsertId();
        $status->setId($id);
        return $id;
    }

    public static function modifier(Status $status): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_status
                SET status = :status
              WHERE id = :id'
        );
        $requete->execute([
            'status' => $status->getStatus(),
            'id' => $status->getId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_status WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParStatus(string $status): ?Status
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_status WHERE status = :status'
        );
        $requete->execute(['status' => $status]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }
}
