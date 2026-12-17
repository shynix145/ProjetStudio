# Comment c'est réalisé (journal des demandes)

Ce fichier explique **comment chaque demande a été faite**, pour pouvoir l'expliquer à l'oral.
Il est complété à chaque nouvelle demande (le plus récent en haut). Le `README.md` principal n'est pas touché.

---

## 17/12/2026 : logo sur les 2 écrans d'accueil du téléphone

1. **Vue** (`home.php`) : le même logo blanc est ajouté au-dessus de « Bienvenue sur Uply ! ».
2. **CSS** (`_home.scss`) : on retire le `display: none` du logo mobile. Hauteur `$taille-logo-mobile` (4rem) sur téléphone, `$taille-logo` (6rem) à partir de 768px.

**Vérifié** à 375px (écran de bienvenue et écran de choix) et sur PC.

---

## 17/12/2026 : bande blanche de Safari iPhone sur l'accueil

**Problème** : l'écran dégradé fait `100svh` (hauteur quand les barres de Safari sont affichées). En dessous, Safari montrait le fond de la page, blanc.

1. **CSS** (`_home.scss`) : `body:not(.avec-pied)` (la page sans header, donc l'accueil) a le fond bleu de fin de dégradé.
2. **HTML** (`layout.php`) : `<meta name="theme-color">` rose sur l'accueil, pour la barre du haut de Safari.

---

## 16/12/2026 : étoile et cœur sur les cartes

**Demande** : la forme du Figma selon la spécialité (cœur = développement, étoile = créa).

1. **Fichiers** : `public/images/forme-etoile.svg` et `forme-coeur.svg`, exportés du Figma.
2. **Vues** (`badge.php`, `Favoris/liste.php`) : un `<span class="badge-forme">`, avec `--coeur` si le titre est `DEVELOPER`.
3. **CSS** (`_badge.scss`) : le SVG sert de masque, donc la forme prend la couleur de la carte. Position et taille en %, inclinaison avec `rotate`.

**Vérifié** sur le swipe, le tableau et les favoris.

---

## 16/12/2026 : logo blanc sur l'accueil, « talent » sur le bouton

1. **Vue** (`home.php`) : le texte « UPLY » est remplacé par `logo-blanc.svg` (le fond est coloré, donc toujours blanc).
2. **CSS** (`_home.scss`) : l'image a la hauteur `$taille-logo`, le trait sous le logo reste.
3. **Texte** : « Trouver mon étudiant parfait » devient « Trouver mon talent parfait ».

---

## 16/12/2026 : logo de la créa dans le header et le footer

**Demande** : remplacer le texte « UPLY » par les logos SVG de Léa (un par thème).

1. **Fichiers** : `public/images/logo-noir.svg` (mode clair) et `logo-blanc.svg` (mode sombre).
2. **PHP** (`function.php`) : `logoUply()` choisit le fichier avec `themeSombre()`. Utilisée dans `header.php` et `footer.php`.
3. **CSS** : on règle seulement la hauteur (`$logo-entete-hauteur`, `$logo-pied-hauteur`), la largeur suit.

**Vérifié** en clair et en sombre, sur ordinateur et en 375px.

---

## 16/12/2026 : flèches du carrousel bien centrées (branche `adem-footer`)

**Problème** : les flèches étaient des caractères de texte (`‹` `›`). La police les place un peu bas ou de travers dans le rond.

1. **Vue** (`liste.php`) : remplacées par un petit chevron dessiné en SVG.
2. **CSS** (`_swipe.scss`) : `padding: 0` sur le bouton, et le SVG prend 45 % du rond avec le mixin `icone-trait`.

**Vérifié** : écart de 0px avec le centre du rond pour les deux flèches, en clair et en sombre.

---

## 16/12/2026 : ce que le badge affiche + compte admin

**Affichage** (tri par ordre alphabétique) :

1. **Icônes au recto** : 3 au maximum, les logiciels d'abord, puis les compétences. Au verso (« Mes outils ») : tout.
2. **Bulles au recto** : les 3 premières compétences pour un designer, seulement Back-end et Front-end pour un développeur (`repartirCompetences`). Les autres vont au verso.

**Admin** : se donne à la main en base (`UPDATE compte SET est_admin = 1 WHERE email = ...`), puis se reconnecter pour voir le lien ADMIN.

---

## 16/12/2026 : halo du fil LED moins fort (branche `adem-footer`)

**Demande** : un peu moins de brillance. Dans `_sombre.scss`, les trois `drop-shadow` sont plus petits (2, 6 et 12px au lieu de 3, 9 et 20px) et plus transparents. Puis, pour un effet léger, il n'en reste que deux (2 et 6px).

---

## 16/12/2026 : bulles de compétences plus aérées (branche `adem-footer`)

**Demande** : le texte était serré dans les bulles.

1. **Badges** (`_badge.scss`) : padding haut/bas de `2px` à `4px`.
2. **Cartes favoris** (`_favoris.scss`) : de `1px` à `3px`.
3. **Verso des badges** : `6px` (`.badge-verso .badge-competences li`), car les 4px ne se voyaient pas assez.

---

## 16/12/2026 : footer visible seulement en descendant (branche `adem-footer`)

**Demande** : ne plus voir le logo UPLY deux fois au chargement.

1. **CSS** (`_bas-de-page.scss`) : `min-height: 100vh` sur `main` (sur PC). La page fait au moins la hauteur de l'écran, donc le footer commence juste en dessous.
2. Cela remplace le montage `flex` de la première version : moins de code.

**Vérifié** à 1900×950 sur swipe, favoris, wizard et mentions légales.

---

## 16/12/2026 : footer complété (branche `adem-footer`)

**Demande** : un footer un peu plus riche, sans alourdir la page.

1. **3 colonnes** (`display: grid` avec `1fr auto 1fr`) : logo + phrase de présentation, liens, copyright.
2. **Liens** : Mentions légales, Données personnelles et Cookies, qui visent les ancres `#donnees` et `#cookies` de la page existante.
3. **Année** : `date('Y')`, pas besoin de la changer à la main.

**Vérifié** à 768 et 1440px, en clair et en sombre.

---

## 16/12/2026 : fil noir en mode clair, fil LED en mode sombre (branche `adem-footer`)

**Demande** : le fil qui tient les badges en noir en clair, et blanc lumineux comme une guirlande LED en sombre.

1. **Clair** (`_swipe.scss`) : `stroke: $couleur-noir` sur `.swipe-fil-trait`.
2. **Sombre** (`_sombre.scss`) : trait blanc avec trois `drop-shadow` blancs superposés, du plus serré au plus large, ce qui fait le halo. Pas d'image ni de JavaScript.
3. Le fil n'existe que sur ordinateur.

**Vérifié** à 1440px dans les deux modes.

---

## 16/12/2026 : footer sur ordinateur (branche `adem-footer`)

**Demande** : un footer sur la version PC avec un lien vers les mentions légales, sans passer par l'engrenage.

1. **HTML** (`footer.php`) : une balise `<footer>` avec le logo et le lien `?url=mentions-legales`. La route existait déjà.
2. **CSS** (`_bas-de-page.scss`) : caché sur téléphone, affiché dès 768px. `min-height: 100vh` + `flex: 1` sur `main` le gardent en bas même sur une page courte.
3. **Engrenage** : sur PC le lien « Mentions légales » est retiré du menu ; sur téléphone il reste, faute de footer.
4. Couleur du texte héritée : le footer suit le mode clair et sombre.

**Vérifié** à 1440px (swipe, favoris, clic vers les mentions) et à 375px (pas de footer).

---

## 16/12/2026 : vue tableau plus grande sur téléphone (sur `main`)

**Demande** : grossir les cartes de la vue tableau sur téléphone.

1. **Cause** : entre 360 et 767px la carte gardait la même taille (167px), avec beaucoup de vide autour.
2. **Correctif** (`_variables.scss`) : des paliers en plus dans `$tableau-paliers`, pour que la carte remplisse sa colonne. Toujours 2 par rangée.

**Vérifié** de 320 à 767px : 2 cartes par rangée, sans chevauchement (ex. 258px à 570px de large, 177px à 390px).

---

## 16/12/2026 : cartes favoris plus grandes, 4 par rangée maximum (sur `main`)

**Demande** : grossir les cartes de la page favoris comme en vue tableau, avec 4 par rangée au maximum.

1. **Taille** (`_favoris.scss`) : `zoom` sur la carte entière (1.1, puis 1.25 dès 1700px), texte et icônes grossissent ensemble.
2. **Grille** : 1 carte sur téléphone, 2 dès 768px, 3 dès 1100px, 4 dès 1440px et jamais plus. 2 par rangée sur téléphone rendrait le texte illisible.
3. **Icônes sans fond** : les carrés noirs (clair) et blancs (sombre) derrière les logiciels sont retirés, comme sur les badges.

**Vérifié** à 320, 375, 768, 1100, 1440 et 1920px.

---

## 16/12/2026 : icônes en couleur et sans fond (branche `adem-card`)

**Demande** : toutes les icônes des badges en couleur, sans fond derrière.

1. **Logos** (Photoshop, Illustrator, InDesign, Canva, Javascript) : on a retiré le carré ou le rond dans le SVG, mis les lettres à la couleur de la marque et recadré avec `viewBox`.
2. **GitHub, Back-end, SQL** : couleur changée pour rester lisible sur carte claire et sombre.
3. **Pictogrammes** (front-end, base de données, community, identité visuelle, maquettage, stratégie) : remplacés par **Fluent Emoji Flat** de Microsoft (licence MIT), récupérés via `api.iconify.design` et enregistrés dans le projet.
4. **Mode sombre** (`_sombre.scss`) : la tuile blanche derrière les icônes est supprimée.

Aucun nom de fichier changé : rien à modifier dans la base.

---

## 16/12/2026 : vue tableau en 4 / 2 et cartes plus grandes (branche `adem-card`)

**Demande** : 4 cartes par rangée sur ordi, 2 sur téléphone, et des cartes plus grandes.

1. **Grille** (`_swipe.scss`) : `repeat(2, ...)` sur mobile, `repeat(4, ...)` sur PC, centrée.
2. **Taille** (`_variables.scss`) : une liste `$tableau-paliers` donne le `zoom` de la carte selon la largeur d'écran, parcourue avec `@each`. Sur un écran de 1920px la carte passe d'environ 289 à 374px.
3. **Pourquoi des paliers** : 4 cartes doivent toujours tenir, donc elles grossissent seulement quand l'écran a la place.

**Vérifié** à 320, 375, 768, 1024, 1280, 1440, 1700 et 1920px : bon nombre par rangée, pas de chevauchement.

---

## 15/12/2026 — Plus de blanc pendant la transition de l'accueil mobile (branche adem-anim_fond)

**Problème** : quand l'écran de bienvenue s'efface en fondu (`opacity` vers 0), on voyait le fond blanc de la page derrière, parce que chaque écran a son propre dégradé et que rien ne se trouve sous lui.

**Comment j'ai fait** : dans `_home.scss`, j'ai mis le **même dégradé rose -> bleu** sur le conteneur `.home`. Quand l'écran devient transparent, on voit le dégradé du conteneur (identique) au lieu du blanc, et l'écran de choix apparaît dessus. Un seul ajout de CSS, rien à changer dans le JS.

**Vérifié** : à la fin du fondu, l'écran est à `opacity: 0` et la zone reste en dégradé (capture en 393px).

---

## 15/12/2026 — Animations de fondu sur l'accueil (branche adem-anim_acceuil)

**Demande** : des animations légères en JS sur l'accueil PC et sur les 2 écrans mobile, comme un fondu dans un diaporama.

**Comment j'ai fait**
1. **Entrée en fondu** (`_home.scss`) : chaque enfant d'un écran (logo, titre, texte, boutons) a l'animation `home-fondu` (opacité 0 -> 1 + petit décalage de 12px vers le haut, 0,6 s). L'animation de CSS se rejoue toute seule quand un écran passe de `display: none` à affiché, donc l'écran de choix s'anime aussi sur mobile.
2. **Apparition l'un après l'autre** (`public/js/accueil.js`) : le JS pose un numéro `--i` sur chaque élément (`style.setProperty`), et le CSS calcule `animation-delay: calc(var(--i) * 120ms)`. Le titre arrive, puis le texte, puis les boutons.
3. **Mobile, passage de l'écran 1 à l'écran 2** : au clic sur « C'est parti ! », le JS fait `preventDefault`, ajoute la classe `home__ecran--sortie` (opacité 0 avec `transition`), attend 300 ms avec `setTimeout`, puis met `location.hash = 'choix'`. Le CSS (`:target`) affiche alors l'écran de choix, qui apparaît en fondu.
4. **Sortie vers les autres pages** : les boutons `?url=...` ajoutent `home--sortie` sur toute la section, puis `location.href` après 300 ms. Je ne bloque pas Ctrl/Cmd/clic molette (ouvrir dans un nouvel onglet).
5. **Pas de bug au retour arrière** : `pageshow` retire la classe de sortie, sinon la page resterait transparente quand on revient avec le bouton précédent du navigateur.
6. **Léger et sûr** : uniquement `opacity` et `transform` (pas de recalcul de mise en page), aucune librairie. Le tout est dans `@media (prefers-reduced-motion: no-preference)` : si l'utilisateur a demandé moins d'animations, rien ne bouge. Sans JS, la page marche quand même.
7. **Variables** dans `_variables.scss` : `$duree-fondu`, `$decalage-fondu`, `$delai-fondu`, `$duree-sortie` (à garder égale à `DUREE_SORTIE` dans le JS).

---

## 15/12/2026 — Vrai logo InDesign

**Problème** : `indesign.svg` était une image **PNG renommée en .svg** : le navigateur la lit comme un SVG et affiche une image cassée. Un fichier se reconnaît à son contenu, pas à son extension.

**Comment j'ai fait**
1. **Source** : Simple Icons (licence CC0), icône `adobeindesign` (954 octets, via `cdn.jsdelivr.net/npm/simple-icons`).
2. **Même astuce que Photoshop/Illustrator** : cette icône est une silhouette dont les lettres « I » et « d » sont des trous. J'ai mis un rectangle arrondi rose (`#ff3366`) derrière, et le dessin en bordeaux (`#49021f`) par-dessus : les trous laissent apparaître les lettres roses, comme sur le vrai logo.
3. **Rien à changer en base** : le fichier garde le même nom (`images/icones/indesign.svg`).

---

## 15/12/2026 — Icônes sans fond noir (branche adem-icone-fond)

**Demande** : enlever le fond noir derrière les icônes des compétences/logiciels.

**Comment j'ai fait**
1. **SCSS** (`_badge.scss`) : j'ai supprimé `background: $couleur-noir` sur `.badge-icone` et l'image prend maintenant 100 % du carré (avant 70 %, pour laisser une marge dans le noir). Le texte de secours (2 lettres quand il n'y a pas d'icône) passe de blanc à noir.
2. **Piège** : sans fond noir, les pictogrammes dessinés en **blanc** (`stroke="#fff"`) et le logo GitHub blanc devenaient invisibles. J'ai remplacé `#fff` par `#111` dans les 7 pictogrammes, et remis GitHub à sa couleur d'origine (`#181616`). J'ai aussi remis le MySQL d'origine (je l'avais éclairci pour le fond noir).
3. **Mode sombre** (`_sombre.scss`) : la carte est sombre, donc les icônes foncées s'y perdraient. Chaque icône est posée sur une tuile blanche (`background` + `overflow: hidden` pour garder les coins arrondis).

---

## 15/12/2026 — Vrais logos des compétences et logiciels (branche adem-icone)

**Demande** : remplacer mes pictogrammes par les vrais logos (JS jaune, PHP, HTML5...), avec Photoshop, Illustrator et InDesign pour la suite Adobe.

**Comment j'ai fait**
1. **Source** : la bibliothèque **Devicon** (licence MIT), via `cdn.jsdelivr.net`. Je ne l'installe pas : je télécharge une seule fois les fichiers `.svg` (22,5 Ko en tout) dans `public/images/icones/`, donc le site ne dépend d'aucun service externe.
2. **Correspondances** (le nom du fichier reste celui de la base, donc `competence.icone` n'a pas changé) : JavaScript, PHP, HTML5, MySQL (pour SQL), VS Code, GitHub, Figma, Canva, Photoshop, Illustrator. Les 6 sans logo (Identité visuelle, Maquettage UX/UI, Community management, Stratégie de contenu, Front-end, Back-end) et Gestion Database gardent mes pictogrammes, pour ne pas avoir 2 fois le logo MySQL.
3. **Suite Adobe éclatée en 3 logiciels**, comme sur le Figma (Ps, Ai, Id) : la ligne id 4 devient `Photoshop`, j'ajoute `Illustrator` (id 17) et `InDesign` (id 18) à la fin de `competence`, et je les lie à Léa, Rina et aux spécialités créa (`etudiant_competence`, `specialite_competence`). Ajouter à la fin évite de décaler les id existants. Base déjà créée : les requêtes sont en commentaire en bas de `etudiant.sql`.
4. **Retouches pour le fond noir** : GitHub est noir, donc recoloré en blanc (`fill`). Les logos Photoshop/Illustrator « plain » sont des silhouettes avec des trous : j'ai ajouté un rectangle de la couleur des lettres derrière. Le dauphin MySQL est éclairci. **InDesign n'existe pas dans Devicon** : je l'ai dessiné à la main dans le même style.
5. **Mode sombre** : j'ai supprimé l'inversion des couleurs (elle aurait abîmé les logos). Les carrés restent noirs avec un liseré fin.

---

## 15/12/2026 — Carrés du badge +15 %

**Demande** : agrandir d'environ 15 % le niveau et les carrés noirs.

**Comment j'ai fait** : tout passe par une seule variable, donc un seul changement : `$cote-taille` dans `base/_variables.scss`, de 32px à **37px** (32 x 1,15 = 36,8 arrondi à 37). Le niveau, les carrés et l'alignement suivent automatiquement. Les icônes dedans ont une taille en % (70 %), elles grandissent aussi. Puis recompilation du SCSS.

---

## 15/12/2026 — Badge : niveau réduit + carrés noirs avec icônes (branche adem-design)

**Demande** : réduire le bloc niveau (B1/B2), mettre les carrés noirs à la même taille et alignés avec lui, y afficher des icônes de compétences/logiciels (3 au recto, tous au verso), icônes en base dans `competence.icone`.

**Comment j'ai fait**
1. **Même taille, alignés** : une seule variable `$cote-taille: 32px` dans `_variables.scss` pour le niveau ET les carrés (avant : 56px et 30px). Une seule colonne `.badge-cote` avec le même `gap` partout, donc tout est aligné.
2. **Icônes** : 16 SVG dessinés dans `public/images/icones/` (un par compétence/logiciel, ex. `figma.svg`), en blanc pour ressortir sur le carré noir. Ce sont des pictogrammes simples faits à la main : ta créa peut les remplacer en gardant le même nom de fichier, sans toucher au code.
3. **Base de données** : l'`INSERT INTO competence` de `etudiant.sql` remplit maintenant la colonne `icone` (`images/icones/figma.svg`...). Base déjà créée : les `UPDATE` sont en commentaire en bas du fichier.
4. **Vue `badge.php`** :
   - `array_merge(logiciels, compétences)` donne la liste des carrés ; `array_slice($mesIcones, 0, 3)` limite à **3 au recto**.
   - Une petite fonction (`$carreIcone`) fabrique un carré. Si une compétence n'a pas d'icône, elle affiche 2 lettres (comme avant : Ca, Fi...).
   - Au **verso**, nouveau bloc « Mes outils » avec **tous** les carrés sur une ligne (`.badge-icones--ligne`).
5. **SCSS** : `.badge-icones` / `.badge-icone` / `.badge-icone-texte` dans `_badge.scss` (remplacent `.badge-logiciels`). Mode sombre : carré blanc et icône inversée avec `filter: invert(1)`.

**Pour tester** : relancer `etudiant.sql` (ou les `UPDATE`), recompiler le SCSS, aller sur `?url=badges`.

---

## 15/12/2026 — Nouvelle icône swipe (footer mobile)

**Demande** : remplacer l'icône swipe par celle envoyée par la créa (`icone-swipe-badge.svg`), uniquement sur mobile.

**Comment j'ai fait**
1. **Où elle est utilisée** : j'ai cherché dans tout le projet, elle n'existe qu'à un endroit : la barre du bas mobile (`Views/footer.php`). Sur PC c'est le menu texte du header, donc rien à changer.
2. **Le SVG** : je l'ai collé en inline dans `footer.php` (viewBox `0 0 25 40`, les 2 `path` de la créa). Inline, pour pouvoir le colorer en rose quand la page est active, comme les autres icônes.
3. **Piège** : l'ancienne icône était *tracée* (`stroke`), celle de la créa est *remplie* (`fill`). J'ai donc créé une classe `pied__icone-pleine` : `fill: currentColor; stroke: none`. Le sélecteur est `.pied__lien .pied__icone-pleine` pour être plus fort que `.pied svg`.
4. **Taille** : 25x40px comme dans le Figma, via `$pied-swipe-largeur` et `$pied-swipe-hauteur` dans `_variables.scss`.

---

## 15/12/2026 — Compétences et logiciels dans le formulaire de profil

**Demande** : dans le formulaire, des cases à cocher pour les compétences / logiciels maîtrisés, différentes selon la spécialité (dev, créa, marketing).

**Comment j'ai fait**
1. **Nouvelle table `specialite_competence`** (`etudiant.sql`) : une ligne = « cette compétence est proposée pour cette spécialité ». C'est le même principe que `etudiant_competence` (table de liaison). Une compétence comme Canva ou Figma peut être proposée à plusieurs spécialités. Les choix par défaut sont dans les `INSERT`, à ajuster si besoin.
2. **`CompetenceRepository`** : `findParSpecialite()` (ce qu'on peut cocher), `findIdsParEtudiant()` (pour pré-cocher), `remplacerPourEtudiant()` (on supprime les anciens choix puis on réinsère les nouveaux dans `etudiant_competence`).
3. **Vue `profil.php`** : un `fieldset` par spécialité avec ses cases `name="competences[]"` (le `[]` donne un tableau en PHP). Les cases déjà enregistrées sont pré-cochées.
4. **`public/js/profil.js`** (petit JS natif) : quand on change la spécialité, on affiche seulement le bon groupe (`hidden`) et on désactive les autres (`disabled`, donc leurs cases ne sont pas envoyées). Sans JS, tous les groupes s'affichent.
5. **Sécurité côté PHP** (on ne fait jamais confiance au JS) : les valeurs sont converties en entiers (`intval`), puis `array_diff` contrôle que chaque case appartient bien à la spécialité choisie. Au moins une case est obligatoire.
6. **Enregistrement** : après l'`INSERT` ou l'`UPDATE` de l'étudiant, on appelle `remplacerPourEtudiant()`. Les compétences apparaissent donc directement sur son badge.
7. **SCSS** : `&__groupe`, `&__legende`, `&__case` dans `module/_connexion.scss`, variable `$case-taille`.

**Pour tester** : relancer `etudiant.sql` (ou le bloc `specialite_competence` commenté en bas du fichier), recompiler le SCSS, puis `?url=profil`.

---

## 15/12/2026 — Bouton connexion dans le header

**Demande** : une icône « connexion » à côté de l'engrenage, qui mène à la page de connexion.

**Comment j'ai fait**
1. `Views/header.php` : j'ai mis le lien et le formulaire du thème dans un `div.entete__outils` pour les aligner à droite. Le lien est un SVG inline (cercle + épaules, tracé en `stroke="currentColor"`).
2. **Lien intelligent** : `empty($_SESSION['compte_id'])` → connexion, sinon → `?url=profil`. L'icône devient rose quand on est sur une des pages connexion / inscription / profil.
3. `module/_header.scss` : `&__outils` (flex, `gap`), `&__compte` (41px comme l'engrenage, même épaisseur de trait que le footer). `theme/_sombre.scss` : couleur blanche en mode sombre.

---

## 15/12/2026 — Connexion élèves + formulaire de profil (branche adem-connexion)

**Demande** : une connexion réservée aux élèves (mail scolaire obligatoire), puis un formulaire où tous les champs sont obligatoires (description de 30 caractères minimum), comme les colonnes de la table `etudiant`.

**Le parcours** : `?url=inscription` (créer le compte) → `?url=connexion` → `?url=profil` (formulaire) → `?url=deconnexion`.

**Comment j'ai fait**
1. **Table `compte`** (`etudiant.sql`) : `email` (UNIQUE), `mot_de_passe` (haché) et `etudiant_id` (NULL tant que le profil n'est pas rempli). Je ne mélange pas ça avec `etudiant` : un badge n'a pas à contenir un mot de passe.
2. **Modèles** (comme dans le cours) : `Compte.php` (getters/setters qui renvoient `$this`) et `CompteRepository.php` (requêtes préparées : `findByEmail`, `findById`, `creer`, `lierEtudiant`). J'ai ajouté `findByEmail`, `creer` et `modifier` dans `EtudiantRepository.php`.
3. **Contrôleur `ConnexionControllers.php`** avec 4 méthodes : `connexion`, `inscription`, `deconnexion`, `profil`. Les routes sont dans le `match` de `public/index.php`.
4. **Mail scolaire obligatoire** : `filter_var(..., FILTER_VALIDATE_EMAIL)` vérifie que c'est un mail, puis `str_ends_with` vérifie la fin `@lamanu.fr` (constante `DOMAINE_ECOLE` en haut du contrôleur, à changer si besoin). C'est vérifié côté PHP : le HTML seul se contourne.
5. **Mot de passe** : `password_hash` à l'inscription, `password_verify` à la connexion. On ne stocke jamais le mot de passe en clair. Le message d'erreur est le même si le mail n'existe pas ou si le mot de passe est faux.
6. **Session** : `$_SESSION['compte_id']` (la session est déjà démarrée dans `index.php`). `session_regenerate_id(true)` à la connexion pour changer l'identifiant de session. Sans session, `?url=profil` redirige vers la connexion.
7. **Formulaire de profil** : on lit seulement les champs attendus (liste blanche) avec `trim`, puis `verifier()` contrôle :
   - tous les champs remplis (sinon « Ce champ est obligatoire »),
   - description : `mb_strlen >= 30`,
   - âge 15-99, contrat et niveau dans une liste, spécialité qui existe en base,
   - liens avec `FILTER_VALIDATE_URL`, mail, téléphone (regex), date `Y-m-d`.
8. **Photo** : envoi du fichier (`$_FILES`), 2 Mo max, type deviné avec `getimagesize` (le vrai contenu, pas le nom du fichier), rangée dans `public/images/etudiant-<id>.jpg|png|webp`. Seul le chemin va en base, comme les autres photos.
9. **Création ou modification** : si le compte n'a pas encore de profil → `INSERT` dans `etudiant` puis `lierEtudiant`. S'il en a déjà un → `UPDATE`, formulaire pré-rempli. À l'inscription, si un profil existe déjà avec le même mail, il est rattaché au compte.
10. **Sécurité** : requêtes préparées partout, sorties échappées avec `e()`.
11. **Vues** : `Views/Connexion/{connexion,inscription,profil}.php`. **SCSS** : `module/_connexion.scss` (BEM `.connexion` et `.formulaire`), variables dans `base/_variables.scss`, couleurs du mode sombre dans `theme/_sombre.scss`.

**Pour tester** : relancer `etudiant.sql` (ou juste le `CREATE TABLE compte` en bas du fichier), compiler le SCSS, aller sur `?url=inscription`.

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
