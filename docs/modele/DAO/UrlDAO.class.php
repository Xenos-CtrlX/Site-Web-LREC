<?php
declare(strict_types=1);

require_once __DIR__ . '/../Url.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class UrlDAO
{
    private static function versObjet(array $ligne): Url
    {
        return new Url(
            (string) $ligne['url'],
            (string) $ligne['destination'],
            (int) $ligne['id']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_urls ORDER BY destination'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $id): ?Url
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_urls WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(Url $url): int
    {
        $connexion = ConnexionBD::getInstance();
        $requete = $connexion->prepare(
            'INSERT INTO tbl_urls (url, destination)
             VALUES (:url, :destination)'
        );
        $requete->execute([
            'url' => $url->getUrl(),
            'destination' => $url->getDestination()
        ]);
        $id = (int) $connexion->lastInsertId();
        $url->setId($id);
        return $id;
    }

    public static function modifier(Url $url): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_urls
                SET url = :url,
                    destination = :destination
              WHERE id = :id'
        );
        $requete->execute([
            'url' => $url->getUrl(),
            'destination' => $url->getDestination(),
            'id' => $url->getId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_urls WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParDestination(string $destination): ?Url
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_urls WHERE destination = :destination'
        );
        $requete->execute(['destination' => $destination]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }
}
