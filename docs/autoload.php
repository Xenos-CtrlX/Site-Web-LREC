<?php

declare(strict_types=1);

spl_autoload_register(function (string $classe): void {
    foreach (['coeur', 'controleurs', 'modele', 'modele/DAO'] as $dossier) {
        foreach (['.php', '.class.php'] as $extension) {
            $fichier = __DIR__ . '/' . $dossier . '/' . $classe . $extension;
            if (is_file($fichier)) {
                require_once $fichier;
                return;
            }
        }
    }
});
