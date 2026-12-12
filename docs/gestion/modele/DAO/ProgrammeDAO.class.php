<?php

declare(strict_types=1);

require_once __DIR__ . '/../Programme.classe.php';
require_once __DIR__ . '/connexionBD.class.php';

class ProgrammeDAO
{
    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT id, nom, description, lieux_id, date_de_debut, date_de_fin, status_id
             FROM tbl_programmes ORDER BY nom'
        );
        return $requete->fetchAll();
    }

    public static function chercherParId(int $id): ?array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT id, nom, description, lieux_id, date_de_debut, date_de_fin, status_id
             FROM tbl_programmes WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        $programme = $requete->fetch();
        return $programme ?: null;
    }

    public static function chercherAvecRecherche(string $recherche): array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT id, nom, description, lieux_id, date_de_debut, date_de_fin, status_id
             FROM tbl_programmes
             WHERE nom LIKE :recherche1 OR description LIKE :recherche2
             ORDER BY nom'
        );
        $motif = '%' . $recherche . '%';
        $requete->execute(['recherche1' => $motif, 'recherche2' => $motif]);
        return $requete->fetchAll();
    }

    public static function ajouter(
        string $nom,
        string $description,
        int $lieuxId,
        int $statusId,
        ?string $dateDeDebut,
        ?string $dateDeFin
    ): bool {
        $programme = new Programme(0, $nom, $description, $lieuxId, $statusId, $dateDeDebut, $dateDeFin);
        return self::inserer($programme);
    }

    public static function inserer(Programme $programme): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'INSERT INTO tbl_programmes (nom, description, lieux_id, status_id, date_de_debut, date_de_fin)
             VALUES (:nom, :description, :lieuxId, :statusId, :dateDeDebut, :dateDeFin)'
        );
        return $requete->execute([
            'nom' => $programme->getNom(),
            'description' => $programme->getDescription(),
            'lieuxId' => $programme->getLieuxId(),
            'statusId' => $programme->getStatusId(),
            'dateDeDebut' => $programme->getDateDeDebut() ?: null,
            'dateDeFin' => $programme->getDateDeFin() ?: null,
        ]);
    }

    public static function modifier(
        int $id,
        string $nom,
        string $description,
        int $lieuxId,
        int $statusId,
        ?string $dateDeDebut,
        ?string $dateDeFin
    ): bool {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_programmes
             SET nom = :nom, description = :description, lieux_id = :lieuxId, status_id = :statusId,
                 date_de_debut = :dateDeDebut, date_de_fin = :dateDeFin
             WHERE id = :id'
        );
        return $requete->execute([
            'nom' => $nom,
            'description' => $description,
            'lieuxId' => $lieuxId,
            'statusId' => $statusId,
            'dateDeDebut' => $dateDeDebut ?: null,
            'dateDeFin' => $dateDeFin ?: null,
            'id' => $id,
        ]);
    }

    public static function mettreAJour(Programme $programme): bool
    {
        return self::modifier(
            $programme->getId(),
            $programme->getNom(),
            $programme->getDescription(),
            $programme->getLieuxId(),
            $programme->getStatusId(),
            $programme->getDateDeDebut(),
            $programme->getDateDeFin()
        );
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_programmes WHERE id = :id'
        );
        return $requete->execute(['id' => $id]);
    }
}