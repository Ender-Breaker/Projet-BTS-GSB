<?php
/**
 * Page de connexion : verifie le login et le mot de passe dans la table
 * USER, puis renvoie vers l'accueil correspondant au role.
 *
 * @package GSB
 */

require_once __DIR__ . '/include/bd.inc.php';
require_once __DIR__ . '/include/session.inc.php';

demarrerSession();

// Deja connecte : directement vers son espace
if (estConnecte()) {
    header('Location: ' . obtenirAccueilRole($_SESSION['role']));
    exit;
}

$erreur = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    if ($login === '' || $mdp === '') {
        $erreur = 'Veuillez saisir le login et le mot de passe.';
    } else {
        try {
            $requete = obtenirConnexion()->prepare(
                'SELECT login, mdp, role FROM `USER` WHERE login = ?'
            );
            $requete->execute([$login]);
            $utilisateur = $requete->fetch();
        } catch (PDOException $e) {
            // Detail dans le journal du serveur, jamais a l'ecran
            error_log('Connexion GSB : ' . $e->getMessage());
            $utilisateur = null;
            $erreur = 'Service indisponible, reessayez plus tard.';
        }

        if ($erreur === '') {
            if ($utilisateur
                && password_verify($mdp, $utilisateur['mdp'])
            ) {
                session_regenerate_id(true);
                $_SESSION['login'] = $utilisateur['login'];
                $_SESSION['role'] = $utilisateur['role'];
                header(
                    'Location: ' . obtenirAccueilRole($utilisateur['role'])
                );
                exit;
            }
            $erreur = 'Login ou mot de passe incorrect.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GSB - Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="entete">
        <div class="conteneur entete-contenu">
            <a href="index.html" class="logo">
                <span class="logo-sigle">GSB</span>
                <span class="logo-nom">Galaxy Swiss Bourdin</span>
            </a>
        </div>
    </header>

    <main class="section">
        <div class="conteneur boite-connexion">
            <h1>Connexion</h1>

            <?php if ($erreur !== '') { ?>
                <p class="message-erreur" role="alert">
                    <?= htmlspecialchars($erreur, ENT_QUOTES) ?>
                </p>
            <?php } ?>

            <form method="post" action="connexion.php" class="formulaire">
                <label for="login">Login</label>
                <input type="text" id="login" name="login"
                       value="<?= htmlspecialchars($login, ENT_QUOTES) ?>"
                       autocomplete="username" required>

                <label for="mdp">Mot de passe</label>
                <input type="password" id="mdp" name="mdp"
                       autocomplete="current-password" required>

                <button type="submit" class="bouton-connexion">
                    Se connecter
                </button>
            </form>

            <p><a href="index.html">Retour à l'accueil</a></p>
        </div>
    </main>
</body>
</html>
