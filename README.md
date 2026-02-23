# 🏪 MARCHESBENIN - Gestion des Marchés

Application web de gestion des marchés du Bénin développée en PHP et Bootstrap.

## 📋 Fonctionnalités
- Liste de tous les marchés sous forme de cartes
- Ajouter un nouveau marché avec image
- Modifier un marché existant
- Supprimer un marché
- Ajouter une ville
- Modifier une ville
- Supprimer une ville

## 🛠️ Technologies utilisées
- PHP
- MySQL
- Bootstrap 5
- WAMP

## ⚙️ Installation
1. Cloner le projet dans le dossier `www` de WAMP :
```
   git clone https://github.com/Thibaut-Acakpo/marchesBenin.git
```
2. Importer `marchesbenin.sql` dans phpMyAdmin

3. Configurer `connexion.php` avec tes identifiants :
```php
   $connexion = mysqli_connect("localhost", "root", "", "marchesBenin");
```
4. Créer le dossier `image/` à la racine du projet

5. Lancer WAMP et accéder à :
```
   http://localhost/marchesBenin
```

## 📁 Structure du projet
```
marchesBenin/
├── image/
├── css/
│   └── bootstrap.min.css
├── js/
│   └── bootstrap.bundle.min.js
├── connexion.php
├── menu.php
├── index.php
├── create.php
├── tr_create.php
├── modifier.php
├── tr_modifier.php
├── supprimer.php (via index.php)
├── ajouter_ville.php
├── tr_ajout_ville.php
├── modifier_ville.php
├── tr_modifier_ville.php
├── ville.php
├── supprimer_ville.php
└── marchesbenin.sql
```

## 👤 Auteur
**Thibaut Acakpo**