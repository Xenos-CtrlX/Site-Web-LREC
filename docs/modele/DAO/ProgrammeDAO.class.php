<?php
declare(strict_types=1);

require_once __DIR__ . '/../Programme.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class ProgrammeDAO
{
    private static function versObjet(array $ligne): Programme
    {
        return new Programme(
            (string) $ligne['nom'],
            (string) $ligne['description'],
            (int) $ligne['lieux_id'],
            (string) $ligne['date_de_debut'],
            (string) $ligne['date_de_fin'],
            (int) $ligne['status_id'],
            (int) $ligne['id']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_programmes ORDER BY nom'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $id): ?Programme
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_programmes WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(Programme $programme): int
    {
        $connexion = ConnexionBD::getInstance();
        $requete = $connexion->prepare(
            'INSERT INTO tbl_programmes (nom, description, lieux_id, date_de_debut, date_de_fin, status_id)
             VALUES (:nom, :description, :lieux_id, :date_de_debut, :date_de_fin, :status_id)'
        );
        $requete->execute([
            'nom' => $programme->getNom(),
            'description' => $programme->getDescription(),
            'lieux_id' => $programme->getLieuxId(),
            'date_de_debut' => $programme->getDateDeDebut(),
            'date_de_fin' => $programme->getDateDeFin(),
            'status_id' => $programme->getStatusId()
        ]);
        $id = (int) $connexion->lastInsertId();
        $programme->setId($id);
        return $id;
    }

    public static function modifier(Programme $programme): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_programmes
                SET nom = :nom,
                    description = :description,
                    lieux_id = :lieux_id,
                    date_de_debut = :date_de_debut,
                    date_de_fin = :date_de_fin,
                    status_id = :status_id
              WHERE id = :id'
        );
        $requete->execute([
            'nom' => $programme->getNom(),
            'description' => $programme->getDescription(),
            'lieux_id' => $programme->getLieuxId(),
            'date_de_debut' => $programme->getDateDeDebut(),
            'date_de_fin' => $programme->getDateDeFin(),
            'status_id' => $programme->getStatusId(),
            'id' => $programme->getId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_programmes WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParNom(string $nom): ?Programme
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_programmes WHERE nom = :nom'
        );
        $requete->execute(['nom' => $nom]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function chercherActifs(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            "SELECT p.* FROM tbl_programmes p
             JOIN tbl_status s ON s.id = p.status_id
             WHERE s.status = 'actif'
             ORDER BY p.date_de_debut"
        );
        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    /** Recherche par nom ou description (administration). */
    public static function rechercher(string $terme): array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_programmes
             WHERE nom LIKE :terme1 OR description LIKE :terme2
             ORDER BY nom'
        );
        $motif = '%' . $terme . '%';
        $requete->execute(['terme1' => $motif, 'terme2' => $motif]);
        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }
}
