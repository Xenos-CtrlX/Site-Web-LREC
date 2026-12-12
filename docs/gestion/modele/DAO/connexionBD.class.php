<?php

declare(strict_types=1);

/**
 * L'espace gestion utilise la même classe ConnexionBD que le site public.
 * Une seule définition (docs/modele/DAO/ConnexionBD.class.php) évite l'erreur PHP
 * « Cannot declare class ConnexionBD, because the name is already in use ».
 */
require_once __DIR__ . '/../../../modele/DAO/ConnexionBD.class.php';
