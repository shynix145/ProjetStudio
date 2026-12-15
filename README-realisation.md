# Comment c'est réalisé (journal des demandes)

Ce fichier explique **comment chaque demande a été faite**, pour pouvoir l'expliquer à l'oral.
Il est complété à chaque nouvelle demande (le plus récent en haut). Le `README.md` principal n'est pas touché.

---

## 15/12/2026 — Icônes du footer mobile plus grandes

**Demande** : les SVG de la barre du bas (mobile) étaient trop petits par rapport à la maquette Figma.

**Ce que dit la maquette** (frame `SWIPE tableau`) : étoile (wizard) 30px, souris (swipe) 25x40px, marque-page (favoris) 26x30px. Ces tailles sont celles du **dessin** lui-même.

**Le problème** : nos SVG ont un `viewBox="0 0 24 24"` et le dessin n'en occupe qu'environ 80 %. Avec `width: 30px` sur le SVG, le dessin ne faisait que ~24px.

**Ce que j'ai fait**
1. `base/_variables.scss` : 3 variables, une par icône (`$pied-icone-wizard: 38px`, `$pied-icone-swipe: 49px`, `$pied-icone-favoris: 40px`), calculées pour que le dessin ait la taille de la maquette. Une variable `$pied-trait: 2px` pour l'épaisseur du trait.
2. `module/_pied.scss` : une taille par lien avec `&__lien:nth-child(1) svg`, `(2)` et `(3)`.
3. **`vector-effect: non-scaling-stroke`** sur les `path` et `rect` : quand on agrandit un SVG, son trait grossit aussi. Cette propriété garde un trait de 2px quelle que soit la taille, donc les icônes restent fines comme sur Figma.

**Pour régler** : change les 3 variables `$pied-icone-*` si tu veux encore plus gros ou plus petit.

---

## 14/12/2026 — Défilement vers le bas entre les étapes (remplace le glissement horizontal)

**Demande** : pas un glissement de côté, mais un effet de **défilement vers le bas** à chaque clic sur *valider*.

**Ce qui change** (juste la direction de l'animation, le reste du principe est expliqué dans la section « Effet de glissement » plus bas) :
- Les `@keyframes` s'appellent maintenant `wizard-defile-bas` et `wizard-defile-haut` et utilisent **`translateY`** (vertical) au lieu de `translateX`.
- **valider** : l'étape arrive depuis le **bas** en remontant (`translateY(60px)` -> `0`) avec un fondu. L'œil a l'impression que la page défile vers le bas jusqu'à la nouvelle étape.
- **Retour** : l'inverse, l'étape arrive depuis le **haut** (`translateY(-60px)` -> `0`), comme un défilement vers le haut.
- Le sens vient toujours du paramètre `sens` de l'URL (`&sens=retour`), rien n'a changé dans le PHP.

**Pour régler** : `$decalage-slide` (distance) et `$duree-slide` (durée) dans `base/_variables.scss`.

---

## 14/12/2026 — Effet de glissement à chaque étape du wizard

**Demande** : un effet « scroll » à chaque clic sur suivant. Chaque étape est une nouvelle page PHP, donc j'ai fait un **glissement en CSS** : le contenu de l'étape arrive de la droite quand on clique sur *valider*, et de la gauche quand on clique sur *Retour*. Pas de JavaScript.

### Comment ça marche
1. **`@keyframes`** (dans `_wizard.scss`) : `wizard-glisse-droite` et `wizard-glisse-gauche`. Seul le point de départ est écrit (`opacity: 0` + `translateX(±60px)`), le navigateur anime jusqu'à l'état normal de l'élément.
2. **`animation`** sur `.wizard__form` : se joue **au chargement de la page**, donc à chaque étape. Le header et le titre ne bougent pas.
3. **Le sens** : le lien *Retour* ajoute `&sens=retour` dans l'URL. Le contrôleur lit ce paramètre (`'retour'` ou `'suivant'` par défaut, sinon on ignore) et la vue ajoute la classe `wizard__form--retour` ou `wizard__form--suivant`.
4. **Variables** : durée (`$duree-slide`) et distance (`$decalage-slide`) dans `base/_variables.scss`.
5. **Accessibilité** : `@media (prefers-reduced-motion: reduce)` coupe l'animation pour ceux qui l'ont désactivée dans leur système.

### Limite
Ce n'est pas un vrai scroll : la page est rechargée à chaque étape. Un scroll fluide entre les 4 étapes demanderait de les mettre toutes sur la même page + du JavaScript (hors du cours).

---

## 14/12/2026 — Le wizard (4 étapes, mobile + PC)

**Source** : maquette Figma (frames `Wizard`, `Wizard(dev)`, `Wizard(market)`, `Wizard (designer)` et la version PC `Wizard` 1440px), lue avec le connecteur Figma. Branche : `adem-wizard`.

### Le principe : pas de JavaScript, pas de session
Chaque étape est **une page PHP** avec un formulaire en **GET**. Les réponses voyagent dans l'URL :

```
?url=wizard&etape=1                                      -> domaine
?url=wizard&etape=2&domaine=dev                          -> projet
?url=wizard&etape=3&domaine=dev&projet=back              -> contrat
?url=wizard&etape=4&domaine=dev&projet=back&contrat=stage -> niveau
?url=resultats&domaine=...&projet=...&contrat=...&niveau=...
```
- **valider** = le bouton `submit` du formulaire. Il envoie la réponse choisie + les réponses précédentes (des `<input type="hidden">`) + le numéro de l'étape suivante.
- **Retour** = un simple lien vers l'étape d'avant, avec les mêmes paramètres, donc le choix déjà fait reste coché.

### Les fichiers
1. `public/index.php` : 2 nouvelles routes dans le `match` : `wizard` et `resultats`.
2. `src/Controllers/WizardControllers.php` :
   - les listes de choix sont des tableaux (`valeur dans l'URL => texte affiché`) ; les projets dépendent du domaine ;
   - `lire()` ne garde une valeur de l'URL que si elle est dans la liste, sinon le 1er choix (l'URL peut être modifiée par n'importe qui) ;
   - `index()` prépare ce qui change selon l'étape (champ, choix, question, bouton retour, champs cachés) puis appelle **une seule vue** ;
   - `resultats()` filtre les étudiants (voir plus bas).
3. `src/Views/Wizard/etape.php` : **une vue pour les 4 étapes**, avec des `foreach` (étapes, choix) et `<?= e(...) ?>` pour échapper.
4. `src/Views/Wizard/resultats.php` : réutilise la vue des badges (`Etudiant/liste.php`) ou affiche « Aucun profil ».
5. `public/images/wizard/` : les icônes SVG téléchargées depuis Figma (réglages, coche, ordinateur, palette, haut-parleur en 3 morceaux, mallette, presse-papiers, personne).

### Les choix sélectionnés sans JavaScript
Chaque choix est un `<input type="radio">` caché suivi d'un `<label>`. Le CSS utilise le sélecteur frère `+` :
```scss
.wizard__radio:checked + .wizard__option { border-color: rose; background: ... }
```
Quand la case est cochée, le label juste après change d'apparence (et la coche apparaît). Cliquer sur le label coche la case grâce à `for="..."`.

### Le SCSS
- `src/scss/module/_wizard.scss` (BEM : `.wizard__etape`, `.wizard__option`...), toutes les valeurs viennent de `base/_variables.scss`.
- **Mobile first** : le mobile est écrit d'abord, le mixin `pc` surcharge à partir de 768px.
- **Variables CSS** `--cercle`, `--ligne`, `--echelle`... : elles changent entre mobile et PC, donc les mêmes règles servent aux 2 tailles (ronds de 36px puis 76px).
- **Icônes colorées** : le mixin `icone-masque` (dans `base/_mixins.scss`) utilise `mask` + `background: currentColor`. L'icône est noire, et devient rose quand le choix est sélectionné.
- **Grille PC** : le formulaire passe en `grid-template-areas` (question à gauche, étapes à droite, puis choix, puis boutons).

### Les résultats
`resultats()` parcourt `findAll()` avec un `foreach` et garde les **3 premiers** profils qui correspondent :
- domaine -> spécialité en base (dev = 2, création = 1 et 3, marketing = 1) ;
- contrat : « alternance » accepte aussi « stage et alternance » ; « je ne sais pas » = pas de filtre ;
- niveau : B1, B2 ou B3 exact.

### Limites actuelles
- L'étape **projet** n'est pas utilisée pour filtrer : il faudrait relier les projets aux compétences (un `JOIN`, hors du cours).
- Polices **Manrope, Lexend Deca et Agenda** non chargées : police de secours.
- Seul l'écran PC de l'étape 1 existe dans la maquette : les étapes 2 à 4 PC reprennent la même mise en page.
- Les liens **SWIPE** et **FAVORIS** du menu PC : SWIPE va vers la liste des badges, FAVORIS mène à la 404 (page pas encore faite).
- La page de résultats n'a pas de maquette : mise en page minimale.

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
