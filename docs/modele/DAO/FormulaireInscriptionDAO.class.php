<?php
declare(strict_types=1);

require_once __DIR__ . '/../FormulaireInscription.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class FormulaireInscriptionDAO
{
    private static function versObjet(array $ligne): FormulaireInscription
    {
        return new FormulaireInscription(
            (int) $ligne['formulaires_id'],
            (string) $ligne['prenom_enfant'],
            (string) $ligne['nom_enfant'],
            (string) $ligne['infos_supp']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_formulaires_inscription ORDER BY formulaires_id'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $formulairesId): ?FormulaireInscription
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_formulaires_inscription WHERE formulaires_id = :formulaires_id'
        );
        $requete->execute(['formulaires_id' => $formulairesId]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(FormulaireInscription $formulaireInscription): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'INSERT INTO tbl_formulaires_inscription (formulaires_id, prenom_enfant, nom_enfant, infos_supp)
             VALUES (:formulaires_id, :prenom_enfant, :nom_enfant, :infos_supp)'
        );
        return $requete->execute([
            'formulaires_id' => $formulaireInscription->getFormulairesId(),
            'prenom_enfant' => $formulaireInscription->getPrenomEnfant(),
            'nom_enfant' => $formulaireInscription->getNomEnfant(),
            'infos_supp' => $formulaireInscription->getInfosSupp()
        ]);
    }

    public static function modifier(FormulaireInscription $formulaireInscription): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_formulaires_inscription
                SET prenom_enfant = :prenom_enfant,
                    nom_enfant = :nom_enfant,
                    infos_supp = :infos_supp
              WHERE formulaires_id = :formulaires_id'
        );
        $requete->execute([
            'prenom_enfant' => $formulaireInscription->getPrenomEnfant(),
            'nom_enfant' => $formulaireInscription->getNomEnfant(),
            'infos_supp' => $formulaireInscription->getInfosSupp(),
            'formulaires_id' => $formulaireInscription->getFormulairesId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $formulairesId): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_formulaires_inscription WHERE formulaires_id = :formulaires_id'
        );
        $requete->execute(['formulaires_id' => $formulairesId]);
        return $requete->rowCount() > 0;
    }
}
