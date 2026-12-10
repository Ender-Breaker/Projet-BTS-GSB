# GSB - Gestion des frais

Application web de gestion des frais des visiteurs médicaux du laboratoire
**Galaxy Swiss Bourdin (GSB)**, réalisée dans le cadre de l'atelier de
professionnalisation (AP) du **BTS SIO 1re année**, option SLAM.

GSB remplace ses fiches de frais papier par une application unique : chaque
mois, le visiteur déclare ses frais forfaitisés en ligne, puis le service
comptable valide les fiches et suit leur remboursement.

> **État actuel** : maquette HTML/CSS (page d'accueil et pages vides par module).
> Le passage en PHP (MVC) et la base de données sont à venir.

---

## Sommaire

- [Profils et écrans](#profils-et-écrans)
- [Cycle d'une fiche de frais](#cycle-dune-fiche-de-frais)
- [Technologies](#technologies)
- [Arborescence](#arborescence)
- [Base de données](#base-de-données)
- [Installation](#installation)
- [Normes de code](#normes-de-code)
- [Sécurité](#sécurité)
- [Équipe et répartition](#équipe-et-répartition)

---

## Profils et écrans

Une seule application, un seul écran d'accueil : après connexion, le menu
n'affiche que les modules autorisés pour le rôle de l'utilisateur
(`VISITEUR_MEDICAL`, `COMPTABLE`, `ADMINISTRATEUR`).

| Code | Écran                  | Profil    | Description |
|------|------------------------|-----------|-------------|
| GF1  | Lister les visiteurs   | Admin     | Liste triée par nom puis prénom, avec boutons ajouter / modifier / supprimer |
| GF2  | Gestion d'un visiteur  | Admin     | Création ou modification d'un visiteur ; login et mot de passe générés |
| GF3  | Lister ses fiches      | Visiteur  | Ses fiches de la plus récente à la plus ancienne (mois, montant, état) |
| GF4  | Renseigner sa fiche    | Visiteur  | Saisie des quantités de frais forfaitisés du mois courant |
| GF5  | Suivre une fiche       | Visiteur  | Consultation seule du détail d'une fiche |
| GF6  | Valider une fiche      | Comptable | Choix du visiteur et du mois, puis Valide / Non valide |
| GF7  | Mettre en paiement     | Comptable | À partir du 20 du mois : fiches Validées passées à Remboursée |
| GF8  | Clôturer les fiches    | Admin     | Bouton de secours : fiches En cours passées à Clôturée |

Pour l'AP de SIO1, les écrans attendus en priorité sont la **connexion**,
**GF1** et **GF3**, sur une base remplie par un jeu d'essai réaliste.

## Cycle d'une fiche de frais

1. **Saisie** : le visiteur renseigne sa fiche tout au long du mois (état *En cours*).
2. **Clôture** : le dernier jour du mois, une tâche planifiée (cron) passe les
   fiches à *Clôturée*. GF8 fait la même chose manuellement.
3. **Validation** : du 10 au 20 du mois suivant, le comptable passe la fiche à
   *Validée* ou *Non valide* (le visiteur corrige alors sa fiche).
4. **Mise en paiement** : le 20 du mois suivant, puis remboursement (*Remboursée*).

## Technologies

| Domaine     | Choix |
|-------------|-------|
| Langage     | PHP 8.4 (version de Debian 13) |
| Base        | MariaDB (ou MySQL), encodage utf8mb4 |
| Accès base  | PDO avec requêtes préparées |
| Front       | HTML5, CSS dans des fichiers séparés, sans framework |
| Architecture| MVC écrit à la main, sans framework |
| Serveur     | Apache ou Nginx, administration de la base via Adminer |

**Architecture MVC** : `index.php` aiguille vers un contrôleur par cas
d'utilisation ; les vues sont des fichiers inclus ; le modèle (dossier
`include/` : accès base, fonctions métier, gestion des erreurs) renvoie des
tableaux.

## Arborescence

Arborescence actuelle de la maquette :

```
Projet-BTS-GSB/
├── index.html          Page d'accueil
├── style.css           Feuille de style commune
├── js/
│   └── core.js
├── Visit/              Espace visiteur (GF3, GF4, GF5)
├── Compta/             Espace comptable (GF6, GF7)
└── Admin/              Espace administrateur (GF1, GF2, GF8)
```

## Base de données

Base **`gsb_db_frais`** (nommée GSB_DB_Frais dans les spécifications).

| Script                              | Rôle |
|-------------------------------------|------|
| `GSBFR_CreationBDV2.sql`            | Création des tables |
| `GSBFR_InsertTableStatiqueV2.sql`   | Remplissage des tables fixes (types de frais, états) |

Tables principales : `Visiteur`, `USER`, `FicheFrais`, `LigneFraisForfait`,
`Forfait`, `Etat`.

Un **générateur PHP** relançable remplit la base avec un jeu d'essai :
visiteurs avec adresses réelles, 2 fiches par visiteur sur les 2 derniers mois,
quantités aléatoires mais réalistes.

## Installation

1. Cloner le dépôt dans le dossier servi par le serveur web.
2. Créer la base et un compte dédié, puis exécuter les scripts SQL :
   ```bash
   mysql -u root -p < GSBFR_CreationBDV2.sql
   mysql -u root -p gsb_db_frais < GSBFR_InsertTableStatiqueV2.sql
   ```
3. Copier le fichier de configuration et y mettre les identifiants de la base :
   ```bash
   cp config.example.php config.php
   ```
   `config.php` contient des identifiants : il est exclu de Git (voir
   `.gitignore`) et ne doit **jamais** être versionné.
4. Lancer le générateur pour remplir le jeu d'essai.
5. Ouvrir l'application dans le navigateur.

Réglages `php.ini` imposés : `short_open_tag = Off`, `output_buffering = Off`,
`error_reporting = E_ALL`.

## Normes de code

Le code respecte les normes de développement GSB :

- Extensions : `.php`, `.inc.php` (fichiers inclus), `.lib.php` (bibliothèques de fonctions).
- Fichiers en UTF-8, une instruction par ligne, indentation de 4 espaces.
- Lignes de 75 à 85 caractères, 500 lignes maximum par fichier.
- Accolades sur tous les blocs, pas d'accents dans le code.
- Fonctions nommées par un verbe en camelCase (ex. `verifierInfosConnexion`).
- `require_once` pour les bibliothèques.
- En-tête PHPDocumentor sur chaque fichier et chaque fonction.
- HTML séparé du PHP.

## Sécurité

- Requêtes préparées PDO pour toute donnée extérieure.
- Affichage via `htmlspecialchars()` avec `ENT_QUOTES`.
- Mots de passe hachés avec `password_hash()` / `password_verify()`.
- HTTPS et authentification `.htaccess` en production.
- Aucun identifiant dans Git ; mots de passe de l'équipe dans KeePassXC.

## Équipe et répartition

Projet réalisé par l'ESN n°4 **Iroise Services Numériques (ISN)**,
« Vos applications, hébergées au large des pannes ».
Contact : [IroiseServicesNumeriques29200@outlook.fr](mailto:IroiseServicesNumeriques29200@outlook.fr)

| Membre               | Option | Rôle dans l'ESN | Responsabilités principales |
|----------------------|--------|-----------------|-----------------------------|
| Emy Cloarec          | SLAM   | Développeuse    | Base de données, générateur de jeux d'essai, écrans de l'application |
| Ilan Fournier Gastal | SLAM   | Développeur     | Code de l'application, écran de connexion, dépôt Git, notice technique |
| Ewan Royer           | SISR   | Technicien systèmes et réseaux, référent infrastructure | Proxmox, réseau vmbr1 et NAT, sauvegardes, procédures d'installation |
| Elouan Priser        | SISR   | Technicien systèmes et réseaux, référent services | CT web et CT base, HTTPS, SFTP, supervision, fiche des accès |

Encadrement : l'enseignant SLAM (analyste / chef de projet SLAM) et
l'enseignant SISR (administrateur / chef de projet SISR).

**Répartition des écrans entre les développeurs**

| Développeur   | Écrans |
|---------------|--------|
| Développeur 1 | GF2, GF3, GF5, GF7 |
| Développeur 2 | GF1, GF4, GF6, GF8 |

La **connexion** et le **menu** sont développés ensemble par les deux développeurs.
