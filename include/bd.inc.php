<?php
/**
 * Connexion a la base de donnees gsb_db_frais.
 *
 * @package GSB
 */

$fichierConfig = __DIR__ . '/../config.php';
if (!is_file($fichierConfig)) {
    http_response_code(500);
    exit('Configuration absente : copier config.example.php en config.php.');
}
require_once $fichierConfig;

/**
 * Renvoie une connexion PDO unique (creee au premier appel).
 *
 * Les erreurs SQL levent une PDOException ; les requetes preparees
 * sont de vraies requetes preparees cote serveur.
 *
 * @return PDO la connexion a la base
 */
function obtenirConnexion(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(DB_DSN, DB_USER, DB_MDP, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
