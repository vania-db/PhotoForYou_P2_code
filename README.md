# 📸 PhotoForYou

**Plateforme de présentation et de gestion d'un catalogue de photographies professionnelles.**

PhotoForYou est une application web développée dans le cadre du BTS SIO SLAM. Elle permet de présenter des photographies, de distinguer les espaces utilisateurs selon leurs rôles et de préparer une future plateforme de vente de photographies.

Le projet est développé progressivement en PHP orienté objet, avec une base de données MySQL et le framework Bootstrap.

---
## 📌 État d'avancement du projet

**Version actuelle : Parties 1 et 2 réalisées.**

Le projet est développé progressivement en plusieurs étapes :

- ✅ **Partie 1 :** Interface Bootstrap, navigation dynamique et gestion des rôles.
- ✅ **Partie 2 :** Modélisation SCD/MLD, base de données, inscription, authentification et gestion des utilisateurs en POO.
- ⏳ **Partie 3 :** En cours de préparation – traitements MySQL, procédures stockées, triggers, API REST et traçabilité.

La Partie 3 n'est pas encore implémentée dans cette version du dépôt. Elle sera intégrée ultérieurement à l'application existante.

---

## 🎯 Objectifs du projet

- Concevoir une interface web responsive à partir d'une maquette client.
- Mettre en place une navigation dynamique selon le rôle de l'utilisateur.
- Développer un système d'inscription et d'authentification.
- Gérer les utilisateurs avec la programmation orientée objet (POO).
- Structurer et sécuriser les échanges avec une base de données MySQL.
- Préparer une architecture évolutive pour les prochaines fonctionnalités.

## 🛠️ Technologies utilisées

| Technologie | Utilisation |
|---|---|
| PHP 8 | Développement côté serveur |
| PHP POO | Organisation du code en classes |
| MySQL 8.4 | Gestion de la base de données |
| PDO | Connexion et requêtes SQL sécurisées |
| Bootstrap 5 | Interface et responsive design |
| HTML5 / CSS3 | Structure et présentation |
| JavaScript | Interactions et validations côté client |
| Git / GitHub | Gestion des versions |
| WAMP | Environnement de développement local |

---

## 👥 Gestion des utilisateurs

L'application prévoit quatre rôles :

| Rôle | Fonctionnalités |
|---|---|
| Visiteur | Consultation du site, inscription et connexion |
| Client | Accès à son espace client, panier et achats |
| Photographe | Accès à son profil, catalogue et ventes |
| Administrateur | Accès à l'espace d'administration |

Le menu de navigation est généré dynamiquement en fonction de l'utilisateur connecté.

## ✨ Fonctionnalités développées

### Partie 1 – Interface et navigation dynamique

- Création de la page d'accueil PhotoForYou.
- Intégration de Bootstrap.
- Création du menu de navigation dynamique.
- Gestion des sessions PHP.
- Gestion des quatre rôles utilisateurs.
- Création des fichiers communs Header et Footer.
- Adaptation de l'interface aux appareils mobiles.

### Partie 2 – Inscription et authentification

**Inscription Client et Photographe :**

- Formulaires Bootstrap distincts.
- Validation des champs obligatoires.
- Vérification des formats et longueurs des données.
- Vérification de l'unicité de l'adresse email.
- Vérification de l'unicité du pseudo photographe.
- Mot de passe de 12 à 32 caractères avec exigences de complexité.
- Confirmation du mot de passe.
- Photo de profil facultative pour le photographe.
- Présentation facultative du photographe.
- Consentement facultatif aux communications marketing.

**Authentification et sécurité :**

- Connexion avec email et mot de passe.
- Vérification des mots de passe avec `password_verify()`.
- Hachage avec `password_hash()`.
- Gestion des sessions PHP.
- Régénération de l'identifiant de session après connexion.
- Vérification humaine par question arithmétique.
- Champ piège anti-robots (honeypot).
- Vérification des données côté serveur.

### Partie 3 – Prévue

- Refonte de la structure de stockage des photographies.
- Procédure stockée MySQL pour modifier les prix.
- Trigger pour historiser les modifications de prix.
- API REST en lecture seule pour consulter le catalogue.
- Journalisation des événements et documentation de sécurité.

---

## 🏗️ Architecture du projet

```text
PhotoForYou/
│
├── assets/
│   └── css/
│       └── style.css
│
├── classes/
│   ├── Security.class.php
│   ├── User.class.php
│   └── UserManager.class.php
│
├── config/
│   ├── config.php
│   └── connexion.php
│
├── database/
│   └── schema.sql
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── inscription/
│   ├── inscriptionClient.php
│   ├── inscriptionPhotographe.php
│   ├── formulaire.php
│   └── traitementInscription.php
│
├── index.php
├── inscription.php
├── login.php
├── logout.php
│
├── .gitignore
└── README.md
```

## 🗄️ Base de données

La base de données s'appelle `photoforyou`.

Elle comprend notamment les tables suivantes :

**users**
- `id_user` : identifiant unique.
- `prenom` : prénom.
- `nom` : nom.
- `email` : adresse électronique unique.
- `password_hash` : mot de passe haché.
- `role` : rôle de l'utilisateur.
- `consentement_marketing` : consentement aux communications.
- `date_inscription` : date de création du compte.

**photographes**
- `id_user` : identifiant et clé étrangère vers users.
- `pseudo` : pseudonyme unique.
- `photo_profil` : chemin de la photo facultative.
- `presentation` : présentation facultative.

Les relations entre les tables sont assurées par des clés étrangères.

## ⚙️ Installation et configuration

### 1. Prérequis

- WAMP Server.
- PHP 8 ou supérieur.
- MySQL 8.4.
- Extension PDO MySQL activée.
- Extension Fileinfo activée.

### 2. Cloner le dépôt

```bash
git clone https://github.com/VOTRE-PSEUDO/PhotoForYou.git
```

Placer ensuite le dossier dans :

```text
C:\wamp64\www\PhotoForYou
```

### 3. Créer la base de données

Ouvrir phpMyAdmin et importer le fichier :

```text
database/schema.sql
```

Ce script crée la base `photoforyou` ainsi que les tables `users` et `photographes`.

### 4. Configurer la connexion

Modifier les paramètres dans :

```text
config/connexion.php
```

Adapter notamment :

```php
const DB_HOST = 'localhost';
const DB_NAME = 'photoforyou';
const DB_USER = 'root';
const DB_PASS = '';
```

Les identifiants doivent correspondre à la configuration MySQL locale.

### 5. Lancer l'application

Démarrer Apache et MySQL depuis WAMP, puis ouvrir :

[http://localhost/PhotoForYou/](http://localhost/PhotoForYou/)

---

## 🔐 Sécurité

Les principales mesures mises en place sont :

- Hachage des mots de passe.
- Requêtes préparées avec PDO.
- Validation des données côté serveur.
- Vérification des rôles et des sessions.
- Protection des formulaires contre les soumissions automatisées simples.
- Contrôle des types et tailles des images.
- Contraintes d'intégrité dans MySQL.

**Important :** les pages privées doivent également effectuer un contrôle des autorisations côté serveur. La simple dissimulation des liens dans le menu ne constitue pas une protection suffisante.

La question arithmétique et le honeypot sont des protections pédagogiques et ne remplacent pas un dispositif CAPTCHA spécialisé.

---

## 🧪 Environnement de développement

Projet développé et testé localement avec :

- Windows
- WAMP
- Visual Studio Code
- MySQL
- Git et GitHub

Les comptes de test et les données de démonstration sont destinés à l'environnement local.

---

## 📚 Contexte pédagogique

Ce projet permet de mettre en pratique les compétences du BTS SIO, option SLAM :

- Développement d'applications web.
- Programmation orientée objet.
- Gestion des bases de données relationnelles.
- Sécurisation des applications.
- Gestion des sessions et des utilisateurs.
- Utilisation de Git et GitHub.
- Organisation et documentation d'un projet informatique.

**Projet réalisé dans le cadre du BTS SIO – Option SLAM.**
