<?php
// En-tête commun : inclus par layout.php sur toutes les pages
// (sauf si le contrôleur passe 'sansEntete' => true, comme l'accueil)
$pageActuelle = $_GET['url'] ?? 'accueil';
// pages qui dépendent d'une rubrique du menu : on souligne cette rubrique
$rubriques = ['favori' => 'favoris', 'resultats' => 'wizard'];
$pageActuelle = $rubriques[$pageActuelle] ?? $pageActuelle;
$liens = [
    'badges' => 'SWIPE',
    'wizard' => 'WIZARD',
    'favoris' => 'FAVORIS',
];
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

    <!-- Réglages : un clic bascule entre mode clair et mode sombre (ThemeControllers),
         puis on revient sur cette même page -->
    <form class="entete__theme" method="post" action="?url=theme">
        <input type="hidden" name="retour" value="?<?= e($_SERVER['QUERY_STRING'] ?: 'url=accueil') ?>">
        <button type="submit" class="entete__reglages"
                aria-pressed="<?= themeSombre() ? 'true' : 'false' ?>"
                aria-label="<?= themeSombre() ? 'Activer le mode clair' : 'Activer le mode sombre' ?>"></button>
    </form>
</header>
