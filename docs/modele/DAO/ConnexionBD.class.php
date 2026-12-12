<?php

declare(strict_types=1);

/**
 * Connexion PDO unique à la base de données LREC.
 *
 * Utilisée par le site public (docs/modele/DAO) ET par l'espace gestion
 * (docs/gestion/modele/DAO, via un simple require_once de ce fichier) :
 * il n'existe donc qu'une seule classe ConnexionBD, avec les mêmes réglages partout.
 *
 * Les valeurs viennent des variables d'environnement fournies par compose.yaml
 * (DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASSWORD). Sans Docker (XAMPP, WAMP...),
 * les valeurs par défaut ci-dessous visent un MySQL local : 127.0.0.1, utilisateur root.
 */
class ConnexionBD
{
    private static ?PDO $instance = null;

    /** Lit une variable d'environnement (getenv, $_ENV ou $_SERVER selon la configuration PHP). */
    private static function lire(string $cle, string $defaut): string
    {
        foreach ([getenv($cle), $_ENV[$cle] ?? false, $_SERVER[$cle] ?? false] as $valeur) {
            if (is_string($valeur) && $valeur !== '') {
                return $valeur;
            }
        }
        return $defaut;
    }

    public static function getInstance(): PDO
    {
        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        $hote = self::lire('DB_HOST', '127.0.0.1');
        $port = self::lire('DB_PORT', '3306');
        $base = self::lire('DB_NAME', 'lrec');
        $utilisateur = self::lire('DB_USER', 'root');
        $motDePasse = self::lire('DB_PASSWORD', '');

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $hote, $port, $base);

        self::$instance = new PDO($dsn, $utilisateur, $motDePasse, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5,
        ]);

        return self::$instance;
    }

    /**
     * Phrase claire (sans mot de passe) qui explique une erreur de base de données
     * et indique quoi vérifier. Sert aux pages de connexion et au contrôleur frontal.
     */
    public static function expliquer(Throwable $e): string
    {
        $code = '';
        if ($e instanceof PDOException) {
            // Erreur de connexion : le code PDO est celui de MySQL (2002, 1045...).
            // Erreur de requête : le code MySQL est dans errorInfo[1] (1146, 1054...).
            $code = (string)($e->errorInfo[1] ?? $e->getCode());
        } else {
            return 'Erreur inattendue. Réessayez, ou contactez le Centre LREC si le problème continue.';
        }

        switch ($code) {
            case '2002':
            case '2006':
                return 'Le serveur MySQL est injoignable. Vérifiez que le conteneur « db » est démarré '
                    . '(docker compose up -d) et que DB_HOST / DB_PORT sont corrects.';
            case '1045':
                return 'MySQL refuse l\'utilisateur ou le mot de passe. Vérifiez DB_PASSWORD dans le fichier .env, '
                    . 'puis recréez la base avec « docker compose down -v » suivi de « docker compose up --build -d ».';
            case '1044':
                return 'L\'utilisateur MySQL n\'a pas le droit d\'utiliser cette base. Recréez-la avec '
                    . '« docker compose down -v » suivi de « docker compose up --build -d ».';
            case '1049':
                return 'La base de données « ' . self::lire('DB_NAME', 'lrec') . ' » n\'existe pas. '
                    . 'Importez docs/gestion/sql/lrec.sql (et non l\'ancien script de base_de_donnees/).';
            case '1146':
                return 'Une table est manquante dans la base. Importez docs/gestion/sql/lrec.sql '
                    . '(le script peut être relancé sans rien perdre).';
            case '1054':
                return 'Une colonne est manquante dans la base. Relancez docs/gestion/sql/lrec.sql '
                    . '(le script ajoute les colonnes absentes sans rien perdre).';
            default:
                return 'Erreur de base de données (code ' . $code . '). Vérifiez le fichier .env et le script docs/gestion/sql/lrec.sql.';
        }
    }
}
