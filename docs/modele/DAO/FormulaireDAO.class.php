<?php
declare(strict_types=1);

require_once __DIR__ . '/../Formulaire.class.php';
require_once __DIR__ . '/ConnexionBD.class.php';

class FormulaireDAO
{
    private static function versObjet(array $ligne): Formulaire
    {
        return new Formulaire(
            (int) $ligne['natures_envois_id'],
            $ligne['emails_id'] === null ? null : (int) $ligne['emails_id'],
            $ligne['telephones_id'] === null ? null : (int) $ligne['telephones_id'],
            (string) $ligne['date_envoi'],
            (int) $ligne['id']
        );
    }

    public static function chercherTous(): array
    {
        $requete = ConnexionBD::getInstance()->query(
            'SELECT * FROM tbl_formulaires ORDER BY date_envoi DESC'
        );

        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }

    public static function chercher(int $id): ?Formulaire
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_formulaires WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : self::versObjet($ligne);
    }

    public static function inserer(Formulaire $formulaire): int
    {
        $connexion = ConnexionBD::getInstance();
        $requete = $connexion->prepare(
            'INSERT INTO tbl_formulaires (natures_envois_id, emails_id, telephones_id, date_envoi)
             VALUES (:natures_envois_id, :emails_id, :telephones_id, :date_envoi)'
        );
        $requete->execute([
            'natures_envois_id' => $formulaire->getNaturesEnvoisId(),
            'emails_id' => $formulaire->getEmailsId(),
            'telephones_id' => $formulaire->getTelephonesId(),
            'date_envoi' => $formulaire->getDateEnvoi()
        ]);
        $id = (int) $connexion->lastInsertId();
        $formulaire->setId($id);
        return $id;
    }

    public static function modifier(Formulaire $formulaire): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'UPDATE tbl_formulaires
                SET natures_envois_id = :natures_envois_id,
                    emails_id = :emails_id,
                    telephones_id = :telephones_id,
                    date_envoi = :date_envoi
              WHERE id = :id'
        );
        $requete->execute([
            'natures_envois_id' => $formulaire->getNaturesEnvoisId(),
            'emails_id' => $formulaire->getEmailsId(),
            'telephones_id' => $formulaire->getTelephonesId(),
            'date_envoi' => $formulaire->getDateEnvoi(),
            'id' => $formulaire->getId()
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'DELETE FROM tbl_formulaires WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
        return $requete->rowCount() > 0;
    }

    public static function chercherParNaturesEnvoisId(int $naturesEnvoisId): array
    {
        $requete = ConnexionBD::getInstance()->prepare(
            'SELECT * FROM tbl_formulaires WHERE natures_envois_id = :naturesEnvoisId ORDER BY date_envoi DESC'
        );
        $requete->execute(['naturesEnvoisId' => $naturesEnvoisId]);
        return array_map([self::class, 'versObjet'], $requete->fetchAll());
    }
}
