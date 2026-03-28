# 🇸🇳 E-Certificat SN

Système en ligne de gestion des certificats de naissance et de décès pour le Sénégal.

## 📋 Prérequis

- PHP 8.x
- MySQL / MariaDB
- Apache (XAMPP, WAMP, ou LAMP)

## ⚙️ Installation

1. Cloner le dépôt :
   ```bash
   git clone https://github.com/modev1006/e-certificat-sn
   ```

2. Importer la base de données :
   - Ouvrir phpMyAdmin
   - Créer une base de données nommée `mouha`
   - Importer le fichier `SQL File/mouha.sql`

3. Configurer la connexion à la base de données :
   - Copier `pages/admin/includes/dbconnection.example.php` en `pages/admin/includes/dbconnection.php`
   - Copier `pages/utilisateur/includes/dbconnection.example.php` en `pages/utilisateur/includes/dbconnection.php`
   - Modifier les identifiants de connexion dans chaque fichier `dbconnection.php`

4. Lancer Apache et MySQL (via XAMPP/WAMP)

5. Accéder à l'application via : `http://localhost/pages/index.php`

## 🏗️ Structure du projet

```
├── MCD MCT/              # Modèle Conceptuel de Données et Traitements
├── Presentation/          # Vidéo de présentation
├── SQL File/              # Fichier SQL pour la base de données
│   └── mouha.sql
└── pages/
    ├── index.php          # Page d'accueil
    ├── admin/             # Panel administrateur
    │   ├── dashboard.php
    │   ├── login.php
    │   └── includes/      # Header, sidebar, footer, config BDD
    └── utilisateur/       # Panel utilisateur
        ├── dashboard.php
        ├── login.php
        ├── register.php
        └── includes/      # Header, sidebar, footer, config BDD
```

## 🔧 Fonctionnalités

### Utilisateur
- Inscription et connexion
- Demande de certificat de naissance
- Demande de certificat de décès
- Suivi des demandes
- Téléchargement des certificats approuvés
- Vérification en ligne d'un certificat

### Administrateur
- Tableau de bord avec statistiques
- Gestion des demandes (vérification / rejet)
- Recherche de certificats
- Rapports par dates
- Gestion des utilisateurs

## 👤 Auteur

- **Mouhamd Drame** — L2GL Groupe 1, ISI
