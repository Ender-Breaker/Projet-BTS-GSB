<?php
/**
 * Deconnexion : vide et detruit la session, puis retour a l'accueil.
 *
 * @package GSB
 */

require_once __DIR__ . '/include/session.inc.php';

demarrerSession();
$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => $params['path'],
    'domain' => $params['domain'],
    'secure' => $params['secure'],
    'httponly' => $params['httponly'],
    'samesite' => $params['samesite'],
]);
session_destroy();

header('Location: index.html');
exit;
