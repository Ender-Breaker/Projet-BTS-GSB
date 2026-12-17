<?php
/**
 * Gestion de la session et controle d'acces par role.
 *
 * Roles : VISITEUR_MEDICAL, COMPTABLE, ADMINISTRATEUR.
 *
 * @package GSB
 */

/**
 * Demarre la session avec un cookie protege (si pas deja demarree).
 *
 * @return void
 */
function demarrerSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Strict',
            'secure' => !empty($_SERVER['HTTPS']),
        ]);
        session_start();
    }
}

/**
 * Indique si un utilisateur est connecte.
 *
 * @return bool vrai si un login est en session
 */
function estConnecte(): bool
{
    return isset($_SESSION['login'], $_SESSION['role']);
}

/**
 * Renvoie la page d'accueil (depuis la racine du site) d'un role.
 *
 * @param string $role role de l'utilisateur
 *
 * @return string chemin relatif a la racine du site
 */
function obtenirAccueilRole(string $role): string
{
    return match ($role) {
        'ADMINISTRATEUR' => 'Admin/index.php',
        'COMPTABLE' => 'Compta/Valid-Fiche.html',
        'VISITEUR_MEDICAL' => 'Visit/Visit-List.html',
        default => 'index.html',
    };
}

/**
 * Bloque la page si l'utilisateur n'a pas le role demande.
 *
 * Sans session, renvoie vers la page par defaut index.html ; avec un
 * autre role, renvoie vers l'accueil de son propre role.
 *
 * @param string $role   role exige
 * @param string $racine chemin vers la racine du site (ex. '../')
 *
 * @return void
 */
function verifierRole(string $role, string $racine): void
{
    demarrerSession();
    if (!estConnecte()) {
        header('Location: ' . $racine . 'index.html');
        exit;
    }
    if ($_SESSION['role'] !== $role) {
        header(
            'Location: ' . $racine . obtenirAccueilRole($_SESSION['role'])
        );
        exit;
    }
}
