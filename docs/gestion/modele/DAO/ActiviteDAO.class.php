<?php

declare(strict_types=1);

require_once __DIR__ . '/../Activite.classe.php';
require_once __DIR__ . '/connexionBD.class.php';

class ActiviteDAO
{
    // Nombre d'inscrits qui comptent : les annulees ne prennent pas de place.
    public static function compterInscrits(int $idActivite): int
    {
        $requete = ConnexionBD::getInstance()->prepare(
            "SELECT COUNT(*) FROM Inscription WHERE ID_Activite = :id AND Statut <> 'annulée'"
        );
        $requete->execute(['id' => $idActivite]);
        return (int)$requete->fetchColumn();
    }

    public static function placesRestantes(int $idActivite): int
    {
        $activite = self::chercherParId($idActivite);
        if (!$activite) return 0;
        return max(0, (int)$activite['Places_Max'] - self::compterInscrits($idActivite));
    }

    public static function chercherToutes(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            "SELECT ID_Activite, Nom_Activite, Lieu, Statut, Date_Debut, Date_Fin, Heure, Places_Max, Frequence, (SELECT COUNT(*) FROM Inscription i WHERE i.ID_Activite = Activite.ID_Activite AND i.Statut <> 'annulée') AS Nb_Inscrits FROM Activite ORDER BY ID_Activite"
        );
        return $requete->fetchAll();
    }

    public static function chercherParId(int $id): ?array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            "SELECT ID_Activite, Nom_Activite, Lieu, Statut, Date_Debut, Date_Fin, Heure, Places_Max, Frequence, (SELECT COUNT(*) FROM Inscription i WHERE i.ID_Activite = Activite.ID_Activite AND i.Statut <> 'annulée') AS Nb_Inscrits FROM Activite WHERE ID_Activite = :id"
        );
        $requete->execute(['id' => $id]);
        $activite = $requete->fetch();
        return $activite ?: null;
    }

    // Recherche par nom.
    public static function chercherAvecRecherche(string $recherche): array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            "SELECT ID_Activite, Nom_Activite, Lieu, Statut, Date_Debut, Date_Fin, Heure, Places_Max, Frequence, (SELECT COUNT(*) FROM Inscription i WHERE i.ID_Activite = Activite.ID_Activite AND i.Statut <> 'annulée') AS Nb_Inscrits FROM Activite WHERE Nom_Activite LIKE :recherche ORDER BY ID_Activite"
        );
        $requete->execute(['recherche' => '%' . $recherche . '%']);
        return $requete->fetchAll();
    }

    public static function chercherAvecFiltre(int $min, int $max): array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            "SELECT ID_Activite, Nom_Activite, Lieu, Statut, Date_Debut, Date_Fin, Heure, Places_Max, Frequence, (SELECT COUNT(*) FROM Inscription i WHERE i.ID_Activite = Activite.ID_Activite AND i.Statut <> 'annulée') AS Nb_Inscrits FROM Activite WHERE ID_Activite BETWEEN :min AND :max ORDER BY ID_Activite"
        );
        $requete->execute(['min' => $min, 'max' => $max]);
        return $requete->fetchAll();
    }

    public static function ajouter(string $nom, string $lieu, string $statut, ?string $dateDebut, ?string $dateFin, ?string $heure = null, int $placesMax = 20, string $frequence = '1x par semaine'): bool
    {
        $activite = new Activite(0, $nom, $lieu, $statut, $dateDebut, $dateFin, $heure, $placesMax, $frequence);
        return self::inserer($activite);
    }

    public static function inserer(Activite $activite): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'INSERT INTO Activite (Nom_Activite, Lieu, Statut, Date_Debut, Date_Fin, Heure, Places_Max, Frequence)
             VALUES (:nom, :lieu, :statut, :dateDebut, :dateFin, :heure, :placesMax, :frequence)'
        );
        return $requete->execute([
            'nom' => $activite->getNomActivite(),
            'lieu' => $activite->getLieu(),
            'statut' => $activite->getStatut(),
            'dateDebut' => $activite->getDateDebut() ?: null,
            'dateFin' => $activite->getDateFin() ?: null,
            'heure' => $activite->getHeure() ?: null,
            'placesMax' => $activite->getPlacesMax(),
            'frequence' => $activite->getFrequence()
        ]);
    }

    public static function modifier(int $id, string $nom, string $lieu, string $statut, ?string $dateDebut, ?string $dateFin, ?string $heure = null, int $placesMax = 20, string $frequence = '1x par semaine'): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE Activite
             SET Nom_Activite = :nom, Lieu = :lieu, Statut = :statut,
                 Date_Debut = :dateDebut, Date_Fin = :dateFin, Heure = :heure,
                 Places_Max = :placesMax, Frequence = :frequence
             WHERE ID_Activite = :id'
        );
        return $requete->execute([
            'nom' => $nom,
            'lieu' => $lieu,
            'statut' => $statut,
            'dateDebut' => $dateDebut ?: null,
            'dateFin' => $dateFin ?: null,
            'heure' => $heure ?: null,
            'placesMax' => $placesMax,
            'frequence' => $frequence,
            'id' => $id
        ]);
    }

    public static function mettreAJour(Activite $activite): bool
    {
        return self::modifier(
            $activite->getIdActivite(),
            $activite->getNomActivite(),
            $activite->getLieu(),
            $activite->getStatut(),
            $activite->getDateDebut(),
            $activite->getDateFin(),
            $activite->getHeure(),
            $activite->getPlacesMax(),
            $activite->getFrequence()
        );
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM Activite WHERE ID_Activite = :id'
        );
        return $requete->execute(['id' => $id]);
    }
}
