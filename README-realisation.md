# Comment c'est réalisé (journal des demandes)

Ce fichier explique **comment chaque demande a été faite**, pour pouvoir l'expliquer à l'oral.
Il est complété à chaque nouvelle demande (le plus récent en haut). Le `README.md` principal n'est pas touché.

---

## 14/12/2026 — Correction des couleurs de l'accueil mobile

**Problème** : sur mobile, la 1re page (« Bienvenue sur Uply ! ») ne finissait pas en bleu. J'avais mis **un seul dégradé sur toute la page** (2 écrans), donc le 1er écran s'arrêtait au violet.

**Solution** : dans `src/scss/module/_home.scss`, le `background: linear-gradient(...)` est passé de `.home` à `.home__ecran`.
Chaque écran a maintenant **son propre dégradé rose → bleu**, comme sur la maquette Figma (frames `HOME`).

**Pourquoi ça marche** : `.home__ecran` fait au moins la hauteur de l'écran (`min-height: 100svh`), donc le dégradé commence en rose en haut et finit en bleu en bas, à chaque écran.

Les couleurs viennent des variables de `base/_variables.scss` (`$couleur-rose`, `$couleur-bleu`), rien n'est écrit en dur.

**Pour tester** : recompiler (`node_modules/.bin/sass src/scss/main.scss public/css/style.css`), ouvrir la page en largeur 393px et descendre.

---

## 14/12/2026 — Page d'accueil (mobile + PC)

**Source** : maquette Figma (frames `HOME` pour le mobile, `SWIPE PC` pour le PC), lue avec le connecteur Figma (couleurs, tailles, espacements).

### Étapes
1. **Branche** : `git checkout -b adem-accueil` depuis `main`.
2. **Variables** (`src/scss/base/_variables.scss`) : couleurs de la charte (rose `#e02a88`, bleu `#1c4e6d`, turquoise `#50b9a8`, gris `#d7d7d7`), polices, tailles, interlettrage, espacements, breakpoint (`$breakpoint-pc: 768px`).
3. **Mixin** (`src/scss/base/_mixins.scss`) : `@mixin pc` = un `@media (min-width: 768px)`. On écrit le mobile d'abord (**mobile first**), puis on surcharge pour le PC.
4. **Style** (`src/scss/module/_home.scss`) en **BEM** : `.home`, `.home__ecran`, `.home__logo`, `.home__titre`, `.home__texte`, `.home__boutons`, `.home__bouton`.
5. **MVC** :
   - `src/Controllers/AccueilControllers.php` : `index()` appelle `render('Accueil/home', ...)`.
   - `src/Views/Accueil/home.php` : le HTML de la page.
   - `public/index.php` : le `match` envoie `accueil` vers l'accueil et `badges` vers la liste des badges.
6. **Compilation** : `node_modules/.bin/sass src/scss/main.scss public/css/style.css`.

### Comment mobile et PC partagent le même HTML
La page a **2 écrans** :
- `home__ecran--bienvenue` (« Bienvenue sur Uply ! » + « C'est parti ! ») : **caché sur PC** avec `display: none` dans le mixin `pc`.
- `home__ecran--choix` (« Que voulez-vous voir ? » + 2 boutons) : visible partout.
- `home__logo` (UPLY + trait) : **caché sur mobile**, affiché sur PC.

Le bouton « C'est parti ! » est un lien `#choix` : il descend vers le 2e écran (ancre HTML, pas de JavaScript).

### Autres changements
- `.liste-badges` (layout) : le flex centré des badges ne s'applique plus à tout le `main`, sinon l'accueil n'aurait pas été en pleine largeur. `Etudiant/liste.php` est entouré de cette classe.
- `state/_survol.scss` : survol / focus des boutons (fond blanc, texte rose).

### Limites actuelles
- Les polices **Manrope** et **Agenda** ne sont pas chargées : il y a une police de secours.
- Le lien « Trouver mon étudiant parfait » (`?url=wizard`) mène à la 404 tant que le wizard n'existe pas.
