<?php
declare(strict_types=1);

require_once __DIR__ . '/../NatureEnvoi.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class NatureEnvoiDAO
{
    private static function versObjet(array $ligne): NatureEnvoi
    {
        return new NatureEnvoi(
            (string) $ligne['nature'],
            (int) $ligne['id']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_natures_envois ORDER BY nature'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $id): ?NatureEnvoi
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_natures_envois WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(NatureEnvoi $natureEnvoi): int
    {
        $connexion = ConnexionBD::getInstance();
        $requete = $connexion->prepare(
            'INSERT INTO tbl_natures_envois (nature)
             VALUES (:nature)'
        );
        $requete->execute([
            'nature' => $natureEnvoi->getNature()
        ]);
        $id = (int) $connexion->lastInsertId();
        $natureEnvoi->setId($id);
        return $id;
    }

    public static function modifier(NatureEnvoi $natureEnvoi): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_natures_envois
                SET nature = :nature
              WHERE id = :id'
        );
        $requete->execute([
            'nature' => $natureEnvoi->getNature(),
            'id' => $natureEnvoi->getId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_natures_envois WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParNature(string $nature): ?NatureEnvoi
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_natures_envois WHERE nature = :nature'
        );
        $requete->execute(['nature' => $nature]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }
}
