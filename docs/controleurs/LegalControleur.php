<?php

declare(strict_types=1);

/**
 * Pages légales : conditions d'utilisation et politique de confidentialité.
 * Les vues sont des pages HTML complètes (elles ont leur propre mise en page),
 * on les affiche donc sans l'en-tête et le pied communs.
 */
final class LegalControleur extends Controleur
{
    public function conditions(): void
    {
        require __DIR__ . '/../vues/conditions-utilisation.php';
    }

    public function confidentialite(): void
    {
        require __DIR__ . '/../vues/politique-confidentialite.php';
    }
}
