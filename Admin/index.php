<?php
/**
 * Accueil de l'espace administrateur : acces aux ecrans GF1, GF2, GF8.
 *
 * Page reservee au role ADMINISTRATEUR.
 *
 * @package GSB
 */

require_once __DIR__ . '/../include/session.inc.php';

verifierRole('ADMINISTRATEUR', '../');

$login = htmlspecialchars($_SESSION['login'], ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Intranet GSB : espace administrateur.">
    <title>GSB - Espace administrateur</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <!-- En-tete -->
    <header class="entete">
        <div class="conteneur entete-contenu">

            <a href="../index.html" class="logo">
                <span class="logo-sigle">GSB</span>
                <span class="logo-nom">Espace administrateur</span>
            </a>

            <nav class="navigation" aria-label="Navigation administrateur">
                <ul>
                    <li><a href="index.php" class="actif">Accueil</a></li>
                    <li><a href="List-Fiche.html">Visiteurs</a></li>
                    <li><a href="Visit-Close.html">Clôture</a></li>
                </ul>
            </nav>

            <div class="zone-connexion">
                <span class="utilisateur"><?= $login ?></span>
                <a href="../deconnexion.php" class="bouton-connexion">
                    Se déconnecter
                </a>
            </div>

        </div>
    </header>

    <main>

        <!-- Bandeau -->
        <section class="bandeau bandeau-admin">
            <div class="conteneur">
                <h1>Bonjour <?= $login ?></h1>
                <p class="bandeau-texte">
                    Gérez les comptes des visiteurs médicaux et la clôture
                    mensuelle des fiches de frais.
                </p>
            </div>
        </section>

        <!-- Ecrans de l'administrateur -->
        <section class="section">
            <div class="conteneur">
                <div class="section-entete">
                    <h2>Que voulez-vous faire ?</h2>
                    <p class="section-intro">
                        Choisissez un écran pour commencer.
                    </p>
                </div>

                <div class="cartes">

                    <a href="List-Fiche.html" class="carte carte-lien">
                        <span class="carte-numero">GF1</span>
                        <h3>Lister les visiteurs</h3>
                        <p>
                            Liste triée par nom puis prénom, avec
                            ajout, modification et suppression.
                        </p>
                    </a>

                    <a href="Vistit-Gest.html" class="carte carte-lien">
                        <span class="carte-numero">GF2</span>
                        <h3>Ajouter un visiteur</h3>
                        <p>
                            Créer un compte visiteur ; le login et le mot
                            de passe sont générés automatiquement.
                        </p>
                    </a>

                    <a href="Visit-Close.html" class="carte carte-lien">
                        <span class="carte-numero">GF8</span>
                        <h3>Clôturer les fiches</h3>
                        <p>
                            Bouton de secours : passer les fiches
                            « En cours » à « Clôturée » si le traitement
                            automatique n'a pas eu lieu.
                        </p>
                    </a>

                </div>
            </div>
        </section>

    </main>

    <!-- Pied de page -->
    <footer class="pied">
        <div class="pied-bas">
            <p>&copy; 2026 Galaxy Swiss Bourdin. Application à usage
            interne, réalisée par Iroise Services Numériques.</p>
        </div>
    </footer>

</body>
</html>
