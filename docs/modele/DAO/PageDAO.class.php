<?php
declare(strict_types=1);

require_once __DIR__ . '/../Page.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class PageDAO
{
    private static function versObjet(array $ligne): Page
    {
        return new Page(
            (string) $ligne['titre'],
            (int) $ligne['status_id'],
            (int) $ligne['id']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_pages ORDER BY titre'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $id): ?Page
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_pages WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(Page $page): int
    {
        $connexion = ConnexionBD::getInstance();
        $requete = $connexion->prepare(
            'INSERT INTO tbl_pages (titre, status_id)
             VALUES (:titre, :status_id)'
        );
        $requete->execute([
            'titre' => $page->getTitre(),
            'status_id' => $page->getStatusId()
        ]);
        $id = (int) $connexion->lastInsertId();
        $page->setId($id);
        return $id;
    }

    public static function modifier(Page $page): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_pages
                SET titre = :titre,
                    status_id = :status_id
              WHERE id = :id'
        );
        $requete->execute([
            'titre' => $page->getTitre(),
            'status_id' => $page->getStatusId(),
            'id' => $page->getId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_pages WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParTitre(string $titre): ?Page
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_pages WHERE titre = :titre'
        );
        $requete->execute(['titre' => $titre]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }
}
