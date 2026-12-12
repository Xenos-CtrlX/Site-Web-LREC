<?php
declare(strict_types=1);

require_once __DIR__ . '/../Modification.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class ModificationDAO
{
    private static function versObjet(array $ligne): Modification
    {
        return new Modification(
            (int) $ligne['pages_id'],
            (string) $ligne['temps_modif'],
            (int) $ligne['id']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_modifications ORDER BY temps_modif DESC'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $id): ?Modification
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_modifications WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(Modification $modification): int
    {
        $connexion = ConnexionBD::getInstance();
        $requete = $connexion->prepare(
            'INSERT INTO tbl_modifications (pages_id, temps_modif)
             VALUES (:pages_id, :temps_modif)'
        );
        $requete->execute([
            'pages_id' => $modification->getPagesId(),
            'temps_modif' => $modification->getTempsModif()
        ]);
        $id = (int) $connexion->lastInsertId();
        $modification->setId($id);
        return $id;
    }

    public static function modifier(Modification $modification): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_modifications
                SET pages_id = :pages_id,
                    temps_modif = :temps_modif
              WHERE id = :id'
        );
        $requete->execute([
            'pages_id' => $modification->getPagesId(),
            'temps_modif' => $modification->getTempsModif(),
            'id' => $modification->getId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_modifications WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParPagesId(int $pagesId): array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_modifications WHERE pages_id = :pagesId ORDER BY temps_modif DESC'
        );
        $requete->execute(['pagesId' => $pagesId]);
        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }
}
