# 🏡 WesleyImmo — Agence immobilière

**WesleyImmo** est une application web de gestion immobilière développée avec **Laravel 12**. Elle permet aux visiteurs de consulter les annonces immobilières, de découvrir les caractéristiques des biens et de contacter directement l'agence.

L'application dispose également d'un espace d'administration sécurisé permettant de gérer les annonces, les images et les différentes caractéristiques des biens immobiliers.

🌐 **Démo en ligne :** https://projet-agence-immo.ethiodeploy.app

---

## ✨ Fonctionnalités

### 🌍 Espace public

- Consultation des biens immobiliers.
- Recherche de biens selon plusieurs critères.
- Affichage détaillé des annonces.
- Galerie de photos avec carrousel automatique.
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

---

## 🛠️ Technologies utilisées

| Technologie | Utilisation |
| :--- | :--- |
| PHP 8.2 / 8.4 | Langage côté serveur (8.2 en local, 8.4 en production) |
| Laravel 12 | Framework backend |
| HTML5 / CSS3 | Structure et mise en forme |
| Bootstrap 5 | Interface utilisateur |
| JavaScript | Interactivité |
| SQLite / MySQL 8 | Base de données (SQLite en local, MySQL en production) |
| Composer | Gestion des dépendances PHP |
| NPM | Gestion des dépendances JavaScript |
| Brevo SMTP | Envoi des e-mails |
| Git / GitHub | Gestion du versionnement |

---

## ⚙️ Installation en local

### 1. Cloner le dépôt

```bash
git clone https://github.com/WesleyHOUEGBE-maker/Projet-Agence-Immo.git
cd Projet-Agence-Immo
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Installer les dépendances JavaScript

```bash
npm install
```

### 4. Configurer l'environnement

Sous Windows PowerShell :

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### 5. Configurer la base de données

Vérifier les paramètres de connexion dans le fichier `.env`.

SQLite est utilisé par défaut en local.

Exécuter ensuite les migrations :

```bash
php artisan migrate
```

### 6. Configurer le stockage des images

```bash
php artisan storage:link
```

### 7. Compiler les ressources frontend

```bash
npm run build
```

### 8. Démarrer le serveur

```bash
php artisan serve
```

L'application sera accessible à l'adresse :

http://127.0.0.1:8000

---

## 🚀 Déploiement sur EthioDeploy

Le projet est connecté à la branche `main` de son dépôt GitHub et déployé sur **EthioDeploy** à l'aide de Docker.

### Environnement de production

- PHP 8.4.
- Nginx.
- Compilation des ressources JavaScript avec NPM.
- Base de données MySQL 8.

### Configuration des variables d'environnement

Les principales variables à configurer sur EthioDeploy sont :

- `APP_KEY`
- `APP_ENV=production`
- `APP_DEBUG=false`
- Les paramètres SMTP de Brevo.

La connexion à MySQL utilise les variables de connexion fournies par EthioDeploy, notamment `DATABASE_URL` et `DB_URL`, selon la configuration de la plateforme.

### Base de données

La base de données utilisée en production est **MySQL 8**.

Les migrations Laravel sont des fichiers PHP situés dans le dossier `database/migrations`. Elles doivent être exécutées avec les commandes Artisan dans l'environnement de déploiement.

**Attention :** les migrations Laravel ne doivent pas être confondues avec les scripts SQL (`.sql`).

### Initialisation de l'administration

Après la configuration de la base de données :

- Créer le compte administrateur avec un mot de passe hashé.
- Ajouter les options et caractéristiques des biens.
- Ajouter les annonces immobilières et leurs photos depuis l'espace d'administration.

---

## 📧 Configuration des e-mails

L'application utilise le service **Brevo SMTP** pour envoyer les demandes de contact des visiteurs.

Les identifiants SMTP doivent être configurés dans le fichier `.env` en local ou dans les variables d'environnement de l'hébergeur en production.

**Important :** les identifiants, mots de passe et clés secrètes ne doivent jamais être publiés sur GitHub.

---

## 👨‍💻 Auteur

**Wesley Houegbe**

- GitHub : https://github.com/WesleyHOUEGBE-maker

---

## 🎯 Objectif du projet

Ce projet a été réalisé dans le cadre de mon apprentissage du développement web avec Laravel.

Il m'a permis de mettre en pratique plusieurs notions importantes :

- La gestion des relations entre modèles.
- Les opérations CRUD (Create, Read, Update, Delete).
- La validation des formulaires.
- La gestion des fichiers et des images.
- L'authentification et la sécurisation de l'espace administrateur.
- L'envoi d'e-mails avec un service SMTP.
- Le déploiement d'une application web en production.

---

**WesleyImmo — Simplifier la recherche et la gestion immobilière.**
