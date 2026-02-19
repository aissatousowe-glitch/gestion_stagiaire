# Gestion des Stagiaires

Application web complète en **CodeIgniter 4** pour gérer les stagiaires avec stockage de leurs CV au format PDF.

## Fonctionnalités

- ✅ **CRUD complet** – Créer, lire, modifier, supprimer des stagiaires
- ✅ **Upload de CV PDF** – Téléversement sécurisé (max 5 MB), visualisation et téléchargement
- ✅ **Dashboard** – Statistiques (total, répartition par profil, niveau, superviseur)
- ✅ **Recherche & Filtres** – Par nom, profil, technologies, niveau, superviseur
- ✅ **Tri dynamique** des colonnes
- ✅ **Pagination** de la liste
- ✅ **Export Excel & CSV** – Via PhpSpreadsheet
- ✅ **Design responsive** – Bootstrap 5
- ✅ **Messages flash** – Retour utilisateur clair
- ✅ **Protection CSRF** activée

## Prérequis

- PHP >= 7.4 (testé sur PHP 8.x)
- Composer
- MySQL / MariaDB

## Installation

```bash
# 1. Cloner le repository
git clone https://github.com/aissatousowe-glitch/gestion_stagiaire.git
cd gestion_stagiaire

# 2. Installer les dépendances PHP
composer install

# 3. Configurer l'environnement
cp .env.example .env
# Éditez .env et renseignez vos paramètres de base de données :
#   database.default.hostname = localhost
#   database.default.database = gestion_stagiaire
#   database.default.username = root
#   database.default.password = votre_mot_de_passe

# 4. Créer la base de données MySQL
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS gestion_stagiaire CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 5. Lancer les migrations
php spark migrate

# 6. (Optionnel) Charger des données de test
php spark db:seed StagiaireSeeder

# 7. Lancer le serveur de développement
php spark serve
```

L'application est accessible sur : **http://localhost:8080**

## Structure du projet

```
├── app/
│   ├── Config/
│   │   └── Routes.php              # Routes de l'application
│   ├── Controllers/
│   │   └── StagiaireController.php # CRUD + export + gestion CV
│   ├── Database/
│   │   ├── Migrations/
│   │   │   └── ..._CreateStagiairesTable.php
│   │   └── Seeds/
│   │       └── StagiaireSeeder.php
│   ├── Models/
│   │   └── StagiaireModel.php      # Modèle avec validation
│   └── Views/
│       ├── layout/main.php         # Template principal (sidebar + Bootstrap 5)
│       ├── dashboard/index.php     # Page d'accueil avec statistiques
│       └── stagiaires/
│           ├── index.php           # Liste paginée
│           ├── create.php          # Formulaire ajout
│           ├── edit.php            # Formulaire modification
│           └── show.php            # Fiche détaillée
├── writable/uploads/cv/            # CV uploadés (PDF)
├── .env.example                    # Configuration exemple
└── composer.json
```

## Structure de la base de données

| Champ                    | Type         | Description                              |
|--------------------------|--------------|------------------------------------------|
| id                       | INT PK       | Identifiant auto-incrémenté              |
| nom                      | VARCHAR(255) | Nom complet du stagiaire                 |
| profil                   | VARCHAR(255) | Profil (Full-Stack, Mobile, etc.)        |
| assigne_a                | VARCHAR(255) | Nom du superviseur/tuteur                |
| niveau                   | ENUM         | Avancé / Intermédiaire / Débutant        |
| technologies_principales | TEXT         | Liste des technologies                   |
| formation                | TEXT         | Diplôme et établissement                 |
| experience_pro           | TEXT         | Expériences professionnelles             |
| projets_notables         | TEXT         | Projets réalisés                         |
| email                    | VARCHAR(255) | Email unique                             |
| telephone                | VARCHAR(50)  | Numéro de téléphone                      |
| autre                    | TEXT         | Informations complémentaires             |
| cv_filename              | VARCHAR(255) | Nom du fichier CV                        |
| cv_path                  | VARCHAR(500) | Chemin complet du CV                     |
| created_at               | DATETIME     | Date de création                         |
| updated_at               | DATETIME     | Date de modification                     |

## Routes disponibles

| Méthode | URL                                  | Action                        |
|---------|--------------------------------------|-------------------------------|
| GET     | /                                    | Dashboard                     |
| GET     | /stagiaires                          | Liste paginée                 |
| GET     | /stagiaires/create                   | Formulaire ajout              |
| POST    | /stagiaires                          | Enregistrer nouveau stagiaire |
| GET     | /stagiaires/{id}                     | Fiche détaillée               |
| GET     | /stagiaires/{id}/edit                | Formulaire modification       |
| POST    | /stagiaires/{id}/update              | Mettre à jour                 |
| POST    | /stagiaires/{id}/delete              | Supprimer                     |
| GET     | /stagiaires/{id}/cv/view             | Visualiser le CV              |
| GET     | /stagiaires/{id}/cv/download         | Télécharger le CV             |
| GET     | /stagiaires/export?format=excel      | Export Excel                  |
| GET     | /stagiaires/export?format=csv        | Export CSV                    |

## Technologies utilisées

- **CodeIgniter 4** – Framework PHP MVC
- **PhpSpreadsheet** – Export Excel
- **Bootstrap 5** – Interface responsive
- **Bootstrap Icons** – Icônes
- **MySQL** – Base de données
