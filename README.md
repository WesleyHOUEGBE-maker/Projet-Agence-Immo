# 🏡 WesleyImmo — Agence immobilière

**WesleyImmo** est une application web de gestion immobilière développée avec Laravel. Elle permet aux visiteurs de consulter des annonces immobilières, de découvrir les caractéristiques des biens et de contacter directement l'agence.

L'application dispose également d'un espace d'administration sécurisé permettant de gérer les annonces, les images et les différentes caractéristiques des biens.

## ✨ Fonctionnalités

### 🌍 Espace public
- Consultation des biens immobiliers.
- Recherche de biens selon plusieurs critères.
- Affichage détaillé des annonces.
- Galerie photos avec carrousel automatique.
- Affichage des caractéristiques de chaque bien.
- Formulaire de contact pour chaque annonce.
- Envoi des demandes de contact par email.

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
|---|---|
| PHP 8.2 | Langage backend |
| Laravel 12 | Framework backend |
| HTML5 | Structure des pages |
| CSS3 | Mise en forme |
| Bootstrap 5 | Interface utilisateur |
| JavaScript | Interactivité |
| SQLite | Base de données |
| Composer | Gestion des dépendances PHP |
| NPM | Gestion des dépendances JavaScript |
| Brevo SMTP | Envoi des emails |
| Git / GitHub | Gestion du versionnement |

## ⚙️ Installation du projet

### 1. Cloner le dépôt

```bash
git clone URL_DU_DEPOT
cd WesleyImmo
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
# Copier le fichier de configuration d'exemple.
Copy-Item .env.example .env

# Générer une nouvelle clé d'application.
php artisan key:generate
```

### 5. Configurer la base de données

Configurer les paramètres de connexion dans le fichier `.env`.

Pour SQLite, vérifier que la base de données est configurée correctement.

```bash
# Exécuter les migrations.
php artisan migrate
```

### 6. Configurer le stockage des images

```bash
# Créer le lien symbolique vers le stockage public.
php artisan storage:link
```

### 7. Compiler les ressources frontend

```bash
# Compiler les fichiers CSS et JavaScript.
npm run build
```

### 8. Démarrer le serveur

```bash
# Lancer le serveur de développement Laravel.
php artisan serve
```

L'application sera accessible à l'adresse :

`http://127.0.0.1:8000`

## 📧 Configuration des emails

L'application utilise le service SMTP de **Brevo** pour envoyer les demandes de contact.

Les informations SMTP doivent être configurées dans le fichier `.env`.

Ne jamais publier les identifiants SMTP ou les informations sensibles sur GitHub.

## 👨‍💻 Auteur

**Wesley HOUEGBE**

GitHub : [WesleyHOUEGBE-maker](https://github.com/WesleyHOUEGBE-maker)

## 🎯 Objectif du projet

Ce projet a été réalisé dans le cadre de mon apprentissage du développement web avec Laravel. Il m'a permis de mettre en pratique la gestion des relations entre modèles, les opérations CRUD, la validation des formulaires, la gestion des fichiers et l'envoi d'emails.

---

**WesleyImmo — Simplifier la recherche et la gestion immobilière.**