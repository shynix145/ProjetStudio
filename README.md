# ProjetStudio — Adopte un étudiant

Site qui présente les étudiants sous forme de **badges** (cartes) : nom, âge, spécialité, niveau, type de contrat recherché, description, photo, portfolio et LinkedIn.
L'objectif est d'aider les étudiants à trouver un stage ou une alternance.

Projet réalisé en **PHP orienté objet** avec une architecture **MVC**, sur le modèle du cours (projet Bibliothèque).

---

## Technologies

- PHP 8 (POO, `declare(strict_types=1)`)
- MySQL avec PDO (requêtes préparées)
- Composer (autoload PSR-4)
- SCSS compilé en CSS
- MAMP en local

---

## Installation

1. **Cloner le projet** dans le dossier `htdocs` de MAMP :
   ```bash
   git clone https://github.com/shynix145/ProjetStudio.git
   ```

2. **Créer la base de données** : dans phpMyAdmin (ou un client SQL), importer le fichier `etudiant.sql`.
   Il crée la base `adopte_un_etudiant`, ses tables et les données de départ.

3. **Vérifier la connexion** dans `config/database.php` :
   ```php
   $host = '127.0.0.1';
   $port = 8889;          // MAMP Mac : 8889 / MySQL classique : 3306
   $dbname = 'adopte_un_etudiant';
   $user = 'root';
   $pass = 'root';
   $charset = 'utf8mb4';
   ```
   ⚠️ Toute l'équipe doit utiliser le **même port**, sinon on s'écrase la config à chaque push.

4. **Autoload** : le dossier `vendor/` est déjà dans le dépôt.
   Si une classe n'est pas trouvée après l'ajout d'un nouveau dossier, régénérer l'autoload :
   ```bash
   composer dump-autoload
   ```

5. **Lancer le site** : démarrer MAMP puis ouvrir
   `http://localhost:8888/ProjetStudio/public/`

---

## Structure du projet

```
ProjetStudio/
├── config/
│   └── database.php          # paramètres de connexion à la base
├── public/                   # seul dossier accessible depuis le navigateur
│   ├── index.php             # point d'entrée + routeur
│   ├── css/style.css         # CSS compilé (ne pas modifier à la main)
│   └── images/               # photos des étudiants
├── src/
│   ├── Controllers/          # reçoivent la requête, appellent les modèles, affichent une vue
│   ├── Helper/function.php   # render(), hydrate(), e()
│   ├── Models/               # entités, repositories et connexion (Database)
│   ├── Views/                # layout.php + une vue par page
│   └── scss/                 # styles sources (base, theme, layout, module, state)
├── vendor/                   # autoload généré par Composer
├── composer.json
└── etudiant.sql              # création de la base + données
```

---

## Fonctionnement (MVC)

1. Le navigateur appelle `public/index.php?url=...`
2. Le **routeur** (`match`) choisit la méthode du contrôleur à exécuter.
3. Le **contrôleur** demande les données au **repository**.
4. Le **repository** interroge la base (PDO, requête préparée) et transforme chaque ligne en objet avec `hydrate()`.
5. Le contrôleur appelle `render('dossier/vue', [...])`, qui affiche la **vue** à l'intérieur du `layout.php`.

### Routes

| URL | Contrôleur | Page |
|---|---|---|
| `?url=accueil` (par défaut) | `EtudiantControllers::index()` | Liste des badges |
| toute autre URL | `EtudiantControllers::PageErreur()` | Page 404 |

---

## Conventions de code

- Namespace `App\` = dossier `src/` (ex. `App\Models\Etudiant` → `src/Models/Etudiant.php`).
- Une **entité** par table (`Etudiant`, `Specialite`) : propriétés `private` + getters / setters.
- Un **repository** par entité (`EtudiantRepository`…) : toutes les requêtes SQL sont là, toujours **préparées**.
- Connexion unique via `Database::getInstance()->getConnexion()`.
- Les noms de colonnes correspondent aux setters : `portfolio_url` → `setPortfolioUrl()`.
- Dans les vues, **toujours afficher avec `e()`** pour se protéger des failles XSS :
  ```php
  <?= e($etudiant->getPrenom()) ?>
  ```

---

## Styles (SCSS)

Les fichiers sources sont dans `src/scss/`. Après une modification, recompiler :

```bash
sass src/scss/main.scss public/css/style.css
```

Pour recompiler automatiquement à chaque sauvegarde :

```bash
sass --watch src/scss/main.scss public/css/style.css
```

---

## Fonctionnalités prévues

**Téléphone**
- Défilement des cartes de droite a gauche, comme sur les réseaux sociaux
- Un clic retourne la carte
- Au verso : un bouton pour découvrir l'étudiant en détail

**Ordinateur**
- Défilement des cartes de droite à gauche : le badge du centre est mis en avant, les autres sont floutés (flèches, touches ← → ou clic sur un badge)
- Au survol, la carte se retourne
- Au verso : un bouton pour découvrir l'étudiant en détail
