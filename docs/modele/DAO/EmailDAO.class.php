<?php
declare(strict_types=1);

require_once __DIR__ . '/../Email.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class EmailDAO
{
    private static function versObjet(array $ligne): Email
    {
        return new Email(
            (string) $ligne['email'],
            (int) $ligne['id']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_emails ORDER BY email'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $id): ?Email
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_emails WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(Email $email): int
    {
        $connexion = ConnexionBD::getInstance();
        $requete = $connexion->prepare(
            'INSERT INTO tbl_emails (email)
             VALUES (:email)'
        );
        $requete->execute([
            'email' => $email->getEmail()
        ]);
        $id = (int) $connexion->lastInsertId();
        $email->setId($id);
        return $id;
    }

    public static function modifier(Email $email): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_emails
                SET email = :email
              WHERE id = :id'
        );
        $requete->execute([
            'email' => $email->getEmail(),
            'id' => $email->getId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_emails WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParEmail(string $email): ?Email
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_emails WHERE email = :email'
        );
        $requete->execute(['email' => $email]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function obtenirOuCreer(string $email): Email
    {
        $existant = self::chercherParEmail($email);
        if ($existant !== null) {
            return $existant;
        }
        $nouveau = new Email($email);
        self::inserer($nouveau);
        return $nouveau;
    }
}
