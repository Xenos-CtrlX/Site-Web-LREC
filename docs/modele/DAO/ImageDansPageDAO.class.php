<?php
declare(strict_types=1);

require_once __DIR__ . '/../ImageDansPage.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class ImageDansPageDAO
{
    private static function versObjet(array $ligne): ImageDansPage
    {
        return new ImageDansPage(
            (int) $ligne['pages_id'],
            (int) $ligne['images_id'],
            (int) $ligne['nb_occurences']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_images_dans_pages ORDER BY pages_id, images_id'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $pagesId, int $imagesId): ?ImageDansPage
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_images_dans_pages WHERE pages_id = :pages_id AND images_id = :images_id'
        );
        $requete->execute(['pages_id' => $pagesId, 'images_id' => $imagesId]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(ImageDansPage $imageDansPage): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'INSERT INTO tbl_images_dans_pages (pages_id, images_id, nb_occurences)
             VALUES (:pages_id, :images_id, :nb_occurences)'
        );
        return $requete->execute([
            'pages_id' => $imageDansPage->getPagesId(),
            'images_id' => $imageDansPage->getImagesId(),
            'nb_occurences' => $imageDansPage->getNbOccurences()
        ]);
    }

    public static function modifier(ImageDansPage $imageDansPage): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_images_dans_pages
                SET nb_occurences = :nb_occurences
              WHERE pages_id = :pages_id AND images_id = :images_id'
        );
        $requete->execute([
            'nb_occurences' => $imageDansPage->getNbOccurences(),
            'pages_id' => $imageDansPage->getPagesId(),
            'images_id' => $imageDansPage->getImagesId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $pagesId, int $imagesId): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_images_dans_pages WHERE pages_id = :pages_id AND images_id = :images_id'
        );
        $requete->execute(['pages_id' => $pagesId, 'images_id' => $imagesId]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParPagesId(int $pagesId): array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_images_dans_pages WHERE pages_id = :pagesId ORDER BY images_id'
        );
        $requete->execute(['pagesId' => $pagesId]);
        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }
}
