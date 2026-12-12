<?php

declare(strict_types=1);

require_once __DIR__ . '/form_helpers.php';

abstract class Controleur
{
    /** Affiche une vue entourée des gabarits communs (en-tête et pied de page). */
    protected function afficher(string $vue, array $donnees = []): void
    {
        extract($donnees, EXTR_SKIP);
        require __DIR__ . '/../partiels/entete.php';
        require __DIR__ . '/../vues/' . $vue . '.php';
        require __DIR__ . '/../partiels/pied.php';
    }

    /** Redirige vers une autre action du contrôleur frontal. */
    protected function rediriger(string $action, array $parametres = []): void
    {
        $requete = http_build_query(['action' => $action] + $parametres);
        header('Location: index.php?' . $requete);
        exit;
    }

    protected function estAdmin(): bool
    {
        return !empty($_SESSION['ID_Utilisateur']) && ($_SESSION['Role'] ?? '') === 'admin';
    }

    /** Bloque l'accès aux visiteurs qui ne sont pas administrateurs. */
    protected function exigerAdmin(): void
    {
        if (!$this->estAdmin()) {
            header('Location: index.php?connexion=erreur');
            exit;
        }
    }
}