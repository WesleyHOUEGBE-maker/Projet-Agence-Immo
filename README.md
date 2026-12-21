Markdown
# 🏡 WesleyImmo — Agence immobilière

**WesleyImmo** est une application web de gestion immobilière développée avec **Laravel**. Elle permet aux visiteurs de consulter les annonces immobilières, de découvrir les caractéristiques des biens et de contacter directement l'agence.

L'application dispose également d'un espace d'administration sécurisé permettant de gérer les annonces, les images et les différentes caractéristiques des biens.

🌐 **Démo en ligne :** https://projet-agence-immo.ethiodeploy.app

## ✨ Fonctionnalités

### 🌍 Espace public
- Consultation des biens immobiliers.
- Recherche de biens selon plusieurs critères.
- Affichage détaillé des annonces.
- Galerie photos avec carrousel automatique.
- Affichage des caractéristiques de chaque bien.
- Formulaire de contact pour chaque annonce.
- Envoi des demandes de contact par e-mail.

### 🔐 Espace administration
- Authentification administrateur.
- Tableau de bord avec statistiques.
- Ajout de nouveaux biens immobiliers.
- Modification et suppression des annonces.
- Ajout de plusieurs images par bien.
- Gestion des options et caractéristiques.
- Gestion de la disponibilité des biens.

## 🛠️ Technologies utilisées

| Technologie | Utilisation |
| :--- | :--- |
| **PHP 8.2 / 8.4** | Serveur de langage (8.2 en local, 8.4 sur EthioDeploy) |
| **Laravel 12** | Backend du framework |
| **HTML5 / CSS3** | Structure et mise en forme |
| **Bootstrap 5** | Interface utilisateur |
| **JavaScript** | Interactivité |
| **SQLite / MySQL** | Base de données (SQLite en local, MySQL en production) |
| **Composer** | Gestion des dépendances PHP |
| **NPM** | Gestion des dépendances JavaScript |
| **Brevo SMTP** | Envoi des e-mails |
| **Git / GitHub** | Gestion du versionnement |

## ⚙️ Installation en local

1. **Cloner le dépôt**
   ```bash
   git clone [https://github.com/WesleyHOUEGBE-maker/Projet-Agence-Immo.git](https://github.com/WesleyHOUEGBE-maker/Projet-Agence-Immo.git)
   cd Projet-Agence-Immo
Installer les dépendances PHP

Bash
composer install
Installer les dépendances JavaScript

Bash
npm install
Configurer l'environnement (Windows PowerShell)

PowerShell
Copy-Item .env.example .env
php artisan key:generate
Configurer la base de données
Vérifiez vos paramètres dans .env (SQLite par défaut), puis lancez :

Bash
php artisan migrate
Configurer le stockage des images

Bash
php artisan storage:link
Compiler les ressources frontend

Bash
npm run build
Démarrer le serveur

Bash
php artisan serve
Application accessible sur http://127.0.0.1:8000.

🚀 Déploiement sur EthioDeploy
Le projet est connecté à la branche main de GitHub et déployé via Docker (PHP 8.4 + Nginx + compilation npm) :

Configurer les variables d'environnement dans EthioDeploy (APP_KEY, APP_ENV=production, APP_DEBUG=false, connexion MySQL, SMTP Brevo).

Base de données : l'onglet Migrations d'EthioDeploy scanne des fichiers *.sql (et non les migrations PHP). En cas d'initialisation manuelle depuis SQLite, exporter le schéma puis l'adapter en MySQL (InnoDB, utf8mb4) dans l'Éditeur SQL.

Créer le compte administrateur dans users (mot de passe hashé bcrypt) puis ajouter les options, biens et photos depuis l'espace d'administration.

📧 Configuration des e-mails
L'application utilise le service SMTP de Brevo pour envoyer les demandes de contact. Les identifiants doivent être renseignés dans .env (ou dans les variables d'environnement de l'hébergeur) et jamais publiés sur GitHub.

👨‍💻 Auteur
Wesley Houegbe

GitHub : https://github.com/WesleyHOUEGBE-maker   

🎯 Objectif du projet   
Ce projet a été réalisé dans le cadre de mon apprentissage du développement web avec Laravel. Il m'a permis de mettre en pratique la gestion des relations entre modèles, les opérations CRUD, la validation des formulaires, la gestion des fichiers et l'envoi d'e-mails.   

WesleyImmo — Simplifier la recherche et la gestion immobilière.
