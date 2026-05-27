# BGG — Marketplace de jeux de société

Application web PHP/MySQL permettant à des vendeurs de mettre en vente leurs jeux de société. La recherche et la fiche détaillée (image, description, type) sont récupérées en temps réel depuis l'**API XML publique de BoardGameGeek** ([xmlapi2](https://boardgamegeek.com/wiki/page/BGG_XML_API2)).

Projet de 2e année de BTS SIO option SLAM.

## Fonctionnalités

- **Authentification** avec gestion de rôles (vendeur / superviseur)
- **Recherche d'un jeu** via l'API BoardGameGeek (endpoint `xmlapi2/search` puis `xmlapi2/thing`)
- **Ajout au catalogue** : nom, image, description et type récupérés automatiquement depuis BGG
- **Mise en vente** d'un jeu avec prix et état
- **Visualisation du catalogue** d'un vendeur
- **Rôle superviseur** : liste de tous les vendeurs et de leur catalogue
- **Logs applicatifs** via `MakeLog` (dossier `/log`)

## Architecture

Pattern MVC :

```
bgg/
├── index.php          # Routeur principal (paramètre GET ?uc=...)
├── controleurs/       # Contrôleurs : c_login, c_accueil, c_ajouterJeu, c_vente, ...
├── vues/              # Vues PHP : v_login, v_visualiserJeux, v_listeVendeurs, ...
├── inc/               # Modèle PDO (class.Modele.php), sessions, fonctions utilitaires
├── config/            # config.php (non versionné) et config.dist.php
├── css/               # Feuilles de style
├── js/                # Scripts JS
├── log/               # Logs applicatifs (non versionné)
└── vendor/            # Bootstrap, jQuery, jsTree
```

## Installation

1. **Cloner le repo**
   ```bash
   git clone https://github.com/SachaProject/bgg.git
   cd bgg
   ```

2. **Configurer la base de données**
   - Créer une base MySQL/MariaDB
   - Exécuter le script `bgg.sql` pour créer les tables
   - Renommer `config/config.dist.php` en `config/config.php`
   - Renseigner les identifiants de connexion dans `config/config.php`

3. **Donner les droits d'écriture au dossier `log/`**
   ```bash
   chmod -R 755 log/
   ```

4. **Servir avec Apache/Nginx + PHP 7.4+**
   - Pointer le DocumentRoot vers la racine du projet
   - Activer `mod_rewrite` si utilisé

5. **Tester** : ouvrir `http://localhost/bgg/` dans le navigateur

## API BoardGameGeek

Le projet exploite deux endpoints de l'API XML publique de BGG :

| Endpoint | Usage |
|---|---|
| `https://boardgamegeek.com/xmlapi2/search?query=NOM` | Recherche par nom |
| `https://boardgamegeek.com/xmlapi2/thing?id=ID` | Récupération des détails d'un jeu (image, description, type) |

Aucun token n'est nécessaire, l'API est publique.

## Stack

- **PHP 7.4+** (sessions, PDO, simplexml pour parser l'API)
- **MySQL / MariaDB**
- **Bootstrap** + **jQuery** (UI)
- **jsTree** (arborescence)

## Auteur

[Sacha Pedenon](https://github.com/SachaProject) — BTS SIO SLAM
