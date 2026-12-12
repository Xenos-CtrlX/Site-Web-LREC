<?php

declare(strict_types=1);

require_once __DIR__ . '/../Utilisateur.classe.php';
require_once __DIR__ . '/connexionBD.class.php';

class UtilisateurDAO
{
    public static function chercherParEmail(string $email): ?array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM Utilisateur WHERE Email = :email'
        );
        $requete->execute(['email' => $email]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : $ligne;
    }

    // Cherche tous les utilisateurs, avec filtre par statut si precise.
    // Le mot de passe n'est jamais ramene ici : il ne sert a rien a l'affichage.
    public static function chercherTous(?string $statut = null): array
    {
        if ($statut === null || $statut === '') {
            $requete = ConnexionBD::getInstance()->query(
                'SELECT ID_Utilisateur, Prenom, Nom, Email, Telephone, Role, Statut, Date_Creation
                 FROM Utilisateur ORDER BY Nom, Prenom'
            );
            return $requete->fetchAll();
        }
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT ID_Utilisateur, Prenom, Nom, Email, Telephone, Role, Statut, Date_Creation
             FROM Utilisateur WHERE Statut = :statut ORDER BY Nom, Prenom'
        );
        $requete->execute(['statut' => $statut]);
        return $requete->fetchAll();
    }

    public static function chercherParId(int $id): ?array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT ID_Utilisateur, Prenom, Nom, Email, Telephone, Role, Statut, Date_Creation
             FROM Utilisateur WHERE ID_Utilisateur = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : $ligne;
    }

    public static function ajouter(
        string $prenom,
        string $nom,
        string $email,
        string $motDePasse,
        string $role = 'utilisateur',
        ?string $telephone = null
    ): bool {
        $utilisateur = new Utilisateur(
            0, $prenom, $nom, $email,
            password_hash($motDePasse, PASSWORD_DEFAULT), $role, 'actif', null, $telephone
        );
        return self::inserer($utilisateur);
    }

    public static function inserer(Utilisateur $utilisateur): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'INSERT INTO Utilisateur (Prenom, Nom, Email, Telephone, Mot_De_Passe, Role, Statut)
             VALUES (:prenom, :nom, :email, :telephone, :motDePasse, :role, :statut)'
        );
        return $requete->execute([
            'prenom' => $utilisateur->getPrenom(),
            'nom' => $utilisateur->getNom(),
            'email' => $utilisateur->getEmail(),
            'telephone' => $utilisateur->getTelephone(),
            'motDePasse' => $utilisateur->getMotDePasse(),
            'role' => $utilisateur->getRole(),
            'statut' => $utilisateur->getStatut()
        ]);
    }

    public static function modifier(int $id, string $prenom, string $nom, string $email, string $role, string $statut, ?string $telephone = null): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE Utilisateur
             SET Prenom = :prenom, Nom = :nom, Email = :email, Telephone = :telephone, Role = :role, Statut = :statut
             WHERE ID_Utilisateur = :id'
        );
        return $requete->execute([
            'prenom' => $prenom, 'nom' => $nom, 'email' => $email,
            'role' => $role, 'statut' => $statut, 'telephone' => $telephone, 'id' => $id
        ]);
    }

    public static function mettreAJour(Utilisateur $utilisateur): bool
    {
        return self::modifier(
            $utilisateur->getIdUtilisateur(),
            $utilisateur->getPrenom(),
            $utilisateur->getNom(),
            $utilisateur->getEmail(),
            $utilisateur->getRole(),
            $utilisateur->getStatut(),
            $utilisateur->getTelephone()
        );
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM Utilisateur WHERE ID_Utilisateur = :id'
        );
        return $requete->execute(['id' => $id]);
    }
}
