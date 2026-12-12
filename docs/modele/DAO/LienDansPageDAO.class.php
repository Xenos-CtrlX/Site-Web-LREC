<?php
declare(strict_types=1);

require_once __DIR__ . '/../LienDansPage.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class LienDansPageDAO
{
    private static function versObjet(array $ligne): LienDansPage
    {
        return new LienDansPage(
            (int) $ligne['pages_id'],
            (int) $ligne['urls_id'],
            (int) $ligne['nb_occurences']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_liens_dans_pages ORDER BY pages_id, urls_id'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $pagesId, int $urlsId): ?LienDansPage
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_liens_dans_pages WHERE pages_id = :pages_id AND urls_id = :urls_id'
        );
        $requete->execute(['pages_id' => $pagesId, 'urls_id' => $urlsId]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(LienDansPage $lienDansPage): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'INSERT INTO tbl_liens_dans_pages (pages_id, urls_id, nb_occurences)
             VALUES (:pages_id, :urls_id, :nb_occurences)'
        );
        return $requete->execute([
            'pages_id' => $lienDansPage->getPagesId(),
            'urls_id' => $lienDansPage->getUrlsId(),
            'nb_occurences' => $lienDansPage->getNbOccurences()
        ]);
    }

    public static function modifier(LienDansPage $lienDansPage): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_liens_dans_pages
                SET nb_occurences = :nb_occurences
              WHERE pages_id = :pages_id AND urls_id = :urls_id'
        );
        $requete->execute([
            'nb_occurences' => $lienDansPage->getNbOccurences(),
            'pages_id' => $lienDansPage->getPagesId(),
            'urls_id' => $lienDansPage->getUrlsId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $pagesId, int $urlsId): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_liens_dans_pages WHERE pages_id = :pages_id AND urls_id = :urls_id'
        );
        $requete->execute(['pages_id' => $pagesId, 'urls_id' => $urlsId]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParPagesId(int $pagesId): array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_liens_dans_pages WHERE pages_id = :pagesId ORDER BY urls_id'
        );
        $requete->execute(['pagesId' => $pagesId]);
        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }
}
