<?php

declare(strict_types=1);

abstract class FormulaireControleur extends Controleur
{
    protected function enregistrerFormulaire(string $nature, string $courriel, string $telephone, callable $details): void
    {
        $connexion = ConnexionBD::getInstance();
        $connexion->beginTransaction();
        try {
            $natureEnvoi = NatureEnvoiDAO::chercherParNature($nature);
            if ($natureEnvoi === null) {
                throw new RuntimeException("Nature d'envoi inconnue : $nature");
            }
            $email = $courriel === '' ? null : EmailDAO::obtenirOuCreer($courriel);
            $tel = $telephone === '' ? null : TelephoneDAO::obtenirOuCreer($telephone);

            $idFormulaire = FormulaireDAO::inserer(new Formulaire(
                $natureEnvoi->getId(),
                $email?->getId(),
                $tel?->getId(),
                date('Y-m-d H:i:s')
            ));
            $details($idFormulaire);

            $connexion->commit();
        } catch (Throwable $e) {
            $connexion->rollBack();
            throw $e;
        }
    }
}
