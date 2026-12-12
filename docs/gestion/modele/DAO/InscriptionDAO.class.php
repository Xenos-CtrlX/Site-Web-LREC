<?php

declare(strict_types=1);

require_once __DIR__ . '/../Inscription.classe.php';
require_once __DIR__ . '/connexionBD.class.php';

class InscriptionDAO
{
    // Inscription possible seulement si : l'enfant appartient au parent,
    // l'activite existe, l'enfant n'est pas deja inscrit (cle unique),
    // et il reste au moins une place (les annulees ne comptent pas).
    public static function inscrire(int $idEnfant, int $idActivite, int $idUtilisateur): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            "INSERT IGNORE INTO Inscription (ID_Enfant, ID_Activite, Statut) SELECT Enfant.ID_Enfant, Activite.ID_Activite, 'confirmée' FROM Enfant CROSS JOIN Activite WHERE Enfant.ID_Enfant = :enfant AND Enfant.ID_Utilisateur = :utilisateur AND Activite.ID_Activite = :activite AND (SELECT COUNT(*) FROM Inscription i WHERE i.ID_Activite = :activiteComptee AND i.Statut <> 'annulée') < Activite.Places_Max"
        );
        $requete->execute([
            'enfant' => $idEnfant,
            'utilisateur' => $idUtilisateur,
            'activite' => $idActivite,
            'activiteComptee' => $idActivite
        ]);
        return $requete->rowCount() > 0;
    }

    public static function inserer(Inscription $inscription): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            "INSERT IGNORE INTO Inscription (ID_Enfant, ID_Activite, Statut) VALUES (:enfant, :activite, 'confirmée')"
        );
        $requete->execute([
            'enfant' => $inscription->getIdEnfant(),
            'activite' => $inscription->getIdActivite()
        ]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParId(int $id): ?array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT ID_Inscription, ID_Enfant, ID_Activite, Statut, Date_Inscription FROM Inscription WHERE ID_Inscription = :id'
        );
        $requete->execute(['id' => $id]);
        $inscription = $requete->fetch();
        return $inscription ?: null;
    }

    // Inscription existante d'un enfant a une activite (meme annulee), ou null.
    // Il n'y en a jamais plus d'une : cle unique uq_enfant_activite (ID_Enfant, ID_Activite).
    public static function chercherParEnfantEtActivite(int $idEnfant, int $idActivite): ?array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT ID_Inscription, Statut FROM Inscription WHERE ID_Enfant = :enfant AND ID_Activite = :activite'
        );
        $requete->execute(['enfant' => $idEnfant, 'activite' => $idActivite]);
        $inscription = $requete->fetch();
        return $inscription ?: null;
    }

    // Deja inscrit (sans compter les inscriptions annulees).
    public static function estDejaInscrit(int $idEnfant, int $idActivite): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            "SELECT COUNT(*) FROM Inscription WHERE ID_Enfant = :enfant AND ID_Activite = :activite AND Statut <> 'annulée'"
        );
        $requete->execute(['enfant' => $idEnfant, 'activite' => $idActivite]);
        return (int)$requete->fetchColumn() > 0;
    }

    public static function changerStatut(int $id, string $statut): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE Inscription SET Statut = :statut WHERE ID_Inscription = :id'
        );
        return $requete->execute(['statut' => $statut, 'id' => $id]);
    }

    // Le parent annule l'inscription de SON enfant : la place est liberee.
    public static function annulerParParent(int $idInscription, int $idUtilisateur): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            "UPDATE Inscription SET Statut = 'annulée' WHERE ID_Inscription = :id AND ID_Enfant IN (SELECT ID_Enfant FROM Enfant WHERE ID_Utilisateur = :utilisateur)"
        );
        $requete->execute(['id' => $idInscription, 'utilisateur' => $idUtilisateur]);
        return $requete->rowCount() > 0;
    }

    // Le parent reinscrit SON enfant apres une annulation.
    public static function reinscrireParParent(int $idInscription, int $idUtilisateur): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            "UPDATE Inscription SET Statut = 'confirmée' WHERE ID_Inscription = :id AND Statut = 'annulée' AND ID_Enfant IN (SELECT ID_Enfant FROM Enfant WHERE ID_Utilisateur = :utilisateur)"
        );
        $requete->execute(['id' => $idInscription, 'utilisateur' => $idUtilisateur]);
        return $requete->rowCount() > 0;
    }

    public static function activitesEnfant(int $idUtilisateur): array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT Inscription.ID_Inscription, Inscription.ID_Enfant, Inscription.ID_Activite,
                    Inscription.Statut, Inscription.Date_Inscription,
                    Enfant.Prenom AS EnfantPrenom, Enfant.Nom AS EnfantNom,
                    Activite.Nom_Activite, Activite.Date_Debut, Activite.Date_Fin,
                    Activite.Places_Max, Activite.Frequence,
                    Utilisateur.Prenom AS ParentPrenom, Utilisateur.Nom AS ParentNom, Utilisateur.Email AS ParentEmail, Utilisateur.Telephone AS ParentTelephone
             FROM Inscription
             JOIN Enfant ON Inscription.ID_Enfant = Enfant.ID_Enfant
             JOIN Activite ON Inscription.ID_Activite = Activite.ID_Activite
             JOIN Utilisateur ON Enfant.ID_Utilisateur = Utilisateur.ID_Utilisateur
             WHERE Enfant.ID_Utilisateur = :id
             ORDER BY Enfant.Nom, Activite.Nom_Activite'
        );
        $requete->execute(['id' => $idUtilisateur]);
        return $requete->fetchAll();
    }

    public static function chercherToutes(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT Inscription.ID_Inscription, Inscription.ID_Enfant, Inscription.ID_Activite,
                    Inscription.Statut, Inscription.Date_Inscription,
                    Enfant.Prenom AS EnfantPrenom, Enfant.Nom AS EnfantNom,
                    Activite.Nom_Activite, Activite.Lieu, Activite.Date_Debut, Activite.Date_Fin, Activite.Heure,
                    Activite.Places_Max, Activite.Frequence,
                    Utilisateur.Prenom AS ParentPrenom, Utilisateur.Nom AS ParentNom, Utilisateur.Email AS ParentEmail, Utilisateur.Telephone AS ParentTelephone
             FROM Inscription
             JOIN Enfant ON Inscription.ID_Enfant = Enfant.ID_Enfant
             JOIN Activite ON Inscription.ID_Activite = Activite.ID_Activite
             JOIN Utilisateur ON Enfant.ID_Utilisateur = Utilisateur.ID_Utilisateur
             ORDER BY Enfant.Nom, Enfant.Prenom, Activite.Nom_Activite'
        );
        return $requete->fetchAll();
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM Inscription WHERE ID_Inscription = :id'
        );
        return $requete->execute(['id' => $id]);
    }
}
