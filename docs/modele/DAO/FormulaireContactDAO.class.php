<?php
declare(strict_types=1);

require_once __DIR__ . '/../FormulaireContact.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class FormulaireContactDAO
{
    private static function versObjet(array $ligne): FormulaireContact
    {
        return new FormulaireContact(
            (int) $ligne['formulaires_id'],
            (string) $ligne['envoyeur'],
            (string) $ligne['sujet'],
            (string) $ligne['message']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_formulaires_contact ORDER BY formulaires_id'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $formulairesId): ?FormulaireContact
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_formulaires_contact WHERE formulaires_id = :formulaires_id'
        );
        $requete->execute(['formulaires_id' => $formulairesId]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(FormulaireContact $formulaireContact): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'INSERT INTO tbl_formulaires_contact (formulaires_id, envoyeur, sujet, message)
             VALUES (:formulaires_id, :envoyeur, :sujet, :message)'
        );
        return $requete->execute([
            'formulaires_id' => $formulaireContact->getFormulairesId(),
            'envoyeur' => $formulaireContact->getEnvoyeur(),
            'sujet' => $formulaireContact->getSujet(),
            'message' => $formulaireContact->getMessage()
        ]);
    }

    public static function modifier(FormulaireContact $formulaireContact): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_formulaires_contact
                SET envoyeur = :envoyeur,
                    sujet = :sujet,
                    message = :message
              WHERE formulaires_id = :formulaires_id'
        );
        $requete->execute([
            'envoyeur' => $formulaireContact->getEnvoyeur(),
            'sujet' => $formulaireContact->getSujet(),
            'message' => $formulaireContact->getMessage(),
            'formulaires_id' => $formulaireContact->getFormulairesId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $formulairesId): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_formulaires_contact WHERE formulaires_id = :formulaires_id'
        );
        $requete->execute(['formulaires_id' => $formulairesId]);
        return $requete->rowCount() > 0;
    }
}
