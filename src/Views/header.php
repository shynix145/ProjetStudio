<?php
// En-tête commun : inclus par layout.php sur toutes les pages
// (sauf si le contrôleur passe 'sansEntete' => true, comme l'accueil)
$pageActuelle = rubriqueActuelle();
$liens = [
    'badges' => 'SWIPE',
    'wizard' => 'WIZARD',
    'favoris' => 'FAVORIS',
];
// lien admin : affichage seulement, la page admin revérifie le droit en base
if (!empty($_SESSION['est_admin'])) {
    $liens['admin'] = 'ADMIN';
}
// page où revenir après un changement de thème
$retour = '?' . ($_SERVER['QUERY_STRING'] ?: 'url=accueil');
?>
<header class="entete">
    <a class="entete__logo" href="?url=accueil">UPLY</a>

    <!-- Menu : uniquement sur PC -->
    <nav class="entete__nav" aria-label="Menu principal">
        <?php foreach ($liens as $url => $texte): ?>
            <a class="entete__lien" href="?url=<?= $url ?>"
            <?= $pageActuelle === $url ? 'aria-current="page"' : '' ?>><?= $texte ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="entete__outils">
    <!-- Connecté : le bouton mène au profil, sinon à la connexion -->
    <a class="entete__compte" href="?url=<?= empty($_SESSION['compte_id']) ? 'connexion' : 'profil' ?>"
       aria-label="<?= empty($_SESSION['compte_id']) ? 'Connexion' : 'Mon profil' ?>"
       <?= in_array($pageActuelle, ['connexion', 'inscription', 'profil'], true) ? 'aria-current="page"' : '' ?>>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
        </svg>
    </a>

    <!-- Téléphone : l'engrenage change directement le thème -->
    <form class="entete__theme" method="post" action="?url=theme">
        <input type="hidden" name="retour" value="<?= e($retour) ?>">
        <button type="submit" class="entete__reglages"
                aria-pressed="<?= themeSombre() ? 'true' : 'false' ?>"
                aria-label="<?= themeSombre() ? 'Activer le mode clair' : 'Activer le mode sombre' ?>"></button>
    </form>

    <!-- PC : l'engrenage ouvre un menu (details/summary : s'ouvre et se ferme sans JavaScript) -->
    <details class="entete__menu">
        <summary class="entete__reglages" aria-label="Réglages"></summary>
        <div class="entete__menu-liste">
            <form method="post" action="?url=theme">
                <input type="hidden" name="retour" value="<?= e($retour) ?>">
                <button type="submit" class="entete__menu-option">
                    <?= themeSombre() ? 'Passer en mode jour' : 'Passer en mode nuit' ?>
                </button>
            </form>
            <a class="entete__menu-option" href="?url=mentions-legales">Mentions légales</a>
        </div>
    </details>
    </div>
</header>
