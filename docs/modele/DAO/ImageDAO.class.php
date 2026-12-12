<?php
declare(strict_types=1);

require_once __DIR__ . '/../Image.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class ImageDAO
{
    private static function versObjet(array $ligne): Image
    {
        return new Image(
            (string) $ligne['nom'],
            (int) $ligne['types_fichiers_id'],
            (int) $ligne['taille'],
            (int) $ligne['hauteur'],
            (int) $ligne['largeur'],
            (int) $ligne['id']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_images ORDER BY nom'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $id): ?Image
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_images WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(Image $image): int
    {
        $connexion = ConnexionBD::getInstance();
        $requete = $connexion->prepare(
            'INSERT INTO tbl_images (nom, types_fichiers_id, taille, hauteur, largeur)
             VALUES (:nom, :types_fichiers_id, :taille, :hauteur, :largeur)'
        );
        $requete->execute([
            'nom' => $image->getNom(),
            'types_fichiers_id' => $image->getTypesFichiersId(),
            'taille' => $image->getTaille(),
            'hauteur' => $image->getHauteur(),
            'largeur' => $image->getLargeur()
        ]);
        $id = (int) $connexion->lastInsertId();
        $image->setId($id);
        return $id;
    }

    public static function modifier(Image $image): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_images
                SET nom = :nom,
                    types_fichiers_id = :types_fichiers_id,
                    taille = :taille,
                    hauteur = :hauteur,
                    largeur = :largeur
              WHERE id = :id'
        );
        $requete->execute([
            'nom' => $image->getNom(),
            'types_fichiers_id' => $image->getTypesFichiersId(),
            'taille' => $image->getTaille(),
            'hauteur' => $image->getHauteur(),
            'largeur' => $image->getLargeur(),
            'id' => $image->getId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_images WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParNom(string $nom): ?Image
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_images WHERE nom = :nom'
        );
        $requete->execute(['nom' => $nom]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }
}
