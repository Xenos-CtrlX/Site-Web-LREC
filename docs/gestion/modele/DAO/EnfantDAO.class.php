<?php

declare(strict_types=1);

require_once __DIR__ . '/../Enfant.classe.php';
require_once __DIR__ . '/connexionBD.class.php';

class EnfantDAO
{
    // Retire les espaces en trop (début, fin, doubles) pour que « Léa  Roy » et « Léa Roy » soient le même enfant.
    public static function normaliser(string $texte): string
    {
        return trim((string)preg_replace('/\s+/u', ' ', $texte));
    }

    // Retourne l'enfant du parent s'il existe deja, sinon le cree (une seule fois).
    // Retour : ['id' => ID_Enfant, 'cree' => true si l'enfant vient d'etre cree].
    // La cle unique uq_enfant_parent (ID_Utilisateur, Prenom, Nom) rend l'operation
    // sure meme si le formulaire est envoye deux fois en meme temps : MySQL refuse le
    // doublon et ON DUPLICATE KEY renvoie l'enfant deja present.
    public static function trouverOuCreer(string $prenom, string $nom, int $idUtilisateur): array
    {
        $prenom = self::normaliser($prenom);
        $nom = self::normaliser($nom);
        if ($prenom === '' || $nom === '') {
            throw new InvalidArgumentException('Le prénom et le nom de l’enfant sont requis.');
        }

        // Une seule connexion pour que lastInsertId() lise bien notre requete.
        $bd = ConnexionBD::getInstance();
        $parametres = ['prenom' => $prenom, 'nom' => $nom, 'utilisateur' => $idUtilisateur];

        $chercher = $bd->prepare(
            'SELECT ID_Enfant FROM Enfant
             WHERE ID_Utilisateur = :utilisateur AND Prenom = :prenom AND Nom = :nom
             LIMIT 1'
        );
        $chercher->execute($parametres);
        $existant = $chercher->fetchColumn();
        if ($existant !== false) {
            return ['id' => (int)$existant, 'cree' => false];
        }

        $inserer = $bd->prepare(
            'INSERT INTO Enfant (Prenom, Nom, ID_Utilisateur)
             VALUES (:prenom, :nom, :utilisateur)
             ON DUPLICATE KEY UPDATE ID_Enfant = LAST_INSERT_ID(ID_Enfant)'
        );
        $inserer->execute($parametres);
        return ['id' => (int)$bd->lastInsertId(), 'cree' => $inserer->rowCount() === 1];
    }

    // Ajoute l'enfant seulement s'il n'existe pas deja pour ce parent.
    // Retourne true si l'enfant a ete cree, false s'il existait deja.
    public static function ajouter(string $prenom, string $nom, int $idUtilisateur): bool
    {
        return self::trouverOuCreer($prenom, $nom, $idUtilisateur)['cree'];
    }

    public static function inserer(Enfant $enfant): bool
    {
        return self::trouverOuCreer($enfant->getPrenom(), $enfant->getNom(), $enfant->getIdUtilisateur())['cree'];
    }

    public static function chercherParUtilisateur(int $id): array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT ID_Enfant, Prenom, Nom, ID_Utilisateur
             FROM Enfant WHERE ID_Utilisateur = :id ORDER BY Nom, Prenom'
        );
        $requete->execute(['id' => $id]);
        return $requete->fetchAll();
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT Enfant.ID_Enfant, Enfant.Prenom, Enfant.Nom, Enfant.Date_Naissance, Enfant.ID_Utilisateur,
                    Utilisateur.Prenom AS ParentPrenom, Utilisateur.Nom AS ParentNom, Utilisateur.Telephone AS ParentTelephone
             FROM Enfant
             JOIN Utilisateur ON Enfant.ID_Utilisateur = Utilisateur.ID_Utilisateur
             ORDER BY Enfant.Nom, Enfant.Prenom'
        );
        return $requete->fetchAll();
    }

    public static function modifier(int $id, string $prenom, string $nom): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE Enfant SET Prenom = :prenom, Nom = :nom WHERE ID_Enfant = :id'
        );
        return $requete->execute(['prenom' => self::normaliser($prenom), 'nom' => self::normaliser($nom), 'id' => $id]);
    }

    // Modifie l'enfant et permet aussi de changer son parent.
    public static function modifierAvecParent(int $id, string $prenom, string $nom, int $idUtilisateur): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE Enfant SET Prenom = :prenom, Nom = :nom, ID_Utilisateur = :utilisateur WHERE ID_Enfant = :id'
        );
        return $requete->execute(['prenom' => self::normaliser($prenom), 'nom' => self::normaliser($nom), 'utilisateur' => $idUtilisateur, 'id' => $id]);
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM Enfant WHERE ID_Enfant = :id'
        );
        return $requete->execute(['id' => $id]);
    }
}
