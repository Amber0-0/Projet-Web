# Projet-Web – Collection de cartes Magic The Gathering 

Application web en **PHP** pour gérer une collection de cartes *Magic The Gathering* : afficher, ajouter, modifier et supprimer des cartes.

## Technologies

- PHP 8.4
- MySQL (InnoDB, UTF-8)
- [Twig](https://twig.symfony.com/) 3
- [Composer](https://getcomposer.org/)
- [PHPUnit](https://phpunit.de/) 13 
- HTML / CSS
- Environnement de développement : WAMP

## Installation

1. **Cloner le dépôt** dans le dossier web du serveur (par exemple `C:\wamp64\www\Projet-Web`).
2. **Installer les dépendances** :
   ```bash
   composer install
   ```
3. **Créer la base de données** : importer le script SQL du dossier `dump-sql/` (par exemple depuis l'onglet *SQL* de phpMyAdmin). Il crée la base `mtg` et la table `card`.
4. **Configurer la connexion** : copier `config/dev_sample.ini` en `config/dev.ini`, puis renseigner le nom de la base, l'utilisateur et le mot de passe :
   ```ini
   [DB]
   dsn = 'mysql:host=localhost;dbname=mtg;charset=utf8';
   user = 'root';
   pass = '';
   ```
   Les fichiers `.ini` contenant des identifiants sont ignorés par Git (voir `.gitignore`).
5. **Lancer le site** : démarrer WAMP puis ouvrir `http://localhost/Projet-Web/`.

## Base de données

Une seule table pour le moment, `card`. L'identifiant est un `CHAR(36)`.

| Colonne | Type | Remarque |
|---|---|---|
| `id` | `CHAR(36)` | clé primaire |
| `name` | `VARCHAR(255)` | |
| `cost` | `VARCHAR(50)` | coût de mana en texte, par exemple `{1}{G}{G}` |
| `types` | `VARCHAR(255)` | |
| `flavortext` | `TEXT` | facultatif |
| `textbox` | `TEXT` | facultatif |
| `rarity` | `VARCHAR(50)` | |
| `power` | `INT` | facultatif |
| `toughness` | `INT` | facultatif |
| `extension` | `VARCHAR(100)` | |
| `illustrator` | `VARCHAR(255)` | |
| `url_img` | `VARCHAR(500)` | |

## Routes

Toutes les routes passent par `index.php` avec un paramètre `action`.

| URL | Rôle |
|---|---|
| `index.php` | Liste des cartes |
| `index.php?action=add-card` | Formulaire d'ajout (GET) et enregistrement (POST) |
| `index.php?action=edit-card&id=...` | Formulaire prérempli (GET) et mise à jour (POST) |
| `index.php?action=del-card&id=...` | Suppression d'une carte |
| `index.php?action=add-card-extension` | Formulaire d'extension (pas encore fonctionnel) |
| `index.php?action=logs` | Journal de logs (à venir) |
| `index.php?action=login` | Connexion (à venir) |

Une action inconnue renvoie vers la liste des cartes.

## Architecture

```text
📦 Projet-Web
 ┣ 📂config        Config, ConfigMode et fichiers .ini
 ┣ 📂controllers   MainController, CardController et le routeur (Router/)
 ┣ 📂exceptions    Exceptions personnalisées (CardNotFoundException)
 ┣ 📂helpers       UUID, Message
 ┣ 📂models        Card, CardDAO, BasePDODAO
 ┣ 📂public        css/ et img/
 ┣ 📂services      CardService
 ┣ 📂tests         CardTest, UUIDTest
 ┣ 📂views         Templates Twig
 ┣ 📂dump-sql      Scripts SQL (création et données)
 ┗ 📜index.php     Point d'entrée
```

**Fonctionnement d'une requête** : `index.php` crée le routeur → le routeur lit `action` et choisit la route → la route appelle le contrôleur → le contrôleur utilise le service, qui utilise le DAO → la vue Twig est générée.

## Tests

Les tests utilisent une base séparée, `mtg_test` (une copie de `mtg`), configurée dans `config/tests.ini`.

Depuis le dossier `tests` :

```bash
cd tests
php ../vendor/bin/phpunit CardTest.php
```

Les tests vérifient la récupération de toutes les cartes, d'une carte par son id, et la levée d'une exception pour un id inexistant.

## Avancement

- [x] **Partie 1** : Draw (mise en place du projet, Composer, Twig, premier contrôleur, PHPUnit)
- [x] **Partie 2** : Stocker et afficher les données (base de données, DAO, service, tests, affichage des cartes)
- [x] **Partie 3** : Naviguer entre les pages moussaillon (menu, routeur, pages et formulaires, page d'erreur)
- [x] **Partie 4** : Invoquer et Éxiler (Création, suppression et modification des cartes)
- [ ] **Partie 5** : Extension Remaster

## Objectifs du projet/Roadmap 

- [x] Afficher la liste des cartes
- [x] Ajouter des cartes à la BD
- [x] Éditer une carte
- [x] Supprimer une carte
- [ ] Gérer une authentification
- [ ] Gérer un journal de log
- [ ] Gérer les données liées à une carte
- [x] Avoir un design simple et fonctionnel
- [ ] Afficher correctement la loyauté des "Legendary Planeswalker - Elspeth"
- [x] Avoir un affichage en grille (pour mieux voir les differentes cartes)

## Auteur

@Amber0-0 – étudiant à l'ESEO.
- [Github](https://github.com/Amber0-0)
- [LinkedIn](https://www.linkedin.com/in/enzo-silva-ba24341a5/)

@L0mens - Enseignant à l'IUT d'informatique de Dijon et à ESEO Dijon
- [Github](https://github.com/l0mens)
- [LinkedIn](https://www.linkedin.com/in/lomens/)









