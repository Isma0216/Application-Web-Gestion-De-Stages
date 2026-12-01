# SuiviStage — Application web de gestion des comptes rendus de stage

![Démo de l'application](docs/demo.gif)

Application PHP / MySQL qui permet aux élèves de rédiger chaque jour le compte rendu de leur journée de stage, aux professeurs de les lire et de les commenter, et à l'administrateur de gérer les comptes.

Le but du projet (BTS SIO SLAM) est de travailler les connexions PHP ↔ base de données, les différentes interfaces et les affichages qui changent selon le rôle de l'utilisateur.

## Fonctionnalités

| Rôle | Ce qu'il peut faire |
|---|---|
| **Élève** | Créer un compte rendu par jour, le modifier (texte et date), le supprimer, lire les commentaires reçus |
| **Professeur** | Voir la liste des élèves, parcourir tous les comptes rendus (recherche + tri par date, nom ou statut), commenter |
| **Admin** | Créer / supprimer des utilisateurs, accès à tous les comptes rendus et commentaires |

Autres : tableau de bord avec statistiques, mot de passe oublié par e-mail (PHPMailer), interface responsive (menu latéral repliable sur mobile).

## Aperçu

| Connexion | Tableau de bord |
|---|---|
| ![Connexion](docs/screenshots/01-connexion.png) | ![Tableau de bord](docs/screenshots/06-accueil-prof.png) |

| Comptes rendus | Commentaires |
|---|---|
| ![Comptes rendus](docs/screenshots/08-tous-cr.png) | ![Commentaires](docs/screenshots/09-commentaires.png) |

| Élèves | Gestion des utilisateurs | Mobile |
|---|---|---|
| ![Élèves](docs/screenshots/07-liste-eleves.png) | ![Admin](docs/screenshots/11-admin-utilisateurs.png) | ![Mobile](docs/screenshots/mobile-accueil.png) |

🎬 Vidéo complète : [`docs/demo.mp4`](docs/demo.mp4)

## Stack

- PHP 8 (procédural, `mysqli`)
- MySQL / MariaDB
- HTML / CSS (design system maison, sans framework, icônes SVG inline)
- PHPMailer pour l'envoi des e-mails

## Installation

1. Importer `projet_suivi_de_stage.sql` dans MySQL (base `projet_suivi_de_stage`).
2. Adapter les identifiants de connexion dans `stage/_conf.php`.
3. Lancer un serveur PHP dans le dossier `stage/` :
   ```bash
   cd stage
   php -S localhost:8000
   ```
4. Ouvrir http://localhost:8000

## Comptes de test

| Rôle | Login | Mot de passe |
|---|---|---|
| Admin | `admin` | `admin` |
| Professeur | `prof` | `prof` |
| Élève | `eleve` | `eleve` |
