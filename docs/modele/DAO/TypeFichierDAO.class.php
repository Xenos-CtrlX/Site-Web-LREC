<?php
declare(strict_types=1);

require_once __DIR__ . '/../TypeFichier.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class TypeFichierDAO
{
    private static function versObjet(array $ligne): TypeFichier
    {
        return new TypeFichier(
            (string) $ligne['type'],
            (int) $ligne['id']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_types_fichiers ORDER BY type'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $id): ?TypeFichier
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_types_fichiers WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(TypeFichier $typeFichier): int
    {
        $connexion = ConnexionBD::getInstance();
        $requete = $connexion->prepare(
            'INSERT INTO tbl_types_fichiers (type)
             VALUES (:type)'
        );
        $requete->execute([
            'type' => $typeFichier->getType()
        ]);
        $id = (int) $connexion->lastInsertId();
        $typeFichier->setId($id);
        return $id;
    }

    public static function modifier(TypeFichier $typeFichier): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_types_fichiers
                SET type = :type
              WHERE id = :id'
        );
        $requete->execute([
            'type' => $typeFichier->getType(),
            'id' => $typeFichier->getId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_types_fichiers WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParType(string $type): ?TypeFichier
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_types_fichiers WHERE type = :type'
        );
        $requete->execute(['type' => $type]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }
}
